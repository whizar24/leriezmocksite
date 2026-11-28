(function () {
  "use strict";

  var root = document.querySelector("[data-lookbook]");
  if (!root) return;

  var slides = Array.prototype.slice.call(root.querySelectorAll(".hero-slide"));
  var pills = Array.prototype.slice.call(root.querySelectorAll("[data-look-pill]"));
  if (!slides.length) return;

  var titleEl = root.querySelector(".hero-look-card [data-look-title]");
  var specEl = root.querySelector(".hero-look-card [data-look-spec]");
  var priceEl = root.querySelector(".hero-look-card [data-look-price]");
  var viewEl = root.querySelector(".hero-look-card [data-look-view]");
  var bookEl = root.querySelector(".hero-look-card [data-look-book]");
  var bookUnit = document.querySelector("[data-book-unit]");
  var bookPrice = document.querySelector("[data-book-price]");
  var bookWa = document.querySelector("[data-book-wa]");

  var index = 0;
  var timer = null;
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
    slides[index].classList.remove("is-active");
    if (pills[index]) {
      pills[index].setAttribute("aria-selected", "false");
      pills[index].tabIndex = -1;
    }
    index = ((next % slides.length) + slides.length) % slides.length;
    slides[index].classList.add("is-active");
    if (pills[index]) {
      pills[index].setAttribute("aria-selected", "true");
      pills[index].tabIndex = 0;
    }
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
    if (reduce || slides.length < 2) return;
    setPillProgress(true);
    timer = window.setInterval(function () {
      if (document.hidden) return;
      show(index + 1);
    }, INTERVAL);
  }

  pills.forEach(function (pill, n) {
    pill.addEventListener("click", function () {
      show(n);
      stop();
    });
  });

  root.addEventListener("mouseenter", stop);
  root.addEventListener("mouseleave", start);
  root.addEventListener("focusin", stop);
  root.addEventListener("focusout", function (e) {
    if (!root.contains(e.relatedTarget)) start();
  });

  document.addEventListener("visibilitychange", function () {
    if (document.hidden) stop();
    else start();
  });

  if (bookEl) {
    bookEl.addEventListener("click", function (e) {
      var target = document.getElementById("book");
      if (!target) return;
      e.preventDefault();
      syncCard(index);
      if (reduce) target.scrollIntoView();
      else target.scrollIntoView({ behavior: "smooth", block: "start" });
      if (history.replaceState) history.replaceState(null, "", "#book");
    });
  }

  syncCard(0);
  start();
})();
