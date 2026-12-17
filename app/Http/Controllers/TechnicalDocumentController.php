<?php

namespace App\Http\Controllers;

use App\Models\Mockup;
use App\Models\Project;
use App\Models\ServiceOrder;
use App\Services\TechnicalDocumentService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class TechnicalDocumentController extends Controller
{
    public function __construct(private readonly TechnicalDocumentService $docs)
    {
    }

    public function figureSheet(Request $request, Project $project)
    {
        if ($project->company_id !== $request->user()->company_id) {
            abort(403, 'Acesso negado: projeto pertence a outra empresa.');
        }
        $data = $this->docs->buildFigureSheetData($project, $request->user());

        if ($request->boolean('pdf')) {
            return Pdf::loadView('documents.figure-sheet', ['doc' => $data])
                ->download("folha-figuras-{$project->code}.pdf");
        }

        return view('documents.figure-sheet', ['doc' => $data]);
    }

    public function mockup(Request $request, Mockup $mockup)
    {
        if ($mockup->company_id !== $request->user()->company_id) {
            abort(403, 'Acesso negado: mockup pertence a outra empresa.');
        }
        $data = $this->docs->buildMockupData($mockup, $request->user());

        if ($request->boolean('pdf')) {
            return Pdf::loadView('documents.mockup', ['doc' => $data])
                ->download("mockup-{$mockup->code}.pdf");
        }

        return view('documents.mockup', ['doc' => $data]);
    }

    public function serviceOrder(Request $request, ServiceOrder $serviceOrder)
    {
        if ($serviceOrder->company_id !== $request->user()->company_id) {
            abort(403, 'Acesso negado: OS pertence a outra empresa.');
        }
        $data = $this->docs->buildTechnicalServiceOrderData($serviceOrder, $request->user());

        if ($request->boolean('pdf')) {
            return Pdf::loadView('documents.technical-os', ['doc' => $data])
                ->download("os-tecnica-{$data['code']}.pdf");
        }

        return view('documents.technical-os', ['doc' => $data]);
    }

    /**
     * Seção 23 e Teste 12: Leitura de QR Code exige autenticação, mesma empresa e validação de atribuição.
     */
    public function resolveQr(Request $request, string $token)
    {
        $os = ServiceOrder::where('qr_token', $token)
            ->where('company_id', $request->user()->company_id)
            ->firstOrFail();
        $this->docs->buildTechnicalServiceOrderData($os, $request->user());

        return redirect()->route('technical.os.show', $os->id);
    }
}
