(function () {
  "use strict";

  var host = document.querySelector("[data-xmas-dust], .hero-main, .hero");
  if (!host) return;
  if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) return;

  var canvas = document.createElement("canvas");
  canvas.className = "xmas-gold-dust";
  canvas.setAttribute("aria-hidden", "true");
  host.appendChild(canvas);
  var ctx = canvas.getContext("2d");
  if (!ctx) return;

  var particles = [];
  var count = 22;
  var running = true;

  function resize() {
    var rect = host.getBoundingClientRect();
    canvas.width = Math.max(1, Math.floor(rect.width));
    canvas.height = Math.max(1, Math.floor(rect.height));
  }

  function spawn() {
    particles = [];
    var i;
    for (i = 0; i < count; i += 1) {
      particles.push({
        x: Math.random() * canvas.width,
        y: Math.random() * canvas.height,
        r: 0.6 + Math.random() * 1.8,
        vy: 0.12 + Math.random() * 0.28,
        vx: -0.08 + Math.random() * 0.16,
        a: 0.18 + Math.random() * 0.28,
        flake: i % 3 === 0
      });
    }
  }

  function drawFlake(p) {
    ctx.save();
    ctx.translate(p.x, p.y);
    ctx.globalAlpha = p.a;
    ctx.strokeStyle = "rgba(201,163,94,0.85)";
    ctx.lineWidth = 0.7;
    var arm;
    for (arm = 0; arm < 6; arm += 1) {
      ctx.rotate(Math.PI / 3);
      ctx.beginPath();
      ctx.moveTo(0, 0);
      ctx.lineTo(0, p.r * 3);
      ctx.stroke();
    }
    ctx.restore();
  }

  function tick() {
    if (!running) return;
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    particles.forEach(function (p) {
      p.y += p.vy;
      p.x += p.vx;
      if (p.y > canvas.height + 6) {
        p.y = -6;
        p.x = Math.random() * canvas.width;
      }
      if (p.flake) {
        drawFlake(p);
      } else {
        ctx.beginPath();
        ctx.fillStyle = "rgba(201,163,94," + p.a + ")";
        ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
        ctx.fill();
      }
    });
    requestAnimationFrame(tick);
  }

  resize();
  spawn();
  window.addEventListener("resize", function () {
    resize();
    spawn();
  });
  document.addEventListener("visibilitychange", function () {
    running = document.visibilityState !== "hidden";
    if (running) requestAnimationFrame(tick);
  });
  requestAnimationFrame(tick);
})();
