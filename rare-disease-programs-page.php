<?php

/**
 * Template Name: Rare Disease Programs Page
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
                    .green-bar { height: 20px; }
                    .rare-disease-support-header {
                        max-width: 695px;
                        text-align: center;
                        margin: auto;
                    }
                    .rare-support-title {
                        color: #BFF7BC;
                    }
                    .rare-disease-advancing-title {
                        font-size: 42px !important;
                        line-height: 48px !important;
                    }
                    .rare-disease-advancing-sub {
                        color: #7196B0;
                        font-size: 28px;
                        font-style: italic;
                        line-height: 32px;
                        max-width: 430px;
                    }
                    .rds-item {
                        max-width: 760px;
                        margin-left: auto;
                        margin-right: auto;
                    }
                    .rds-item__header {
                        display: flex;
                        align-items: center;
                        gap: 16px;
                        margin-bottom: 12px;
                    }
                    .rds-item__title {
                        font-size: 28px;
                        font-weight: 700;
                        color: #ABF9A7;
                        margin: 0;
                    }
                    .rds-item__divider {
                        height: 2px;
                        background: #1B659F;
                        margin-bottom: 20px;
                        width: calc(85% + 150px);
                    }
                    .rds-item__list {
                        list-style: none;
                        padding: 0;
                        margin: 0;
                    }
                    .rds-item__bullet {
                        display: flex;
                        align-items: flex-start;
                        gap: 12px;
                        color: #fff;
                        font-size: 16px;
                        padding: 5px 0;
                    }
                    .rds-item__bullet::before {
                        content: '';
                        display: inline-block;
                        flex-shrink: 0;
                        width: 15px;
                        height: 8px;
                        margin-top: 8px;
                        background: #4DA9E2;
                        border-radius: 1px;
                    }
                    .rds-item__bullet--sub { padding-left: 28px; }
                    .rds-item__bullet--sub::before { background: #15689B; }
                    .nf-consult-btn {
                        display: inline-flex;
                        align-items: center;
                        gap: 8px;
                        background: #B8F4B6;
                        color: #687569;
                        font-size: 15px;
                        font-weight: 700;
                        text-transform: uppercase;
                        text-decoration: none;
                        border-radius: 23px;
                        padding: 10px 20px;
                        line-height: 1;
                        transition: background .2s;
                    }
                    .nf-consult-btn:hover { background: #9de09b; color: #687569; }
                </style>

                <!-- ====== HERO ====== -->
                <div class="hero-section research_hero_section">
                    <div class="synoligo-img position-relative">
                        <?php
                        $hero_banner_background_image = get_field('hero_banner_background_image');
                        if ( !empty( $hero_banner_background_image ) ) : ?>
                            <img src="<?php echo esc_url( $hero_banner_background_image['url'] ); ?>" class="img-fluid" alt="<?php echo esc_attr( $hero_banner_background_image['alt'] ); ?>" />
                        <?php endif; ?>
                        <div class="synoligo-main-text position-absolute">
                            <div class="container d-lg-flex justify-content-end">
                                <div class="synoligo-main-text-inner">
                                    <h1 class="research-healthcare-h1-text"><?php echo wp_kses_post( get_field('hero_banner_title') ); ?></h1>
                                    <p class="py-2 research-healthcare-p-text"><?php echo wp_kses_post( get_field('hero_banner_description') ); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- ====== END HERO ====== -->

                <div id="content-wrapper">

                    <!-- ====== OVERVIEW ====== -->
                    <section id="oligo-overview" class="py-5 py-lg-6 bg-primary text-white text-center">
                        <div class="container">
                            <div class="mb-5">
                                <img src="https://synoligo.com/wp-content/uploads/2026/04/rare-disease-icon.png" alt="Overview" class="icon-img overview-icon">
                            </div>
                            <p class="lead mx-auto mb-5" style="max-width: 760px;">
                                Empowering innovators with fast, flexible, and highly customized oligonucleotide synthesis and screening for life-changing therapies.
                            </p>
                            <div class="mt-4">
                                <a href="#" class="nf-consult-btn">Learn More</a>
                            </div>
                        </div>
                    </section>

                    <!-- ====== THE URGENCY OF RARE DISEASE INNOVATION ====== -->
                    <section id="areas-we-serve" class="py-5 bg-white">
                        <div class="container">
                            <div class="row align-items-start g-5">
                                <div class="col-lg-5">
                                    <h3 class="display-6 fw-bold mb-4">The Urgency of Rare Disease Innovation</h3>
                                    <div class="mt-4 mb-6"><img src="https://synoligo.com/wp-content/uploads/2026/04/green-bar.png" class="green-bar" /></div>
                                    <p class="text-muted mb-4">
                                        More than 6,000-10,000 rare diseases have been identified, many with onset in childhood, leaving millions of families facing progressive,
                                        debilitating, and often life-threatening conditions. Advances in personalized N of 1 therapies, including patient specific antisense
                                        oligonucleotides (ASOs) designed for unique mutations, now make it possible to develop and deliver nucleic acid therapeutics (NATs) on
                                        clinically meaningful timelines for patients with ultra rare genetic variants.
                                        <br/><br/>
                                        As genomic sequencing uncovers a growing number of actionable mutations, the urgency to develop therapies continues to rise.
                                        Synoligo is proud to support this critical work, providing fast, precise oligo manufacturing and high throughput screening
                                        to help turn discoveries into potential therapies without delay.
                                    </p>
                                    <div class="border-4 border-primary border-start ps-3"></div>
                                </div>
                                <div class="col-lg-7">
                                    <img class="img-fluid" style="max-height: 800px;" src="https://synoligo.com/wp-content/uploads/2026/04/innovation-graphic.png" alt="Rare Disease Innovation" />
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- ====== REAL-WORLD IMPACT ====== -->
                    <!-- <section class="py-5 bg-white">
                        <div class="container">
                            <div class="row align-items-start g-5">
                                <div class="col-lg-5">
                                    <img class="img-fluid" style="max-height: 397px;" src="https://synoligo.com/wp-content/uploads/2026/04/real-world-impact.png" alt="Rare Disease Innovation" />
                                </div>
                                <div class="col-lg-7" style="max-width: 515px;">
                                    <h3 class="display-6 fw-bold mb-4">Real-World Impact: A Story of Hope</h3>
                                    <div class="mt-4 mb-6"><img src="https://synoligo.com/wp-content/uploads/2026/04/green-bar.png" class="green-bar" /></div>
                                    <p class="text-muted mb-4">
                                        We are currently supporting a therapeutic program for an infant with a debilitating rare genetic condition.
                                        As this treatment progresses toward dosing, we will share more about the scientific collaboration and the family's
                                        extraordinary determination in hopes of inspiring others to pursue personalized therapies.
                                    </p>
                                    <div class="border-4 border-primary border-start ps-3"></div>
                                </div>
                            </div>
                        </div>
                    </section> -->

                    <!-- ====== HOW SYNOLIGO SUPPORTS RARE DISEASE THERAPEUTICS ====== -->
                    <section id="lead-candidates" class="py-5 py-lg-6 text-white">
                        <div class="container">

                            <div class="d-flex justify-content-center align-items-center text-center gap-5 mb-4 mt-4">
                                <img src="https://synoligo.com/wp-content/uploads/2026/04/rare-disease-support-icon.png" alt="Rare Disease Support">
                            </div>

                            <div class="rare-disease-support-header text-center mb-5">
                                <h2 class="display-6 fw-bold text-center mb-5 rare-support-title">
                                    How Synoligo Supports Rare Disease Therapeutics
                                </h2>
                                <p class="lead mx-auto">
                                    At Synoligo, we partner closely with rare&#8209;disease innovators from academic researchers to biotech startups and clinical teams providing:
                                </p>
                            </div>

                            <!-- Item 1 -->
                            <div class="rds-item mb-4" style="margin-top: 6rem;">
                                <div class="rds-item__header">
                                    <img src="https://synoligo.com/wp-content/uploads/2026/04/rare-checkmark.png" width="34" height="29" alt="">
                                    <h3 class="rds-item__title">Rapid Custom Oligo Synthesis</h3>
                                </div>
                                <ul class="rds-item__list">
                                    <li class="rds-item__bullet">Highly modified oligos, including ASOs, PMOs, siRNA, saRNA, and gRNA</li>
                                    <li class="rds-item__bullet">Ultra-fast turnaround and flexible scales for preclinical needs</li>
                                    <li class="rds-item__bullet">700+ available modifications for therapeutic optimization</li>
                                </ul>
                            </div>

                            <div class="rds-item mb-4"><div class="rds-item__divider"></div></div>

                            <!-- Item 2 -->
                            <div class="rds-item mb-4">
                                <div class="rds-item__header">
                                    <img src="https://synoligo.com/wp-content/uploads/2026/04/rare-checkmark.png" width="34" height="29" alt="">
                                    <h3 class="rds-item__title">High-Throughput Screening for Therapeutic Candidates</h3>
                                </div>
                                <ul class="rds-item__list">
                                    <li class="rds-item__bullet">Our state-of-the-art screening lab adjacent to our synthesis facility</li>
                                    <li class="rds-item__bullet">Automation-driven evaluation of potency, selectivity and toxicity</li>
                                    <li class="rds-item__bullet rds-item__bullet--sub">Working with iPSC models</li>
                                    <li class="rds-item__bullet">Fast data delivery to accelerate go/no-go decisions</li>
                                </ul>
                            </div>

                            <div class="rds-item mb-4"><div class="rds-item__divider"></div></div>

                            <!-- Item 3 -->
                            <div class="rds-item mb-4">
                                <div class="rds-item__header">
                                    <img src="https://synoligo.com/wp-content/uploads/2026/04/rare-checkmark.png" width="34" height="29" alt="">
                                    <h3 class="rds-item__title">End-to-End Support for Accelerated Timelines</h3>
                                </div>
                                <ul class="rds-item__list">
                                    <li class="rds-item__bullet">Close scientific collaboration</li>
                                    <li class="rds-item__bullet">Scalability from early discovery to preclinical studies</li>
                                    <li class="rds-item__bullet">Expertise in complex and 'non-standard' modified oligos</li>
                                </ul>
                            </div>

                        </div>
                    </section>

                    <!-- ====== ADVANCING RARE DISEASE ====== -->
                    <section id="advancing-rare-disease" class="py-5 bg-white">
                        <div class="container">
                            <div class="row align-items-start g-5">
                                <div class="col-lg-5">
                                    <img class="img-fluid" style="max-height: 385px;" src="https://synoligo.com/wp-content/uploads/2026/04/rare-disease-advancing.png" alt="Rare Disease Advancing" />
                                </div>
                                <div class="col-lg-7">
                                    <h3 class="display-6 fw-bold mb-4 rare-disease-advancing-title">Advancing rare disease therapies requires speed, precision, and unwavering commitment.</h3>
                                    <div class="mt-4 mb-6"><img src="https://synoligo.com/wp-content/uploads/2026/04/green-bar.png" class="green-bar" /></div>
                                    <p class="rare-disease-advancing-sub mb-4">
                                        We are here to be your scientific partner every step of the way.
                                    </p>
                                    <a href="https://calendly.com/xibo-li" target="_blank" rel="noopener noreferrer" class="nf-consult-btn">
                                        <img src="https://synoligo.com/wp-content/uploads/2026/04/consult-icon.png" width="22" height="24" alt="">
                                        Schedule A Meeting
                                    </a>
                                    <div class="border-4 border-primary border-start ps-3"></div>
                                </div>
                            </div>
                        </div>
                    </section>

                </div><!-- /#content-wrapper -->

            </div><!-- /.entry-content -->
        </main><!-- /#main -->
    </div><!-- /#primary -->
</div><!-- /#content -->

<?php get_footer(); ?>
