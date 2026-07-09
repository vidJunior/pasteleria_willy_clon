-- SCRIPT DE BASE DE DATOS: PASTELERÍA WILLY

CREATE DATABASE IF NOT EXISTS `pasteleria_willy` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `pasteleria_willy`;

-- 1. TABLA: usuarios (Administradores)
CREATE TABLE IF NOT EXISTS `usuarios` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nombre` VARCHAR(100) NOT NULL,
  `correo` VARCHAR(150) NOT NULL UNIQUE,
  `contrasena` VARCHAR(255) NOT NULL,
  `ultimo_acceso` DATETIME NULL,
  `creado_en` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_usuario_correo` (`correo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. TABLA: categorias
CREATE TABLE IF NOT EXISTS `categorias` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nombre` VARCHAR(100) NOT NULL UNIQUE,
  `descripcion` TEXT NULL,
  `slug` VARCHAR(150) NOT NULL UNIQUE,
  `imagen` VARCHAR(255) NULL,
  `creado_en` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_categoria_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. TABLA: productos
CREATE TABLE IF NOT EXISTS `productos` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `categoria_id` INT NOT NULL,
  `nombre` VARCHAR(150) NOT NULL,
  `descripcion` TEXT NULL,
  `ingredientes` TEXT NULL,
  `precio` DECIMAL(10, 2) NOT NULL,
  `imagen` VARCHAR(255) NULL,
  `disponible` TINYINT(1) DEFAULT 1,
  `visitas` INT DEFAULT 0,
  `creado_en` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  INDEX `idx_producto_disponible` (`disponible`),
  INDEX `idx_producto_precio` (`precio`),
  FULLTEXT KEY `ft_producto_busqueda` (`nombre`, `descripcion`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. TABLA: pedidos
CREATE TABLE IF NOT EXISTS `pedidos` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `codigo_pedido` VARCHAR(20) NOT NULL UNIQUE,
  `nombre_cliente` VARCHAR(100) NOT NULL,
  `apellidos_cliente` VARCHAR(100) NOT NULL,
  `telefono` VARCHAR(20) NOT NULL,
  `correo` VARCHAR(150) NOT NULL,
  `fecha_entrega` DATE NOT NULL,
  `total` DECIMAL(10, 2) NOT NULL,
  `estado` ENUM('Pendiente', 'Confirmado', 'En Produccion', 'Listo', 'Entregado', 'Cancelado') DEFAULT 'Pendiente',
  `observaciones` TEXT NULL,
  `creado_en` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_pedido_codigo` (`codigo_pedido`),
  INDEX `idx_pedido_estado` (`estado`),
  INDEX `idx_pedido_fecha` (`fecha_entrega`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. TABLA: detalle_pedidos
CREATE TABLE IF NOT EXISTS `detalle_pedidos` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `pedido_id` INT NOT NULL,
  `producto_id` INT NOT NULL,
  `cantidad` INT NOT NULL DEFAULT 1,
  `precio_unitario` DECIMAL(10, 2) NOT NULL,
  FOREIGN KEY (`pedido_id`) REFERENCES `pedidos` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. TABLA: contactos (Mensajes)
CREATE TABLE IF NOT EXISTS `contactos` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nombre` VARCHAR(150) NOT NULL,
  `correo` VARCHAR(150) NOT NULL,
  `mensaje` TEXT NOT NULL,
  `leido` TINYINT(1) DEFAULT 0,
  `creado_en` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_contacto_leido` (`leido`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- INSERCIÓN DE DATOS DE PRUEBA (SEMILLAS)

-- Usuarios (Administrador por defecto: pasteleriafinawilly@gmail.com / WillyAdmin2026!)
INSERT INTO `usuarios` (`nombre`, `correo`, `contrasena`) VALUES 
('Administrador Willy', 'pasteleriafinawilly@gmail.com', '$2y$10$e2gnTKGzNuaZxkbroFrZjOJjYhbcb5WMlrZBVJ2AoXiqorAzlp842');

-- Categorías
INSERT INTO `categorias` (`id`, `nombre`, `descripcion`, `slug`, `imagen`) VALUES 
(1, 'Tortas', 'Tortas clásicas y decoradas para toda ocasión.', 'tortas', 'cat-tortas.webp'),
(2, 'Tortas Personalizadas', 'Diseños únicos creados a tu gusto y estilo.', 'tortas-personalizadas', 'cat-personalizadas.webp'),
(3, 'Cupcakes', 'Pequeñas porciones de felicidad decoradas a mano.', 'cupcakes', 'cat-cupcakes.webp'),
(4, 'Bocaditos', 'Saladitos y dulcecitos perfectos para tus reuniones.', 'bocaditos', 'cat-bocaditos.webp'),
(5, 'Empanadas', 'Empanadas horneadas artesanalmente con rellenos generosos.', 'empanadas', 'cat-empanadas.webp'),
(6, 'Postres', 'Postres individuales y familiares listos para endulzar tu mesa.', 'postres', 'cat-postres.webp'),
(7, 'Promociones', 'Combos especiales para tus celebraciones al mejor precio.', 'promociones', 'cat-promociones.webp');

-- Productos
INSERT INTO `productos` (`categoria_id`, `nombre`, `descripcion`, `ingredientes`, `precio`, `imagen`, `disponible`, `visitas`) VALUES 
-- Tortas
(1, 'Torta Selva Negra Premium', 'Esponjoso bizcocho de chocolate humedecido con jarabe de cerezas, relleno de crema batida y cerezas marrasquino, decorado con virutas de chocolate fino.', 'Harina, huevos, azúcar, cacao premium, cerezas marrasquino, crema de leche de alta calidad.', 75.00, 'torta-selva-negra.webp', 1, 142),
(1, 'Torta Tres Leches Clásica', 'Bizcocho húmedo de vainilla bañado en nuestra mezcla secreta de tres leches (leche condensada, evaporada y crema de leche), cubierto de merengue italiano y un toque de canela.', 'Harina, huevos, leche condensada, leche evaporada, crema de leche, esencia de vainilla, merengue.', 65.00, 'torta-tres-leches.webp', 1, 98),

-- Tortas Personalizadas
(2, 'Torta de Bodas Vintage', 'Elegante torta de tres pisos decorada con flores artesanales de masa elástica y detalles en encaje comestible. Sabor de bizcocho a elegir.', 'Masa elástica, bizcocho especial de novia con frutos secos, jarabe de pisco peruano, fondant.', 320.00, 'torta-bodas.webp', 1, 64),
(2, 'Torta Infantil Unicornio Mágico', 'Colorida torta temática con cuerno de chocolate dorado y detalles en crema de colores pasteles. Perfecta para cumpleaños infantiles.', 'Bizcocho de arcoíris, crema de mantequilla de vainilla, fondant, chocolate blanco.', 180.00, 'torta-unicornio.webp', 1, 120),

-- Cupcakes
(3, 'Cupcakes de Fresa Silvestre (Caja x6)', 'Deliciosos cupcakes de vainilla con centro de mermelada de fresas naturales, cubiertos con frosting de queso crema y una fresa fresca.', 'Harina de trigo, mantequilla, huevos, fresas frescas, queso crema, azúcar glass.', 28.00, 'cupcakes-fresa.webp', 1, 45),
(3, 'Cupcakes de Chocolate Fudge (Caja x6)', 'Suaves cupcakes de chocolate con relleno y cobertura de fudge de chocolate casero súper cremoso.', 'Cacao puro, fudge de chocolate, chispas de chocolate, mantequilla, crema.', 28.00, 'cupcakes-chocolate.webp', 1, 57),

-- Bocaditos
(4, 'Alfajores Tradicionales (Caja x24)', 'Alfajorcitos de maicena que se deshacen en la boca, rellenos de manjarblanco casero y espolvoreados con azúcar impalpable.', 'Fécula de maíz, harina, mantequilla, manjarblanco artesanal, azúcar glass.', 22.00, 'bocaditos-alfajores.webp', 1, 89),
(4, 'Empanaditas de Pollo Copetín (Caja x24)', 'Mini empanadas de hojaldre rellenas de pollo deshilachado con cebolla y condimentos peruanos, horneadas al punto.', 'Masa hojaldre, pechuga de pollo, cebolla roja, ají amarillo, pasas, huevo.', 24.00, 'bocaditos-empanaditas.webp', 1, 73),

-- Empanadas
(5, 'Empanada de Carne Clásica', 'Empanada de tamaño regular con masa artesanal crujiente, rellena de carne picada de res, huevo duro, aceituna y condimentos tradicionales.', 'Carne de res, cebolla, huevo duro, aceituna negra, masa de harina especial.', 6.50, 'empanada-carne.webp', 1, 115),
(5, 'Empanada de Queso y Espinaca', 'Relleno suave de espinacas tiernas salteadas con queso fresco y un toque de crema de leche, en masa horneada.', 'Espinaca fresca, queso fresco, crema de leche, masa de harina especial.', 6.00, 'empanada-espinaca.webp', 1, 39),

-- Postres
(6, 'Suspiro a la Limeña Individual', 'El postre bandera de Lima. Dulce de yemas y leche condensada cubierto con merengue al oporto y canela en polvo.', 'Leche evaporada, leche condensada, yemas de huevo, oporto, azúcar, canela.', 7.00, 'postre-suspiro.webp', 1, 88),
(6, 'Pie de Limón Premium', 'Base crujiente de galleta de mantequilla, relleno con crema ácida de limón peruano y coronado con merengue horneado.', 'Galleta de vainilla, mantequilla, jugo de limón peruano, leche condensada, merengue.', 8.50, 'postre-pie-limon.webp', 1, 95),

-- Promociones
(7, 'Combo Fiesta Willy', 'Torta mediana para 15 personas (sabor Tres Leches o Selva Negra) + 12 cupcakes de vainilla + 24 alfajores artesanales.', 'Torta entera, 12 cupcakes, 24 alfajores tradicionales.', 110.00, 'promo-combo-fiesta.webp', 1, 156),
(7, 'Dúo de Empanadas + Bebida', 'Dos empanadas a elección (carne o espinaca) acompañadas de una gaseosa personal o chicha morada artesanal.', '2 empanadas, chicha morada en vaso o gaseosa.', 12.00, 'promo-duo-empanadas.webp', 1, 74);

-- Pedidos (Histórico de prueba para gráficos del Dashboard)
INSERT INTO `pedidos` (`id`, `codigo_pedido`, `nombre_cliente`, `apellidos_cliente`, `telefono`, `correo`, `fecha_entrega`, `total`, `estado`, `observaciones`, `creado_en`) VALUES 
(1, 'PED-20260701-01', 'Juan', 'Pérez Gómez', '988223344', 'juan.perez@gmail.com', '2026-07-02', 75.00, 'Entregado', 'Torta Selva Negra Premium para cumpleaños, escribir "Feliz Cumpleaños Juan" en la caja.', '2026-07-01 10:30:00'),
(2, 'PED-20260702-02', 'María', 'López Vega', '955443322', 'maria.lopez@outlook.com', '2026-07-04', 180.00, 'Entregado', 'Torta Unicornio. Favor de poner el nombre "Sofía" y vela con el número 5.', '2026-07-02 14:15:00'),
(3, 'PED-20260704-03', 'Carlos', 'Guerrero R.', '911223344', 'carlos.guerrero@gmail.com', '2026-07-08', 110.00, 'Listo', 'Combo Fiesta Willy. Los cupcakes que sean de chocolate fudge, por favor.', '2026-07-04 16:45:00'),
(4, 'PED-20260705-04', 'Ana', 'Mendoza S.', '977665544', 'ana.mendoza@yahoo.com', '2026-07-10', 97.00, 'Confirmado', 'Torta Tres Leches (65) + Caja de cupcakes de fresa (28). Entregar a las 4:00 PM.', '2026-07-05 09:10:00'),
(5, 'PED-20260706-05', 'Luisa', 'Torres Prado', '933445566', 'luisa.torres@gmail.com', '2026-07-12', 320.00, 'Pendiente', 'Torta de Bodas Vintage de 3 pisos. Confirmamos los sabores por teléfono.', '2026-07-06 18:20:00'),
(6, 'PED-20260706-06', 'Jorge', 'Ramírez T.', '922887766', 'jorge.ramirez@gmail.com', '2026-07-07', 22.00, 'En Produccion', 'Caja de alfajores tradicionales para regalo.', '2026-07-06 19:40:00'),
(7, 'PED-20260706-07', 'Patricia', 'Díaz R.', '944332211', 'patricia.diaz@outlook.com', '2026-07-06', 44.00, 'Cancelado', 'Prueba de pedido cancelado por cliente.', '2026-07-06 11:00:00');

-- Detalles de Pedidos
INSERT INTO `detalle_pedidos` (`pedido_id`, `producto_id`, `cantidad`, `precio_unitario`) VALUES 
(1, 1, 1, 75.00), -- Pedido 1
(2, 4, 1, 180.00), -- Pedido 2
(3, 13, 1, 110.00), -- Pedido 3 (Combo Fiesta)
(4, 2, 1, 65.00), -- Pedido 4 (Torta Tres Leches)
(4, 5, 1, 28.00),  -- Pedido 4 (Cupcakes Fresa)
(5, 3, 1, 320.00), -- Pedido 5 (Torta Bodas Vintage)
(6, 7, 1, 22.00),  -- Pedido 6 (Alfajores)
(7, 7, 2, 22.00);  -- Pedido 7 (Alfajores x2)

-- Contactos
INSERT INTO `contactos` (`nombre`, `correo`, `mensaje`, `leido`, `creado_en`) VALUES 
('Ricardo Flores', 'ricardo.flores@gmail.com', 'Hola, hacen entregas a domicilio en el anexo de Jicamarca? Cuál es el costo de envío?', 1, '2026-07-01 11:20:00'),
('Gisela Ortiz', 'gisela.ortiz@gmail.com', 'Buenas tardes, quería cotizar una torta personalizada de dos pisos temática de Spiderman para el 25 de julio. Cuánto tiempo antes debo hacer el pedido?', 0, '2026-07-05 15:30:00'),
('Miguel Ángel', 'm.angel@gmail.com', 'Estimados, tienen algún descuento para compras corporativas de bocaditos para fiestas de oficina?', 0, '2026-07-06 10:15:00');
