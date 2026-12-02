<?php /* Template Name: FUTA Ha Son - Gioi thieu */ ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#e8520c">
    <meta name="description" content="Tìm hiểu về dịch vụ và hành trình của FUTA Hà Sơn.">
    <title>Giới thiệu | FUTA Hà Sơn</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter+Tight:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <?php wp_head(); ?>
    <style>
        .about-page { min-height: 100vh; background: #fff; color: #243244; font-family: 'Inter Tight', sans-serif; }
        .about-page .site-header { background: linear-gradient(115deg, rgba(255,255,255,.58), rgba(255,255,255,.43) 42%, rgba(255,255,255,.52)); }
        .about-hero { position: relative; min-height: 430px; overflow: visible; background: #e8520c; }
        .about-hero__inner { position: relative; display: grid; grid-template-columns: minmax(0, .82fr) minmax(0, 1.18fr); align-items: center; width: min(1450px, calc(100% - 64px)); min-height: 430px; margin: 0 auto; padding: 94px 0 58px; }
        .about-hero__copy { position: relative; z-index: 2; max-width: 560px; padding: 8px 0 30px; }
        .about-hero__eyebrow { margin: 0 0 12px; color: #ffe3d4; font-size: 14px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
        .about-hero h1 { margin: 0; color: #fff; font-size: clamp(34px, 4vw, 54px); font-weight: 750; line-height: 1.08; letter-spacing: -.025em; }
        .about-hero__text { max-width: 520px; margin: 19px 0 26px; color: #fff7f2; font-size: 17px; line-height: 1.75; }
        .about-hero__routes-label { display: block; margin-top: 10px; font-weight: 700; }
        .about-hero__routes { display: grid; gap: 3px; margin: -15px 0 24px; padding: 0; color: #fff7f2; font-size: 15px; line-height: 1.55; list-style: none; }
        .about-hero__routes li::before { content: '•'; margin-right: 9px; color: #ffd4c1; }
        .about-hero__button { display: inline-flex; min-height: 50px; align-items: center; gap: 12px; padding: 0 24px; border: 1px solid rgba(255,255,255,.65); border-radius: 13px; background: #fff; box-shadow: 0 8px 20px rgba(116,37,4,.16); color: #d94705; font-size: 15px; font-weight: 700; text-decoration: none; transition: transform .2s, box-shadow .2s; }
        .about-hero__button:hover { transform: translateY(-2px); box-shadow: 0 12px 26px rgba(116,37,4,.2); }
        .about-hero__button svg { width: 18px; height: 18px; fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
        .about-hero__visual { position: relative; z-index: 1; align-self: stretch; min-height: 360px; }
        .about-hero__visual::after { position: absolute; z-index: 0; right: 3%; bottom: -116px; left: 4%; height: 48px; border-radius: 50%; background: radial-gradient(ellipse, rgba(37,26,20,.25) 0%, rgba(37,26,20,.12) 42%, transparent 74%); content: ''; filter: blur(9px); }
        .about-hero__bus { position: absolute; display: block; max-height: 490px; object-fit: contain; object-position: center bottom; filter: drop-shadow(0 20px 15px rgba(58,33,18,.2)); }
        .about-hero__bus--front { z-index: 2; right: -125px; bottom: -108px; width: min(112%, 900px); transform: scaleX(-1); filter: drop-shadow(0 25px 18px rgba(35,23,16,.3)); }
        .about-hero__bus--back { z-index: 1; right: 28%; bottom: -73px; width: min(78%, 650px); transform: scaleX(-1); filter: drop-shadow(0 22px 16px rgba(35,23,16,.28)); }
        .about-story { position: relative; z-index: 0; padding: 70px 32px 78px; background: #fff; }
        .about-story__inner { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); align-items: center; gap: clamp(34px, 5vw, 76px); width: min(1600px, 100%); margin: 0 auto; padding-top: 28px; }
        .about-story__image { display: block; width: 100%; height: auto; border-radius: 20px; object-fit: contain; }
        .about-story p { margin: 0; color: #263345; font-size: 17px; line-height: 1.9; text-align: center; }
        .about-values { padding: 32px 32px 82px; background: #fff; color: #263345; }
        .about-values__inner { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); align-items: stretch; gap: clamp(36px, 5vw, 78px); width: min(1600px, 100%); margin: 0 auto; }
        .about-values__copy h2 { margin: 0 0 10px; color: #e8520c; font-size: 19px; font-weight: 700; text-transform: uppercase; }
        .about-values__copy p { margin: 0 0 10px; font-size: 14px; line-height: 1.7; }
        .about-values__copy section + section { margin-top: 25px; }
        .about-values__list { display: grid; gap: 6px; margin: 0; padding-left: 20px; font-size: 14px; line-height: 1.65; }
        .about-values__image { display: block; align-self: center; width: 100%; height: auto; border-radius: 20px; object-fit: contain; }
        .about-contact { padding: 8px 32px 76px; background: #fff; }
        .about-contact__grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; width: min(1320px, 100%); margin: 0 auto; }
        .about-contact__card { display: flex; min-height: 102px; align-items: center; gap: 14px; padding: 18px 16px; border: 1px solid #d9e0e8; border-radius: 8px; color: #263345; text-decoration: none; }
        .about-contact__icon { display: grid; width: 56px; height: 56px; flex: 0 0 56px; place-items: center; border-radius: 50%; background: #fff0e8; color: #e8520c; }
        .about-contact__icon svg { width: 28px; height: 28px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
        .about-contact__copy { min-width: 0; }
        .about-contact__copy strong { display: block; margin-bottom: 4px; color: #263345; font-size: 15px; }
        .about-contact__copy span { display: block; color: #e8520c; font-size: 14px; line-height: 1.5; overflow-wrap: anywhere; }
        .about-contact__copy .about-contact__value { font-weight: 700; }
        .about-contact__copy .about-contact__note { display: inline; color: #667587; font-weight: 400; }
        .about-contact__card:hover { border-color: #f0a17b; }
        .about-contact.is-animating .about-contact__card { opacity: 0; transform: translateY(22px); transition: opacity .65s ease, transform .65s cubic-bezier(.2,.7,.25,1); }
        .about-contact.is-animating .about-contact__card:nth-child(2) { transition-delay: .12s; }
        .about-contact.is-animating .about-contact__card:nth-child(3) { transition-delay: .24s; }
        .about-contact.is-animating .about-contact__card.is-visible { opacity: 1; transform: translateY(0); }
        @media (max-width: 760px) {
            .about-hero { min-height: 0; }
            .about-hero__inner { width: min(100% - 36px, 560px); grid-template-columns: 1fr; gap: 0; min-height: 0; padding: 104px 0 0; }
            .about-hero__copy { padding: 12px 0 0; }
            .about-hero h1 { font-size: clamp(32px, 9vw, 44px); }
            .about-hero__text { margin: 14px 0 20px; font-size: 15px; line-height: 1.65; }
            .about-hero__button { min-height: 46px; }
            .about-hero__visual { min-height: 285px; margin: 0 -18px; }
            .about-hero__visual::after { right: 2%; bottom: -60px; left: 2%; height: 34px; }
            .about-hero__bus { max-height: 360px; }
            .about-hero__bus--front { right: -9%; bottom: -51px; width: 96%; }
            .about-hero__bus--back { right: 26%; bottom: -35px; width: 66%; }
            .about-story { padding: 60px 20px 54px; }
            .about-story__inner { grid-template-columns: 1fr; gap: 24px; padding-top: 10px; }
            .about-story__image { border-radius: 16px; }
            .about-story p { font-size: 15px; line-height: 1.75; text-align: left; }
            .about-values { padding: 28px 20px 56px; }
            .about-values__inner { grid-template-columns: 1fr; gap: 24px; }
            .about-values__copy h2 { font-size: 18px; }
            .about-values__copy p, .about-values__list { font-size: 14px; }
            .about-values__image { border-radius: 16px; }
            .about-contact { padding: 0 20px 54px; }
            .about-contact__grid { grid-template-columns: 1fr; gap: 10px; }
            .about-contact__card { min-height: 88px; padding: 14px; }
        }
        @media (prefers-reduced-motion: reduce) { .about-hero__button, .about-contact.is-animating .about-contact__card { transition: none; } .about-contact.is-animating .about-contact__card { opacity: 1; transform: none; } }
    </style>
</head>
<body class="about-page">
    <header class="site-header">
        <a class="brand" href="<?php echo esc_url( home_url('/') ); ?>" aria-label="Futa Hà Sơn - Trang chủ">
            <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/Logo-Futa-Ha-Son.png' ); ?>" alt="Futa Hà Sơn" class="brand__logo">
        </a>
        <nav class="main-nav" id="main-nav" aria-label="Điều hướng chính">
            <a href="<?php echo esc_url( home_url('/') ); ?>">Trang chủ</a>
            <a href="<?php echo esc_url( home_url('/dat-ve-xe-truc-tuyen/') ); ?>">Đặt vé</a>
            <a href="<?php echo esc_url( home_url('/van-phong/') ); ?>">Văn phòng</a>
            <a href="<?php echo esc_url( home_url('/hoa-don/') ); ?>">Hóa đơn</a>
            <a href="<?php echo esc_url( home_url('/gioi-thieu/') ); ?>" aria-current="page">Giới thiệu</a>
            <a href="<?php echo esc_url( home_url('/lien-he/') ); ?>">Liên hệ</a>
        </nav>
        <a class="header-cta" href="tel:1900575725">Đặt vé ngay</a>
        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="main-nav" aria-label="Mở menu"><span></span><span></span><span></span></button>
    </header>

    <main>
        <section class="about-hero" aria-labelledby="about-title">
            <div class="about-hero__inner">
                <div class="about-hero__copy">
                    <p class="about-hero__eyebrow">ĐẠI LÝ ADAM VIỆT</p>
                    <h1 id="about-title">FUTA Hà Sơn</h1>
                    <p class="about-hero__text">Đại Lý Adam Việt - Đối tác chiến lược toàn diện, hỗ trợ khách hàng đặt vé nhà xe Futa Hà Sơn nhanh chóng, uy tín và chính xác.<strong class="about-hero__routes-label">Hỗ Trợ Đặt Vé Các Tuyến:</strong></p>
                    <ul class="about-hero__routes">
                        <li>Hà Nội - Lào Cai - Sapa</li>
                        <li>Hà Nội - Nghệ An</li>
                        <li>Hà Nội - Huế</li>
                        <li>Hà Nội - Đà Nẵng</li>
                        <li>Bắc Giang - Sapa</li>
                        <li>Ninh Bình - Huế - Đà Nẵng</li>
                    </ul>
                    <a class="about-hero__button" href="#cau-chuyen">Xem nhiều hơn <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></a>
                </div>
                <div class="about-hero__visual" aria-hidden="true">
                    <img class="about-hero__bus about-hero__bus--back" src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/Futa-Ha-Son-PNG.png' ); ?>" alt="">
                    <img class="about-hero__bus about-hero__bus--front" src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/Futa-Ha-Son-PNG.png' ); ?>" alt="">
                </div>
            </div>
        </section>
        <section class="about-story" id="cau-chuyen" aria-labelledby="about-story-title">
            <div class="about-story__inner">
                <img class="about-story__image" src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/Futa-Ha-Son-3.jpg' ); ?>" alt="Xe khách FUTA Hà Sơn">
                <p id="about-story-title">FUTA - Hà Sơn là thương hiệu vận tải hành khách uy tín khu vực miền Bắc và miền Trung, trực thuộc Tập đoàn Phương Trang (FUTA Group). Được hình thành từ sự kết hợp giữa tiềm lực tài chính, quy chuẩn vận tải chuyên nghiệp của FUTA Group cùng kinh nghiệm phục vụ hành khách sâu rộng tại thị trường phía Bắc, FUTA - Hà Sơn hiện quản lý và vận hành mạng lưới tuyến xe đường dài mang đến hành trình “Sạch sẽ - An toàn - Đúng giờ - Tiện nghi” cho hàng triệu lượt khách mỗi năm.</p>
            </div>
        </section>
        <section class="about-values" aria-label="Tầm nhìn, sứ mệnh và giá trị cốt lõi">
            <div class="about-values__inner">
                <div class="about-values__copy">
                    <section aria-labelledby="about-vision-title">
                        <h2 id="about-vision-title">Tầm nhìn</h2>
                        <p>FUTA - Hà Sơn hướng đến mục tiêu trở thành thương hiệu vận tải hành khách được yêu thích và tin cậy hàng đầu tại khu vực miền Bắc và miền Trung, là cầu nối bền vững giữa các tỉnh thành, góp phần thúc đẩy giao thương, du lịch và đời sống của người dân trên mọi tuyến đường đi qua.</p>
                        <p>Kế thừa nền tảng vững chắc từ FUTA Group, FUTA - Hà Sơn không ngừng mở rộng mạng lưới tuyến xe, đầu tư dàn xe hiện đại và nâng cấp chất lượng dịch vụ để mỗi hành trình đều trở thành một trải nghiệm đáng nhớ.</p>
                    </section>
                    <section aria-labelledby="about-mission-title">
                        <h2 id="about-mission-title">Sứ mệnh</h2>
                        <p>Sứ mệnh của FUTA - Hà Sơn là mang đến cho hành khách những chuyến đi an toàn, đúng giờ và tiện nghi, đồng thời xây dựng một hệ trải nghiệm trọn vẹn từ điểm đón, phòng chờ VIP miễn phí, xe trung chuyển miễn phí, kênh đặt vé thuận tiện …</p>
                        <p>FUTA - Hà Sơn cam kết đồng hành cùng mọi hành khách, từ sinh viên, người đi làm, gia đình, người khám bệnh … để mỗi chuyến xe không chỉ là phương tiện di chuyển mà còn là một phần ký ức đẹp trong hành trình của mỗi người.</p>
                    </section>
                    <section aria-labelledby="about-values-title">
                        <h2 id="about-values-title">Giá trị cốt lõi</h2>
                        <p>Mọi hoạt động của FUTA - Hà Sơn đều được xây dựng dựa trên 5 giá trị cốt lõi sau:</p>
                        <ul class="about-values__list">
                            <li><strong>An toàn</strong> - Đặt sự an toàn của hành khách lên hàng đầu trong từng chuyến đi, từ chất lượng phương tiện, tay nghề lái xe đến quy trình vận hành nghiêm ngặt.</li>
                            <li><strong>Trách nhiệm</strong> - Luôn ý thức trách nhiệm với hành khách, đối tác và cộng đồng, thực hiện đúng cam kết về chất lượng và dịch vụ.</li>
                            <li><strong>Chất lượng</strong> - Không ngừng nâng cao chất lượng phương tiện, dịch vụ và đội ngũ nhân sự để mang lại trải nghiệm tốt nhất cho hành khách.</li>
                            <li><strong>Hài lòng</strong> - Lấy sự hài lòng của hành khách làm thước đo cho mọi cải tiến, luôn lắng nghe và thấu hiểu nhu cầu di chuyển đa dạng.</li>
                            <li><strong>Đổi mới</strong> - Chủ động đổi mới trong công nghệ, vận hành và dịch vụ để bắt kịp xu hướng và nâng tầm trải nghiệm khách hàng.</li>
                        </ul>
                    </section>
                </div>
                <img class="about-values__image" src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/Noi-That-24-Phong.jpg' ); ?>" alt="Nội thất xe FUTA Hà Sơn 24 phòng">
            </div>
        </section>
        <section class="about-contact" aria-label="Thông tin liên hệ">
            <div class="about-contact__grid">
                <a class="about-contact__card" href="tel:1900575725">
                    <span class="about-contact__icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M7 4.5 9.5 4l2 4-2 1.7a15 15 0 0 0 4.8 4.8l1.7-2 4 2-.5 2.5a2 2 0 0 1-2.2 1.6A16.8 16.8 0 0 1 5.4 6.7 2 2 0 0 1 7 4.5Z"/></svg></span>
                    <span class="about-contact__copy"><strong>Gọi cho chúng tôi</strong><span><b class="about-contact__value">1900 57 57 25</b> <span class="about-contact__note">(8:00 - 21:00 mỗi ngày)</span></span></span>
                </a>
                <a class="about-contact__card" href="mailto:adamvietservices@gmail.com">
                    <span class="about-contact__icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/></svg></span>
                    <span class="about-contact__copy"><strong>Gửi Email cho chúng tôi</strong><span><b class="about-contact__value">adamvietservices@gmail.com</b> <span class="about-contact__note">(Phản hồi trong 24 giờ)</span></span></span>
                </a>
                <div class="about-contact__card">
                    <span class="about-contact__icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span>
                    <span class="about-contact__copy"><strong>Địa chỉ văn phòng</strong><span>Số 130, Ngõ 97 Thái Thịnh, Thịnh Quang, Đống Đa, Hà Nội</span></span>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer" id="lien-he">
        <div class="site-footer__inner">
            <section class="site-footer__contact" aria-labelledby="footer-contact-title">
                <h2 id="footer-contact-title">Thông Tin Liên Hệ</h2><h3>Nhà Xe Futa Hà Sơn - Đại Lý Adam Việt</h3>
                <ul class="site-footer__contact-list">
                    <li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3 10 9-7 9 7"/><path d="M5 9v12h14V9M9 21v-7h6v7"/></svg><span>Số 130, Ngõ 97 Thái Thịnh, Thịnh Quang, Đống Đa, Hà Nội</span></li>
                    <li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3 10 9-7 9 7"/><path d="M5 9v12h14V9M9 21v-7h6v7"/></svg><span>Số 89 Nguyễn Kiệm, Phường 3, Quận Gò Vấp, TP. Hồ Chí Minh</span></li>
                    <li><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg><a href="mailto:adamvietservices@gmail.com">adamvietservices@gmail.com</a></li>
                    <li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2A19.8 19.8 0 0 1 3.08 5.18 2 2 0 0 1 5.06 3h3a2 2 0 0 1 2 1.72l.45 3.15a2 2 0 0 1-.57 1.7L8.1 11.42a16 16 0 0 0 4.48 4.48l1.85-1.84a2 2 0 0 1 1.7-.57l3.15.45a2 2 0 0 1 1.72 1.98Z"/></svg><a href="tel:1900575725">1900 57 57 25</a><span> - </span><a href="tel:0941859966">0941 859 966</a></li>
                    <li><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg><span>Thời gian làm việc: 06:00 - 23:59 (Thứ 2 - Chủ Nhật)</span></li>
                    <li><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="2"/><path d="M5.5 16c.8-2 6.2-2 7 0m2-7h4m-4 4h4"/></svg><span>Giấy phép ĐKKD số: 0108349822 cấp ngày 05/07/2018 tại Hà Nội</span></li>
                </ul>
                <p class="site-footer__legal">Chịu trách nhiệm Website: Nguyễn Đình Thuyên<br>Email: <a href="mailto:ceo.adamvietservices@gmail.com">ceo.adamvietservices@gmail.com</a></p>
                <img class="site-footer__compliance-logo" src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/logo-bocongthuong.png' ); ?>" alt="Đã thông báo Bộ Công Thương">
            </section>
            <nav class="site-footer__links" aria-label="Dịch vụ của chúng tôi">
                <h2>Dịch Vụ Của Chúng Tôi</h2>
                <a href="<?php echo esc_url( home_url('/ve-xe/ha-noi-da-nang') ); ?>">Xe Giường Nằm Hà Nội Đà Nẵng</a>
                <a href="<?php echo esc_url( home_url('/ve-xe/ha-noi-hue') ); ?>">Xe Giường Nằm Hà Nội Huế</a>
                <a href="<?php echo esc_url( home_url('/ve-xe/ha-noi-nghe-an') ); ?>">Xe Giường Nằm Hà Nội Vinh</a>
                <a href="<?php echo esc_url( home_url('/ve-xe/ha-noi-nghe-an') ); ?>">Xe Giường Nằm Hà Nội Nghệ An</a>
                <a href="<?php echo esc_url( home_url('/ve-xe/ha-noi-lao-cai') ); ?>">Xe Giường Nằm Hà Nội Lào Cai</a>
                <a href="<?php echo esc_url( home_url('/ve-xe/ha-noi-sapa') ); ?>">Xe Giường Nằm Hà Nội Sapa</a>
                <a href="<?php echo esc_url( home_url('/ve-xe/bac-ninh-sapa') ); ?>">Xe Giường Nằm Bắc Ninh Sapa</a>
                <a href="<?php echo esc_url( home_url('/ve-xe/bac-giang-sapa') ); ?>">Xe Giường Nằm Bắc Giang Sapa</a>
            </nav>
            <nav class="site-footer__links" aria-label="Về chúng tôi">
                <h2>Về Chúng Tôi</h2>
                <a href="<?php echo esc_url( home_url('/gioi-thieu/') ); ?>">Giới thiệu</a>
                <a href="<?php echo esc_url( home_url('/#lien-he') ); ?>">Liên hệ hợp tác</a>
                <a href="<?php echo esc_url( home_url('/#hanh-trinh') ); ?>">Tuyến đường</a>
                <a href="<?php echo esc_url( home_url('/#faq-title') ); ?>">FAQs</a>
                <a href="<?php echo esc_url( home_url('/#dat-ve') ); ?>">Thủ tục thanh toán</a>
                <a href="<?php echo esc_url( home_url('/#lien-he') ); ?>">Chính sách bảo mật</a>
                <a href="<?php echo esc_url( home_url('/#lien-he') ); ?>">Chính sách &amp; điều khoản sử dụng</a>
                <a href="<?php echo esc_url( home_url('/#lien-he') ); ?>">Chính sách đổi, hủy dịch vụ</a>
            </nav>
        </div>
        <div class="site-footer__copyright">Copyright © 2026 Nhà Xe Futa Hà Sơn – All Rights Reserved. Designed by Adam Việt Group</div>
    </footer>
    <script>
        const aboutContact = document.querySelector('.about-contact');
        const aboutContactCards = document.querySelectorAll('.about-contact__card');
        if (aboutContact && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            aboutContact.classList.add('is-animating');
            if ('IntersectionObserver' in window) {
                const aboutContactObserver = new IntersectionObserver((entries, observer) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            observer.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.18, rootMargin: '0px 0px -35px 0px' });
                aboutContactCards.forEach((card) => aboutContactObserver.observe(card));
            } else {
                aboutContactCards.forEach((card) => card.classList.add('is-visible'));
            }
        }
        const aboutMenuButton = document.querySelector('.menu-toggle');
        const aboutNav = document.querySelector('#main-nav');
        aboutMenuButton?.addEventListener('click', () => {
            const open = aboutMenuButton.getAttribute('aria-expanded') !== 'true';
            aboutMenuButton.setAttribute('aria-expanded', String(open));
            aboutNav?.classList.toggle('is-open', open);
        });
    </script>
    <?php wp_footer(); ?>
</body>
</html>
