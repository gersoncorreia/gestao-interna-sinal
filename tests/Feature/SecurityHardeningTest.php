<?php

namespace Tests\Feature;

use App\Livewire\Admin\SiteCms\Index as SiteCmsIndex;
use App\Livewire\Auth\Login;
use App\Models\AuditLog;
use App\Models\Company;
use App\Models\Customer;
use App\Models\LandingSetting;
use App\Models\Lead;
use App\Models\Mockup;
use App\Models\Project;
use App\Models\Quote;
use App\Models\Role;
use App\Models\ServiceOrder;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    #[Test]
    public function http_security_headers_are_present_on_public_and_auth_routes(): void
    {
        foreach ([route('landing.home'), route('login')] as $url) {
            $response = $this->get($url)->assertOk();
            $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
            $response->assertHeader('X-Content-Type-Options', 'nosniff');
            $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
            $response->assertHeader('X-XSS-Protection', '0');
            $this->assertNotEmpty($response->headers->get('Content-Security-Policy'));
            $this->assertNotEmpty($response->headers->get('Permissions-Policy'));
        }
    }

    #[Test]
    public function login_rate_limiter_blocks_brute_force_and_logs_audit_event(): void
    {
        $throttleKey = 'login:' . strtolower('dono@demo.sinal.local') . '|127.0.0.1';
        RateLimiter::clear($throttleKey);

        for ($i = 0; $i < 5; $i++) {
            Livewire::test(Login::class)
                ->set('email', 'dono@demo.sinal.local')
                ->set('password', 'senha-errada-123')
                ->call('login')
                ->assertHasErrors(['email']);
        }

        // 6a tentativa deve disparar bloqueio por rate limit e registrar auditoria
        Livewire::test(Login::class)
            ->set('email', 'dono@demo.sinal.local')
            ->set('password', 'sinal123')
            ->call('login')
            ->assertHasErrors(['email']);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'login_blocked',
        ]);
        $this->assertGreaterThanOrEqual(
            5,
            AuditLog::where('action', 'login_failed')->count()
        );
    }

    #[Test]
    public function honeypot_silently_drops_automated_bot_lead_submissions(): void
    {
        $initialCount = Lead::count();

        $this->post(route('landing.lead'), [
            'name' => 'Bot AI Scraper',
            'whatsapp' => '(11) 99999-0000',
            'interest' => 'Spam automatico',
            'website_url' => 'https://spam-bot.invalid',
        ])->assertRedirect(route('landing.home') . '#contato');

        $this->assertSame($initialCount, Lead::count());
        $this->assertDatabaseMissing('leads', ['name' => 'Bot AI Scraper']);
    }

    #[Test]
    public function cross_company_idor_is_blocked_on_quote_pdf_and_technical_documents(): void
    {
        $ownerCompanyA = User::where('email', 'dono@demo.sinal.local')->firstOrFail();

        $companyB = Company::create([
            'name' => 'Empresa Isolada B Ltda',
            'trade_name' => 'Isolada B',
            'cnpj' => '99.888.777/0001-66',
        ]);

        $ownerRole = $ownerCompanyA->roles()->firstOrFail();

        $ownerCompanyB = User::create([
            'company_id' => $companyB->id,
            'name' => 'Dono Empresa B',
            'email' => 'dono@empresa-b.local',
            'password' => 'sinal123',
            'active' => true,
            'is_owner' => true,
        ]);
        $ownerCompanyB->roles()->attach($ownerRole->id);

        // Tenta acessar orcamento da Empresa A estando logado na Empresa B
        $quoteA = Quote::where('company_id', $ownerCompanyA->company_id)->first();
        if (! $quoteA) {
            $customerA = Customer::where('company_id', $ownerCompanyA->company_id)->firstOrFail();
            $quoteA = Quote::create([
                'company_id' => $ownerCompanyA->company_id,
                'customer_id' => $customerA->id,
                'code' => 'ORC-SEC-001',
                'title' => 'Orcamento Confidencial A',
                'status' => 'rascunho',
                'current_version' => 1,
                'total' => 1500.00,
            ]);
        }

        $this->actingAs($ownerCompanyB)
            ->get(route('quotes.pdf', $quoteA))
            ->assertForbidden();

        // Tenta acessar Projeto (Folha de Figuras), Mockup e OS Tecnica da Empresa A
        $projectA = Project::where('company_id', $ownerCompanyA->company_id)->first();
        if ($projectA) {
            $this->actingAs($ownerCompanyB)
                ->get(route('documents.figure-sheet', $projectA))
                ->assertForbidden();
        }

        $mockupA = Mockup::where('company_id', $ownerCompanyA->company_id)->first();
        if ($mockupA) {
            $this->actingAs($ownerCompanyB)
                ->get(route('documents.mockup', $mockupA))
                ->assertForbidden();
        }

        $osA = ServiceOrder::where('company_id', $ownerCompanyA->company_id)->first();
        if ($osA) {
            $this->actingAs($ownerCompanyB)
                ->get(route('documents.technical-os', $osA))
                ->assertForbidden();
        }
    }

    #[Test]
    public function site_cms_rejects_malicious_tracking_ids_and_escapes_json_ld(): void
    {
        $owner = User::where('email', 'dono@demo.sinal.local')->firstOrFail();

        Livewire::actingAs($owner)
            ->test(SiteCmsIndex::class)
            ->set('google_analytics_id', 'G-12345"><script>alert(1)</script>')
            ->set('meta_pixel_id', '12345;alert(1)')
            ->call('saveSettings')
            ->assertHasErrors(['google_analytics_id', 'meta_pixel_id']);

        // Garante que JSON-LD escapa </script> com seguranca (JSON_HEX_TAG)
        LandingSetting::first()->update([
            'brand_name' => 'SINAL </script><script>alert(1)</script>',
        ]);

        $response = $this->get(route('landing.home'))->assertOk();
        $response->assertDontSee('</script><script>alert(1)</script>', false);
    }

    #[Test]
    public function automated_database_backup_command_and_official_sinal_users_work(): void
    {
        $this->artisan('db:backup', ['--keep' => 5])
            ->assertExitCode(0);

        $expectedEmails = [
            'administracao@sinalac.com.br',
            'gerencia@sinalac.com.br',
            'vendas@sinalac.com.br',
            'artes@sinalac.com.br',
        ];

        foreach ($expectedEmails as $email) {
            $user = User::where('email', $email)->first();
            $this->assertNotNull($user, "Usuário {$email} não encontrado após seed.");
            $this->assertTrue($user->active);
            $this->assertTrue(\Illuminate\Support\Facades\Hash::check('Sinal#2025#', $user->password));
        }
    }
}
