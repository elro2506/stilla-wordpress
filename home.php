<!--Mall för sidan som valts som inläggssida under Inställningar > Läsa i WordPress-->
<?php get_header(); ?>

<main>
    <section class="news-page">
        <h1>Inspiration &amp; nyheter</h1>
        <p>Det senaste från STILLA – nyheter, inspiration och inredningstips.</p>

        <?php
        // Hämtar och visar publicerade nyhetsinlägg.
        if (have_posts()) {
            while (have_posts()) {
                the_post();
        ?>

                <article class="news-article" id="nyhet-<?php the_ID(); ?>">

                    <?php
                    if (has_post_thumbnail()) {
                        the_post_thumbnail('large');
                    }
                    ?>

                    <time datetime="<?php echo esc_attr(get_the_date('Y-m-d')); ?>">
                        <?php echo esc_html(get_the_date()); ?>
                    </time>

                    <h2><?php the_title(); ?></h2>

                    <?php the_content(); ?>



                </article>

        <?php
            }

            //Navigering mellan äldre och nyare inlägg, man kan välja sida om det finns flera nyheter
            the_posts_pagination();
        }
        ?>

    </section>
</main>

<?php get_footer(); ?>