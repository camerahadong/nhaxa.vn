@extends('layouts.app')

@section('title', 'Chính sách bảo mật — Nha Xá')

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

/* TOC sidebar */
.pol-toc{flex:0 0 220px;position:sticky;top:100px;align-self:flex-start;border-right:1px solid var(--border);padding-right:28px}
@media(max-width:900px){.pol-toc{position:static;border-right:none;border-bottom:1px solid var(--border);padding:0 0 20px;margin-bottom:28px;flex:none}}
.pol-toc-title{font-size:10px;letter-spacing:2.5px;text-transform:uppercase;color:var(--ink4);font-weight:600;margin-bottom:14px}
.pol-toc a{display:block;font-size:13px;color:var(--ink3);padding:6px 0;font-weight:400;transition:all .2s;border-left:2px solid transparent;padding-left:12px}
.pol-toc a:hover,.pol-toc a.active{color:var(--accent);border-left-color:var(--accent);font-weight:500}

/* Content */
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
    <h1>Chính sách bảo mật</h1>
    <div class="pol-banner-date">Cập nhật lần cuối: 01/03/2026</div>
</div>

<div class="pol-wrap">
    {{-- TOC --}}
    <nav class="pol-toc">
        <div class="pol-toc-title">Mục lục</div>
        <a href="#s1">1. Giới thiệu</a>
        <a href="#s2">2. Thông tin thu thập</a>
        <a href="#s3">3. Mục đích thu thập</a>
        <a href="#s4">4. Bảo vệ thông tin</a>
        <a href="#s5">5. Chia sẻ với bên thứ ba</a>
        <a href="#s6">6. Cookie & Công nghệ</a>
        <a href="#s7">7. Quyền của bạn</a>
        <a href="#s8">8. Thay đổi chính sách</a>
        <a href="#s9">9. Liên hệ</a>
    </nav>

    {{-- Content --}}
    <div class="pol-body">

        <div class="pol-section" id="s1">
            <h2><span class="pol-num">1</span> Giới thiệu</h2>
            <p>Chào mừng bạn đến với <strong>nhaxa.vn</strong> — website chính thức giới thiệu về làng nghề dệt lụa tơ tằm Nha Xá, tọa lạc tại xã Mộc Nam, huyện Duy Tiên, tỉnh Hà Nam. Đây là một trong những làng nghề dệt lụa lâu đời nhất Việt Nam với bề dày lịch sử hơn <strong>700 năm</strong>, nổi tiếng với các sản phẩm lụa tơ tằm, gấm, the, lụa tơ sen được dệt hoàn toàn thủ công bởi các nghệ nhân.</p>
            <p>Cam kết bảo vệ thông tin cá nhân của người truy cập là trách nhiệm hàng đầu của chúng tôi. Chính sách bảo mật này giải thích chi tiết cách chúng tôi thu thập, sử dụng, lưu trữ và bảo vệ thông tin cá nhân khi bạn truy cập và sử dụng website nhaxa.vn.</p>
            <div class="pol-highlight">
                <p><strong>Lưu ý:</strong> Website nhaxa.vn là trang thông tin giới thiệu làng nghề, <strong>không thực hiện hoạt động mua bán, giao dịch thương mại trực tuyến</strong>. Mọi thông tin về sản phẩm lụa trên website chỉ mang tính chất giới thiệu và tham khảo.</p>
            </div>
        </div>

        <div class="pol-section" id="s2">
            <h2><span class="pol-num">2</span> Thông tin thu thập</h2>
            <p>Do đặc thù là website giới thiệu làng nghề, chúng tôi thu thập thông tin ở mức tối thiểu, cụ thể như sau:</p>
            <p><strong>a. Thông tin bạn cung cấp trực tiếp:</strong></p>
            <ul>
                <li><strong>Họ và tên</strong> — khi bạn gửi tin nhắn qua biểu mẫu liên hệ</li>
                <li><strong>Địa chỉ email</strong> — để chúng tôi có thể phản hồi câu hỏi của bạn</li>
                <li><strong>Số điện thoại</strong> (không bắt buộc) — nếu bạn muốn được liên hệ trực tiếp</li>
                <li><strong>Nội dung tin nhắn</strong> — câu hỏi, yêu cầu tư vấn về làng nghề, sản phẩm lụa, du lịch trải nghiệm</li>
            </ul>
            <p><strong>b. Thông tin thu thập tự động:</strong></p>
            <ul>
                <li><strong>Địa chỉ IP</strong> và vị trí địa lý tương đối</li>
                <li><strong>Loại trình duyệt</strong>, hệ điều hành, thiết bị truy cập</li>
                <li><strong>Thời gian truy cập</strong>, trang đã xem, thời lượng xem trang</li>
                <li><strong>Nguồn truy cập</strong> (tìm kiếm Google, mạng xã hội, trực tiếp...)</li>
            </ul>
        </div>

        <div class="pol-section" id="s3">
            <h2><span class="pol-num">3</span> Mục đích thu thập</h2>
            <p>Thông tin thu thập được sử dụng cho các mục đích chính đáng và minh bạch sau:</p>
            <ul>
                <li><strong>Phản hồi yêu cầu:</strong> Trả lời câu hỏi, tư vấn thông tin về làng nghề, sản phẩm lụa tơ tằm, lịch trình tham quan</li>
                <li><strong>Cải thiện trải nghiệm:</strong> Phân tích hành vi truy cập để tối ưu nội dung, bố cục và tốc độ website</li>
                <li><strong>Phát triển nội dung:</strong> Hiểu nhu cầu người đọc để sản xuất bài viết, hình ảnh, video phù hợp về làng nghề</li>
                <li><strong>Thống kê:</strong> Tổng hợp số liệu lượt truy cập phục vụ báo cáo nội bộ, không liên quan đến cá nhân cụ thể</li>
                <li><strong>Tuân thủ pháp luật:</strong> Đáp ứng các yêu cầu của cơ quan nhà nước có thẩm quyền khi cần thiết</li>
            </ul>
            <div class="pol-highlight">
                <p>Chúng tôi <strong>cam kết không</strong> sử dụng thông tin cá nhân cho mục đích quảng cáo, tiếp thị, gửi email hàng loạt hay bất kỳ hoạt động thương mại nào khác.</p>
            </div>
        </div>

        <div class="pol-section" id="s4">
            <h2><span class="pol-num">4</span> Bảo vệ thông tin</h2>
            <p>Chúng tôi áp dụng các biện pháp kỹ thuật và tổ chức hợp lý để bảo vệ thông tin cá nhân khỏi truy cập trái phép, mất mát hoặc rò rỉ:</p>
            <ul>
                <li><strong>Mã hóa SSL/TLS:</strong> Toàn bộ kết nối đến website được mã hóa bằng chứng chỉ SSL (Let's Encrypt), đảm bảo dữ liệu truyền tải không bị đọc bởi bên thứ ba</li>
                <li><strong>Giới hạn quyền truy cập:</strong> Chỉ người quản trị website được phép truy cập dữ liệu liên hệ, thông qua tài khoản bảo mật với mật khẩu mạnh</li>
                <li><strong>Lưu trữ bảo mật:</strong> Dữ liệu được lưu trữ trên máy chủ tại Việt Nam với hệ thống tường lửa và giám sát bảo mật</li>
                <li><strong>Không lưu trữ thông tin nhạy cảm:</strong> Website không thu thập hoặc lưu trữ thông tin tài chính, thẻ tín dụng hay bất kỳ dữ liệu nhạy cảm nào</li>
            </ul>
        </div>

        <div class="pol-section" id="s5">
            <h2><span class="pol-num">5</span> Chia sẻ với bên thứ ba</h2>
            <p>Chúng tôi <strong>không bán, cho thuê hoặc chia sẻ</strong> thông tin cá nhân của bạn cho bất kỳ bên thứ ba nào, trừ các trường hợp ngoại lệ sau:</p>
            <ul>
                <li><strong>Yêu cầu pháp luật:</strong> Khi được yêu cầu bởi cơ quan nhà nước có thẩm quyền theo quy định pháp luật Việt Nam</li>
                <li><strong>Bảo vệ quyền lợi:</strong> Khi cần thiết để bảo vệ quyền, tài sản hoặc an toàn của nhaxa.vn và người dùng</li>
                <li><strong>Dịch vụ phân tích:</strong> Dữ liệu truy cập ẩn danh (không chứa thông tin cá nhân) có thể được xử lý bởi dịch vụ phân tích web để cải thiện trải nghiệm người dùng</li>
            </ul>
        </div>

        <div class="pol-section" id="s6">
            <h2><span class="pol-num">6</span> Cookie & Công nghệ theo dõi</h2>
            <p>Website có thể sử dụng cookie — tệp văn bản nhỏ được lưu trên trình duyệt của bạn — cho các mục đích sau:</p>
            <ul>
                <li><strong>Cookie thiết yếu:</strong> Ghi nhớ ngôn ngữ hiển thị (Tiếng Việt / English), duy trì phiên truy cập</li>
                <li><strong>Cookie phân tích:</strong> Thu thập dữ liệu ẩn danh về cách bạn tương tác với website (trang nào được xem nhiều nhất, thời gian ở lại trang...)</li>
                <li><strong>Cookie chức năng:</strong> Ghi nhớ tùy chọn hiển thị để cải thiện trải nghiệm khi bạn quay lại website</li>
            </ul>
            <p>Cookie <strong>không chứa thông tin cá nhân</strong> và bạn hoàn toàn có thể tắt cookie trong phần cài đặt trình duyệt. Tuy nhiên, việc tắt cookie có thể ảnh hưởng đến một số tính năng của website.</p>
        </div>

        <div class="pol-section" id="s7">
            <h2><span class="pol-num">7</span> Quyền của bạn</h2>
            <p>Theo quy định pháp luật Việt Nam về bảo vệ dữ liệu cá nhân, bạn có các quyền sau:</p>
            <ul>
                <li><strong>Quyền truy cập:</strong> Yêu cầu chúng tôi xác nhận và cung cấp thông tin cá nhân đang được lưu trữ</li>
                <li><strong>Quyền chỉnh sửa:</strong> Yêu cầu cập nhật, sửa đổi thông tin cá nhân không chính xác</li>
                <li><strong>Quyền xóa:</strong> Yêu cầu xóa thông tin cá nhân đã cung cấp qua biểu mẫu liên hệ</li>
                <li><strong>Quyền phản đối:</strong> Phản đối việc xử lý thông tin cá nhân trong một số trường hợp nhất định</li>
                <li><strong>Quyền rút lại đồng ý:</strong> Rút lại sự đồng ý đã cung cấp trước đó bất kỳ lúc nào</li>
            </ul>
            <p>Để thực hiện các quyền trên, vui lòng liên hệ chúng tôi qua email <strong>info@nhaxa.vn</strong>. Chúng tôi sẽ phản hồi trong vòng 72 giờ làm việc.</p>
        </div>

        <div class="pol-section" id="s8">
            <h2><span class="pol-num">8</span> Thay đổi chính sách</h2>
            <p>Chúng tôi có quyền cập nhật, sửa đổi chính sách bảo mật này theo thời gian để phù hợp với quy định pháp luật mới hoặc thay đổi trong cách vận hành website. Mọi thay đổi sẽ được đăng tải tại trang này kèm ngày cập nhật mới.</p>
            <p>Việc bạn tiếp tục sử dụng website sau khi chính sách được cập nhật đồng nghĩa với việc bạn chấp nhận các thay đổi đó. Chúng tôi khuyến khích bạn thường xuyên xem lại trang này.</p>
        </div>

        <div class="pol-section" id="s9">
            <h2><span class="pol-num">9</span> Liên hệ</h2>
            <p>Nếu bạn có bất kỳ câu hỏi, thắc mắc hoặc yêu cầu nào liên quan đến chính sách bảo mật, vui lòng liên hệ với chúng tôi:</p>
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
        </div>

    </div>
</div>

@include('home._footer')
@endsection
