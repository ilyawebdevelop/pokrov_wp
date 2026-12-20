<?php
/**
 * Custom post types.
 *
 * @package pokrov
 */

/**
 * Register custom post types without archive and single pages.
 * Used only as content containers for repeated blocks.
 */
function pokrov_register_post_types() {
	register_post_type(
		'portfolio',
		array(
			'labels'              => array(
				'name'          => esc_html__( 'Кейсы', 'pokrov' ),
				'singular_name' => esc_html__( 'Кейс', 'pokrov' ),
				'add_new'       => esc_html__( 'Добавить кейс', 'pokrov' ),
				'add_new_item'  => esc_html__( 'Добавить новый кейс', 'pokrov' ),
				'edit_item'     => esc_html__( 'Редактировать кейс', 'pokrov' ),
				'new_item'      => esc_html__( 'Новый кейс', 'pokrov' ),
				'view_item'     => esc_html__( 'Просмотреть кейс', 'pokrov' ),
				'search_items'  => esc_html__( 'Искать кейсы', 'pokrov' ),
				'not_found'     => esc_html__( 'Кейсы не найдены', 'pokrov' ),
				'menu_name'     => esc_html__( 'Кейсы', 'pokrov' ),
			),
			'public'              => true,
			'has_archive'         => false,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'show_in_nav_menus'   => false,
			'rewrite'             => false,
			'show_in_rest'        => true,
			'supports'            => array( 'title', 'page-attributes' ),
			'menu_icon'           => 'dashicons-portfolio',
		)
	);

	register_post_type(
		'reviews',
		array(
			'labels'              => array(
				'name'          => esc_html__( 'Отзывы', 'pokrov' ),
				'singular_name' => esc_html__( 'Отзыв', 'pokrov' ),
				'add_new'       => esc_html__( 'Добавить отзыв', 'pokrov' ),
				'add_new_item'  => esc_html__( 'Добавить новый отзыв', 'pokrov' ),
				'edit_item'     => esc_html__( 'Редактировать отзыв', 'pokrov' ),
				'new_item'      => esc_html__( 'Новый отзыв', 'pokrov' ),
				'view_item'     => esc_html__( 'Просмотреть отзыв', 'pokrov' ),
				'search_items'  => esc_html__( 'Искать отзывы', 'pokrov' ),
				'not_found'     => esc_html__( 'Отзывы не найдены', 'pokrov' ),
				'menu_name'     => esc_html__( 'Отзывы', 'pokrov' ),
			),
			'public'              => true,
			'has_archive'         => false,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'show_in_nav_menus'   => false,
			'rewrite'             => false,
			'show_in_rest'        => true,
			'supports'            => array( 'title', 'page-attributes' ),
			'menu_icon'           => 'dashicons-star-filled',
		)
	);
}
add_action( 'init', 'pokrov_register_post_types' );
