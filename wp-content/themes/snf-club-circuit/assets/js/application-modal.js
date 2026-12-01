(() => {
  const modal = document.querySelector("[data-snfcc-application-modal]");
  if (!modal) return;

  const cfg = window.snfccApplication || {};
  const panel = modal.querySelector("[data-snfcc-application-panel]");
  const form = modal.querySelector("[data-snfcc-application-form]");
  const openers = document.querySelectorAll("[data-snfcc-application-open]");
  const closers = modal.querySelectorAll("[data-snfcc-application-close]");
  const nextBtn = form ? form.querySelector("[data-snfcc-next]") : null;
  const prevBtn = form ? form.querySelector("[data-snfcc-prev]") : null;
  const submitBtn = form ? form.querySelector("[data-snfcc-submit]") : null;
  const statusEl = form ? form.querySelector("[data-snfcc-status]") : null;
  const stepStatus = form ? form.querySelector("[data-snfcc-step-status]") : null;
  const stepItems = form ? Array.from(form.querySelectorAll("[data-snfcc-step-item]")) : [];
  const panels = form ? Array.from(form.querySelectorAll("[data-snfcc-step-panel]")) : [];
  const stepCount = form
    ? Number(form.getAttribute("data-snfcc-step-count") || panels.length || 4)
    : 4;

  let currentStep = 1;

  const focusable = () =>
    panel
      ? panel.querySelectorAll(
          'a[href], button:not([disabled]), textarea, input, select, [tabindex]:not([tabindex="-1"])'
        )
      : [];

  const setStatus = (message, isError) => {
    if (!statusEl) return;
    if (!message) {
      statusEl.hidden = true;
      statusEl.textContent = "";
      statusEl.classList.remove("is-error");
      return;
    }
    statusEl.hidden = false;
    statusEl.textContent = message;
    statusEl.classList.toggle("is-error", Boolean(isError));
  };

  const selectedPlan = () => form && form.querySelector("[data-snfcc-plan]:checked");

  const selectedInterests = () =>
    form
      ? Array.from(form.querySelectorAll("[data-snfcc-interest]:checked")).map((el) => ({
          value: el.value,
          label: (el.parentElement && el.parentElement.textContent
            ? el.parentElement.textContent
            : el.value
          ).trim(),
        }))
      : [];

  const updateSummary = () => {
    if (!form) return;
    const plan = selectedPlan();
    const planEl = form.querySelector("[data-snfcc-summary-plan]");
    const contactEl = form.querySelector("[data-snfcc-summary-contact]");
    const interestsEl = form.querySelector("[data-snfcc-summary-interests]");
    const name = (form.querySelector('[name="full_name"]') || {}).value || "";
    const email = (form.querySelector('[name="email"]') || {}).value || "";
    const phone = (form.querySelector('[name="phone"]') || {}).value || "";
    const interests = selectedInterests();

    if (planEl) {
      const label = plan ? plan.getAttribute("data-label") || plan.value : "—";
      const annual = plan ? plan.getAttribute("data-annual") || "" : "";
      planEl.textContent = annual
        ? `Plan: ${label} — $${Number(annual).toLocaleString("en-US", {
            minimumFractionDigits: 2,
          })} / year`
        : `Plan: ${label}`;
    }
    if (contactEl) {
      contactEl.textContent = `Contact: ${name} · ${email} · ${phone}`;
    }
    if (interestsEl) {
      interestsEl.textContent = interests.length
        ? `Interests: ${interests.map((item) => item.label).join(", ")}`
        : "Interests: —";
    }
  };

  const showStep = (step) => {
    currentStep = Math.min(stepCount, Math.max(1, step));
    if (form) form.setAttribute("data-snfcc-step", String(currentStep));

    panels.forEach((section) => {
      const num = Number(section.getAttribute("data-snfcc-step-panel"));
      const active = num === currentStep;
      section.hidden = !active;
    });

    stepItems.forEach((item) => {
      const num = Number(item.getAttribute("data-snfcc-step-item"));
      item.classList.toggle("is-active", num === currentStep);
      item.classList.toggle("is-complete", num < currentStep);
      item.setAttribute("aria-current", num === currentStep ? "step" : "false");
    });

    if (stepStatus) {
      stepStatus.textContent = `Step ${currentStep} of ${stepCount}`;
    }

    if (prevBtn) prevBtn.hidden = currentStep <= 1;
    if (nextBtn) nextBtn.hidden = currentStep >= stepCount;
    if (submitBtn) submitBtn.hidden = currentStep < stepCount;

    if (currentStep === stepCount) updateSummary();
    setStatus("");
  };

  const validateStep = (step) => {
    const section = form && form.querySelector(`[data-snfcc-step-panel="${step}"]`);
    if (!section) return true;

    if (step === 3) {
      const checked = selectedInterests();
      if (!checked.length) {
        setStatus("Select at least one interest.", true);
        const first = form.querySelector("[data-snfcc-interest]");
        if (first) first.focus();
        return false;
      }
    }

    const fields = section.querySelectorAll("input, textarea, select");
    for (const field of fields) {
      if (field.disabled || field.closest("[hidden]")) continue;
      if (field.type === "checkbox" && field.name === "interests[]") continue;
      if (!field.checkValidity()) {
        field.reportValidity();
        setStatus("Please complete the required fields.", true);
        return false;
      }
    }

    setStatus("");
    return true;
  };

  const open = (params) => {
    if (params && form) {
      const plan = params.get("plan") || "";
      if (plan) {
        const radio = form.querySelector(
          `[data-snfcc-plan][value="${CSS.escape(plan)}"]`
        );
        if (radio) radio.checked = true;
      }
    }
    modal.classList.add("is-open");
    modal.setAttribute("aria-hidden", "false");
    document.body.classList.add("snfcc-app-modal-open");
    showStep(1);
    const first = focusable()[0];
    if (first) first.focus();
  };

  const close = () => {
    modal.classList.remove("is-open");
    modal.setAttribute("aria-hidden", "true");
    document.body.classList.remove("snfcc-app-modal-open");
  };

  openers.forEach((btn) => {
    btn.addEventListener("click", (event) => {
      event.preventDefault();
      let params = null;
      try {
        const href = btn.getAttribute("href") || "";
        if (href && href !== "#apply" && href !== "#") {
          params = new URL(href, window.location.origin).searchParams;
        }
      } catch (err) {
        params = null;
      }
      const planAttr = btn.getAttribute("data-plan") || "";
      if (planAttr) {
        params = params || new URLSearchParams();
        params.set("plan", planAttr);
      }
      open(params);
    });
  });

  closers.forEach((el) => {
    el.addEventListener("click", () => close());
  });

  modal.addEventListener("click", (event) => {
    if (event.target === modal) close();
  });

  document.addEventListener("keydown", (event) => {
    if (event.key === "Escape" && modal.classList.contains("is-open")) {
      close();
    }
  });

  if (nextBtn) {
    nextBtn.addEventListener("click", () => {
      if (!validateStep(currentStep)) return;
      showStep(currentStep + 1);
    });
  }

  if (prevBtn) {
    prevBtn.addEventListener("click", () => {
      showStep(currentStep - 1);
    });
  }

  if (form) {
    form.addEventListener("submit", async (event) => {
      event.preventDefault();

      if (currentStep < stepCount) {
        if (!validateStep(currentStep)) return;
        showStep(currentStep + 1);
        return;
      }

      for (let step = 1; step <= stepCount; step += 1) {
        if (!validateStep(step)) {
          showStep(step);
          return;
        }
      }

      if (!cfg.ajaxUrl) {
        setStatus("Could not start checkout. Please try again.", true);
        return;
      }

      const data = new FormData(form);
      data.set("action", "snfcc_application_start");
      data.set("nonce", cfg.nonce || "");

      if (submitBtn) submitBtn.disabled = true;
      if (nextBtn) nextBtn.disabled = true;
      setStatus(cfg.i18n && cfg.i18n.submitting ? cfg.i18n.submitting : "Preparing checkout…");

      try {
        const res = await fetch(cfg.ajaxUrl, {
          method: "POST",
          credentials: "same-origin",
          body: data,
        });
        const json = await res.json();
        if (!json || !json.success) {
          const message =
            (json && json.data && json.data.message) ||
            (cfg.i18n && cfg.i18n.error) ||
            "Could not start checkout. Please try again.";
          setStatus(message, true);
          return;
        }
        window.location.href =
          (json.data && json.data.checkoutUrl) || cfg.checkoutUrl || "/checkout/";
      } catch (err) {
        setStatus(
          (cfg.i18n && cfg.i18n.error) ||
            "Could not start checkout. Please try again.",
          true
        );
      } finally {
        if (submitBtn) submitBtn.disabled = false;
        if (nextBtn) nextBtn.disabled = false;
      }
    });
  }

  if (window.location.hash === "#apply" || window.location.hash === "#hold") {
    open(new URLSearchParams(window.location.search));
  }

  showStep(1);
})();
