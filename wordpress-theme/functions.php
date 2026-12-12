<?php

// Grundläggande inställningar för WordPress-temat

// TITEL OCH MENYER

/* Funktion retroverse_setup för att hantera inställningar för temat
för att kunna fungera*/
function retroverse_setup() {
    // Aktiverar WordPress hantering av webbplatsens titel i head
    // Gör att varje sida kan få egen titel
    add_theme_support( 'title-tag' );

    // Aktiverar stöd för bilder till inlägg (Featured image)
    // Detta gör det möjligt att välja bild som kan visas i olika sidmallar
    add_theme_support( 'post-thumbnails' );


    // Registrerar menyplatser som temat har
    // Dessa finns i array
    // Detta gör att menyer kan skapas och tilldelas dessa platser via admin i Wordpress
    // Menyer visas som Huvudmeny och Sidfotsmeny i WP
    register_nav_menus( array(

        // Huvudmenyn visas i webbplatsens header
        'main-menu' => __( 'Huvudmeny', 'retroverse' ),

        // Footermenyn visas längst ned på webbplatsen. (bara 1 länk hittils som planeras för sida om AI)
        'footer-menu' => __( 'Sidfotsmeny', 'retroverse' ),

    ) );

}

// after_setup_theme - Kör temats inställningar när WordPress startar upp temat
add_action( 'after_setup_theme', 'retroverse_setup' );



//CSS

/* Funktion för att ladda CSS-fil på webbplatsen
Laddas in med wp_enqueue_style() istället för länk i HTML*/

function retroverse_enqueue_styles() {

    // get_template_directory_uri() - Hämtar sökvägen till den aktiva temamappen och lägger till sökvägen till CSS-fil
    $css_file = get_template_directory_uri() . '/css/style.css';

    // Laddar in css-fil
    // Första värdet är ett unikt namn för stilmallen: retroverse_style
    // Andra värdet är sökvägen till css-filen
    // Tredje värdet anger eventuella beroenden
    // Fjärde värdet anger versionen på stilmallen
    // Femte värdet anger var stilmallen ska laddas
    wp_enqueue_style(
        'retroverse-style',
        $css_file,
        array(),
        '1.0',
        'all'
    );
}

// Kopplar funktionen till wp_enqueue_scripts som då laddar stilmall när WP förbereder css och JS
add_action( 'wp_enqueue_scripts', 'retroverse_enqueue_styles' );


// SIDOPANEL OCH WIDGETS

// Registrerar ett widgetområde för sidopanel
function retroverse_widgets_init() {

    // Skapar en widgetplats som kan fyllas med innehåll i admingränssnitt
    register_sidebar( array(

        // Namn på sidopanel som visas i adminpanel
        'name' => __( 'Sidopanel', 'retroverse' ),

        // Unikt id som används för att koppla widgetområdet till temat
        'id' => 'sidebar-1',

        // Beskrivning av vad widgetområdet används till
        'description' => __( 'Widgets som visas i sidopanelen.', 'retroverse' ),

        // HTML som läggs före varje widget
        'before_widget' => '<section id="%1$s" class="widget %2$s">',

        // HTML som avslutar varje widget
        'after_widget' => '</section>',

        // HTML som läggs före widgetens rubrik
        'before_title' => '<h2 class="widget-title">',

        // HTML som avslutar widgetens rubrik
        'after_title' => '</h2>',
    ) );
}

// Kopplar funktionen till widgets_init. då registreras widgetområdet när wordpress laddar widgets
add_action( 'widgets_init', 'retroverse_widgets_init' );
