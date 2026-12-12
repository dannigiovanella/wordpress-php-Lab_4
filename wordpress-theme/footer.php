<!--FOOTER-->

<!--Webbplatsens footer med företagsinformation och kontaktuppgifter-->
<footer class="site-footer">

    <!--Information om företage -->
    <div class="footer-section">

        <!--hämtar webbplatsens namn från Wordpress-->
        <h3>
            <?php echo esc_html( get_bloginfo( 'name' ) ); ?>
        </h3>

        <!--Visar copyright och hämtar automatiskt år-->
        <p>&copy;
            <?php echo date( 'Y' ); ?>
            <?php echo esc_html( get_bloginfo( 'name' ) ); ?>
        </p>

    </div>

    <!--Kontaktuppgifte-->
    <div class="footer-section">
        <h3>Kontakta oss</h3>
        <p>E-post: <a href="mailto:info@retroverse.se">info@retroverse.se</a></p>
        <p>Adress: Storgatan 12, 453 30 Borås</p>
    </div>

    <!--Övriga länkar och information-->
    <div class="footer-section">

        <!-- Rubrik för sektionen -->
        <h3>Övrigt</h3>

        <?php
        // Visar menyn som har menyplatsen footer-menu
        wp_nav_menu( array(

            // Anger vilken registrerad menyplats som ska visas
            'theme_location' => 'footer-menu',

            // Tar bort WordPress standardbehållare runt menyn
            'container' => false,

            // Visar inget meddelande om meny har tilldelats platsen
            'fallback_cb' => false,

        ) );
        ?>

    </div>

</footer>

<?php
//wp_footer() ger möjlighet att lägga till ex Javascript innan sidans body avslutas
wp_footer(); ?>

</body>

</html>