
<div id="work" class="container work">
<h2>Selected Work</h2>
  <div class="row">



        <?php
          $loop = new WP_Query(
            array(
              'post_type' => 'work',
              'posts_per_page' => 50,
              'order' => 'DESC',
            )
          );
          while ( $loop->have_posts() ) : $loop->the_post(); ?>
          <div class="col-sm-6 m0">

          <a href="<? the_permalink(); ?>">
            <div class="work__box lazyload">
              <?php if( have_rows('work_images') ):
              $allImages = get_field('work_images')?>
              <img src="<?php echo $allImages[0]['work_image']['url']; ?>" class="work__image" alt="<?php echo $allImages[0]['work_image']['alt']; ?>">
              <?php endif; ?>
            </div>
          </a>    
          </div>

          <?php endwhile;
            wp_reset_postdata();?>


  </div>
</div>


