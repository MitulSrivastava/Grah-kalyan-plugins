<?php get_header(); ?>

<?php
$post_slug = get_post_field('post_name', get_post());
$fallback_image = get_template_directory_uri() . "/assets/images/" . $post_slug . "-bg.png";
$featured_img = get_the_post_thumbnail_url(get_the_ID(), 'full');
$hero_img = $featured_img ? $featured_img : $fallback_image;
?>

<main class="page-content" style="background: #000; min-height: 100vh;">
    <div class="detail-hero"
        style="background-image: url('<?php echo esc_url($hero_img); ?>'); background-size: cover; background-position: center; height: 60vh; position: relative;">
        <div
            style="position: absolute; bottom: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(to top, #000 0%, transparent 100%);">
        </div>
    </div>
    <div class="detail-content"
        style="padding: 4rem 10%; max-width: 1000px; margin: -10vh auto 0; position: relative; z-index: 10;">
        <?php
        while (have_posts()):
            the_post();
            ?>
            <h2><?php the_title(); ?></h2>
            <div class="entry-content">
                <?php the_content(); ?>
            </div>
            <?php
        endwhile;
        ?>
    </div>
</main>

<style>
    /* Adjust body for subpages */
    body.page {
        overflow: auto;
    }

    .navbar {
        background: rgba(0, 0, 0, 0.5);
    }
</style>

<?php get_footer(); ?>