<!--OM OSS-SIDA-->

<?php
// Hämtar webbplatsens header från header.php
get_header();
?>

<!--Huvudinnehållet för vanliga WordPress-sidor-->
<main class="site-main">

    <!--Container för sidans två kolumner-->
    <div class="page-with-sidebar">

        <!--Vänster kolumn med sidans huvudinnehåll-->
        <div class="page-content">

            <?php
            // Kontrollerar om WordPress har hittat en sida att visa (have posts)
            // the_post() hämtar nästa sida och gör dess innehåll tillgängligt
            if ( have_posts() ) :

                // Hämtar den aktuella sidan
                while ( have_posts() ) :
                    the_post();
                    ?>

                    <!--Container för innehållet för den aktuella sidan-->
                    <article class="page-article">

                        <!--Sidans rubrik från wordpress-->
                        <h1><?php the_title(); ?></h1>

                        <!--Visar sidans innehåll från WordPress-->
                        <?php the_content(); ?>

                    </article>

                    <?php
                endwhile;
            endif;
            ?>
        </div>

        <!--Höger kolumn med sidopanelens widgets-->
        <?php get_sidebar(); ?>

    </div>
</main>

<?php
// Hämtar webbplatsens footer från footer.php.
get_footer();
?>