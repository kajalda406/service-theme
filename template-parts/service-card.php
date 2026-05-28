<?php
/**
 * Service Card Partial
 */

// ACF Fields
$price          = get_field( 'service_price' );
$duration       = get_field( 'service_duration' );
$custom_content = get_field( 'service_custom_content' );

// Content: custom_content overrides default post content
$display_content = ! empty( $custom_content )
    ? $custom_content
    : get_the_excerpt();

// Thumbnail
$thumbnail_url = get_the_post_thumbnail_url( get_the_ID(), 'large' );

// Categories
$terms = get_the_terms( get_the_ID(), 'service-category' );
?>

<article class="service-card" id="service-<?php the_ID(); ?>">

    <!-- ── Thumbnail ── -->
    <div class="service-card__image-wrap">
        <?php if ( $thumbnail_url ) : ?>
            <img
                src="<?php echo esc_url( $thumbnail_url ); ?>"
                alt="<?php the_title_attribute(); ?>"
                class="service-card__image"
                loading="lazy"
            />
        <?php else : ?>
            <!-- Placeholder -->
            <div class="service-card__image service-card__image--placeholder">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <rect x="3" y="3" width="18" height="18" rx="2"/>
                    <circle cx="8.5" cy="8.5" r="1.5"/>
                    <path d="m21 15-5-5L5 21"/>
                </svg>
            </div>
        <?php endif; ?>

        <!-- Hover Overlay -->
        <div class="service-card__overlay">
            <a href="<?php the_permalink(); ?>" class="service-card__overlay-btn" aria-label="View <?php the_title_attribute(); ?>">
                View Details
            </a>
        </div>

        <!-- Category Badge -->
        <?php if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) : ?>
            <span class="service-card__badge">
                <?php echo esc_html( $terms[0]->name ); ?>
            </span>
        <?php endif; ?>
    </div><!-- /.service-card__image-wrap -->

    <!-- ── Content ── -->
    <div class="service-card__body">

        <h3 class="service-card__title">
            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
        </h3>

        <?php if ( $display_content ) : ?>
            <div class="service-card__excerpt">
                <?php echo wp_kses_post( wp_trim_words( strip_tags( $display_content ), 20, '…' ) ); ?>
            </div>
        <?php endif; ?>

        <!-- Meta: Price + Duration -->
        <?php if ( $price || $duration ) : ?>
            <div class="service-card__meta">
                <?php if ( $price ) : ?>
                    <span class="service-card__price">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                        <?php echo esc_html( $price ); ?>
                    </span>
                <?php endif; ?>
                <?php if ( $duration ) : ?>
                    <span class="service-card__duration">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        <?php echo esc_html( $duration ); ?>
                    </span>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <a href="<?php the_permalink(); ?>" class="service-card__link">
            Learn More
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
        </a>

    </div><!-- /.service-card__body -->

</article><!-- /.service-card -->
