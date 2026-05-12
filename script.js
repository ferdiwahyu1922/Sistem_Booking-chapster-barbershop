(function () {
  "use strict";

  function $(selector, root) {
    return (root || document).querySelector(selector);
  }

  function $all(selector, root) {
    return Array.prototype.slice.call((root || document).querySelectorAll(selector));
  }

  function initNav() {
    var toggle = $(".nav-toggle");
    var nav = $("#siteNav");

    if (!toggle || !nav) return;

    function setExpanded(state) {
      toggle.setAttribute("aria-expanded", state ? "true" : "false");
    }

    toggle.addEventListener("click", function () {
      nav.classList.toggle("open");
      setExpanded(nav.classList.contains("open"));
    });

    $all("#siteNav a").forEach(function (link) {
      link.addEventListener("click", function () {
        if (nav.classList.contains("open")) {
          nav.classList.remove("open");
          setExpanded(false);
        }
      });
    });

    document.addEventListener("click", function (e) {
      var isInside = nav.contains(e.target) || toggle.contains(e.target);
      if (!isInside && nav.classList.contains("open")) {
        nav.classList.remove("open");
        setExpanded(false);
      }
    });
  }

  function setActiveNav() {
    var file = location.pathname.split("/").pop();
    if (file === "") file = "index.html";

    $all("#siteNav a").forEach(function (a) {
      var href = a.getAttribute("href");
      if (href === file) {
        a.classList.add("active");
      }
    });
  }

  function initGallery() {
    var modal = $("#modal");
    var modalImg = $("#modalImg");
    var modalCaption = $("#modalCaption");
    var modalTitle = $("#modalTitle");
    var btnClose = $("#modalClose");

    if (!modal || !modalImg || !btnClose) return;

    function openModal(src, title, caption) {
      modalImg.src = src;
      modalImg.alt = title || "Foto galeri";
      if (modalTitle) modalTitle.textContent = title || "Preview";
      if (modalCaption) modalCaption.textContent = caption || "";
      modal.classList.add("open");
      document.body.style.overflow = "hidden";
    }

    function closeModal() {
      modal.classList.remove("open");
      document.body.style.overflow = "";
    }

    $all(".gallery-item").forEach(function (item) {
      item.addEventListener("click", function () {
        var img = $("img", item);
        var cap = $(".gallery-caption", item);
        if (!img) return;

        openModal(img.getAttribute("src"), img.getAttribute("alt"), cap ? cap.textContent : "");
      });
    });

    btnClose.addEventListener("click", closeModal);

    modal.addEventListener("click", function (e) {

      if (e.target === modal) closeModal();
    });

    document.addEventListener("keydown", function (e) {
      if (e.key === "Escape" && modal.classList.contains("open")) {
        closeModal();
      }
    });
  }


  function initForm() {
    var form = $("#contactForm");
    var msg = $("#formMsg");

    if (!form) return;

    function showError(id, text) {
      var el = $("#err_" + id);
      if (el) el.textContent = text || "";
    }

    function cleanErrors() {
      ["nama", "email", "topik", "pesan"].forEach(function (k) {
        showError(k, "");
      });
    }

    function isEmail(val) {

      return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val);
    }

    form.addEventListener("submit", function (e) {
      e.preventDefault();
      cleanErrors();

      var nama = $("#nama").value.trim();
      var email = $("#email").value.trim();
      var topik = $("#topik").value;
      var pesan = $("#pesan").value.trim();

      var ok = true;

      if (nama.length < 2) {
        showError("nama", "Nama minimal 2 karakter.");
        ok = false;
      }

      if (!isEmail(email)) {
        showError("email", "Email tidak valid.");
        ok = false;
      }

      if (topik === "") {
        showError("topik", "Silakan pilih topik.");
        ok = false;
      }

      if (pesan === "") {
        showError("pesan", "Pesan tidak boleh kosong.");
        ok = false;
      }

      if (!ok) return;
 
      const form = document.getElementById("contactForm");
      const overlay = document.getElementById("successOverlay");
      const closeBtn = document.getElementById("closeSuccess");

      if(form){
        form.addEventListener("submit", function(e){
        e.preventDefault();

      overlay.classList.add("show");
      overlay.setAttribute("aria-hidden", "false");

      form.reset();
    });
  }

      if(closeBtn){
        closeBtn.addEventListener("click", () => {
      overlay.classList.remove("show");
      overlay.setAttribute("aria-hidden", "true");
    });
  }

    },

      form.reset());
  };

  document.addEventListener("DOMContentLoaded", function () {
    initNav();
    setActiveNav();
    initGallery();
    initForm();

    var y = document.getElementById("year");
    if (y) y.textContent = String(new Date().getFullYear());
  });

})();