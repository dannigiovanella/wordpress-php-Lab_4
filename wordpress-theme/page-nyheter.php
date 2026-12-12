<!--NYHETSSIDA-->

<?php
// Hämtar webbplatsens header från header.php
get_header();
?>

<!--Huvudinnehållet för nyhetssidan-->
<main class="site-main">

    <!--Rubrik och introduktion till nyhetssidan-->
    <section class="page-intro">
        <h1>Nyheter</h1>
        <p>Nyheter om retrospel och klassisk spelkultur hittar du hos Retroverse. Här håller du dig uppdaterad om
            kommande evenemang, uppdateringar från butiken och annat som händer i vår spelvärld.</p>
    </section>

    <!--Lista med publicerade nyhetsinlägg-->
    <section class="news-overview">

        <?php
        // Skapar en ny fråga till WordPress
        // WP_Query används som fråga för att hämta inlägg
        // Hämtar alla publicerade inlägg av typen post
        // post per page visar att alla matchande inlägg ska hämtas
        $news_query = new WP_Query( array(
            'post_type' => 'post',
            'category_name' => 'nyheter',
            'posts_per_page' => -1,
        ) );
        ?>

        <!--Container för nyhetskorten -->
        <div class="news-list">

            <?php
            // Kontrollerar om det finns några nyhetsinlägg att visa
            if ( $news_query->have_posts() ) :

                // Loopar igenom alla inlägg som hämtats
                while ( $news_query->have_posts() ) :
                    $news_query->the_post();
                    ?>

                    <!--Enskilt nyhetskort-->
                    <article class="news-card">

                        <!--Publiceringsdatum-->
                        <p class="news-date">
                            <?php echo esc_html( get_the_date( 'Y-m-d' ) ); ?>
                        </p>

                        <!--Visar Featured bild om inlägget har en-->
                        <?php if ( has_post_thumbnail() ) : ?>
                            <?php the_post_thumbnail( 'medium' ); ?>
                        <?php endif; ?>

                        <!--Rubrik -->
                        <h2><?php the_title(); ?></h2>

                        <!--Kort utdrag från nyheten-->
                        <?php the_excerpt(); ?>

                        <!--Länk till hela nyhetsinlägget-->
                        <a href="<?php the_permalink(); ?>" class="text-link">
                            Läs mer
                        </a>

                    </article>

                    <?php
                endwhile;

            else:
                // Meddelande som visas om det inte finns några nyheter
                echo '<p>Det finns inga nyheter att visa just nu.</p>';
            endif;

            // ÅTERSTÄLL WORDPRESS INLÄGGSINFORMATION
            
            // Eftersom separat fråga använts  återställs informationen om inlägget efter loop
            wp_reset_postdata();
            ?>

        </div>

    </section>

</main>

<?php
// Hämtar webbplatsens footer från footer.php.
get_footer();
?>