/* =====================================================================
   LTJ Construction – Motion & interaction layer
   - GSAP + ScrollTrigger effects (subtle):
     headline word reveal, image mask reveal, parallax, counters,
     scroll-driven process line
   Progressive enhancement: if a library fails to load, or the visitor
   prefers reduced motion, all content is simply shown without animation.
   ===================================================================== */
(function () {
  "use strict";
  const LTJ = window.LTJ;
  const reduce = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  const hasGsap = () => !reduce && window.gsap && window.ScrollTrigger;

  /* ---------- Preloader: full animation once per session, then instant ---------- */
  function preloader() {
    const el = document.getElementById("preloader");
    if (!el) { heroIntro(); return; }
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

    // GSAP Explore: ScrollTrigger.batch staggered card reveals
    const batchCards = root.querySelectorAll(".bento-card:not([data-fx]), .project-card:not([data-fx]), .why-card:not([data-fx]), .value-card:not([data-fx]), .about-card:not([data-fx]), .service-detail:not([data-fx])");
    if (batchCards.length) {
      batchCards.forEach((c) => { c.dataset.fx = "1"; });
      g.set(batchCards, { opacity: 0, y: 32, scale: 0.97 });
      ST.batch(batchCards, {
        start: "top 90%",
        once: true,
        onEnter: (els) => g.to(els, {
          opacity: 1, y: 0, scale: 1, duration: 0.75, stagger: 0.08, ease: "power3.out", clearProps: "transform,opacity"
        })
      });
    }

    // Floating architectural sub-image scrubbed depth
    root.querySelectorAll(".about-img-sub:not([data-fx])").forEach((el) => {
      el.dataset.fx = "1";
      g.fromTo(el, { y: 22 }, {
        y: -22, ease: "none",
        scrollTrigger: { trigger: el.closest(".about-media") || el, start: "top bottom", end: "bottom top", scrub: true }
      });
    });

    // Animated Blueprint SVG stroke drawing
    root.querySelectorAll("[data-draw-svg]:not([data-fx])").forEach((svg) => {
      svg.dataset.fx = "1";
      const paths = svg.querySelectorAll("path, rect, line, polyline, circle");
      paths.forEach((p) => {
        if (typeof p.getTotalLength !== "function") return;
        const len = p.getTotalLength();
        g.set(p, { strokeDasharray: len, strokeDashoffset: len });
        g.to(p, {
          strokeDashoffset: 0, duration: 1.6, ease: "power2.inOut",
          scrollTrigger: { trigger: svg, start: "top 85%", once: true }
        });
      });
    });

    ST.refresh();
  }

  /* ---------- GSAP Explore: Magnetic Interactive Buttons ---------- */
  function initMagnetic() {
    if (!hasGsap() || !window.matchMedia("(hover: hover)").matches) return;
    const g = window.gsap;
    document.querySelectorAll("[data-magnetic]:not([data-mag-bound]), .btn-gold:not([data-mag-bound])").forEach((btn) => {
      btn.dataset.magBound = "1";
      btn.addEventListener("mousemove", (e) => {
        const r = btn.getBoundingClientRect();
        const dx = (e.clientX - r.left - r.width / 2) * 0.22;
        const dy = (e.clientY - r.top - r.height / 2) * 0.22;
        g.to(btn, { x: dx, y: dy, duration: 0.35, ease: "power2.out" });
      });
      btn.addEventListener("mouseleave", () => {
        g.to(btn, { x: 0, y: 0, duration: 0.6, ease: "elastic.out(1, 0.4)", clearProps: "x,y" });
      });
    });
  }

  /* ---------- GSAP Explore: 3D Perspective Card Tilt ---------- */
  function initCardTilt() {
    if (!hasGsap() || !window.matchMedia("(hover: hover)").matches) return;
    const g = window.gsap;
    document.querySelectorAll(".bento-card:not([data-tilt-bound]), .why-card:not([data-tilt-bound]), .project-card:not([data-tilt-bound])").forEach((card) => {
      card.dataset.tiltBound = "1";
      card.addEventListener("mousemove", (e) => {
        const r = card.getBoundingClientRect();
        const rx = ((e.clientY - r.top) / r.height - 0.5) * -7;
        const ry = ((e.clientX - r.left) / r.width - 0.5) * 7;
        g.to(card, { rotateX: rx, rotateY: ry, transformPerspective: 900, duration: 0.4, ease: "power2.out" });
      });
      card.addEventListener("mouseleave", () => {
        g.to(card, { rotateX: 0, rotateY: 0, duration: 0.6, ease: "power3.out", clearProps: "transform" });
      });
    });
  }

  /* ---------- Static fallbacks when GSAP is unavailable ---------- */
  function staticCounts() {
    if (hasGsap()) return;
    document.querySelectorAll(".timeline .tl-step").forEach((s) => s.classList.add("is-active"));
  }

  /* ---------- Init ---------- */
  if (hasGsap()) window.gsap.registerPlugin(window.ScrollTrigger);
  document.addEventListener("DOMContentLoaded", () => {
    preloader();
    staticCounts();
    initMagnetic();
    initCardTilt();
  });
  // Content is (re)rendered by components.js → bind effects to the new nodes
  document.addEventListener("ltj:rendered", () => {
    scrollFx(document);
    staticCounts();
    initMagnetic();
    initCardTilt();
  });
  document.addEventListener("ltj:lang", () => {
    const h = document.querySelector("[data-words]");
    if (h && hasGsap()) { h.dataset.split = ""; splitWords(h); }
  });
  window.addEventListener("load", () => { if (hasGsap()) window.ScrollTrigger.refresh(); });
})();
