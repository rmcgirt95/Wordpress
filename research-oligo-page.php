<?php

/**
 * Template Name: Research Oligos Page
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

            .features-benefits{
              padding: 70px 0 60px;
            }


            .features-benefits .fb-row{
              margin-top: 44px;
            }


            .features-benefits .fb-item{
              text-align: center;
              display: flex;
              flex-direction: column;
              align-items: center;
            }


            .features-benefits .fb-icon{
              width: 110px;    
              height: auto;
              margin-bottom: 18px;
            }


            .features-benefits .fb-title{
              color: #0B347C;
              font-weight: 800;
              font-size: 28px;
              line-height: 1.05;
              letter-spacing: -0.04em;
              margin: 0 0 10px;
            }

            .features-benefits .fb-desc{
              margin: 0;
              max-width: 220px;  
              color: #6A6A6A;
              font-size: 16px;
              line-height: 1.25;
              font-weight: 500;
            }

            .features-benefits .fb-item{
              min-height: 220px; 
            }


            @media (max-width: 767.98px){
              .features-benefits{
                padding: 55px 0 45px;
              }

              .features-benefits .fb-row{
                margin-top: 30px;
                row-gap: 34px;
              }

              .features-benefits .fb-title{
                font-size: 24px;
              }

              .features-benefits .fb-desc{
                font-size: 15px;
              }
            }


            .offer-section {
              display: block !important;     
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

            .offer-help{
              position: relative;
              display: flex;
              align-items: center;
              gap: 18px;

              /* blue shape as background image */
              background-image: url("https://synoligo.com/wp-content/uploads/2026/01/offer-circle-bg.png");
              background-repeat: no-repeat;
              background-size: cover;        /* or "contain" depending on the art */
              background-position: center;
              padding: 22px 24px;
            }

            .offer-help__icon{
              width: 87px;                 
              height: auto;
              flex: 0 0 auto;
            }

            .offer-help__text{
              margin: 0;
              color: #fff;                 
              font-size: 18px;
              line-height: 1.35;
              font-weight: 600;
            }

            .offer-help__text a{
              color: #4DAF3D;                
              text-decoration: underline;
              
            }

            .offer-help__text a:hover{
              text-decoration-thickness: 2px;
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
                                    <a href="https://calendly.com/xibo-li" target="_blank" class="btn btn-success py-md-3 research-btn rounded-pill">Consult a Scientist</a>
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
                        Oligonucleotides play an essential and versatile role in various research areas. Their unique
                        properties allow for customization of length and sequence, catering to specific research needs.
                        Synoligo specializes in providing a comprehensive suite of oligo synthesis options for both DNA and RNA. 
                        Our scalable solutions empower customers to delve into fundamental research acrossdiverse applications 
                        such as immunoassays, cloning/PCR, antisense experiments, gene editing, and more.
                        </p>
                    </div>
                </section>

                <!-- ====== STAGES WE COVER ====== -->
                <section id="areas-we-serve" class="py-5 bg-white">
                <div class="container">
                    <div class="row align-items-start g-5">
                    <div class="col-lg-5">
                        <h3 class="display-6 fw-bold mb-4">Stages We Cover</h3>
                        <p class="text-muted mb-4">
                        Explore our comprehensive solutions tailored for the development, manufacturing 
                        and testing of oligonucleotides from research to preclinical stage.
                        </p>
                        <div class="blue-bar mt-4"></div>
                        <div class="border-4 border-primary border-start ps-3"></div>
                    </div>

                    <div class="col-lg-7">
                        <img class="img-fluid rounded shadow-sm" src="/wp-content/uploads/2025/09/stages-we-cover-fin.png" alt="High-throughput oligo synthesis and in vitro cell based screening.">
                      </div>
                    </div>
                </div>
                </section>


                <!-- ====== FEATURES & BENEFITS ====== -->
                 <section class="features-benefits">
                <div class="container text-center">
                  <h3 class="display-6 fw-bold mb-3" style="color:#0B347C;">Features &amp; Benefits</h3>
                  <div class="blue-bar mx-auto mb-5 mt-4"></div>

                  <div class="row fb-row">
                    <div class="col-6 col-md-3 fb-item">
                      <img class="fb-icon" src="https://synoligo.com/wp-content/uploads/2026/01/icon-synthesis.png" alt="" />
                      <h3 class="fb-title">Adaptable<br>Synthesis</h3>
                      <p class="fb-desc">Expertise in common and novel modifications</p>
                    </div>

                    <div class="col-6 col-md-3 fb-item">
                      <img class="fb-icon" src="https://synoligo.com/wp-content/uploads/2026/01/icon-support.png" alt="" />
                      <h3 class="fb-title">Unmatched<br>Support</h3>
                      <p class="fb-desc">Ensure a personalized experience</p>
                    </div>

                    <div class="col-6 col-md-3 fb-item">
                      <img class="fb-icon" src="https://synoligo.com/wp-content/uploads/2026/01/icon-ordering.png" alt="" />
                      <h3 class="fb-title">Convenient<br>Ordering</h3>
                      <p class="fb-desc">Online form, scheduled meeting, email or phone</p>
                    </div>

                    <div class="col-6 col-md-3 fb-item">
                      <img class="fb-icon" src="https://synoligo.com/wp-content/uploads/2026/01/icon-delivery.png" alt="" />
                      <h3 class="fb-title">Fast<br>Delivery</h3>
                      <p class="fb-desc">Reliable turnaround time</p>
                    </div>
                  </div>
                </div>
              </section>


                <!-- ====== WHAT WE OFFER ====== -->
                <section id="what-we-offer" class="py-5 bg-white">
                <div class="container">
                    <div class="row g-5 align-items-start">
                        <div class="col-lg-9">
                            <!-- PROBES -->
                            <section class="offer-section">
                              <!-- <h4 class="offer-category-title">Probes</h4> -->
                              <div class="offer-grid">
                                <div class="offer-card">
                                  <div class="offer-card-head">
                                    <h2>Oligo Architecture</h2>
                                    <img
                                      src="/wp-content/uploads/2025/09/down-arrow.svg"
                                      alt=""
                                      class="offer-arrow"
                                    />
                                  </div>
                                  <div class="offer-card-body offer-card-medium">
                                    <ul>
                                      <li>Ultralong single-stranded</li>
                                      <li>Duplex</li>
                                      <li>Triplex</li>
                                      <li>G-quadruplex</li>
                                      <li>Branched</li>
                                      <li>Dendrimeric</li>
                                      <li>Circular</li>
                                      <li>Aptamer</li>
                                    </ul>
                                  </div>
                                </div>

                                <div class="offer-card">
                                  <div class="offer-card-head">
                                    <h2>Inducible Strand Cleavage</h2>
                                    <img
                                      src="/wp-content/uploads/2025/09/down-arrow.svg"
                                      alt=""
                                      class="offer-arrow"
                                    />
                                  </div>
                                  <div class="offer-card-body offer-card-medium">
                                      <ul>
                                        <li>Photo-induced</li>
                                        <li>Enzymatic</li>
                                        <li>Redox</li>
                                      </ul>
                                  </div>
                                </div>

                                <div class="offer-card">
                                  <div class="offer-card-head">
                                    <h2>Inducible Strand Ligation</h2>
                                    <img
                                      src="/wp-content/uploads/2025/09/down-arrow.svg"
                                      alt=""
                                      class="offer-arrow"
                                    />
                                  </div>
                                  <div class="offer-card-body offer-card-medium">
                                    <ul>
                                      <li>Trans-cyclooctene/Tetrazine</li>
                                      <li>Thiophosphate/Dabsyl</li>
                                      <li>Thiophosphate/Iodo</li>
                                      <li>Thiol/Maleimide</li>
                                      <li>DBCO/Azide</li>
                                      <li>Alkyne/Azide</li>
                                    </ul>
                                  </div>
                                </div>
                              </div>
                            </section>


                         
                            <section class="offer-section">
                              <!-- <h4 class="offer-category-title">Primers</h4> -->
                              <div class="offer-grid">
                                <div class="offer-card">
                                  <div class="offer-card-head">
                                    <h2>Conjugation & Labeling</h2>
                                    <img
                                      src="/wp-content/uploads/2025/09/down-arrow.svg"
                                      alt=""
                                      class="offer-arrow"
                                    />
                                  </div>
                                  <div class="offer-card-body offer-card-medium">
                                    <ul>
                                      <li>CCPs (Cell-penetrating Peptides)</li>
                                      <li>NLSs (Nuclear Localization Signals)</li>
                                      <li>TAT Peptide</li>
                                      <li>Antibodies</li>
                                      <li>Peptides</li>
                                      <li>Fluorescent dyes</li>
                                      <li>Time-gated Lanthanides</li>
                                      <li>Redox labels</li>
                                    </ul>
                                  </div>
                                </div>

                                <div class="offer-card">
                                  <div class="offer-card-head">
                                    <h2>Epigenetic Markers</h2>
                                    <img
                                      src="/wp-content/uploads/2025/09/down-arrow.svg"
                                      alt=""
                                      class="offer-arrow"
                                    />
                                  </div>
                                  <div class="offer-card-body offer-card-medium">
                                      <ul>
                                        <li>N6-Methyladenosine</li>
                                        <li>5-Hydroxymethylcytosine</li>
                                        <li>N4-acetylcytosine</li>
                                        <li>5-formylcytosine</li>
                                        <li>N1-methyladenosine</li>
                                        <li>Pseudouridine</li>
                                      </ul>
                                  </div>
                                </div>

                                <div class="offer-card">
                                  <div class="offer-card-head">
                                    <h2>Gene Expression Modulation</h2>
                                    <img
                                      src="/wp-content/uploads/2025/09/down-arrow.svg"
                                      alt=""
                                      class="offer-arrow"
                                    />
                                  </div>
                                  <div class="offer-card-body offer-card-medium">
                                    <ul>
                                        <li>siRNA (RNAi for knockdown)</li>
                                        <li>saRNA (RNAa for activation)</li>
                                        <li>sgRNA (CRISPR - Cas system)</li>
                                        <li>ASO (Antisense Oligonucleotides)</li>
                                        <li>SSO (Splice-switching Oligomers)</li>
                                    </ul>
                                  </div>
                                </div>
                              </div>
                            </section>

                           
                            <section class="offer-section">
                              <!-- <h4 class="offer-category-title">Spatial Transcriptomics</h4> -->
                              <div class="offer-grid">
                                <div class="offer-card">
                                  <div class="offer-card-head">
                                    <h2>Sugar Modifications</h2>
                                    <img
                                      src="/wp-content/uploads/2025/09/down-arrow.svg"
                                      alt=""
                                      class="offer-arrow"
                                    />
                                  </div>
                                  <div class="offer-card-body offer-card-medium">
                                    <ul>
                                      <li>LNAs (Locked Nucleic Acids)</li>
                                      <li>cET (Constrained Ethyl Nucleosides)</li>
                                      <li>2'-O-Methyl</li>
                                      <li>2'-MOE (2'-Methoxyethyl)</li>
                                    </ul>
                                  </div>
                                </div>

                                <div class="offer-card">
                                  <div class="offer-card-head">
                                    <h2>Backbone Modifications</h2>
                                    <img
                                      src="/wp-content/uploads/2025/09/down-arrow.svg"
                                      alt=""
                                      class="offer-arrow"
                                    />
                                  </div>
                                  <div class="offer-card-body offer-card-medium">
                                    <div>
                                      <ul>
                                        <li>PMOs 
                                          <li>PNAs</li>
                                          <li>PN1 (Phosphoryl guanidine)</li>
                                          <li>MsPA (Mesyl phosphoramidate)</li> 
                                          <li>PS (Phosphorothioate)</li>
                                          <li>Stereopure backbone modifications</li>
                                      </ul>
                                    </div>
                                  </div>
                                </div>

                                <div class="offer-card">
                                  <div class="offer-card-head">
                                    <h2>Other Modifications</h2>
                                    <img
                                      src="/wp-content/uploads/2025/09/down-arrow.svg"
                                      alt=""
                                      class="offer-arrow"
                                    />
                                  </div>
                                  <div class="offer-card-body offer-card-medium">
                                    <div>
                                      <p>Leverage over <strong><a href="/mod-list/">700 available modifications</a></strong> to customize your oligo for optimal performance.</p>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </section>
                        </div>
                        <!-- Right text column -->
                        <div class="col-lg-3">
                            <h3 class="display-6 fw-bold mb-4">What We Offer</h3>
                            <h4 class="dx-sub">We combine technical excellence with reliability to help you achieve research success.</h4>
       
                            <div class="blue-bar mx-auto mt-5 mb-5"></div>
                      
                            <!-- <div class="offer-help">
                              <img
                                class="offer-help__icon"
                                src="https://synoligo.com/wp-content/uploads/2026/01/offer-icon.png"
                                alt=""
                                loading="lazy"
                              />

                              <p class="offer-help__text">
                                Got technical or order questions?
                                <a href="/faq/">Visit our FAQ page</a>
                                or
                                <a href="/contact/">contact us today!</a>
                              </p>
                            </div> -->

                            <div>
                              <a href="/contact-us/"><img src="https://synoligo.com/wp-content/uploads/2026/01/research-badge.png" alt="Support"></a>
                            </div>
                        </div>
                    </div>
                </div>
                </section>




                <!-- ====== DEEPER KNOWLEDGE ====== -->
                <section id="deeper-knowledge" class="deeper-knowledge-section">
                  <div class="container">

                    <!-- Top icon + title -->
                    <div class="dk-header text-center">
                      <img
                        class="dk-icon"
                        src="https://synoligo.com/wp-content/uploads/2026/01/icon-knowledge.png"
                        alt="Knowledge icon"
                        loading="lazy"
                      />

                      <h2 class="dk-title">Deeper Knowledge</h2>
                      <p class="dk-subtitle">Explore Our Blog for Advanced Oligo Topics</p>

                      <div class="blue-bar dk-bar mx-auto"></div>
                    </div>

                    <!-- Cards grid -->
                    <div class="dk-grid">
                      <!-- Card 1 -->
                      <article class="dk-card">
                        <h3 class="dk-card-title">
                          <a href="https://synoligo.com/choosing-linkers-for-antibody-oligonucleotide-conjugates" class="dk-card-link">Cleavable Linkers (AOC vs ADC)</a>
                        </h3>

                      <!--  <div class="dk-card-date">September 18, 2025</div> -->

                        <p class="dk-card-excerpt">
                          Choosing Linkers for Antibody-Oligonucleotide Conjugates (AOCs)
                          versus for Antibody-Drug Conjugates (ADCs)
                        </p>

                        <a class="dk-btn" href="https://synoligo.com/choosing-linkers-for-antibody-oligonucleotide-conjugates">Read More</a>
                      </article>

                      <!-- Card 2 -->
                      <article class="dk-card">
                        <h3 class="dk-card-title">
                          <a href="https://synoligo.com/5-triphosphate-oligonucleotides/" class="dk-card-link">5’ Triphosphate Oligonucleotides</a>
                        </h3>

                      <!--  <div class="dk-card-date">September 18, 2025</div> -->

                        <p class="dk-card-excerpt">
                          What are 5’ triphosphate oligonucleotides and how are they being used?
                        </p>

                        <a class="dk-btn" href="https://synoligo.com/5-triphosphate-oligonucleotides/">Read More</a>
                      </article>

                      <!-- Card 3 -->
                      <article class="dk-card">
                        <h3 class="dk-card-title">
                          <a href="https://synoligo.com/ultra-long-oligos/" class="dk-card-link">Ultra-Long Oligos</a>
                        </h3>

                      <!--  <div class="dk-card-date">February 5, 2025</div> -->

                        <p class="dk-card-excerpt">
                          What is CRISPR Technology? What is the role of gRNA/sgRNA in the CRISPR system?
                        </p>

                        <a class="dk-btn" href="https://synoligo.com/ultra-long-oligos/">Read More</a>
                      </article>

                      <!-- Card 4 -->
                      <article class="dk-card">
                        <h3 class="dk-card-title">
                          <a href="https://synoligo.com/nuclease-resistance-modifications/" class="dk-card-link">Nuclease Resistance</a>
                        </h3>

                     <!--   <div class="dk-card-date">February 11, 2025</div> -->

                        <p class="dk-card-excerpt">
                          What are some current nuclease resistance modifications that are being used?
                        </p>

                        <a class="dk-btn" href="https://synoligo.com/nuclease-resistance-modifications/">Read More</a>
                      </article>

                      <!-- Card 5 -->
                      <article class="dk-card">
                        <h3 class="dk-card-title">
                          <a href="https://synoligo.com/mesyl-phosphoramidate-modification/" class="dk-card-link">Backbone Modification - Mesyl Phosphoramidate</a>
                        </h3>

                      <!--  <div class="dk-card-date">March 3, 2025</div> -->

                        <p class="dk-card-excerpt">
                          What are antisense oligonucleotides (ASOs)? Why is mesyl phosphoramidate modification being used?
                        </p>

                        <a class="dk-btn" href="https://synoligo.com/mesyl-phosphoramidate-modification/">Read More</a>
                      </article>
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
                        <div class="app-oligo-card app-oligo-card--muted">
                          <div class="app-oligo-icon">
                           <img src="https://synoligo.com/wp-content/uploads/2025/11/oligos-research.png"
                                alt="Research Oligos" class="img-fluid">
                          </div>

                          <h3 class="app-oligo-title">Research Oligos</h3>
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
                        <div class="app-oligo-card">
                          <div class="app-oligo-icon">
                            <a href="/diagnostic-oligos/"><img src="https://synoligo.com/wp-content/uploads/2025/11/oligos-dx.png"
                                alt="Diagnostic Oligos" class="img-fluid"></a>
                          </div>

                          <h3 class="app-oligo-title"><a href="/diagnostic-oligos/" class="app-oligo-title-link">Diagnostic Oligos</a></h3>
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