<?php 
/**
 * Template Name: About
 */

get_header(); 
?>






    <!-- ==========Banner Section Starts Here========== -->
<?php
// Include the banner section
// get_template_part('banner'); 
?>

<br/>
    <!-- ==========Banner Section Ends Here========== -->

  <!-- ==========Feature Section Start Here========== -->
    <div class="feature-section style-2 padding-bottom padding-top pos-rel">
      <div class="bg-shape d-none d-lg-block">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/feature/bg.jpg" alt="bg-shape" />
      </div>
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-lg-4">
            <div class="section-header style-2 text-left">
              <div class="sh-top">
                <h6 class="cate">Abdul Khabir Foundation</h6>
                <h3 class="title text-uppercase">
                  We’ve funded more than 10,000+ people
                </h3>
              </div>
            </div>
          </div>
          <div class="col-lg-8 pl-xl-70">
            <div class="row justify-content-center mb-30-none -mx-10">
              <div class="col-sm-6 col-12">
                <div class="feature-item style-2">
                  <div class="feature-inner">
                    <div class="feature-content">
                      <div class="feture-icon mb-4">
                        <img
                          src="<?php echo get_template_directory_uri(); ?>/assets/images/bullseye.png"
                          style="height: 100px; width: 100px"
                          alt=""
                        />
                      </div>
                      <span
                        class="cate"
                        style="color: blue; font-size: 30px !important"
                        ><b>Mission</b></span
                      >
                      <p>
                        To empower communities and transform lives through
                        sustainable development and social justice.
                      </p>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-sm-6 col-12">
                <div class="feature-item style-2">
                  <div class="feature-inner">
                    <div class="feature-content">
                      <div class="feture-icon mb-4">
                        <img
                          src="<?php echo get_template_directory_uri(); ?>/assets/images/opportunity.png"
                          style="height: 100px; width: 100px"
                          alt=""
                        />
                      </div>
                      <span class="cate" style="font-size: 30px !important"
                        ><b>Vision</b></span
                      >
                      <p style="font-size: 15px !important">
                        To be a leading organization in Bangladesh, providing
                        comprehensive services and solutions to address the
                        needs of vulnerable populations.
                      </p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <h1
      class="text-center mt-4 pt-4 mb-4 pb-4"
      style="font-size: 50px !important"
    >
      Our Core Values
    </h1>
    <div class="container">
      <div class="row row-cols-1 row-cols-md-5 g-4">
        <!-- Compassion Card -->
        <div class="col">
          <div class="card h-100 bg-light">
            <div class="card-body text-center">
              <i class="fas fa-heart fa-2x mb-3"></i>
              <h5 class="card-title">Compassion</h5>
              <p class="card-text">
                We approach our work with empathy and understanding.
              </p>
            </div>
          </div>
        </div>

        <!-- Integrity Card -->
        <div class="col">
          <div class="card h-100 bg-light">
            <div class="card-body text-center">
              <i class="fas fa-balance-scale fa-2x mb-3"></i>
              <h5 class="card-title">Integrity</h5>
              <p class="card-text">
                We uphold the highest ethical standards in all our endeavors.
              </p>
            </div>
          </div>
        </div>

        <!-- Sustainability Card -->
        <div class="col">
          <div class="card h-100 bg-light">
            <div class="card-body text-center">
              <i class="fas fa-leaf fa-2x mb-3"></i>
              <h5 class="card-title">Sustainability</h5>
              <p class="card-text">
                We strive to create lasting solutions that are sustainable and
                beneficial to future generations.
              </p>
            </div>
          </div>
        </div>

        <!-- Collaboration Card -->
        <div class="col">
          <div class="card h-100 bg-light">
            <div class="card-body text-center">
              <i class="fas fa-handshake fa-2x mb-3"></i>
              <h5 class="card-title">Collaboration</h5>
              <p class="card-text">
                We believe in the power of partnerships and work with various
                stakeholders to achieve our goals.
              </p>
            </div>
          </div>
        </div>

        <!-- Excellence Card -->
        <div class="col">
          <div class="card h-100 bg-light">
            <div class="card-body text-center">
              <i class="fas fa-trophy fa-2x mb-3"></i>
              <h5 class="card-title">Excellence</h5>
              <p class="card-text">
                We strive for excellence in all aspects of our work, from
                program implementation to service delivery.
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <h5
      class="text-center mt-4 pt-4 mb-4 pb-4"
      style="font-size: 50px !important"
    >
      Poverty in Bangladesh
    </h5>
    <div class="container">
      <div class="row row-cols-1 row-cols-md-5 g-4 mb-4 pb-4">
        <!-- Poverty Rate Card -->
        <div class="col">
          <div class="card h-100 bg-light text-center">
            <div class="card-body">
              <i class="fas fa-chart-line fa-2x mb-3"></i>
              <h5 class="card-title">Poverty Rate</h5>
              <p class="card-text">
                According to the World Bank, the poverty rate in Bangladesh was
                15.4% in 2022.
              </p>
            </div>
          </div>
        </div>

        <!-- Rural-Urban Poverty Gap Card -->
        <div class="col">
          <div class="card h-100 bg-light text-center">
            <div class="card-body">
              <i class="fas fa-city fa-2x mb-3"></i>
              <h5 class="card-title">Rural-Urban Poverty Gap</h5>
              <p class="card-text">
                In 2022, the poverty rate in rural areas was 18.3%, compared to
                10.6% in urban areas.
              </p>
            </div>
          </div>
        </div>

        <!-- Vulnerable Groups Card -->
        <div class="col">
          <div class="card h-100 bg-light text-center">
            <div class="card-body">
              <i class="fas fa-users fa-2x mb-3"></i>
              <h5 class="card-title">Vulnerable Groups</h5>
              <p class="card-text">
                Women, children, ethnic minorities, and people with disabilities
                are disproportionately affected by poverty.
              </p>
            </div>
          </div>
        </div>

        <!-- Child Poverty Card -->
        <div class="col">
          <div class="card h-100 bg-light text-center">
            <div class="card-body">
              <i class="fas fa-child fa-2x mb-3"></i>
              <h5 class="card-title">Child Poverty</h5>
              <p class="card-text">
                According to UNICEF, the child poverty rate in Bangladesh was
                23.9% in 2020.
              </p>
            </div>
          </div>
        </div>

        <!-- Income Inequality Card -->
        <div class="col">
          <div class="card h-100 bg-light text-center">
            <div class="card-body">
              <i class="fas fa-dollar-sign fa-2x mb-3"></i>
              <h5 class="card-title">Income Inequality</h5>
              <p class="card-text">
                A small percentage of the population controls a disproportionate
                share of wealth, exacerbating poverty.
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- ==========Feature Section Ends Here========== -->

 



<?php get_footer(); ?>
