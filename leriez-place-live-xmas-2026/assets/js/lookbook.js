(function () {
  "use strict";

  var started = false;

  function initLookbook() {
    if (started) return;

    var root = document.querySelector("[data-lookbook]");
    if (!root) return;

    var slides = Array.prototype.slice.call(root.querySelectorAll(".hero-slide"));
    var pills = Array.prototype.slice.call(root.querySelectorAll("[data-look-pill]"));
    var stage = root.querySelector("[data-look-stage]");
    var photo = root.querySelector(".hero-photo");
    if (!slides.length) return;

    started = true;

    var mobileQuery = window.matchMedia ? window.matchMedia("(max-width: 767px)") : null;

    function isMobile() {
      return !!(mobileQuery && mobileQuery.matches);
    }

    function slideSrc(slide) {
      if (isMobile()) {
        var mobile = slide.getAttribute("data-src-mobile");
        if (mobile) return mobile;
      }
      var img = slide.querySelector("img");
      return img ? (img.getAttribute("src") || img.src) : "";
    }

    function slideAlt(slide) {
      var img = slide.querySelector("img");
      return img ? img.getAttribute("alt") || "" : "";
    }

    slides.forEach(function (slide) {
      var img = slide.querySelector("img");
      var desktop = img ? (img.getAttribute("src") || "") : "";
      var mobile = slide.getAttribute("data-src-mobile") || desktop;
      [desktop, mobile].forEach(function (src) {
        if (!src) return;
        var warm = new Image();
        warm.src = src;
      });
    });

    var card = root.querySelector(".hero-look-card");
    var titleEl = card ? card.querySelector("[data-look-title]") : null;
    var specEl = card ? card.querySelector("[data-look-spec]") : null;
    var priceEl = card ? card.querySelector("[data-look-price]") : null;
    var viewEl = card ? card.querySelector("[data-look-view]") : null;
    var bookEl = card ? card.querySelector("[data-look-book]") : null;
    var bookUnit = document.querySelector("[data-book-unit]");
    var bookPrice = document.querySelector("[data-book-price]");
    var bookWa = document.querySelector("[data-book-wa]");

    var index = 0;
    var timer = null;
    var locked = false;
    var INTERVAL = 6000;
    var reduce = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;

    function lookData(slide) {
      return {
        title: slide.getAttribute("data-look-title") || "",
        spec: slide.getAttribute("data-look-spec") || "",
        price: slide.getAttribute("data-look-price") || "",
        view: slide.getAttribute("data-look-view") || "https://leriezplace.com/product-category/hair/",
        wa: slide.getAttribute("data-look-wa") || ""
      };
    }

    function waHref(name, price) {
      var msg = "Hi Leriez Place! I want to book this Christmas look: " + name + " (" + price + ").";
      return "https://wa.me/2347049889936?text=" + encodeURIComponent(msg);
    }

    function paint(i) {
      var src = slideSrc(slides[i]);
      var alt = slideAlt(slides[i]);
      var pos = isMobile()
        ? (slides[i].getAttribute("data-object-position-mobile") || "center 38%")
        : (slides[i].getAttribute("data-object-position") || "center 45%");
      if (photo && src) {
        photo.style.backgroundImage = 'url("' + src + '")';
        photo.style.setProperty("background-position", pos, "important");
      }
      if (stage && src) {
        stage.src = src;
        stage.alt = alt;
        stage.style.setProperty("object-position", pos, "important");
      }
    }

    function syncCard(i) {
      var data = lookData(slides[i]);
      if (titleEl) titleEl.textContent = data.title;
      if (specEl) specEl.textContent = data.spec;
      if (priceEl) priceEl.textContent = data.price;
      if (viewEl) viewEl.href = data.view;
      if (bookUnit) bookUnit.textContent = data.title;
      if (bookPrice) bookPrice.textContent = data.price;
      if (bookWa) bookWa.href = data.wa || waHref(data.title, data.price);
      if (bookEl) bookEl.setAttribute("data-look-name", data.title);
    }

    function setPillProgress(on) {
      pills.forEach(function (pill, n) {
        pill.classList.toggle("is-running", on && n === index && !reduce);
      });
    }

    function show(next) {
      if (pills[index]) pills[index].setAttribute("aria-pressed", "false");
      index = ((next % slides.length) + slides.length) % slides.length;
      if (pills[index]) pills[index].setAttribute("aria-pressed", "true");
      paint(index);
      syncCard(index);
      setPillProgress(true);
    }

    function stop() {
      if (timer) {
        window.clearInterval(timer);
        timer = null;
      }
      setPillProgress(false);
    }

    function start() {
      stop();
      if (locked || reduce || slides.length < 2) return;
      setPillProgress(true);
      timer = window.setInterval(function () {
        if (document.hidden || locked) return;
        show(index + 1);
      }, INTERVAL);
    }

    function selectLook(raw) {
      var n = parseInt(raw, 10);
      if (isNaN(n)) return;
      locked = true;
      stop();
      show(n);
    }

    pills.forEach(function (pill, n) {
      var idx = pill.getAttribute("data-look-index");
      if (idx == null) pill.setAttribute("data-look-index", String(n));
      pill.addEventListener("click", function (e) {
        e.preventDefault();
        e.stopPropagation();
        selectLook(pill.getAttribute("data-look-index"));
      });
    });

    root.addEventListener("mouseenter", stop);
    root.addEventListener("mouseleave", function () {
      locked = false;
      start();
    });

    document.addEventListener("visibilitychange", function () {
      if (document.hidden) stop();
      else if (!locked) start();
    });

    if (bookEl) {
      bookEl.addEventListener("click", function (e) {
        var target = document.getElementById("booking") || document.getElementById("book");
        if (!target) return;
        e.preventDefault();
        syncCard(index);
        if (reduce) target.scrollIntoView();
        else target.scrollIntoView({ behavior: "smooth", block: "start" });
        if (history.replaceState) history.replaceState(null, "", "#" + target.id);
      });
    }

    if (mobileQuery) {
      var onViewport = function () { paint(index); };
      if (mobileQuery.addEventListener) mobileQuery.addEventListener("change", onViewport);
      else if (mobileQuery.addListener) mobileQuery.addListener(onViewport);
    }

    paint(0);
    syncCard(0);
    start();
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", initLookbook);
  } else {
    initLookbook();
  }
})();
