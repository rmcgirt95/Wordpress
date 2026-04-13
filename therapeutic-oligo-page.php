<?php

/**
 * Template Name: Therapeutic Oligos Page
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

      <div class="entry-content">

    <style>
      .ofs-unique .cs-chart-card-body {
          max-width: none;
          width: 100%;
      }
      .ofs-unique .cs-chart-card-body img {
          max-width: 100%;
          width: auto;
          height: 380px;
      }
      </style>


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
                          <a href="#htss" class="btn btn-success py-md-3 research-btn rounded-pill">Learn More</a>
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
                <!-- Top icon -->
                <div class="mb-4">
                    <!-- <i class="bi bi-intersect display-6 d-block"></i> -->
                    <img src="https://synoligo.com/wp-content/uploads/2025/11/icon-overview.png" alt="Overview" class="icon-img overview-icon">
                </div>

                <h2 class="display-6 fw-bold mb-4">Overview</h2>
                <p class="lead mx-auto" style="max-width: 1080px;">
                With the rise of targeted therapies powered by antisense, siRNA, and CRISPR technologies, oligonucleotides have become essential 
                components in advancing modern medicine. At Synoligo, we specialize in delivering high-quality, custom oligos designed to meet the 
                unique needs of clients across these cutting-edge therapeutic fields. From early-stage concepts to preclinical development, 
                our team is committed to supporting the evolving demands of the biotech industry with precision, reliability, and deep expertise.
                </p>
            </div>
        </section>

        <!-- ====== AREAS WE SERVE ====== -->
        <section id="areas-we-serve" class="py-5 bg-white">
        <div class="container">
            <div class="row align-items-start g-5">
            <div class="col-lg-5">
                <h3 class="display-6 fw-bold mb-4">Stages We Cover</h3>
                <p class="text-muted mb-4">
                Explore our comprehensive solutions tailored for the development, manufacturing and testing 
                of oligonucleotides from research to preclinical stage.
                </p>
                <div class="blue-bar mt-4"></div>
                <div class="border-4 border-primary border-start ps-3"></div>
            </div>

            <div class="col-lg-7">
                <!-- <div class="small text-muted mb-2">High-throughput oligo synthesis &amp; in vitro cell based screening.</div> -->
                <img class="img-fluid rounded shadow-sm" src="https://synoligo.com/wp-content/uploads/2026/03/stages-we-cover-fin.png" alt="Oligo development stages: HT Synthesis and In Vitro screening from basic research to early discovery and large scale oligos for pre-clinical.">
            </div>
            </div>
        </div>
        </section>



        <!-- ====== WHAT WE OFFER ====== -->
        <section id="what-we-offer" class="py-5 bg-white">
        <div class="container">
            <div class="row g-5 align-items-start">
                <!-- Left diagram -->
                <div class="col-lg-9">
                    <!-- <img class="img-fluid rounded shadow-sm" src="https://synoligo.com/wp-content/uploads/2025/10/what-we-offer-blue.png" alt="What we offer"> -->
                    <section class="offer-section">
                      <div class="offer-grid">

                        <!-- Gene Editing -->
                        <div class="offer-card">
                          <div class="offer-card-head">
                            <h2>Gene Editing</h2>
                            <img
                              src="/wp-content/uploads/2025/09/down-arrow.svg"
                              alt=""
                              class="offer-arrow"
                            />
                          </div>
                          <div class="offer-card-body">
                            <p><strong>CRISPR/sgRNA:</strong> cas9, cas12a<br>
                            <strong>pegRNA:</strong> prime editing up to 200mer<br>
                            <strong>RNA Editing</strong></p>
                          </div>
                        </div>

                        <!-- Gene Expression -->
                        <div class="offer-card">
                          <div class="offer-card-head">
                            <h2>Gene Expression/ Upregulation or Silencing</h2>
                            <img
                              src="/wp-content/uploads/2025/09/down-arrow.svg"
                              alt=""
                              class="offer-arrow"
                            />
                          </div>
                          <div class="offer-card-body">
                              <p><strong>ASO</strong> fully modified or conjugated<br>
                              <strong>PMO:</strong> peptide or antibody conjugated<br>
                              <strong>siRNA/miRNA/saRNA:</strong> click &amp; maleimide chemistry ready</p>
                          </div>
                        </div>

                        <!-- Protein Expression -->
                        <div class="offer-card">
                          <div class="offer-card-head">
                            <h2>Protein Expression</h2>
                            <img
                              src="/wp-content/uploads/2025/09/down-arrow.svg"
                              alt=""
                              class="offer-arrow"
                            />
                          </div>
                          <div class="offer-card-body">
                            <div>
                            <p>mRNA, self-amplifying RNA, circular mRNA</p>
                            </div>
                          </div>
                        </div>

                        <!-- Molecular Targeting -->
                        <div class="offer-card">
                          <div class="offer-card-head">
                            <h2>Molecular Targeting</h2>
                            <img
                              src="/wp-content/uploads/2025/09/down-arrow.svg"
                              alt=""
                              class="offer-arrow"
                            />
                          </div>
                          <div class="offer-card-body">
                            <p><strong>Aptamer:</strong><br>
                            DNA-, RNA, TNA-, Spiegelmer-based, PEGylated, bispecific</p>
                          </div>
                        </div>

                        <!-- Hepatic and Extrahepatic Delivery -->
                        <div class="offer-card">
                          <div class="offer-card-head">
                            <h2>Hepatic and Extrahepatic Delivery</h2>
                            <img
                              src="/wp-content/uploads/2025/09/down-arrow.svg"
                              alt=""
                              class="offer-arrow"
                            />
                          </div>
                          <div class="offer-card-body">
                            <p><strong>XOC:</strong><br>
                            Peptide, protein, antibody, small molecule conjugated</p>
                          </div>
                        </div>

                        <!-- Other Oligos -->
                        <div class="offer-card">
                          <div class="offer-card-head">
                            <h2>Other Oligos</h2>
                            <img
                              src="/wp-content/uploads/2025/09/down-arrow.svg"
                              alt=""
                              class="offer-arrow"
                            />
                          </div>
                          <div class="offer-card-body">
                            <p><strong>Immunostimulatory agents:</strong><br>
                            CpG1018, CpG7909, 5’-di- and 5’-triphosphate</p>
                          </div>
                        </div>

                      </div>
                    </section>

                </div>
                <!-- Right text column -->
                <div class="col-lg-3">
                    <h3 class="display-6 fw-bold mb-4">What We Offer</h3>
                    <p class="text-muted mb-4">
                    Our services can support your therapeutic program from early discovery to lead oligo selection and optimization!
                    </p>

                    <div class="blue-bar mt-4"></div>
                    <!-- <div class="mb-4">
                        <span class="d-inline-block">
                            <img src="https://synoligo.com/wp-content/uploads/2025/08/what-we-offer-small.png" 
                                alt="Applications" 
                                class="img-fluid" 
                                style="height: auto;">
                        </span>
                    </div>

                    <div class="mb-4">
                    <h6 class="text-uppercase text-muted mb-2">Deliverables:</h6>
                    <ul class="list-unstyled mb-0">
                        <li class="d-flex gap-2 mb-2">Scale: nmol to mmol</span></li>
                        <li class="d-flex gap-2 mb-2"><span>Turnaround time (TAT): 1–3 weeks</span></li>
                        <li class="d-flex gap-2"><span>COA (included) and extra analytical testing (by request)</span></li>
                    </ul>
                    </div>

                    <div class="border-4 border-primary border-start ps-3"></div> -->
                </div>

               <a name="htss"></a>
            </div>
        </div>
        </section>



<!-- ====================== HIGH THROUGHPUT SECTION ====================== -->

<section id="lead-candidates" class="py-5 py-lg-6 text-white">
  <div class="container">
    <h2 class="display-6 fw-bold text-center mb-5">
      Find Your Lead Candidates Faster With Us!
    </h2>

    <div class="d-flex justify-content-center align-items-center text-center gap-5 mb-4">
         <img class="candidates-icon" src="https://synoligo.com/wp-content/uploads/2026/03/lead-candidates.png" alt="High-Throughput Oligo Synthesis combined with In Vitro Screening for Potency, Selectivity, and Toxicity.">
    </div>

    <div class="row align-items-start g-5 mt-4">
      <div class="col-lg-7">
        <h4 class="h4 mb-4">Overview</h3>
        <p class="mb-3">
          With our robust and streamlined workflows, we can rapidly synthesize and screen oligonucleotide libraries to
          identify leads with optimal activity, minimal toxicity, and strong target engagement, enabling faster, data-driven
          development decisions.
        </p>
        <div class="hc-mini-bar mt-3"></div>
      </div>

      <div class="col-lg-5">
        <div class="hc-bubble2 text-center2 mx-auto">
          <img class="hc-bubble-map" src="https://synoligo.com/wp-content/uploads/2025/09/icon-map-usa.png" alt="The only US-based company to provide complete support from synthesis to screening!">
        </div>
      </div>
    </div>

    <h2 class="h2 fw-bold text-center my-5">Why a One-Stop Shop Matters:</h2>
    <div class="row row-cols-2 row-cols-lg-4 g-4 text-center hc-features">
      <div class="col">
        <img class="hc-feature-icon" src="https://synoligo.com/wp-content/uploads/2025/09/icon-support.png" style="height:54px;" alt="End-to-End Support">
        <p class="mb-0 mt-2">End-to-End Support</p>
      </div>
      <div class="col">
        <img class="hc-feature-icon" src="https://synoligo.com/wp-content/uploads/2025/09/icon-transition.png" style="height:56px;" alt="Fewer Handoffs for a Seamless Process">
        <p class="mb-0 mt-2">Fewer Handoffs for a<br>Seamless Process</p>
      </div>
      <div class="col">
        <img class="hc-feature-icon" src="https://synoligo.com/wp-content/uploads/2025/09/icon-data.png" style="height:47px;" alt="Quick Data for Go/No-Go Decisions">
        <p class="mb-0 mt-2">Quick Data for Go/No-Go<br>Decisions</p>
      </div>
      <div class="col">
        <img class="hc-feature-icon" src="https://synoligo.com/wp-content/uploads/2025/09/icon-optimize.png" style="height:54px;" alt="Fastest Path to Lead Optimization">
        <p class="mb-0 mt-2">Fastest Path to Lead<br>Optimization</p>
      </div>
    </div>

  </div>
</section>
<!-- =================== /HIGH THROUGHPUT SECTION =================== -->

<!-- =================== PILL SECTION =================== -->
<section id="lead-pills" class="py-5">
  <div class="container">
    <!-- Treat as a tablist for a11y -->
    <div class="lead-pills" role="tablist" aria-label="Lead candidate workflows">

      <div class="lead-pill active" role="tab" aria-selected="true" tabindex="0" data-panel="oligos">
        <img src="https://synoligo.com/wp-content/uploads/2025/11/icon-scalable-synthesis.png"
             alt="Scalable Synthesis" class="lead-pill-icon" style="height:78px;">
        <h5 class="lead-pill-title">High-Throughput &amp; Scalable Synthesis of Modified Oligos</h5>
        <div class="lead-pill-chevron"></div>
      </div>

      <div class="lead-pill" role="tab" aria-selected="false" tabindex="0" data-panel="screening">
        <img src="https://synoligo.com/wp-content/uploads/2025/11/icon-cell-screening.png"
             alt="Cell Screening" class="lead-pill-icon" style="height:86px;">
        <h5 class="lead-pill-title">Cell-Based Screening for Potency and Selectivity</h5>
        <div class="lead-pill-chevron"></div>
      </div>

      <div class="lead-pill" role="tab" aria-selected="false" tabindex="0" data-panel="toxicity">
        <img src="https://synoligo.com/wp-content/uploads/2025/11/icon-in-vitro.png"
             alt="In Vitro Assessment" class="lead-pill-icon" style="height:79px;">
        <h5 class="lead-pill-title">In Vitro Assessment of Cell-Based Toxicity and Immune Response</h5>
        <div class="lead-pill-chevron"></div>
      </div>

    </div>
  </div>
</section>
<!-- =================== /PILL SECTION =================== -->


<!-- ====== DETAILED LIST (NUMBERED) ====== -->
<section id="oligos-detailed-list" class="detailed-list-section py-5">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-9 text-start">

        <!-- Panel 1: Oligos (default visible) -->
        <div class="dl-panel" data-panel="oligos">
          <h4 class="h4 mb-3">High-Throughput &amp; Scalable Synthesis of Modified Oligos</h4>
          <ul class="mb-4 custom-ol child-bullet-light-list">
            <li class="mb-3">
              Deliver large quantities of modified oligos within 3 weeks:
              <ul class="mt-2 child-bullet-light-list">
                <li>Up to 5,000 modified oligos at 1 nmol scale.</li>
                <li>Up to 200 modified oligos for mouse studies.</li>
                <li>Up to 100 modified oligos for non-GLP NHP studies.</li>
              </ul>
            </li>
            <li class="mb-3">Delivered in 96 or 384-well plates at your desired concentration for cell screening.</li>
          </ul>

          <h4 class="h4 mb-3">Advanced Modification Expertise <span class="mod-list">(see our full <a href="/mod-list">mod list</a>)</span></h4>
          <ul class="mb-4 custom-ol child-bullet-light-list">
            <li class="mb-3">Rare and common 2′-position ribosugar modifications.</li>
            <li class="mb-3">Various backbone phosphoryl-linkages.</li>
          </ul>

          <h4 class="h4 mb-3">Custom Conjugation</h4>
          <ul class="mb-4 custom-ol child-bullet-light-list">
            <li class="mb-3">On-resin or post-synthesis conjugation of lipids, carbohydrates, peptides, and more.</li>
          </ul>
        </div>

        <!-- Panel 2: Screening -->
        <div class="dl-panel d-none" data-panel="screening">
          <h4 class="h4 mb-3">Cell-Based Screening for Potency and Selectivity</h4>
          <ul class="mb-4 custom-ol child-bullet-light-list">
            <li class="mb-3">Rapidly screen &gt; 240 oligos/week in a wide range of cell models by qRT-PCR.</li>
            <li class="mb-3">Customized luciferase reporter assay for ON/OFF-target screening.</li>
            <li class="mb-3">Provide high-throughput nucleic acid extraction and purification ready for sequencing and downstream selectivity analysis.</li>
          </ul>
        </div>

        <!-- Panel 3: Toxicity -->
        <div class="dl-panel d-none" data-panel="toxicity">
          <h4 class="h4 mb-3">In Vitro Assessment of Toxicity and Immune Response</h4>
          <ul class="mb-4 custom-ol child-bullet-light-list">
            <li class="mb-3">
              Ability to measure cell death and toxicity using:
              <ul class="mt-2 child-bullet-light-list">
                <li>Cell titer/glo.</li>
                <li>LDH release assays.</li>
                <li>Caspase 3/7 assays.</li>
              </ul>
            </li>
            <li class="mb-3">Screening with specific pathway dependent reporter cell models.</li>
            <li class="mb-3">Screening for cytokine response in primary human PBMCs.</li>
          </ul>
        </div>

     
        <!-- <div id="data-case-pill" class="mx-auto mt-4 text-center">
          <img src="/wp-content/uploads/2025/09/icon-case-study.png" alt="Data icon" class="pill-icon">
          <span>Data/Case Studies coming soon.</span>
        </div> -->

      </div>
    </div>
  </div>
</section>



<section class="case-studies-section" id="case-studies">
  <div class="case-studies-stack">
    <div class="case-studies-wrapper">


      <!-- Header -->
      <div class="case-studies-header">
        <img
          class="case-studies-icon"
          src="https://synoligo.com/wp-content/uploads/2025/10/icon-case-study.png"
          alt="Case studies"
        />

        <h2 class="case-studies-title">Case Studies</h2>
        <!-- <div class="case-studies-divider"></div> -->
        <div class="blue-bar mt-4 case-studies-divider"></div>
      </div>

      <!-- Collapsible header bar -->
      <button
        class="cs-toggle"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#case-studies-collapse"
        aria-expanded="false"
        aria-controls="case-studies-collapse"
      >
        <span class="cs-toggle-title">
          <strong>Potency Screening:</strong> On-Target Knockdown of ASOs and siRNAs
        </span>

        <!-- arrow (CSS-drawn) -->
        <span class="cs-toggle-arrow" aria-hidden="true"></span>
      </button>

      <!-- Collapsible body -->
      <div id="case-studies-collapse" class="collapse case-studies-body">
          <!-- Subhead copy -->
          <div class="case-studies-subhead">
            <!-- <h3 class="case-studies-h2">
              Potency Screening:<br/>
            <span class="case-studies-sub-h2">On-Target Knockdown of ASOs and siRNAs</span>
            </h3> -->
            <ul class="cs-bullets">
              <li>
                <span
                  class="cs-bullet-icon"
                ></span>
                <span>
                  The RT-qPCR assay has been validated for PCR efficiency and tested in both
                  1-Plex and 2-Plex formats (data not shown). Results demonstrated a strong
                  dose-response knockdown for ASO and GalNAc-siRNA molecules in Hep3B and HepG2 cells.
                </span>
              </li>

              <li>
                <span
                  class="cs-bullet-icon"
                ></span>
                <span>
                  The luciferase reporter assay has been established and optimized to detect
                  dose-response knockdown of siRNA at 48 hours post-transfection.
                </span>
              </li>

              <li>
                <span
                  class="cs-bullet-icon"
                ></span>
                <span>
                  The ELISA assay has been developed to quantify dose-response knockdown of siRNA at the protein level in Hep3B cells. 
                  A standard curve was generated to ensure accurate quantification and applying the assay 48 hours post transfection to 
                  capture the impact of siRNA-mediated gene silencing on protein expression.
                </span>
              </li>
            </ul>
          </div>

          <!-- RT-qPCR Assay -->
          <p class="case-studies-label">RT-qPCR Assay</p>
          <div class="cs-chart-grid-2">
            <!-- ASO card -->
            <div class="cs-chart-card">
              <div class="cs-chart-card-body">
                <img
                  src="https://synoligo.com/wp-content/uploads/2026/01/Graph1-ASO.png" alt="ASO RT-qPCR dose response curve"
                />
              </div>
            </div>

            <!-- siRNA card -->
            <div class="cs-chart-card">
              <div class="cs-chart-card-body">
                <img
                  src="https://synoligo.com/wp-content/uploads/2026/01/Graph2-siRNA.png"
                  alt="siRNA RT-qPCR knockdown bar graph"
                />
              </div>
            </div>
          </div>

          <!-- Luciferase Reporter Assay -->
          <p class="case-studies-label">Luciferase Reporter Assay</p>
          <div class="cs-chart-grid-2">
            <div class="cs-chart-card">
              <div class="cs-chart-card-body">
                <img
                  src="https://synoligo.com/wp-content/uploads/2026/01/Graph3-siRNA2.png"
                  alt="Luciferase reporter siRNA potency curve"
                />
              </div>
            </div>

              <div class="cs-bottom-lists">
                <div class="cs-bottom-block">
                  <h4 class="cs-bottom-heading">Advantages</h4>
                  <ul class="cs-bottom-bullets">
                    <li>
                      <span
                        class="cs-bullet-icon"
                      ></span>
                      <span>Flexible plasmid design and production capabilities.</span>
                    </li>
                    <li>
                      <span
                        class="cs-bullet-icon"
                      ></span>
                      <span>
                        Utilize luciferase plasmids to express full-length or partial transcripts.
                      </span>
                    </li>
                    <li>
                      <span
                        class="cs-bullet-icon"
                      ></span>
                      <span>
                        High-throughput workflow allows testing multiple gene targets in the same cell line.
                      </span>
                    </li>
                  </ul>
                </div>

                <div class="cs-bottom-block">
                  <h4 class="cs-bottom-heading">Applications</h4>
                  <ul class="cs-bottom-bullets">
                    <li>
                      <span
                        class="cs-bullet-icon"
                      ></span>
                      <span>
                        Ideal for targets with low expression in standard cell lines.
                      </span>
                    </li>
                    <li>
                      <span
                        class="cs-bullet-icon"
                      ></span>
                      <span>
                        Ideal for screening specific sequences (e.g. mismatches) or ranking sequences and
                        chemical modifications.
                      </span>
                    </li>
                    <li>
                      <span
                        class="cs-bullet-icon"
                      ></span>
                      <span>
                        Ideal for ON/OFF target screening conducted in parallel.
                      </span>
                    </li>
                  </ul>
                </div>
              </div>
          </div>


          <!--ELISA -->
          <p class="case-studies-label">Protein Based Assay: ELISA</p>
          <div class="cs-chart-grid-2">
            <!-- sIRNA 1 card -->
            <div class="cs-chart-card">
              <div class="cs-chart-card-body">
                <img
                  src="https://synoligo.com/wp-content/uploads/2026/01/Graph4-siRNA3.png" alt="Standard Curve of ELISA"
                />
              </div>
            </div>

            <!-- siRNA 2 card -->
            <div class="cs-chart-card">
              <div class="cs-chart-card-body">
                <img
                  src="https://synoligo.com/wp-content/uploads/2026/01/Graph5-siRNA4.png"
                  alt="siRNA ELISA bar graph"
                />
              </div>
            </div>
          </div>

      </div><!-- /collapse -->
    </div>




    <!-- case study 2 -->
    <div class="case-studies-wrapper">
      <!-- Collapsible header bar -->
      <button
        class="cs-toggle"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#case-studies-collapse-2"
        aria-expanded="true"
        aria-controls="case-studies-collapse-2"
      >

        <span class="cs-toggle-title">
          <strong>Off-Target Screening:</strong> On- vs Off-Target Evaluation
        </span>

        <!-- arrow (CSS-drawn) -->
        <span class="cs-toggle-arrow" aria-hidden="true"></span>
      </button>

      <!-- Collapsible body -->
      <div id="case-studies-collapse-2" class="collapse show case-studies-body">
          <!-- Subhead copy -->
          <p class="case-studies-label">Workflow</p>
          <img
            src="https://synoligo.com/wp-content/uploads/2026/02/OTS-workflow-2.png"
            alt="Off-target screening workflow"
            loading="lazy"
          />

          <p class="case-studies-label">Screening Includes:</p>
          <div class="case-studies-subhead">
            <ul class="cs-bullets">
              <li>
                <span
                  class="cs-bullet-icon"
                ></span>
                <span>
                 <strong>Expert experimental design</strong> with optimized conditions and appropriate controls.
                </span>
              </li>

              <li>
                <span
                  class="cs-bullet-icon"
                ></span>
                <span>
                 <strong>High-quality bulk RNA-Seq</strong> with rapid turnaround time. 
                </span>
              </li>

              <li>
                <span
                  class="cs-bullet-icon"
                ></span>
                <span>
                 <strong>Advanced data analysis and visualization</strong> (e.g. volcano plots, heatmaps, & Manhattan plot).
                </span>
              </li>

              <li>
                <span
                  class="cs-bullet-icon"
                ></span>
                <span>
                 <strong>Clear interpretation of results</strong> to support ON/OFF-target decision-making.
                </span>
              </li>
            </ul>
          </div>

          <!--CARDS -->
          <div class="cs-chart-grid-2 ofs-unique">
            <!-- siRNA1 card -->
            <div class="cs-chart-card">
              <div class="cs-chart-card-body">
                <img
                  src="https://synoligo.com/wp-content/uploads/2026/02/OTS-Variant1.png" 
                  alt="siRNA Variant 1"
                />
              </div>
            </div>

            <!-- siRNA2 card -->
            <div class="cs-chart-card">
              <div class="cs-chart-card-body">
                <img
                  src="https://synoligo.com/wp-content/uploads/2026/02/OTS-Variant2b.png"
                  alt="siRNA Variant 2"
                />
              </div>
            </div>
          </div>

          <div class="case-studies-subhead">
            <ul class="cs-bullets">
              <li>
                <span
                  class="cs-bullet-icon"
                ></span>
                <span>
                 Differential expression analysis is used to identify chemical variants with reduced off-target effects.
                </span>
              </li>

              <li>
                <span
                  class="cs-bullet-icon"
                ></span>
                <span>
                 On vs off-target dose-response analysis performed as a follow up to determine risk assessment.
                </span>
              </li>
            </ul>
          </div>
      </div><!-- /collapse -->
    </div>



    <!-- 3rd study -->
    <div class="case-studies-wrapper">
      <button
        class="cs-toggle"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#case-studies-collapse-3"
        aria-expanded="false"
        aria-controls="case-studies-collapse-3"
      >
        <span class="cs-toggle-title">
          <strong>Cytotoxicity Screening:</strong> Lactate Dehydrogenase (LDH) Assay
        </span>

        <span class="cs-toggle-arrow" aria-hidden="true"></span>
      </button>

      <!-- Collapsible body -->
      <div id="case-studies-collapse-3" class="collapse case-studies-body">
         
          <!-- Cytotoxicity Assay -->
          <p class="case-studies-label">Cytotoxicity Assay</p>
          <div class="cs-chart-grid-2">
            <div class="cs-chart-card">
              <div class="cs-chart-card-body">
                <img
                  src="https://synoligo.com/wp-content/uploads/2026/01/Graph6-siRNA5.png"
                  alt="qPCR & LDH Assay"
                />
              </div>
            </div>

              <div class="cs-bottom-lists">
                In this data set, dose-response on-target gene knockdown and Lactate Dehydrogenase (LDH) induction of Cholesterol-siRNA 
                were evaluated in Hep3B cells after 72 hours of free uptake. LDH induction, which serves as an indicator of membrane integrity and cytotoxicity, 
                can be performed in parallel with RT-qPCR screening to enable simultaneous assessment of both potency and safety.

              
              </div>
          </div>

      </div><!-- /collapse -->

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
                        <div class="app-oligo-card app-oligo-card">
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
                        <div class="app-oligo-card--muted">
                          <div class="app-oligo-icon">
                            <img src="https://synoligo.com/wp-content/uploads/2025/11/oligos-therapeutic.png"
                                alt="Therapeutic Oligos" class="img-fluid">
                          </div>

                          <h3 class="app-oligo-title">Therapeutic Oligos</h3>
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