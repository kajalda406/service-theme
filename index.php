<?php get_header(); ?>

<section class="default-page">

    <div class="container">

        <?php if(have_posts()) : ?>

            <?php while(have_posts()) : the_post(); ?>

                <h2><?php the_title(); ?></h2>

                <?php the_content(); ?>

            <?php endwhile; ?>

        <?php endif; ?>

    </div>

</section>

<?php get_footer(); ?>