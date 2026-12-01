(() => {
  const root = document.querySelector("[data-snfcc-checkout-steps]");
  if (!root) return;

  const form = root.querySelector("form.checkout");
  if (!form) return;

  const totalSteps = 3;
  const panels = Array.from(root.querySelectorAll("[data-checkout-panel]"));
  const progressItems = Array.from(root.querySelectorAll("[data-checkout-progress]"));
  const nextBtn = root.querySelector("[data-checkout-next]");
  const prevBtn = root.querySelector("[data-checkout-prev]");
  const errorEl = root.querySelector("[data-checkout-error]");
  const identityMount = root.querySelector("[data-checkout-identity-mount]");
  const billingMount = root.querySelector("[data-checkout-billing-mount]");
  const payMount = root.querySelector("[data-checkout-pay-mount]");
  const orderReview = root.querySelector("[data-checkout-order-review]");

  const identityKeys = new Set([
    "billing_first_name",
    "billing_last_name",
    "billing_email",
    "billing_phone",
    "account_username",
    "account_password",
    "account_password-2",
    "createaccount",
  ]);

  let step = 1;
  let organized = false;

  const prefersReducedMotion = () =>
    window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  const fieldName = (row) => {
    const input = row.querySelector("input[name], select[name], textarea[name]");
    return input && input.name ? input.name.replace(/\[\]$/, "") : "";
  };

  const isIdentityField = (row) => {
    if (!row) return false;
    if (
      row.classList.contains("create-account") ||
      row.classList.contains("woocommerce-account-fields") ||
      row.id === "account_fields"
    ) {
      return true;
    }
    if (row.querySelector("#createaccount")) return true;
    const name = fieldName(row);
    if (!name) return false;
    if (identityKeys.has(name)) return true;
    // Full name field if theme maps first/last into one.
    return name === "billing_full_name";
  };

  const organizeFields = () => {
    if (organized || !identityMount || !billingMount) return;

    const billingFields = identityMount.querySelector(".woocommerce-billing-fields");
    const wrapper =
      identityMount.querySelector(".woocommerce-billing-fields__field-wrapper") ||
      billingFields;

    if (wrapper) {
      Array.from(wrapper.children).forEach((row) => {
        if (row.matches("h3")) {
          billingMount.appendChild(row);
          return;
        }
        if (!isIdentityField(row)) {
          billingMount.appendChild(row);
        }
      });
    }

    Array.from(
      identityMount.querySelectorAll(".woocommerce-account-fields, .create-account")
    ).forEach((block) => {
      if (!identityMount.contains(block)) {
        identityMount.appendChild(block);
      }
    });

    const shipping = identityMount.querySelector(".woocommerce-shipping-fields");
    if (shipping) billingMount.appendChild(shipping);

    const additional = identityMount.querySelector(".woocommerce-additional-fields");
    if (additional) billingMount.appendChild(additional);

    organized = true;
  };

  const movePaymentIntoBillingStep = () => {
    if (!payMount || !orderReview) return;
    const payment =
      orderReview.querySelector("#payment") || document.getElementById("payment");
    if (payment && payment.parentElement !== payMount) {
      payMount.appendChild(payment);
    }
  };

  const setError = (message) => {
    if (!errorEl) return;
    if (!message) {
      errorEl.hidden = true;
      errorEl.textContent = "";
      return;
    }
    errorEl.hidden = false;
    errorEl.textContent = message;
  };

  const isVisible = (el) => {
    if (!el || el.disabled) return false;
    if (el.type === "hidden") return false;
    if (el.closest("[hidden]")) return false;
    const style = window.getComputedStyle(el);
    if (style.display === "none" || style.visibility === "hidden") return false;
    return true;
  };

  const visibleRequiredFields = (panel) => {
    if (!panel) return [];
    return Array.from(panel.querySelectorAll("input, select, textarea")).filter(
      (el) => {
        if (!isVisible(el)) return false;
        return el.required || el.getAttribute("aria-required") === "true";
      }
    );
  };

  const syncPlanToClub = () => {
    const plan = root.querySelector("#snfcc_plan_choice");
    const club = root.querySelector("#snfcc_club_choice");
    if (!plan || !club) return;
    const selected = plan.options[plan.selectedIndex];
    const clubSlug = selected ? selected.getAttribute("data-club") || "" : "";
    club.value = clubSlug;
    if (typeof jQuery !== "undefined") {
      jQuery(document.body).trigger("update_checkout");
    }
  };

  const validateInterests = () => {
    const plan = root.querySelector("#snfcc_plan_choice");
    if (plan && !plan.value) {
      setError("Select a membership plan.");
      plan.focus();
      return false;
    }
    syncPlanToClub();
    const checked = root.querySelectorAll('input[name="snfcc_interests[]"]:checked');
    if (!checked.length) {
      setError("Select at least one interest.");
      const first = root.querySelector('input[name="snfcc_interests[]"]');
      if (first) first.focus();
      return false;
    }
    const club = root.querySelector("#snfcc_club_choice");
    if (club && !club.value) {
      setError("Select a valid reciprocal plan.");
      if (plan) plan.focus();
      return false;
    }
    setError("");
    return true;
  };

  const validateStep = (current) => {
    if (current === 2) {
      return validateInterests();
    }
    const panel = root.querySelector(`[data-checkout-panel="${current}"]`);
    const fields = visibleRequiredFields(panel);
    for (const field of fields) {
      if (typeof field.checkValidity === "function" && !field.checkValidity()) {
        field.reportValidity();
        field.focus({ preventScroll: false });
        return false;
      }
    }
    setError("");
    return true;
  };

  const updateChrome = () => {
    form.setAttribute("data-checkout-step", String(step));
    root.setAttribute("data-active-step", String(step));

    panels.forEach((panel) => {
      const num = Number(panel.getAttribute("data-checkout-panel"));
      const active = num === step;
      panel.classList.toggle("is-active", active);
      panel.hidden = !active;
    });

    progressItems.forEach((item) => {
      const num = Number(item.getAttribute("data-checkout-progress"));
      item.classList.toggle("is-active", num === step);
      item.classList.toggle("is-complete", num < step);
      item.setAttribute("aria-current", num === step ? "step" : "false");
    });

    if (prevBtn) prevBtn.hidden = step <= 1;
    if (nextBtn) {
      nextBtn.hidden = step >= totalSteps;
      nextBtn.textContent =
        step === 1
          ? "Continue to plan"
          : step === 2
            ? "Continue to billing"
            : "Continue";
    }

    if (step === totalSteps) {
      movePaymentIntoBillingStep();
      if (typeof jQuery !== "undefined") {
        jQuery(document.body).trigger("update_checkout");
      }
    }

    if (!prefersReducedMotion()) {
      const activePanel = root.querySelector(".snfcc-checkout-panel.is-active");
      if (activePanel) {
        activePanel.classList.remove("is-entering");
        void activePanel.offsetWidth;
        activePanel.classList.add("is-entering");
      }
    }

    const heading = root.querySelector(
      ".snfcc-checkout-panel.is-active .snfcc-wc-subtitle"
    );
    if (heading) {
      heading.setAttribute("tabindex", "-1");
      heading.focus({ preventScroll: true });
    }

    window.scrollTo({
      top: Math.max(0, root.getBoundingClientRect().top + window.scrollY - 24),
      behavior: prefersReducedMotion() ? "auto" : "smooth",
    });
  };

  const goTo = (next) => {
    const target = Math.min(totalSteps, Math.max(1, next));
    if (target === step) return;
    step = target;
    updateChrome();
  };

  organizeFields();
  updateChrome();

  document.body.addEventListener("updated_checkout", () => {
    if (step === totalSteps) {
      movePaymentIntoBillingStep();
    }
  });

  if (nextBtn) {
    nextBtn.addEventListener("click", () => {
      if (!validateStep(step)) return;
      goTo(step + 1);
    });
  }

  if (prevBtn) {
    prevBtn.addEventListener("click", () => {
      setError("");
      goTo(step - 1);
    });
  }

  progressItems.forEach((item) => {
    item.addEventListener("click", () => {
      const target = Number(item.getAttribute("data-checkout-progress"));
      if (!target || target === step) return;
      if (target < step) {
        goTo(target);
        return;
      }
      for (let i = step; i < target; i += 1) {
        if (!validateStep(i)) {
          goTo(i);
          return;
        }
      }
      goTo(target);
    });
  });

  form.addEventListener("keydown", (event) => {
    if (event.key !== "Enter") return;
    const tag = (event.target && event.target.tagName) || "";
    if (tag === "TEXTAREA" || tag === "BUTTON" || tag === "A") return;
    if (step < totalSteps) {
      event.preventDefault();
      if (validateStep(step)) goTo(step + 1);
    }
  });

  const planSelect = root.querySelector("#snfcc_plan_choice");
  if (planSelect) {
    planSelect.addEventListener("change", syncPlanToClub);
    syncPlanToClub();
  }
})();
