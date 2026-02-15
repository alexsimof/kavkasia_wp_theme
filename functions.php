<?php

//   Добавляем расширенные возможности
if ( ! function_exists( 'kavkasia_theme_setup' ) ) :

    function kavkasia_theme_setup() {
        // title-tag
        add_theme_support( 'title-tag' );

        // Миниатюры
        add_theme_support( 'post-thumbnails', array( 'post', 'page', 'testimonials' ) );

        // logo
        add_theme_support( 'custom-logo', [
            'width'      => 220,
            'flex-height' => true,
            'header-text' => 'Kavkasia',
            'unlink-homepage-logo' => true, // WP 5.5
        ] );
        // menu
        register_nav_menus( [
            'header_menu' => 'Меню в шапке',
            'footer_menu' => 'Меню в подвале'
        ] );

    }
endif;
add_action( 'after_setup_theme', 'kavkasia_theme_setup' );


// регестрируем свой тип постов

get_template_part( 'inc/cpt_reviews');

//  Регистрация виджета.
 
function kavkasiatravel_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Соцсети в футоре', 'kavkasiatravel' ),
			'id'            => 'social-sidebar',
			'description'   => esc_html__( 'Добавте виджет сюда...', 'kavkasiatravel' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '',
			'after_title'   => '',
		)
	);
	register_sidebar(
	array(
		'name'          => esc_html__( 'Текст в футоре', 'kavkasiatravel' ),
		'id'            => 'text-sidebar',
		'description'   => esc_html__( 'Добавте виджет сюда...', 'kavkasiatravel' ),
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '',
		'after_title'   => '',
	 )
  );
	register_sidebar(
		array(
			'name'          => esc_html__( 'Соцсети на странице Контакты', 'kavkasiatravel' ),
			'id'            => 'social-contacts-sidebar',
			'description'   => esc_html__( 'Добавте виджет сюда...', 'kavkasiatravel' ),
			'before_widget' => '<div id="%1$s" class="widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '',
			'after_title'   => '',
		)
	);

	register_sidebar(
		array(
			'name'          => esc_html__( 'Банер в футоре', 'kavkasiatravel' ),
			'id'            => 'baners-sidebar',
			'description'   => esc_html__( 'Добавте виджет сюда...', 'kavkasiatravel' ),
			'before_widget' => '<div id="%1$s" class="widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '',
			'after_title'   => '',
		)
	);
}
add_action( 'widgets_init', 'kavkasiatravel_widgets_init' );



// Social_Widget

get_template_part( 'inc/social_widget');



// Подключение стилей и скиптов

function enqueue_kavkasia_theme() {
  wp_enqueue_style( 'style', get_stylesheet_uri() );
  wp_enqueue_style( 'kavkasia-theme', get_template_directory_uri() . '/assets/css/kavkasia-theme.css', 'style');
  wp_enqueue_style( 'Roboto', 'https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap');
  wp_enqueue_style( 'Roboto Slab', 'https://fonts.googleapis.com/css2?family=Roboto+Slab:wght@400;500;700&display=swap');
	wp_deregister_script( 'jquery-core' );
	wp_register_script( 'jquery-core', '//code.jquery.com/jquery-3.6.0.min.js');
	wp_enqueue_script( 'jquery' );
	wp_enqueue_script( 'scripts-popup', get_template_directory_uri() . '/assets/js/scripts.js', null, time(), true);
	
}
add_action( 'wp_enqueue_scripts', 'enqueue_kavkasia_theme' );



// отключаем создание миниатюр файлов для указанных размеров

add_filter( 'intermediate_image_sizes', 'delete_intermediate_image_sizes' );
function delete_intermediate_image_sizes( $sizes ){
	// размеры которые нужно удалить
	return array_diff( $sizes, [
		'medium_large',
		'large',
		'1536x1536',
		'2048x2048',
	] );
}

// Изменение длины обрезаемого текста

add_filter( 'excerpt_length', function(){
	return 24;
} );

// Удаление конструкции [...] на конце

add_filter('excerpt_more', function($more) {
	return ' ... ';
});

// удаляет H2 из шаблона пагинации

add_filter('navigation_markup_template', 'my_navigation_template', 10, 2 );
function my_navigation_template( $template, $class ){
	/*
	Вид базового шаблона:
	<nav class="navigation %1$s" role="navigation">
		<h2 class="screen-reader-text">%2$s</h2>
		<div class="nav-links">%3$s</div>
	</nav>
	*/

	return '
	<nav class="navigation %1$s" role="navigation">
		<div class="nav-links">%3$s</div>
	</nav>    
	';
}

/* Подключает файл стилей к редактору WordPress TinyMCE. В итоге,
при редактировании поста мы будем сразу видеть, как выглядит контент во фронт-энде. */

add_action( 'after_setup_theme', 'my_theme_add_editor_styles' );
function my_theme_add_editor_styles() {

	add_editor_style( 'editor-styles.css' );
	// необходимая поддержка add_theme_support( 'editor-style' ); активируется автоматом
}

//добавление новых кнопок в редактор

function wph_new_buttons($buttons) {
    // $buttons[] = 'fontselect';      //семейство шрифтов
    // $buttons[] = 'fontsizeselect';  //размеры шрифтов
    // $buttons[] = 'styleselect';     //форматы
    $buttons[] = 'cut';             //вырезать
    $buttons[] = 'copy';            //копировать
    $buttons[] = 'paste';           //вставить
    $buttons[] = 'superscript';     //верхний индекс
    $buttons[] = 'subscript';       //нижний индекс
    $buttons[] = 'underline';      // подчеркивание
    
    return $buttons;
}
add_filter("mce_buttons_2", "wph_new_buttons");
