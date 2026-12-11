// Load Popover polyfill only when native Popover API is unavailable
if (!Object.hasOwn(HTMLElement.prototype, "popover")) {
  const polyfill = document.createElement("script");
  polyfill.src = "https://unpkg.com/@oddbird/popover-polyfill@latest/dist/popover.min.js";
  document.head.appendChild(polyfill);
}

// Responsive navigation bar: switches between collapsed popover and inline wide layout
(function initResponsiveNavigation() {
  const header = document.querySelector(".site-header");
  const inner = document.querySelector(".header-inner");
  const menu = document.getElementById("site-menu");
  const menuButton = document.querySelector(".menu-button");

  if (!header || !inner || !menu || !menuButton) return;

  let lastMeasuredWidth = 0;

  function updateNavLayout() {
    const currentWidth = header.clientWidth;
    const isWide = header.classList.contains("is-wide");

    if (!isWide && currentWidth <= lastMeasuredWidth && lastMeasuredWidth > 0) {
      return;
    }
    lastMeasuredWidth = currentWidth;

    const wasOpen = menu.matches(":popover-open");
    header.classList.add("is-measuring");
    header.classList.add("is-wide");

    const fitsInline = inner.scrollWidth <= inner.clientWidth;

    if (fitsInline) {
      menu.removeAttribute("popover");
      menuButton.setAttribute("aria-expanded", "false");
    } else {
      header.classList.remove("is-wide");
      menu.setAttribute("popover", "auto");
      if (wasOpen && typeof menu.showPopover === "function") {
        menu.showPopover();
      }
    }

    requestAnimationFrame(() => {
      header.classList.remove("is-measuring");
    });
  }

  menu.addEventListener("toggle", (event) => {
    menuButton.setAttribute("aria-expanded", event.newState === "open" ? "true" : "false");
  });

  if (typeof ResizeObserver !== "undefined") {
    const observer = new ResizeObserver(updateNavLayout);
    observer.observe(header);
    observer.observe(menu);
  } else {
    window.addEventListener("resize", updateNavLayout);
  }

  updateNavLayout();
})();

// jQuery Form Validation and UI Interactions
$(document).ready(function () {
  // Update footer year dynamically
  $("#current-year").text(new Date().getFullYear());

  // Print Application button on submit.php
  $("#print-application-btn").on("click", function () {
    window.print();
  });

  // Smooth scroll when clicking Apply Now or navigation anchor links
  $('a[href^="#"]').on("click", function (event) {
    const targetId = $(this).attr("href");
    if (targetId && targetId.length > 1) {
      const $target = $(targetId);
      if ($target.length) {
        event.preventDefault();
        $("html, body").animate({ scrollTop: $target.offset().top - 74 }, 350, function () {
          if (targetId === "#registration-section") {
            $("#full_name").trigger("focus");
          }
        });
      }
    }
  });

  const $form = $("#registration-form");
  if (!$form.length) return;

  const $clientSummary = $("#client-error-summary");
  const $announcer = $("#live-announcer");
  const touchedFields = new Set();

  // Text, date, select, and textarea field IDs
  const textFieldIds = [
    "full_name",
    "dob",
    "email",
    "mobile",
    "address",
    "state",
    "district",
    "pin_code",
    "qualification",
    "institution",
    "score",
    "course",
  ];

  function setFieldError(fieldId, isValid, message) {
    const $input = $("#" + fieldId);
    const errorId = $input.data("error");
    const $errorBox = $("#" + errorId);

    if (isValid) {
      $input.attr("aria-invalid", "false");
      $errorBox.attr("hidden", true);
      $input.removeAttr("aria-describedby");
    } else {
      $input.attr("aria-invalid", "true");
      if (message) {
        $errorBox.find(".error-text").text(message);
      }
      $errorBox.removeAttr("hidden");
      if (errorId) {
        $input.attr("aria-describedby", errorId);
      }
    }
  }

  function validateField(fieldId) {
    const val = $.trim($("#" + fieldId).val() || "");

    switch (fieldId) {
      case "full_name":
        if (val.length < 2) {
          setFieldError(fieldId, false, "Please enter your full name (at least 2 characters).");
          return false;
        }
        setFieldError(fieldId, true);
        return true;

      case "dob": {
        if (!val) {
          setFieldError(fieldId, false, "Please select your date of birth.");
          return false;
        }
        const dobDate = new Date(val + "T00:00:00");
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        if (Number.isNaN(dobDate.getTime()) || dobDate >= today) {
          setFieldError(fieldId, false, "Date of birth must be in the past.");
          return false;
        }
        setFieldError(fieldId, true);
        return true;
      }

      case "email": {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
        if (!emailRegex.test(val)) {
          setFieldError(fieldId, false, "Please enter a valid email address (e.g., student@example.com).");
          return false;
        }
        setFieldError(fieldId, true);
        return true;
      }

      case "mobile":
        if (!/^[0-9]{10}$/.test(val)) {
          setFieldError(fieldId, false, "Mobile number must be exactly 10 digits.");
          return false;
        }
        setFieldError(fieldId, true);
        return true;

      case "address":
        if (val.length < 5) {
          setFieldError(fieldId, false, "Please enter your full address (at least 5 characters).");
          return false;
        }
        setFieldError(fieldId, true);
        return true;

      case "state":
        if (!val) {
          setFieldError(fieldId, false, "Please enter your state.");
          return false;
        }
        setFieldError(fieldId, true);
        return true;

      case "district":
        if (!val) {
          setFieldError(fieldId, false, "Please enter your district.");
          return false;
        }
        setFieldError(fieldId, true);
        return true;

      case "pin_code":
        if (!/^[0-9]{6}$/.test(val)) {
          setFieldError(fieldId, false, "PIN code must be exactly 6 digits.");
          return false;
        }
        setFieldError(fieldId, true);
        return true;

      case "qualification":
        if (!val) {
          setFieldError(fieldId, false, "Please enter your previous qualification.");
          return false;
        }
        setFieldError(fieldId, true);
        return true;

      case "institution":
        if (!val) {
          setFieldError(fieldId, false, "Please enter your school or college name.");
          return false;
        }
        setFieldError(fieldId, true);
        return true;

      case "score":
        if (!val) {
          setFieldError(fieldId, false, "Please enter your percentage or CGPA.");
          return false;
        }
        setFieldError(fieldId, true);
        return true;

      case "course":
        if (!val) {
          setFieldError(fieldId, false, "Please select the course you are applying for.");
          return false;
        }
        setFieldError(fieldId, true);
        return true;

      default:
        return true;
    }
  }

  function validateRadioGroup(groupName, errorId) {
    const isChecked = $("input[name='" + groupName + "']:checked").length > 0;
    const $errorBox = $("#" + errorId);
    if (isChecked) {
      $errorBox.attr("hidden", true);
      return true;
    }
    $errorBox.removeAttr("hidden");
    return false;
  }

  // Allow only digits in mobile and PIN code inputs
  $("#mobile, #pin_code").on("input", function () {
    const digitsOnly = $(this).val().replace(/\D/g, "");
    if ($(this).val() !== digitsOnly) {
      $(this).val(digitsOnly);
    }
  });

  // Validate on blur (after user interaction) and clear/recheck on input
  textFieldIds.forEach(function (id) {
    const $el = $("#" + id);

    $el.on("blur", function () {
      touchedFields.add(id);
      const valid = validateField(id);
      if (!valid) {
        const msg = $("#" + $el.data("error")).find(".error-text").text();
        $announcer.text(msg);
      }
    });

    $el.on("input change", function () {
      if (touchedFields.has(id) || $el.attr("aria-invalid") === "true") {
        validateField(id);
      }
    });
  });

  $("input[name='gender']").on("change", function () {
    validateRadioGroup("gender", "gender_error");
  });

  $("input[name='study_mode']").on("change", function () {
    validateRadioGroup("study_mode", "study_mode_error");
  });

  // Validate all fields on form submit
  $form.on("submit", function (event) {
    let allValid = true;
    let firstInvalidEl = null;

    textFieldIds.forEach(function (id) {
      touchedFields.add(id);
      const valid = validateField(id);
      if (!valid) {
        allValid = false;
        if (!firstInvalidEl) {
          firstInvalidEl = document.getElementById(id);
        }
      }
    });

    if (!validateRadioGroup("gender", "gender_error")) {
      allValid = false;
      if (!firstInvalidEl) {
        firstInvalidEl = document.getElementById("gender_male");
      }
    }

    if (!validateRadioGroup("study_mode", "study_mode_error")) {
      allValid = false;
      if (!firstInvalidEl) {
        firstInvalidEl = document.getElementById("mode_online");
      }
    }

    if (!allValid) {
      event.preventDefault();
      $clientSummary.removeAttr("hidden");
      if (firstInvalidEl) {
        firstInvalidEl.focus();
      } else {
        $clientSummary.focus();
      }
    } else {
      $clientSummary.attr("hidden", true);
    }
  });

  // Clear all validation states when Reset is clicked
  $form.on("reset", function () {
    touchedFields.clear();
    $clientSummary.attr("hidden", true);
    $("#server-error-summary").attr("hidden", true);
    $(".error-msg").attr("hidden", true);
    textFieldIds.forEach(function (id) {
      const $el = $("#" + id);
      $el.attr("aria-invalid", "false");
      $el.removeAttr("aria-describedby");
    });
    $announcer.text("");
  });
});
