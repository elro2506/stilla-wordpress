<?php

//Laddar in temats CSS-fil, min egen php-funktion.
function stilla_styles()
{
    //Wordpress funktion för att ladda in CSS-filer
    wp_enqueue_style(
        //Skapar ett namn för att kunna identifiera stilmallen i Wordpress
        'stilla-style',
        //URL-adressen till temamappen och CSS-filen
        get_template_directory_uri() . '/css/style.css'
    );
}

//En "hook" (bestämd punkt i Wordpress körning där man kan koppla in egen kod) som berättar när en funktion ska köras, så att Wordpress hanterar inladdningen av stilmallen
add_action('wp_enqueue_scripts', 'stilla_styles');


//Registrering av menyer och stöd för funktioner i temat
function stilla_menus()
{
    // Registrerar webbplatsens menyer.
    register_nav_menus(
        array(
            //Ger namn till varje värde
            'primary' => 'Huvudmeny',
            'footer'  => 'Sidfotsmeny',
        )
    );

    //Aktivering av funktioner som temat ska ha stöd för
    //Gör det möjligt att använda utvalda bilder på inlägg och sidor
    add_theme_support('post-thumbnails');
    //Låter WordPress hantera sidans titel dynamiskt och generera sidtitlar
    add_theme_support('title-tag');
}
//Annan "hook" för att Wordpress läser in temats funkjtioner
add_action('after_setup_theme', 'stilla_menus');


//Registrerar en widget-area för sidmallen med sidopanel
function stilla_widgets()
{
    //Registrerar ett område där själva administratören kan lägga till widgets
    register_sidebar(
        array(
            'name'          => 'Sidopanel',
            'id'            => 'sidebar-1',
            'description'   => 'Sidopanel för kompletterande information.',
            //HTML-kod framför varje widget
            'before_widget' => '<div class="widget">',
            //Stängade HTML-kod för widgeten
            'after_widget'  => '</div>',
            'before_title'  => '<h2>',
            'after_title'   => '</h2>',
        )
    );
}

//Registrerar widget-området
add_action('widgets_init', 'stilla_widgets');
