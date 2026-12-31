<?php /* 
This page is used to display the static frontpage. 
*/
 
// Fetch theme header template
get_header(); ?>
<section id="hero">
    <?php get_template_part('includes/hero'); ?>
</section>

<section id="work" class="pt8 pb8" data-midnight="nav__alt">
    <?php get_template_part('includes/work'); ?>
</section>

<section id="about" class="footer">
    <?php get_template_part('includes/footer'); ?>
</section>
<?php get_footer(); ?>