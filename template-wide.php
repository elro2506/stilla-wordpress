<?php
/*
Template name: Bred innehållssida
*/

get_header();
?>

<main>
    <!--Bredare innehållsyta än standardmallen-->
    <section class="wide-content">

        <?php
        // Hämtar och visar innehållet från aktuell sida.
        if (have_posts()) {
            while (have_posts()) {
                the_post();
        ?>

                <h1><?php the_title(); ?></h1>

                <?php the_content(); ?>

        <?php
            }
        }
        ?>

    </section>
</main>

<?php get_footer(); ?>