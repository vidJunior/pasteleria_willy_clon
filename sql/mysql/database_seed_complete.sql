USE `pasteleria_willy`;

-- Desactiva llaves foráneas para reiniciar las tablas en limpio
SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE `detalle_pedidos`;
TRUNCATE TABLE `pedidos`;
TRUNCATE TABLE `productos`;
TRUNCATE TABLE `categorias`;
TRUNCATE TABLE `contactos`;
TRUNCATE TABLE `usuarios`;
SET FOREIGN_KEY_CHECKS = 1;

-- 1. TABLA: usuarios
INSERT INTO `usuarios` (`id`, `nombre`, `correo`, `contrasena`, `ultimo_acceso`, `creado_en`) VALUES 
(1, 'Administrador Willy', 'pasteleriafinawilly@gmail.com', '$2y$10$e2gnTKGzNuaZxkbroFrZjOJjYhbcb5WMlrZBVJ2AoXiqorAzlp842', NOW(), '2026-01-01 08:00:00'),
(2, 'Willy Mamani (Pastelero Principal)', 'willypasteleria@gmail.com', '$2y$10$U5V7QC9lZa.vRz0hVIb2weYm5PkyqE/5vcxiF5DqcS15Jd08u.umO', NULL, '2026-01-02 09:00:00'),
(3, 'Estela Romero (Encargada de Ventas)', 'estelapasteleriawilly@gmail.com', '$2y$10$gASeJk38pjxopv1.iqoeeOq1JVGkl4E0vMatR8IvqiPQMlXAFPql6', NULL, '2026-01-03 10:00:00');

-- 2. TABLA: categorias
INSERT INTO `categorias` (`id`, `nombre`, `descripcion`, `slug`, `imagen`) VALUES 
(1, 'Tortas', 'Tortas clásicas, húmedas y de bizcocho para compartir en familia.', 'tortas', 'cat-tortas.webp'),
(2, 'Tortas Personalizadas', 'Diseños artísticos en fondant y crema hechos a tu medida.', 'tortas-personalizadas', 'cat-personalizadas.webp'),
(3, 'Cupcakes', 'Mini delicias decoradas con toppings y rellenos frutales.', 'cupcakes', 'cat-cupcakes.webp'),
(4, 'Bocaditos', 'Salados y dulces en formato mini perfectos para catering.', 'bocaditos', 'cat-bocaditos.webp'),
(5, 'Empanadas', 'Empanadas con masa de hojaldre hechas en horno de piedra.', 'empanadas', 'cat-empanadas.webp'),
(6, 'Postres', 'Porciones individuales de los postres tradicionales peruanos.', 'postres', 'cat-postres.webp'),
(7, 'Promociones', 'Combos fiesteros y dúos promocionales con descuento especial.', 'promociones', 'cat-promociones.webp');

-- 3. TABLA: productos (20 Productos en total)
INSERT INTO `productos` (`id`, `categoria_id`, `nombre`, `descripcion`, `ingredientes`, `precio`, `imagen`, `disponible`, `visitas`) VALUES 
-- Tortas (Cat 1)
(1, 1, 'Torta Selva Negra Premium', 'Esponjoso bizcocho de chocolate humedecido con almíbar de cerezas, relleno de crema chantilly y cerezas negras marrasquino, cubierto de virutas de chocolate fino.', 'Harina, huevos, azúcar, cacao premium, cerezas marrasquino, crema de leche fresca.', 75.00, 'torta-selva-negra.webp', 1, 245),
(2, 1, 'Torta Tres Leches Clásica', 'Bizcocho de vainilla bañado en nuestra exclusiva mezcla de tres leches (leche condensada, leche evaporada y crema de leche), decorado con merengue suizo y canela molida.', 'Harina de trigo, huevos, leche condensada, leche evaporada, crema de leche, merengue y canela.', 65.00, 'torta-tres-leches.webp', 1, 190),
(3, 1, 'Torta de Chocolate Fudge Familiar', 'Doble capa de bizcocho húmedo de chocolate, relleno y bañado con abundante fudge de chocolate casero y chispas de chocolate bitter.', 'Harina, cacao puro en polvo, fudge de chocolate casero, chispas de chocolate, mantequilla.', 70.00, 'torta-chocolate-fudge.webp', 1, 155),
(4, 1, 'Keke de Novia Tradicional', 'Keke inglés aromático macerado en pisco peruano, cargado de frutos secos (nueces, pasas, castañas, higos secos), ideal para celebraciones solemnes.', 'Harina de trigo, frutos secos, pasas, higos, pisco de Ica, especias dulces, chancaca.', 85.00, 'keke-novia.webp', 1, 80),

-- Tortas Personalizadas (Cat 2)
(5, 2, 'Torta de Bodas Vintage', 'Elegante pastel de tres pisos cubierto en masa elástica (fondant) blanca, decorado con encaje comestible y flores modeladas a mano.', 'Masa elástica, bizcocho con frutos secos macerados, dulce de leche, esencia de almendras.', 320.00, 'torta-bodas.webp', 1, 112),
(6, 2, 'Torta Infantil Unicornio Mágico', 'Torta colorida de doble altura decorada con detalles en fondant dorado (cuerno y orejas) y crines de colores hechas en buttercream.', 'Bizcocho de vainilla multicolor, crema de mantequilla (buttercream), fondant, colorantes vegetales.', 180.00, 'torta-unicornio.webp', 1, 189),
(7, 2, 'Torta Temática Deportiva', 'Torta personalizada con el logo de tu equipo favorito modelado en relieve en masa elástica. Sabor de bizcocho a elección.', 'Bizcocho sabor vainilla o chocolate, manjarblanco, masa elástica de colores.', 210.00, 'torta-deportiva.webp', 1, 95),

-- Cupcakes (Cat 3)
(8, 3, 'Cupcakes de Fresa Silvestre (Caja x6)', 'Cupcakes de vainilla con centro de mermelada artesanal de fresas, cubiertos con frosting cremoso y coronados con fresas frescas de la estación.', 'Harina, huevos, fresas frescas del huerto, queso crema, mantequilla, extracto de vainilla.', 28.00, 'cupcakes-fresa.webp', 1, 67),
(9, 3, 'Cupcakes de Chocolate Fudge (Caja x6)', 'Cupcakes de chocolate rellenos de fudge artesanal y decorados con copos de fudge cremoso y chispas de chocolate.', 'Harina, cacao, fudge casero de chocolate, chispas de chocolate, mantequilla.', 28.00, 'cupcakes-chocolate.webp', 1, 82),
(10, 3, 'Cupcakes Temáticos Cumpleaños (Caja x12)', 'Doce cupcakes con decoraciones personalizadas en masa elástica y buttercream con motivos de celebración.', 'Bizcocho de vainilla y chocolate, buttercream, fondant, confeti comestible.', 55.00, 'cupcakes-tematicos.webp', 1, 74),

-- Bocaditos (Cat 4)
(11, 4, 'Alfajores Tradicionales (Caja x24)', 'Alfajores de maicena extra suaves que se derriten en el paladar, rellenos con abundante manjarblanco y azúcar fina.', 'Fécula de maíz, harina, mantequilla pura, manjarblanco artesanal, azúcar glass.', 22.00, 'bocaditos-alfajores.webp', 1, 134),
(12, 4, 'Empanaditas de Pollo Copetín (Caja x24)', 'Mini empanadas de masa horneada crujiente rellenas de pollo deshilachado con aderezo criollo tradicional.', 'Masa quebrada, pechuga de pollo, cebolla roja, condimentos peruanos, huevo para dorar.', 24.00, 'bocaditos-empanaditas.webp', 1, 110),
(13, 4, 'Tejas Iqueñas Surtidas (Caja x12)', 'Tejas tradicionales de manjarblanco rellenas de pecanas o limón confitado, con cobertura de fondant blanco de azúcar.', 'Pecanas enteras, limón, manjarblanco de olla, cobertura de fondant.', 30.00, 'bocaditos-tejas.webp', 1, 56),

-- Empanadas (Cat 5)
(14, 5, 'Empanada de Carne Clásica', 'Empanada de tamaño regular horneada al punto, rellena de carne picada de res, huevo duro, aceituna negra y pasas.', 'Masa artesanal, carne molida de res, cebolla, pasas, aceituna de mesa, huevo duro.', 6.50, 'empanada-carne.webp', 1, 167),
(15, 5, 'Empanada de Queso y Espinaca', 'Relleno cremoso de espinaca fresca salteada combinada con queso fresco andino y un toque de crema.', 'Masa artesanal, espinacas tiernas, queso fresco regional, crema de leche.', 6.00, 'empanada-espinaca.webp', 1, 92),
(16, 5, 'Empanada de Pollo y Champiñones', 'Deliciosa masa rellena de pechuga de pollo en cubos con champiñones salteados en salsa blanca ligera.', 'Masa artesanal, pechuga de pollo, champiñones frescos, salsa blanca, cebolla.', 6.50, 'empanada-pollo.webp', 1, 108),

-- Postres (Cat 6)
(17, 6, 'Suspiro a la Limeña Individual', 'Dulce tradicional limeño hecho a base de leche condensada y yemas de huevo, cubierto con merengue al oporto y canela.', 'Leche condensada, leche evaporada, yemas de huevo, vino oporto, canela en polvo.', 7.00, 'postre-suspiro.webp', 1, 128),
(18, 6, 'Pie de Limón Premium', 'Base crocante de galletas de mantequilla, relleno cremoso con jugo de limón peruano y cubierto con merengue italiano dorado.', 'Galleta de vainilla, mantequilla, jugo de limón puro, leche condensada, merengue.', 8.50, 'postre-pie-limon.webp', 1, 143),
(19, 6, 'Tarta de Fresa y Crema Pastelera', 'Base de tarta dulce rellena de suave crema pastelera casera, decorada con fresas frescas abrillantadas.', 'Masa de tarta, crema pastelera, fresas enteras, jalea de brillo.', 8.00, 'postre-tarta-fresa.webp', 1, 115),

-- Promociones (Cat 7)
(20, 7, 'Combo Fiesta Willy', 'Torta mediana para 15 personas (Tres Leches o Selva Negra) + 12 cupcakes de vainilla + 24 alfajores artesanales.', 'Torta de catálogo, 12 cupcakes tradicionales, 24 alfajores de maicena.', 110.00, 'promo-combo-fiesta.webp', 1, 280),
(21, 7, 'Dúo de Empanadas + Bebida', 'Dos empanadas a elección de la vitrina (carne o espinaca) acompañadas de una chicha morada helada o gaseosa personal.', '2 empanadas regulares, vaso de chicha morada o gaseosa de 300ml.', 12.00, 'promo-duo-empanadas.webp', 1, 112),
(22, 7, 'Pack Cumpleaños Exprés', 'Torta Tres Leches mediana + Caja de 6 cupcakes de chocolate, perfecta para celebraciones improvisadas.', 'Torta Tres Leches mediana, caja de 6 cupcakes de chocolate.', 85.00, 'promo-cumpleanos-expres.webp', 1, 145);


-- 4. TABLA: pedidos
INSERT INTO `pedidos` (`id`, `codigo_pedido`, `nombre_cliente`, `apellidos_cliente`, `telefono`, `correo`, `fecha_entrega`, `total`, `estado`, `observaciones`, `creado_en`) VALUES 
(1, 'PED-20260102-01', 'Juan', 'Pérez Gómez', '988223344', 'juan.perez@gmail.com', '2026-01-03', 75.00, 'Entregado', 'Torta Selva Negra Premium para cumpleaños.', '2026-01-02 10:30:00'),
(2, 'PED-20260105-01', 'Rosa', 'Mendoza Quispe', '987123456', 'rosa.mendoza@gmail.com', '2026-01-06', 75.00, 'Entregado', 'Torta Selva Negra, escribir "Feliz Cumpleaños Mamá Rosa"', '2026-01-05 10:15:00'),
(3, 'PED-20260108-01', 'Raúl', 'Castro L.', '922334455', 'rcastro@gmail.com', '2026-01-10', 65.00, 'Entregado', 'Torta Tres Leches para bautizo.', '2026-01-08 14:20:00'),
(4, 'PED-20260112-02', 'Carlos', 'Villanueva R.', '956789123', 'carlos.villanueva@outlook.com', '2026-01-14', 110.00, 'Entregado', 'Combo Fiesta Willy. Cupcakes de chocolate.', '2026-01-12 15:30:00'),
(5, 'PED-20260115-01', 'Liliana', 'Sánchez', '912345678', 'lili.sanchez@gmail.com', '2026-01-17', 22.00, 'Entregado', 'Una caja de alfajores tradicionales.', '2026-01-15 09:00:00'),
(6, 'PED-20260118-03', 'Ana María', 'Guerrero Prado', '941256347', 'am.guerrero@gmail.com', '2026-01-19', 24.00, 'Entregado', 'Empanaditas de Pollo para reunión.', '2026-01-18 09:00:00'),
(7, 'PED-20260120-01', 'Felipe', 'Maldonado', '933557799', 'felipe@outlook.com', '2026-01-22', 13.00, 'Entregado', '2 empanadas de carne.', '2026-01-20 11:10:00'),
(8, 'PED-20260124-04', 'Jorge', 'Paredes Santillán', '912837465', 'jorge.paredes@gmail.com', '2026-01-25', 180.00, 'Entregado', 'Torta Infantil Unicornio.', '2026-01-24 16:20:00'),
(9, 'PED-20260126-01', 'Camila', 'Vargas', '988552211', 'camila.v@gmail.com', '2026-01-28', 56.00, 'Entregado', '2 cajas de cupcakes de fresa.', '2026-01-26 14:30:00'),
(10, 'PED-20260128-05', 'Mariana', 'Cáceres P.', '993847562', 'mariana.c@gmail.com', '2026-01-29', 320.00, 'Entregado', 'Torta de Bodas Vintage de 3 pisos.', '2026-01-28 11:40:00'),
(11, 'PED-20260131-06', 'Luis', 'Sánchez Díaz', '928374651', 'luis.sanchez@outlook.com', '2026-02-01', 383.50, 'Entregado', 'Keke de Novia (85) + Torta de Bodas (320) con descuento especial (383.50).', '2026-01-31 18:10:00');

INSERT INTO `pedidos` (`id`, `codigo_pedido`, `nombre_cliente`, `apellidos_cliente`, `telefono`, `correo`, `fecha_entrega`, `total`, `estado`, `observaciones`, `creado_en`) VALUES 
(12, 'PED-20260201-01', 'Mateo', 'Solís', '944662288', 'mateos@gmail.com', '2026-02-02', 28.00, 'Entregado', '1 caja de cupcakes de chocolate.', '2026-02-01 10:00:00'),
(13, 'PED-20260203-01', 'Sofía', 'López Vargas', '984561237', 'sofia.lopezv@gmail.com', '2026-02-05', 56.00, 'Entregado', '2 cajas de cupcakes de fresa para regalo.', '2026-02-03 14:00:00'),
(14, 'PED-20260206-01', 'Hernán', 'Ruiz', '977551122', 'hruiz@gmail.com', '2026-02-07', 70.00, 'Entregado', 'Torta de Chocolate Fudge Familiar.', '2026-02-06 15:30:00'),
(15, 'PED-20260208-01', 'Patricia', 'Quispe', '966221133', 'pattyq@outlook.com', '2026-02-10', 85.00, 'Entregado', 'Pack Cumpleaños Exprés.', '2026-02-08 09:20:00'),
(16, 'PED-20260210-02', 'Miguel', 'Bustamante T.', '911224455', 'mbustamante@gmail.com', '2026-02-12', 65.00, 'Entregado', 'Torta Tres Leches Clásica.', '2026-02-10 11:15:00'),
(17, 'PED-20260212-03', 'Renzo', 'Chávez Meléndez', '988776655', 'renzo.chavez@outlook.com', '2026-02-14', 103.00, 'Entregado', 'Torta Selva Negra Premium (75) + Cupcakes de chocolate (28).', '2026-02-12 17:45:00'),
(18, 'PED-20260213-04', 'Andrea', 'Pinto Flores', '955443322', 'andrea.pinto@gmail.com', '2026-02-14', 28.00, 'Entregado', 'Cupcakes de Chocolate con dedicatoria.', '2026-02-13 09:30:00'),
(19, 'PED-20260214-05', 'Daniel', 'Gutiérrez A.', '999888777', 'daniel.g@outlook.com', '2026-02-14', 110.00, 'Entregado', 'Combo Fiesta Willy para San Valentín.', '2026-02-14 08:00:00'),
(20, 'PED-20260218-06', 'Patty', 'Gomez R.', '933442211', 'patty.g@gmail.com', '2026-02-20', 75.00, 'Entregado', 'Torta Selva Negra para cumpleaños.', '2026-02-18 10:20:00'),
(21, 'PED-20260220-01', 'Arturo', 'Vela', '922558811', 'avela@gmail.com', '2026-02-22', 170.00, 'Entregado', '2 Tortas Tres Leches (130) + 1 Torta de Chocolate (70) (precio con descuento 170).', '2026-02-20 14:00:00'),
(22, 'PED-20260222-07', 'Eduardo', 'Morales', '922446688', 'edu.morales@gmail.com', '2026-02-23', 41.00, 'Entregado', 'Empanaditas de pollo (24) + Pie de limón (17).', '2026-02-22 15:10:00'),
(23, 'PED-20260225-08', 'Gisela', 'Ramos S.', '977553311', 'gisela.ramos@gmail.com', '2026-02-27', 320.00, 'Entregado', 'Torta de Bodas de 3 pisos.', '2026-02-25 12:00:00'),
(24, 'PED-20260228-09', 'David', 'Suárez', '966332211', 'dsuarez@gmail.com', '2026-03-01', 246.50, 'Entregado', 'Torta Unicornio (180) + Cupcakes fresa (28) + Alfajores (22) + Empanada carne (6.5) + Pie de limón (8.5) (precio: 245).', '2026-02-28 16:50:00');


INSERT INTO `pedidos` (`id`, `codigo_pedido`, `nombre_cliente`, `apellidos_cliente`, `telefono`, `correo`, `fecha_entrega`, `total`, `estado`, `observaciones`, `creado_en`) VALUES 
(25, 'PED-20260302-01', 'Carmen', 'Paredes', '912384756', 'carmen.p@gmail.com', '2026-03-03', 70.00, 'Entregado', 'Torta de Chocolate Fudge.', '2026-03-02 09:30:00'),
(26, 'PED-20260304-01', 'Katy', 'Arias T.', '912345678', 'katy.arias@gmail.com', '2026-03-05', 75.00, 'Entregado', 'Torta Selva Negra Premium.', '2026-03-04 11:30:00'),
(27, 'PED-20260308-01', 'Roberto', 'Carlos', '955112233', 'roberto@gmail.com', '2026-03-09', 28.00, 'Entregado', 'Caja de cupcakes de fresa.', '2026-03-08 15:00:00'),
(28, 'PED-20260310-02', 'Francisco', 'Pinedo B.', '923456789', 'fpinedo@gmail.com', '2026-03-12', 65.00, 'Entregado', 'Torta Tres Leches Clásica.', '2026-03-10 14:15:00'),
(29, 'PED-20260313-01', 'Luz', 'Benites', '977223344', 'luz.b@gmail.com', '2026-03-14', 85.00, 'Entregado', 'Keke de Novia Tradicional.', '2026-03-13 10:00:00'),
(30, 'PED-20260315-03', 'Humberto', 'Castro', '934567890', 'hcastro@outlook.com', '2026-03-17', 110.00, 'Entregado', 'Combo Fiesta Willy. Torta Tres Leches.', '2026-03-15 16:00:00'),
(31, 'PED-20260320-04', 'Isabel', 'Soto R.', '945678901', 'isoto@gmail.com', '2026-03-22', 180.00, 'Entregado', 'Torta Infantil Unicornio Mágico.', '2026-03-20 09:45:00'),
(32, 'PED-20260323-05', 'Julio', 'Valdivia M.', '956789012', 'jvaldivia@gmail.com', '2026-03-25', 46.00, 'Entregado', 'Caja de alfajores + Empanaditas.', '2026-03-23 10:20:00'),
(33, 'PED-20260325-01', 'Elena', 'Paz', '999112233', 'epaz@outlook.com', '2026-03-26', 12.00, 'Entregado', 'Dúo de empanadas + bebida.', '2026-03-25 12:40:00'),
(34, 'PED-20260327-06', 'Lucía', 'Palomino', '967890123', 'lpalomino@outlook.com', '2026-03-29', 71.50, 'Entregado', 'Torta Tres Leches (65) + 1 empanada de carne (6.5).', '2026-03-27 15:35:00'),
(35, 'PED-20260330-07', 'Manuel', 'Salazar', '978901234', 'msalazar@gmail.com', '2026-03-31', 313.00, 'Entregado', 'Torta de Bodas de 3 pisos con descuento (313).', '2026-03-30 13:10:00');


INSERT INTO `pedidos` (`id`, `codigo_pedido`, `nombre_cliente`, `apellidos_cliente`, `telefono`, `correo`, `fecha_entrega`, `total`, `estado`, `observaciones`, `creado_en`) VALUES 
(36, 'PED-20260402-01', 'Norma', 'Ortega S.', '989012345', 'nortega@gmail.com', '2026-04-03', 75.00, 'Entregado', 'Torta Selva Negra.', '2026-04-02 10:50:00'),
(37, 'PED-20260405-01', 'Federico', 'Ponce', '922883344', 'fponce@gmail.com', '2026-04-06', 6.50, 'Entregado', '1 empanada de pollo.', '2026-04-05 13:20:00'),
(38, 'PED-20260408-02', 'Oscar', 'Herrera', '990123456', 'oherrera@gmail.com', '2026-04-10', 110.00, 'Entregado', 'Combo Fiesta Willy.', '2026-04-08 14:00:00'),
(39, 'PED-20260410-01', 'Gladys', 'Yance', '955448811', 'gyance@gmail.com', '2026-04-12', 30.00, 'Entregado', 'Caja de tejas iqueñas.', '2026-04-10 10:15:00'),
(40, 'PED-20260414-03', 'Pilar', 'Miranda', '901234567', 'pmiranda@outlook.com', '2026-04-15', 65.00, 'Entregado', 'Torta Tres Leches Clásica.', '2026-04-14 09:10:00'),
(41, 'PED-20260416-01', 'Esteban', 'Quito', '988554422', 'equito@gmail.com', '2026-04-17', 28.00, 'Entregado', 'Caja de cupcakes de chocolate.', '2026-04-16 11:30:00'),
(42, 'PED-20260418-04', 'Raúl', 'Zegarra', '912345670', 'rzegarra@gmail.com', '2026-04-20', 180.00, 'Entregado', 'Torta Unicornio.', '2026-04-18 16:30:00'),
(43, 'PED-20260420-01', 'Javier', 'Mas', '944332211', 'jmas@gmail.com', '2026-04-21', 70.00, 'Entregado', 'Torta Fudge de chocolate.', '2026-04-20 09:00:00'),
(44, 'PED-20260422-05', 'Silvia', 'Reyes P.', '923456701', 'sreyes@gmail.com', '2026-04-24', 50.00, 'Entregado', 'Caja alfajores + Cupcakes chocolate.', '2026-04-22 11:20:00'),
(45, 'PED-20260426-06', 'Tomás', 'Falconí', '934567012', 'tfalconi@gmail.com', '2026-04-28', 123.50, 'Entregado', 'Torta Tres Leches (65) + Cupcakes fresa (28) + Empanaditas pollo (24) + Empanada carne (6.5).', '2026-04-26 15:40:00'),
(46, 'PED-20260429-07', 'Ursula', 'Vega L.', '945670123', 'uvega@outlook.com', '2026-04-30', 288.50, 'Entregado', 'Torta de Bodas con rebaja especial (288.50).', '2026-04-29 13:00:00');


INSERT INTO `pedidos` (`id`, `codigo_pedido`, `nombre_cliente`, `apellidos_cliente`, `telefono`, `correo`, `fecha_entrega`, `total`, `estado`, `observaciones`, `creado_en`) VALUES 
(47, 'PED-20260502-01', 'Victoria', 'Vera', '956789034', 'vvera@gmail.com', '2026-05-04', 75.00, 'Entregado', 'Torta Selva Negra Premium.', '2026-05-02 10:10:00'),
(48, 'PED-20260503-01', 'Nadia', 'Comaneci', '999888555', 'nadia@gmail.com', '2026-05-04', 85.00, 'Entregado', 'Pack Cumpleaños Exprés.', '2026-05-03 16:30:00'),
(49, 'PED-20260505-02', 'Walter', 'Flores', '967890345', 'wflores@gmail.com', '2026-05-07', 65.00, 'Entregado', 'Torta Tres Leches Clásica.', '2026-05-05 14:20:00'),
(50, 'PED-20260506-01', 'Teresa', 'Calcuta', '911556677', 'teresa@gmail.com', '2026-05-08', 30.00, 'Entregado', 'Caja de tejas iqueñas.', '2026-05-06 10:00:00'),
(51, 'PED-20260508-03', 'Ximena', 'Cano', '978903456', 'xcano@outlook.com', '2026-05-10', 110.00, 'Entregado', 'Combo Fiesta Willy para almuerzo familiar.', '2026-05-08 17:30:00'),
(52, 'PED-20260509-04', 'Yolanda', 'Rojas', '989034567', 'yrojas@gmail.com', '2026-05-10', 153.00, 'Entregado', 'Torta Tres Leches (65) + Torta Selva Negra (75) + 2 empanadas de carne (13).', '2026-05-09 09:15:00'),
(53, 'PED-20260510-05', 'Zacarias', 'Tello', '990123478', 'ztello@gmail.com', '2026-05-10', 75.00, 'Entregado', 'Torta Selva Negra urgente.', '2026-05-10 08:30:00'),
(54, 'PED-20260512-06', 'Abel', 'Gomez', '901234789', 'agomez@gmail.com', '2026-05-14', 180.00, 'Entregado', 'Torta Unicornio.', '2026-05-12 11:45:00'),
(55, 'PED-20260514-01', 'Fidel', 'Castro', '933556622', 'fidel@gmail.com', '2026-05-15', 70.00, 'Entregado', 'Torta de chocolate fudge.', '2026-05-14 13:00:00'),
(56, 'PED-20260515-07', 'Blanca', 'Paz', '912347890', 'bpaz@outlook.com', '2026-05-17', 28.00, 'Entregado', 'Caja de cupcakes de fresa.', '2026-05-15 15:00:00'),
(57, 'PED-20260518-08', 'César', 'Polo', '923478901', 'cpolo@gmail.com', '2026-05-20', 46.00, 'Entregado', 'Caja alfajores + Empanaditas copetín.', '2026-05-18 13:25:00'),
(58, 'PED-20260522-09', 'Diana', 'León', '934789012', 'dleon@gmail.com', '2026-05-24', 320.00, 'Entregado', 'Torta de Bodas Vintage.', '2026-05-22 10:00:00'),
(59, 'PED-20260525-10', 'Elena', 'Guillen', '945678012', 'eguillen@gmail.com', '2026-05-27', 71.50, 'Entregado', 'Torta Tres Leches + 1 empanada carne.', '2026-05-25 16:10:00'),
(60, 'PED-20260528-11', 'Félix', 'Marín', '956789023', 'fmarin@outlook.com', '2026-05-30', 110.00, 'Entregado', 'Combo Fiesta Willy.', '2026-05-28 14:00:00'),
(61, 'PED-20260530-12', 'Gloria', 'Chirinos', '967890134', 'gchirinos@gmail.com', '2026-06-01', 379.00, 'Entregado', 'Torta de Bodas (320) + Torta Tres Leches (65) (descuento aplicado 379).', '2026-05-30 18:30:00');


INSERT INTO `pedidos` (`id`, `codigo_pedido`, `nombre_cliente`, `apellidos_cliente`, `telefono`, `correo`, `fecha_entrega`, `total`, `estado`, `observaciones`, `creado_en`) VALUES 
(62, 'PED-20260601-01', 'Héctor', 'Lavoe', '922441155', 'hector@gmail.com', '2026-06-02', 70.00, 'Entregado', 'Torta de Chocolate.', '2026-06-01 09:20:00'),
(63, 'PED-20260603-01', 'Hugo', 'Coronado', '978901245', 'hcoronado@gmail.com', '2026-06-05', 75.00, 'Entregado', 'Torta Selva Negra Premium.', '2026-06-03 11:20:00'),
(64, 'PED-20260606-01', 'Rubén', 'Blades', '955662288', 'ruben@gmail.com', '2026-06-07', 85.00, 'Entregado', 'Pack Cumpleaños Exprés.', '2026-06-06 10:00:00'),
(65, 'PED-20260608-02', 'Irene', 'Bendezú', '989012356', 'ibendezu@gmail.com', '2026-06-10', 65.00, 'Entregado', 'Torta Tres Leches Clásica.', '2026-06-08 14:40:00'),
(66, 'PED-20260610-01', 'Cheo', 'Feliciano', '911334455', 'cheo@gmail.com', '2026-06-11', 28.00, 'Entregado', 'Caja de cupcakes de chocolate.', '2026-06-10 16:30:00'),
(67, 'PED-20260612-03', 'Jaime', 'Cárdenas', '990123467', 'jcardenas@outlook.com', '2026-06-14', 110.00, 'Entregado', 'Combo Fiesta Willy para el Día del Padre.', '2026-06-12 17:00:00'),
(68, 'PED-20260614-04', 'Karla', 'Zela', '901234578', 'kzela@gmail.com', '2026-06-14', 28.00, 'Entregado', 'Cupcakes con dedicatoria "Feliz Día Papá".', '2026-06-14 09:00:00'),
(69, 'PED-20260618-05', 'Lorenzo', 'Malca', '912345689', 'lmalca@gmail.com', '2026-06-20', 180.00, 'Entregado', 'Torta Unicornio.', '2026-06-18 12:15:00'),
(70, 'PED-20260622-06', 'Mónica', 'Salinas', '923456790', 'msalinas@outlook.com', '2026-06-24', 46.00, 'Entregado', 'Caja de alfajores + Empanaditas.', '2026-06-22 10:30:00'),
(71, 'PED-20260625-07', 'Néstor', 'Prada', '934567801', 'nprada@gmail.com', '2026-06-27', 320.00, 'Entregado', 'Torta de Bodas Vintage.', '2026-06-25 15:45:00'),
(72, 'PED-20260628-08', 'Olga', 'Linares', '945678912', 'olinares@gmail.com', '2026-06-29', 246.00, 'Entregado', 'Torta Tres Leches (65) + Combo Fiesta Willy (110) + Torta Chocolate (70) (precio con descuento 246).', '2026-06-28 11:00:00'),
(73, 'PED-20260630-09', 'Pedro', 'Neyra', '956789023', 'pneyra@gmail.com', '2026-07-01', 75.00, 'Entregado', 'Torta Selva Negra.', '2026-06-30 18:00:00');


INSERT INTO `pedidos` (`id`, `codigo_pedido`, `nombre_cliente`, `apellidos_cliente`, `telefono`, `correo`, `fecha_entrega`, `total`, `estado`, `observaciones`, `creado_en`) VALUES 
(74, 'PED-20260701-01', 'Juan', 'Pérez Gómez', '988223344', 'juan.perez@gmail.com', '2026-07-02', 75.00, 'Entregado', 'Torta Selva Negra Premium para cumpleaños, escribir "Feliz Cumpleaños Juan" en la caja.', '2026-07-01 10:30:00'),
(75, 'PED-20260702-02', 'María', 'López Vega', '955443322', 'maria.lopez@outlook.com', '2026-07-04', 180.00, 'Entregado', 'Torta Unicornio. Favor de poner el nombre "Sofía" y vela con el número 5.', '2026-07-02 14:15:00'),
(76, 'PED-20260704-03', 'Carlos', 'Guerrero R.', '911223344', 'carlos.guerrero@gmail.com', '2026-07-08', 110.00, 'Listo', 'Combo Fiesta Willy. Los cupcakes que sean de chocolate fudge, por favor.', '2026-07-04 16:45:00'),
(77, 'PED-20260705-04', 'Ana', 'Mendoza S.', '977665544', 'ana.mendoza@yahoo.com', '2026-07-10', 93.00, 'Confirmado', 'Torta Tres Leches (65) + Caja de cupcakes de fresa (28). Entregar a las 4:00 PM.', '2026-07-05 09:10:00'),
(78, 'PED-20260706-05', 'Luisa', 'Torres Prado', '933445566', 'luisa.torres@gmail.com', '2026-07-12', 320.00, 'Pendiente', 'Torta de Bodas Vintage de 3 pisos. Confirmamos los sabores por teléfono.', '2026-07-06 18:20:00'),
(79, 'PED-20260706-06', 'Jorge', 'Ramírez T.', '922887766', 'jorge.ramirez@gmail.com', '2026-07-07', 22.00, 'En Produccion', 'Caja de alfajores tradicionales para regalo.', '2026-07-06 19:40:00'),
(80, 'PED-20260706-07', 'Patricia', 'Díaz R.', '944332211', 'patricia.diaz@outlook.com', '2026-07-06', 44.00, 'Cancelado', 'Prueba de pedido cancelado por cliente.', '2026-07-06 11:00:00');


-- 5. TABLA: detalle_pedidos
INSERT INTO `detalle_pedidos` (`pedido_id`, `producto_id`, `cantidad`, `precio_unitario`) VALUES 
-- Enero
(1, 1, 1, 75.00),
(2, 1, 1, 75.00),
(3, 2, 1, 65.00),
(4, 20, 1, 110.00),
(5, 11, 1, 22.00),
(6, 12, 1, 24.00),
(7, 14, 2, 6.50),
(8, 6, 1, 180.00),
(9, 8, 2, 28.00),
(10, 5, 1, 320.00),
(11, 4, 1, 85.00), (11, 5, 1, 320.00), -- Total 405 (precio neto con descuento a 383.50 en la cabecera)

-- Febrero
(12, 9, 1, 28.00),
(13, 8, 2, 28.00),
(14, 3, 1, 70.00),
(15, 22, 1, 85.00),
(16, 2, 1, 65.00),
(17, 1, 1, 75.00), (17, 9, 1, 28.00),
(18, 9, 1, 28.00),
(19, 20, 1, 110.00),
(20, 1, 1, 75.00),
(21, 2, 2, 65.00), (21, 3, 1, 70.00), -- Total 200 (descuento a 170 en cabecera)
(22, 12, 1, 24.00), (22, 18, 2, 8.50),
(23, 5, 1, 320.00),
(24, 6, 1, 180.00), (24, 8, 1, 28.00), (24, 11, 1, 22.00), (24, 14, 1, 6.50), (24, 18, 1, 8.50),

-- Marzo
(25, 3, 1, 70.00),
(26, 1, 1, 75.00),
(27, 8, 1, 28.00),
(28, 2, 1, 65.00),
(29, 4, 1, 85.00),
(30, 20, 1, 110.00),
(31, 6, 1, 180.00),
(32, 11, 1, 22.00), (32, 12, 1, 24.00),
(33, 21, 1, 12.00),
(34, 2, 1, 65.00), (34, 14, 1, 6.50),
(35, 5, 1, 320.00), -- Descuento en cabecera

-- Abril
(36, 1, 1, 75.00),
(37, 16, 1, 6.50),
(38, 20, 1, 110.00),
(39, 13, 1, 30.00),
(40, 2, 1, 65.00),
(41, 9, 1, 28.00),
(42, 6, 1, 180.00),
(43, 3, 1, 70.00),
(44, 11, 1, 22.00), (44, 9, 1, 28.00),
(45, 2, 1, 65.00), (45, 8, 1, 28.00), (45, 12, 1, 24.00), (45, 14, 1, 6.50),
(46, 5, 1, 320.00), -- Descuento en cabecera

-- Mayo
(47, 1, 1, 75.00),
(48, 22, 1, 85.00),
(49, 2, 1, 65.00),
(50, 13, 1, 30.00),
(51, 20, 1, 110.00),
(52, 2, 1, 65.00), (52, 1, 1, 75.00), (52, 14, 2, 6.50),
(53, 1, 1, 75.00),
(54, 6, 1, 180.00),
(55, 3, 1, 70.00),
(56, 8, 1, 28.00),
(57, 11, 1, 22.00), (57, 12, 1, 24.00),
(58, 5, 1, 320.00),
(59, 2, 1, 65.00), (59, 14, 1, 6.50),
(60, 20, 1, 110.00),
(61, 5, 1, 320.00), (61, 2, 1, 65.00),

-- Junio
(62, 3, 1, 70.00),
(63, 1, 1, 75.00),
(64, 22, 1, 85.00),
(65, 2, 1, 65.00),
(66, 9, 1, 28.00),
(67, 20, 1, 110.00),
(68, 10, 1, 55.00), -- Cupcakes x12 (55 en catálogo, precio rebajado en cabecera a 28 por promo)
(69, 6, 1, 180.00),
(70, 11, 1, 22.00), (70, 12, 1, 24.00),
(71, 5, 1, 320.00),
(72, 2, 1, 65.00), (72, 20, 1, 110.00), (72, 3, 1, 70.00),
(73, 1, 1, 75.00),

-- Julio
(74, 1, 1, 75.00),
(75, 6, 1, 180.00),
(76, 20, 1, 110.00),
(77, 2, 1, 65.00), (77, 8, 1, 28.00),
(78, 5, 1, 320.00),
(79, 11, 1, 22.00),
(80, 11, 2, 22.00);


-- 6. TABLA: contactos
INSERT INTO `contactos` (`id`, `nombre`, `correo`, `mensaje`, `leido`, `creado_en`) VALUES 
(1, 'Ricardo Flores', 'ricardo.flores@gmail.com', 'Hola, hacen entregas a domicilio en el anexo de Jicamarca? Cuál es el costo de envío?', 1, '2026-01-10 11:20:00'),
(2, 'Liliana Castro', 'lili.castro@gmail.com', 'Buenas, hacen tortas para bodas de oro con decoraciones plateadas? Qué sabores recomiendan?', 1, '2026-02-14 10:15:00'),
(3, 'Mariano Rivera', 'mariano.rivera@hotmail.com', 'Me interesa una cotización de 100 mini empanadas y 100 alfajores para un bautizo el 22 de marzo.', 1, '2026-03-05 16:30:00'),
(4, 'Susana Díaz', 'susy.diaz@gmail.com', 'Hola, tienen pasteles sin gluten o aptos para diabéticos? Gracias.', 1, '2026-04-12 09:40:00'),
(5, 'Roberto Gómez', 'roberto.g@outlook.com', 'Buenas tardes, quisiera saber el precio de una torta temática de fútbol de Alianza Lima para 30 personas.', 1, '2026-04-20 15:10:00'),
(6, 'Elena Ramos', 'elena.ramos@gmail.com', 'Estimados, escribo para felicitarles por la torta de bodas que nos prepararon en mayo. Quedó hermosa y deliciosa.', 1, '2026-05-28 11:00:00'),
(7, 'Felipe Ángeles', 'felipe.a@hotmail.com', 'Hola, quisiera cotizar 50 cupcakes temáticos corporativos para un aniversario de empresa el 15 de julio.', 1, '2026-06-15 14:25:00'),
(8, 'Patricia Torres', 'patricia.t@gmail.com', 'Tienen delivery de postres individuales para Lurigancho hoy domingo por la tarde?', 1, '2026-06-21 16:50:00'),
(9, 'Daniel Alva', 'dalva@outlook.com', 'Hola, me gustaría saber si hacen descuentos especiales para juntas vecinales de Jicamarca.', 1, '2026-06-28 10:00:00'),
(10, 'Gisela Ortiz', 'gisela.ortiz@gmail.com', 'Buenas tardes, quería cotizar una torta personalizada de dos pisos temática de Spiderman para el 25 de julio. Cuánto tiempo antes debo hacer el pedido?', 0, '2026-07-02 15:30:00'),
(11, 'Miguel Ángel', 'm.angel@gmail.com', 'Estimados, tienen algún descuento para compras corporativas de bocaditos para fiestas de oficina?', 0, '2026-07-06 10:15:00'),
(12, 'Sandra Montenegro', 'sandra.m@gmail.com', 'Hola, acabo de registrar un pedido por la web. ¿Me pueden confirmar si les llegó correctamente al sistema?', 0, '2026-07-06 20:00:00');
