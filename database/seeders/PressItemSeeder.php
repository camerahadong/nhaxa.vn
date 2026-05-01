<?php

namespace Database\Seeders;

use App\Models\PressItem;
use Illuminate\Database\Seeder;

class PressItemSeeder extends Seeder
{
    public function run(): void
    {
        $main = [
            ['source' => 'VnExpress', 'logo' => 'images/press/vnexpress.png', 'url' => 'https://vnexpress.net/lang-lua-nha-xa-2215245.html', 'title' => 'Làng lụa Nha Xá', 'description' => 'Nha Xá, ngôi làng nhỏ ven sông Châu Giang, nổi tiếng với nghề dệt lụa tơ tằm truyền thống hơn 700 năm.'],
            ['source' => 'VTV', 'logo' => 'images/press/vtv.png', 'url' => 'https://vtv.vn/video/v-viet-nam-lang-lua-nha-xa-639706.htm', 'title' => 'V - Việt Nam: Làng lụa Nha Xá', 'description' => 'Hành trình khám phá làng nghề dệt lụa cổ truyền qua góc nhìn V - Việt Nam trên sóng VTV.'],
            ['source' => 'VietnamPlus', 'logo' => 'images/press/vietnamplus.png', 'url' => 'https://www.vietnamplus.vn/tu-khung-cui-truyen-thong-den-cong-nghe-moi-lua-nha-xa-doi-thay-giu-nghe-post1080101.vnp', 'title' => 'Từ khung cửi truyền thống đến công nghệ mới, lụa Nha Xá đổi thay giữ nghề', 'description' => 'Những nghệ nhân Nha Xá kết hợp kỹ thuật truyền thống với công nghệ hiện đại để giữ gìn và phát triển nghề dệt lụa.'],
            ['source' => 'VOV', 'logo' => 'images/press/vov.png', 'url' => 'https://vov.vn/du-lich/kham-pha-lang-nghe-det-lua-nha-xa-ruc-ro-sac-mau-truyen-thong-tren-khung-lua-post1205934.vov', 'title' => 'Rực rỡ sắc màu truyền thống trên khung lụa', 'description' => 'Từng sợi tơ óng ánh được dệt thành những tấm lụa mang đậm bản sắc văn hóa đồng bằng Bắc Bộ.'],
            ['source' => 'Thanh Niên', 'logo' => 'images/press/thanhnien.png', 'url' => 'https://thanhnien.vn/lua-nha-xa-tags1814317.html', 'title' => 'Lụa Nha Xá — Xu hướng thời trang áo dài', 'description' => 'Lụa Nha Xá ngày càng được ưa chuộng trong giới thời trang áo dài cao cấp Việt Nam.'],
            ['source' => 'VTV Du lịch', 'logo' => 'images/press/vtv.png', 'url' => 'https://vtv.vn/du-lich/ghe-tham-lang-lua-truyen-thong-nha-xa-ha-nam-20181130223835822.htm', 'title' => 'Ghé thăm làng lụa truyền thống Nha Xá', 'description' => 'Du lịch trải nghiệm nghề dệt lụa tại làng Nha Xá, Hà Nam.'],
        ];

        $other = [
            ['source' => 'Kinh tế & Đô thị', 'logo' => 'images/press/kinhtedothi.png', 'url' => 'https://kinhtedothi.vn/lua-nha-xa-nang-tam-nong-thon-moi-tu-san-pham-ocop.947390.html', 'title' => 'Nâng tầm Nông thôn mới từ sản phẩm OCOP', 'description' => 'Lụa Nha Xá đạt chứng nhận OCOP, nâng cao giá trị làng nghề.'],
            ['source' => 'VietnamPlus', 'logo' => 'images/press/vietnamplus.png', 'url' => 'https://www.vietnamplus.vn/suc-song-ben-bi-qua-hang-tram-nam-cua-lang-nghe-to-lua-nha-xa-post905944.vnp', 'title' => 'Sức sống bền bỉ qua hàng trăm năm', 'description' => 'Câu chuyện về sự trường tồn của nghề tơ lụa Nha Xá.'],
            ['source' => 'Vietnam.vn', 'logo' => 'images/press/vietnamvn.png', 'url' => 'https://www.vietnam.vn/suc-song-moi-o-lang-lua-hon-700-nam-tuoi-nha-xa', 'title' => 'Sức sống mới ở làng lụa hơn 700 năm tuổi', 'description' => 'Thế hệ trẻ tiếp nối và đổi mới nghề dệt lụa truyền thống.'],
            ['source' => 'VOV2', 'logo' => 'images/press/vov.png', 'url' => 'https://vov2.vov.vn/van-hoa-giai-tri/tham-lang-lua-nha-xa-53455.vov2', 'title' => 'Thăm làng lụa Nha Xá', 'description' => 'Phóng sự âm thanh về cuộc sống và nghề dệt tại Nha Xá.'],
            ['source' => 'Báo Tin tức', 'logo' => 'images/press/baotintuc.png', 'url' => 'https://video.baotintuc.vn/tim-ve-lang-lua-nha-xa-post25462.html', 'title' => 'Tìm về làng lụa Nha Xá', 'description' => 'Video phóng sự tìm về cội nguồn nghề lụa truyền thống.'],
            ['source' => 'OCOP Việt Nam', 'logo' => 'images/press/ocop.png', 'url' => 'https://ocopvietnam.langngheviet.com.vn/lang-det-lua-nha-xa-ngan-nam-thap-sang-ngon-lua-nghe-27523.html', 'title' => 'Ngàn năm thắp sáng ngọn lửa nghề', 'description' => 'Làng nghề dệt lụa Nha Xá — di sản ngàn năm còn mãi.'],
            ['source' => 'Eva.vn', 'logo' => 'images/press/eva.png', 'url' => 'https://eva.vn/tin-tuc/lang-lua-truyen-thong-nha-xa-ong-chu-khaisilk-noi-nhap-50-lua-tu-lang-toi-la-khong-dung-c73a328568.html', 'title' => 'Sự thật về nguồn gốc lụa Việt', 'description' => 'Phản hồi về nguồn gốc lụa Việt từ chính làng nghề Nha Xá.'],
        ];

        foreach ($main as $i => $item) {
            PressItem::create(array_merge($item, ['group' => 'main', 'sort_order' => $i, 'is_active' => true]));
        }

        foreach ($other as $i => $item) {
            PressItem::create(array_merge($item, ['group' => 'other', 'sort_order' => $i, 'is_active' => true]));
        }
    }
}
