<!--KONTAKTSIDA-->

<?php
// Hämtar webbplatsens header från header.php
get_header();
?>

<!--Huvudinnehållet på kontaktsidan-->
<main class="site-main">

    <?php
    // Kontrollerar om WordPress har något innehåll att visa
    // Hämtar innehållet från kontaktsidan i WordPress
    // Loopar igenom så länge det finns innehåll
    // the_post() gör sidans innehåll tillgängligt för WordPress funktioner
    if ( have_posts() ) :
        while ( have_posts() ) :
            the_post();
            ?>
            <!--Kontaktsektionens innehåll-->
            <article class="contact-page">

                <!--hämtar sidans rubrik från wordpress -->
                <h1><?php the_title(); ?></h1>

                <!-- Visar innehållet som har lagts till i wordpress-redigeraren-->
                <?php the_content(); ?>
            </article>

            <?php
            // Avslutar loop
        endwhile;
    endif;
    ?>

</main>

<?php
// Hämtar webbplatsens footer från footer.php
get_footer();
?>