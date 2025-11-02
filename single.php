<?php
// Include header.php file
get_header();
?>

<?php
// Include the banner section
get_template_part('banner'); 
?>

<!-- ==========Blog Section Starts Here========== -->
<div class="blog-section padding-top padding-bottom">
    <div class="container">
        <div class="row mb--50 justify-content-center">
            <div class="col-lg-8 mb-50">
                <div class="class-single-item mb-30">
                    <div class="class-single-inner">

                        <!-- Dynamically load the featured image -->
                        <div class="class-single-thumb">
                            <?php if (has_post_thumbnail()) : ?>
                                <?php the_post_thumbnail('full', ['class' => 'img-fluid']); ?>
                            <?php else : ?>
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/blog/blog01.jpg" alt="default image">
                                                            <?php endif; ?>
                        </div>

                        <!-- Blog Post Content -->
                        <div class="class-single-content">
                            <!-- Dynamically load the post title -->
                            <h3 class="mb-3"><?php the_title(); ?></h3>

                            <!-- Meta Information -->
                            <ul class="meta-post">
                                <li><i class="far fa-user"></i> <?php the_author(); ?></li>
                                <li><i class="far fa-heart"></i> <?php echo get_post_meta(get_the_ID(), 'likes', true); ?> Likes</li>
                                <li><i class="far fa-comments"></i> <?php comments_number('No Comments', '1 Comment', '% Comments'); ?></li>
                            </ul>

                            <!-- Dynamically load the post content -->
                            <p>
                                <?php the_content(); ?>
                            </p>
                        </div>

                    </div>
                </div>

                <!-- Include the comment form section -->
                <?php comments_template(); ?>

            </div>

            <div class="col-lg-4 col-sm-8 mb-50">
                <!-- Include the sidebar section -->
                <?php get_sidebar(); ?>
            </div>
        </div>
    </div>
</div>
<!-- ==========Blog Section Ends Here========== -->


<?php
// Include footer.php file
get_footer();
?>
