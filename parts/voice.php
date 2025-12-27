<?php
// 受け取ったデータを変数に格納（セキュリティ対策済み）
$img = isset($atts['img']) ? $atts['img'] : '';
$name = isset($atts['name']) ? esc_html($atts['name']) : '';
$text = isset($atts['text']) ? esc_html($atts['text']) : '';
$star = isset($atts['star']) ? floatval($atts['star']) : 0;
$star_width = $star . 'em';
?>

<div class="single-voice">
    <div class="single-voice-name-wrapper">
        <div class="single-voice-img">
            <?php if (!empty($img)) : ?>
                <?php echo $img; ?>
            <?php endif; ?>
        </div>
        <div class="single-voice-name"><?php echo $name; ?></div>
    </div>
    <div class="single-voice-star-wrapper">
        <div class="single-voice-star-gray">&#x2605;&#x2605;&#x2605;&#x2605;&#x2605;</div>
        <div class="hospital-review-star" style="width: <?php echo esc_attr($star_width); ?>;">&#x2605;&#x2605;&#x2605;&#x2605;&#x2605;</div>
    </div>
    <p class="single-voice-text"><?php echo $text; ?></p>
</div>
