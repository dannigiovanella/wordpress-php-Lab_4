<!--ENSKILDA INLÄGG-->

<?php
//Hämtar webbplatsens header från header.php
get_header();
?>

<!--Sidans huvudinnehåll-->
<main class="site-main">

    <!--Innehåll för det enskilda nyhetsinlägget -->


    <?php
    // Kontrollerar om wordpress hittat ett inlägg som går att visa
    if ( have_posts() ) :

        // Hämtar inlägget
        // while körs så länge det finns fler inlägg att hämta
        // the_post() hämtar nästa inlägg
        while ( have_posts() ) :
            the_post();
            ?>

            <!--Visar det aktuella nyhetsinlägget-->
            <article class="single-news">

                <!--nyhetens rubrik-->
                <h1>
                    <?php the_title(); ?>
                </h1>

                <!--publiceringsdatum-->
                <!--Skriver ut och hämtar datum med get the date med format år, månad, dag-->
                <p class="news-date">
                    <?php echo esc_html( get_the_date( 'Y-m-d' ) ); ?>
                </p>

                <!--Kontrollerar om nyhetsinlägget har en featured bild-->
                <?php if ( has_post_thumbnail() ) : ?>

                    <!--Visar bilden i större format-->
                    <?php the_post_thumbnail( 'large' ); ?>

                <?php endif; ?>

                    <!--Visar hela innehållet (content) i nyhetsinlägget-->
                    <div class="single-news-content">
                        <?php the_content(); ?>
                    </div>

                <!--Länk tillbaka till sidan för alla nyheter. Hämtar adress och sida från wordpress-->
                <a href="<?php echo esc_url( home_url( '/nyheter/' ) ); ?>" class="text-link">
                    Tillbaka till alla nyheter
                </a>

            </article>


            <?php
        endwhile;

    endif;
    ?>

</main>

<?php
// Hämtar webbplatsens footer från footer.php
get_footer();
?>