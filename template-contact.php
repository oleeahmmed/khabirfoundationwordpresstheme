<?php
/*
Template Name: Contact Us
*/

// Include header.php file
get_header();
?>

<section class="contact-section padding-top padding-bottom">
    <div class="container">
        <?php if (isset($_GET['success'])) : ?>
            <div class="alert alert-success">Your message has been sent successfully!</div>
        <?php elseif (isset($_GET['error'])) : ?>
            <div class="alert alert-danger">There was an error sending your message. Please try again later.</div>
        <?php endif; ?>

        <div class="contact-form-area">
            <div class="row flex-row-reverse">
                <div class="col-lg-8 mb-5 mb-lg-0">
                    <h4 class="title">Leave A Message</h4>
                    <form class="contact-form" id="contact_form_submit" method="POST" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                        <div class="form-group">
                            <input type="text" placeholder="Your Name" id="name" name="name" required>
                        </div>
                        <div class="form-group">
                            <input type="email" placeholder="Your Email" id="email" name="email" required>
                        </div>
                        <div class="form-group">
                            <input type="text" placeholder="Phone" id="phone" name="phone" required>
                        </div>
                        <div class="form-group">
                            <input type="text" placeholder="Subject" id="subject" name="subject" required>
                        </div>
                        <div class="form-group w-100">
                            <textarea name="message" id="message" placeholder="Your Message" required></textarea>
                        </div>
                        <input type="hidden" name="action" value="handle_contact_form">
                        <div class="form-group w-100 text-center">
                            <button type="submit" class="custom-button"><span>Send Message</span></button>
                        </div>
                    </form>
                </div>
                <div class="col-lg-4">
                    <div class="contact-wrapper">
                        <div class="contact-item">
                            <div class="contact-thumb">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/contact/01.png" alt="contact">
                            </div>
                            <div class="contact-content">
                                <h6 class="title">Office Address</h6>
                                <?php
                            // Retrieve the address from Redux settings
                            $office_address = isset($GLOBALS['olee']['address-top']) ? $GLOBALS['olee']['address-top'] : 'No address available';
                            echo '<p>' . esc_html($office_address) . '</p>';
                            ?>                            
                            </div>
                        </div>
                        <div class="contact-item">
                            <div class="contact-thumb">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/contact/02.png" alt="contact">
                            </div>
                            <div class="contact-content">
                                <h6 class="title">Phone Number</h6>
                                <?php
                                // Retrieve the phone number from Redux settings
                                $phone_number = isset($GLOBALS['olee']['phone-number-top']) ? $GLOBALS['olee']['phone-number-top'] : 'No phone number available';
                                echo '<p>' . esc_html($phone_number) . '</p>';
                                ?>
                            </div>
                        </div>
                        <div class="contact-item">
                            <div class="contact-thumb">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/contact/03.png" alt="contact">
                            </div>
                            <div class="contact-content">
                                <h6 class="title">Send Email</h6>
                                <?php
                                // Retrieve the email address from Redux settings
                                $email_address = isset($GLOBALS['olee']['email-address-top']) ? $GLOBALS['olee']['email-address-top'] : 'No email available';
                                echo '<a href="mailto:' . esc_html($email_address) . '">' . esc_html($email_address) . '</a>';
                                ?>                     
                                </div>
                                                    </div>
                        <div class="contact-item">
                            <div class="contact-thumb">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/contact/04.png" alt="contact">
                            </div>
                            <div class="contact-content">
                                <h6 class="title">Our Website</h6>
                                <?php
                            // Retrieve the website URL from Redux settings
                            $website_url = isset($GLOBALS['olee']['website-url']) ? $GLOBALS['olee']['website-url'] : '#';
                            echo '<a href="' . esc_url($website_url) . '">' . esc_html($website_url) . '</a>';
                            ?>                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
// Include footer.php file
get_footer();
?>
