<!doctype html>
<html <?php language_attributes(); ?> class="h-full scroll-smooth bg-white antialiased">
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php if ( false ) : ?>
        <meta name="robots" content="noarchive">
    <?php endif; ?>
	<?php wp_head(); ?>
    <?php if ( false ) : ?>
        <link rel="apple-touch-icon" type="image/png" href="<?= get_stylesheet_directory_uri(); ?>/images/favicon.png"  sizes="512x512">
        <link rel="icon" type="image/png" href="<?= get_stylesheet_directory_uri(); ?>/images/favicon.png" sizes="512x512">
    <?php endif; ?>
</head>

<body <?php body_class( 'h-full' ); ?>>
