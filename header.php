<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title><?php wp_title(); ?></title>
	
    <?php wp_head();?>

</head>
<!--   <style>
    .ht-add-thumb img {
      max-width: 50px; /* Adjust the size as needed */
      height: auto;
      object-fit: contain;
    }

    /* Media query for tablets (768px and above) */
    @media (max-width: 768px) {
      .ht-add-thumb img {
        max-width: 40px; /* Smaller size for tablets */
      }
    }

    /* Media query for mobile devices (576px and below) */
    @media (max-width: 576px) {
      .ht-add-thumb img {
        max-width: 30px; /* Even smaller size for mobile */
      }
    }
  </style> -->
<body <?php body_class(); ?> >


    <!-- ==========Preloader Overlay Starts Here========== -->
    <!-- <div class="overlayer">
        <div class="loader">
            <div class="loader-inner"></div>
        </div>
    </div> -->
    <div class="scrollToTop"><i class="fas fa-angle-up"></i></div>
    <div class="overlay"></div>
    <div class="overlayTwo"></div>
    <!-- ==========Preloader Overlay Ends Here========== -->

    <!-- ==========Header Section Starts Here========== -->
    <header class="header-1">
        <div class="header-top">
            <div class="container">
                <div class="row justify-content-center align-items-center">
					<div class="col-lg-3 col-12">
						<div class="logo py-2">
							<a href="<?php echo esc_url(home_url('/')); ?>">
								<?php
									// Retrieve the 'media-logo' option value from Redux settings
									$logo = isset($GLOBALS['olee']['media-logo']['url']) ? $GLOBALS['olee']['media-logo']['url'] : 'path_to_your_default_logo_if_any';

									// If a logo exists, display it; otherwise, handle the fallback
									if ( $logo ) {
										echo '<img src="' . esc_url( $logo ) . '" alt="' . esc_attr__( 'Site Logo', 'your-textdomain' ) . '" class="responsive-logo" />';
									} else {
										// Optionally, handle what to display if no logo is set
										echo '<img src="path_to_fallback_logo" alt="' . esc_attr__( 'Default Logo', 'your-textdomain' ) . '" class="responsive-logo" />';
									}
								?>
							</a>
						</div>
					</div>


                    <div class="col-lg-9 col-12">
                        <div class="ht-left">
                            <ul class="lab-ul d-flex flex-wrap justify-content-end">
                                <li class="d-flex flex-wrap align-items-center">
                                    <div class="ht-add-thumb mr-3">
                                         <img src="<?php echo get_template_directory_uri(); ?>/assets/images/header/01.png" alt="email">
                                    </div>
                                    <div class="ht-add-content">
                                        <span>Number :</span>
                                        <?php
                                        // Retrieve the 'phone-number-top' option value
                                        $phone_number_top = isset($GLOBALS['olee']['phone-number-top']) ? $GLOBALS['olee']['phone-number-top'] : '';

                                        // Check if the phone number is not empty, otherwise show a default message
                                        if (!empty($phone_number_top)) {
                                            echo '<span class="d-block text-bold">' . esc_html($phone_number_top) . '</span>';
                                        } else {
                                            echo '<span class="d-block text-bold">No phone number available</span>';
                                        }
                                        ?>
                                    </div>
                                </li>
                                <li class="d-flex flex-wrap align-items-center">
                                    <div class="ht-add-thumb mr-3">
                                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/header/02.png" alt="call">
                                    </div>
                                    <div class="ht-add-content">
                                        <span>Email : </span>
                                        <?php
                                        // Retrieve the 'email-address-top' option value
                                        $email_address_top = isset($GLOBALS['olee']['email-address-top']) ? $GLOBALS['olee']['email-address-top'] : '';

                                        // Check if the email address is not empty, otherwise show a default message
                                        if (!empty($email_address_top)) {
                                            echo '<span class="d-block text-bold">' . esc_html($email_address_top) . '</span>';
                                        } else {
                                            echo '<span class="d-block text-bold">No email address available</span>';
                                        }
                                        ?>                                    
                                    </div>
                                </li>
                                <li class="d-flex flex-wrap align-items-center">
                                    <div class="ht-add-thumb mr-3">
                                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/header/03.png" alt="call">
                                    </div>
                                    <div class="ht-add-content">
                                        <span>Address : </span>
                                        <?php
                                    // Retrieve the 'address-top' option value
                                    $address_top = isset($GLOBALS['olee']['address-top']) ? $GLOBALS['olee']['address-top'] : '';
                                        
                                        // Check if address is not empty, otherwise show a default message
                                        if (!empty($address_top)) {
                                            // Display the address from Redux if it's set
                                            echo '<span class="d-block text-bold">' . esc_html($address_top) . '</span>';
                                        } else {
                                            // Display fallback content if the address is not set or is empty
                                            echo '<span class="d-block text-bold">No address available</span>';
                                        }
                                        ?>                                   
                                     </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="header-bottom">
            <div class="container">
                <!-- <div class="header-wrapper">
                    <div class="menu-area justify-content-between w-100">
                        
                        <ul class="menu">
                            <li>
                                <a href="#0">Home</a>
                                <ul class="submenu">
                                    <li><a href="index.html" class="active">Home One</a></li>
                                    <li><a href="index-2.html">Home Two</a></li>
                                    <li><a href="index-3.html">Home Three</a></li>
                                </ul>
                            </li>
                            <li>
                                <a href="#0">Causes</a>
                                <ul class="submenu">
                                    <li><a href="causes.html">Causes</a></li>
                                    <li><a href="causes-single.html">Causes Details</a></li>
                                </ul>
                            </li>
                            <li>
                                <a href="#0">Gallery</a>
                                <ul class="submenu">
                                    <li><a href="gallery.html">Gallery</a></li>
                                    <li><a href="gallery-2.html">Gallery Two</a></li>
                                    <li><a href="gallery-3.html">Gallery Three</a></li>
                                </ul>
                            </li>
                            <li>
                                <a href="#0">Blog</a>
                                <ul class="submenu">
                                    <li> <a href="blog-grid.html">Blog Grid</a></li>
                                    <li><a href="blog-classic.html">Blog Classic</a></li>
                                    <li><a href="blog-single.html">Blog Single</a></li>
                                </ul>
                            </li>
                            <li>
                                <a href="#0">Pages</a>
                                <ul class="submenu">
                                    <li><a href="about.html">About Us</a></li>
                                    <li>
                                        <a href="#0">Volunteer</a>
                                        <ul class="submenu">
                                            <li><a href="volunteer.html">Volunteer</a></li>
                                            <li><a href="volunteer-single.html">Volunteer Single</a></li>
                                        </ul>
                                    </li>
                                    <li>
                                        <a href="#0">Account</a>
                                        <ul class="submenu">
                                            <li><a href="login.html">Sign In</a></li>
                                            <li><a href="registration.html">Sign Up</a></li>
                                        </ul>
                                    </li>
                                    <li>
                                        <a href="#0">Events</a>
                                        <ul class="submenu">
                                            <li><a href="events.html">Our Events</a></li>
                                            <li><a href="events-single.html">Events Single</a></li>
                                        </ul>
                                    </li>
                                    <li>
                                        <a href="#0">Shop</a>
                                        <ul class="submenu">
                                            <li><a href="shop.html">Our Shop</a></li>
                                            <li><a href="shop-single.html">Shop Single</a></li>
                                            <li><a href="cart.html">Cart</a></li>
                                        </ul>
                                    </li>
                                    <li><a href="faqs.html">Faqs</a></li>
                                    <li><a href="coming-soon.html">Coming Soon</a></li>
                                    <li><a href="error-page.html">404 Error</a></li>
                                </ul>
                            </li>
                            <li><a href="contact.html">Contact</a></li>
                        </ul>
                        <div class="header-bar d-lg-none">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                        <div class="d-none d-sm-block">
                            <div class="search-cart d-flex align-items-center flex-wrap">
                                <div class="search-button">
                                    <form action="<?php echo esc_url(home_url('/')); ?>" method="get">
                                        <input type="text" name="s" id="search" placeholder="Enter your search" value="<?php echo get_search_query(); ?>">
                                        <button type="submit"><i class="fas fa-search"></i></button>
                                    </form>

                                </div>
                                 <div class="cart-button">
                                    <a href="#">
                                        <span class="cart-amount">05</span>
                                        <i class="fas fa-shopping-basket"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="ellepsis-bar d-lg-none">
                            <i class="fas fa-ellipsis-h"></i>
                        </div>
                    </div>
                </div> -->


                <div class="header-wrapper">
    <div class="menu-area justify-content-between w-100">
        <?php
        wp_nav_menu( array(
            'theme_location'    => 'primary', // Menu location registered in functions.php
            'depth'             => 2, // Levels of submenu depth
            'container'         => 'ul', // Wrap the menu in an 'ul' element
            'menu_class'        => 'menu', // Add custom class to the 'ul' element
            'fallback_cb'       => 'WP_Bootstrap_Navwalker::fallback', // Fallback in case no menu is assigned
            'walker'            => new WP_Bootstrap_Navwalker(), // Use the custom nav walker
        ) );
        ?>
        <div class="header-bar d-lg-none">
            <span></span>
            <span></span>
            <span></span>
        </div>
        <div class="d-none d-sm-block">
            <div class="search-cart d-flex align-items-center flex-wrap">
                <div class="search-button">
                    <form action="<?php echo esc_url( home_url( '/' ) ); ?>" method="get">
                    <input type="text" name="s" id="search" placeholder="<?php 
                        // Retrieve the 'search-box-text' option value
                        $search_box_text = isset($GLOBALS['olee']['search-box-text']) ? $GLOBALS['olee']['search-box-text'] : 'Enter your search'; 
                        echo esc_attr($search_box_text); 
                    ?>" value="<?php echo get_search_query(); ?>">
                        <button type="submit"><i class="fas fa-search"></i></button>
                    </form>
                </div>
            </div>
        </div>
        <div class="ellepsis-bar d-lg-none">
            <i class="fas fa-ellipsis-h"></i>
        </div>
    </div>
</div>

            </div>
        </div>


    </header>
    <!-- ==========Header Section Ends Here========== -->