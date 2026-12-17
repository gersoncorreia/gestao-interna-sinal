<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\LandingBlock;
use App\Models\LandingSetting;
use Illuminate\Database\Seeder;

class LandingCmsSeeder extends Seeder
{
    public function run(): void
    {
        $company = Company::first();
        if (!$company) {
            return;
        }

        LandingSetting::firstOrCreate(
            ['company_id' => $company->id],
            [
                'brand_name' => 'SINAL',
                'brand_tagline' => 'Sinalização Vertical Industrial & Comunicação Visual',
                'hero_badge' => 'CONFORMIDADE DNIT · CONTRAN · ABNT NBR 14644',
                'hero_title' => 'Placas de Sinalização Vertical do Projeto à Implantação em Campo',
                'hero_subtitle' => 'Fabricamos placas rodoviárias e urbanas em ACM e aço galvanizado com películas refletivas de alta durabilidade, comunicação visual de grandes formatos e equipe própria de implantação em múltiplos estados do Brasil.',
                'hero_cta_primary' => 'Solicitar Orçamento Técnico',
                'hero_cta_secondary' => 'Falar no WhatsApp',
                'hero_stats' => [
                    ['value' => '100%', 'label' => 'Rastreabilidade por Código & Obra'],
                    ['value' => 'Multi-UF', 'label' => 'Expedição & Implantação Interestadual'],
                    ['value' => 'ABNT', 'label' => 'Películas Grau Técnico & Alta Intensidade'],
                    ['value' => 'Ágil', 'label' => 'Da Impressão Avulsa à Obra Completa'],
                ],
                'whatsapp_number' => '68999990000',
                'phone' => '(68) 3222-0000',
                'email' => 'comercial@sinal.com.br',
                'address' => 'Rio Branco — AC · Atendimento em todo o Brasil',
                'cnpj' => '00.000.000/0001-00',
                'feature_flags' => LandingSetting::DEFAULT_FEATURE_FLAGS,
                'published' => true,
            ]
        );

        if (LandingBlock::where('company_id', $company->id)->count() > 0) {
            return;
        }

        $blocks = [
            // Serviços
            ['service', 'Escopo C', 'Sinalização Vertical Completa + Implantação', 'Fabricação em ACM 3mm ou aço galvanizado, corte CNC, películas refletivas normatizadas, transporte e implantação ponto a ponto com relatório fotográfico.', ['tag' => 'Rodovias & Obras'], 1],
            ['service', 'Escopo B', 'Placas Prontas sob Medida', 'Produção de placas de regulamentação (R), advertência (A), indicação e obras prontas para expedição interestadual com conferência técnica.', ['tag' => 'Construtoras'], 2],
            ['service', 'Escopo A', 'Impressão Digital em Grandes Formatos', 'Impressão UV e solvente de alta definição em vinil refletivo, lonas, banners, adesivos e materiais técnicos para parceiros e revendas.', ['tag' => 'Somente Impressão'], 3],
            ['service', 'Visual', 'Comunicação Visual, Fachadas & Brindes', 'Fachadas em ACM, totens, letras caixa, envelopamento de frotas, placas corporativas e linha promocional completa.', ['tag' => 'Empresas'], 4],

            // Materiais
            ['material', 'Substrato', 'ACM 3mm Composto de Alumínio', 'Alta rigidez estrutural, leveza para transporte interestadual, resistência total à corrosão e acabamento impecável em corte CNC.', ['durability' => '7 a 10 anos', 'use' => 'Placas rodoviárias e fachadas'], 1],
            ['material', 'Refletivo', 'Película Grau Técnico Prismático (Tipo I / III)', 'Retrorrefletividade certificada ABNT NBR 14644 para visibilidade noturna superior em rodovias federais, estaduais e vias urbanas.', ['durability' => '7 a 10 anos', 'use' => 'Sinalização vertical normativa'], 2],
            ['material', 'Substrato', 'Chapa de Aço Galvanizado #16 / #18', 'Tratamento anticorrosivo e pintura eletrostática no verso, ideal para projetos de alta exigência estrutural em obras públicas.', ['durability' => '10+ anos', 'use' => 'Contratos DNIT / DER'], 3],

            // Processo
            ['step', '01', 'Envio do Projeto ou Planilha', 'Recebemos sua planilha de trechos/pontos (XLSX/CSV) ou especificações técnicas e associamos cada código ao nosso acervo normativo.', null, 1],
            ['step', '02', 'Orçamento & Aprovação Digital', 'Proposta transparente com versões preservadas e mockup digital revisado antes de ir para máquina.', null, 2],
            ['step', '03', 'Produção Industrial & Qualidade', 'Impressão UV, corte de precisão e inspeção de controle de qualidade com rastreabilidade por QR Code.', null, 3],
            ['step', '04', 'Expedição ou Implantação em Campo', 'Entrega com comprovante digital ou implantação ponto a ponto com checklist Antes/Durante/Depois e aceite final.', null, 4],

            // Portfólio
            ['portfolio', 'AC / RO', 'Lote Rodoviário BR-364 — Regulamentação e Advertência', 'Fornecimento combinado de placas octogonais R-1 em ACM 3mm com implantação no Acre e impressão técnica expedida para Rondônia.', ['scope' => 'Fabricação + Implantação'], 1],
            ['portfolio', 'Urbano', 'Sinalização Viária e Indicativa Municipal', 'Placas indicativas, postes galvanizados e controle de qualidade lote a lote com entrega fracionada por trecho.', ['scope' => 'Placa Pronta'], 2],

            // FAQ
            ['faq', 'Prazo', 'Vocês atendem obras fora do estado?', 'Sim. Produzimos e expedimos para múltiplos estados do Brasil e também atuamos com equipes de implantação em campo conforme o escopo contratado.', null, 1],
            ['faq', 'Escopo', 'Posso contratar somente a impressão ou apenas as placas sem instalação?', 'Sim. Trabalhamos nos formatos Somente Impressão, Placa Pronta e Placa com Implantação Completa, inclusive combinados dentro da mesma obra.', null, 2],
            ['faq', 'Projeto', 'Como envio uma lista grande de placas de um contrato?', 'Você pode enviar sua planilha XLSX/CSV diretamente para nossa equipe. Nosso sistema importa em lote, confere cada código e gera a folha de figuras para aprovação.', null, 3],
        ];

        foreach ($blocks as [$type, $badge, $title, $desc, $meta, $order]) {
            LandingBlock::create([
                'company_id' => $company->id,
                'section_type' => $type,
                'badge' => $badge,
                'title' => $title,
                'description' => $desc,
                'meta' => $meta,
                'sort_order' => $order,
                'active' => true,
            ]);
        }
    }
}
