<?php get_header(); ?>

<main>

    <?php
    // Hämtar startsidans innehåll.
    if (have_posts()) {
        while (have_posts()) {
            the_post();
    ?>

            <!-- Visar startsidans utvalda bild -->
            <div class="hero">
                <?php
                //kontrollerar om bild finns
                if (has_post_thumbnail()) {
                    //Skriver ut bilden i full storlek
                    the_post_thumbnail('full');
                }
                ?>
            </div>

            <?php the_content(); ?>

    <?php
        }
    }
    ?>
    <!-- Visar de två senaste nyheterna på startsidan -->
    <section class="news">
        <h2>Inspiration &amp; nyheter</h2>

        <div class="news-grid">

            <?php
            //Hämtar de två senaste publicerade inläggen, detta uppdateras automatiskt när nya inlägg publiceras
            //Skapar ny förfrågan efter innehållet
            $news = new WP_Query(
                array(
                    //Jag vill hämta inlägg, inte sidor
                    'post_type'      => 'post',
                    //Begränsa till 2 inlägg
                    'posts_per_page' => 2,
                    //Hämta bara de som är publicerade
                    'post_status'    => 'publish',
                )
            );

            if ($news->have_posts()) {
                while ($news->have_posts()) {
                    $news->the_post();
            ?>

                    <article class="news-item">

                        <?php
                        if (has_post_thumbnail()) {
                            //Skriver ut utvald bild i stor storlek
                            the_post_thumbnail('large');
                        }
                        ?>

                        <time datetime="<?php echo esc_attr(get_the_date('Y-m-d')); ?>">
                            <?php echo esc_html(get_the_date()); ?>
                        </time>

                        <h3><?php the_title(); ?></h3>

                        <?php the_excerpt(); ?>

                        <a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) . '#nyhet-' . get_the_ID() ); ?>">Läs mer →</a>

                    </article>

            <?php
                }
            }

            // Återställer WordPress ordinarie sidinformation.
            wp_reset_postdata();
            ?>

        </div>
        <!--Hämtar ID-numret för sidan som jag valt som inläggssidan i Wordpress och hämtar sedan sidans URL. 
        Detta är konfiguerat i adminsidan i Wordpress-->
        <a href="<?php echo esc_url(get_permalink(get_option('page_for_posts'))); ?>" class="button">
            Visa alla nyheter
        </a>
    </section>
</main>

<?php get_footer(); ?>