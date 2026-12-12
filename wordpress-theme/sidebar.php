<!--SIDOPANEL-->

<?php
// Kontrollerar om widgetområdet Sidopanel har några aktiva widgets
if ( is_active_sidebar('sidebar-1') ) :
    ?>

    <!--Container för sidopanel-->
    <aside class="site-sidebar">

        <?php
        // Visar innehållet från widgetområdet som registrerades i functions.php
        // dynamic_sidebar hämtar och skriver automatiskt widgets som användare har lagts till via adminpanel
        dynamic_sidebar( 'sidebar-1' );
        ?>

    </aside>

    <?php
endif;
?>