/* =====================================================================
   LTJ Construction – Motion & interaction layer
   - Preloader (crane), Lenis smooth scroll, GSAP + ScrollTrigger effects:
     headline word reveal, image mask reveal, parallax, counters,
     scroll-driven process line
   - Custom cursor + magnetic buttons (mouse devices only)
   - Testimonial carousel (Swiper)
   Progressive enhancement: if a library fails to load, or the visitor
   prefers reduced motion, all content is simply shown without animation.
   ===================================================================== */
(function () {
  "use strict";
  const LTJ = window.LTJ;
  const reduce = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  const finePointer = window.matchMedia("(hover: hover) and (pointer: fine)").matches;
  const hasGsap = () => !reduce && window.gsap && window.ScrollTrigger;

  /* ---------- Preloader: full animation once per session, then instant ---------- */
  function preloader() {
    const el = document.getElementById("preloader");
    if (!el) return;
    let seen = false;
    try { seen = sessionStorage.getItem("ltj-loaded") === "1"; sessionStorage.setItem("ltj-loaded", "1"); } catch (e) { /* ignore */ }
    const minTime = seen || reduce ? 0 : 1100;
    const start = performance.now();
    const done = () => {
      setTimeout(() => {
        el.classList.add("is-done");
        document.documentElement.classList.remove("is-loading");
        setTimeout(() => el.remove(), 700);
        heroIntro();
      }, Math.max(0, minTime - (performance.now() - start)));
    };
    if (document.readyState === "complete") done();
    else { window.addEventListener("load", done, { once: true }); setTimeout(done, 3500); } // never block longer than 3.5s
  }

  /* ---------- Smooth scroll ---------- */
  let lenis = null;
  function smoothScroll() {
    if (reduce || !window.Lenis) return;
    lenis = new window.Lenis({ duration: 1.1, smoothWheel: true });
    if (hasGsap()) {
      lenis.on("scroll", window.ScrollTrigger.update);
      window.gsap.ticker.add((time) => lenis.raf(time * 1000));
      window.gsap.ticker.lagSmoothing(0);
    } else {
      const raf = (t) => { lenis.raf(t); requestAnimationFrame(raf); };
      requestAnimationFrame(raf);
    }
    // Pause smooth scroll while the drawer or a modal is open
    new MutationObserver(() => {
      const lock = document.body.classList.contains("nav-open") || document.body.classList.contains("modal-open");
      lock ? lenis.stop() : lenis.start();
    }).observe(document.body, { attributes: true, attributeFilter: ["class"] });
    // In-page anchors use Lenis too
    document.addEventListener("click", (e) => {
      const a = e.target.closest('a[href^="#"]');
      if (!a || a.getAttribute("href").length < 2) return;
      const target = document.querySelector(a.getAttribute("href"));
      if (target) { e.preventDefault(); lenis.scrollTo(target, { offset: -80 }); }
    });
  }

  /* ---------- Headline word reveal ---------- */
  // Wraps each word in <span class="w"><span>word</span></span>, keeping inner markup (e.g. the highlight span)
  function splitWords(el) {
    if (!el || el.dataset.split === el.innerHTML) return;
    const walk = (node) => {
      [...node.childNodes].forEach((n) => {
        if (n.nodeType === 3) {
          const frag = document.createDocumentFragment();
          n.textContent.split(/(\s+)/).forEach((part) => {
            if (!part) return;
            if (/^\s+$/.test(part)) { frag.appendChild(document.createTextNode(part)); return; }
            const w = document.createElement("span"); w.className = "w";
            const i = document.createElement("span"); i.textContent = part;
            w.appendChild(i); frag.appendChild(w);
          });
          n.replaceWith(frag);
        } else if (n.nodeType === 1 && !n.classList.contains("w")) walk(n);
      });
    };
    walk(el);
    el.dataset.split = el.innerHTML;
  }
  let introPlayed = false;
  function heroIntro() {
    const h = document.querySelector("[data-words]");
    if (!h || !hasGsap()) return;
    splitWords(h);
    const g = window.gsap;
    const words = h.querySelectorAll(".w > span");
    if (introPlayed) { g.set(words, { yPercent: 0, opacity: 1 }); return; }
    introPlayed = true;
    const tl = g.timeline({ defaults: { ease: "power4.out" } });
    tl.from(words, { yPercent: 110, opacity: 0, duration: 1, stagger: 0.06 })
      .from(".hero [data-hero-fade]", { y: 24, opacity: 0, duration: 0.8, stagger: 0.12, clearProps: "all" }, "-=0.6")
      .from(".stat-float", { y: 40, opacity: 0, scale: 0.9, duration: 0.8, stagger: 0.15, clearProps: "transform,opacity" }, "-=0.5");
  }

  /* ---------- Scroll effects ---------- */
  function scrollFx(root) {
    if (!hasGsap()) return;
    const g = window.gsap, ST = window.ScrollTrigger;
    // Parallax backgrounds
    root.querySelectorAll("[data-parallax]:not([data-fx])").forEach((el) => {
      el.dataset.fx = "1";
      const k = parseFloat(el.dataset.parallax) || 0.2;
      g.fromTo(el, { yPercent: -k * 50 }, { yPercent: k * 50, ease: "none",
        scrollTrigger: { trigger: el.parentElement, start: "top bottom", end: "bottom top", scrub: true } });
    });
    // Image mask reveal
    root.querySelectorAll(".mask-reveal:not([data-fx])").forEach((el) => {
      el.dataset.fx = "1";
      g.fromTo(el, { clipPath: "inset(0 0 100% 0)" }, { clipPath: "inset(0 0 0% 0)", duration: 1.3, ease: "power4.inOut",
        scrollTrigger: { trigger: el, start: "top 80%" } });
      const img = el.querySelector("img");
      if (img) g.fromTo(img, { scale: 1.25 }, { scale: 1, duration: 1.6, ease: "power3.out", scrollTrigger: { trigger: el, start: "top 80%" } });
    });
    // Counters
    root.querySelectorAll("[data-count]:not([data-fx])").forEach((el) => {
      el.dataset.fx = "1";
      const end = parseInt(el.dataset.count, 10) || 0, o = { v: 0 };
      el.textContent = "0";
      g.to(o, { v: end, duration: 2, ease: "power2.out", scrollTrigger: { trigger: el, start: "top 90%" },
        onUpdate: () => { el.textContent = Math.round(o.v).toLocaleString("en-IN"); } });
    });
    // Scroll-driven process line
    root.querySelectorAll(".timeline:not([data-fx])").forEach((tlEl) => {
      tlEl.dataset.fx = "1";
      const line = tlEl.querySelector(".tl-progress span");
      // CSS uses scaleX(var(--p)) on desktop and scaleY(var(--p)) on phones
      if (line) g.fromTo(tlEl, { "--p": 0 }, { "--p": 1, ease: "none",
        scrollTrigger: { trigger: tlEl, start: "top 75%", end: "bottom 60%", scrub: true } });
      tlEl.querySelectorAll(".tl-step").forEach((s) => ST.create({ trigger: s, start: "top 70%", onEnter: () => s.classList.add("is-active"), onLeaveBack: () => s.classList.remove("is-active") }));
    });
    // Section headings slide up word by word
    root.querySelectorAll(".section-head h2:not([data-fx])").forEach((h) => {
      h.dataset.fx = "1";
      g.from(h, { y: 40, opacity: 0, duration: 1, ease: "power3.out", clearProps: "all", scrollTrigger: { trigger: h, start: "top 88%" } });
    });
    ST.refresh();
  }

  /* ---------- Static fallbacks when GSAP is unavailable ---------- */
  function staticCounts() {
    if (hasGsap()) return;
    document.querySelectorAll(".timeline .tl-step").forEach((s) => s.classList.add("is-active"));
  }

  /* ---------- Testimonial carousel ---------- */
  function carousels() {
    if (!window.Swiper) return;
    document.querySelectorAll(".testi-swiper").forEach((el) => {
      if (el.swiper) el.swiper.destroy(true, true);
      // eslint-disable-next-line no-new
      new window.Swiper(el, {
        slidesPerView: 1, spaceBetween: 24, loop: el.querySelectorAll(".swiper-slide").length > 3,
        autoplay: reduce ? false : { delay: 6000, pauseOnMouseEnter: true },
        a11y: { enabled: true }, keyboard: { enabled: true },
        pagination: { el: el.querySelector(".swiper-pagination"), clickable: true },
        navigation: { prevEl: el.querySelector(".prev"), nextEl: el.querySelector(".next") },
        breakpoints: { 768: { slidesPerView: 2 }, 1100: { slidesPerView: 3 } }
      });
    });
  }

  /* ---------- Custom cursor (desktop) ---------- */
  function cursor() {
    const dot = document.createElement("div"), ring = document.createElement("div");
    dot.className = "cur-dot"; ring.className = "cur-ring";
    [dot, ring].forEach((n) => { n.setAttribute("aria-hidden", "true"); document.body.appendChild(n); });
    document.documentElement.classList.add("has-cursor");
    let tx = -100, ty = -100, x = -100, y = -100;
    document.addEventListener("pointermove", (e) => {
      if (e.pointerType !== "mouse") return;
      tx = e.clientX; ty = e.clientY;
      dot.style.transform = `translate(${tx}px, ${ty}px)`;
      const hot = e.target.closest("a, button, [role=button], input, select, textarea, label, .bento-card, .project-open");
      ring.classList.toggle("is-hot", !!hot);
      ring.classList.toggle("is-text", !!e.target.closest("input[type=text], input[type=email], input[type=tel], textarea"));
    }, { passive: true });
    document.addEventListener("pointerdown", () => ring.classList.add("is-down"));
    document.addEventListener("pointerup", () => ring.classList.remove("is-down"));
    document.addEventListener("mouseleave", () => { tx = ty = -100; });
    (function loop() { x += (tx - x) * 0.18; y += (ty - y) * 0.18; ring.style.transform = `translate(${x}px, ${y}px)`; requestAnimationFrame(loop); })();
  }

  /* ---------- Magnetic buttons + card spotlight (desktop) ---------- */
  function magnetic() {
    document.addEventListener("pointermove", (e) => {
      const b = e.target.closest("[data-magnetic]");
      document.querySelectorAll("[data-magnetic].is-mag").forEach((m) => { if (m !== b) { m.style.transform = ""; m.classList.remove("is-mag"); } });
      if (b) {
        const r = b.getBoundingClientRect();
        b.classList.add("is-mag");
        b.style.transform = `translate(${(e.clientX - r.left - r.width / 2) * 0.2}px, ${(e.clientY - r.top - r.height / 2) * 0.3}px)`;
      }
      const c = e.target.closest(".card, .bento-card, .why-card");
      if (c) { const r = c.getBoundingClientRect(); c.style.setProperty("--mx", e.clientX - r.left + "px"); c.style.setProperty("--my", e.clientY - r.top + "px"); }
    }, { passive: true });
  }

  /* ---------- Init ---------- */
  if (hasGsap()) window.gsap.registerPlugin(window.ScrollTrigger);
  document.addEventListener("DOMContentLoaded", () => {
    preloader();
    smoothScroll();
    if (finePointer && !reduce) { cursor(); magnetic(); }
    staticCounts();
  });
  // Content is (re)rendered by components.js → bind effects to the new nodes
  document.addEventListener("ltj:rendered", () => { scrollFx(document); carousels(); staticCounts(); });
  document.addEventListener("ltj:lang", () => {
    const h = document.querySelector("[data-words]");
    if (h && hasGsap()) { h.dataset.split = ""; splitWords(h); }
  });
  window.addEventListener("load", () => { if (hasGsap()) window.ScrollTrigger.refresh(); });
})();
