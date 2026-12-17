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
        if (! $company) {
            return;
        }

        $setting = LandingSetting::firstOrCreate(
            ['company_id' => $company->id],
            [
                'brand_name' => 'SINAL',
                'brand_tagline' => 'Sinalização Horizontal & Vertical + Gráfica Industrial',
                'hero_badge' => 'CONFORMIDADE DNIT · CONTRAN · ABNT NBR 14644',
                'hero_title' => 'Placas de Sinalização Horizontal e Vertical do Projeto à Implantação em Campo',
                'hero_subtitle' => 'Fabricamos placas rodoviárias e urbanas em ACM e aço galvanizado com películas refletivas de alta durabilidade, executamos sinalização horizontal completa e possuímos equipe própria de implantação.',
                'hero_cta_primary' => 'Solicitar Orçamento Técnico',
                'hero_cta_secondary' => 'Falar no WhatsApp',
                'hero_stats' => [
                    ['value' => '100%', 'label' => 'Rastreabilidade por Código & Obra'],
                    ['value' => 'Multi-UF', 'label' => 'Expedição & Implantação Interestadual'],
                    ['value' => 'ABNT', 'label' => 'Películas Grau Técnico & Alta Intensidade'],
                    ['value' => 'Própria', 'label' => 'Fábrica & Parque Gráfico Integrados'],
                ],
                'home_content' => LandingSetting::DEFAULT_HOME_CONTENT,
                'grafica_content' => LandingSetting::DEFAULT_GRAFICA_CONTENT,
                'whatsapp_number' => '68999990000',
                'phone' => '(68) 3222-0000',
                'email' => 'comercial@sinalac.com.br',
                'address' => 'Rio Branco — AC · Atendimento em todo o Brasil',
                'cnpj' => '00.000.000/0001-00',
                'feature_flags' => LandingSetting::DEFAULT_FEATURE_FLAGS,
                'published' => true,
            ]
        );

        // Garante defaults de home_content e grafica_content em instalações já existentes
        $updates = [];
        if (empty($setting->home_content)) {
            $updates['home_content'] = LandingSetting::DEFAULT_HOME_CONTENT;
        }
        if (empty($setting->grafica_content)) {
            $updates['grafica_content'] = LandingSetting::DEFAULT_GRAFICA_CONTENT;
        }
        if (! empty($updates)) {
            $setting->update($updates);
        }

        // =========================================================================
        // 1. HERO SLIDES (3+ SLIDES POR PÁGINA — GERENCIÁVEIS NO CMS)
        // =========================================================================
        $heroSlides = [
            // HOME (/) — passa tanto Sinalização quanto Gráfica
            [
                'home', 'hero_slide',
                'INDÚSTRIA INTEGRADA · SINALIZAÇÃO & GRÁFICA',
                'Sinalização Viária e Gráfica Industrial sob o Mesmo Teto',
                'Produzimos o próprio material com controle rigoroso de qualidade: da sinalização horizontal e vertical normatizada DNIT/ABNT até impressão UV de grandes formatos, fachadas em ACM e frotas.',
                'images/landing/hero-signage.jpg',
                ['cta_label' => 'Explorar Sinalização →', 'cta_url' => '/sinalizacao', 'cta_secondary_label' => 'Explorar Gráfica →', 'cta_secondary_url' => '/grafica'],
                1,
            ],
            [
                'home', 'hero_slide',
                'DIVISÃO 01 · HORIZONTAL & VERTICAL',
                'Sinalização Horizontal e Vertical de Alta Performance',
                'Placas em ACM 3mm e aço galvanizado com películas refletivas ABNT NBR 14644, pintura viária termoplástica e acrílica, tachas refletivas e equipe própria de implantação em rodovias e áreas urbanas.',
                'images/landing/horizontal-signage.jpg',
                ['cta_label' => 'Conhecer Sinalização →', 'cta_url' => '/sinalizacao', 'cta_secondary_label' => 'Solicitar Orçamento', 'cta_secondary_url' => '#contato'],
                2,
            ],
            [
                'home', 'hero_slide',
                'DIVISÃO 02 · PARQUE GRÁFICO PRÓPRIO',
                'Gráfica Industrial, Grandes Formatos & Fachadas em ACM',
                'Impressão digital UV e solvente em alta definição, corte CNC de precisão, fachadas corporativas, letras caixa, envelopamento de frotas, totens, banners e materiais promocionais.',
                'images/landing/grafica-hero.jpg',
                ['cta_label' => 'Conhecer Gráfica →', 'cta_url' => '/grafica', 'cta_secondary_label' => 'Solicitar Orçamento', 'cta_secondary_url' => '#contato'],
                3,
            ],

            // SINALIZAÇÃO (/sinalizacao)
            [
                'sinalizacao', 'hero_slide',
                'CONFORMIDADE DNIT · CONTRAN · ABNT NBR 14644',
                'Placas de Sinalização Vertical do Projeto à Implantação em Campo',
                'Fabricação própria em ACM 3mm e aço galvanizado #16/#18 com películas refletivas Tipo I, III e X, corte CNC e rastreabilidade completa por trecho e estaca.',
                'images/landing/hero-signage.jpg',
                ['cta_label' => 'Solicitar Orçamento Técnico', 'cta_url' => '#contato', 'cta_secondary_label' => 'Simulador Dia/Noite', 'cta_secondary_url' => '#refletividade'],
                1,
            ],
            [
                'sinalizacao', 'hero_slide',
                'DEMARCAÇÃO VIÁRIA · RODOVIAS & ESTACIONAMENTOS',
                'Sinalização Horizontal de Alta Durabilidade e Visibilidade',
                'Execução de pintura viária acrílica e termoplástica com microesferas de vidro, faixas de pedestres, legendas no pavimento, lombadas, tachas e tachões refletivos.',
                'images/landing/horizontal-signage.jpg',
                ['cta_label' => 'Orçar Sinalização Horizontal', 'cta_url' => '#contato', 'cta_secondary_label' => 'Ver Escopos', 'cta_secondary_url' => '#solucoes'],
                2,
            ],
            [
                'sinalizacao', 'hero_slide',
                'EQUIPE PRÓPRIA · EXPEDIÇÃO MULTI-UF',
                'Implantação Ponto a Ponto com Relatório Fotográfico e Aceite',
                'Da importação da planilha de projeto à placa instalada na rodovia com postes galvanizados, conferência de qualidade lote a lote e entrega documentada.',
                'images/landing/field-highway.jpg',
                ['cta_label' => 'Falar com Engenharia', 'cta_url' => '#contato', 'cta_secondary_label' => 'Ver Processo', 'cta_secondary_url' => '#processo'],
                3,
            ],

            // GRÁFICA (/grafica)
            [
                'grafica', 'hero_slide',
                'PARQUE GRÁFICO PRÓPRIO · IMPRESSÃO UV & SOLVENTE',
                'Impressão Digital em Grandes Formatos com Qualidade Industrial',
                'Alta definição e fidelidade de cor em vinis refletivos, adesivos poliméricos, lonas frontlight/backlight, banners e materiais técnicos para empresas, obras e revendas.',
                'images/landing/grafica-hero.jpg',
                ['cta_label' => 'Solicitar Orçamento Gráfico', 'cta_url' => '#contato', 'cta_secondary_label' => 'Ver Serviços Gráficos', 'cta_secondary_url' => '#solucoes'],
                1,
            ],
            [
                'grafica', 'hero_slide',
                'ARQUITETURA VISUAL · CORTE CNC DE PRECISÃO',
                'Fachadas em ACM, Letras Caixa Iluminadas & Totens Corporativos',
                'Projetamos, fresamos em router CNC e instalamos fachadas comerciais em ACM, totens de entrada, placas internas e comunicação visual completa de alto padrão.',
                'images/landing/grafica-fachada.jpg',
                ['cta_label' => 'Orçar Fachada ou Totem', 'cta_url' => '#contato', 'cta_secondary_label' => 'Ver Tecnologia', 'cta_secondary_url' => '#engenharia'],
                2,
            ],
            [
                'grafica', 'hero_slide',
                'IDENTIDADE MÓVEL · PRODUÇÃO EM ESCALA',
                'Envelopamento de Frotas, Adesivação & Linha Corporativa',
                'Padronize sua frota comercial com adesivos de alta durabilidade e laminação UV, além de placas internas, brindes corporativos e impressos sob medida.',
                'images/landing/factory-precision.jpg',
                ['cta_label' => 'Solicitar Proposta', 'cta_url' => '#contato', 'cta_secondary_label' => 'Como Funciona', 'cta_secondary_url' => '#processo'],
                3,
            ],
        ];

        foreach ($heroSlides as [$pageKey, $type, $badge, $title, $desc, $imagePath, $meta, $order]) {
            if (! LandingBlock::where('company_id', $company->id)->where('page_key', $pageKey)->where('section_type', $type)->where('sort_order', $order)->exists()) {
                LandingBlock::create([
                    'company_id' => $company->id,
                    'page_key' => $pageKey,
                    'section_type' => $type,
                    'badge' => $badge,
                    'title' => $title,
                    'description' => $desc,
                    'image_path' => $imagePath,
                    'meta' => $meta,
                    'sort_order' => $order,
                    'active' => true,
                ]);
            }
        }

        // =========================================================================
        // 2. BLOCOS DA PÁGINA PRINCIPAL (HOME)
        // =========================================================================
        if (! LandingBlock::where('company_id', $company->id)->where('page_key', 'home')->where('section_type', 'service')->exists()) {
            $homeBlocks = [
                ['home', 'service', 'Integração Total', 'Fabricação Própria sem Intermediários', 'Produzimos as chapas, películas, impressões e estruturas internamente — reduzindo custo, prazo e risco de retrabalho.', ['tag' => 'Prazo Real'], 1],
                ['home', 'service', 'Normas Oficiais', 'Conformidade DNIT, CONTRAN e ABNT', 'Materiais certificados com rastreabilidade lote a lote para rodovias, prefeituras, construtoras e indústrias.', ['tag' => 'Certificação'], 2],
                ['home', 'service', 'Atendimento Completo', 'Do Adesivo Avulso à Rodovia Sinalizada', 'Atendemos desde impressões gráficas sob demanda até grandes lotes de sinalização horizontal e vertical com implantação.', ['tag' => 'Escala'], 3],
                ['home', 'service', 'Acompanhamento', 'Aprovação Digital & Rastreamento Online', 'Você aprova o layout pelo celular com segurança e acompanha cada etapa da produção até a entrega final.', ['tag' => 'Transparência'], 4],
            ];
            foreach ($homeBlocks as [$pageKey, $type, $badge, $title, $desc, $meta, $order]) {
                LandingBlock::create([
                    'company_id' => $company->id,
                    'page_key' => $pageKey,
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

        // =========================================================================
        // 3. BLOCOS DA PÁGINA SINALIZAÇÃO (HORIZONTAL + VERTICAL)
        // =========================================================================
        if (! LandingBlock::where('company_id', $company->id)->where('page_key', 'sinalizacao')->where('section_type', 'service')->exists()) {
            $signageBlocks = [
                // Serviços
                ['sinalizacao', 'service', 'Vertical + Campo', 'Sinalização Vertical Completa + Implantação', 'Fabricação em ACM 3mm ou aço galvanizado, corte CNC, películas refletivas normatizadas, transporte e implantação ponto a ponto com relatório fotográfico.', ['tag' => 'Rodovias & Obras'], 1],
                ['sinalizacao', 'service', 'Horizontal', 'Sinalização Horizontal & Demarcação Viária', 'Pintura viária acrílica e termoplástica com microesferas refletivas, faixas de pedestres, eixos, bordos, estacionamentos, tachas e tachões.', ['tag' => 'Pavimento'], 2],
                ['sinalizacao', 'service', 'Placa Pronta', 'Placas Rodoviárias & Urbanas sob Medida', 'Produção de placas de regulamentação (R), advertência (A), indicação (I) e obras prontas para expedição interestadual com conferência técnica.', ['tag' => 'Construtoras'], 3],
                ['sinalizacao', 'service', 'Industrial NR-26', 'Sinalização de Segurança Industrial & Pátios', 'Placas normativas de segurança do trabalho, rotas de fuga, demarcação de piso fabril e sinalização de galpões logísticos.', ['tag' => 'Indústrias'], 4],

                // Materiais
                ['sinalizacao', 'material', 'Substrato', 'ACM 3mm Composto de Alumínio', 'Alta rigidez estrutural, leveza para transporte interestadual, resistência total à corrosão e acabamento impecável em corte CNC.', ['durability' => '7 a 10 anos', 'use' => 'Placas rodoviárias e urbanas'], 1],
                ['sinalizacao', 'material', 'Refletivo', 'Película Grau Técnico Prismático (Tipo I / III / X)', 'Retrorrefletividade certificada ABNT NBR 14644 para visibilidade noturna superior em rodovias federais, estaduais e vias urbanas.', ['durability' => '7 a 10 anos', 'use' => 'Sinalização vertical normativa'], 2],
                ['sinalizacao', 'material', 'Horizontal', 'Tinta Viária Acrílica / Termoplástica + Microesferas', 'Alta resistência à abrasão de tráfego pesado, secagem rápida e excelente retrorrefletância noturna em rodovias e pátios.', ['durability' => '2 a 5 anos', 'use' => 'Faixas e demarcação horizontal'], 3],

                // Processo
                ['sinalizacao', 'step', '01', 'Envio do Projeto ou Planilha', 'Recebemos sua planilha de trechos/pontos (XLSX/CSV) ou especificações técnicas e associamos cada código ao nosso acervo normativo.', null, 1],
                ['sinalizacao', 'step', '02', 'Orçamento & Aprovação Digital', 'Proposta transparente com versões preservadas e mockup digital revisado antes de ir para máquina.', null, 2],
                ['sinalizacao', 'step', '03', 'Produção Industrial & Qualidade', 'Impressão UV, corte de precisão e inspeção de controle de qualidade com rastreabilidade por QR Code.', null, 3],
                ['sinalizacao', 'step', '04', 'Expedição ou Implantação em Campo', 'Entrega com comprovante digital ou implantação ponto a ponto (vertical e horizontal) com relatório fotográfico e aceite final.', null, 4],

                // Portfólio
                ['sinalizacao', 'portfolio', 'AC / RO', 'Lote Rodoviário BR-364 — Regulamentação e Advertência', 'Fornecimento combinado de placas octogonais R-1 em ACM 3mm com implantação no Acre e expedição técnica para Rondônia.', ['scope' => 'Vertical + Implantação'], 1],
                ['sinalizacao', 'portfolio', 'Urbano', 'Demarcação Horizontal & Sinalização Viária Municipal', 'Pintura de faixas, implantação de tachões refletivos, placas indicativas e postes galvanizados com controle lote a lote.', ['scope' => 'Horizontal + Vertical'], 2],

                // FAQ
                ['sinalizacao', 'faq', 'Horizontal & Vertical', 'Vocês executam tanto a sinalização vertical quanto a horizontal?', 'Sim. Fabricamos todas as placas e suportes em nossa fábrica própria e executamos a pintura viária horizontal, faixas, tachas e implantação completa em campo.', null, 1],
                ['sinalizacao', 'faq', 'Abrangência', 'Vocês atendem obras fora do estado?', 'Sim. Produzimos e expedimos para múltiplos estados do Brasil e também atuamos com equipes de implantação em campo conforme o escopo contratado.', null, 2],
                ['sinalizacao', 'faq', 'Projeto', 'Como envio uma lista grande de placas de um contrato?', 'Você pode enviar sua planilha XLSX/CSV diretamente para nossa equipe. Nosso sistema importa em lote, confere cada código e gera a folha de figuras para aprovação.', null, 3],
            ];

            foreach ($signageBlocks as [$pageKey, $type, $badge, $title, $desc, $meta, $order]) {
                LandingBlock::create([
                    'company_id' => $company->id,
                    'page_key' => $pageKey,
                    'section_type' => $type,
                    'badge' => $badge,
                    'title' => $title,
                    'description' => $desc,
                    'meta' => $meta,
                    'sort_order' => $order,
                    'active' => true,
                ]);
            }
        } else {
            // Garante que instalações existentes também tenham o card de Sinalização Horizontal
            if (! LandingBlock::where('company_id', $company->id)->where('page_key', 'sinalizacao')->where('section_type', 'service')->where('title', 'like', '%Horizontal%')->exists()) {
                LandingBlock::create([
                    'company_id' => $company->id,
                    'page_key' => 'sinalizacao',
                    'section_type' => 'service',
                    'badge' => 'Horizontal',
                    'title' => 'Sinalização Horizontal & Demarcação Viária',
                    'description' => 'Pintura viária acrílica e termoplástica com microesferas refletivas, faixas de pedestres, eixos, bordos, estacionamentos, tachas e tachões.',
                    'meta' => ['tag' => 'Pavimento'],
                    'sort_order' => 2,
                    'active' => true,
                ]);
            }
        }

        // =========================================================================
        // 4. BLOCOS DA PÁGINA GRÁFICA (/grafica)
        // =========================================================================
        if (! LandingBlock::where('company_id', $company->id)->where('page_key', 'grafica')->where('section_type', 'service')->exists()) {
            $graficaBlocks = [
                // Serviços Gráficos
                ['grafica', 'service', 'Grandes Formatos', 'Impressão Digital UV & Solvente', 'Impressão de altíssima definição em lonas front/back, vinis adesivos, perfurados, tecidos e substratos rígidos com proteção contra sol e chuva.', ['tag' => 'Alta Definição'], 1],
                ['grafica', 'service', 'Arquitetura Visual', 'Fachadas em ACM, Letras Caixa & Totens', 'Revestimento em alumínio composto (ACM), fresagem CNC, letras caixa em acrílico/aço escovado com iluminação LED e totens corporativos.', ['tag' => 'Fachadas'], 2],
                ['grafica', 'service', 'Frotas', 'Envelopamento de Frotas & Veículos', 'Personalização parcial ou total de carros, vans, caminhões e máquinas pesadas com vinil polimérico/cast e laminação protetora UV.', ['tag' => 'Frotas'], 3],
                ['grafica', 'service', 'Corporativo', 'Banners, Adesivos, Placas & Brindes', 'Banners com acabamento, etiquetas e adesivos recortados, placas de inauguração, sinalização interna de escritórios e brindes promocionais.', ['tag' => 'Empresas & Eventos'], 4],

                // Tecnologia & Materiais
                ['grafica', 'material', 'Impressão', 'Impressoras Industriais UV & Eco-Solvente', 'Cabeças de impressão de alta precisão com gerenciamento de cor calibrado, cores vivas e secagem instantânea para prazos curtos.', ['durability' => '3 a 5 anos externo', 'use' => 'Lonas, vinis e placas rígidas'], 1],
                ['grafica', 'material', 'Acabamento', 'Router CNC & Plotter de Recorte Eletrônico', 'Corte milimétrico em ACM, acrílico, PVC expandido, PS e recorte eletrônico de contorno em adesivos e películas especiais.', ['durability' => 'Precisão 0,1mm', 'use' => 'Letras caixa, fachadas e rótulos'], 2],
                ['grafica', 'material', 'Substratos', 'Vinis Poliméricos, Cast & Laminação UV', 'Insumos de linha profissional com cola acrílica solvente que não descola, não encolhe e resiste ao clima amazônico.', ['durability' => '5 a 7 anos', 'use' => 'Frotas, vitrines e painéis'], 3],

                // Processo Gráfico
                ['grafica', 'step', '01', 'Briefing & Medidas', 'Entendemos seu objetivo, medidas do espaço/frota ou recebemos sua arte pronta para conferência técnica de pré-impressão.', null, 1],
                ['grafica', 'step', '02', 'Criação & Aprovação Online', 'Nossa equipe de design prepara o mockup fiel e você aprova pelo celular com 1 clique antes de rodar na máquina.', null, 2],
                ['grafica', 'step', '03', 'Impressão & Acabamento CNC', 'Produção no nosso parque gráfico com controle de cor, laminação, solda eletrônica, ilhós ou fresagem CNC.', null, 3],
                ['grafica', 'step', '04', 'Entrega ou Instalação Profissional', 'Retirada rápida, envio para todo o estado ou aplicação no local com equipe treinada em fachadas e frotas.', null, 4],

                // Cases Gráficos
                ['grafica', 'portfolio', 'Fachada ACM', 'Fachada Corporativa em ACM + Letra Caixa LED', 'Revestimento completo em ACM preto fosco com recorte CNC e letras caixa iluminadas de alto impacto noturno.', ['scope' => 'Projeto + Instalação'], 1],
                ['grafica', 'portfolio', 'Frota Comercial', 'Padronização Visual de Frota Operacional (18 Veículos)', 'Impressão digital UV com laminação protetora e aplicação técnica em utilitários e caminhões de obra.', ['scope' => 'Impressão + Aplicação'], 2],

                // FAQ Gráfica
                ['grafica', 'faq', 'Arte', 'Não tenho a arte pronta, vocês criam o layout?', 'Sim! Nossa equipe interna de design cria o layout completo da sua fachada, banner, adesivo ou frota e envia o mockup online para você aprovar antes da impressão.', null, 1],
                ['grafica', 'faq', 'Revenda', 'Vocês fazem somente a impressão para parceiros e agências?', 'Sim. Atendemos tanto empresas finais (com instalação completa) quanto agências, arquitetos e revendas no formato somente impressão/corte CNC.', null, 2],
                ['grafica', 'faq', 'Durabilidade', 'Os adesivos e lonas resistem ao sol forte e chuva?', 'Sim. Trabalhamos com tintas de alta proteção UV, vinis poliméricos/cast e laminação protetora específicos para exposição externa intensa.', null, 3],
            ];

            foreach ($graficaBlocks as [$pageKey, $type, $badge, $title, $desc, $meta, $order]) {
                LandingBlock::create([
                    'company_id' => $company->id,
                    'page_key' => $pageKey,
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

        // =========================================================================
        // 5. GALERIAS FOTOGRÁFICAS PREMIUM (SINALIZAÇÃO & GRÁFICA)
        // =========================================================================
        $gallerySeeds = [
            // Galeria Sinalização (/sinalizacao)
            [
                'sinalizacao', 'Vertical', 'Lote Rodoviário BR-364 — Placas Refletivas ACM',
                'Fabricação própria de placas de regulamentação e advertência em ACM 3mm com película prismática ABNT NBR 14644 e implantação completa.',
                'images/landing/hero-signage.jpg', ['location' => 'AC / RO · DNIT'], 1,
            ],
            [
                'sinalizacao', 'Horizontal', 'Demarcação Horizontal & Tachas Refletivas em Rodovia',
                'Pintura viária termoplástica e acrílica com microesferas de vidro de alta retrorrefletância e instalação de tachas bidirecionais.',
                'images/landing/horizontal-signage.jpg', ['location' => 'Rodovias & Vias Urbanas'], 2,
            ],
            [
                'sinalizacao', 'Implantação', 'Implantação Viária Ponto a Ponto com Equipe Própria',
                'Fixação em postes galvanizados com conferência técnica, controle lote a lote e relatório fotográfico Antes/Durante/Depois.',
                'images/landing/field-highway.jpg', ['location' => 'Multi-UF'], 3,
            ],
            [
                'sinalizacao', 'Fábrica', 'Corte CNC & Aplicação Industrial de Películas Refletivas',
                'Controle dimensional rigoroso na nossa linha fabril garantindo padrão oficial de cores, medidas e acabamento sem bolhas.',
                'images/landing/factory-precision.jpg', ['location' => 'Fábrica SINAL'], 4,
            ],

            // Galeria Gráfica (/grafica)
            [
                'grafica', 'Impressão UV', 'Impressão Digital Grandes Formatos em Alta Definição',
                'Produção em impressoras industriais UV e eco-solvente com fidelidade de cor e resistência ao clima externo.',
                'images/landing/grafica-hero.jpg', ['location' => 'Parque Gráfico SINAL'], 1,
            ],
            [
                'grafica', 'Fachadas ACM', 'Fachada Corporativa em ACM + Letras Caixa & Frota',
                'Revestimento em ACM fresado em router CNC, emblema iluminado e padronização visual de frota comercial.',
                'images/landing/grafica-fachada.jpg', ['location' => 'Arquitetura Visual'], 2,
            ],
            [
                'grafica', 'Acabamento CNC', 'Corte Eletrônico, Router CNC & Controle de Qualidade',
                'Precisão milimétrica em ACM, acrílico, PVC expandido e adesivos recortados para marcas, obras e revendas.',
                'images/landing/factory-precision.jpg', ['location' => 'Linha Industrial'], 3,
            ],
            [
                'grafica', 'Frotas', 'Comunicação Visual para Obras, Frotas e Grandes Lotes',
                'Sinalização corporativa integrada com vinis poliméricos/cast e laminação protetora UV de longa durabilidade.',
                'images/landing/field-highway.jpg', ['location' => 'Empresas & Frotas'], 4,
            ],
        ];

        foreach ($gallerySeeds as [$pageKey, $badge, $title, $desc, $imagePath, $meta, $order]) {
            if (! LandingBlock::where('company_id', $company->id)->where('page_key', $pageKey)->where('section_type', 'gallery')->where('sort_order', $order)->exists()) {
                LandingBlock::create([
                    'company_id' => $company->id,
                    'page_key' => $pageKey,
                    'section_type' => 'gallery',
                    'badge' => $badge,
                    'title' => $title,
                    'description' => $desc,
                    'image_path' => $imagePath,
                    'meta' => $meta,
                    'sort_order' => $order,
                    'active' => true,
                ]);
            }
        }
    }
}
