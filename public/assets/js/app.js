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

  /* Reveal in view. */
  var reveals = $$(".reveal");
  if ("IntersectionObserver" in window && reveals.length) {
    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        var delay = entry.target.style.getPropertyValue("--reveal-delay") || "0ms";
        entry.target.style.transitionDelay = delay;
        entry.target.classList.add("is-visible");
        observer.unobserve(entry.target);
      });
    }, { rootMargin: "0px 0px -8% 0px", threshold: 0.08 });
    reveals.forEach(function (node) { observer.observe(node); });
  } else {
    reveals.forEach(function (node) { node.classList.add("is-visible"); });
  }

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

  /* Hero canvas: a slow, generated colour field. */
  function initHeroCanvas() {
    var canvas = document.getElementById("hero-canvas");
    if (!canvas) return;
    var ctx = canvas.getContext("2d");
    if (!ctx) return;
    var reduced = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    var width = 0;
    var height = 0;
    var dpr = 1;
    var frame = 0;
    var particles = [];
    var visible = true;
    var running = false;
    var pointer = { x: 0.5, y: 0.5, tx: 0.5, ty: 0.5, active: false };

    var blobs = [
      { x: 0.34, y: 0.28, r: 0.47, color: "43,59,255", speed: 0.00027, ax: 0.09, ay: 0.06, phase: 0.3 },
      { x: 0.72, y: 0.55, r: 0.38, color: "255,75,39", speed: 0.00019, ax: 0.12, ay: 0.08, phase: 2.2 },
      { x: 0.48, y: 0.76, r: 0.34, color: "216,255,62", speed: 0.00023, ax: 0.1, ay: 0.05, phase: 4.4 },
      { x: 0.58, y: 0.38, r: 0.2, color: "241,236,225", speed: 0.00031, ax: 0.16, ay: 0.12, phase: 1.4 }
    ];

    function resize() {
      var rect = canvas.getBoundingClientRect();
      width = Math.max(1, rect.width);
      height = Math.max(1, rect.height);
      dpr = Math.min(window.devicePixelRatio || 1, 2);
      canvas.width = Math.round(width * dpr);
      canvas.height = Math.round(height * dpr);
      ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
      particles = [];
      var count = Math.round((width * height) / 7600);
      for (var i = 0; i < Math.min(130, count); i++) {
        particles.push({
          x: Math.random(),
          y: Math.random(),
          r: Math.random() * 1.2 + 0.25,
          a: Math.random() * 0.55 + 0.1,
          p: Math.random() * Math.PI * 2
        });
      }
      draw(performance.now());
    }

    function draw(time) {
      if (!width || !height) return;
      frame = time;
      ctx.globalCompositeOperation = "source-over";
      ctx.fillStyle = "#08080b";
      ctx.fillRect(0, 0, width, height);

      pointer.x += (pointer.tx - pointer.x) * 0.06;
      pointer.y += (pointer.ty - pointer.y) * 0.06;
      var reach = pointer.active ? 0.12 : 0;
      var pullX = (pointer.x - 0.5) * reach;
      var pullY = (pointer.y - 0.5) * reach;

      ctx.globalCompositeOperation = "lighter";
      blobs.forEach(function (blob) {
        var driftX = Math.sin(time * blob.speed + blob.phase) * blob.ax;
        var driftY = Math.cos(time * blob.speed * 1.4 + blob.phase) * blob.ay;
        var cx = (blob.x + driftX + pullX * (0.6 + blob.r)) * width;
        var cy = (blob.y + driftY + pullY * (0.6 + blob.r)) * height;
        var radius = blob.r * Math.max(width, height) * (1 + Math.sin(time * 0.0004 + blob.phase) * 0.08);
        var gradient = ctx.createRadialGradient(cx, cy, 0, cx, cy, radius);
        gradient.addColorStop(0, "rgba(" + blob.color + ",0.58)");
        gradient.addColorStop(0.36, "rgba(" + blob.color + ",0.22)");
        gradient.addColorStop(0.72, "rgba(" + blob.color + ",0.055)");
        gradient.addColorStop(1, "rgba(" + blob.color + ",0)");
        ctx.fillStyle = gradient;
        ctx.fillRect(0, 0, width, height);
      });

      ctx.globalCompositeOperation = "source-over";
      var centerX = width * 0.5;
      var centerY = height * 0.48;
      ctx.save();
      ctx.translate(centerX, centerY);
      ctx.rotate(time * 0.00005);
      ctx.strokeStyle = "rgba(216,255,62,0.36)";
      ctx.lineWidth = 0.8;
      for (var ring = 0; ring < 4; ring++) {
        ctx.beginPath();
        ctx.ellipse(0, 0, width * (0.19 + ring * 0.055), height * (0.15 + ring * 0.055), ring * 0.32, 0, Math.PI * 2);
        ctx.stroke();
      }
      ctx.restore();

      ctx.strokeStyle = "rgba(241,236,225,0.1)";
      ctx.lineWidth = 0.6;
      ctx.beginPath();
      ctx.moveTo(width * 0.5, height * 0.16);
      ctx.lineTo(width * 0.5, height * 0.84);
      ctx.stroke();

      particles.forEach(function (p) {
        var alpha = p.a * (0.55 + Math.sin(time * 0.001 + p.p) * 0.45);
        ctx.fillStyle = "rgba(241,236,225," + alpha.toFixed(3) + ")";
        ctx.beginPath();
        ctx.arc(p.x * width, p.y * height, p.r, 0, Math.PI * 2);
        ctx.fill();
      });

      if (pointer.active) {
        ctx.strokeStyle = "rgba(216,255,62,0.42)";
        ctx.lineWidth = 0.7;
        ctx.beginPath();
        ctx.arc(pointer.x * width, pointer.y * height, 15, 0, Math.PI * 2);
        ctx.stroke();
        ctx.fillStyle = "rgba(216,255,62,0.85)";
        ctx.fillRect(pointer.x * width - 2, pointer.y * height - 2, 4, 4);
      }

      var vignette = ctx.createRadialGradient(width * 0.5, height * 0.45, height * 0.2, width * 0.5, height * 0.5, height * 0.82);
      vignette.addColorStop(0, "rgba(0,0,0,0)");
      vignette.addColorStop(1, "rgba(0,0,0,0.5)");
      ctx.fillStyle = vignette;
      ctx.fillRect(0, 0, width, height);
    }

    function loop(time) {
      if (!running) return;
      if (time - frame > 32) draw(time);
      window.requestAnimationFrame(loop);
    }

    function start() {
      if (reduced || running) return;
      running = true;
      window.requestAnimationFrame(loop);
    }

    function stop() {
      running = false;
    }

    on(canvas, "pointermove", function (event) {
      var rect = canvas.getBoundingClientRect();
      pointer.tx = Math.min(1, Math.max(0, (event.clientX - rect.left) / rect.width));
      pointer.ty = Math.min(1, Math.max(0, (event.clientY - rect.top) / rect.height));
      pointer.active = true;
      if (reduced) draw(performance.now());
    });
    on(canvas, "pointerleave", function () {
      pointer.active = false;
      if (reduced) draw(performance.now());
    });

    resize();
    if ("ResizeObserver" in window) {
      var ro = new ResizeObserver(function () { resize(); });
      ro.observe(canvas);
    } else {
      on(window, "resize", resize);
    }
    if ("IntersectionObserver" in window) {
      var visibility = new IntersectionObserver(function (entries) {
        visible = entries[0].isIntersecting;
        if (visible) start(); else stop();
      }, { threshold: 0.01 });
      visibility.observe(canvas);
    } else {
      start();
    }
    on(document, "visibilitychange", function () {
      if (document.hidden) stop();
      else if (visible) start();
    });
  }

  initHeroCanvas();
})();
