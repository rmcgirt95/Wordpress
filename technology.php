<?php

/**
 * Template Name: Technology
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 
 * @package Bootscore
 */

get_header();
?>
<div id="content" class="site-content tech-page pt-md-150">
  <div id="primary" class="content-area">

    <!-- Hook to add something nice -->
    <?php bs_after_primary(); ?>

    <main id="main" class="site-main">
<style>
  .light-blue-bar {
    width: 49px;
    height: 8px;
    background-color: #4DA9E2;
    border-radius: 999px;
  }
.applications-oligos-section {
  background: #ffffff;
  padding: 90px 0 80px;
  color: #2f5a9a;
  overflow: hidden;
}

.applications-oligos-section .container {
  max-width: 90%;
}

.light-blue-bar {
  width: 49px;
  height: 8px;
  background-color: #4DA9E2;
  border-radius: 999px;
}

.apps-heading {
  color: #2e5998;
  font-size: clamp(2rem, 3vw, 3.25rem);
  font-weight: 700;
  line-height: 1.15;
  margin: 0 0 18px;
}

.apps-intro {
  max-width: 620px;
  margin: 0 auto;
  color: #2e5998;
  font-size: 1rem;
  line-height: 1.6;
}

.apps-columns {
  margin-top: 2.5rem;
  display: grid !important;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 2.5rem 2rem;
  align-items: start;
}

.app-col {
  min-width: 0;
}

.app-oligo-link {
  display: block;
  height: 100%;
  color: inherit;
  text-decoration: none;
}

.app-oligo-link:hover,
.app-oligo-link:focus {
  color: inherit;
  text-decoration: none;
}

.app-oligo-card {
  text-align: left;
  color: #2e5998;
  padding: 0;
  height: 100%;
  display: flex;
  flex-direction: column;
}
.app-oligo-icon {
  width: 100%;
  height: 96px;
  margin: 0 0 1rem 0;
  display: flex;
  align-items: center;
  justify-content: center;
  text-align: center;
}
.app-oligo-title {
  margin: 0 0 .75rem;
  font-size: 40px;
  font-weight: 700;
  line-height: 1.1;
  color: #ABF9A7;
  text-align: left;
  white-space: nowrap;
}

.app-oligo-desc {
  margin: 0 0 1rem;
  color: #2e5998;
  font-size: 15px;
  line-height: 1.55;
  max-width: none;
}

.app-oligo-icon img {
  width: 92px;
  height: 92px;
  object-fit: contain;
  display: block;
  margin: 0 auto;
}

.app-oligo-list {
  list-style: none;
  padding: 0;
  margin: 0;
}

.app-oligo-list li {
  position: relative;
  padding-left: 18px;
  margin-bottom: 0.6rem;
  color: #2e5998;
  font-size: 0.96rem;
  line-height: 1.5;
}

.app-oligo-list li::before {
  content: "";
  position: absolute;
  left: 0;
  top: 0.62em;
  width: 8px;
  height: 4px;
  background: #63c9ff;
  transform: translateY(-50%);
}
.oligo-icon {
  filter: invert(32%) sepia(78%) saturate(900%) hue-rotate(185deg) brightness(90%) contrast(90%);
}
@media (max-width: 991.98px) {
  .applications-oligos-section {
    padding: 70px 0 60px;
  }

  .apps-columns {
    grid-template-columns: 1fr;
    gap: 2rem;
  }

  .app-oligo-card {
    padding: 0;
    text-align: center;
  }

  .app-oligo-desc {
    max-width: 100%;
    margin-left: auto;
    margin-right: auto;
  }

  .app-oligo-list {
    display: inline-block;
    text-align: left;
  }
}
</style>
      <div class="entry-content">
 <!-- Hero section start here -->
 <div class="hero-section tech-hero-section">
        <div class="synoligo-img position-relative">
        <?php 
$hero_banner_background_image = get_field('hero_banner_background_image');
if( !empty( $hero_banner_background_image ) ): ?>
    <img src="<?php echo esc_url($hero_banner_background_image['url']); ?>" class="img-fluid" alt="<?php echo esc_attr($hero_banner_background_image['alt']); ?>" />
<?php endif; ?>
            <div class="synoligo-main-text position-absolute">
                <div class="container d-lg-flex justify-content-end">
                    <div class="synoligo-main-text-inner">
                        <h1><?php echo wp_kses_post( get_field('hero_banner_title') );  ?></h1>
                        <p class="py-2"><?php echo wp_kses_post ( get_field('hero_banner_description') ); ?> </p>
                        

                        <!-- <div class="d-none d-lg-block ">
                            <a href="<?php echo esc_attr( get_field('hero_banner_cta') ); ?>" class="btn btn-success tech-btn py-md-3">Learn More > </a>
                        </div> -->
                    </div>
                </div>
            </div>

        </div>
    </div>
    <!-- Hero section End here -->


    <!-- synthesized section start here -->
    <div class="tech-synthesized-section">
        <div class="container">
           <div class="owl-carousel" id="techpage-owl-carousel">
                <div class="h-100">
                    <div class="card p-3 h-100 bg-primary">
                    <div class="ratio ratio-16x9">
                        <?php 
$what_are_oligonucleotides_image = get_field('what_are_oligonucleotides_image');
if( !empty( $what_are_oligonucleotides_image ) ): ?>
    <img src="<?php echo esc_url($what_are_oligonucleotides_image['url']); ?>" class="card-img-top img-fluid object-fit-cover" alt="<?php echo esc_attr($what_are_oligonucleotides_image['alt']); ?>" />
<?php endif; ?>
</div>
                        <div class="card-body ">
                            <h2 class="card-title py-lg-3 py-2 mt-lg-4 mt-3"><?php echo esc_html( get_field('what_are_oligonucleotides_title') ); ?></h2>
                            <p class="card-text"><?php echo wp_kses_post ( get_field('what_are_oligonucleotides_description') ); ?> </p>
                        </div>
                    </div>
                </div>
                <div class="h-100">
                    <div class="card p-3 h-100 bg-primary">
                    <div class="ratio ratio-16x9">
                    <?php 
$how_do_oligonucleotides_get_synthesized_image = get_field('how_do_oligonucleotides_get_synthesized_image');
if( !empty( $how_do_oligonucleotides_get_synthesized_image ) ): ?>
    <img src="<?php echo esc_url($how_do_oligonucleotides_get_synthesized_image['url']); ?>" class="card-img-top img-fluid object-fit-cover" alt="<?php echo esc_attr($how_do_oligonucleotides_get_synthesized_image['alt']); ?>" />
<?php endif; ?>
</div>
                        <div class="card-body ">
                            <h2 class="card-title py-lg-3 py-2 mt-lg-4 mt-3"><?php echo esc_html( get_field('how_do_oligonucleotides_get_synthesized_title') ); ?></h2>
                                <p class="card-text"><?php echo wp_kses_post ( get_field('how_do_oligonucleotides_get_synthesized_description') ); ?> </p>
                        </div>
                    </div>
                </div>
			    <div class="h-100">
                    <div class="card p-3 h-100 bg-primary">
                    <div class="ratio ratio-16x9">
                <img src="https://synoligo.com/wp-content/uploads/2024/11/how-do-purified.jpg" class="card-img-top img-fluid object-fit-cover"  />
</div>
                        <div class="card-body ">
                            <h2 class="card-title py-lg-3 py-2 mt-lg-4 mt-3">How  do oligonucleotides get purified?</h2>
                                <p class="card-text">Post synthesis, oligonucleotides will go through purification to remove any synthesis byproducts like impurities from the removal of protecting groups, truncated sequences or chemical contaminants. There are several standard purification methods Synoligo and the rest of the industry uses. Read more below on each method and their application.
 </p>
                        </div>
                    </div>
                </div>
			   <div class="h-100">
                    <div class="card p-3 h-100 bg-primary">
                    <div class="ratio ratio-16x9">
                <img src="https://synoligo.com/wp-content/uploads/2025/11/tech-QC-methods.jpg" class="card-img-top img-fluid object-fit-cover"  />
</div>
                        <div class="card-body ">
                            <h2 class="card-title py-lg-3 py-2 mt-lg-4 mt-3">What QC methods are used for final product? </h2>
                                <p class="card-text">QC is a critical step in oligo synthesis to ensure synthesized product has the correct sequence and purity. Various QC methods can be used to assess the integrity of the oligos to meet the required specifications and applications.

 </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tech-stage-synthesis d-flex justify-content-center align-items-center py-lg-5 py-2">
                <h2 class="pt-lg-5 pt-4">
                <?php echo esc_html( get_field('stage_of_synthesis_title') ); ?>
                </h2>
            </div>
            <div class="row row-cols-1 row-cols-lg-2">
              
                    <div class="col">
                        <div class="tech-synthesis  tech-stage-border collapsed h-100">
                            <div class="tech-stage d-flex gap-3 align-items-center">
                                <div class="tech-stage-img"><img src="<?= esc_url(get_stylesheet_directory_uri()); ?>/img/tstag-01-icon.png" alt=""></div>

                                <div class="tech-synthesis-title d-flex justify-content-between align-items-center">
                                    <div class="tech-stage-title py-3">
                                        <p>STAGE 01</p>
                                        <h4 class="pt-1 mb-0"><?php echo esc_html( get_field('stage_1_title') ); ?></h4>
                                    </div>
                                    <!-- <div class="tech-stage-icon">
                                        <i class="bi bi-dash"></i>
                                        <i class="bi bi-plus"></i>
                                    </div> -->

                                </div>
                            </div>
                            <div class="tech-stage-information">
                                <p class="pb-2"><?php echo wp_kses_post ( get_field('stage_1_description') ); ?> </p>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="tech-synthesis tech-stage-border collapsed h-100">
                            <div class="tech-stage  d-flex gap-3 align-items-center">
                                <div class="tech-stage-img"><img src="<?= esc_url(get_stylesheet_directory_uri()); ?>/img/stag-02-icon.png" alt=""></div>
                                <div class="tech-synthesis-title d-flex justify-content-between align-items-center">
                                    <div class="tech-stage-title py-3">
                                        <p>STAGE 02</p>
                                        <h4 class="pt-1 mb-0"><?php echo esc_html( get_field('stage_2_title') ); ?></h4>
                                    </div>
                                    <!-- <div class="tech-stage-icon">
                                        <i class="bi bi-dash"></i>
                                        <i class="bi bi-plus"></i>
                                    </div> -->
                                </div>
                            </div>
                            <div class="tech-stage-information">
                                <p class="pb-2"><?php echo wp_kses_post ( get_field('stage_2_description') ); ?> </p>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="tech-synthesis  tech-stage-border collapsed h-100">
                            <div class="tech-stage  d-flex gap-3 align-items-center">
                                <div class="tech-stage-img"><img src="<?= esc_url(get_stylesheet_directory_uri()); ?>/img/stag-03-icon.png" alt=""></div>
                                <div class="tech-synthesis-title d-flex justify-content-between align-items-center">
                                    <div class="tech-stage-title py-3">
                                        <p>STAGE 03</p>
                                        <h4 class="pt-1 mb-0"><?php echo esc_html( get_field('stage_3_title') ); ?></h4>
                                    </div>
                                    <!-- <div class="tech-stage-icon">
                                        <i class="bi bi-dash"></i>
                                        <i class="bi bi-plus"></i>
                                    </div> -->
                                </div>
                            </div>
                            <div class="tech-stage-information">
                                <p class="pb-2"><?php echo wp_kses_post ( get_field('stage_3_description') ); ?> </p>
                            </div>
                        </div>
                    </div>
              
                    <div class="col">
                        <div class="tech-synthesis  tech-stage-border collapsed h-100">
                            <div class="tech-stage  d-flex gap-3 align-items-center">
                                <div class="tech-stage-img"><img src="<?= esc_url(get_stylesheet_directory_uri()); ?>/img/stag-04-icon.png" alt=""></div>
                                <div class="tech-synthesis-title d-flex justify-content-between align-items-center">
                                    <div class="tech-stage-title py-3">
                                        <p>STAGE 04</p>
                                        <h4 class="pt-1 mb-0"><?php echo esc_html( get_field('stage_4_title') ); ?></h4>
                                    </div>
                                    <!-- <div class="tech-stage-icon">
                                        <i class="bi bi-dash"></i>
                                        <i class="bi bi-plus"></i>
                                    </div> -->
                                </div>
                            </div>
                            <div class="tech-stage-information">
                                <p class="pb-2"><?php echo wp_kses_post ( get_field('stage_4_description') ); ?> </p>
                            </div>

                        </div>
                    </div>
                    <div class="col">
                        <div class="tech-synthesis  tech-stage-border collapsed h-100">
                            <div class="tech-stage  d-flex gap-3 align-items-center">
                                <div class="tech-stage-img"><img src="<?= esc_url(get_stylesheet_directory_uri()); ?>/img/stag-05-icon.png" alt=""></div>
                                <div class="tech-synthesis-title d-flex justify-content-between align-items-center">
                                    <div class="tech-stage-title py-3">
                                        <p>STAGE 05</p>
                                        <h4 class="pt-1 mb-0"><?php echo esc_html( get_field('stage_5_title') ); ?></h4>
                                    </div>
                                    <!-- <div class="tech-stage-icon">
                                        <i class="bi bi-dash"></i>
                                        <i class="bi bi-plus"></i>
                                    </div> -->
                                </div>
                            </div>
                            <div class="tech-stage-information">
                                <p class="pb-2"><?php echo wp_kses_post ( get_field('stage_5_description') ); ?> </p>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="tech-synthesis  tech-stage-border collapsed h-100">
                            <div class="tech-stage  d-flex gap-3 align-items-center">
                                <div class="tech-stage-img"><img src="<?= esc_url(get_stylesheet_directory_uri()); ?>/img/stag-06-icon.png " alt=""></div>
                                <div class="tech-synthesis-title d-flex justify-content-between align-items-center">
                                    <div class="tech-stage-title py-3">
                                        <p>STAGE 06</p>
                                        <h4 class="pt-1 mb-0"><?php echo esc_html( get_field('stage_6_title') ); ?></h4>
                                    </div>
                                    <!-- <div class="tech-stage-icon">
                                        <i class="bi bi-dash"></i>
                                        <i class="bi bi-plus"></i>
                                    </div> -->
                                </div>
                            </div>
                            <div class="tech-stage-information">
                                <p class="pb-2"><?php echo wp_kses_post ( get_field('stage_6_description') ); ?> </p>
                            </div>
                        </div>
                    </div>
              
            </div>
        </div>
    </div>
    <!-- synthesized section end here -->
		  
		 <div class="purification-methods-section">
    <div class="container">
    <h2 class="mb-4">Purification Methods</h2>
</div>
        <div class="purification-methods-section-top d-xl-block"  id="pm-top-item-01">
            <div class="container">
            
            <div class="pm-top-item d-xl-flex">
                <div class="pm-item-title-number">
                <div class="pm-item-number d-xl-none">01</div>
                <div class="pm-item-title">Desalting</div>
                </div>
                <div class="pm-item-description">This method can remove salts and residual solvents but not truncated or incomplete sequences</div>
            </div>
            </div>
        </div>



        <div class="purification-methods-section-top"  id="pm-top-item-02">
            <div class="container">
            <div class="pm-top-item d-xl-flex">
                <div class="pm-item-title-number">
                <div class="pm-item-number d-xl-none">02</div>
                <div class="pm-item-title">Gel Electrophoresis</div>
                </div>
                <div class="pm-item-description">PAGE Gel is often used to separate oligos based on molecular size. Full length products are isolated by running them through a polyacrylamide gel matrix.</div>
            </div>
            
            </div>
        </div>

        <div class="purification-methods-section-top" id="pm-top-item-03">
            <div class="container">       
            <div class="pm-top-item d-xl-flex">
                <div class="pm-item-title-number">
                <div class="pm-item-number d-xl-none">03</div>
                <div class="pm-item-title">High-Performance Liquid Chromatography (HPLC)</div>
                </div>
                <div class="pm-item-description">
                Different types of HPLC can be used to separate full length product from impurities.
                <strong>Reverse Phase (RP-HPLC) </strong>
                Commonly used to check for purity of modified or labeled oligos. This method separates based on hydrophobicity.
                <strong>Anion Exchange (AEX-HPLC)</strong>
                Commonly used for phosphorothioate-modified oligos and it is separated by charge.
                <strong>Hydrophobic interaction chromatography (HIC)</strong>
                Hydrophobic interaction chromatography separate molecules based on their surface hydrophobicity. Contrary to AEX, product elutes in low salt concentration. Many applications have been published using this technique for DMT-ON purification and then on-column DMT cleavage
                </div>
            </div>
            
            </div>
        </div>


        <div class="purification-methods-section-bottom d-none d-xl-block">
        <div class="container">
        <div class="row gx-xl-5">
        <div class="col-xl-4">
            <div class="pm-nav-item active" data-target-id="pm-top-item-01">
            <!-- <div class="pm-nav-item-number">01</div> -->
             <img src="https://synoligo.com/wp-content/uploads/2025/01/desalting-icon.png" width="80px">
            <div class="pm-nav-item-title mt-xl-2">Desalting</div>
            </div>
        </div>
        <div class="col-xl-4">
        <div class="pm-nav-item" data-target-id="pm-top-item-02">
            <!-- <div class="pm-nav-item-number">02</div> -->
            <img src="https://synoligo.com/wp-content/uploads/2025/01/gelElectrophoresis-icon.png" width="80px">
            <div class="pm-nav-item-title mt-xl-2">Gel Electrophoresis</div>
            </div>
        </div>
        <div class="col-xl-4">
        <div class="pm-nav-item" data-target-id="pm-top-item-03">
            <!-- <div class="pm-nav-item-number">03</div> -->
            <img src="https://synoligo.com/wp-content/uploads/2025/01/hplc-icon.png" width="80px">
            <div class="pm-nav-item-title mt-xl-2">High-Performance Liquid Chromatography (HPLC)</div>
            </div>
        </div>
        </div>
        </div>
        </div>
        </div>

    <div class="purification-QC-methods-section">
    <h2 class="mb-5">Post Purification QC Methods</h2>
    <div class="container">
    <div class="row row-cols-1 row-cols-xl-3 g-4">
    <div class="col">
        <div class="qc-method-item">
        <div class="qc-method-item-title">Molecular Weight by Mass Spectrometry</div>
        <div class="qc-method-item-text">
            The most preferred method for diagnostic and therapeutic oligos. It is used to confirm the integrity and the molecular weight of the oligo. In ideal scenarios, oligo sequence information can be inferred from MW determination. To get absolute confirmation of sequence, MS/MS or NGS has been used.
        </div>
        </div>
    </div>
    <div class="col">
    <div class="qc-method-item position-relative">
        <div class="qc-method-item-title">Purity by Chromatography</div>
        <div class="qc-method-item-text">
        Liquid chromatography is commonly used to assess the purity of the full-length product and gauge product quality. Separation can be based on reverse-phase, ion exchange, size exclusion, or hydrophobic interaction. In high-throughput modes, a generic LC method (typically reverse-phase) is often used, prioritizing speed over quality.
        </div>
		 <div class="qc-method-read-more d-flex justify-content-end">
        <button type="button" class="btn p-0" data-bs-toggle="modal" data-bs-target="#purityModal">
        <span>Read More</span>
        <span class="ms-2 read-more-icon"><i class="bi bi-plus-lg"></i></span>
    </button></div>
        </div>
    </div>
		
		<!-- Modal -->
<div class="modal fade" id="purityModal" tabindex="-1" aria-labelledby="purityModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="purityModalLabel">Purity by Chromatography</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Liquid chromatography is commonly used to assess the purity of the full-length product and gauge product quality. Separation can be based on reverse-phase, ion exchange, size exclusion, or hydrophobic interaction. In high-throughput modes, a generic LC method (typically reverse-phase) is often used, prioritizing speed over quality. However, in therapeutic development, even minor changes in sequence can lead to vastly different peak resolutions, meaning the generic method often overestimates product purity and doesn't differentiate all impurities from the full-length product. For clinical applications, LC methods are typically sequence-specific, and two or more orthogonal methods are often used to fully characterize the product, as no single method resolves all impurities.
      </div>
    
    </div>
  </div>
</div>

    <div class="col">
        <div class="qc-method-item">
        <div class="qc-method-item-title">Moisture Content</div>
        <div class="qc-method-item-text">
        Oligonucleotides are highly hygroscopic, meaning they readily absorb moisture. No matter how long you dry the product, residual water will always remain. This can be determined following USP <921> guidelines.
        </div>
        </div>
    </div>

    <div class="col">
        <div class="qc-method-item">
        <div class="qc-method-item-title">Sodium Content</div>
        <div class="qc-method-item-text">
        High sodium content can disrupt ion pairing during ion-pair reversed-phase liquid chromatography (RP-LC) analytical separation, altering retention times and causing peak splitting. Additionally, sodium ions can interfere with downstream quality control processes, particularly in mass spectrometry, by suppressing signals due to their high ionization energy and competing with other analytes for ionization. Therefore, measuring and desalting are essential steps to ensure high-quality control of oligonucleotides.
        </div>
        </div>
    </div>

    <div class="col">
        <div class="qc-method-item">
        <div class="qc-method-item-title">Endotoxin</div>
        <div class="qc-method-item-text">
        Testing ensures that the toxic component, Lipid A, is at or below levels recommended by the United States Pharmacopeia (USP) and FDA. Read our blog post to learn more about the various tests used to assess safety levels.
        </div>
        </div>
    </div>

    <div class="col">
        <div class="qc-method-item">
        <div class="qc-method-item-title">Heavy Metal</div>
        <div class="qc-method-item-text">
        Screening for metal contamination is becoming increasingly important for product safety. ICH classifies heavy metals into three classes, 1, 2, and 3. Class 1 metals, including As, Cd, Pb, Hg, should be essentially absent as they are known or strongly suspected human toxiants. Class 2 metals, divided into two subcategories A and B based on their probability of occurring in the drug product, include Co, Ni, V as A and Ag, Au, Ir, Os, Pd, Pt, Rh, Ru, Se, and Tl. Class 3 metals has low toxicities in general including Ba, Cr, Cu, Li, Mo, Sb, and Sn.
        </div>
        </div>
    </div>

    <div class="col">
        <div class="qc-method-item">
        <div class="qc-method-item-title">Residual Solvents</div>
        <div class="qc-method-item-text">
        Residual solvents are categorized into three classes based on toxicity, with Class 1 being the most toxic. To meet high product safety requirements, testing for residual solvents used during synthesis, purification, or in excipients or drug products is necessary. Customers can choose to test the final product or each individual component.
        </div>
        </div>
    </div>

    <div class="col">
        <div class="qc-method-item">
        <div class="qc-method-item-title">Bioburden</div>
        <div class="qc-method-item-text">
        This test is crucial for determining the number of microbes present in the product. Microbial extraction methods include mechanical testing, vortexing, and sonication. The extract fluid is then used for culturing different organisms and tested by pour plating or filtration.
        </div>
        </div>
    </div>
		
		<div class="col">
    <div class="qc-method-cta text-center">
    <a href="/contact-us/" class="btn btn-success rounded-pill py-md-3">Connect with us   ></a>
    </div>
    </div>

    </div>
    </div>
    </div>

    <!-- tech-adavntage-section start here -->
    <?php 
$competitive_advantage_image = get_field('competitive_advantage_image');
?>
    <div class="tech-adavntage-section bg-primary">
        <div class="container">
            <div class="competitive-advantage-tech d-flex justify-content-center align-items-center pb-5">
                <h2><?php echo esc_html( get_field('competitive_advantage_title') ); ?></h2>
            </div>
            <div class="row row-cols-1 row-cols-lg-3 tech-advantage-bdr gx-0">
                <div class="col">
                    <div class="h-100 p-4 tech-advantage-bdr0">
                       <div class="tech-advantage-icon"><img src="<?= esc_url(get_stylesheet_directory_uri()); ?>/img/tech-equipment-icon.png" class="img-fluid" alt=""></div>
                        <h3 class="py-3"><?php echo esc_html( get_field('competitive_advantage_item_title_1') ); ?></h3>
                        <p><?php echo wp_kses_post ( get_field('competitive_advantage_item_description_1') ); ?> </p>
                    </div>
                </div>
                <div class="col">
                    <div class="h-100 p-4 tech-advantage-bdr1">
                    <div class="tech-advantage-icon"><img src="<?= esc_url(get_stylesheet_directory_uri()); ?>/img/tech-facility-icon.png" class="img-fluid" alt=""></div>
                        <h3 class="py-3"><?php echo esc_html( get_field('competitive_advantage_item_title_2') ); ?></h3>
                        <p><?php echo wp_kses_post ( get_field('competitive_advantage_item_description_2') ); ?> </p>
                    </div>
                </div>
                <div class="col">
                    <div class="h-100 p-4 tech-advantage-bdr2">
                    <div class="tech-advantage-icon"><img src="<?= esc_url(get_stylesheet_directory_uri()); ?>/img/tech-complex-icon.png" class="img-fluid" alt=""></div>
                        <h3 class="py-3"><?php echo esc_html( get_field('competitive_advantage_item_title_3') ); ?></h3>
                        <p><?php echo wp_kses_post ( get_field('competitive_advantage_item_description_3') ); ?> </p>
                    </div>
                </div>
                <div class="col">
                    <div class="h-100 p-4 tech-advantage-bdr3">
                    <div class="tech-advantage-icon"><img src="<?= esc_url(get_stylesheet_directory_uri()); ?>/img/tech-automated-icon.png" class="img-fluid" alt=""></div>
                        <h3 class="py-3 min-h"><?php echo esc_html( get_field('competitive_advantage_item_title_4') ); ?></h3>
                        <p><?php echo wp_kses_post ( get_field('competitive_advantage_item_description_4') ); ?> </p>
                    </div>
                </div>
                <div class="col">
                    <div class="h-100 p-4 tech-advantage-bdr4">
                    <div class="tech-advantage-icon"><img src="<?= esc_url(get_stylesheet_directory_uri()); ?>/img/tech-experiment-icon.png" class="img-fluid" alt=""></div>
                        <h3 class="py-3 min-h"><?php echo esc_html( get_field('competitive_advantage_item_title_5') ); ?></h3>
                        <p><?php echo wp_kses_post ( get_field('competitive_advantage_item_description_5') ); ?>  </p>
                    </div>
                </div>
                <div class="col">
                    <div class="h-100 p-4 tech-advantage-bdr5">
                    <div class="tech-advantage-icon"><img src="<?= esc_url(get_stylesheet_directory_uri()); ?>/img/tech-customproject-icon.png" class="img-fluid" alt=""></div>
                        <h3 class="py-3 min-h"><?php echo esc_html( get_field('competitive_advantage_item_title_6') ); ?></h3>
                        <p><?php echo wp_kses_post ( get_field('competitive_advantage_item_description_6') ); ?>  </p>
                    </div>
                </div>
            </div>
            <div class="mt-4 mt-lg-5 text-center">
            <a href="/contact-us/" class="btn btn-success rounded-pill py-md-3">Contact Us &gt;</a>
</div>
        </div>
    </div>
    <!-- tech-adavntage-section End here -->

    <!-- Modification section start here -->
    <div class="tech-modification-section modification-img d-none">
        <div class="container">
            <h2><?php echo esc_html( get_field('popular_modifications_title') ); ?></h2>
            <p class="py-lg-4 py-2 pb-3 pb-lg-0"><?php echo wp_kses_post ( get_field('popular_modifications_description') ); ?> </p>
            <div class="row">
                <div class="col-lg-8 pb-lg-5 pt-lg-3">
                    <div class="table-responsive tech-modification-table">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th colspan="4"><?php echo esc_html( get_field('popular_modifications_table_title') ); ?></th>

                                </tr>
                            </thead>
                           
                            <?php if( have_rows('popular_modifications_table_row') ): ?>
                                <tbody>
    <?php while( have_rows('popular_modifications_table_row') ): the_row(); 
         ?>
      
        <tr>
                                    <td><div><?php echo esc_html( get_sub_field('popular_modifications_table_column_1') ); ?></div></td>
                                    <td><div><?php echo esc_html( get_sub_field('popular_modifications_table_column_2') ); ?></div></td>
                                    <td><div><?php echo esc_html( get_sub_field('popular_modifications_table_column_3') ); ?></div></td>
                                    <td><div><?php echo esc_html( get_sub_field('popular_modifications_table_column_4') ); ?></div></td>
                                </tr>
    <?php endwhile; ?>
    </tbody>
<?php endif; ?>
                                
                        </table>
                    </div>
                  
                </div>
                <div class="col-lg-4">
                    <div class=" w-100 h-100">
                    </div>
                </div>


            </div>
        </div>
    </div>

    <!-- Expertise section start here -->
  <section id="applications-oligos" class="applications-oligos-section">
  <div class="container">

    <div class="text-center">
      <h2 class="apps-heading">Applications of Oligos</h2>
      <p class="apps-intro">
        With decades of experience, our expert team specializes in
        manufacturing oligos tailored to diverse scientific applications,
        ensuring your specific needs are met.
      </p>
      <div class="light-blue-bar mx-auto mb-5 mt-5"></div>
    </div>

    <div class="apps-columns">

      <div class="app-col">
        <a href="https://synoligo.com/research-oligos/" class="app-oligo-link">
          <div class="app-oligo-card">
            <div class="app-oligo-icon">
              <img src="https://synoligo.com/wp-content/uploads/2026/03/blueoligos-research.png" alt="Research Oligos" class="img-fluid">
            </div>

            <h3 class="app-oligo-title">Research Oligos</h3>
            <p class="app-oligo-desc">
              Extensive list of customization allows researchers to achieve their research goals.
            </p>

            <ul class="app-oligo-list">
              <li>Branched/dendrimer</li>
              <li>Circular DNA/RNA</li>
              <li>Ultra-long oligos (150–200nt)</li>
              <li>DNA-encoded library (DEL)</li>
            </ul>
          </div>
        </a>
      </div>

      <div class="app-col">
        <a href="https://synoligo.com/diagnostic-oligos/" class="app-oligo-link">
          <div class="app-oligo-card">
            <div class="app-oligo-icon">
              <img src="https://synoligo.com/wp-content/uploads/2026/03/Therapeutic_Oligos_blue_circle.png" alt="Diagnostic Oligos" class="img-fluid">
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
        </a>
      </div>

      <div class="app-col">
        <a href="https://synoligo.com/therapeutic-oligos/" class="app-oligo-link">
          <div class="app-oligo-card">
            <div class="app-oligo-icon">
              <img src="https://synoligo.com/wp-content/uploads/2026/03/Diagnostic_blue_circle.png" alt="Therapeutic Oligos" class="img-fluid">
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
        </a>
      </div>

    </div>
  </div>
</section>

    <div class="expertise-section d-block d-lg-none">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-xl-3">
                    <h2 class="p-1"><?php echo esc_html( get_field('expertise_section_title') ); ?></h2>
                    <p class="p-1"><?php echo wp_kses_post ( get_field('expertise_section_description') ); ?></p>
                </div>
                <div class="col-lg-8 col-xl-9 ps-xl-5">
                    <div class="row">
                        <div class="col-lg-4 position-relative">
                            <div class="border border-bottom-0">
                                <div class="p-4">
                                    <div class="ps-3 pt-2">
                                        <h3>
											<a class="stretched-link" href="https://synoligo.com/research-innovation/"><?php echo esc_html( get_field('expertise_1_title') ); ?></a>
												</h3>
                                        <p class="mb-0"><?php echo wp_kses_post ( get_field('expertise_1_description') ); ?>
                                        </p>
                                    </div>
                                </div>
                                <div class="p-4">
                                    <div class="ps-3 pt-2">
                                        <img src="/wp-content/uploads/2024/03/research_innovation.png" class="img-fluid" alt="research-icon">
                                    </div>
                                </div>
                                <div class="bg-primary p-4">
                                <?php echo wp_kses_post( get_field('expertise_1_points') );  ?> 
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 position-relative">
                            <div class="border border-bottom-0">
                                <div class="p-4 h-100">
                                    <div class="ps-3 pt-2">
                                        <h3>
											<a class="stretched-link" href="https://synoligo.com/molecular-diagnostics/"><?php echo esc_html( get_field('expertise_2_title') ); ?></a>
												</h3>
                                        <p class="mb-0"><?php echo wp_kses_post ( get_field('expertise_2_description') ); ?></p>
                                    </div>
                                </div>
                                <div class="p-4 pb-5  h-100">
                                    <div class="ps-3 pt-2">
                                        <img src="/wp-content/uploads/2024/03/molecular-diagnostics.png" class="img-fluid" alt="molecular-icon">
                                    </div>
                                </div>
                                <div class="h-100 bg-primary p-4 ">
                                <?php echo wp_kses_post( get_field('expertise_2_points') );  ?> 
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 position-relative">
                            <div class="border">
                                <div class="p-4">
                                    <div class="ps-3 pt-2">
                                        <h3>
											<a class="stretched-link" href="https://synoligo.com/therapeutic-development/"><?php echo esc_html( get_field('expertise_3_title') ); ?></a>
												</h3>
                                        <p class="mb-0"><?php echo wp_kses_post ( get_field('expertise_3_description') ); ?></p>
                                    </div>
                                </div>
                                <div class="p-4">
                                    <div class="p-4 h-100">
                                        <img src="/wp-content/uploads/2024/03/therapeutic-development.png" class="img-fluid"
                                            alt="therapeutic-icon">
                                    </div>
                                </div>
                                <div class="bg-primary p-4">
                                <?php echo wp_kses_post( get_field('expertise_3_points') );  ?> 
                                </div>
                            </div>
                        </div>

                     
                    </div>

                </div>
            </div>
        </div>
    </div>
    <!-- Expertise section End here -->
		  
		 
      </div>
</main>
</div>
</div>

<?php
get_footer();
?>
<script>
jQuery(document).ready(function ($) {
  $(".pm-nav-item").on("click", function () {
    var targetId = $(this).data("target-id"); // Get the data-target-id of the button
    $(".purification-methods-section-top").removeClass("d-xl-block");
    // Toggle the class for the target div
    $("#" + targetId).toggleClass("d-xl-block");
    // Add 'active' class to the clicked button and remove it from others
    $(".pm-nav-item").removeClass("active");
    $(this).addClass("active");
  });
 $('#techpage-owl-carousel').owlCarousel({
    loop:true,
    margin:20,
    responsiveClass:true,
	 autoplayTimeout: 15000,
	 autoplay:true,
    responsive:{
        0:{
            items:1,
            nav:true
        },
        600:{
            items:2,
            nav:false
        },
        1000:{
            items:2,
            nav:true,
           // loop:false,
           slideBy:2
			

        }
    }

});
});
</script>