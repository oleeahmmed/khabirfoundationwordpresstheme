<!-- sidebar.php -->

<aside>
	



	
    <!-- Add your sidebar widgets here -->
<div class="widget widget-search">
    <div class="widget-body">
        <!-- WordPress search form -->
        <form role="search" method="get" id="searchform" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
            <input type="text" name="s" id="s" placeholder="Search Here" value="<?php echo get_search_query(); ?>">
            <button type="submit" id="searchsubmit">
                <i class="fas fa-search"></i>
            </button>
        </form>
    </div>
</div>

	
	<div class="widget widget-post">
    <div class="widget-header">
        <h5 class="title">Most Popular Posts</h5>
    </div>
    <div class="widget-body">
        <ul>
            <?php
            // Query popular posts based on post views or any custom field
            $popular_posts_args = array(
                'posts_per_page' => 4, // Number of posts to display
                'meta_key' => 'post_views_count', // Assuming this meta key stores post views
                'orderby' => 'meta_value_num',
                'order' => 'DESC',
                'post_status' => 'publish'
            );
            
            $popular_posts = new WP_Query($popular_posts_args);
            
            if ($popular_posts->have_posts()) :
                while ($popular_posts->have_posts()) : $popular_posts->the_post();
            ?>
                <li>
                    <div class="thumb">
                        <a href="<?php the_permalink(); ?>">
                            <?php if (has_post_thumbnail()) : ?>
                                <img src="<?php the_post_thumbnail_url('thumbnail'); ?>" alt="<?php the_title(); ?>" style="width: 100px; height: 100px;">
                            <?php else : ?>
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/default-thumb.jpg" alt="default-thumb" style="width: 100px; height: 100px;">
                            <?php endif; ?>
                        </a>
                    </div>
                    <div class="content">
                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        <span><?php echo get_the_date(); ?></span>
                    </div>
                </li>
            <?php
                endwhile;
                wp_reset_postdata();
            else :
                echo '<li>No popular posts found</li>';
            endif;
            ?>
        </ul>
    </div>
</div>

</aside>
