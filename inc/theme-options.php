<?php
if ( !class_exists( 'Redux' ) ) {
    return;
}

// Set the opt_name argument to a unique identifier for your theme options.
$opt_name = "olee";

$theme_options = array(
    'opt_name' => $opt_name,
    'dev_mode' => false,
    'use_cdn' => true,
    'display_name' => 'Theme Options',
    'display_version' => '1.0.0',
    // Add more settings fields as needed
);

Redux::setArgs( $opt_name, $theme_options );

Redux::setSection( $opt_name, array(
    'title'  => __('Header & Footer Settings', 'your-textdomain'),
    'id'     => 'basic',
    'desc'   => __('Basic settings for our theme.', 'your-textdomain'),
    'icon'   => 'el el-home',
    'fields' => array(
        array(
            'id'        => 'clock-top',
            'type'      => 'text',
            'title'     => __('Clock Top Menu  ', 'your-textdomain'),
            'desc'      => __('Clock Top Menu .', 'your-textdomain'),
            'default'   => '9:30am - 6:30pm Mon - Sun'
        ),
        array(
            'id'        => 'address-top',
            'type'      => 'text',
            'title'     => __('Address Top Menu  ', 'your-textdomain'),
            'desc'      => __('Enter Your Address .', 'your-textdomain'),
            'default'   => 'Beverley, New York 224 US'
        ),
        array(
            'id'        => 'phone-number-top',
            'type'      => 'text',
            'title'     => __('Phone Number ', 'your-textdomain'),
            'desc'      => __('Enter Your Phone Number.', 'your-textdomain'),
            'default'   => 'ss'
        ),

        array(
            'id'        => 'email-address-top',
            'type'      => 'text',
            'title'     => __('Email Number ', 'your-textdomain'),
            'desc'      => __('Enter Your Email Number.', 'your-textdomain'),
            'default'   => 'ss'
        ),
        array(
            'id'        => 'website-url',
            'type'      => 'text',
            'title'     => __('Website URL', 'your-textdomain'),
            'desc'      => __('Enter Your Website URL.', 'your-textdomain'),
            'default'   => get_site_url(), // Set default to current site URL
        ),

        array(
            'id'        => 'media-logo',
            'type'      => 'media',
            'title'     => __('Upload Logo', 'your-textdomain'),
            'desc'      => __('Upload or select a media item to be used as the site logo.', 'your-textdomain'),
            'subtitle'  => __('Upload using the native media uploader, or define the URL directly', 'your-textdomain'),
            'url'       => true,
            'default'   => array(
                'url' => 'path_to_your_default_logo_if_any'
            )
        ),

        array(
            'id'        => 'search-box-text',
            'type'      => 'text',
            'title'     => __('Search Box text ', 'your-textdomain'),
            'desc'      => __('Search Box text.', 'your-textdomain'),
            'default'   => 'Enter your search'
        ),

        array(
            'id' => 'google_maps_iframe',
            'type' => 'textarea',
            'title' => __('Google Maps Iframe', 'your-textdomain'),
            'subtitle' => __('Enter the iframe code for Google Maps.', 'your-textdomain'),
            'desc' => __('You can get the iframe code from Google Maps. Ensure it is responsive if needed.', 'your-textdomain'),
            'default' => '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3652.227736756104!2d90.38698295091588!3d23.73925698451917!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755b85c740f17d1%3A0xdd3daab8c90eb11f!2sCodexCoder!5e0!3m2!1sen!2sbd!4v1633410430100!5m2!1sen!2sbd" allowfullscreen=""></iframe>',
        ),

        array(
            'id'       => 'news-letter-info-text',
            'type'     => 'text',
            'title'    => __('News Letter Info  Text', 'your-textdomain'),
            'subtitle' => __('Set the text for News Letter Info ', 'your-textdomain'),
            'default'  => __('connect with out news letter .', 'your-textdomain'),
        ),

        array(
            'id'       => 'text',
            'type'     => 'textarea',
            'title'    => __('Footer Text', 'your-textdomain'),
            'subtitle' => __('Set the text for the footer.', 'your-textdomain'),
            'default'  => __('Best For Charity.', 'your-textdomain'),
        ),

        // Add more fields as needed
    )
));


Redux::setSection( $opt_name, array(
    'title'  => __('Banner Options', 'your-textdomain'),
    'id'     => 'banner_options',
    'desc'   => __('Manage the content of the homepage banner.', 'your-textdomain'),
    'icon'   => 'el el-picture',
    'fields' => array(
        // Background image for the banner
        array(
            'id'       => 'banner_background',
            'type'     => 'media',
            'title'    => __('Banner Background Image', 'your-textdomain'),
            'subtitle' => __('Upload the background image for the banner.', 'your-textdomain'),
            'desc'     => __('Recommended size: 1920x1080px', 'your-textdomain'),
            'default'  => array(
                'url' => get_template_directory_uri() . '/assets/images/banner/banner.jpg'
            ),
        ),
        // Thumb image for the banner
        array(
            'id'       => 'banner_thumb',
            'type'     => 'media',
            'title'    => __('Banner Thumb Image', 'your-textdomain'),
            'subtitle' => __('Upload the thumb image for the banner.', 'your-textdomain'),
            'desc'     => __('This image appears next to the banner text.', 'your-textdomain'),
            'default'  => array(
                'url' => get_template_directory_uri() . '/assets/images/banner/01.png'
            ),
        ),
        // Banner title
        array(
            'id'       => 'banner_title',
            'type'     => 'text',
            'title'    => __('Banner Title', 'your-textdomain'),
            'subtitle' => __('Set the title of the banner.', 'your-textdomain'),
            'default'  => __('Give Helping Hand For Poor Child.', 'your-textdomain'),
        ),
        // Banner subtitle (optional)
        array(
            'id'       => 'banner_subtitle',
            'type'     => 'text',
            'title'    => __('Banner Subtitle', 'your-textdomain'),
            'subtitle' => __('Set the subtitle of the banner.', 'your-textdomain'),
            'default'  => __('Donate [&] Helps', 'your-textdomain'),
        ),
        // Banner description
        array(
            'id'       => 'banner_description',
            'type'     => 'textarea',
            'title'    => __('Banner Description', 'your-textdomain'),
            'subtitle' => __('Write a short description for the banner.', 'your-textdomain'),
            'default'  => __('We provide the best latest technology of equipment and our staff are available in 24/7 at clients call.', 'your-textdomain'),
        ),
        // Button text
        array(
            'id'       => 'banner_button_text',
            'type'     => 'text',
            'title'    => __('Button Text', 'your-textdomain'),
            'subtitle' => __('Set the text for the banner button.', 'your-textdomain'),
            'default'  => __('Donate Now', 'your-textdomain'),
        ),
        // Button link
        array(
            'id'       => 'banner_button_link',
            'type'     => 'text',
            'title'    => __('Button Link', 'your-textdomain'),
            'subtitle' => __('Set the URL for the banner button.', 'your-textdomain'),
            'default'  => '#',
        ),
    )
));

Redux::setSection( $opt_name, array(
    'title'  => __('BECOME A VOLUNTEER', 'your-textdomain'),
    'id'     => 'faq_section_options',
    'desc'   => __('Manage the VOLUNTEER content for your theme.', 'your-textdomain'),
    'icon'   => 'el el-question-sign',
    'fields' => array(
        // Title of the section
        array(
            'id'       => 'opt-section-cate',
            'type'     => 'text',
            'title'    => esc_html__('Category', 'your-textdomain'),
            'desc'     => esc_html__('This is the section category label (e.g., "BECOME A VOLUNTEER").', 'your-textdomain'),
            'default'  => 'BECOME A VOLUNTEER',
        ),
        array(
            'id'       => 'opt-section-title',
            'type'     => 'text',
            'title'    => esc_html__('Section Title', 'your-textdomain'),
            'desc'     => esc_html__('This is the section title (e.g., "Why We Need You").', 'your-textdomain'),
            'default'  => 'Why We Need You',
        ),
        
        // FAQ Item 1
        array(
            'id'       => 'opt-faq-1-title',
            'type'     => 'text',
            'title'    => esc_html__('FAQ Item 1 Title', 'your-textdomain'),
            'desc'     => esc_html__('Enter the title for FAQ item 1.', 'your-textdomain'),
            'default'  => 'We Help Nonprofits Become More Effective',
        ),
        array(
            'id'       => 'opt-faq-1-content',
            'type'     => 'textarea',
            'title'    => esc_html__('FAQ Item 1 Content', 'your-textdomain'),
            'desc'     => esc_html__('Enter the content for FAQ item 1.', 'your-textdomain'),
            'default'  => 'Since 2021 we have been a visionary and reliable software engineering partner for world-class brands.',
        ),

        // FAQ Item 2
        array(
            'id'       => 'opt-faq-2-title',
            'type'     => 'text',
            'title'    => esc_html__('FAQ Item 2 Title', 'your-textdomain'),
            'desc'     => esc_html__('Enter the title for FAQ item 2.', 'your-textdomain'),
            'default'  => 'We’re Quick And Nimble. We’re Truly Global',
        ),
        array(
            'id'       => 'opt-faq-2-content',
            'type'     => 'textarea',
            'title'    => esc_html__('FAQ Item 2 Content', 'your-textdomain'),
            'desc'     => esc_html__('Enter the content for FAQ item 2.', 'your-textdomain'),
            'default'  => 'Since 2021 we have been a visionary and reliable software engineering partner for world-class brands.',
        ),

        // FAQ Item 3
        array(
            'id'       => 'opt-faq-3-title',
            'type'     => 'text',
            'title'    => esc_html__('FAQ Item 3 Title', 'your-textdomain'),
            'desc'     => esc_html__('Enter the title for FAQ item 3.', 'your-textdomain'),
            'default'  => 'Donor Satisfaction is Guaranteed',
        ),
        array(
            'id'       => 'opt-faq-3-content',
            'type'     => 'textarea',
            'title'    => esc_html__('FAQ Item 3 Content', 'your-textdomain'),
            'desc'     => esc_html__('Enter the content for FAQ item 3.', 'your-textdomain'),
            'default'  => 'Since 2021 we have been a visionary and reliable software engineering partner for world-class brands.',
        ),

        // FAQ Item 4
        array(
            'id'       => 'opt-faq-4-title',
            'type'     => 'text',
            'title'    => esc_html__('FAQ Item 4 Title', 'your-textdomain'),
            'desc'     => esc_html__('Enter the title for FAQ item 4.', 'your-textdomain'),
            'default'  => 'We Help Companies Give Well',
        ),
        array(
            'id'       => 'opt-faq-4-content',
            'type'     => 'textarea',
            'title'    => esc_html__('FAQ Item 4 Content', 'your-textdomain'),
            'desc'     => esc_html__('Enter the content for FAQ item 4.', 'your-textdomain'),
            'default'  => 'Since 2021 we have been a visionary and reliable software engineering partner for world-class brands.',
        ),

        // Image for the section
        array(
            'id'       => 'opt-faq-image',
            'type'     => 'media',
            'title'    => esc_html__('FAQ Section Image', 'your-textdomain'),
            'desc'     => esc_html__('Upload an image for the FAQ section.', 'your-textdomain'),
            'default'  => array(
                'url' => 'https://khabirfoundation.org/wp-content/themes/OleeHTMLWordPress/assets/images/facilities/01.png',
            ),
        ),
    )
));


// Adding Slides Options Section
Redux::setSection( $opt_name, array(
    'title'  => __('Slides Options', 'your-textdomain'),
    'id'     => 'slides_options',
    'desc'   => __('Manage slides for your theme.', 'your-textdomain'),
    'icon'   => 'el el-picture',
    'fields' => array(
        array(
            'id'          => 'opt-slides',
            'type'        => 'slides',
            'title'       => esc_html__('Slides Options', 'your-textdomain'),
            'subtitle'    => esc_html__('Unlimited slides with drag and drop sortings.', 'your-textdomain'),
            'desc'        => esc_html__('This field will store all slides values into a multidimensional array to use into a foreach loop.', 'your-textdomain'),
            'placeholder' => array(
                'title'       => esc_html__('This is a title', 'your-textdomain'),
                'description' => esc_html__('Description Here', 'your-textdomain'),
                'url'         => esc_html__('Give us a link!', 'your-textdomain'),
            )
        )
    )
));

Redux::setSection( $opt_name, array(
    'title'  => __('Testimonials Options', 'your-textdomain'),
    'id'     => 'testimonials_options',
    'desc'   => __('Manage testimonials for your theme.', 'your-textdomain'),
    'icon'   => 'el el-comment',
    'fields' => array(
        array(
            'id'          => 'opt-testimonials',
            'type'        => 'slides',
            'title'       => esc_html__('Testimonials Options', 'your-textdomain'),
            'subtitle'    => esc_html__('Unlimited testimonials with drag and drop sorting.', 'your-textdomain'),
            'desc'        => esc_html__('This field will store all testimonials values into a multidimensional array to use into a foreach loop.', 'your-textdomain'),
            'placeholder' => array(
                'title'       => esc_html__('Client Name', 'your-textdomain'),
                'description' => esc_html__('Testimonial Content', 'your-textdomain'),
            ),
            'options' => array(
                'show' => array(
                    'title'       => true,
                    'description' => true,
                    'image'       => true, // Enable image upload
                ),
            ),
        )
    )
));




Redux::setSection($opt_name, array(
    'title'  => __('Social Media Icons', 'your-textdomain'),
    'id'     => 'social_media_icons',
    'desc'   => __('Upload custom social media icons and add their links.', 'your-textdomain'),
    'icon'   => 'el el-globe',
    'fields' => array(
        array(
            'id'          => 'social_icons',
            'type'        => 'repeater',
            'title'       => __('Social Icons', 'your-textdomain'),
            'bind_title'  => 'title', // Bind title to display field
            'fields'      => array(
                array(
                    'id'        => 'title',
                    'type'      => 'text',
                    'title'     => __('Social Network Name', 'your-textdomain'),
                    'default'   => 'Facebook'
                ),
                array(
                    'id'        => 'icon_image',
                    'type'      => 'media',
                    'title'     => __('Social Icon', 'your-textdomain'),
                    'subtitle'  => __('Upload a custom icon.', 'your-textdomain'),
                    'desc'      => __('Recommended size: 32x32 pixels.', 'your-textdomain'),
                    'default'   => array('url' => 'path_to_default_icon_if_any'),
                    'url'       => true
                ),
                array(
                    'id'        => 'link',
                    'type'      => 'text',
                    'title'     => __('Social Link', 'your-textdomain'),
                    'default'   => 'http://'
                ),
            )
        ),
    )
));

?>