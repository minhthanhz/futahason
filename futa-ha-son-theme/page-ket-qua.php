<?php /* Template Name: FUTA Ha Son - Ket qua chuyen */ ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#e8520c">
    <title>Vé xe FUTA Hà Sơn</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter+Tight:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <?php wp_head(); ?>
</head>
<body class="ticket-results-page">
    <header class="ticket-results-top">
        <form class="ticket-search-summary" id="results-search-form" action="<?php echo esc_url( home_url('/ve-xe/') ); ?>" method="get" aria-label="Tìm chuyến xe">
            <div class="ticket-search-summary__field" id="results-origin-field"><span class="ticket-search-summary__icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><div><small>ĐIỂM ĐI</small><button class="ticket-search-summary__select" id="results-origin-button" type="button" aria-haspopup="listbox" aria-expanded="false"><span id="result-origin"></span><span class="location-chevron" aria-hidden="true"></span></button><input type="hidden" name="from" id="results-origin-value"></div></div>
            <button class="ticket-search-summary__swap" id="results-swap" type="button" aria-label="Đổi điểm đi và điểm đến">⇄</button>
            <div class="ticket-search-summary__field" id="results-destination-field"><span class="ticket-search-summary__icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M5 21V4m0 1c5-3 10 3 15 0v10c-5 3-10-3-15 0"/></svg></span><div><small>ĐIỂM ĐẾN</small><button class="ticket-search-summary__select" id="results-destination-button" type="button" aria-haspopup="listbox" aria-expanded="false"><span id="result-destination"></span><span class="location-chevron" aria-hidden="true"></span></button><input type="hidden" name="to" id="results-destination-value"></div></div>
            <label class="ticket-search-summary__field ticket-search-summary__field--date"><span class="ticket-search-summary__icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></svg></span><span><small>NGÀY ĐI</small><input type="date" name="ngay" id="result-date" required></span></label>
            <button class="ticket-search-summary__edit" type="submit">Đổi chuyến</button>
        </form>
    </header>
    <nav class="ticket-breadcrumb" aria-label="Điều hướng">
        <div class="ticket-breadcrumb__inner"><a href="/" aria-label="Trang chủ"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-6v-7h-4v7H4a1 1 0 0 1-1-1z"/></svg></a><span>/</span><a href="/#tuyen-duong">Tuyến đường</a><span>/</span><span id="breadcrumb-route"></span></div>
    </nav>
    <main class="ticket-results-main">
        <h1 id="result-title"></h1>
        <div class="ticket-results-date"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></svg><span id="result-list-date"></span></div>
        <section class="ticket-type-grid" aria-label="Các loại xe FUTA Hà Sơn">
            <article class="ticket-type-card" data-vehicle="34">
                <div class="ticket-type-card__heading">
                    <div class="ticket-type-card__identity"><h2>Limousine 34 Giường</h2><span class="ticket-type-card__rating"><b aria-hidden="true">★</b> 4.4 <small>(5 đánh giá)</small></span></div>
                    <div class="ticket-type-card__price"><small>Từ</small><strong id="price-34">330.000đ</strong></div>
                </div>
                <div class="ticket-type-card__actions"><span class="ticket-type-card__schedule" id="schedule-34">Lịch chạy trong ngày</span><button class="ticket-type-card__book" type="button" data-open-booking-rules>Đặt chỗ</button></div>
                <div class="ticket-type-card__tabs" role="tablist" aria-label="Thông tin Limousine 34 Giường"><button type="button" role="tab" data-tab="images" class="is-active" aria-selected="true"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="8.5" cy="9" r="1.5"/><path d="m21 15-5-5L5 20"/></svg>Hình ảnh</button><button type="button" role="tab" data-tab="policy" aria-selected="false"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/><path d="m9 12 2 2 4-4"/></svg>Chính sách</button><button type="button" role="tab" data-tab="seats" aria-selected="false"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M9 3v18M15 3v18M3 9h18M3 15h18"/></svg>Sơ đồ giường</button><button type="button" role="tab" data-tab="reviews" aria-selected="false"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M21 11.5a8.5 8.5 0 0 1-8.5 8.5 9 9 0 0 1-4-.9L3 21l1.9-5.5a9 9 0 0 1-.9-4A8.5 8.5 0 0 1 12.5 3h.5a8.5 8.5 0 0 1 8 8v.5Z"/><path d="M8 10h8M8 14h5"/></svg>Đánh giá</button></div>
                <div class="ticket-type-card__gallery">
                    <div class="ticket-type-card__image-track">
                        <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/Noi-That-34-Phong.JPG' ); ?>" alt="Giường nằm Limousine 34 chỗ" draggable="false">
                        <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/Futa-Ha-Son-34.JPG' ); ?>" alt="Xe Limousine FUTA Hà Sơn" draggable="false">
                        <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/Futa-Ha-Son-3.jpg' ); ?>" alt="Xe FUTA Hà Sơn trên đường" draggable="false">
                        <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/Noi-That-24-Phong.jpg' ); ?>" alt="Không gian cabin FUTA Hà Sơn" draggable="false">
                    </div>
                    <div class="ticket-type-card__dots" aria-label="Điều hướng ảnh"><button type="button" class="is-active" aria-label="Ảnh đầu"></button><button type="button" aria-label="Ảnh tiếp theo"></button></div>
                </div>
                <div class="ticket-type-card__description" hidden></div>
            </article>
            <article class="ticket-type-card" data-vehicle="24">
                <div class="ticket-type-card__heading">
                    <div class="ticket-type-card__identity"><h2>Limousine 24 Cabin</h2><span class="ticket-type-card__rating"><b aria-hidden="true">★</b> 4.4 <small>(5 đánh giá)</small></span></div>
                    <div class="ticket-type-card__price"><small>Từ</small><strong>330.000đ</strong></div>
                </div>
                <div class="ticket-type-card__actions"><span class="ticket-type-card__schedule" id="schedule-24">Lịch chạy trong ngày</span><button class="ticket-type-card__book" type="button" data-open-booking-rules>Đặt chỗ</button></div>
                <div class="ticket-type-card__tabs" role="tablist" aria-label="Thông tin Limousine 24 Cabin"><button type="button" role="tab" data-tab="images" class="is-active" aria-selected="true"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="8.5" cy="9" r="1.5"/><path d="m21 15-5-5L5 20"/></svg>Hình ảnh</button><button type="button" role="tab" data-tab="policy" aria-selected="false"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/><path d="m9 12 2 2 4-4"/></svg>Chính sách</button><button type="button" role="tab" data-tab="seats" aria-selected="false"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M9 3v18M15 3v18M3 9h18M3 15h18"/></svg>Sơ đồ giường</button><button type="button" role="tab" data-tab="reviews" aria-selected="false"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M21 11.5a8.5 8.5 0 0 1-8.5 8.5 9 9 0 0 1-4-.9L3 21l1.9-5.5a9 9 0 0 1-.9-4A8.5 8.5 0 0 1 12.5 3h.5a8.5 8.5 0 0 1 8 8v.5Z"/><path d="M8 10h8M8 14h5"/></svg>Đánh giá</button></div>
                <div class="ticket-type-card__gallery">
                    <div class="ticket-type-card__image-track">
                        <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/Noi-That-24-Phong.jpg' ); ?>" alt="Nội thất Limousine 24 Cabin" draggable="false">
                        <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/Futa-Ha-Son-3.jpg' ); ?>" alt="Xe FUTA Hà Sơn trên đường" draggable="false">
                        <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/Noi-That-34-Phong.JPG' ); ?>" alt="Không gian giường nằm FUTA Hà Sơn" draggable="false">
                        <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/Futa-Ha-Son-34.JPG' ); ?>" alt="Xe FUTA Hà Sơn" draggable="false">
                    </div>
                    <div class="ticket-type-card__dots" aria-label="Điều hướng ảnh"><button type="button" class="is-active" aria-label="Ảnh đầu"></button><button type="button" aria-label="Ảnh tiếp theo"></button></div>
                </div>
                <div class="ticket-type-card__description" hidden></div>
            </article>
        </section>
        <section class="ticket-route-info" aria-labelledby="route-info-title">
            <h2 id="route-info-title">Thông tin tuyến đường</h2>
            <div class="ticket-route-stats">
                <div><span>Quãng đường</span><strong id="route-distance">Liên hệ</strong></div>
                <div><span>Thời gian di chuyển</span><strong id="route-duration">Liên hệ</strong></div>
                <div><span>Giờ đi sớm nhất</span><strong id="route-first">Liên hệ</strong></div>
                <div><span>Giờ đi muộn nhất</span><strong id="route-last">Liên hệ</strong></div>
            </div>
            <h3 id="route-info-route-title"></h3>
            <p id="route-overview"></p>
            <h3 id="route-schedule-title"></h3>
            <p id="route-schedule-summary"></p>
            <p id="route-schedule-detail"></p>
            <table class="ticket-route-table"><tbody>
                <tr><th>Nhà xe</th><td>FUTA Hà Sơn</td></tr>
                <tr><th>Tuyến đường</th><td id="route-table-route"></td></tr>
                <tr><th>Giá vé</th><td id="route-fare-range">Liên hệ</td></tr>
                <tr><th>Số chuyến</th><td id="route-total-trips">Liên hệ</td></tr>
            </tbody></table>
            <div class="ticket-route-extra" id="route-fare-details" hidden>
                <h3 id="route-fare-title"></h3>
                <p id="route-fare-description"></p>
                <aside class="ticket-route-note" id="route-fare-note"></aside>
            </div>
            <div class="ticket-route-extra" id="route-vehicle-details" hidden>
                <h3 id="route-vehicles-title"></h3>
                <p id="route-vehicles-intro"></p>
                <div class="ticket-route-vehicles" id="route-vehicles-list"></div>
            </div>
            <div class="ticket-route-extra" id="route-pickup-details" hidden>
                <h3>Các Điểm Đón Khách</h3>
                <p id="route-pickup-intro"></p>
                <div class="ticket-route-pickups">
                    <div><span class="ticket-route-pickups__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span><strong>Bến Xe Mỹ Đình</strong><small>Số 20 Phạm Hùng, Nam Từ Liêm, Hà Nội</small></span></div>
                    <div><span class="ticket-route-pickups__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span><strong>Bến Xe Gia Lâm</strong><small>Số 9 Ngô Gia Khám, Ngọc Lâm, Long Biên, Hà Nội</small></span></div>
                    <div><span class="ticket-route-pickups__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span><strong>Bến Xe Nước Ngầm</strong><small>1 Ngọc Hồi, Hoàng Liệt, Hoàng Mai, Hà Nội</small></span></div>
                    <div><span class="ticket-route-pickups__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span><strong>Bến Xe Yên Nghĩa</strong><small>QL6, Hà Đông, Hà Nội</small></span></div>
                    <div><span class="ticket-route-pickups__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span><strong>Bến Xe Sơn Tây</strong><small>550 Phố Chùa Thông, Quang Trung, Thị Xã Sơn Tây, Hà Nội</small></span></div>
                    <div><span class="ticket-route-pickups__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span><strong>Bến Xe Giáp Bát</strong><small>Giải Phóng, Hoàng Mai, Hà Nội</small></span></div>
                    <div><span class="ticket-route-pickups__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span><strong>Văn Phòng Nguyễn Hoàng</strong><small>270 Nguyễn Hoàng, Từ Liêm, Hà Nội</small></span></div>
                    <div><span class="ticket-route-pickups__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span><strong>Văn Phòng Giải Phóng</strong><small>677 Giải Phóng, Tương Mai, Hà Nội</small></span></div>
                    <div><span class="ticket-route-pickups__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span><strong>Văn Phòng Trần Nhật Duật</strong><small>78 Trần Nhật Duật, Phố Cổ, Hoàn Kiếm, Hà Nội</small></span></div>
                    <div><span class="ticket-route-pickups__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span><strong>Văn Phòng Sơn Tây</strong><small>51 Tùng Thiện, Trung Sơn, Hà Nội</small></span></div>
                    <div><span class="ticket-route-pickups__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span><strong>Buýt Bầu, Kim Chung</strong><small>Thôn Bầu, Thiên Lộc, Hà Nội</small></span></div>
                    <div><span class="ticket-route-pickups__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span><strong>Văn Phòng Kim Anh Nội Bài</strong><small>30 QL2A, Thạch Lỗi, Nội Bài, Hà Nội</small></span></div>
                    <div><span class="ticket-route-pickups__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span><strong>Sân Bay Nội Bài, Cột 14, Ga Quốc Tế</strong><small>Sóc Sơn, Hà Nội</small></span></div>
                    <div><span class="ticket-route-pickups__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span><strong>Sân Bay Nội Bài, Sảnh E1, Ga Nội Địa</strong><small>Sóc Sơn, Hà Nội</small></span></div>
                    <div><span class="ticket-route-pickups__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span><strong>Thiên Đường Bảo Sơn</strong><small>Km5+200 Lê Trọng Tấn, An Khánh, Hà Nội</small></span></div>
                    <div><span class="ticket-route-pickups__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span><strong>Nút Giao Vạn Điểm, Thường Tín</strong><small>Phú Xuyên, Hà Nội</small></span></div>
                    <div><span class="ticket-route-pickups__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span><strong>Trạm Thu Phí Pháp Vân</strong><small>Cao Tốc Pháp Vân - Cầu Giẽ, Thanh Trì, Hà Nội</small></span></div>
                    <div><span class="ticket-route-pickups__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span><strong>Bệnh viện Bạch Mai</strong><small>78 Giải Phóng, Đống Đa, Hà Nội</small></span></div>
                    <div><span class="ticket-route-pickups__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span><strong>Đại Học Y Hà Nội</strong><small>1 Tôn Thất Tùng, Kim Liên, Hà Nội</small></span></div>
                    <div><span class="ticket-route-pickups__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span><strong>Đại Học KH Tự Nhiên - ĐHQGHN</strong><small>334 Nguyễn Trãi, Thanh Xuân, Hà Nội</small></span></div>
                    <div><span class="ticket-route-pickups__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span><strong>Trung Tâm Hội Nghị Quốc Gia</strong><small>57 Phạm Hùng, Từ Liêm, Hà Nội</small></span></div>
                    <div><span class="ticket-route-pickups__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span><strong>Tòa Nhà Sông Đà</strong><small>18 Phạm Hùng, Từ Liêm, Hà Nội</small></span></div>
                    <div><span class="ticket-route-pickups__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span><strong>Ford Thanh Xuân</strong><small>88 Nguyễn Xiển, Thanh Liệt, Hà Nội</small></span></div>
                    <div><span class="ticket-route-pickups__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span><strong>Đại Học Ngoại Ngữ - ĐHQG</strong><small>Phạm Văn Đồng, Cầu Giấy, Hà Nội</small></span></div>
                    <div><span class="ticket-route-pickups__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span><strong>VinCom Plaza Bắc Từ Liêm</strong><small>234 Phạm Văn Đồng, Phú Diễn, Hà Nội</small></span></div>
                    <div><span class="ticket-route-pickups__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span><strong>Công Viên Hòa Bình</strong><small>Xuân Đỉnh, Hà Nội</small></span></div>
                    <div><span class="ticket-route-pickups__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span><strong>Đại Học Kinh Tế Quốc Dân (TDN)</strong><small>207 Giải Phóng, Bạch Mai, Hà Nội</small></span></div>
                    <div><span class="ticket-route-pickups__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span><strong>Đại Học Xây Dựng</strong><small>55 Giải Phóng, Bạch Mai, Hà Nội</small></span></div>
                    <div><span class="ticket-route-pickups__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span><strong>Đại Học Bách Khoa</strong><small>1 Đại Cồ Việt, Bạch Mai, Hà Nội</small></span></div>
                    <div><span class="ticket-route-pickups__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span><strong>Công Viên Thống Nhất</strong><small>354A Lê Duẩn, Quốc Tử Giám, Hà Nội</small></span></div>
                    <div><span class="ticket-route-pickups__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span><strong>Ga Hà Nội</strong><small>120 Lê Duẩn, Đống Đa, Hà Nội</small></span></div>
                    <div><span class="ticket-route-pickups__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span><strong>Bệnh Viện Việt Đức</strong><small>40 Phố Tràng Thi, Hoàn Kiếm, Hà Nội</small></span></div>
                    <div><span class="ticket-route-pickups__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span><strong>Bệnh Viện 108</strong><small>1B Trần Hưng Đạo, Hai Bà Trưng, Hà Nội</small></span></div>
                    <div><span class="ticket-route-pickups__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span><strong>Bệnh Viện K, Tân Triều</strong><small>30 Cầu Bươu, Thanh Liệt, Hà Nội</small></span></div>
                    <div><span class="ticket-route-pickups__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span><strong>Mê Linh Plaza</strong><small>Km8 Võ Văn Kiệt, Quang Minh, Hà Nội</small></span></div>
                    <div><span class="ticket-route-pickups__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span><strong>Khách Sạn Hà Nội Sky</strong><small>169 Trường Chinh, Thanh Xuân, Hà Nội</small></span></div>
                    <div><span class="ticket-route-pickups__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span><strong>Trạm Y Tế Phường Thượng Đình</strong><small>29 Nguyễn Trãi, Thanh Xuân, Hà Nội</small></span></div>
                    <div><span class="ticket-route-pickups__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span><strong>Công Ty Thuốc Lá Thăng Long</strong><small>235 Nguyễn Trãi, Thanh Xuân, Hà Nội</small></span></div>
                    <div><span class="ticket-route-pickups__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span><strong>HH2A Linh Đàm</strong><small>KĐT Linh Đàm, Hoàng Mai, Hà Nội</small></span></div>
                    <div><span class="ticket-route-pickups__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span><strong>Trường Đại Học Mỏ</strong><small>18 Phố Viên, Đông Ngạc, Hà Nội</small></span></div>
                    <div><span class="ticket-route-pickups__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span><strong>Vinhome Skylake S2</strong><small>Phạm Hùng, Nam Từ Liêm, Hà Nội</small></span></div>
                    <div><span class="ticket-route-pickups__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span><strong>Vincom Royal City</strong><small>72A Nguyễn Trãi, Thanh Xuân, Hà Nội</small></span></div>
                    <div><span class="ticket-route-pickups__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span><strong>Công Ty Vimeco</strong><small>Lô E9 Phạm Hùng, Cầu Giấy, Hà Nội</small></span></div>
                    <div><span class="ticket-route-pickups__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span><strong>Trạm Nghỉ Con Dê Vàng</strong><small>Nút Giao Mai Sơn, Ninh Bình</small></span></div>
                </div>
            </div>
            <div class="ticket-route-extra" id="route-dropoff-details" hidden>
                <h3>Các Điểm Trả Khách</h3>
                <p id="route-dropoff-intro"></p>
                <div class="ticket-route-drops">
                    <div><span class="ticket-route-drops__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 21V4m0 1c5-3 10 3 15 0v10c-5 3-10-3-15 0"/></svg></span><span><strong>Trung chuyển tận nơi</strong></span></div>
                    <div><span class="ticket-route-drops__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 21V4m0 1c5-3 10 3 15 0v10c-5 3-10-3-15 0"/></svg></span><span><strong>Bến Xe Bắc Vinh</strong><small>Vinh Hưng, Nghệ An</small></span></div>
                    <div><span class="ticket-route-drops__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 21V4m0 1c5-3 10 3 15 0v10c-5 3-10-3-15 0"/></svg></span><span><strong>Bến Xe Phía Đông</strong><small>QL46, Vinh Phú, Nghệ An</small></span></div>
                    <div><span class="ticket-route-drops__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 21V4m0 1c5-3 10 3 15 0v10c-5 3-10-3-15 0"/></svg></span><span><strong>Nút Giao Quỳnh Vinh</strong><small>Hoàng Mai, Nghệ An</small></span></div>
                    <div><span class="ticket-route-drops__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 21V4m0 1c5-3 10 3 15 0v10c-5 3-10-3-15 0"/></svg></span><span><strong>Văn phòng Nút Giao Diễn Cát - Diễn Châu</strong><small>QL7A Minh Châu, Nghệ An</small></span></div>
                    <div><span class="ticket-route-drops__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 21V4m0 1c5-3 10 3 15 0v10c-5 3-10-3-15 0"/></svg></span><span><strong>Nút Giao Nghi Đồng</strong><small>CT01, Thần Lĩnh, Nghệ An</small></span></div>
                    <div><span class="ticket-route-drops__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 21V4m0 1c5-3 10 3 15 0v10c-5 3-10-3-15 0"/></svg></span><span><strong>Đại Học Vinh</strong><small>182 Lê Duẩn, Trường Vinh, Nghệ An</small></span></div>
                    <div><span class="ticket-route-drops__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 21V4m0 1c5-3 10 3 15 0v10c-5 3-10-3-15 0"/></svg></span><span><strong>Văn Phòng Lê Lợi</strong><small>77 Lê Lợi, Thành Vinh, Nghệ An</small></span></div>
                    <div><span class="ticket-route-drops__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 21V4m0 1c5-3 10 3 15 0v10c-5 3-10-3-15 0"/></svg></span><span><strong>Chợ Vinh</strong><small>Phố Cao Thắng, Trường Vinh, Nghệ An</small></span></div>
                    <div><span class="ticket-route-drops__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 21V4m0 1c5-3 10 3 15 0v10c-5 3-10-3-15 0"/></svg></span><span><strong>Ga Vinh</strong><small>1 Lê Ninh, Vinh, Nghệ An</small></span></div>
                    <div><span class="ticket-route-drops__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 21V4m0 1c5-3 10 3 15 0v10c-5 3-10-3-15 0"/></svg></span><span><strong>KCN VSIP</strong><small>Hưng Tây, Hưng Nguyên, Nghệ An</small></span></div>
                    <div><span class="ticket-route-drops__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 21V4m0 1c5-3 10 3 15 0v10c-5 3-10-3-15 0"/></svg></span><span><strong>Nút Giao Hưng Tây</strong><small>Hưng Nguyên, Nghệ An</small></span></div>
                    <div><span class="ticket-route-drops__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 21V4m0 1c5-3 10 3 15 0v10c-5 3-10-3-15 0"/></svg></span><span><strong>Thị Xã Cửa Lò</strong><small>Nghệ An</small></span></div>
                    <div><span class="ticket-route-drops__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 21V4m0 1c5-3 10 3 15 0v10c-5 3-10-3-15 0"/></svg></span><span><strong>Diễn Châu</strong><small>Nghệ An</small></span></div>
                    <div><span class="ticket-route-drops__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 21V4m0 1c5-3 10 3 15 0v10c-5 3-10-3-15 0"/></svg></span><span><strong>Nút Giao Quỳnh Mỹ, Quỳnh Lưu</strong><small>QL48B, Quỳnh Sơn, Nghệ An</small></span></div>
                    <div><span class="ticket-route-drops__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 21V4m0 1c5-3 10 3 15 0v10c-5 3-10-3-15 0"/></svg></span><span><strong>Cây Xăng Hưng Tây</strong><small>Hưng Nguyên, Nghệ An</small></span></div>
                </div>
            </div>
            <div class="ticket-route-extra ticket-route-rules" id="route-rules-details" hidden>
                <h3>Quy Định Dành Cho Hành Khách</h3>
                <h4>1. Thời gian đón trả</h4>
                <p>Tất cả thời gian trên hệ thống chỉ là <strong><em>"dự kiến"</em></strong>, còn tùy thuộc vào tình hình giao thông và các vấn đề phát sinh ngoài ý muốn, đặc biệt là các ngày cao điểm như <strong><em>cuối tuần, lễ, tết...</em></strong>v.v<br>Tài xế sẽ luôn gọi trước cho quý khách để hẹn giờ trước khi đến đón.</p>
                <h4>2. Chính sách hủy vé</h4>
                <p><strong>A. Đối với ngày thường</strong><br>- Trước 2 tiếng so với giờ khởi hành: phí hủy 0%<br>- Từ 1-2 tiếng so với giờ khởi hành: phí hủy 30%<br>- Trong vòng 1 tiếng so với giờ khởi hành: không hoàn lại tiền</p>
                <p><strong>B. Đối với ngày Lễ, Tết</strong><br>- Trước 8 tiếng so với giờ khởi hành: phí hủy 0%<br>- Trong vòng 8 tiếng so với giờ khởi hành: không hoàn lại tiền</p>
                <h4>3. Chính sách trẻ em</h4>
                <p><strong>A. Đối với dòng xe 34 giường</strong><br>- Dưới 1m05: Miễn Phí (nằm chung giường với người lớn)<br>- Từ 1m06 - 1m32: Nằm giường riêng và giá vé ưu đãi (tối thiểu không thấp hơn giá mở cửa)<br>- Trên 1m32: Nằm giường riêng và tính vé như người lớn</p>
                <p><strong>B. Đối với dòng xe 24 Cabin</strong><br>- Dưới 1m05: Miễn Phí (nằm chung giường với người lớn)<br>- Từ 1m06 trở lên: Nằm giường riêng và tính vé như người lớn</p>
                <p><strong>C. Đối với riêng tuyến Đà Nẵng</strong><br>- Trẻ em bất kể độ tuổi (kể cả trẻ sơ sinh) tính vé như 01 hành khách</p>
                <h4>4. Vấn đề hành lý</h4>
                <p><strong>- Trọng lượng tối đa 20kg/hành khách<br>- Kích thước tối đa 30 x 40 x 60cm</strong></p>
                <blockquote>Quý khách vui lòng đọc kỹ quy định trước khi đặt vé để hành trình thuận lợi và thoải mái hơn.</blockquote>
            </div>
            <div class="ticket-route-extra ticket-route-booking-guide" id="route-booking-guide" hidden>
                <h3 id="route-booking-guide-title"></h3>
                <p>Hành khách có thể đặt vé trực tuyến ngay trên Futa Hà Sơn theo các bước sau:</p>
                <div class="ticket-route-booking-guide__steps">
                    <article><span>1</span><h4>Chọn chuyến</h4><p>Chọn ngày đi và loại xe phù hợp với lịch trình của hành khách.</p></article>
                    <article><span>2</span><h4>Chọn giờ xuất bến và nhập thông tin</h4><p>Chọn giờ đi và nhập thông tin hành khách theo yêu cầu.</p></article>
                    <article><span>3</span><h4>Thanh toán và nhận vé</h4><p>Kiểm tra thông tin, hoàn tất thanh toán và nhận thông tin vé sau khi đặt thành công.</p></article>
                </div>
            </div>
            <div class="ticket-route-extra ticket-route-faq" id="route-faq-details" hidden>
                <h3>Câu Hỏi Thường Gặp</h3>
                <div class="ticket-route-faq__list">
                    <article class="ticket-route-faq__item"><h4><button class="faq-item__toggle" type="button" aria-expanded="false" aria-controls="route-faq-answer-1"><span>Làm thế nào để đặt vé xe?</span><span class="faq-item__icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="m7 10 5 5 5-5"/></svg></span></button></h4><div id="route-faq-answer-1" hidden><p>Chọn điểm đi, điểm đến và ngày khởi hành trong phần đặt vé. Nếu cần hỗ trợ, gọi tổng đài 1900 57 57 25.</p></div></article>
                    <article class="ticket-route-faq__item"><h4><button class="faq-item__toggle" type="button" aria-expanded="false" aria-controls="route-faq-answer-2"><span>Tôi có thể đổi hoặc hủy vé như thế nào?</span><span class="faq-item__icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="m7 10 5 5 5-5"/></svg></span></button></h4><div id="route-faq-answer-2" hidden><p>Điều kiện đổi hoặc hủy tùy theo vé và chuyến đi. Vui lòng gọi 1900 57 57 25 để được kiểm tra thông tin vé.</p></div></article>
                    <article class="ticket-route-faq__item"><h4><button class="faq-item__toggle" type="button" aria-expanded="false" aria-controls="route-faq-answer-3"><span>Tôi được mang theo hành lý như thế nào?</span><span class="faq-item__icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="m7 10 5 5 5-5"/></svg></span></button></h4><div id="route-faq-answer-3" hidden><p>Quy định hành lý có thể khác nhau theo chuyến và loại xe. Liên hệ tổng đài 1900 57 57 25 để xác nhận trước khi khởi hành.</p></div></article>
                    <article class="ticket-route-faq__item"><h4><button class="faq-item__toggle" type="button" aria-expanded="false" aria-controls="route-faq-answer-4"><span>Nhà xe có nhận gửi hàng hóa không?</span><span class="faq-item__icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="m7 10 5 5 5-5"/></svg></span></button></h4><div id="route-faq-answer-4" hidden><p>Có. Gọi 1900 6776 để hỏi thông tin gửi và nhận hàng hóa.</p></div></article>
                    <article class="ticket-route-faq__item"><h4><button class="faq-item__toggle" type="button" aria-expanded="false" aria-controls="route-faq-answer-5"><span>Tôi cần hỗ trợ về chuyến đi thì liên hệ ở đâu?</span><span class="faq-item__icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="m7 10 5 5 5-5"/></svg></span></button></h4><div id="route-faq-answer-5" hidden><p>Gọi tổng đài đặt vé 1900 57 57 25 để được hỗ trợ về vé và hành trình.</p></div></article>
                </div>
            </div>
        </section>
    </main>
    <div class="booking-rules-modal" id="booking-rules-modal" hidden>
        <div class="booking-rules-modal__backdrop" data-close-booking-rules></div>
        <section class="booking-rules-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="booking-rules-title" tabindex="-1">
            <header class="booking-rules-modal__header"><h2 id="booking-rules-title">Quy định khi đặt vé</h2><button type="button" class="booking-rules-modal__close" aria-label="Đóng" data-close-booking-rules><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg></button></header>
            <div class="booking-rules-modal__body">
                <div class="booking-rules-modal__content">
                    <div class="booking-rules-modal__intro"><span class="booking-rules-modal__badge"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4V2h6v2m-7 7 2 2 5-5m-5 9h5"/></svg></span><h3>Quy định &amp; lưu ý quan trọng</h3><div class="booking-rules-modal__divider"><i></i></div></div>
                    <section class="booking-rules-modal__rule"><h4><span>1</span>Thời gian đón trả</h4><p><i aria-hidden="true">✓</i><span>Tất cả thời gian trên hệ thống chỉ là <strong><em>"dự kiến"</em></strong>, còn tùy thuộc vào tình hình giao thông và các vấn đề phát sinh ngoài ý muốn, đặc biệt là các ngày cao điểm như <strong><em>cuối tuần, lễ, tết...</em></strong>v.v</span></p><p><i aria-hidden="true">✓</i><span>Tài xế sẽ luôn gọi trước cho quý khách để hẹn giờ trước khi đến đón.</span></p></section>
                    <section class="booking-rules-modal__rule"><h4><span>2</span>Chính sách hủy vé</h4><div class="booking-rules-modal__rule-copy"><p><strong>A. Đối với ngày thường</strong><br>- Trước 2 tiếng so với giờ khởi hành: phí hủy 0%<br>- Từ 1-2 tiếng so với giờ khởi hành: phí hủy 30%<br>- Trong vòng 1 tiếng so với giờ khởi hành: không hoàn lại tiền</p><p><strong>B. Đối với ngày Lễ, Tết</strong><br>- Trước 8 tiếng so với giờ khởi hành: phí hủy 0%<br>- Trong vòng 8 tiếng so với giờ khởi hành: không hoàn lại tiền</p></div></section>
                    <section class="booking-rules-modal__rule"><h4><span>3</span>Chính sách trẻ em</h4><div class="booking-rules-modal__rule-copy"><p><strong>A. Đối với dòng xe 34 giường</strong><br>- Dưới 1m05: Miễn Phí (nằm chung giường với người lớn)<br>- Từ 1m06 - 1m32: Nằm giường riêng và giá vé ưu đãi (tối thiểu không thấp hơn giá mở cửa)<br>- Trên 1m32: Nằm giường riêng và tính vé như người lớn</p><p><strong>B. Đối với dòng xe 24 Cabin</strong><br>- Dưới 1m05: Miễn Phí (nằm chung giường với người lớn)<br>- Từ 1m06 trở lên: Nằm giường riêng và tính vé như người lớn</p><p><strong>C. Đối với riêng tuyến Đà Nẵng</strong><br>- Trẻ em bất kể độ tuổi (kể cả trẻ sơ sinh) tính vé như 01 hành khách</p></div></section>
                    <section class="booking-rules-modal__rule"><h4><span>4</span>Vấn đề hành lý</h4><div class="booking-rules-modal__rule-copy"><p><strong>- Trọng lượng tối đa 20kg/hành khách<br>- Kích thước tối đa 30 x 40 x 60cm</strong></p></div></section>
                    <blockquote class="booking-rules-modal__note">Quý khách vui lòng đọc kỹ quy định trước khi đặt vé để hành trình thuận lợi và thoải mái hơn.</blockquote>
                </div>
            </div>
            <div class="booking-rules-modal__footer"><button type="button" data-continue-booking><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="m7 12 3 3 7-7"/></svg>Tôi đã đọc và tiếp tục đặt vé</button></div>
        </section>
    </div>
    <div class="booking-date-modal" id="booking-date-modal" hidden>
        <div class="booking-date-modal__backdrop" data-close-booking-date></div>
        <section class="booking-date-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="booking-date-title" tabindex="-1">
            <header class="booking-date-modal__header">
                <div class="booking-date-modal__steps" aria-label="Bước 1 trên 4"><span class="is-active">1</span><i></i><span>2</span><i></i><span>3</span><i></i><span>4</span></div>
                <h2 id="booking-date-title">Chọn ngày đi</h2>
                <button type="button" class="booking-rules-modal__close" aria-label="Đóng" data-close-booking-date><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg></button>
            </header>
            <div class="booking-date-modal__body">
                <div class="booking-date-calendar">
                    <div class="booking-date-calendar__header"><button id="booking-calendar-prev" type="button" aria-label="Tháng trước">‹</button><strong id="booking-calendar-month"></strong><button id="booking-calendar-next" type="button" aria-label="Tháng sau">›</button></div>
                    <div class="booking-date-calendar__weekdays"><span>T2</span><span>T3</span><span>T4</span><span>T5</span><span>T6</span><span>T7</span><span>CN</span></div>
                    <div class="booking-date-calendar__days" id="booking-calendar-days" role="grid"></div>
                </div>
            </div>
            <footer class="booking-date-modal__footer"><button type="button" class="booking-date-modal__cancel" data-close-booking-date>Hủy</button><button type="button" class="booking-date-modal__continue" data-confirm-booking-date>Tiếp tục</button></footer>
        </section>
    </div>
    <div class="booking-date-modal booking-confirmation-modal" id="booking-confirmation-modal" hidden>
        <div class="booking-date-modal__backdrop" data-close-booking-confirmation></div>
        <section class="booking-date-modal__dialog booking-confirmation-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="booking-confirmation-title" tabindex="-1">
            <header class="booking-date-modal__header booking-confirmation-modal__header">
                <div class="booking-date-modal__steps" aria-label="Bước 2 trên 4"><span class="is-complete">1</span><i class="is-complete"></i><span class="is-active">2</span><i></i><span>3</span><i></i><span>4</span></div>
                <h2 id="booking-confirmation-title">Xác nhận chuyến đi</h2>
                <button type="button" class="booking-rules-modal__close" aria-label="Đóng" data-close-booking-confirmation><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 6 12 12M18 18 6 6"/></svg></button>
            </header>
            <div class="booking-confirmation-modal__body">
                <div class="booking-confirmation-modal__details">
                    <div><span>Hãng Xe</span><strong>FUTA Hà Sơn</strong></div>
                    <div><span>Tuyến Đường</span><strong id="booking-confirmation-route"></strong></div>
                    <div><span>Loại Xe</span><strong id="booking-confirmation-vehicle"></strong></div>
                    <div><span>Ngày đi</span><strong><time id="booking-confirmation-date"></time><button type="button" data-change-booking-date>Thay đổi</button></strong></div>
                </div>
            </div>
            <footer class="booking-date-modal__footer booking-confirmation-modal__footer"><button type="button" class="booking-date-modal__cancel" data-back-to-booking-date>Quay lại</button><button type="button" class="booking-date-modal__continue" data-confirm-booking-trip>Tiếp tục</button></footer>
        </section>
    </div>
    <div class="booking-date-modal booking-departure-modal" id="booking-departure-modal" hidden>
        <div class="booking-date-modal__backdrop" data-close-booking-departure></div>
        <section class="booking-date-modal__dialog booking-departure-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="booking-departure-title" tabindex="-1">
            <header class="booking-date-modal__header booking-departure-modal__header">
                <div class="booking-date-modal__steps" aria-label="Bước 3 trên 4"><span class="is-complete">1</span><i class="is-complete"></i><span class="is-complete">2</span><i class="is-complete"></i><span class="is-active">3</span><i></i><span>4</span></div>
                <h2 id="booking-departure-title">Chọn giờ xuất bến</h2>
                <button type="button" class="booking-rules-modal__close" aria-label="Đóng" data-close-booking-departure><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 6 12 12M18 18 6 6"/></svg></button>
            </header>
            <div class="booking-departure-modal__body"><div class="booking-departure-list" id="booking-departure-list" role="listbox" aria-label="Chọn giờ xuất bến"></div></div>
            <footer class="booking-departure-modal__footer">
                <div class="booking-departure-modal__summary"><span>Ngày đi: <strong id="booking-departure-date"></strong><button type="button" data-edit-booking-date><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m14 5 5 5M4 20l4-.8L19 8a2.1 2.1 0 0 0-3-3L5 16z"/></svg>Sửa</button></span><strong>Giờ xuất bến: <b id="booking-selected-time"></b></strong></div>
                <div class="booking-departure-modal__actions"><button type="button" class="booking-date-modal__cancel" data-back-to-confirmation>Quay lại</button><button type="button" class="booking-date-modal__continue" data-confirm-departure>Tiếp tục</button></div>
            </footer>
        </section>
    </div>
    <div class="booking-passenger-modal" id="booking-passenger-modal" hidden>
        <div class="booking-passenger-modal__backdrop" data-close-passenger-form></div>
        <section class="booking-passenger-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="booking-passenger-title" tabindex="-1">
            <header class="booking-date-modal__header booking-passenger-modal__header">
                <div class="booking-date-modal__steps" aria-label="B&#x01b0;&#x1edb;c 4 tr&#x00ea;n 4"><span class="is-complete">1</span><i class="is-complete"></i><span class="is-complete">2</span><i class="is-complete"></i><span class="is-complete">3</span><i class="is-complete"></i><span class="is-active">4</span></div>
                <h2 id="booking-passenger-title">Nh&#x1ead;p th&#x00f4;ng tin</h2>
                <button type="button" class="booking-rules-modal__close" aria-label="&#x0110;&#x00f3;ng" data-close-passenger-form><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg></button>
            </header>
            <form class="booking-passenger-modal__body" id="booking-passenger-form">
                <div class="booking-passenger-modal__notice"><strong>! &nbsp; L&#x01b0;u &#x00fd; quan tr&#x1ecd;ng</strong><a href="#booking-rules-modal" data-passenger-rules>Xem chi ti&#x1ebf;t</a></div>
                <div class="booking-passenger-modal__ticket"><div><strong id="booking-passenger-vehicle">Gi&#x01b0;&#x1edd;ng &#x0110;&#x01a1;n</strong><b id="booking-passenger-unit-price">330.000 &#x0111;</b></div><div class="booking-passenger-modal__quantity"><button type="button" aria-label="Gi&#x1ea3;m s&#x1ed1; v&#x00e9;" data-ticket-minus>&#x2212;</button><output id="booking-passenger-count">0</output><button type="button" aria-label="T&#x0103;ng s&#x1ed1; v&#x00e9;" data-ticket-plus>+</button></div></div>
                <div class="booking-passenger-modal__total"><strong>T&#x1ed5;ng thanh to&#x00e1;n</strong><b id="booking-passenger-total">0 &#x0111;</b></div>
                <div class="booking-passenger-modal__fields">
                    <div class="booking-passenger-modal__point-field"><span class="sr-only" id="booking-passenger-pickup-label">Ch&#x1ecd;n &#x0111;i&#x1ec3;m &#x0111;&#x00f3;n</span><select class="booking-passenger-modal__native-select" id="booking-passenger-pickup" aria-labelledby="booking-passenger-pickup-label" required><option value="">Ch&#x1ecd;n &#x0111;i&#x1ec3;m &#x0111;&#x00f3;n *</option></select><button type="button" class="booking-passenger-modal__point-trigger" aria-haspopup="listbox" aria-expanded="false" aria-label="Ch&#x1ecd;n &#x0111;i&#x1ec3;m &#x0111;&#x00f3;n"><span>Ch&#x1ecd;n &#x0111;i&#x1ec3;m &#x0111;&#x00f3;n *</span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></button><div class="booking-passenger-modal__point-menu" role="listbox" aria-labelledby="booking-passenger-pickup-label" hidden></div></div>
                    <div class="booking-passenger-modal__point-field"><span class="sr-only" id="booking-passenger-dropoff-label">Ch&#x1ecd;n &#x0111;i&#x1ec3;m tr&#x1ea3;</span><select class="booking-passenger-modal__native-select" id="booking-passenger-dropoff" aria-labelledby="booking-passenger-dropoff-label" required><option value="">Ch&#x1ecd;n &#x0111;i&#x1ec3;m tr&#x1ea3; *</option></select><button type="button" class="booking-passenger-modal__point-trigger" aria-haspopup="listbox" aria-expanded="false" aria-label="Ch&#x1ecd;n &#x0111;i&#x1ec3;m tr&#x1ea3;"><span>Ch&#x1ecd;n &#x0111;i&#x1ec3;m tr&#x1ea3; *</span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></button><div class="booking-passenger-modal__point-menu" role="listbox" aria-labelledby="booking-passenger-dropoff-label" hidden></div></div>
                    <label><span class="sr-only">S&#x1ed1; &#x0111;i&#x1ec7;n tho&#x1ea1;i</span><input type="tel" id="booking-passenger-phone" inputmode="numeric" aria-describedby="booking-passenger-phone-error" placeholder="Nh&#x1ead;p s&#x1ed1; &#x0111;i&#x1ec7;n tho&#x1ea1;i *" required><small class="booking-passenger-modal__phone-error" id="booking-passenger-phone-error" hidden>S&#x1ed1; &#x0111;i&#x1ec7;n tho&#x1ea1;i ph&#x1ea3;i l&#x00e0; 10 s&#x1ed1;</small></label>
                    <label><span class="sr-only">H&#x1ecd; v&#x00e0; t&#x00ea;n</span><input type="text" id="booking-passenger-name" placeholder="Nh&#x1ead;p h&#x1ecd; t&#x00ea;n *" required></label>
                </div>
                <div class="booking-passenger-modal__vat-group" id="booking-passenger-vat-group">
                    <label class="booking-passenger-modal__check booking-passenger-modal__vat"><input type="checkbox" id="booking-passenger-vat" aria-controls="booking-passenger-vat-fields"><span>Xu&#x1ea5;t ho&#x00e1; &#x0111;&#x01a1;n VAT</span></label>
                    <div class="booking-passenger-modal__vat-fields" id="booking-passenger-vat-fields" hidden>
                        <div class="booking-passenger-modal__tax-row"><input type="text" id="booking-passenger-tax" placeholder="M&#x00e3; s&#x1ed1; thu&#x1ebf; *" aria-label="M&#x00e3; s&#x1ed1; thu&#x1ebf;" required><button type="button" aria-label="Tra c&#x1ee9;u m&#x00e3; s&#x1ed1; thu&#x1ebf;"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 5 5"/></svg></button></div>
                        <input type="text" id="booking-passenger-company" placeholder="T&#x00ean c&#x00f4;ng ty *" required>
                        <input type="text" id="booking-passenger-company-address" placeholder="&#x0110;&#x1ecb;a ch&#x1ec9; c&#x00f4;ng ty *" required>
                        <div class="booking-passenger-modal__vat-grid"><input type="text" id="booking-passenger-buyer" placeholder="T&#x00ean ng&#x01b0;&#x1eddi mua h&#x00e0;ng"><input type="email" id="booking-passenger-invoice-email" placeholder="Email nh&#x1ead;n ho&#x00e1; &#x0111;&#x01a1;n *" required></div>
                    </div>
                </div>
                <label class="booking-passenger-modal__check"><input type="checkbox" id="booking-passenger-policy" required><span>T&#x00f4;i &#x0111;&#x00e3; &#x0111;&#x1ecd;c, hi&#x1ec3;u r&#x00f5; <a href="#chinh-sach">Ch&#x00ed;nh s&#x00e1;ch b&#x1ea3;o m&#x1ead;t</a> v&#x00e0; &#x0111;&#x1ed3;ng &#x00fd; cho ph&#x00e9;p x&#x1eed; l&#x00fd; c&#x00e1;c th&#x00f4;ng tin c&#x1ea7;n thi&#x1ebf;t nh&#x1eb1;m ph&#x1ee5;c v&#x1ee5; vi&#x1ec7;c cung c&#x1ea5;p d&#x1ecb;ch v&#x1ee5;.</span></label>
            </form>
            <footer class="booking-passenger-modal__footer"><div class="booking-passenger-modal__summary"><span>Ng&#x00e0;y &#x0111;i: <b id="booking-passenger-date"></b></span><span>Gi&#x1edd; xu&#x1ea5;t b&#x1ebf;n: <b id="booking-passenger-time"></b></span></div><div class="booking-passenger-modal__actions"><button type="button" class="booking-date-modal__cancel" data-back-to-departure>Quay l&#x1ea1;i</button><button type="submit" form="booking-passenger-form" class="booking-date-modal__continue" id="booking-passenger-submit" disabled>&#x0110;&#x1eb7;t V&#x00e9;</button></div></footer>
        </section>
    </div>
    <div class="booking-privacy-modal" id="booking-privacy-modal" hidden>
        <button type="button" class="booking-privacy-modal__backdrop" aria-label="&#x0110;&#x00f3;ng ch&#x00ed;nh s&#x00e1;ch b&#x1ea3;o m&#x1ead;t" data-close-privacy></button>
        <section class="booking-privacy-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="booking-privacy-title" tabindex="-1">
            <header class="booking-privacy-modal__header"><h2 id="booking-privacy-title">Ch&#x00ed;nh s&#x00e1;ch b&#x1ea3;o m&#x1ead;t</h2><button type="button" aria-label="&#x0110;&#x00f3;ng" data-close-privacy><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg></button></header>
            <div class="booking-privacy-modal__body">
                <section><h3>1. Th&#x00f4;ng tin ch&#x00fang t&#x00f4;i thu th&#x1ead;p</h3><p>Khi qu&#x00fd; kh&#x00e1;ch &#x0111;&#x1eb7;t v&#x00e9;, ch&#x00fang t&#x00f4;i thu th&#x1ead;p h&#x1ecd; t&#x00ean, s&#x1ed1; &#x0111;i&#x1ec7;n tho&#x1ea1;i, email (n&#x1ebfu c&#x00f3;), &#x0111;i&#x1ec3;m &#x0111;&#x00f3;n/tr&#x1ea3; v&#x00e0; c&#x00e1;c th&#x00f4;ng tin c&#x1ea7;n thi&#x1ebf;t &#x0111;&#x1ec3; ph&#x1ee5;c v&#x1ee5; chuy&#x1ebfn &#x0111;i. Tr&#x01b0;&#x1edd;ng h&#x1ee3;p qu&#x00fd; kh&#x00e1;ch y&#x00eau c&#x1ea7;u xu&#x1ea5;t ho&#x00e1; &#x0111;&#x01a1;n, ch&#x00fang t&#x00f4;i thu th&#x1ead;p th&#x00eam m&#x00e3; s&#x1ed1; thu&#x1ebf;, t&#x00ean v&#x00e0; &#x0111;&#x1ecb;a ch&#x1ec9; c&#x00f4;ng ty.</p></section>
                <section><h3>2. M&#x1ee5;c &#x0111;&#x00edch s&#x1eed; d&#x1ee5;ng</h3><p>Th&#x00f4;ng tin ch&#x1ec9; &#x0111;&#x01b0;&#x1ee3;c d&#x00f9;ng &#x0111;&#x1ec3;: x&#x00e1;c nh&#x1ead;n v&#x00e0; qu&#x1ea3;n l&#x00fd; &#x0111;&#x01a1;n v&#x00e9;; li&#x00ean h&#x1ec7; v&#x1edbi qu&#x00fd; kh&#x00e1;ch v&#x1ec1; chuy&#x1ebf;n &#x0111;i; xu&#x1ea5;t ho&#x00e1; &#x0111;&#x01a1;n ho&#x1eb7;c v&#x00e9; &#x0111;i&#x1ec7;n t&#x1eed; theo y&#x00eau c&#x1ea7;u; x&#x1eed; l&#x00fd; khi&#x1ebf;u n&#x1ea1;i, ho&#x00e3;n/hu&#x1ef7; v&#x00e9;.</p></section>
                <section><h3>3. Chia s&#x1ebb; th&#x00f4;ng tin</h3><p>Ch&#x00fang t&#x00f4;i chia s&#x1ebb; th&#x00f4;ng tin c&#x1ea7;n thi&#x1ebf;t cho nh&#x00e0; xe v&#x1ead;n chuy&#x1ec3;n chuy&#x1ebfn &#x0111;i c&#x1ee7;a qu&#x00fd; kh&#x00e1;ch &#x0111;&#x1ec3; h&#x1ecd; th&#x1ef1;c hi&#x1ec7;n d&#x1ecb;ch v&#x1ee5;. Ngo&#x00e0;i ra, ch&#x00fang t&#x00f4;i kh&#x00f4;ng b&#x00e1;n, kh&#x00f4;ng trao &#x0111;&#x1ed5;i th&#x00f4;ng tin c&#x1ee7;a qu&#x00fd; kh&#x00e1;ch cho b&#x00ean th&#x1ee9; ba, tr&#x1eeb; khi c&#x00f3; y&#x00eau c&#x1ea7;u c&#x1ee7;a c&#x01a1; quan nh&#x00e0; n&#x01b0;&#x1edbc c&#x00f3; th&#x1ea9;m quy&#x1ec1;n.</p></section>
                <section><h3>4. L&#x01b0;u tr&#x1eef; v&#x00e0; b&#x1ea3;o m&#x1ead;t</h3><p>Th&#x00f4;ng tin &#x0111;&#x01b0;&#x1ee3;c l&#x01b0;u tr&#x00ean h&#x1ec7; th&#x1ed1;ng c&#x1ee7;a ch&#x00fang t&#x00f4;i trong th&#x1eddi gian c&#x1ea7;n thi&#x1ebf;t cho vi&#x1ec7;c ch&#x0103;m s&#x00f3;c kh&#x00e1;ch h&#x00e0;ng v&#x00e0; ngh&#x0129;a v&#x1ee5; l&#x01b0;u tr&#x1eef; ch&#x1ee9;ng t&#x1eeb; theo quy &#x0111;&#x1ecb;nh. Ch&#x00fang t&#x00f4;i &#x00e1;p d&#x1ee5;ng c&#x00e1;c bi&#x1ec7;n ph&#x00e1;p k&#x1ef9; thu&#x1ead;t h&#x1ee3;p l&#x00fd; &#x0111;&#x1ec3; b&#x1ea3;o v&#x1ec7; d&#x1eef; li&#x1ec7;u kh&#x1ecfi; truy c&#x1ead;p tr&#x00e1;i ph&#x00e9;p.</p></section>
                <section><h3>5. Quy&#x1ec1;n c&#x1ee7;a qu&#x00fd; kh&#x00e1;ch</h3><p>Qu&#x00fd; kh&#x00e1;ch c&#x00f3; quy&#x1ec1;n y&#x00eau c&#x1ea7;u xem, ch&#x1ec9;nh s&#x1eed;a ho&#x1eb7;c xo&#x00e1; th&#x00f4;ng tin c&#x00e1; nh&#x00e2;n c&#x1ee7;a m&#x00ecnh b&#x1eb1;ng c&#x00e1;ch li&#x00ean h&#x1ec7; t&#x1ed5;ng &#x0111;&#x00e0;i h&#x1ed7; tr&#x1ee3;. M&#x1ed9;t s&#x1ed1; th&#x00f4;ng tin g&#x1eafn v&#x1edbi ch&#x1ee9;ng t&#x1eeb; &#x0111;&#x00e3; ph&#x00e1;t h&#x00e0;nh c&#x00f3; th&#x1ec3; ph&#x1ea3;i gi&#x1eef; l&#x1ea1;i theo quy &#x0111;&#x1ecb;nh c&#x1ee7;a ph&#x00e1;p lu&#x1ead;t.</p></section>
                <p class="booking-privacy-modal__note"><em>B&#x1eb1;ng vi&#x1ec7;c t&#x00ed;ch v&#x00e0;o &#x00f4; &#x0111;&#x1ed3;ng &#x00fd;, qu&#x00fd; kh&#x00e1;ch x&#x00e1;c nh&#x1ead;n &#x0111;&#x00e3; &#x0111;&#x1ecd;c v&#x00e0; ch&#x1ea5;p thu&#x1ead;n n&#x1ed9;i dung tr&#x00ean.</em></p>
            </div>
            <footer class="booking-privacy-modal__footer"><button type="button" data-close-privacy>&#x0110;&#x00e3; hi&#x1ec3;u</button></footer>
        </section>
    </div>
    <div class="booking-points-preview" id="booking-points-preview" hidden>
        <button type="button" class="booking-points-preview__backdrop" aria-label="Đóng xem trước điểm đón trả" data-close-booking-points></button>
        <section class="booking-points-preview__dialog" role="dialog" aria-modal="true" aria-labelledby="booking-points-preview-title" tabindex="-1">
            <header class="booking-points-preview__header"><h2 id="booking-points-preview-title">Xem trước điểm đón &amp; trả</h2><button type="button" aria-label="Đóng" data-close-booking-points><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 6 12 12M18 18 6 6"/></svg></button></header>
            <div class="booking-points-preview__tabs" role="tablist" aria-label="Loại điểm"><button type="button" role="tab" aria-selected="true" class="is-active" data-points-tab="pickup">Điểm đón</button><button type="button" role="tab" aria-selected="false" data-points-tab="dropoff">Điểm trả</button></div>
            <div class="booking-points-preview__list" id="booking-points-preview-list"></div>
        </section>
    </div>
        <footer class="site-footer" id="lien-he">
            <div class="site-footer__inner">
                <section class="site-footer__contact" aria-labelledby="footer-contact-title">
                    <h2 id="footer-contact-title">Thông Tin Liên Hệ</h2>
                    <h3>Nhà Xe Futa Hà Sơn - Đại Lý Adam Việt</h3>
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
                    <a href="#hanh-trinh">Xe Giường Nằm Hà Nội Đà Nẵng</a>
                    <a href="#hanh-trinh">Xe Giường Nằm Hà Nội Huế</a>
                    <a href="#hanh-trinh">Xe Giường Nằm Hà Nội Vinh</a>
                    <a href="#hanh-trinh">Xe Giường Nằm Hà Nội Nghệ An</a>
                    <a href="#hanh-trinh">Xe Giường Nằm Hà Nội Lào Cai</a>
                    <a href="#hanh-trinh">Xe Giường Nằm Hà Nội Sapa</a>
                    <a href="#hanh-trinh">Xe Giường Nằm Bắc Ninh Sapa</a>
                    <a href="#hanh-trinh">Xe Giường Nằm Bắc Giang Sapa</a>
                </nav>
                <nav class="site-footer__links" aria-label="Về chúng tôi">
                    <h2>Về Chúng Tôi</h2>
                    <a href="#hero-title">Giới thiệu</a>
                    <a href="#lien-he">Liên hệ hợp tác</a>
                    <a href="#hanh-trinh">Tuyến đường</a>
                    <a href="#faq-title">FAQs</a>
                    <a href="#dat-ve">Thủ tục thanh toán</a>
                    <a href="#lien-he">Chính sách bảo mật</a>
                    <a href="#lien-he">Chính sách &amp; điều khoản sử dụng</a>
                    <a href="#lien-he">Chính sách đổi, hủy dịch vụ</a>
                </nav>
            </div>
            <div class="site-footer__copyright">Copyright © 2026 Nhà Xe Futa Hà Sơn – All Rights Reserved. Designed by Adam Việt Group</div>
        </footer>
    <div class="booking-success-modal" id="booking-success-modal" hidden>
        <button class="booking-success-modal__backdrop" type="button" aria-label="Đóng thông báo đặt chỗ" data-close-booking-success></button>
        <section class="booking-success-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="booking-success-title" tabindex="-1">
            <div class="booking-success-modal__check" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="m4 12 5 5L20 6"/></svg></div>
            <h2 id="booking-success-title">Đặt chỗ thành công</h2>
            <p class="booking-success-modal__subtitle">Nhân viên sẽ liên hệ xác nhận trong ít phút</p>
            <p class="booking-success-modal__reference">Mã tra cứu: <strong id="booking-success-code"></strong></p>
            <div class="booking-success-modal__details">
                <div><span>Hành khách</span><strong id="booking-success-name"></strong></div>
                <div><span>Điện thoại</span><strong id="booking-success-phone"></strong></div>
                <div><span>Tuyến</span><strong id="booking-success-route"></strong></div>
                <div><span>Khởi hành</span><strong id="booking-success-departure"></strong></div>
                <div><span>Loại xe</span><strong id="booking-success-vehicle"></strong></div>
                <div><span>Loại vé</span><strong id="booking-success-ticket"></strong></div>
                <div class="booking-success-modal__point"><span>Điểm đón</span><strong id="booking-success-pickup"></strong><small id="booking-success-pickup-extra"></small></div>
                <div class="booking-success-modal__point"><span>Điểm trả</span><strong id="booking-success-dropoff"></strong><small id="booking-success-dropoff-extra"></small></div>
                <div class="booking-success-modal__total"><span>Tổng tiền</span><strong id="booking-success-total"></strong></div>
            </div>
            <a class="booking-success-modal__cancel" href="tel:1900575725">✖ Hủy vé này</a>
            <div class="booking-success-modal__actions">
                <button type="button" class="booking-success-modal__return" data-booking-return>⇄ Đặt vé khứ hồi</button>
                <button type="button" class="booking-success-modal__lookup" data-booking-lookup>▣ Tra cứu đơn vé</button>
                <a class="booking-success-modal__home" href="<?php echo esc_url(home_url('/')); ?>">⌂ Về trang chủ</a>
            </div>
        </section>
    </div>
    <div id="booking-cf7-bridge" aria-hidden="true" style="position:fixed;left:-10000px;top:0;width:1px;height:1px;overflow:hidden;">
        <?php $futa_cf7_id = absint(get_option('futa_ha_son_cf7_form_id')); if ($futa_cf7_id && shortcode_exists('contact-form-7')) { echo do_shortcode('[contact-form-7 id="' . $futa_cf7_id . '"]'); } ?>
    </div>
    <script>
        const params = new URLSearchParams(window.location.search);
        const resultOrigins = ['Hà Nội', 'Sơn Tây', 'Bắc Giang', 'Nghệ An', 'Huế', 'Đà Nẵng', 'Bảo Hà', 'Bảo Yên', 'Bắc Hà', 'Lào Cai', 'Sapa', 'Ninh Bình', 'Thái Nguyên'];
        const destinationsByOrigin = new Map([
            ['Hà Nội', ['Nghệ An', 'Huế', 'Đà Nẵng', 'Bảo Hà', 'Bảo Yên', 'Bắc Hà', 'Lào Cai', 'Sapa']],
            ['Sơn Tây', ['Lào Cai', 'Sapa']],
            ['Bắc Giang', ['Sapa']],
            ['Nghệ An', ['Hà Nội', 'Đà Nẵng']],
            ['Huế', ['Hà Nội', 'Ninh Bình']],
            ['Đà Nẵng', ['Hà Nội', 'Nghệ An', 'Ninh Bình']],
            ['Bảo Hà', ['Hà Nội']],
            ['Bảo Yên', ['Hà Nội']],
            ['Bắc Hà', ['Hà Nội']],
            ['Lào Cai', ['Hà Nội', 'Sơn Tây']],
            ['Sapa', ['Hà Nội', 'Sơn Tây', 'Bắc Giang', 'Ninh Bình', 'Thái Nguyên']],
            ['Ninh Bình', ['Huế', 'Đà Nẵng', 'Sapa']],
            ['Thái Nguyên', ['Sapa']]
        ]);
        const originValue = document.querySelector('#results-origin-value');
        const destinationValue = document.querySelector('#results-destination-value');
        const originButton = document.querySelector('#results-origin-button');
        const destinationButton = document.querySelector('#results-destination-button');
        const departureDateInput = document.querySelector('#result-date');
        const originMenu = document.createElement('div');
        const destinationMenu = document.createElement('div');
        [originMenu, destinationMenu].forEach((menu) => {
            menu.className = 'location-menu ticket-results-menu';
            menu.setAttribute('role', 'listbox');
            menu.hidden = true;
            document.body.append(menu);
        });
        originMenu.setAttribute('aria-label', 'Chọn điểm đi');
        destinationMenu.setAttribute('aria-label', 'Chọn điểm đến');
        const originField = document.querySelector('#results-origin-field');
        const destinationField = document.querySelector('#results-destination-field');
        const pickerForMenu = (menu) => menu === originMenu
            ? { field: originField, menu, button: originButton, value: originValue, label: document.querySelector('#result-origin') }
            : { field: destinationField, menu, button: destinationButton, value: destinationValue, label: document.querySelector('#result-destination') };
        const closeResultMenus = () => [originMenu, destinationMenu].forEach((menu) => {
            menu.hidden = true;
            pickerForMenu(menu).button.setAttribute('aria-expanded', 'false');
        });
        const positionResultMenu = (menu) => {
            const { field } = pickerForMenu(menu);
            const rect = field.getBoundingClientRect();
            const width = Math.min(Math.max(rect.width, 240), window.innerWidth - 32);
            const left = Math.max(16, Math.min(rect.left, window.innerWidth - width - 16));
            menu.style.top = `${rect.bottom + 8}px`;
            menu.style.left = `${left}px`;
            menu.style.width = `${width}px`;
            menu.style.maxHeight = `${Math.max(120, Math.min(260, window.innerHeight - rect.bottom - 16))}px`;
        };
        const setResultOptions = (menu, options) => {
            const group = document.createElement('div');
            group.className = 'location-group';
            options.forEach((name) => {
                const option = document.createElement('button');
                option.type = 'button';
                option.setAttribute('role', 'option');
                option.setAttribute('aria-selected', String(pickerForMenu(menu).value.value === name));
                option.dataset.value = name;
                option.innerHTML = '<span class="location-item__icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span>';
                option.append(document.createTextNode(name));
                group.append(option);
            });
            menu.replaceChildren(group);
        };
        const syncResultDestinations = () => {
            const allowed = destinationsByOrigin.get(originValue.value) || resultOrigins.filter((name) => name !== originValue.value);
            setResultOptions(destinationMenu, allowed);
            if (destinationValue.value && !allowed.includes(destinationValue.value)) {
                destinationValue.value = '';
                document.querySelector('#result-destination').textContent = 'Chọn điểm đến';
            }
        };
        const openResultMenu = (menu) => {
            closeResultMenus();
            if (menu === originMenu) setResultOptions(originMenu, resultOrigins.filter((name) => name !== destinationValue.value));
            else syncResultDestinations();
            positionResultMenu(menu);
            menu.hidden = false;
            pickerForMenu(menu).button.setAttribute('aria-expanded', 'true');
            menu.querySelector('[role="option"]')?.focus();
        };
        const updateResultPicker = (menu, value) => {
            const picker = pickerForMenu(menu);
            picker.value.value = value;
            picker.label.textContent = value || (menu === originMenu ? 'Chọn điểm đi' : 'Chọn điểm đến');
            menu.querySelectorAll('[role="option"]').forEach((option) => option.setAttribute('aria-selected', String(option.dataset.value === value)));
        };
        const toRouteSlug = (value) => value.normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/[đĐ]/g, 'd').toLowerCase().trim().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
        const currentRouteSlug = window.location.pathname.replace(/\/+$/, '').split('/').pop();
        const matchedRoute = [...destinationsByOrigin.entries()].flatMap(([routeOrigin, routeDestinations]) => routeDestinations.map((routeDestination) => ({ origin: routeOrigin, destination: routeDestination }))).find((route) => `${toRouteSlug(route.origin)}-${toRouteSlug(route.destination)}` === currentRouteSlug);
        const origin = params.get('from') || matchedRoute?.origin || '';
        const destination = params.get('to') || matchedRoute?.destination || '';
        const departureDate = params.get('ngay') || params.get('date') || '';
        if (!origin || !destination || !departureDate) {
            window.location.replace('/#dat-ve');
        } else {
            originValue.value = origin;
            destinationValue.value = destination;
            departureDateInput.value = departureDate;
            document.querySelector('#result-origin').textContent = origin;
            document.querySelector('#result-destination').textContent = destination;
            syncResultDestinations();
            if (!destinationValue.value) destinationValue.value = destination;
            const parsedDate = new Date(`${departureDate}T00:00:00`);
            const dateLabel = Number.isNaN(parsedDate.getTime()) ? departureDate : new Intl.DateTimeFormat('vi-VN', { day: '2-digit', month: '2-digit', year: 'numeric' }).format(parsedDate);
            const routeLabel = `${origin} → ${destination}`;
            document.title = `Vé xe ${origin} đi ${destination} | FUTA Hà Sơn`;
            document.querySelector('#breadcrumb-route').textContent = routeLabel;
            document.querySelector('#result-title').textContent = `Đặt Vé Xe Từ ${origin} Đi ${destination} - Nhà Xe FUTA Hà Sơn`;
            document.querySelector('#result-list-date').textContent = dateLabel;
            const routeName = `${origin} – ${destination}`;
            document.querySelector('#route-info-route-title').textContent = `Xe FUTA Hà Sơn Từ ${origin} Đi ${destination}`;
            document.querySelector('#route-overview').textContent = `FUTA Hà Sơn khai thác tuyến ${routeName}, phục vụ nhu cầu di chuyển của hành khách giữa hai khu vực. Trên trang này, hành khách có thể tra cứu lịch trình, giá vé, dòng xe, điểm đón, điểm trả và các quy định áp dụng trước khi lựa chọn chuyến phù hợp.`;
            document.querySelector('#route-schedule-title').textContent = `Lịch Trình Xe FUTA Hà Sơn ${origin} Đi ${destination}`;
            document.querySelector('#route-schedule-summary').textContent = `Trong ngày ${dateLabel}, vui lòng liên hệ FUTA Hà Sơn để xác nhận lịch chạy và giờ khởi hành của tuyến ${routeName}.`;
            document.querySelector('#route-schedule-detail').textContent = `Quãng đường, thời gian di chuyển và giờ chạy thực tế có thể thay đổi tùy điểm đón, điểm trả và tình hình giao thông trên hành trình.`;
            document.querySelector('#route-table-route').textContent = routeName;
            if (toRouteSlug(origin) === 'ha-noi' && toRouteSlug(destination) === 'bao-ha') {
                const baoHaPickups = [
                    ['Bến Xe Mỹ Đình', 'Số 20 Phạm Hùng, Nam Từ Liêm, Hà Nội'],
                    ['Buýt Bầu, Kim Chung', 'Thôn Bầu, Thiên Lộc, Hà Nội'],
                    ['Văn Phòng Kim Anh Nội Bài', '30 QL2A, Thạch Lỗi, Nội Bài, Hà Nội'],
                    ['Sân Bay Nội Bài, Cột 14, Ga Quốc Tế', 'Sóc Sơn, Hà Nội'],
                    ['Sân Bay Nội Bài, Sảnh E1, Ga Nội Địa', 'Sóc Sơn, Hà Nội'],
                    ['Mê Linh Plaza', 'Km8 Võ Văn Kiệt, Quang Minh, Hà Nội'],
                    ['Bến Xe Giáp Bát', 'Giải Phóng, Hoàng Mai, Hà Nội'],
                    ['Bến Xe Nước Ngầm', '1 Ngọc Hồi, Hoàng Liệt, Hoàng Mai, Hà Nội'],
                    ['Bến Xe Yên Nghĩa', 'QL6, Hà Đông, Hà Nội'],
                    ['Bến Xe Gia Lâm', 'Số 9 Ngô Gia Khám, Ngọc Lâm, Long Biên, Hà Nội'],
                    ['Đại Học Kinh Tế Quốc Dân (TDN)', '207 Giải Phóng, Bạch Mai, Hà Nội'],
                    ['Công Viên Thống Nhất', '354A Lê Duẩn, Quốc Tử Giám, Hà Nội'],
                    ['Bệnh viện Bạch Mai', '78 Giải Phóng, Đống Đa, Hà Nội'],
                    ['Bệnh Viện 108', '1B Trần Hưng Đạo, Hai Bà Trưng, Hà Nội'],
                    ['Văn Phòng Trần Nhật Duật', '78 Trần Nhật Duật, Phố Cổ, Hoàn Kiếm, Hà Nội']
                ];
                const pickupIcon = '<span class="ticket-route-pickups__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span>';
                const dropIcon = '<span class="ticket-route-drops__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 21V4m0 1c5-3 10 3 15 0v10c-5 3-10 0-15 3"/></svg></span>';
                document.querySelector('.ticket-type-card[data-vehicle="24"]').hidden = true;
                document.querySelector('.ticket-type-card[data-vehicle="34"] h2').textContent = 'Eco Limousine 34 Giường';
                document.querySelector('#price-34').textContent = '260.000đ';
                document.querySelector('#schedule-34').textContent = '11 chuyến · 05:00–23:00';
                document.querySelector('#route-distance').textContent = '220 Km';
                document.querySelector('#route-duration').textContent = '4,5 Tiếng';
                document.querySelector('#route-first').textContent = '05:00';
                document.querySelector('#route-last').textContent = '23:00';
                document.querySelector('#route-schedule-summary').innerHTML = `Trong <strong>ngày ${dateLabel}</strong>, FUTA Hà Sơn có <strong>11 chuyến</strong> từ Hà Nội đi Bảo Hà. Chuyến đầu tiên khởi hành lúc <strong>05:00</strong> và chuyến cuối cùng khởi hành lúc <strong>23:00</strong>.`;
                document.querySelector('#route-schedule-detail').innerHTML = 'Tuyến Hà Nội – Bảo Hà có quãng đường khoảng <strong>220 Km</strong>, thời gian di chuyển dự kiến khoảng <strong>4,5 Tiếng</strong>. Thời gian thực tế có thể thay đổi tùy điểm đón, điểm trả và tình hình giao thông trên hành trình.';
                document.querySelector('#route-fare-range').textContent = '260.000đ – 260.000đ';
                document.querySelector('#route-total-trips').textContent = '11 chuyến';
                document.querySelector('#route-fare-details').hidden = false;
                document.querySelector('#route-fare-title').textContent = `Giá Vé Xe FUTA Hà Sơn Từ ${origin} Đi ${destination}`;
                document.querySelector('#route-fare-description').innerHTML = `Trong <strong>ngày ${dateLabel}</strong>, giá vé xe FUTA Hà Sơn tuyến Hà Nội – Bảo Hà là <strong>260.000đ</strong>. Giá cụ thể có thể thay đổi theo chuyến và chính sách tại thời điểm đặt vé.`;
                document.querySelector('#route-vehicle-details').hidden = false;
                document.querySelector('#route-vehicles-title').textContent = `Các Dòng Xe FUTA Hà Sơn Chạy Tuyến ${origin} – ${destination}`;
                document.querySelector('#route-vehicles-intro').textContent = `Dòng xe đang hiển thị cho tuyến ${origin} – ${destination}:`;
                document.querySelector('#route-vehicles-list').innerHTML = '<p><strong>Eco Limousine 34 Giường</strong> (11 chuyến/ngày, 05:00–23:00)</p>';
                document.querySelector('#route-pickup-details').hidden = false;
                document.querySelector('#route-pickup-intro').textContent = 'Hành khách có thể lựa chọn một trong các điểm đón tại Hà Nội dưới đây.';
                document.querySelector('#route-pickup-details .ticket-route-pickups').innerHTML = baoHaPickups.map(([name, address]) => `<div>${pickupIcon}<span><strong>${name}</strong><small>${address}</small></span></div>`).join('');
                document.querySelector('#route-dropoff-details').hidden = false;
                document.querySelector('#route-dropoff-intro').textContent = 'Điểm trả tại Bảo Hà. Vui lòng kiểm tra điểm phù hợp trước khi hoàn tất đặt vé.';
                document.querySelector('#route-dropoff-details .ticket-route-drops').innerHTML = `<div>${dropIcon}<span><strong>Văn Phòng Bảo Hà</strong><small>Thôn Ngầm Thìn, xã Tân Thượng, Văn Bàn</small></span></div>`;
                document.querySelector('#route-rules-details').hidden = false;
                document.querySelector('#route-booking-guide').hidden = false;
                document.querySelector('#route-booking-guide-title').textContent = `Cách Đặt Vé Xe FUTA Hà Sơn Tuyến ${origin} – ${destination}`;
                document.querySelector('#route-faq-details').hidden = false;
            } else if (toRouteSlug(origin) === 'ha-noi' && toRouteSlug(destination) === 'da-nang') {
                document.querySelector('#price-34').textContent = '500.000đ';
                document.querySelector('.ticket-type-card[data-vehicle="24"] .ticket-type-card__price strong').textContent = '750.000đ';
                document.querySelector('#schedule-34').textContent = '2 chuyến · 17:30–17:32';
                document.querySelector('#schedule-24').textContent = '2 chuyến · 19:30–19:32';
                document.querySelector('#route-distance').textContent = '750 Km';
                document.querySelector('#route-duration').textContent = '13 Tiếng';
                document.querySelector('#route-first').textContent = '17:30';
                document.querySelector('#route-last').textContent = '19:32';
                document.querySelector('#route-schedule-summary').innerHTML = `Trong <strong>ngày ${dateLabel}</strong>, FUTA Hà Sơn có <strong>4 chuyến</strong> từ Hà Nội đi Đà Nẵng. Chuyến đầu tiên khởi hành lúc <strong>17:30</strong> và chuyến cuối cùng khởi hành lúc <strong>19:32</strong>.`;
                document.querySelector('#route-schedule-detail').innerHTML = `Tuyến Hà Nội – Đà Nẵng có quãng đường khoảng <strong>750 Km</strong>, thời gian di chuyển dự kiến khoảng <strong>13 Tiếng</strong>. Thời gian thực tế có thể thay đổi tùy điểm đón, điểm trả và tình hình giao thông trên hành trình.`;
                document.querySelector('#route-fare-range').textContent = '500.000đ – 1.250.000đ';
                document.querySelector('#route-total-trips').textContent = '4 chuyến';
                document.querySelector('#route-fare-details').hidden = false;
                document.querySelector('#route-fare-title').textContent = `Giá Vé Xe FUTA Hà Sơn Từ ${origin} Đi ${destination}`;
                document.querySelector('#route-fare-description').innerHTML = `Trong <strong>ngày ${dateLabel}</strong>, giá vé xe FUTA Hà Sơn tuyến Hà Nội – Đà Nẵng dao động từ <strong>500.000đ</strong> đến <strong>1.250.000đ</strong>. Giá cụ thể phụ thuộc vào chuyến và dòng xe hành khách lựa chọn tại thời điểm đặt vé.`;
                document.querySelector('#route-vehicle-details').hidden = false;
                document.querySelector('#route-vehicles-title').textContent = `Các Dòng Xe FUTA Hà Sơn Chạy Tuyến ${origin} – ${destination}`;
                document.querySelector('#route-vehicles-intro').textContent = `Các dòng xe đang hiển thị cho tuyến ${origin} – ${destination}:`;
                document.querySelector('#route-vehicles-list').innerHTML = '<p><strong>Limousine 34 Giường</strong> (2 chuyến, 17:30–17:32)</p><p><strong>Limousine 24 Cabin</strong> (2 chuyến, 19:30–19:32)</p>';
                document.querySelector('#route-pickup-details').hidden = false;
                document.querySelector('#route-pickup-intro').textContent = `Các điểm đón khách tại Hà Nội giống tuyến Hà Nội – Nghệ An. Hành khách chọn điểm đón phù hợp khi đặt vé.`;
                document.querySelector('#route-dropoff-details').hidden = false;
                document.querySelector('#route-dropoff-intro').textContent = `Danh sách các điểm trả khách của FUTA Hà Sơn tại Đà Nẵng được hiển thị dưới đây. Hành khách nên kiểm tra điểm trả phù hợp trước khi hoàn tất đặt vé.`;
                const daNangDropoffIcon = '<span class="ticket-route-drops__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 21V4m0 1c5-3 10 3 15 0v10c-5 3-10 0-15 3"/></svg></span>';
                document.querySelector('#route-dropoff-details .ticket-route-drops').innerHTML = [
                    ['Trung chuyển tận nơi', ''],
                    ['Bến Xe Trung Tâm Đà Nẵng', 'Tôn Đức Thắng, Liên Chiểu, Đà Nẵng'],
                    ['Văn Phòng Nam Trân', '92 Nam Trân, Thanh Khê, Đà Nẵng'],
                    ['Full Market', '151 Lê Quang Đạo, Ngũ Hành Sơn, Đà Nẵng'],
                    ['BIDV, 173A Nguyễn Văn Thoại', 'Ngũ Hành Sơn, Đà Nẵng'],
                    ['123 Chu Huy Mân', 'Sơn Trà, Đà Nẵng'],
                    ['123 Hồ Nghinh', 'Sơn Trà, Đà Nẵng'],
                    ['522 Nguyễn Lương Bằng', 'Hòa Hiệp Nam, Liên Chiểu, Đà Nẵng']
                ].map(([name, address]) => `<div>${daNangDropoffIcon}<span><strong>${name}</strong>${address ? `<small>${address}</small>` : ''}</span></div>`).join('');
                document.querySelector('#route-rules-details').hidden = false;
                document.querySelector('#route-booking-guide').hidden = false;
                document.querySelector('#route-booking-guide-title').textContent = `Cách Đặt Vé Xe FUTA Hà Sơn Tuyến ${origin} – ${destination}`;
                document.querySelector('#route-faq-details').hidden = false;
            } else if (toRouteSlug(origin) === 'ha-noi' && toRouteSlug(destination) === 'hue') {
                document.querySelector('#price-34').textContent = '500.000đ';
                document.querySelector('.ticket-type-card[data-vehicle="24"] .ticket-type-card__price strong').textContent = '750.000đ';
                document.querySelector('#schedule-34').textContent = '2 chuyến · 17:30–17:32';
                document.querySelector('#schedule-24').textContent = '2 chuyến · 19:30–19:32';
                document.querySelector('#route-distance').textContent = '680 Km';
                document.querySelector('#route-duration').textContent = '12 Tiếng';
                document.querySelector('#route-first').textContent = '17:30';
                document.querySelector('#route-last').textContent = '19:32';
                document.querySelector('#route-schedule-summary').innerHTML = `Trong ngày <strong>${dateLabel}</strong>, FUTA Hà Sơn có <strong>4 chuyến</strong> từ Hà Nội đi Huế. Chuyến đầu tiên khởi hành lúc <strong>17:30</strong> và chuyến cuối cùng khởi hành lúc <strong>19:32</strong>.`;
                document.querySelector('#route-schedule-detail').innerHTML = `Tuyến Hà Nội – Huế dài khoảng <strong>680 Km</strong>, thời gian di chuyển dự kiến khoảng <strong>12 Tiếng</strong>.`;
                document.querySelector('#route-fare-range').textContent = '500.000đ – 1.250.000đ';
                document.querySelector('#route-total-trips').textContent = '4 chuyến';
                document.querySelector('#route-fare-details').hidden = false;
                document.querySelector('#route-fare-title').textContent = `Giá Vé Xe FUTA Hà Sơn Từ ${origin} Đi ${destination}`;
                document.querySelector('#route-fare-description').innerHTML = `Trong <strong>ngày ${dateLabel}</strong>, giá vé xe FUTA Hà Sơn tuyến Hà Nội – Huế dao động từ <strong>500.000đ</strong> đến <strong>1.250.000đ</strong>. Giá cụ thể phụ thuộc vào chuyến và dòng xe hành khách lựa chọn tại thời điểm đặt vé.`;
                document.querySelector('#route-vehicle-details').hidden = false;
                document.querySelector('#route-vehicles-title').textContent = `Các Dòng Xe FUTA Hà Sơn Chạy Tuyến ${origin} – ${destination}`;
                document.querySelector('#route-vehicles-intro').textContent = `Các dòng xe đang hiển thị cho tuyến ${origin} – ${destination}:`;
                document.querySelector('#route-vehicles-list').innerHTML = '<p><strong>Limousine 34 Giường</strong> (2 chuyến, 17:30–17:32)</p><p><strong>Limousine 24 Cabin</strong> (2 chuyến, 19:30–19:32)</p>';
                document.querySelector('#route-pickup-details').hidden = false;
                document.querySelector('#route-pickup-intro').textContent = `Các điểm đón khách tại Hà Nội giống tuyến Hà Nội – Nghệ An. Hành khách chọn điểm đón phù hợp khi đặt vé.`;
                document.querySelector('#route-dropoff-details').hidden = false;
                document.querySelector('#route-dropoff-intro').textContent = `Danh sách các điểm trả khách của FUTA Hà Sơn tại Huế được hiển thị dưới đây. Hành khách nên kiểm tra điểm trả phù hợp trước khi hoàn tất đặt vé.`;
                document.querySelector('#route-dropoff-details .ticket-route-drops').innerHTML = `
                    <div><span class="ticket-route-drops__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 21V4m0 1c5-3 10 3 15 0v10c-5 3-10 0-15 3"/></svg></span><span><strong>Trung chuyển tận nơi</strong></span></div>
                    <div><span class="ticket-route-drops__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 21V4m0 1c5-3 10 3 15 0v10c-5 3-10 0-15 3"/></svg></span><span><strong>Bưu Điện Lăng Cô</strong><small>QL1A, Chân Mây - Lăng Cô, Huế</small></span></div>
                    <div><span class="ticket-route-drops__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 21V4m0 1c5-3 10 3 15 0v10c-5 3-10 0-15 3"/></svg></span><span><strong>Trạm Thu Phí Phú Bài</strong><small>QL1A, Phú Bài, Huế</small></span></div>
                    <div><span class="ticket-route-drops__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 21V4m0 1c5-3 10 3 15 0v10c-5 3-10 0-15 3"/></svg></span><span><strong>Văn Phòng Tứ Hạ</strong><small>QL1A, Hương Trà, Huế</small></span></div>
                    <div><span class="ticket-route-drops__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 21V4m0 1c5-3 10 3 15 0v10c-5 3-10 0-15 3"/></svg></span><span><strong>Bưu Cục BX Phía Nam</strong><small>An Cựu, Huế</small></span></div>
                    <div><span class="ticket-route-drops__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 21V4m0 1c5-3 10 3 15 0v10c-5 3-10 0-15 3"/></svg></span><span><strong>Bưu Cục BX Phía Bắc</strong><small>132 Lý Thái Tổ, Hương An, Huế</small></span></div>
                    <div><span class="ticket-route-drops__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 21V4m0 1c5-3 10 3 15 0v10c-5 3-10 0-15 3"/></svg></span><span><strong>Trạm Dừng Chân - Nhà Nghỉ Vườn Xoài</strong><small>Ngã Ba Đường Tránh, Tổ Dân Phố 8, Phú Bài, Huế</small></span></div>
                    <div><span class="ticket-route-drops__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 21V4m0 1c5-3 10 3 15 0v10c-5 3-10 0-15 3"/></svg></span><span><strong>Bưu Điện Phú Lộc</strong><small>120 Lý Thánh Tông, Phú Lộc, Huế</small></span></div>
                    <div><span class="ticket-route-drops__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 21V4m0 1c5-3 10 3 15 0v10c-5 3-10 0-15 3"/></svg></span><span><strong>Thị Trấn Phong Điền</strong><small>Huyện Phong Điền, Huế</small></span></div>
                    <div><span class="ticket-route-drops__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 21V4m0 1c5-3 10 3 15 0v10c-5 3-10 0-15 3"/></svg></span><span><strong>Bưu Điện Phong Điền</strong><small>Huyện Phong Điền, Huế</small></span></div>
                    <div><span class="ticket-route-drops__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 21V4m0 1c5-3 10 3 15 0v10c-5 3-10 0-15 3"/></svg></span><span><strong>Cây Xăng Dầu Số 5</strong><small>Đối Diện Trạm Nghỉ Ngọc Quý, Hương Thủy, Huế</small></span></div>
                    <div><span class="ticket-route-drops__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 21V4m0 1c5-3 10 3 15 0v10c-5 3-10 0-15 3"/></svg></span><span><strong>Văn Phòng Phương Trang Phú Lộc</strong><small>Xã Trung Kiên, Chân Mây, Lăng Cô, Huế</small></span></div>`;
                document.querySelector('#route-rules-details').hidden = false;
                document.querySelector('#route-booking-guide').hidden = false;
                document.querySelector('#route-booking-guide-title').textContent = `Cách Đặt Vé Xe FUTA Hà Sơn Tuyến ${origin} – ${destination}`;
                document.querySelector('#route-faq-details').hidden = false;
            } else if (toRouteSlug(origin) === 'ha-noi' && toRouteSlug(destination) === 'nghe-an') {
                document.querySelector('#price-34').textContent = '330.000đ';
                document.querySelector('#schedule-34').textContent = '12 chuyến · 06:15–23:52';
                document.querySelector('#schedule-24').textContent = '5 chuyến · 11:40–23:48';
                document.querySelector('#route-distance').textContent = '290 Km';
                document.querySelector('#route-duration').textContent = '5,5 tiếng';
                document.querySelector('#route-first').textContent = '06:15';
                document.querySelector('#route-last').textContent = '23:52';
                document.querySelector('#route-overview').textContent = `FUTA Hà Sơn khai thác tuyến Hà Nội – Nghệ An, phục vụ nhu cầu di chuyển của hành khách giữa hai khu vực. Trên trang này, hành khách có thể tra cứu lịch trình, giá vé, dòng xe, điểm đón, điểm trả và các quy định áp dụng trước khi lựa chọn chuyến phù hợp.`;
                document.querySelector('#route-schedule-summary').innerHTML = `Trong ngày <strong>${dateLabel}</strong>, FUTA Hà Sơn có <strong>17 chuyến</strong> từ Hà Nội đi Nghệ An. Chuyến đầu tiên khởi hành lúc <strong>06:15</strong> và chuyến cuối cùng khởi hành lúc <strong>23:52</strong>.`;
                document.querySelector('#route-schedule-detail').innerHTML = `Tuyến Hà Nội – Nghệ An có quãng đường khoảng <strong>290 Km</strong>, thời gian di chuyển dự kiến khoảng <strong>5,5 Tiếng</strong>. Thời gian thực tế có thể thay đổi tùy điểm đón, điểm trả và tình hình giao thông trên hành trình.`;
                document.querySelector('#route-fare-range').textContent = '330.000đ – 700.000đ';
                document.querySelector('#route-total-trips').textContent = '17 chuyến';
                document.querySelector('#route-fare-details').hidden = false;
                document.querySelector('#route-fare-title').textContent = `Giá Vé Xe FUTA Hà Sơn Từ ${origin} Đi ${destination}`;
                document.querySelector('#route-fare-description').innerHTML = `Trong <strong>ngày ${dateLabel}</strong>, giá vé xe FUTA Hà Sơn tuyến Hà Nội – Nghệ An dao động từ <strong>330.000đ</strong> đến <strong>700.000đ</strong>. Giá cụ thể phụ thuộc vào chuyến và dòng xe hành khách lựa chọn tại thời điểm đặt vé.`;
                document.querySelector('#route-fare-note').textContent = 'Giá vé có thể thay đổi theo thời điểm hoặc chính sách khai thác. Hành khách nên kiểm tra giá đang hiển thị tại chuyến muốn đặt trước khi hoàn tất thanh toán.';
                document.querySelector('#route-vehicle-details').hidden = false;
                document.querySelector('#route-vehicles-title').textContent = `Các Dòng Xe FUTA Hà Sơn Chạy Tuyến ${origin} – ${destination}`;
                document.querySelector('#route-vehicles-intro').textContent = `Các dòng xe đang được FUTA Hà Sơn khai thác trên tuyến ${origin} – ${destination}:`;
                document.querySelector('#route-vehicles-list').innerHTML = '<p><strong>Limousine 34 Giường</strong> (1 tuyến - 12 chuyến/ngày)</p><p><strong>Limousine 24 Cabin</strong> (1 tuyến - 5 chuyến/ngày)</p>';
                document.querySelector('#route-pickup-details').hidden = false;
                document.querySelector('#route-pickup-intro').textContent = `Hành khách có thể lựa chọn điểm đón phù hợp khi đặt vé xe FUTA Hà Sơn từ ${origin} đi ${destination}.`;
                document.querySelector('#route-dropoff-details').hidden = false;
                document.querySelector('#route-dropoff-intro').textContent = `Danh sách các điểm trả khách của FUTA Hà Sơn tại ${destination} được hiển thị dưới đây. Hành khách nên kiểm tra điểm trả phù hợp trước khi hoàn tất đặt vé.`;
                document.querySelector('#route-rules-details').hidden = false;
                document.querySelector('#route-booking-guide').hidden = false;
                document.querySelector('#route-booking-guide-title').textContent = `Cách Đặt Vé Xe FUTA Hà Sơn Tuyến ${origin} – ${destination}`;
                document.querySelector('#route-faq-details').hidden = false;
            }
        }
        originButton.addEventListener('click', () => originMenu.hidden ? openResultMenu(originMenu) : closeResultMenus());
        destinationButton.addEventListener('click', () => destinationMenu.hidden ? openResultMenu(destinationMenu) : closeResultMenus());
        [originMenu, destinationMenu].forEach((menu) => menu.addEventListener('click', (event) => {
            const option = event.target.closest('[role="option"]');
            if (!option) return;
            updateResultPicker(menu, option.dataset.value);
            closeResultMenus();
            if (menu === originMenu) {
                syncResultDestinations();
                openResultMenu(destinationMenu);
            }
        }));
        document.querySelector('#results-swap').addEventListener('click', () => {
            const oldOrigin = originValue.value;
            const oldDestination = destinationValue.value;
            originValue.value = oldDestination;
            document.querySelector('#result-origin').textContent = oldDestination || 'Chọn điểm đi';
            syncResultDestinations();
            if (oldOrigin && (destinationsByOrigin.get(oldDestination) || resultOrigins).includes(oldOrigin)) {
                destinationValue.value = oldOrigin;
                document.querySelector('#result-destination').textContent = oldOrigin;
            }
        });
        document.querySelector('#results-search-form').addEventListener('submit', (event) => {
            event.preventDefault();
            const allowed = destinationsByOrigin.get(originValue.value);
            if (!originValue.value || !destinationValue.value || !departureDateInput.value || (allowed && !allowed.includes(destinationValue.value))) {
                if (!originValue.value) openResultMenu(originMenu);
                else if (!destinationValue.value || (allowed && !allowed.includes(destinationValue.value))) openResultMenu(destinationMenu);
                else departureDateInput.focus();
                return;
            }
            const routeSlug = (value) => value.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().replace(/\u0111/g, 'd').trim().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
            const resultsUrl = new URL(<?php echo wp_json_encode( home_url('/ve-xe/') ); ?> + routeSlug(originValue.value) + '-' + routeSlug(destinationValue.value), window.location.href);
            resultsUrl.searchParams.set('ngay', departureDateInput.value);
            window.location.assign(resultsUrl.href);
        });
        document.addEventListener('click', (event) => {
            if (!originField.contains(event.target) && !destinationField.contains(event.target) && !originMenu.contains(event.target) && !destinationMenu.contains(event.target) && !event.target.closest('#results-swap')) closeResultMenus();
        });
        window.addEventListener('resize', () => [originMenu, destinationMenu].forEach((menu) => {
            if (!menu.hidden) positionResultMenu(menu);
        }));
        document.querySelectorAll('.ticket-type-card__image-track').forEach((track) => {
            let scrollFrame = 0;
            let startX = 0;
            let startScroll = 0;
            let dragged = false;
            track.addEventListener('pointerdown', (event) => {
                cancelAnimationFrame(scrollFrame);
                if (event.pointerType !== 'mouse' || event.button !== 0) return;
                startX = event.clientX;
                startScroll = track.scrollLeft;
                dragged = false;
                track.setPointerCapture(event.pointerId);
            });
            track.addEventListener('wheel', () => cancelAnimationFrame(scrollFrame), { passive: true });
            track.addEventListener('pointermove', (event) => {
                if (!track.hasPointerCapture(event.pointerId) || event.buttons !== 1) return;
                const distance = event.clientX - startX;
                if (Math.abs(distance) > 4) dragged = true;
                if (dragged) track.scrollLeft = startScroll - distance;
            });
            track.addEventListener('pointerup', () => { dragged = false; });
            track.addEventListener('pointercancel', () => { dragged = false; });
            const dots = track.closest('.ticket-type-card__gallery').querySelectorAll('.ticket-type-card__dots button');
            const updateDots = () => {
                const atEnd = track.scrollLeft >= track.scrollWidth - track.clientWidth - 4;
                dots.forEach((dot, index) => {
                    const active = (index === 1) === atEnd;
                    dot.classList.toggle('is-active', active);
                    dot.setAttribute('aria-current', String(active));
                });
            };
            const animateTo = (target) => {
                cancelAnimationFrame(scrollFrame);
                const from = track.scrollLeft;
                const to = Math.max(0, Math.min(target, track.scrollWidth - track.clientWidth));
                const start = performance.now();
                const duration = 650;
                const step = (now) => {
                    const progress = Math.min(1, (now - start) / duration);
                    const eased = 1 - Math.pow(1 - progress, 3);
                    track.scrollLeft = from + (to - from) * eased;
                    if (progress < 1) scrollFrame = requestAnimationFrame(step);
                };
                scrollFrame = requestAnimationFrame(step);
            };
            track.addEventListener('scroll', updateDots, { passive: true });
            dots.forEach((dot, index) => dot.addEventListener('click', () => {
                animateTo(index === 0 ? 0 : track.scrollWidth);
            }));
            updateDots();
        });
        const createSeatCells = (rows) => rows.flat().map((seat) => seat
            ? `<span class="ticket-seat-map__seat">${seat}</span>`
            : '<span class="ticket-seat-map__empty" aria-hidden="true"></span>').join('');
        const createCabinSeats = (prefix) => Array.from({ length: 12 }, (_, index) => {
            const number = index + 1;
            const type = number >= 11 ? 'small' : prefix === 'A' && number >= 3 && number <= 6 ? 'double' : 'single';
            return `<span class="ticket-seat-map__seat ticket-seat-map__seat--${type}">${prefix}${number}</span>`;
        }).join('');
        const renderSeatMap = (vehicle) => {
            const is34 = vehicle === '34';
            const lowerRows = is34
                ? [['C1-1', '', 'A1-1'], ['C1-2', 'B1-1', 'A1-2'], ['C1-3', 'B1-2', 'A1-3'], ['C1-4', 'B1-3', 'A1-4'], ['C1-5', 'B1-4', 'A1-5'], ['C1-6', 'B1-5', 'A1-6']]
                : [['A1-1', 'B1-1'], ['A1-2', 'B1-2'], ['A1-3', 'B1-3'], ['A1-4', 'B1-4'], ['A1-5', 'B1-5'], ['A1-6', 'B1-6']];
            const upperRows = is34
                ? [['C2-1', '', 'A2-1'], ['C2-2', 'B2-1', 'A2-2'], ['C2-3', 'B2-2', 'A2-3'], ['C2-4', 'B2-3', 'A2-4'], ['C2-5', 'B2-4', 'A2-5'], ['C2-6', 'B2-5', 'A2-6']]
                : [['A2-1', 'B2-1'], ['A2-2', 'B2-2'], ['A2-3', 'B2-3'], ['A2-4', 'B2-4'], ['A2-5', 'B2-5'], ['A2-6', 'B2-6']];
            const title = is34 ? 'Limousine 34 Giường' : 'Limousine 24 Cabin';
            if (!is34) return `<div class="ticket-seat-map ticket-seat-map--24"><h3>${title}</h3><div class="ticket-seat-map__legend"><span><i class="ticket-seat-map__seat--double"></i>Giường đôi</span><span><i class="ticket-seat-map__seat--single"></i>Giường đơn</span><span><i class="ticket-seat-map__seat--small"></i>Giường nhỏ</span></div><div class="ticket-seat-map__levels"><section class="ticket-seat-map__level"><h4>Tầng dưới</h4><div class="ticket-seat-map__seats">${createCabinSeats('A')}</div></section><section class="ticket-seat-map__level"><h4>Tầng trên</h4><div class="ticket-seat-map__seats">${createCabinSeats('B')}</div></section></div></div>`;
            return `<div class="ticket-seat-map ${is34 ? '' : 'ticket-seat-map--24'}"><h3>${title}</h3><div class="ticket-seat-map__levels"><section class="ticket-seat-map__level"><h4>Tầng dưới</h4><div class="ticket-seat-map__seats">${createSeatCells(lowerRows)}</div></section><section class="ticket-seat-map__level"><h4>Tầng trên</h4><div class="ticket-seat-map__seats">${createSeatCells(upperRows)}</div></section></div></div>`;
        };
        const homepageReviews = [
            { name: 'Nguyễn Thị Giang', avatar: 'TG', text: 'Hôm nay em ra trễ có 15–20 phút mà xe vẫn chờ 😭 Em thật sự rất xin lỗi và cảm ơn nhà xe vì vẫn đợi em ❤️' },
            { name: 'Kim Korean', avatar: 'KK', text: '무료식사 제공이 아주아주좋음 셔틀버스도 잘되어있음' },
            { name: 'HẢI ANH', avatar: 'HA', text: 'Xe đúng giờ, đi an toàn, mọi thứ nhìn chung đều oke trừ điểm là chỗ nằm hơi bé chút thui ạ' },
            { name: 'QUYÊN LÊ', avatar: '🌼', text: 'Lái xe siêu thân thiện, đi xe thoải mái, phục vụ tốt ❤️' }
        ];
        const renderReviews = (vehicle, offset = 0) => {
            const title = vehicle === '34' ? 'Limousine 34 Giường' : 'Limousine 24 Cabin';
            const cards = homepageReviews.map((_, index) => homepageReviews[(index + offset) % homepageReviews.length]).map((review) => `<article class="ticket-review-card"><div class="ticket-review-card__heading"><strong>${review.name}</strong><span class="ticket-review-card__stars" aria-label="5 trên 5 sao">★★★★★</span></div><p>${review.text}</p></article>`).join('');
            return `<div class="ticket-reviews"><h3>Đánh giá ${title} <span>(5 đánh giá)</span></h3><div class="ticket-reviews__grid">${cards}</div><div class="ticket-reviews__controls"><button type="button" data-review-dir="prev" aria-label="Đánh giá trước" ${offset === 0 ? 'disabled' : ''}>‹</button><button type="button" data-review-dir="next" aria-label="Đánh giá tiếp theo">›</button></div></div>`;
        };
        document.querySelectorAll('.ticket-type-card__description').forEach((panel) => panel.addEventListener('click', (event) => {
            const control = event.target.closest('[data-review-dir]');
            if (!control) return;
            const card = panel.closest('.ticket-type-card');
            const direction = control.dataset.reviewDir === 'next' ? 1 : -1;
            const offset = (Number(card.dataset.reviewOffset || 0) + direction + homepageReviews.length) % homepageReviews.length;
            card.dataset.reviewOffset = String(offset);
            panel.innerHTML = renderReviews(card.dataset.vehicle, offset);
        }));
        document.querySelectorAll('.ticket-route-faq__item button').forEach((button) => button.addEventListener('click', () => {
            const expanded = button.getAttribute('aria-expanded') === 'true';
            button.setAttribute('aria-expanded', String(!expanded));
            document.getElementById(button.getAttribute('aria-controls')).hidden = expanded;
        }));
        document.querySelectorAll('.ticket-type-card__tabs button').forEach((button) => {
            button.addEventListener('click', () => {
                const tabs = button.closest('.ticket-type-card__tabs');
                const card = button.closest('.ticket-type-card');
                const gallery = card.querySelector('.ticket-type-card__gallery');
                const description = card.querySelector('.ticket-type-card__description');
                tabs.querySelectorAll('button').forEach((tab) => {
                    const active = tab === button;
                    tab.classList.toggle('is-active', active);
                    tab.setAttribute('aria-selected', String(active));
                });
                const descriptions = {
                    policy: '<details class="ticket-policy-item" open><summary>Hủy Vé</summary><div class="ticket-policy-item__body"><p><strong>1. Đối với ngày thường</strong><br>- Trước 2 tiếng so với giờ khởi hành: phí hủy 0%<br>- Từ 1-2 tiếng so với giờ khởi hành: phí hủy 30%<br>- Trong vòng 1 tiếng so với giờ khởi hành: không hoàn lại tiền</p><p><strong>2. Đối với ngày Lễ, Tết</strong><br>- Trước 8 tiếng so với giờ khởi hành: phí hủy 0%<br>- Trong vòng 8 tiếng so với giờ khởi hành: không hoàn lại tiền</p></div></details><details class="ticket-policy-item"><summary>Trẻ Em</summary><div class="ticket-policy-item__body"><p><strong>1. Đối với dòng xe 34 giường</strong><br>- Dưới 1m05: Miễn Phí (nằm chung giường với người lớn)<br>- Từ 1m06 - 1m32: Nằm giường riêng và giá vé ưu đãi (tối thiểu không thấp hơn giá mở cửa)<br>- Trên 1m32: Nằm giường riêng và tính vé như người lớn</p><p><strong>2. Đối với dòng xe 24 Cabin</strong><br>- Dưới 1m05: Miễn Phí (nằm chung giường với người lớn)<br>- Từ 1m06 trở lên: Nằm giường riêng và tính vé như người lớn</p><p><strong>3. Đối với riêng tuyến Đà Nẵng</strong><br>- Trẻ em bất kể độ tuổi (kể cả trẻ sơ sinh) tính vé như 01 hành khách</p></div></details><details class="ticket-policy-item"><summary>Hành Lý</summary><div class="ticket-policy-item__body"><p><strong>- Trọng lượng tối đa 20kg/hành khách<br>- Kích thước tối đa 30 x 40 x 60cm</strong></p></div></details>',
                    reviews: ''
                };
                const showImages = button.dataset.tab === 'images';
                gallery.hidden = !showImages;
                description.hidden = showImages;
                if (!showImages) {
                    description.classList.toggle('is-policy', button.dataset.tab === 'policy');
                    description.classList.toggle('is-seat-map', button.dataset.tab === 'seats');
                    description.classList.toggle('is-reviews', button.dataset.tab === 'reviews');
                    if (button.dataset.tab === 'policy') description.innerHTML = descriptions.policy;
                    else if (button.dataset.tab === 'seats') description.innerHTML = renderSeatMap(card.dataset.vehicle);
                    else if (button.dataset.tab === 'reviews') description.innerHTML = renderReviews(card.dataset.vehicle, Number(card.dataset.reviewOffset || 0));
                    else description.textContent = descriptions[button.dataset.tab];
                }
            });
        });
        const bookingRulesModal = document.querySelector('#booking-rules-modal');
        let lastBookingTrigger = null;
        let returnToPassengerAfterRules = false;
        const closeBookingRules = () => {
            bookingRulesModal.hidden = true;
            bookingRulesModal.classList.remove('is-passenger-details');
            document.body.classList.remove('booking-rules-open');
            if (returnToPassengerAfterRules) {
                returnToPassengerAfterRules = false;
                bookingPassengerModal.hidden = false;
                bookingPassengerModal.querySelector('.booking-passenger-modal__dialog').focus();
            } else {
                lastBookingTrigger?.focus();
            }
        };
        document.querySelectorAll('[data-open-booking-rules]').forEach((button) => button.addEventListener('click', () => {
            lastBookingTrigger = button;
            bookingRulesModal.hidden = false;
            document.body.classList.add('booking-rules-open');
            bookingRulesModal.querySelector('.booking-rules-modal__close').focus();
        }));
        bookingRulesModal.querySelectorAll('[data-close-booking-rules]').forEach((button) => button.addEventListener('click', closeBookingRules));
        const bookingDateModal = document.querySelector('#booking-date-modal');
        const bookingConfirmationModal = document.querySelector('#booking-confirmation-modal');
        const bookingDepartureModal = document.querySelector('#booking-departure-modal');
        const bookingPassengerModal = document.querySelector('#booking-passenger-modal');
        const bookingPrivacyModal = document.querySelector('#booking-privacy-modal');
        const bookingPointsPreview = document.querySelector('#booking-points-preview');
        let pointsPreviewTrigger = null;
        const calendarDays = document.querySelector('#booking-calendar-days');
        const calendarMonthLabel = document.querySelector('#booking-calendar-month');
        const calendarPrev = document.querySelector('#booking-calendar-prev');
        const calendarNext = document.querySelector('#booking-calendar-next');
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        let calendarMonth = new Date(today.getFullYear(), today.getMonth(), 1);
        const toIsoDate = (date) => `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}-${String(date.getDate()).padStart(2, '0')}`;
        let stagedBookingDate = departureDateInput.value || toIsoDate(today);
        let selectedDepartureTime = '';
        const departureTimesByVehicle = {
            '34': ['06:15', '08:00', '10:30', '12:40', '13:00', '14:30', '16:00', '17:30', '19:30', '22:20', '23:50', '23:52'],
            '24': ['11:40', '14:30', '17:30', '20:30', '23:48']
        };
        if (toRouteSlug(origin) === 'ha-noi' && ['hue', 'da-nang'].includes(toRouteSlug(destination))) {
            departureTimesByVehicle['34'] = ['17:30', '17:32'];
            departureTimesByVehicle['24'] = ['19:30', '19:32'];
        }
        const isHanoiBaoHaBookingRoute = toRouteSlug(origin) === 'ha-noi' && toRouteSlug(destination) === 'bao-ha';
        if (isHanoiBaoHaBookingRoute) {
            departureTimesByVehicle['34'] = ['05:00', '23:00'];
            departureTimesByVehicle['24'] = [];
        }
        const pickupTimeByName = new Map([
            ['Văn Phòng Nguyễn Hoàng', '04:00'],
            ['Bến Xe Mỹ Đình', '04:15'],
            ['Bến Xe Gia Lâm', '04:15'],
            ['Văn Phòng Trần Nhật Duật', '04:25'],
            ['Tòa Nhà Sông Đà', '04:25'],
            ['Trung Tâm Hội Nghị Quốc Gia', '04:35'],
            ['Bệnh Viện 108', '04:35'],
            ['Bệnh Viện Việt Đức', '04:45'],
            ['Công Ty Thuốc Lá Thăng Long', '04:45'],
            ['Trạm Y Tế Phường Thượng Đình', '04:50'],
            ['Công Viên Thống Nhất', '04:55'],
            ['Đại Học Y Hà Nội', '05:00'],
            ['Đại Học Kinh Tế Quốc Dân (TDN)', '05:05'],
            ['Bệnh viện Bạch Mai', '05:15'],
            ['Bệnh Viện K, Tân Triều', '05:15'],
            ['Văn Phòng Giải Phóng', '05:25'],
            ['HH2A Linh Đàm', '05:30'],
            ['Bến Xe Giáp Bát', '05:35'],
            ['Bến Xe Nước Ngầm', '06:15'],
            ['Nút Giao Vạn Điểm, Thường Tín', '06:40'],
            ['Trạm Nghỉ Con Dê Vàng', '07:40']
        ]);
        const pickupTimesByDeparture = new Map([
            ['06:15', pickupTimeByName],
            ['08:00', new Map([
                ['Văn Phòng Nguyễn Hoàng', '05:45'],
                ['Bến Xe Mỹ Đình', '06:00'],
                ['Bến Xe Gia Lâm', '06:00'],
                ['Văn Phòng Trần Nhật Duật', '06:10'],
                ['Tòa Nhà Sông Đà', '06:10'],
                ['Trung Tâm Hội Nghị Quốc Gia', '06:20'],
                ['Bệnh Viện 108', '06:20'],
                ['Bệnh Viện Việt Đức', '06:30'],
                ['Công Ty Thuốc Lá Thăng Long', '06:30'],
                ['Trạm Y Tế Phường Thượng Đình', '06:35'],
                ['Công Viên Thống Nhất', '06:40'],
                ['Đại Học Y Hà Nội', '06:45'],
                ['Đại Học Kinh Tế Quốc Dân (TDN)', '06:50'],
                ['Bệnh viện Bạch Mai', '07:00'],
                ['Bệnh Viện K, Tân Triều', '07:00'],
                ['Văn Phòng Giải Phóng', '07:10'],
                ['HH2A Linh Đàm', '07:15'],
                ['Bến Xe Giáp Bát', '07:20'],
                ['Bến Xe Nước Ngầm', '08:00'],
                ['Trạm Nghỉ Con Dê Vàng', '08:00'],
                ['Nút Giao Vạn Điểm, Thường Tín', '08:25']
            ])],
            ['10:30', new Map([
                ['Sân Bay Nội Bài, Cột 14, Ga Quốc Tế', '07:30'],
                ['Sân Bay Nội Bài, Sảnh E1, Ga Nội Địa', '07:30'],
                ['Buýt Bầu, Kim Chung', '07:50'],
                ['Trường Đại Học Mỏ', '07:55'],
                ['Công Viên Hòa Bình', '08:05'],
                ['Văn Phòng Nguyễn Hoàng', '08:15'],
                ['Bến Xe Mỹ Đình', '08:30'],
                ['Bến Xe Gia Lâm', '08:30'],
                ['Văn Phòng Trần Nhật Duật', '08:40'],
                ['Tòa Nhà Sông Đà', '08:40'],
                ['Trung Tâm Hội Nghị Quốc Gia', '08:50'],
                ['Bệnh Viện 108', '08:50'],
                ['Bệnh Viện Việt Đức', '09:00'],
                ['Công Ty Thuốc Lá Thăng Long', '09:00'],
                ['Trạm Y Tế Phường Thượng Đình', '09:05'],
                ['Công Viên Thống Nhất', '09:10'],
                ['Đại Học Y Hà Nội', '09:15'],
                ['Đại Học Kinh Tế Quốc Dân (TDN)', '09:20'],
                ['Bệnh viện Bạch Mai', '09:30'],
                ['Bệnh Viện K, Tân Triều', '09:30'],
                ['Văn Phòng Giải Phóng', '09:40'],
                ['HH2A Linh Đàm', '09:45'],
                ['Bến Xe Giáp Bát', '09:50'],
                ['Bến Xe Nước Ngầm', '10:30'],
                ['Nút Giao Vạn Điểm, Thường Tín', '10:55'],
                ['Trạm Nghỉ Con Dê Vàng', '11:55']
            ])],
            ['12:40', new Map([
                ['Văn Phòng Nguyễn Hoàng', '10:25'],
                ['Bến Xe Mỹ Đình', '10:40'],
                ['Bến Xe Gia Lâm', '10:40'],
                ['Văn Phòng Trần Nhật Duật', '10:50'],
                ['Tòa Nhà Sông Đà', '10:50'],
                ['Trung Tâm Hội Nghị Quốc Gia', '11:00'],
                ['Bệnh Viện 108', '11:00'],
                ['Bệnh Viện Việt Đức', '11:10'],
                ['Công Ty Thuốc Lá Thăng Long', '11:10'],
                ['Trạm Y Tế Phường Thượng Đình', '11:15'],
                ['Công Viên Thống Nhất', '11:20'],
                ['Đại Học Y Hà Nội', '11:25'],
                ['Đại Học Kinh Tế Quốc Dân (TDN)', '11:30'],
                ['Bệnh viện Bạch Mai', '11:40'],
                ['Bệnh Viện K, Tân Triều', '11:40'],
                ['Văn Phòng Giải Phóng', '11:50'],
                ['HH2A Linh Đàm', '11:55'],
                ['Bến Xe Giáp Bát', '12:00'],
                ['Bến Xe Nước Ngầm', '12:40'],
                ['Nút Giao Vạn Điểm, Thường Tín', '13:05'],
                ['Trạm Nghỉ Con Dê Vàng', '14:05']
            ])],
            ['13:00', new Map([
                ['Văn Phòng Nguyễn Hoàng', '10:45'],
                ['Bến Xe Mỹ Đình', '11:00'],
                ['Bến Xe Gia Lâm', '11:00'],
                ['Văn Phòng Trần Nhật Duật', '11:10'],
                ['Tòa Nhà Sông Đà', '11:10'],
                ['Trung Tâm Hội Nghị Quốc Gia', '11:20'],
                ['Bệnh Viện 108', '11:20'],
                ['Bệnh Viện Việt Đức', '11:30'],
                ['Công Ty Thuốc Lá Thăng Long', '11:30'],
                ['Trạm Y Tế Phường Thượng Đình', '11:35'],
                ['Công Viên Thống Nhất', '11:40'],
                ['Đại Học Y Hà Nội', '11:45'],
                ['Đại Học Kinh Tế Quốc Dân (TDN)', '11:50'],
                ['Bệnh viện Bạch Mai', '12:00'],
                ['Bệnh Viện K, Tân Triều', '12:00'],
                ['Văn Phòng Giải Phóng', '12:10'],
                ['HH2A Linh Đàm', '12:15'],
                ['Bến Xe Giáp Bát', '12:20'],
                ['Bến Xe Nước Ngầm', '13:00'],
                ['Nút Giao Vạn Điểm, Thường Tín', '13:25'],
                ['Trạm Nghỉ Con Dê Vàng', '14:25']
            ])],
            ['14:30', new Map([
                ['Sân Bay Nội Bài, Cột 14, Ga Quốc Tế', '11:30'],
                ['Sân Bay Nội Bài, Sảnh E1, Ga Nội Địa', '11:30'],
                ['Buýt Bầu, Kim Chung', '11:50'],
                ['Trường Đại Học Mỏ', '11:55'],
                ['Công Viên Hòa Bình', '12:05'],
                ['Văn Phòng Nguyễn Hoàng', '12:15'],
                ['Bến Xe Mỹ Đình', '12:30'],
                ['Bến Xe Gia Lâm', '12:30'],
                ['Văn Phòng Trần Nhật Duật', '12:40'],
                ['Tòa Nhà Sông Đà', '12:40'],
                ['Trung Tâm Hội Nghị Quốc Gia', '12:50'],
                ['Bệnh Viện 108', '12:50'],
                ['Bệnh Viện Việt Đức', '13:00'],
                ['Công Ty Thuốc Lá Thăng Long', '13:00'],
                ['Trạm Y Tế Phường Thượng Đình', '13:05'],
                ['Công Viên Thống Nhất', '13:10'],
                ['Đại Học Y Hà Nội', '13:15'],
                ['Đại Học Kinh Tế Quốc Dân (TDN)', '13:20'],
                ['Bệnh viện Bạch Mai', '13:30'],
                ['Bệnh Viện K, Tân Triều', '13:30'],
                ['Văn Phòng Giải Phóng', '13:40'],
                ['HH2A Linh Đàm', '13:45'],
                ['Bến Xe Giáp Bát', '13:50'],
                ['Bến Xe Nước Ngầm', '14:30'],
                ['Nút Giao Vạn Điểm, Thường Tín', '14:55'],
                ['Trạm Nghỉ Con Dê Vàng', '15:55']
            ])]
        ]);
        const pickupOrderByDeparture = new Map([
            ['10:30', ['Sân Bay Nội Bài, Cột 14, Ga Quốc Tế', 'Sân Bay Nội Bài, Sảnh E1, Ga Nội Địa', 'Buýt Bầu, Kim Chung', 'Trường Đại Học Mỏ', 'Công Viên Hòa Bình', 'Văn Phòng Nguyễn Hoàng', 'Bến Xe Mỹ Đình', 'Bến Xe Gia Lâm', 'Văn Phòng Trần Nhật Duật', 'Tòa Nhà Sông Đà', 'Trung Tâm Hội Nghị Quốc Gia', 'Bệnh Viện 108', 'Bệnh Viện Việt Đức', 'Công Ty Thuốc Lá Thăng Long', 'Trạm Y Tế Phường Thượng Đình', 'Công Viên Thống Nhất', 'Đại Học Y Hà Nội', 'Đại Học Kinh Tế Quốc Dân (TDN)', 'Bệnh viện Bạch Mai', 'Bệnh Viện K, Tân Triều', 'Văn Phòng Giải Phóng', 'HH2A Linh Đàm', 'Bến Xe Giáp Bát', 'Bến Xe Nước Ngầm', 'Nút Giao Vạn Điểm, Thường Tín', 'Trạm Nghỉ Con Dê Vàng']],
            ['14:30', ['Sân Bay Nội Bài, Cột 14, Ga Quốc Tế', 'Sân Bay Nội Bài, Sảnh E1, Ga Nội Địa', 'Buýt Bầu, Kim Chung', 'Trường Đại Học Mỏ', 'Công Viên Hòa Bình', 'Văn Phòng Nguyễn Hoàng', 'Bến Xe Mỹ Đình', 'Bến Xe Gia Lâm', 'Văn Phòng Trần Nhật Duật', 'Tòa Nhà Sông Đà', 'Trung Tâm Hội Nghị Quốc Gia', 'Bệnh Viện 108', 'Bệnh Viện Việt Đức', 'Công Ty Thuốc Lá Thăng Long', 'Trạm Y Tế Phường Thượng Đình', 'Công Viên Thống Nhất', 'Đại Học Y Hà Nội', 'Đại Học Kinh Tế Quốc Dân (TDN)', 'Bệnh viện Bạch Mai', 'Bệnh Viện K, Tân Triều', 'Văn Phòng Giải Phóng', 'HH2A Linh Đàm', 'Bến Xe Giáp Bát', 'Bến Xe Nước Ngầm', 'Nút Giao Vạn Điểm, Thường Tín', 'Trạm Nghỉ Con Dê Vàng']]
        ]);
        const pickupTypeByName = new Map([
            ['Bến Xe Nước Ngầm', 'Xuất bến'],
            ['Nút Giao Vạn Điểm, Thường Tín', 'Dọc đường'],
            ['Trạm Nghỉ Con Dê Vàng', 'Dọc đường']
        ]);
        const dropoffTimeByName = new Map([
            ['Nút Giao Quỳnh Vinh', '09:55'],
            ['Nút Giao Quỳnh Mỹ, Quỳnh Lưu', '10:05'],
            ['Văn phòng Nút Giao Diễn Cát - Diễn Châu', '10:15'],
            ['Nút Giao Nghi Đồng', '10:25'],
            ['Diễn Châu', '10:35'],
            ['Bến Xe Bắc Vinh', '10:45'],
            ['Trung chuyển tận nơi', '11:35'],
            ['Thị Xã Cửa Lò', '11:45']
        ]);
        const dropoffTimesByDeparture = new Map([
            ['06:15', dropoffTimeByName],
            ['08:00', new Map([
                ['Nút Giao Quỳnh Vinh', '11:40'],
                ['Nút Giao Quỳnh Mỹ, Quỳnh Lưu', '11:50'],
                ['Văn phòng Nút Giao Diễn Cát - Diễn Châu', '12:00'],
                ['Nút Giao Nghi Đồng', '12:10'],
                ['Diễn Châu', '12:20'],
                ['Bến Xe Bắc Vinh', '12:30'],
                ['Trung chuyển tận nơi', '13:20'],
                ['Thị Xã Cửa Lò', '13:30']
            ])],
            ['10:30', new Map([
                ['Nút Giao Quỳnh Vinh', '14:10'],
                ['Nút Giao Quỳnh Mỹ, Quỳnh Lưu', '14:20'],
                ['Văn phòng Nút Giao Diễn Cát - Diễn Châu', '14:30'],
                ['Nút Giao Nghi Đồng', '14:40'],
                ['Diễn Châu', '14:50'],
                ['Bến Xe Bắc Vinh', '15:00'],
                ['Trung chuyển tận nơi', '15:50'],
                ['Thị Xã Cửa Lò', '16:00']
            ])],
            ['12:40', new Map([
                ['Nút Giao Quỳnh Vinh', '16:20'],
                ['Nút Giao Quỳnh Mỹ, Quỳnh Lưu', '16:30'],
                ['Văn phòng Nút Giao Diễn Cát - Diễn Châu', '16:40'],
                ['Nút Giao Nghi Đồng', '16:50'],
                ['Diễn Châu', '17:00'],
                ['Bến Xe Bắc Vinh', '17:10'],
                ['Trung chuyển tận nơi', '18:00'],
                ['Thị Xã Cửa Lò', '18:10']
            ])],
            ['13:00', new Map([
                ['Nút Giao Quỳnh Vinh', '16:40'],
                ['Nút Giao Quỳnh Mỹ, Quỳnh Lưu', '16:50'],
                ['Văn phòng Nút Giao Diễn Cát - Diễn Châu', '17:00'],
                ['Nút Giao Nghi Đồng', '17:10'],
                ['Diễn Châu', '17:20'],
                ['Bến Xe Bắc Vinh', '17:30'],
                ['Trung chuyển tận nơi', '18:20'],
                ['Thị Xã Cửa Lò', '18:30']
            ])],
            ['14:30', new Map([
                ['Nút Giao Quỳnh Vinh', '18:10'],
                ['Nút Giao Quỳnh Mỹ, Quỳnh Lưu', '18:20'],
                ['Văn phòng Nút Giao Diễn Cát - Diễn Châu', '18:30'],
                ['Nút Giao Nghi Đồng', '18:40'],
                ['Diễn Châu', '18:50'],
                ['Bến Xe Bắc Vinh', '19:00'],
                ['Trung chuyển tận nơi', '19:50'],
                ['Thị Xã Cửa Lò', '20:00']
            ])]
        ]);
        const isHanoiHueBookingRoute = toRouteSlug(originValue.value) === 'ha-noi' && toRouteSlug(destinationValue.value) === 'hue';
        const isHanoiDaNangBookingRoute = toRouteSlug(originValue.value) === 'ha-noi' && toRouteSlug(destinationValue.value) === 'da-nang';
        const hueDropoffStops = [
            ['Bưu Điện Phong Điền', '03:45'],
            ['Văn Phòng Tứ Hạ', '04:05'],
            ['Trạm Thu Phí Phú Bài', '04:30'],
            ['Trung chuyển tận nơi', '04:50'],
            ['Bưu Điện Phú Lộc', '04:55'],
            ['Văn Phòng Phương Trang Phú Lộc', '05:15'],
            ['Bưu Điện Lăng Cô', '05:30']
        ];
        const addClockMinutes = (clock, minutes) => {
            const [hour, minute] = clock.split(':').map(Number);
            const total = (hour * 60 + minute + minutes) % (24 * 60);
            return `${String(Math.floor(total / 60)).padStart(2, '0')}:${String(total % 60).padStart(2, '0')}`;
        };
        const hueDropoffTimesByDeparture = new Map([[0, '17:30'], [2, '17:32'], [120, '19:30'], [122, '19:32']].map(([offset, departure]) => [departure, new Map(hueDropoffStops.map(([name, time]) => [name, addClockMinutes(time, offset)]))]));
        if (isHanoiHueBookingRoute) hueDropoffTimesByDeparture.forEach((times, departure) => dropoffTimesByDeparture.set(departure, times));
        const daNangDropoffNames = ['Trung chuyển tận nơi', 'Bến Xe Trung Tâm Đà Nẵng', 'Văn Phòng Nam Trân', 'Full Market', 'BIDV, 173A Nguyễn Văn Thoại', '123 Chu Huy Mân', '123 Hồ Nghinh', '522 Nguyễn Lương Bằng'];
        const daNangDropoffTimesByDeparture = new Map(['17:30', '17:32', '19:30', '19:32'].map((departure) => [departure, new Map(daNangDropoffNames.map((name) => [name, '']))]));
        if (isHanoiDaNangBookingRoute) daNangDropoffTimesByDeparture.forEach((times, departure) => dropoffTimesByDeparture.set(departure, times));
        const baoHaDropoffNames = ['Văn Phòng Bảo Hà'];
        const baoHaDropoffTimesByDeparture = new Map(['05:00', '23:00'].map((departure) => [departure, new Map(baoHaDropoffNames.map((name) => [name, '']))]));
        if (isHanoiBaoHaBookingRoute) baoHaDropoffTimesByDeparture.forEach((times, departure) => dropoffTimesByDeparture.set(departure, times));
        const dropoffTypeByName = new Map([
            ['Nút Giao Quỳnh Vinh', 'Dọc đường'],
            ['Nút Giao Quỳnh Mỹ, Quỳnh Lưu', 'Dọc đường'],
            ['Văn phòng Nút Giao Diễn Cát - Diễn Châu', 'Dọc đường'],
            ['Nút Giao Nghi Đồng', 'Dọc đường'],
            ['Diễn Châu', 'Trung chuyển'],
            ['Bến Xe Bắc Vinh', 'Điểm dừng cuối'],
            ['Trung chuyển tận nơi', 'Có giới hạn khu vực'],
            ['Thị Xã Cửa Lò', 'Trung chuyển']
        ]);
        const hueDropoffTypeByName = new Map([
            ['Bưu Điện Phong Điền', 'Dọc đường'],
            ['Văn Phòng Tứ Hạ', 'Điểm dừng cuối'],
            ['Trạm Thu Phí Phú Bài', 'Dọc đường'],
            ['Trung chuyển tận nơi', 'Có giới hạn khu vực'],
            ['Bưu Điện Phú Lộc', 'Dọc đường'],
            ['Văn Phòng Phương Trang Phú Lộc', 'Dọc đường'],
            ['Bưu Điện Lăng Cô', 'Dọc đường']
        ]);
        const daNangDropoffTypeByName = new Map([['Trung chuyển tận nơi', 'Có giới hạn khu vực']]);
        const renderPreviewPoints = (kind) => {
            const sourceSelector = kind === 'pickup' ? '#route-pickup-details .ticket-route-pickups > div' : '#route-dropoff-details .ticket-route-drops > div';
            let sourceItems = [...document.querySelectorAll(sourceSelector)];
            let pointTimes = new Map();
            if (kind === 'pickup') {
                const tripPickupTimes = (isHanoiHueBookingRoute || isHanoiDaNangBookingRoute || isHanoiBaoHaBookingRoute)
                    ? new Map(sourceItems.map((item) => [item.querySelector('strong')?.textContent.trim(), '']))
                    : pickupTimesByDeparture.get(selectedDepartureTime) || pickupTimeByName;
                pointTimes = tripPickupTimes;
                sourceItems = sourceItems.filter((item) => tripPickupTimes.has(item.querySelector('strong')?.textContent.trim()));
                const pickupOrder = pickupOrderByDeparture.get(selectedDepartureTime) || ['Văn Phòng Nguyễn Hoàng', 'Bến Xe Mỹ Đình', 'Bến Xe Gia Lâm', 'Văn Phòng Trần Nhật Duật', 'Tòa Nhà Sông Đà', 'Trung Tâm Hội Nghị Quốc Gia', 'Bệnh Viện 108', 'Bệnh Viện Việt Đức', 'Công Ty Thuốc Lá Thăng Long', 'Trạm Y Tế Phường Thượng Đình', 'Công Viên Thống Nhất', 'Đại Học Y Hà Nội', 'Đại Học Kinh Tế Quốc Dân (TDN)', 'Bệnh viện Bạch Mai', 'Bệnh Viện K, Tân Triều', 'Văn Phòng Giải Phóng', 'HH2A Linh Đàm', 'Bến Xe Giáp Bát', 'Bến Xe Nước Ngầm', 'Nút Giao Vạn Điểm, Thường Tín', 'Trạm Nghỉ Con Dê Vàng'];
                sourceItems.sort((a, b) => {
                    const aIndex = pickupOrder.indexOf(a.querySelector('strong')?.textContent.trim());
                    const bIndex = pickupOrder.indexOf(b.querySelector('strong')?.textContent.trim());
                    return (aIndex < 0 ? Number.MAX_SAFE_INTEGER : aIndex) - (bIndex < 0 ? Number.MAX_SAFE_INTEGER : bIndex);
                });
            } else {
                const tripDropoffTimes = dropoffTimesByDeparture.get(selectedDepartureTime) || dropoffTimeByName;
                pointTimes = tripDropoffTimes;
                sourceItems = sourceItems.filter((item) => tripDropoffTimes.has(item.querySelector('strong')?.textContent.trim()));
                const dropoffOrder = isHanoiHueBookingRoute ? hueDropoffStops.map(([name]) => name) : isHanoiDaNangBookingRoute ? daNangDropoffNames : isHanoiBaoHaBookingRoute ? baoHaDropoffNames : ['Nút Giao Quỳnh Vinh', 'Nút Giao Quỳnh Mỹ, Quỳnh Lưu', 'Văn phòng Nút Giao Diễn Cát - Diễn Châu', 'Nút Giao Nghi Đồng', 'Diễn Châu', 'Bến Xe Bắc Vinh', 'Trung chuyển tận nơi', 'Thị Xã Cửa Lò'];
                sourceItems.sort((a, b) => {
                    const aIndex = dropoffOrder.indexOf(a.querySelector('strong')?.textContent.trim());
                    const bIndex = dropoffOrder.indexOf(b.querySelector('strong')?.textContent.trim());
                    return (aIndex < 0 ? Number.MAX_SAFE_INTEGER : aIndex) - (bIndex < 0 ? Number.MAX_SAFE_INTEGER : bIndex);
                });
            }
            const list = document.querySelector('#booking-points-preview-list');
            list.replaceChildren(...sourceItems.map((source, index) => {
                const name = cleanPickupPointName(source.querySelector('strong')?.textContent || '');
                const address = source.querySelector('small')?.textContent.trim() || '';
                const item = document.createElement('article');
                item.className = 'booking-points-preview__item';
                const pointType = kind === 'pickup' ? pickupTypeByName.get(name) || 'Trung chuyển' : (isHanoiHueBookingRoute ? hueDropoffTypeByName : isHanoiDaNangBookingRoute ? daNangDropoffTypeByName : isHanoiBaoHaBookingRoute ? new Map() : dropoffTypeByName).get(name) || 'Dọc đường';
                if (kind === 'dropoff' && pointType === 'Có giới hạn khu vực') item.classList.add('is-service');
                const icon = document.createElement('span');
                icon.className = 'booking-points-preview__icon';
                icon.innerHTML = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg>';
                const copy = document.createElement('span');
                copy.className = 'booking-points-preview__copy';
                const title = document.createElement('span');
                if (kind === 'pickup' || pointTimes.has(name)) {
                    const time = pointTimes.get(name);
                    if (kind === 'pickup' && time) {
                        const timeNode = document.createElement('strong');
                        timeNode.className = 'booking-points-preview__time';
                        timeNode.textContent = `[${time}] `;
                        title.append(timeNode);
                    }
                    const nameNode = document.createElement('span');
                    nameNode.textContent = ` ${name} `;
                    const type = document.createElement('em');
                    type.className = pointType === 'Điểm dừng cuối' ? 'is-final' : pointType === 'Có giới hạn khu vực' ? 'is-highlight' : pointType === 'Trung chuyển' ? 'is-orange' : '';
                    if (pointType === 'Điểm dừng cuối') type.style.color = '#9747ff';
                    type.textContent = `(${pointType})`;
                    title.append(nameNode, type);
                } else {
                    const nameNode = document.createElement('span');
                    nameNode.textContent = name;
                    title.append(nameNode);
                }
                copy.append(title);
                if (address) {
                    const addressNode = document.createElement('small');
                    addressNode.textContent = address;
                    copy.append(addressNode);
                }
                item.append(icon, copy);
                return item;
            }));
        };
        const openPointsPreview = (kind, trigger) => {
            pointsPreviewTrigger = trigger;
            document.querySelectorAll('[data-points-tab]').forEach((tab) => {
                const active = tab.dataset.pointsTab === kind;
                tab.classList.toggle('is-active', active);
                tab.setAttribute('aria-selected', String(active));
            });
            renderPreviewPoints(kind);
            bookingPointsPreview.hidden = false;
            bookingPointsPreview.querySelector('.booking-points-preview__dialog').focus();
        };
        const closePointsPreview = () => {
            bookingPointsPreview.hidden = true;
            pointsPreviewTrigger?.focus();
        };
        let privacyTrigger = null;
        const openPrivacyPolicy = (trigger) => {
            privacyTrigger = trigger;
            bookingPrivacyModal.hidden = false;
            document.body.classList.add('booking-rules-open');
            bookingPrivacyModal.querySelector('.booking-privacy-modal__dialog').focus();
        };
        const closePrivacyPolicy = () => {
            bookingPrivacyModal.hidden = true;
            document.body.classList.remove('booking-rules-open');
            privacyTrigger?.focus();
        };
        const renderDepartureChoices = () => {
            const vehicle = lastBookingTrigger?.closest('.ticket-type-card')?.dataset.vehicle || '34';
            const times = departureTimesByVehicle[vehicle] || departureTimesByVehicle['34'];
            if (!times.includes(selectedDepartureTime)) selectedDepartureTime = times[0];
            const pickup = originValue.value === 'Hà Nội' ? 'Bến Xe Nước Ngầm' : `Bến xe ${originValue.value}`;
            const fare = document.querySelector(vehicle === '34' ? '#price-34' : '.ticket-type-card[data-vehicle="24"] .ticket-type-card__price strong')?.textContent || '330.000đ';
            const list = document.querySelector('#booking-departure-list');
            list.replaceChildren(...times.map((time) => {
                const row = document.createElement('article');
                row.className = `booking-departure-trip${time === selectedDepartureTime ? ' is-selected' : ''}`;
                row.setAttribute('role', 'option');
                row.setAttribute('aria-selected', String(time === selectedDepartureTime));
                const main = document.createElement('div');
                main.className = 'booking-departure-trip__main';
                const title = document.createElement('div');
                title.className = 'booking-departure-trip__title';
                const timeButton = document.createElement('button');
                timeButton.type = 'button';
                timeButton.className = 'booking-departure-trip__time';
                timeButton.textContent = time;
                const stopsButton = document.createElement('button');
                stopsButton.type = 'button';
                stopsButton.className = 'booking-departure-trip__stops';
                stopsButton.textContent = 'Xem điểm đón trả';
                stopsButton.addEventListener('click', (event) => {
                    selectedDepartureTime = time;
                    document.querySelector('#booking-selected-time').textContent = time;
                    document.querySelectorAll('.booking-departure-trip').forEach((trip) => {
                        const active = trip.querySelector('.booking-departure-trip__time')?.textContent === time;
                        trip.classList.toggle('is-selected', active);
                        trip.setAttribute('aria-selected', String(active));
                    });
                    openPointsPreview('pickup', event.currentTarget);
                });
                const fareTag = document.createElement('span');
                fareTag.className = 'booking-departure-trip__fare';
                fareTag.innerHTML = `<strong>${vehicle === '34' ? 'Giường Đơn' : 'Cabin Đơn'}</strong><b>${fare}</b>`;
                title.append(timeButton, stopsButton, fareTag);
                const pickupLabel = document.createElement('div');
                pickupLabel.className = 'booking-departure-trip__pickup';
                pickupLabel.innerHTML = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg>';
                pickupLabel.append(document.createTextNode(pickup));
                main.append(title, pickupLabel);
                row.append(main);
                const selectTrip = () => {
                    if (selectedDepartureTime === time) return;
                    selectedDepartureTime = time;
                    renderDepartureChoices();
                };
                row.addEventListener('click', (event) => {
                    if (event.target.closest('.booking-departure-trip__stops')) return;
                    selectTrip();
                });
                row.addEventListener('keydown', (event) => {
                    if (event.target !== row || (event.key !== 'Enter' && event.key !== ' ')) return;
                    event.preventDefault();
                    selectTrip();
                });
                row.tabIndex = 0;
                return row;
            }));
            document.querySelector('#booking-departure-date').textContent = new Intl.DateTimeFormat('vi-VN', { day: '2-digit', month: '2-digit', year: 'numeric' }).format(new Date(`${stagedBookingDate}T00:00:00`));
            document.querySelector('#booking-selected-time').textContent = selectedDepartureTime;
        };
        const renderBookingCalendar = () => {
            const year = calendarMonth.getFullYear();
            const month = calendarMonth.getMonth();
            calendarMonthLabel.textContent = `Tháng ${month + 1}/${year}`;
            calendarPrev.disabled = year < today.getFullYear() || (year === today.getFullYear() && month <= today.getMonth());
            calendarDays.replaceChildren();
            const offset = (new Date(year, month, 1).getDay() + 6) % 7;
            for (let blank = 0; blank < offset; blank += 1) {
                const spacer = document.createElement('span');
                spacer.className = 'booking-date-calendar__empty';
                spacer.setAttribute('aria-hidden', 'true');
                calendarDays.append(spacer);
            }
            const count = new Date(year, month + 1, 0).getDate();
            for (let day = 1; day <= count; day += 1) {
                const date = new Date(year, month, day);
                const iso = toIsoDate(date);
                const button = document.createElement('button');
                button.type = 'button';
                button.className = 'booking-date-calendar__day';
                button.textContent = String(day);
                button.disabled = date < today;
                button.setAttribute('role', 'gridcell');
                button.setAttribute('aria-pressed', String(iso === stagedBookingDate));
                if (iso === stagedBookingDate) button.classList.add('is-selected');
                button.addEventListener('click', () => {
                    stagedBookingDate = iso;
                    renderBookingCalendar();
                    calendarDays.querySelector('.is-selected')?.focus();
                });
                calendarDays.append(button);
            }
        };
        const openBookingDate = () => {
            const selectedDate = departureDateInput.value ? new Date(`${departureDateInput.value}T00:00:00`) : today;
            stagedBookingDate = selectedDate < today ? toIsoDate(today) : toIsoDate(selectedDate);
            calendarMonth = new Date(`${stagedBookingDate}T00:00:00`);
            calendarMonth.setDate(1);
            renderBookingCalendar();
            bookingRulesModal.hidden = true;
            bookingDateModal.hidden = false;
            bookingDateModal.querySelector('.booking-date-modal__dialog').focus();
        };
        const closeBookingDate = () => {
            bookingDateModal.hidden = true;
            document.body.classList.remove('booking-rules-open');
            lastBookingTrigger?.focus();
        };
        const closeBookingConfirmation = () => {
            bookingRulesModal.hidden = true;
            bookingDateModal.hidden = true;
            bookingConfirmationModal.hidden = true;
            bookingDepartureModal.hidden = true;
            bookingPassengerModal.hidden = true;
            document.body.classList.remove('booking-rules-open');
            lastBookingTrigger?.focus();
        };
        const showBookingConfirmation = () => {
            const selectedDate = new Date(`${stagedBookingDate}T00:00:00`);
            const dateLabel = new Intl.DateTimeFormat('vi-VN', { day: '2-digit', month: '2-digit', year: 'numeric' }).format(selectedDate);
            document.querySelector('#booking-confirmation-route').textContent = `${originValue.value} → ${destinationValue.value}`;
            document.querySelector('#booking-confirmation-vehicle').textContent = lastBookingTrigger?.closest('.ticket-type-card')?.querySelector('.ticket-type-card__identity h2')?.textContent || '';
            document.querySelector('#booking-confirmation-date').textContent = dateLabel;
            departureDateInput.value = stagedBookingDate;
            document.querySelector('#result-list-date').textContent = dateLabel;
            const url = new URL(window.location.href);
            url.searchParams.set('date', stagedBookingDate);
            window.history.replaceState({}, '', url);
            bookingDateModal.hidden = true;
            bookingConfirmationModal.hidden = false;
            bookingConfirmationModal.querySelector('.booking-confirmation-modal__dialog').focus();
        };
        const backToBookingDate = () => {
            bookingDepartureModal.hidden = true;
            bookingConfirmationModal.hidden = true;
            bookingDateModal.hidden = false;
            renderBookingCalendar();
            bookingDateModal.querySelector('.booking-date-modal__dialog').focus();
        };
        const showDepartureChoices = () => {
            renderDepartureChoices();
            bookingConfirmationModal.hidden = true;
            bookingDepartureModal.hidden = false;
            bookingDepartureModal.querySelector('.booking-departure-modal__dialog').focus();
        };
        const backToBookingConfirmation = () => {
            bookingDepartureModal.hidden = true;
            bookingConfirmationModal.hidden = false;
            bookingConfirmationModal.querySelector('.booking-confirmation-modal__dialog').focus();
        };
        let passengerTicketCount = 0;
        const passengerForm = document.querySelector('#booking-passenger-form');
        const phoneInput = document.querySelector('#booking-passenger-phone');
        const phoneError = document.querySelector('#booking-passenger-phone-error');
        const vatToggle = document.querySelector('#booking-passenger-vat');
        const vatFields = document.querySelector('#booking-passenger-vat-fields');
        const cleanPickupPointName = (value) => value.replace(/\[\s*\d{1,2}:\d{2}\]\s*/g, '').trim();
        const updatePhoneValidation = () => {
            const invalid = phoneInput.value.length > 0 && !/^\d{10}$/.test(phoneInput.value);
            phoneInput.setCustomValidity(invalid ? 'Số điện thoại phải là 10 số' : '');
            phoneInput.classList.toggle('is-invalid', invalid);
            phoneInput.setAttribute('aria-invalid', String(invalid));
            phoneError.hidden = !invalid;
        };
        const updatePassengerTotal = () => {
            const vehicle = lastBookingTrigger?.closest('.ticket-type-card');
            const vehicleName = vehicle?.querySelector('.ticket-type-card__identity h2')?.textContent || 'Giường Đơn';
            const priceText = vehicle?.querySelector('.ticket-type-card__price strong')?.textContent || document.querySelector('#price-34')?.textContent || '330.000đ';
            const unitPrice = Number(priceText.replace(/[^0-9]/g, '')) || 330000;
            document.querySelector('#booking-passenger-vehicle').textContent = vehicleName;
            document.querySelector('#booking-passenger-unit-price').textContent = `${unitPrice.toLocaleString('vi-VN')} đ`;
            document.querySelector('#booking-passenger-count').textContent = passengerTicketCount;
            document.querySelector('#booking-passenger-total').textContent = `${(unitPrice * passengerTicketCount).toLocaleString('vi-VN')} đ`;
            const canBook = passengerTicketCount > 0 && passengerForm.checkValidity();
            const submitButton = document.querySelector('#booking-passenger-submit');
            submitButton.disabled = !canBook;
        };
        const syncVatFields = () => {
            const enabled = vatToggle.checked;
            vatFields.hidden = !enabled;
            document.querySelector('#booking-passenger-vat-group').classList.toggle('is-enabled', enabled);
            vatFields.querySelectorAll('input').forEach((input) => {
                input.required = enabled && input.id !== 'booking-passenger-buyer';
            });
            updatePassengerTotal();
        };
        const populatePassengerPoints = (kind, select) => {
            renderPreviewPoints(kind);
            const placeholder = select.options[0];
            select.replaceChildren(placeholder);
            const field = select.closest('.booking-passenger-modal__point-field');
            const trigger = field.querySelector('.booking-passenger-modal__point-trigger');
            const triggerText = trigger.querySelector('span');
            const menu = field.querySelector('.booking-passenger-modal__point-menu');
            menu.replaceChildren();
            triggerText.className = '';
            triggerText.textContent = placeholder.textContent;
            trigger.classList.remove('has-value');
            trigger.setAttribute('aria-expanded', 'false');
            menu.hidden = true;
            [...bookingPointsPreview.querySelectorAll('.booking-points-preview__item')].forEach((point) => {
                const title = point.querySelector('.booking-points-preview__copy > span');
                const name = cleanPickupPointName(title?.querySelector('span')?.textContent || title?.textContent || '');
                if (!name) return;
                const type = title?.querySelector('em')?.textContent.trim() || '';
                const address = point.querySelector('.booking-points-preview__copy > small')?.textContent.trim() || '';
                const option = document.createElement('option');
                option.value = name;
                option.dataset.type = type;
                option.dataset.address = address;
                option.textContent = name;
                select.append(option);
                const item = document.createElement('button');
                item.type = 'button';
                item.className = 'booking-passenger-modal__point-option';
                item.setAttribute('role', 'option');
                item.setAttribute('aria-selected', 'false');
                const icon = point.querySelector('.booking-points-preview__icon')?.cloneNode(true);
                const copy = point.querySelector('.booking-points-preview__copy')?.cloneNode(true);
                if (icon) item.append(icon);
                if (copy) item.append(copy);
                item.addEventListener('click', () => {
                    select.value = name;
                    const selectedIcon = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
                    selectedIcon.setAttribute('viewBox', '0 0 24 24');
                    selectedIcon.setAttribute('aria-hidden', 'true');
                    selectedIcon.classList.add('booking-passenger-modal__selected-icon');
                    const pin = document.createElementNS('http://www.w3.org/2000/svg', 'path');
                    pin.setAttribute('d', 'M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z');
                    const center = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
                    center.setAttribute('cx', '12');
                    center.setAttribute('cy', '10');
                    center.setAttribute('r', '2.5');
                    selectedIcon.append(pin, center);
                    const selectedCopy = document.createElement('span');
                    selectedCopy.className = 'booking-passenger-modal__selected-copy';
                    const selectedName = document.createElement('span');
                    selectedName.textContent = name;
                    selectedCopy.append(selectedName);
                    const selectedTypeText = item.querySelector('.booking-points-preview__copy em')?.textContent.trim();
                    if (selectedTypeText) {
                        const selectedType = document.createElement('em');
                        selectedType.textContent = selectedTypeText;
                        selectedCopy.append(document.createTextNode(' '), selectedType);
                    }
                    triggerText.className = 'booking-passenger-modal__selected-point';
                    triggerText.replaceChildren(selectedIcon, selectedCopy);
                    trigger.classList.add('has-value');
                    menu.querySelectorAll('[role="option"]').forEach((entry) => entry.setAttribute('aria-selected', String(entry === item)));
                    menu.hidden = true;
                    trigger.setAttribute('aria-expanded', 'false');
                    select.dispatchEvent(new Event('change', { bubbles: true }));
                    trigger.focus();
                });
                menu.append(item);
            });
        };
        const showPassengerForm = () => {
            passengerTicketCount = 0;
            populatePassengerPoints('pickup', document.querySelector('#booking-passenger-pickup'));
            populatePassengerPoints('dropoff', document.querySelector('#booking-passenger-dropoff'));
            document.querySelector('#booking-passenger-date').textContent = document.querySelector('#booking-departure-date').textContent;
            document.querySelector('#booking-passenger-time').textContent = selectedDepartureTime;
            updatePassengerTotal();
            bookingDepartureModal.hidden = true;
            bookingPassengerModal.hidden = false;
            bookingPassengerModal.querySelector('.booking-passenger-modal__dialog').focus();
        };
        const backToDeparture = () => {
            bookingPassengerModal.hidden = true;
            bookingDepartureModal.hidden = false;
            bookingDepartureModal.querySelector('.booking-departure-modal__dialog').focus();
        };
        bookingPassengerModal.querySelector('[data-ticket-minus]').addEventListener('click', () => {
            passengerTicketCount = Math.max(0, passengerTicketCount - 1);
            updatePassengerTotal();
        });
        bookingPassengerModal.querySelector('[data-ticket-plus]').addEventListener('click', () => {
            passengerTicketCount += 1;
            updatePassengerTotal();
        });
        passengerForm.addEventListener('input', () => {
            updatePhoneValidation();
            updatePassengerTotal();
        });
        passengerForm.addEventListener('change', updatePassengerTotal);
        vatToggle.addEventListener('change', syncVatFields);
        syncVatFields();
        const cf7Bridge = document.querySelector('#booking-cf7-bridge');
        const cf7Form = cf7Bridge?.querySelector('form.wpcf7-form');
        const cf7SubmitButton = cf7Form?.querySelector('input[type="submit"], button[type="submit"]');
        const bookingSubmitButton = document.querySelector('#booking-passenger-submit');
        let bookingIsSending = false;
        const bookingSuccessModal = document.querySelector('#booking-success-modal');
        let lastSubmittedBooking = null;
        const finishBookingSend = (message, success = false) => {
            bookingIsSending = false;
            bookingSubmitButton.disabled = false;
            bookingSubmitButton.textContent = 'Đặt Vé';
            if (success && lastSubmittedBooking) {
                const data = lastSubmittedBooking;
                const setSuccessText = (id, value) => { document.querySelector(id).textContent = value || '—'; };
                setSuccessText('#booking-success-code', data['booking-code']);
                setSuccessText('#booking-success-name', data['customer-name']);
                setSuccessText('#booking-success-phone', data['customer-phone']);
                setSuccessText('#booking-success-route', `${originValue.value} → ${destinationValue.value}`);
                const tripDate = new Date(`${departureDate}T00:00:00`);
                const dateText = Number.isNaN(tripDate.getTime()) ? data['trip-date'] : new Intl.DateTimeFormat('vi-VN', { weekday: 'long', day: '2-digit', month: '2-digit', year: 'numeric' }).format(tripDate);
                setSuccessText('#booking-success-departure', `${data['departure-time']} · ${dateText}`);
                setSuccessText('#booking-success-vehicle', data.vehicle);
                setSuccessText('#booking-success-ticket', `Giường Đơn × ${data['ticket-count']}`);
                setSuccessText('#booking-success-pickup', data.pickup);
                setSuccessText('#booking-success-dropoff', data.dropoff);
                setSuccessText('#booking-success-total', data.total);
                const pickupOption = document.querySelector('#booking-passenger-pickup').selectedOptions[0];
                const dropoffOption = document.querySelector('#booking-passenger-dropoff').selectedOptions[0];
                const pickupTime = (pickupTimesByDeparture.get(selectedDepartureTime) || pickupTimeByName).get(data.pickup) || '';
                const dropoffTime = (dropoffTimesByDeparture.get(selectedDepartureTime) || dropoffTimeByName).get(data.dropoff) || '';
                setSuccessText('#booking-success-pickup-extra', [pickupTime ? `[${pickupTime}]` : '', pickupOption?.dataset.type, pickupOption?.dataset.address].filter(Boolean).join(' · '));
                setSuccessText('#booking-success-dropoff-extra', [dropoffTime ? `[${dropoffTime}]` : '', dropoffOption?.dataset.type, dropoffOption?.dataset.address].filter(Boolean).join(' · '));
                closeBookingConfirmation();
                bookingSuccessModal.hidden = false;
                bookingSuccessModal.querySelector('.booking-success-modal__dialog').focus();
                document.body.classList.add('booking-rules-open');
            } else {
                window.alert(message);
            }
        };
        const setCf7Field = (name, value) => {
            const field = [...cf7Form.elements].find((element) => element.name === name);
            if (!field) return false;
            field.value = value;
            field.dispatchEvent(new Event('input', { bubbles: true }));
            field.dispatchEvent(new Event('change', { bubbles: true }));
            return true;
        };
        bookingSuccessModal.querySelector('[data-close-booking-success]').addEventListener('click', () => {
            bookingSuccessModal.hidden = true;
            document.body.classList.remove('booking-rules-open');
        });
        bookingSuccessModal.querySelector('[data-booking-return]').addEventListener('click', () => {
            const routeSlug = (value) => value.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().replace(/\u0111/g, 'd').trim().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
            const returnUrl = new URL(<?php echo wp_json_encode(home_url('/ve-xe/')); ?> + routeSlug(destinationValue.value) + '-' + routeSlug(originValue.value), window.location.href);
            returnUrl.searchParams.set('ngay', departureDate);
            window.location.assign(returnUrl.href);
        });
        bookingSuccessModal.querySelector('[data-booking-lookup]').addEventListener('click', () => {
            window.alert(`Mã tra cứu của bạn là ${lastSubmittedBooking?.['booking-code'] || ''}. Nhân viên sẽ hỗ trợ qua số 1900 57 57 25.`);
        });
        if (cf7Form) {
            cf7Form.addEventListener('wpcf7mailsent', () => finishBookingSend('Đã nhận thông tin đặt vé. Nhân viên sẽ liên hệ với bạn sớm.', true));
            ['wpcf7mailfailed', 'wpcf7invalid', 'wpcf7spam'].forEach((eventName) => cf7Form.addEventListener(eventName, () => finishBookingSend('Chưa gửi được thông tin đặt vé. Vui lòng kiểm tra cấu hình Contact Form 7 hoặc thử lại.')));
        }
        passengerForm.addEventListener('submit', (event) => {
            event.preventDefault();
            updatePhoneValidation();
            if (bookingIsSending) return;
            if (!passengerForm.checkValidity() || passengerTicketCount < 1) {
                passengerForm.reportValidity();
                return;
            }
            if (!cf7Form || !cf7SubmitButton) {
                window.alert('Chưa kết nối Contact Form 7. Vào Cài đặt → Kết nối đặt vé để chọn form nhận thông tin.');
                return;
            }
            const vehicle = lastBookingTrigger?.closest('.ticket-type-card');
            const priceText = vehicle?.querySelector('.ticket-type-card__price strong')?.textContent || document.querySelector('#price-34')?.textContent || '';
            const total = (Number(priceText.replace(/[^0-9]/g, '')) || 330000) * passengerTicketCount;
            const bookingReference = 'FT' + String(Math.floor(10000 + Math.random() * 90000));
            const bookingData = {
                'customer-name': document.querySelector('#booking-passenger-name').value.trim(),
                'customer-phone': phoneInput.value.trim(),
                pickup: document.querySelector('#booking-passenger-pickup').value,
                dropoff: document.querySelector('#booking-passenger-dropoff').value,
                'trip-date': departureDate,
                'booking-code': bookingReference,
                'departure-time': selectedDepartureTime,
                vehicle: document.querySelector('#booking-passenger-vehicle').textContent.trim(),
                'ticket-count': String(passengerTicketCount),
                total: `${total.toLocaleString('vi-VN')} đ`,
                'vat-request': vatToggle.checked ? 'Có' : 'Không',
                'tax-code': vatToggle.checked ? document.querySelector('#booking-passenger-tax').value.trim() : '',
                company: vatToggle.checked ? document.querySelector('#booking-passenger-company').value.trim() : '',
                'company-address': vatToggle.checked ? document.querySelector('#booking-passenger-company-address').value.trim() : '',
                'buyer-name': vatToggle.checked ? document.querySelector('#booking-passenger-buyer').value.trim() : '',
                'invoice-email': vatToggle.checked ? document.querySelector('#booking-passenger-invoice-email').value.trim() : ''
            };
            const requiredTags = ['customer-name', 'customer-phone', 'pickup', 'dropoff', 'trip-date', 'booking-code'];
            const missingTags = requiredTags.filter((name) => !cf7Form.elements.namedItem(name));
            if (missingTags.length) {
                window.alert(`Form Contact Form 7 còn thiếu các trường: ${missingTags.join(', ')}. Mở Cài đặt → Kết nối đặt vé để xem danh sách mail-tag cần có.`);
                return;
            }
            lastSubmittedBooking = bookingData;
            Object.entries(bookingData).forEach(([name, value]) => setCf7Field(name, value));
            bookingIsSending = true;
            bookingSubmitButton.disabled = true;
            bookingSubmitButton.textContent = 'Đang gửi...';
            cf7SubmitButton.click();
        });
        bookingPassengerModal.querySelectorAll('.booking-passenger-modal__point-trigger').forEach((trigger) => trigger.addEventListener('click', () => {
            const menu = trigger.closest('.booking-passenger-modal__point-field').querySelector('.booking-passenger-modal__point-menu');
            const willOpen = menu.hidden;
            bookingPassengerModal.querySelectorAll('.booking-passenger-modal__point-menu').forEach((otherMenu) => { otherMenu.hidden = true; });
            bookingPassengerModal.querySelectorAll('.booking-passenger-modal__point-trigger').forEach((otherTrigger) => otherTrigger.setAttribute('aria-expanded', 'false'));
            if (willOpen) {
                const rect = trigger.getBoundingClientRect();
                const maxHeight = Math.min(224, window.innerHeight * 0.5);
                const top = rect.bottom + maxHeight + 6 > window.innerHeight - 8 && rect.top > maxHeight + 12 ? rect.top - maxHeight - 6 : rect.bottom + 6;
                menu.style.left = `${rect.left}px`;
                menu.style.top = `${Math.max(8, top)}px`;
                menu.style.width = `${rect.width}px`;
                menu.style.maxHeight = `${maxHeight}px`;
            }
            menu.hidden = !willOpen;
            trigger.setAttribute('aria-expanded', String(willOpen));
        }));
        document.addEventListener('click', (event) => {
            if (event.target.closest('.booking-passenger-modal__point-field')) return;
            bookingPassengerModal.querySelectorAll('.booking-passenger-modal__point-menu').forEach((menu) => { menu.hidden = true; });
            bookingPassengerModal.querySelectorAll('.booking-passenger-modal__point-trigger').forEach((trigger) => trigger.setAttribute('aria-expanded', 'false'));
        });
        bookingPassengerModal.querySelectorAll('[data-close-passenger-form]').forEach((button) => button.addEventListener('click', closeBookingConfirmation));
        bookingPassengerModal.querySelector('[data-back-to-departure]').addEventListener('click', backToDeparture);
        bookingPassengerModal.querySelector('[data-passenger-rules]').addEventListener('click', (event) => {
            event.preventDefault();
            returnToPassengerAfterRules = true;
            bookingRulesModal.classList.add('is-passenger-details');
            bookingRulesModal.hidden = false;
            document.body.classList.add('booking-rules-open');
            bookingRulesModal.querySelector('.booking-rules-modal__close').focus();
        });
        bookingPassengerModal.querySelector('a[href="#chinh-sach"]').addEventListener('click', (event) => {
            event.preventDefault();
            openPrivacyPolicy(event.currentTarget);
        });
        bookingPrivacyModal.querySelectorAll('[data-close-privacy]').forEach((button) => button.addEventListener('click', closePrivacyPolicy));
        bookingRulesModal.querySelector('[data-continue-booking]').addEventListener('click', () => {
            if (returnToPassengerAfterRules) closeBookingRules();
            else openBookingDate();
        });
        bookingDateModal.querySelectorAll('[data-close-booking-date]').forEach((button) => button.addEventListener('click', closeBookingDate));
        bookingConfirmationModal.querySelectorAll('[data-close-booking-confirmation]').forEach((button) => button.addEventListener('click', closeBookingConfirmation));
        bookingConfirmationModal.querySelectorAll('[data-back-to-booking-date], [data-change-booking-date]').forEach((button) => button.addEventListener('click', backToBookingDate));
        bookingDepartureModal.querySelectorAll('[data-close-booking-departure]').forEach((button) => button.addEventListener('click', closeBookingConfirmation));
        bookingPointsPreview.querySelectorAll('[data-close-booking-points]').forEach((button) => button.addEventListener('click', closePointsPreview));
        bookingPointsPreview.querySelectorAll('[data-points-tab]').forEach((button) => button.addEventListener('click', () => {
            bookingPointsPreview.querySelectorAll('[data-points-tab]').forEach((tab) => {
                const active = tab === button;
                tab.classList.toggle('is-active', active);
                tab.setAttribute('aria-selected', String(active));
            });
            renderPreviewPoints(button.dataset.pointsTab);
        }));
        bookingDepartureModal.querySelector('[data-back-to-confirmation]').addEventListener('click', backToBookingConfirmation);
        bookingDepartureModal.querySelector('[data-confirm-departure]').addEventListener('click', showPassengerForm);
        bookingDepartureModal.querySelector('[data-edit-booking-date]').addEventListener('click', backToBookingDate);
        bookingConfirmationModal.querySelector('[data-confirm-booking-trip]').addEventListener('click', showDepartureChoices);
        calendarPrev.addEventListener('click', () => {
            calendarMonth = new Date(calendarMonth.getFullYear(), calendarMonth.getMonth() - 1, 1);
            renderBookingCalendar();
        });
        calendarNext.addEventListener('click', () => {
            calendarMonth = new Date(calendarMonth.getFullYear(), calendarMonth.getMonth() + 1, 1);
            renderBookingCalendar();
        });
        bookingDateModal.querySelector('[data-confirm-booking-date]').addEventListener('click', showBookingConfirmation);
        document.addEventListener('keydown', (event) => {
            if (event.key !== 'Escape') return;
            if (!bookingPrivacyModal.hidden) closePrivacyPolicy();
            else if (!bookingPointsPreview.hidden) closePointsPreview();
            else if (!bookingPassengerModal.hidden) closeBookingConfirmation();
            else if (!bookingDepartureModal.hidden) closeBookingConfirmation();
            else if (!bookingConfirmationModal.hidden) closeBookingConfirmation();
            else if (!bookingDateModal.hidden) closeBookingDate();
            else if (!bookingRulesModal.hidden) closeBookingRules();
        });
    </script>
    <?php wp_footer(); ?>
</body>
</html>
