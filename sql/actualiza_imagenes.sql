-- crafted | Actualiza las fotos de los productos en una base de datos ya creada.
-- Solo cambia los productos que siguen con la ilustración original; no toca fotos subidas desde administración.
-- Se puede importar varias veces sin problema (phpMyAdmin > base crafted > Importar).
SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci;
USE crafted;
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
