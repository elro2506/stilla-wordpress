<!DOCTYPE html>
<!--Hämtar språkinställningarna som finns på webbplatsen-->
<html <?php language_attributes(); ?>>

<head>
    <!--Hämtar webbplatsens teckenkodning-->
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="<?php echo esc_url(get_template_directory_uri() . '/images/favicon.svg'); ?>">
    <!--För att låta Wordpress och tilläggen jag använder skriva ut CSS, Javascript och SEO-informationen i head-->
    <?php wp_head(); ?>
</head>
<!--Beroende på vilken sida som visas så tilldelas body-elementet olika CSS-klasser-->

<body <?php body_class(); ?>>
    <!--Hook för Wordpress och tilläggen för att lägga till kod direkt efter body-öppningen-->
    <?php wp_body_open(); ?>

    <!-- Sidhuvud med logotyp och huvudmeny -->
    <header>
        <!--Esc kontrollernr och säkerhetsanpassar URL-adressen inför utskriften-->
        <!--home_url för att hämta hemadressen för webbplatsen-->
        <a href="<?php echo esc_url(home_url('/')); ?>" class="logo">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/images/logo.svg'); ?>" alt="STILLA Interior Studio">
        </a>

        <!-- Dynamisk huvudmeny som administreras via WordPress -->
        <nav class="main-nav">
            <?php
            //Hämtar och skriver ut en menyfrån Wordpress
            wp_nav_menu(

                array(
                    'theme_location' => 'primary', //Vilkekn menyposition som ska användas
                    'container'      => false, //förhindrar att Wordpress skapar en "omslutande" container
                    'fallback_cb'    => false, //Förhindrar att en reservmeny visas om ingen meny tilldelats
                    'depth'          => 1, //En nivå i menyn, inga undernivåer
                )
            );
            ?>
        </nav>
    </header>