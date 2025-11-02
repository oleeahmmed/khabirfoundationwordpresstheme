<?php
// Template for displaying archive of Volunteers

get_header(); ?>

<?php 
// Assume $volunteers is an array of volunteer data fetched from a database or API
$volunteers = [
    [
        'name' => 'Dorothy M. Nickell',
        'image' => get_template_directory_uri() . '/assets/images/volunteer/09.jpg',
        'role' => 'Volunteer',
        'social' => [
            'google' => '#',
            'dribbble' => '#',
            'vimeo' => '#',
            'pinterest' => '#',
        ]
    ],
    [
        'name' => 'Billie R. Courtney',
        'image' => get_template_directory_uri() . '/assets/images/volunteer/10.jpg',
        'role' => 'Volunteer',
        'social' => [
            'google' => '#',
            'dribbble' => '#',
            'vimeo' => '#',
            'pinterest' => '#',
        ]
    ],
    // Add more volunteers as needed...
];
?>




<section class="volunteer-section padding-bottom padding-top">
    <div class="container">
        <div class="row mb-30-none justify-content-center">
            <?php
            // Custom Query to fetch 'volunteer' posts
            $args = array(
                'post_type' => 'volunteer',
                'posts_per_page' => -1, // Change the number to limit posts
            );
            $volunteer_query = new WP_Query($args);

            // Loop through the posts
            if ($volunteer_query->have_posts()) :
                while ($volunteer_query->have_posts()) : $volunteer_query->the_post(); ?>
                    <div class="col-lg-6">
                        <div class="volunteer-item">
                            <div class="volunteer-inner">
                                <div class="volunteer-thumb">
                                    <div class="thumb-inner">
                                        <a href="#">
                                            <?php if (has_post_thumbnail()) : ?>
                                                <?php the_post_thumbnail('medium'); ?>
                                            <?php else : ?>
                                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/volunteer/default.jpg" alt="volunteer">
                                            <?php endif; ?>
                                        </a>
                                    </div>
                                </div>
                                <div class="volunteer-content">
                                    <h6 class="title"><a href="#"><?php the_title(); ?></a></h6>
                                    <span class="info">Volunteer</span>
                                    <p><?php the_excerpt(); ?></p>
                                    <ul class="volunteer-social">
                                        <!-- Example social links, you can fetch from custom fields if added -->
                                        <li>
                                            <a href="#" class="facebook"><i class="fab fa-facebook-f"></i></a>
                                        </li>
                                        <li>
                                            <a href="#" class="twitter"><i class="fab fa-twitter"></i></a>
                                        </li>
                                        <li>
                                            <a href="#" class="pinterest"><i class="fab fa-pinterest-p"></i></a>
                                        </li>
                                        <li>
                                            <a href="#" class="vimeo"><i class="fab fa-vimeo-v"></i></a>
                                        </li>
                                        <li>
                                            <a href="#" class="behance"><i class="fab fa-behance"></i></a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php
                endwhile;
                wp_reset_postdata();
            else : ?>
                <p>No volunteers found.</p>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php get_footer(); ?>
