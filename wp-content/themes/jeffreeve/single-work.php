<?php get_header();
while(have_posts()) {
the_post(); 
?>

<?php get_template_part('includes/nav'); ?>

<section data-midnight="nav__alt">

<div class="container project">
  <div class="row project__details">
    <div class="col-sm-4">
    <h2>Client</h2>
      <p><?php echo get_field('work_client'); ?></p>
      <h2>Project Type</h2>
      <p><?php echo get_field('work_project_type'); ?></p>
      <h2>Website</h2>
      <p><a href="<?php echo get_field('work_website')['url']; ?>"><?php echo get_field('work_website')['title']; ?></a></p>
    </div>
    <div class="col-sm-8">
      <h2>Project</h2>
      <?php the_content(); ?>
    </div>
  </div>
  <div class="row project__images">
    <?php if( have_rows('work_images') ):

    while ( have_rows('work_images') ) : the_row(); ?>


    <div class="col-sm-6">
      <div class="project__image">
        <img src="<?php echo get_sub_field('work_image')['url']; ?>">
      </div>
    </div>



    <?php endwhile; ?>
    <?php endif;?>
</div>
</div>
<?php }?>
</section>
<?php get_footer(); ?>








