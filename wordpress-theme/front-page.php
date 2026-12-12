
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

    <!--Presentation av butiken-->
    <section class="intro-section">
        <h2>Mer än bara en spelbutik</h2>
        <p>
            Retroverse är en mötesplats för alla som älskar
            retrospel och spelkultur. Vi samlar klassiska spel,
            konsoler och arkadprodukter under ett och samma tak.
            Oavsett om du vill återuppleva gamla favoriter eller
            upptäcka spelhistorien för första gången finns det
            något för dig hos oss.
        </p>
        <!--Länk till om oss-sidan. Hämtar adress och sida från wordpress-->
        <a href="<?php echo esc_url(home_url('/om-oss/')); ?>" class="text-link">Läs mer om oss</a>
    </section>

    <!--Utvalda produkter-->
    <section class="featured-products">
        <h2>Upptäck vårt sortiment</h2>


        <!--Container för produktlista-->
        <div class="product-list">

            <!--Container för produkter/spel-->
            <!--Länk till produkter. Hämtar adress och sida från wordpress-->
            <!--Hämtar bild via bildens sökväg och adress till temat.-->
            <a href="<?php echo esc_url(home_url( '/sortiment/' )); ?>" class="product-card">
                <img src="<?php echo esc_url( get_template_directory_uri() . '/images/products/kategori1.jpg' ); ?>"
                    alt="Samling av klassiska retrospel i hylla">
                <h3>Klassiska spel</h3>
                <p>
                    Återupptäck gamla favoriter och hitta nya
                    klassiker till din samling.
                </p>
            </a>

            <!--Container för produkter/konsoler-->
            <!--Länk till produkter. Hämtar adress och sida från wordpress-->
            <!--Hämtar bild via bildens sökväg och adress till temat.-->
            <a href="<?php echo esc_url( home_url( '/sortiment/' ) ); ?>" class="product-card">
                <img src="<?php echo esc_url( get_template_directory_uri() . '/images/products/kategori2.jpg' ); ?>"
                    alt="Äldre spelkonsol">
                <h3>Retro­konsoler</h3>
                <p>
                    Spela på klassiska konsoler från flera
                    generationer av spelhistoria.
                </p>
            </a>

        </div>

    </section>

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
            if ( $news_query->have_posts() ):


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