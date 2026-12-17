<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\LandingBlock;
use App\Models\LandingSetting;
use App\Models\Lead;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function home()
    {
        return $this->renderPage('home', 'landing.home');
    }

    public function sinalizacao()
    {
        return $this->renderPage('sinalizacao', 'landing.sinalizacao');
    }

    public function grafica()
    {
        return $this->renderPage('grafica', 'landing.grafica');
    }

    private function renderPage(string $pageKey, string $view)
    {
        $company = Company::first();
        $setting = $company
            ? LandingSetting::firstOrCreate(
                ['company_id' => $company->id],
                [
                    'feature_flags' => LandingSetting::DEFAULT_FEATURE_FLAGS,
                    'home_content' => LandingSetting::DEFAULT_HOME_CONTENT,
                    'grafica_content' => LandingSetting::DEFAULT_GRAFICA_CONTENT,
                ]
            )
            : new LandingSetting([
                'brand_name' => 'SINAL',
                'feature_flags' => LandingSetting::DEFAULT_FEATURE_FLAGS,
                'home_content' => LandingSetting::DEFAULT_HOME_CONTENT,
                'grafica_content' => LandingSetting::DEFAULT_GRAFICA_CONTENT,
            ]);

        $blocks = $company
            ? LandingBlock::where('company_id', $company->id)
                ->where('page_key', $pageKey)
                ->where('active', true)
                ->orderBy('sort_order')
                ->get()
                ->groupBy('section_type')
            : collect();

        $publicProducts = ($company && $setting->featureEnabled('show_public_catalog'))
            ? Product::where('company_id', $company->id)->where('active', true)->limit(6)->get(['id', 'sku', 'name', 'material', 'unit', 'segment'])
            : collect();

        $heroSlides = $blocks->get('hero_slide', collect());
        if ($heroSlides->isEmpty()) {
            $heroSlides = collect([$this->fallbackSlide($pageKey, $setting)]);
        }

        return view($view, [
            'pageKey' => $pageKey,
            'setting' => $setting,
            'heroSlides' => $heroSlides,
            'galleryItems' => $blocks->get('gallery', collect()),
            'services' => $blocks->get('service', collect()),
            'materials' => $blocks->get('material', collect()),
            'steps' => $blocks->get('step', collect()),
            'portfolio' => $blocks->get('portfolio', collect()),
            'faqs' => $blocks->get('faq', collect()),
            'publicProducts' => $publicProducts,
        ]);
    }

    private function fallbackSlide(string $pageKey, LandingSetting $setting): LandingBlock
    {
        if ($pageKey === 'grafica') {
            return new LandingBlock([
                'page_key' => 'grafica',
                'section_type' => 'hero_slide',
                'badge' => $setting->graficaField('hero_badge'),
                'title' => $setting->graficaField('hero_title'),
                'description' => $setting->graficaField('hero_subtitle'),
                'image_path' => 'images/landing/grafica-hero.jpg',
                'meta' => [
                    'cta_label' => $setting->graficaField('hero_cta_primary') ?: 'Solicitar Orçamento Gráfico',
                    'cta_url' => '#contato',
                ],
            ]);
        }

        if ($pageKey === 'sinalizacao') {
            return new LandingBlock([
                'page_key' => 'sinalizacao',
                'section_type' => 'hero_slide',
                'badge' => $setting->hero_badge ?: 'CONFORMIDADE DNIT · CONTRAN · ABNT NBR 14644',
                'title' => $setting->hero_title ?: 'Placas de Sinalização Horizontal e Vertical do Projeto à Implantação',
                'description' => $setting->hero_subtitle,
                'image_path' => 'images/landing/hero-signage.jpg',
                'meta' => [
                    'cta_label' => $setting->hero_cta_primary ?: 'Solicitar Orçamento Técnico',
                    'cta_url' => '#contato',
                ],
            ]);
        }

        return new LandingBlock([
            'page_key' => 'home',
            'section_type' => 'hero_slide',
            'badge' => $setting->homeField('eyebrow'),
            'title' => $setting->homeField('headline'),
            'description' => $setting->homeField('subtitle'),
            'image_path' => 'images/landing/hero-signage.jpg',
            'meta' => [
                'cta_label' => $setting->homeField('signage_card_cta') ?: 'Explorar Sinalização →',
                'cta_url' => '/sinalizacao',
                'cta_secondary_label' => $setting->homeField('grafica_card_cta') ?: 'Explorar Gráfica →',
                'cta_secondary_url' => '/grafica',
            ],
        ]);
    }

    /**
     * Formulário público de orçamento/contato -> entra automaticamente no CRM Kanban como Novo Lead!
     * Protegido por Honeypot anti-bot + rate limit (throttle:5,1 na rota).
     */
    public function submitLead(Request $request)
    {
        $sourcePage = $request->input('source_page', 'home');
        $redirectRoute = match ($sourcePage) {
            'sinalizacao' => route('landing.sinalizacao'),
            'grafica' => route('landing.grafica'),
            default => route('landing.home'),
        };

        // Honeypot anti-bot: humanos nunca preenchem este campo oculto
        if (filled($request->input('website_url'))) {
            return redirect($redirectRoute . '#contato')
                ->with('lead_success', 'Solicitação recebida com sucesso! Nossa equipe técnica entrará em contato em breve.');
        }

        $data = $request->validate([
            'name' => 'required|string|min:2|max:120',
            'company_name' => 'nullable|string|max:140',
            'whatsapp' => 'required|string|min:8|max:30',
            'email' => 'nullable|email|max:160',
            'uf' => 'nullable|string|size:2',
            'service_type' => 'nullable|string|max:80',
            'interest' => 'required|string|min:5|max:1000',
        ]);

        $company = Company::firstOrFail();
        $owner = User::where('company_id', $company->id)->where('is_owner', true)->first();

        $originLabel = match ($sourcePage) {
            'sinalizacao' => 'Site — Sinalização',
            'grafica' => 'Site — Gráfica',
            default => 'Landing Page',
        };

        Lead::create([
            'company_id' => $company->id,
            'owner_id' => $owner?->id,
            'stage' => 'novo_lead',
            'origin' => $originLabel,
            'campaign' => $data['service_type'] ?? $originLabel,
            'name' => $data['name'],
            'company_name' => $data['company_name'] ?? null,
            'whatsapp' => $data['whatsapp'],
            'email' => $data['email'] ?? null,
            'uf' => ! empty($data['uf']) ? strtoupper($data['uf']) : null,
            'interest' => trim(($data['service_type'] ? "[{$data['service_type']}] " : '') . $data['interest']),
            'probability' => 30,
        ]);

        return redirect($redirectRoute . '#contato')
            ->with('lead_success', 'Solicitação recebida com sucesso! Nossa equipe técnica entrará em contato em breve.');
    }

    public function lookupTracking(Request $request)
    {
        $token = trim((string) $request->input('token'));
        $order = Order::where('tracking_token', $token)->orWhere('code', $token)->first();

        if (! $order || ! $order->tracking_token) {
            return redirect(route('landing.home') . '#rastrear')
                ->with('tracking_error', 'Código de rastreamento não localizado. Verifique o código enviado no seu pedido.');
        }

        return redirect()->route('portal.order.track', $order->tracking_token);
    }
}
