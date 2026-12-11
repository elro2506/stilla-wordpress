<?php

//Laddar in temats CSS-fil.
function stilla_styles() {
    wp_enqueue_style(
        'stilla-style',
        get_template_directory_uri() . '/css/style.css'
    );
}

add_action( 'wp_enqueue_scripts', 'stilla_styles' );