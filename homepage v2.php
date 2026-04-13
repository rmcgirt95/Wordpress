<?php
/**
 * Template Name: Home page v2
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Bootscore
 */

get_header();

// ── ACF helpers ──────────────────────────────────────────────────────────────
$hero_title    = get_field('hero_banner_title');
$hero_desc     = get_field('hero_banner_description');
$hero_cta      = get_field('hero_banner_cta');

$why_title     = get_field('why_choose_us_title');

$stat_title    = get_field('stat_title');
$stat_desc     = get_field('stat_description');
$sequences     = get_field('sequences_delivered');
$customers     = get_field('active_customer');
$mods          = get_field('unique_modification_always_in_stock');
$scalability   = get_field('scalability');


// Why Choose Us icon map — TODO: replace with ACF icon fields when added
$why_icons = [
    'bi-award',
    'bi-diagram-3',
    'bi-cpu',
    'bi-lightning-charge',
];
?>
<style>
/* ═══════════════════════════════════════════════════════════════════
   HOME PAGE V2
═══════════════════════════════════════════════════════════════════ */
@media (min-width: 1400px) {
    .container {
        max-width: 1168px;
    }
    .container-why-us{
         max-width: 1320px;
    }
    .container-current-stats{
         max-width: 1386px;
    }
}



.hpv2 { --blue: #2e5998; --green: #41B83E; --navy: #1a2d52; }

/* ── Shared helpers ─────────────────────────────────────────────── */
.hpv2 .section-label {
    font-size: .7rem; letter-spacing: .12em; text-transform: uppercase;
    font-weight: 700; color: var(--green); margin-bottom: 6px; display: block;
}
.hpv2 .green-bar { display: block; margin: 10px 0 0; width: 82px; height: 21px; }
.hpv2 .green-bar.centered { margin: 10px auto 0; }
.hpv2 .btn-hpv2-primary {
    background: var(--blue); color: #fff; border: none;
    padding: 12px 32px; border-radius: 30px; font-weight: 700;
    font-size: 1rem; text-decoration: none; display: inline-block;
    transition: background .2s;
}
.hpv2 .btn-hpv2-primary:hover { background: #1e3e70; color: #fff; }
.hpv2 .btn-hpv2-success {
    background: var(--green); color: #fff; border: none;
    padding: 12px 32px; border-radius: 30px; font-weight: 700;
    font-size: 1rem; text-decoration: none; display: inline-block;
    transition: background .2s;
}
.hpv2 .btn-hpv2-success:hover { background: #46a035; color: #fff; }
.hpv2 .btn-outline-light-green {
    border: 2px solid var(--green); color: var(--green); background: transparent;
    padding: 10px 28px; border-radius: 30px; font-weight: 700;
    font-size: .95rem; text-decoration: none; display: inline-block;
    transition: all .2s;
}
.hpv2 .btn-outline-light-green:hover { background: var(--green); color: #fff; }

/* ── Homepage v2 — helix as body background so it starts at page top ── */
body.page-template-homepage-v2-php {
    background-image: url('https://synoligo.com/wp-content/uploads/2026/04/helix-1-scaled.png');
    background-repeat: no-repeat;
    background-position: right 300px top 0;
    background-size: 33% auto;
}
/* Main nav transparent at top of page so helix shows through */
body.page-template-homepage-v2-php #synoligo-header {
    background: transparent !important;
    box-shadow: none !important;
    transition: background .3s, box-shadow .3s;
}
body.page-template-homepage-v2-php #synoligo-header .main-header,
body.page-template-homepage-v2-php #synoligo-header .main-header .navbar {
    background: transparent !important;
    transition: background .3s;
}
/* Once scrolled, restore white background */
body.page-template-homepage-v2-php #synoligo-header.hpv2-scrolled {
    background: #fff !important;
    box-shadow: 0 2px 8px rgba(0,0,0,.08) !important;
}
body.page-template-homepage-v2-php #synoligo-header.hpv2-scrolled .main-header,
body.page-template-homepage-v2-php #synoligo-header.hpv2-scrolled .main-header .navbar {
    background: #fff !important;
}

/* ── TOP ZONE WRAPPER ───────────────────────────────────────────── */
.hpv2-top-zone {
    position: relative;
    background: transparent; /* helix comes from body background */
    overflow: hidden;
}
/* Helix img hidden — replaced by body background-image */
.hpv2-top-zone__helix { display: none; }

/* ── HERO ───────────────────────────────────────────────────────── */
.hpv2-hero {
    position: relative;
    z-index: 1;
    background: transparent;
    min-height: 580px;
    display: flex;
    align-items: center;
    padding: 60px 0;
}
/* Text lives in the left ~50% only */
.hpv2-hero__layout { max-width: 582px; }
.hpv2-hero__title {
    font-size: 56px;
    font-weight: 700; line-height: 1.15;
    color: #0B347C; margin-bottom: 16px;
}
.hpv2-hero__title span { color: var(--blue); }
.hpv2-hero__desc {
    font-size: 28px; color: #7196B0;
    line-height: 1.4; margin-bottom: 28px; font-style: italic;
}
@media (max-width: 991px) {
    .hpv2-top-zone__helix { display: none; }
    .hpv2-hero { background: transparent; min-height: auto; padding: 40px 0 60px; }
    .hpv2-hero__layout { max-width: 100%; }
    .hpv2-expertise { background: #fff !important; }
    body.page-template-homepage-v2-php {
        background-position: right 0 top 0;
        background-size: 45% auto;
    }
}

/* ── WHAT'S NEW BAR ─────────────────────────────────────────────── */
.hpv2-wn-bar {
    background: rgba(229, 246, 253, 0.86);
    min-height: 160px;
    position: relative; z-index: 1;
    contain: layout;
}
.hpv2-wn-bar .container { display: flex; align-items: stretch; }
.hpv2-wn-bar__label {
    width: 190px; flex-shrink: 0;
    background: transparent;
    display: flex; flex-direction: column;
    align-items: flex-start; justify-content: flex-start;
    padding: 20px 20px 28px 0;
    position: relative;
    gap: 0;
}
.hpv2-wn-bar__controls { margin-top: auto; }
/* Divider with 15px breathing room top and bottom */
.hpv2-wn-bar__label::after {
    content: '';
    position: absolute;
    right: 0; top: 15px; bottom: 15px;
    width: 2px;
    background: #B8E3FA;
}
.hpv2-wn-bar__label .wn-icon { width: 64px; height: 32px; object-fit: contain; display: block; margin-bottom: 8px; }
.hpv2-wn-bar__label .wn-text {
    font-size: 24px; font-weight: 500; letter-spacing: .05em;
    text-transform: uppercase; color: #4DA9E2;
    writing-mode: horizontal-tb; line-height: 1;
    white-space: nowrap;
}
.hpv2-wn-bar__body {
    flex: 1;
    display: grid;
    grid-template-columns: 1fr;
    padding: 28px 40px;
}
.hpv2-bar-slide {
    grid-area: 1/1;
    display: flex; flex-direction: column;
    visibility: hidden;
}
.hpv2-bar-slide.is-active { visibility: visible; }
.hpv2-bar-slide .btn-wn-cta { margin-top: auto; align-self: flex-start; }
.hpv2-wn-bar__body h3 {
    font-size: 36px; font-weight: 700; color: #0B347C;
    margin: 0 0 10px; line-height: 1.2;
}
.hpv2-wn-bar__body p {
    font-size: 21px; color: #5B5B5B; line-height: 1.6; margin: 0 0 18px;
}
.hpv2-wn-bar__controls {
    display: flex; align-items: center; gap: 10px;
}
.hpv2-wn-bar__arrow {
    background: none; border: none; padding: 0; cursor: pointer;
    display: flex; align-items: center; line-height: 0;
}
.hpv2-wn-bar__arrow img { width: 25px; height: 13px; display: block; }
.hpv2-wn-bar__counter { font-size: 24px; color: #5B5B5B; font-weight: 400; }
.hpv2-wn-bar__image {
    width: 200px; flex-shrink: 0;
    display: grid; grid-template-columns: 1fr;
    align-items: center; justify-items: center;
    background: transparent; padding: 20px;
}
.hpv2-wn-slide-img {
    grid-area: 1/1;
    width: 100%; height: auto; object-fit: contain;
    visibility: hidden;
}
.hpv2-wn-slide-img.is-active { visibility: visible; }
/* Outlined pill CTA used inside the What's New bar */
.btn-wn-cta {
    display: inline-block; border: none; color: #687569;
    background: #B8F4B6; padding: 0 28px; border-radius: 23px;
    height: 34px; line-height: 34px; text-align: center;
    font-size: 16px; font-weight: 700; letter-spacing: .06em;
    text-transform: uppercase; text-decoration: none; transition: all .2s;
}
.btn-wn-cta:hover { background: #9de09b; color: #687569; }
@media (max-width: 767px) {
    /* Stack vertically */
    .hpv2-wn-bar .container { flex-direction: column; }
    /* Label becomes a compact horizontal header row */
    .hpv2-wn-bar__label {
        width: 100%; flex-direction: row; align-items: center;
        justify-content: space-between; padding: 14px 0; gap: 12px;
    }
    .hpv2-wn-bar__label > div:first-child { display: flex; align-items: center; gap: 10px; }
    .hpv2-wn-bar__label .wn-icon { margin-bottom: 0; width: 40px; height: 20px; }
    .hpv2-wn-bar__label .wn-text { font-size: 18px; }
    .hpv2-wn-bar__controls { margin-top: 0; }
    /* Replace vertical divider with horizontal bottom border */
    .hpv2-wn-bar__label::after { top: auto; right: 0; left: 0; bottom: 0; width: 100%; height: 2px; }
    /* Content body full width */
    .hpv2-wn-bar__body { padding: 16px 0; }
    .hpv2-wn-bar__body h3 { font-size: 1.3rem; }
    .hpv2-wn-bar__image { display: none; }
}

@media (max-width: 768px) {
    .btn-wn-cta { line-height: 43px; }
}

/* ── AREAS OF EXPERTISE ─────────────────────────────────────────── */
.hpv2-expertise { background: transparent; padding: 90px 0 70px; position: relative; z-index: 1; }
.hpv2-expertise__left h2 {
    font-size: 56px; font-weight: 700; color: #0B347C;
    line-height: 1.15; margin-bottom: 16px;
}
.hpv2-expertise__left p {
    font-size: 28px; color: #7196B0; font-style: italic;
    line-height: 1.4; margin-bottom: 0;
}
.hpv2-expertise__item {
    display: flex; align-items: center; gap: 20px;
    padding: 24px 0; border-bottom: 1px solid #E1F3FE;
    text-decoration: none;
}
.hpv2-expertise__item:first-child { border-top: none; }
.hpv2-expertise__item-icon { flex-shrink: 0; display: flex; align-items: center; }
.hpv2-expertise__item-icon img { display: block; }
.hpv2-expertise__item-body { flex: 1; }
.hpv2-expertise__item-title {
    font-size: 36px; font-weight: 600; color: #41B83E;
    display: block; margin-bottom: 6px; transition: color .2s;
}
.hpv2-expertise__item:hover .hpv2-expertise__item-title { color: var(--blue); }
.hpv2-expertise__item-desc { font-size: 21px; color: #5B5B5B; margin: 0; line-height: 1.5; }
.hpv2-expertise__item-arrow { flex-shrink: 0; display: block; }

/* ── PROMOTIONS BAR ─────────────────────────────────────────────── */
.hpv2-promo-bar {
    background: #294F8D;
    position: relative; z-index: 1;
    min-height: 190px;
    margin-bottom: 20px;
}
.hpv2-promo-bar .container { display: flex; align-items: stretch; }
.hpv2-promo-bar__label {
    width: 190px; flex-shrink: 0;
    background: transparent;
    display: flex; flex-direction: column;
    align-items: flex-start; justify-content: flex-start;
    padding: 20px 20px 28px 0;
    position: relative; gap: 0;
}
.hpv2-promo-bar__label::after {
    content: '';
    position: absolute;
    right: 0; top: 15px; bottom: 15px;
    width: 2px; background: rgba(255,255,255,.2);
}
.hpv2-promo-bar__label .promo-icon { display: block; width: 47px; height: 47px; object-fit: contain; margin-bottom: 8px; }
.hpv2-promo-bar__label .promo-text {
    font-size: 24px; font-weight: 500; letter-spacing: .05em;
    text-transform: uppercase; color: #75D7FF;
    line-height: 1; white-space: nowrap;
}
.hpv2-promo-bar__controls { margin-top: auto; display: flex; align-items: center; gap: 10px; }
.hpv2-promo-bar__arrow {
    background: none; border: none; padding: 0; cursor: pointer;
    display: flex; align-items: center; line-height: 0;
}
.hpv2-promo-bar__arrow img { width: 25px; height: 13px; display: block; }
.hpv2-promo-bar__counter { font-size: 24px; color: rgba(255,255,255,.6); font-weight: 400; }
.hpv2-promo-bar__body {
    flex: 1;
    display: grid;
    grid-template-columns: 1fr;
    padding: 28px 40px;
}
.hpv2-promo-bar__body h3 {
    font-size: 36px; font-weight: 700; color: #ABF9A7;
    margin: 0 0 10px; line-height: 1.2;
}
.hpv2-promo-bar__body p {
    font-size: 21px; color: #fff; line-height: 1.6; margin: 0 0 18px;
}
.hpv2-promo-slide {
    grid-area: 1/1;
    display: flex; flex-direction: column;
    visibility: hidden;
}
.hpv2-promo-slide.is-active { visibility: visible; }
.hpv2-promo-slide .btn-wn-cta { margin-top: auto; align-self: flex-start; }
.hpv2-promo-bar__image {
    width: 200px; flex-shrink: 0;
    display: grid; grid-template-columns: 1fr;
    align-items: center; justify-items: center;
    background: transparent; padding: 20px 20px 20px 0;
}
.hpv2-promo-slide-img {
    grid-area: 1/1;
    width: 100%; height: auto; object-fit: contain;
    visibility: hidden;
}
.hpv2-promo-slide-img.is-active { visibility: visible; }
@media (max-width: 767px) {
    /* Stack vertically */
    .hpv2-promo-bar .container { flex-direction: column; }
    /* Label becomes a compact horizontal header row */
    .hpv2-promo-bar__label {
        width: 100%; flex-direction: row; align-items: center;
        justify-content: space-between; padding: 14px 0; gap: 12px;
    }
    .hpv2-promo-bar__label > div:first-child { display: flex; align-items: center; gap: 10px; }
    .hpv2-promo-bar__label .promo-icon { width: 32px; height: 32px; margin-bottom: 0; }
    .hpv2-promo-bar__label .promo-text { font-size: 18px; }
    .hpv2-promo-bar__controls { margin-top: 0; }
    /* Replace vertical divider with horizontal bottom border */
    .hpv2-promo-bar__label::after { top: auto; right: 0; left: 0; bottom: 0; width: 100%; height: 2px; }
    /* Content body full width */
    .hpv2-promo-bar__body { padding: 16px 0; }
    .hpv2-promo-bar__body h3 { font-size: 1.3rem; }
    .hpv2-promo-bar__image { display: none; }
}

/* ── Slider Widget (What's New / Promotions) ────────────────────── */
.hpv2-slider {
    border-radius: 12px;
    box-shadow: 0 6px 24px rgba(0,0,0,.13);
    overflow: hidden;
    background: #fff;
    font-family: 'Inter', sans-serif;
}
.hpv2-slider--dark { background: var(--navy); }

.hpv2-slider__header {
    display: flex; align-items: center; gap: 8px;
    padding: 12px 14px 6px;
}
.hpv2-slider__header .badge-dot {
    width: 9px; height: 9px; border-radius: 50%; background: var(--green); flex-shrink: 0;
}
.hpv2-slider__header .badge-label {
    font-size: .65rem; font-weight: 800; letter-spacing: .1em;
    text-transform: uppercase; color: var(--green);
}
.hpv2-slider--dark .badge-label { color: #f0c040; }
.hpv2-slider--dark .badge-dot   { background: #f0c040; }

.hpv2-slider__viewport { padding: 6px 14px 10px; }

.hpv2-slide { display: none; animation: hpv2Slide .3s ease; }
.hpv2-slide.is-active { display: block; }
@keyframes hpv2Slide {
    from { opacity: 0; transform: translateX(10px); }
    to   { opacity: 1; transform: translateX(0); }
}

.hpv2-slider__title {
    font-size: .83rem; font-weight: 700; color: var(--navy);
    margin: 0 0 4px; line-height: 1.3;
}
.hpv2-slider--dark .hpv2-slider__title { color: #fff; }

.hpv2-slider__text {
    font-size: .76rem; color: #5a6577; line-height: 1.5; margin: 0;
}
.hpv2-slider--dark .hpv2-slider__text { color: #a8bcd4; }

.hpv2-slider__cta-link {
    display: inline-block; margin-top: 8px; font-size: .7rem; font-weight: 700;
    background: var(--green); color: #fff; border-radius: 4px;
    padding: 4px 12px; text-decoration: none; letter-spacing: .05em;
    text-transform: uppercase;
}
.hpv2-slider__cta-link:hover { background: #46a035; color: #fff; }

.hpv2-slider__controls {
    display: flex; align-items: center; gap: 8px;
    padding: 8px 14px 12px;
    border-top: 1px solid rgba(0,0,0,.07);
}
.hpv2-slider--dark .hpv2-slider__controls { border-top-color: rgba(255,255,255,.1); }

.hpv2-slider__arrow {
    background: none; border: 1px solid #ccc; border-radius: 50%;
    width: 26px; height: 26px; font-size: 11px; cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    color: #444; transition: background .2s, color .2s, border-color .2s;
    flex-shrink: 0;
}
.hpv2-slider__arrow:hover { background: var(--blue); color: #fff; border-color: var(--blue); }
.hpv2-slider--dark .hpv2-slider__arrow {
    border-color: rgba(255,255,255,.25); color: #ccc;
}
.hpv2-slider--dark .hpv2-slider__arrow:hover {
    background: var(--green); border-color: var(--green); color: #fff;
}

.hpv2-slider__counter {
    font-size: .68rem; color: #999; white-space: nowrap;
}
.hpv2-slider--dark .hpv2-slider__counter { color: #7a90a8; }

/* autoplay is controlled via JS config — no toggle button */

/* ── Bar Slides (What's New / Promotions full-width bars) ───────── */
.hpv2-bar-slide { display: none; animation: hpv2Slide .3s ease; }
.hpv2-bar-slide.is-active { display: block; }

/* ── WHY CHOOSE US ──────────────────────────────────────────────── */
.hpv2-why {
    background: var(--navy); padding: 80px 0; color: #fff;
}
.hpv2-why__heading { text-align: center; margin-bottom: 52px; }
.hpv2-why__heading .why-main-icon { display: block; width: 126px; height: 108px; object-fit: contain; margin: 0 auto 24px; }
.hpv2-why__heading h2 { font-size: 48px; font-weight: 500; color: #BFF7BC; margin-bottom: 36px; }

.hpv2-why-card { text-align: left; padding: 28px 20px; height: 100%; }
.hpv2-why-card__icon {
    display: block; width: 49px; height: 42px; object-fit: contain;
    margin-bottom: 8px;
}
.hpv2-why-card h4 {
    font-size: 32px; font-weight: 700; color: #ABF9A7; margin-bottom: 12px; line-height: 1.2;
}
.hpv2-why-card p { font-size: 24px; color: #fff; line-height: 1.5; margin: 0; }

.hpv2-why-divider {
    border-right: 1px solid rgba(255,255,255,.1);
}
@media (max-width: 767px) { .hpv2-why-divider { border-right: none; } }
@media (max-width: 767px) {
    .hpv2-stat-box { padding: 14px !important; }
    .hpv2-stat-box__number { font-size: 56px; }
    .hpv2-stat-box__number .stat-text-val { font-size: 24px; }
    .hpv2-stat-box__icon { width: 90px; height: 90px; }
    .hpv2-stat-box__label { font-size: 20px; }
}

/* ── STATS ──────────────────────────────────────────────────────── */
.hpv2-stats { padding: 80px 0; background: #fff; }
.hpv2-stats__heading { text-align: center; margin-bottom: 32px; }
.hpv2-stats__heading h2 { font-size: 56px; font-weight: 700; color: #0B347C; margin-bottom: 40px; }
.hpv2-stats__sub { text-align: center; color: #7196B0; font-size: 28px; font-style: italic; line-height: 1.4; margin: 0 auto 56px; max-width: 975px; }

.hpv2-stat-box {
    padding: 20px; text-align: center; height: 100%;
}
.hpv2-stat-box__icon {
    display: block; width: 126px; height: 128px; object-fit: contain;
    margin: 0 auto 20px;
}
.hpv2-stat-box__number {
    font-size: 80px; font-weight: 700; color: #44B549;
    line-height: 1; margin-bottom: 12px; display: flex;
    align-items: baseline; justify-content: center; gap: 2px;
}
.hpv2-stat-box__number .stat-val { font-size: inherit; }
.hpv2-stat-box__number .stat-suffix { font-size: inherit; }
.hpv2-stat-box__number .stat-text-val {
    font-size: 32px; font-weight: 700; line-height: 1.3; color: #44B549;
}
.hpv2-stat-box__label {
    font-size: 28px; color: #5B5B5B; font-weight: 400; line-height: 1.4; margin-top: 8px;
}

/* ── TESTIMONIALS ───────────────────────────────────────────────── */
.hpv2-testimonials { background: var(--navy); padding: 80px 0; }
.hpv2-testimonials__heading { text-align: center; margin-bottom: 48px; }
.hpv2-testimonials__heading .testi-main-icon { display: block; width: 126px; height: 108px; object-fit: contain; margin: 0 auto 28px; }
.hpv2-testimonials__heading h2 { font-size: 56px; font-weight: 500; color: #BFF7BC; margin-bottom: 12px; }
.hpv2-testimonials__heading p { color: #71C7F6; font-size: 28px; font-style: italic; margin: 0 0 36px; }

.hpv2-testi-wrap { max-width: 880px; margin: 0 auto; position: relative; }

.hpv2-testi-slide { display: none; text-align: center; animation: hpv2Slide .35s ease; }
.hpv2-testi-slide.is-active { display: block; }

.hpv2-testi-slide p {
    font-size: 24px; color: #fff; line-height: 1.7; margin-bottom: 28px;
}
.hpv2-testi-slide .testi-author {
    font-size: 21px; font-weight: 500; color: #71C7F6;
}

.hpv2-testi-dots { display: flex; gap: 8px; justify-content: center; margin-top: 40px; }
.hpv2-testi-dot {
    width: 18px; height: 10px; border-radius: 5px; border: none;
    background: #1B75BB; cursor: pointer; padding: 0;
    transition: background .25s;
}
.hpv2-testi-dot.is-active { background: #ABF9A7; }

/* ── NEWS & EVENTS ──────────────────────────────────────────────── */
.hpv2-news { padding: 80px 0; background: #fff; }
.hpv2-events { padding: 80px 0; background: #fff; }
.hpv2-news .text-center,
.hpv2-events .text-center { display: flex; justify-content: center; }
.hpv2-news__heading { text-align: center; margin-bottom: 48px; }
.hpv2-news__heading h2 { font-size: 56px; font-weight: 700; color: #0B347C; margin-bottom: 16px; }

.hpv2-news-card {
    border-radius: 12px; overflow: hidden; background: #205892;
    box-shadow: 0 2px 12px rgba(0,0,0,.12); height: 100%;
    display: flex; flex-direction: column;
    transition: box-shadow .3s, transform .3s;
}
.hpv2-news-card:hover { box-shadow: 0 10px 30px rgba(32,88,146,.3); transform: translateY(-4px); }
.hpv2-news-card__img { width: 100%; aspect-ratio: 16/9; object-fit: cover; display: block; }
.hpv2-news-card__placeholder {
    width: 100%; aspect-ratio: 16/9;
    background: linear-gradient(135deg, #1a4a7a 0%, #1d6099 100%);
    display: flex; align-items: center; justify-content: center;
    color: #71C7F6; font-size: 2.5rem;
}
.hpv2-news-card__body { padding: 18px; flex: 1; display: flex; flex-direction: column; }
.hpv2-news-card__type {
    display: inline-flex; align-items: center; justify-content: center;
    width: 59px; height: 17px;
    background: #143360; border-radius: 3px;
    font-size: 13px; font-weight: 700; color: #fff;
    text-transform: uppercase; letter-spacing: .04em;
    margin-bottom: 8px;
}
.hpv2-news-card__date {
    font-size: 16px; color: #71C7F6; font-weight: 500;
    font-style: italic; margin-bottom: 8px; display: block;
}
.hpv2-news-card__title {
    font-size: 21px; font-weight: 600; color: #ABF9A7;
    margin-bottom: 10px; line-height: 1.3;
    display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
    text-decoration: none;
}
.hpv2-news-card__title a { color: inherit; text-decoration: none; }
.hpv2-news-card__excerpt {
    font-size: 16px; color: #fff; line-height: 1.6; margin-bottom: 16px;
    display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;
}
.hpv2-news-card__link {
    margin-top: auto; display: inline-flex; align-items: center; text-decoration: none;
}
.hpv2-news-card__link img { display: block; }


@media (max-width: 575px) { .hpv2-nl-form { flex-direction: column; } }
</style>

<div id="content" class="site-content hpv2 pt-md-150">
  <div id="primary" class="content-area">
    <?php bs_after_primary(); ?>
    <main id="main" class="site-main">
      <div class="entry-content">

        <!-- ═══════════════════════════════════════════════════════
             TOP ZONE — hero + what's new + expertise share one helix
        ════════════════════════════════════════════════════════════ -->
        <div class="hpv2-top-zone">
        <img
            src="https://synoligo.com/wp-content/uploads/2026/04/helix-1-scaled.png"
            alt=""
            class="hpv2-top-zone__helix"
            role="presentation"
        />

        <!-- ─── HERO ─────────────────────────────────────────────── -->
        <section class="hpv2-hero" aria-label="Hero">
            <div class="container">
                <div class="hpv2-hero__layout">
                    <h1 class="hpv2-hero__title">
                        <?php echo wp_kses_post( $hero_title ?: 'Unleash the Power of <span>Oligo Customization</span>' ); ?>
                    </h1>
                    <p class="hpv2-hero__desc">
                        <?php echo wp_kses_post( $hero_desc ?: 'Synoligo enables many scientific discoveries through high-quality oligonucleotide synthesis and screening.' ); ?>
                    </p>
                    <img src="https://synoligo.com/wp-content/uploads/2026/04/green-bar.png" alt="" class="green-bar" />
                </div>
            </div>
        </section>
        <!-- ═══ /HERO ════════════════════════════════════════════ -->

        <!-- ─── WHAT'S NEW BAR ───────────────────────────────────── -->
        <?php
        $whats_new_items = get_field('whats_new_items') ?: [];

        // Append latest blog post as the last slide
        $latest_post = get_posts(['numberposts' => 1, 'post_status' => 'publish']);
        if (!empty($latest_post)) {
            $p = $latest_post[0];
            $whats_new_items[] = [
                'title'     => get_the_title($p),
                'desc'      => has_excerpt($p) ? get_the_excerpt($p) : wp_trim_words(get_the_content(null, false, $p), 20, '…'),
                'cta_url'   => get_permalink($p),
                'cta_label' => 'Read Post',
                'image'     => get_the_post_thumbnail_url($p, 'large') ?: '',
            ];
        }
        ?>
        <section class="hpv2-wn-bar" aria-label="What's New" data-hpv2-bar-slider data-interval="5000">
            <div class="container d-flex align-items-stretch">

            <!-- Left zone: icon + label + navigation arrows -->
            <div class="hpv2-wn-bar__label">
                <div>
                    <img src="https://synoligo.com/wp-content/uploads/2026/04/home-whats-new-icon.png"
                         alt="" class="wn-icon" />
                    <span class="wn-text">What's New</span>
                </div>
                <div class="hpv2-wn-bar__controls">
                    <button class="hpv2-wn-bar__arrow" data-bar-dir="prev" aria-label="Previous">
                        <img src="https://synoligo.com/wp-content/uploads/2026/04/whats-new-arrow-left.png" alt="Previous" />
                    </button>
                    <span class="hpv2-wn-bar__counter" aria-live="polite">1 / <?php echo count( $whats_new_items ); ?></span>
                    <button class="hpv2-wn-bar__arrow" data-bar-dir="next" aria-label="Next">
                        <img src="https://synoligo.com/wp-content/uploads/2026/04/whats-new-arrow-right.png" alt="Next" />
                    </button>
                </div>
            </div>

            <!-- Center: slide content -->
            <div class="hpv2-wn-bar__body">
                <?php foreach ( $whats_new_items as $i => $item ) : ?>
                    <div class="hpv2-bar-slide <?php echo $i === 0 ? 'is-active' : ''; ?>">
                        <h3><?php echo esc_html( $item['title'] ); ?></h3>
                        <p><?php echo esc_html( $item['desc'] ); ?></p>
                        <a href="<?php echo esc_url( $item['cta_url'] ?: '#' ); ?>" class="btn-wn-cta">
                            <?php echo esc_html( $item['cta_label'] ?: 'Learn More' ); ?>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Right zone: per-slide decorative image -->
            <div class="hpv2-wn-bar__image">
                <?php foreach ( $whats_new_items as $i => $item ) :
                    $img_url = !empty( $item['image'] ) ? ( is_array( $item['image'] ) ? $item['image']['url'] : $item['image'] ) : '';
                ?>
                    <?php if ( $img_url ) : ?>
                        <img src="<?php echo esc_url( $img_url ); ?>" alt="What's New illustration"
                             class="hpv2-wn-slide-img <?php echo $i === 0 ? 'is-active' : ''; ?>">
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>

            </div><!-- /.container -->
        </section>
        <!-- ═══ /WHAT'S NEW BAR ══════════════════════════════════ -->

        <!-- ─── AREAS OF EXPERTISE ───────────────────────────────── -->
        <section class="hpv2-expertise" aria-label="Areas of Expertise">
            <div class="container">
                <div class="row g-5 align-items-start">
                    <!-- Left: title + description -->
                    <div class="col-lg-5 hpv2-expertise__left">
                        <h2><?php echo wp_kses_post( get_field('expertise_section_title') ?: 'Areas Of<br>Expertise' ); ?></h2>
                        <p><?php echo wp_kses_post( get_field('expertise_section_description') ?: 'With decades of experience, our expert team specializes in manufacturing oligos tailored to diverse scientific applications, ensuring your specific needs are met.' ); ?></p>
                        <img src="https://synoligo.com/wp-content/uploads/2026/04/green-bar.png" alt="" class="green-bar" style="margin-top:20px;" />
                    </div>
                    <!-- Right: expertise item grid (icon top, title below) -->
                    <div class="col-lg-7">
                        <?php
                        // ACF fields for titles/links — icons use new home-specific images
                        // TODO: Add expertise_4_* ACF fields when available
                        $expertise_items = [
                            [
                                'title' => get_field('expertise_1_title') ?: 'Research Oligos',
                                'desc'  => get_field('expertise_1_description'),
                                'link'  => get_field('expertise_1_link') ?: '#',
                                'icon'  => 'https://synoligo.com/wp-content/uploads/2026/04/home-research-oligos-icon.png',
                                'iw'    => 71, 'ih' => 46,
                            ],
                            [
                                'title' => get_field('expertise_2_title') ?: 'Diagnostic Oligos',
                                'desc'  => get_field('expertise_2_description'),
                                'link'  => get_field('expertise_2_link') ?: '#',
                                'icon'  => 'https://synoligo.com/wp-content/uploads/2026/04/home-diagnostic-oligs-icon.png',
                                'iw'    => 73, 'ih' => 38,
                            ],
                            [
                                'title' => get_field('expertise_3_title') ?: 'Therapeutic Oligos',
                                'desc'  => get_field('expertise_3_description'),
                                'link'  => get_field('expertise_3_link') ?: '#',
                                'icon'  => 'https://synoligo.com/wp-content/uploads/2026/04/home-therapeutic-oligso-icon.png',
                                'iw'    => 76, 'ih' => 45,
                            ],
                            [
                                'title' => get_field('expertise_4_title') ?: 'In Vitro Screening',
                                'desc'  => get_field('expertise_4_description') ?: 'In vitro screening to identify lead candidates in as fast as 3 weeks.',
                                'link'  => get_field('expertise_4_link') ?: '#',
                                'icon'  => 'https://synoligo.com/wp-content/uploads/2026/04/home-in-vitro-screening-icon.png',
                                'iw'    => 54, 'ih' => 55,
                            ],
                        ];
                        ?>
                        <?php foreach ( $expertise_items as $item ) : ?>
                            <a href="<?php echo esc_url( $item['link'] ); ?>" class="hpv2-expertise__item">
                                <div class="hpv2-expertise__item-icon">
                                    <img src="<?php echo esc_url( $item['icon'] ); ?>"
                                         width="<?php echo $item['iw']; ?>"
                                         height="<?php echo $item['ih']; ?>"
                                         alt="" />
                                </div>
                                <div class="hpv2-expertise__item-body">
                                    <span class="hpv2-expertise__item-title"><?php echo esc_html( $item['title'] ); ?></span>
                                    <?php if ( ! empty( $item['desc'] ) ) : ?>
                                        <p class="hpv2-expertise__item-desc"><?php echo esc_html( $item['desc'] ); ?></p>
                                    <?php endif; ?>
                                </div>
                                <img src="https://synoligo.com/wp-content/uploads/2026/04/aoe-arrow.png"
                                     width="31" height="16" alt="" class="hpv2-expertise__item-arrow" />
                            </a>
                        <?php endforeach; ?>

                        <?php /*
                        <?php $expertise_cta = get_field('expertise_cta'); ?>
                        <div class="mt-4">
                            <a href="<?php echo esc_url( $expertise_cta ?: '#' ); ?>" class="btn-hpv2-success">Learn More &rsaquo;</a>
                        </div>
                        */ ?>

                    </div>
                </div>
            </div>
        </section>
        <!-- ═══ /AREAS OF EXPERTISE ══════════════════════════════ -->
        </div><!-- /.hpv2-top-zone -->


        <!-- ═══════════════════════════════════════════════════════
             PROMOTIONS BAR
        ════════════════════════════════════════════════════════════ -->
        <?php
        $promo_items = get_field('promotions_items') ?: [];
        ?>
        <section class="hpv2-promo-bar" aria-label="Promotions" data-hpv2-bar-slider data-interval="6000">
            <div class="container d-flex align-items-stretch">

            <div class="hpv2-promo-bar__label">
                <div>
                    <!-- TODO: replace with ACF image field 'promotions_icon' when available -->
                    <img src="https://synoligo.com/wp-content/uploads/2026/04/home-promotions-icon.png"
                         alt="" class="promo-icon" />
                    <span class="promo-text">Promotions</span>
                </div>
                <div class="hpv2-promo-bar__controls">
                    <button class="hpv2-promo-bar__arrow" data-bar-dir="prev" aria-label="Previous">
                        <img src="https://synoligo.com/wp-content/uploads/2026/04/whats-new-arrow-left.png" alt="Previous" />
                    </button>
                    <span class="hpv2-promo-bar__counter" aria-live="polite">1 / <?php echo count( $promo_items ); ?></span>
                    <button class="hpv2-promo-bar__arrow" data-bar-dir="next" aria-label="Next">
                        <img src="https://synoligo.com/wp-content/uploads/2026/04/whats-new-arrow-right.png" alt="Next" />
                    </button>
                </div>
            </div>

            <div class="hpv2-promo-bar__body">
                <?php foreach ( $promo_items as $i => $item ) : ?>
                    <div class="hpv2-promo-slide <?php echo $i === 0 ? 'is-active' : ''; ?>">
                        <h3><?php echo esc_html( $item['title'] ); ?></h3>
                        <p><?php echo esc_html( $item['desc'] ); ?></p>
                        <?php if ( ! empty( $item['cta_url'] ) ) : ?>
                            <a href="<?php echo esc_url( $item['cta_url'] ); ?>" class="btn-wn-cta" target="_blank">
                                <?php echo esc_html( $item['cta_label'] ); ?>
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="hpv2-promo-bar__image">
                <?php foreach ( $promo_items as $i => $item ) :
                    $img_url = !empty( $item['image'] ) ? ( is_array( $item['image'] ) ? $item['image']['url'] : $item['image'] ) : '';
                ?>
                    <?php if ( $img_url ) : ?>
                        <img src="<?php echo esc_url( $img_url ); ?>" alt="Promotion"
                             class="hpv2-promo-slide-img <?php echo $i === 0 ? 'is-active' : ''; ?>">
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>

            </div><!-- /.container -->
        </section>
        <!-- ═══ /PROMOTIONS BAR ══════════════════════════════════ -->


        <!-- ═══════════════════════════════════════════════════════
             WHY CHOOSE US
        ════════════════════════════════════════════════════════════ -->
        <section class="hpv2-why" aria-label="Why Choose Us">
            <div class="container container-why-us">
                <div class="hpv2-why__heading">
                    <img src="https://synoligo.com/wp-content/uploads/2026/04/icon-why-us.png"
                         alt="" class="why-main-icon" />
                    <h2><?php echo esc_html( $why_title ?: 'Why Choose Us?' ); ?></h2>
                    <img src="https://synoligo.com/wp-content/uploads/2026/04/green-bar.png" alt="" class="green-bar centered" />
                </div>
                <div class="row g-0">
                    <?php
                    $why_items = [
                        [ get_field('why_choose_us_item_title_1'), get_field('why_choose_us_item_description_1') ],
                        [ get_field('why_choose_us_item_title_2'), get_field('why_choose_us_item_description_2') ],
                        [ get_field('why_choose_us_item_title_3'), get_field('why_choose_us_item_description_3') ],
                        [ get_field('why_choose_us_item_title_4'), get_field('why_choose_us_item_description_4') ],
                    ];
                    $last = count( $why_items ) - 1;
                    foreach ( $why_items as $idx => $item ) :
                        [$title, $desc] = $item;
                    ?>
                    <div class="col-md-6 col-xl-3">
                        <div class="hpv2-why-card">
                            <img src="https://synoligo.com/wp-content/uploads/2026/04/icon-why-us-chkmrk.png"
                                 width="49" height="42" alt="" class="hpv2-why-card__icon" />
                            <h4><?php echo esc_html( $title ); ?></h4>
                            <p><?php echo wp_kses_post( $desc ); ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <!-- ═══ /WHY CHOOSE US ═══════════════════════════════════ -->


        <!-- ═══════════════════════════════════════════════════════
             CURRENT STATS
        ════════════════════════════════════════════════════════════ -->
        <section class="hpv2-stats" aria-label="Current Stats" id="hpv2-stats-section">
            <div class="container container-current-stats">
                <div class="hpv2-stats__heading">
                    <h2><?php echo esc_html( $stat_title ?: 'Current Stats' ); ?></h2>
                    <img src="https://synoligo.com/wp-content/uploads/2026/04/green-bar.png" alt="" class="green-bar centered" />
                </div>
                <?php if ( $stat_desc ) : ?>
                    <p class="hpv2-stats__sub"><?php echo wp_kses_post( $stat_desc ); ?></p>
                <?php else : ?>
                    <p class="hpv2-stats__sub">We let our data and customer testimonials speak for our performance and commitment to manufacturing excellence.</p>
                <?php endif; ?>

                <div class="row g-4">
                    <?php
                    // Strip non-numeric chars to get a count target; preserve suffix for display.
                    // data-count = raw number for animation; data-suffix = appended symbol.
                    $stats = [
                        [
                            'icon'   => 'https://synoligo.com/wp-content/uploads/2026/04/icon-stats-sequences.png',
                            'raw'    => (string) ( (int) preg_replace( '/[^0-9]/', '', $sequences ) / 1000 ),
                            'suffix' => 'K+',
                            'label'  => 'Sequences Delivered Daily',
                        ],
                        [
                            'icon'   => 'https://synoligo.com/wp-content/uploads/2026/04/icon-stats-customers.png',
                            'raw'    => preg_replace( '/[^0-9]/', '', $customers ),
                            'suffix' => '+',
                            'label'  => 'Active Customers',
                        ],
                        [
                            'icon'   => 'https://synoligo.com/wp-content/uploads/2026/04/icon-stats-mods.png',
                            'raw'    => preg_replace( '/[^0-9]/', '', $mods ),
                            'suffix' => '+',
                            'label'  => 'Unique Mods Always In Stock',
                        ],
                        [
                            'icon'     => 'https://synoligo.com/wp-content/uploads/2026/04/icon-stats-scalable.png',
                            'raw'      => null,
                            'text_val' => $scalability ?: 'nmol (µg) to mmol (100+ gram)',
                            'label'    => 'Scalability',
                        ],
                    ];
                    foreach ( $stats as $s ) : ?>
                    <div class="col-sm-6 col-xl-3">
                        <div class="hpv2-stat-box">
                            <img src="<?php echo esc_url( $s['icon'] ); ?>" alt="" class="hpv2-stat-box__icon" />
                            <div class="hpv2-stat-box__number">
                                <?php if ( ! empty( $s['raw'] ) ) : ?>
                                    <span class="stat-val" data-count="<?php echo esc_attr( $s['raw'] ); ?>">0</span>
                                    <span class="stat-suffix"><?php echo esc_html( $s['suffix'] ); ?></span>
                                <?php else : ?>
                                    <span class="stat-text-val"><?php echo esc_html( $s['text_val'] ?? '' ); ?></span>
                                <?php endif; ?>
                            </div>
                            <p class="hpv2-stat-box__label"><?php echo esc_html( $s['label'] ); ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <!-- ═══ /STATS ══════════════════════════════════════════ -->


        <!-- ═══════════════════════════════════════════════════════
             TESTIMONIALS
        ════════════════════════════════════════════════════════════ -->
        <section class="hpv2-testimonials" aria-label="Testimonials">
            <div class="container">
                <div class="hpv2-testimonials__heading">
                    <img src="https://synoligo.com/wp-content/uploads/2026/04/icon-testimonials.png"
                         alt="" class="testi-main-icon" />
                    <h2>Testimonials</h2>
                    <p>Customer Satisfaction Guaranteed!</p>
                    <img src="https://synoligo.com/wp-content/uploads/2026/04/green-bar.png" alt="" class="green-bar centered" />
                </div>

                <div class="hpv2-testi-wrap">

                    <?php if ( have_rows('testimonials') ) : ?>
                        <?php $testi_count = 0; while ( have_rows('testimonials') ) : the_row(); ?>
                        <div class="hpv2-testi-slide <?php echo $testi_count === 0 ? 'is-active' : ''; ?>"
                             data-testi-index="<?php echo $testi_count; ?>">
                            <p><?php echo esc_html( get_sub_field('testimonial') ); ?></p>
                            <span class="testi-author"><?php echo esc_html( get_sub_field('testimonial_author') ); ?></span>
                        </div>
                        <?php $testi_count++; endwhile; ?>

                        <div class="hpv2-testi-dots">
                            <?php for ( $d = 0; $d < $testi_count; $d++ ) : ?>
                                <button
                                    class="hpv2-testi-dot <?php echo $d === 0 ? 'is-active' : ''; ?>"
                                    data-testi-to="<?php echo $d; ?>"
                                    aria-label="Testimonial <?php echo $d + 1; ?>"
                                ></button>
                            <?php endfor; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>
        <!-- ═══ /TESTIMONIALS ═══════════════════════════════════ -->


        <!-- ═══════════════════════════════════════════════════════
             RECENT NEWS
        ════════════════════════════════════════════════════════════ -->
        <?php
        // Helper to render a news/event card
        function hpv2_news_card( $type_label = 'News' ) { ?>
                                <span class="hpv2-news-card__type"><?php echo esc_html( $type_label ); ?></span>
                                <span class="hpv2-news-card__date"><?php echo get_the_date('F j, Y'); ?></span>
                                <h3 class="hpv2-news-card__title">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h3>
                                <p class="hpv2-news-card__excerpt"><?php echo wp_trim_words( get_the_excerpt(), 18 ); ?></p>
                                <a href="<?php the_permalink(); ?>" class="hpv2-news-card__link">
                                    <img src="https://synoligo.com/wp-content/uploads/2026/04/aoe-arrow.png" width="31" height="16" alt="" />
                                </a>
        <?php }
        ?>
        <section class="hpv2-news" aria-label="Recent News">
            <div class="container">
                <div class="hpv2-news__heading">
                    <h2>Recent News</h2>
                    <img src="https://synoligo.com/wp-content/uploads/2026/04/green-bar.png" alt="" class="green-bar centered" />
                </div>
                <div class="row g-4">
                    <?php
                    $news_cat_filter = [[ 'taxonomy' => 'category', 'field' => 'slug', 'terms' => 'news' ]];
                    // Step 1: get featured news posts
                    $news_featured = get_posts([
                        'post_type'   => 'news-events',
                        'numberposts' => 3,
                        'post_status' => 'publish',
                        'orderby'     => 'date',
                        'order'       => 'DESC',
                        'tax_query'   => $news_cat_filter,
                        'meta_query'  => [[ 'key' => 'is_featured', 'value' => '1', 'compare' => '=' ]],
                    ]);
                    $news_ids = wp_list_pluck( $news_featured, 'ID' );
                    $news_needed = 3 - count( $news_ids );
                    // Step 2: fill remaining slots with most recent non-featured news
                    if ( $news_needed > 0 ) {
                        $news_filler = get_posts([
                            'post_type'    => 'news-events',
                            'numberposts'  => $news_needed,
                            'post_status'  => 'publish',
                            'orderby'      => 'date',
                            'order'        => 'DESC',
                            'tax_query'    => $news_cat_filter,
                            'post__not_in' => $news_ids ?: [0],
                        ]);
                        $news_ids = array_merge( $news_ids, wp_list_pluck( $news_filler, 'ID' ) );
                    }
                    // Step 3: build query from ordered IDs
                    $news_query = new WP_Query( $news_ids ? [
                        'post_type'      => 'news-events',
                        'posts_per_page' => 3,
                        'post__in'       => $news_ids,
                        'orderby'        => 'post__in',
                        'post_status'    => 'publish',
                    ] : [
                        'post_type' => 'news-events', 'posts_per_page' => 3,
                        'post_status' => 'publish', 'orderby' => 'date', 'order' => 'DESC',
                    ]);
                    if ( $news_query->have_posts() ) :
                        while ( $news_query->have_posts() ) : $news_query->the_post(); ?>
                        <div class="col-md-6 col-lg-4">
                            <article class="hpv2-news-card">
                                <?php if ( has_post_thumbnail() ) : ?>
                                    <img src="<?php the_post_thumbnail_url('medium_large'); ?>"
                                         alt="<?php echo esc_attr( get_the_title() ); ?>"
                                         class="hpv2-news-card__img" loading="lazy" />
                                <?php else : ?>
                                    <div class="hpv2-news-card__placeholder"><i class="bi bi-newspaper"></i></div>
                                <?php endif; ?>
                                <div class="hpv2-news-card__body">
                                    <?php hpv2_news_card( 'News' ); ?>
                                </div>
                            </article>
                        </div>
                        <?php endwhile; wp_reset_postdata();
                    else : ?>
                        <div class="col-12"><p class="text-muted">No recent news found.</p></div>
                    <?php endif; ?>
                </div>
                <div class="text-center mt-5">
                    <a href="/news-and-events/?category=news" class="btn-wn-cta">
                        VIEW ALL
                    </a>
                </div>
            </div>
        </section>
        <!-- ═══ /RECENT NEWS ════════════════════════════════════ -->


        <!-- ═══════════════════════════════════════════════════════
             UPCOMING EVENTS
        ════════════════════════════════════════════════════════════ -->
        <section class="hpv2-events" aria-label="Upcoming Events">
            <div class="container">
                <div class="hpv2-news__heading">
                    <h2>Upcoming Events</h2>
                    <img src="https://synoligo.com/wp-content/uploads/2026/04/green-bar.png" alt="" class="green-bar centered" />
                </div>
                <div class="row g-4">
                    <?php
                    $events_cat_filter = [[ 'taxonomy' => 'category', 'field' => 'slug', 'terms' => 'events' ]];
                    // Step 1: get featured event posts
                    $events_featured = get_posts([
                        'post_type'   => 'news-events',
                        'numberposts' => 3,
                        'post_status' => 'publish',
                        'orderby'     => 'date',
                        'order'       => 'DESC',
                        'tax_query'   => $events_cat_filter,
                        'meta_query'  => [[ 'key' => 'is_featured', 'value' => '1', 'compare' => '=' ]],
                    ]);
                    $events_ids = wp_list_pluck( $events_featured, 'ID' );
                    $events_needed = 3 - count( $events_ids );
                    // Step 2: fill remaining slots with most recent non-featured events
                    if ( $events_needed > 0 ) {
                        $events_filler = get_posts([
                            'post_type'    => 'news-events',
                            'numberposts'  => $events_needed,
                            'post_status'  => 'publish',
                            'orderby'      => 'date',
                            'order'        => 'DESC',
                            'tax_query'    => $events_cat_filter,
                            'post__not_in' => $events_ids ?: [0],
                        ]);
                        $events_ids = array_merge( $events_ids, wp_list_pluck( $events_filler, 'ID' ) );
                    }
                    // Step 3: build query from ordered IDs
                    $events_query = new WP_Query( $events_ids ? [
                        'post_type'      => 'news-events',
                        'posts_per_page' => 3,
                        'post__in'       => $events_ids,
                        'orderby'        => 'post__in',
                        'post_status'    => 'publish',
                    ] : [
                        'post_type' => 'news-events', 'posts_per_page' => 3,
                        'post_status' => 'publish', 'orderby' => 'date', 'order' => 'DESC',
                    ]);
                    if ( $events_query->have_posts() ) :
                        while ( $events_query->have_posts() ) : $events_query->the_post(); ?>
                        <div class="col-md-6 col-lg-4">
                            <article class="hpv2-news-card">
                                <?php if ( has_post_thumbnail() ) : ?>
                                    <img src="<?php the_post_thumbnail_url('medium_large'); ?>"
                                         alt="<?php echo esc_attr( get_the_title() ); ?>"
                                         class="hpv2-news-card__img" loading="lazy" />
                                <?php else : ?>
                                    <div class="hpv2-news-card__placeholder"><i class="bi bi-calendar-event"></i></div>
                                <?php endif; ?>
                                <div class="hpv2-news-card__body">
                                    <?php hpv2_news_card( 'Event' ); ?>
                                </div>
                            </article>
                        </div>
                        <?php endwhile; wp_reset_postdata();
                    else : ?>
                        <div class="col-12"><p class="text-muted">No upcoming events found.</p></div>
                    <?php endif; ?>
                </div>
                <div class="text-center mt-5">
                    <a href="/news-and-events/?category=events" class="btn-wn-cta">
                        VIEW ALL
                    </a>
                </div>
            </div>
        </section>
        <!-- ═══ /UPCOMING EVENTS ════════════════════════════════ -->





      </div><!-- /.entry-content -->
    </main>
  </div><!-- /#primary -->
</div><!-- /#content -->

<?php get_footer(); ?>

<script>
/* ═══════════════════════════════════════════════════════════════════
   HOME PAGE V2 — JavaScript
════════════════════════════════════════════════════════════════════ */
(function () {
    'use strict';

    /* ── Config ─────────────────────────────────────────────────────
       Set SLIDER_AUTOPLAY to true to enable auto-sliding on all
       sliders (What's New + Promotions), or false to disable it.
       Individual interval durations are set via data-interval (ms)
       on each slider element in the HTML.
    ─────────────────────────────────────────────────────────────── */
    var SLIDER_AUTOPLAY = true;

    /* ── Generic Slider ─────────────────────────────────────────── */
    function initSlider(el) {
        var slides   = Array.from(el.querySelectorAll('.hpv2-slide'));
        var counter  = el.querySelector('.hpv2-slider__counter');
        var interval = parseInt(el.dataset.interval || 5000, 10);
        var current  = 0;
        var timer    = null;

        if (!slides.length) return;

        function show(idx) {
            slides[current].classList.remove('is-active');
            current = (idx + slides.length) % slides.length;
            slides[current].classList.add('is-active');
            if (counter) counter.textContent = (current + 1) + ' / ' + slides.length;
        }

        function startAuto() {
            if (!SLIDER_AUTOPLAY || slides.length < 2) return;
            timer = setInterval(function () { show(current + 1); }, interval);
        }

        function stopAuto() {
            clearInterval(timer);
            timer = null;
        }

        // Arrows always work regardless of SLIDER_AUTOPLAY
        el.querySelectorAll('.hpv2-slider__arrow').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var dir = btn.dataset.dir === 'prev' ? -1 : 1;
                stopAuto();
                show(current + dir);
                startAuto(); // restarts only if SLIDER_AUTOPLAY is true
            });
        });

        if (slides.length < 2) {
            el.querySelectorAll('.hpv2-slider__arrow').forEach(function (b) {
                b.style.display = 'none';
            });
            return;
        }

        startAuto();
    }

    document.querySelectorAll('[data-hpv2-slider]').forEach(initSlider);

    /* ── Bar Slider (What's New / Promotions full-width bars) ─── */
    function initBarSlider(el) {
        var slides   = Array.from(el.querySelectorAll('.hpv2-bar-slide, .hpv2-promo-slide'));
        var images   = Array.from(el.querySelectorAll('.hpv2-wn-slide-img, .hpv2-promo-slide-img'));
        var counter  = el.querySelector('[class$="__counter"]');
        var interval = parseInt(el.dataset.interval || 5000, 10);
        var current  = 0;
        var timer    = null;

        if (!slides.length) return;

        // Measure the true max height across all slides, then lock it
        requestAnimationFrame(function () {
            var originalActive = current;
            var maxH = 0;
            slides.forEach(function (s, i) {
                s.classList.add('is-active');
                if (images[i]) images[i].classList.add('is-active');
            });
            maxH = el.offsetHeight;
            slides.forEach(function (s, i) {
                s.classList.remove('is-active');
                if (images[i]) images[i].classList.remove('is-active');
            });
            slides[originalActive].classList.add('is-active');
            if (images[originalActive]) images[originalActive].classList.add('is-active');
            el.style.height = maxH + 'px';
            el.style.overflow = 'hidden';
        });

        function show(idx) {
            var next = (idx + slides.length) % slides.length;
            slides[next].classList.add('is-active');
            if (images[next]) { images[next].classList.add('is-active'); }
            slides[current].classList.remove('is-active');
            if (images[current]) { images[current].classList.remove('is-active'); }
            current = next;
            if (counter) counter.textContent = (current + 1) + ' / ' + slides.length;
        }

        function startAuto() {
            if (!SLIDER_AUTOPLAY || slides.length < 2) return;
            timer = setInterval(function () { show(current + 1); }, interval);
        }

        function stopAuto() { clearInterval(timer); timer = null; }

        el.querySelectorAll('[data-bar-dir]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                if (slides.length < 2) return;
                var dir = btn.dataset.barDir === 'prev' ? -1 : 1;
                stopAuto();
                show(current + dir);
                startAuto();
            });
        });

        startAuto();
    }

    document.querySelectorAll('[data-hpv2-bar-slider]').forEach(initBarSlider);


    /* ── Stat Counter Animation ─────────────────────────────────── */
    var statsSection = document.getElementById('hpv2-stats-section');
    var statsAnimated = false;

    function animateCounters() {
        if (statsAnimated) return;
        statsAnimated = true;

        document.querySelectorAll('.hpv2-stat-box .stat-val[data-count]').forEach(function (el) {
            var target   = parseInt(el.dataset.count, 10);
            var duration = 1600; // ms
            var steps    = 60;
            var step     = 0;
            var inc      = target / steps;

            var timer = setInterval(function () {
                step++;
                var val = Math.round(inc * step);
                if (step >= steps) {
                    val = target;
                    clearInterval(timer);
                }
                el.textContent = val.toLocaleString();
            }, duration / steps);
        });
    }

    if (statsSection && 'IntersectionObserver' in window) {
        var observer = new IntersectionObserver(function (entries) {
            if (entries[0].isIntersecting) {
                animateCounters();
                observer.disconnect();
            }
        }, { threshold: 0.3 });
        observer.observe(statsSection);
    } else if (statsSection) {
        // Fallback for browsers without IntersectionObserver
        animateCounters();
    }


    /* ── Testimonial Auto-Rotate ────────────────────────────────── */
    var testiSlides = Array.from(document.querySelectorAll('.hpv2-testi-slide'));
    var testiDots   = Array.from(document.querySelectorAll('.hpv2-testi-dot'));
    var testiCurrent = 0;
    var testiTimer;

    function showTesti(idx) {
        testiSlides[testiCurrent].classList.remove('is-active');
        testiDots[testiCurrent] && testiDots[testiCurrent].classList.remove('is-active');
        testiCurrent = (idx + testiSlides.length) % testiSlides.length;
        testiSlides[testiCurrent].classList.add('is-active');
        testiDots[testiCurrent] && testiDots[testiCurrent].classList.add('is-active');
    }

    if (testiSlides.length > 1) {
        testiTimer = setInterval(function () {
            showTesti(testiCurrent + 1);
        }, 5000);
    }

    testiDots.forEach(function (dot) {
        dot.addEventListener('click', function () {
            clearInterval(testiTimer);
            showTesti(parseInt(dot.dataset.testiTo, 10));
            // Restart after manual click
            testiTimer = setInterval(function () { showTesti(testiCurrent + 1); }, 5000);
        });
    });

})();

// ── Sticky nav: transparent at top, white on scroll ──────────────
(function () {
    var header = document.getElementById('synoligo-header');
    if (!header) return;
    function updateNav() {
        if (window.scrollY > 10) {
            header.classList.add('hpv2-scrolled');
        } else {
            header.classList.remove('hpv2-scrolled');
        }
    }
    window.addEventListener('scroll', updateNav, { passive: true });
    updateNav();
})();
</script>
