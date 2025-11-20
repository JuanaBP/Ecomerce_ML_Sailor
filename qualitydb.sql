-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 23-01-2025 a las 12:11:57
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `qualitydb`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `activity_log`
--

CREATE TABLE `activity_log` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `log_name` varchar(255) DEFAULT NULL,
  `description` text NOT NULL,
  `subject_type` varchar(255) DEFAULT NULL,
  `event` varchar(255) DEFAULT NULL,
  `subject_id` bigint(20) UNSIGNED DEFAULT NULL,
  `causer_type` varchar(255) DEFAULT NULL,
  `causer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `properties` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`properties`)),
  `batch_uuid` char(36) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `bitacoras`
--

CREATE TABLE `bitacoras` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `accion` varchar(255) NOT NULL,
  `apartado` varchar(255) NOT NULL,
  `afectado` varchar(255) NOT NULL,
  `fecha_h` varchar(255) NOT NULL,
  `id_user` bigint(20) UNSIGNED DEFAULT NULL,
  `ip` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `bitacoras`
--

INSERT INTO `bitacoras` (`id`, `accion`, `apartado`, `afectado`, `fecha_h`, `id_user`, `ip`, `created_at`, `updated_at`) VALUES
(1, 'Inició Sesión', 'Usuario', '2', '01-22-2025 11:02:57 pm', 2, '127.0.0.1', '2025-01-23 03:02:57', '2025-01-23 03:02:57'),
(2, 'Inició Sesión', 'Usuario', '2', '01-22-2025 11:03:30 pm', 2, '127.0.0.1', '2025-01-23 03:03:30', '2025-01-23 03:03:30'),
(3, 'Inició Sesión', 'Usuario', '2', '01-22-2025 11:03:50 pm', 2, '127.0.0.1', '2025-01-23 03:03:50', '2025-01-23 03:03:50'),
(4, 'Inició Sesión', 'Usuario', '3', '01-22-2025 11:05:40 pm', 3, '127.0.0.1', '2025-01-23 03:05:40', '2025-01-23 03:05:40'),
(5, 'Editó', 'Carrito', '3', '01-22-2025 11:06:31 pm', 3, '127.0.0.1', '2025-01-23 03:06:31', '2025-01-23 03:06:31'),
(6, 'Registró', 'Pedido', '11', '01-22-2025 11:07:03 pm', 3, '127.0.0.1', '2025-01-23 03:07:03', '2025-01-23 03:07:03'),
(7, 'Inició Sesión', 'Usuario', '3', '01-22-2025 11:09:50 pm', 3, '127.0.0.1', '2025-01-23 03:09:50', '2025-01-23 03:09:50'),
(8, 'Registró', 'Producto', '7', '01-22-2025 11:15:05 pm', 1, '127.0.0.1', '2025-01-23 03:15:05', '2025-01-23 03:15:05');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `carritos`
--

CREATE TABLE `carritos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `total` double(9,2) DEFAULT NULL,
  `cliente_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `carritos`
--

INSERT INTO `carritos` (`id`, `total`, `cliente_id`, `created_at`, `updated_at`) VALUES
(1, 0.00, 1, '2025-01-22 16:21:17', '2025-01-22 16:21:17'),
(2, 0.00, 2, '2025-01-22 16:21:17', '2025-01-22 16:21:17'),
(3, 0.00, 3, '2025-01-22 16:21:17', '2025-01-23 03:07:03'),
(4, 0.00, 4, '2025-01-22 16:21:17', '2025-01-22 16:21:17');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE TABLE `categorias` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `categorias`
--

INSERT INTO `categorias` (`id`, `nombre`, `created_at`, `updated_at`) VALUES
(1, 'Zapatos Deportivos', '2025-01-22 16:21:17', '2025-01-22 16:21:17'),
(2, 'Zapatos Casuales', '2025-01-22 16:21:17', '2025-01-22 16:21:17'),
(3, 'Zapatos Formales', '2025-01-22 16:21:17', '2025-01-22 16:21:17'),
(4, 'Sandalias', '2025-01-22 16:21:17', '2025-01-22 16:21:17'),
(5, 'Botas', '2025-01-22 16:21:17', '2025-01-22 16:21:17'),
(6, 'Zapatillas', '2025-01-22 16:21:17', '2025-01-22 16:21:17'),
(7, 'Zapatos de Tacón', '2025-01-22 16:21:17', '2025-01-22 16:21:17'),
(8, 'Zapatos para Niños', '2025-01-22 16:21:17', '2025-01-22 16:21:17');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `configurations`
--

CREATE TABLE `configurations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `razon_social` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `responsable` varchar(255) NOT NULL,
  `factura` varchar(255) NOT NULL,
  `telefono` varchar(255) NOT NULL,
  `whatsapp` varchar(255) NOT NULL,
  `direccion` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `configurations`
--

INSERT INTO `configurations` (`id`, `razon_social`, `email`, `responsable`, `factura`, `telefono`, `whatsapp`, `direccion`, `created_at`, `updated_at`) VALUES
(1, 'Quality Store', 'QualityStore@gmail.com', 'Administrativo', '123456789', '78416172', 'https://wa.me/59178416172', '4to anillo, Feria Barrio Lindo', '2025-01-22 16:21:17', '2025-01-22 16:21:17');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `contador_page`
--

CREATE TABLE `contador_page` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `cantidad` int(11) NOT NULL DEFAULT 0,
  `nombrePagina` varchar(255) NOT NULL DEFAULT '',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `contador_page`
--

INSERT INTO `contador_page` (`id`, `cantidad`, `nombrePagina`, `created_at`, `updated_at`) VALUES
(1, 14, 'home', '2025-01-22 16:21:17', '2025-01-23 03:12:30'),
(2, 4, 'Carrito', '2025-01-23 03:06:43', '2025-01-23 03:10:08'),
(3, 1, 'crear pedidos', '2025-01-23 03:06:49', '2025-01-23 03:06:49'),
(4, 2, 'lista pedidos', '2025-01-23 03:07:03', '2025-01-23 03:10:15'),
(5, 2, 'deseo', '2025-01-23 03:09:38', '2025-01-23 03:09:57');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `deseos`
--

CREATE TABLE `deseos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `total` double(9,2) DEFAULT NULL,
  `cliente_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `deseos`
--

INSERT INTO `deseos` (`id`, `total`, `cliente_id`, `created_at`, `updated_at`) VALUES
(1, 0.00, 3, '2025-01-22 16:21:17', '2025-01-22 16:21:17');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_carritos`
--

CREATE TABLE `detalle_carritos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `precio` double(9,2) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `producto_id` bigint(20) UNSIGNED DEFAULT NULL,
  `carrito_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_deseos`
--

CREATE TABLE `detalle_deseos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `precio` double(9,2) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `producto_id` bigint(20) UNSIGNED DEFAULT NULL,
  `deseo_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_pedidos`
--

CREATE TABLE `detalle_pedidos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `precio` double(9,2) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `producto_id` bigint(20) UNSIGNED DEFAULT NULL,
  `pedido_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `detalle_pedidos`
--

INSERT INTO `detalle_pedidos` (`id`, `precio`, `cantidad`, `producto_id`, `pedido_id`, `created_at`, `updated_at`) VALUES
(1, 0.10, 2, 1, 1, '2025-01-22 16:21:18', '2025-01-22 16:21:18'),
(2, 0.32, 8, 6, 1, '2025-01-22 16:21:18', '2025-01-22 16:21:18'),
(3, 0.25, 8, 2, 2, '2025-01-22 16:21:18', '2025-01-22 16:21:18'),
(4, 0.30, 9, 4, 2, '2025-01-22 16:21:18', '2025-01-22 16:21:18'),
(5, 0.50, 2, 5, 2, '2025-01-22 16:21:18', '2025-01-22 16:21:18'),
(6, 0.50, 4, 5, 2, '2025-01-22 16:21:18', '2025-01-22 16:21:18'),
(7, 0.30, 10, 3, 2, '2025-01-22 16:21:18', '2025-01-22 16:21:18'),
(8, 0.10, 3, 1, 3, '2025-01-22 16:21:18', '2025-01-22 16:21:18'),
(9, 0.30, 7, 4, 4, '2025-01-22 16:21:18', '2025-01-22 16:21:18'),
(10, 0.10, 10, 1, 4, '2025-01-22 16:21:18', '2025-01-22 16:21:18'),
(11, 0.32, 7, 6, 4, '2025-01-22 16:21:18', '2025-01-22 16:21:18'),
(12, 0.25, 8, 2, 5, '2025-01-22 16:21:18', '2025-01-22 16:21:18'),
(13, 0.32, 4, 6, 6, '2025-01-22 16:21:18', '2025-01-22 16:21:18'),
(14, 0.30, 10, 3, 6, '2025-01-22 16:21:18', '2025-01-22 16:21:18'),
(15, 0.10, 7, 1, 6, '2025-01-22 16:21:18', '2025-01-22 16:21:18'),
(16, 0.30, 2, 3, 7, '2025-01-22 16:21:18', '2025-01-22 16:21:18'),
(17, 0.30, 4, 4, 7, '2025-01-22 16:21:18', '2025-01-22 16:21:18'),
(18, 0.30, 10, 3, 7, '2025-01-22 16:21:18', '2025-01-22 16:21:18'),
(19, 0.32, 6, 6, 7, '2025-01-22 16:21:18', '2025-01-22 16:21:18'),
(20, 0.30, 2, 3, 7, '2025-01-22 16:21:18', '2025-01-22 16:21:18'),
(21, 0.32, 5, 6, 8, '2025-01-22 16:21:18', '2025-01-22 16:21:18'),
(22, 0.32, 1, 6, 8, '2025-01-22 16:21:18', '2025-01-22 16:21:18'),
(23, 0.10, 6, 1, 8, '2025-01-22 16:21:18', '2025-01-22 16:21:18'),
(24, 0.30, 9, 4, 9, '2025-01-22 16:21:18', '2025-01-22 16:21:18'),
(25, 0.50, 6, 5, 9, '2025-01-22 16:21:18', '2025-01-22 16:21:18'),
(26, 0.30, 7, 3, 9, '2025-01-22 16:21:18', '2025-01-22 16:21:18'),
(27, 0.30, 8, 4, 10, '2025-01-22 16:21:18', '2025-01-22 16:21:18'),
(28, 0.30, 9, 3, 10, '2025-01-22 16:21:18', '2025-01-22 16:21:18'),
(29, 0.32, 4, 6, 10, '2025-01-22 16:21:18', '2025-01-22 16:21:18'),
(30, 0.20, 2, 1, 11, '2025-01-23 03:07:03', '2025-01-23 03:07:03');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_productos`
--

CREATE TABLE `detalle_productos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `precio` double(9,2) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `producto_id` bigint(20) UNSIGNED DEFAULT NULL,
  `proveedor_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `facturas`
--

CREATE TABLE `facturas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nit` varchar(255) DEFAULT NULL,
  `pago_total` double(9,2) DEFAULT NULL,
  `pago_neto` double(9,2) DEFAULT NULL,
  `pedido_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `facturas`
--

INSERT INTO `facturas` (`id`, `nit`, `pago_total`, `pago_neto`, `pedido_id`, `created_at`, `updated_at`) VALUES
(1, '123456789', 0.18, 0.20, 11, '2025-01-23 03:07:13', '2025-01-23 03:07:13');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `marcas`
--

CREATE TABLE `marcas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `marcas`
--

INSERT INTO `marcas` (`id`, `nombre`, `created_at`, `updated_at`) VALUES
(1, 'Nike', '2025-01-22 16:21:17', '2025-01-22 16:21:17'),
(2, 'Adidas', '2025-01-22 16:21:17', '2025-01-22 16:21:17'),
(3, 'Puma', '2025-01-22 16:21:17', '2025-01-22 16:21:17'),
(4, 'Reebok', '2025-01-22 16:21:17', '2025-01-22 16:21:17'),
(5, 'Converse', '2025-01-22 16:21:17', '2025-01-22 16:21:17'),
(6, 'Vans', '2025-01-22 16:21:17', '2025-01-22 16:21:17'),
(7, 'New Balance', '2025-01-22 16:21:17', '2025-01-22 16:21:17'),
(8, 'Skechers', '2025-01-22 16:21:17', '2025-01-22 16:21:17'),
(9, 'Clarks', '2025-01-22 16:21:17', '2025-01-22 16:21:17'),
(10, 'Dr. Martens', '2025-01-22 16:21:17', '2025-01-22 16:21:17'),
(11, 'Timberland', '2025-01-22 16:21:17', '2025-01-22 16:21:17'),
(12, 'Fila', '2025-01-22 16:21:17', '2025-01-22 16:21:17'),
(13, 'Asics', '2025-01-22 16:21:17', '2025-01-22 16:21:17'),
(14, 'Under Armour', '2025-01-22 16:21:17', '2025-01-22 16:21:17'),
(15, 'Salomon', '2025-01-22 16:21:17', '2025-01-22 16:21:17'),
(16, 'Crocs', '2025-01-22 16:21:17', '2025-01-22 16:21:17');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2022_03_31_203336_create_permission_tables', 1),
(6, '2022_04_05_223724_create_productos_table', 1),
(7, '2022_04_08_182101_create_categorias_table', 1),
(8, '2022_04_09_173621_create_marcas_table', 1),
(9, '2022_04_10_014410_create_proveedors_table', 1),
(10, '2022_05_04_024151_create_detalle_productos_table', 1),
(11, '2022_05_06_014503_create_configurations_table', 1),
(12, '2022_05_06_022740_create_tipo_pagos_table', 1),
(13, '2022_05_06_102604_create_activity_log_table', 1),
(14, '2022_05_06_102605_add_event_column_to_activity_log_table', 1),
(15, '2022_05_06_102606_add_batch_uuid_column_to_activity_log_table', 1),
(16, '2022_05_06_124001_create_tipo_envios_table', 1),
(17, '2022_05_06_133322_create_promocions_table', 1),
(18, '2022_05_07_154916_create_pedidos_table', 1),
(19, '2022_05_08_212841_create_detalle_pedidos_table', 1),
(20, '2022_05_23_174316_create_facturas_table', 1),
(21, '2022_05_23_235825_create_bitacoras_table', 1),
(22, '2023_12_17_085254_create_contador_page_table', 1),
(23, '2023_12_19_095312_create_carritos_table', 1),
(24, '2023_12_19_103734_create_detalle_carritos_table', 1),
(25, '2023_12_19_105335_create_deseos_table', 1),
(26, '2023_12_19_105336_create_detalle_deseos_table', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 1),
(2, 'App\\Models\\User', 3),
(2, 'App\\Models\\User', 4),
(3, 'App\\Models\\User', 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedidos`
--

CREATE TABLE `pedidos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tcNroPago` varchar(255) DEFAULT NULL,
  `direccion` varchar(255) NOT NULL,
  `estado` varchar(255) NOT NULL,
  `estado_pago` varchar(255) NOT NULL DEFAULT 'impagado',
  `fecha_entrega` datetime DEFAULT NULL,
  `fecha_pedido` datetime DEFAULT NULL,
  `total` double(9,2) DEFAULT NULL,
  `cliente_id` bigint(20) UNSIGNED DEFAULT NULL,
  `tipoEnvio_id` bigint(20) UNSIGNED DEFAULT NULL,
  `tipoPago_id` bigint(20) UNSIGNED DEFAULT NULL,
  `promocion_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `pedidos`
--

INSERT INTO `pedidos` (`id`, `tcNroPago`, `direccion`, `estado`, `estado_pago`, `fecha_entrega`, `fecha_pedido`, `total`, `cliente_id`, `tipoEnvio_id`, `tipoPago_id`, `promocion_id`, `created_at`, `updated_at`) VALUES
(1, '1234567891', 'Calle Principal 1', 'En proceso', 'impagado', '2025-01-29 12:21:18', '2025-01-22 12:21:18', 2.76, 3, 1, 1, 1, '2025-01-22 16:21:18', '2025-01-22 16:21:18'),
(2, '1234567892', 'Calle Principal 2', 'En proceso', 'impagado', '2025-01-29 12:21:18', '2025-01-22 12:21:18', 10.70, 3, 1, 1, 1, '2025-01-22 16:21:18', '2025-01-22 16:21:18'),
(3, '1234567893', 'Calle Principal 3', 'En proceso', 'impagado', '2025-01-29 12:21:18', '2025-01-22 12:21:18', 0.30, 3, 1, 1, 1, '2025-01-22 16:21:18', '2025-01-22 16:21:18'),
(4, '1234567894', 'Calle Principal 4', 'En proceso', 'impagado', '2025-01-29 12:21:18', '2025-01-22 12:21:18', 5.34, 3, 1, 1, 1, '2025-01-22 16:21:18', '2025-01-22 16:21:18'),
(5, '1234567895', 'Calle Principal 5', 'En proceso', 'impagado', '2025-01-29 12:21:18', '2025-01-22 12:21:18', 2.00, 3, 1, 1, 1, '2025-01-22 16:21:18', '2025-01-22 16:21:18'),
(6, '1234567896', 'Calle Principal 6', 'En proceso', 'impagado', '2025-01-29 12:21:18', '2025-01-22 12:21:18', 4.98, 3, 1, 1, 1, '2025-01-22 16:21:18', '2025-01-22 16:21:18'),
(7, '1234567897', 'Calle Principal 7', 'En proceso', 'impagado', '2025-01-29 12:21:18', '2025-01-22 12:21:18', 7.32, 3, 1, 1, 1, '2025-01-22 16:21:18', '2025-01-22 16:21:18'),
(8, '1234567898', 'Calle Principal 8', 'En proceso', 'impagado', '2025-01-29 12:21:18', '2025-01-22 12:21:18', 2.52, 3, 1, 1, 1, '2025-01-22 16:21:18', '2025-01-22 16:21:18'),
(9, '1234567899', 'Calle Principal 9', 'En proceso', 'impagado', '2025-01-29 12:21:18', '2025-01-22 12:21:18', 7.80, 3, 1, 1, 1, '2025-01-22 16:21:18', '2025-01-22 16:21:18'),
(10, '12345678910', 'Calle Principal 10', 'En proceso', 'impagado', '2025-01-29 12:21:18', '2025-01-22 12:21:18', 6.38, 3, 1, 1, 1, '2025-01-22 16:21:18', '2025-01-22 16:21:19'),
(11, 'grup013sc-253337', 'efd', 'En espera', 'Impagado', NULL, '2025-01-22 23:07:03', 0.20, 3, 1, 1, 1, '2025-01-23 03:07:03', '2025-01-23 03:09:23');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'web', '2025-01-22 16:21:17', '2025-01-22 16:21:17'),
(2, 'empleado.admin', 'web', '2025-01-22 16:21:17', '2025-01-22 16:21:17');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `descripcion` varchar(255) NOT NULL,
  `precio` double(9,2) NOT NULL,
  `stock` int(11) NOT NULL,
  `imagen` text NOT NULL,
  `categoria_id` bigint(20) UNSIGNED DEFAULT NULL,
  `marca_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `nombre`, `descripcion`, `precio`, `stock`, `imagen`, `categoria_id`, `marca_id`, `created_at`, `updated_at`) VALUES
(1, 'Zapato femenino de vestir', 'Zapato alto con taco ancho', 0.10, 68, 'https://rerroevi.sirv.com/Website/Footwear/BrownDressShoe/BrownDressShoe.spin', 3, 7, '2025-01-22 16:21:18', '2025-01-23 03:06:31'),
(2, 'Tennis Nike rojo D455', 'Tennis Nike rojo D455', 0.25, 100, 'https://rerroevi.sirv.com/Website/Footwear/NikeZoom/NikeZoom.spin', 3, 7, '2025-01-22 16:21:18', '2025-01-22 16:21:18'),
(3, 'Tennis Puma morado L45', 'Tennis Puma morado L45', 0.30, 50, 'https://rerroevi.sirv.com/Website/Footwear/PUMA/PUMA.spin', 3, 14, '2025-01-22 16:21:18', '2025-01-22 16:21:18'),
(4, 'Tennis deportivo Gray', 'Tennis deportivo Gray', 0.30, 70, 'https://rerroevi.sirv.com/Website/Footwear/RunnigShoe/RunnigShoe.spin', 3, 7, '2025-01-22 16:21:18', '2025-01-22 16:21:18'),
(5, 'Zapato caterpillar f45', 'Zapato caterpillar f45', 0.50, 100, 'https://rerroevi.sirv.com/Website/Footwear/Timberland/Timberland.spin', 3, 15, '2025-01-22 16:21:18', '2025-01-22 16:21:18'),
(6, 'Zapatilla colorful 38', 'Zapatilla colorful 38', 0.32, 50, 'https://rerroevi.sirv.com/Samples%20by%20Industry/Shoes/StarWarsShoe/StarWarsShoe.spin', 3, 7, '2025-01-22 16:21:18', '2025-01-22 16:21:18'),
(7, 'sfsd', 'skfskdj', 23.00, 23, 'https://rerroevi.sirv.com/Website/Footwear/BrownDressShoe/BrownDressShoe.spin', 1, 2, '2025-01-23 03:15:05', '2025-01-23 03:15:05');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `promocions`
--

CREATE TABLE `promocions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `porcentaje` double(9,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `promocions`
--

INSERT INTO `promocions` (`id`, `nombre`, `porcentaje`, `created_at`, `updated_at`) VALUES
(1, 'Dia del Padre', 10.00, '2025-01-22 16:21:18', '2025-01-22 16:21:18'),
(2, 'Dia de la Madre', 10.00, '2025-01-22 16:21:18', '2025-01-22 16:21:18'),
(3, 'Dia del niño', 5.00, '2025-01-22 16:21:18', '2025-01-22 16:21:18'),
(4, 'Cumpleaños', 8.00, '2025-01-22 16:21:18', '2025-01-22 16:21:18');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `proveedors`
--

CREATE TABLE `proveedors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `telefono` varchar(255) NOT NULL,
  `direccion` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `proveedors`
--

INSERT INTO `proveedors` (`id`, `nombre`, `telefono`, `direccion`, `created_at`, `updated_at`) VALUES
(1, 'Juan Perez', '745689258', 'Los Lotes', '2025-01-22 16:21:17', '2025-01-22 16:21:17'),
(2, 'Luis Lopez', '78024256', 'La cuchilla', '2025-01-22 16:21:17', '2025-01-22 16:21:17'),
(3, 'Xoca Suarez', '73024578', 'Las Palmas', '2025-01-22 16:21:17', '2025-01-22 16:21:17'),
(4, 'Juana Barrios', '78036987', 'El Quior', '2025-01-22 16:21:17', '2025-01-22 16:21:17'),
(5, 'Lucas Gutierrez', '780245398', 'Pampa de la Isla', '2025-01-22 16:21:17', '2025-01-22 16:21:17'),
(6, 'Luiza Mendoza', '78235896', 'Plan 3000', '2025-01-22 16:21:17', '2025-01-22 16:21:17'),
(7, 'Julio Plata', '78023612', 'Guapurú 1', '2025-01-22 16:21:17', '2025-01-22 16:21:17'),
(8, 'Eduardo Castillo', '780146325', 'Plan 4000', '2025-01-22 16:21:17', '2025-01-22 16:21:17'),
(9, 'David Zeballos', '78024269', '2do anillo', '2025-01-22 16:21:17', '2025-01-22 16:21:17'),
(10, 'Felipe Gonzales', '78025214', '6to anillo', '2025-01-22 16:21:17', '2025-01-22 16:21:17'),
(11, 'Victoria Cruz', '78024532', '4to anillo la feria', '2025-01-22 16:21:18', '2025-01-22 16:21:18'),
(12, 'Antonio Sosa', '78326111', '3er anillo externo', '2025-01-22 16:21:18', '2025-01-22 16:21:18'),
(13, 'Jose Mamani', '78302651', '3er anillo interno', '2025-01-22 16:21:18', '2025-01-22 16:21:18'),
(14, 'Jhon Niuman', '78362489', 'av.pirai', '2025-01-22 16:21:18', '2025-01-22 16:21:18'),
(15, 'Oscar Oros', '78065499', 'Pampa de la isla 6to anillo', '2025-01-22 16:21:18', '2025-01-22 16:21:18');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'web', '2025-01-22 16:21:17', '2025-01-22 16:21:17'),
(2, 'Cliente', 'web', '2025-01-22 16:21:17', '2025-01-22 16:21:17'),
(3, 'Empleado', 'web', '2025-01-22 16:21:17', '2025-01-22 16:21:17');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `role_has_permissions`
--

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
(1, 1),
(2, 1),
(2, 3);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipo_envios`
--

CREATE TABLE `tipo_envios` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `descripcion` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `tipo_envios`
--

INSERT INTO `tipo_envios` (`id`, `nombre`, `descripcion`, `created_at`, `updated_at`) VALUES
(1, 'Pedidos YA', 'Delivery de color rojo', '2025-01-22 16:21:18', '2025-01-22 16:21:18'),
(2, 'Radio Movil Vallegrande', 'radio movil ubicado en el Barrio Villa Warnes', '2025-01-22 16:21:18', '2025-01-22 16:21:18'),
(3, 'Yaigo', 'Delivery de color lila', '2025-01-22 16:21:18', '2025-01-22 16:21:18');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipo_pagos`
--

CREATE TABLE `tipo_pagos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `descripcion` varchar(255) NOT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `tipo_pagos`
--

INSERT INTO `tipo_pagos` (`id`, `nombre`, `descripcion`, `imagen`, `created_at`, `updated_at`) VALUES
(1, 'Qr', 'Pago billitera Movil Pago Facil', NULL, '2025-01-22 16:21:18', '2025-01-22 16:21:18'),
(2, 'Al contado', 'Pago en mano, ese preciso momento', NULL, '2025-01-22 16:21:18', '2025-01-22 16:21:18');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `ci` varchar(255) DEFAULT NULL,
  `direccion` varchar(255) DEFAULT NULL,
  `telefono` varchar(255) DEFAULT NULL,
  `tipo` varchar(255) DEFAULT NULL,
  `cargo` varchar(255) DEFAULT NULL,
  `sueldo` double(9,2) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `ci`, `direccion`, `telefono`, `tipo`, `cargo`, `sueldo`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Administrativo', 'admin@gmail.com', NULL, '$2y$10$mYz6b3gHWPEZVOyHQr2qzOtABL9vIm6n8tUb6BBGWH/54mTdL9LyO', NULL, NULL, NULL, 'Administrativo', NULL, NULL, NULL, '2025-01-22 16:21:17', '2025-01-22 16:21:17'),
(2, 'Empleado', 'user2@gmail.com', NULL, '$2y$10$ZbHoMEIAteOH3dQBOTDqaejP7N7mUlSA9jWVWx3VQnDQ9OFjwhpBK', '202020', 'Pampa de la Isla', '785958930', 'Empleado', 'Encargado de Ventas', 2400.00, NULL, '2025-01-22 16:21:17', '2025-01-22 16:21:17'),
(3, 'Cliente', 'user3@gmail.com', NULL, '$2y$10$Zpw2Y30yrVloCKbWxwxnjOJnlSarfCyhbRxfXSpjOPgUI5FuSw0uu', '2028590', 'Plan 3k', '785222930', 'Cliente', NULL, NULL, NULL, '2025-01-22 16:21:17', '2025-01-22 16:21:17'),
(4, 'Karla Meneses', 'dipomo5692@dpsols.com', NULL, '$2y$10$LA6Oc4ZoW5KsAPziot6HI.DFnndNRoeuFz8nPWslj1baFmPShG8bS', '9674845', 'El Urubo', '67816051', 'Cliente', NULL, NULL, NULL, '2025-01-22 16:21:17', '2025-01-22 16:21:17');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `activity_log`
--
ALTER TABLE `activity_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `subject` (`subject_type`,`subject_id`),
  ADD KEY `causer` (`causer_type`,`causer_id`),
  ADD KEY `activity_log_log_name_index` (`log_name`);

--
-- Indices de la tabla `bitacoras`
--
ALTER TABLE `bitacoras`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `carritos`
--
ALTER TABLE `carritos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `configurations`
--
ALTER TABLE `configurations`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `contador_page`
--
ALTER TABLE `contador_page`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `deseos`
--
ALTER TABLE `deseos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `detalle_carritos`
--
ALTER TABLE `detalle_carritos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `detalle_deseos`
--
ALTER TABLE `detalle_deseos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `detalle_pedidos`
--
ALTER TABLE `detalle_pedidos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `detalle_productos`
--
ALTER TABLE `detalle_productos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `facturas`
--
ALTER TABLE `facturas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indices de la tabla `marcas`
--
ALTER TABLE `marcas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indices de la tabla `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indices de la tabla `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indices de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indices de la tabla `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `promocions`
--
ALTER TABLE `promocions`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `proveedors`
--
ALTER TABLE `proveedors`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indices de la tabla `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indices de la tabla `tipo_envios`
--
ALTER TABLE `tipo_envios`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `tipo_pagos`
--
ALTER TABLE `tipo_pagos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `activity_log`
--
ALTER TABLE `activity_log`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `bitacoras`
--
ALTER TABLE `bitacoras`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `carritos`
--
ALTER TABLE `carritos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `configurations`
--
ALTER TABLE `configurations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `contador_page`
--
ALTER TABLE `contador_page`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `deseos`
--
ALTER TABLE `deseos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `detalle_carritos`
--
ALTER TABLE `detalle_carritos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `detalle_deseos`
--
ALTER TABLE `detalle_deseos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `detalle_pedidos`
--
ALTER TABLE `detalle_pedidos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT de la tabla `detalle_productos`
--
ALTER TABLE `detalle_productos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `facturas`
--
ALTER TABLE `facturas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `marcas`
--
ALTER TABLE `marcas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT de la tabla `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `promocions`
--
ALTER TABLE `promocions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `proveedors`
--
ALTER TABLE `proveedors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de la tabla `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `tipo_envios`
--
ALTER TABLE `tipo_envios`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `tipo_pagos`
--
ALTER TABLE `tipo_pagos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
