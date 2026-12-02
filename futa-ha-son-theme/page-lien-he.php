<?php /* Template Name: FUTA Ha Son - Lien he */ ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#e8520c">
    <meta name="description" content="Liên hệ FUTA Hà Sơn và Đại Lý Adam Việt để được hỗ trợ đặt vé xe, đổi vé và gửi nhận hàng hóa.">
    <title>Liên hệ | FUTA Hà Sơn</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter+Tight:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <?php wp_head(); ?>
    <style>
        .contact-page { min-height: 100vh; background: #fbfcfa; color: #263345; font-family: 'Inter Tight', sans-serif; }
        .contact-page .site-header { background: linear-gradient(115deg, rgba(255,255,255,.58), rgba(255,255,255,.43) 42%, rgba(255,255,255,.52)); }
        .contact-page__intro { padding: 108px 24px 38px; background: #fff4ed; }
        .contact-page__intro-inner { display: grid; grid-template-columns: 1.1fr .9fr; align-items: center; gap: 48px; width: min(1170px, 100%); margin: 0 auto; }
        .contact-page__breadcrumb { display: flex; align-items: center; gap: 10px; margin: 0 0 12px; color: #657487; font-size: 13px; }
        .contact-page__breadcrumb a { color: inherit; text-decoration: none; }
        .contact-page__intro h1 { margin: 0; color: #263345; font-size: clamp(34px, 4vw, 52px); line-height: 1.12; }
        .contact-page__intro p { margin: 0; color: #647386; font-size: 16px; line-height: 1.8; }
        .contact-page__intro p strong { color: #e8520c; font-weight: 700; }
        .contact-page__main { padding: 56px 24px 76px; }
        .contact-page__layout { display: grid; grid-template-columns: minmax(0, 1.15fr) minmax(360px, .9fr); gap: 40px; width: min(1170px, 100%); margin: 0 auto; align-items: start; }
        .contact-form { padding: 28px 30px; border: 1px solid #e2e6e8; border-radius: 16px; background: #fff; box-shadow: 0 12px 34px rgba(28,46,58,.05); }
        .contact-form h2 { margin: 0 0 18px; color: #263345; font-size: 23px; }
        .contact-form__fields { display: grid; grid-template-columns: repeat(2, minmax(0,1fr)); gap: 16px; }
        .contact-form__field { display: grid; gap: 7px; color: #536274; font-size: 13px; }
        .contact-form__field--full { grid-column: 1 / -1; }
        .contact-form__field input, .contact-form__field textarea { width: 100%; min-height: 48px; padding: 12px 14px; border: 1px solid #d6dde2; border-radius: 9px; background: #fff; color: #263345; font: inherit; font-size: 14px; outline: none; }
        .contact-form__field textarea { min-height: 116px; resize: vertical; }
        .contact-form__field input:focus, .contact-form__field textarea:focus { border-color: #e8520c; box-shadow: 0 0 0 3px rgba(232,82,12,.1); }
        .contact-form__topics { grid-column: 1 / -1; }
        .contact-form__topics-label { display: block; margin-bottom: 10px; color: #536274; font-size: 13px; }
        .contact-form__topic-list { display: flex; flex-wrap: wrap; gap: 8px; }
        .contact-form__topic { min-height: 40px; padding: 0 15px; border: 1px solid #d6dde2; border-radius: 22px; background: #fff; color: #263345; cursor: pointer; font: inherit; font-size: 13px; }
        .contact-form__topic[aria-pressed="true"] { border-color: #e8520c; background: #e8520c; color: #fff; }
        .contact-form__submit { width: 100%; min-height: 50px; border: 0; border-radius: 10px; background: #e8520c; color: #fff; cursor: pointer; font: inherit; font-size: 15px; font-weight: 700; }
        .contact-form__submit:hover { background: #d94705; }
        .contact-form__note { margin: 10px 0 0; color: #748092; font-size: 12px; line-height: 1.5; }
        .contact-info { display: grid; gap: 12px; }
        .contact-info__hotline { display: block; padding: 26px 28px; border-radius: 16px; background: #e8520c; color: #fff; text-decoration: none; }
        .contact-info__hotline small { display: block; margin-bottom: 10px; color: #ffe1d2; font-size: 13px; }
        .contact-info__hotline strong { display: block; color: #fff; font-size: clamp(30px, 3vw, 38px); line-height: 1.1; }
        .contact-info__pair { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .contact-info__card { min-width: 0; padding: 18px 20px; border: 1px solid #e2e6e8; border-radius: 13px; background: #fff; color: #263345; text-decoration: none; }
        .contact-info__card small { display: block; margin-bottom: 7px; color: #758295; font-size: 13px; }
        .contact-info__card strong { display: block; color: #e8520c; font-size: 14px; line-height: 1.5; overflow-wrap: anywhere; }
        .contact-info__card--wide { display: block; }
        .contact-info__card:hover { border-color: #f0a17b; }
        @media (max-width: 850px) { .contact-page__intro-inner { grid-template-columns: 1fr; gap: 14px; } .contact-page__layout { grid-template-columns: 1fr; gap: 22px; } }
        @media (max-width: 560px) { .contact-page__intro { padding: 98px 18px 28px; } .contact-page__intro h1 { font-size: 34px; } .contact-page__intro p { font-size: 14px; } .contact-page__main { padding: 28px 16px 52px; } .contact-form { padding: 22px 18px; } .contact-form__fields { grid-template-columns: 1fr; gap: 13px; } .contact-form__field--full, .contact-form__topics { grid-column: auto; } .contact-form__topic { min-height: 38px; padding: 0 12px; font-size: 12px; } .contact-info__pair { gap: 8px; } .contact-info__card { padding: 15px 13px; } .contact-info__hotline { padding: 22px; } }
    </style>
</head>
<body class="contact-page">
    <header class="site-header">
        <a class="brand" href="<?php echo esc_url( home_url('/') ); ?>" aria-label="Futa Hà Sơn - Trang chủ">
            <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/Logo-Futa-Ha-Son.png' ); ?>" alt="Futa Hà Sơn" class="brand__logo">
        </a>
        <nav class="main-nav" id="main-nav" aria-label="Điều hướng chính">
            <a href="<?php echo esc_url( home_url('/') ); ?>">Trang chủ</a>
            <a href="<?php echo esc_url( home_url('/dat-ve-xe-truc-tuyen/') ); ?>">Đặt vé</a>
            <a href="<?php echo esc_url( home_url('/van-phong/') ); ?>">Văn phòng</a>
            <a href="<?php echo esc_url( home_url('/hoa-don/') ); ?>">Hóa đơn</a>
            <a href="<?php echo esc_url( home_url('/gioi-thieu/') ); ?>">Giới thiệu</a>
            <a href="<?php echo esc_url( home_url('/lien-he/') ); ?>" aria-current="page">Liên hệ</a>
        </nav>
        <a class="header-cta" href="tel:1900575725">Đặt vé ngay</a>
        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="main-nav" aria-label="Mở menu"><span></span><span></span><span></span></button>
    </header>

    <main>
        <section class="contact-page__intro">
            <div class="contact-page__intro-inner">
                <div>
                    <nav class="contact-page__breadcrumb" aria-label="Đường dẫn"><a href="<?php echo esc_url( home_url('/') ); ?>">Trang chủ</a><span aria-hidden="true">/</span><span aria-current="page">Liên hệ</span></nav>
                    <h1>Liên hệ với chúng tôi</h1>
                </div>
                <p>Để lại thông tin, <strong>Đại Lý Adam Việt</strong> sẽ liên hệ hỗ trợ bạn trong giờ làm việc (06:00 - 22:00).</p>
            </div>
        </section>
        <section class="contact-page__main" aria-label="Gửi yêu cầu và thông tin liên hệ">
            <div class="contact-page__layout">
                <form class="contact-form" id="contact-request-form">
                    <h2>Gửi yêu cầu</h2>
                    <div class="contact-form__fields">
                        <label class="contact-form__field">Họ và tên *<input name="name" type="text" autocomplete="name" required></label>
                        <label class="contact-form__field">Số điện thoại *<input name="phone" type="tel" autocomplete="tel" required></label>
                        <label class="contact-form__field">Email *<input name="email" type="email" autocomplete="email" required></label>
                        <div class="contact-form__topics"><span class="contact-form__topics-label">Bạn cần hỗ trợ về</span><div class="contact-form__topic-list" role="group" aria-label="Chủ đề cần hỗ trợ">
                            <button class="contact-form__topic" type="button" aria-pressed="true">Đặt vé xe</button>
                            <button class="contact-form__topic" type="button" aria-pressed="false">Đổi hoặc hủy vé</button>
                            <button class="contact-form__topic" type="button" aria-pressed="false">Gửi/nhận hàng hóa</button>
                            <button class="contact-form__topic" type="button" aria-pressed="false">Hợp tác đại lý</button>
                            <button class="contact-form__topic" type="button" aria-pressed="false">Khác</button>
                        </div><input type="hidden" name="topic" value="Đặt vé xe"></div>
                        <label class="contact-form__field contact-form__field--full">Nội dung<textarea name="message" placeholder="Nhập nội dung bạn cần hỗ trợ..." required></textarea></label>
                        <div class="contact-form__field--full"><button class="contact-form__submit" type="submit">Gửi yêu cầu</button><p class="contact-form__note">Nút gửi sẽ mở ứng dụng email để bạn gửi yêu cầu đến Adam Việt.</p></div>
                    </div>
                </form>
                <aside class="contact-info" aria-label="Thông tin liên hệ trực tiếp">
                    <a class="contact-info__hotline" href="tel:1900575725"><small>Hotline hỗ trợ đặt vé</small><strong>1900 57 57 25</strong></a>
                    <div class="contact-info__pair">
                        <a class="contact-info__card" href="mailto:adamvietservices@gmail.com"><small>Email</small><strong>adamvietservices@gmail.com</strong></a>
                        <a class="contact-info__card" href="https://zalo.me/436222969140738015" target="_blank" rel="noopener noreferrer"><small>Zalo hỗ trợ</small><strong>Nhắn tin qua Zalo</strong></a>
                    </div>
                    <div class="contact-info__card contact-info__card--wide"><small>Giờ làm việc</small><strong>06:00 - 22:00, tất cả các ngày trong tuần</strong></div>
                    <div class="contact-info__card contact-info__card--wide"><small>Địa chỉ văn phòng</small><strong>Số 130, Ngõ 97 Thái Thịnh, Thịnh Quang, Đống Đa, Hà Nội</strong></div>
                </aside>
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
        const contactMenuButton = document.querySelector('.menu-toggle');
        const contactNav = document.querySelector('#main-nav');
        contactMenuButton?.addEventListener('click', () => {
            const open = contactMenuButton.getAttribute('aria-expanded') !== 'true';
            contactMenuButton.setAttribute('aria-expanded', String(open));
            contactNav?.classList.toggle('is-open', open);
        });
        const contactForm = document.querySelector('#contact-request-form');
        const contactTopicButtons = document.querySelectorAll('.contact-form__topic');
        const contactTopicInput = contactForm?.querySelector('[name="topic"]');
        contactTopicButtons.forEach((button) => button.addEventListener('click', () => {
            contactTopicButtons.forEach((item) => item.setAttribute('aria-pressed', String(item === button)));
            if (contactTopicInput) contactTopicInput.value = button.textContent.trim();
        }));
        contactForm?.addEventListener('submit', (event) => {
            event.preventDefault();
            if (!contactForm.reportValidity()) return;
            const values = new FormData(contactForm);
            const subject = `Yêu cầu liên hệ - ${values.get('topic')}`;
            const body = [
                `Họ và tên: ${values.get('name')}`,
                `Số điện thoại: ${values.get('phone')}`,
                `Email: ${values.get('email')}`,
                `Chủ đề: ${values.get('topic')}`,
                `Nội dung: ${values.get('message')}`
            ].join('\n');
            window.location.href = `mailto:adamvietservices@gmail.com?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`;
        });
    </script>
    <?php wp_footer(); ?>
</body>
</html>
