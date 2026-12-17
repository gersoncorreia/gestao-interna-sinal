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
        $company = Company::first();
        $setting = $company
            ? LandingSetting::firstOrCreate(
                ['company_id' => $company->id],
                ['feature_flags' => LandingSetting::DEFAULT_FEATURE_FLAGS]
            )
            : new LandingSetting(['brand_name' => 'SINAL', 'feature_flags' => LandingSetting::DEFAULT_FEATURE_FLAGS]);

        $blocks = $company
            ? LandingBlock::where('company_id', $company->id)
                ->where('active', true)
                ->orderBy('sort_order')
                ->get()
                ->groupBy('section_type')
            : collect();

        $publicProducts = ($company && $setting->featureEnabled('show_public_catalog'))
            ? Product::where('company_id', $company->id)->where('active', true)->limit(6)->get(['id', 'sku', 'name', 'material', 'unit', 'segment'])
            : collect();

        return view('landing.home', [
            'setting' => $setting,
            'services' => $blocks->get('service', collect()),
            'materials' => $blocks->get('material', collect()),
            'steps' => $blocks->get('step', collect()),
            'portfolio' => $blocks->get('portfolio', collect()),
            'faqs' => $blocks->get('faq', collect()),
            'publicProducts' => $publicProducts,
        ]);
    }

    /**
     * Formulário público de orçamento/contato -> entra automaticamente no CRM Kanban como Novo Lead!
     * Protegido por Honeypot anti-bot + rate limit (throttle:5,1 na rota).
     */
    public function submitLead(Request $request)
    {
        // Honeypot anti-bot: humanos nunca preenchem este campo oculto
        if (filled($request->input('website_url'))) {
            return redirect(route('landing.home') . '#contato')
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

        Lead::create([
            'company_id' => $company->id,
            'owner_id' => $owner?->id,
            'stage' => 'novo_lead',
            'origin' => 'Landing Page',
            'campaign' => $data['service_type'] ?? 'Site Institucional',
            'name' => $data['name'],
            'company_name' => $data['company_name'] ?? null,
            'whatsapp' => $data['whatsapp'],
            'email' => $data['email'] ?? null,
            'uf' => !empty($data['uf']) ? strtoupper($data['uf']) : null,
            'interest' => trim(($data['service_type'] ? "[{$data['service_type']}] " : '') . $data['interest']),
            'probability' => 30,
        ]);

        return redirect(route('landing.home') . '#contato')
            ->with('lead_success', 'Solicitação recebida com sucesso! Nossa equipe técnica entrará em contato em breve.');
    }

    public function lookupTracking(Request $request)
    {
        $token = trim((string) $request->input('token'));
        $order = Order::where('tracking_token', $token)->orWhere('code', $token)->first();

        if (!$order || !$order->tracking_token) {
            return redirect(route('landing.home') . '#rastrear')
                ->with('tracking_error', 'Código de rastreamento não localizado. Verifique o código enviado no seu pedido.');
        }

        return redirect()->route('portal.order.track', $order->tracking_token);
    }
}
