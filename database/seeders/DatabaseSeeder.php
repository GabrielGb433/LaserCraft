<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create test user
        User::factory()->create([
            'name' => 'Admin LaserCraft',
            'email' => 'admin@lasercraft.com',
        ]);

        // Create settings
        Setting::updateOrCreate(
            [],
            [
                'whatsapp' => '51 985450905',
                'instagram' => '@lasercraft',
                'facebook' => 'lasercraft',
                'email' => 'contato@lasercraft.com',
                'address' => 'São Paulo, SP',
                'phone' => '(11) 3333-3333',
                'institutional_text' => 'LaserCraft é especializada em produtos cortados a laser com precisão milimétrica.',
                'hero_title' => 'Criatividade Cortada a Laser',
                'hero_subtitle' => 'Transformamos suas ideias em produtos únicos e personalizados.',
                'site_title' => 'LaserCraft | Produtos Cortados a Laser Premium',
                'site_description' => 'Produtos premium cortados a laser com precisão e qualidade.',
                'currency' => 'BRL',
                'timezone' => 'America/Sao_Paulo',
            ]
        );

        // Create categories
        $categories = [
            [
                'name' => 'Decoração',
                'slug' => 'decoracao',
                'description' => 'Placas, quadros e acessórios personalizados para sua casa',
                'order' => 1,
            ],
            [
                'name' => 'Corporativo',
                'slug' => 'corporativo',
                'description' => 'Branding, troféus e presentes corporativos de excelência',
                'order' => 2,
            ],
            [
                'name' => 'Moda & Acessórios',
                'slug' => 'moda-acessorios',
                'description' => 'Joias, bolsas e acessórios de moda premium',
                'order' => 3,
            ],
        ];

        foreach ($categories as $category) {
            $cat = Category::create($category + ['active' => true]);

            // Create 4 products per category
            for ($i = 1; $i <= 4; $i++) {
                $product = Product::create([
                    'category_id' => $cat->id,
                    'name' => "{$cat->name} - Produto {$i}",
                    'slug' => str("{$cat->name} - Produto {$i}")->slug()->toString(),
                    'short_description' => "Descrição curta do produto {$i} da categoria {$cat->name}",
                    'description' => "Descrição completa e detalhada do produto {$i}. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Este é um produto de qualidade premium cortado a laser.",
                    'price' => rand(45, 500) + (rand(0, 99) / 100),
                    'material' => $i % 2 === 0 ? 'MDF' : 'Acrílico',
                    'height' => rand(10, 50),
                    'width' => rand(10, 50),
                    'thickness' => rand(2, 6),
                    'production_days' => rand(1, 7),
                    'is_featured' => $i <= 2,
                    'is_best_seller' => $i === 1,
                    'active' => true,
                    'seo_title' => "{$cat->name} - Produto {$i} | LaserCraft",
                    'seo_description' => "Produto {$i} da categoria {$cat->name}. Cortado a laser com precisão.",
                    'seo_keywords' => "{$cat->name}, laser, produto {$i}",
                ]);

                // Create primary image
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => "products/sample-{$product->id}-1.jpg",
                    'alt_text' => "{$product->name}",
                    'order' => 0,
                    'is_primary' => true,
                ]);

                // Create additional images
                for ($j = 2; $j <= 3; $j++) {
                    ProductImage::create([
                        'product_id' => $product->id,
                        'image_path' => "products/sample-{$product->id}-{$j}.jpg",
                        'alt_text' => "{$product->name} - Imagem {$j}",
                        'order' => $j - 1,
                        'is_primary' => false,
                    ]);
                }
            }
        }
    }
}
