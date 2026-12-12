<!--HEADER-->

<!DOCTYPE html>

<!--Hämtar språkinställningar från WordPress-->
<html <?php language_attributes(); ?>>

<head>
    <!--Hämtar  teckenkodning från WordPress-->
    <meta charset="<?php bloginfo('charset'); ?>">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <?php
    //wp_head() gör det möjligt för WordPress och tillägg att lägga till ex stilmallar och annat head.
    wp_head();
    ?>
</head>

<!--body_class() lägger automatiskt till CSS-klasser beroende på vilken typ av sida som visas -->

<body <?php body_class(); ?>>

    <?php
    //wp_body_open() ger WordPress och tillägg möjlighet att lägga till innehåll när body öppnats
    wp_body_open();
    ?>

    <!--Header med logo och navigatonsmeny-->
    <header class="site-header">

        <!--Logo med länk till startsida-->
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo">

            <!--Hämtar webbplatsens namn från Wordpress-inställningarna-->
            <span><?php echo esc_html( get_bloginfo( 'name' ) ); ?></span>

        </a>

        <!--Navigeringsmeny-->
        <nav class="site-nav">

            <?php
            // Visar menyn som har menyplatsen main-menu
            // Menyn skapas och hanteras med WordPress adminpanel
            wp_nav_menu( array(

                //Anger vilken  menyplats som ska visas
                'theme_location' => 'main-menu',

                //Tar bort WordPress standardbehållare runt menyn
                'container' => false,
            ) );
            ?>

        </nav>


    </header>