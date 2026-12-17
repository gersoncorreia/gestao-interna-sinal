<?php

namespace Tests\Feature;

use App\Models\LandingSetting;
use App\Models\Lead;
use App\Models\User;
use App\Services\NavigationService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class LandingAndNewLayoutTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    #[Test]
    public function public_landing_page_loads_with_cms_content_and_submits_lead_to_crm(): void
    {
        $this->get(route('landing.home'))
            ->assertOk()
            ->assertSee('Início')
            ->assertSee('01. Sinalização')
            ->assertSee('02. Gráfica')
            ->assertSee('data-hero-slider', false)
            ->assertDontSee('id="galeria"', false);

        $this->get(route('landing.sinalizacao'))
            ->assertOk()
            ->assertSee('Placas de Sinalização Vertical')
            ->assertSee('Sinalização Horizontal')
            ->assertSee('data-hero-slider', false)
            ->assertSee('id="galeria"', false);

        $this->get(route('landing.grafica'))
            ->assertOk()
            ->assertSee('Impressão Digital em Grandes Formatos')
            ->assertSee('Fachadas em ACM')
            ->assertSee('data-hero-slider', false)
            ->assertSee('id="galeria"', false);

        $this->post(route('landing.lead'), [
            'name' => 'Eng. Roberto Mendes',
            'company_name' => 'Rodovias Norte S/A',
            'whatsapp' => '(68) 99988-7766',
            'email' => 'roberto@rodoviasnorte.demo',
            'uf' => 'AC',
            'service_type' => 'Sinalização Vertical + Implantação',
            'interest' => '80 placas R-1 e R-19 para lote BR-364.',
        ])->assertRedirect(route('landing.home') . '#contato');

        $lead = Lead::where('name', 'Eng. Roberto Mendes')->first();
        $this->assertNotNull($lead);
        $this->assertEquals('Landing Page', $lead->origin);
        $this->assertEquals('novo_lead', $lead->stage);
        $this->assertEquals('AC', $lead->uf);
    }

    #[Test]
    public function only_owner_can_access_site_cms_and_changes_reflect_immediately(): void
    {
        $owner = User::where('email', 'dono@demo.sinal.local')->firstOrFail();
        $manager = User::where('email', 'gerente@demo.sinal.local')->firstOrFail();
        $prod1 = User::where('email', 'producao1@demo.sinal.local')->firstOrFail();

        $this->actingAs($owner)->get(route('admin.site-cms.index'))->assertOk();
        $this->actingAs($manager)->get(route('admin.site-cms.index'))->assertForbidden();
        $this->actingAs($prod1)->get(route('admin.site-cms.index'))->assertForbidden();

        // Testa adição de novo slide no Hero Slider da aba Gráfica via CMS
        \Livewire\Livewire::actingAs($owner)
            ->test(\App\Livewire\Admin\SiteCms\Index::class)
            ->call('switchTab', 'grafica')
            ->set('slideBadge', 'PROMOÇÃO GRÁFICA')
            ->set('slideTitle', 'Slide Criado no CMS Ao Vivo')
            ->set('slideDescription', 'Impressão digital de alta definição gerenciada pelo painel.')
            ->call('saveSlide');

        $this->get(route('landing.grafica'))->assertOk()->assertSee('Slide Criado no CMS Ao Vivo');
    }

    #[Test]
    public function top_navigation_pillars_respect_section_110_restrictions(): void
    {
        $nav = app(NavigationService::class);
        $owner = User::where('email', 'dono@demo.sinal.local')->firstOrFail();
        $prod1 = User::where('email', 'producao1@demo.sinal.local')->firstOrFail();

        $ownerPillars = collect($nav->pillarsForUser($owner, 'dashboard'))->pluck('key')->all();
        $this->assertEquals(['overview', 'commercial', 'signage', 'factory', 'finance_ai', 'admin'], $ownerPillars);

        $prodPillars = collect($nav->pillarsForUser($prod1, 'dashboard'))->pluck('key')->all();
        $this->assertEquals(['overview'], $prodPillars);
    }

    #[Test]
    public function landing_page_exposes_favicon_open_graph_json_ld_and_sitemap(): void
    {
        $response = $this->get(route('landing.home'))->assertOk();
        $response->assertSee('rel="icon"', false);
        $response->assertSee('property="og:image"', false);
        $response->assertSee('property="og:image:width" content="1200"', false);
        $response->assertSee('name="twitter:card" content="summary_large_image"', false);
        $response->assertSee('application/ld+json', false);
        $response->assertSee('LocalBusiness', false);

        $this->get(route('landing.sinalizacao'))->assertOk()->assertSee('FAQPage', false);

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('<urlset', false)
            ->assertSee('/sinalizacao', false)
            ->assertSee('/grafica', false);
    }

    #[Test]
    public function crm_pipeline_renders_4_per_row_grid_and_opens_lead_detail_modal(): void
    {
        $owner = User::where('email', 'administracao@sinalac.com.br')->firstOrFail();
        $lead = Lead::where('company_id', $owner->company_id)->firstOrFail();

        $this->actingAs($owner)
            ->get(route('crm.index'))
            ->assertOk()
            ->assertSee('xl:grid-cols-4', false)
            ->assertSee('Oportunidades Perdidas');

        \Livewire\Livewire::actingAs($owner)
            ->test(\App\Livewire\Crm\Index::class)
            ->call('openLeadModal', $lead->id)
            ->assertSet('selectedLeadId', $lead->id)
            ->set('editStage', 'aguardando_decisao')
            ->set('editEstimatedValue', 75000.00)
            ->call('updateSelectedLead')
            ->assertSet('selectedLeadId', null);

        $this->assertDatabaseHas('leads', [
            'id' => $lead->id,
            'stage' => 'aguardando_decisao',
            'estimated_value' => 75000.00,
        ]);
    }
}
