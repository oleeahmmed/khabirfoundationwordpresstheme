<?php get_header(); ?>

<!-- Include Banner -->


<!-- Blog Section Starts Here -->
<div class="blog-section padding-top padding-bottom">
    <div class="container">
        <div class="row mb-30-none justify-content-center">
            <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
                <div class="col-xl-4 col-md-6">
                    <div class="post-item">
                        <div class="post-thumb">
                            <a href="<?php the_permalink(); ?>">
                                <?php if ( has_post_thumbnail() ) : ?>
                                    <?php the_post_thumbnail( 'medium', array( 'alt' => get_the_title() ) ); ?>
                                <?php else : ?>
                                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/blog/blog01.jpg" alt="default image">
                                <?php endif; ?>
                            </a>
                        </div>
                        <div class="post-content">
                            <div class="post-top">
                                <h4 class="title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
                                <div class="post-meta cate">
                                    <a href="#"><i class="far fa-calendar"></i> <?php echo get_the_date(); ?></a>
                                    <a href="#"><i class="fas fa-user"></i> <?php the_author(); ?></a>
                                </div>




                                <p><?php echo substr( get_the_content(), 0, 150 ); ?>...</p>

                            </div>
                            <div class="post-bottom">
                                <a href="<?php the_permalink(); ?>" class="read">Read More</a>
                                <a href="#" class="comments"><i class="far fa-comments"></i> <span class="comment-number"><?php comments_number( '0', '1', '%' ); ?></span></a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; else : ?>
                <div class="col-12">
                    <p><?php esc_html_e( 'No posts found.', 'your-text-domain' ); ?></p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Pagination -->
        <ul class="default-pagination">
            <li><?php previous_posts_link('<i class="fas fa-angle-left"></i>'); ?></li>
            <li><?php next_posts_link('<i class="fas fa-angle-right"></i>'); ?></li>
        </ul>
    </div>
</div>
<!-- Blog Section Ends Here -->

<?php get_footer(); ?>
