<?php


/**
 * Добавление нового виджета Social_Widget (Социальные сети)
 */
class Social_Widget extends WP_Widget {

	// Регистрация виджета используя основной класс
	function __construct() {
		// вызов конструктора выглядит так:
		// __construct( $id_base, $name, $widget_options = array(), $control_options = array() )
		parent::__construct(
			'social_widget', // ID виджета, если не указать (оставить ''), то ID будет равен названию класса в нижнем регистре: social_widget
			'Социальные сети',
			array( 'description' => 'Социальные сети', 'classname' => 'widget-social', )
		);

		// скрипты/стили виджета, только если он активен

		if ( is_active_widget( false, false, $this->id_base ) || is_customize_preview() ) {
			add_action('wp_enqueue_scripts', array( $this, 'add_social_widget_scripts' ));
			add_action('wp_head', array( $this, 'add_social_widget_style' ) );
		}
	}

	/**
	 * Вывод виджета во Фронт-энде
	 *
	 * @param array $args     аргументы виджета.
	 * @param array $instance сохраненные данные из настроек
	 */
	function widget( $args, $instance ) {

		$facebook = $instance['facebook'];
		$instagram = $instance['instagram'];
		$telegram = $instance['telegram'];
		$youtube = $instance['youtube'];

		
		if ( ! empty( $facebook ) ) {
			echo '<a target= "_blank" class="widget-link-facebook" href="' . $facebook . '">
			<img src="' . get_template_directory_uri() . '/assets/images/fb-icon.png" alt="Иконка фейсбука" class="widget-social-facebook"></a>';
		}
		if ( ! empty( $instagram ) ) {
			echo '<a target= "_blank" class="widget-link-insta" href="' . $instagram . '">
			<img src="' . get_template_directory_uri() . '/assets/images/insta-icon.png" alt="Иконка инстаграм" class="widget-social-insta"></a>';
		}
		if ( ! empty( $telegram ) ) {
			echo '<a target= "_blank" class="widget-link-telegram" href="' . $telegram . '">
			<img src="' . get_template_directory_uri() . '/assets/images/telegram-icon.png" alt="Иконка телеграм" class="widget-social-telegram"></a>';
		}
		if ( ! empty( $youtube ) ) {
			echo '<a target= "_blank" class="widget-link-youtube" href="' . $youtube . '">
			<img src="' . get_template_directory_uri() . '/assets/images/youtube-icon.png" alt="Иконка ютюба" class="widget-social-youtube"></a>';
		}
		
		echo $args['after_widget'];
	}

	/**
	 * Админ-часть виджета
	 *
	 * @param array $instance сохраненные данные из настроек
	 */
	function form( $instance ) {
		
		$facebook = @ $instance['facebook'] ?: '';
		$instagram = @ $instance['instagram'] ?: '';
		$telegram = @ $instance['telegram'] ?: '';
		$youtube = @ $instance['youtube'] ?: '';

		?>
		
    <p>
			<label for="<?php echo $this->get_field_id( 'facebook' ); ?>"><?php _e( 'Ссылка на Facebook:' ); ?></label> 
			<input class="widefat" id="<?php echo $this->get_field_id( 'facebook' ); ?>" name="<?php echo $this->get_field_name( 'facebook' ); ?>" type="text" value="<?php echo esc_attr( $facebook ); ?>">
		</p>
		<p>
			<label for="<?php echo $this->get_field_id( 'instagram' ); ?>"><?php _e( 'Ссылка на Instagram:' ); ?></label> 
			<input class="widefat" id="<?php echo $this->get_field_id( 'instagram' ); ?>" name="<?php echo $this->get_field_name( 'instagram' ); ?>" type="text" value="<?php echo esc_attr( $instagram ); ?>">
		</p>
    <p>
			<label for="<?php echo $this->get_field_id( 'telegram' ); ?>"><?php _e( 'Ссылка на telegram:' ); ?></label> 
			<input class="widefat" id="<?php echo $this->get_field_id( 'telegram' ); ?>" name="<?php echo $this->get_field_name( 'telegram' ); ?>" type="text" value="<?php echo esc_attr( $telegram ); ?>">
    </p>
		<p>
			<label for="<?php echo $this->get_field_id( 'youtube' ); ?>"><?php _e( 'Ссылка на Youtube:' ); ?></label> 
			<input class="widefat" id="<?php echo $this->get_field_id( 'youtube' ); ?>" name="<?php echo $this->get_field_name( 'youtube' ); ?>" type="text" value="<?php echo esc_attr( $youtube ); ?>">
		</p>

		<?php 
	}

	/**
	 * Сохранение настроек виджета. Здесь данные должны быть очищены и возвращены для сохранения их в базу данных.
	 *
	 * @see WP_Widget::update()
	 *
	 * @param array $new_instance новые настройки
	 * @param array $old_instance предыдущие настройки
	 *
	 * @return array данные которые будут сохранены
	 */
	function update( $new_instance, $old_instance ) {
		$instance = array();

		$instance['facebook'] = ( ! empty( $new_instance['facebook'] ) ) ? strip_tags( $new_instance['facebook'] ) : '';
		$instance['instagram'] = ( ! empty( $new_instance['instagram'] ) ) ? strip_tags( $new_instance['instagram'] ) : '';
		$instance['telegram'] = ( ! empty( $new_instance['telegram'] ) ) ? strip_tags( $new_instance['telegram'] ) : '';
		$instance['youtube'] = ( ! empty( $new_instance['youtube'] ) ) ? strip_tags( $new_instance['youtube'] ) : '';

		return $instance;
	}

	// скрипт виджета
	function add_social_widget_scripts() {
		// фильтр чтобы можно было отключить скрипты
		if( ! apply_filters( 'show_my_widget_script', true, $this->id_base ) )
			return;

		$theme_url = get_stylesheet_directory_uri();

		wp_enqueue_script('my_widget_script', $theme_url .'/my_widget_script.js' );
	}

	// стили виджета
	function add_social_widget_style() {
		// фильтр чтобы можно было отключить стили
		if( ! apply_filters( 'show_my_widget_style', true, $this->id_base ) )
			return;
		?>
		<style type="text/css">
			.my_widget a{ display:inline; }
		</style>
		<?php
	}

}

// конец класса Social_Widget

// регистрация Social_Widget в WordPress

function register_social_widget() {
	register_widget( 'Social_Widget' );
}

add_action( 'widgets_init', 'register_social_widget' );

