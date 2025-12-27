$(document).ready(function() {
  // ハンバーガーメニュー内のメニューが押されたらハンバーガーを閉じる
  $('.menu-contents a').on('click', function(e) {
    $('.hamburger-menu .menu-btn').trigger('click');
  });

  $('.company-clinic-slider').slick({
    slidesToShow: 1,
    responsive: [
      {
        breakpoint: 600, // 600px以下になったら
        settings: {
          slidesToShow: 1,
          slidesToScroll: 1,
          autoplay: true,
          autoplaySpeed: 3000,
          dots: true,
          arrows: false
        }
      },
      {
        breakpoint: 99999, // 600pxより大きいときはスライド無効
        settings: "unslick"
      }
    ]
  });
});
  