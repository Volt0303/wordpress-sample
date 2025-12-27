<aside class="sidebar">
    <div class="sidebar-container">
        <!-- <section class="p-side">
            <a href="https://goyokikidoctor.com/" class="p-side__banner">
                <img src="<?php echo get_template_directory_uri(); ?>/images/side/banner.png" alt=""
                    class="p-side__banner-img">
            </a>
            <div class="p-side__group">
                <div class="p-side__top">
                    <img src="<?php echo get_template_directory_uri(); ?>/images/side/title.png" alt=""
                        class="p-side__top-img">
                </div>
                <div class="p-side__middle">オンライン診療の流れ</div>
                <div class="p-side__content">
                    <div class="p-side__parent">
                        <div class="p-side__child">
                            <div class="p-side__title-group">
                                <div class="p-side__flex">
                                    <img src="<?php echo get_template_directory_uri(); ?>/images/side/line.png" alt=""
                                        class="p-side__line">
                                    <p class="p-side__letter">を追加 & 診療予約</p>
                                </div>
                            </div>
                            <img src="<?php echo get_template_directory_uri(); ?>/images/side/img-1.png" alt=""
                                class="p-side__img">
                            <p class="p-side__description">
                                予約受付は<span>24時間</span>可能です。<br>
                                土日祝日も対応しています。
                            </p>
                        </div>
                        <img src="<?php echo get_template_directory_uri(); ?>/images/side/arrow.svg" alt=""
                            class="p-side__arrow">
                        <div class="p-side__child">
                            <div class="p-side__title-group">
                                <p class="p-side__letter">問診票の記載</p>
                            </div>
                            <img src="<?php echo get_template_directory_uri(); ?>/images/side/img-2.png" alt=""
                                class="p-side__img">
                            <p class="p-side__description">
                                診療科目は公式サイトをご確認ください。<br>
                                <span>ご希望の処方薬</span>がある場合も、こちらで<br>
                                お伝えください。
                            </p>
                        </div>
                        <img src="<?php echo get_template_directory_uri(); ?>/images/side/arrow.svg" alt=""
                            class="p-side__arrow">
                        <div class="p-side__child">
                            <div class="p-side__title-group">
                                <p class="p-side__letter">日本人医師とオンライン診療</p>
                            </div>
                            <img src="<?php echo get_template_directory_uri(); ?>/images/side/img-3.png" alt=""
                                class="p-side__img">
                            <p class="p-side__description">
                                <span>1枠30分</span>の診療です。診療時間内であれば複<br>
                                数のご相談が可能です。
                            </p>
                        </div>
                        <img src="<?php echo get_template_directory_uri(); ?>/images/side/arrow.svg" alt=""
                            class="p-side__arrow">
                        <div class="p-side__child">
                            <div class="p-side__title-group">
                                <p class="p-side__letter">海外のご自宅まで発送</p>
                            </div>
                            <img src="<?php echo get_template_directory_uri(); ?>/images/side/img-4.png" alt=""
                                class="p-side__img">
                            <p class="p-side__description">
                                お支払い完了後、<span>国際スピード便</span>で処方薬を<br>
                                海外のご自宅まで発送を行います。
                            </p>
                        </div>
                    </div>
                    <div class="p-side__contact">
                        <h2 class="p-side__h2">
                            お問い合わせ<br>
                            <span>LINEの登録はこちら</span>
                        </h2>
                        <img src="<?php echo get_template_directory_uri(); ?>/images/side/character.png" alt=""
                            class="p-side__character">
                        <div class="p-side__contact-buttons">
                            <p class="p-side__p">
                                \ <span>24時間</span>問い合わせ可能！ /
                            </p>
                            <a href="https://line.me/R/ti/p/@595tfgot" class="p-side__a">
                                <img src="<?php echo get_template_directory_uri(); ?>/images/side/line-icon.png" alt=""
                                    class="p-side__line-icon">
                                <p class="p-side__line-text">今すぐLINEで利用開始する</p>
                                <img src="<?php echo get_template_directory_uri(); ?>/images/side/arrow-line.png" alt=""
                                    class="p-side__line-arrow">
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section> -->
        <?php
        $categories = get_the_category();
        if ($categories) {
            $category_ids = array();
            foreach ($categories as $category) {
                $category_ids[] = $category->term_id;
            }
            $args = array(
                'category__in' => $category_ids,
                'post__not_in' => array(get_the_ID()),
                'posts_per_page' => 5,
                'orderby' => 'date',
                'order' => 'DESC'
            );

            $query = new WP_Query($args);

            if ($query->have_posts()) {
                $article_number = 0;
                echo '<div class="sidebar-article">';
                echo '<h2 class="sidebar-h2">合わせて読みたい<br>おすすめ記事</h2>';
                echo '<ul class="sidebar-article-lists">';
                while ($query->have_posts()) {
                    $query->the_post();
                    $article_number++;
                    ?>
        <li class="sidebar-article-list">
            <a href="<?php the_permalink(); ?>">
                <div class="sidebar-article-img">
                    <?php the_post_thumbnail();?>
                </div>
                <h3 class="sidebar-article-title"><?php the_title();?></h3>
                <div class="article-number"><?php echo $article_number ;?></div>
            </a>
        </li>
        <?php
                }
                echo '</ul>';
                echo '</div>';
            } else {
                echo '<p>同じカテゴリーの記事がありません。</p>';
            }
            wp_reset_postdata();
        }
        ?>

    </div>
</aside>