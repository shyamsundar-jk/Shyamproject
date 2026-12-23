/* =====================================================================
   LTJ Construction – Core site script
   - Shared header / footer / floating buttons
   - Language switching (English / Tamil) with localStorage
   - Loads admin-managed data from the PHP backend (if available)
   - Scroll reveal, mobile navigation, image fallbacks
   ===================================================================== */
(function () {
  "use strict";

  const CFG = window.LTJ_CONFIG;
  const LANG_KEY = "ltj-lang";
  const LTJ = (window.LTJ = window.LTJ || {});

  /* ---------- Helpers ---------- */
  LTJ.esc = (s) => String(s == null ? "" : s).replace(/[&<>"']/g, (c) =>
    ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c]));
  LTJ.$ = (sel, root) => (root || document).querySelector(sel);
  LTJ.$$ = (sel, root) => Array.from((root || document).querySelectorAll(sel));

  /* ---------- Language ---------- */
  function storedLang() {
    try { return localStorage.getItem(LANG_KEY); } catch (e) { return null; }
  }
  LTJ.lang = storedLang() === "ta" ? "ta" : "en";
  LTJ.t = (key) => (window.LTJ_I18N[LTJ.lang] || {})[key] || window.LTJ_I18N.en[key] || key;
  /** Pick the current-language value from a {en, ta} object (or return plain strings). */
  LTJ.tx = (obj) => (obj && typeof obj === "object" ? obj[LTJ.lang] || obj.en || "" : obj || "");

  LTJ.applyTranslations = function (root) {
    const r = root || document;
    LTJ.$$("[data-i18n]", r).forEach((el) => { el.textContent = LTJ.t(el.dataset.i18n); });
    LTJ.$$("[data-i18n-html]", r).forEach((el) => { el.innerHTML = LTJ.t(el.dataset.i18nHtml); });
    LTJ.$$("[data-i18n-ph]", r).forEach((el) => { el.placeholder = LTJ.t(el.dataset.i18nPh); });
    LTJ.$$("[data-i18n-aria]", r).forEach((el) => { el.setAttribute("aria-label", LTJ.t(el.dataset.i18nAria)); });
  };

  LTJ.setLang = function (lang) {
    LTJ.lang = lang === "ta" ? "ta" : "en";
    try { localStorage.setItem(LANG_KEY, LTJ.lang); } catch (e) { /* private mode */ }
    document.documentElement.lang = LTJ.lang;
    LTJ.applyTranslations();
    LTJ.$$(".lang-switch button").forEach((b) => b.setAttribute("aria-pressed", String(b.dataset.lang === LTJ.lang)));
    document.dispatchEvent(new CustomEvent("ltj:lang"));
  };

  /* ---------- Contact links ---------- */
  LTJ.telHref = () => "tel:" + CFG.company.phone.replace(/[^\d+]/g, "");

  function bindCompany(root) {
    const c = CFG.company;
    LTJ.$$("[data-company]", root).forEach((el) => {
      const k = el.dataset.company;
      if (k === "phone") { el.textContent = c.phone; if (el.tagName === "A") el.href = LTJ.telHref(); }
      else if (k === "email") { el.textContent = c.email; if (el.tagName === "A") el.href = "mailto:" + c.email; }
      else if (k === "hours") { el.textContent = c.hours; }
      else if (k === "address") {
        if (c.address) { el.removeAttribute("data-i18n"); el.textContent = c.address; }
      }
    });
    LTJ.$$("[data-tel]", root).forEach((el) => { el.href = LTJ.telHref(); });
    LTJ.$$("[data-social]", root).forEach((el) => {
      const url = c[el.dataset.social];
      if (url && /^https?:\/\//.test(url)) { el.href = url; el.hidden = false; } else { el.hidden = true; }
    });
    LTJ.$$("iframe[data-map]", root).forEach((f) => {
      f.src = "https://maps.google.com/maps?q=" + encodeURIComponent(c.mapEmbedQuery) + "&z=13&output=embed";
    });
  }
  LTJ.bindCompany = bindCompany;

  /* ---------- Shared layout ---------- */
  const NAV = [
    ["./", "nav.home", "home"], ["about-us", "nav.about", "about"],
    ["services", "nav.services", "services"], ["projects", "nav.projects", "projects"],
    ["contact", "nav.contact", "contact"]
  ];

  const LOGO = `<a class="logo" href="./" aria-label="LTJ Construction – Home">
      <span class="logo-mark" aria-hidden="true"><svg viewBox="0 0 48 48"><path d="M24 4 44 18v26H4V18Z" fill="none" stroke="currentColor" stroke-width="3"/><path d="M15 44V26h18v18" fill="none" stroke="currentColor" stroke-width="3"/><path d="M24 26v18" stroke="currentColor" stroke-width="3"/></svg></span>
      <span class="logo-text"><strong>LTJ</strong><small>Construction</small></span></a>`;

  /** Services list for the mega menu (re-rendered when data or language changes) */
  function megaItems() {
    return (window.LTJ_SERVICES || []).slice(0, 8).map((s) => `
      <li><a href="services#${LTJ.esc(s.id)}" data-svc-title="${LTJ.esc(s.id)}" class="mega-link">
        <span class="mega-ico"><i class="fa-solid ${LTJ.esc(s.icon)}" aria-hidden="true"></i></span>
        <span class="mega-txt">${LTJ.esc(LTJ.tx(s.title))}</span></a></li>`).join("");
  }
  LTJ.renderMega = function () { const ul = LTJ.$(".mega-list"); if (ul) ul.innerHTML = megaItems(); };

  function renderHeader() {
    const host = LTJ.$("#site-header");
    if (!host) return;
    const page = document.body.dataset.page;
    const links = NAV.map(([href, key, id]) => {
      const cur = id === page ? ' aria-current="page"' : "";
      if (id !== "services") return `<li><a href="${href}" data-i18n="${key}"${cur}></a></li>`;
      return `<li class="has-mega">
          <div class="mega-head"><a href="${href}" data-i18n="${key}"${cur}></a>
            <button type="button" class="mega-toggle" aria-expanded="false" aria-controls="mega-panel" data-i18n-aria="nav.servicesMenu"><i class="fa-solid fa-chevron-down" aria-hidden="true"></i></button></div>
          <div class="mega" id="mega-panel">
            <div class="mega-inner">
              <ul class="mega-list"></ul>
              <aside class="mega-cta">
                <p class="mega-kicker" data-i18n="mega.kicker"></p>
                <p class="mega-title" data-i18n="mega.title"></p>
                <a class="btn btn-gold btn-sm" href="contact#enquiry"><i class="fa-solid fa-file-signature" aria-hidden="true"></i> <span data-i18n="btn.quote"></span></a>
                <a class="link-arrow" href="services"><span data-i18n="btn.allServices"></span> <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
              </aside>
            </div>
          </div></li>`;
    }).join("");
    host.innerHTML = `
      <a class="skip-link" href="#main" data-i18n="skip"></a>
      <div class="header-inner container">
        ${LOGO}
        <nav class="main-nav" id="main-nav" aria-label="Main">
          <div class="drawer-head">${LOGO}
            <button type="button" class="drawer-close" data-i18n-aria="nav.close"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button></div>
          <ul class="nav-list">${links}</ul>
          <div class="nav-mobile-bottom">
            <a class="btn btn-gold" href="contact#enquiry"><i class="fa-solid fa-file-signature" aria-hidden="true"></i> <span data-i18n="btn.quote"></span></a>
            <a class="btn btn-outline" data-tel href="#"><i class="fa-solid fa-phone" aria-hidden="true"></i> <span data-company="phone"></span></a>
            <button type="button" class="btn btn-outline theme-toggle drawer-theme"><i class="fa-solid fa-moon" aria-hidden="true"></i><i class="fa-solid fa-sun" aria-hidden="true"></i> <span data-i18n="nav.theme"></span></button>
            <a class="nav-admin-link" href="admin/"><i class="fa-solid fa-user-lock" aria-hidden="true"></i> <span data-i18n="nav.admin"></span></a>
          </div>
        </nav>
        <div class="header-actions">
          <div class="lang-switch" role="group" aria-label="Language">
            <button type="button" data-lang="en" aria-pressed="false">EN</button>
            <button type="button" data-lang="ta" aria-pressed="false" lang="ta">தமிழ்</button>
          </div>
          <button type="button" class="icon-btn theme-toggle" data-i18n-aria="nav.theme"><i class="fa-solid fa-moon" aria-hidden="true"></i><i class="fa-solid fa-sun" aria-hidden="true"></i></button>
          <a class="icon-btn admin-link" href="admin/" data-i18n-aria="nav.admin" title="Admin"><i class="fa-solid fa-user-shield" aria-hidden="true"></i></a>
          <a class="btn btn-gold btn-sm header-quote" href="contact#enquiry" data-magnetic><span data-i18n="btn.quote"></span> <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
          <button class="nav-toggle" type="button" aria-controls="main-nav" aria-expanded="false" data-i18n-aria="nav.menu">
            <span></span><span></span><span></span>
          </button>
        </div>
      </div>
      <div class="drawer-scrim" data-close-drawer></div>`;
    LTJ.renderMega();

    const toggle = LTJ.$(".nav-toggle", host);
    const nav = LTJ.$(".main-nav", host);
    const setOpen = (open) => {
      document.body.classList.toggle("nav-open", open);
      toggle.setAttribute("aria-expanded", String(open));
      toggle.setAttribute("aria-label", LTJ.t(open ? "nav.close" : "nav.menu"));
      if (open) { nav.scrollTop = 0; setTimeout(() => { const f = LTJ.$(".drawer-close", nav); if (f) f.focus(); }, 50); }
    };
    toggle.addEventListener("click", () => setOpen(!document.body.classList.contains("nav-open")));
    LTJ.$(".drawer-close", host).addEventListener("click", () => { setOpen(false); toggle.focus(); });
    LTJ.$("[data-close-drawer]", host).addEventListener("click", () => setOpen(false));
    const mt = LTJ.$(".mega-toggle", host);
    document.addEventListener("keydown", (e) => {
      if (e.key !== "Escape") return;
      if (document.body.classList.contains("nav-open")) { setOpen(false); toggle.focus(); }
      if (mt.getAttribute("aria-expanded") === "true") { mt.setAttribute("aria-expanded", "false"); mt.focus(); }
    });
    host.addEventListener("click", (e) => { if (e.target.closest(".main-nav a")) setOpen(false); });
    // Mega menu: hover/focus opens it on desktop (CSS); the chevron toggles it for keyboard + the mobile drawer
    mt.addEventListener("click", () => mt.setAttribute("aria-expanded", String(mt.getAttribute("aria-expanded") !== "true")));
    document.addEventListener("click", (e) => { if (!e.target.closest(".has-mega") && window.innerWidth >= 1100) mt.setAttribute("aria-expanded", "false"); });
    LTJ.$$(".lang-switch button", host).forEach((b) => b.addEventListener("click", () => LTJ.setLang(b.dataset.lang)));
    LTJ.$$(".theme-toggle", host).forEach((tb) => tb.addEventListener("click", (e) => {
      const next = LTJ.currentTheme() === "dark" ? "light" : "dark";
      tb.classList.remove("is-switching"); void tb.offsetWidth; tb.classList.add("is-switching");
      LTJ.applyTheme(next, true, e);
    }));
    syncThemeButtons();

    const bar = document.createElement("div"); bar.className = "scroll-progress"; bar.setAttribute("aria-hidden", "true"); document.body.appendChild(bar);
    const onScroll = () => {
      host.classList.toggle("scrolled", window.scrollY > 20);
      const max = document.documentElement.scrollHeight - innerHeight;
      bar.style.transform = "scaleX(" + (max > 0 ? Math.min(1, window.scrollY / max) : 0) + ")";
    };
    window.addEventListener("scroll", onScroll, { passive: true });
    onScroll();
  }
  /* ---------- Light / dark theme ---------- */
  const darkMQ = window.matchMedia("(prefers-color-scheme: dark)");
  const storedTheme = () => { try { const v = localStorage.getItem("ltj-theme"); return v === "dark" || v === "light" ? v : null; } catch (e) { return null; } };
  LTJ.currentTheme = () => document.documentElement.dataset.theme || (darkMQ.matches ? "dark" : "light");
  function syncThemeButtons() {
    const dark = LTJ.currentTheme() === "dark";
    LTJ.$$(".theme-toggle").forEach((b) => {
      b.setAttribute("aria-pressed", String(dark));
      b.setAttribute("aria-label", LTJ.t("nav.theme"));
      b.title = LTJ.t("nav.theme");
    });
    const meta = LTJ.$('meta[name="theme-color"]');
    if (meta) meta.setAttribute("content", dark ? "#0B0F17" : "#FFFFFF");
  }
  /** Set the theme. `save` = remember the visitor's choice; `ev` = click event (circular reveal origin). */
  LTJ.applyTheme = function (theme, save, ev) {
    const root = document.documentElement;
    const set = () => {
      root.dataset.theme = theme;
      if (save) { try { localStorage.setItem("ltj-theme", theme); } catch (e) { /* private mode */ } }
      syncThemeButtons();
      document.dispatchEvent(new CustomEvent("ltj:theme", { detail: theme }));
    };
    const reduce = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    if (ev && !reduce && document.startViewTransition) {
      root.style.setProperty("--tx", (ev.clientX || innerWidth - 40) + "px");
      root.style.setProperty("--ty", (ev.clientY || 30) + "px");
      document.startViewTransition(set);
    } else if (!reduce) {
      root.classList.add("theme-fade"); set();
      setTimeout(() => root.classList.remove("theme-fade"), 400);
    } else set();
  };
  // Follow the operating system until the visitor picks a theme themselves
  const onOsChange = () => { if (!storedTheme()) LTJ.applyTheme(darkMQ.matches ? "dark" : "light", false); };
  darkMQ.addEventListener ? darkMQ.addEventListener("change", onOsChange) : darkMQ.addListener(onOsChange);
  document.addEventListener("ltj:lang", syncThemeButtons);

  function renderFooter() {
    const host = LTJ.$("#site-footer");
    if (!host) return;
    const nav = NAV.map(([href, key]) => `<li><a href="${href}" data-i18n="${key}"></a></li>`).join("");
    host.innerHTML = `
      <section class="cta-banner" aria-labelledby="cta-title">
        <div class="cta-bg" data-parallax="0.2" aria-hidden="true"></div>
        <div class="container cta-inner">
          <div>
            <p class="eyebrow" data-i18n="cta.kicker"></p>
            <h2 id="cta-title" data-i18n="cta.title"></h2>
            <p data-i18n="cta.text"></p>
          </div>
          <div class="btn-row">
            <a class="btn btn-gold btn-lg" href="contact#enquiry" data-magnetic><span data-i18n="btn.quote"></span> <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
            <a class="btn btn-glass btn-lg" data-tel href="#"><i class="fa-solid fa-phone" aria-hidden="true"></i> <span data-i18n="btn.callNow"></span></a>
          </div>
        </div>
      </section>
      <div class="footer-main container">
        <div class="footer-col footer-brand">
          ${LOGO}
          <p data-i18n="footer.about"></p>
          <div class="socials">
            <a data-social="facebook" target="_blank" rel="noopener" aria-label="Facebook" hidden><i class="fa-brands fa-facebook-f" aria-hidden="true"></i></a>
            <a data-social="instagram" target="_blank" rel="noopener" aria-label="Instagram" hidden><i class="fa-brands fa-instagram" aria-hidden="true"></i></a>
          </div>
        </div>
        <div class="footer-col"><h3 data-i18n="footer.quick"></h3><ul>${nav}</ul></div>
        <div class="footer-col"><h3 data-i18n="footer.services"></h3><ul class="footer-services"></ul></div>
        <div class="footer-col footer-news">
          <h3 data-i18n="footer.newsTitle"></h3>
          <p data-i18n="footer.newsText"></p>
          <form class="news-form" novalidate>
            <label class="sr-only" for="news-email" data-i18n="form.email"></label>
            <input id="news-email" type="email" name="email" autocomplete="email" required data-i18n-ph="footer.newsPh">
            <input type="text" name="website" tabindex="-1" autocomplete="off" class="hp" aria-hidden="true">
            <button type="submit" class="btn btn-gold" data-i18n-aria="footer.newsBtn"><i class="fa-solid fa-paper-plane" aria-hidden="true"></i></button>
          </form>
          <p class="news-msg" role="status" aria-live="polite"></p>
          <ul class="footer-contact">
            <li><i class="fa-solid fa-location-dot" aria-hidden="true"></i><span data-company="address" data-i18n="contact.addressPending"></span></li>
            <li><i class="fa-solid fa-phone" aria-hidden="true"></i><a data-company="phone"></a></li>
            <li><i class="fa-solid fa-envelope" aria-hidden="true"></i><a data-company="email"></a></li>
            <li><i class="fa-solid fa-clock" aria-hidden="true"></i><span data-company="hours"></span></li>
          </ul>
        </div>
      </div>
      <div class="footer-bottom">
        <div class="container footer-bottom-inner">
          <p>© ${new Date().getFullYear()} LTJ Construction, Trichy, Tamil Nadu. <span data-i18n="footer.rights"></span></p>
          <p class="muted" data-i18n="footer.disclaimer"></p>
          <a class="admin-btn" href="admin/"><i class="fa-solid fa-lock" aria-hidden="true"></i> <span data-i18n="nav.admin"></span></a>
        </div>
      </div>`;
    renderFooterServices();

    // Newsletter sign-up → backend/api/newsletter.php (Admin > Newsletter Subscribers)
    const form = LTJ.$(".news-form", host), msg = LTJ.$(".news-msg", host);
    form.addEventListener("submit", (e) => {
      e.preventDefault();
      const email = form.elements.email.value.trim();
      const say = (key, ok) => { msg.textContent = LTJ.t(key); msg.dataset.i18n = key; msg.classList.toggle("ok", !!ok); };
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(email)) { form.elements.email.setAttribute("aria-invalid", "true"); form.elements.email.focus(); say("val.email"); return; }
      form.elements.email.removeAttribute("aria-invalid");
      const btn = form.querySelector("button"); btn.disabled = true;
      fetch(CFG.api.newsletter, { method: "POST", headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ email, lang: LTJ.lang, website: form.elements.website.value }) })
        .then((r) => r.json()).then((d) => { if (d.ok) { form.reset(); say("footer.newsOk", true); } else say(d.error === "rate_limited" ? "footer.newsLimit" : "footer.newsErr"); })
        .catch(() => say("footer.newsErr"))
        .finally(() => { btn.disabled = false; });
    });
  }

  function renderFloating() {
    const el = document.createElement("div");
    el.className = "float-actions";
    el.innerHTML = `
      <button type="button" class="float-btn float-top" id="scroll-top-btn" aria-label="Scroll to top" title="Scroll to top"><i class="fa-solid fa-arrow-up" aria-hidden="true"></i></button>
      <a class="float-btn float-call" data-tel data-i18n-aria="float.call"><i class="fa-solid fa-phone" aria-hidden="true"></i></a>`;
    document.body.appendChild(el);
    const topBtn = el.querySelector(".float-top");
    if (topBtn) {
      topBtn.addEventListener("click", () => window.scrollTo({ top: 0, behavior: "smooth" }));
      window.addEventListener("scroll", () => {
        topBtn.classList.toggle("is-visible", window.scrollY > 350);
      }, { passive: true });
    }
  }

  /* ---------- Scroll reveal ---------- */
  // Elements that animate in on scroll automatically (no need to add classes in HTML)
  const AUTO_REVEAL = ".section-head, .feature, .step, .faq-item, .faq details, .stat-card, .calc-teaser-card, .testimonial, .calc-wrap > *, .contact-wrap > *, .service-detail, .page-hero .container > *, .split > *, .map-wrap";
  LTJ.observeReveal = function (root) {
    LTJ.$$(AUTO_REVEAL, root).forEach((el) => el.classList.add("reveal"));
    const items = LTJ.$$(".reveal:not(.is-visible)", root);
    // Stagger siblings so grids "cascade" in one after another
    items.forEach((el) => {
      const sibs = el.parentElement ? [...el.parentElement.children].filter((c) => c.classList.contains("reveal")) : [];
      const i = sibs.indexOf(el);
      if (i > 0) el.style.transitionDelay = Math.min(i, 6) * 90 + "ms";
    });
    if (!("IntersectionObserver" in window) || window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
      items.forEach((i) => i.classList.add("is-visible"));
      return;
    }
    const io = new IntersectionObserver((entries) => {
      entries.forEach((e) => { if (e.isIntersecting) { e.target.classList.add("is-visible"); io.unobserve(e.target); } });
    }, { threshold: 0.12, rootMargin: "0px 0px -40px 0px" });
    items.forEach((i) => io.observe(i));
  };

  /* Broken / missing image -> show branded fallback instead of a broken icon */
  document.addEventListener("error", (e) => {
    const t = e.target;
    if (t && t.tagName === "IMG" && t.closest(".media")) t.closest(".media").classList.add("img-failed");
  }, true);

  /* ---------- Remote (admin-managed) data ---------- */
  LTJ.dataReady = fetch(CFG.api.publicData, { headers: { Accept: "application/json" } })
    .then((r) => (r.ok ? r.json() : Promise.reject(r.status)))
    .then((d) => {
      if (d.company) Object.keys(d.company).forEach((k) => { if (d.company[k] !== "" && d.company[k] != null) CFG.company[k] = d.company[k]; });
      if (d.rates) CFG.rates = Object.assign(CFG.rates, d.rates);
      if (Array.isArray(d.projects) && d.projects.length) window.LTJ_PROJECTS = d.projects;
      // CMS collections replace the built-in content from js/data.js
      const MAP = { services: "LTJ_SERVICES", process: "LTJ_PROCESS", stats: "LTJ_STATS",
        certifications: "LTJ_CERTS", beforeafter: "LTJ_BEFOREAFTER" };
      Object.keys(MAP).forEach((k) => { if (d.content && Array.isArray(d.content[k]) && d.content[k].length) window[MAP[k]] = d.content[k]; });
      // Admin text overrides (Admin > Text)
      if (d.i18n) ["en", "ta"].forEach((l) => Object.assign(window.LTJ_I18N[l], d.i18n[l] || {}));
      LTJ.pageImages = d.images || {};
      LTJ.pageSeo = d.seo || {};
      LTJ.backendOnline = true;
    })
    .catch(() => { LTJ.backendOnline = false; /* static defaults from config.js / data.js */ })
    .then(() => {
      const ready = () => {
        applyPageSettings();
        renderFooterServices();
        LTJ.renderMega();
        LTJ.applyTranslations();
        bindCompany(document);
        document.dispatchEvent(new CustomEvent("ltj:data"));
      };
      document.readyState === "loading" ? document.addEventListener("DOMContentLoaded", ready) : ready();
    });

  /** Home hero background video: phone/desktop file, skipped for reduced motion or data saver */
  function initHeroVideo() {
    const v = LTJ.$(".hero-video");
    if (!v) return;
    const reduce = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    const saveData = navigator.connection && navigator.connection.saveData;
    if (reduce || saveData) return;
    v.src = window.matchMedia("(max-width: 760px)").matches ? v.dataset.srcMobile : v.dataset.srcDesktop;
    v.addEventListener("canplay", () => v.classList.add("is-ready"), { once: true });
    const pr = v.play();
    if (pr && pr.catch) pr.catch(() => {});
  }

  /** Page banner image + SEO title/description set in Admin. */
  function applyPageSettings() {
    const page = { home: "home", about: "about", services: "services", projects: "projects", contact: "contact" }[document.body.dataset.page];
    if (!page) return;
    const img = (LTJ.pageImages || {})[page];
    if (img && /^(https:\/\/|uploads\/)/.test(img)) {
      const heroImg = LTJ.$(".hero-bg img");
      if (heroImg) heroImg.src = img;
      const heroVid = LTJ.$(".hero-video");
      if (heroVid) heroVid.poster = img;
      const pageHero = LTJ.$(".page-hero");
      // Absolute URL: a relative url() inside a CSS variable would resolve against css/
      const abs = new URL(img, document.baseURI).href.replace(/["\\()]/g, "");
      if (pageHero) pageHero.style.setProperty("--hero-img", `url("${abs}")`);
    }
    const seo = (LTJ.pageSeo || {})[page];
    if (seo && seo.title) document.title = seo.title;
    if (seo && seo.description) {
      const m = LTJ.$('meta[name="description"]');
      if (m) m.setAttribute("content", seo.description);
    }
  }

  function renderFooterServices() {
    const ul = LTJ.$(".footer-services");
    if (!ul) return;
    ul.innerHTML = (window.LTJ_SERVICES || []).slice(0, 6)
      .map((s) => `<li><a href="services#${LTJ.esc(s.id)}" data-svc-title="${LTJ.esc(s.id)}">${LTJ.esc(LTJ.tx(s.title))}</a></li>`).join("");
  }

  /* ---------- 3D Perspective Coverflow & Video Lightbox ---------- */
  function initCoverflow3D() {
    const stage = LTJ.$("#cfStage");
    const cards = LTJ.$$("#cfStage .cf-card");
    const prevBtn = LTJ.$("#cfPrev");
    const nextBtn = LTJ.$("#cfNext");
    const dots = LTJ.$$("#cfDots button");
    const modal = LTJ.$("#videoModal3d");
    const player = LTJ.$("#vm3dPlayer");
    const closeBtn = LTJ.$("#vm3dClose");

    if (stage && cards.length) {
      let current = 2; // Default center: Exterior 3D Elevation
      const total = cards.length;
      let timer = null;

      function updatePositions() {
        cards.forEach((card, i) => {
          let diff = (i - current + total) % total;
          if (diff > total / 2) diff -= total;
          card.dataset.pos = String(diff);
          card.classList.toggle("is-active", diff === 0);
        });
        dots.forEach((d, i) => d.classList.toggle("is-active", i === current));
      }

      function goTo(idx) {
        current = (idx + total) % total;
        updatePositions();
      }

      function startAuto() {
        stopAuto();
        if (!window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
          timer = setInterval(() => goTo(current + 1), 4500);
        }
      }
      function stopAuto() {
        if (timer) { clearInterval(timer); timer = null; }
      }

      if (prevBtn) prevBtn.addEventListener("click", () => { goTo(current - 1); startAuto(); });
      if (nextBtn) nextBtn.addEventListener("click", () => { goTo(current + 1); startAuto(); });

      dots.forEach((d, i) => {
        d.addEventListener("click", () => { goTo(i); startAuto(); });
      });

      cards.forEach((card, i) => {
        card.addEventListener("click", (e) => {
          if (e.target.closest("[data-open-3d-video]")) return;
          if (i !== current) {
            goTo(i);
            startAuto();
          }
        });
      });

      // Touch swipe support on mobile
      let touchX = 0;
      stage.addEventListener("touchstart", (e) => { touchX = e.changedTouches[0].clientX; stopAuto(); }, { passive: true });
      stage.addEventListener("touchend", (e) => {
        const dx = e.changedTouches[0].clientX - touchX;
        if (Math.abs(dx) > 40) goTo(current + (dx < 0 ? 1 : -1));
        startAuto();
      }, { passive: true });

      stage.addEventListener("mouseenter", stopAuto);
      stage.addEventListener("mouseleave", startAuto);

      updatePositions();
      startAuto();
    }

    // 3D Video Lightbox Modal
    if (modal && player) {
      const openModal = () => {
        modal.classList.add("is-open");
        modal.setAttribute("aria-hidden", "false");
        document.body.style.overflow = "hidden";
        const p = player.play();
        if (p && p.catch) p.catch(() => {});
      };
      const closeModal = () => {
        modal.classList.remove("is-open");
        modal.setAttribute("aria-hidden", "true");
        document.body.style.overflow = "";
        player.pause();
      };

      LTJ.$$("[data-open-3d-video]").forEach((btn) => {
        btn.addEventListener("click", (e) => {
          e.stopPropagation();
          openModal();
        });
      });
      if (closeBtn) closeBtn.addEventListener("click", closeModal);
      modal.addEventListener("click", (e) => { if (e.target === modal) closeModal(); });
      document.addEventListener("keydown", (e) => {
        if (e.key === "Escape" && modal.classList.contains("is-open")) closeModal();
      });
    }
  }

  /* ---------- Init ---------- */
  document.addEventListener("DOMContentLoaded", () => {
    renderHeader();
    renderFooter();
    renderFloating();
    initHeroVideo();
    initCoverflow3D();
    bindCompany(document);
    LTJ.setLang(LTJ.lang);
    LTJ.observeReveal(document);
    document.addEventListener("ltj:lang", () => {
      LTJ.$$("[data-svc-title]").forEach((a) => {
        const s = window.LTJ_SERVICES.find((x) => x.id === a.dataset.svcTitle);
        if (s) a.textContent = LTJ.tx(s.title);
      });
      bindCompany(document);
    });
  });
})();
