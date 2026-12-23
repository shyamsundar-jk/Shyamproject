/* =====================================================================
   LTJ Construction – Construction cost calculator
   Rates come from LTJ_CONFIG.rates (overridden by Admin > Rates).
   Results are INDICATIVE ONLY – never a quotation.
   ===================================================================== */
(function () {
  "use strict";
  const LTJ = window.LTJ;
  let lastInput = null;

  const inr = (n) => "₹" + Math.round(n).toLocaleString("en-IN");
  const inWords = (n) => n >= 1e7 ? "≈ ₹" + (n / 1e7).toFixed(2) + (LTJ.lang === "ta" ? " கோடி" : " Crore")
    : "≈ ₹" + (n / 1e5).toFixed(2) + (LTJ.lang === "ta" ? " லட்சம்" : " Lakhs");

  /** Pure calculation – easy to test: LTJ.calcEstimate({area:1000, floors:2, ...}) */
  LTJ.calcEstimate = function (input) {
    const R = window.LTJ_CONFIG.rates;
    const base = R.quality[input.quality];
    const typeM = R.buildingType[input.type];
    const locM = R.location[input.location];
    const floorM = 1 + R.floorPremium * Math.max(0, input.floors - 1);
    const perSqft = base * typeM * locM * floorM;
    const totalArea = input.area * input.floors;
    const total = perSqft * totalArea;
    const breakdown = Object.entries(R.breakdown).map(([k, pct]) => ({ key: k, pct: +pct, amount: total * pct / 100 }));
    return { perSqft, totalArea, total, breakdown };
  };

  function render() {
    const out = document.getElementById("calc-result");
    if (!lastInput) return;
    const r = LTJ.calcEstimate(lastInput);
    out.innerHTML = `
      <h2 class="h-small" data-i18n="calc.result">${LTJ.esc(LTJ.t("calc.result"))}</h2>
      <div class="result-figures">
        <div><span class="label">${LTJ.esc(LTJ.t("calc.perSqft"))}</span><strong>${inr(r.perSqft)}</strong></div>
        <div><span class="label">${LTJ.esc(LTJ.t("calc.totalArea"))}</span><strong>${r.totalArea.toLocaleString("en-IN")} sq.ft</strong></div>
        <div class="total"><span class="label">${LTJ.esc(LTJ.t("calc.total"))}</span><strong>${inr(r.total)}</strong><small>${inWords(r.total)}</small></div>
      </div>
      <h3 class="h-small">${LTJ.esc(LTJ.t("calc.breakdown"))}</h3>
      <ul class="breakdown">${r.breakdown.map((b) => `
        <li><div class="bd-row"><span>${LTJ.esc(LTJ.t("calc.b." + b.key))}</span><span>${b.pct}% · ${inr(b.amount)}</span></div>
          <div class="bar" aria-hidden="true"><span style="width:${Math.min(100, b.pct * 2.5)}%"></span></div></li>`).join("")}
      </ul>
      <p class="disclaimer"><i class="fa-solid fa-circle-info" aria-hidden="true"></i> ${LTJ.esc(LTJ.t("calc.disclaimer"))}</p>
      <div class="btn-row">
        <a class="btn btn-gold" href="contact#enquiry">${LTJ.esc(LTJ.t("calc.getQuote"))}</a>
      </div>`;
    LTJ.bindCompany(out);
  }

  function init() {
    const form = document.getElementById("calc-form");
    if (!form) return;
    const err = (name, key) => {
      const f = form.elements[name]; const m = f.closest(".field").querySelector(".field-error");
      if (key) { f.setAttribute("aria-invalid", "true"); m.dataset.i18n = key; m.textContent = LTJ.t(key); }
      else { f.removeAttribute("aria-invalid"); delete m.dataset.i18n; m.textContent = ""; }
    };
    form.addEventListener("submit", (e) => {
      e.preventDefault();
      const area = parseFloat(form.elements.area.value);
      const floors = parseInt(form.elements.floors.value, 10);
      const aOk = area >= 100 && area <= 100000;
      const fOk = floors >= 1 && floors <= 15;
      err("area", aOk ? null : "val.calcArea");
      err("floors", fOk ? null : "val.calcFloors");
      if (!aOk || !fOk) { form.querySelector('[aria-invalid="true"]').focus(); return; }
      lastInput = ({ area, floors, type: form.elements.type.value,
        quality: form.elements.quality.value, location: form.elements.location.value });
      render();
      const out = document.getElementById("calc-result");
      out.focus({ preventScroll: true });
      if (window.innerWidth < 900) out.scrollIntoView({ behavior: "smooth", block: "start" });
    });
    document.addEventListener("ltj:lang", render);
    document.addEventListener("ltj:data", render); // admin rates loaded
  }
  /* ---------- Home: 3-step mini estimator with a live price range ---------- */
  function initMini() {
    const box = document.getElementById("mini-est");
    if (!box) return;
    const form = box.querySelector("form");
    const steps = [...box.querySelectorAll(".est-step")];
    const out = (box.closest(".est-wrap") || document).querySelector(".est-live");
    const bar = box.querySelector(".est-progress span");
    let cur = 0;
    const val = () => ({
      type: (form.querySelector("[name=type]:checked") || {}).value || "house",
      area: Math.max(100, Math.min(100000, parseFloat(form.elements.area.value) || 0)),
      floors: Math.max(1, Math.min(15, parseInt(form.elements.floors.value, 10) || 1)),
      quality: (form.querySelector("[name=quality]:checked") || {}).value || "standard",
      location: "trichyCity"
    });
    const words = (n) => n >= 1e7 ? (n / 1e7).toFixed(2) + (LTJ.lang === "ta" ? " கோடி" : " Cr")
      : (n / 1e5).toFixed(1) + (LTJ.lang === "ta" ? " லட்சம்" : " L");
    function update() {
      const r = LTJ.calcEstimate(val());
      // ±8% band: rates are indicative, final cost depends on site, design and materials
      out.querySelector(".est-low").textContent = "₹" + words(r.total * 0.92);
      out.querySelector(".est-high").textContent = "₹" + words(r.total * 1.08);
      out.querySelector(".est-sqft").textContent = inr(r.perSqft) + " / sq.ft · " + r.totalArea.toLocaleString("en-IN") + " sq.ft";
      form.querySelector(".area-out").textContent = (+form.elements.area.value).toLocaleString("en-IN") + " sq.ft";
    }
    function go(i) {
      cur = Math.max(0, Math.min(steps.length - 1, i));
      steps.forEach((s, k) => { s.hidden = k !== cur; });
      bar.style.width = ((cur + 1) / steps.length) * 100 + "%";
      box.querySelectorAll(".est-dots li").forEach((d, k) => d.classList.toggle("on", k <= cur));
      box.querySelector("[data-est-prev]").disabled = cur === 0;
      const next = box.querySelector("[data-est-next]");
      next.hidden = cur === steps.length - 1;
      box.querySelector(".est-final").hidden = cur !== steps.length - 1;
    }
    box.querySelector("[data-est-prev]").addEventListener("click", () => go(cur - 1));
    box.querySelector("[data-est-next]").addEventListener("click", () => { go(cur + 1); const f = steps[cur].querySelector("input"); if (f) f.focus(); });
    form.addEventListener("input", update);
    form.addEventListener("submit", (e) => e.preventDefault());
    document.addEventListener("ltj:lang", update);
    document.addEventListener("ltj:data", update);
    go(0); update();
  }

  document.addEventListener("DOMContentLoaded", init);
  document.addEventListener("DOMContentLoaded", initMini);
})();
