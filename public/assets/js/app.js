/* FETACHINO studio — interface behaviour. No dependencies. */
(function () {
  "use strict";

  document.documentElement.classList.add("js");

  var $ = function (selector, scope) {
    return (scope || document).querySelector(selector);
  };
  var $$ = function (selector, scope) {
    return Array.prototype.slice.call((scope || document).querySelectorAll(selector));
  };
  var on = function (target, event, handler, options) {
    if (target) target.addEventListener(event, handler, options || false);
  };
  var moneyFormat = new Intl.NumberFormat("en-US", { style: "currency", currency: "USD" });

  function bodyLock() {
    var drawer = $("[data-cart-drawer]");
    var menu = $("[data-mobile-menu]");
    var drawerOpen = drawer && drawer.classList.contains("is-open");
    var menuOpen = menu && menu.classList.contains("is-open");
    document.body.classList.toggle("drawer-open", Boolean(drawerOpen));
    document.body.classList.toggle("menu-open", Boolean(menuOpen));
  }

  function getCsrf() {
    var input = document.querySelector('input[name="_token"]');
    return input ? input.value : "";
  }

  function showToast(message, type) {
    var stack = $(".toast-stack");
    if (!stack) {
      stack = document.createElement("div");
      stack.className = "toast-stack";
      stack.setAttribute("aria-live", "polite");
      document.body.appendChild(stack);
    }
    var toast = document.createElement("div");
    toast.className = "toast toast--" + (type || "success");
    var dot = document.createElement("span");
    dot.className = "toast__dot";
    var copy = document.createElement("p");
    copy.textContent = message;
    var close = document.createElement("button");
    close.type = "button";
    close.setAttribute("aria-label", "Dismiss");
    close.textContent = "×";
    close.addEventListener("click", function () { dismissToast(toast); });
    toast.appendChild(dot);
    toast.appendChild(copy);
    toast.appendChild(close);
    stack.appendChild(toast);
    window.setTimeout(function () { dismissToast(toast); }, 5600);
  }

  function dismissToast(toast) {
    if (!toast || toast.classList.contains("is-leaving")) return;
    toast.classList.add("is-leaving");
    window.setTimeout(function () {
      if (toast.parentNode) toast.parentNode.removeChild(toast);
    }, 320);
  }

  $$("[data-toast]").forEach(function (toast) {
    on($("[data-toast-close]", toast), "click", function () { dismissToast(toast); });
    window.setTimeout(function () { dismissToast(toast); }, 6500);
  });

  /* Header: hide on scroll down, return on scroll up. */
  var header = $("[data-header]");
  var lastScroll = window.scrollY;
  var ticking = false;
  function onScroll() {
    var y = window.scrollY;
    if (header) {
      header.classList.toggle("is-scrolled", y > 8);
      if (y > 260 && y > lastScroll + 4) {
        if (!document.body.classList.contains("menu-open")) header.classList.add("is-hidden");
      } else if (y < lastScroll - 4 || y < 80) {
        header.classList.remove("is-hidden");
      }
    }
    lastScroll = y;
    updateReadingProgress();
    ticking = false;
  }
  on(window, "scroll", function () {
    if (!ticking) {
      window.requestAnimationFrame(onScroll);
      ticking = true;
    }
  }, { passive: true });

  /* Mobile navigation. */
  var menu = $("[data-mobile-menu]");
  var menuOpenBtn = $("[data-menu-open]");
  var menuCloseBtn = $("[data-menu-close]");
  var previousFocus = null;

  function openMenu() {
    if (!menu) return;
    previousFocus = document.activeElement;
    menu.classList.add("is-open");
    menu.setAttribute("aria-hidden", "false");
    if (menuOpenBtn) menuOpenBtn.setAttribute("aria-expanded", "true");
    if (header) header.classList.remove("is-hidden");
    bodyLock();
    window.setTimeout(function () { if (menuCloseBtn) menuCloseBtn.focus(); }, 250);
  }

  function closeMenu() {
    if (!menu) return;
    menu.classList.remove("is-open");
    menu.setAttribute("aria-hidden", "true");
    if (menuOpenBtn) menuOpenBtn.setAttribute("aria-expanded", "false");
    bodyLock();
    if (previousFocus && previousFocus.focus) previousFocus.focus();
  }

  on(menuOpenBtn, "click", openMenu);
  on(menuCloseBtn, "click", closeMenu);

  /* Cart drawer. */
  var drawer = $("[data-cart-drawer]");
  var overlay = $("[data-drawer-overlay]");
  var drawerBody = $("[data-cart-body]");
  var drawerClose = $("[data-cart-close]");
  var drawerFocus = null;
  var overlayTimer = null;

  function openDrawer(load) {
    if (!drawer) return;
    drawerFocus = document.activeElement;
    if (overlay) {
      if (overlayTimer) window.clearTimeout(overlayTimer);
      overlay.hidden = false;
      window.requestAnimationFrame(function () { overlay.classList.add("is-visible"); });
    }
    drawer.classList.add("is-open");
    drawer.setAttribute("aria-hidden", "false");
    bodyLock();
    if (header) header.classList.remove("is-hidden");
    if (load !== false) loadCart();
    window.setTimeout(function () { if (drawerClose) drawerClose.focus(); }, 280);
  }

  function closeDrawer() {
    if (!drawer) return;
    drawer.classList.remove("is-open");
    drawer.setAttribute("aria-hidden", "true");
    if (overlay) {
      overlay.classList.remove("is-visible");
      overlayTimer = window.setTimeout(function () { overlay.hidden = true; }, 360);
    }
    bodyLock();
    if (drawerFocus && drawerFocus.focus) drawerFocus.focus();
  }

  $$("[data-cart-open]").forEach(function (link) {
    on(link, "click", function (event) {
      if (!drawer) return;
      event.preventDefault();
      openDrawer(true);
    });
  });
  on(drawerClose, "click", closeDrawer);
  on(overlay, "click", closeDrawer);

  function el(tag, className, text) {
    var node = document.createElement(tag);
    if (className) node.className = className;
    if (typeof text === "string") node.textContent = text;
    return node;
  }

  function renderCart(cart) {
    if (!drawerBody) return;
    drawerBody.innerHTML = "";
    var count = Number(cart.count || 0);
    if (!cart.items || cart.items.length === 0) {
      var empty = el("div", "drawer-empty");
      empty.appendChild(el("span", "mono-label", "Nothing selected"));
      empty.appendChild(el("strong", null, "A little room for something good."));
      empty.appendChild(el("p", null, "The current chapter holds six editions, each numbered and made to last."));
      var browse = el("a", "text-link", "Find an edition");
      browse.href = "/shop";
      empty.appendChild(browse);
      drawerBody.appendChild(empty);
    } else {
      cart.items.forEach(function (item) {
        var row = el("div", "drawer-item");
        var imageLink = el("a", "drawer-item__image");
        imageLink.href = item.url || ("/shop/" + item.slug);
        var image = document.createElement("img");
        image.src = item.image;
        image.alt = item.title;
        image.width = 900;
        image.height = 1125;
        image.loading = "lazy";
        imageLink.appendChild(image);
        row.appendChild(imageLink);

        var copy = el("div", "drawer-item__copy");
        copy.appendChild(el("span", null, item.medium || "Edition"));
        var title = el("strong", null, item.title);
        copy.appendChild(title);
        copy.appendChild(el("span", null, "Qty " + item.quantity + " · " + (item.price || "")));
        var remove = el("button", null, "Remove");
        remove.type = "button";
        remove.setAttribute("data-drawer-remove", String(item.id));
        copy.appendChild(remove);
        row.appendChild(copy);
        row.appendChild(el("span", "drawer-item__price", item.line_total || ""));
        drawerBody.appendChild(row);
      });
    }

    var countLabel = $("[data-cart-count-label]");
    if (countLabel) countLabel.textContent = "(" + count + ")";
    updateCartCount(count);
    var subtotal = $("[data-cart-subtotal]");
    if (subtotal) subtotal.textContent = cart.subtotal || moneyFormat.format(0);
  }

  function updateCartCount(count) {
    var value = Number(count || 0);
    $$("[data-cart-count]").forEach(function (node) {
      node.textContent = String(value).padStart(2, "0");
    });
    var bag = $("[data-cart-open]");
    if (bag) bag.setAttribute("aria-label", "Open bag, " + value + (value === 1 ? " item" : " items"));
  }

  function loadCart() {
    if (!drawerBody) return;
    drawerBody.innerHTML = '<p class="cart-drawer__loading">Opening your bag…</p>';
    fetch("/api/cart", { headers: { "Accept": "application/json" }, credentials: "same-origin" })
      .then(function (response) { return response.json(); })
      .then(renderCart)
      .catch(function () {
        drawerBody.innerHTML = '<p class="cart-drawer__loading">The bag could not be opened. Please refresh.</p>';
      });
  }

  on(drawerBody, "click", function (event) {
    var button = event.target.closest("[data-drawer-remove]");
    if (!button) return;
    button.disabled = true;
    button.textContent = "Removing…";
    var data = new FormData();
    data.append("_token", getCsrf());
    data.append("product_id", button.getAttribute("data-drawer-remove"));
    fetch("/cart/remove", {
      method: "POST",
      headers: { "Accept": "application/json", "X-Requested-With": "XMLHttpRequest" },
      body: data,
      credentials: "same-origin"
    })
      .then(function (response) { return response.json(); })
      .then(function (payload) {
        renderCart(payload.cart);
        showToast(payload.message || "Edition removed.", "success");
      })
      .catch(function () {
        button.disabled = false;
        button.textContent = "Remove";
        showToast("That did not go through. Please try again.", "error");
      });
  });

  /* Add to bag without leaving the page. */
  $$("form[data-add-to-cart]").forEach(function (form) {
    on(form, "submit", function (event) {
      event.preventDefault();
      var button = form.querySelector('button[type="submit"]');
      if (!button || button.disabled) return;
      var original = button.innerHTML;
      button.disabled = true;
      button.textContent = "Adding…";
      fetch(form.action, {
        method: "POST",
        headers: { "Accept": "application/json", "X-Requested-With": "XMLHttpRequest" },
        body: new FormData(form),
        credentials: "same-origin"
      })
        .then(function (response) { return response.json(); })
        .then(function (payload) {
          if (payload.cart) {
            updateCartCount(payload.cart.count);
            renderCart(payload.cart);
          }
          showToast(payload.message || "Added to the bag.", payload.ok ? "success" : "error");
          if (payload.ok) openDrawer(false);
        })
        .catch(function () {
          showToast("The studio could not add that edition. Please try again.", "error");
        })
        .then(function () {
          button.disabled = false;
          button.innerHTML = original;
        });
    });
  });

  /* Quantity steppers. */
  $$("[data-quantity]").forEach(function (control) {
    var input = $('input[type="number"]', control);
    if (!input) return;
    function step(direction) {
      var min = Number(input.min || 1);
      var max = Number(input.max || 99);
      var value = Number(input.value || min);
      input.value = String(Math.min(max, Math.max(min, value + direction)));
      input.dispatchEvent(new Event("change", { bubbles: true }));
    }
    on($("[data-qty-minus]", control), "click", function () { step(-1); });
    on($("[data-qty-plus]", control), "click", function () { step(1); });
  });

  /* Password reveal. */
  $$("[data-password-toggle]").forEach(function (button) {
    on(button, "click", function () {
      var wrap = button.closest(".password-wrap");
      var input = wrap ? $("input", wrap) : null;
      if (!input) return;
      var show = input.type === "password";
      input.type = show ? "text" : "password";
      button.textContent = show ? "Hide" : "Show";
      button.setAttribute("aria-pressed", show ? "true" : "false");
    });
  });

  /* Newsletter. */
  $$("form[data-newsletter-form]").forEach(function (form) {
    on(form, "submit", function (event) {
      event.preventDefault();
      var button = form.querySelector('button[type="submit"]');
      var original = button ? button.innerHTML : "";
      if (button) {
        button.disabled = true;
        button.textContent = "Joining…";
      }
      fetch(form.action, {
        method: "POST",
        headers: { "Accept": "application/json", "X-Requested-With": "XMLHttpRequest" },
        body: new FormData(form),
        credentials: "same-origin"
      })
        .then(function (response) { return response.json(); })
        .then(function (payload) {
          showToast(payload.message || "You are on the list.", payload.ok ? "success" : "error");
          if (payload.ok) form.reset();
        })
        .catch(function () {
          showToast("The list is resting. Please try again shortly.", "error");
        })
        .then(function () {
          if (button) {
            button.disabled = false;
            button.innerHTML = original;
          }
        });
    });
  });

  /* Destructive actions. */
  $$("form").forEach(function (form) {
    var trigger = form.querySelector("[data-confirm]");
    if (!trigger) return;
    on(form, "submit", function (event) {
      var submitter = event.submitter || trigger;
      var message = submitter.getAttribute("data-confirm") || "Are you sure?";
      if (!window.confirm(message)) event.preventDefault();
    });
  });

  /* Reading progress. */
  var progress = $("[data-reading-progress]");
  var articleBody = $(".article__body");
  function updateReadingProgress() {
    if (!progress) return;
    var start = articleBody ? articleBody.offsetTop - 260 : 0;
    var height = articleBody ? articleBody.offsetHeight : document.documentElement.scrollHeight;
    var ratio = (window.scrollY - start) / Math.max(1, height - window.innerHeight + 260);
    progress.style.width = String(Math.min(100, Math.max(0, ratio * 100))) + "%";
  }

  /* Studio clock (Dakar). */
  var clock = $("[data-studio-clock]");
  var dateNode = $("[data-studio-date]");
  function tickClock() {
    if (!clock) return;
    var now = new Date();
    var time;
    var date;
    try {
      time = new Intl.DateTimeFormat("en-GB", { timeZone: "Africa/Dakar", hour: "2-digit", minute: "2-digit", second: "2-digit", hour12: false }).format(now);
      date = new Intl.DateTimeFormat("en-GB", { timeZone: "Africa/Dakar", weekday: "short", day: "2-digit", month: "short" }).format(now).toUpperCase();
    } catch (e) {
      time = now.toLocaleTimeString("en-GB");
      date = now.toDateString().toUpperCase();
    }
    clock.textContent = time;
    if (dateNode) dateNode.textContent = date + " / GMT";
  }
  tickClock();
  if (clock) window.setInterval(tickClock, 1000);

  /* Admin navigation. */
  var adminToggle = $("[data-admin-menu]");
  var adminSidebar = $("[data-admin-sidebar]");
  function closeAdmin() {
    if (!adminSidebar) return;
    adminSidebar.classList.remove("is-open");
    document.body.classList.remove("admin-nav-open");
    if (adminToggle) adminToggle.setAttribute("aria-expanded", "false");
  }
  on(adminToggle, "click", function () {
    if (!adminSidebar) return;
    var open = !adminSidebar.classList.contains("is-open");
    adminSidebar.classList.toggle("is-open", open);
    document.body.classList.toggle("admin-nav-open", open);
    adminToggle.setAttribute("aria-expanded", open ? "true" : "false");
  });
  on($(".admin-main"), "click", function (event) {
    if (!document.body.classList.contains("admin-nav-open")) return;
    if (event.target.closest("[data-admin-menu]")) return;
    closeAdmin();
  });

  /* Admin media and colour controls. */
  $$("[data-image-select]").forEach(function (select) {
    on(select, "change", function () {
      var preview = $("[data-image-preview]");
      if (preview) preview.src = "/" + select.value.replace(/^\/+/, "");
    });
  });
  $$("[data-color-input]").forEach(function (color) {
    var wrap = color.closest(".color-input");
    var text = wrap ? $("[data-color-text]", wrap) : null;
    on(color, "input", function () { if (text) text.value = color.value; });
    on(text, "input", function () {
      if (/^#[0-9a-fA-F]{6}$/.test(text.value)) color.value = text.value;
    });
  });

  /* Escape closes every layer. */
  on(document, "keydown", function (event) {
    if (event.key !== "Escape") return;
    if (drawer && drawer.classList.contains("is-open")) closeDrawer();
    if (menu && menu.classList.contains("is-open")) closeMenu();
    if (adminSidebar && adminSidebar.classList.contains("is-open")) closeAdmin();
  });

  /* Keep focus inside the open cart drawer. */
  on(document, "keydown", function (event) {
    if (event.key !== "Tab" || !drawer || !drawer.classList.contains("is-open")) return;
    var focusable = $$('a[href], button:not([disabled]), input:not([disabled]), [tabindex]:not([tabindex="-1"])', drawer).filter(function (node) {
      return node.offsetParent !== null;
    });
    if (!focusable.length) return;
    var first = focusable[0];
    var last = focusable[focusable.length - 1];
    if (event.shiftKey && document.activeElement === first) {
      event.preventDefault();
      last.focus();
    } else if (!event.shiftKey && document.activeElement === last) {
      event.preventDefault();
      first.focus();
    }
  });
})();
