<?php
/**
 * Page/post meta fields (Carbon Fields).
 *
 * @package pokrov
 */

use Carbon_Fields\Container;
use Carbon_Fields\Field;

add_action( 'carbon_fields_register_fields', 'pokrov_register_metaboxes' );

/**
 * Register page meta fields.
 */
function pokrov_register_metaboxes() {
	Container::make( 'post_meta', esc_html__( 'Настройки страницы', 'pokrov' ) )
		->where( 'post_type', 'IN', array( 'page', 'post' ) )
		->add_fields(
			array(
				Field::make( 'select', 'page_header_variant', esc_html__( 'Вариант шапки', 'pokrov' ) )
					->set_options(
						array(
							'auto'    => esc_html__( 'Авто (главная — прозрачная, остальные — на светлом фоне)', 'pokrov' ),
							'default' => esc_html__( 'Прозрачная (белый логотип)', 'pokrov' ),
							'white'   => esc_html__( 'Светлый фон (тёмный логотип)', 'pokrov' ),
							'black'   => esc_html__( 'Прозрачная (тёмный логотип)', 'pokrov' ),
						)
					),
			)
		);

	/*
	 * Главная страница.
	 * Контейнер показывается только у страниц с шаблоном front-page.php («main page»).
	 * Для других шаблонов (page-contacts.php, page-article.php и т.д.) добавляйте
	 * свои контейнеры по тому же образцу с show_on_template().
	 */
	Container::make( 'post_meta', esc_html__( 'Главная страница', 'pokrov' ) )
		->show_on_template( 'front-page.php' )
		->add_tab(
			esc_html__( 'Intro', 'pokrov' ),
			array(
				Field::make( 'image', 'main_intro_bg', esc_html__( 'Фон секции', 'pokrov' ) )
					->set_width( 50 )
					->set_value_type( 'id' ),
				Field::make( 'textarea', 'main_intro_descr', esc_html__( 'Верхняя подпись', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'text', 'main_intro_subtitle', esc_html__( 'Подзаголовок', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'text', 'main_intro_subtitle_accent', esc_html__( 'Подзаголовок: акцентная строка', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'textarea', 'main_intro_title', esc_html__( 'Заголовок H1', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'text', 'main_intro_btn_text', esc_html__( 'Текст кнопки', 'pokrov' ) )
					->set_width( 50 ),
			)
		)
		->add_tab(
			esc_html__( 'Направления', 'pokrov' ),
			array(
				Field::make( 'text', 'main_ways_label', esc_html__( 'Подпись секции', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'textarea', 'main_ways_descr', esc_html__( 'Описание', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'text', 'main_ways_btn_text', esc_html__( 'Текст кнопки', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'text', 'main_ways_btn_text_mobile', esc_html__( 'Текст кнопки (мобильный)', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'complex', 'main_ways_cards', esc_html__( 'Карточки направлений', 'pokrov' ) )
					->set_layout( 'tabbed-horizontal' )
					->add_fields(
						array(
							Field::make( 'text', 'title', esc_html__( 'Заголовок', 'pokrov' ) )
								->set_width( 50 ),
							Field::make( 'select', 'text_style', esc_html__( 'Цвет текста', 'pokrov' ) )
								->set_width( 50 )
								->set_options(
									array(
										'dark'  => esc_html__( 'Тёмный', 'pokrov' ),
										'white' => esc_html__( 'Белый', 'pokrov' ),
									)
								),
							Field::make( 'textarea', 'descr', esc_html__( 'Описание', 'pokrov' ) )
								->set_width( 50 ),
							Field::make( 'color', 'bg_color', esc_html__( 'Цвет фона', 'pokrov' ) )
								->set_width( 50 ),
							Field::make( 'text', 'btn_text', esc_html__( 'Текст кнопки (опционально)', 'pokrov' ) )
								->set_width( 50 ),
						)
					),
			)
		)
		->add_tab(
			esc_html__( 'Банкротство', 'pokrov' ),
			array(
				Field::make( 'image', 'main_help_bg', esc_html__( 'Фон секции', 'pokrov' ) )
					->set_width( 50 )
					->set_value_type( 'id' ),
				Field::make( 'image', 'main_help_video_image', esc_html__( 'Превью видео', 'pokrov' ) )
					->set_width( 50 )
					->set_value_type( 'id' ),
				Field::make( 'text', 'main_help_label', esc_html__( 'Подпись секции', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'textarea', 'main_help_title', esc_html__( 'Заголовок', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'textarea', 'main_help_descr', esc_html__( 'Описание', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'text', 'main_help_count', esc_html__( 'Количество (например, 1000+)', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'textarea', 'main_help_count_descr', esc_html__( 'Подпись к количеству', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'text', 'main_help_btn_text', esc_html__( 'Текст кнопки', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'text', 'main_help_btn_text_mobile', esc_html__( 'Текст кнопки (мобильный)', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'text', 'main_help_video_link', esc_html__( 'Ссылка на видео', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'textarea', 'main_help_video_descr', esc_html__( 'Описание видео-карточки', 'pokrov' ) )
					->set_width( 50 ),
			)
		)
		->add_tab(
			esc_html__( 'Решения', 'pokrov' ),
			array(
				Field::make( 'complex', 'main_solutions_groups', esc_html__( 'Группы решений', 'pokrov' ) )
					->set_layout( 'tabbed-horizontal' )
					->add_fields(
						array(
							Field::make( 'text', 'title', esc_html__( 'Заголовок группы', 'pokrov' ) )
								->set_width( 50 ),
							Field::make( 'complex', 'cards', esc_html__( 'Карточки', 'pokrov' ) )
								->set_layout( 'tabbed-horizontal' )
								->add_fields(
									array(
										Field::make( 'text', 'title', esc_html__( 'Заголовок', 'pokrov' ) )
											->set_width( 50 ),
										Field::make( 'textarea', 'descr', esc_html__( 'Описание', 'pokrov' ) )
											->set_width( 50 ),
									)
								),
						)
					),
			)
		)
		->add_tab(
			esc_html__( 'Почему мы', 'pokrov' ),
			array(
				Field::make( 'image', 'main_why_bg', esc_html__( 'Фон секции (десктоп)', 'pokrov' ) )
					->set_width( 50 )
					->set_value_type( 'id' ),
				Field::make( 'image', 'main_why_bg_sm', esc_html__( 'Фон (мобильный)', 'pokrov' ) )
					->set_width( 50 )
					->set_value_type( 'id' ),
				Field::make( 'text', 'main_why_label', esc_html__( 'Подпись секции', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'textarea', 'main_why_title', esc_html__( 'Заголовок', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'complex', 'main_why_cards', esc_html__( 'Карточки', 'pokrov' ) )
					->set_layout( 'tabbed-horizontal' )
					->add_fields(
						array(
							Field::make( 'text', 'title', esc_html__( 'Заголовок', 'pokrov' ) )
								->set_width( 50 ),
							Field::make( 'select', 'text_style', esc_html__( 'Цвет текста', 'pokrov' ) )
								->set_width( 50 )
								->set_options(
									array(
										'dark'  => esc_html__( 'Тёмный', 'pokrov' ),
										'white' => esc_html__( 'Белый', 'pokrov' ),
									)
								),
							Field::make( 'textarea', 'descr', esc_html__( 'Описание', 'pokrov' ) )
								->set_width( 50 ),
							Field::make( 'color', 'bg_color', esc_html__( 'Цвет фона', 'pokrov' ) )
								->set_width( 50 ),
						)
					),
			)
		)
		->add_tab(
			esc_html__( 'Этапы', 'pokrov' ),
			array(
				Field::make( 'image', 'main_steps_image', esc_html__( 'Изображение секции', 'pokrov' ) )
					->set_width( 50 )
					->set_value_type( 'id' ),
				Field::make( 'text', 'main_steps_label', esc_html__( 'Подпись секции', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'textarea', 'main_steps_title', esc_html__( 'Заголовок', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'textarea', 'main_steps_descr', esc_html__( 'Описание', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'textarea', 'main_steps_quote', esc_html__( 'Цитата на изображении', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'complex', 'main_steps_items', esc_html__( 'Этапы', 'pokrov' ) )
					->set_layout( 'tabbed-horizontal' )
					->add_fields(
						array(
							Field::make( 'text', 'title', esc_html__( 'Заголовок этапа', 'pokrov' ) )
								->set_width( 50 ),
							Field::make( 'textarea', 'descr', esc_html__( 'Описание этапа', 'pokrov' ) )
								->set_width( 50 ),
							Field::make( 'text', 'btn_text', esc_html__( 'Текст кнопки (опционально)', 'pokrov' ) )
								->set_width( 50 ),
						)
					),
				Field::make( 'text', 'main_steps_about_label', esc_html__( 'Подпись нижнего блока', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'textarea', 'main_steps_about_descr', esc_html__( 'Текст нижнего блока', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'text', 'main_steps_about_btn_text', esc_html__( 'Текст кнопки нижнего блока', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'text', 'main_steps_about_btn_link', esc_html__( 'Ссылка кнопки нижнего блока', 'pokrov' ) )
					->set_width( 50 ),
			)
		)
		->add_tab(
			esc_html__( 'Руководитель', 'pokrov' ),
			array(
				Field::make( 'image', 'main_dir_image', esc_html__( 'Фон (десктоп)', 'pokrov' ) )
					->set_width( 50 )
					->set_value_type( 'id' ),
				Field::make( 'image', 'main_dir_image_sm', esc_html__( 'Фон (мобильный)', 'pokrov' ) )
					->set_width( 50 )
					->set_value_type( 'id' ),
				Field::make( 'text', 'main_dir_label', esc_html__( 'Подпись', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'text', 'main_dir_name', esc_html__( 'Имя', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'textarea', 'main_dir_quote', esc_html__( 'Цитата', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'text', 'main_dir_video_link', esc_html__( 'Ссылка на видео', 'pokrov' ) )
					->set_width( 50 ),
			)
		)
		->add_tab(
			esc_html__( 'Наши принципы', 'pokrov' ),
			array(
				Field::make( 'text', 'main_princip_label', esc_html__( 'Подпись секции', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'textarea', 'main_princip_descr', esc_html__( 'Описание', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'complex', 'main_princip_cards', esc_html__( 'Карточки принципов', 'pokrov' ) )
					->set_layout( 'tabbed-horizontal' )
					->add_fields(
						array(
							Field::make( 'text', 'title', esc_html__( 'Заголовок', 'pokrov' ) )
								->set_width( 50 ),
							Field::make( 'select', 'text_style', esc_html__( 'Цвет текста', 'pokrov' ) )
								->set_width( 50 )
								->set_options(
									array(
										'dark'  => esc_html__( 'Тёмный', 'pokrov' ),
										'white' => esc_html__( 'Белый', 'pokrov' ),
									)
								),
							Field::make( 'textarea', 'descr', esc_html__( 'Описание', 'pokrov' ) )
								->set_width( 50 ),
							Field::make( 'color', 'bg_color', esc_html__( 'Цвет фона', 'pokrov' ) )
								->set_width( 50 ),
							Field::make( 'text', 'btn_text', esc_html__( 'Текст кнопки (опционально)', 'pokrov' ) )
								->set_width( 50 ),
						)
					),
			)
		);

	/*
	 * Кейсы (CPT portfolio).
	 */
	Container::make( 'post_meta', esc_html__( 'Кейс', 'pokrov' ) )
		->where( 'post_type', '=', 'portfolio' )
		->add_fields(
			array(
				Field::make( 'text', 'portfolio_num', esc_html__( 'Номер дела', 'pokrov' ) )
					->set_width( 50 )
					->set_help_text( esc_html__( 'Например: №3224/32142. Заголовок карточки — название записи.', 'pokrov' ) ),
				Field::make( 'image', 'portfolio_doc_preview', esc_html__( 'Превью документа', 'pokrov' ) )
					->set_width( 50 )
					->set_value_type( 'id' ),
				Field::make( 'image', 'portfolio_doc_full', esc_html__( 'Документ (полное изображение)', 'pokrov' ) )
					->set_width( 50 )
					->set_value_type( 'id' )
					->set_help_text( esc_html__( 'Открывается по клику в галерее. Если не задано — открывается превью.', 'pokrov' ) ),
				Field::make( 'image', 'portfolio_avatar', esc_html__( 'Аватар специалиста', 'pokrov' ) )
					->set_width( 50 )
					->set_value_type( 'id' ),
				Field::make( 'text', 'portfolio_person_name', esc_html__( 'Имя специалиста', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'text', 'portfolio_person_role', esc_html__( 'Направление специалиста', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'text', 'portfolio_btn_text', esc_html__( 'Текст кнопки (опционально)', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'textarea', 'portfolio_situation', esc_html__( 'Ситуация', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'textarea', 'portfolio_what_done', esc_html__( 'Что сделали', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'textarea', 'portfolio_result', esc_html__( 'Результат', 'pokrov' ) )
					->set_width( 50 ),
			)
		);

	/*
	 * Отзывы (CPT reviews).
	 */
	Container::make( 'post_meta', esc_html__( 'Отзыв', 'pokrov' ) )
		->where( 'post_type', '=', 'reviews' )
		->add_fields(
			array(
				Field::make( 'select', 'review_type', esc_html__( 'Тип отзыва', 'pokrov' ) )
					->set_width( 50 )
					->set_options(
						array(
							'text'  => esc_html__( 'Текстовый', 'pokrov' ),
							'video' => esc_html__( 'Видео', 'pokrov' ),
						)
					),
				Field::make( 'select', 'review_stars', esc_html__( 'Звёзды', 'pokrov' ) )
					->set_width( 50 )
					->set_options(
						array(
							'1' => '1',
							'2' => '2',
							'3' => '3',
							'4' => '4',
							'5' => '5',
						)
					),
				Field::make( 'text', 'review_source', esc_html__( 'Источник (например, 2ГИС)', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'text', 'review_source_link', esc_html__( 'Ссылка на источник', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'text', 'review_date', esc_html__( 'Дата', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'textarea', 'review_text', esc_html__( 'Текст отзыва', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'image', 'review_video_image', esc_html__( 'Превью видео', 'pokrov' ) )
					->set_width( 50 )
					->set_value_type( 'id' ),
				Field::make( 'text', 'review_video_link', esc_html__( 'Ссылка на видео', 'pokrov' ) )
					->set_width( 50 ),
			)
		);
}
