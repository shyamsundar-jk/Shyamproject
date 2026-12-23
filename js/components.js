/* =====================================================================
   LTJ Construction – Reusable content renderers
   Any element with data-render="<name>" is filled automatically and
   re-rendered when the language changes or backend data loads.
   ===================================================================== */
(function () {
  "use strict";
  const LTJ = window.LTJ;
  const { esc, tx, t, $, $$ } = LTJ;

  const media = (src, alt, sample, extra) => `
    <div class="media ${extra || ""}">
      <img src="${esc(src)}" alt="${esc(alt)}" loading="lazy" decoding="async" width="800" height="560">
      ${sample ? `<span class="badge-sample">${esc(t("badge.sample"))}</span>` : ""}
    </div>`;

  /* ---------- Services ---------- */
  function serviceCards(el) {
    const limit = parseInt(el.dataset.limit || "0", 10);
    const list = limit ? window.LTJ_SERVICES.slice(0, limit) : window.LTJ_SERVICES;
    el.innerHTML = list.map((s) => `
      <article class="card service-card reveal">
        ${media(s.img, tx(s.title) + " in Trichy", true)}
        <div class="card-body">
          <span class="icon-badge"><i class="fa-solid ${esc(s.icon)}" aria-hidden="true"></i></span>
          <h3>${esc(tx(s.title))}</h3>
          <p>${esc(tx(s.desc))}</p>
          <a class="link-arrow" href="services#${s.id}">${esc(t("btn.viewDetails"))} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
        </div>
      </article>`).join("");
  }

  function serviceDetails(el) {
    el.innerHTML = window.LTJ_SERVICES.map((s, i) => {
      const title = tx(s.title);
      return `
      <section class="service-detail ${i % 2 ? "reverse" : ""} reveal" id="${esc(s.id)}" aria-labelledby="h-${esc(s.id)}">
        ${media(s.img, title + " by LTJ Construction, Trichy", true, "service-media")}
        <div class="service-content">
          <span class="icon-badge"><i class="fa-solid ${esc(s.icon)}" aria-hidden="true"></i></span>
          <h2 id="h-${esc(s.id)}">${esc(title)}</h2>
          <p class="lead">${esc(tx(s.desc))}</p>
          <h3 class="h-small">${esc(t("svc.benefits"))}</h3>
          <ul class="check-list">${(tx(s.benefits) || []).map((b) => `<li>${esc(b)}</li>`).join("")}</ul>
          <h3 class="h-small">${esc(t("svc.details"))}</h3>
          <p>${esc(tx(s.details))}</p>
          <div class="btn-row">
            <a class="btn btn-navy" href="contact?type=${encodeURIComponent(s.id)}#enquiry">${esc(t("btn.enquire"))}</a>
          </div>
        </div>
      </section>`;
    }).join("");
  }

  /* ---------- Projects ---------- */
  function projectCard(p) {
    const img = (p.images && p.images[0]) || window.LTJ_IMG.site;
    return `
      <article class="card project-card reveal">
        <button type="button" class="project-open" data-project="${esc(p.id)}" aria-haspopup="dialog">
          ${media(img, tx(p.name) + " – " + tx(p.location), p.sample)}
          <span class="status-pill status-${esc(p.status)}">${esc(t("status." + p.status))}</span>
          <div class="card-body">
            <p class="meta"><i class="fa-solid fa-location-dot" aria-hidden="true"></i> ${esc(tx(p.location))} · ${esc(tx(p.type))}</p>
            <h3>${esc(tx(p.name))}</h3>
            <p class="meta">${esc(p.area)} · ${esc(p.floors)} ${esc(t("proj.floors"))}</p>
            <span class="link-arrow">${esc(t("btn.viewDetails"))} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
          </div>
        </button>
      </article>`;
  }

  function projectGrid(el) {
    const limit = parseInt(el.dataset.limit || "0", 10);
    const filter = el.dataset.filter || "all";
    let list = window.LTJ_PROJECTS.filter((p) =>
      filter === "all" || p.status === filter || p.category === filter);
    if (limit) list = list.slice(0, limit);
    el.innerHTML = list.length ? list.map(projectCard).join("") : `<p class="empty-state">${esc(t("proj.empty"))}</p>`;
  }

  /* Project detail dialog with image gallery */
  let lastFocus = null;
  function openProject(id) {
    const p = window.LTJ_PROJECTS.find((x) => String(x.id) === String(id));
    if (!p) return;
    let dlg = $("#project-dialog");
    if (!dlg) {
      dlg = document.createElement("div");
      dlg.id = "project-dialog";
      dlg.className = "modal";
      dlg.setAttribute("role", "dialog");
      dlg.setAttribute("aria-modal", "true");
      dlg.setAttribute("aria-labelledby", "pd-title");
      document.body.appendChild(dlg);
      dlg.addEventListener("click", (e) => { if (e.target === dlg || e.target.closest("[data-close]")) closeProject(); });
      dlg.addEventListener("keydown", (e) => {
        if (e.key === "Escape") closeProject();
        if (e.key === "ArrowRight") step(1);
        if (e.key === "ArrowLeft") step(-1);
        if (e.key === "Tab") { // focus trap
          const f = $$("button, a[href]", dlg); const first = f[0], last = f[f.length - 1];
          if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
          else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
        }
      });
    }
    const imgs = (p.images && p.images.length ? p.images : [window.LTJ_IMG.site]);
    dlg.dataset.index = "0";
    dlg._imgs = imgs;
    dlg.innerHTML = `
      <div class="modal-panel">
        <button type="button" class="modal-close" data-close aria-label="${esc(t("btn.close"))}"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
        <div class="gallery">
          <div class="media gallery-main">
            <img src="${esc(imgs[0])}" alt="${esc(tx(p.name))}" id="pd-img">
            ${p.sample ? `<span class="badge-sample">${esc(t("badge.sample"))}</span>` : ""}
            ${imgs.length > 1 ? `
              <button type="button" class="gal-nav prev" data-step="-1" aria-label="${esc(t("btn.prev"))}"><i class="fa-solid fa-chevron-left" aria-hidden="true"></i></button>
              <button type="button" class="gal-nav next" data-step="1" aria-label="${esc(t("btn.next"))}"><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></button>` : ""}
          </div>
          ${imgs.length > 1 ? `<div class="gallery-thumbs">${imgs.map((src, i) => `
            <button type="button" data-thumb="${i}" aria-label="${i + 1} / ${imgs.length}" ${i === 0 ? 'aria-current="true"' : ""}><img src="${esc(src)}" alt="" loading="lazy"></button>`).join("")}</div>` : ""}
        </div>
        <div class="modal-info">
          ${p.sample ? `<span class="tag">${esc(t("badge.sampleProject"))}</span>` : ""}
          <h2 id="pd-title">${esc(tx(p.name))}</h2>
          <dl class="spec-list">
            <div><dt>${esc(t("proj.location"))}</dt><dd>${esc(tx(p.location))}</dd></div>
            <div><dt>${esc(t("proj.type"))}</dt><dd>${esc(tx(p.type))}</dd></div>
            <div><dt>${esc(t("proj.area"))}</dt><dd>${esc(p.area)}</dd></div>
            <div><dt>${esc(t("proj.floors"))}</dt><dd>${esc(p.floors)}</dd></div>
            <div><dt>${esc(t("proj.status"))}</dt><dd><span class="status-pill inline status-${esc(p.status)}">${esc(t("status." + p.status))}</span></dd></div>
          </dl>
          <p>${esc(tx(p.desc))}</p>
          <p class="h-small">${esc(t("proj.similar"))}</p>
          <div class="btn-row">
            <a class="btn btn-gold" href="contact#enquiry">${esc(t("btn.consult"))}</a>
          </div>
        </div>
      </div>`;
    LTJ.bindCompany(dlg);
    $$("[data-step]", dlg).forEach((b) => b.addEventListener("click", () => step(+b.dataset.step)));
    $$("[data-thumb]", dlg).forEach((b) => b.addEventListener("click", () => show(+b.dataset.thumb)));
    lastFocus = document.activeElement;
    dlg.classList.add("open");
    document.body.classList.add("modal-open");
    $(".modal-close", dlg).focus();
  }
  function show(i) {
    const dlg = $("#project-dialog"); const imgs = dlg._imgs;
    const idx = (i + imgs.length) % imgs.length;
    dlg.dataset.index = String(idx);
    $("#pd-img", dlg).src = imgs[idx];
    $(".gallery-main", dlg).classList.remove("img-failed");
    $$("[data-thumb]", dlg).forEach((b) => b.toggleAttribute("aria-current", +b.dataset.thumb === idx));
  }
  function step(d) { const dlg = $("#project-dialog"); if (dlg && dlg._imgs.length > 1) show(+dlg.dataset.index + d); }
  function closeProject() {
    const dlg = $("#project-dialog"); if (!dlg) return;
    dlg.classList.remove("open"); document.body.classList.remove("modal-open");
    if (lastFocus) lastFocus.focus();
  }
  document.addEventListener("click", (e) => {
    const b = e.target.closest(".project-open");
    if (b) openProject(b.dataset.project);
  });

  /* ---------- Process timeline ---------- */
  function processTimeline(el) {
    const ta = LTJ.lang === "ta";
    // Steps are [icon, en, ta, descEn, descTa] (built-in) or {icon, title, desc} (from Admin)
    const steps = window.LTJ_PROCESS.map((s) => Array.isArray(s) ? s
      : [s.icon, s.title.en, s.title.ta, (s.desc || {}).en || "", (s.desc || {}).ta || ""]);
    el.innerHTML = steps.map(([icon, en, taT, enD, taD], i) => `
      <li class="step reveal">
        <span class="step-icon"><i class="fa-solid ${esc(icon)}" aria-hidden="true"></i></span>
        <span class="step-num">${String(i + 1).padStart(2, "0")}</span>
        <h3>${esc(ta ? taT : en)}</h3>
        <p>${esc(ta ? taD : enD)}</p>
      </li>`).join("");
  }

  /* ---------- Testimonials (only genuine ones added in Admin → Content) ---------- */
  const stars = (n) => {
    const r = Math.max(0, Math.min(5, parseInt(n, 10) || 0));
    if (!r) return "";
    return `<p class="stars" role="img" aria-label="${r} / 5">${"<i class=\"fa-solid fa-star\" aria-hidden=\"true\"></i>".repeat(r)}${"<i class=\"fa-regular fa-star\" aria-hidden=\"true\"></i>".repeat(5 - r)}</p>`;
  };
  function testimonials(el) {
    const list = (window.LTJ_TESTIMONIALS || []).filter((x) => x && x.text);
    if (!list.length) {
      el.innerHTML = `<div class="card testi-empty reveal"><div class="card-body">
        <i class="fa-solid fa-quote-left" aria-hidden="true"></i>
        <p>${esc(t("testi.empty"))}</p>
        <a class="btn btn-outline btn-sm" href="contact#enquiry">${esc(t("testi.share"))}</a></div></div>`;
      return;
    }
    const slide = (x) => `
      <figure class="card testimonial ${el.dataset.carousel ? "swiper-slide" : "reveal"}"><div class="card-body">
        <i class="fa-solid fa-quote-left quote-mark" aria-hidden="true"></i>
        ${stars(x.rating)}
        <blockquote>${esc(tx(x.text))}</blockquote>
        <figcaption><span class="avatar" aria-hidden="true">${esc((x.name || "?").trim().charAt(0).toUpperCase())}</span>
          <span><strong>${esc(x.name || "")}</strong>${x.place ? `<small>${esc(tx(x.place))}</small>` : ""}</span></figcaption>
      </div></figure>`;
    if (!el.dataset.carousel) { el.innerHTML = list.map(slide).join(""); return; }
    el.innerHTML = `<div class="swiper testi-swiper"><div class="swiper-wrapper">${list.map(slide).join("")}</div>
      <div class="swiper-controls">
        <button type="button" class="swiper-btn prev" aria-label="${esc(t("btn.prev"))}"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i></button>
        <div class="swiper-pagination"></div>
        <button type="button" class="swiper-btn next" aria-label="${esc(t("btn.next"))}"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></button>
      </div></div>`;
  }

  /* ---------- Admin-managed extras (all hidden while empty – no invented content) ---------- */
  const safeUrl = (u) => (/^(https:\/\/|uploads\/)/.test(String(u || "")) ? String(u) : "");
  const linkUrl = (u) => (/^https?:\/\//.test(String(u || "")) ? String(u) : "");

  // Key numbers: hero floating cards + About counters
  function statCount(s) {
    const n = parseInt(String(s.value).replace(/[^\d]/g, ""), 10) || 0;
    return `<strong class="count"><span data-count="${n}">${n.toLocaleString("en-IN")}</span>${esc(s.suffix || "")}</strong>`;
  }
  function statsFloat(el) {
    el.innerHTML = (window.LTJ_STATS || []).slice(0, 2).map((s, i) => `
      <div class="stat-float stat-float-${i + 1}">${statCount(s)}<span>${esc(tx(s.label))}</span></div>`).join("");
  }
  function stats(el) {
    el.innerHTML = (window.LTJ_STATS || []).slice(0, 4).map((s) => `
      <div class="stat-item">${statCount(s)}<span>${esc(tx(s.label))}</span></div>`).join("");
  }

  // Client / partner logo marquee (list duplicated so the loop is seamless)
  function clients(el) {
    const list = window.LTJ_CLIENTS || [];
    const item = (c, dup) => {
      const inner = safeUrl(c.logo) ? `<img src="${esc(safeUrl(c.logo))}" alt="${dup ? "" : esc(c.name)}" loading="lazy" decoding="async">` : `<span>${esc(c.name)}</span>`;
      const url = linkUrl(c.url);
      return `<li${dup ? ' aria-hidden="true"' : ""}>${url ? `<a href="${esc(url)}" target="_blank" rel="noopener"${dup ? ' tabindex="-1"' : ""}>${inner}</a>` : inner}</li>`;
    };
    el.innerHTML = `<ul class="marquee-track">${list.map((c) => item(c)).join("")}${list.map((c) => item(c, true)).join("")}</ul>`;
  }

  function certs(el) {
    el.innerHTML = (window.LTJ_CERTS || []).map((c) => `
      <li class="cert">${safeUrl(c.image) ? `<img src="${esc(safeUrl(c.image))}" alt="" loading="lazy">` : `<i class="fa-solid fa-certificate" aria-hidden="true"></i>`}
        <span><strong>${esc(tx(c.name))}</strong>${c.issuer ? `<small>${esc(c.issuer)}</small>` : ""}</span></li>`).join("");
  }

  function team(el) {
    el.innerHTML = (window.LTJ_TEAM || []).map((m) => `
      <article class="team-card reveal" tabindex="0">
        <div class="team-photo">${safeUrl(m.photo) ? `<img src="${esc(safeUrl(m.photo))}" alt="${esc(m.name)}" loading="lazy" decoding="async">` : `<span class="team-initial" aria-hidden="true">${esc((m.name || "?").charAt(0))}</span>`}
          ${m.bio && tx(m.bio) ? `<div class="team-overlay"><p>${esc(tx(m.bio))}</p></div>` : ""}</div>
        <h3>${esc(m.name)}</h3><p class="team-role">${esc(tx(m.role))}</p>
      </article>`).join("");
  }

  function posts(el) {
    const list = (window.LTJ_POSTS || []).slice().sort((a, b) => String(b.date).localeCompare(String(a.date))).slice(0, 3);
    const fmt = (d) => { const x = new Date(d); return isNaN(x) ? esc(d) : x.toLocaleDateString(LTJ.lang === "ta" ? "ta-IN" : "en-IN", { day: "numeric", month: "short", year: "numeric" }); };
    el.innerHTML = list.map((p) => {
      const url = linkUrl(p.url);
      return `
      <article class="card post-card reveal">
        ${media(safeUrl(p.img) || window.LTJ_IMG.plans, tx(p.title), false)}
        <div class="card-body">
          <p class="meta"><i class="fa-regular fa-calendar" aria-hidden="true"></i> <time datetime="${esc(p.date)}">${fmt(p.date)}</time></p>
          <h3>${esc(tx(p.title))}</h3>
          <p>${esc(tx(p.excerpt))}</p>
          ${url ? `<a class="link-arrow" href="${esc(url)}" target="_blank" rel="noopener">${esc(t("btn.readMore"))} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>` : ""}
        </div>
      </article>`;
    }).join("");
  }

  // Before / after drag slider (range input = keyboard + touch accessible)
  function beforeAfter(el) {
    el.innerHTML = (window.LTJ_BEFOREAFTER || []).slice(0, 2).map((b, i) => `
      <figure class="ba reveal" style="--pos:50%">
        <div class="ba-stage">
          <img class="ba-after" src="${esc(safeUrl(b.after))}" alt="${esc(t("ba.after"))}: ${esc(tx(b.title))}" loading="lazy">
          <div class="ba-before-wrap"><img class="ba-before" src="${esc(safeUrl(b.before))}" alt="${esc(t("ba.before"))}: ${esc(tx(b.title))}" loading="lazy"></div>
          <span class="ba-tag ba-tag-b">${esc(t("ba.before"))}</span><span class="ba-tag ba-tag-a">${esc(t("ba.after"))}</span>
          <span class="ba-handle" aria-hidden="true"><i class="fa-solid fa-left-right"></i></span>
          <input type="range" min="0" max="100" value="50" class="ba-range" aria-label="${esc(t("ba.drag"))} ${i + 1}">
        </div>
        <figcaption>${esc(tx(b.title))}</figcaption>
      </figure>`).join("");
    $$(".ba-range", el).forEach((r) => r.addEventListener("input", () => r.closest(".ba").style.setProperty("--pos", r.value + "%")));
  }

  // Home services bento grid (first card large)
  function servicesBento(el) {
    el.innerHTML = window.LTJ_SERVICES.slice(0, 6).map((s, i) => `
      <a class="bento-card bento-${i + 1} reveal" href="services#${esc(s.id)}">
        <img src="${esc(s.img)}" alt="" loading="lazy" decoding="async" width="800" height="600">
        <span class="bento-shade" aria-hidden="true"></span>
        <span class="bento-ico"><i class="fa-solid ${esc(s.icon)}" aria-hidden="true"></i></span>
        <span class="bento-body">
          <span class="bento-num">${String(i + 1).padStart(2, "0")}</span>
          <h3>${esc(tx(s.title))}</h3>
          <span class="bento-desc">${esc(tx(s.desc))}</span>
          <span class="bento-more">${esc(t("btn.viewDetails"))} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
        </span>
      </a>`).join("");
  }

  const RENDERERS = { "service-cards": serviceCards, "service-details": serviceDetails, "projects": projectGrid,
    "process": processTimeline, "testimonials": testimonials, "stats-float": statsFloat, "stats": stats,
    "clients": clients, "certs": certs, "team": team, "posts": posts, "beforeafter": beforeAfter, "services-bento": servicesBento };

  // data-needs="stats clients" → element shown only when ALL those admin lists have items
  const NEEDS = { stats: "LTJ_STATS", clients: "LTJ_CLIENTS", certs: "LTJ_CERTS", team: "LTJ_TEAM",
    posts: "LTJ_POSTS", beforeafter: "LTJ_BEFOREAFTER", testimonials: "LTJ_TESTIMONIALS" };
  function applyNeeds() {
    $$("[data-needs]").forEach((el) => {
      el.hidden = !el.dataset.needs.split(/\s+/).every((k) => (window[NEEDS[k]] || []).length > 0);
    });
  }

  LTJ.renderAll = function () {
    applyNeeds();
    $$("[data-render]").forEach((el) => { const fn = RENDERERS[el.dataset.render]; if (fn && !el.closest("[hidden]")) fn(el); });
    LTJ.observeReveal(document);
    document.dispatchEvent(new CustomEvent("ltj:rendered"));
  };

  /* ---------- Filter tabs (projects) ---------- */
  function initFilters() {
    $$("[data-filter-for]").forEach((bar) => {
      const target = document.getElementById(bar.dataset.filterFor);
      $$("button", bar).forEach((btn) => btn.addEventListener("click", () => {
        $$("button", bar).forEach((b) => b.setAttribute("aria-pressed", String(b === btn)));
        target.dataset.filter = btn.dataset.value;
        RENDERERS[target.dataset.render](target);
        LTJ.observeReveal(target);
      }));
    });
  }

  document.addEventListener("DOMContentLoaded", () => {
    initFilters();
    LTJ.renderAll();
    // Deep link from footer/service cards: scroll to the service after rendering
    if (location.hash && document.querySelector('[data-render="service-details"]')) {
      const target = document.getElementById(location.hash.slice(1));
      if (target) setTimeout(() => target.scrollIntoView(), 50);
    }
  });
  document.addEventListener("ltj:lang", LTJ.renderAll);
  document.addEventListener("ltj:data", LTJ.renderAll);
})();
