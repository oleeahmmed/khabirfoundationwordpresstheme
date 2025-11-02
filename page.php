<?php
// Include header.php file
get_header();
?>


<!-- ==========Blog Section Starts Here========== -->
<div class="blog-section padding-top padding-bottom">
    <div class="container">
        <div class="row mb--50 justify-content-center">
            <div class="col-lg-8 mb-50">
                <article class="blog-article">
                    <?php
                    // Custom Query for Blog Posts
                    $blog_args = array(
                        'post_type' => 'post', // Change to your custom post type if needed
                        'posts_per_page' => 4, // Number of posts to display
                    );
                    $blog_query = new WP_Query($blog_args);

                    if ($blog_query->have_posts()) :
                        while ($blog_query->have_posts()) : $blog_query->the_post();
                    ?>
                            <div class="post-item post-classic">
                                <div class="post-thumb">
                                    <a href="<?php the_permalink(); ?>"><?php the_post_thumbnail('medium'); // Display featured image ?></a>
                                </div>
                                <div class="post-content">
                                    <div class="post-top">
                                        <h3 class="title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                                        <ul class="meta-post">
                                            <li>
                                                <a href="#"><i class="far fa-user"></i> <?php the_author(); ?></a>
                                            </li>
                                            <li>
                                                <a href="#"><i class="far fa-heart"></i><?php echo get_post_likes(get_the_ID()); // Updated line ?></a>
                                            </li>
                                            <li>
                                                <a href="#"><i class="far fa-comments"></i><?php comments_number('0 Comments', '1 Comment', '% Comments'); ?></a>
                                            </li>
                                        </ul>
                                        <p><?php the_excerpt(); // Display a short summary ?></p>
                                        <a href="<?php the_permalink(); ?>" class="custom-button"><span>read more</span></a>
                                    </div>
                                </div>
                            </div>
                    <?php
                        endwhile;
                        wp_reset_postdata(); // Reset the query
                    else :
                        echo '<p>' . esc_html__('No blog posts found.', 'your-text-domain') . '</p>';
                    endif;
                    ?>
                </article>
                <ul class="default-pagination">
                    <li>
                        <?php previous_posts_link('<i class="fas fa-angle-left"></i>'); ?>
                    </li>
                    <li>
                        <?php echo paginate_links(); // Display pagination links ?>
                    </li>
                    <li>
                        <?php next_posts_link('<i class="fas fa-angle-right"></i>'); ?>
                    </li>
                </ul>
            </div>
            <div class="col-lg-4 col-sm-8 mb-50">
                <aside>
                    <!-- Add any sidebar content here -->
                </aside>
            </div>
        </div>
    </div>
</div>
<!-- ==========Blog Section Ends Here========== -->

<?php
// Include footer.php file
get_footer();
?>
