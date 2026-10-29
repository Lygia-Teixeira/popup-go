<?php
/*
Plugin Name: Pop-up Go
Description: Gerenciador de pop-ups com controle de páginas, redirecionamento, carrossel de imagens e exibição sequencial.
Version: 8.6
Author: Lygia Ferreira
*/
if (!defined('ABSPATH')) exit;

function popup_go_register_post_type() {
    register_post_type('popup_go', array(
        'labels' => array('name'=>'Pop-ups','singular_name'=>'Pop-up','menu_name'=>'Pop-ups'),
        'public' => false,'show_ui' => true,'menu_icon' => 'dashicons-format-image','supports' => array('title')
    ));
}
add_action('init', 'popup_go_register_post_type');

function popup_go_register_image_size() {
    add_image_size('popup_go_image', 900, 800, false);
}
add_action('after_setup_theme', 'popup_go_register_image_size');

function popup_go_add_metaboxes() {
    add_meta_box('popup_go_settings', 'Configurações do Pop-up', 'popup_go_render_metabox', 'popup_go', 'normal', 'high');
}
add_action('add_meta_boxes', 'popup_go_add_metaboxes');

function popup_go_render_metabox($post){
    $images = get_post_meta($post->ID, 'popup_images', true);
    if (!is_array($images)) $images = [];
    $active = get_post_meta($post->ID, 'popup_active', true);
    $display = get_post_meta($post->ID, 'popup_display', true);
    $pages = get_post_meta($post->ID, 'popup_pages', true);
    wp_nonce_field('popup_go_save', 'popup_go_nonce');
    ?>
    <div>
        <label><strong>Imagens do pop-up:</strong></label><br>
        <p class="description">Selecione uma ou mais imagens. Com mais de uma, o pop-up exibirá um carrossel na ordem definida abaixo. Cada imagem pode ter seu próprio link de redirecionamento (opcional). Arraste as imagens para reordenar.</p>
        <input type="hidden" name="popup_images" id="popup_images" value="<?php echo esc_attr(wp_json_encode($images)); ?>">
        <div id="popup_images_preview" style="margin-top:10px;display:flex;flex-wrap:wrap;gap:10px;">
            <?php foreach ($images as $item):
                $img_id = isset($item['id']) ? intval($item['id']) : 0;
                $img_link = isset($item['link']) ? $item['link'] : '';
                $src = wp_get_attachment_image_url($img_id, 'medium');
                if (!$src) continue; ?>
                <div class="popup-go-thumb" data-id="<?php echo esc_attr($img_id); ?>" style="position:relative;width:150px;cursor:move;background:#fff;padding:4px;border:1px solid #dcdcde;border-radius:8px;">
                    <img src="<?php echo esc_url($src); ?>" style="max-width:100%;border-radius:8px;display:block;pointer-events:none;">
                    <button type="button" class="popup-go-remove-image" style="position:absolute;top:-8px;right:-8px;background:#ff4444;color:#fff;border:none;border-radius:50%;width:22px;height:22px;cursor:pointer;line-height:18px;">&times;</button>
                    <input type="url" class="popup-go-image-link" placeholder="Link desta imagem (opcional)" value="<?php echo esc_attr($img_link); ?>" style="width:100%;margin-top:6px;font-size:12px;box-sizing:border-box;">
                </div>
            <?php endforeach; ?>
        </div>
        <button type="button" class="button popup-go-upload" style="margin-top:10px;">Selecionar imagens</button>
    </div>
    <div style="margin-top:20px;">
        <label><input type="checkbox" name="popup_active" value="1" <?php checked($active,'1'); ?>> Ativar pop-up</label>
    </div>
    <div style="margin-top:20px;">
        <strong>Exibir em:</strong><br>
        <label><input type="radio" name="popup_display" value="home" <?php checked($display,'home'); ?>> Página inicial</label><br>
        <label><input type="radio" name="popup_display" value="all" <?php checked($display,'all'); ?>> Todas as páginas</label><br>
        <label><input type="radio" name="popup_display" value="specific" <?php checked($display,'specific'); ?>> Páginas específicas</label>
        <div id="popup_specific_pages" style="margin-top:10px;">
            <?php
            $all_pages = get_pages();
            echo '<select name="popup_pages[]" multiple style="width:100%;max-width:400px;">';
            foreach ($all_pages as $p) {
                $selected = (is_array($pages) && in_array($p->ID, $pages)) ? 'selected' : '';
                echo '<option value="'.$p->ID.'" '.$selected.'>'.esc_html($p->post_title).'</option>';
            }
            echo '</select>';
            ?>
        </div>
    </div>
    <?php
}

function popup_go_save_post($post_id){
    if (!isset($_POST['popup_go_nonce']) || !wp_verify_nonce($_POST['popup_go_nonce'], 'popup_go_save')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;
    $images_raw = isset($_POST['popup_images']) ? wp_unslash($_POST['popup_images']) : '';
    $decoded = json_decode($images_raw, true);
    $images = array();
    if (is_array($decoded)) {
        foreach ($decoded as $item) {
            $id = isset($item['id']) ? intval($item['id']) : 0;
            if (!$id) continue;
            $link = isset($item['link']) ? esc_url_raw($item['link']) : '';
            $images[] = array('id'=>$id, 'link'=>$link);
        }
    }
    update_post_meta($post_id, 'popup_images', $images);
    update_post_meta($post_id, 'popup_active', isset($_POST['popup_active']) ? '1' : '0');
    $display = isset($_POST['popup_display']) ? sanitize_text_field($_POST['popup_display']) : '';
    if (!in_array($display, array('home', 'all', 'specific'), true)) $display = 'all';
    update_post_meta($post_id, 'popup_display', $display);
    update_post_meta($post_id, 'popup_pages', isset($_POST['popup_pages']) ? array_map('intval', $_POST['popup_pages']) : []);
}
add_action('save_post_popup_go', 'popup_go_save_post');

function popup_go_admin_scripts($hook){
    global $post_type;
    if ($post_type != 'popup_go') return;
    wp_enqueue_media();
    wp_enqueue_script('popup-go-admin', plugin_dir_url(__FILE__).'admin.js', array('jquery', 'jquery-ui-sortable'), '1.5', true);
}
add_action('admin_enqueue_scripts', 'popup_go_admin_scripts');

function popup_go_display_popups(){
    $args = array('post_type'=>'popup_go','posts_per_page'=>-1,'meta_query'=>array(array('key'=>'popup_active','value'=>'1')));
    $popups = get_posts($args);
    if (!$popups) return;
    echo '<div id="popup-go-overlay" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.7);z-index:9999;justify-content:center;align-items:center;">';
    echo '<div id="popup-go-container" style="position:relative;"></div></div>';
    echo "<script>var popupGoItems=[];</script>";
    foreach ($popups as $popup) {
        $images_meta = get_post_meta($popup->ID, 'popup_images', true);
        if (!is_array($images_meta)) $images_meta = [];
        $display = get_post_meta($popup->ID, 'popup_display', true);
        $pages = get_post_meta($popup->ID, 'popup_pages', true);
        $show = false;
        if ($display == 'all') $show = true;
        elseif ($display == 'home' && is_front_page()) $show = true;
        elseif ($display == 'specific' && is_page($pages)) $show = true;
        if (!$show || !$images_meta) continue;
        $images = array();
        foreach ($images_meta as $item) {
            $id = isset($item['id']) ? intval($item['id']) : 0;
            if (!$id) continue;
            $src = wp_get_attachment_image_src($id, 'popup_go_image');
            if (!$src) continue;
            $srcset = wp_get_attachment_image_srcset($id, 'popup_go_image');
            $images[] = array('src'=>$src[0], 'srcset'=>$srcset ? $srcset : '', 'link'=>isset($item['link']) ? esc_url($item['link']) : '');
        }
        if ($images) {
            $data = array('images'=>$images);
            echo "<script>popupGoItems.push(".wp_json_encode($data, JSON_HEX_TAG | JSON_HEX_AMP).");</script>";
        }
    }
    wp_enqueue_script('popup-go-frontend', plugin_dir_url(__FILE__).'frontend.js', array('jquery'), '1.4', true);
    wp_enqueue_style('popup-go-style', plugin_dir_url(__FILE__).'style.css');
}
add_action('wp_footer', 'popup_go_display_popups');
