<?php
/**
 * The template for displaying all single posts (Growth Journal articles).
 */
get_header(); ?>

<main class="bg-white pt-32 pb-24">
    <?php while ( have_posts() ) : the_post();
        $csic_legal         = csic_is_legal_reading_context();
        $csic_is_legal_post = has_category( 'legal-csic' );
    ?>
        <?php if ( $csic_legal ) : ?><div class="csic-legal-layout"><div class="csic-legal-main"><?php endif; ?>
        <article class="post-article <?php echo $csic_legal ? '' : 'max-w-4xl mx-auto px-6'; ?>">
            <!-- ARTICLE TITLE & METADATA -->
            <header class="text-center mb-12">
                <div class="flex justify-center items-center gap-2 mb-4">
                    <span class="text-[9px] font-black uppercase tracking-[0.2em] text-blue-600">
                        <?php echo get_the_date('F d, Y'); ?>
                    </span>
                    <span class="text-slate-300">•</span>
                    <span class="text-[9px] font-black uppercase tracking-[0.2em] text-slate-400">
                        By <?php the_author(); ?>
                    </span>
                </div>
                <h1 class="text-3xl md:text-4xl lg:text-5xl font-black text-slate-900 tracking-tight max-w-3xl mx-auto leading-tight">
                    <?php the_title(); ?>
                </h1>
            </header>

            <!-- FEATURED IMAGE -->
            <?php if ( has_post_thumbnail() ) : ?>
                <div class="rounded-3xl overflow-hidden shadow-2xl border border-slate-100 mb-12 max-h-[500px]">
                    <?php the_post_thumbnail('large', array('class' => 'w-full h-full object-cover')); ?>
                </div>
            <?php endif; ?>

            <!-- ARTICLE CONTENT -->
            <div class="prose prose-slate max-w-3xl mx-auto leading-relaxed text-[#272727] text-lg md:text-xl">
                <?php the_content(); ?>
            </div>

            <?php if ( $csic_is_legal_post ) :
                $csic_ga_bar_url = csic_get_georgia_bar_compliance_url();
                if ( $csic_ga_bar_url ) :
            ?>
                <!-- GEORGIA BAR ADVERTISING COMPLIANCE NOTICE (Legal category posts only) -->
                <div class="max-w-3xl mx-auto mt-4 mb-12 px-6 py-5 rounded-xl border-l-4 border-blue-600 bg-blue-50 text-sm text-slate-600 leading-relaxed">
                    <i class="fas fa-balance-scale text-blue-600 mr-2"></i>
                    This article is published by CSIC Services, a marketing partner to law firms, and is not
                    legal advice. Learn how we approach
                    <a href="<?php echo esc_url( $csic_ga_bar_url ); ?>" class="text-blue-600 font-bold hover:underline">Georgia Bar advertising compliance</a>
                    for our legal clients.
                </div>
            <?php
                endif;
            endif;
            ?>

            <!-- SHARING / FOOTER METADATA -->
            <footer class="max-w-3xl mx-auto border-t border-slate-100 pt-8 mt-12 flex justify-between items-center text-xs text-slate-400 font-bold uppercase tracking-widest">
                <span>Categorized under: <?php the_category(', '); ?></span>
                <span class="hover:text-blue-600 transition"><a href="<?php echo home_url('/blog'); ?>"><i class="fas fa-chevron-left mr-1"></i> Back to Journal</a></span>
            </footer>
        </article>
        <?php if ( $csic_legal ) : ?>
            </div><!-- .csic-legal-main -->
            <aside class="csic-legal-sidebar">
                <div class="csic-sidebar-card">
                    <h4>Free Growth Audit</h4>
                    <a class="csic-sidebar-cta" href="https://csicservices.com/get-audit/">Get Your Free Growth Audit</a>
                </div>
                <?php if ( $csic_is_legal_post ) : ?>
                <?php echo do_shortcode( '[csic_products_block style="compact"]' ); ?>
                <?php endif; ?>
                <?php
                $csic_post_categories  = get_the_category();
                $csic_related_category = ! empty( $csic_post_categories ) ? $csic_post_categories[0]->slug : 'legal-csic';
                $csic_related           = csic_legal_reading_related_posts( 4, $csic_related_category );
                if ( $csic_related ) :
                ?>
                <div class="csic-sidebar-card">
                    <h4>Related Articles</h4>
                    <ul>
                        <?php foreach ( $csic_related as $csic_rp ) : ?>
                        <li><a href="<?php echo esc_url( get_permalink( $csic_rp ) ); ?>"><?php echo esc_html( get_the_title( $csic_rp ) ); ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>
            </aside>
        </div><!-- .csic-legal-layout -->
        <?php endif; ?>
    <?php endwhile; ?>

    <!-- INTEGRATED CALL-TO-ACTION (FREE GROWTH AUDIT FOR Informational Traffic) -->
    <section class="mt-24 py-24 bg-slate-900 text-white text-center">
        <div class="max-w-3xl mx-auto px-6">
            <span class="inline-flex items-center px-2 py-1 rounded bg-blue-500/20 text-blue-400 text-[10px] font-black uppercase tracking-widest mb-4">
                Organic Growth & Performance
            </span>
            <h2 class="text-3xl md:text-4xl font-extrabold mb-6 uppercase tracking-tighter leading-tight">
               <span class="text-white-force">Secure Your</span> <br><span class="text-blue-500">Growth Audit</span>
            </h2>
            <p class="text-slate-sharp mb-12 max-w-lg mx-auto">Convert informational reading into transactional pipeline. Secure a 5-minute technical teardown of your competitor's gaps.</p>
            
            <div class="bg-white rounded-3xl shadow-2xl p-6 md:p-10 audit-form-container text-left border border-slate-800">
                <?php
                // The buyer's-guide post uses a trimmed URL+Email-only copy of this form (#6296);
                // every other post keeps the full form (#5477) with the Name field.
                $csic_audit_form_id = ( 6093 === get_the_ID() ) ? 6296 : 5477;
                echo do_shortcode( '[wpforms id="' . $csic_audit_form_id . '"]' );
                ?>
            </div>
            <p class="mt-8 text-[10px] text-slate-500 uppercase font-black tracking-[0.3em]">Restricted to One Partnership Per City</p>
        </div>
    </section>
</main>

<?php get_footer(); ?>