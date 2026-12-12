
<!-- STARTSIDA -->

<?php
// Hämtar webbplatsens header från header.php
get_header();
?>

<!--Huvudinnehållet-->
<main class="site-main">

    <!--Innehåll för startsidan-->
    <!--Hero-sektion-->
    <section class="hero">
        <div class="hero-content">
            <p class="hero-tagline">Välkommen till Retroverse</p>
            <h1>Där spelhistorien lever vidare</h1>
            <p>
                Upptäck retrospel och klassiska konsoler från spelens guldålder. Hos Retroverse möts nostalgi och
                spelglädje, med ikoniska spel, klassiska konsoler och arkadupplevelser för både gamla och nya
                spelentusiaster
            </p>
            <!--Länk till produkter. Hämtar adress och sida från wordpress-->
            <a href="<?php echo esc_url(home_url('/sortiment/')); ?>" class="button">
                Utforska sortimentet
            </a>
        </div>
    </section>

   <?php
// Hämtar och visar det redigerbara innehållet från startsidan i Wordpress
if ( have_posts() ) :
    while ( have_posts() ) :
        the_post();
        the_content();
    endwhile;
endif;
?>

    <!--Sektion för nyheter-->
    <section class="latest-news">
        <h2>Senaste nytt från Retroverse</h2>

        <?php
        // Hämtar de två senaste nyhetsinläggen
        // WP_Query används som fråga för att hämta inlägg
        // Sparar resultatet i variabeln $news_query
        $news_query = new WP_Query( array(

            // Anger vilken typ av innehåll vi vill hämta. post betyder vanliga WordPress-inlägg.
            'post_type' => 'post',
            // Anger hur många inlägg som ska hämtas
            'posts_per_page' => 2,
            // Hämtar specifikt från nyheter
            'category_name' => 'nyheter',
        ) );
        ?>

        <div class="news-list">
            <?php

            // KONTROLLERAR OM DET FINNS NÅGRA NYHETSINLÄGG
            
            // have_posts() kontrollerar om frågan innehåller några inlägg
            // Om det finns inlägg loopas dessa igenom
            if ( $news_query->have_posts() ) :


                // while körs så länge det finns fler inlägg att hämta
                // the_post() hämtar nästa inlägg
                while ( $news_query->have_posts() ) :
                    $news_query->the_post();

                    // Skapar ett card för nyhetsinlägget
                    ?>
                    <article class="news-card">

                        <!--Skriver ut publiceringsdatum för nyhetsinlägget-->
                        <p class="news-date">
                            <?php echo esc_html( get_the_date( 'Y-m-d' ) ); ?>
                        </p>

                        <!--Kontrollerar om nyhetsinlägget har en featured bild-->
                        <?php if ( has_post_thumbnail() ) : ?>

                            <!--Visar den bilden för det aktuella inlägget. Medium för bildstorlek-->
                            <?php the_post_thumbnail( 'medium' ); ?>

                        <?php endif; ?>

                        <!--Visar rubriken för nyhetsinlägget -->
                        <h3><?php the_title(); ?></h3>

                        <!--Visar den korta sammanfattningen av nyheten-->
                        <?php the_excerpt(); ?>

                        <!--Länk till den full nyhet -->
                        <a href="<?php echo esc_url( get_permalink() ); ?>" class="text-link">
                            Läs mer
                        </a>

                    </article>
                    <?php

                endwhile;

            else:

                // Visas om det inte finns nyhetsinlägg 
                echo '<p>Det finns inga nyheter att visa just nu.</p>';

            endif;

            // ÅTERSTÄLL WORDPRESS INLÄGGSINFORMATION
            
            // Eftersom separat fråga använts  återställs informationen om inlägget efter loop
            wp_reset_postdata();

            ?>
        </div>

        <!--Länk till sidan med alla nyhetsinlägg-->
        <a href="<?php echo esc_url(home_url('/nyheter/')); ?>" class="text-link">
            Alla nyheter
        </a>
    </section>

</main>

<?php
// Hämtar webbplatsens footer från footer.php
get_footer();
?>