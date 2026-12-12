<!--SORTIMENTSSIDA-->

<?php
// Hämtar webbplatsens header
get_header();
?>

<!--Huvudinnehållet för sortimentssida-->
<main class="site-main">

    <section class="page-intro">
        <h1>Vårt sortiment</h1>

        <!--introduktion till sortimentet-->
        <p>
            Utforska vårt sortiment av klassiska retrospel och spelkonsoler.
            Här hittar du spel och konsoler från flera generationer, med något
            för både nostalgiska spelare och nya entusiaster.
        </p>
    </section>


    <!--KLASSISKA SPEL-->

    <!--Sektion för klassiska spel-->
    <section class="featured-products">

        <h2>Klassiska spel</h2>

        <?php
        // skapar fråga till WordPress med  WP_Query.
        // Fråga används för att hämta de produkter som tillhör kategorin klassiska spel
        $games_query = new WP_Query( array(

            //Anger vilken typ av innehåll som ska hämtas
            //post innebär att wordpress hämtar vanliga inlägg
            'post_type' => 'post',

            //Anger vilken kategori som ska hämtas
            //kategorins slug som skapades i admin används
            'category_name' => 'klassiska-spel',

            //Anger hur många inlägg som ska hämtas
            // -1 innebär att alla matchande inlägg hämtas
            'posts_per_page' => -1,
        ) );
        ?>

        <div class="product-list">

            <?php
            // Kontrollerar om det finns några produkter att visa
            if ( $games_query->have_posts() ) :

                // Loopar igenom produkterna som har hämtats så länge det finns inlägg
                while ( $games_query->have_posts() ) :

                    // Hämtar nästa inlägg i resultatet och gör att wordpress funktioner kan visa information
                    $games_query->the_post();
                    ?>

                    <!--Enskilt produktkort-->
                    <article class="product-card">

                        <!--Produktbild om det finns. Mellanstor bild-->
                        <?php if ( has_post_thumbnail() ) : ?>
                            <?php the_post_thumbnail( 'medium' ); ?>
                        <?php endif; ?>

                        <!--Produktens namn-->
                        <h3><?php the_title(); ?></h3>

                        <!--Produktens beskrivning-->
                        <?php the_excerpt(); ?>


                        <!--Hämtar och visar produktens pris-->
                        <?php
                        // Hämtar värdet från produktens anpassade fält price
                        // get_the_ID hämtar id för inlägget
                        // get_post_meta hämtar värdet från det angivna fältet
                        // true innebär ett enda värde.
                        $product_price = get_post_meta( get_the_ID(), 'price', true );

                        // Kontrollerar att produkten har ett pris angivet.
                        if ( $product_price ) :
                            ?>
                            <!-- Visar produktens pris -->
                            <p class="product-price">
                                <?php echo esc_html( $product_price ); ?>
                            </p>
                        <?php endif; ?>

                    </article>

                    <?php
                endwhile;

            else:
                // Meddelande om kategorin saknar produkter
                echo '<p>Det finns inga produkter i denna kategori ännu.</p>';
            endif;


            //ÅTERSTÄLL WORDPRESS INLÄGGSINFORMATION
            
            // Eftersom separat fråga använts  återställs informationen om inlägget efter loop
            wp_reset_postdata();
            ?>

        </div>

    </section>



    <!--KONSOLER-->
    <!--Sektion för konsoler-->
    <section class="featured-products">

        <h2>Konsoler</h2>

        <?php
        //skapar fråga till WordPress med  WP_Query.
        //Fråga används för att hämta de produkter som tillhör kategorin konsoler
        $consoles_query = new WP_Query(array(

            //Anger vilken typ av innehåll som ska hämtas
            //post innebär att wordpress hämtar vanliga inlägg
            'post_type' => 'post',

            //Anger vilken kategori som ska hämtas
            //kategorins slug som skapades i admin används
            'category_name' => 'konsoler',

            //Anger hur många inlägg som ska hämtas
            // -1 innebär att alla matchande inlägg hämtas
            'posts_per_page' => -1
        ));
        ?>

        <div class="product-list">

            <?php
            //Kontrollerar om det finns några produkter att visa
            if ($consoles_query->have_posts()):

                //Loopar igenom produkterna som har hämtats så länge det finns inlägg
                while ($consoles_query->have_posts()):

                    //Hämtar nästa inlägg i resultatet och gör att wordpress funktioner kan visa information
                    $consoles_query->the_post();
                    ?>

                    <!--Enskilt produktkort-->
                    <article class="product-card">

                        <!--Produktbild om det finns. Mellanstor bild-->
                        <?php if (has_post_thumbnail()): ?>
                            <?php the_post_thumbnail('medium'); ?>
                        <?php endif; ?>

                        <!--Produktens namn-->
                        <h3>
                            <?php the_title(); ?>
                        </h3>

                        <!--Produktens beskrivning-->
                        <?php the_excerpt(); ?>

                        <!--Hämtar och visar produktens pris-->
                        <?php
                        //Hämtar värdet från produktens anpassade fält price
                        //get_the_ID hämtar id för inlägget
                        //get_post_meta hämtar värdet från det angivna fältet
                        //true innebär ett enda värde.
                        $product_price = get_post_meta(get_the_ID(), 'price', true);

                        // Kontrollerar att produkten har ett pris angivet.
                        if ($product_price):
                            ?>
                            <!-- Visar produktens pris -->
                            <p class="product-price">
                                <?php echo esc_html($product_price); ?>
                            </p>
                        <?php endif; ?>

                    </article>

                    <?php
                endwhile;

            else:
                // Meddelande om kategorin saknar produkter
                echo '<p>Det finns inga produkter i denna kategori ännu.</p>';
            endif;


            //ÅTERSTÄLL WORDPRESS INLÄGGSINFORMATION
            
            // Eftersom separat fråga använts  återställs informationen om inlägget efter loop
            wp_reset_postdata();
            ?>

        </div>


    </section>
</main>

<?php
//Hämtar webbplatsens footer
get_footer();
?>