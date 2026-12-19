<?php
/**
 * Snippet Name: LKPTM WooCommerce App Sync Helper (v1.0.18)
 * Author: Mr. Nghi - Linh Kiện Pin Tháp Mười (linhkienpinthapmuoi.io.vn)
 * Hotline/Zalo: 0937915712
 *
 * Chức năng:
 * 1. Mở CORS (bao gồm OPTIONS preflight) cho phép app HTML/PWA/APK gọi REST API.
 * 2. Nhận ảnh đại diện (_lkptm_image_base64) và album (_lkptm_gallery_base64)
 *    định dạng JPG, PNG, WebP, GIF rồi lưu trực tiếp vào Media Library & gắn cho sản phẩm.
 * 3. Lưu/đọc các trường mở rộng: _lkptm_tech_specs, _lkptm_extra,
 *    _lkptm_youtube_url, _lkptm_custom_tabs, _lkptm_page_scripts.
 */

if (!defined('ABSPATH')) exit;

add_action('rest_api_init', function () {
    remove_filter('rest_pre_serve_request', 'rest_send_cors_headers');
    add_filter('rest_pre_serve_request', function ($value) {
        $origin = isset($_SERVER['HTTP_ORIGIN']) ? $_SERVER['HTTP_ORIGIN'] : '*';
        header('Access-Control-Allow-Origin: ' . $origin);
        header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');
        header('Access-Control-Allow-Credentials: true');
        header('Access-Control-Allow-Headers: Authorization, Content-Type, X-WP-Nonce, X-Requested-With');
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            status_header(200);
            exit();
        }
        return $value;
    });
}, 15);

add_action('init', function () {
    if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'OPTIONS'
        && isset($_SERVER['REQUEST_URI']) && strpos($_SERVER['REQUEST_URI'], '/wp-json/') !== false) {
        $origin = isset($_SERVER['HTTP_ORIGIN']) ? $_SERVER['HTTP_ORIGIN'] : '*';
        header('Access-Control-Allow-Origin: ' . $origin);
        header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');
        header('Access-Control-Allow-Credentials: true');
        header('Access-Control-Allow-Headers: Authorization, Content-Type, X-WP-Nonce, X-Requested-With');
        status_header(200);
        exit();
    }
});

if (!function_exists('lkptm_save_base64_image')) {
    function lkptm_save_base64_image($data_url, $title = 'lkptm-product', $parent_id = 0) {
        if (!is_string($data_url) || strpos($data_url, 'data:image/') !== 0) {
            return 0;
        }
        if (!preg_match('/^data:image\/(jpeg|jpg|png|webp|gif);base64,(.+)$/i', $data_url, $m)) {
            return 0;
        }
        $ext = strtolower($m[1]) === 'jpeg' ? 'jpg' : strtolower($m[1]);
        $raw = base64_decode($m[2]);
        if (!$raw) return 0;

        $filename = sanitize_file_name($title . '-' . time() . '-' . wp_rand(100, 999) . '.' . $ext);
        $upload = wp_upload_bits($filename, null, $raw);
        if (!empty($upload['error'])) return 0;

        $filetype = wp_check_filetype($upload['file'], null);
        $attachment = array(
            'post_mime_type' => $filetype['type'],
            'post_title'     => sanitize_text_field($title),
            'post_content'   => '',
            'post_status'    => 'inherit'
        );
        $attach_id = wp_insert_attachment($attachment, $upload['file'], $parent_id);
        if (is_wp_error($attach_id) || !$attach_id) return 0;

        require_once ABSPATH . 'wp-admin/includes/image.php';
        $attach_data = wp_generate_attachment_metadata($attach_id, $upload['file']);
        wp_update_attachment_metadata($attach_id, $attach_data);
        return (int) $attach_id;
    }
}

function lkptm_process_product_images($product, $request, $creating) {
    $product_id = $product->get_id();
    if (!$product_id) return;

    $params = $request->get_params();
    $meta_list = isset($params['meta_data']) && is_array($params['meta_data']) ? $params['meta_data'] : array();
    $feat_b64 = '';
    $gal_b64 = null;

    foreach ($meta_list as $row) {
        if (!isset($row['key'])) continue;
        if ($row['key'] === '_lkptm_image_base64' && !empty($row['value'])) {
            $feat_b64 = $row['value'];
        }
        if ($row['key'] === '_lkptm_gallery_base64' && isset($row['value'])) {
            $gal_b64 = $row['value'];
        }
    }

    $title = sanitize_title($product->get_name() ?: 'san-pham');
    $changed = false;

    if ($feat_b64) {
        $attach_id = lkptm_save_base64_image($feat_b64, $title . '-thumb', $product_id);
        if ($attach_id > 0) {
            set_post_thumbnail($product_id, $attach_id);
            $product->set_image_id($attach_id);
            delete_post_meta($product_id, '_lkptm_image_base64');
            $changed = true;
        }
    }

    if ($gal_b64 !== null) {
        $arr = is_array($gal_b64) ? $gal_b64 : json_decode($gal_b64, true);
        if (is_array($arr)) {
            $gal_ids = array();
            foreach ($arr as $idx => $item) {
                if (is_numeric($item)) {
                    $gal_ids[] = (int) $item;
                } elseif (is_string($item) && strpos($item, 'data:image/') === 0) {
                    $gid = lkptm_save_base64_image($item, $title . '-album-' . ($idx + 1), $product_id);
                    if ($gid > 0) $gal_ids[] = $gid;
                }
            }
            if (!empty($gal_ids)) {
                $product->set_gallery_image_ids($gal_ids);
                update_post_meta($product_id, '_product_image_gallery', implode(',', $gal_ids));
                delete_post_meta($product_id, '_lkptm_gallery_base64');
                $changed = true;
            }
        }
    }

    if ($changed) {
        $product->save();
    }
}

add_action('woocommerce_rest_insert_product_object', 'lkptm_process_product_images', 10, 3);

// Tự động hiển thị tab Thông số kỹ thuật nếu có dữ liệu _lkptm_tech_specs
add_filter('woocommerce_product_tabs', function ($tabs) {
    global $product;
    if (!$product) return $tabs;
    $specs = get_post_meta($product->get_id(), '_lkptm_tech_specs', true);
    if (!empty($specs)) {
        $tabs['lkptm_tech_specs'] = array(
            'title'    => __('Thông số kỹ thuật', 'woocommerce'),
            'priority' => 25,
            'callback' => function () use ($specs) {
                echo wp_kses_post($specs);
            }
        );
    }
    return $tabs;
});
