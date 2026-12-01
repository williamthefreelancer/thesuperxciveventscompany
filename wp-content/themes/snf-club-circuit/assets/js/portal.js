(() => {
  const messagesRoot = document.querySelector("[data-snfcc-messages]");
  if (messagesRoot) {
    const threads = messagesRoot.querySelectorAll("[data-thread-id]");
    const panes = messagesRoot.querySelectorAll("[data-thread-pane]");

    const activate = (id) => {
      threads.forEach((btn) => {
        const on = btn.getAttribute("data-thread-id") === id;
        btn.classList.toggle("is-active", on);
        btn.setAttribute("aria-pressed", on ? "true" : "false");
        if (on) btn.classList.remove("is-unread");
      });
      panes.forEach((pane) => {
        const on = pane.getAttribute("data-thread-pane") === id;
        pane.classList.toggle("is-active", on);
        if (on) pane.removeAttribute("hidden");
        else pane.setAttribute("hidden", "");
      });
    };

    threads.forEach((btn) => {
      btn.addEventListener("click", () => activate(btn.getAttribute("data-thread-id")));
    });

    messagesRoot.querySelectorAll("[data-thread-composer]").forEach((form) => {
      form.addEventListener("submit", (event) => {
        event.preventDefault();
        const field = form.querySelector("textarea");
        const text = field && field.value.trim();
        if (!text) return;

        const pane = form.closest(".snfcc-messages__pane");
        const feed = pane && pane.querySelector(".snfcc-messages__feed");
        if (!feed) return;

        const bubble = document.createElement("div");
        bubble.className = "snfcc-messages__bubble snfcc-messages__bubble--me";
        bubble.innerHTML = `<p></p><time>Now</time>`;
        bubble.querySelector("p").textContent = text;
        feed.appendChild(bubble);
        feed.scrollTop = feed.scrollHeight;
        field.value = "";
      });
    });
  }

  const directoryRoot = document.querySelector("[data-snfcc-directory]");
  if (directoryRoot) {
    const input = directoryRoot.querySelector("[data-directory-search]");
    const items = directoryRoot.querySelectorAll("[data-directory-item]");
    const empty = directoryRoot.querySelector("[data-directory-empty]");

    if (input) {
      input.addEventListener("input", () => {
        const q = input.value.trim().toLowerCase();
        let visible = 0;
        items.forEach((item) => {
          const hay = item.getAttribute("data-search") || "";
          const show = !q || hay.includes(q);
          item.hidden = !show;
          if (show) visible += 1;
        });
        if (empty) empty.hidden = visible > 0;
      });
    }
  }

  const clubsRoot = document.querySelector("[data-snfcc-find-clubs]");
  const clubInputs = document.querySelectorAll("[data-clubs-search]");

  if (clubInputs.length) {
    const items = clubsRoot ? clubsRoot.querySelectorAll("[data-clubs-item]") : [];
    const empty = clubsRoot ? clubsRoot.querySelector("[data-clubs-empty]") : null;

    const filterClubs = (q) => {
      if (!clubsRoot) return;
      const query = q.trim().toLowerCase();
      let visible = 0;
      items.forEach((item) => {
        const hay = item.getAttribute("data-search") || "";
        const show = !query || hay.includes(query);
        item.hidden = !show;
        if (show) visible += 1;
      });
      if (empty) empty.hidden = visible > 0;
    };

    clubInputs.forEach((input) => {
      if (clubsRoot && input.value) {
        filterClubs(input.value);
      }

      input.addEventListener("input", () => {
        const q = input.value;
        clubInputs.forEach((other) => {
          if (other !== input) other.value = q;
        });
        if (clubsRoot) {
          filterClubs(q);
          return;
        }
      });

      const form = input.closest("form");
      if (form && !clubsRoot) {
        form.addEventListener("submit", (event) => {
          const url = input.getAttribute("data-clubs-search-url");
          if (!url) return;
          event.preventDefault();
          const q = input.value.trim();
          window.location.href = q ? `${url}${url.includes("?") ? "&" : "?"}q=${encodeURIComponent(q)}` : url;
        });
      }
    });
  }
})();
