<!--Laddar sidhuvudet, är en standardmall för de sidor som inte använder en särskild mall-->
<?php get_header(); ?>

<main>
    <section class="page-content">

        <?php
        //Hämtar och visar innehållet från aktuell sida, om det finns
        if (have_posts()) {
            //Uppreprar koden så länge den finns kvar
            while (have_posts()) {
                //Förbereder nästa innehåll i denna loop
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