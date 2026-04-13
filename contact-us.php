<?php

/**
 * Template Name: Contact page
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Bootscore
 */

get_header();
?>

<style>
:root {
  --contact-hero-visible-height: 150px;
  --contact-hero-center-y: 75px;
}

.contact-page {
  overflow: visible;
    padding-top: 0 !important;
}

.contact-page .contact-hero {
  position: relative;
  visibility: hidden;

  background: #2f5fa7;
  min-height: 130px;
  overflow: hidden;
}
.contact-page .contact-hero.is-ready {
  visibility: visible;
}
.contact-page .contact-hero-inner {
  display: flex;
  align-items: center;
  justify-content: center;
  min-height: 130px;
  padding: 20px 16px;
}

.contact-page .contact-hero-inner h1 {
  position: static;
  transform: none;
  margin: 0;
  width: 100%;
  text-align: center;
  color: #fff;
  line-height: 1.2;
}

.contact-page #content,
.contact-page #primary,
.contact-page .site-main,
.contact-page .entry-content {
  overflow: visible;
}

.contact-page .contact-hero-title {
  width: 100%;
  text-align: center;
}

footer,
.site-footer {
  position: relative;
  z-index: 1;
}
.contact-page .contact-hero h1 {
  margin: 0;
  width: 100%;
  color: #fff;
  line-height: 1.2;
  text-align: center;
}
.contact-page .container.py-4,
.contact-page .carddd,
.contact-page .contact-get-in-touch,
.contact-page .contact-subheader {
  position: relative;
}

.contact-page .carddd {
  display: block;
}

.contact-page .row {
  align-items: flex-start;
}

.contact-page .contact-form {
  position: relative;
  overflow: visible;
  background: #fff;
  border-radius: 16px;
  margin-bottom: 24px;
  z-index: 1;
}

.contact-page .contact-get-in-touch {
  background: #fff;
  border-radius: 16px;
  overflow: visible;
  z-index: 1;
}

.contact-page .contact-subheader {
  overflow: visible;
  z-index: 1;
}

.contact-page .contact-form form,
.contact-page .contact-form .acf-form,
.contact-page .contact-form .acf-fields {
  display: block;
  width: 100%;
}

.contact-page .contact-form .acf-fields::after,
.contact-page .contact-form form::after,
.contact-page .contact-form .acf-form::after {
  content: "";
  display: block;
  clear: both;
}

.contact-page .contact-form .acf-fields > .acf-field {
  clear: both;
  float: none !important;
  width: 100% !important;
  max-width: 100% !important;
  position: relative !important;
  margin-bottom: 16px;
}

.contact-page .contact-form .acf-field,
.contact-page .contact-form .acf-input,
.contact-page .contact-form .acf-label,
.contact-page .contact-form .acf-field-group,
.contact-page .contact-form .acf-field-repeater,
.contact-page .contact-form .acf-row,
.contact-page .contact-form .acf-table,
.contact-page .contact-form .acf-input-wrap,
.contact-page .contact-form .acf-input > div {
  width: 100%;
  max-width: 100%;
  box-sizing: border-box;
}

.contact-page .contact-form .acf-field-message,
.contact-page .contact-form .acf-field-html,
.contact-page .contact-form .acf-field-group,
.contact-page .contact-form .acf-field-recaptcha {
  position: relative !important;
  overflow: visible;
  clear: both;
  width: 100%;
}

.contact-page .contact-form .acf-field-message::after,
.contact-page .contact-form .acf-field-html::after,
.contact-page .contact-form .acf-field-group::after {
  content: "";
  display: block;
  clear: both;
}

.contact-page .contact-form .acf-field-message * {
  max-width: 100% !important;
  box-sizing: border-box;
}

.contact-page .contact-form iframe,
.contact-page .contact-form img,
.contact-page .contact-form video,
.contact-page .contact-form svg,
.contact-page .contact-form .g-recaptcha {
  max-width: 100% !important;
  height: auto;
  display: block;
}

.contact-page .contact-form input:not([type="checkbox"]):not([type="radio"]),
.contact-page .contact-form select,
.contact-page .contact-form textarea,
.contact-page .contact-form button {
  width: 100%;
  max-width: 100%;
  box-sizing: border-box;
}

.contact-page .contact-form textarea {
  min-height: 140px;
}

.contact-page .contact-form .g-recaptcha,
.contact-page .contact-form .grecaptcha-badge {
  max-width: 100%;
  overflow: hidden;
}

.contact-page .contact-other-detail-text a {
  word-break: break-word;
}

.new-subscribe-section {
  position: relative;
  clear: both;
  display: block;
  width: 100%;
  margin-top: 24px;
}

.new-subscribe-section .container {
  margin-top: 0 !important;
}
  
@media (max-width: 991.98px) {

  .new-subscribe-section {
    margin-top: 16px !important;
  }

  .contact-page .container.py-4 {
    padding-top: 1rem !important;
    padding-bottom: 1rem !important;
  }

  .contact-page .carddd.py-md-5 {
    padding-top: 0 !important;
    padding-bottom: 0 !important;
  }

  .contact-page .contact-subheader {
    padding-bottom: 1rem !important;
  }

  .contact-page .contact-subheader h3 {
    font-size: 1.4rem;
    line-height: 1.25;
    margin-bottom: 0.75rem;
  }

  .contact-page .contact-subheader p {
    font-size: 0.98rem;
    line-height: 1.55;
    margin-bottom: 0;
  }

  .contact-page .row > [class*="col-"] {
    width: 100%;
    margin-bottom: 1.25rem;
  }

  .contact-page .col-lg-8,
  .contact-page .col-lg-4 {
    flex: 0 0 100%;
    max-width: 100%;
  }

  .contact-page .contact-form {
    margin-bottom: 0;
    padding: 1rem !important;
    border-radius: 14px;
  }

  .contact-page .contact-get-in-touch {
    margin-top: 0 !important;
    padding: 1rem !important;
    border-radius: 14px;
    height: auto !important;
  }

  .contact-page .contact-get-in-touch h3 {
    font-size: 1.3rem;
    line-height: 1.3;
    margin-bottom: 1rem !important;
  }

  .contact-page .contact-other-detail {
    padding: 0.9rem 0 !important;
  }

  .contact-page .contact-other-detail h4 {
    font-size: 1rem;
    margin-bottom: 0.5rem !important;
  }

  .contact-page .d-flex {
    align-items: flex-start !important;
  }

  .contact-page .contact-other-detail-icon {
    margin-top: 2px;
  }

  .contact-page .contact-other-detail-text {
    font-size: 0.95rem;
    line-height: 1.55;
  }

  .contact-page .contact-form .acf-fields > .acf-field {
    clear: both;
    width: 100% !important;
    max-width: 100% !important;
    float: none !important;
    margin: 0 0 1rem 0 !important;
    padding: 0 !important;
  }

  .contact-page .contact-form .acf-label {
    margin-bottom: 0.4rem;
  }

  .contact-page .contact-form .acf-label label {
    display: block;
    font-size: 0.95rem;
    line-height: 1.4;
  }

  .contact-page .contact-form input[type="text"],
  .contact-page .contact-form input[type="email"],
  .contact-page .contact-form input[type="tel"],
  .contact-page .contact-form input[type="url"],
  .contact-page .contact-form input[type="number"],
  .contact-page .contact-form input[type="search"],
  .contact-page .contact-form input[type="date"],
  .contact-page .contact-form input[type="datetime-local"],
  .contact-page .contact-form select,
  .contact-page .contact-form textarea {
    min-height: 48px;
    font-size: 16px;
    padding: 12px 14px;
    border-radius: 10px;
  }

  .contact-page .contact-form textarea {
    min-height: 140px;
  }

  .contact-page .contact-form .acf-button,
  .contact-page .contact-form button,
  .contact-page .contact-form input[type="submit"] {
    width: 100%;
    min-height: 48px;
    border-radius: 999px;
    font-size: 1rem;
  }

  .contact-page .contact-form .acf-field-message,
  .contact-page .contact-form .acf-field-wysiwyg,
  .contact-page .contact-form .acf-field-group {
    overflow: visible;
  }

  .contact-page .contact-form .acf-field-message img,
  .contact-page .contact-form .acf-field-wysiwyg img {
    display: block;
    max-width: 100% !important;
    height: auto !important;
    margin: 0 auto;
  }

  .contact-page .contact-form .acf-field-message [style*="position:absolute"],
  .contact-page .contact-form .acf-field-message [style*="position: absolute"] {
    position: static !important;
    inset: auto !important;
    top: auto !important;
    left: auto !important;
    right: auto !important;
    bottom: auto !important;
    transform: none !important;
  }

  .contact-page .contact-form .acf-field-message [style*="float:left"],
  .contact-page .contact-form .acf-field-message [style*="float: left"],
  .contact-page .contact-form .acf-field-message [style*="float:right"],
  .contact-page .contact-form .acf-field-message [style*="float: right"] {
    float: none !important;
    display: block !important;
    width: 100% !important;
  }

  .contact-page .contact-form .g-recaptcha {
    transform: scale(0.92);
    transform-origin: left top;
  }
}

@media (max-width: 575.98px) {

footer,
.new-subscribe-inner,
.col-lg-4,
 #synoligo-header .promo-bar
{
  display: none;
}
  .contact-page .contact-hero h1 {
    font-size: 1.9rem;
    line-height: 1.15;
  }

  .contact-page .contact-subheader h3 {
    font-size: 1.2rem;
  }

  .contact-page .contact-get-in-touch {
    padding: 0.9rem !important;
  }

  .contact-page .contact-form .g-recaptcha {
    transform: scale(0.84);
    transform-origin: left top;
  }

  .contact-page .contact-hero {
    min-height: 130px;
    margin-top: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
  }

 .contact-page .contact-hero-inner {
    min-height: 110px;
    width: 100%;
    padding: 0 14px;
    display: flex;
    align-items: center;
    justify-content: center;
  }
 .contact-page .contact-hero h1,
  .contact-page .contact-hero-inner h1 {
    font-size: 1.9rem;
    line-height: 1.15;
        text-align: center;

  }

  .contact-page .contact-form {
    padding: 0.9rem !important;
    border-radius: 16px !important;
  }

  .contact-page .contact-form .g-recaptcha {
    transform: scale(0.86);
    transform-origin: center top !important;
  }

  .contact-page .contact-form textarea {
    min-height: 140px !important;
  }

  .contact-page .contact-subheader h3 {
    font-size: 1.15rem !important;
  }

.contact-page .contact-subheader p,
.contact-page .contact-other-detail-text,
.contact-page .contact-form .acf-field-true-false .acf-input label {
  font-size: 0.95rem !important;
}
}

/* ===== FORM POLISH ===== */
.contact-page .contact-form {
  box-shadow: 0 10px 30px rgba(0,0,0,0.06);
  border: 1px solid #eef2f7;
}

/* INPUTS */
.contact-page .contact-form input:not([type="checkbox"]):not([type="radio"]),
.contact-page .contact-form select,
.contact-page .contact-form textarea {
  border: 1px solid #dbe3ec;
  border-radius: 10px;
  padding: 12px 14px;
  transition: all 0.2s ease;
  background: #f9fbfd;
}

.contact-page .contact-form input:focus,
.contact-page .contact-form textarea:focus,
.contact-page .contact-form select:focus {
  border-color: #2f5fa7;
  box-shadow: 0 0 0 3px rgba(47,95,167,0.12);
  background: #fff;
  outline: none;
}

/* ===== RECAPTCHA WRAP ===== */
.contact-page .acf-field-recaptcha {
  margin-top: 20px;
  padding: 16px;
  border-radius: 12px;
  background: #f6f8fb;
  border: 1px solid #e4ebf3;
}

/* center captcha */
.contact-page .g-recaptcha {
  display: flex;
  justify-content: center;
}

/* ===== CONSENT TEXT ===== */
.contact-page .acf-field-true-false {
  font-size: 0.9rem;
  line-height: 1.5;
  color: #4a5568;
  margin-top: 12px;
}

.contact-page .acf-field-true-false input {
  margin-right: 8px;
  transform: scale(1.1);
}

/* ===== SUBMIT BUTTON ===== */
.contact-page .contact-form input[type="submit"],
.contact-page .contact-form button {
  margin-top: 20px;
  background: linear-gradient(135deg, #2f5fa7, #3f74c9);
  border: none;
  color: #fff;
  font-weight: 600;
  padding: 14px;
  border-radius: 999px;
  transition: all 0.25s ease;
  letter-spacing: 0.3px;
}

.contact-page .contact-form input[type="submit"]:hover,
.contact-page .contact-form button:hover {
  transform: translateY(-1px);
  box-shadow: 0 6px 18px rgba(47,95,167,0.25);
}

/* ===== BUTTON FULL WIDTH + CLEAN ===== */
.contact-page .acf-form-submit {
  text-align: center;
}

.contact-page .acf-form-submit input {
  width: 100%;
  max-width: 420px;
}

/* ===== BETTER SPACING ===== */
.contact-page .acf-field {
  margin-bottom: 18px !important;
}
.contact-page .contact-form {
  backdrop-filter: blur(6px);
  background: rgba(255,255,255,0.96);
}
/* ===== OPTIONAL: SECTION DIVIDER ===== */
.contact-page .acf-field-recaptcha::before {
  content: "Security Check";
  display: block;
  font-weight: 600;
  margin-bottom: 10px;
  color: #2f5fa7;
  font-size: 0.9rem;
}
/* ===== MOBILE UX UPGRADE ===== */
@media (max-width: 767.98px) {
  .contact-page .contact-form .acf-field-true-false {
    padding: 0.9rem !important;
    border: 1px solid #e6edf5;
    border-radius: 14px;
    background: #fbfcfe;
  }

  .contact-page .contact-form .acf-field-true-false .acf-label {
    display: none !important;
  }

  .contact-page .contact-form .acf-field-true-false .acf-input label {
    display: grid !important;
    grid-template-columns: 22px minmax(0, 1fr);
    column-gap: 12px !important;
    align-items: start !important;
    margin: 0 !important;
    font-size: 0.95rem !important;
    line-height: 1.6 !important;
    color: #425466;
    width: 100% !important;
  }

  .contact-page .contact-form .acf-field-true-false input[type="checkbox"] {
    width: 20px !important;
    min-width: 20px !important;
    max-width: 20px !important;
    height: 20px !important;
    margin: 3px 0 0 0 !important;
    flex: none !important;
    justify-self: start;
    align-self: start;
  }

  .contact-page .contact-form .acf-field-true-false .acf-input label span,
  .contact-page .contact-form .acf-field-true-false .acf-input label p,
  .contact-page .contact-form .acf-field-true-false .acf-input label div {
    min-width: 0;
    display: block;
  }

  .contact-page .contact-form .acf-field-true-false a {
    word-break: break-word;
  }
}



/* ===== DESKTOP: recaptcha + consent row polish ===== */
@media (min-width: 992px) {

  /* RECAPTCHA BLOCK */
  .contact-page .contact-form .acf-field-recaptcha {
    margin-top: 20px;
    margin-bottom: 18px !important;
    padding: 20px 22px;
    background: #f8fbff;
    border: 1px solid #dbe7f5;
    border-radius: 16px;
    box-shadow: inset 0 1px 0 rgba(255,255,255,0.8);
  }

  .contact-page .contact-form .acf-field-recaptcha .acf-label {
    margin-bottom: 12px !important;
  }

  .contact-page .contact-form .acf-field-recaptcha .acf-label label {
    font-size: 0.98rem;
    font-weight: 700;
    color: #1f2d3d;
    letter-spacing: 0.1px;
  }

  .contact-page .contact-form .acf-field-recaptcha .acf-input {
    display: flex;
    justify-content: flex-start;
    align-items: center;
  }

  .contact-page .contact-form .acf-field-recaptcha .g-recaptcha {
    transform: none !important;
    transform-origin: left top !important;
    margin: 0;
  }

  /* CONSENT BLOCK */
  .contact-page .contact-form .acf-field-true-false {
    margin-top: 0 !important;
    margin-bottom: 22px !important;
    padding: 18px 20px;
    background: #ffffff;
    border: 1px solid #e3e9f2;
    border-radius: 16px;
  }

  .contact-page .contact-form .acf-field-true-false .acf-label {
    display: none !important;
  }

  .contact-page .contact-form .acf-field-true-false input[type="checkbox"] {
    width: 18px !important;
    min-width: 18px !important;
    height: 18px !important;
    margin: 4px 0 0 0 !important;
    accent-color: #2f5fa7;
    box-shadow: none !important;
  }

  .contact-page .contact-form .acf-field-true-false a {
    color: #2f5fa7;
    font-weight: 500;
    text-decoration: none;
  }

  .contact-page .contact-form .acf-field-true-false a:hover {
    text-decoration: underline;
  }

  /* OPTIONAL: tighten the submit area under them */
  .contact-page .contact-form .acf-form-submit {
    margin-top: 10px;
    text-align: center;
  }
  .contact-page .contact-hero-inner {
    padding-top: calc(20px + var(--contact-hero-offset, 0px));
  }
  .contact-page .contact-form .acf-form-submit input[type="submit"] {
    min-width: 420px;
    max-width: 420px;
  }
    .contact-page .contact-hero {
    margin-top: 72px;
  }
}
.contact-page .contact-form .acf-form-submit input[type="submit"]:hover {
  transform: translateY(-1px);
  box-shadow: 0 6px 18px rgba(47,95,167,0.25);
  filter: brightness(1.05);
}
.contact-page .contact-form .acf-form-submit input[type="submit"] {
  width: 100%;
  max-width: 420px;
  margin: 20px auto 0;
  display: block;

  background: linear-gradient(135deg, #2f5fa7, #3f74c9) !important;
  color: #ffffff !important;
  border: none !important;

  font-weight: 600;
  padding: 14px;
  border-radius: 999px;
  letter-spacing: 0.3px;

  opacity: 1 !important;
}
.contact-page .contact-form .acf-field-true-false .acf-input label {
  display: flex !important;
  align-items: flex-start;
  gap: 12px;
  margin: 0 !important;
  font-size: 0.96rem;
  line-height: 1.65;
  color: #2f3b4a !important;
}
input[name="sms_consent"] {
  width: 22px;
  height: 22px;
  margin-top: 3px;
  accent-color: #2f5fa7;
}
/* ===== RECAPTCHA STRIPE-STYLE ROW ===== */
.contact-page .acf-field-acfe-recaptcha {
  margin-top: 16px;
  margin-bottom: 16px !important;
  padding: 14px 16px;
  background: #f8fbff;
  border: 1px solid #dbe7f5;
  border-radius: 12px;
}

.contact-page .acf-field-acfe-recaptcha::before {
  display: block;
  font-size: 0.8rem;
  font-weight: 600;
  color: #64748b;
  margin-bottom: 8px;
  letter-spacing: 0.4px;
  text-transform: uppercase;
}

.contact-page .acf-field-acfe-recaptcha .acf-required {
  color: #ef4444;
  margin-left: 4px;
}

@media (min-width: 992px) {

  .contact-page .acf-field-acfe-recaptcha .acf-label label {
    display: inline-block !important;
    white-space: nowrap !important;
    margin: 0 !important;
    font-size: 0.95rem !important;
    font-weight: 600 !important;
    color: #2f5fa7 !important;
  }

.contact-page .acf-field-acfe-recaptcha .acf-input-wrap {
  overflow: visible !important;
  width: auto !important;
  max-width: none !important;
}

  .contact-page .acf-field-acfe-recaptcha .acf-input > div,
  .contact-page .acf-field-acfe-recaptcha iframe,
  .contact-page .acf-field-acfe-recaptcha .g-recaptcha {
    width: auto !important;
    max-width: none !important;
  }
}

@media (max-width: 991.98px) {
  .contact-page .acf-field-acfe-recaptcha .acf-label {
    margin-bottom: 8px !important;
  }
}
/* cancel global full-width rules for recaptcha row */
.contact-page .acf-field-acfe-recaptcha .acf-input,
.contact-page .acf-field-acfe-recaptcha .acf-label,
.contact-page .acf-field-acfe-recaptcha .acf-input-wrap,
.contact-page .acf-field-acfe-recaptcha .acf-input > div {
  box-sizing: border-box;
}

@media (min-width: 992px) {
  .contact-page .acf-field-acfe-recaptcha .acf-input,
  .contact-page .acf-field-acfe-recaptcha .acf-label,
  .contact-page .acf-field-acfe-recaptcha .acf-input-wrap,
  .contact-page .acf-field-acfe-recaptcha .acf-input > div {
    width: auto !important;
    max-width: none !important;
  }
}


.contact-page .acf-field-acfe-recaptcha::before {
  display: block;
  font-size: 0.8rem;
  font-weight: 600;
  color: #64748b;
  margin-bottom: 8px;
  letter-spacing: 0.4px;
  text-transform: uppercase;
}

.contact-page .acf-field-acfe-recaptcha .acf-required {
  color: #ef4444;
  margin-left: 4px;
}

/* desktop: make the FIELD itself the layout */
@media (min-width: 992px) {
  .contact-page .acf-field-acfe-recaptcha {
    display: grid !important;
    grid-template-columns: max-content 1fr;
    grid-template-areas:
      "security security"
      "label widget";
    column-gap: 16px;
    row-gap: 8px;
    align-items: center;
  }

  .contact-page .acf-field-acfe-recaptcha::before {
    grid-area: security;
    margin-bottom: 0;
  }

  .contact-page .acf-field-acfe-recaptcha > .acf-label {
    grid-area: label;
    width: auto !important;
    max-width: none !important;
    margin: 0 !important;
    align-self: center;
  }

  .contact-page .acf-field-acfe-recaptcha > .acf-label label {
    display: inline-block !important;
    white-space: nowrap !important;
    margin: 0 !important;
    font-size: 0.95rem !important;
    font-weight: 600 !important;
    color: #2f5fa7 !important;
  }

  .contact-page .acf-field-acfe-recaptcha > .acf-input {
    grid-area: widget;
    width: auto !important;
    max-width: none !important;
    margin: 0 !important;
    display: flex !important;
    justify-content: flex-end !important;
    align-items: center !important;
  }

  .contact-page .acf-field-acfe-recaptcha > .acf-input .acf-input-wrap,
  .contact-page .acf-field-acfe-recaptcha > .acf-input > div,
  .contact-page .acf-field-acfe-recaptcha iframe,
  .contact-page .acf-field-acfe-recaptcha .g-recaptcha {
    width: auto !important;
    max-width: none !important;
  }
}

/* mobile: stacked */
@media (max-width: 991.98px) {
  .contact-page .acf-field-acfe-recaptcha {
    display: block !important;
  }

  .contact-page .acf-field-acfe-recaptcha > .acf-label {
    margin-bottom: 8px !important;
  }
}

/* ===== CAPTCHA CARD ===== */
.contact-page .acf-field-acfe-recaptcha {
  margin-top: 16px;
  margin-bottom: 16px !important;
  padding: 16px 18px;
  background: #f8fbff;
  border: 1px solid #dbe7f5;
  border-radius: 14px;
  box-shadow: inset 0 1px 0 rgba(255,255,255,0.7);
}

.contact-page .acf-field-acfe-recaptcha::before {
  display: block;
  font-size: 0.78rem;
  font-weight: 700;
  color: #64748b;
  letter-spacing: 0.08em;
  text-transform: uppercase;
  margin-bottom: 10px;
}

.contact-page .acf-field-acfe-recaptcha .acf-required {
  color: #ef4444;
  margin-left: 4px;
}

/* desktop layout */
@media (min-width: 992px) {
  .contact-page .acf-field-acfe-recaptcha {
    display: grid !important;
    grid-template-columns: max-content auto;
    grid-template-areas:
      "top top"
      "label widget";
    column-gap: 18px;
    row-gap: 8px;
    align-items: center;
  }

  .contact-page .acf-field-acfe-recaptcha::before {
    grid-area: top;
    margin-bottom: 0;
  }

  .contact-page .acf-field-acfe-recaptcha > .acf-label {
    grid-area: label;
    width: auto !important;
    max-width: none !important;
    margin: 0 !important;
  }

  .contact-page .acf-field-acfe-recaptcha > .acf-label label {
    margin: 0 !important;
    display: inline-block !important;
    white-space: nowrap !important;
    font-size: 1rem !important;
    font-weight: 600 !important;
    color: #2f5fa7 !important;
  }

  .contact-page .acf-field-acfe-recaptcha > .acf-input {
    grid-area: widget;
    width: auto !important;
    max-width: none !important;
    margin: 0 !important;
    display: flex !important;
    align-items: center !important;
    justify-content: flex-start !important;
  }

  .contact-page .acf-field-acfe-recaptcha > .acf-input .acf-input-wrap,
  .contact-page .acf-field-acfe-recaptcha > .acf-input > div,
  .contact-page .acf-field-acfe-recaptcha iframe,
  .contact-page .acf-field-acfe-recaptcha .g-recaptcha {
    width: auto !important;
    max-width: none !important;
  }
}

/* mobile layout */
@media (max-width: 991.98px) {
  .contact-page .acf-field-acfe-recaptcha {
    display: block !important;
  }

  .contact-page .acf-field-acfe-recaptcha > .acf-label {
    margin-bottom: 10px !important;
  }

  .contact-page .acf-field-acfe-recaptcha > .acf-label label {
    font-size: 0.95rem !important;
    font-weight: 600 !important;
    color: #2f5fa7 !important;
  }
}
.contact-page .acf-field-acfe-recaptcha > .acf-label label {
  margin-right: 6px;
}
@media (min-width: 992px) {
  .contact-page .acf-field-acfe-recaptcha {
    display: grid !important;
    grid-template-columns: auto auto;
    justify-content: center;   /* centers the whole row */
    align-items: center;
    gap: 12px;
  }

  .contact-page .acf-field-acfe-recaptcha::before {
    grid-column: 1 / -1;
    text-align: center;
  }

  .contact-page .acf-field-acfe-recaptcha > .acf-label {
    margin: 0 !important;
  }

  .contact-page .acf-field-acfe-recaptcha > .acf-input {
    display: flex !important;
    justify-content: center !important;
  }
}
.contact-page .acf-field-acfe-recaptcha iframe,
.contact-page .acf-field-acfe-recaptcha .g-recaptcha {
  max-width: 100%;
}
/* fix recaptcha clipping */
.contact-page .acf-field-acfe-recaptcha .acf-input-wrap {
  overflow: visible !important;
  width: auto !important;
  max-width: none !important;
}

/* keep the captcha itself from being cropped */
.contact-page .acf-field-acfe-recaptcha .acf-input,
.contact-page .acf-field-acfe-recaptcha .acf-input > div,
.contact-page .acf-field-acfe-recaptcha iframe,
.contact-page .acf-field-acfe-recaptcha .g-recaptcha {
  overflow: visible !important;
  width: auto !important;
  max-width: none !important;
}
/* ===== RECAPTCHA SAFE WRAPPER ===== */
.contact-page .acf-field-acfe-recaptcha {
  margin-top: 16px;
  margin-bottom: 16px !important;
  padding: 14px 16px;
  background: #f8fbff;
  border: 1px solid #dbe7f5;
  border-radius: 12px;
}

.contact-page .acf-field-acfe-recaptcha::before {
  display: block;
  font-size: 0.8rem;
  font-weight: 600;
  color: #64748b;
  margin-bottom: 8px;
  letter-spacing: 0.4px;
  text-transform: uppercase;
}

/* keep wrapper from clipping iframe */
.contact-page .acf-field-acfe-recaptcha .acf-input,
.contact-page .acf-field-acfe-recaptcha .acf-input-wrap,
.contact-page .acf-field-acfe-recaptcha .acf-input > div {
  overflow: visible !important;
}

/* desktop row */
@media (min-width: 992px) {
  .contact-page .acf-field-acfe-recaptcha {
    display: grid !important;
    grid-template-columns: auto auto;
    justify-content: center;
    align-items: center;
    column-gap: 14px;
    row-gap: 8px;
  }

  .contact-page .acf-field-acfe-recaptcha::before {
    grid-column: 1 / -1;
    text-align: center;
  }

  .contact-page .acf-field-acfe-recaptcha > .acf-label {
    width: auto !important;
    max-width: none !important;
    margin: 0 !important;
  }

  .contact-page .acf-field-acfe-recaptcha > .acf-label label {
    margin: 0 !important;
    white-space: nowrap !important;
    display: inline-block !important;
    font-size: 0.95rem !important;
    font-weight: 600 !important;
    color: #2f5fa7 !important;
  }

  .contact-page .acf-field-acfe-recaptcha > .acf-input {
    width: auto !important;
    max-width: none !important;
    margin: 0 !important;
    display: flex !important;
    justify-content: center !important;
    align-items: center !important;
  }

 .contact-page .acf-field-acfe-recaptcha .acf-input-wrap {
  overflow: visible !important;
  width: auto !important;
  max-width: none !important;
}

  .contact-page .acf-field-acfe-recaptcha iframe {
    width: 304px !important;
    height: 78px !important;
    max-width: none !important;
  }
}

/* tablet + mobile */
@media (max-width: 991.98px) {
  .contact-page .acf-field-acfe-recaptcha {
    display: block !important;
  }

  .contact-page .acf-field-acfe-recaptcha > .acf-label {
    margin-bottom: 10px !important;
    text-align: center;
  }

  .contact-page .acf-field-acfe-recaptcha > .acf-label label {
    font-size: 0.95rem !important;
    font-weight: 600 !important;
    color: #2f5fa7 !important;
  }

  .contact-page .acf-field-acfe-recaptcha > .acf-input {
    display: flex !important;
    justify-content: center !important;
    align-items: center !important;
    width: 100% !important;
    max-width: 100% !important;
  }

 .contact-page .acf-field-acfe-recaptcha .acf-input-wrap {
  overflow: visible !important;
  width: auto !important;
  max-width: none !important;
}
}

/* smaller phones: scale instead of crop */
@media (max-width: 390px) {
  .contact-page .acf-field-acfe-recaptcha .acf-input-wrap {
    transform: scale(0.88);
  }

  .contact-page .acf-field-acfe-recaptcha {
    padding-left: 8px;
    padding-right: 8px;
  }
}

/* allow captcha to exceed container safely */
.contact-page .acf-field-acfe-recaptcha {
  overflow: visible !important;
}

/* break it out of forced 100% width */
.contact-page .acf-field-acfe-recaptcha .acf-input-wrap,
.contact-page .acf-field-acfe-recaptcha .acf-input > div {
  width: auto !important;
  max-width: none !important;
  overflow: visible !important;
}

/* ensure iframe keeps full width */
.contact-page .acf-field-acfe-recaptcha iframe {
  width: 304px !important;
  max-width: none !important;
}
/* allow captcha to overflow outside the card safely */
.contact-page .acf-field-acfe-recaptcha {
  overflow: visible !important;
  display: flex;
  flex-direction: column;
  align-items: center;
}

/* center + preserve full width */
.contact-page .acf-field-acfe-recaptcha .acf-input {
  width: auto !important;
  max-width: none !important;
  display: flex;
  justify-content: center;
}

/* THIS is key */
.contact-page .acf-field-acfe-recaptcha .acf-input-wrap {
  width: 304px !important;
  max-width: 304px !important;
}

/* iframe exact size */
.contact-page .acf-field-acfe-recaptcha iframe {
  width: 304px !important;
  height: 78px !important;
}
@media (max-width: 360px) {
  .contact-page .acf-field-acfe-recaptcha .acf-input-wrap {
    transform: scale(0.85);
    transform-origin: center;
  }
}
/* ===== CONSENT FIELD FIX ===== */
.contact-page .contact-form .acf-field-true-false {
  margin-top: 0 !important;
  margin-bottom: 22px !important;
  padding: 18px 20px;
  background: #ffffff;
  border: 1px solid #e3e9f2;
  border-radius: 16px;
}

.contact-page .contact-form .acf-field-true-false .acf-label {
  display: none !important;
}

.contact-page .contact-form .acf-field-true-false a {
  color: #2f5fa7;
  font-weight: 500;
  text-decoration: none;
  word-break: break-word;
}

.contact-page .contact-form .acf-field-true-false a:hover {
  text-decoration: underline;
}

@media (min-width: 768px) {
  .contact-page .contact-form .acf-field-true-false .acf-input label {
    display: grid !important;
    grid-template-columns: 22px minmax(0, 1fr);
    column-gap: 12px !important;
    align-items: start !important;
    margin: 0 !important;
    font-size: 0.96rem !important;
    line-height: 1.65 !important;
    color: #2f3b4a !important;
    width: 100% !important;
  }

  .contact-page .contact-form .acf-field-true-false input[type="checkbox"] {
    width: 18px !important;
    min-width: 18px !important;
    max-width: 18px !important;
    height: 18px !important;
    margin: 4px 0 0 0 !important;
    accent-color: #2f5fa7;
    box-shadow: none !important;
    justify-self: start;
    align-self: start;
  }
}

@media (max-width: 767.98px) {
  .contact-page .contact-form .acf-field-true-false {
    padding: 0.9rem !important;
    border: 1px solid #e6edf5;
    border-radius: 14px;
    background: #fbfcfe;
  }

  .contact-page .contact-form .acf-field-true-false .acf-input label {
    display: grid !important;
    grid-template-columns: 20px minmax(0, 1fr);
    column-gap: 10px !important;
    align-items: start !important;
    margin: 0 !important;
    font-size: 0.95rem !important;
    line-height: 1.6 !important;
    color: #2f3b4a !important;
    width: 100% !important;
  }

  .contact-page .contact-form .acf-field-true-false input[type="checkbox"] {
    width: 20px !important;
    min-width: 20px !important;
    max-width: 20px !important;
    height: 20px !important;
    margin: 3px 0 0 0 !important;
    accent-color: #2f5fa7;
    justify-self: start;
    align-self: start;
  }
}
</style>

<div id="content" class="site-content contact-page">
  <div id="primary" class="content-area">

    <?php bs_after_primary(); ?>

    <main id="main" class="site-main">

<div class="contact-hero">
  <div class="contact-hero-inner">
    <h1 class="mb-0 fw-bold">Contact Us</h1>
  </div>
</div>

      <div class="container py-4">
        <div class="carddd py-md-5">

          <div class="contact-subheader pb-lg-4">
            <h3 class="fw-bold">Precision Redefined: Tailored Oligos For Success</h3>
            <p>
              Please provide detailed information about your project in the form below.
              We prioritize starting your project on time and are committed to your success.
              Expect a response from our scientists within 24 hours via email or phone.
            </p>
          </div>

          <div class="row g-4 align-items-start">
            <div class="col-lg-8">
              <div class="contact-form shadow p-3 p-lg-4">
                <?php acfe_form('contact-us'); ?>
              </div>
            </div>

            <div class="col-lg-4">
              <div class="h-100 py-3 px-lg-4 py-lg-0 contact-get-in-touch">
                <h3 class="mb-md-4 fw-bold">Connect with our team now!</h3>

                <div class="contact-other-detail pb-4 pt-4">
                  <h4 class="fw-bold mb-md-3">Office Location</h4>
                  <div class="d-flex">
                    <div class="contact-other-detail-icon flex-shrink-0">
                      <i class="bi bi-geo-alt"></i>
                    </div>
                    <div class="contact-other-detail-text flex-grow-1 ps-3">
                      101 Southcenter Court, Suite 800<br>
                      Morrisville, NC 27560<br>
                      USA
                    </div>
                  </div>
                </div>

                <div class="contact-other-detail pb-4 pt-4">
                  <h4 class="fw-bold mb-md-3">Call Us!</h4>
                  <div class="d-flex align-items-center">
                    <div class="contact-other-detail-icon flex-shrink-0">
                      <i class="bi bi-telephone"></i>
                    </div>
                    <div class="contact-other-detail-text flex-grow-1 ps-3">
                      <a href="tel:+19196501014">+1 (919) 650 1014</a>
                    </div>
                  </div>
                </div>

                <div class="contact-other-detail pb-4 pt-4 border-0">
                  <h4 class="fw-bold mb-md-3">Send us a Message!</h4>
                  <div class="d-flex align-items-center">
                    <div class="contact-other-detail-icon flex-shrink-0">
                      <i class="bi bi-envelope"></i>
                    </div>
                    <div class="contact-other-detail-text flex-grow-1 ps-3">
                      <a href="mailto:info@synoligo.com">info@synoligo.com</a><br>
                      <a href="mailto:oligosales@synoligo.com">oligosales@synoligo.com</a>
                    </div>
                  </div>
                </div>

              </div>
            </div>
          </div>

       

    </main>
  </div>
</div>

<script>
(function () {
  function updateContactHeroOffset() {
    const hero = document.querySelector('.contact-page .contact-hero');
    const header = document.querySelector('#synoligo-header');

    if (!hero || !header) return false;

    const headerBottom = header.getBoundingClientRect().bottom;
    const heroTop = hero.getBoundingClientRect().top;

    let overlap = Math.max(0, headerBottom - heroTop);

    if (document.body.classList.contains('admin-bar') && window.innerWidth >= 783) {
      overlap += 32;
    }

    if (document.body.classList.contains('admin-bar') && window.innerWidth < 783) {
      overlap += 46;
    }

    document.documentElement.style.setProperty('--contact-hero-offset', overlap + 'px');
    hero.classList.add('is-ready');
    return true;
  }

  function runWhenStable() {
    const hero = document.querySelector('.contact-page .contact-hero');
    if (!hero) return;

    hero.classList.remove('is-ready');

    setTimeout(() => {
      requestAnimationFrame(() => {
        updateContactHeroOffset();

        setTimeout(() => {
          requestAnimationFrame(() => {
            updateContactHeroOffset();

            setTimeout(() => {
              requestAnimationFrame(() => {
                updateContactHeroOffset();
              });
            }, 250);
          });
        }, 150);
      });
    }, 300);
  }

  window.addEventListener('load', runWhenStable);
  window.addEventListener('resize', runWhenStable);
  window.addEventListener('orientationchange', runWhenStable);

  if (document.fonts && document.fonts.ready) {
    document.fonts.ready.then(runWhenStable);
  }
})();
</script>
<?php

get_footer();
?>