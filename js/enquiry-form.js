/* =====================================================================
   LTJ Construction – Enquiry form
   Validates input, posts to the PHP backend and always offers a
   call option. Never claims success unless the server confirms.
   ===================================================================== */
(function () {
  "use strict";
  const LTJ = window.LTJ;


  /* Shared form markup – inserted wherever data-include="enquiry-form" appears */
  const TYPES = ["house", "villa", "duplex", "apartment", "commercial", "renovation", "interior", "planning", "other"];
  const FORM_HTML = `
    <form class="enquiry-form" novalidate>
      <div class="form-grid">
        <div class="field"><label for="f-name"><span data-i18n="form.name"></span> <span class="req" aria-hidden="true">*</span></label>
          <input id="f-name" name="name" type="text" autocomplete="name" maxlength="80" required data-i18n-ph="form.ph.name" aria-describedby="e-name">
          <span class="field-error" id="e-name" aria-live="polite"></span></div>
        <div class="field"><label for="f-mobile"><span data-i18n="form.mobile"></span> <span class="req" aria-hidden="true">*</span></label>
          <input id="f-mobile" name="mobile" type="tel" inputmode="tel" autocomplete="tel" maxlength="16" required data-i18n-ph="form.ph.mobile" aria-describedby="e-mobile">
          <span class="field-error" id="e-mobile" aria-live="polite"></span></div>
        <div class="field"><label for="f-email" data-i18n="form.email"></label>
          <input id="f-email" name="email" type="email" autocomplete="email" maxlength="120" data-i18n-ph="form.ph.email" aria-describedby="e-email">
          <span class="field-error" id="e-email" aria-live="polite"></span></div>
        <div class="field"><label for="f-location"><span data-i18n="form.location"></span> <span class="req" aria-hidden="true">*</span></label>
          <input id="f-location" name="location" type="text" maxlength="120" required data-i18n-ph="form.ph.location" aria-describedby="e-location">
          <span class="field-error" id="e-location" aria-live="polite"></span></div>
        <div class="field"><label for="f-type"><span data-i18n="form.type"></span> <span class="req" aria-hidden="true">*</span></label>
          <select id="f-type" name="type" required aria-describedby="e-type">
            <option value="" data-i18n="form.select"></option>
            ${TYPES.map((v) => `<option value="${v}" data-i18n="form.type.${v}"></option>`).join("")}
          </select>
          <span class="field-error" id="e-type" aria-live="polite"></span></div>
        <div class="field"><label for="f-area" data-i18n="form.area"></label>
          <input id="f-area" name="area" type="text" inputmode="numeric" maxlength="7" data-i18n-ph="form.ph.area" aria-describedby="e-area">
          <span class="field-error" id="e-area" aria-live="polite"></span></div>
        <div class="field full"><label for="f-budget" data-i18n="form.budget"></label>
          <select id="f-budget" name="budget">
            <option value="" data-i18n="form.select"></option>
            ${[1, 2, 3, 4, 5].map((v) => `<option value="${v}" data-i18n="form.budget.${v}"></option>`).join("")}
          </select></div>
        <div class="field full"><label for="f-message" data-i18n="form.message"></label>
          <textarea id="f-message" name="message" maxlength="1000" data-i18n-ph="form.ph.message" aria-describedby="e-message"></textarea>
          <span class="field-error" id="e-message" aria-live="polite"></span></div>
        <div class="hp" aria-hidden="true"><label for="f-website">Website</label><input id="f-website" name="website" type="text" tabindex="-1" autocomplete="off"></div>
      </div>
      <div class="btn-row"><button class="btn btn-gold" type="submit" data-i18n="btn.submit"></button></div>
      <p class="form-note"><i class="fa-solid fa-lock" aria-hidden="true"></i> <span data-i18n="form.privacy"></span></p>
      <div class="form-status" tabindex="-1" role="status" aria-live="polite"></div>
    </form>`;

  const RULES = {
    name: (v) => v.trim().length >= 2 && v.trim().length <= 80 || "val.name",
    mobile: (v) => /^(\+?91[\s-]?)?[6-9]\d{9}$/.test(v.replace(/[\s-]/g, "")) || "val.mobile",
    email: (v) => !v.trim() || /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v.trim()) || "val.email",
    location: (v) => v.trim().length >= 2 || "val.location",
    type: (v) => !!v || "val.type",
    area: (v) => !v.trim() || (/^\d{2,7}$/.test(v.trim()) && +v > 0) || "val.area",
    message: (v) => v.length <= 1000 || "val.message"
  };

  function setError(field, key) {
    const wrap = field.closest(".field");
    const msg = wrap.querySelector(".field-error");
    if (key) {
      field.setAttribute("aria-invalid", "true");
      msg.dataset.i18n = key;
      msg.textContent = LTJ.t(key);
    } else {
      field.removeAttribute("aria-invalid");
      delete msg.dataset.i18n;
      msg.textContent = "";
    }
  }

  function validate(form, name) {
    const field = form.elements[name];
    const res = RULES[name](field.value);
    setError(field, res === true ? null : res);
    return res === true;
  }

  function init(form) {
    const status = form.querySelector(".form-status");
    const submit = form.querySelector('[type="submit"]');

    // Prefill construction type from URL (?type=villa)
    const params = new URLSearchParams(location.search);
    const map = { "individual-house": "house", residential: "house", villa: "villa", duplex: "duplex", apartment: "apartment",
      commercial: "commercial", renovation: "renovation", "interior-exterior": "interior", "architectural-planning": "planning", structural: "house" };
    if (params.get("type") && map[params.get("type")]) form.elements.type.value = map[params.get("type")];

    Object.keys(RULES).forEach((n) => {
      const f = form.elements[n];
      f.addEventListener("blur", () => { if (f.value || f.hasAttribute("aria-invalid")) validate(form, n); });
      f.addEventListener("input", () => { if (f.hasAttribute("aria-invalid")) validate(form, n); });
    });

    form.addEventListener("submit", async (e) => {
      e.preventDefault();
      const ok = Object.keys(RULES).map((n) => validate(form, n)).every(Boolean);
      if (!ok) {
        status.className = "form-status error";
        status.innerHTML = `<p data-i18n="val.fix">${LTJ.esc(LTJ.t("val.fix"))}</p>`;
        form.querySelector('[aria-invalid="true"]').focus();
        return;
      }
      const data = Object.fromEntries(new FormData(form).entries());
      data.lang = LTJ.lang;
      submit.disabled = true;
      const label = submit.textContent;
      submit.textContent = LTJ.t("btn.sending");

      let saved = false;
      try {
        const res = await fetch(window.LTJ_CONFIG.api.enquiry, {
          method: "POST", headers: { "Content-Type": "application/json", Accept: "application/json" },
          body: JSON.stringify(data)
        });
        const json = await res.json().catch(() => ({}));
        saved = res.ok && json.ok === true;
      } catch (err) { saved = false; }

      submit.disabled = false;
      submit.textContent = label;
      const k = saved ? "form.success" : "form.offline";
      status.className = "form-status " + (saved ? "success" : "warning");
      status.innerHTML = `
        <p class="status-title"><i class="fa-solid ${saved ? "fa-circle-check" : "fa-triangle-exclamation"}" aria-hidden="true"></i>
          <span data-i18n="${k}.title">${LTJ.esc(LTJ.t(k + ".title"))}</span></p>
        <p data-i18n="${k}.text">${LTJ.esc(LTJ.t(k + ".text"))}</p>
        <div class="btn-row">
          ${saved ? "" : `<a class="btn btn-outline btn-sm" data-tel href="${LTJ.esc(LTJ.telHref())}"><i class="fa-solid fa-phone" aria-hidden="true"></i> <span data-i18n="btn.call">${LTJ.esc(LTJ.t("btn.call"))}</span></a>`}
        </div>`;
      status.focus();
      if (saved) form.reset();
    });

    // Re-translate any visible validation messages when language changes
    document.addEventListener("ltj:lang", () => LTJ.applyTranslations(form));
  }

  document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll('[data-include="enquiry-form"]').forEach((host) => {
      host.innerHTML = FORM_HTML;
      LTJ.applyTranslations(host);
    });
    document.querySelectorAll("form.enquiry-form").forEach(init);
  });
})();
