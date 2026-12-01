<?php
function futa_ha_son_enqueue_assets() {
    wp_enqueue_style('futa-ha-son-output', get_template_directory_uri() . '/assets/css/output.css', array(), '2.8.0');
    wp_enqueue_style('futa-ha-son-theme', get_stylesheet_uri(), array('futa-ha-son-output'), '2.8.0');
}
add_action('wp_enqueue_scripts', 'futa_ha_son_enqueue_assets');
add_theme_support('title-tag');

function futa_ha_son_register_ticket_routes() {
    add_rewrite_rule('^ve-xe/([^/]+)/?$', 'index.php?futa_ticket_route=$matches[1]', 'top');
}
add_action('init', 'futa_ha_son_register_ticket_routes');

function futa_ha_son_ticket_query_vars($vars) {
    $vars[] = 'futa_ticket_route';
    return $vars;
}
add_filter('query_vars', 'futa_ha_son_ticket_query_vars');

function futa_ha_son_ticket_template($template) {
    if (get_query_var('futa_ticket_route')) {
        status_header(200);
        return get_template_directory() . '/page-ket-qua.php';
    }
    return $template;
}
add_filter('template_include', 'futa_ha_son_ticket_template');
add_action('after_switch_theme', 'flush_rewrite_rules');

function futa_ha_son_booking_settings_menu() {
    add_options_page('Kết nối đặt vé', 'Kết nối đặt vé', 'manage_options', 'futa-ha-son-booking', 'futa_ha_son_booking_settings_page');
}
add_action('admin_menu', 'futa_ha_son_booking_settings_menu');

function futa_ha_son_register_booking_setting() {
    register_setting('futa_ha_son_booking_settings', 'futa_ha_son_cf7_form_id', array('sanitize_callback' => 'absint'));
}
add_action('admin_init', 'futa_ha_son_register_booking_setting');

function futa_ha_son_booking_settings_page() {
    if (!current_user_can('manage_options')) {
        return;
    }
    $forms = get_posts(array('post_type' => 'wpcf7_contact_form', 'numberposts' => -1, 'post_status' => 'publish'));
    ?>
    <div class="wrap">
        <h1>Kết nối Contact Form 7 với đặt vé</h1>
        <?php if (!shortcode_exists('contact-form-7')) : ?>
            <div class="notice notice-error"><p>Hãy cài đặt và kích hoạt Contact Form 7 trước.</p></div>
        <?php elseif (!$forms) : ?>
            <div class="notice notice-warning"><p>Chưa có form Contact Form 7. Hãy tạo form trước, sau đó quay lại chọn form ở đây.</p></div>
        <?php endif; ?>
        <form method="post" action="options.php">
            <?php settings_fields('futa_ha_son_booking_settings'); ?>
            <table class="form-table"><tr>
                <th scope="row"><label for="futa_ha_son_cf7_form_id">Form nhận thông tin đặt vé</label></th>
                <td><select id="futa_ha_son_cf7_form_id" name="futa_ha_son_cf7_form_id">
                    <option value="0">— Chọn form —</option>
                    <?php foreach ($forms as $form) : ?>
                        <option value="<?php echo esc_attr($form->ID); ?>" <?php selected((int) get_option('futa_ha_son_cf7_form_id'), (int) $form->ID); ?>><?php echo esc_html($form->post_title); ?> (ID: <?php echo esc_html($form->ID); ?>)</option>
                    <?php endforeach; ?>
                </select><p class="description">Chọn form CF7 đang nhận email đặt vé. Flamingo sẽ lưu bản tin nếu plugin này đang bật.</p></td>
            </tr></table>
            <?php submit_button('Lưu kết nối'); ?>
        </form>
        <hr>
        <h2>Các mail-tag cần có trong form CF7</h2>
        <p>Bắt buộc: <code>customer-name</code>, <code>customer-phone</code>, <code>pickup</code>, <code>dropoff</code>, <code>trip-date</code>, <code>booking-code</code>.</p>
        <p>Trong tab Form, thêm trường ẩn <code>[hidden booking-code]</code>; trong tab Mail, thêm <code>[booking-code]</code> để email có cùng mã tra cứu với bảng xác nhận. Có thể thêm để nhận đủ chi tiết: <code>departure-time</code>, <code>vehicle</code>, <code>ticket-count</code>, <code>total</code>, <code>vat-request</code>, <code>tax-code</code>, <code>company</code>, <code>company-address</code>, <code>buyer-name</code>, <code>invoice-email</code>.</p>
        <p>Trong tab <strong>Mail</strong> của CF7, đặt người nhận tại <strong>To</strong> và dùng các mail-tag trên trong nội dung email. Flamingo tự lưu bản gửi khi khách đặt vé thành công.</p>
    </div>
    <?php
}
