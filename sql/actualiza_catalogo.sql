-- crafted | Pone al día una base de datos creada antes del 1 de diciembre de 2026.
-- Se puede importar varias veces sin problema (phpMyAdmin > Importar). No borra cuentas, carritos ni compras.
SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci;
USE crafted;

-- 1. Fotos nuevas. Solo cambia los productos que siguen con la ilustración original;
--    no toca las fotos subidas desde administración.
UPDATE productos SET foto='assets/img/product_01.webp' WHERE foto='assets/img/product_01.svg';
UPDATE productos SET foto='assets/img/product_02.webp' WHERE foto='assets/img/product_02.svg';
UPDATE productos SET foto='assets/img/product_03.webp' WHERE foto='assets/img/product_03.svg';
UPDATE productos SET foto='assets/img/product_04.webp' WHERE foto='assets/img/product_04.svg';
UPDATE productos SET foto='assets/img/product_05.webp' WHERE foto='assets/img/product_05.svg';
UPDATE productos SET foto='assets/img/product_06.webp' WHERE foto='assets/img/product_06.svg';
UPDATE productos SET foto='assets/img/product_07.webp' WHERE foto='assets/img/product_07.svg';
UPDATE productos SET foto='assets/img/product_10.webp' WHERE foto='assets/img/product_10.svg';
UPDATE productos SET foto='assets/img/product_11.webp' WHERE foto='assets/img/product_11.svg';
UPDATE productos SET foto='assets/img/product_12.webp' WHERE foto='assets/img/product_12.svg';
UPDATE productos SET foto='assets/img/product_13.webp' WHERE foto='assets/img/product_13.svg';
UPDATE productos SET foto='assets/img/product_15.webp' WHERE foto='assets/img/product_15.svg';
UPDATE productos SET foto='assets/img/product_16.webp' WHERE foto='assets/img/product_16.svg';
UPDATE productos SET foto='assets/img/product_17.webp' WHERE foto='assets/img/product_17.svg';
UPDATE productos SET foto='assets/img/product_18.webp' WHERE foto='assets/img/product_18.svg';
UPDATE productos SET foto='assets/img/product_19.webp' WHERE foto='assets/img/product_19.svg';
UPDATE productos SET foto='assets/img/product_20.webp' WHERE foto='assets/img/product_20.svg';
UPDATE productos SET foto='assets/img/product_32.webp' WHERE foto='assets/img/product_32.svg';
UPDATE productos SET foto='assets/img/product_33.webp' WHERE foto='assets/img/product_33.svg';
UPDATE productos SET foto='assets/img/product_34.webp' WHERE foto='assets/img/product_34.svg';
UPDATE productos SET foto='assets/img/product_35.webp' WHERE foto='assets/img/product_35.svg';

-- 2. Nombres de fibras que repetían la palabra "Fibra".
UPDATE productos SET nombre='Fibra de avena' WHERE nombre='Fibra Fibra de avena';
UPDATE productos SET nombre='Fibra de acacia' WHERE nombre='Fibra Fibra de acacia';
UPDATE productos SET nombre='Fibra de manzana' WHERE nombre='Fibra Fibra de manzana';

-- 3. Barritas: las cajas pasan de 6 y 12 piezas a 15 y 30 piezas.
UPDATE presentaciones SET nombre='Barritas · 15 piezas', porciones=15, precio_base=280, descripcion='Caja con quince barritas de demostración' WHERE nombre='Barritas · 6 piezas';
UPDATE presentaciones SET nombre='Barritas · 30 piezas', porciones=30, precio_base=530, descripcion='Caja con treinta barritas de demostración' WHERE nombre='Barritas · 12 piezas';
UPDATE productos SET nombre='Pack Barritas · 15 piezas', precio=390, descripcion='Caja con quince barritas de demostración. Presentación ilustrativa para catálogo.' WHERE nombre='Pack Barritas · 6 piezas';
UPDATE productos SET nombre='Pack Barritas · 30 piezas', precio=640, descripcion='Caja con treinta barritas de demostración. Presentación ilustrativa para catálogo.' WHERE nombre='Pack Barritas · 12 piezas';
