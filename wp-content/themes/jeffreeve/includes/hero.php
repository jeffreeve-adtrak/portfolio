<div class="container">
<?php get_template_part('includes/nav'); ?>
</div>

<button id="hamburger" class="hamburger" aria-expanded="false" aria-controls="header-menu">
    <span class="sr-only">Open/Close Menu</span>
    <span class="hamburger__icon">
        <span class="hamburger__icon--middle-anti-clock"></span>
        <span class="hamburger__icon--middle-clock"></span>
    </span>
</button>

<div class="container-fluid m0">
    <div class="hero">
        <img src="<?= theme_uri() ?>/images/bonce.png" alt="" class="hero__img">
        <div id="hero-banner" class="hero__banner">
            <p>My name is Jeff Reeve</p>
            <span>and i'm one part front end web developer and one part</span>
        </div>
    </div>
</div>