<!DOCTYPE html>
<html <? language_attributes(); ?>>
  <head>
    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-165845464-1"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());

      gtag('config', 'UA-165845464-1');
    </script>

    <meta charset="<? bloginfo('charset')?>" >
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <? wp_head(); ?>
    
    <? // favicons generated at https://realfavicongenerator.net/ ?>
      <link rel="apple-touch-icon" sizes="180x180" href="<?= theme_uri() ?>/images/favicons/apple-touch-icon.png">
      <link rel="icon" type="image/png" sizes="32x32" href="<?= theme_uri() ?>/images/favicons/favicon-32x32.png">
      <link rel="icon" type="image/png" sizes="16x16" href="<?= theme_uri() ?>/images/favicons/favicon-16x16.png">
      <link rel="manifest" href="<?= theme_uri() ?>/images/favicons/site.webmanifest">
      <link rel="mask-icon" href="<?= theme_uri() ?>/images/favicons/safari-pinned-tab.svg" color="#28c6e3">
      <meta name="msapplication-TileColor" content="#28c6e3">
      <meta name="msapplication-config" content="<?= theme_uri() ?>/images/favicons/browserconfig.xml">
      <meta name="theme-color" content="#ffffff">

    <? // make directory URL available to scripts ?>
    <script type="text/javascript" defer>
      var stylesheet_directory_uri = "<? echo get_stylesheet_directory_uri(); ?>";
    </script>
  </head>


  <body <? body_class();?>>