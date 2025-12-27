<?php
// アイキャッチ画像（サムネイル）を有効にする
function theme_setup() {
    add_theme_support('post-thumbnails');
}
add_action('after_setup_theme', 'theme_setup');


add_action('admin_init',function(){
    add_editor_style();
});

// 口コミショートコード
function voice_shortcode($atts) {
    $atts = shortcode_atts(
        array(
            'img' => '',
            'name' => '',
            'text' => '',
            'star' => '0'
        ),
        $atts,
        'voice'
    );

    // 出力をバッファリングしてテンプレートを読み込む
    ob_start();
    include get_template_directory() . '/parts/voice.php';
    return ob_get_clean();
}
add_shortcode('voice', 'voice_shortcode');
