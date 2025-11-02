<?php 


get_header(); ?>

<!-- Include banner -->
<?php  get_template_part('banner');?>  


<section class="speaker-single-section padding-top padding-bottom">
    <div class="container">
        <div class="volunteer-wrapper">
            <div class="volunteer-single-top">
                <div class="volunteer-single-item d-flex flex-wrap justify-content-between">
                    <div class="volunteer-single-thumb">
                        <?php
                        // Get the featured image of the volunteer
                        if (has_post_thumbnail()) {
                            the_post_thumbnail('full', ['alt' => get_the_title()]);
                        }
                        ?>
                    </div>
                    <div class="volunteer-single-content">
                        <h4 class="title"><?php the_title(); ?></h4>
                        <p><?php echo esc_html(get_post_meta(get_the_ID(), '_volunteer_job_title', true)); ?></p>
                        <p class="header-p"><?php echo esc_html(get_post_meta(get_the_ID(), '_volunteer_description', true)); ?></p>
                        <h6 class="subtitle">Personal Statement</h6>
                        <p class="header-p"><?php echo esc_html(get_post_meta(get_the_ID(), '_volunteer_personal_statement', true)); ?></p>
                        <ul>
                            <li class="d-flex flex-wrap justify-content-start">
                                <span class="list-name">Address</span>
                                <span class="list-attr"><?php echo esc_html(get_post_meta(get_the_ID(), '_volunteer_address', true)); ?></span>
                            </li>
                            <li class="d-flex flex-wrap justify-content-start">
                                <span class="list-name">Email</span>
                                <span class="list-attr"><?php echo esc_html(get_post_meta(get_the_ID(), '_volunteer_email', true)); ?></span>
                            </li>
                            <li class="d-flex flex-wrap justify-content-start">
                                <span class="list-name">Phone</span>
                                <span class="list-attr"><?php echo esc_html(get_post_meta(get_the_ID(), '_volunteer_phone', true)); ?></span>
                            </li>
                            <li class="d-flex flex-wrap justify-content-start">
                                <span class="list-name">Website</span>
                                <span class="list-attr"><?php echo esc_url(get_post_meta(get_the_ID(), '_volunteer_website', true)); ?></span>
                            </li>
                            <li class="d-flex flex-wrap justify-content-start">
                                <span class="list-name">Interview</span>
                                <span class="list-attr"><a href="<?php echo esc_url(get_post_meta(get_the_ID(), '_volunteer_interview', true)); ?>">Read The Interview</a></span>
                            </li>
                            <li class="d-flex flex-wrap justify-content-start">
                                <span class="list-name">Follow Us</span>
                                <ul class="list-attr d-flex flex-wrap justify-content-start">
                                    <li><a class="twitter" href="<?php echo esc_url(get_post_meta(get_the_ID(), '_volunteer_facebook', true)); ?>"><i class="fab fa-twitter"></i></a></li>
                                    <li><a class="instagram" href="<?php echo esc_url(get_post_meta(get_the_ID(), '_volunteer_instagram', true)); ?>"><i class="fab fa-instagram"></i></a></li>
                                    <li><a class="basketball" href="<?php echo esc_url(get_post_meta(get_the_ID(), '_volunteer_basketball', true)); ?>"><i class="fas fa-basketball-ball"></i></a></li>
                                    <li><a class="vimeo" href="<?php echo esc_url(get_post_meta(get_the_ID(), '_volunteer_vimeo', true)); ?>"><i class="fab fa-vimeo-v"></i></a></li>
                                    <li><a class="beahnce" href="<?php echo esc_url(get_post_meta(get_the_ID(), '_volunteer_behance', true)); ?>"><i class="fab fa-behance"></i></a></li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>


        </div>
    </div>
</section>

<?php get_footer(); ?>