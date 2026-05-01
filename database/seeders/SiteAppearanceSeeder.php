<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteAppearanceSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            'site_logo' => 'nhaxa-logo.png',
            'site_og_image' => 'images/nhaxa-og.jpg',
            'site_placeholder_image' => 'images/cong-lang-nha-xa-hd.jpg',
            'heritage_image_1' => 'images/cong-lang-nha-xa-hd.jpg',
            'heritage_image_2' => 'images/blog/import/lang-nghe-lua-to-tam-nha-xa/lang-nghe-lua-to-tam-nha-xa-2.jpg',
            'heritage_image_3' => 'images/blog/import/lang-nghe-lua-to-tam-nha-xa/lang-nghe-lua-to-tam-nha-xa-7.jpg',
            'village_hero_image' => 'images/blog/import/lang-nghe-lua-to-tam-nha-xa/lang-nghe-lua-to-tam-nha-xa-1.jpg',
            'village_about_image' => 'images/cong-lang-nha-xa.jpg',
            'village_process_image' => 'images/blog/import/lang-nghe-lua-to-tam-nha-xa/lang-nghe-lua-to-tam-nha-xa-2.jpg',
            'village_product_image' => 'images/blog/import/lang-nghe-lua-to-tam-nha-xa/lang-nghe-lua-to-tam-nha-xa-3.jpg',
            'village_auth_image' => 'images/blog/import/lang-nghe-lua-to-tam-nha-xa/lang-nghe-lua-to-tam-nha-xa-4.jpg',
            'village_health_image' => 'images/blog/import/lang-nghe-lua-to-tam-nha-xa/lang-nghe-lua-to-tam-nha-xa-5.jpg',
            'village_tour_image' => 'images/blog/import/lang-nghe-lua-to-tam-nha-xa/lang-nghe-lua-to-tam-nha-xa-7.jpg',
            'village_shop_image' => 'images/blog/import/lang-nghe-lua-to-tam-nha-xa/lang-nghe-lua-to-tam-nha-xa-8.jpg',
        ];

        foreach ($defaults as $key => $value) {
            SiteSetting::set($key, $value);
        }
    }
}
