<!--Laddar php-->
<?php get_header(); ?>

<main>
    <section class="page-content">

        <?php
        //Kontrollerar om det finns innehåll att visa.
        if (have_posts()) {
            //Loopar igenom innehållet från WordPress.
            while (have_posts()) {
                the_post();
        ?>
                <!--Skriver ut titeln-->
                <h1><?php the_title(); ?></h1>
                <!--Skriver ut innehållet-->
                <?php the_content(); ?>

        <?php
            }
        } else {
            //Visas om det inte finns något innehåll.
            echo '<p>Inget innehåll hittades.</p>';
        }
        ?>

    </section>
</main>
<!--Laddar footer.php-->
<?php get_footer(); ?>