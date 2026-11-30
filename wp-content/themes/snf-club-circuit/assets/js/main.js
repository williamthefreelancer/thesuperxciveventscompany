(() => {
  const header = document.querySelector(".snfcc-header");
  const toggle = document.querySelector(".snfcc-nav-toggle");
  const mobileNav = document.querySelector(".snfcc-mobile-nav");
  const revealItems = document.querySelectorAll(".snfcc-club-row, .snfcc-steps li");

  const onScroll = () => {
    if (!header) return;
    header.classList.toggle("is-scrolled", window.scrollY > 24);
  };

  onScroll();
  window.addEventListener("scroll", onScroll, { passive: true });

  if (toggle && mobileNav) {
    toggle.addEventListener("click", () => {
      const open = toggle.getAttribute("aria-expanded") === "true";
      toggle.setAttribute("aria-expanded", String(!open));
      mobileNav.classList.toggle("is-open", !open);
      document.body.style.overflow = open ? "" : "hidden";
    });

    mobileNav.querySelectorAll("a").forEach((link) => {
      link.addEventListener("click", () => {
        toggle.setAttribute("aria-expanded", "false");
        mobileNav.classList.remove("is-open");
        document.body.style.overflow = "";
      });
    });
  }

  const accountNav = document.querySelector(".snfcc-wc-account__nav");
  if (accountNav) {
    accountNav.querySelectorAll(".snfcc-wc-account__nav-toggle").forEach((button) => {
      button.addEventListener("click", () => {
        const expanded = button.getAttribute("aria-expanded") === "true";
        const controls = button.getAttribute("aria-controls");
        const submenu = controls ? document.getElementById(controls) : null;
        const item = button.closest(".snfcc-wc-account__nav-item--has-children");

        button.setAttribute("aria-expanded", String(!expanded));
        if (submenu) {
          if (expanded) {
            submenu.setAttribute("hidden", "");
          } else {
            submenu.removeAttribute("hidden");
          }
        }
        if (item) {
          item.classList.toggle("is-open", !expanded);
        }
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
})();
