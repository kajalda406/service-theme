<?php get_header(); ?>

<section class="error-page">

    <div class="container">

        <h1>404</h1>

        <p>Page not found.</p>

        <a href="<?php echo esc_url(home_url('/')); ?>">
            Go Home
        </a>

    </div>

</section>

<?php get_footer(); ?>