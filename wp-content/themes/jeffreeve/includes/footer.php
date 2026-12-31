<div class="container pt8 pb2">
  <div class="row">
    <div class="col-sm-6 footer__col">
    <h2>Profile</h2>
        <?php echo get_field('footer_profile'); ?>
    </div>
    <div class="col-sm-6 footer__col">
        <!-- skills -->
        <h2>Skills</h2>
        <ul class="footer__list">
        <?php if( have_rows('skills') ):
            while ( have_rows('skills') ) : the_row(); ?>
                <li><?php echo get_sub_field('skill_sub_list'); ?></li>
            <?php endwhile; ?>
        <?php endif;?>
        </ul>
    </div>
  </div>

  <div class="row pt4">
    <div class="col-sm-4 col-lg-5 footer__col">
        <!-- article links -->
        <h2>Links</h2>
        <?php if( have_rows('links') ):
            while ( have_rows('links') ) : the_row(); ?>
        <p><a class="footer__link" href=<?php echo get_sub_field('link')['url']; ?>><?php echo get_sub_field('link')['title']; ?></a> <?php echo get_sub_field('link_description'); ?></p>
            <?php endwhile; ?>
        <?php endif;?>
    </div>

    <div class="reading-list col-sm-3 col-lg-4 footer__col">
        <!-- reading links -->
        <h2>Reading</h2>
        <?php if( have_rows('reading_list') ):
            while ( have_rows('reading_list') ) : the_row(); ?>
        <div>
            <a class="footer__link" href=<?php echo get_sub_field('reading_link')['url']; ?>><?php echo get_sub_field('reading_link')['title']; ?></a>
            <p>by <?php echo get_sub_field('author'); ?></p>
        </div>
        <?php endwhile; ?>
        <?php endif;?>
        <div>
            <p><a class="footer__link" href="https://www.goodreads.com/user/show/105009874-jeff-reeved">More</a></p>
        </div>
    </div>

    <div class="col-sm-5 col-lg-3 footer__col">
        <!-- playlist -->
        <h2>Playlist</h2>
        <iframe src="https://open.spotify.com/embed/playlist/6VZk0xUTsaigFJn2F4ckp1" width="300" height="380" frameborder="0" allowtransparency="true" allow="encrypted-media" id="spotify-widget"></iframe>
    </div>
  </div>

  <div class="row pt4">
    <div class="col-12 footer__col">
        <!-- contact -->
        <h2>Contact</h2>
    </div>
  </div>
  
  <div class="row contact-elements">
    <div class="col-sm-6 footer__col">
      <p>Email:</p>
      <p>jeffrey_reeve@hotmail.com</p>
    </div>
    <div class="col-sm-4 footer__col">
      <div class="social">
        <!-- social -->
        <p>Social:</p>
          <span class="social-icon">
            <span class="socialicon__icon"><a class="footer__link" target="_blank" href="https://twitter.com/jeff_reeve"><?php get_template_part("icons/social-icons/icon--twitter"); ?></a>
            </span>
          </span>

          <span class="social-icon">
            <span class="socialicon__icon"><a class="footer__link" target="_blank" href="https://www.linkedin.com/in/jeff-reeve-191608108/"><?php get_template_part("icons/social-icons/icon--linkedin"); ?></a>
            </span>
          </span>

          <span class="social-icon">
            <span class="socialicon__icon"><a class="footer__link" target="_blank" href="https://www.goodreads.com/user/show/105009874-jeff-reeve"><?php get_template_part("icons/social-icons/icon--good-reads"); ?></a>
            </span>
          </span>
      </div>
      </div>
    <div class="col-sm-2 footer__col">
        <!-- <p>Phone:</p>
        <p>079575 593 739</p> -->
    </div>
  </div>
</div>