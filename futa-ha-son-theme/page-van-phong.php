<?php /* Template Name: FUTA Ha Son - Van phong */ ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#e8520c">
    <meta name="description" content="Tra cứu địa chỉ các văn phòng và điểm giao dịch FUTA Hà Sơn tại các tỉnh thành.">
    <title>Văn phòng | FUTA Hà Sơn</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter+Tight:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <?php wp_head(); ?>
    <style>
        .booking-page { min-height: 100vh; background: #f5f7fa; color: #263345; }
        .booking-page__main { padding: 112px 24px 72px; }
        .booking-page__breadcrumb { width: min(1120px, 100%); margin: 0 auto 22px; color: #78869a; font-size: 13px; }
        .booking-page__breadcrumb a { color: inherit; text-decoration: none; }
        .booking-page__hero { position: relative; width: min(1120px, 100%); margin: 0 auto; overflow: hidden; padding: clamp(26px, 5vw, 58px); border: 1px solid #f4c7b3; border-radius: 28px; background: linear-gradient(125deg, #fff 0%, #fff8f4 58%, #ffe6d8 100%); box-shadow: 0 18px 50px rgba(36, 52, 71, .08); }
        .booking-page__eyebrow { margin: 0 0 10px; color: #e8520c; font-size: 13px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
        .booking-page__hero h1 { margin: 0; color: #18283a; font-size: clamp(30px, 4vw, 46px); line-height: 1.12; }
        .booking-page__intro { max-width: 620px; margin: 14px 0 30px; color: #68778a; font-size: 16px; line-height: 1.65; }
        .booking-page__form { display: grid; grid-template-columns: 1fr 52px 1fr 1fr auto; align-items: end; gap: 12px; padding: 14px; border: 1px solid rgba(232, 82, 12, .18); border-radius: 22px; background: rgba(255,255,255,.82); box-shadow: 0 12px 28px rgba(34, 48, 64, .08); }
        .booking-page__field { display: grid; gap: 7px; min-width: 0; }
        .booking-page__field span { padding-left: 4px; color: #718096; font-size: 11px; font-weight: 700; letter-spacing: .06em; }
        .booking-page__field select, .booking-page__field input { width: 100%; min-height: 54px; padding: 0 15px; border: 1px solid #d9e0e8; border-radius: 15px; outline: 0; background: #fff; color: #263345; font: inherit; font-size: 15px; }
        .booking-page__field select:focus, .booking-page__field input:focus { border-color: #e8520c; box-shadow: 0 0 0 3px rgba(232,82,12,.12); }
        .booking-page__swap { width: 48px; height: 48px; margin-bottom: 3px; border: 1px solid #ffd1bd; border-radius: 50%; background: #fff7f2; color: #e8520c; cursor: pointer; font-size: 23px; }
        .booking-page__submit { display: inline-flex; min-height: 54px; align-items: center; justify-content: center; gap: 9px; padding: 0 24px; border: 0; border-radius: 15px; background: #e8520c; box-shadow: 0 8px 18px rgba(232,82,12,.2); color: #fff; cursor: pointer; font: inherit; font-size: 14px; font-weight: 700; white-space: nowrap; }
        .booking-page__submit:hover { background: #d94705; }
        .booking-page__message { min-height: 21px; margin: 10px 4px 0; color: #c8342c; font-size: 13px; }
        .booking-page__benefits { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; width: min(1120px, 100%); margin: 26px auto 0; }
        .booking-page__benefit { display: flex; align-items: flex-start; gap: 13px; padding: 20px; border: 1px solid #e3e9f0; border-radius: 18px; background: #fff; }
        .booking-page__benefit-icon { display: grid; width: 38px; height: 38px; flex: 0 0 38px; place-items: center; border-radius: 50%; background: #fff0e9; color: #e8520c; font-size: 18px; font-weight: 800; }
        .booking-page__benefit strong { display: block; margin: 1px 0 5px; color: #263345; font-size: 14px; }
        .booking-page__benefit p { margin: 0; color: #778598; font-size: 13px; line-height: 1.5; }
        @media (max-width: 900px) { .booking-page__form { grid-template-columns: 1fr 48px 1fr; } .booking-page__field--date { grid-column: 1 / 3; } .booking-page__submit { grid-column: 3; } }
        @media (max-width: 620px) { .booking-page__main { padding: 92px 16px 44px; } .booking-page__hero { padding: 26px 18px; border-radius: 22px; } .booking-page__intro { margin-bottom: 22px; font-size: 14px; } .booking-page__form { grid-template-columns: 1fr 44px 1fr; gap: 8px; padding: 10px; } .booking-page__field span { font-size: 9px; } .booking-page__field select, .booking-page__field input { min-height: 50px; padding: 0 10px; font-size: 13px; } .booking-page__swap { width: 40px; height: 40px; font-size: 20px; } .booking-page__field--date { grid-column: 1 / 4; } .booking-page__submit { grid-column: 1 / 4; min-height: 50px; } .booking-page__benefits { grid-template-columns: 1fr; gap: 10px; margin-top: 16px; } .booking-page__benefit { padding: 15px; } }
        .booking-page__search-band { position: relative; min-height: 144px; margin-top: 0; padding: 94px 20px 22px; background: #ec4e0a; }
        .booking-page__form { width: min(1200px, 100%); margin: 0 auto; grid-template-columns: minmax(150px,1fr) 48px minmax(150px,1fr) minmax(170px,1fr) auto; align-items: center; gap: 14px; padding: 12px; border: 1px solid rgba(255,255,255,.7); border-radius: 40px; background: #f6c9b7; box-shadow: 0 3px 0 rgba(155,65,23,.28); }
        .booking-page__field { position: relative; display: block; min-width: 0; }
        .booking-page__field > span { position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0,0,0,0); white-space: nowrap; }
        .booking-page__field select, .booking-page__field input { min-height: 54px; padding: 0 14px 0 48px; border-radius: 32px; font-size: 14px; }
        .booking-page__field::before { position: absolute; z-index: 1; top: 50%; left: 8px; display: grid; width: 36px; height: 36px; place-items: center; transform: translateY(-50%); border: 1px solid #ffd0bd; border-radius: 50%; background: #fff5f0; color: #e8520c; content: '⌖'; font-size: 20px; pointer-events: none; }
        .booking-page__field--destination::before { content: '⚑'; font-size: 17px; }
        .booking-page__field--date::before { content: '▦'; font-size: 18px; }
        .booking-page__swap { width: 48px; height: 48px; margin: 0; background: #fff; }
        .booking-page__submit { min-height: 54px; padding: 0 24px; border-radius: 32px; background: linear-gradient(110deg,#e8520c,#f08317); }
        .booking-page__message { position: static; width: min(1200px,100%); min-height: 0; margin: 8px auto 0; color: #fff; }
        .booking-page__main { width: 100%; max-width: none; margin: 0; padding: 0 24px 72px; background: #fff; }
        .booking-page__breadcrumb { width: 100%; max-width: none; margin: 0 -24px 20px; padding: 14px max(24px, calc((100% - 1200px)/2)); border-bottom: 1px solid #e8e8e8; background: #fafafa; color: #59616b; }
        .booking-page__breadcrumb { display: flex; align-items: center; gap: 10px; }
        .booking-page__breadcrumb a { display: inline-grid; width: 16px; height: 16px; flex: 0 0 16px; place-items: center; color: #39414b; text-decoration: none; }
        .booking-page__breadcrumb a svg { display: block; width: 15px; height: 15px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
        .booking-page__title { width: min(1200px, 100%); margin: 0 auto 46px; color: #171717; font-size: 23px; font-weight: 500; }
        .booking-page__routes { display: grid; grid-template-columns: repeat(2,minmax(0,1fr)); gap: 18px; width: min(1200px,100%); margin: 0 auto; }
        .booking-route-card { overflow: hidden; border: 1px solid #f2d1c1; border-radius: 18px; background: #fff; box-shadow: 0 4px 12px rgba(35,45,55,.07); }
        .booking-route-card__header { min-height: 80px; padding: 16px 18px 13px; border-bottom: 1px solid #f4dfd5; background: linear-gradient(110deg,#fff8f3,#fff); }
        .booking-route-card__header small { color: #f06a13; font-size: 12px; font-weight: 700; }
        .booking-route-card__header h2 { margin: 5px 0 0; color: #293443; font-size: 18px; line-height: 1.2; }
        .booking-route-card__row { display: flex; min-height: 75px; align-items: center; justify-content: space-between; gap: 14px; padding: 12px 18px; border-bottom: 1px solid #f1e7e2; }
        .booking-route-card__row:last-child { border-bottom: 0; }
        .booking-route-card__copy strong { display: block; color: #263345; font-size: 14px; }
        .booking-route-card__copy small { display: block; margin-top: 6px; color: #68778a; font-size: 12px; }
        .booking-route-card__book { min-width: 73px; min-height: 39px; padding: 0 14px; border: 0; border-radius: 10px; background: #f47a18; color: #fff; cursor: pointer; font: inherit; font-size: 13px; font-weight: 700; }
        .booking-route-card__book:hover { background: #e8520c; }
        .booking-steps { width: min(1200px,100%); margin: 28px auto 0; color: #263345; }
        .booking-steps__title { margin: 0 0 14px; font-size: 20px; font-weight: 700; }
        .booking-steps__grid { display: grid; grid-template-columns: repeat(3,minmax(0,1fr)); gap: 12px; }
        .booking-steps__item { display: flex; min-height: 74px; align-items: center; gap: 13px; padding: 12px 15px; border: 1px solid #f2d1c1; border-radius: 15px; background: #fff; }
        .booking-steps__number { display: grid; flex: 0 0 38px; width: 38px; height: 38px; place-items: center; border: 1px solid #ffc9ad; border-radius: 50%; background: #fff8f2; color: #e8520c; font-size: 14px; font-weight: 700; }
        .booking-steps__item strong { display: block; color: #263345; font-size: 14px; }
        .booking-steps__item p { margin: 5px 0 0; color: #68778a; font-size: 12px; }
        .booking-support { display: flex; min-height: 82px; align-items: center; justify-content: space-between; gap: 16px; margin-top: 18px; padding: 14px 20px; border: 1px solid #f2d1c1; border-radius: 16px; background: linear-gradient(105deg,#fff9f5,#fff); }
        .booking-support strong { display: block; color: #263345; font-size: 15px; }
        .booking-support p { margin: 5px 0 0; color: #68778a; font-size: 13px; }
        .booking-support__actions { display: flex; align-items: center; gap: 9px; }
        .booking-support__actions a { display: inline-flex; min-height: 40px; align-items: center; justify-content: center; padding: 0 16px; border: 1px solid #f2d1c1; border-radius: 10px; color: #e8520c; font-size: 13px; font-weight: 700; text-decoration: none; white-space: nowrap; }
        .booking-support__actions a:first-child { border-color: #f47a18; background: #f47a18; color: #fff; }
        .booking-support__actions a:first-child:hover { background: #e8520c; }
        .booking-support__actions a:last-child:hover { background: #fff3eb; }
        @media(max-width:900px) { .booking-page__search-band { padding-top: 94px; } .booking-page__form { grid-template-columns: minmax(0,1fr) 44px minmax(0,1fr); } .booking-page__field--date { grid-column: auto; } .booking-page__submit { grid-column: 1 / -1; } }
        @media(max-width:650px) { .booking-page__search-band { min-height: 0; padding: 90px 14px 18px; } .booking-page__form { grid-template-columns: minmax(0,1fr) 40px minmax(0,1fr); gap: 8px; padding: 9px; border-radius: 24px; } .booking-page__field select,.booking-page__field input { min-height: 48px; padding: 0 8px 0 39px; font-size: 12px; } .booking-page__field::before { left: 5px; width: 29px; height: 29px; font-size: 17px; } .booking-page__swap { width: 38px; height: 38px; font-size: 19px; } .booking-page__field--date { grid-column: 1 / -1; } .booking-page__submit { grid-column: 1 / -1; min-height: 48px; } .booking-page__main { padding: 0 14px 44px; } .booking-page__breadcrumb { margin: 0 -14px 16px; padding: 13px 14px; } .booking-page__title { margin-bottom: 24px; font-size: 20px; } .booking-page__routes { grid-template-columns: 1fr; gap: 14px; } .booking-route-card__header { min-height: 70px; } .booking-route-card__row { min-height: 68px; padding: 10px 13px; } .booking-steps { margin-top: 23px; } .booking-steps__title { font-size: 18px; } .booking-steps__grid { grid-template-columns: 1fr; gap: 9px; } .booking-steps__item { min-height: 68px; } .booking-support { align-items: flex-start; flex-direction: column; padding: 16px; } .booking-support__actions { width: 100%; } .booking-support__actions a { flex: 1; } }
        /* Keep the booking search bar visually aligned with the homepage form. */
        .booking-page__search-band { min-height: 0; padding: 94px 20px 22px; background: #e8520c; }
        .booking-page__form { display: grid; width: min(1200px, 100%); grid-template-columns: minmax(0,1fr) 40px minmax(0,1fr) minmax(0,1fr) auto; align-items: center; gap: 12px; margin: 0 auto; padding: 12px; border: 1px solid rgba(255,255,255,.78); border-radius: 42px; background: #f6c9b7; box-shadow: 0 3px 0 rgba(155,65,23,.28); }
        .booking-page__field { display: flex; position: relative; align-items: center; min-width: 0; min-height: 52px; gap: 9px; padding: 4px 12px; border: 1px solid rgba(26,48,65,.12); border-radius: 999px; background: rgba(255,255,255,.98); box-shadow: inset 0 1px 2px rgba(20,40,56,.08), 0 1px 0 rgba(255,255,255,.5); }
        .booking-page__field > span:first-child { position: relative; display: grid; flex: 0 0 34px; width: 34px; height: 34px; overflow: visible; place-items: center; clip: auto; white-space: normal; border: 1px solid rgba(232,82,12,.26); border-radius: 50%; background: rgba(232,82,12,.08); color: #e8520c; }
        .booking-page__field > span:first-child svg { width: 17px; height: 17px; fill: none; stroke: currentColor; stroke-width: 1.7; stroke-linecap: round; stroke-linejoin: round; }
        .booking-page__field::before { content: none; }
        .booking-page__field > span:nth-child(2) { display: none; }
        .booking-page__field select, .booking-page__field input { width: 100%; min-width: 0; min-height: 0; padding: 0; border: 0; border-radius: 0; outline: 0; background: transparent; color: #253c4d; font: inherit; font-size: 13px; }
        .booking-page__field select:focus, .booking-page__field input:focus { border: 0; box-shadow: none; }
        .booking-page__field .field-copy { display: flex; flex: 1; align-items: center; min-width: 0; }
        .booking-page__field input[type="hidden"] { display: none; }
        .booking-page__field .location-select-button { display: flex; align-items: center; justify-content: space-between; width: 100%; min-width: 0; padding: 0; border: 0; outline: 0; background: transparent; color: #253c4d; cursor: pointer; font: inherit; font-size: 12px; text-align: left; }
        .booking-page__field .location-select-value { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .booking-page__field--date .field-copy { display: flex; flex: 1; align-items: center; min-width: 0; }
        .booking-page__field--date .date-select-button { display: flex; align-items: center; justify-content: space-between; width: 100%; min-width: 0; padding: 0; border: 0; background: transparent; color: #253c4d; cursor: pointer; font: inherit; font-size: 12px; text-align: left; }
        .booking-page__field--date .date-select-value { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .booking-page__field .location-chevron { flex: 0 0 6px; width: 6px; height: 6px; margin: 0 4px 3px 8px; border-right: 1px solid #84909a; border-bottom: 1px solid #84909a; transform: rotate(45deg); }
        .booking-page__field--origin, .booking-page__field--destination { z-index: 5; }
        .booking-page__field select { cursor: pointer; }
        .booking-page__field input { color-scheme: light; }
        .booking-page__swap { display: grid; width: 40px; height: 40px; margin: 0; padding: 0; place-items: center; border: 1px solid #e8520c; border-radius: 50%; background: #fff; color: #e8520c; cursor: pointer; }
        .booking-page__swap svg { width: 19px; height: 19px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
        .booking-page__submit { display: inline-flex; min-height: 52px; align-items: center; justify-content: center; gap: 9px; padding: 0 24px; border: 0; border-radius: 999px; background: linear-gradient(110deg,#e8520c,#f08317); box-shadow: 0 6px 15px rgba(155,65,23,.2); color: #fff; cursor: pointer; font: inherit; font-size: 13px; font-weight: 700; white-space: nowrap; }
        .booking-page__submit:hover { background: #d94705; }
        .booking-page__submit svg { width: 16px; height: 16px; fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
        @media(max-width:900px) { .booking-page__form { grid-template-columns: minmax(0,1fr) 40px minmax(0,1fr); } .booking-page__field--date { grid-column: 1 / 3; } .booking-page__submit { grid-column: 3; } }
        @media(max-width:650px) { .booking-page__form { grid-template-columns: minmax(0,1fr) 38px minmax(0,1fr); gap: 8px; padding: 9px; border-radius: 26px; } .booking-page__field { min-height: 48px; gap: 6px; padding: 4px 8px; } .booking-page__field > span:first-child { flex-basis: 29px; width: 29px; height: 29px; } .booking-page__field > span:first-child svg { width: 15px; height: 15px; } .booking-page__field select, .booking-page__field input { font-size: 12px; } .booking-page__swap { width: 36px; height: 36px; } .booking-page__field--date { grid-column: 1 / -1; } .booking-page__submit { grid-column: 1 / -1; min-height: 48px; } }
        .office-city-nav { display: flex; flex-wrap: wrap; gap: 9px; width: min(1200px,100%); margin: 0 auto 28px; }
        .office-city-nav a { display: inline-flex; min-height: 38px; align-items: center; padding: 0 16px; border: 1px solid #dce3eb; border-radius: 22px; background: #fff; color: #e8520c; font-size: 13px; font-weight: 650; text-decoration: none; }
        .office-city-nav a:hover { border-color: #e8520c; background: #fff5ef; }
        .office-location-group { width: min(1200px,100%); margin: 0 auto 28px; scroll-margin-top: 100px; }
        .office-location-group h2 { margin: 0 0 14px; color: #263345; font-size: 20px; font-weight: 700; }
        .office-location-grid { display: grid; grid-template-columns: repeat(2,minmax(0,1fr)); gap: 12px; }
        .office-location-card { display: flex; min-height: 100px; align-items: center; justify-content: space-between; gap: 14px; padding: 16px 18px; border: 1px solid #dfe5ec; border-radius: 15px; background: #fff; box-shadow: 0 3px 8px rgba(35,45,55,.045); }
        .office-location-card__copy { min-width: 0; }
        .office-location-card__copy strong { display: block; color: #263345; font-size: 15px; }
        .office-location-card__copy small { display: block; margin-top: 6px; color: #68778a; font-size: 13px; line-height: 1.45; }
        .office-location-card__contact { display: inline-flex; min-width: 80px; min-height: 40px; flex: 0 0 auto; align-items: center; justify-content: center; padding: 0 14px; border-radius: 10px; background: #f47a18; color: #fff; font-size: 13px; font-weight: 700; text-decoration: none; }
        button.office-location-card__contact { border: 0; cursor: pointer; font-family: inherit; }
        .office-location-card__contact:hover { background: #e8520c; }
        .office-contact-modal[hidden] { display: none !important; }
        .office-contact-modal { position: fixed; z-index: 2147483647; inset: 0; display: grid; place-items: center; padding: 24px; background: rgba(27,35,45,.58); backdrop-filter: blur(4px); -webkit-backdrop-filter: blur(4px); }
        .office-contact-modal__dialog { position: relative; width: min(680px,100%); padding: 26px; border: 1px solid #f4d8c7; border-radius: 24px; background: linear-gradient(140deg,#fff 0%,#fffaf5 100%); box-shadow: 0 24px 70px rgba(22,29,38,.28); font-family: 'Inter Tight',sans-serif; }
        .office-contact-modal__close { position: absolute; top: -16px; right: -16px; display: grid; width: 50px; height: 50px; place-items: center; border: 1px solid #e6e9ed; border-radius: 50%; background: #fff; color: #68778a; cursor: pointer; font: 700 28px/1 Arial,sans-serif; box-shadow: 0 4px 14px rgba(20,30,40,.12); }
        .office-contact-modal__list { display: grid; gap: 14px; }
        .office-contact-modal__item { display: grid; min-height: 94px; grid-template-columns: 58px minmax(0,1fr) 20px; align-items: center; gap: 16px; padding: 14px 20px; border: 1px solid #ffdfcc; border-radius: 19px; background: rgba(255,255,255,.96); color: #5c3922; text-decoration: none; }
        .office-contact-modal__icon { display: grid; width: 56px; height: 56px; place-items: center; border-radius: 50%; background: #e8520c; color: #fff; }
        .office-contact-modal__icon svg { width: 34px; height: 34px; fill: none; stroke: currentColor; stroke-width: 2.1; stroke-linecap: round; stroke-linejoin: round; }
        .office-contact-modal__zalo { display: block; width: 56px; height: 56px; object-fit: contain; }
        .office-contact-modal__label { display: block; margin-bottom: 4px; color: #7b807d; font-size: 16px; }
        .office-contact-modal__value { display: block; color: #633c20; font-size: 24px; font-weight: 700; line-height: 1.2; }
        .office-contact-modal__value--phone { color: #e8520c; }
        .office-contact-modal__arrow { color: #a0aaa7; font: 700 27px/1 Arial,sans-serif; }
        .office-contact-modal__status { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-top: 24px; padding-top: 20px; border-top: 1px dashed #ffd7bf; color: #7b807d; font-size: 15px; }
        .office-contact-modal__status span { display: inline-flex; align-items: center; gap: 7px; }
        .office-contact-modal__status i { width: 12px; height: 12px; border-radius: 50%; background: #57c96d; box-shadow: 0 0 0 5px #e8f7e9; }
        .office-contact-modal__status strong { color: #3f3027; }
        @media(max-width:560px) { .office-contact-modal { padding: 18px; } .office-contact-modal__dialog { padding: 22px 14px 16px; border-radius: 20px; } .office-contact-modal__close { top: -13px; right: -8px; width: 44px; height: 44px; font-size: 25px; } .office-contact-modal__list { gap: 10px; } .office-contact-modal__item { min-height: 82px; grid-template-columns: 48px minmax(0,1fr) 14px; gap: 10px; padding: 12px; border-radius: 15px; } .office-contact-modal__icon,.office-contact-modal__zalo { width: 46px; height: 46px; } .office-contact-modal__icon svg { width: 28px; height: 28px; } .office-contact-modal__label { font-size: 13px; } .office-contact-modal__value { font-size: 19px; } .office-contact-modal__status { margin-top: 18px; padding-top: 15px; font-size: 12px; } }
        @media(max-width:650px) { .office-city-nav { gap: 7px; margin-bottom: 22px; } .office-city-nav a { min-height: 36px; padding: 0 12px; font-size: 12px; } .office-location-group { margin-bottom: 22px; } .office-location-group h2 { font-size: 18px; } .office-location-grid { grid-template-columns: 1fr; gap: 9px; } .office-location-card { min-height: 84px; padding: 13px; } .office-location-card__copy strong { font-size: 14px; } .office-location-card__copy small { font-size: 12px; } .office-location-card__contact { min-width: 72px; min-height: 37px; padding: 0 11px; font-size: 12px; } }
    </style>
</head>
<body class="booking-page">
    <header class="site-header">
        <a class="brand" href="<?php echo esc_url( home_url('/#trang-chu') ); ?>" aria-label="Futa Hà Sơn - Trang chủ">
            <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/Logo-Futa-Ha-Son.png' ); ?>" alt="Futa Hà Sơn" class="brand__logo">
        </a>
        <nav class="main-nav" id="main-nav" aria-label="Điều hướng chính">
            <a href="<?php echo esc_url( home_url('/#trang-chu') ); ?>">Trang chủ</a>
            <a href="<?php echo esc_url( home_url('/dat-ve-xe-truc-tuyen/') ); ?>" aria-current="page">Đặt vé</a>
            <a href="<?php echo esc_url( home_url('/van-phong/') ); ?>" aria-current="page">Văn phòng</a>
            <a href="<?php echo esc_url( home_url('/hoa-don/') ); ?>">Hóa đơn</a>
            <a href="<?php echo esc_url( home_url('/gioi-thieu/') ); ?>">Giới thiệu</a>
            <a href="<?php echo esc_url( home_url('/lien-he/') ); ?>">Liên hệ</a>
        </nav>
        <a class="header-cta" href="tel:0941859966">Đặt vé ngay</a>
        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="main-nav" aria-label="Mở menu"><span></span><span></span><span></span></button>
    </header>

    <section class="booking-page__search-band" aria-label="Tìm chuyến xe">
        <form class="booking-page__form" id="booking-page-form" novalidate>
            <div class="booking-page__field booking-page__field--origin"><span aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><div class="field-copy"><input id="booking-page-origin" type="hidden" value=""><button class="location-select-button" type="button" aria-haspopup="listbox" aria-expanded="false" aria-controls="booking-page-origin-menu"><span class="location-select-value">Chọn điểm đi</span><span class="location-chevron" aria-hidden="true"></span></button></div><div class="location-menu" id="booking-page-origin-menu" role="listbox" aria-label="Chọn điểm đi" hidden></div></div>
            <button class="booking-page__swap" type="button" id="booking-page-swap" aria-label="Đổi điểm đi và điểm đến"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 8h15m-4-4 4 4-4 4M20 16H5m4 4-4-4 4-4"/></svg></button>
            <div class="booking-page__field booking-page__field--destination"><span aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 21V4m0 1c5-3 10 3 16 0v10c-6 3-11-3-16 0"/></svg></span><div class="field-copy"><input id="booking-page-destination" type="hidden" value=""><button class="location-select-button" type="button" aria-haspopup="listbox" aria-expanded="false" aria-controls="booking-page-destination-menu"><span class="location-select-value">Chọn điểm đến</span><span class="location-chevron" aria-hidden="true"></span></button></div><div class="location-menu" id="booking-page-destination-menu" role="listbox" aria-label="Chọn điểm đến" hidden></div></div>
            <div class="booking-page__field booking-page__field--date"><span aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></svg></span><div class="field-copy"><input id="booking-page-date" type="hidden" value=""><button class="date-select-button" type="button" aria-haspopup="dialog" aria-expanded="false" aria-controls="booking-page-calendar"><span class="date-select-value">Chọn ngày đi</span><span class="location-chevron" aria-hidden="true"></span></button></div><div class="date-calendar" id="booking-page-calendar" role="dialog" aria-label="Chọn ngày đi" hidden><div class="date-calendar__header"><button type="button" class="calendar-prev" aria-label="Tháng trước">‹</button><strong class="calendar-month"></strong><button type="button" class="calendar-next" aria-label="Tháng sau">›</button></div><div class="calendar-weekdays" role="row"><span>T 2</span><span>T 3</span><span>T 4</span><span>T 5</span><span>T 6</span><span>T 7</span><span>CN</span></div><div class="calendar-days" role="grid"></div><div class="date-calendar__footer"><button type="button" class="calendar-clear">Xóa</button><button type="button" class="calendar-today">Hôm nay</button></div></div></div>
            <button class="booking-page__submit" type="submit"><svg viewBox="0 0 24 24" aria-hidden="true" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><circle cx="10.8" cy="10.8" r="6.3"/><path d="m16 16 4.2 4.2"/></svg>Tìm chuyến</button>
        </form>
        <p class="booking-page__message" id="booking-page-message" role="status" aria-live="polite"></p>
    </section>
    <main class="booking-page__main office-page__main">
        <nav class="booking-page__breadcrumb" aria-label="Đường dẫn"><a href="<?php echo esc_url( home_url('/') ); ?>" aria-label="Trang chủ"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3 10 9-7 9 7"/><path d="M5 9v11h14V9M9 20v-7h6v7"/></svg></a><span aria-hidden="true">/</span><span>Văn Phòng</span></nav>
        <h1 class="booking-page__title">Địa Chỉ Văn Phòng | Xe FUTA Hà Sơn</h1>
        <nav class="office-city-nav" aria-label="Chọn tỉnh thành">
            <a href="#van-phong-ha-noi">Hà Nội</a><a href="#van-phong-lao-cai">Lào Cai</a><a href="#van-phong-nghe-an">Nghệ An</a><a href="#van-phong-thai-nguyen">Thái Nguyên</a><a href="#van-phong-ninh-binh">Ninh Bình</a><a href="#van-phong-da-nang">Đà Nẵng</a><a href="#van-phong-bac-giang">Bắc Giang</a>
        </nav>
        <div class="office-locations">
            <section class="office-location-group" id="van-phong-ha-noi"><h2>Văn Phòng FUTA Hà Sơn Tại Hà Nội</h2><div class="office-location-grid">
                <article class="office-location-card"><div class="office-location-card__copy"><strong>Bến Xe Mỹ Đình</strong><small>20 Phạm Hùng, Mỹ Đình 2, Nam Từ Liêm</small></div><button class="office-location-card__contact" type="button">Liên Hệ</button></article>
                <article class="office-location-card"><div class="office-location-card__copy"><strong>Bến Xe Nước Ngầm</strong><small>1 Ngọc Hồi, Hoàng Liệt, Hoàng Mai</small></div><button class="office-location-card__contact" type="button">Liên Hệ</button></article>
                <article class="office-location-card"><div class="office-location-card__copy"><strong>Bến Xe Gia Lâm</strong><small>70 Ngô Gia Khảm, Ngọc Lâm, Long Biên</small></div><button class="office-location-card__contact" type="button">Liên Hệ</button></article>
                <article class="office-location-card"><div class="office-location-card__copy"><strong>Bến Xe Giáp Bát</strong><small>KM6 Giải Phóng, Giáp Bát, Hoàng Mai</small></div><button class="office-location-card__contact" type="button">Liên Hệ</button></article>
                <article class="office-location-card"><div class="office-location-card__copy"><strong>Văn Phòng Kim Anh</strong><small>Thôn Thạch Lỗi, xã Thanh Xuân, Sóc Sơn</small></div><button class="office-location-card__contact" type="button">Liên Hệ</button></article>
                <article class="office-location-card"><div class="office-location-card__copy"><strong>Văn Phòng Yên Nghĩa</strong><small>Khu A, khu DV Do Lộ, Yên Nghĩa, Hà Đông</small></div><button class="office-location-card__contact" type="button">Liên Hệ</button></article>
                <article class="office-location-card"><div class="office-location-card__copy"><strong>Văn Phòng Giải Phóng</strong><small>679 Giải Phóng, Giáp Bát, Hoàng Mai</small></div><button class="office-location-card__contact" type="button">Liên Hệ</button></article>
                <article class="office-location-card"><div class="office-location-card__copy"><strong>Văn Phòng Trần Nhật Duật</strong><small>78 Trần Nhật Duật, Đồng Xuân, Hoàn Kiếm</small></div><button class="office-location-card__contact" type="button">Liên Hệ</button></article>
                <article class="office-location-card"><div class="office-location-card__copy"><strong>Văn Phòng Nguyễn Hoàng</strong><small>270 Nguyễn Hoàng, Mỹ Đình 2, Nam Từ Liêm</small></div><button class="office-location-card__contact" type="button">Liên Hệ</button></article>
                <article class="office-location-card"><div class="office-location-card__copy"><strong>Văn Phòng Sơn Tây</strong><small>51 Tùng Thiện, Phường Tùng Thiện</small></div><button class="office-location-card__contact" type="button">Liên Hệ</button></article>
            </div></section>
            <section class="office-location-group" id="van-phong-lao-cai"><h2>Văn Phòng FUTA Hà Sơn Tại Lào Cai</h2><div class="office-location-grid">
                <article class="office-location-card"><div class="office-location-card__copy"><strong>Bến Xe Trung Tâm Lào Cai</strong><small>Tổ 13, Phường Cam Đường</small></div><button class="office-location-card__contact" type="button">Liên Hệ</button></article>
                <article class="office-location-card"><div class="office-location-card__copy"><strong>Văn Phòng Nguyễn Huệ</strong><small>025 Nguyễn Huệ, Phường Lào Cai</small></div><button class="office-location-card__contact" type="button">Liên Hệ</button></article>
                <article class="office-location-card"><div class="office-location-card__copy"><strong>Văn Phòng An Dương Vương</strong><small>016 An Dương Vương, Phường Cốc Lếu</small></div><button class="office-location-card__contact" type="button">Liên Hệ</button></article>
                <article class="office-location-card"><div class="office-location-card__copy"><strong>Văn Phòng Phan Đình Phùng</strong><small>062 Phan Đình Phùng, Phường Phố Mới</small></div><button class="office-location-card__contact" type="button">Liên Hệ</button></article>
                <article class="office-location-card"><div class="office-location-card__copy"><strong>Bến Xe Sapa</strong><small>Phường Sapa, Thị Xã Sapa</small></div><button class="office-location-card__contact" type="button">Liên Hệ</button></article>
                <article class="office-location-card"><div class="office-location-card__copy"><strong>Văn Phòng Bắc Hà</strong><small>BX Bắc Hà, Thị Trấn Bắc Hà</small></div><button class="office-location-card__contact" type="button">Liên Hệ</button></article>
                <article class="office-location-card"><div class="office-location-card__copy"><strong>Văn Phòng Bảo Hà</strong><small>Thôn Ngầm Thìn, Xã Tân Thượng, Văn Bàn</small></div><button class="office-location-card__contact" type="button">Liên Hệ</button></article>
                <article class="office-location-card"><div class="office-location-card__copy"><strong>Văn Phòng Bảo Yên</strong><small>67 Võ Nguyên Giáp, Bảo Yên</small></div><button class="office-location-card__contact" type="button">Liên Hệ</button></article>
            </div></section>
            <section class="office-location-group" id="van-phong-nghe-an"><h2>Văn Phòng FUTA Hà Sơn Tại Nghệ An</h2><div class="office-location-grid">
                <article class="office-location-card"><div class="office-location-card__copy"><strong>Bến Xe Bắc Vinh</strong><small>Thăng Long, Nghi Kim</small></div><button class="office-location-card__contact" type="button">Liên Hệ</button></article>
                <article class="office-location-card"><div class="office-location-card__copy"><strong>Văn Phòng Lê Lợi</strong><small>77 Lê Lợi, TP Vinh</small></div><button class="office-location-card__contact" type="button">Liên Hệ</button></article>
                <article class="office-location-card"><div class="office-location-card__copy"><strong>Văn Phòng Diễn Châu</strong><small>Xóm Mai Thành, TT Diễn Thành, Diễn Châu</small></div><button class="office-location-card__contact" type="button">Liên Hệ</button></article>
            </div></section>
            <section class="office-location-group" id="van-phong-thai-nguyen"><h2>Văn Phòng FUTA Hà Sơn Tại Thái Nguyên</h2><div class="office-location-grid">
                <article class="office-location-card"><div class="office-location-card__copy"><strong>Văn Phòng Bến Xe Thái Nguyên</strong><small>Ngõ 398 Thống Nhất, Phường Đồng Quang</small></div><button class="office-location-card__contact" type="button">Liên Hệ</button></article>
            </div></section>
            <section class="office-location-group" id="van-phong-ninh-binh"><h2>Văn Phòng FUTA Hà Sơn Tại Ninh Bình</h2><div class="office-location-grid">
                <article class="office-location-card"><div class="office-location-card__copy"><strong>Bến Xe Ninh Bình</strong><small>20 Lê Đại Hành, Vân Gia</small></div><button class="office-location-card__contact" type="button">Liên Hệ</button></article>
            </div></section>
            <section class="office-location-group" id="van-phong-da-nang"><h2>Văn Phòng FUTA Hà Sơn Tại Đà Nẵng</h2><div class="office-location-grid">
                <article class="office-location-card"><div class="office-location-card__copy"><strong>Văn Phòng Đà Nẵng</strong><small>92 Nam Trân, Hòa Khánh</small></div><button class="office-location-card__contact" type="button">Liên Hệ</button></article>
            </div></section>
            <section class="office-location-group" id="van-phong-bac-giang"><h2>Văn Phòng FUTA Hà Sơn Tại Bắc Giang</h2><div class="office-location-grid">
                <article class="office-location-card"><div class="office-location-card__copy"><strong>Văn Phòng Bắc Giang</strong><small>101D BX Bắc Giang – 482 Xương Giang</small></div><button class="office-location-card__contact" type="button">Liên Hệ</button></article>
            </div></section>
        </div>
        <div hidden id="booking-page-departures"></div><div hidden id="booking-page-arrivals"></div>
    </main>

    <div class="office-contact-modal" id="office-contact-modal" hidden>
        <section class="office-contact-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="office-contact-modal-title">
            <h2 id="office-contact-modal-title" hidden>Thông tin liên hệ</h2>
            <button class="office-contact-modal__close" type="button" aria-label="Đóng bảng liên hệ">×</button>
            <div class="office-contact-modal__list">
                <a class="office-contact-modal__item" href="tel:1900575725"><span class="office-contact-modal__icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2A19.8 19.8 0 0 1 3.08 5.18 2 2 0 0 1 5.06 3h3a2 2 0 0 1 2 1.72l.45 3.15a2 2 0 0 1-.57 1.7L8.1 11.42a16 16 0 0 0 4.48 4.48l1.85-1.84a2 2 0 0 1 1.7-.57l3.15.45a2 2 0 0 1 1.72 1.98Z"/></svg></span><span><span class="office-contact-modal__label">Tổng Đài Đặt Vé 24/7</span><strong class="office-contact-modal__value office-contact-modal__value--phone">1900 57 57 25</strong></span><span class="office-contact-modal__arrow" aria-hidden="true">›</span></a>
                <a class="office-contact-modal__item" href="https://zalo.me/436222969140738015" target="_blank" rel="noopener noreferrer"><img class="office-contact-modal__zalo" src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/Logo-Zalo.png' ); ?>" alt=""><strong class="office-contact-modal__value">Zalo Chat Hỗ Trợ</strong><span class="office-contact-modal__arrow" aria-hidden="true">›</span></a>
                <a class="office-contact-modal__item" href="tel:19006776"><span class="office-contact-modal__icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2A19.8 19.8 0 0 1 3.08 5.18 2 2 0 0 1 5.06 3h3a2 2 0 0 1 2 1.72l.45 3.15a2 2 0 0 1-.57 1.7L8.1 11.42a16 16 0 0 0 4.48 4.48l1.85-1.84a2 2 0 0 1 1.7-.57l3.15.45a2 2 0 0 1 1.72 1.98Z"/></svg></span><span><span class="office-contact-modal__label">Gửi/Nhận Hàng Hóa</span><strong class="office-contact-modal__value office-contact-modal__value--phone">1900 6776</strong></span><span class="office-contact-modal__arrow" aria-hidden="true">›</span></a>
            </div>
            <div class="office-contact-modal__status"><span><i aria-hidden="true"></i>Đang Hoạt Động</span><strong>Phục Vụ 24/7</strong></div>
        </section>
    </div>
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
        (() => {
            const routes = new Map([
                ['Hà Nội', ['Nghệ An', 'Huế', 'Đà Nẵng', 'Bảo Hà', 'Bảo Yên', 'Bắc Hà', 'Lào Cai', 'Sapa']],
                ['Sơn Tây', ['Lào Cai', 'Sapa']], ['Bắc Giang', ['Sapa']],
                ['Nghệ An', ['Hà Nội', 'Đà Nẵng']], ['Huế', ['Hà Nội', 'Ninh Bình']],
                ['Đà Nẵng', ['Hà Nội', 'Nghệ An', 'Ninh Bình']], ['Bảo Hà', ['Hà Nội']],
                ['Bảo Yên', ['Hà Nội']], ['Bắc Hà', ['Hà Nội']], ['Lào Cai', ['Hà Nội', 'Sơn Tây']],
                ['Sapa', ['Hà Nội', 'Sơn Tây', 'Bắc Giang', 'Ninh Bình', 'Thái Nguyên']],
                ['Ninh Bình', ['Huế', 'Đà Nẵng', 'Sapa']], ['Thái Nguyên', ['Sapa']]
            ]);
            const featuredRoutes = [
                { from: 'Hà Nội', to: 'Sapa', distance: '320 Km', duration: '6,5 Tiếng' },
                { from: 'Hà Nội', to: 'Lào Cai', distance: '290 Km', duration: '5,5 Tiếng' },
                { from: 'Hà Nội', to: 'Nghệ An', distance: '290 Km', duration: '5,5 Tiếng' },
                { from: 'Hà Nội', to: 'Huế', distance: '680 Km', duration: '12 Tiếng' },
                { from: 'Hà Nội', to: 'Đà Nẵng', distance: '750 Km', duration: '13 Tiếng' }
            ];
            const origin = document.querySelector('#booking-page-origin');
            const destination = document.querySelector('#booking-page-destination');
            const date = document.querySelector('#booking-page-date');
            const form = document.querySelector('#booking-page-form');
            const message = document.querySelector('#booking-page-message');
            const originField = document.querySelector('.booking-page__field--origin');
            const destinationField = document.querySelector('.booking-page__field--destination');
            const locationGroups = [
                ['HÀ NỘI', ['Hà Nội', 'Sơn Tây']], ['BẮC GIANG', ['Bắc Giang']],
                ['NGHỆ AN', ['Nghệ An']], ['THỪA THIÊN HUẾ', ['Huế']], ['ĐÀ NẴNG', ['Đà Nẵng']],
                ['LÀO CAI', ['Bảo Hà', 'Bảo Yên', 'Bắc Hà', 'Lào Cai', 'Sapa']],
                ['NINH BÌNH', ['Ninh Bình']], ['THÁI NGUYÊN', ['Thái Nguyên']]
            ];
            const pinIcon = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg>';
            const locationPickers = [originField, destinationField].map((field) => ({
                field,
                button: field.querySelector('.location-select-button'),
                menu: field.querySelector('.location-menu'),
                value: field.querySelector('input[type="hidden"]'),
                label: field.querySelector('.location-select-value')
            }));
            const [originPicker, destinationPicker] = locationPickers;
            const populateLocationMenu = (menu) => {
                menu.replaceChildren(...locationGroups.map(([groupName, names]) => {
                    const availableNames = names.filter((name) => routes.has(name));
                    if (!availableNames.length) return null;
                    const group = document.createElement('div');
                    group.className = 'location-group';
                    const heading = document.createElement('p');
                    heading.className = 'location-group__title';
                    heading.innerHTML = `${pinIcon}${groupName}`;
                    group.append(heading);
                    availableNames.forEach((name) => {
                        const option = document.createElement('button');
                        option.type = 'button';
                        option.setAttribute('role', 'option');
                        option.setAttribute('aria-selected', 'false');
                        option.dataset.value = name;
                        option.innerHTML = `<span class="location-item__icon">${pinIcon}</span>`;
                        option.append(document.createTextNode(name));
                        group.append(option);
                    });
                    return group;
                }).filter(Boolean));
            };
            locationPickers.forEach(({ menu }) => {
                populateLocationMenu(menu);
                document.body.append(menu);
            });
            const today = new Date();
            today.setHours(0, 0, 0, 0);
            const dateButton = document.querySelector('.booking-page__field--date .date-select-button');
            const dateField = document.querySelector('.booking-page__field--date');
            const dateCalendar = document.querySelector('#booking-page-calendar');
            document.body.append(dateCalendar);
            const calendarMonth = dateCalendar.querySelector('.calendar-month');
            const calendarDays = dateCalendar.querySelector('.calendar-days');
            let visibleMonth = new Date(today.getFullYear(), today.getMonth(), 1);
            let selectedDate = null;
            const monthNames = ['Tháng Một', 'Tháng Hai', 'Tháng Ba', 'Tháng Tư', 'Tháng Năm', 'Tháng Sáu', 'Tháng Bảy', 'Tháng Tám', 'Tháng Chín', 'Tháng Mười', 'Tháng Mười Một', 'Tháng Mười Hai'];
            const dateKey = (value) => `${value.getFullYear()}-${String(value.getMonth() + 1).padStart(2, '0')}-${String(value.getDate()).padStart(2, '0')}`;
            const formatDate = (value) => new Intl.DateTimeFormat('vi-VN', { day: '2-digit', month: '2-digit', year: 'numeric' }).format(value);
            const closeLocationMenus = () => locationPickers.forEach(({ menu, button }) => {
                menu.hidden = true;
                button.setAttribute('aria-expanded', 'false');
            });
            const positionLocationMenu = ({ field, menu }) => {
                const rect = field.getBoundingClientRect();
                const width = Math.min(Math.max(rect.width - 2, 240), window.innerWidth - 32);
                const left = Math.max(16, Math.min(rect.left, window.innerWidth - width - 16));
                menu.style.top = `${rect.bottom + 8}px`;
                menu.style.left = `${left}px`;
                menu.style.width = `${width}px`;
                menu.style.maxHeight = `${Math.max(120, Math.min(260, window.innerHeight - rect.bottom - 16))}px`;
            };
            const updateLocationPicker = (picker, value) => {
                picker.value.value = value;
                picker.label.textContent = value || (picker === originPicker ? 'Chọn điểm đi' : 'Chọn điểm đến');
                picker.menu.querySelectorAll('[role="option"]').forEach((option) => {
                    option.setAttribute('aria-selected', String(option.dataset.value === value));
                });
            };
            const syncDestinationOptions = () => {
                const allowed = routes.get(origin.value) || [...routes.keys()].filter((name) => name !== origin.value);
                destinationPicker.menu.querySelectorAll('[role="option"]').forEach((option) => {
                    option.hidden = Boolean(origin.value) && !allowed.includes(option.dataset.value);
                });
                destinationPicker.menu.querySelectorAll('.location-group').forEach((group) => {
                    group.hidden = !group.querySelector('[role="option"]:not([hidden])');
                });
                if (destination.value && !allowed.includes(destination.value)) updateLocationPicker(destinationPicker, '');
            };
            const openLocationPicker = (picker) => {
                closeLocationMenus();
                if (picker === destinationPicker) syncDestinationOptions();
                positionLocationMenu(picker);
                picker.menu.hidden = false;
                picker.button.setAttribute('aria-expanded', 'true');
                picker.menu.querySelector('[role="option"]:not([hidden])')?.focus();
            };
            const closeCalendar = () => {
                dateCalendar.hidden = true;
                dateButton.setAttribute('aria-expanded', 'false');
            };
            const positionDateCalendar = () => {
                const rect = dateField.getBoundingClientRect();
                const width = Math.min(280, window.innerWidth - 32);
                const left = Math.max(16, Math.min(rect.left + (rect.width - width) / 2, window.innerWidth - width - 16));
                dateCalendar.style.top = `${rect.bottom + 8}px`;
                dateCalendar.style.left = `${left}px`;
                dateCalendar.style.width = `${width}px`;
                dateCalendar.style.maxHeight = `${Math.max(120, Math.min(330, window.innerHeight - rect.bottom - 16))}px`;
            };
            const renderCalendar = () => {
                const year = visibleMonth.getFullYear();
                const month = visibleMonth.getMonth();
                calendarMonth.textContent = `${monthNames[month]} ${year}`;
                dateCalendar.querySelector('.calendar-prev').disabled = visibleMonth <= new Date(today.getFullYear(), today.getMonth(), 1);
                calendarDays.replaceChildren();
                const firstDay = new Date(year, month, 1);
                const mondayOffset = (firstDay.getDay() + 6) % 7;
                const startDate = new Date(year, month, 1 - mondayOffset);
                for (let index = 0; index < 42; index += 1) {
                    const day = new Date(startDate.getFullYear(), startDate.getMonth(), startDate.getDate() + index);
                    const dayButton = document.createElement('button');
                    dayButton.type = 'button';
                    dayButton.className = 'calendar-day';
                    dayButton.textContent = String(day.getDate());
                    dayButton.setAttribute('role', 'gridcell');
                    dayButton.setAttribute('aria-label', new Intl.DateTimeFormat('vi-VN', { dateStyle: 'full' }).format(day));
                    if (day.getMonth() !== month) dayButton.classList.add('is-outside-month');
                    if (day < today) {
                        dayButton.disabled = true;
                        dayButton.classList.add('is-past');
                    }
                    if (dateKey(day) === dateKey(today)) dayButton.classList.add('is-today');
                    if (selectedDate && dateKey(day) === dateKey(selectedDate)) dayButton.classList.add('is-selected');
                    dayButton.addEventListener('click', () => {
                        selectedDate = day;
                        date.value = dateKey(day);
                        dateButton.querySelector('.date-select-value').textContent = formatDate(day);
                        renderCalendar();
                        closeCalendar();
                        message.textContent = '';
                        dateButton.focus();
                    });
                    calendarDays.append(dayButton);
                }
            };
            dateButton.addEventListener('click', () => {
                const shouldOpen = dateCalendar.hidden;
                closeLocationMenus();
                if (!shouldOpen) {
                    closeCalendar();
                    return;
                }
                renderCalendar();
                positionDateCalendar();
                dateCalendar.hidden = false;
                dateButton.setAttribute('aria-expanded', 'true');
            });
            dateCalendar.querySelector('.calendar-prev').addEventListener('click', () => {
                visibleMonth = new Date(visibleMonth.getFullYear(), visibleMonth.getMonth() - 1, 1);
                renderCalendar();
            });
            dateCalendar.querySelector('.calendar-next').addEventListener('click', () => {
                visibleMonth = new Date(visibleMonth.getFullYear(), visibleMonth.getMonth() + 1, 1);
                renderCalendar();
            });
            dateCalendar.querySelector('.calendar-today').addEventListener('click', () => {
                selectedDate = new Date(today);
                date.value = dateKey(today);
                dateButton.querySelector('.date-select-value').textContent = formatDate(today);
                visibleMonth = new Date(today.getFullYear(), today.getMonth(), 1);
                renderCalendar();
                closeCalendar();
                dateButton.focus();
            });
            dateCalendar.querySelector('.calendar-clear').addEventListener('click', () => {
                selectedDate = null;
                date.value = '';
                dateButton.querySelector('.date-select-value').textContent = 'Chọn ngày đi';
                renderCalendar();
                closeCalendar();
                dateButton.focus();
            });
            locationPickers.forEach((picker) => {
                picker.button.addEventListener('click', () => {
                    const shouldOpen = picker.button.getAttribute('aria-expanded') !== 'true';
                    closeLocationMenus();
                    if (shouldOpen) openLocationPicker(picker);
                });
                picker.menu.addEventListener('click', (event) => {
                    const option = event.target.closest('[role="option"]');
                    if (!option) return;
                    updateLocationPicker(picker, option.dataset.value);
                    closeLocationMenus();
                    if (picker === originPicker) {
                        updateLocationPicker(destinationPicker, '');
                        syncDestinationOptions();
                        openLocationPicker(destinationPicker);
                    } else picker.button.focus();
                    message.textContent = '';
                });
            });
            const renderRouteCards = (target, items, getFrom, getTo) => {
                target.replaceChildren(...items.map((route) => {
                    const row = document.createElement('article');
                    row.className = 'booking-route-card__row';
                    const copy = document.createElement('div');
                    copy.className = 'booking-route-card__copy';
                    const title = document.createElement('strong');
                    title.textContent = `${getFrom(route)} → ${getTo(route)}`;
                    const details = document.createElement('small');
                    details.textContent = `${route.distance}  ·  ${route.duration}`;
                    copy.append(title, details);
                    const button = document.createElement('button');
                    button.type = 'button';
                    button.className = 'booking-route-card__book';
                    button.textContent = 'Đặt Vé';
                    button.addEventListener('click', () => {
                        updateLocationPicker(originPicker, getFrom(route));
                        syncDestinationOptions();
                        updateLocationPicker(destinationPicker, getTo(route));
                        message.textContent = '';
                        form.requestSubmit();
                    });
                    row.append(copy, button);
                    return row;
                }));
            };
            renderRouteCards(document.querySelector('#booking-page-departures'), featuredRoutes, (route) => route.from, (route) => route.to);
            renderRouteCards(document.querySelector('#booking-page-arrivals'), featuredRoutes, (route) => route.to, (route) => route.from);
            document.querySelector('#booking-page-swap').addEventListener('click', () => {
                const oldOrigin = origin.value;
                const oldDestination = destination.value;
                if (!oldDestination || !routes.has(oldDestination)) return;
                updateLocationPicker(originPicker, oldDestination);
                syncDestinationOptions();
                updateLocationPicker(destinationPicker, (routes.get(oldDestination) || []).includes(oldOrigin) ? oldOrigin : '');
                message.textContent = '';
            });
            document.addEventListener('click', (event) => {
                if (!locationPickers.some(({ field, menu }) => field.contains(event.target) || menu.contains(event.target))) closeLocationMenus();
                if (!dateField.contains(event.target) && !dateCalendar.contains(event.target)) closeCalendar();
            });
            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') closeLocationMenus();
                if (event.key === 'Escape' && !dateCalendar.hidden) {
                    closeCalendar();
                    dateButton.focus();
                }
            });
            window.addEventListener('scroll', () => locationPickers.forEach((picker) => {
                if (!picker.menu.hidden) positionLocationMenu(picker);
            }), true);
            window.addEventListener('scroll', () => {
                if (!dateCalendar.hidden) positionDateCalendar();
            }, true);
            window.addEventListener('resize', () => locationPickers.forEach((picker) => {
                if (!picker.menu.hidden) positionLocationMenu(picker);
            }));
            window.addEventListener('resize', () => {
                if (!dateCalendar.hidden) positionDateCalendar();
            });
            const slug = (value) => value.normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/[đĐ]/g, 'd').toLowerCase().trim().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
            form.addEventListener('submit', (event) => {
                event.preventDefault();
                if (!origin.value || !destination.value || !date.value) {
                    message.textContent = 'Vui lòng chọn đầy đủ điểm đi, điểm đến và ngày đi.';
                    return;
                }
                if (!(routes.get(origin.value) || []).includes(destination.value)) {
                    message.textContent = 'Tuyến đường này hiện chưa được hỗ trợ.';
                    return;
                }
                const result = new URL(<?php echo wp_json_encode( home_url('/ve-xe/') ); ?> + slug(origin.value) + '-' + slug(destination.value), window.location.href);
                result.searchParams.set('from', origin.value);
                result.searchParams.set('to', destination.value);
                result.searchParams.set('ngay', date.value);
                window.location.assign(result.href);
            });
            const contactModal = document.querySelector('#office-contact-modal');
            const contactClose = contactModal.querySelector('.office-contact-modal__close');
            let lastContactTrigger = null;
            document.querySelectorAll('.office-location-card__contact').forEach((button) => button.addEventListener('click', () => {
                lastContactTrigger = button;
                contactModal.hidden = false;
                contactClose.focus();
            }));
            const closeContactModal = () => {
                contactModal.hidden = true;
                lastContactTrigger?.focus();
            };
            contactClose.addEventListener('click', closeContactModal);
            contactModal.addEventListener('click', (event) => { if (event.target === contactModal) closeContactModal(); });
            document.addEventListener('keydown', (event) => { if (event.key === 'Escape' && !contactModal.hidden) closeContactModal(); });
            const menuButton = document.querySelector('.menu-toggle');
            const nav = document.querySelector('#main-nav');
            menuButton.addEventListener('click', () => {
                const isOpen = menuButton.getAttribute('aria-expanded') !== 'true';
                menuButton.setAttribute('aria-expanded', String(isOpen));
                nav.classList.toggle('is-open', isOpen);
            });
        })();
    </script>
    <?php wp_footer(); ?>
</body>
</html>
