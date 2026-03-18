-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Tempo de geração: 18/03/2026 às 13:48
-- Versão do servidor: 8.0.45-36
-- Versão do PHP: 8.3.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `fran0352_gestao_interna`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `cache`
--

CREATE TABLE `cache` (
  `key` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `catalog_items`
--

CREATE TABLE `catalog_items` (
  `id` bigint UNSIGNED NOT NULL,
  `category_id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `dimensions` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `materials` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `finish` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estimated_weight` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `application` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `catalog_items`
--

INSERT INTO `catalog_items` (`id`, `category_id`, `name`, `description`, `dimensions`, `materials`, `finish`, `estimated_weight`, `application`, `created_at`, `updated_at`) VALUES
(1, 1, 'Caneta Plastica', 'Caneta esferografica simples', '14cm', 'Plastico ABS', 'Tampografia', '0.01kg/un', '500', '2026-02-24 22:10:15', '2026-02-24 22:10:15'),
(2, 1, 'Caneca de Ceramica', 'Caneca para cafe/cha', '325ml', 'Ceramica', 'Sublimacao', '0.35kg/un', '12', '2026-02-24 22:10:15', '2026-02-24 22:10:15'),
(3, 1, 'Chaveiro Metal', 'Chaveiro personalizado', '3x5cm', 'Zamac (Metal)', 'Gravacao a Laser', '0.03kg/un', '100', '2026-02-24 22:10:15', '2026-02-24 22:10:15'),
(4, 1, 'Squeeze de Aluminio', 'Garrafa para agua', '500ml', 'Aluminio', 'Silk Screen', '0.15kg/un', '50', '2026-02-24 22:10:15', '2026-02-24 22:10:15'),
(5, 1, 'Pen Drive', 'Memoria USB personalizada', '2x6cm', 'Metal e Plastico', 'Gravacao a Laser', '0.02kg/un', '50', '2026-02-24 22:10:15', '2026-02-24 22:10:15'),
(6, 1, 'Agenda Diaria', 'Agenda para anotacoes', '15x21cm', 'Capa Dura e Papel Offset', 'Hot Stamping', '0.4kg/un', '30', '2026-02-24 22:10:15', '2026-02-24 22:10:15'),
(7, 1, 'Mouse Pad', 'Mouse pad personalizado', '19x23cm', 'Neoprene e Tecido', 'Sublimacao', '0.05kg/un', '50', '2026-02-24 22:10:15', '2026-02-24 22:10:15'),
(8, 1, 'Guarda-chuva', 'Guarda-chuva automatico', '120cm aberto', 'Poliester e Metal', 'Silk Screen', '0.45kg/un', '20', '2026-02-24 22:10:15', '2026-02-24 22:10:15'),
(9, 1, 'Kit Churrasco', 'Conjunto de faca e garfo em estojo', '35x15cm', 'Inox e Madeira', 'Gravacao a Laser', '0.8kg/un', '10', '2026-02-24 22:10:15', '2026-02-24 22:10:15'),
(10, 1, 'Power Bank', 'Carregador portatil', '10x6cm', 'Plastico e Litio', 'Impressao Digital UV', '0.2kg/un', '20', '2026-02-24 22:10:15', '2026-02-24 22:10:15'),
(11, 2, 'Banner Lona', 'Banner em lona com acabamento em bastao e corda', '80x120cm', 'Lona 440g', 'Bastao e Corda', '0.5kg', 'Eventos e Promocoes', '2026-02-24 22:10:15', '2026-02-24 22:10:15'),
(12, 2, 'Placa de Sinalizacao', 'Placa em PVC para sinalizacao interna', '40x60cm', 'PVC 2mm', 'Adesivo Vinil', '0.3kg', 'Sinalizacao de Ambientes', '2026-02-24 22:10:15', '2026-02-24 22:10:15'),
(13, 2, 'Fachada ACM', 'Painel para fachada de loja em ACM', '300x100cm', 'Aluminio Composto (ACM)', 'Pintura Automotiva', '15kg', 'Identificacao Comercial', '2026-02-24 22:10:15', '2026-02-24 22:10:15'),
(14, 2, 'Totem Expositor', 'Totem vertical para PDV', '60x180cm', 'MDF 15mm', 'Laminacao Fosca', '10kg', 'Pontos de Venda', '2026-02-24 22:10:15', '2026-02-24 22:10:15'),
(15, 2, 'Adesivo de Vitrine', 'Adesivo vinilico para decoracao de vidros', 'Variavel', 'Vinil Monomerico', 'Recorte Eletronico', '0.1kg/m2', 'Decoracao e Promocao', '2026-02-24 22:10:15', '2026-02-24 22:10:15'),
(16, 2, 'Letra Caixa', 'Letras individuais em relevo', 'Altura 30cm', 'Aco Galvanizado', 'Pintura Epoxi', '2kg/letra', 'Logotipos em Fachadas', '2026-02-24 22:10:15', '2026-02-24 22:10:15'),
(17, 2, 'Display de Balcao', 'Display pequeno para balcao de atendimento', '20x30cm', 'Acrilico 3mm', 'Dobra a Quente', '0.2kg', 'Exposicao de Produtos', '2026-02-24 22:10:15', '2026-02-24 22:10:15'),
(18, 2, 'Painel Backlight', 'Painel com iluminacao interna', '120x80cm', 'Estrutura Metalica e Lona Translucida', 'Iluminacao LED', '8kg', 'Publicidade Noturna', '2026-02-24 22:10:15', '2026-02-24 22:10:15'),
(19, 2, 'Cavalete de Calcada', 'Cavalete metalico com duas faces', '60x90cm', 'Ferro e Chapa Galvanizada', 'Pintura e Adesivo', '5kg', 'Promocao de Rua', '2026-02-24 22:10:15', '2026-02-24 22:10:15'),
(20, 2, 'Placa de Obra', 'Placa de identificacao de engenharia', '200x100cm', 'Chapa Galvanizada', 'Adesivo Impresso', '7kg', 'Canteiros de Obras', '2026-02-24 22:10:15', '2026-02-24 22:10:15'),
(21, 3, 'Cartao de Visita', 'Cartao de visita personalizado', '9x5cm', 'Couche 300g', 'Verniz Localizado e BOPP Fosco', '1.5kg/1000un', '1000', '2026-02-24 22:10:15', '2026-02-24 22:10:15'),
(22, 3, 'Panfleto/Flyer', 'Panfleto para divulgacao em massa', '10x15cm', 'Couche 90g', 'Sem Acabamento', '3kg/2500un', '2500', '2026-02-24 22:10:15', '2026-02-24 22:10:15'),
(23, 3, 'Folder 2 Dobras', 'Folder informativo com duas dobras', '21x29.7cm (A4)', 'Couche 150g', 'Dobra e Vinco', '2kg/500un', '500', '2026-02-24 22:10:15', '2026-02-24 22:10:15'),
(24, 3, 'Papel Timbrado', 'Papel para correspondencia oficial', '21x29.7cm (A4)', 'Sulfite 90g', 'Sem Acabamento', '4.5kg/1000un', '1000', '2026-02-24 22:10:15', '2026-02-24 22:10:15'),
(25, 3, 'Envelope Saco', 'Envelope para documentos A4', '24x34cm', 'Offset 120g', 'Colagem Lateral', '12kg/500un', '500', '2026-02-24 22:10:15', '2026-02-24 22:10:15'),
(26, 3, 'Pasta com Orelha', 'Pasta para apresentacao de propostas', '22x31cm', 'Supremo 250g', 'Verniz Total e Vinco', '8kg/250un', '250', '2026-02-24 22:10:15', '2026-02-24 22:10:15'),
(27, 3, 'Bloco de Notas', 'Bloco com folhas destacaveis', '10x14cm', 'Offset 75g', 'Blocagem e Capa', '5kg/50un', '50', '2026-02-24 22:10:15', '2026-02-24 22:10:15'),
(28, 3, 'Calendario de Mesa', 'Calendario para escritorio', '15x20cm', 'Couche 250g', 'Wire-o e Base em Papel Cartao', '3kg/100un', '100', '2026-02-24 22:10:15', '2026-02-24 22:10:15'),
(29, 3, 'Cardapio', 'Cardapio para restaurante', '21x29.7cm (A4)', 'Couche 300g', 'Laminacao Rigida', '5kg/20un', '20', '2026-02-24 22:10:15', '2026-02-24 22:10:15'),
(30, 3, 'Adesivo Redondo', 'Etiqueta adesiva circular', '5x5cm', 'Papel Adesivo', 'Meio Corte', '0.5kg/1000un', '1000', '2026-02-24 22:10:15', '2026-02-24 22:10:15'),
(31, 4, 'Camiseta Algodao', 'Camiseta personalizada em serigrafia', 'P ao GG', 'Algodao Fio 30.1', 'Tinta a Base de Agua', '0.2kg/un', 'Uniformes e Eventos', '2026-02-24 22:10:15', '2026-02-24 22:10:15'),
(32, 4, 'Ecobag', 'Sacola ecologica personalizada', '35x40cm', 'Algodao Cru', 'Tinta Plastisol', '0.1kg/un', 'Brindes Sustentaveis', '2026-02-24 22:10:16', '2026-02-24 22:10:16'),
(33, 4, 'Uniforme Profissional', 'Camisa polo para empresas', 'P ao EXG', 'Piquet (50% Algodao / 50% Poliester)', 'Tinta Vinilica', '0.3kg/un', 'Identificacao de Equipe', '2026-02-24 22:10:16', '2026-02-24 22:10:16'),
(34, 4, 'Moletom Canguru', 'Moletom com capuz e bolso', 'P ao GG', 'Moletom PA', 'Tinta Relevo', '0.6kg/un', 'Moda e Uniformes de Inverno', '2026-02-24 22:10:16', '2026-02-24 22:10:16'),
(35, 4, 'Sacola Plastica', 'Sacola para lojas personalizada', '30x40cm', 'Polietileno', 'Tinta Solvente', '5kg/500un', 'Embalagem Comercial', '2026-02-24 22:10:16', '2026-02-24 22:10:16'),
(36, 4, 'Adesivo Vinil', 'Adesivo para recorte ou fundo', 'Variavel', 'Vinil PVC', 'Tinta UV', '0.1kg/m2', 'Sinalizacao e Decoracao', '2026-02-24 22:10:16', '2026-02-24 22:10:16'),
(37, 4, 'Placa de Polionda', 'Placa leve para sinalizacao temporaria', '50x70cm', 'Polipropileno Alveolar', 'Tinta Vinilica', '0.2kg/un', 'Imobiliarias e Eventos', '2026-02-24 22:10:16', '2026-02-24 22:10:16'),
(38, 4, 'Copo Long Drink', 'Copo plastico para festas', '350ml', 'Poliestireno (PS)', 'Tinta Epoxi', '0.05kg/un', 'Festas e Eventos', '2026-02-24 22:10:16', '2026-02-24 22:10:16'),
(39, 4, 'Abada', 'Camiseta regata para carnaval/eventos', 'Tamanho Unico', 'Helanca Light', 'Tinta Sublimatica/Serigrafica', '0.15kg/un', 'Carnaval e Micaretas', '2026-02-24 22:10:16', '2026-02-24 22:10:16'),
(40, 4, 'Pasta PVC', 'Pasta para documentos em plastico', '23x33cm', 'PVC Cristal', 'Tinta Vinilica', '0.1kg/un', 'Organizacao de Escritorio', '2026-02-24 22:10:16', '2026-02-24 22:10:16');

-- --------------------------------------------------------

--
-- Estrutura para tabela `categories`
--

CREATE TABLE `categories` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES
(1, 'Brindes', 'brindes', '2026-02-24 22:10:15', '2026-02-24 22:10:15'),
(2, 'Comunicação Visual', 'comunicacao-visual', '2026-02-24 22:10:15', '2026-02-24 22:10:15'),
(3, 'Impressos', 'impressos', '2026-02-24 22:10:15', '2026-02-24 22:10:15'),
(4, 'Serigrafia', 'serigrafia', '2026-02-24 22:10:15', '2026-02-24 22:10:15');

-- --------------------------------------------------------

--
-- Estrutura para tabela `customers`
--

CREATE TABLE `customers` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `contact_person` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `document` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `customers`
--

INSERT INTO `customers` (`id`, `name`, `contact_person`, `email`, `phone`, `document`, `address`, `created_at`, `updated_at`) VALUES
(1, 'GERSON CORREIA LIMA NETO', 'GERSON', 'gersoncorreia12@gmail.com', '68999833400', '93695683287', 'Rua Santa Cataria, nº 71, Xavier maia', '2026-02-25 00:51:46', '2026-02-25 00:51:46');

-- --------------------------------------------------------

--
-- Estrutura para tabela `customer_addresses`
--

CREATE TABLE `customer_addresses` (
  `id` bigint UNSIGNED NOT NULL,
  `customer_id` bigint UNSIGNED NOT NULL,
  `label` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Principal',
  `cep` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `street` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `number` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `neighborhood` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `state` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `complement` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `customer_addresses`
--

INSERT INTO `customer_addresses` (`id`, `customer_id`, `label`, `cep`, `street`, `number`, `neighborhood`, `city`, `state`, `complement`, `created_at`, `updated_at`) VALUES
(1, 1, 'Principal', '69903-064', 'Santa Catarina', '71', 'Xavier Maia', 'RIO BRANCO', 'AC', '', '2026-02-25 08:33:28', '2026-02-25 08:33:28'),
(2, 1, 'Correspondência', '69900-000', 'Aljava', '123', 'Xavier Maia', 'RIO BRANCO', 'AC', '', '2026-02-25 08:33:28', '2026-02-25 08:33:28');

-- --------------------------------------------------------

--
-- Estrutura para tabela `departments`
--

CREATE TABLE `departments` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `departments`
--

INSERT INTO `departments` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Administração', '2026-02-23 20:50:06', '2026-02-23 20:50:06'),
(2, 'Vendas', '2026-02-23 20:50:06', '2026-02-23 20:50:06'),
(3, 'Arte', '2026-02-23 20:50:06', '2026-02-23 20:50:06'),
(4, 'Produção', '2026-02-23 20:50:06', '2026-02-23 20:50:06'),
(5, 'Gerência', '2026-02-23 20:50:06', '2026-02-23 20:50:06');

-- --------------------------------------------------------

--
-- Estrutura para tabela `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_02_23_154358_create_departments_table', 1),
(5, '2026_02_23_154359_create_profiles_table', 1),
(6, '2026_02_23_154359_create_service_types_table', 1),
(7, '2026_02_23_154400_add_custom_fields_to_users_table', 1),
(8, '2026_02_23_154401_create_os_history_table', 1),
(9, '2026_02_23_154401_create_service_orders_table', 1),
(10, '2026_02_23_154402_create_os_attachments_table', 1),
(11, '2026_02_24_000224_add_permissions_to_profiles_table', 2),
(12, '2026_02_24_170723_create_customers_table', 3),
(13, '2026_02_24_170727_create_categories_table', 3),
(14, '2026_02_24_170728_create_catalog_items_table', 3),
(15, '2026_02_24_170729_create_service_order_items_table', 3),
(16, '2026_02_24_170730_add_customer_and_details_to_service_orders_table', 3),
(17, '2026_02_24_200336_create_customer_addresses_table', 4),
(18, '2026_02_24_211354_create_quotations_table', 5),
(19, '2026_02_24_211405_create_quotation_items_table', 5),
(20, '2026_02_24_211441_add_quotation_link_and_dimensions_to_os_tables', 5),
(21, '2026_02_24_213225_add_code_and_repetitions_to_items_tables', 6),
(22, '2026_02_25_015315_cleanup_quotation_items_fields', 7),
(23, '2026_02_25_021000_enhance_os_workflow_schema', 8),
(24, '2026_02_25_150159_add_total_value_to_service_orders', 9);

-- --------------------------------------------------------

--
-- Estrutura para tabela `os_attachments`
--

CREATE TABLE `os_attachments` (
  `id` bigint UNSIGNED NOT NULL,
  `os_id` bigint UNSIGNED NOT NULL,
  `file_name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_path` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_type` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `uploader_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `os_attachments`
--

INSERT INTO `os_attachments` (`id`, `os_id`, `file_name`, `file_path`, `file_type`, `uploader_id`, `created_at`, `updated_at`) VALUES
(1, 1, 'original-7c45ec39bad34228c96bdaef50358655.webp', 'os_attachments/cQ8m4IHUVmlxwu85XMNgzRfgf2YXVewWOi7HADCM.webp', 'image/webp', 1, '2026-02-24 06:45:12', '2026-02-24 06:45:12'),
(2, 1, '4999399309472107388.jpg', 'os_attachments/HeKEkzPEkfE0XkxOedzWcYfWPanWCQZRCN2hCX0l.jpg', 'image/jpeg', 1, '2026-02-24 06:50:12', '2026-02-24 06:50:12'),
(3, 2, 'Equipamentos para podcast.pdf', 'os_attachments/pHpyYmjhejorWdmwkvTi9vBFWTLkwDb3tkoH3GmF.pdf', 'application/pdf', 1, '2026-02-25 10:51:16', '2026-02-25 10:51:16');

-- --------------------------------------------------------

--
-- Estrutura para tabela `os_history`
--

CREATE TABLE `os_history` (
  `id` bigint UNSIGNED NOT NULL,
  `os_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `action_type` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `destination_department` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `approval_password_hash` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `action_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `os_history`
--

INSERT INTO `os_history` (`id`, `os_id`, `user_id`, `action_type`, `notes`, `destination_department`, `approval_password_hash`, `action_date`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Criação', 'Ordem de serviço criada via modal.', NULL, NULL, '2026-02-23 19:43:55', '2026-02-24 00:43:55', '2026-02-24 00:43:55'),
(2, 1, 1, 'Anexo', 'Novos arquivos anexados à ordem de serviço.', NULL, NULL, '2026-02-24 01:45:12', '2026-02-24 06:45:12', '2026-02-24 06:45:12'),
(3, 1, 1, 'Edição', 'Dados da OS atualizados via modal.', NULL, NULL, '2026-02-24 01:50:12', '2026-02-24 06:50:12', '2026-02-24 06:50:12'),
(4, 1, 1, 'Edição', 'OS Edição com detalhamento de itens.', NULL, NULL, '2026-02-24 19:52:38', '2026-02-25 00:52:38', '2026-02-25 00:52:38'),
(5, 2, 1, 'Conversão', 'Orçamento convertido automaticamente para OS.', NULL, NULL, '2026-02-25 10:37:58', '2026-02-25 10:37:58', '2026-02-25 10:37:58'),
(6, 2, 1, 'Anexo', 'Novos arquivos anexados à ordem de serviço.', NULL, NULL, '2026-02-25 05:51:16', '2026-02-25 10:51:16', '2026-02-25 10:51:16'),
(7, 2, 1, 'Envio para Aprovação', 'Arte finalizada e enviada para aprovação da gerência.', NULL, NULL, '2026-02-25 10:51:50', '2026-02-25 10:51:50', '2026-02-25 10:51:50'),
(8, 2, 1, 'Aprovação Gerência', 'OS aprovada pela gerência e liberada para produção.', NULL, NULL, '2026-02-25 10:53:28', '2026-02-25 10:53:28', '2026-02-25 10:53:28'),
(9, 2, 1, 'Finalização Produção', 'Produção concluída pelo departamento responsável.', NULL, NULL, '2026-02-25 10:53:52', '2026-02-25 10:53:52', '2026-02-25 10:53:52');

-- --------------------------------------------------------

--
-- Estrutura para tabela `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `profiles`
--

CREATE TABLE `profiles` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `permissions` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `profiles`
--

INSERT INTO `profiles` (`id`, `name`, `permissions`, `created_at`, `updated_at`) VALUES
(1, 'Administrador', NULL, '2026-02-23 20:50:06', '2026-02-23 20:50:06'),
(2, 'Vendas', '[\"os:create\", \"os:edit\"]', '2026-02-23 20:50:06', '2026-02-24 06:04:51'),
(3, 'Arte', NULL, '2026-02-23 20:50:06', '2026-02-23 20:50:06'),
(4, 'Produção', NULL, '2026-02-23 20:50:06', '2026-02-23 20:50:06'),
(5, 'Gerência', NULL, '2026-02-23 20:50:06', '2026-02-23 20:50:06'),
(6, 'Comercial', '[\"os_view\", \"os_create\", \"quotation_view\", \"quotation_create\", \"customer_view\", \"customer_manage\"]', '2026-02-25 02:16:24', '2026-02-25 02:16:24'),
(7, 'Artes', '[\"os_view\", \"os_art_manage\"]', '2026-02-25 02:16:24', '2026-02-25 02:16:24');

-- --------------------------------------------------------

--
-- Estrutura para tabela `quotations`
--

CREATE TABLE `quotations` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_id` bigint UNSIGNED NOT NULL,
  `internal_requestor` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `general_notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `status` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Em Aberto',
  `total_value` decimal(12,2) NOT NULL DEFAULT '0.00',
  `valid_until` date DEFAULT NULL,
  `created_by` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `quotations`
--

INSERT INTO `quotations` (`id`, `title`, `customer_id`, `internal_requestor`, `general_notes`, `status`, `total_value`, `valid_until`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'Empresa de eventos', 1, 'Master User', 'A forma de pagamento vai ser via cartão de crédito, parcelado em 12x.', 'Convertido', 3750.00, '2026-02-28', 1, '2026-02-25 08:16:57', '2026-02-25 10:37:58');

-- --------------------------------------------------------

--
-- Estrutura para tabela `quotation_attachments`
--

CREATE TABLE `quotation_attachments` (
  `id` bigint UNSIGNED NOT NULL,
  `quotation_id` bigint UNSIGNED NOT NULL,
  `file_name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_path` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_type` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `uploader_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `quotation_attachments`
--

INSERT INTO `quotation_attachments` (`id`, `quotation_id`, `file_name`, `file_path`, `file_type`, `uploader_id`, `created_at`, `updated_at`) VALUES
(1, 1, 'Orçamento #00001.pdf', 'quotations/authorizations/XCfkQeERRWuKV44UBijbmP8akuemJjvobRWP5PCV.pdf', 'application/pdf', 1, '2026-02-25 10:31:27', '2026-02-25 10:31:27'),
(2, 1, 'Orçamento #00001.pdf', 'quotations/authorizations/LLBwNyrVc1IFQ4M2lTBeLDyMoa0U6hufEtFgnLtm.pdf', 'application/pdf', 1, '2026-02-25 10:37:57', '2026-02-25 10:37:57');

-- --------------------------------------------------------

--
-- Estrutura para tabela `quotation_items`
--

CREATE TABLE `quotation_items` (
  `id` bigint UNSIGNED NOT NULL,
  `quotation_id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantity` decimal(10,2) NOT NULL DEFAULT '1.00',
  `unit` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'un',
  `height` decimal(10,3) DEFAULT NULL,
  `width` decimal(10,3) DEFAULT NULL,
  `thickness` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `area` decimal(12,4) DEFAULT NULL,
  `materials` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `finish` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `item_notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `unit_value` decimal(12,2) NOT NULL DEFAULT '0.00',
  `total_value` decimal(12,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `quotation_items`
--

INSERT INTO `quotation_items` (`id`, `quotation_id`, `name`, `quantity`, `unit`, `height`, `width`, `thickness`, `area`, `materials`, `finish`, `item_notes`, `unit_value`, `total_value`, `created_at`, `updated_at`) VALUES
(1, 1, 'Abada', 100.00, 'un', NULL, NULL, NULL, NULL, 'Helanca Light', 'Tinta Sublimatica/Serigrafica', '\nDimensões Ref: Tamanho Unico', 35.00, 3500.00, '2026-02-25 08:16:57', '2026-02-25 08:16:57'),
(2, 1, 'Adesivo de Vitrine', 1.00, 'un', 1.500, 3.000, NULL, 4.5000, 'Vinil Monomerico', 'Recorte Eletronico', '\nDimensões Ref: Variavel', 250.00, 250.00, '2026-02-25 08:16:57', '2026-02-25 08:16:57');

-- --------------------------------------------------------

--
-- Estrutura para tabela `service_orders`
--

CREATE TABLE `service_orders` (
  `id` bigint UNSIGNED NOT NULL,
  `quotation_id` bigint UNSIGNED DEFAULT NULL,
  `title` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `general_notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `customer_id` bigint UNSIGNED DEFAULT NULL,
  `internal_requestor` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint UNSIGNED NOT NULL,
  `service_type_id` bigint UNSIGNED NOT NULL,
  `status` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Em Criação',
  `total_value` decimal(12,2) NOT NULL DEFAULT '0.00',
  `due_date` timestamp NULL DEFAULT NULL,
  `expected_completion_date` date DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `service_orders`
--

INSERT INTO `service_orders` (`id`, `quotation_id`, `title`, `description`, `general_notes`, `customer_id`, `internal_requestor`, `created_by`, `service_type_id`, `status`, `total_value`, `due_date`, `expected_completion_date`, `completed_at`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Confecção de banner para casa de carne BOI BOM', 'Banner 3x15 metros, cores azul, vermelho e preto.', 'Qualquer coisa', 1, 'MARIA', 1, 1, 'Em Criação', 0.00, '2026-02-25 05:00:00', '2026-03-09', NULL, '2026-02-24 00:43:55', '2026-02-25 00:52:38'),
(2, 1, 'Empresa de eventos', 'A forma de pagamento vai ser via cartão de crédito, parcelado em 12x.', 'Convertido de Orçamento #1\nA forma de pagamento vai ser via cartão de crédito, parcelado em 12x.', 1, 'Master User', 1, 1, 'Concluída Produção', 0.00, NULL, NULL, NULL, '2026-02-25 10:37:57', '2026-02-25 10:53:52');

-- --------------------------------------------------------

--
-- Estrutura para tabela `service_order_items`
--

CREATE TABLE `service_order_items` (
  `id` bigint UNSIGNED NOT NULL,
  `service_order_id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantity` decimal(10,2) NOT NULL DEFAULT '1.00',
  `unit` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'un',
  `height` decimal(10,3) DEFAULT NULL,
  `width` decimal(10,3) DEFAULT NULL,
  `thickness` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `area` decimal(12,4) DEFAULT NULL,
  `dimensions` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `materials` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `finish` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `item_notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `unit_value` decimal(12,2) NOT NULL DEFAULT '0.00',
  `total_value` decimal(12,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `service_order_items`
--

INSERT INTO `service_order_items` (`id`, `service_order_id`, `name`, `quantity`, `unit`, `height`, `width`, `thickness`, `area`, `dimensions`, `materials`, `finish`, `item_notes`, `unit_value`, `total_value`, `created_at`, `updated_at`) VALUES
(1, 1, 'Agenda Diaria', 10.00, 'un', NULL, NULL, NULL, NULL, '15x21cm', 'Capa Dura e Papel Offset', 'Hot Stamping', '', 15.00, 150.00, '2026-02-25 00:52:38', '2026-02-25 00:52:38'),
(2, 2, 'Abada', 100.00, 'un', NULL, NULL, NULL, NULL, NULL, 'Helanca Light', 'Tinta Sublimatica/Serigrafica', '\nDimensões Ref: Tamanho Unico', 35.00, 3500.00, '2026-02-25 10:37:58', '2026-02-25 10:37:58'),
(3, 2, 'Adesivo de Vitrine', 1.00, 'un', 1.500, 3.000, NULL, 4.5000, NULL, 'Vinil Monomerico', 'Recorte Eletronico', '\nDimensões Ref: Variavel', 250.00, 250.00, '2026-02-25 10:37:58', '2026-02-25 10:37:58');

-- --------------------------------------------------------

--
-- Estrutura para tabela `service_types`
--

CREATE TABLE `service_types` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `service_types`
--

INSERT INTO `service_types` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Banner', 'Produção de banners de diversos tamanhos', '2026-02-23 20:50:07', '2026-02-23 20:50:07'),
(2, 'Cartão de Visita', 'Criação e impressão de cartões de visita', '2026-02-23 20:50:07', '2026-02-23 20:50:07'),
(3, 'Panfleto', 'Impressão de panfletos publicitários', '2026-02-23 20:50:07', '2026-02-23 20:50:07');

-- --------------------------------------------------------

--
-- Estrutura para tabela `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('Lkn2ooTAZ8wmz9XsOCHajqOwtKcnIgulmY9BbN50', NULL, '74.7.241.43', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.3; +https://openai.com/gptbot)', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiSUlNM1YyZHhzQnZNb0RmU3U5dHJiaDZ6M1ljVmhHQmxkc21IRFhMNiI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czo0MToiaHR0cHM6Ly93d3cuZ2VzdGFvLWludGVybmEuc2luYWxhYy5jb20uYnIiO31zOjk6Il9wcmV2aW91cyI7YToyOntzOjM6InVybCI7czo0NzoiaHR0cHM6Ly93d3cuZ2VzdGFvLWludGVybmEuc2luYWxhYy5jb20uYnIvbG9naW4iO3M6NToicm91dGUiO3M6NToibG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1773773592),
('mad6vdLa12wXY46Xafeh6f2zHvG1EavXeva8RMKl', NULL, '198.235.24.54', 'Hello from Palo Alto Networks, find out more about our scans in https://docs-cortex.paloaltonetworks.com/r/1/Cortex-Xpanse/Scanning-activity', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiZjRYbXlIMjBpRkRHM1dRN0V4dGwzaERTd0l6WVA2czRFYVl6MHFCSSI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czo0MToiaHR0cHM6Ly93d3cuZ2VzdGFvLWludGVybmEuc2luYWxhYy5jb20uYnIiO31zOjk6Il9wcmV2aW91cyI7YToyOntzOjM6InVybCI7czo0MToiaHR0cHM6Ly93d3cuZ2VzdGFvLWludGVybmEuc2luYWxhYy5jb20uYnIiO3M6NToicm91dGUiO3M6OToiZGFzaGJvYXJkIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1773450138),
('EP31xs9UJzvOn9S6HKLFTW2CIojXQUm2RBKMoPom', NULL, '205.169.39.43', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/117.0.5938.132 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiQnVkVjdaZ0RwUjljYldmd2l5alY1VlJ2dzNTblJaN3daR3pJdWJ6RCI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czozNjoiaHR0cDovL2dlc3Rhby1pbnRlcm5hLnNpbmFsYWMuY29tLmJyIjt9czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDM6Imh0dHBzOi8vZ2VzdGFvLWludGVybmEuc2luYWxhYy5jb20uYnIvbG9naW4iO3M6NToicm91dGUiO3M6NToibG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1773753497),
('lKuU0u6OntEcMyWtSOkHtoYd3ECiYyL18f74DVMB', NULL, '178.22.106.230', 'Mozilla/5.0 (Linux; Android 6.0; Nexus 5 Build/MRA58N) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Mobile Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiZE00anhxZnhPYllrY2p4NmxkRDhXZ0dmT2gycDIwU3FrdWxEYzNtViI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czozNzoiaHR0cHM6Ly9nZXN0YW8taW50ZXJuYS5zaW5hbGFjLmNvbS5iciI7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjM3OiJodHRwczovL2dlc3Rhby1pbnRlcm5hLnNpbmFsYWMuY29tLmJyIjtzOjU6InJvdXRlIjtzOjk6ImRhc2hib2FyZCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1773758473),
('QZ7uqDotfUp3fASOcS0WL1oEoqalinUpA0UjEZ92', NULL, '74.7.241.56', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.3; +https://openai.com/gptbot)', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoib05qTjVQVGNKeEVtczl2cWtIZFBYTlhnWHNMQzhHNWlRbW5Gb2U2dCI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czozNzoiaHR0cHM6Ly9nZXN0YW8taW50ZXJuYS5zaW5hbGFjLmNvbS5iciI7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjQzOiJodHRwczovL2dlc3Rhby1pbnRlcm5hLnNpbmFsYWMuY29tLmJyL2xvZ2luIjtzOjU6InJvdXRlIjtzOjU6ImxvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1773750585),
('WBONq8pBdcRU0rstR0jP4ySqe4wHC23igEgS6LZV', NULL, '198.235.24.23', 'Hello from Palo Alto Networks, find out more about our scans in https://docs-cortex.paloaltonetworks.com/r/1/Cortex-Xpanse/Scanning-activity', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiT3k5NWowM1FYNnR3TlZGcmwya2FPc2VHZWRYWnZQTFdjVGdDZ1U3dSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDM6Imh0dHBzOi8vZ2VzdGFvLWludGVybmEuc2luYWxhYy5jb20uYnIvbG9naW4iO3M6NToicm91dGUiO3M6NToibG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1773657625),
('018gbweDf4KkRSpduwqthAUdwGWZuwBE1wDy4qBl', NULL, '198.235.24.23', 'Hello from Palo Alto Networks, find out more about our scans in https://docs-cortex.paloaltonetworks.com/r/1/Cortex-Xpanse/Scanning-activity', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiN0w1OTlvYmZBeVNvd3g1YWo0SEJKd0Z1T0NIN29wTEZnNGNkY2F2eCI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czozNzoiaHR0cHM6Ly9nZXN0YW8taW50ZXJuYS5zaW5hbGFjLmNvbS5iciI7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjM3OiJodHRwczovL2dlc3Rhby1pbnRlcm5hLnNpbmFsYWMuY29tLmJyIjtzOjU6InJvdXRlIjtzOjk6ImRhc2hib2FyZCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1773657624),
('EidBT7Q40YSisHMSu5xcS804ZZs0e2zqKGHHJo3R', NULL, '205.210.31.12', 'Hello from Palo Alto Networks, find out more about our scans in https://docs-cortex.paloaltonetworks.com/r/1/Cortex-Xpanse/Scanning-activity', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiWTNQcVd2aFN2T25qVkpEZElieGJ1RDVQN2lVNUFncmZsVFJEUDFGMCI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czozNzoiaHR0cHM6Ly9nZXN0YW8taW50ZXJuYS5zaW5hbGFjLmNvbS5iciI7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjM3OiJodHRwczovL2dlc3Rhby1pbnRlcm5hLnNpbmFsYWMuY29tLmJyIjtzOjU6InJvdXRlIjtzOjk6ImRhc2hib2FyZCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1773603655),
('pkJmNDSvI0JwHladMzlNYnXbphHuRX8SWuxMKVVd', NULL, '205.210.31.12', 'Hello from Palo Alto Networks, find out more about our scans in https://docs-cortex.paloaltonetworks.com/r/1/Cortex-Xpanse/Scanning-activity', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidWVqZFpEcXhXM3Z6VWg1ZWNtWjV2SFo2NmV6dWxZSWtpR3VmOVNlUiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDM6Imh0dHBzOi8vZ2VzdGFvLWludGVybmEuc2luYWxhYy5jb20uYnIvbG9naW4iO3M6NToicm91dGUiO3M6NToibG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1773603655),
('V0d5eJIgMWg3hg9TyCNITJrcyuntWigJp1rs05CK', NULL, '146.190.30.97', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoidEZOTXdIalZackd2SmRIVm01V2gwNk1HVkJCalI1UDBLZUFaREpWNCI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czozNzoiaHR0cHM6Ly9nZXN0YW8taW50ZXJuYS5zaW5hbGFjLmNvbS5iciI7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjQzOiJodHRwczovL2dlc3Rhby1pbnRlcm5hLnNpbmFsYWMuY29tLmJyL2xvZ2luIjtzOjU6InJvdXRlIjtzOjU6ImxvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1773575220),
('5mOdxo2v89vH0oXZF8hlwPuZMKMdJ61eOGRKvvDg', NULL, '34.75.170.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/78.0.3904.108 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiQWozend2RURKTm1GR1MweEZxdk1qbmxXSERrUjlRbmNJd3ltdXN0eiI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czozNjoiaHR0cDovL2dlc3Rhby1pbnRlcm5hLnNpbmFsYWMuY29tLmJyIjt9czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDM6Imh0dHBzOi8vZ2VzdGFvLWludGVybmEuc2luYWxhYy5jb20uYnIvbG9naW4iO3M6NToicm91dGUiO3M6NToibG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1773584233),
('LYfxgMJxTXPwZgwuj4nTf3gIR1bgRhmbDzvkRTU1', NULL, '146.190.30.97', 'Mozilla/5.0 (X11; Linux x86_64; rv:142.0) Gecko/20100101 Firefox/142.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiTlhGY3JTMmdaMmRLempHSnJIaXVyYktmVHZReWRVSW9nUWhTeWRVSCI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czozNjoiaHR0cDovL2dlc3Rhby1pbnRlcm5hLnNpbmFsYWMuY29tLmJyIjt9czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzY6Imh0dHA6Ly9nZXN0YW8taW50ZXJuYS5zaW5hbGFjLmNvbS5iciI7czo1OiJyb3V0ZSI7czo5OiJkYXNoYm9hcmQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1773575214),
('y1R1OMEiqEqoEPW1BLMb7RQnDSfEzeYSR6IGLmeS', NULL, '74.7.241.56', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.3; +https://openai.com/gptbot)', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoibnNRcVZhYnBObUpqaTg1ME5sWk02ckVrWW9oZ1M0T25YVXYxV3NZdyI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czozNzoiaHR0cHM6Ly9nZXN0YW8taW50ZXJuYS5zaW5hbGFjLmNvbS5iciI7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjQzOiJodHRwczovL2dlc3Rhby1pbnRlcm5hLnNpbmFsYWMuY29tLmJyL2xvZ2luIjtzOjU6InJvdXRlIjtzOjU6ImxvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1773562735),
('fWW52n0MkvOdFzEt3QCE7tmqvRfDFX5ovx2R02gk', NULL, '74.7.227.133', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.3; +https://openai.com/gptbot)', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoibzJONUNmaEpUUnhvOFJidHpabGlPTWtNNmdTWEFGZkNTZ09VNmdQTiI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czo0MToiaHR0cHM6Ly93d3cuZ2VzdGFvLWludGVybmEuc2luYWxhYy5jb20uYnIiO31zOjk6Il9wcmV2aW91cyI7YToyOntzOjM6InVybCI7czo0NzoiaHR0cHM6Ly93d3cuZ2VzdGFvLWludGVybmEuc2luYWxhYy5jb20uYnIvbG9naW4iO3M6NToicm91dGUiO3M6NToibG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1773570441),
('zoWNG9BpXJbsL0YeNMjAMuyMoWFdms8BeEy6i1Iw', NULL, '67.205.189.112', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiU2lLSmdMRnRoY1o2OXdXdkhJY2VCakJ4b3hnWmgyM09tVnlnRU9udiI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czo0MToiaHR0cHM6Ly93d3cuZ2VzdGFvLWludGVybmEuc2luYWxhYy5jb20uYnIiO31zOjk6Il9wcmV2aW91cyI7YToyOntzOjM6InVybCI7czo0NzoiaHR0cHM6Ly93d3cuZ2VzdGFvLWludGVybmEuc2luYWxhYy5jb20uYnIvbG9naW4iO3M6NToicm91dGUiO3M6NToibG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1773561416),
('u4qsJ5UASwKV3avcsqwx5ZaGuCEDA5rbEXGbE7S9', NULL, '67.205.189.112', 'Mozilla/5.0 (X11; Linux x86_64; rv:142.0) Gecko/20100101 Firefox/142.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiaEdnMERGSWJ6TlpSelpENU91T05UeDZhbTVvb01Hd2RuU3BqWWFCTyI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czo0MDoiaHR0cDovL3d3dy5nZXN0YW8taW50ZXJuYS5zaW5hbGFjLmNvbS5iciI7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjQwOiJodHRwOi8vd3d3Lmdlc3Rhby1pbnRlcm5hLnNpbmFsYWMuY29tLmJyIjtzOjU6InJvdXRlIjtzOjk6ImRhc2hib2FyZCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1773561413),
('dKDcLAuUkzLtkwAKkfZFEL5DK5koctl8Gf8wAIl3', NULL, '198.235.24.133', 'Hello from Palo Alto Networks, find out more about our scans in https://docs-cortex.paloaltonetworks.com/r/1/Cortex-Xpanse/Scanning-activity', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiUG1sdFFmTjVRSU43NkJNcThJaFVtUmtIS2tKSmJRN2poVnRhWk43MSI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czozNzoiaHR0cHM6Ly9nZXN0YW8taW50ZXJuYS5zaW5hbGFjLmNvbS5iciI7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjM3OiJodHRwczovL2dlc3Rhby1pbnRlcm5hLnNpbmFsYWMuY29tLmJyIjtzOjU6InJvdXRlIjtzOjk6ImRhc2hib2FyZCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1773529434),
('imixF1m0kYrj4aYrqS1HFNOnbAtQyWi2fKQewoNl', NULL, '198.235.24.133', 'Hello from Palo Alto Networks, find out more about our scans in https://docs-cortex.paloaltonetworks.com/r/1/Cortex-Xpanse/Scanning-activity', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMVBtSVBvb25HVXJlTFkxMXFqdGkyaW8xdzRQVTMwM0JCVHVzY2VOYyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDM6Imh0dHBzOi8vZ2VzdGFvLWludGVybmEuc2luYWxhYy5jb20uYnIvbG9naW4iO3M6NToicm91dGUiO3M6NToibG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1773529434),
('YDmQGqVI9kqzFZ5xpohAsznaSHNf31y2qKNFKtW7', NULL, '205.210.31.154', 'Hello from Palo Alto Networks, find out more about our scans in https://docs-cortex.paloaltonetworks.com/r/1/Cortex-Xpanse/Scanning-activity', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiNldmUDhmanB2RGZtN1JMS3k0em1xWlRxTDdpNlFqaEtPSUE3YUFKUyI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czo0MToiaHR0cHM6Ly93d3cuZ2VzdGFvLWludGVybmEuc2luYWxhYy5jb20uYnIiO31zOjk6Il9wcmV2aW91cyI7YToyOntzOjM6InVybCI7czo0MToiaHR0cHM6Ly93d3cuZ2VzdGFvLWludGVybmEuc2luYWxhYy5jb20uYnIiO3M6NToicm91dGUiO3M6OToiZGFzaGJvYXJkIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1773476909),
('2YvrdzodShI7ZBzEOrSUrmiQ7GxQt4r15jvlGAxS', NULL, '205.210.31.154', 'Hello from Palo Alto Networks, find out more about our scans in https://docs-cortex.paloaltonetworks.com/r/1/Cortex-Xpanse/Scanning-activity', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWEcydWgxU0d0WGJSODlzQ0hnNXMxMFJVdmdVMDVjRUhOMk4yNG9icSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDc6Imh0dHBzOi8vd3d3Lmdlc3Rhby1pbnRlcm5hLnNpbmFsYWMuY29tLmJyL2xvZ2luIjtzOjU6InJvdXRlIjtzOjU6ImxvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1773476909),
('xV4zTZTtO88dERtrI7QsWoAdtAarEbxSxUaJ2ZvU', NULL, '198.235.24.54', 'Hello from Palo Alto Networks, find out more about our scans in https://docs-cortex.paloaltonetworks.com/r/1/Cortex-Xpanse/Scanning-activity', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidHY3bkxMYUk3R1NuUUxQVVUyRlZaelZMTzdOVDlMWk1SUW43czVPbiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDc6Imh0dHBzOi8vd3d3Lmdlc3Rhby1pbnRlcm5hLnNpbmFsYWMuY29tLmJyL2xvZ2luIjtzOjU6InJvdXRlIjtzOjU6ImxvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1773450139);

-- --------------------------------------------------------

--
-- Estrutura para tabela `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `department_id` bigint UNSIGNED DEFAULT NULL,
  `profile_id` bigint UNSIGNED DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `department_id`, `profile_id`, `active`) VALUES
(1, 'Master User', 'master@sinalac.com.br', '2026-02-23 20:50:06', '$2y$12$pztcGiwref7c0I2OMg.V.OSY4pz5RcU9KZLKGQWfEzg8Y7.W3Pgsa', 'nlGBCRbxAxrqwXl5BwFzjEq5KitshR0Hht3zG1Ld9orkGONr4GvLiOhsvA7y', '2026-02-23 20:50:07', '2026-02-24 08:35:13', 1, 1, 1),
(2, 'Vendas', 'vendas@sinalac.com.br', NULL, '$2y$12$V2RTOboqUotKa/ddzpz1xO2sLgjdHwisIJ2j57hdUXsiBPg3FLNsu', NULL, '2026-02-24 06:28:08', '2026-02-24 06:28:08', 2, 2, 1),
(3, 'Test User', 'test@test.com', NULL, '$2y$12$kutPLIMEZj32lM8bbtrKAOgIyhsqfX20k5jHjlaGrpr6.CNHdaBC6', NULL, '2026-02-24 07:31:35', '2026-02-24 07:31:35', 2, 2, 1),
(4, 'Comercial Sinal', 'comercial@sinalac.com.br', NULL, '$2y$12$E59v/63kKgeorOxYrpaZUusLifaohQOci2fP3yHP6yLKckLgTNAwC', NULL, '2026-02-25 02:16:24', '2026-02-25 02:16:24', NULL, 6, 1),
(5, 'Artes Sinal', 'artes@sinalac.com.br', NULL, '$2y$12$E59v/63kKgeorOxYrpaZUusLifaohQOci2fP3yHP6yLKckLgTNAwC', NULL, '2026-02-25 02:16:24', '2026-02-25 02:16:24', NULL, 7, 1),
(6, 'Produção Sinal', 'producao@sinalac.com.br', NULL, '$2y$12$E59v/63kKgeorOxYrpaZUusLifaohQOci2fP3yHP6yLKckLgTNAwC', NULL, '2026-02-25 02:16:24', '2026-02-25 02:16:24', NULL, 4, 1);

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Índices de tabela `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Índices de tabela `catalog_items`
--
ALTER TABLE `catalog_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `catalog_items_category_id_foreign` (`category_id`);

--
-- Índices de tabela `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_name_unique` (`name`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`);

--
-- Índices de tabela `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `customer_addresses`
--
ALTER TABLE `customer_addresses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_addresses_customer_id_foreign` (`customer_id`);

--
-- Índices de tabela `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `departments_name_unique` (`name`);

--
-- Índices de tabela `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Índices de tabela `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Índices de tabela `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `os_attachments`
--
ALTER TABLE `os_attachments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `os_attachments_os_id_foreign` (`os_id`),
  ADD KEY `os_attachments_uploader_id_foreign` (`uploader_id`);

--
-- Índices de tabela `os_history`
--
ALTER TABLE `os_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `os_history_os_id_foreign` (`os_id`),
  ADD KEY `os_history_user_id_foreign` (`user_id`);

--
-- Índices de tabela `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Índices de tabela `profiles`
--
ALTER TABLE `profiles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `profiles_name_unique` (`name`);

--
-- Índices de tabela `quotations`
--
ALTER TABLE `quotations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `quotations_customer_id_foreign` (`customer_id`),
  ADD KEY `quotations_created_by_foreign` (`created_by`);

--
-- Índices de tabela `quotation_attachments`
--
ALTER TABLE `quotation_attachments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `quotation_attachments_quotation_id_foreign` (`quotation_id`),
  ADD KEY `quotation_attachments_uploader_id_foreign` (`uploader_id`);

--
-- Índices de tabela `quotation_items`
--
ALTER TABLE `quotation_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `quotation_items_quotation_id_foreign` (`quotation_id`);

--
-- Índices de tabela `service_orders`
--
ALTER TABLE `service_orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `service_orders_created_by_foreign` (`created_by`),
  ADD KEY `service_orders_service_type_id_foreign` (`service_type_id`),
  ADD KEY `service_orders_customer_id_foreign` (`customer_id`),
  ADD KEY `service_orders_quotation_id_foreign` (`quotation_id`);

--
-- Índices de tabela `service_order_items`
--
ALTER TABLE `service_order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `service_order_items_service_order_id_foreign` (`service_order_id`);

--
-- Índices de tabela `service_types`
--
ALTER TABLE `service_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `service_types_name_unique` (`name`);

--
-- Índices de tabela `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Índices de tabela `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_department_id_foreign` (`department_id`),
  ADD KEY `users_profile_id_foreign` (`profile_id`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `catalog_items`
--
ALTER TABLE `catalog_items`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT de tabela `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `customers`
--
ALTER TABLE `customers`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `customer_addresses`
--
ALTER TABLE `customer_addresses`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `departments`
--
ALTER TABLE `departments`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT de tabela `os_attachments`
--
ALTER TABLE `os_attachments`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `os_history`
--
ALTER TABLE `os_history`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de tabela `profiles`
--
ALTER TABLE `profiles`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de tabela `quotations`
--
ALTER TABLE `quotations`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `quotation_attachments`
--
ALTER TABLE `quotation_attachments`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `quotation_items`
--
ALTER TABLE `quotation_items`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `service_orders`
--
ALTER TABLE `service_orders`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `service_order_items`
--
ALTER TABLE `service_order_items`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `service_types`
--
ALTER TABLE `service_types`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
