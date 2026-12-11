<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php bloginfo( 'name' ); ?></title>
    <link rel="icon" type="image/svg+xml" href="<?php echo esc_url( get_template_directory_uri() . '/images/favicon.svg' ); ?>">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <!-- Sidhuvud med logotyp och huvudmeny -->
    <header>
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo">
            <img src="<?php echo esc_url( get_template_directory_uri() . '/images/logo.svg' ); ?>" alt="STILLA Interior Studio">
        </a>

        <nav class="main-nav">
            <ul>
                <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Start</a></li>
                <li><a href="#">Våra produkter</a></li>
                <li><a href="#">Om oss</a></li>
                <li><a href="#">Nyheter</a></li>
                <li><a href="#">Kontakt</a></li>
            </ul>
        </nav>
    </header>