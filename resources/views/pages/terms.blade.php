@extends('layouts.app')

@section('title', 'Điều khoản sử dụng — Nha Xá')

@section('styles')
/* POLICY PAGE */
.pol-banner,.pol-banner *{text-align:center!important}
.pol-banner{background:var(--off);padding:56px 32px 48px;border-bottom:1px solid var(--border);display:block!important}
.pol-banner-tag{font-size:10px;letter-spacing:3px;text-transform:uppercase;color:var(--accent);font-weight:600;margin-bottom:10px;display:block!important}
.pol-banner h1{font-family:'Fraunces',serif;font-size:38px;font-weight:400;color:var(--ink);margin-bottom:8px;display:block!important}
.pol-banner-date{font-size:12px;color:var(--ink4);display:block!important}
@media(max-width:640px){.pol-banner{padding:36px 16px 32px}.pol-banner h1{font-size:28px}}

.pol-wrap{display:flex;gap:48px;max-width:1100px;margin:0 auto;padding:48px 32px 60px}
@media(max-width:900px){.pol-wrap{flex-direction:column;gap:0;padding:32px 16px 40px}}

.pol-toc{flex:0 0 220px;position:sticky;top:100px;align-self:flex-start;border-right:1px solid var(--border);padding-right:28px}
@media(max-width:900px){.pol-toc{position:static;border-right:none;border-bottom:1px solid var(--border);padding:0 0 20px;margin-bottom:28px;flex:none}}
.pol-toc-title{font-size:10px;letter-spacing:2.5px;text-transform:uppercase;color:var(--ink4);font-weight:600;margin-bottom:14px}
.pol-toc a{display:block;font-size:13px;color:var(--ink3);padding:6px 0;font-weight:400;transition:all .2s;border-left:2px solid transparent;padding-left:12px}
.pol-toc a:hover,.pol-toc a.active{color:var(--accent);border-left-color:var(--accent);font-weight:500}

.pol-body{flex:1;min-width:0}
.pol-section{margin-bottom:36px;animation:polFade .5s ease both}
@keyframes polFade{from{opacity:0;transform:translateY(12px)}to{opacity:1;transform:translateY(0)}}
.pol-section:nth-child(2){animation-delay:.05s}
.pol-section:nth-child(3){animation-delay:.1s}
.pol-section:nth-child(4){animation-delay:.15s}
.pol-section:nth-child(5){animation-delay:.2s}
.pol-section:nth-child(6){animation-delay:.25s}
.pol-section:nth-child(7){animation-delay:.3s}
.pol-section:nth-child(8){animation-delay:.35s}
.pol-section:nth-child(9){animation-delay:.4s}
.pol-section:nth-child(10){animation-delay:.45s}
.pol-section h2{font-family:'Fraunces',serif;font-size:22px;font-weight:400;color:var(--ink);margin-bottom:14px;padding-bottom:10px;border-bottom:1px solid var(--border);display:flex;align-items:center;gap:10px}
.pol-num{display:inline-flex;align-items:center;justify-content:center;width:28px;height:28px;border-radius:8px;background:var(--accent-bg);color:var(--accent);font-family:'Fraunces',serif;font-size:14px;font-weight:400;flex-shrink:0}
.pol-section p{font-size:14.5px;color:var(--ink2);line-height:1.85;font-weight:300;margin-bottom:12px}
.pol-section ul{margin:0 0 14px 0;padding:0;list-style:none}
.pol-section li{font-size:14.5px;color:var(--ink2);line-height:1.85;font-weight:300;margin-bottom:8px;padding-left:20px;position:relative}
.pol-section li::before{content:'';position:absolute;left:0;top:10px;width:6px;height:6px;border-radius:50%;background:var(--accent);opacity:.4}
.pol-section strong{font-weight:600;color:var(--ink)}
.pol-highlight{background:var(--accent-bg);border-left:3px solid var(--accent);padding:14px 18px;border-radius:0 10px 10px 0;margin:16px 0}
.pol-highlight p{margin:0;font-size:13.5px;color:var(--ink2)}
.pol-contact-box{background:var(--white);border:1px solid var(--border);border-radius:14px;padding:24px;margin-top:12px}
.pol-contact-row{display:flex;align-items:center;gap:12px;padding:8px 0}
.pol-contact-row:not(:last-child){border-bottom:1px solid var(--border)}
.pol-contact-icon{width:36px;height:36px;border-radius:10px;background:var(--accent-bg);display:flex;align-items:center;justify-content:center;color:var(--accent);flex-shrink:0}
.pol-contact-label{font-size:11px;color:var(--ink4);font-weight:500;letter-spacing:.3px}
.pol-contact-val{font-size:14px;color:var(--ink);font-weight:500}
@endsection

@section('content')
@include('home._header')

<div class="pol-banner">
    <div class="pol-banner-tag">Nha Xá</div>
    <h1>Điều khoản sử dụng</h1>
    <div class="pol-banner-date">Cập nhật lần cuối: 01/03/2026</div>
</div>

<div class="pol-wrap">
    {{-- TOC --}}
    <nav class="pol-toc">
        <div class="pol-toc-title">Mục lục</div>
        <a href="#s1">1. Điều khoản chung</a>
        <a href="#s2">2. Mục đích website</a>
        <a href="#s3">3. Quyền sở hữu trí tuệ</a>
        <a href="#s4">4. Quy định sử dụng</a>
        <a href="#s5">5. Nội dung người dùng</a>
        <a href="#s6">6. Thông tin trên website</a>
        <a href="#s7">7. Liên kết bên ngoài</a>
        <a href="#s8">8. Giới hạn trách nhiệm</a>
        <a href="#s9">9. Luật áp dụng</a>
        <a href="#s10">10. Liên hệ</a>
    </nav>

    {{-- Content --}}
    <div class="pol-body">

        <div class="pol-section" id="s1">
            <h2><span class="pol-num">1</span> Điều khoản chung</h2>
            <p>Chào mừng bạn đến với <strong>nhaxa.vn</strong> — website chính thức giới thiệu về làng nghề dệt lụa tơ tằm Nha Xá, xã Mộc Nam, huyện Duy Tiên, tỉnh Hà Nam. Làng Nha Xá có lịch sử hơn <strong>700 năm</strong> dệt lụa, là cái nôi của nghề dệt lụa tơ tằm truyền thống Việt Nam.</p>
            <p>Bằng việc truy cập và sử dụng website này, bạn xác nhận đã đọc, hiểu và đồng ý tuân thủ toàn bộ các điều khoản dưới đây. Nếu bạn không đồng ý với bất kỳ điều khoản nào, vui lòng ngừng sử dụng website.</p>
            <div class="pol-highlight">
                <p><strong>Lưu ý quan trọng:</strong> Website nhaxa.vn là trang thông tin giới thiệu làng nghề, văn hóa và di sản dệt lụa. <strong>Đây không phải website thương mại điện tử</strong> — không có hoạt động mua bán, giao dịch, thanh toán trực tuyến hay đổi trả hàng hóa.</p>
            </div>
        </div>

        <div class="pol-section" id="s2">
            <h2><span class="pol-num">2</span> Mục đích của website</h2>
            <p>Website nhaxa.vn được xây dựng và vận hành nhằm các mục đích:</p>
            <ul>
                <li><strong>Bảo tồn di sản:</strong> Ghi chép, lưu giữ và quảng bá lịch sử, văn hóa hơn 700 năm dệt lụa tại làng Nha Xá</li>
                <li><strong>Giới thiệu hoa văn lụa:</strong> Trưng bày bộ sưu tập hoa văn lụa truyền thống và hiện đại, kỹ thuật dệt đặc trưng của làng nghề</li>
                <li><strong>Vinh danh nghệ nhân:</strong> Giới thiệu các nghệ nhân, thợ dệt tài hoa và câu chuyện đời thường của họ bên khung cửi</li>
                <li><strong>Hướng dẫn du lịch:</strong> Cung cấp thông tin cho du khách muốn tham quan, trải nghiệm dệt lụa tại làng nghề</li>
                <li><strong>Chia sẻ kiến thức:</strong> Phổ biến thông tin về lụa tơ tằm — cách nhận biết lụa thật, bảo quản, phân biệt với lụa giả</li>
                <li><strong>Kết nối cộng đồng:</strong> Tạo cầu nối giữa người yêu lụa, nhà thiết kế, du khách với làng nghề truyền thống</li>
            </ul>
        </div>

        <div class="pol-section" id="s3">
            <h2><span class="pol-num">3</span> Quyền sở hữu trí tuệ</h2>
            <p>Toàn bộ nội dung trên website bao gồm nhưng không giới hạn: văn bản, hình ảnh, thiết kế giao diện, logo, biểu tượng, video, đồ họa, mã nguồn và cấu trúc website thuộc quyền sở hữu của nhaxa.vn hoặc được sử dụng với sự cho phép hợp pháp.</p>
            <p><strong>Bạn được phép:</strong></p>
            <ul>
                <li>Xem, đọc, tìm hiểu nội dung phục vụ mục đích cá nhân, phi thương mại</li>
                <li>Chia sẻ liên kết (URL) đến các trang trên website lên mạng xã hội, blog cá nhân</li>
                <li>Trích dẫn nội dung ngắn (dưới 300 từ) với điều kiện ghi rõ nguồn <strong>"nhaxa.vn"</strong> kèm liên kết</li>
                <li>Sử dụng thông tin cho mục đích nghiên cứu, học tập, giáo dục về văn hóa làng nghề</li>
            </ul>
            <p><strong>Bạn không được phép:</strong></p>
            <ul>
                <li>Sao chép, tái xuất bản toàn bộ hoặc phần lớn nội dung mà không có sự đồng ý bằng văn bản</li>
                <li>Sử dụng hình ảnh, logo, thiết kế của website cho mục đích thương mại hoặc tạo ấn phẩm riêng</li>
                <li>Chỉnh sửa, biến đổi nội dung gốc rồi phân phối dưới danh nghĩa khác</li>
                <li>Sử dụng thương hiệu "Nha Xá", "Lụa Nha Xá" gây nhầm lẫn về nguồn gốc</li>
            </ul>
        </div>

        <div class="pol-section" id="s4">
            <h2><span class="pol-num">4</span> Quy định sử dụng website</h2>
            <p>Khi sử dụng website nhaxa.vn, bạn đồng ý:</p>
            <p><strong>a. Hành vi được chấp nhận:</strong></p>
            <ul>
                <li>Truy cập, tìm hiểu thông tin về làng nghề, sản phẩm lụa một cách bình thường</li>
                <li>Gửi câu hỏi, phản hồi chân thành qua biểu mẫu liên hệ</li>
                <li>Chia sẻ nội dung website lên mạng xã hội cá nhân</li>
            </ul>
            <p><strong>b. Hành vi bị cấm:</strong></p>
            <ul>
                <li>Cố gắng truy cập trái phép vào hệ thống quản trị, cơ sở dữ liệu hoặc máy chủ</li>
                <li>Sử dụng bot, crawler, scraper hoặc công cụ tự động để thu thập dữ liệu hàng loạt</li>
                <li>Thực hiện tấn công DDoS, SQL injection hoặc bất kỳ hành vi phá hoại nào</li>
                <li>Gửi spam, nội dung quảng cáo, vi phạm pháp luật qua biểu mẫu liên hệ</li>
                <li>Mạo danh, gây nhầm lẫn về mối liên hệ với nhaxa.vn hoặc làng nghề Nha Xá</li>
                <li>Sử dụng website để phát tán mã độc, virus hoặc phần mềm có hại</li>
            </ul>
        </div>

        <div class="pol-section" id="s5">
            <h2><span class="pol-num">5</span> Nội dung do người dùng cung cấp</h2>
            <p>Khi gửi tin nhắn, câu hỏi hoặc phản hồi qua biểu mẫu liên hệ trên website, bạn cam kết:</p>
            <ul>
                <li>Cung cấp thông tin <strong>chính xác, trung thực</strong> về họ tên và thông tin liên hệ</li>
                <li>Không gửi nội dung vi phạm pháp luật, đồi trụy, xúc phạm, phân biệt đối xử hoặc kích động bạo lực</li>
                <li>Không sử dụng biểu mẫu liên hệ cho mục đích quảng cáo, bán hàng trái phép</li>
                <li>Không gửi thông tin sai lệch nhằm gây thiệt hại cho uy tín của làng nghề Nha Xá</li>
            </ul>
            <p>Chúng tôi có quyền từ chối, xóa hoặc không phản hồi bất kỳ tin nhắn nào vi phạm các quy định trên mà không cần thông báo trước.</p>
        </div>

        <div class="pol-section" id="s6">
            <h2><span class="pol-num">6</span> Thông tin trên website</h2>
            <p>Chúng tôi nỗ lực đảm bảo thông tin trên website chính xác, đầy đủ và cập nhật. Tuy nhiên, bạn cần lưu ý:</p>
            <ul>
                <li>Nội dung về <strong>lịch sử, văn hóa</strong> làng nghề được biên soạn từ nhiều nguồn tham khảo (sách, tài liệu địa phương, lời kể nghệ nhân) và có thể chưa phản ánh đầy đủ mọi quan điểm</li>
                <li>Thông tin về <strong>nghệ nhân, sản phẩm</strong> có thể thay đổi theo thời gian mà chưa kịp cập nhật trên website</li>
                <li><strong>Hình ảnh</strong> trên website mang tính minh họa, có thể khác so với thực tế do điều kiện chụp ảnh, màn hình hiển thị</li>
                <li>Thông tin về <strong>lịch trình tham quan, mở cửa</strong> của làng nghề có thể thay đổi theo mùa, lễ tết hoặc điều kiện thời tiết</li>
            </ul>
            <div class="pol-highlight">
                <p>Mọi thông tin về sản phẩm lụa trên website chỉ mang tính chất <strong>giới thiệu và tham khảo</strong>, không cấu thành lời chào hàng hay cam kết thương mại.</p>
            </div>
        </div>

        <div class="pol-section" id="s7">
            <h2><span class="pol-num">7</span> Liên kết bên ngoài</h2>
            <p>Website có thể chứa liên kết (hyperlink) đến các website bên ngoài bao gồm:</p>
            <ul>
                <li>Trang mạng xã hội (Facebook, Instagram, YouTube, TikTok)</li>
                <li>Bản đồ Google Maps chỉ đường đến làng Nha Xá</li>
                <li>Bài báo, phóng sự truyền thông về làng nghề</li>
                <li>Website của các tổ chức văn hóa, du lịch liên quan</li>
            </ul>
            <p>Các liên kết này được cung cấp nhằm mục đích <strong>tiện lợi và tham khảo</strong>. Chúng tôi không kiểm soát, không chịu trách nhiệm về nội dung, chính sách bảo mật hoặc hoạt động của các website bên thứ ba. Việc truy cập các liên kết bên ngoài là theo quyết định và trách nhiệm của bạn.</p>
        </div>

        <div class="pol-section" id="s8">
            <h2><span class="pol-num">8</span> Giới hạn trách nhiệm</h2>
            <p>Website nhaxa.vn được cung cấp trên cơ sở <strong>"nguyên trạng"</strong> (as-is) và <strong>"sẵn có"</strong> (as-available). Trong phạm vi tối đa pháp luật cho phép, chúng tôi không chịu trách nhiệm về:</p>
            <ul>
                <li><strong>Gián đoạn truy cập</strong> do bảo trì, nâng cấp hệ thống, lỗi kỹ thuật hoặc sự cố ngoài tầm kiểm soát</li>
                <li><strong>Thiệt hại</strong> phát sinh từ việc sử dụng thông tin trên website như nguồn tham khảo duy nhất cho quyết định cá nhân</li>
                <li><strong>Virus, mã độc</strong> từ bên thứ ba có thể ảnh hưởng đến thiết bị của bạn khi truy cập website</li>
                <li><strong>Nội dung bên thứ ba</strong> được liên kết từ website</li>
                <li><strong>Sai sót thông tin</strong> do cập nhật chưa kịp thời</li>
            </ul>
        </div>

        <div class="pol-section" id="s9">
            <h2><span class="pol-num">9</span> Luật áp dụng & Giải quyết tranh chấp</h2>
            <p>Các điều khoản sử dụng này được điều chỉnh và giải thích theo pháp luật nước <strong>Cộng hòa Xã hội Chủ nghĩa Việt Nam</strong>.</p>
            <p>Trong trường hợp phát sinh tranh chấp, các bên sẽ ưu tiên giải quyết bằng <strong>thương lượng, hòa giải</strong>. Nếu không đạt được thỏa thuận, tranh chấp sẽ được đưa ra giải quyết tại cơ quan có thẩm quyền tại tỉnh Hà Nam, Việt Nam.</p>
            <p>Chúng tôi có quyền cập nhật, sửa đổi các điều khoản này bất kỳ lúc nào. Phiên bản mới nhất luôn được đăng tại trang này kèm ngày cập nhật. Việc bạn tiếp tục sử dụng website sau khi điều khoản thay đổi đồng nghĩa với việc bạn chấp nhận các thay đổi đó.</p>
        </div>

        <div class="pol-section" id="s10">
            <h2><span class="pol-num">10</span> Liên hệ</h2>
            <p>Nếu bạn có bất kỳ câu hỏi, góp ý hoặc yêu cầu nào liên quan đến điều khoản sử dụng, vui lòng liên hệ với chúng tôi:</p>
            <div class="pol-contact-box">
                <div class="pol-contact-row">
                    <div class="pol-contact-icon">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                    </div>
                    <div>
                        <div class="pol-contact-label">Email</div>
                        <div class="pol-contact-val">info@nhaxa.vn</div>
                    </div>
                </div>
                <div class="pol-contact-row">
                    <div class="pol-contact-icon">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    </div>
                    <div>
                        <div class="pol-contact-label">Địa chỉ</div>
                        <div class="pol-contact-val">Làng Nha Xá, xã Mộc Nam, huyện Duy Tiên, tỉnh Hà Nam</div>
                    </div>
                </div>
                <div class="pol-contact-row">
                    <div class="pol-contact-icon">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    </div>
                    <div>
                        <div class="pol-contact-label">Thời gian phản hồi</div>
                        <div class="pol-contact-val">Trong vòng 72 giờ làm việc</div>
                    </div>
                </div>
            </div>
            <p style="margin-top:20px;font-size:13.5px;color:var(--ink3);line-height:1.8;font-style:italic">Cảm ơn bạn đã quan tâm đến làng nghề dệt lụa Nha Xá. Chúng tôi hy vọng website mang đến cho bạn những thông tin hữu ích về một trong những di sản văn hóa đẹp nhất của Việt Nam.</p>
        </div>

    </div>
</div>

@include('home._footer')
@endsection
