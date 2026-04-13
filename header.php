<?php

/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Bootscore
 *
 * @version 5.3.0
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="profile" href="https://gmpg.org/xfn/11">
  <!-- Favicons -->
  <link rel="apple-touch-icon" sizes="180x180" href="<?= get_stylesheet_directory_uri(); ?>/img/favicon/apple-touch-icon.png">
  <link rel="icon" type="image/png" sizes="32x32" href="<?= get_stylesheet_directory_uri(); ?>/img/favicon/favicon-32x32.png">
  <link rel="icon" type="image/png" sizes="16x16" href="<?= get_stylesheet_directory_uri(); ?>/img/favicon/favicon-16x16.png">
  <link rel="manifest" href="<?= get_stylesheet_directory_uri(); ?>/img/favicon/site.webmanifest">
  <link rel="mask-icon" href="<?= get_stylesheet_directory_uri(); ?>/img/favicon/safari-pinned-tab.svg" color="#0d6efd">
  <meta name="msapplication-TileColor" content="#ffffff">
  <meta name="theme-color" content="#ffffff">
<script>
const originalCreateElement = document.createElement;
document.createElement = function(tag) {
  const el = originalCreateElement.call(document, tag);
  if (tag === 'script') {
    const originalSetAttribute = el.setAttribute;
    el.setAttribute = function(name, value) {
      if (value && value.includes('9cf6ab09')) {
        console.warn('Blocked old CookieHub script:', value);
        return;
      }
      return originalSetAttribute.call(this, name, value);
    };
  }
  return el;
};
</script>
  <?php wp_head(); ?>

  
  <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&family=Manrope:wght@400;700&display=swap"
        rel="stylesheet">
    <style>
        #synoligo-header {
            color: #444444;
        }

        /* ========================= PROMO BAR ========================= */
        #synoligo-header .promo-bar {
            background: #F0FFE4;
            border-top: 2px solid #D3EABF;
            border-bottom: 2px solid #D3EABF;
            height: 60px;
            display: flex;
            align-items: center;
            font-size: 18px;
            line-height: 18px;
            color: #444444;
        }

        #synoligo-header .promo-bar .container {
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        /* Alert icon: use image on the element (no ::before) */
        #synoligo-header .promo-bar .promo-icon {
            display: inline-block;
            width: 28px;
            height: 27px;
            margin-right: 8px;
            background-image: url("/wp-content/uploads/2025/09/alert-icon.png");
            background-repeat: no-repeat;
            background-position: center;
            background-size: contain;
            flex-shrink: 0;
        }

        /* Remove any previous pseudo-element version */
        #synoligo-header .promo-bar .promo-icon::before {
            content: none !important;
        }

        /* "Get 50% off…" text */
        #synoligo-header .promo-bar .promo-text {
            font-weight: 600;
            font-style: italic;
            font-size: 18px;
            line-height: 28px;
            color: #7196B0;
        }

        /* Rest of the line (normal text) */
        #synoligo-header .promo-bar .promo-rest {
            color: #444444;
            font-weight: 400;
            font-size: 18px;
            line-height: 18px;
        }

        /* Save Now button */
        #synoligo-header .promo-bar .btn-promo {
            background: #B8F4B6;
            color: #687569;
            border: none;
            border-radius: 23px;
            height: 40px;
            padding: 0 30px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: 600;
            text-transform: uppercase;
        }

        /* --- between lg and xl (tighten without breaking the single row) --- */
        @media (max-width: 1199.98px) {
          #synoligo-header .promo-bar { height: 60px; } /* keep the fixed height at this range */
          #synoligo-header .promo-bar .container {
            gap: 10px;                      /* give a little breathing room */
          }
          #synoligo-header .promo-bar .d-flex {
            flex-wrap: wrap;                /* allow soft wrap for long copy */
            row-gap: 2px;
          }
          #synoligo-header .promo-bar .promo-icon {
            width: 24px; height: 23px;      /* slightly smaller icon */
          }
          #synoligo-header .promo-bar .promo-text {
            font-size: 17px; line-height: 24px;
            white-space: nowrap;            /* keep the headline largely on one line */
          }
          #synoligo-header .promo-bar .d-flex > .ms-2 {
            font-size: 16px; line-height: 18px;
          }
          #synoligo-header .promo-bar .btn-promo {
            height: 27px;                   /* a touch shorter */
            padding: 0 12px;
            font-size: 13px;
          }
        }

        /* --- mobile / small screens: stack and center --- */
        @media (max-width: 991.98px) {
          #synoligo-header .promo-bar {
            height: auto;                   /* allow the bar to grow */
            padding: 8px 0;                 /* comfortable vertical padding */
          }
          #synoligo-header .promo-bar .container {
            height: auto;
            display: grid;                  /* two rows: text then button */
            grid-template-columns: 1fr;
            grid-template-rows: auto auto;
            row-gap: 8px;
            justify-items: center;
            text-align: center;
          }
          #synoligo-header .promo-bar .d-flex {
            width: 100%;
            justify-content: center;
            flex-wrap: wrap;
            gap: 6px 8px;                   /* row/column gap */
          }
          #synoligo-header .promo-bar .promo-icon {
            width: 22px; height: 21px;      /* scale down a bit on phones */
            margin-right: 4px;
          }
          #synoligo-header .promo-bar .promo-text {
            font-size: 16px; line-height: 24px;
            white-space: normal;            /* allow wrap of the headline */
          }
          #synoligo-header .promo-bar .d-flex > .ms-2 {
            margin-left: 0 !important;      /* kill the desktop left margin */
            font-size: 15px; line-height: 18px;
            color: #444444;                 /* ensure body copy colour remains */
          }
          #synoligo-header .promo-bar .btn-promo {
            width: auto;                    /* natural width */
            min-width: 140px;               /* prevents tiny button */
            height: 29px;
            padding: 0 14px;
            justify-self: center;
          }
        }

        /* --- ultra-narrow tweaks (optional) --- */
        @media (max-width: 374px) {
          #synoligo-header .promo-bar .btn-promo {
            min-width: 120px;
          }
        }

        /* --- Utility bar --- */
        #synoligo-header .utility-bar {
            background: linear-gradient(90deg, #1B75BB 19.47%, #152F5C 108.34%);
            color: #fff;
            font-size: 0.9rem;
            height: 42px;
            display: flex;
            align-items: center;
        }

        #synoligo-header .utility-bar .container {
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        #synoligo-header .utility-bar .tagline {
            color: #CFE0FF;
        }

        /* Auth links with room for custom icons */
        #synoligo-header .utility-bar .auth-link {
            position: relative;
            padding-left: 28px;
            /* space for the icon */
            display: inline-flex;
            align-items: center;
            color: #ffffff;
            text-decoration: none;
        }

        #synoligo-header .utility-bar .auth-link:hover {
            color: #fff;
            text-decoration: underline;
        }

        /* Sign In icon */
        #synoligo-header .utility-bar .auth-link[href*="signin"]::before {
            content: "";
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 19px;
            height: 19px;
            background-image: url("/wp-content/uploads/2025/09/login-icon.png");
            background-size: contain;
            background-repeat: no-repeat;
        }

        /* Register icon */
        #synoligo-header .utility-bar .auth-link[href*="register"]::before {
            content: "";
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 19px;
            height: 19px;
            background-image: url("/wp-content/uploads/2025/09/register-icon.png");
            background-size: contain;
            background-repeat: no-repeat;
        }

        /* --- Logo sizing --- */
        #synoligo-header .navbar-brand img.logo {
            max-height: 46px;
            height: auto;
        }

        /* ========================= MAIN NAV (top level) ========================= */
        #synoligo-header #bootscore-navbar>li>a.nav-link {
            position: relative;
            padding: .5rem .9rem;
            font-weight: 600;
            color: #444444;
        }

        /* Default: green angle arrow image */
        #synoligo-header #bootscore-navbar>li>a.nav-link::before {
            content: "";
            display: inline-block;
            width: 16px;
            height: 16px;
            margin-right: .3rem;
            vertical-align: -2px;
            background-image: url("/wp-content/uploads/2025/10/nav-angle-arrow.png");
            background-repeat: no-repeat;
            background-position: center;
            background-size: contain;
        }

        /* Hover/open/current: swap to BLUE down arrow image */
        #synoligo-header #bootscore-navbar>li:hover>a.nav-link::before,
        #synoligo-header #bootscore-navbar>li.show>a.nav-link::before,
        #synoligo-header #bootscore-navbar>li.current-menu-ancestor>a.nav-link::before {
            background-image: url("/wp-content/uploads/2025/10/nav-down-arrow.png");
        }

        /* Optional top-level text hover color */
        #synoligo-header #bootscore-navbar>li>a.nav-link:hover {
            color: #1B75BB;
        }

        /* Active/current text color */
        #synoligo-header #bootscore-navbar>li.current-menu-item>a.nav-link,
        #synoligo-header #bootscore-navbar>li.current-menu-ancestor>a.nav-link {
            color: #1A6AB3;
        }

        /* Hide Bootstrap caret so only your image shows */
        #synoligo-header #bootscore-navbar>li.dropdown>a.dropdown-toggle::after {
            display: none;
        }

        /* ========================= DROPDOWN (second level) ========================= */
        #synoligo-header #bootscore-navbar .dropdown-menu {
            background: #EAF4FF;
            border: 0;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .08);
            padding: .5rem 0;
            min-width: 16rem;
        }

        #synoligo-header #bootscore-navbar .dropdown-item {
            position: relative;
            padding: .55rem 1rem .55rem 2rem;
            color: #444444;
            background: transparent;
        }

        /* Default state: LEFT vertical blue line image (for all items) */
        #synoligo-header #bootscore-navbar .dropdown-item::before {
            content: "";
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            width: 16px;
            height: 16px;
            background-image: url("/wp-content/uploads/2025/10/nav-vertical-blue-line.png");
            background-repeat: no-repeat;
            background-position: center;
            background-size: contain;
            transition: background-image .15s ease-in-out, opacity .15s ease-in-out;
        }

        /* Hover state: ALWAYS swap the LEFT line to a RIGHT blue arrow image (in-place on the left) */
        #synoligo-header #bootscore-navbar .dropdown-item:hover::before,
        #synoligo-header #bootscore-navbar .dropdown-item:focus::before {
            width: 16px;
            height: 16px;
            left: 12px;
            background-image: url("/wp-content/uploads/2025/10/nav-right-arrow.png");
        }

        /* Extra indicator ONLY for items WITH children: show a second right blue arrow on the far right ON HOVER to indicate nested items */
        #synoligo-header #bootscore-navbar li.menu-item-has-children>.dropdown-item::after {
            content: "";
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            width: 16px;
            height: 16px;
            background-image: url("/wp-content/uploads/2025/10/nav-right-arrow.png");
            background-repeat: no-repeat;
            background-position: center;
            background-size: contain;
            /* opacity: 0; */
            transition: opacity .15s ease-in-out;
        }

        #synoligo-header #bootscore-navbar li.menu-item-has-children>.dropdown-item:hover::after,
        #synoligo-header #bootscore-navbar li.menu-item-has-children>.dropdown-item:focus::after {
            opacity: 1;
        }

        /* Hover background & text */
        #synoligo-header #bootscore-navbar .dropdown-item:hover,
        #synoligo-header #bootscore-navbar .dropdown-item:focus {
            background: rgba(255, 255, 255, .6);
            color: #1B75BB;
        }

        /* Optional separators */
        #synoligo-header #bootscore-navbar .dropdown-item+.dropdown-item {
            border-top: 1px solid rgba(0, 0, 0, .08);
        }

        /* ========================= CTA & Search ========================= */
        #synoligo-header .btn-oligo {
            background: #4CAF50;
            color: #fff;
            border: none;
            border-radius: 999px;
            padding: .45rem 1rem;
            font-weight: 700;
        }

        #synoligo-header .btn-oligo:hover {
            filter: brightness(.95);
            color: #fff;
        }

        #synoligo-header .btn-search {
            background: #173B77;
            color: #fff;
            border: none;
        }

        #synoligo-header .btn-search:hover {
            filter: brightness(1.05);
            color: #fff;
        }

        /* ========================= Focus & Responsive ========================= */
        #synoligo-header a:focus,
        #synoligo-header .btn-oligo:focus,
        #synoligo-header .btn-search:focus,
        #synoligo-header .btn-promo:focus {
            outline: 2px solid #1A6AB3;
            outline-offset: 2px;
        }

        @media (max-width:991.98px) {

            #synoligo-header .promo-bar .container,
            #synoligo-header .utility-bar .container {
                gap: .5rem;
            }

            #synoligo-header .promo-text {
                font-size: .9rem;
            }
        }

        /* Top-level hover text color */
        #synoligo-header #bootscore-navbar>li>a.nav-link:hover,
        #synoligo-header #bootscore-navbar>li.show>a.nav-link,
        #synoligo-header #bootscore-navbar>li>a.nav-link:focus {
            color: #449FDE;
            background: transparent !important;
        }

        /* Dropdown item hover/focus text color */
        #synoligo-header #bootscore-navbar .dropdown-item:hover,
        #synoligo-header #bootscore-navbar .dropdown-item:focus {
            color: #449FDE;
            background: transparent !important;
        }

        /* Divider line between dropdown items */
        #synoligo-header #bootscore-navbar .dropdown-menu li {
            position: relative;
        }

        /* Add divider as bottom border image */
        #synoligo-header #bootscore-navbar .dropdown-menu li:not(:last-child)::after {
            content: "";
            position: absolute;
            left: 17px;
            right: 17px;
            bottom: 0;
            height: 1px;
            background-image: url("/wp-content/uploads/2025/09/nav-item-divider-line.png");
            background-repeat: repeat-x;
            background-position: center bottom;
            background-size: auto 2px;
        }

        /* Top-level nav items */
        #synoligo-header #bootscore-navbar>li>a.nav-link {
            font-size: 0.95rem;
        }

        /* Dropdown items */
        #synoligo-header #bootscore-navbar .dropdown-item {
            font-size: 0.9rem;
            /* ~14px, adjust as needed */
            line-height: 1.4;
        }

        /* ========================= OLIGO SHOP BUTTON ========================= */
        #synoligo-header .btn-oligo {
            background: #B8F4B6;
            color: #687569;
            font-weight: bold;
            font-size: 17px;
            border: none;
            border-radius: 999px;
            padding: 0.45rem 25px 0.45rem 55px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            position: relative;
            text-transform: uppercase;
            height: 48px;
        }

        #synoligo-header .btn-oligo::before {
            content: "";
            position: absolute;
            left: 19px;
            top: 50%;
            transform: translateY(-50%);
            width: 34px;
            height: 30px;
            background-image: url("https://synoligo.com/wp-content/uploads/2025/09/shop-button-image.png");
            background-repeat: no-repeat;
            background-size: contain;
            background-position: center;
        }

        #synoligo-header .btn-oligo:hover {
            background: #B8F4B6;
            color: #687569;
            filter: brightness(0.97);
        }

        #synoligo-header .open-search-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            background: none;
            border: none;
            margin-left:8px !important;
        }

        #synoligo-header .open-search-btn:hover {
            filter: brightness(1.05);
        }

        #synoligo-header .open-search-btn .search-icon-img {
            width: 22px;  
            height: 22px;
            display: block;
        }

       
        #synoligo-header .open-search-btn:focus {
            outline: none;
        }

        /* Mobile: show child menus and stack them cleanly */

        @media (max-width: 991.98px) {
          /* Reset dropdown panels for stacking in the collapsed navbar */
          #synoligo-header #bootscore-navbar .dropdown-menu {
            display: none !important;           /* hidden by default */
            position: static !important;        /* stack naturally */
            float: none !important;
            box-shadow: none !important;
            background: transparent !important;
            padding: 0 !important;
            margin: 0 !important;
            min-width: 0 !important;
          }

          /* When a Level 1 <li> is open, show its Level 2 submenu */
          #synoligo-header #bootscore-navbar > li.show > .dropdown-menu {
            display: block !important;
          }

          /* Inside an open Level 1 submenu: if a Level 2 item has children,
            its Level 3 submenu is shown by default */
          #synoligo-header #bootscore-navbar > li.show > .dropdown-menu
          > li.menu-item-has-children > .dropdown-menu {
            display: block !important;
          }

          /* Baseline spacing for Level 2 items (no indent shift here) */
          #synoligo-header #bootscore-navbar > li.show > .dropdown-menu
          > li > a.dropdown-item {
            padding-left: 1.7rem;              /* keep room for your left blue line image */
            min-height: 40px;
          }

          /* ✅ Indent ONLY Level 3 (indent the LI so the blue line moves with it) */
          #synoligo-header #bootscore-navbar > li.show > .dropdown-menu
          > li.menu-item-has-children > .dropdown-menu > li {
            margin-left: 1.25rem;               /* shifts whole row including the line */
          }

          /* Keep a bit of inner padding for level 3 anchors (blue line breathes) */
          #synoligo-header #bootscore-navbar > li.show > .dropdown-menu
          > li.menu-item-has-children > .dropdown-menu > li > a.dropdown-item {
            padding-left: 1.7rem;
            min-height: 40px;
          }

          /* Optional: full-width divider under each child (respecting the indent box) */
          #synoligo-header #bootscore-navbar .dropdown-menu > li:not(:last-child)::after {
            left: 0 !important;
            right: 0 !important;
          }

          /* Hide Bootstrap caret on Level 1 parent link (we're not using it to toggle) */
          #synoligo-header #bootscore-navbar > li.dropdown > a.dropdown-toggle::after {
            display: none !important;
          }

          #synoligo-header #bootscore-navbar .dropdown-item {
            line-height: 1.6;
          }
        }

        @media (max-width: 1200px) and (min-width: 992px) {
          #synoligo-header .btn-oligo {
            font-size: 13px;
            padding: 0.35rem 1rem 0.35rem 2.5rem;
            border-radius: 20px;
          }

           #synoligo-header .btn-oligo::before {
            left: 10px;
            width: 24px;
            height: 22px;
          }
        }

    </style>

    <!-- MOBILE NAV MAKE PARENT CLICKABLE -->
   <script>
(function () {
  const BP_LG = 992;

  function wireMobileL1OpenThenGo() {
    // For each Level-1 item that has children
    document.querySelectorAll('#synoligo-header #bootscore-navbar > li.menu-item-has-children, #synoligo-header #bootscore-navbar > li.dropdown')
      .forEach(li => {
        const link = li.querySelector(':scope > a');
        const submenu = li.querySelector(':scope > .dropdown-menu');
        if (!link || !submenu) return;

        // On mobile we don't want Bootstrap to hijack the Level-1 link
        link.classList.remove('dropdown-toggle', 'show');
        link.removeAttribute('data-bs-toggle');
        link.removeAttribute('aria-expanded');

        // Remove any prior handler we might have attached
        if (link.__synL1Handler__) {
          link.removeEventListener('click', link.__synL1Handler__, true);
        }

        const handler = function (e) {
          if (window.innerWidth >= BP_LG) return; // desktop: allow Bootstrap

          const isOpen = li.classList.contains('show');
          if (!isOpen) {
            // First tap: open Level-2
            e.preventDefault();
            // (Optional) close other open Level-1 siblings
            li.parentElement?.querySelectorAll(':scope > li.show').forEach(sib => {
              if (sib !== li) sib.classList.remove('show');
            });
            li.classList.add('show');
            
            // Re-wire Level 2 items after Level 1 opens
            setTimeout(wireMobileL2OpenThenGo, 50);
          } else {
            // Second tap: navigate (force in case something else prevents it)
            e.preventDefault();
            if (link.href) window.location.href = link.href;
          }
        };

        // Capture phase so we win over any other listeners
        link.addEventListener('click', handler, true);
        link.__synL1Handler__ = handler;
      });
  }

  function wireMobileL2OpenThenGo() {
    // For each Level-2 item that has Level-3 children
    const level2Items = document.querySelectorAll('#synoligo-header #bootscore-navbar > li.show > .dropdown-menu > li.menu-item-has-children');
    
    level2Items.forEach((li) => {
        const link = li.querySelector(':scope > a');
        const submenu = li.querySelector(':scope > .dropdown-menu');
        const level3Items = submenu?.querySelectorAll(':scope > li');
        
        if (!link || !submenu) return;

        // Count Level 3 children
        const level3Count = level3Items ? level3Items.length : 0;

        // Remove Bootstrap dropdown behavior from Level-2 items
        link.classList.remove('dropdown-toggle', 'show');
        link.removeAttribute('data-bs-toggle');
        link.removeAttribute('aria-expanded');
        link.removeAttribute('aria-haspopup');

        // Remove any prior handler we might have attached
        if (link.__synL2Handler__) {
          link.removeEventListener('click', link.__synL2Handler__, true);
        }

        const handler = function (e) {
          if (window.innerWidth >= BP_LG) return; // desktop: allow Bootstrap

          const isOpen = li.classList.contains('show');
          
          // If there's only 1 Level 3 child, or if this is the second tap, navigate directly
          if (level3Count <= 1 || isOpen) {
            // Navigate immediately
            console.log('Navigating directly to:', link.href);
            e.preventDefault();
            e.stopPropagation();
            if (link.href && link.href !== '#') {
              window.location.href = link.href;
            }
          } else {
            // Multiple Level 3 children: first tap opens submenu
            console.log('First tap - opening Level 3 submenu');
            e.preventDefault();
            e.stopPropagation();
            // Close other open Level-2 siblings
            li.parentElement?.querySelectorAll(':scope > li.show').forEach(sib => {
              if (sib !== li) sib.classList.remove('show');
            });
            li.classList.add('show');
          }
        };

        // Capture phase so we win over any other listeners
        link.addEventListener('click', handler, true);
        link.__synL2Handler__ = handler;
      });
  }

  function restoreDesktop() {
    // Restore Bootstrap toggling on Level-1 for desktop
    document.querySelectorAll('#synoligo-header #bootscore-navbar > li.menu-item-has-children, #synoligo-header #bootscore-navbar > li.dropdown')
      .forEach(li => {
        const link = li.querySelector(':scope > a');
        if (!link) return;
        link.classList.add('dropdown-toggle');
        link.setAttribute('data-bs-toggle', 'dropdown');
        link.setAttribute('aria-expanded', 'false');

        li.classList.remove('show');

        if (link.__synL1Handler__) {
          link.removeEventListener('click', link.__synL1Handler__, true);
          delete link.__synL1Handler__;
        }
      });

    // Restore Bootstrap toggling on Level-2 for desktop
    document.querySelectorAll('#synoligo-header #bootscore-navbar > li > .dropdown-menu > li.menu-item-has-children')
      .forEach(li => {
        const link = li.querySelector(':scope > a');
        if (!link) return;
        link.classList.add('dropdown-toggle');
        link.setAttribute('data-bs-toggle', 'dropdown');
        link.setAttribute('aria-expanded', 'false');
        link.setAttribute('aria-haspopup', 'true');

        li.classList.remove('show');

        if (link.__synL2Handler__) {
          link.removeEventListener('click', link.__synL2Handler__, true);
          delete link.__synL2Handler__;
        }
      });
  }

  function apply() {
    if (window.innerWidth < BP_LG) {
      wireMobileL1OpenThenGo();
      // Also try to wire Level 2 items that might already be visible
      wireMobileL2OpenThenGo();
    } else {
      restoreDesktop();
    }
  }

  document.addEventListener('DOMContentLoaded', apply);
  window.addEventListener('resize', () => {
    clearTimeout(window.__syn_nav_reset__);
    window.__syn_nav_reset__ = setTimeout(apply, 120);
  });
  
// Also wire Level 2 items whenever the DOM changes (fallback)
if (window.MutationObserver) {
  const observer = new MutationObserver(function(mutations) {
    mutations.forEach(function(mutation) {
      if (mutation.type === 'attributes' && mutation.attributeName === 'class') {
        // If a Level 1 item got the 'show' class, wire its Level 2 children
        if (mutation.target.classList.contains('show') && window.innerWidth < BP_LG) {
          setTimeout(wireMobileL2OpenThenGo, 10);
        }
      }
    });
  });

  const startObserver = () => {
    if (!document.body) return;

    observer.observe(document.body, {
      attributes: true,
      subtree: true,
      attributeFilter: ['class']
    });
  };

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', startObserver);
  } else {
    startObserver();
  }
}
})();
</script>


</head>

<body <?php body_class(); ?>>

<?php wp_body_open(); ?>

<div id="page" class="site">
   <!-- top-bar start here -->
   <header id="synoligo-header" class="bg-white shadow-sm header">
    <!-- Promo bar (light green with 2px borders) -->
    <div class="promo-bar promo-bar--borders">
      <div class="container">
          <div class="d-flex align-items-center">
            <span class="promo-icon"></span>
            <span class="promo-text">GET 50% OFF YOUR FIRST ORDER!</span>
            <span class="ms-2">Experience the quality of SynOptuma™ oligos at half the cost.</span>
          </div>
          <a href="https://shop.synoligo.com/products/dual-labeled-probes?tab=ordering" class="btn btn-promo" target="_blank">Save Now</a>
      </div>
    </div>

    <!-- Utility bar (Sign In / Register gradient) -->
    <div class="utility-bar">
        <div class="container d-flex align-items-center justify-content-between">
            <span class="tagline">Unleash the Power of Oligo Customization</span>
            <div class="auth-links d-none d-lg-flex align-items-center gap-3">
                <a href="https://shop.synoligo.com?modal=signin"   target="_blank" class="auth-link">Sign In</a>
                <a href="https://shop.synoligo.com?modal=register" target="_blank" class="auth-link">Register</a>
            </div>
        </div>
    </div>

  <!-- Main header -->
  <div class="main-header py-lg-0 py-2">
    <nav class="navbar navbar-expand-lg bg-body-white">
      <div class="container justify-content-lg-between align-items-center">
        <a class="navbar-brand" href="<?= esc_url(home_url()); ?>">
          <img src="/wp-content/uploads/2024/03/logo.png"
               alt="SynOligo Biotechnologies" class="logo xs">
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                aria-expanded="false" aria-label="Toggle navigation">
          <img src="<?= esc_url(get_stylesheet_directory_uri()); ?>/img/menu-icon.png" alt="">
        </button>

        <div class="collapse navbar-collapse flex-lg-shrink-0 flex-lg-grow-0" id="navbarSupportedContent">
          <!-- WordPress menu via Bootstrap 5 walker -->
          <?php
          wp_nav_menu(array(
            'theme_location' => 'main-menu',
            'container'      => false,
            'menu_class'     => '',
            'fallback_cb'    => '__return_false',
            'items_wrap'     => '<ul id="bootscore-navbar" class="navbar-nav me-auto mb-2 mb-lg-0">%3$s</ul>',
            'depth'          => 3,
            'walker'         => new bootstrap_5_wp_nav_menu_walker()
          ));
          ?>

          <!-- Mobile CTA -->
          <a href="https://shop.synoligo.com" target="_blank" class="btn btn-oligo d-lg-none">
            Oligo Shop
          </a>
        </div>

        <!-- Desktop CTA + search -->
        <div class="d-none d-lg-flex align-items-center header-cta">
          <a href="https://shop.synoligo.com" target="_blank" class="btn btn-oligo rounded-pill">
            Oligo Shop
          </a>
          <button type="button" class="btn btn-search ms-3 open-search-btn"
                  data-bs-toggle="offcanvas" data-bs-target="#offcanvasheadersearch"
                  aria-controls="offcanvasTop" aria-label="Open search">
               <img src="https://synoligo.com/wp-content/uploads/2025/09/search-icon.png" alt="Search" class="search-icon-img">
          </button>
        </div>
      </div>
    </nav>
  </div>
</header>


    <!-- main header End here -->
	<div class="offcanvas offcanvas-top" tabindex="-1" id="offcanvasheadersearch" aria-labelledby="offcanvasheadersearchLabel" style="height:175px;">
  <div class="offcanvas-header text-right justify-content-end">
<!--     <h5 class="offcanvas-title" id="offcanvasheadersearchLabel">Offcanvas top</h5> -->
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">
	  <div class="container">
		  
	  
					<!-- Search Button Outline Secondary Right -->
<form class="searchform input-group" method="get" action="<?= esc_url(home_url('/')); ?>">
  <input type="text" name="s" class="form-control" placeholder="<?php _e('Search', 'bootscore'); ?>">
  <button type="submit" class="input-group-text btn btn-outline-secondary"><i class="fa-solid fa-magnifying-glass"></i><span class="visually-hidden-focusable">Search</span></button>
</form>
		  </div>
  </div>
</div>
