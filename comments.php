<?php
// If the post is password-protected, return early without loading the comments.
if ( post_password_required() ) {
    return;
}

// Start of the comment list
if ( have_comments() ) : ?>
    <div class="widget widget-comment">
        <div class="widget-header">
            <h5 class="title">
                <?php
                $comment_count = get_comments_number();
                echo $comment_count . ' Comments';
                ?>
            </h5>
        </div>
        <div class="widget-body p-0">
            <ul class="comment-area">
                <?php
                // List the comments using a custom callback function for HTML structure
                wp_list_comments( array(
                    'style'       => 'ul',
                    'short_ping'  => true,
                    'avatar_size' => 60,
                    'callback'    => 'custom_comment_callback',
                ) );
                ?>
            </ul>
        </div>
    </div>
<?php
endif;

// Display a message if comments are closed but there are comments
if ( ! comments_open() && get_comments_number() ) :
    echo '<p class="no-comments">' . __( 'Comments are closed.' ) . '</p>';
endif;
?>

<div class="widget widget-comment">
    <div class="widget-header">
        <h5 class="title">Leave a Comment</h5>
    </div>
    <div class="widget-body">
        <?php
        $comment_form_args = array(
            'fields'               => array(
                'author' => '<div class="form-group"><input type="text" name="author" placeholder="Full Name" required></div>',
                'email'  => '<div class="form-group"><input type="email" name="email" placeholder="Your Email" required></div>',
                'url'    => '<div class="form-group w-100"><input type="text" name="url" placeholder="Your Subject"></div>',
            ),
            'comment_field'        => '<div class="form-group w-100"><textarea name="comment" placeholder="Your Comments" required></textarea></div>',
            'submit_button'        => '<div class="form-group"><button type="submit" class="custom-button"><span>Send Comment</span></button></div>',
            'class_submit'         => 'custom-button',
            'comment_notes_before' => '',  // Removes the checkbox and other notes
            'comment_notes_after'  => '',  // Optionally removes after-comment notes as well
        );

        comment_form($comment_form_args);
        ?>
    </div>
</div>



