<!-- ==========Footer Section Starts Here========== -->
<footer>
    <div class="footer-top">
        <div class="ft-top">
            <div class="container">
                <div class="row no-gutters justify-content-center">
                    <div class="col-lg-4 col-sm-6 col-12">
                        <div class="ftt-item">
                            <div class="ftt-inner">
                                <div class="ftt-thumb">
                                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/footer/icon/01.png" alt="footer-icon">
                                </div>
                                <div class="ftt-content">

                                <?php
                                        // Retrieve the 'phone-number-top' option value
                                        $phone_number_top = isset($GLOBALS['olee']['phone-number-top']) ? $GLOBALS['olee']['phone-number-top'] : '';

                                        // Check if the phone number is not empty, otherwise show a default message
                                        if (!empty($phone_number_top)) {
                                            echo '<p class="mb-0">Phone Number : ' . esc_html($phone_number_top) . '</p>';
                                        } else {
                                            echo '<p class="mb-0">Phone Number : No phone number available</p>';
                                        }
                                        ?>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-6 col-12">
                        <div class="ftt-item">
                            <div class="ftt-inner">
                                <div class="ftt-thumb">
                                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/footer/icon/02.png" alt="footer-icon">
                                </div>
                                <div class="ftt-content">
                                <?php
                                        // Retrieve the 'email-address-top' option value
                                        $email_address_top = isset($GLOBALS['olee']['email-address-top']) ? $GLOBALS['olee']['email-address-top'] : '';

                                        // Check if the email address is not empty, otherwise show a default message
                                        if (!empty($email_address_top)) {
                                            echo '<p class="mb-0"> Email :  ' . esc_html($email_address_top) . '</p>';
                                        } else {
                                            echo '<p class="mb-0"> Email :  No email address available</p>';
                                        }
                                        ?> 
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-6 col-12">
                        <div class="ftt-item">
                            <div class="ftt-inner">
                                <div class="ftt-thumb">
                                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/footer/icon/03.png" alt="footer-icon">
                                </div>
                                <div class="ftt-content">
                                <?php
                                    // Retrieve the 'address-top' option value
                                    $address_top = isset($GLOBALS['olee']['address-top']) ? $GLOBALS['olee']['address-top'] : '';
                                        
                                        // Check if address is not empty, otherwise show a default message
                                        if (!empty($address_top)) {
                                            // Display the address from Redux if it's set
                                            echo '<p class="mb-0">' . esc_html($address_top) . '</p>';
                                        } else {
                                            // Display fallback content if the address is not set or is empty
                                            echo '<p class="mb-0">Address :No address available</p>';
                                        }
                                        ?>  
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="ft-bottom">
                        <div class="row">
                            <div class="col-lg-4 col-md-6">
                                <div class="footer-widget widget-about">
                                    <h5 class="title text-uppercase"><?php _e('About ' . get_bloginfo('name'), 'textdomain'); ?>
                                    </h5>
                                    <p>
                                    <?php _e(get_bloginfo('description'), 'textdomain'); ?>

                                    </p>
                                    <div class="ftb-map">
                                    <?php
                            // Retrieve the 'google_maps_iframe' option value
                            $google_maps_iframe = isset($GLOBALS['olee']['google_maps_iframe']) ? $GLOBALS['olee']['google_maps_iframe'] : '';

                            // Check if iframe is not empty
                            if (!empty($google_maps_iframe)) {
                                // Display the Google Maps iframe
                                echo '<div class="map-container">';
                                echo $google_maps_iframe; // Output the iframe code
                                echo '</div>';
                            } else {
                                // Display a default message if the iframe is not set or is empty
                                echo '<div class="map-container">';
                                echo '<p>No map available</p>'; // Default fallback content
                                echo '</div>';
                            }
                            ?>
                                                         
                                                        
                                                        </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6">
                                <div class="footer-widget widget-blog">
                                    <h5 class="title text-uppercase"><?php _e('Our Recent News', 'textdomain'); ?></h5>
											<ul class="footer-blog">
												<?php
												// Query for the latest 2 posts
												$latest_posts = new WP_Query( array(
													'posts_per_page' => 2, // Number of posts to display
													'post_status'    => 'publish', // Only show published posts
												));

												// Loop through the posts
												if ( $latest_posts->have_posts() ) :
													while ( $latest_posts->have_posts() ) : $latest_posts->the_post();
												?>
													<li>
														<div class="thumb">
															<!-- Post thumbnail -->
                												<a href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'footer-thumb' ); ?></a>
														</div>
														<div class="content">
															<!-- Post title and link -->
															<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
															<!-- Post date -->
															<span><?php echo get_the_date(); ?></span>
														</div>
													</li>
												<?php
													endwhile;
													wp_reset_postdata(); // Reset the query
												endif;
												?>
											</ul>

                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 pl-xl-4">
                                <div class="footer-widget widget-form">
                                    <h5 class="title text-uppercase"><?php _e('Our Newsletter', 'textdomain'); ?></h5>
                                    <p>    <?php
    // Retrieve the newsletter info text from Redux settings
    $newsletter_info_text = isset($GLOBALS['olee']['news-letter-info-text']) ? $GLOBALS['olee']['news-letter-info-text'] : __('No newsletter information available.', 'your-textdomain');
    
    // Display the newsletter info text
    echo '<p>' . esc_html($newsletter_info_text) . '</p>';
    ?></p>
                                    <form class="footer-form">
                                        <input type="email" placeholder="<?php _e('Enter your email', 'textdomain'); ?>" name="email">
                                        <button type="submit">
                                            <span><?php _e('Send Message', 'textdomain'); ?><i class="far fa-paper-plane ml-2"></i></span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container">
            <div class="text-center">
                <p class="mb-0">&copy; <?php echo date('Y'); ?> <a href="https://kreatech.ca/">Built  By Kreatech  </a> - 
                <?php
// Retrieve the 'footer_text' option value from Redux settings
$footer_text = isset($GLOBALS['olee']['footer_text']) ? $GLOBALS['olee']['footer_text'] : '';

// Check if footer text is not empty, otherwise show a default message
if (!empty($footer_text)) {
    // Display the footer text from Redux if it's set
    echo  esc_html($footer_text) ;
} else {
    // Display fallback content if the footer text is not set or is empty
    echo ' Best For Charity.';
}
?>
</p>
            </div>
        </div>
    </div>
</footer>
<?php wp_footer(); // This is essential for proper script loading ?>
</body>
</html>
