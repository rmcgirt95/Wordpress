jQuery(function ($) {

    jQuery('.dropdown-menu.depth_1 li a').removeClass('active');
  

}); // jQuery End

document.addEventListener('DOMContentLoaded', function () {
  const NAV_SELECTOR = '#bootscore-navbar';
  const isDesktop = () => window.matchMedia('(min-width: 992px)').matches;

  // 1) Make parents behave: link on desktop, toggle on mobile
  function setBehavior() {
    document.querySelectorAll(`${NAV_SELECTOR} li.menu-item-has-children > a`).forEach(a => {
      if (isDesktop()) {
        // Remove toggle attrs (visual caret still handled by CSS)
        a.classList.remove('dropdown-toggle');
        a.removeAttribute('data-bs-toggle');
        a.setAttribute('aria-expanded', 'false');
      } else {
        // Keep mobile toggle
        a.classList.add('dropdown-toggle');
        a.setAttribute('data-bs-toggle', 'dropdown');
      }
    });
  }

  setBehavior();
  window.addEventListener('resize', setBehavior);

  // 2) Hard override: on desktop, force navigation even if a Dropdown instance exists
  // Use CAPTURE phase so we beat Bootstrap’s handlers.
  document.addEventListener('click', function (e) {
    const a = e.target.closest(`${NAV_SELECTOR} li.menu-item-has-children > a`);
    if (!a) return;

    if (isDesktop()) {
      e.preventDefault();
      e.stopPropagation();
      if (typeof e.stopImmediatePropagation === 'function') e.stopImmediatePropagation();
      window.location.assign(a.href); // navigate
    }
    // On mobile: first tap opens (Bootstrap handles), second tap navigates naturally
  }, true); // <-- capture = true (important)
});
