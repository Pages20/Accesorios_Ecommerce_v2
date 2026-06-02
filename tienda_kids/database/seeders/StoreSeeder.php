<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\ProductCustomization;
use Illuminate\Database\Seeder;

class StoreSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            // FIOCCHI (🎀)
            [
                'category_slug' => 'fiocchi',
                'name' => 'Fiocco Rosa Classico',
                'slug' => 'fiocco-rosa-classico',
                'description' => 'Fiocco artigianale in raso con dettaglio in pizzo. Perfetto per ogni occasione.',
                'price' => 12.90,
                'compare_price' => 15.90,
                'stock' => 25,
                'sku' => 'FIO-ROSA-001',
                'is_customizable' => true,
                'is_featured' => true,
                'is_new' => true,
                'variants' => [
                    ['color' => 'Rosa', 'color_hex' => '#ff4d7a', 'material' => 'Raso', 'stock' => 10, 'is_default' => true],
                    ['color' => 'Verde', 'color_hex' => '#4ade80', 'material' => 'Raso', 'stock' => 8, 'is_default' => false],
                    ['color' => 'Morado', 'color_hex' => '#7b3ff2', 'material' => 'Raso', 'stock' => 7, 'is_default' => false],
                ],
            ],
            [
                'category_slug' => 'fiocchi',
                'name' => 'Fiocco Farfalla',
                'slug' => 'fiocco-farfalla',
                'description' => 'Delicato fiocco a forma di farfalla. Realizzato a mano nel nostro laboratorio di Milano.',
                'price' => 14.90,
                'stock' => 18,
                'sku' => 'FIO-LILA-002',
                'is_customizable' => true,
                'is_featured' => true,
                'variants' => [
                    ['color' => 'Rosa', 'color_hex' => '#ff4d7a', 'material' => 'Raso', 'stock' => 6, 'is_default' => true],
                    ['color' => 'Verde', 'color_hex' => '#4ade80', 'material' => 'Raso', 'stock' => 6, 'is_default' => false],
                    ['color' => 'Morado', 'color_hex' => '#7b3ff2', 'material' => 'Raso', 'stock' => 6, 'is_default' => false],
                ],
            ],
            [
                'category_slug' => 'fiocchi',
                'name' => 'Fiocco Gigante',
                'slug' => 'fiocco-gigante',
                'description' => 'Maxi fiocco in organza per un look da principessa. Leggero e voluminoso.',
                'price' => 16.90,
                'compare_price' => 19.90,
                'stock' => 15,
                'sku' => 'FIO-GIG-003',
                'is_featured' => true,
                'is_new' => true,
                'variants' => [
                    ['color' => 'Rosa', 'color_hex' => '#ff4d7a', 'material' => 'Organza', 'stock' => 5, 'is_default' => true],
                    ['color' => 'Verde', 'color_hex' => '#4ade80', 'material' => 'Organza', 'stock' => 5, 'is_default' => false],
                    ['color' => 'Morado', 'color_hex' => '#7b3ff2', 'material' => 'Organza', 'stock' => 5, 'is_default' => false],
                ],
            ],
            [
                'category_slug' => 'fiocchi',
                'name' => 'Mini Fiocco Elegante',
                'slug' => 'mini-fiocco-elegante',
                'description' => 'Piccolo fiocco raffinato per un tocco di classe quotidiano.',
                'price' => 8.90,
                'stock' => 30,
                'sku' => 'FIO-MINI-004',
                'is_featured' => true,
                'variants' => [
                    ['color' => 'Rosa', 'color_hex' => '#ff4d7a', 'material' => 'Velluto', 'stock' => 10, 'is_default' => true],
                    ['color' => 'Verde', 'color_hex' => '#4ade80', 'material' => 'Velluto', 'stock' => 10, 'is_default' => false],
                    ['color' => 'Morado', 'color_hex' => '#7b3ff2', 'material' => 'Velluto', 'stock' => 10, 'is_default' => false],
                ],
            ],
            [
                'category_slug' => 'fiocchi',
                'name' => 'Fiocco con Strass',
                'slug' => 'fiocco-con-strass',
                'description' => 'Fiocco decorato con strass brillanti. Perfetto per le feste.',
                'price' => 18.90,
                'stock' => 12,
                'sku' => 'FIO-STRASS-005',
                'is_new' => true,
                'variants' => [
                    ['color' => 'Rosa', 'color_hex' => '#ff4d7a', 'material' => 'Raso', 'stock' => 4, 'is_default' => true],
                    ['color' => 'Verde', 'color_hex' => '#4ade80', 'material' => 'Raso', 'stock' => 4, 'is_default' => false],
                    ['color' => 'Morado', 'color_hex' => '#7b3ff2', 'material' => 'Raso', 'stock' => 4, 'is_default' => false],
                ],
            ],
            [
                'category_slug' => 'fiocchi',
                'name' => 'Fiocco Doppio Strato',
                'slug' => 'fiocco-doppio-strato',
                'description' => 'Fiocco a due strati per un effetto voluminoso e sofisticato.',
                'price' => 15.90,
                'stock' => 20,
                'sku' => 'FIO-DOPPIO-006',
                'is_featured' => true,
                'variants' => [
                    ['color' => 'Rosa', 'color_hex' => '#ff4d7a', 'material' => 'Tessuto', 'stock' => 7, 'is_default' => true],
                    ['color' => 'Verde', 'color_hex' => '#4ade80', 'material' => 'Tessuto', 'stock' => 7, 'is_default' => false],
                    ['color' => 'Morado', 'color_hex' => '#7b3ff2', 'material' => 'Tessuto', 'stock' => 6, 'is_default' => false],
                ],
            ],
            [
                'category_slug' => 'fiocchi',
                'name' => 'Fiocco Floreale',
                'slug' => 'fiocco-floreale',
                'description' => 'Fiocco con stampa floreale primaverile. Stile romantico italiano.',
                'price' => 13.90,
                'stock' => 22,
                'sku' => 'FIO-FIOR-007',
                'variants' => [
                    ['color' => 'Rosa', 'color_hex' => '#ff4d7a', 'material' => 'Cotone', 'stock' => 8, 'is_default' => true],
                    ['color' => 'Verde', 'color_hex' => '#4ade80', 'material' => 'Cotone', 'stock' => 7, 'is_default' => false],
                    ['color' => 'Morado', 'color_hex' => '#7b3ff2', 'material' => 'Cotone', 'stock' => 7, 'is_default' => false],
                ],
            ],
            [
                'category_slug' => 'fiocchi',
                'name' => 'Fiocco Arcobaleno',
                'slug' => 'fiocco-arcobaleno',
                'description' => 'Fiocco multicolore con tutti i colori dell\'arcobaleno. Allegro e vivace.',
                'price' => 11.90,
                'stock' => 28,
                'sku' => 'FIO-ARCO-008',
                'is_new' => true,
                'variants' => [
                    ['color' => 'Rosa', 'color_hex' => '#ff4d7a', 'material' => 'Nastro', 'stock' => 10, 'is_default' => true],
                    ['color' => 'Verde', 'color_hex' => '#4ade80', 'material' => 'Nastro', 'stock' => 9, 'is_default' => false],
                    ['color' => 'Morado', 'color_hex' => '#7b3ff2', 'material' => 'Nastro', 'stock' => 9, 'is_default' => false],
                ],
            ],

            // CERCHIETTI (👑)
            [
                'category_slug' => 'cerchietti',
                'name' => 'Cerchietto Perle',
                'slug' => 'cerchietto-perle',
                'description' => 'Elegante cerchietto con perle artificiali cucite a mano. Morbido e comodo per le piccole.',
                'price' => 18.90,
                'stock' => 12,
                'sku' => 'CER-PERLE-001',
                'is_customizable' => false,
                'is_featured' => true,
                'is_new' => true,
                'variants' => [
                    ['color' => 'Rosa', 'color_hex' => '#ff4d7a', 'material' => 'Perle', 'stock' => 4, 'is_default' => true],
                    ['color' => 'Verde', 'color_hex' => '#4ade80', 'material' => 'Perle', 'stock' => 4, 'is_default' => false],
                    ['color' => 'Morado', 'color_hex' => '#7b3ff2', 'material' => 'Perle', 'stock' => 4, 'is_default' => false],
                ],
            ],
            [
                'category_slug' => 'cerchietti',
                'name' => 'Cerchietto Fiorellini',
                'slug' => 'cerchietto-fiorellini',
                'description' => 'Cerchietto elasticizzato con fiorellini applicati. Stile primaverile italiano.',
                'price' => 16.90,
                'stock' => 20,
                'sku' => 'CER-FIOR-002',
                'is_customizable' => true,
                'is_featured' => true,
                'variants' => [
                    ['color' => 'Rosa', 'color_hex' => '#ff4d7a', 'material' => 'Tessuto', 'stock' => 7, 'is_default' => true],
                    ['color' => 'Verde', 'color_hex' => '#4ade80', 'material' => 'Tessuto', 'stock' => 7, 'is_default' => false],
                    ['color' => 'Morado', 'color_hex' => '#7b3ff2', 'material' => 'Tessuto', 'stock' => 6, 'is_default' => false],
                ],
            ],
            [
                'category_slug' => 'cerchietti',
                'name' => 'Cerchietto con Nodo',
                'slug' => 'cerchietto-con-nodo',
                'description' => 'Cerchietto morbido con nodo frontale in velluto. Elegante e pratico.',
                'price' => 14.90,
                'stock' => 18,
                'sku' => 'CER-NODO-003',
                'is_featured' => true,
                'variants' => [
                    ['color' => 'Rosa', 'color_hex' => '#ff4d7a', 'material' => 'Velluto', 'stock' => 6, 'is_default' => true],
                    ['color' => 'Verde', 'color_hex' => '#4ade80', 'material' => 'Velluto', 'stock' => 6, 'is_default' => false],
                    ['color' => 'Morado', 'color_hex' => '#7b3ff2', 'material' => 'Velluto', 'stock' => 6, 'is_default' => false],
                ],
            ],
            [
                'category_slug' => 'cerchietti',
                'name' => 'Cerchietto Cristalli',
                'slug' => 'cerchietto-cristalli',
                'description' => 'Cerchietto decorato con cristalli Swarovski. Per occasioni speciali.',
                'price' => 24.90,
                'compare_price' => 29.90,
                'stock' => 8,
                'sku' => 'CER-CRIST-004',
                'is_new' => true,
                'variants' => [
                    ['color' => 'Rosa', 'color_hex' => '#ff4d7a', 'material' => 'Cristalli', 'stock' => 3, 'is_default' => true],
                    ['color' => 'Verde', 'color_hex' => '#4ade80', 'material' => 'Cristalli', 'stock' => 3, 'is_default' => false],
                    ['color' => 'Morado', 'color_hex' => '#7b3ff2', 'material' => 'Cristalli', 'stock' => 2, 'is_default' => false],
                ],
            ],
            [
                'category_slug' => 'cerchietti',
                'name' => 'Cerchietto Pizzo',
                'slug' => 'cerchietto-pizzo',
                'description' => 'Cerchietto rivestito in pizzo francese. Delicato e romantico.',
                'price' => 17.90,
                'stock' => 14,
                'sku' => 'CER-PIZZO-005',
                'variants' => [
                    ['color' => 'Rosa', 'color_hex' => '#ff4d7a', 'material' => 'Pizzo', 'stock' => 5, 'is_default' => true],
                    ['color' => 'Verde', 'color_hex' => '#4ade80', 'material' => 'Pizzo', 'stock' => 5, 'is_default' => false],
                    ['color' => 'Morado', 'color_hex' => '#7b3ff2', 'material' => 'Pizzo', 'stock' => 4, 'is_default' => false],
                ],
            ],
            [
                'category_slug' => 'cerchietti',
                'name' => 'Cerchietto Farfalla',
                'slug' => 'cerchietto-farfalla',
                'description' => 'Cerchietto con farfalla applicata laterale. Design esclusivo.',
                'price' => 19.90,
                'stock' => 10,
                'sku' => 'CER-FARF-006',
                'is_featured' => true,
                'variants' => [
                    ['color' => 'Rosa', 'color_hex' => '#ff4d7a', 'material' => 'Raso', 'stock' => 4, 'is_default' => true],
                    ['color' => 'Verde', 'color_hex' => '#4ade80', 'material' => 'Raso', 'stock' => 3, 'is_default' => false],
                    ['color' => 'Morado', 'color_hex' => '#7b3ff2', 'material' => 'Raso', 'stock' => 3, 'is_default' => false],
                ],
            ],
            [
                'category_slug' => 'cerchietti',
                'name' => 'Cerchietto Stelline',
                'slug' => 'cerchietto-stelline',
                'description' => 'Cerchietto con stelline dorate ricamate. Magico e luminoso.',
                'price' => 15.90,
                'stock' => 16,
                'sku' => 'CER-STAR-007',
                'variants' => [
                    ['color' => 'Rosa', 'color_hex' => '#ff4d7a', 'material' => 'Tessuto', 'stock' => 6, 'is_default' => true],
                    ['color' => 'Verde', 'color_hex' => '#4ade80', 'material' => 'Tessuto', 'stock' => 5, 'is_default' => false],
                    ['color' => 'Morado', 'color_hex' => '#7b3ff2', 'material' => 'Tessuto', 'stock' => 5, 'is_default' => false],
                ],
            ],

            // CLIP & MOLLETTE (🌸)
            [
                'category_slug' => 'clip-mollette',
                'name' => 'Set Clip Stelline',
                'slug' => 'set-clips-stelline',
                'description' => 'Set di 3 clip con stelline brillanti. Pratiche e decorative.',
                'price' => 9.90,
                'stock' => 30,
                'sku' => 'CLIP-STAR-001',
                'is_customizable' => false,
                'is_featured' => true,
                'variants' => [
                    ['color' => 'Rosa', 'color_hex' => '#ff4d7a', 'material' => 'Metallico', 'stock' => 10, 'is_default' => true],
                    ['color' => 'Verde', 'color_hex' => '#4ade80', 'material' => 'Metallico', 'stock' => 10, 'is_default' => false],
                    ['color' => 'Morado', 'color_hex' => '#7b3ff2', 'material' => 'Metallico', 'stock' => 10, 'is_default' => false],
                ],
            ],
            [
                'category_slug' => 'clip-mollette',
                'name' => 'Mollette Cuoricini',
                'slug' => 'mollette-cuoricini',
                'description' => 'Mollette con cuoricini in tessuto. Set da 2 pezzi.',
                'price' => 7.90,
                'stock' => 35,
                'sku' => 'MOL-CUORE-001',
                'is_customizable' => false,
                'is_featured' => true,
                'variants' => [
                    ['color' => 'Rosa', 'color_hex' => '#ff4d7a', 'material' => 'Tessuto', 'stock' => 12, 'is_default' => true],
                    ['color' => 'Verde', 'color_hex' => '#4ade80', 'material' => 'Tessuto', 'stock' => 12, 'is_default' => false],
                    ['color' => 'Morado', 'color_hex' => '#7b3ff2', 'material' => 'Tessuto', 'stock' => 11, 'is_default' => false],
                ],
            ],
            [
                'category_slug' => 'clip-mollette',
                'name' => 'Clip con Perla',
                'slug' => 'clip-con-perla',
                'description' => 'Clip singola con perla centrale. Elegante e minimal.',
                'price' => 6.90,
                'stock' => 40,
                'sku' => 'CLIP-PERLA-002',
                'variants' => [
                    ['color' => 'Rosa', 'color_hex' => '#ff4d7a', 'material' => 'Metallico', 'stock' => 14, 'is_default' => true],
                    ['color' => 'Verde', 'color_hex' => '#4ade80', 'material' => 'Metallico', 'stock' => 13, 'is_default' => false],
                    ['color' => 'Morado', 'color_hex' => '#7b3ff2', 'material' => 'Metallico', 'stock' => 13, 'is_default' => false],
                ],
            ],
            [
                'category_slug' => 'clip-mollette',
                'name' => 'Set Mollette Floreali',
                'slug' => 'set-mollette-floreali',
                'description' => 'Set di 4 mollette con fiori in tessuto. Colori pastello.',
                'price' => 12.90,
                'stock' => 25,
                'sku' => 'MOL-FIOR-003',
                'is_new' => true,
                'variants' => [
                    ['color' => 'Rosa', 'color_hex' => '#ff4d7a', 'material' => 'Tessuto', 'stock' => 9, 'is_default' => true],
                    ['color' => 'Verde', 'color_hex' => '#4ade80', 'material' => 'Tessuto', 'stock' => 8, 'is_default' => false],
                    ['color' => 'Morado', 'color_hex' => '#7b3ff2', 'material' => 'Tessuto', 'stock' => 8, 'is_default' => false],
                ],
            ],
            [
                'category_slug' => 'clip-mollette',
                'name' => 'Clip Arcobaleno',
                'slug' => 'clip-arcobaleno',
                'description' => 'Clip con decorazione arcobaleno. Allegra e colorata.',
                'price' => 5.90,
                'stock' => 45,
                'sku' => 'CLIP-ARCO-004',
                'variants' => [
                    ['color' => 'Rosa', 'color_hex' => '#ff4d7a', 'material' => 'Resina', 'stock' => 15, 'is_default' => true],
                    ['color' => 'Verde', 'color_hex' => '#4ade80', 'material' => 'Resina', 'stock' => 15, 'is_default' => false],
                    ['color' => 'Morado', 'color_hex' => '#7b3ff2', 'material' => 'Resina', 'stock' => 15, 'is_default' => false],
                ],
            ],
            [
                'category_slug' => 'clip-mollette',
                'name' => 'Mollette con Nastro',
                'slug' => 'mollette-con-nastro',
                'description' => 'Mollette rivestite con nastro in raso. Set da 3 pezzi.',
                'price' => 8.90,
                'stock' => 32,
                'sku' => 'MOL-NASTRO-005',
                'is_featured' => true,
                'variants' => [
                    ['color' => 'Rosa', 'color_hex' => '#ff4d7a', 'material' => 'Raso', 'stock' => 11, 'is_default' => true],
                    ['color' => 'Verde', 'color_hex' => '#4ade80', 'material' => 'Raso', 'stock' => 11, 'is_default' => false],
                    ['color' => 'Morado', 'color_hex' => '#7b3ff2', 'material' => 'Raso', 'stock' => 10, 'is_default' => false],
                ],
            ],

            // ELASTICI (💜)
            [
                'category_slug' => 'elastici',
                'name' => 'Elastici Arcobaleno',
                'slug' => 'elastici-arcobaleno',
                'description' => 'Set di 5 elastici colorati arcobaleno. Morbidi e non tirano i capelli.',
                'price' => 6.90,
                'stock' => 40,
                'sku' => 'EL-ARCO-001',
                'is_customizable' => false,
                'is_featured' => true,
                'is_new' => true,
                'variants' => [
                    ['color' => 'Rosa', 'color_hex' => '#ff4d7a', 'material' => 'Elastico', 'stock' => 14, 'is_default' => true],
                    ['color' => 'Verde', 'color_hex' => '#4ade80', 'material' => 'Elastico', 'stock' => 13, 'is_default' => false],
                    ['color' => 'Morado', 'color_hex' => '#7b3ff2', 'material' => 'Elastico', 'stock' => 13, 'is_default' => false],
                ],
            ],
            [
                'category_slug' => 'elastici',
                'name' => 'Elastico con Fiocco',
                'slug' => 'elastico-con-fiocco',
                'description' => 'Elastico con fiocco applicato. Disponibile in vari colori.',
                'price' => 5.90,
                'stock' => 45,
                'sku' => 'EL-FIOCCO-001',
                'is_customizable' => true,
                'variants' => [
                    ['color' => 'Rosa', 'color_hex' => '#ff4d7a', 'material' => 'Raso', 'stock' => 12, 'is_default' => true],
                    ['color' => 'Verde', 'color_hex' => '#4ade80', 'material' => 'Raso', 'stock' => 11, 'is_default' => false],
                    ['color' => 'Morado', 'color_hex' => '#7b3ff2', 'material' => 'Raso', 'stock' => 11, 'is_default' => false],
                ],
            ],
            [
                'category_slug' => 'elastici',
                'name' => 'Elastici con Perline',
                'slug' => 'elastici-con-perline',
                'description' => 'Set di 3 elastici con perline colorate. Delicati e luminosi.',
                'price' => 8.90,
                'stock' => 28,
                'sku' => 'EL-PERLE-002',
                'is_new' => true,
                'variants' => [
                    ['color' => 'Rosa', 'color_hex' => '#ff4d7a', 'material' => 'Perline', 'stock' => 10, 'is_default' => true],
                    ['color' => 'Verde', 'color_hex' => '#4ade80', 'material' => 'Perline', 'stock' => 9, 'is_default' => false],
                    ['color' => 'Morado', 'color_hex' => '#7b3ff2', 'material' => 'Perline', 'stock' => 9, 'is_default' => false],
                ],
            ],
            [
                'category_slug' => 'elastici',
                'name' => 'Elastico Velluto',
                'slug' => 'elastico-velluto',
                'description' => 'Elastico rivestito in velluto morbido. Non segna i capelli.',
                'price' => 4.90,
                'stock' => 50,
                'sku' => 'EL-VELLUTO-003',
                'variants' => [
                    ['color' => 'Rosa', 'color_hex' => '#ff4d7a', 'material' => 'Velluto', 'stock' => 17, 'is_default' => true],
                    ['color' => 'Verde', 'color_hex' => '#4ade80', 'material' => 'Velluto', 'stock' => 17, 'is_default' => false],
                    ['color' => 'Morado', 'color_hex' => '#7b3ff2', 'material' => 'Velluto', 'stock' => 16, 'is_default' => false],
                ],
            ],
            [
                'category_slug' => 'elastici',
                'name' => 'Set Elastici Festa',
                'slug' => 'set-elastici-festa',
                'description' => 'Set di 6 elastici con decorazioni per feste. Brillanti e festosi.',
                'price' => 11.90,
                'compare_price' => 14.90,
                'stock' => 20,
                'sku' => 'EL-FESTA-004',
                'is_featured' => true,
                'variants' => [
                    ['color' => 'Rosa', 'color_hex' => '#ff4d7a', 'material' => 'Lurex', 'stock' => 7, 'is_default' => true],
                    ['color' => 'Verde', 'color_hex' => '#4ade80', 'material' => 'Lurex', 'stock' => 7, 'is_default' => false],
                    ['color' => 'Morado', 'color_hex' => '#7b3ff2', 'material' => 'Lurex', 'stock' => 6, 'is_default' => false],
                ],
            ],
            [
                'category_slug' => 'elastici',
                'name' => 'Elastico con Fiore',
                'slug' => 'elastico-con-fiore',
                'description' => 'Elastico con fiore in tessuto applicato. Romantico e delicato.',
                'price' => 7.90,
                'stock' => 35,
                'sku' => 'EL-FIORE-005',
                'variants' => [
                    ['color' => 'Rosa', 'color_hex' => '#ff4d7a', 'material' => 'Tessuto', 'stock' => 12, 'is_default' => true],
                    ['color' => 'Verde', 'color_hex' => '#4ade80', 'material' => 'Tessuto', 'stock' => 12, 'is_default' => false],
                    ['color' => 'Morado', 'color_hex' => '#7b3ff2', 'material' => 'Tessuto', 'stock' => 11, 'is_default' => false],
                ],
            ],
        ];

        foreach ($products as $prod) {
            if (Product::where('slug', $prod['slug'])->exists()) continue;
            $category = Category::where('slug', $prod['category_slug'])->first();
            $product = Product::create([
                'category_id' => $category->id,
                'name' => $prod['name'],
                'slug' => $prod['slug'],
                'description' => $prod['description'],
                'price' => $prod['price'],
                'compare_price' => $prod['compare_price'] ?? null,
                'stock' => $prod['stock'],
                'sku' => $prod['sku'],
                'colors' => ['Rosa', 'Verde', 'Morado'],
                'is_customizable' => $prod['is_customizable'] ?? false,
                'is_featured' => $prod['is_featured'] ?? false,
                'is_new' => $prod['is_new'] ?? false,
                'is_active' => true,
            ]);

            foreach ($prod['variants'] as $v) {
                ProductVariant::create([
                    'product_id' => $product->id,
                    'color' => $v['color'],
                    'color_hex' => $v['color_hex'],
                    'style' => $v['material'],
                    'stock' => $v['stock'],
                    'is_default' => $v['is_default'],
                ]);
            }

            if ($prod['is_customizable'] ?? false) {
                ProductCustomization::create([
                    'product_id' => $product->id,
                    'type' => 'text',
                    'label' => 'Iniziale o Nome',
                    'options' => null,
                    'price_extra' => 3.00,
                    'is_required' => false,
                ]);
            }
        }
    }
}
