<?php

use App\Http\Controllers\ClientPortalController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\TechnicalDocumentController;
use App\Livewire\Admin\SiteCms\Index as SiteCmsIndex;
use App\Livewire\Auth\Login;
use App\Livewire\Catalog\Index as CatalogIndex;
use App\Livewire\CommandCenter\Index as CommandCenterIndex;
use App\Livewire\Crm\Index as CrmIndex;
use App\Livewire\Customers\Index as CustomersIndex;
use App\Livewire\Dashboard;
use App\Livewire\Design\Workspace as DesignWorkspace;
use App\Livewire\Finance\Index as FinanceIndex;
use App\Livewire\Intelligence\Index as IntelligenceIndex;
use App\Livewire\Logistics\Index as LogisticsIndex;
use App\Livewire\MediaLibrary\Index as MediaLibraryIndex;
use App\Livewire\Operations\Index as OperationsIndex;
use App\Livewire\Orders\Index as OrdersIndex;
use App\Livewire\Orders\Show as OrdersShow;
use App\Livewire\Pcp\Index as PcpIndex;
use App\Livewire\Projects\Index as ProjectsIndex;
use App\Livewire\Quotes\Index as QuotesIndex;
use App\Livewire\Reports\Index as ReportsIndex;
use App\Livewire\ServiceOrders\Index as ServiceOrdersIndex;
use App\Livewire\ServiceOrders\Show as ServiceOrdersShow;
use App\Livewire\TeamPermissions\Index as TeamPermissionsIndex;
use App\Livewire\Technical\OsShow as TechnicalOsShow;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Landing Pages Institucionais Públicas (3 Páginas Gerenciadas pelo CMS no Dashboard)
Route::get('/', [LandingController::class, 'home'])->name('landing.home');
Route::get('/sinalizacao', [LandingController::class, 'sinalizacao'])->name('landing.sinalizacao');
Route::get('/grafica', [LandingController::class, 'grafica'])->name('landing.grafica');
Route::post('/contato-orcamento', [LandingController::class, 'submitLead'])->middleware('throttle:5,1')->name('landing.lead');
Route::post('/rastrear-pedido', [LandingController::class, 'lookupTracking'])->middleware('throttle:10,1')->name('landing.track');
Route::get('/sitemap.xml', function () {
    $lastmod = now()->toAtomString();
    $urls = [
        [route('landing.home'), '1.0'],
        [route('landing.sinalizacao'), '0.9'],
        [route('landing.grafica'), '0.9'],
    ];
    $entries = collect($urls)->map(fn ($u) => '<url><loc>' . e($u[0]) . '</loc><lastmod>' . $lastmod . '</lastmod><changefreq>weekly</changefreq><priority>' . $u[1] . '</priority></url>')->implode('');
    $xml = '<?xml version="1.0" encoding="UTF-8"?>'
        . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'
        . $entries
        . '</urlset>';

    return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
})->name('seo.sitemap');

Route::get('/login', Login::class)->name('login');

// Portal do Cliente Externo (Links seguros sem dados internos sensíveis + Rate Limit)
Route::middleware('throttle:30,1')->group(function () {
    Route::get('/portal/orcamento/{token}', [ClientPortalController::class, 'showQuote'])->name('portal.quote.show');
    Route::post('/portal/orcamento/{token}', [ClientPortalController::class, 'decideQuote'])->name('portal.quote.decide');
    Route::get('/portal/rastrear/{token}', [ClientPortalController::class, 'trackOrder'])->name('portal.order.track');
    Route::get('/portal/arte/{token}', [ClientPortalController::class, 'showArtwork'])->name('portal.art.show');
    Route::post('/portal/arte/{token}', [ClientPortalController::class, 'decideArtwork'])->name('portal.art.decide');
});

Route::middleware(['auth', 'active.account'])->group(function () {
    Route::get('/painel', Dashboard::class)->name('dashboard');
    Route::get('/profile', \App\Livewire\Users\Profile::class)->name('profile');

    // Fase 1 — Administração exclusiva do Proprietário
    Route::get('/equipe-e-permissoes', TeamPermissionsIndex::class)
        ->middleware('perm:team_permissions.manage')
        ->name('team-permissions.index');

    Route::get('/admin/site-cms', SiteCmsIndex::class)
        ->middleware('perm:team_permissions.manage')
        ->name('admin.site-cms.index');

    Route::get('/command-center', CommandCenterIndex::class)
        ->middleware('perm:command_center.view')
        ->name('command-center.index');

    Route::get('/relatorios', ReportsIndex::class)
        ->middleware('perm:reports.operational.view')
        ->name('reports.index');

    Route::get('/sinalizacao-vertical/obras', ProjectsIndex::class)
        ->middleware('perm:projects.view')
        ->name('projects.index');

    Route::get('/acervo', MediaLibraryIndex::class)
        ->middleware('perm:drive.view_preview')
        ->name('media-library.index');

    Route::get('/crm', CrmIndex::class)->middleware('perm:crm.view')->name('crm.index');
    Route::get('/clientes', CustomersIndex::class)->middleware('perm:customers.view_full')->name('customers.index');
    Route::get('/catalogo', CatalogIndex::class)->middleware('perm:products.view')->name('catalog.index');
    Route::get('/orcamentos', QuotesIndex::class)->middleware('perm:quotes.view')->name('quotes.index');
    Route::get('/orcamentos/{quote}/pdf', function (\App\Models\Quote $quote) {
        if ($quote->company_id !== auth()->user()->company_id) {
            abort(403, 'Acesso negado: registro pertence a outra empresa.');
        }
        $quote->load(['customer', 'items']);

        return \Barryvdh\DomPDF\Facade\Pdf::loadView('documents.quote-pdf', ['quote' => $quote])
            ->download("orcamento-{$quote->code}-V{$quote->current_version}.pdf");
    })->middleware('perm:quotes.view')->name('quotes.pdf');

    Route::get('/pedidos', OrdersIndex::class)->middleware('perm:orders.view_operational')->name('orders.index');
    Route::get('/pedidos/{id}', OrdersShow::class)->middleware('perm:orders.view_operational')->name('orders.show');

    // Estação de Trabalho do Designer (Bancada de Artes sem valores)
    Route::get('/minhas-artes', DesignWorkspace::class)->middleware('perm:mockups.view')->name('design.workspace');

    // Fase 2 — PCP, Máquinas, Pré-impressão & Calculadora
    Route::get('/pcp', PcpIndex::class)
        ->middleware('perm:orders.view_operational')
        ->name('pcp.index');

    // Fase 3 — Estoque, Compras, QC & Retrabalhos
    Route::get('/operacoes', OperationsIndex::class)
        ->name('operations.index');

    // Fase 4 — Expedição, Entregas & Implantação em Campo
    Route::get('/logistica', LogisticsIndex::class)
        ->middleware('perm:orders.view_operational')
        ->name('logistics.index');

    // Fase 5 — Financeiro Completo, PIX, Comissões, DRE & Curva ABC (Seção 110)
    Route::get('/financeiro', FinanceIndex::class)
        ->middleware('perm:reports.financial.view')
        ->name('finance.index');

    // Fase 6 — IA Gerencial, Automações, WhatsApp, NPS & Previsão de Demanda (Seção 110)
    Route::get('/inteligencia', IntelligenceIndex::class)
        ->middleware('perm:reports.operational.view')
        ->name('intelligence.index');

    // Os 3 Documentos Técnicos Fechados + Modo Produção (Seções 96 e 110.2)
    Route::get('/os-tecnica/{id}', TechnicalOsShow::class)
        ->middleware('perm:service_orders.view')
        ->name('technical.os.show');

    Route::get('/documentos-tecnicos/folha-figuras/{project}', [TechnicalDocumentController::class, 'figureSheet'])
        ->middleware('perm:figure_sheets.view')
        ->name('documents.figure-sheet');

    Route::get('/documentos-tecnicos/mockup/{mockup}', [TechnicalDocumentController::class, 'mockup'])
        ->middleware('perm:mockups.view')
        ->name('documents.mockup');

    Route::get('/documentos-tecnicos/os/{serviceOrder}', [TechnicalDocumentController::class, 'serviceOrder'])
        ->middleware('perm:service_orders.view')
        ->name('documents.technical-os');

    Route::get('/documentos-tecnicos/qr/{token}', [TechnicalDocumentController::class, 'resolveQr'])
        ->middleware('perm:service_orders.view')
        ->name('technical.os.qr');

    // Compatibilidade com rotas legadas
    Route::prefix('service-orders')->name('service-orders.')->middleware('perm:service_orders.view')->group(function () {
        Route::get('/', ServiceOrdersIndex::class)->name('index');
        Route::get('/{id}', ServiceOrdersShow::class)->name('show');
    });

    Route::prefix('admin')->name('admin.')->middleware('perm:team_permissions.manage')->group(function () {
        Route::get('/users', \App\Livewire\Admin\Users\Index::class)->name('users.index');
        Route::get('/departments', \App\Livewire\Admin\Departments\Index::class)->name('departments.index');
        Route::get('/service-types', \App\Livewire\Admin\ServiceTypes\Index::class)->name('service-types.index');
        Route::get('/profiles', \App\Livewire\Admin\Profiles\Index::class)->name('profiles.index');
    });

    Route::post('/logout', function () {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('login');
    })->name('logout');
});
