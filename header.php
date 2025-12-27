<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="referrer" content="no-referrer-when-downgrade" />
    <title><?php the_title(); ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Noto+Sans+JP:wght@100..900&display=swap"
        rel="stylesheet" />
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/js/slick.css" />
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/style.css" />
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/sass/style.css" />
    <?php if (is_page('flow')): ?>
        <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/flow.css" />
    <?php endif; ?>
    <?php if (is_page('company')): ?>
        <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/company.css" />
    <?php endif; ?>
    <?php if (is_single()): ?>
        <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/single.css" />
    <?php endif; ?>
    <!-- Google Tag Manager -->
    <script>
        (function (w, d, s, l, i) {
            w[l] = w[l] || [];
            w[l].push({
                'gtm.start': new Date().getTime(),
                event: 'gtm.js'
            });
            var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s),
                dl = l != 'dataLayer' ? '&l=' + l : '';
            j.async = true;
            j.src =
                'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
            f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-5S7R59BK');
    </script>
    <!-- End Google Tag Manager -->

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-3ZXSJZWQRE"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        gtag('config', 'G-3ZXSJZWQRE');
    </script>
    <?php wp_head(); ?>
</head>
<header>
    <div class="header-menu">
        <a href="https://goyokikidoctor.com/"><img
                src="<?php echo get_template_directory_uri(); ?>/images/header_logo.png" alt="" /></a>
        <ul class="link-lists">
            <?php if (is_home() || is_front_page()): ?>
                <!-- トップページの場合はアンカーリンクのみ -->
                <li><a href="#examination">診療内容</a></li>
                <li><a href="#service">サービス</a></li>
                <li><a href="#flow">ご利用の流れ</a></li>
                <li><a href="#cost">費用について</a></li>
                <li><a href="<?php echo home_url(); ?>/#article">コラム</a></li>
                <li><a href="#question">よくある質問</a></li>
            <?php else: ?>
                <!-- 下層ページの場合はトップページのURLを含む -->
                <li><a href="<?php echo home_url(); ?>/#examination">診療内容</a></li>
                <li><a href="<?php echo home_url(); ?>/#service">サービス</a></li>
                <li><a href="<?php echo home_url(); ?>/#flow">ご利用の流れ</a></li>
                <li><a href="<?php echo home_url(); ?>/#cost">費用について</a></li>
                <li><a href="<?php echo home_url(); ?>/column">コラム</a></li>
                <li><a href="<?php echo home_url(); ?>/#question">よくある質問</a></li>
            <?php endif; ?>
            <li>
                <a id="top_header" class="menu-content2" href="https://line.me/R/ti/p/@595tfgot">
                    <img class="icon-line" src="<?php echo get_template_directory_uri(); ?>/images/icon_line.webp"
                        alt="" />
                    LINE登録はこちら
                    <img class="icon-tra" src="<?php echo get_template_directory_uri(); ?>/images/icon_tra.webp"
                        alt="" />
                </a>
            </li>
        </ul>
        <div class="hamburger-menu">
            <input type="checkbox" id="menu-btn-check" />
            <label for="menu-btn-check" class="menu-btn"><span></span></label>
            <!--ここからメニュー-->
            <div class="menu-contents">
                <ul>
                    <li>
                        <a href="#examination">診療内容</a>
                    </li>
                    <li>
                        <a href="#service">サービス</a>
                    </li>
                    <li>
                        <a href="#flow">ご利用の流れ</a>
                    </li>
                    <li>
                        <a href="#cost">費用について</a>
                    </li>
                    <li>
                        <a href="<?php echo home_url(); ?>/column">コラム</a>
                    </li>
                    <li>
                        <a href="#question">よくある質問</a>
                    </li>
                    <li>
                        <div class="menu-content1">24時間診療予約受付中！</div>
                    </li>
                    <li>
                        <a class="menu-content2" href="https://line.me/R/ti/p/@595tfgot"><img class="icon-line"
                                src="<?php echo get_template_directory_uri(); ?>/images/icon_line.webp"
                                alt="" />LINE登録はこちら<img class="icon-tra"
                                src="<?php echo get_template_directory_uri(); ?>/images/icon_tra.webp" alt="" />
                        </a>
                    </li>
                </ul>
                <div class="menu-content3">併用でさらに便利な海外発送サービス！</div>
                <a class="menu-content4" href="https://goyokiki.com"><img class="icon-goyokiki"
                        src="<?php echo get_template_directory_uri(); ?>/images/icon_goyokiki.webp" alt="" /><img
                        class="icon-tra" src="<?php echo get_template_directory_uri(); ?>/images/icon_tra3.webp"
                        alt="" />
                </a>
            </div>
            <!--ここまでメニュー-->
            <div class="menue-cover"></div>
        </div>

    </div>
    <div class="nav-bar">
        <a href="#" class="nav-bar-menu">
            <p>医師の診療</p>
        </a>
        <a href="https://goyokikidoctor.com/glp-1/" class="nav-bar-menu">
            <p>GLP-1<span>&#9205;</span></p>
        </a>
        <a href="https://goyokikidoctor.com/aga/" class="nav-bar-menu">
            <p>AGA</p>
        </a>
        <!-- <a href="#" class="nav-bar-menu">
            <p>ED治療</p>
        </a> -->
        <!-- <a href="#" class="nav-bar-menu">
            <p>肌治療</p>
        </a> -->
        <a href="https://goyokikidoctor.com/insomnia/" class="nav-bar-menu">
            <p>不眠治療</p>
        </a>
        <!-- <a href="#" class="nav-bar-menu">
            <p>ピル処方</p>
        </a> -->
    </div>
</header>

<body>

    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-5S7R59BK" height="0" width="0"
            style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->