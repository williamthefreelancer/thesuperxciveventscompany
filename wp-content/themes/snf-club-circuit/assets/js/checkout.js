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
  const billingMount = root.querySelector("[data-checkout-billing-mount]");
  const payMount = root.querySelector("[data-checkout-pay-mount]");
  const orderReview = root.querySelector("[data-checkout-order-review]");
  const contactMount = root.querySelector(".snfcc-checkout-panel__fields--contact");

  const contactKeys = new Set([
    "billing_email",
    "account_username",
    "account_password",
    "account_password-2",
  ]);

  let step = 1;
  let organized = false;

  const prefersReducedMotion = () =>
    window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  const isContactField = (row) => {
    if (!row) return false;
    if (
      row.classList.contains("create-account") ||
      row.classList.contains("woocommerce-account-fields") ||
      row.id === "account_fields"
    ) {
      return true;
    }
    if (row.querySelector("#createaccount")) return true;

    const input = row.querySelector("input[name], select[name], textarea[name]");
    if (!input || !input.name) return false;
    const name = input.name.replace(/\[\]$/, "");
    return contactKeys.has(name) || name === "createaccount";
  };

  const organizeFields = () => {
    if (organized || !contactMount || !billingMount) return;

    const billingFields = contactMount.querySelector(".woocommerce-billing-fields");
    const wrapper =
      contactMount.querySelector(".woocommerce-billing-fields__field-wrapper") ||
      billingFields;

    if (wrapper) {
      Array.from(wrapper.children).forEach((row) => {
        if (row.matches("h3")) {
          billingMount.appendChild(row);
          return;
        }
        if (!isContactField(row)) {
          billingMount.appendChild(row);
        }
      });
    }

    // Account create fields stay with contact.
    Array.from(
      contactMount.querySelectorAll(
        ".woocommerce-account-fields, .create-account"
      )
    ).forEach((block) => {
      // Already in contact mount — leave.
      if (!contactMount.contains(block)) {
        contactMount.appendChild(block);
      }
    });

    const shipping = contactMount.querySelector(".woocommerce-shipping-fields");
    if (shipping) {
      billingMount.appendChild(shipping);
    }

    const additional = contactMount.querySelector(".woocommerce-additional-fields");
    if (additional) {
      billingMount.appendChild(additional);
    }

    organized = true;
  };

  const movePaymentIntoPayStep = () => {
    if (!payMount || !orderReview) return;
    const payment = orderReview.querySelector("#payment") || document.getElementById("payment");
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

  const validateStep = (current) => {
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
        step === 1 ? "Continue to billing" : "Continue to payment";
    }

    // Move #payment only when the pay step is visible so Stripe/Woo gateways init correctly.
    if (step === totalSteps) {
      movePaymentIntoPayStep();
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
  // Keep #payment in the order review until step 3 — mounting it in a hidden
  // panel breaks Stripe Elements / payment method UIs.
  updateChrome();

  document.body.addEventListener("updated_checkout", () => {
    if (step === totalSteps) {
      movePaymentIntoPayStep();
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
})();
