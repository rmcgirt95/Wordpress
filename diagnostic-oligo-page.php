<?php

/**
 * Template Name: Diagnostic Oligos Page
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Bootscore
 */

get_header();
?>
<div id="content" class="site-content pt-md-150">
    <div id="primary" class="content-area">

      <!-- Hook to add something nice -->
      <?php bs_after_primary(); ?>

        <main id="main" class="site-main">
            <style>
            .offer-section {
              display: block !important;     
              padding-top: 1.5rem;
              padding: 2rem 2rem 0 2rem;
            }
             .offer-section:last-child {
              padding-bottom: 2rem;
            }
            .offer-category-title {
                display: block;         
                width: 100%;
                font-size: 26px;
                font-weight: 700;
                color: #0B347C;       
                margin: 0 0 1rem 0;    
            }

            .light-blue-bar{
              width: 49px;
              height: 11px;
              background-color: #4DA9E2;
            }

            .offer-card-body {
                height: 220px;
                justify-content: left;
                align-items: initial;
                padding-top: 2rem;
            }

            .offer-card-tall {
              height: 488px;
            }
            </style>
            <div class="entry-content">
              <!-- Hero section start here -->
              <div class="hero-section research_hero_section">
                  <div class="synoligo-img position-relative">
                  <?php 
                  $hero_banner_background_image = get_field('hero_banner_background_image');
                  if( !empty( $hero_banner_background_image ) ): ?>
                      <img src="<?php echo esc_url($hero_banner_background_image['url']); ?>" class="img-fluid" alt="<?php echo esc_attr($hero_banner_background_image['alt']); ?>" />
                  <?php endif; ?>
                      <div class="synoligo-main-text position-absolute">
                          <div class="container d-lg-flex justify-content-end">
                              <div class="synoligo-main-text-inner">
                                  <h1 class="research-healthcare-h1-text"><?php echo wp_kses_post( get_field('hero_banner_title') );  ?></h1>
                                  <p class="py-2 research-healthcare-p-text"><?php echo wp_kses_post ( get_field('hero_banner_description') ); ?> </p>
                                  <div class="h">
                                    <a href="#wwo" class="btn btn-success py-md-3 research-btn rounded-pill">What We Offer</a>
                                  </div>
                              </div>
                          </div>
                      </div>
                  </div>
              </div>
              <!-- Hero section End here -->

              <div id="content-wrapper">
                <!-- ====== OVERVIEW ====== -->
                <section id="oligo-overview" class="py-5 py-lg-6 bg-primary text-white text-center">
                    <div class="container">
                        <div class="mb-4">
                            <img src="https://synoligo.com/wp-content/uploads/2025/11/icon-dx-oligos-overview.png" alt="Overview" class="icon-img overview-icon">
                        </div>

                        <h2 class="display-6 fw-bold mb-4">Overview</h2>
                        <p class="lead mx-auto" style="max-width: 1080px;">
                        Oligonucleotides have emerged as the dominant player in the molecular diagnostics field. At Synoligo, we understand the critical need for high-quality 
                        products that yield reliable and reproducible results when testing valuable samples. That's why leading diagnostic companies partner with us in their 
                        early design stages, relying on Synoligo's consistency in producing their custom oligonucleotides, probes, and primers.
                        </p>
                    </div>
                </section>

                <!-- ====== AREAS WE COVER ====== -->
                <section id="areas-we-serve" class="py-5 bg-white">
                <div class="container">
                    <div class="row align-items-start g-5">
                    <div class="col-lg-5">
                        <h3 class="display-6 fw-bold mb-4">Areas We Cover</h3>
                        <p class="text-muted mb-4">
                        Our team ensures every custom oligo, primer, and probe meets therapeutic-quality standards, 
                        giving you the confidence you need for critical testing.
                        </p>
                        <div class="blue-bar mt-4"></div>
                        <div class="border-4 border-primary border-start ps-3"></div>
                    </div>

                    <div class="col-lg-7">
                        <img class="img-fluid rounded shadow-sm" src="https://synoligo.com/wp-content/uploads/2025/11/dx-areas-we-cover.png" alt="Confidence you need for critical testing.">
                    </div>
                    </div>
                </div>
                </section>


                <!-- ====== FEATURES & BENEFITS ====== -->
                <section id="features-benefits" class="features-benefits-section text-center">
                  <div class="container">

                    <!-- Heading -->
                    <h3 class="display-6 fw-bold mb-3" style="color:#0B347C;">Features &amp; Benefits</h3>
                    <div class="blue-bar mx-auto mb-5 mt-4"></div>

                    <!-- Icons + Text -->
                    <div class="row justify-content-center g-4 features-benefits-row">

                      <div class="col-6 col-md-3">
                        <div class="feature-benefit-item">
                          <div class="feature-benefit-icon">
                            <img
                              src="https://synoligo.com/wp-content/uploads/2025/11/icon-diverse.png"
                              alt="Diverse Probes &amp; Primers"
                              class="img-fluid"
                            >
                          </div>
                          <p class="feature-benefit-title">
                            Diverse Probes<br>&amp; Primers
                          </p>
                        </div>
                      </div>

                      <div class="col-6 col-md-3">
                        <div class="feature-benefit-item">
                          <div class="feature-benefit-icon">
                            <img
                              src="https://synoligo.com/wp-content/uploads/2025/11/icon-quality.png"
                              alt="Guaranteed Product Quality"
                              class="img-fluid"
                            >
                          </div>
                          <p class="feature-benefit-title">
                            Guaranteed<br>Product Quality
                          </p>
                        </div>
                      </div>

                      <div class="col-6 col-md-3">
                        <div class="feature-benefit-item">
                          <div class="feature-benefit-icon">
                            <img
                              src="https://synoligo.com/wp-content/uploads/2025/11/icon-reliable.png"
                              alt="Reliability &amp; Scalability"
                              class="img-fluid"
                            >
                          </div>
                          <p class="feature-benefit-title">
                            Reliability &amp;<br>Scalability
                          </p>
                        </div>
                      </div>

                      <div class="col-6 col-md-3">
                        <div class="feature-benefit-item">
                          <div class="feature-benefit-icon">
                            <img
                              src="https://synoligo.com/wp-content/uploads/2025/11/icon-customize.png"
                              alt="Customized Processes"
                              class="img-fluid"
                            >
                          </div>
                          <p class="feature-benefit-title">
                            Customized<br>Processes
                          </p>
                        </div>
                      </div>

                    </div>
                  </div>

                  <a name="wwo"></a>
                </section>



                <!-- ====== WHAT WE OFFER ====== -->
                <section id="what-we-offer" class="py-5 bg-white">
                <div class="container">
                    <div class="row g-5 align-items-start">
                        <div class="col-lg-9">
                            <!-- PROBES -->
                            <section class="offer-section">
                              <h4 class="offer-category-title">Probes</h4>
                              <div class="offer-grid">
                                <div class="offer-card">
                                  <div class="offer-card-head">
                                    <h2>Labeled and Modified Probes</h2>
                                    <img
                                      src="/wp-content/uploads/2025/09/down-arrow.svg"
                                      alt=""
                                      class="offer-arrow"
                                    />
                                  </div>
                                  <div class="offer-card-body offer-card-tall">
                                    <ul>
                                      <li>Biotin</li>
                                      <li>Digoxigenin</li>
                                      <li>Constrained alkynes (e.g. DBCO, BCN, TCO)</li>
                                      <li>Azide</li>
                                      <li>Amine</li>
                                      <li>Thiol</li>
                                      <li>Redox (e.g.ferrocene)</li>
                                      <li>Fluorophores (e.g. FAM™, HEX™, ROX™ etc.)</li>
                                      <li>Quenchers (e.g Black Dark Quencher (BDQ) etc.)
                                      <li>Quantum dots</li>
                                      <li>Lanthanide luminescent labels</li>
                                      <li>PNA probes</li>
                                      <li>Custom probes</li>
                                    </ul>
                                  </div>
                                </div>

                                <div class="offer-card">
                                  <div class="offer-card-head">
                                    <h2>Dual-Labeled Probes</h2>
                                    <img
                                      src="/wp-content/uploads/2025/09/down-arrow.svg"
                                      alt=""
                                      class="offer-arrow"
                                    />
                                  </div>
                                  <div class="offer-card-body offer-card-tall">
                                      <ul>
                                        <li>Standard qPCR/SNP genotyping probes</li>
                                        <li>Double-quenched probes</li>
                                        <li>Probe with hairpin structure (Molecular Beacon, Scorpion™)</li>
                                        <li>Time-gated detection probes</li>
                                        <li>Probes with custom labels and dyes</li>
                                      </ul>
                                  </div>
                                </div>

                                <div class="offer-card">
                                  <div class="offer-card-head">
                                    <h2>High Affinity qPCR Probes</h2>
                                    <img
                                      src="/wp-content/uploads/2025/09/down-arrow.svg"
                                      alt=""
                                      class="offer-arrow"
                                    />
                                  </div>
                                  <div class="offer-card-body offer-card-tall">
                                    <ul>
                                      <li>Propyne modified</li>
                                      <li>LNA modified</li>
                                      <li>BNA modified</li>
                                    </ul>
                                  </div>
                                </div>
                              </div>
                            </section>


                            <!-- PRIMERS -->
                            <section class="offer-section">
                              <h4 class="offer-category-title">Primers</h4>
                              <div class="offer-grid">
                                <div class="offer-card">
                                  <div class="offer-card-head">
                                    <h2>Standard DNA Primers</h2>
                                    <img
                                      src="/wp-content/uploads/2025/09/down-arrow.svg"
                                      alt=""
                                      class="offer-arrow"
                                    />
                                  </div>
                                  <div class="offer-card-body">
                                    <ul>
                                      <li>Adapter Primers</li>
                                    </ul>
                                  </div>
                                </div>

                                <div class="offer-card">
                                  <div class="offer-card-head">
                                    <h2>Blocking Primers</h2>
                                    <img
                                      src="/wp-content/uploads/2025/09/down-arrow.svg"
                                      alt=""
                                      class="offer-arrow"
                                    />
                                  </div>
                                  <div class="offer-card-body">
                                      <ul>
                                        <li>3'-Spacer</li>
                                        <li>3'-Inverted</li>
                                        <li>3'-Dideoxy</li>
                                        <li>3'-Amino</li>
                                        <li>3'-Phosphorylation</li>
                                      </ul>
                                  </div>
                                </div>

                                <div class="offer-card">
                                  <div class="offer-card-head">
                                    <h2>Modified Primers</h2>
                                    <img
                                      src="/wp-content/uploads/2025/09/down-arrow.svg"
                                      alt=""
                                      class="offer-arrow"
                                    />
                                  </div>
                                  <div class="offer-card-body">
                                    <ul>
                                      <li>PTO (phosphorothioate)</li>
                                      <li>3'-Exo blocking primers</li>
                                    </ul>
                                  </div>
                                </div>
                              </div>
                            </section>

                            <!-- Spatial Transcriptomics -->
                            <section class="offer-section">
                              <h4 class="offer-category-title">Spatial Transcriptomics</h4>
                              <div class="offer-grid">
                                <div class="offer-card">
                                  <div class="offer-card-head">
                                    <h2>FISH</h2>
                                    <img
                                      src="/wp-content/uploads/2025/09/down-arrow.svg"
                                      alt=""
                                      class="offer-arrow"
                                    />
                                  </div>
                                  <div class="offer-card-body">
                                    <ul>
                                      <li>smFISH</li>
                                      <li>MERFISH</li>
                                    </ul>
                                  </div>
                                </div>

                                <div class="offer-card">
                                  <div class="offer-card-head">
                                    <h2>RNAScope™</h2>
                                    <img
                                      src="/wp-content/uploads/2025/09/down-arrow.svg"
                                      alt=""
                                      class="offer-arrow"
                                    />
                                  </div>
                                  <div class="offer-card-body">
                                    <div>
                                      <p>
                                        High-quality probes designed for exceptional sensitivity and 
                                        single-cell resolution in spatial gene expression studies.
                                      </p>
                                    </div>
                                  </div>
                                </div>

                                <div class="offer-card">
                                  <div class="offer-card-head">
                                    <h2>Nanostring GeoMX®</h2>
                                    <img
                                      src="/wp-content/uploads/2025/09/down-arrow.svg"
                                      alt=""
                                      class="offer-arrow"
                                    />
                                  </div>
                                  <div class="offer-card-body">
                                    <div>
                                      <p>
                                        Custom probes optimized for high-plex spatial profiling, enabling precise 
                                        gene and protein expression analysis across complex tissue samples.
                                      </p>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </section>


                            <!-- Other -->
                            <section class="offer-section">
                              <h4 class="offer-category-title">Other</h4>
                              <div class="offer-grid">
                                <div class="offer-card">
                                  <div class="offer-card-head">
                                    <h2>Modified Oligos</h2>
                                    <img
                                      src="/wp-content/uploads/2025/09/down-arrow.svg"
                                      alt=""
                                      class="offer-arrow"
                                    />
                                  </div>
                                  <div class="offer-card-body">
                                    <ul>
                                      <li>Modification on the 5', 3' or internal location</li>
                                      <li>Modifications on the base, sugar ring, or backbone</li>
                                    </ul>
                                  </div>
                                </div>

                                <div class="offer-card">
                                  <div class="offer-card-head">
                                    <h2>Custom Formulation</h2>
                                    <img
                                      src="/wp-content/uploads/2025/09/down-arrow.svg"
                                      alt=""
                                      class="offer-arrow"
                                    />
                                  </div>
                                  <div class="offer-card-body">
                                    <ul>
                                      <li>NGS grade</li>
                                      <li>Oligo pools</li>
                                      <li>Wobble/Degenerate</li>
                                      <li>Formulation buffer</li>
                                      <li>OEM</li>
                                      <li>Stamping</li>
                                    <ul>
                                  </div>
                                </div>

                                <div class="offer-card">
                                  <div class="offer-card-head">
                                    <h2>Analytical Testing/Validation</h2>
                                    <img
                                      src="/wp-content/uploads/2025/09/down-arrow.svg"
                                      alt=""
                                      class="offer-arrow"
                                    />
                                  </div>
                                  <div class="offer-card-body">
                                    <div>
                                      <p>
                                        Comprehensive services designed to meet rigorous quality and regulatory standards.
                                      </p>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </section>
                        </div>
                        <!-- Right text column -->
                        <div class="col-lg-3">
                            <h3 class="display-6 fw-bold mb-4">What We Offer</h3>
                            <h4 class="dx-sub">Bringing Therapeutic Quality to Diagnostic Oligos.</h4>
                            <p class="text-muted mb-4">
                            Our oligos are versatile and suitable for various applications including PCR, sequencing, cloning, gene detection, and assays. 
                            In addition, we offer a diverse range of probes and primers for you to choose from.
                            </p>

                            <div class="blue-bar mx-auto mt-5 mb-5"></div>
                      
                            <div>
                              <img src="https://synoligo.com/wp-content/uploads/2025/11/dx-modifications.png" alt="Take advantage of our 650+ modification modifiers  to tailor the properties of your oligo.">
                            </div>
                        </div>

                      
                    </div>
                </div>
                </section>


                


                <!-- ===== APPLICATIONS OF OLIGOS ===== -->
                <section id="applications-oligos" class="applications-oligos-section">
                  <div class="container">

                    <!-- Heading + intro -->
                    <div class="text-center">
                      <h2 class="apps-heading">Applications of Oligos</h2>
                      <p class="apps-intro">
                        With decades of experience, our expert team specializes in
                        manufacturing oligos tailored to diverse scientific applications,
                        ensuring your specific needs are met.
                      </p>
                      <div class="light-blue-bar mx-auto mb-5 mt-5"></div>
                    </div>

                    <div class="row apps-columns">

                      <!-- Column 1: Research Oligos -->
                      <div class="col-12 col-md-4 mb-5 mb-md-0">
                        <div class="app-oligo-card">
                          <div class="app-oligo-icon">
                            <a href="/research-oligos/"><img src="https://synoligo.com/wp-content/uploads/2025/11/oligos-research.png"
                                alt="Research Oligos" class="img-fluid"></a>
                          </div>

                          <h3 class="app-oligo-title"><a href="/research-oligos/" class="app-oligo-title-link">Research Oligos</a></h3>
                          <p class="app-oligo-desc">
                            Extensive list of customization allows researchers to achieve
                            their research goals.
                          </p>

                          <ul class="app-oligo-list">
                            <li>Branched/dendrimer</li>
                            <li>Circular DNA/RNA</li>
                            <li>Ultra-long oligos (150–200nt)</li>
                            <li>DNA-encoded library (DEL)</li>
                          </ul>
                        </div>
                      </div>

                      <!-- Column 2: Diagnostic Oligos (greyed in your screenshot) -->
                      <div class="col-12 col-md-4 mb-5 mb-md-0">
                        <div class="app-oligo-card app-oligo-card--muted"><!-- remove this class when active -->
                          <div class="app-oligo-icon">
                            <img src="https://synoligo.com/wp-content/uploads/2025/11/oligos-dx.png"
                                alt="Diagnostic Oligos" class="img-fluid">
                          </div>

                          <h3 class="app-oligo-title">Diagnostic Oligos</h3>
                          <p class="app-oligo-desc">
                            Broad selection of various dyes and probes.
                          </p>

                          <ul class="app-oligo-list">
                            <li>Primers PCR/qPCR</li>
                            <li>FISH/MERFISH Probes</li>
                            <li>FRET Probes</li>
                            <li>NGS Adapters</li>
                            <li>Molecular Beacons</li>
                          </ul>
                        </div>
                      </div>

                      <!-- Column 3: Therapeutic Oligos -->
                      <div class="col-12 col-md-4 mb-5 mb-md-0">
                        <div class="app-oligo-card">
                          <div class="app-oligo-icon">
                            <a href="/therapeutic-oligos/"><img src="https://synoligo.com/wp-content/uploads/2025/11/oligos-therapeutic.png"
                                alt="Therapeutic Oligos" class="img-fluid"></a>
                          </div>

                          <h3 class="app-oligo-title"><a href="/therapeutic-oligos/" class="app-oligo-title-link">Therapeutic Oligos</a></h3>
                          <p class="app-oligo-desc">
                            Guarantee ultra low endotoxin even for lipid modified oligo.
                          </p>

                          <ul class="app-oligo-list">
                            <li>Antisense</li>
                            <li>Immunostimulatory</li>
                            <li>mi-/sa-/siRNA</li>
                            <li>Aptamer</li>
                            <li>CRISPR gRNA</li>
                          </ul>
                        </div>
                      </div>

                    </div>
                  </div>
                </section>





              <!-- ===== ORDER NOW SECTION ===== -->
            <section id="order-now" class="order-now-section">
              <div class="container">
                
                <!-- Heading -->
                <h2 class="order-heading text-center">Order Now!</h2>
                <div class="blue-bar mx-auto mb-5"></div>

                <div class="row align-items-center order-content">

                  <!-- Left: Laptop Image -->
                  <div class="col-12 col-md-6 text-center mb-4 mb-md-0">
                    <img src="https://synoligo.com/wp-content/uploads/2025/11/dx-desktop-shop-now.png" alt="Order Probes Online" class="order-laptop-img img-fluid">
                  </div>

                  <!-- Right: Text Block -->
                  <div class="col-12 col-md-6">

                    <h3 class="order-subtitle">Order Probes Instantly Online!</h3>

                    <p class="order-description">
                      Skip the back-and-forth emailing. Get your order processed immediately 
                      using a credit card or your standard Purchase Order (PO).
                    </p>

                    <!-- 50% Off Box -->
                    <div class="order-discount-image-wrapper">
                    <img 
                      src="https://synoligo.com/wp-content/uploads/2025/11/dx-discount-order-now.png" 
                      alt="Get 50% off your first probe order" 
                      class="order-discount-image img-fluid"
                    >
                  </div>

                    <!-- CTA Button -->
                    <div class="text-start mt-4">
                      <a href="https://shop.synoligo.com/" target="_blank" class="order-btn">Visit Our Oligo Shop</a>
                    </div>

                  </div>

                </div>
              </div>
            </section>



        </div>
      </div>
    </main>
  </div>
</div>

<?php
get_footer();
?>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const pills   = document.querySelectorAll('#lead-pills .lead-pill');
  const panels  = document.querySelectorAll('#oligos-detailed-list .dl-panel');
  const targetSection = document.getElementById('oligos-detailed-list');

  function activate(panelKey, scroll = false) {
    // Pills: set active/aria
    pills.forEach(p => {
      const isActive = p.getAttribute('data-panel') === panelKey;
      p.classList.toggle('active', isActive);
      p.setAttribute('aria-selected', isActive ? 'true' : 'false');
    });

    // Panels: show matching, hide others
    panels.forEach(panel => {
      const match = panel.getAttribute('data-panel') === panelKey;
      panel.classList.toggle('d-none', !match);
    });

    // Optional: smooth scroll to the details after selecting
    // if (scroll && targetSection) {
    //   targetSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
    // }
  }

  // Click selects (locks) and scrolls to details
  pills.forEach(pill => {
    pill.addEventListener('click', () => activate(pill.getAttribute('data-panel'), true));
    // Keyboard support (Enter/Space)
    pill.addEventListener('keydown', (e) => {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        activate(pill.getAttribute('data-panel'), true);
      }
    });
    // OPTIONAL: hover previews without scrolling (comment out if not desired)
    pill.addEventListener('mouseenter', () => activate(pill.getAttribute('data-panel'), false));
  });

  // Ensure the first pill/panel is active on load
  const initial = document.querySelector('#lead-pills .lead-pill.active');
  activate(initial ? initial.getAttribute('data-panel') : 'oligos', false);
});
</script>


<script>
        jQuery(document).ready(function ($) {

            $(".rna-tab-btn").click(function () {
                $("#dna-list").hide();
                $("#mods-list").hide();
                $("#rna-list").show();
               
                $('.dna-tab-btn').removeClass('active-tab');
                $('.mods-tab-btn').removeClass('active-tab');
                $(this).addClass('active-tab');
            });

            $(".mods-tab-btn").click(function () {
                $("#rna-list").hide();
                $("#dna-list").hide()
                $("#mods-list").show();
               
                $('.rna-tab-btn').removeClass('active-tab');
                $('.dna-tab-btn').removeClass('active-tab');
                $(this).addClass('active-tab');
            });
            $(".dna-tab-btn").click(function () {
                $("#rna-list").hide();
                $("#mods-list").hide();
                $("#dna-list").show();
                
                $('.rna-tab-btn').removeClass('active-tab');
                $('.mods-tab-btn').removeClass('active-tab');
                $(this).addClass('active-tab');
            });

           
        });
    </script>