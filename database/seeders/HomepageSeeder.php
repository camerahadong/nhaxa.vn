<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Store;
use Illuminate\Database\Seeder;

class HomepageSeeder extends Seeder
{
    public function run(): void
    {
        // Featured products (bento grid)
        $featured = [
            ['name' => 'Lụa Tơ Tằm Trắng Ngà', 'price' => '850.000₫', 'old_price' => '1.200.000₫', 'category' => 'Lụa tơ tằm', 'store_name' => 'Thanh Hương Silk', 'tag' => 'Best Seller', 'tag_color' => '#6B7C5E', 'is_featured' => true, 'sort_order' => 1],
            ['name' => 'Khăn Lụa Hoa Văn Cổ', 'price' => '420.000₫', 'category' => 'Khăn lụa', 'store_name' => 'Bích Ngọc Silk', 'tag' => 'Mới', 'tag_color' => '#B07A5A', 'is_featured' => true, 'sort_order' => 2],
            ['name' => 'Vải Áo Dài Gấm Hoa', 'price' => '1.100.000₫', 'category' => 'Vải áo dài', 'store_name' => 'Hoàng Gia Silk', 'tag' => 'Premium', 'tag_color' => '#8B6914', 'is_featured' => true, 'sort_order' => 3],
            ['name' => 'Lụa Tơ Sen Cao Cấp', 'price' => '2.500.000₫', 'old_price' => '3.200.000₫', 'category' => 'Lụa tơ sen', 'store_name' => 'Minh Đức Silk', 'tag' => 'Exclusive', 'tag_color' => '#5A7A8F', 'is_featured' => true, 'sort_order' => 4],
        ];

        foreach ($featured as $p) {
            Product::create($p);
        }

        // Regular products
        $regular = [
            ['name' => 'Lụa tơ tằm trắng nguyên chất', 'price' => '680.000₫', 'old_price' => '850.000₫', 'category' => 'Lụa tơ tằm', 'store_name' => 'Thanh Hương Silk', 'tag' => 'Giảm 20%', 'tag_color' => '#C0392B', 'badge' => 'Bán chạy', 'rating' => 4.8, 'reviews_count' => 124, 'sort_order' => 1],
            ['name' => 'Khăn lụa hoa văn thêu tay', 'price' => '350.000₫', 'category' => 'Khăn lụa', 'store_name' => 'Bích Ngọc Silk', 'tag' => 'Mới', 'tag_color' => '#6B7C5E', 'rating' => 4.9, 'reviews_count' => 89, 'sort_order' => 2],
            ['name' => 'Vải áo dài lụa hoa cúc', 'price' => '950.000₫', 'category' => 'Vải áo dài', 'store_name' => 'Hoàng Gia Silk', 'tag' => 'Premium', 'tag_color' => '#8B6914', 'badge' => 'Cao cấp', 'rating' => 4.7, 'reviews_count' => 56, 'sort_order' => 3],
            ['name' => 'Cà vạt lụa tơ tằm', 'price' => '280.000₫', 'old_price' => '380.000₫', 'category' => 'Cà vạt lụa', 'store_name' => 'Văn Long Silk', 'tag' => 'Giảm 26%', 'tag_color' => '#C0392B', 'rating' => 4.6, 'reviews_count' => 42, 'sort_order' => 4],
            ['name' => 'Lụa tơ sen handmade', 'price' => '1.800.000₫', 'category' => 'Lụa tơ sen', 'store_name' => 'Minh Đức Silk', 'tag' => 'Exclusive', 'tag_color' => '#5A7A8F', 'badge' => 'Giới hạn', 'rating' => 5.0, 'reviews_count' => 18, 'sort_order' => 5],
            ['name' => 'Rèm lụa phòng khách', 'price' => '2.200.000₫', 'old_price' => '3.500.000₫', 'category' => 'Rèm lụa', 'store_name' => 'Thanh Hương Silk', 'tag' => 'Giảm 37%', 'tag_color' => '#C0392B', 'rating' => 4.5, 'reviews_count' => 31, 'sort_order' => 6],
            ['name' => 'Set quà tặng lụa 3 món', 'price' => '1.500.000₫', 'category' => 'Quà tặng', 'store_name' => 'Bích Ngọc Silk', 'tag' => 'Hot', 'tag_color' => '#B07A5A', 'badge' => 'Quà tặng', 'rating' => 4.8, 'reviews_count' => 67, 'sort_order' => 7],
            ['name' => 'Khăn choàng lụa oversized', 'price' => '580.000₫', 'old_price' => '750.000₫', 'category' => 'Khăn lụa', 'store_name' => 'Hoàng Gia Silk', 'tag' => 'Giảm 23%', 'tag_color' => '#C0392B', 'rating' => 4.7, 'reviews_count' => 93, 'sort_order' => 8],
        ];

        foreach ($regular as $p) {
            Product::create($p);
        }

        // Flash sale products
        $flashSale = [
            ['name' => 'Khăn lụa hoa văn cổ điển sale', 'price' => '320.000₫', 'old_price' => '450.000₫', 'discount_percent' => '-29%', 'is_flash_sale' => true, 'sort_order' => 1],
            ['name' => 'Combo 3 khăn lụa nhỏ xinh', 'price' => '550.000₫', 'old_price' => '750.000₫', 'discount_percent' => '-27%', 'is_flash_sale' => true, 'sort_order' => 2],
            ['name' => 'Vải lụa mét BST 2025 sale', 'price' => '480.000₫', 'old_price' => '850.000₫', 'discount_percent' => '-44%', 'is_flash_sale' => true, 'sort_order' => 3],
            ['name' => 'Cà vạt lụa hộp quà tặng', 'price' => '290.000₫', 'old_price' => '380.000₫', 'discount_percent' => '-24%', 'is_flash_sale' => true, 'sort_order' => 4],
            ['name' => 'Rèm lụa phòng ngủ cao cấp', 'price' => '1.800.000₫', 'old_price' => '3.200.000₫', 'discount_percent' => '-44%', 'is_flash_sale' => true, 'sort_order' => 5],
            ['name' => 'Set lót ly lụa thêu hoa', 'price' => '180.000₫', 'old_price' => '280.000₫', 'discount_percent' => '-36%', 'is_flash_sale' => true, 'sort_order' => 6],
        ];

        foreach ($flashSale as $p) {
            Product::create($p);
        }

        // Stores
        $stores = [
            [
                'name' => 'Thanh Hương Silk',
                'since_year' => 1985,
                'generation' => 'Đời thứ 4',
                'specialty' => 'Lụa tơ tằm trắng, lụa vân, gấm hoa — chuyên cung cấp cho NTK áo dài',
                'color' => '#6B7C5E',
                'badges' => ['Uy tín', 'Xuất khẩu'],
                'products_count' => 48,
                'reviews_count' => 234,
                'rating' => 4.9,
                'sort_order' => 1,
            ],
            [
                'name' => 'Bích Ngọc Silk',
                'since_year' => 1992,
                'generation' => 'Đời thứ 3',
                'specialty' => 'Khăn lụa thêu tay, phụ kiện thời trang — mẫu mã độc quyền',
                'color' => '#B07A5A',
                'badges' => ['Thêu tay', 'Thiết kế'],
                'products_count' => 35,
                'reviews_count' => 187,
                'rating' => 4.8,
                'sort_order' => 2,
            ],
            [
                'name' => 'Hoàng Gia Silk',
                'since_year' => 1978,
                'generation' => 'Đời thứ 5',
                'specialty' => 'Vải áo dài cao cấp, gấm the — nguyên liệu cho các show thời trang',
                'color' => '#8B6914',
                'badges' => ['Cao cấp', 'Truyền thống'],
                'products_count' => 62,
                'reviews_count' => 312,
                'rating' => 4.9,
                'sort_order' => 3,
            ],
            [
                'name' => 'Minh Đức Silk',
                'since_year' => 2001,
                'generation' => 'Đời thứ 2',
                'specialty' => 'Lụa tơ sen, lụa organic — tiên phong công nghệ dệt mới',
                'color' => '#5A7A8F',
                'badges' => ['Tơ sen', 'Organic'],
                'products_count' => 28,
                'reviews_count' => 156,
                'rating' => 4.7,
                'sort_order' => 4,
            ],
            [
                'name' => 'Văn Long Silk',
                'since_year' => 1990,
                'generation' => 'Đời thứ 3',
                'specialty' => 'Cà vạt, rèm lụa, nội thất — sản phẩm cho không gian sống',
                'color' => '#7A6858',
                'badges' => ['Nội thất', 'B2B'],
                'products_count' => 41,
                'reviews_count' => 198,
                'rating' => 4.8,
                'sort_order' => 5,
            ],
        ];

        foreach ($stores as $s) {
            Store::create($s);
        }
    }
}
