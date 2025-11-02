<!-- ==========Banner Section Starts Here========== -->
<section class="page-header  bbb" style="position: relative; background-position:center;  background-size : cover ; background-repeat: no-repeat; background-image: url(&quot;https://scontent.fdac160-1.fna.fbcdn.net/v/t39.30808-6/457736722_507897305217699_312660013735414924_n.jpg?_nc_cat=105&ccb=1-7&_nc_sid=833d8c&_nc_ohc=YNdLu3G8CSkQ7kNvgFZR7pL&_nc_ht=scontent.fdac160-1.fna&_nc_gid=AKi6twI4VdaWFMPKzxcizvl&oh=00_AYDZiYO-Kzi_9bfsMbrnfO0nuv21hSfM9xW81pX7fNJrNg&oe=6707FD57&quot;);" data-background="https://scontent.fdac160-1.fna.fbcdn.net/v/t39.30808-6/457736722_507897305217699_312660013735414924_n.jpg?_nc_cat=105&ccb=1-7&_nc_sid=833d8c&_nc_ohc=YNdLu3G8CSkQ7kNvgFZR7pL&_nc_ht=scontent.fdac160-1.fna&_nc_gid=AKi6twI4VdaWFMPKzxcizvl&oh=00_AYDZiYO-Kzi_9bfsMbrnfO0nuv21hSfM9xW81pX7fNJrNg&oe=6707FD57" >
    <div class="container">
        <div class="page-header-content">
            <?php 
            // Check if we're on the blog index page or a search results page
            if (is_home() || is_archive()) {
                // Show "Blog" title for the blog index
                echo '<h1 class="title">Our Work </h1>';
            } elseif (is_search()) {
                // Show "Search Results" title for search results
                echo '<h1 class="title">Search Results for: ' . get_search_query() . '</h1>';
            } else {
                // For other pages, show the normal page title
                echo '<h1 class="title">' . get_the_title() . '</h1>';
            }
            ?>
            <ul class="breadcrumb">
                <li>
                    <a href="<?php echo home_url(); ?>">Home</a>
                </li>
                <li>
                    <?php 
                    // If we're on the blog or search page, show appropriate breadcrumb
                    if (is_home()) {
                        echo 'Our Work';
                    } elseif (is_search()) {
                        echo 'Search Results';
                    } else {
                        echo get_the_title(); 
                    }
                    ?>
                </li>
            </ul>
        </div>
    </div>
</section>


<!-- ==========Banner Section Ends Here========== -->
