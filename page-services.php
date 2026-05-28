<?php
/**
 * Template Name: Services Listing Page
 */

get_header(); ?>

<main class="services-page">

    <!-- PAGE HEADER -->
    <section class="services-hero">
        <div class="container">
            <h1 class="services-hero__title"><?php the_title(); ?></h1>
            <?php if ( get_the_excerpt() ) : ?>
                <p class="services-hero__subtitle"><?php the_excerpt(); ?></p>
            <?php endif; ?>
        </div>
    </section>

    <!-- CATEGORY FILTER TABS -->
    <section class="services-filter">
        <div class="container">
            <ul class="filter-tabs" role="tablist">

                <!-- All tab -->
                <li>
                    <button
                        class="filter-tab filter-tab--active"
                        data-category="all"
                        role="tab"
                        aria-selected="true"
                    >
                        All Services
                    </button>
                </li>

                <?php
                $categories = get_service_categories();

                if ( ! is_wp_error( $categories ) && ! empty( $categories ) ) :
                    foreach ( $categories as $cat ) : ?>
                        <li>
                            <button
                                class="filter-tab"
                                data-category="<?php echo esc_attr( $cat->slug ); ?>"
                                role="tab"
                                aria-selected="false"
                            >
                                <?php echo esc_html( $cat->name ); ?>
                            </button>
                        </li>
                    <?php endforeach;
                endif; ?>

            </ul>
            
            <div class="filter-line"></div>
        </div>
    </section>

    <!-- SERVICES GRID -->
    <section class="services-grid-section">
        <div class="container">

            <div class="services-grid" id="services-grid">
                <?php
                
                $initial_args = array(
                    'post_type'      => 'services',
                    'post_status'    => 'publish',
                    'posts_per_page' => 6,
                    'paged'          => 1,
                    'orderby'        => 'menu_order date',
                    'order'          => 'ASC',
                );

                $initial_query = new WP_Query( $initial_args );

                if ( $initial_query->have_posts() ) :
                    while ( $initial_query->have_posts() ) :
                        $initial_query->the_post();
                        get_template_part( 'template-parts/service', 'card' );
                    endwhile;
                    wp_reset_postdata();
                else : ?>
                    <p class="services-empty">No services found.</p>
                <?php endif; ?>
            </div><!-- /.services-grid -->

            <!-- No results message -->
            <p class="services-no-results" id="services-no-results" style="display:none;">
                No services found in this category.
            </p>

            <!-- Load More Button -->
            <div class="services-load-more-wrap" id="load-more-wrap">
                <button
                    class="btn-load-more"
                    id="load-more-btn"
                    data-page="1"
                    data-category="all"
                    data-max="<?php
                        $count_query = new WP_Query( array(
                            'post_type'      => 'services',
                            'posts_per_page' => 6,
                        ) );
                        echo esc_attr( $count_query->max_num_pages );
                        wp_reset_postdata();
                    ?>"
                >
                    <span class="btn-load-more__text">Load More Services</span>
                    <span class="btn-load-more__spinner" aria-hidden="true"></span>
                </button>
            </div>

        </div><!-- /.container -->
    </section>

</main><!-- /.services-page -->

<?php get_footer(); ?>