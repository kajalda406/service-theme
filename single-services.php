<?php
/**
 * Single Service Detail Page
 */

get_header();

// ACF Fields
$price          = get_field( 'service_price' );
$duration       = get_field( 'service_duration' );
$custom_content = get_field( 'service_custom_content' );

// Display content: custom_content overrides default editor
$display_content = ! empty( $custom_content ) ? $custom_content : get_the_content();

// Featured image
$thumbnail_url  = get_the_post_thumbnail_url( get_the_ID(), 'full' );
$thumbnail_alt  = get_post_meta( get_post_thumbnail_id(), '_wp_attachment_image_alt', true );

// Categories
$terms = get_the_terms( get_the_ID(), 'service-category' );

// Related services (same category, exclude current)
$related_args = array(
    'post_type'      => 'services',
    'posts_per_page' => 3,
    'post__not_in'   => array( get_the_ID() ),
    'orderby'        => 'rand',
);
if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) {
    $related_args['tax_query'] = array(
        array(
            'taxonomy' => 'service-category',
            'field'    => 'term_id',
            'terms'    => wp_list_pluck( $terms, 'term_id' ),
        ),
    );
}
$related_query = new WP_Query( $related_args );
?>

<main class="service-single" id="service-single-top">

    <!-- BREADCRUMB -->
    <div class="service-single__breadcrumb">
        <div class="container">
            <nav aria-label="Breadcrumb">
                <ol class="breadcrumb-list">
                    <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
                    <li aria-hidden="true"><span class="breadcrumb-sep">&#8250;</span></li>
                    <li><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Services</a></li>
                    <?php if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) : ?>
                        <li aria-hidden="true"><span class="breadcrumb-sep">&#8250;</span></li>
                        <li>
                            <a href="<?php echo esc_url( get_term_link( $terms[0] ) ); ?>">
                                <?php echo esc_html( $terms[0]->name ); ?>
                            </a>
                        </li>
                    <?php endif; ?>
                    <li aria-hidden="true"><span class="breadcrumb-sep">&#8250;</span></li>
                    <li aria-current="page"><?php the_title(); ?></li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- HERO — Featured Image + Title -->
    <section class="service-single__hero">
        <?php if ( $thumbnail_url ) : ?>
            <div class="service-single__hero-image-wrap">
                <img
                    src="<?php echo esc_url( $thumbnail_url ); ?>"
                    alt="<?php echo esc_attr( $thumbnail_alt ?: get_the_title() ); ?>"
                    class="service-single__hero-image"
                />
                <div class="service-single__hero-overlay"></div>
            </div>
        <?php else : ?>
            <div class="service-single__hero-image-wrap service-single__hero-image-wrap--no-image"></div>
        <?php endif; ?>

        <div class="service-single__hero-content container">

            <!-- Category badges -->
            <?php if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) : ?>
                <div class="service-single__categories">
                    <?php foreach ( $terms as $term ) : ?>
                        <a
                            href="<?php echo esc_url( get_term_link( $term ) ); ?>"
                            class="service-single__cat-badge"
                        >
                            <?php echo esc_html( $term->name ); ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <h1 class="service-single__title"><?php the_title(); ?></h1>

            <!-- Meta Pills -->
            <?php if ( $price || $duration ) : ?>
                <div class="service-single__meta-pills">
                    <?php if ( $price ) : ?>
                        <div class="meta-pill meta-pill--price">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                            <span class="meta-pill__label">Price</span>
                            <strong><?php echo esc_html( $price ); ?></strong>
                        </div>
                    <?php endif; ?>
                    <?php if ( $duration ) : ?>
                        <div class="meta-pill meta-pill--duration">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            <span class="meta-pill__label">Duration</span>
                            <strong><?php echo esc_html( $duration ); ?></strong>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

        </div>
    </section>

    <!-- MAIN CONTENT AREA -->
    <div class="service-single__layout container">

        <!-- ── Left: Main Content Column ── -->
        <article class="service-single__content-col">

            <?php if ( $display_content ) : ?>
                <div class="service-single__body service-content">
                    <?php echo apply_filters( 'the_content', $display_content ); ?>
                </div>
            <?php endif; ?>
        </article>

        <!-- ── Right: Sidebar ── -->
        <aside class="service-single__sidebar">

            <!-- Quick Info Card -->
            <div class="sidebar-card sidebar-card--info">
                <h3 class="sidebar-card__heading">Service Info</h3>

                <ul class="sidebar-info-list">
                    <?php if ( $price ) : ?>
                        <li class="sidebar-info-item">
                            <span class="sidebar-info-item__icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                            </span>
                            <div>
                                <span class="sidebar-info-item__label">Price</span>
                                <strong class="sidebar-info-item__value"><?php echo esc_html( $price ); ?></strong>
                            </div>
                        </li>
                    <?php endif; ?>

                    <?php if ( $duration ) : ?>
                        <li class="sidebar-info-item">
                            <span class="sidebar-info-item__icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            </span>
                            <div>
                                <span class="sidebar-info-item__label">Duration</span>
                                <strong class="sidebar-info-item__value"><?php echo esc_html( $duration ); ?></strong>
                            </div>
                        </li>
                    <?php endif; ?>

                    <?php if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) : ?>
                        <li class="sidebar-info-item">
                            <span class="sidebar-info-item__icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
                            </span>
                            <div>
                                <span class="sidebar-info-item__label">Category</span>
                                <strong class="sidebar-info-item__value">
                                    <?php echo esc_html( implode( ', ', wp_list_pluck( $terms, 'name' ) ) ); ?>
                                </strong>
                            </div>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>

            <!-- All Categories Widget -->
            <?php
            $all_cats = get_terms( array( 'taxonomy' => 'service-category', 'hide_empty' => true ) );
            if ( ! is_wp_error( $all_cats ) && ! empty( $all_cats ) ) : ?>
                <div class="sidebar-card sidebar-card--categories">
                    <h3 class="sidebar-card__heading">All Categories</h3>
                    <ul class="sidebar-cat-list">
                        <?php foreach ( $all_cats as $cat ) :
                            $is_active = ( ! is_wp_error( $terms ) && ! empty( $terms ) && in_array( $cat->term_id, wp_list_pluck( $terms, 'term_id' ) ) );
                        ?>
                            <li>
                                <a
                                    href="<?php echo esc_url( get_term_link( $cat ) ); ?>"
                                    class="sidebar-cat-link<?php echo $is_active ? ' sidebar-cat-link--active' : ''; ?>"
                                >
                                    <?php echo esc_html( $cat->name ); ?>
                                    <span class="sidebar-cat-count"><?php echo esc_html( $cat->count ); ?></span>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

        </aside><!-- /.service-single__sidebar -->

    </div><!-- /.service-single__layout -->

    <!-- RELATED SERVICES -->
    <?php if ( $related_query->have_posts() ) : ?>
        <section class="service-single__related">
            <div class="container">
                <h2 class="service-single__related-title">Related Services</h2>
                <div class="related-services-grid">
                    <?php while ( $related_query->have_posts() ) : $related_query->the_post();
                        $r_price    = get_field( 'service_price' );
                        $r_duration = get_field( 'service_duration' );
                        $r_thumb    = get_the_post_thumbnail_url( get_the_ID(), 'large' );
                        $r_terms    = get_the_terms( get_the_ID(), 'service-category' );
                    ?>
                        <article class="service-card service-card--related">
                            <div class="service-card__image-wrap">
                                <?php if ( $r_thumb ) : ?>
                                    <img src="<?php echo esc_url( $r_thumb ); ?>" alt="<?php the_title_attribute(); ?>" class="service-card__image" loading="lazy" />
                                <?php else : ?>
                                    <div class="service-card__image service-card__image--placeholder">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg>
                                    </div>
                                <?php endif; ?>
                                <div class="service-card__overlay">
                                    <a href="<?php the_permalink(); ?>" class="service-card__overlay-btn">View Details</a>
                                </div>
                                <?php if ( ! is_wp_error( $r_terms ) && ! empty( $r_terms ) ) : ?>
                                    <span class="service-card__badge"><?php echo esc_html( $r_terms[0]->name ); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="service-card__body">
                                <h3 class="service-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                                <div class="service-card__excerpt"><?php echo wp_kses_post( wp_trim_words( get_the_excerpt(), 15, '…' ) ); ?></div>
                                <?php if ( $r_price || $r_duration ) : ?>
                                    <div class="service-card__meta">
                                        <?php if ( $r_price ) : ?><span class="service-card__price"><?php echo esc_html( $r_price ); ?></span><?php endif; ?>
                                        <?php if ( $r_duration ) : ?><span class="service-card__duration"><?php echo esc_html( $r_duration ); ?></span><?php endif; ?>
                                    </div>
                                <?php endif; ?>
                                <a href="<?php the_permalink(); ?>" class="service-card__link">Learn More <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></a>
                            </div>
                        </article>
                    <?php endwhile; wp_reset_postdata(); ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

</main><!-- /.service-single -->

<?php get_footer(); ?>