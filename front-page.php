<?php get_header(); ?>


<!-- Top Page -->
<section class="p-top-hero">
    <div class="p-top-hero__container">
        <ul class="p-top-hero__pink-lists">
            <li class="p-top-hero__pink-list"><span>処方薬</span><br>お届け！</li>
            <li class="p-top-hero__pink-list"><span>全世界</span><br>対応！</li>
            <li class="p-top-hero__pink-list"><span>LINE</span><br>で完結！</li>
        </ul>
        <h2 class="p-top-hero__title">海外向け<br>オンライン診療</h2>
        <ul class="p-top-hero__intro-lists">
            <li class="p-top-hero__intro-list">
                海外駐在や留学・ワーホリ中の方へ<br><span>日本の処方薬</span>を海外へお届け！
            </li>
            <li class="p-top-hero__intro-list">
                <span>高い実績を持つ</span>日本人医師が丁寧に診察！
            </li>
        </ul>
        <button class="p-top-hero__line">
            <div class="lineBtn-tip">
                <p><span class="is-md-hide">\</span>いざという時のために、今できる準備を<span class="is-md-hide">/</span></p>
            </div>
            <a id="top_eyecatch" href="https://line.me/R/ti/p/@595tfgot">
                <picture>
                    <!-- デフォルト（700px以上の場合） -->
                    <img class="is-md-hide" src="<?php echo get_template_directory_uri(); ?>/img/front/line-button.png"
                        alt="初回クーポン2,000円配布中！ オンライン診療はこちら 24h対応">

                    <img class="is-md-show"
                        src="<?php echo get_template_directory_uri(); ?>/img/front/line-button-sp.png"
                        alt="初回クーポン2,000円配布中！ オンライン診療はこちら 24h対応">
                </picture>
            </a>
        </button>
        </>
</section>

<!-- Slider -->
<section class="p-top-slide">
    <div class="p-top-slide__container">
        <!-- PC -->
        <div class="p-top-slide__case">
            <div class="slider owl-carousel">
                <div class="card">
                    <div class="img">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/slide/slide-img-1.png" alt=""
                            style="width: 465px;">
                    </div>
                </div>
                <div class="card">
                    <div class="img">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/slide/slide-img-2.png" alt="">
                    </div>
                </div>
                <div class="card">
                    <div class="img">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/slide/slide-img-3.png" alt="">
                    </div>
                </div>
            </div>
        </div>

        <!-- SP -->
        <div class="p-top-slide__case-sp">
            <div class="sp-slider" id="sp-slider">
                <div class="sp-track" id="sp-track">
                    <div class="sp-slide">
                        <a href="https://goyokikidoctor.com/ed/">
                            <img src="<?php echo get_template_directory_uri(); ?>/images/slide/slide-img-1.png"
                                alt="Slide-IMG">
                        </a>
                    </div>
                    <div class="sp-slide">
                        <a href="https://goyokikidoctor.com/aga/">
                            <img src="<?php echo get_template_directory_uri(); ?>/images/slide/slide-img-2.png"
                                alt="Slide-IMG">
                        </a>
                    </div>
                    <div class="sp-slide">
                        <a href="https://goyokikidoctor.com/insomnia/">
                            <img src="<?php echo get_template_directory_uri(); ?>/images/slide/slide-img-3.png"
                                alt="Slide-IMG">
                        </a>
                    </div>
                    <div class="sp-slide">
                        <a href="https://goyokikidoctor.com/insomnia/">
                            <img src="<?php echo get_template_directory_uri(); ?>/images/slide/slide-img-4.png"
                                alt="Slide-IMG">
                        </a>
                    </div>
                </div>

                <div class="dots" id="dots"></div>
            </div>
        </div>
</section>

<!-- 選べる3つの診療形態！ -->
<section class="p-top-options">
    <div class="p-top-options__container">
        <div class="p-top-options__title">
            <p>
                <span>\ </span>選べる<span class="num">3</span>つの診療形態！<span>/</span>
            </p>
        </div>

        <div class="p-top-options__group">
            <div class="option op-first">
                <img src="<?php echo get_template_directory_uri(); ?>/img/front/options/option-tip-1.png" alt=""
                    class="option-tip is-md-hide">
                <div class="option-tip-txt is-md-show">
                    <p>欲しいお薬が決まっている方<span>はこちら！</span></p>
                </div>
                <p class="content-title">1.処方薬セットプラン</p>
                <div class="option-contents">
                    <img src="<?php echo get_template_directory_uri(); ?>/img/front/options/option-img-1.png" alt="">
                    <div class="contents-txt">
                        <p>ビデオ通話不要</p>
                        <p>自分の好きな<br class="is-md-hide" />タイミングで</p>
                        <p>ご家族の相談もOK</p>
                    </div>
                </div>
                <div class="option-btn-box">
                    <div class="option-btn-tip">
                        <p>7,000円<span>/1診療</span></p>
                        <!-- <p>12,050円〜/1診療</p> -->
                    </div>
                    <a href="#planOne" class="option-btn">
                        <p>お得な薬セット<span>はこちら！</span></p>
                        <img src="<?php echo get_template_directory_uri(); ?>/img/front/options/arrow.png" alt=""
                            class="option-btn-arrow">
                    </a>
                </div>
            </div>

            <div class="option op-second">
                <img src="<?php echo get_template_directory_uri(); ?>/img/front/options/option-tip-2.png" alt=""
                    class="option-tip is-md-hide">
                <div class="option-tip-txt is-md-show">
                    <p>まずは医師に相談したい方<span>はこちら！</span></p>
                </div>
                <h2 class="content-title">2.医師のじっくり診療プラン</h2>
                <div class="option-contents">
                    <img src="<?php echo get_template_directory_uri(); ?>/img/front/options/option-img-2.png" alt="">
                    <div class="contents-txt">
                        <p>1枠30分で複数相談可</p>
                        <p>2回目以降は診療なし<br />でお薬手配OK</p>
                        <p>診断書発行もOK</p>
                    </div>
                </div>
                <div class="option-btn-box">
                    <div class="option-btn-tip">
                        <p>7,000円<span>/1診療</span></p>
                    </div>
                    <a href="#examination" class="option-btn">
                        <p>じっくり診療プラン<br class="is-md-hide" /><span>はこちら！</span></p>
                        <img src="<?php echo get_template_directory_uri(); ?>/img/front/options/arrow.png" alt=""
                            class="option-btn-arrow">
                    </a>
                </div>
            </div>

            <div class="option op-third">
                <img src="<?php echo get_template_directory_uri(); ?>/img/front/options/option-tip-3.png" alt=""
                    class="option-tip is-md-hide">
                <div class="option-tip-txt is-md-show">
                    <p>診療を受けるか迷った方<span>はこちら！</span></p>
                </div>
                <p class="content-title">3.チャット診療プラン</p>
                <div class="option-contents">
                    <img src="<?php echo get_template_directory_uri(); ?>/img/front/options/option-img-3.png" alt="">
                    <div class="contents-txt">
                        <p>ビデオ通話不要</p>
                        <p>自分の好きな<br class="is-md-hide" />タイミングで</p>
                        <p>ご家族の相談もOK</p>
                    </div>
                </div>
                <div class="option-btn-box">
                    <div class="option-btn-tip">
                        <p>3,900円<span>/1相談</span></p>
                    </div>
                    <a href="#planThree" class="option-btn">
                        <p>チャット診療プラン<br class="is-md-hide" /><span>はこちら！</span></p>
                        <img src="<?php echo get_template_directory_uri(); ?>/img/front/options/arrow.png" alt=""
                            class="option-btn-arrow">
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- お悩み -->
<section class="p-top-worry">
    <h2 class="p-top-worry__title">
        <p>海外生活中、<br class="is-md-show" /><span>病院・薬・体調</span>のことで<br />お悩みはありませんか？</p>
    </h2>
    <ul class="p-top-worry__lists">
        <li class="p-top-worry__list">
            <div class="p-top-worry__bubble">
                <div class="p-top-worry__text-blue">
                    いつも飲んでいる薬が欲しい
                </div>
                <p class="p-top-worry__text">
                    日本にいた頃定期的に服用していた処方薬を持ってきていたが、全てなくなってしまった。
                </p>
            </div>
            <div class="p-top-worry__img">
                <img src="<?php echo get_template_directory_uri(); ?>/img/front/worry/worry1.webp" alt="">
                <div class="p-top-worry__profile">イギリス在住/駐在員</div>
            </div>
        </li>
        <li class="p-top-worry__list p-top-worry__right-box">
            <div class="p-top-worry__bubble  p-top-worry__right__2">
                <div class="p-top-worry__text-blue">
                    診療内科の診療を受けたい
                </div>
                <p class="p-top-worry__text">
                    慣れない土地のストレスで不眠症になってしまった。仕事を休まなくてはいけないので、診断書が欲しい。
                </p>
            </div>
            <div class="p-top-worry__img">
                <img src="<?php echo get_template_directory_uri(); ?>/img/front/worry/worry2.webp" alt="">
                <div class="p-top-worry__profile">オーストラリア在住/学生</div>
            </div>
        </li>
        <li class="p-top-worry__list">
            <div class="p-top-worry__bubble p-top-worry__right__3">
                <div class="p-top-worry__text-blue">
                    生理やPMSの相談は<br>海外だと不安
                </div>
                <p class="p-top-worry__text">
                    専門医の紹介を受ける手間がかかるし、デリケートな内容はできれば日本人に話したい。
                </p>
            </div>
            <div class="p-top-worry__img">
                <img src="<?php echo get_template_directory_uri(); ?>/img/front/worry/worry3.webp" alt="">
                <div class="p-top-worry__profile">イギリス在住/ワーホリ</div>
            </div>
        </li>
        <li class="p-top-worry__list p-top-worry__right-box">
            <div class="p-top-worry__bubble p-top-worry__right__4">
                <div class="p-top-worry__text-blue">
                    現地の医療費が高すぎる
                </div>
                <p class="p-top-worry__text">
                    こちらの肥満外来でGLP-1注射を希望したが、日本の数倍の値段。日本から処方できないか相談したい。
                </p>
            </div>
            <div class="p-top-worry__img">
                <img src="<?php echo get_template_directory_uri(); ?>/img/front/worry/worry4.webp" alt="">
                <div class="p-top-worry__profile">シカゴ在住/駐在員</div>
            </div>
        </li>
        <li class="p-top-worry__list">
            <div class="p-top-worry__bubble">
                <div class="p-top-worry__text-blue">
                    現地の市販薬は心配
                </div>
                <p class="p-top-worry__text">
                    度々子供の鼻炎と湿疹に悩まされている。現地の市販薬は体に合うか心配で…。
                </p>
            </div>
            <div class="p-top-worry__img">
                <img src="<?php echo get_template_directory_uri(); ?>/img/front/worry/worry5.webp" alt="">
                <div class="p-top-worry__profile">タイ在住/駐在妻</div>
            </div>
        </li>
        <li class="p-top-worry__list p-top-worry__right-box">
            <div class="p-top-worry__bubble p-top-worry__right__6">
                <div class="p-top-worry__text-blue">
                    企業の医療サポートには<br>言いづらい…
                </div>
                <p class="p-top-worry__text">
                    ED薬が欲しいけど、海外の薬は怖いし、いつも診察を受けている医者に言うのも恥ずかしくて。
                </p>
            </div>
            <div class="p-top-worry__img">
                <img src="<?php echo get_template_directory_uri(); ?>/img/front/worry/worry6.webp" alt="">
                <div class="p-top-worry__profile">ニューヨーク在住/駐在員</div>
            </div>
        </li>
    </ul>
    <button class="p-top-worry__line">
        <p>\困った時にいつでも頼れる！/</p>
        <a href="https://line.me/R/ti/p/@595tfgot">
            <img src="<?php echo get_template_directory_uri(); ?>/img/front/line-button-sp.png" alt="">
        </a>
    </button>
</section>

<!-- About -->
<section class="p-top-about" id="service">
    <div class="p-top-about__container">
        <div class="p-top-about__top">
            <div class="p-top-about__img-doctor">
                <img src="<?php echo get_template_directory_uri(); ?>/img/front/about/about-doctor.webp" alt="">
            </div>
            <div class="p-top-about__top-middle">
                <div class="p-top-about__title">
                    <h2>おくすり世界便</h2>
                    <div class="p-top-about__img-capsule">
                        <img src="<?php echo get_template_directory_uri(); ?>/img/front/about/capsule.png" alt="">
                    </div>
                    <span>とは</span>
                </div>
                <p class="p-top-about__top-text">
                    御用聞きドクターは、<span>LINEを通して日本人医師と診察、服薬指導を受けることができる海外居住者専用の診療サービス</span>です。<br>
                    <span>日本人医師による診療</span>なので、安心して症状の説明や相談をすることができます。また、<span>処方薬は海外のご自宅に直接お届け</span>いたします。
                </p>
            </div>
            <div class="p-top-about__img-man">
                <img src="<?php echo get_template_directory_uri(); ?>/img/front/about/about-man.webp" alt="">
            </div>
        </div>
        <div class="p-top-about__medicine-title">処方薬例</div>
        <ul class="p-top-about__medicine-lists">
            <li class="p-top-about__medicine-list">
                <img src="<?php echo get_template_directory_uri(); ?>/img/front/about/about-cetaminophen.png"
                    alt="アセトアミノフェン">
                <p>アセトアミノフェン</p>
            </li>
            <li class="p-top-about__medicine-list">
                <img src="<?php echo get_template_directory_uri(); ?>/img/front/about/about-libersus.png" alt="リベルサス">
                <p>リベルサス</p>
            </li>
            <li class="p-top-about__medicine-list">
                <img src="<?php echo get_template_directory_uri(); ?>/img/front/about/about-tranexamic.png"
                    alt="トラネキサム酸">
                <p>トラネキサム酸</p>
            </li>
            <li class="p-top-about__medicine-list">
                <img src="<?php echo get_template_directory_uri(); ?>/img/front/about/about-manjaro.png"
                    alt="GLP-1 マンジャロ">
                <p>GLP-1 マンジャロ</p>
            </li>
            <li class="p-top-about__medicine-list">
                <img src="<?php echo get_template_directory_uri(); ?>/img/front/about/about-loxonin.png" alt="ロキソニン">
                <p>ロキソニン</p>
            </li>
            <li class="p-top-about__medicine-list">
                <img src="<?php echo get_template_directory_uri(); ?>/img/front/about/about-deevigo.png" alt="デエビゴ">
                <p>デエビゴ</p>
            </li>
        </ul>
        <!-- 御用聞Dr.のサービス内容 -->
        <div class="p-top-content">
            <div class="p-top-content__container">
                <ul class="p-top-content__lists">
                    <li class="p-top-content__list">
                        <div class="p-top-content__list-number">01</div>
                        <div class="p-top-content__list-img">
                            <picture>
                                <source srcset="<?php echo get_template_directory_uri(); ?>/img/front/content1-pc.webp"
                                    media="(min-width: 450px)">
                                <img src="<?php echo get_template_directory_uri(); ?>/img/front/content1-sp.webp"
                                    alt="">
                            </picture>
                        </div>
                        <h3 class="p-top-content__list-blue">世界中どこからでも診察が受けられる</h3>
                        <p class="p-top-content__list-text">
                            LINEを通して、駐在先、留学先など世界中どこでも診察が可能です。<br>
                            診察のご予約は24時間受け付けています。
                        </p>
                    </li>
                    <li class="p-top-content__list">
                        <div class="p-top-content__list-number">02</div>
                        <div class="p-top-content__list-img">
                            <picture>
                                <source srcset="<?php echo get_template_directory_uri(); ?>/img/front/content2-pc.webp"
                                    media="(min-width: 450px)">
                                <img src="<?php echo get_template_directory_uri(); ?>/img/front/content2-sp.webp"
                                    alt="">
                            </picture>
                        </div>
                        <h3 class="p-top-content__list-blue">日本人医師による診察</h3>
                        <p class="p-top-content__list-text">
                            日本人医師が診察いたします。<br>
                            言語の壁に不安がある方や、現地医療機関の予約が取りづらい場合などに便利です。
                        </p>
                    </li>
                    <li class="p-top-content__list">
                        <div class="p-top-content__list-number">03</div>
                        <div class="p-top-content__list-img">
                            <picture>
                                <source srcset="<?php echo get_template_directory_uri(); ?>/img/front/content3-pc.webp"
                                    media="(min-width: 450px)">
                                <img src="<?php echo get_template_directory_uri(); ?>/img/front/content3-sp.webp"
                                    alt="">
                            </picture>
                        </div>
                        <h3 class="p-top-content__list-blue">処方薬が海外の自宅に届く</h3>
                        <p class="p-top-content__list-text">
                            オンライン診療後、医師が発行した処方箋を元に、処方薬をお住まいの国まで発送いたします。<br>
                            処方が必要ない場合でも、日本の市販薬をお届けできます。
                        </p>
                    </li>
                    <li class="p-top-content__list">
                        <div class="p-top-content__list-number">04</div>
                        <div class="p-top-content__list-img">
                            <picture>
                                <source srcset="<?php echo get_template_directory_uri(); ?>/img/front/content4-pc.webp"
                                    media="(min-width: 450px)">
                                <img src="<?php echo get_template_directory_uri(); ?>/img/front/content4-sp.webp"
                                    alt="">
                            </picture>
                        </div>
                        <h3 class="p-top-content__list-blue">処方薬の定期配送が可能</h3>
                        <p class="p-top-content__list-text">
                            1度オンライン診療をすると、処方薬の定期配送が可能になります。薬が切れる心配がなく、定期的に受け取ることができます。
                        </p>
                    </li>
                </ul>
            </div>
        </div>
        <!-- LINE Btn -->
        <div class="p-top-about__linebtn">
            <p>\困った時にいつでも頼れる！/</p>
            <a href="https://line.me/R/ti/p/@595tfgot">
                <img src="<?php echo get_template_directory_uri(); ?>/img/front/about/line-btn-pc.png" alt=""
                    class="is-md-hide">
                <img src="<?php echo get_template_directory_uri(); ?>/img/front/about/line-btn-sp.png" alt=""
                    class="is-md-show">
            </a>
        </div>
    </div>
</section>

<!-- 1. 処方薬セットプラン -->
<section class="p-top-setplan" id="planOne">
    <div class="p-top-setplan__title-box">
        <div class="title-tip">
            <p>欲しいお薬が<br class="is-md-show" />決まっている方<span>はこちら！</span></p>
        </div>
        <h2 class="title-txt">1.処方薬セットプラン</h2>
        <div class="title-img">
            <img src="<?php echo get_template_directory_uri(); ?>/img/front/setplan/title-img.png" alt="">
        </div>
        <div class="title-btm-txt">
            <p>
                お悩みに合わせた処方薬セットを海外配送いたします。<span>5分間の短時間診療</span>でご希望の処方薬をお手配いたします。<br /> 2回目以降はチャットで依頼するだけで、再処方が可能です。
            </p>
        </div>
    </div>
    <div class="p-top-setplan__card-group">
        <div class="card">
            <div class="card-title-box">
                <img src="<?php echo get_template_directory_uri(); ?>/img/front/setplan/ico-1.png" alt=""
                    class="card-ico">
                <p>不眠薬セット</p>
            </div>
            <div class="card-img">
                <img src="<?php echo get_template_directory_uri(); ?>/img/front/setplan/img-1.png" alt="">
            </div>
            <div class="card-content">
                <div class="card-txt-box">
                    <div class="card-tip">こんな方におすすめ</div>
                    <p>入眠困難・中途覚醒・早朝覚醒</p>
                </div>
                <div class="card-txt-box">
                    <div class="card-tip">取扱処方薬</div>
                    <p>入眠困難・中途覚醒・早朝覚醒</p>
                </div>
            </div>
            <div class="card-btn">
                <a href="https://goyokikidoctor.com/insomnia/" class="yellow-btn">
                    <p>不眠症専用<br /><span>サイトはこちら</span></p>
                    <img src="<?php echo get_template_directory_uri(); ?>/img/front/setplan/blue-arrow.png" alt="">
                </a>
            </div>
        </div>

        <div class="card">
            <div class="card-title-box">
                <img src="<?php echo get_template_directory_uri(); ?>/img/front/setplan/ico-2.png" alt=""
                    class="card-ico">
                <p>GLP-1セット</p>
            </div>
            <div class="card-img">
                <img src="<?php echo get_template_directory_uri(); ?>/img/front/setplan/img-2.png" alt="">
            </div>
            <div class="card-content">
                <div class="card-txt-box">
                    <div class="card-tip">こんな方におすすめ</div>
                    <p>食欲を抑えたい・肥満に悩んでいる</p>
                </div>
                <div class="card-txt-box">
                    <div class="card-tip">取扱処方薬</div>
                    <p>GLP-1リベルサス・マンジャロ</p>
                </div>
            </div>
            <div class="card-btn">
                <a href="https://goyokikidoctor.com/glp-1/" class="yellow-btn">
                    <p>GLP-1<br /><span>専用サイトはこちら</span></p>
                    <img src="<?php echo get_template_directory_uri(); ?>/img/front/setplan/blue-arrow.png" alt="">
                </a>
            </div>
        </div>

        <div class="card">
            <div class="card-title-box">
                <img src="<?php echo get_template_directory_uri(); ?>/img/front/setplan/ico-6.png" alt=""
                    class="card-ico">
                <p>AGAセット</p>
            </div>
            <div class="card-img">
                <img src="<?php echo get_template_directory_uri(); ?>/img/front/setplan/img-6.png" alt="">
            </div>
            <div class="card-content">
                <div class="card-txt-box">
                    <div class="card-tip">こんな方におすすめ</div>
                    <p>薄毛が気になる方・試しにAGA薬を使ってみたい方</p>
                </div>
                <div class="card-txt-box">
                    <div class="card-tip">取扱処方薬</div>
                    <p>デュタステリド・ミノキシジル</p>
                </div>
            </div>
            <div class="card-btn">
                <a href="https://goyokikidoctor.com/aga/" class="yellow-btn">
                    <p>AGA<br /><span>専用サイトはこちら</span></p>
                    <img src="<?php echo get_template_directory_uri(); ?>/img/front/setplan/blue-arrow.png" alt="">
                </a>
            </div>
        </div>

        <div class="card">
            <div class="card-title-box">
                <img src="<?php echo get_template_directory_uri(); ?>/img/front/setplan/ico-3.png" alt=""
                    class="card-ico">
                <p>ピル全般処方</p>
            </div>
            <div class="card-img">
                <img src="<?php echo get_template_directory_uri(); ?>/img/front/setplan/img-3.png" alt="">
            </div>
            <div class="card-content">
                <div class="card-txt-box">
                    <div class="card-tip">こんな方におすすめ</div>
                    <p>PMS / 生理痛の軽減・避妊・生理日の移動</p>
                </div>
                <div class="card-txt-box">
                    <div class="card-tip">処方薬例</div>
                    <p>超低容量ピル・低用量ピル・中容量ピル全般</p>
                </div>
            </div>
            <div class="card-btn">
                <a href="https://line.me/R/ti/p/@595tfgot" class="line-btn">
                    <p>LINEで料金を確認する</p>
                    <img src="<?php echo get_template_directory_uri(); ?>/img/front/setplan/gray-arrow.png" alt="">
                </a>
            </div>
        </div>

        <div class="card">
            <div class="card-title-box">
                <img src="<?php echo get_template_directory_uri(); ?>/img/front/setplan/ico-4.png" alt=""
                    class="card-ico">
                <p>ED・バイアグラセット</p>
            </div>
            <div class="card-img">
                <img src="<?php echo get_template_directory_uri(); ?>/img/front/setplan/img-4.png" alt="">
            </div>
            <div class="card-content">
                <div class="card-txt-box">
                    <div class="card-tip">こんな方におすすめ</div>
                    <p>勃起不全・持続力の低下</p>
                </div>
                <div class="card-txt-box">
                    <div class="card-tip">取扱処方薬</div>
                    <p>バルデナフィル錠・(レビトラ)シルデナフィル錠・(バイアグラ)タダラフィル錠・（シアリス）</p>
                </div>
            </div>

            <div class="card-btn">
                <a href="https://goyokikidoctor.com/ed/" class="yellow-btn">
                    <p>ED治療<br /><span>専用サイトはこちら</span></p>
                    <img src="<?php echo get_template_directory_uri(); ?>/img/front/setplan/blue-arrow.png" alt="">
                </a>
            </div>
        </div>

        <div class="card">
            <div class="card-title-box">
                <img src="<?php echo get_template_directory_uri(); ?>/img/front/setplan/ico-5.png" alt=""
                    class="card-ico">
                <p>美容皮膚薬セット</p>
            </div>
            <div class="card-img">
                <img src="<?php echo get_template_directory_uri(); ?>/img/front/setplan/img-5.png" alt="">
            </div>
            <div class="card-content">
                <div class="card-txt-box">
                    <div class="card-tip">こんな方におすすめ</div>
                    <p>シミ・肝斑・肌荒れ・ハリ・ニキビ・ニキビ跡を改善したい</p>
                </div>
                <div class="card-txt-box">
                    <div class="card-tip">取扱処方薬</div>
                    <p>トラネキサム酸・シナール・ユベラ・ハイチオール等</p>
                </div>
            </div>
            <div class="card-btn">
                <a href="https://line.me/R/ti/p/@595tfgot" class="line-btn">
                    <p>LINEで料金を確認する</p>
                    <img src="<?php echo get_template_directory_uri(); ?>/img/front/setplan/gray-arrow.png" alt="">
                </a>
            </div>
        </div>


    </div>
    <p class="p-top-setplan__btm-txt">※上記以外のお薬を希望の方は、下記の2.じっくり診療プランをご選択ください。</p>
</section>

<!-- medicine -->
<section class="p-top-medicine" id="examination">

    <div class="p-top-medicine__top-case">
        <div class="p-top-medicine__title-box">
            <div class="title-tip">
                <p>まずは医師に<br class="is-md-show" />相談したい方<span>はこちら！</span></p>
            </div>
            <h2 class="title-txt">2.医師のじっくり<br class="is-md-show" />診療プラン</h2>
            <div class="title-mdl-txt">
                <p>
                    今の症状を相談したい方・薬が決まっていない方・日本で処方していた薬が欲しい方はこちら！<br /> 1枠30分の診療で、気になることを複数ご相談可能です。
                </p>
            </div>
        </div>

        <div class="p-top-medicine__doctor-slide">
            <!-- PC -->
            <div class="slide-case">
                <div class="slide">
                    <img src="<?php echo get_template_directory_uri(); ?>/img/front/medicine/doctor-1.png" alt="">
                    <div class="slide-content">
                        <div class="doctor-info">
                            <div class="name">
                                <p>麻植一孝<span>医師</span></p>
                            </div>
                            <div class="job">
                                <p>総合内科</p>
                                <p>消化器内科</p>
                            </div>
                            <div class="history">
                                <p>約10年間、内科・皮膚科・整形外科などで培った経験を活かし、海外にお住まいの方にも安心して受診いただけるよう、心を込めて診療に取り組んでいます。</p>
                            </div>
                        </div>
                        <div class="more-btn">
                            <a href="#doctorF">
                                <p>詳　細</p>
                                <span>&#9660;</span>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="slide">
                    <img src="<?php echo get_template_directory_uri(); ?>/img/front/medicine/doctor-2.png" alt="">
                    <div class="slide-content">
                        <div class="doctor-info">
                            <div class="name">
                                <p>伊藤有毅<span>医師</span></p>
                            </div>
                            <div class="job">
                                <p>精神科</p>
                                <p>総合内科</p>
                            </div>
                            <div class="history">
                                <p>精神科・美容医療・内科での経験を活かし、オンラインでも安心して受診できる環境を整えています。皆さまの健康と暮らしの質を支えられるよう、心を込めてサポートいたします</p>
                            </div>
                        </div>
                        <div class="more-btn">
                            <a href="#doctorT">
                                <p>詳　細</p>
                                <span>&#9660;</span>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="slide">
                    <img src="<?php echo get_template_directory_uri(); ?>/img/front/medicine/doctor-3.png" alt="">
                    <div class="slide-content">
                        <div class="doctor-info">
                            <div class="name">
                                <p>小山<span>医師</span></p>
                            </div>
                            <div class="job">
                                <p>総合内科</p>
                                <p>救急科</p>
                            </div>
                            <div class="history">
                                <p>救急・内科の経験を持つ女性医師として、海外生活の不安や心細さも理解しながら診療します。医療と気持ちの両面から支え、迅速かつ丁寧な対応であなたの健康を守ります。</p>
                            </div>
                        </div>
                        <div class="more-btn">
                            <a href="#doctorT">
                                <p>詳　細</p>
                                <span>&#9660;</span>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="slide">
                    <img src="<?php echo get_template_directory_uri(); ?>/img/front/medicine/doctor-4.png" alt="">
                    <div class="slide-content">
                        <div class="doctor-info">
                            <div class="name">
                                <p>鈴木祥太郎<span>医師</span></p>
                            </div>
                            <div class="job">
                                <p>総合内科</p>
                                <p>感染症</p>
                            </div>
                            <div class="history">
                                <p>総合診療科・感染症・集中治療で培った経験と知識を活かし、幅広い疾患に対応いたします。<br />一人ひとりの状況に丁寧に向き合い、安心してご相談いただける医療を目指しています。
                                </p>
                            </div>
                        </div>
                        <div class="more-btn">
                            <a href="#doctorTh">
                                <p>詳　細</p>
                                <span>&#9660;</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SP -->
            <div class="slide-case-sp">
                <div class="carousel" id="carousel">
                    <div class="carousel-track" id="carouselTrack">
                        <div class="slide">
                            <img src="<?php echo get_template_directory_uri(); ?>/img/front/medicine/doctor-1.png"
                                alt="">
                            <div class="slide-content">
                                <div class="doctor-info">
                                    <div class="name">
                                        <p>麻植一孝<span>医師</span></p>
                                    </div>
                                    <div class="job">
                                        <p>総合内科</p>
                                        <p>消化器内科</p>
                                    </div>
                                    <div class="history">
                                        <p>約10年間、内科・皮膚科・整形外科などで培った経験を活かし、海外にお住まいの方にも安心して受診いただけるよう、心を込めて診療に取り組んでいます。</p>
                                    </div>
                                </div>
                                <div class="more-btn">
                                    <a href="#doctorF">
                                        <p>詳　細</p>
                                        <span>&#9660;</span>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="slide">
                            <img src="<?php echo get_template_directory_uri(); ?>/img/front/medicine/doctor-2.png"
                                alt="">
                            <div class="slide-content">
                                <div class="doctor-info">
                                    <div class="name">
                                        <p>伊藤有毅<span>医師</span></p>
                                    </div>
                                    <div class="job">
                                        <p>精神科</p>
                                        <p>総合内科</p>
                                    </div>
                                    <div class="history">
                                        <p>精神科・美容医療・内科での経験を活かし、オンラインでも安心して受診できる環境を整えています。皆さまの健康と暮らしの質を支えられるよう、心を込めてサポートいたします
                                        </p>
                                    </div>
                                </div>
                                <div class="more-btn">
                                    <a href="#doctorT">
                                        <p>詳　細</p>
                                        <span>&#9660;</span>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="slide">
                            <img src="<?php echo get_template_directory_uri(); ?>/img/front/medicine/doctor-3.png"
                                alt="">
                            <div class="slide-content">
                                <div class="doctor-info">
                                    <div class="name">
                                        <p>鈴木祥太郎<span>医師</span></p>
                                    </div>
                                    <div class="job">
                                        <p>総合内科</p>
                                        <p>感染症</p>
                                    </div>
                                    <div class="history">
                                        <p>総合診療科・感染症・集中治療で培った経験と知識を活かし、幅広い疾患に対応いたします。<br />一人ひとりの状況に丁寧に向き合い、安心してご相談いただける医療を目指しています。
                                        </p>
                                    </div>
                                </div>
                                <div class="more-btn">
                                    <a href="doctorTh">
                                        <p>詳　細</p>
                                        <span>&#9660;</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="carousel-dots" id="carouselDots"></div>
                </div>
            </div>

        </div>

        <div class="p-top-medicine__line-btn">
            <p>\困った時にいつでも頼れる！/</p>
            <a href="https://line.me/R/ti/p/@595tfgot">
                <img src="<?php echo get_template_directory_uri(); ?>/img/front/medicine/LINE.png" alt=""
                    class="is-md-hide">
                <img src="<?php echo get_template_directory_uri(); ?>/img/front/medicine/line-button-sp.png" alt=""
                    class="is-md-show">
            </a>
        </div>

        <div class="p-top-medicine__btm-case">
            <ul class="p-top-medicine__lists">
                <div class="p-top-medicine__lists__title is-md-show">
                    <p>診療内容</p>
                </div>
                <li class="p-top-medicine__list">
                    <div class="p-top-medicine__list-img">
                        <img src="<?php echo get_template_directory_uri(); ?>/img/front/treatment-medicine.webp" alt="">
                    </div>
                    <div class="p-top-medicine__list-title">定期処方薬</div>
                    <div class="p-top-medicine__list-pink">
                        症　状
                    </div>
                    <div class="p-top-medicine__list-text">
                        継続的に処方している薬を受け取りたい
                    </div>
                    <div class="p-top-medicine__list-pink">
                        処方薬例
                    </div>
                    <div class="p-top-medicine__list-text">
                        リベルサス・バファリン・ロキソニン・バンテリン・ビオフェルミン等
                    </div>
                </li>
                <li class="p-top-medicine__list">
                    <div class="p-top-medicine__list-img">
                        <img src="<?php echo get_template_directory_uri(); ?>/img/front/treatment-mental.webp" alt="">
                    </div>
                    <div class="p-top-medicine__list-title">メンタルヘルス</div>
                    <div class="p-top-medicine__list-pink">
                        症　状
                    </div>
                    <div class="p-top-medicine__list-text">
                        精神症状全般・不眠・鬱・食欲の減少・やる気が出ない等
                    </div>
                    <div class="p-top-medicine__list-pink">
                        処方薬例
                    </div>
                    <div class="p-top-medicine__list-text">
                        レクサプロ・マイスリー・デエビゴ・ゾルピデム・ハルシオン・エビリファイ等
                    </div>
                </li>
                <li class="p-top-medicine__list">
                    <div class="p-top-medicine__list-img">
                        <img src="<?php echo get_template_directory_uri(); ?>/img/front/treatment-childbirth.webp"
                            alt="">
                    </div>
                    <div class="p-top-medicine__list-title">産婦人科</div>
                    <div class="p-top-medicine__list-pink">
                        症　状
                    </div>
                    <div class="p-top-medicine__list-text">
                        生理不順・PMS・性病の疑い・クラミジア・おりものの変色・不正出血等
                    </div>
                    <div class="p-top-medicine__list-pink">
                        処方薬例
                    </div>
                    <div class="p-top-medicine__list-text">
                        バファリン・ボルタレン・カロナール・ロキソニン・ジスロマック等
                    </div>
                </li>
                <li class="p-top-medicine__list">
                    <div class="p-top-medicine__list-img">
                        <img src="<?php echo get_template_directory_uri(); ?>/img/front/treatment-fat.webp" alt="">
                    </div>
                    <div class="p-top-medicine__list-title">肥満(ダイエット)治療</div>
                    <div class="p-top-medicine__list-pink">
                        症　状
                    </div>
                    <div class="p-top-medicine__list-text">
                        肥満・糖尿病・高血圧・脂質異常症等
                    </div>
                    <div class="p-top-medicine__list-pink">
                        処方薬例
                    </div>
                    <div class="p-top-medicine__list-text">
                        GLP-1リベルサス・マンジャロ・フォシーガ・アライ等
                    </div>
                </li>
                <li class="p-top-medicine__list">
                    <div class="p-top-medicine__list-img">
                        <img src="<?php echo get_template_directory_uri(); ?>/img/front/treatment-ed.webp" alt="">
                    </div>
                    <div class="p-top-medicine__list-title">メンズヘルス(ED・AGA等)</div>
                    <div class="p-top-medicine__list-pink">
                        症　状
                    </div>
                    <div class="p-top-medicine__list-text">
                        薄毛・勃起不全・早漏・遅漏・射精困難・睾丸の痛み・やる気出ない等
                    </div>
                    <div class="p-top-medicine__list-pink">
                        処方薬例
                    </div>
                    <div class="p-top-medicine__list-text">
                        バイアグラ・シアリス・レビトラフィナステリド・ミノキシジル・デュタステリド・デパス等
                    </div>
                </li>
                <li class="p-top-medicine__list">
                    <div class="p-top-medicine__list-img">
                        <img src="<?php echo get_template_directory_uri(); ?>/img/front/treatment-skin.webp" alt="">
                    </div>
                    <div class="p-top-medicine__list-title">皮膚科</div>
                    <div class="p-top-medicine__list-pink">
                        症　状
                    </div>
                    <div class="p-top-medicine__list-text">
                        湿疹・ニキビ・皮膚炎・かゆみ・いぼ・できもの・蕁麻疹・かぶれ・水虫・乾燥肌等
                    </div>
                    <div class="p-top-medicine__list-pink">
                        処方薬例
                    </div>
                    <div class="p-top-medicine__list-text">
                        ステロイド・ヒルドイド(ヘパリン)・オロナイン・アレグラ・クラリス・リンデロン等
                    </div>
                </li>
                <li class="p-top-medicine__list">
                    <div class="p-top-medicine__list-img">
                        <img src="<?php echo get_template_directory_uri(); ?>/img/front/treatment-beauty.webp" alt="">
                    </div>
                    <div class="p-top-medicine__list-title">美容内服薬処方</div>
                    <div class="p-top-medicine__list-pink">
                        症　状
                    </div>
                    <div class="p-top-medicine__list-text">
                        美白・くすみ・シミ・肝斑・ニキビ跡・しわ
                    </div>
                    <div class="p-top-medicine__list-pink">
                        処方薬例
                    </div>
                    <div class="p-top-medicine__list-text">
                        トラネキサム酸・グルタチオン・ビタミンC・アゼライン 酸・ハイドロキノン等
                    </div>
                </li>
                <li class="p-top-medicine__list">
                    <div class="p-top-medicine__list-img">
                        <img src="<?php echo get_template_directory_uri(); ?>/img/front/treatment-internal.webp" alt="">
                    </div>
                    <div class="p-top-medicine__list-title">内科</div>
                    <div class="p-top-medicine__list-pink">
                        症　状
                    </div>
                    <div class="p-top-medicine__list-text">
                        頭痛・めまい・喉の痛み・吐き気・発熱・咳・胃腸の不調・倦怠感等
                    </div>
                    <div class="p-top-medicine__list-pink">
                        処方薬例
                    </div>
                    <div class="p-top-medicine__list-text">
                        イブプロフェン・モンテルカスト・カロナール・メジコン・パブロン・イソジン等
                    </div>
                </li>
                <li class="p-top-medicine__list">
                    <div class="p-top-medicine__list-img">
                        <img src="<?php echo get_template_directory_uri(); ?>/img/front/treatment-child.webp" alt="">
                    </div>
                    <div class="p-top-medicine__list-title">小児科</div>
                    <div class="p-top-medicine__list-pink">
                        症　状
                    </div>
                    <div class="p-top-medicine__list-text">
                        発熱・咳・嘔吐・皮膚炎・けいれん・鼻詰まり等
                    </div>
                    <div class="p-top-medicine__list-pink">
                        処方薬例
                    </div>
                    <div class="p-top-medicine__list-text">
                        <span>10歳未満のお子様は診察のみになります。</span>
                    </div>
                </li>
                <li class="p-top-medicine__list">
                    <div class="p-top-medicine__list-img">
                        <img src="<?php echo get_template_directory_uri(); ?>/img/front/treatment-digestion.webp"
                            alt="">
                    </div>
                    <div class="p-top-medicine__list-title">消化器内科</div>
                    <div class="p-top-medicine__list-pink">
                        症　状
                    </div>
                    <div class="p-top-medicine__list-text">
                        腹痛・吐き気・嘔吐・便秘・下痢・食欲不振・胸やけ・げっぷ等
                    </div>
                    <div class="p-top-medicine__list-pink">
                        処方薬例
                    </div>
                    <div class="p-top-medicine__list-text">
                        太田胃散・ビオフェルミン・ビオスリー・タケキャブ・クラリス・レバミピド等
                    </div>
                </li>
                <li class="p-top-medicine__list">
                    <div class="p-top-medicine__list-img">
                        <img src="<?php echo get_template_directory_uri(); ?>/img/front/treatment-surgery.webp" alt="">
                    </div>
                    <div class="p-top-medicine__list-title">外科・整形外科</div>
                    <div class="p-top-medicine__list-pink">
                        症　状
                    </div>
                    <div class="p-top-medicine__list-text">
                        骨折・脱臼・関節痛・打撲・捻挫・切り傷・火傷・ヘルニア等
                    </div>
                    <div class="p-top-medicine__list-pink">
                        処方薬例
                    </div>
                    <div class="p-top-medicine__list-text">
                        カロナール・ロキソニン・レバミピド・リンデロン・ステロイド・バンテリン・サロンパス等
                    </div>
                </li>
                <li class="p-top-medicine__list">
                    <div class="p-top-medicine__list-img">
                        <img src="<?php echo get_template_directory_uri(); ?>/img/front/treatment-ear.webp" alt="">
                    </div>
                    <div class="p-top-medicine__list-title">耳鼻咽喉科</div>
                    <div class="p-top-medicine__list-pink">
                        症　状
                    </div>
                    <div class="p-top-medicine__list-text">
                        難聴・鼻水が出る/詰まる・喉が痛い・いびき・中耳炎・耳鳴り等
                    </div>
                    <div class="p-top-medicine__list-pink">
                        処方薬例
                    </div>
                    <div class="p-top-medicine__list-text">
                        メジコン・アレグラ(フェキソフェナジン)・クラリチン・リンデロン・パブロン・ビラノア等
                    </div>
                </li>
                <li class="p-top-medicine__list">
                    <div class="p-top-medicine__list-img">
                        <img src="<?php echo get_template_directory_uri(); ?>/img/front/treatment-nerve.webp" alt="">
                    </div>
                    <div class="p-top-medicine__list-title">神経内科・外科</div>
                    <div class="p-top-medicine__list-pink">
                        症　状
                    </div>
                    <div class="p-top-medicine__list-text">
                        痙攣・頭の痛み・脱力・呂律が回らない・物忘れ・痺れ・歩行障害等
                    </div>
                    <div class="p-top-medicine__list-pink">
                        処方薬例
                    </div>
                    <div class="p-top-medicine__list-text">
                        デエビゴ・リリカ・マイスリー・デパス等
                    </div>
                </li>
                <li class="p-top-medicine__list">
                    <div class="p-top-medicine__list-img">
                        <img src="<?php echo get_template_directory_uri(); ?>/img/front/treatment-anus.webp" alt="">
                    </div>
                    <div class="p-top-medicine__list-title">泌尿器科・肛門科</div>
                    <div class="p-top-medicine__list-pink">
                        症　状
                    </div>
                    <div class="p-top-medicine__list-text">
                        排尿痛・いぼ痔・痔ろう・頻尿・性器の異常・血尿・性病等
                    </div>
                    <div class="p-top-medicine__list-pink">
                        処方薬例
                    </div>
                    <div class="p-top-medicine__list-text">
                        ボルタレン・デパス・ボラギノール・リンデロン等
                    </div>
                </li>
            </ul>

            <div class="p-top-medicine__list-more">
                もっと見る
            </div>

            <div class="p-top-medicine__line-btn">
                <p>\いざという時のために！/</p>
                <a href="https://line.me/R/ti/p/@595tfgot">
                    <img src="<?php echo get_template_directory_uri(); ?>/img/front/medicine/LINE.png" alt=""
                        class="is-md-hide">
                    <img src="<?php echo get_template_directory_uri(); ?>/img/front/medicine/line-button-sp.png" alt=""
                        class="is-md-show">
                </a>
            </div>
        </div>

</section>

<!-- 3.チャット診療プラン -->

<section class="p-top-chatplan" id="planThree">
    <div class="p-top-chatplan__title-box">
        <div class="title-tip">
            <p>診療を受けるか迷った時<br class="is-md-show" /><span>はこちら！</span></p>
        </div>
        <h2 class="title-txt">3.チャット<br class="is-md-show" />診療サービス</h2>
    </div>

    <div class="p-top-chatplan__intro">
        <div class="phone-img">
            <img src="<?php echo get_template_directory_uri(); ?>/img/front/chatplan/phone.png" alt="">
        </div>
        <div class="price-case">
            <img src="<?php echo get_template_directory_uri(); ?>/img/front/chatplan/stamp.png" alt="">
            <div class="price-txt">
                <p>チャット診療の料金</p>
                <span>¥3,900</span>
            </div>
        </div>
        <div class="intro-ad">
            <p>
                海外からでも気軽に日本人医師に聞ける<br class="is-md-hide" />チャット診療サービス
            </p>
            <div class="ad-group">
                <div class="ad">
                    <img src="<?php echo get_template_directory_uri(); ?>/img/front/chatplan/ico-1.png" alt="">
                    <p>ビデオ通話不要</p>
                </div>

                <div class="ad">
                    <img src="<?php echo get_template_directory_uri(); ?>/img/front/chatplan/ico-2.png" alt="">
                    <p>自分の好きなタイミングで</p>
                </div>

                <div class="ad">
                    <img src="<?php echo get_template_directory_uri(); ?>/img/front/chatplan/ico-3.png" alt="">
                    <p>ご家族の相談もOK</p>
                </div>
            </div>
        </div>
    </div>

    <div class="p-top-chatplan__concern">
        <div class="title">
            <p>こんな<br class="is-md-show" />お悩みに寄り添います！</p>
        </div>
        <div class="concern-group">
            <div class="concern">
                <p>受診が必要か迷うときに</p>
                <div class="concern-avatar">
                    <img src="<?php echo get_template_directory_uri(); ?>/img/front/chatplan/concern-1.png" alt="">
                </div>
                <div class="concern-txt">
                    <p>体調がすぐれず受診するか迷って相談しました。医師が症状を丁寧に聞いてくれて、自宅でできるケアと受診の目安を教えてくれたので、とても安心できました。</p>
                </div>
            </div>

            <div class="concern">
                <p>24時間いつでも相談OK</p>
                <div class="concern-avatar">
                    <img src="<?php echo get_template_directory_uri(); ?>/img/front/chatplan/concern-2.png" alt="">
                </div>
                <div class="concern-txt">
                    <p>忙しい仕事の合間に気になる体調変化を相談。時間を気にせず自分のペースでやり取りできて、とても便利でした。</p>
                </div>
            </div>

            <div class="concern">
                <p>現地病院の受診サポート</p>
                <div class="concern-avatar">
                    <img src="<?php echo get_template_directory_uri(); ?>/img/front/chatplan/concern-3.png" alt="">
                </div>
                <div class="concern-txt">
                    <p>海外で体調を崩し病院に行くか迷って相談。症状の伝え方や聞くべきことを丁寧に教えてもらえたので、言葉の不安もなく安心して受診できました。</p>
                </div>
            </div>
        </div>
    </div>

    <div class="p-top-chatplan__steps">
        <div class="steps-container">
            <div class="step">
                <div class="num">1</div>
                <div class="content">
                    <p>問診表の送付</p>
                </div>
            </div>

            <span>&#10095;</span>

            <div class="step">
                <div class="num">2</div>
                <div class="content">
                    <p>お悩みを<br class="is-md-hide" />チャットに送付</p>
                </div>
            </div>

            <span>&#10095;</span>

            <div class="step">
                <div class="num">3</div>
                <div class="content">
                    <p>
                        問診表の内容と<br class="is-md-hide" />
                        ご相談内容を<br class="is-md-show" />もとに<br class="is-md-hide" />
                        医師からチャットにて<br />
                        アドバイス・ご回答
                    </p>
                </div>
            </div>
        </div>
        <div class="video-container">
            <div class="title">
                <p>チャット診療サービスについて</p>
                <span>\ 医師が詳しく解説中！/</span>
            </div>
            <div class="container">
                <video src="<?php echo get_template_directory_uri(); ?>/videos/チャット診療サービスとは　最新版.mp4" controls></video>
            </div>
        </div>
    </div>



    <div class="p-top-chatplan__line-btn">
        <p>\いざという時に頼れる安心サービス！/</p>
        <a href="https://line.me/R/ti/p/@595tfgot">
            <img src="<?php echo get_template_directory_uri(); ?>/img/front/medicine/LINE.png" alt=""
                class="is-md-hide">
            <img src="<?php echo get_template_directory_uri(); ?>/img/front/chatplan/step-line-sp.png" alt=""
                class="is-md-show">
        </a>
    </div>

    <div class="p-top-chatplan__feature">
        <div class="title">
            <p>チャット<br class="is-md-show" />診療サービスの特徴</p>
        </div>
        <div class="feature-group">
            <div class="feature">
                <img src="<?php echo get_template_directory_uri(); ?>/img/front/chatplan/feature-1.png" alt="">
                <div class="feature-txt">
                    <p>診療前に「受診が必要かどうか」を判断できる</p>
                    <p>
                        「このくらいで病院に行っていいのかな？」と迷うときもご相談ください。医師があなたの症状を確認し、受診の必要性や自宅でできるケアを丁寧にお伝えします。必要な場合は、そのままオンライン診療のご案内をさせていただきます。
                    </p>
                </div>
            </div>

            <div class="feature dir-reverse">
                <img src="<?php echo get_template_directory_uri(); ?>/img/front/chatplan/feature-2.png" alt="">
                <div class="feature-txt">
                    <p>時差を気にせず、24時間相談OK</p>
                    <p>
                        忙しい日常や時差のある海外生活でも、あなたのタイミングで相談できます。<br />
                        予約やビデオ通話の必要はなく、空いた時間にチャットを送るだけ。<br />
                        返信も好きな時間に確認できるため、負担なくご利用いただけます。
                    </p>
                </div>
            </div>

            <div class="feature">
                <img src="<?php echo get_template_directory_uri(); ?>/img/front/chatplan/feature-3.png" alt="">
                <div class="feature-txt">
                    <p>現地病院への受診をサポート</p>
                    <p>
                        まずは今の状況を一緒に整理し、現地での診療を受けるときに、<br />
                        何を伝え、どんな質問をすればよいかをわかりやすくお伝えします。<br />
                        言葉や文化の違いに不安を感じる方も、安心して受診できるようサポートします。
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="p-top-chatplan__note">
        <div class="title">
            <p>ご利用上の注意点</p>
        </div>
        <ul>
            <li>チャット診療のみでは、処方薬をお出しすることができません。処方をご希望の方は、オンライン診療のご受診をお願いいたします。</li>
            <li>チャット診療は原則として2回までのご質問に対応いたします。3回目以降は、再度チャット診察料が発生いたします。</li>
            <li>チャットのご返信は、ご質問内容を確認後、2日以内の平日（日本時間の9:00〜19:00）に行わせていただきます。</li>
        </ul>
    </div>

    <div class="p-top-chatplan__line-btn">
        <p>\いざという時に頼れる安心サービス！/</p>
        <a href="https://line.me/R/ti/p/@595tfgot">
            <img src="<?php echo get_template_directory_uri(); ?>/img/front/medicine/LINE.png" alt=""
                class="is-md-hide">
            <img src="<?php echo get_template_directory_uri(); ?>/img/front/chatplan/step-line-sp.png" alt=""
                class="is-md-show">
        </a>
    </div>
</section>

<!-- オンライン診療・服薬指導ご利用の流れ -->
<section class="p-top-flow" id="flow">
    <h2 class="p-top-flow__title">
        LINE登録からオンライン診療までの手順
    </h2>
    <!-- LINE登録・診察手順 -->
    <ul class="p-top-flow__line-lists">
        <li class="p-top-flow__line-list">
            <div class="p-top-flow__line-number">SPTE<span>01</span></div>
            <p class="p-top-flow__line-text">
                「<span>追加</span>」ボタンを押して友達追加<br>「<span>トーク</span>」ボタンを押す
            </p>
            <div class="p-top-flow__line-phone">
                <img src="<?php echo get_template_directory_uri(); ?>/img/front/flow/img-1.png" alt="">
            </div>
        </li>
        <li class="p-top-flow__line-list">
            <div class="p-top-flow__line-number">SPTE<span>02</span></div>
            <p class="p-top-flow__line-text">
                受診予約ボタンを押すと、日程調整がスタートします。
            </p>
            <div class="p-top-flow__line-phone">
                <img src="<?php echo get_template_directory_uri(); ?>/img/front/flow/img-2.png" alt="">
            </div>
        </li>
        <li class="p-top-flow__line-list">
            <div class="p-top-flow__line-number">SPTE<span>03</span></div>
            <p class="p-top-flow__line-text">
                LINEで診察日時を調整します。
            </p>
            <div class="p-top-flow__line-phone">
                <img src="<?php echo get_template_directory_uri(); ?>/img/front/flow/img-3.png" alt="">
            </div>
        </li>
        <li class="p-top-flow__line-list">
            <div class="p-top-flow__line-number">SPTE<span>04</span></div>
            <p class="p-top-flow__line-text">
                <span>予約が確定したら問診票を記入します。</span>
            </p>
            <div class="p-top-flow__line-phone">
                <img src="<?php echo get_template_directory_uri(); ?>/img/front/flow/img-4.png" alt="">
            </div>
        </li>
        <li class="p-top-flow__line-list">
            <div class="p-top-flow__line-number">SPTE<span>05</span></div>
            <p class="p-top-flow__line-text">
                問診票を記入すると予約当日に通話リクエストが届くのでそこからLINE上でビデオ通話がスタートします。
            </p>
            <div class="p-top-flow__line-phone">
                <img src="<?php echo get_template_directory_uri(); ?>/img/front/flow/img-5.png" alt="">
            </div>
        </li>
        <li class="p-top-flow__line-list">
            <div class="p-top-flow__line-number">SPTE<span>06</span></div>
            <p class="p-top-flow__line-text">
                問診表に沿って、医師との診療スタート。診療枠30分内であれば、複数のご相談が可能です。
            </p>
            <div class="p-top-flow__line-phone">
                <img src="<?php echo get_template_directory_uri(); ?>/img/front/flow/img-6.png" alt="">
            </div>
        </li>
        <li class="p-top-flow__line-list">
            <div class="p-top-flow__line-number">SPTE<span>07</span></div>
            <p class="p-top-flow__line-text">
                「診療終了後、処方薬の明細と一緒にお支払い情報が送られてきます。<br>
                銀行振込か決済ツールWiseでのお支払いが可能です。
            </p>
            <div class="p-top-flow__line-phone">
                <img src="<?php echo get_template_directory_uri(); ?>/img/front/flow/img-7.png" alt="">
            </div>
        </li>
    </ul>

    <button class="p-top-contact__line-sp is-md-show">
        <a id="top_shipping_below" href="https://line.me/R/ti/p/@595tfgot">
            <img src="<?php echo get_template_directory_uri(); ?>/img/front/line-button-sp.png" alt="">
        </a>
    </button>
</section>

<!-- 費用について -->
<section class="p-top-cost" id="cost">
    <h2 class="p-top-cost__title">費用と診療時間について</h2>
    <div class="p-top-cost__box">
        <h3 class="p-top-cost__box-exist-title">薬の処方が<span>ある</span>場合</h3>
        <ul class="p-top-cost__exist-lists">
            <li class="p-top-cost__exist-list">
                <div class="cost-case">
                    <div class="p-top-cost__exist-list-img is-md-show">
                        <img src="<?php echo get_template_directory_uri(); ?>/img/front/cost-pink-doctor.webp" alt="">
                    </div>
                    <div class="list-txt">
                        <div class="p-top-cost__exist-list-title">
                            診療費
                        </div>
                        <div class="p-top-cost__exist-list-img is-md-hide">
                            <img src="<?php echo get_template_directory_uri(); ?>/img/front/cost-pink-doctor.webp"
                                alt="">
                        </div>
                        <div class="p-top-cost__exist-list-cost">
                            7,000<span>円</span>/1<span>回</span>
                        </div>
                    </div>
                </div>
                <p class="exist-list-txt">※時間外診療の場合は+3,500円</p>
            </li>

            <li class="p-top-cost__exist-list">
                <div class="cost-case">
                    <div class="p-top-cost__exist-list-img is-md-show">
                        <img src="<?php echo get_template_directory_uri(); ?>/img/front/cost-pink-medicine.webp" alt="">
                    </div>
                    <div class="list-txt">
                        <div class="p-top-cost__exist-list-title">
                            お薬代
                        </div>
                        <div class="p-top-cost__exist-list-img is-md-hide">
                            <img src="<?php echo get_template_directory_uri(); ?>/img/front/cost-pink-medicine.webp"
                                alt="">
                        </div>
                    </div>
                </div>
            </li>

            <li class="p-top-cost__exist-list">
                <div class="cost-case">
                    <div class="p-top-cost__exist-list-img is-md-show">
                        <img src="<?php echo get_template_directory_uri(); ?>/img/front/cost-pink-deliver.webp" alt="">
                    </div>
                    <div class="list-txt">
                        <div class="p-top-cost__exist-list-title">
                            送料
                        </div>
                        <div class="p-top-cost__exist-list-img is-md-hide">
                            <img src="<?php echo get_template_directory_uri(); ?>/img/front/cost-pink-deliver.webp"
                                alt="">
                        </div>
                        <div class="p-top-cost__exist-list-cost">
                            <span>下記一覧参照</span>
                        </div>
                    </div>
                </div>
            </li>

            <li class="p-top-cost__exist-list">
                <div class="cost-case">
                    <div class="p-top-cost__exist-list-img is-md-show">
                        <img src="<?php echo get_template_directory_uri(); ?>/img/front/cost-pink-commission.webp"
                            alt="">
                    </div>
                    <div class="list-txt">
                        <div class="p-top-cost__exist-list-title">
                            コンシェルジュ<br>手数料
                        </div>
                        <div class="p-top-cost__exist-list-img is-md-hide">
                            <img src="<?php echo get_template_directory_uri(); ?>/img/front/cost-pink-commission.webp"
                                alt="">
                        </div>
                        <div class="p-top-cost__exist-list-cost">
                            <span>合計額の</span>30<span>%</span>
                        </div>
                    </div>
                </div>
            </li>

        </ul>
    </div>
    <div class="p-top-cost__box">
        <h3 class="p-top-cost__box-nothing-title">薬の処方が<span>無い</span>場合</h3>
        <ul class="p-top-cost__nothing-lists">
            <li class="p-top-cost__nothing-list">
                <div class="cost-case">
                    <div class="p-top-cost__nothing-list-img is-md-show">
                        <img src="<?php echo get_template_directory_uri(); ?>/img/front/cost-blue-doctor.webp" alt="">
                    </div>
                    <div class="list-txt">
                        <div class="p-top-cost__nothing-list-title">
                            診療費
                        </div>
                        <div class="p-top-cost__nothing-list-img is-md-hide">
                            <img src="<?php echo get_template_directory_uri(); ?>/img/front/cost-blue-doctor.webp"
                                alt="">
                        </div>
                        <div class="p-top-cost__nothing-list-cost">
                            7,000<span>円</span>/1<span>回</span>
                        </div>
                    </div>
                </div>
                <p class="exist-list-txt">※時間外診療の場合は3,150円</p>
            </li>
            <li class="p-top-cost__nothing-list second-list">
                <div class="cost-case">
                    <div class="p-top-cost__nothing-list-img is-md-show">
                        <img src="<?php echo get_template_directory_uri(); ?>/img/front/cost-blue-commission.webp"
                            alt="">
                    </div>
                    <div class="list-txt">
                        <div class="p-top-cost__nothing-list-title">
                            コンシェルジュ<br>手数料30%
                        </div>
                        <div class="p-top-cost__nothing-list-img is-md-hide">
                            <img src="<?php echo get_template_directory_uri(); ?>/img/front/cost-blue-commission.webp"
                                alt="">
                        </div>
                        <div class="p-top-cost__nothing-list-cost">
                            2,100<span>円</span> </div>

                    </div>
                </div>
                <p class="exist-list-txt">※時間外診療の場合は+3,500円</p>
            </li>
        </ul>
    </div>

    <!-- <div class="p-top-cost__table-box">
        <h3 class="p-top-cost__table-title">
            地域別の送料一覧
        </h3>
        <table class="p-top-cost__table">
            <thead>
                <tr>
                    <th></th>
                    <th>配送地域</th>
                    <th>送料</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <th>第1地帯</th>
                    <td>
                        <ul class="p-top-cost__table-area-lists">
                            <li class="p-top-cost__table-area-list">
                                中国
                            </li>
                            <li class="p-top-cost__table-area-list">
                                韓国
                            </li>
                            <li class="p-top-cost__table-area-list">
                                台湾
                            </li>
                        </ul>
                    </td>
                    <td class="p-top-cost__table-area-cost">
                        2,800<span>円</span>
                    </td>
                </tr>
                <tr>
                    <th>第2地帯</th>
                    <td>
                        <ul class="p-top-cost__table-area-lists">
                            <li class="p-top-cost__table-area-list">
                                アジア（中国・韓国・台湾を除く）
                            </li>
                        </ul>
                    </td>
                    <td class="p-top-cost__table-area-cost">
                        3,850<span>円</span>
                    </td>
                </tr>
                <tr>
                    <th>第3地帯</th>
                    <td>
                        <ul class="p-top-cost__table-area-lists">
                            <li class="p-top-cost__table-area-list">
                                オセアニア
                            </li>
                            <li class="p-top-cost__table-area-list">
                                カナダ
                            </li>
                            <li class="p-top-cost__table-area-list">
                                メキシコ
                            </li>
                            <li class="p-top-cost__table-area-list">
                                中近東
                            </li>
                            <li class="p-top-cost__table-area-list">
                                ヨーロッパ
                            </li>
                        </ul>
                    </td>
                    <td class="p-top-cost__table-area-cost">
                        5,500<span>円</span>
                    </td>
                </tr>
                <tr>
                    <th>第4地帯</th>
                    <td>
                        <ul class="p-top-cost__table-area-lists">
                            <li class="p-top-cost__table-area-list">
                                米国（グアム等海外領土含む）
                            </li>
                        </ul>
                    </td>
                    <td class="p-top-cost__table-area-cost">
                        6,600<span>円</span>
                    </td>
                </tr>
                <tr>
                    <th>第5地帯</th>
                    <td>
                        <ul class="p-top-cost__table-area-lists">
                            <li class="p-top-cost__table-area-list">
                                中南米（メキシコを除く）
                            </li>
                            <li class="p-top-cost__table-area-list">
                                アフリカ
                            </li>
                        </ul>
                    </td>
                    <td class="p-top-cost__table-area-cost">
                        6,600<span>円</span>
                    </td>
                </tr>
            </tbody>
        </table>
        <div class="p-top-cost__table-note">
            ※国によっては発送ができない場合がございます。<br />
            ※日本国内への配送の場合は一律650円になります。
        </div>
    </div> -->

    <div class="shipping-fee-table p-top-cost__table-box" id="shippingFee">
        <h3 class="p-top-cost__table-title">
            地域別の送料一覧
        </h3>
        <table class="p-top-cost__table">
            <thead>
                <tr>
                    <th class="blank-box"></th>
                    <th class="radius-left" colspan="1">配送地域</th>
                    <th>送料</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="zone">第1地帯</td>
                    <td class="region">
                        <div class="region-case">
                            <p><span>●</span>中国</p>
                            <p><span>●</span>韓国</p>
                            <p><span>●</span>台湾</p>
                        </div>
                    </td>
                    <td class="fee">2,800<span>円</span></td>
                </tr>
                <tr>
                    <td class="zone">第2地帯</td>
                    <td class="region">
                        <div class="region-case">
                            <p>
                                <span>●</span>アジア<span class="region-detail">(中国・韓国・台湾を除く)</span>
                            </p>
                        </div>
                    </td>
                    <td class="fee">3,850<span>円</span></td>
                </tr>
                <tr>
                    <td class="zone">第3地帯</td>
                    <td class="region">
                        <div class="region-case">
                            <p><span>●</span>オセアニア</p>
                            <p><span>●</span>カナダ</p>
                            <p><span>●</span>メキシコ</p>
                            <p><span>●</span>中近東</p>
                            <p><span>●</span>ヨーロッパ</p>
                        </div>
                    </td>
                    <td class="fee">5,500<span>円</span></td>
                </tr>
                <tr>
                    <td class="zone">第4地帯</td>
                    <td class="region">
                        <div class="region-case">
                            <p>
                                <span>●</span>米国<span class="region-detail">(グアム等海外領土含む)</span>
                            </p>
                        </div>
                    </td>
                    <td class="fee">6,600<span>円</span></td>
                </tr>
                <tr>
                    <td class="zone">第5地帯</td>
                    <td class="region">
                        <div class="region-case">
                            <p>
                                <span>●</span>中南米<span class="region-detail">(メキシコを除く)</span>
                            </p>
                            <p><span>●</span>アフリカ</p>
                        </div>
                    </td>
                    <td class="fee">6,600<span>円</span></td>
                </tr>
            </tbody>
        </table>
        <div class="p-top-cost__table-note">
            ※国によっては発送ができない場合がございます。<br />
            ※日本国内への配送の場合は一律650円になります。
        </div>
    </div>

    <div class="p-top-time">
        <h3 class="p-top-time__title">\診療は<span>24時間</span>対応可能！/</h3>
        <h3 class="p-top-time__subtitle">オンライン診療の診療時間</h3>
        <h2 class="p-top-time__h2">診療時間</h2>
        <div class="p-top-time__box">
            <div class="p-top-time__dl p-top-time__dl--special">
                <div class="p-top-time__dt">通常診療</div>
                <div class="p-top-time__dd">9:00〜17:00</div>
            </div>
            <div class="p-top-time__dl">
                <div class="p-top-time__dt p-top-time__dt--special">時間外診療</div>
                <div class="p-top-time__dd">
                    <p class="is-md-hide">5:00〜9:00、17:00〜0:00</p>
                    <p class="is-md-show">17:00〜翌朝9:00</p>
                </div>
            </div>
            <p class="p-top-time__detail is-md-hide">
                ※上記は日本時間で記載しています。<br>
                ※時間外診療の場合、診察費が10,500円となります。
            </p>
        </div>
        <p class="p-top-time__detail is-md-show">
            ※上記は<span>日本時間</span>で記載しています。<br>
            ※時間外診療の場合、診察費が<span class="red">10,500円</span>となります。
        </p>
    </div>
</section>

<!-- お問い合わせ -->
<section class="p-top-contact">
    <div class="p-top-contact__wrapper">
        <div class="p-top-contact__phone">
            <img src="<?php echo get_template_directory_uri(); ?>/img/front/contact-phone.webp" alt="">
        </div>
        <div class="p-top-contact__left">
            <div class="p-top-contact__yellow">
                <div class="p-top-contact__yellow-big">
                    お問い合わせ・診察
                </div>
                <div class="p-top-contact__yellow-small">
                    LINE登録はこちらから
                </div>
            </div>
            <div class="p-top-contact__doctor">
                <img src="<?php echo get_template_directory_uri(); ?>/img/front/contact-doctor.webp" alt="">
            </div>
            <div class="p-top-contact__line-pc-wrapper">
                <a href="https: //line.me/R/ti/p/@595tfgot" id="top_shipping_below" class="p-top-contact__line-pc">
                    <img src="<?php echo get_template_directory_uri(); ?>/img/front/contact-line.png" alt="">
                </a>
            </div>
        </div>
    </div>

    <div class="p-top-contact__line-sp-wrapper">
        <button class="p-top-contact__line-sp">
            <p>\万が一の病気や怪我の時にも安心!/</p>
            <a id="top_shipping_below" href="https://line.me/R/ti/p/@595tfgot">
                <img src="<?php echo get_template_directory_uri(); ?>/img/front/contact/line-btn-sp.png" alt="">
            </a>
        </button>
    </div>
    <div class="p-top-contact__bg-pc"></div>
</section>

<!-- Doctor -->
<section class="p-top-doctor">
    <div class="p-top-doctor__blue">
    </div>
    <div class="p-top-doctor__about">
        <div class="p-top-doctor__about-title">
            <h2>診察医師 </h2>
            <span>について</span>
        </div>
        <div class="p-top-doctor__box" id="doctorF">
            <div class="p-top-doctor__box-texts">
                <div class="p-top-doctor__box-title">
                    診療医師
                </div>
                <div class="p-top-doctor__box-work">
                    おうえケアとわクリニック 院長
                </div>
                <div class="p-top-doctor__box-name">
                    <h3>麻植一孝</h3> <span>医師</span>
                </div>
                <div class="p-top-doctor__box-img-sp">
                    <img src="<?php echo get_template_directory_uri(); ?>/img/front/dr-oue.webp" alt="">
                </div>
                <p class="p-top-doctor__box-intro">
                    約10年に渡り一般内科・皮膚科・整形外科・交通事故治療など幅広い分野での診察実績を積んできました。<br>
                    海外在住の皆様が、急な病気や怪我の際にいつでも頼れるよう、オンライン診療を通じて心を込めた診療を行います。
                </p>
                <div class="p-top-doctor__box-career-title">経歴</div>
                <div class="p-top-doctor__box-career">
                    福岡大学医学部卒業<br>
                    東京慈恵会医科大学附属病院で研修<br>
                    東京慈恵会医科大学附属病院救急部に所属<br>
                    2021年12月1日に『おうえケアとわクリニック』を開院
                </div>
            </div>
            <div class="p-top-doctor__box-img">
                <img src="<?php echo get_template_directory_uri(); ?>/img/front/dr-oue.webp" alt="">
            </div>
        </div>
        <div class="p-top-doctor__box" id="doctorT">
            <div class="p-top-doctor__box-img">
                <img src="<?php echo get_template_directory_uri(); ?>/img/front/dr-itoh.webp" alt="">
            </div>
            <div class="p-top-doctor__box-texts">
                <div class="p-top-doctor__box-title-wrapper">
                    <div class="p-top-doctor__box-specialty">総合診療</div>
                    <div class="p-top-doctor__box-specialty">精神科</div>
                    <div class="p-top-doctor__box-title">
                        診察医師
                    </div>
                </div>
                <div class="p-top-doctor__box-name">
                    <h3>伊藤有毅 </h3>
                    <span>医師</span>
                </div>
                <div class="p-top-doctor__box-img-sp">
                    <img src="<?php echo get_template_directory_uri(); ?>/img/front/dr-itoh.webp" alt="">
                </div>
                <p class="p-top-doctor__box-intro">
                    海外での生活では、医療の相談先に悩むこともあるかと思います。精神科・美容医療・内科の診療経験を活かし、オンラインでも安心して受診できる環境を提供します。皆様の健康と生活の質を支えられるよう努めますので、ぜひお気軽にご相談ください。
                </p>
                <div class="p-top-doctor__box-career-title">経歴</div>
                <div class="p-top-doctor__box-career">
                    東北大学医学部医学科卒業<br>
                    東京大学医学部精神神経科<br>
                    柏メンタルクリニック
                </div>
            </div>
        </div>
        <div class="p-top-doctor__box" id="doctorTh">
            <div class="p-top-doctor__box-texts">
                <div class="p-top-doctor__box-title-wrapper">
                    <div class="p-top-doctor__box-specialty">総合診療</div>
                    <div class="p-top-doctor__box-specialty">感染症</div>
                    <div class="p-top-doctor__box-title">
                        診察医師
                    </div>
                </div>
                <div class="p-top-doctor__box-name">
                    <h3>
                        鈴木祥太郎
                    </h3>
                    <span>医師</span>
                </div>
                <div class="p-top-doctor__box-img-sp">
                    <img src="<?php echo get_template_directory_uri(); ?>/img/front/dr-suzuki.webp" alt="">
                </div>
                <p class="p-top-doctor__box-intro">
                    総合診療科と感染症の診療経験に加え、集中治療科で培った知識とスキルを活かして、幅広い疾患に対応できる医療を提供します。患者様一人ひとりに寄り添い、迅速かつ的確な診断と治療を心がけ、安心できる医療環境づくりに努めます。
                </p>
                <div class="p-top-doctor__box-career-title">経歴</div>
                <div class="p-top-doctor__box-career">
                    愛知医科大学卒業<br>
                    九州医療センター<br>
                    飯塚病院総合診療科、感染症、集中治療科
                </div>
            </div>
            <div class="p-top-doctor__box-img">
                <img src="<?php echo get_template_directory_uri(); ?>/img/front/dr-suzuki.webp" alt="">
            </div>
        </div>
        <div class="p-top-doctor__box" id="doctorG">
            <div class="p-top-doctor__box-img">
                <img src="<?php echo get_template_directory_uri(); ?>/img/front/female-dr.png" alt="">
            </div>
            <div class="p-top-doctor__box-texts">
                <div class="p-top-doctor__box-title-wrapper">
                    <div class="p-top-doctor__box-specialty">総合診療</div>
                    <div class="p-top-doctor__box-specialty">精神科</div>
                    <div class="p-top-doctor__box-title">
                        診察医師
                    </div>
                </div>
                <div class="p-top-doctor__box-name">
                    <h3>小山 </h3>
                    <span>医師</span>
                </div>
                <div class="p-top-doctor__box-img-sp">
                    <img src="<?php echo get_template_directory_uri(); ?>/img/front/dr-itoh.webp" alt="">
                </div>
                <p class="p-top-doctor__box-intro">
                    救急・内科の経験を持つ女性医師として、海外生活の不安や心細さも理解しながら診療します。医療と気持ちの両面から支え、迅速かつ丁寧な対応であなたの健康を守ります。
                </p>
            </div>
        </div>
        <button class="p-top-doctor__button">
            <a href="https://line.me/R/ti/p/@595tfgot">
                <img src="<?php echo get_template_directory_uri(); ?>/img/front/line-button-sp.png" alt="">
            </a>
        </button>
        <div class="p-top-doctor__clinic-title">
            <h2>提携クリニック</h2>について
        </div>
        <div class="p-top-doctor__clinic-box">
            <div class="p-top-doctor__clinic-name-pc">おうえケアとわクリニック</div>
            <div class="p-top-doctor__clinic-wrapper">
                <div class="p-top-doctor__clinic-img">
                    <picture>
                        <source srcset="<?php echo get_template_directory_uri(); ?>/img/front/clinic-pc.webp"
                            media="(min-width: 850px)">
                        <img src="<?php echo get_template_directory_uri(); ?>/img/front/clinic-sp.webp" alt="">
                    </picture>
                </div>
                <div class="p-top-doctor__clinic-right">
                    <div class="p-top-doctor__clinic-name-sp">おうえケアとわクリニック</div>
                    <p class="p-top-doctor__clinic-text">
                        様々な疾患と幅広い重症度に対応する地域の総合クリニックとして、一般内科から大腸カメラ、胃カメラといった内視鏡検査、交通事故治療、一般的な皮膚科に加えて医療レーザー脱毛も行なっております。<br><br>
                        また、院長である麻植医師は救急医としての長年の経験から、整形外科的疾患といった診療も行なっております。<br><br>
                        新生児や生を全うされた御老人まで幅広い疾患と幅広い重症度、幅広い年齢層の方に対応しています。
                    </p>
                    <div class="p-top-doctor__clinic-address">
                        住所：東京都新宿区河田町3-10河田町安田ビル3階
                    </div>
                    <button class="p-top-doctor__clinic-btn">
                        <a href="https://oue-c-clinic.com/">
                            おうえケアとわ<br>クリニック公式HPへ
                        </a>
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="p-top-discussing">
    <div class="p-top-discussing__container">
        <h2>医師×運営スタッフが語る
            <br />
            サービス誕生の裏側とリアルなユーザー像
        </h2>
        <span>
            なぜこのサービスが生まれたのか、どんな患者さんが利用しているのかを<br />提携クリニック医師と運営会社とが率直に語りました。
        </span>
        <div class="video-container">
            <video src="<?php echo get_template_directory_uri(); ?>/videos/麻植先生×浅野さん対談　最新版.mp4" controls></video>
        </div>
    </div>
</section>

<!-- 運勢者情報 -->
<section class="p-top-company">
    <h2 class="p-top-company__title">
        運営者情報
    </h2>
    <table class="p-top-company__table">
        <tr>
            <th>運営会社</th>
            <td>iput株式会社</td>
        </tr>
        <tr>
            <th>創業</th>
            <td>2024年7月</td>
        </tr>
        <tr>
            <th>本社所在地</th>
            <td>〒107-0052<br>
                東京都港区赤坂8-5-40 ペガサス青山320
            </td>
        </tr>
        <tr>
            <th>代表者</th>
            <td>浅野　友彰</td>
        </tr>
        <tr>
            <th>事業内容</th>
            <td>海外在住者向けオンライン診療サービス及び医薬品の発送代行</td>
        </tr>
        <tr>
            <th>問い合わせ</th>
            <td><a href="https://line.me/R/ti/p/@595tfgot">公式LINE</a>よりお問い合わせください</td>
        </tr>
    </table>
    <a href="https://goyokikidoctor.com/company/" class="com-link">運営者情報を詳しくみる</a>
</section>

<div class="question-wrapper" id="question">
    <div class="question-container">
        <div class="title-box">
            <div class="faq-tip">FAQ</div>
            <h2>海外オンライン診療<br />御用聞きドクターのよくあるご質問</h2>
        </div>
        <div class="question-contents">
            <details class="question-list">
                <summary>
                    <p><span>Q.</span>処方された日本の薬はどのように海外発送してくれますか？</p>
                </summary>
                <div class="question-answer">
                    <span><a href="#shippingFee">A.</a></span>
                    <p>
                        処方薬の海外への配送は、日本郵政の国際スピード便EMSにてお客様の元へお届けします。<br />
                        各地域への送料は<a href="#shippingFee">こちら</a>に記載しているので、ご確認ください。
                    </p>
                </div>
            </details>
            <details class="question-list">
                <summary>
                    <p><span>Q.</span>診察料・処方薬へのお支払いは何でできますか？</p>
                </summary>
                <div class="question-answer">
                    <span>A.</span>
                    <p>
                        お支払い方法に関しましては、2つの方法よりお選びいただけます。<br />
                        ①銀行振込<br />
                        ②送金ツール<a href="https://wise.com/invite/dic/yukiki1421">Wise</a>の残高送金<br />
                        お支払いが確認でき次第、日本の処方薬を海外のご自宅まで発送いたします。
                    </p>
                </div>
            </details>
            <details class="question-list">
                <summary>
                    <p><span>Q.</span>時差のある地域ですが診察の対応は可能ですか？</p>
                </summary>
                <div class="question-answer">
                    <span>A.</span>
                    <p>
                        おくすり世界便では、24時間診療可能です。そのため、時差のあるエリアにお住まいの方でも問題なく日本人医師との診療を受けることができます。
                    </p>
                </div>
            </details>
            <details class="question-list">
                <summary>
                    <p><span>Q.</span>診察後何日くらいで処方薬が海外の自宅まで届きますか？</p>
                </summary>
                <div class="question-answer">
                    <span>A.</span>
                    <div class="question-answer-box">
                        <p>
                            医者とのオンライン診察終了後、お支払いをお願いいたします。お支払いが完了してから原則3-5営業日ほどで海外発送をさせていただきます。<br />
                            ※処方薬の入荷・在庫状況により想定より遅くなる場合がございます。<br /><br />
                            発送までの詳しい日数は下記をご確認ください。
                        </p>
                        <div class="question-answer-content">
                            <div class="answer-item">
                                <div class="answer-item-top">
                                    <p>中国</p>
                                    <p>4日</p>
                                </div>
                                <div class="answer-item-btm">
                                    <p>北京・上海・広州・深圳・成都など</p>
                                </div>
                            </div>
                            <div class="answer-item">
                                <div class="answer-item-top">
                                    <p>韓国</p>
                                    <p>3日</p>
                                </div>
                                <div class="answer-item-btm">
                                    <p>テキストテキスト</p>
                                </div>
                            </div>
                            <div class="answer-item">
                                <div class="answer-item-top">
                                    <p>タイ</p>
                                    <p>3日</p>
                                </div>
                                <div class="answer-item-btm">
                                    <p>バンコク・チェンマイなど</p>
                                </div>
                            </div>
                            <div class="answer-item">
                                <div class="answer-item-top">
                                    <p>マレーシア</p>
                                    <p>4日</p>
                                </div>
                                <div class="answer-item-btm">
                                    <p>クアラルンプール・ペナンなど</p>
                                </div>
                            </div>
                            <div class="answer-item">
                                <div class="answer-item-top">
                                    <p>︎インドネシア</p>
                                    <p>8日</p>
                                </div>
                                <div class="answer-item-btm">
                                    <p>ジャカルタ・バリなど</p>
                                </div>
                            </div>
                            <div class="answer-item">
                                <div class="answer-item-top">
                                    <p>アメリカ</p>
                                    <p>11〜12日</p>
                                </div>
                                <div class="answer-item-btm">
                                    <p>ニューヨーク・ロサンゼルス・サンフランシスコ・シカゴ・マイアミなど</p>
                                </div>
                            </div>
                            <div class="answer-item">
                                <div class="answer-item-top">
                                    <p>カナダ</p>
                                    <p>6日</p>
                                </div>
                                <div class="answer-item-btm">
                                    <p>トロント・バンクーバー・モントリオール・オタワなど</p>
                                </div>
                            </div>
                            <div class="answer-item">
                                <div class="answer-item-top">
                                    <p>︎オーストラリア</p>
                                    <p>8日</p>
                                </div>
                                <div class="answer-item-btm">
                                    <p>シドニー・メルボルン・ブリスベン・ゴールドコースト・パースなど</p>
                                </div>
                            </div>
                            <div class="answer-item">
                                <div class="answer-item-top">
                                    <p>︎イギリス</p>
                                    <p>5日</p>
                                </div>
                                <div class="answer-item-btm">
                                    <p>ロンドン・マンチェスター・バーミンガム・リバプールなど</p>
                                </div>
                            </div>
                            <div class="answer-item">
                                <div class="answer-item-top">
                                    <p>︎フランス</p>
                                    <p>6日</p>
                                </div>
                                <div class="answer-item-btm">
                                    <p>パリ・リヨン・マルセイユなど</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </details>
            <details class="question-list">
                <summary>
                    <p><span>Q.</span>処方薬の発送ができない国はありますか？</p>
                </summary>
                <div class="question-answer">
                    <span>A.</span>
                    <p>
                        基本的に、国際スピード便EMSが稼働しているエリアであれば発送が可能です。<br>
                        EMSではない配送方法(DHL、クロネコ国際便)などでも発送対応が可能ですので、ご希望の方は診療前に、公式LINEにてご連絡ください。
                    </p>
                </div>
            </details>
            <details class="question-list">
                <summary>
                    <p><span>Q.</span>海外旅行保険は使えますか？</p>
                </summary>
                <div class="question-answer">
                    <span>A.</span>
                    <p>
                        当サービスのオンライン診療は、海外旅行保険の補償対象外です。<br />
                        そのため、診療費用はすべて自由診療（自費）でのご負担となります。
                    </p>
                </div>
            </details>
            <details class="question-list">
                <summary>
                    <p><span>Q.</span>送れないものはありますか？</p>
                </summary>
                <div class="question-answer">
                    <span>A.</span>
                    <p>
                        血圧、精神薬、ピルなどの錠剤薬、マンジャロなどの注射等も基本的に問題なく海外のご自宅まで発送が可能です。<br />
                        スプレー缶などのお薬は、航空危険物扱いになるため発送ができかねてしまいます。その他、発送に関して気になることがございましたら、
                        <a href="https://line.me/R/ti/p/@595tfgot">公式LINE</a>
                        よりお問い合わせください。
                    </p>
                </div>
            </details>
        </div>
    </div>
    <a href="https://line.me/R/ti/p/@595tfgot" class="faq-line-btn">
        <p>\その他ご不明点は<span>公式LINE</span><br class="is-md-show" />よりお問い合わせください！ /</p>
        <img src="<?php echo get_template_directory_uri(); ?>/img/front/faq/line-btn.png" class="is-md-hide" alt="">
        <img src="<?php echo get_template_directory_uri(); ?>/img/front/medicine/line-button-sp.png" class="is-md-show"
            alt="">
        <img src="<?php echo get_template_directory_uri(); ?>/img/front/faq/faq-ico.png" class="faq-ico is-md-hide"
            alt="">
    </a>
</div>

<div class="voice-wrapper">
    <h2 class="voice-title">利用者の声</h2>
    <div class="voice-container">
        <ul>
            <li>
                <div class="profile-contents">
                    <img src="<?php echo get_template_directory_uri(); ?>/images/voice2.webp" alt="" />
                    <div class="voice-profile">
                        アメリカ在住<br />
                        30代<br />
                        駐在員
                    </div>
                </div>
                <div class="voice-content">
                    <p style="font-size: 18px; font-weight: 400">2024/06/21</p>
                    <br class="br-sp" />
                    <p>
                        LINEの問合わせが24時間対応しているため、仕事の合間や夜遅くでも予約できるのが大変便利でした。予約した時間にビデオ通話で診察を受けました。待ち時間もほとんどなく、スムーズに診察が始まりました。
                        ちょっとした風邪など、今後もこのサービスを活用していきたいと思います。
                    </p>
                </div>
            </li>
            <li>
                <div class="profile-contents">
                    <img src="<?php echo get_template_directory_uri(); ?>/images/voice1.webp" alt="" />
                    <div class="voice-profile">
                        タイ在住<br />
                        40代<br />
                        駐在妻
                    </div>
                </div>
                <div class="voice-content">
                    <p style="font-size: 18px; font-weight: 400">2024/06/16</p>
                    <br class="br-sp" />
                    <p>
                        子供の急な体調不良に対して、自宅にいながら日本語で迅速に相談できる安心感は大きかったです。ただでさえ言語の不安があるのに、子供が2人おり下の子を連れながら上の子の発熱を受診させなければいけない大変な状況でした。<br /><br />
                        おくすり世界便は予約もすぐにとれて、料金も明確で、何より日本語でのコミュニケーションがとても助かりました。
                    </p>
                </div>
            </li>
            <li>
                <div class="profile-contents">
                    <img src="<?php echo get_template_directory_uri(); ?>/images/voice3.webp" alt="" />
                    <div class="voice-profile voice3-profile">
                        オーストラリア<br />
                        在住<br />
                        20代<br />
                        留学中
                    </div>
                </div>
                <div class="voice-content">
                    <p style="font-size: 18px; font-weight: 400">2024/06/30</p>
                    <br class="br-sp" />
                    <p>
                        日本人医師とのオンライン診療を利用して、本当に良かったと思います。留学中の不安や体調不良に対して、日本語で相談できる安心感は大きかったです。費用も明確で、経験豊富な医師による診察を受けられる点が大変助かりました。
                    </p>
                </div>
            </li>
        </ul>
    </div>
</div>



<div class=" top-article" id="article">
    <?php
    $args = array(
        'post_type' => 'post',
        'posts_per_page' => 4,
        'orderby' => 'date',
        'order' => 'DESC',
    );
    $query = new WP_Query($args);
    if ($query->have_posts()): ?>
        <ul class="top-article-lists">
            <?php while ($query->have_posts()):
                $query->the_post(); ?>
                <li class="top-article-list">
                    <a href="<?php the_permalink(); ?>">
                        <div class="top-article-img">
                            <?php if (has_post_thumbnail()): ?>
                                <img src="<?php the_post_thumbnail_url('medium'); ?>" alt="<?php the_title_attribute(); ?>">
                            <?php else: ?>
                                <img src="https://via.placeholder.com/300" alt="No Image">
                            <?php endif; ?>
                        </div>
                        <div class="top-article-name"><?php the_title(); ?></div>
                    </a>
                </li>
            <?php endwhile; ?>
        </ul>
        <div class="top-article-button-wrap"><a href="/column/" class="top-article-button">コラム一覧はこちら</a></div>
        <style>
            .p-top-flow__line-lists .slick-track {
                display: flex !important;
            }
        </style>
        <?php
        wp_reset_postdata();
    endif;
    ?>
</div>

<?php get_footer(); ?>