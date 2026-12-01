USE ecojin;

-- Vaciar las tablas para poder ejecutar el script varias veces
DELETE FROM productos;
DELETE FROM categorias;
ALTER TABLE productos AUTO_INCREMENT = 1;
ALTER TABLE categorias AUTO_INCREMENT = 1;

-- Categorías (id del 1 al 9, en este orden)
INSERT INTO categorias (nombre) VALUES
('Eco-Jin'),
('Hogar'),
('Lavandería'),
('Utensilios'),
('Ambientación'),
('Cuidado personal'),
('Perfumería y belleza'),
('Mascotas'),
('Accesorios');

-- Productos
INSERT INTO productos (nombre, descripcion, precio, imagen, stock, id_categoria) VALUES
('Eco Jin óleo', 'Para muebles claros, reparador, restaurador, abrillantador', 17.55, 'ecojin_oleo_claro.jpg', 10, 1),
('Fresh Atlantis', 'Fregasuelos efecto ambientador', 19.99, 'fregasuelos_azul_elixir.jpg', 8, 2),
('Lavavajillas Chronos', 'Lavavajillas manual ultraconcentrado', 6.55, 'lavavajilla_chronos_black.jpg', 15, 2),
('Pack 3 bolsas de basura', 'Tamaños 120L - 60 L - 30 L, iguales o combinadas', 13.95, 'bolsas_basura.jpg', 24, 2),
('Detergente Laboncler', 'Líquido con fresco aroma marino', 16.45, 'detergente_laboncler.jpg', 22, 3),
('Suavizante', 'Líquido con aroma a coco y vainilla', 16.45, 'suavizante_coco_vainilla.jpg', 18, 3),
('Combo escobero', 'La mayor calidad de escobas para tu hogar', 25.25, 'combo_escobero.jpg', 19, 4),
('Cubo plegable', 'Calidad increíble, resistencia a químicos, fácil y rápido de plegar', 11.00, 'cubo_plegable.jpg', 25, 4),
('Bálsamo labial', 'Regenera, suaviza y nutre protegiendo tus labios', 4.51, 'balsamo_labial_frambuesa.jpg', 14, 6),
('Jabón de aloe vera', 'Calma y repara', 8.95, 'jabon_aloe_vera.jpg', 19, 6),
('Body Mist Acapulco Beach', 'Suavidad para tu piel', 9.00, 'body_mist_acapulco_beach.jpg', 27, 7),
('Tramontanna White', 'Champú para mascotas de pelo blanco', 19.95, 'champu_perro_tramontanna_white.jpg', 22, 8);
