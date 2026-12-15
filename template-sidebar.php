<?php
/*
Template Name: Sida med sidopanel
*/

get_header();
?>

<main>
    <section class="contact">

        <?php
        //Hämtar sidans titel och innehåll från Wordpress
        if (have_posts()) {
            while (have_posts()) {
                the_post();
        ?>

                <h1><?php the_title(); ?></h1>

                <div class="contact-grid">

                    <!--Visar widget-området om det innehåller widgets-->
                    <aside class="contact-info">
                        <?php
                        //Kontrollerar om det finns aktiva widgetar
                        if (is_active_sidebar('sidebar-1')) {
                            //Skriver ut widgetinnehållet. sidebar-1 är identifieraren som registrerats i functions.php
                            dynamic_sidebar('sidebar-1');
                        }
                        ?>
                    </aside>

                    <!-- Visar sidans innehåll från WordPress. -->
                    <div class="contact-content">
                        <?php the_content(); ?>
                    </div>

                </div>

        <?php
            }
        }
        ?>

    </section>
</main>

<?php get_footer(); ?>