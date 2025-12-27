$(document).ready(function () {
  //
  let isExpanded = false; // フラグを追加
  function hideExtraItems() {
    if ($(window).width() <= 744) {
      if (!isExpanded) {
        // フラグが false のときだけ非表示にする
        $(".p-top-medicine__list").each(function (index) {
          if (index >= 5) {
            $(this).hide();
          }
        });
        $(".p-top-medicine__list-more").show();
      }
    } else {
      $(".p-top-medicine__list").show();
      $(".p-top-medicine__list-more").hide();
    }
  }
  // 「もっと見る」ボタンのクリックイベント
  $(".p-top-medicine__list-more").on("click", function () {
    $(".p-top-medicine__list").show(); // 全表示
    $(this).hide(); // ボタン非表示
    isExpanded = true; // フラグを true にして再非表示を防ぐ
  });
  // 初期表示
  $(document).ready(function () {
    hideExtraItems();
  });
  // ウィンドウリサイズ時にも対応
  $(window).on("resize", function () {
    hideExtraItems();
  }); // 初期表示時
  hideExtraItems();
  // ウィンドウリサイズ時にも対応
  $(window).resize(function () {
    hideExtraItems();
  });
  // もっと見るボタンクリック時
  $(".p-top-medicine__list-more").click(function () {
    $(".p-top-medicine__list").each(function (index) {
      if (index >= 5) {
        $(this).slideDown(); // ぬるっと表示
      }
    });
    $(this).fadeOut(); // ボタンは非表示
  });

  // LINE流れ
  $(".p-top-flow__line-lists").slick({
    variableWidth: true,
    infinite: false,
    arrows: true,
    dots: false,
    prevArrow:
      '<button type="button" class="slick-prev custom-arrow"><img src="../wp-content/themes/doctor.goyokiki.com/img/front/flow/arrow-prev.png" alt="前へ"></button>',
    nextArrow:
      '<button type="button" class="slick-next custom-arrow"><img src="../wp-content/themes/doctor.goyokiki.com/img/front/flow/arrow-next.png" alt="次へ"></button>'
  });
});

// Generic drag slider (SP + PC)
document.addEventListener("DOMContentLoaded", function () {
  function initDragCarousel({
    slider,
    trackSelector,
    slidesSelector,
    dotsSelector,
    dotClass = "dot",
    dotActiveClass = "active",
    autoplayDelay = 6000,
    align = "center",
    pauseOnHover = true
  }) {
    if (!slider) return;
    const track = slider.querySelector(trackSelector);
    const dotsWrap = slider.querySelector(dotsSelector);
    if (!track || !dotsWrap) return;

    const slides = Array.from(track.querySelectorAll(slidesSelector));
    if (!slides.length) return;

    let index = 0;
    let isDragging = false;
    let startX = 0;
    let startTranslate = 0;
    let currentTranslate = 0;
    let animTimeout = null;
    const autoplayEnabled = slides.length > 1;

    dotsWrap.innerHTML = "";
    slides.forEach((_, i) => {
      const btn = document.createElement("button");
      btn.type = "button";
      btn.className = dotClass;
      if (i === 0) btn.classList.add(dotActiveClass);
      btn.addEventListener("click", () => snapTo(i));
      dotsWrap.appendChild(btn);
    });
    const dots = Array.from(dotsWrap.children);

    function getTranslateBounds() {
      if (align !== "start") {
        return { min: -Infinity, max: Infinity };
      }
      const sliderWidth = slider.clientWidth;
      const contentWidth = track.scrollWidth;
      const min = Math.min(0, sliderWidth - contentWidth);
      const max = 0;
      return { min, max };
    }

    function translateForIndex(i) {
      const sliderRect = slider.getBoundingClientRect();
      const slide = slides[i];
      const slideRect = slide.getBoundingClientRect();
      const slideLeft = slide.offsetLeft;
      if (align === "start") {
        const desired = -slideLeft;
        const { min, max } = getTranslateBounds();
        return Math.max(min, Math.min(max, desired));
      }
      const desired = sliderRect.width / 2 - (slideLeft + slideRect.width / 2);
      return desired;
    }

    function setTranslate(px, withTransition = true) {
      let target = px;
      if (align === "start") {
        const { min, max } = getTranslateBounds();
        target = Math.max(min, Math.min(max, target));
      }
      if (!withTransition) track.style.transition = "none";
      else track.style.transition = "";
      track.style.transform = `translateX(${target}px)`;
      currentTranslate = target;
      if (!withTransition) {
        requestAnimationFrame(() =>
          requestAnimationFrame(
            () =>
              (track.style.transition =
                "transform .8s cubic-bezier(.22,.9,.36,1)")
          )
        );
      }
    }

    function snapTo(i) {
      index = ((i % slides.length) + slides.length) % slides.length;
      const t = translateForIndex(index);
      setTranslate(t, true);
      updateDots();
    }

    function updateDots() {
      dots.forEach((d, i) => d.classList.toggle(dotActiveClass, i === index));
    }

    function nearestIndexForTranslate(px) {
      let nearest = 0;
      let best = Infinity;
      for (let i = 0; i < slides.length; i++) {
        const target = translateForIndex(i);
        const diff = Math.abs(px - target);
        if (diff < best) {
          best = diff;
          nearest = i;
        }
      }
      return nearest;
    }

    function getComputedTranslateX() {
      const style = window.getComputedStyle(track);
      const tm = style.transform;
      if (tm && tm !== "none") {
        const m = new DOMMatrixReadOnly(tm);
        return m.m41;
      }
      return 0;
    }

    slider.addEventListener("pointerdown", (e) => {
      isDragging = true;
      slider.classList.add("is-dragging");
      startX = e.clientX;
      startTranslate = currentTranslate || getComputedTranslateX();
      setTranslate(startTranslate, false);
      slider.setPointerCapture?.(e.pointerId);
    });

    slider.addEventListener("pointermove", (e) => {
      if (!isDragging) return;
      const dx = e.clientX - startX;
      const next = startTranslate + dx;
      setTranslate(next, false);
    });

    function endDrag(e) {
      if (!isDragging) return;
      isDragging = false;
      slider.classList.remove("is-dragging");
      const final = getComputedTranslateX();
      const thresholdPx = slider.clientWidth * 0.12;
      const moved = e && e.clientX != null ? e.clientX - startX : 0;

      if (moved < -thresholdPx) snapTo(index + 1);
      else if (moved > thresholdPx) snapTo(index - 1);
      else {
        const nearest = nearestIndexForTranslate(final);
        snapTo(nearest);
      }
    }

    slider.addEventListener("pointerup", endDrag);
    slider.addEventListener("pointercancel", endDrag);
    slider.addEventListener("pointerleave", (e) => {
      if (isDragging) endDrag(e);
    });

    let resizeTimer;
    window.addEventListener("resize", () => {
      clearTimeout(resizeTimer);
      resizeTimer = setTimeout(() => snapTo(index), 80);
    });

    requestAnimationFrame(() => snapTo(0));

    function startAutoplay() {
      stopAutoplay();
      if (!autoplayEnabled) return;
      animTimeout = setInterval(() => {
        if (!isDragging) snapTo(index + 1);
      }, autoplayDelay);
    }
    function stopAutoplay() {
      if (animTimeout) {
        clearInterval(animTimeout);
        animTimeout = null;
      }
    }

    if (pauseOnHover) {
      slider.addEventListener("mouseenter", stopAutoplay);
      slider.addEventListener("mouseleave", startAutoplay);
      slider.addEventListener("focusin", stopAutoplay);
      slider.addEventListener("focusout", startAutoplay);
    }

    startAutoplay();
  }

  initDragCarousel({
    slider: document.getElementById("sp-slider"),
    trackSelector: ".sp-track",
    slidesSelector: ".sp-slide",
    dotsSelector: ".dots",
    dotClass: "dot",
    dotActiveClass: "active",
    autoplayDelay: 6000,
    align: "center",
    pauseOnHover: true
  });

  initDragCarousel({
    slider: document.querySelector('[data-slider="pc-top"]'),
    trackSelector: ".p-top-slide__pc-track",
    slidesSelector: ".p-top-slide__pc-slide",
    dotsSelector: ".p-top-slide__dots",
    dotClass: "p-top-slide__dot",
    dotActiveClass: "is-active",
    autoplayDelay: 5000,
    align: "start",
    pauseOnHover: false
  });
});

//Sider2
(function secondSlider(slider) {
  const carousel = document.getElementById("carousel");
  const track = document.getElementById("carouselTrack");
  const items = Array.from(track.children);
  const dotsContainer = document.getElementById("carouselDots");

  let current = 0;
  let isSwiping = false;
  let startX = 0;
  let startPos = 0;
  let currentPos = 0;
  let autoTimer = null;

  // Create dots
  items.forEach((_, i) => {
    const dot = document.createElement("button");
    dot.className = "carousel-dot";
    if (i === 0) dot.classList.add("active");
    dot.addEventListener("click", () => moveTo(i));
    dotsContainer.appendChild(dot);
  });
  const dots = Array.from(dotsContainer.children);

  // Compute translate for item index
  function getTranslateFor(i) {
    const carRect = carousel.getBoundingClientRect();
    const item = items[i];
    const itemRect = item.getBoundingClientRect();
    const left = item.offsetLeft;
    const desired = carRect.width / 2 - (left + itemRect.width / 2);
    return desired;
  }

  // Apply transform
  function applyTranslate(px, withTransition = true) {
    if (!withTransition) track.style.transition = "none";
    else track.style.transition = "";
    track.style.transform = `translateX(${px}px)`;
    currentPos = px;
    if (!withTransition) {
      requestAnimationFrame(() =>
        requestAnimationFrame(
          () =>
            (track.style.transition =
              "transform .8s cubic-bezier(.22,.9,.36,1)")
        )
      );
    }
  }

  // Move to index
  function moveTo(i) {
    current = ((i % items.length) + items.length) % items.length;
    const t = getTranslateFor(current);
    applyTranslate(t, true);
    updateDots();
  }

  function updateDots() {
    dots.forEach((d, i) => d.classList.toggle("active", i === current));
  }

  function getClosestIndex(px) {
    let best = 0;
    let diffMin = Infinity;
    for (let i = 0; i < items.length; i++) {
      const target = getTranslateFor(i);
      const diff = Math.abs(px - target);
      if (diff < diffMin) {
        diffMin = diff;
        best = i;
      }
    }
    return best;
  }

  // Swipe handling
  carousel.addEventListener("pointerdown", (e) => {
    isSwiping = true;
    startX = e.clientX;
    startPos = currentPos || readTranslateX();
    applyTranslate(startPos, false);
    carousel.setPointerCapture(e.pointerId);
  });

  carousel.addEventListener("pointermove", (e) => {
    if (!isSwiping) return;
    const dx = e.clientX - startX;
    const next = startPos + dx;
    applyTranslate(next, false);
  });

  function endSwipe(e) {
    if (!isSwiping) return;
    isSwiping = false;
    const final = readTranslateX();
    const moved = e && e.clientX != null ? e.clientX - startX : 0;
    const threshold = carousel.clientWidth * 0.12;

    if (moved < -threshold) moveTo(current + 1);
    else if (moved > threshold) moveTo(current - 1);
    else {
      const nearest = getClosestIndex(final);
      moveTo(nearest);
    }
  }

  carousel.addEventListener("pointerup", endSwipe);
  carousel.addEventListener("pointercancel", endSwipe);
  carousel.addEventListener("pointerleave", (e) => {
    if (isSwiping) endSwipe(e);
  });

  // Read transform value
  function readTranslateX() {
    const style = window.getComputedStyle(track);
    const tm = style.transform;
    if (tm && tm !== "none") {
      const m = new DOMMatrixReadOnly(tm);
      return m.m41;
    }
    return 0;
  }

  // Resize handling
  let resizeDelay;
  window.addEventListener("resize", () => {
    clearTimeout(resizeDelay);
    resizeDelay = setTimeout(() => moveTo(current), 80);
  });

  // Init
  requestAnimationFrame(() => moveTo(0));

  // Autoplay
  let autoplayEnabled = true;
  let autoplayInterval = 6000;
  function startAuto() {
    stopAuto();
    if (!autoplayEnabled) return;
    autoTimer = setInterval(() => {
      if (!isSwiping) moveTo(current + 1);
    }, autoplayInterval);
  }

  function stopAuto() {
    if (autoTimer) {
      clearInterval(autoTimer);
      autoTimer = null;
    }
  }

  carousel.addEventListener("mouseenter", stopAuto);
  carousel.addEventListener("mouseleave", startAuto);
  carousel.addEventListener("focusin", stopAuto);
  carousel.addEventListener("focusout", startAuto);

  startAuto();

  window._carouselDebug = { moveTo, getCurrent: () => current };

  console.log(slider, "success second Slider");
})("secondSlider");

$(".slider").owlCarousel({
  loop: true,
  autoplay: true,
  autoplayTimeout: 2000, //2000ms = 2s;
  autoplayHoverPause: true,
});
