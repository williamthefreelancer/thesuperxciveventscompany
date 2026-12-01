(() => {
  const header = document.querySelector(".snfcc-header");
  const toggle = document.querySelector(".snfcc-nav-toggle");
  const mobileNav = document.querySelector(".snfcc-mobile-nav");
  const revealItems = document.querySelectorAll(
    ".snfcc-club-row, .snfcc-path__item, .snfcc-steps li, .snfcc-qualify-steps__item"
  );
  const productSwitcher = document.querySelector("[data-snfcc-product-switcher]");
  const productTrigger = productSwitcher
    ? productSwitcher.querySelector("[data-snfcc-product-switcher-trigger]")
    : null;
  const productMenu = productSwitcher
    ? productSwitcher.querySelector("[data-snfcc-product-switcher-menu]")
    : null;

  const closeProductSwitcher = () => {
    if (!productSwitcher || !productTrigger || !productMenu) return;
    productSwitcher.classList.remove("is-open");
    productTrigger.setAttribute("aria-expanded", "false");
    productMenu.hidden = true;
  };

  const openProductSwitcher = () => {
    if (!productSwitcher || !productTrigger || !productMenu) return;
    productSwitcher.classList.add("is-open");
    productTrigger.setAttribute("aria-expanded", "true");
    productMenu.hidden = false;
  };

  const onScroll = () => {
    if (!header) return;
    header.classList.toggle("is-scrolled", window.scrollY > 24);
  };

  onScroll();
  window.addEventListener("scroll", onScroll, { passive: true });

  if (productTrigger && productMenu) {
    productTrigger.addEventListener("click", (event) => {
      event.stopPropagation();
      if (productSwitcher.classList.contains("is-open")) {
        closeProductSwitcher();
      } else {
        openProductSwitcher();
      }
    });

    document.addEventListener("click", (event) => {
      if (productSwitcher && !productSwitcher.contains(event.target)) {
        closeProductSwitcher();
      }
    });

    document.addEventListener("keydown", (event) => {
      if (event.key === "Escape") {
        closeProductSwitcher();
      }
    });
  }

  if (toggle && mobileNav) {
    toggle.addEventListener("click", () => {
      const open = toggle.getAttribute("aria-expanded") === "true";
      toggle.setAttribute("aria-expanded", String(!open));
      mobileNav.classList.toggle("is-open", !open);
      document.body.style.overflow = open ? "" : "hidden";
      closeProductSwitcher();
    });

    mobileNav.querySelectorAll("a").forEach((link) => {
      link.addEventListener("click", () => {
        toggle.setAttribute("aria-expanded", "false");
        mobileNav.classList.remove("is-open");
        document.body.style.overflow = "";
      });
    });
  }

  if ("IntersectionObserver" in window && revealItems.length) {
    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (!entry.isIntersecting) return;
          entry.target.classList.add("is-visible");
          observer.unobserve(entry.target);
        });
      },
      { threshold: 0.18, rootMargin: "0px 0px -8% 0px" }
    );
    revealItems.forEach((el) => observer.observe(el));
  } else {
    revealItems.forEach((el) => el.classList.add("is-visible"));
  }

  document.querySelectorAll("[data-snfcc-help-toggle]").forEach((button) => {
    const panelId = button.getAttribute("aria-controls");
    const panel = panelId ? document.getElementById(panelId) : null;
    if (!panel) return;

    button.addEventListener("click", () => {
      const open = button.getAttribute("aria-expanded") === "true";
      button.setAttribute("aria-expanded", String(!open));
      panel.hidden = open;
    });
  });

  const membershipInput = document.getElementById("snfcc_membership_number");
  if (membershipInput) {
    membershipInput.addEventListener("input", () => {
      const cleaned = membershipInput.value
        .toUpperCase()
        .replace(/[^A-Z0-9]/g, "")
        .slice(0, 5);
      if (membershipInput.value !== cleaned) {
        membershipInput.value = cleaned;
      }
    });
  }
})();
