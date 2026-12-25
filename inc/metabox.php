<?php

/**
 * Page/post meta fields (Carbon Fields).
 *
 * @package pokrov
 */

use Carbon_Fields\Container;
use Carbon_Fields\Field;

add_action('carbon_fields_register_fields', 'pokrov_register_metaboxes');

/**
 * Register page meta fields.
 */
function pokrov_register_metaboxes()
{
	Container::make('post_meta', esc_html__('Настройки страницы', 'pokrov'))
		->where('post_type', 'IN', array('page', 'post'))
		->add_fields(
			array(
				Field::make('select', 'page_header_variant', esc_html__('Вариант шапки', 'pokrov'))
					->set_options(
						array(
							'auto'    => esc_html__('Авто (главная — прозрачная, остальные — на светлом фоне)', 'pokrov'),
							'default' => esc_html__('Прозрачная (белый логотип)', 'pokrov'),
							'white'   => esc_html__('Светлый фон (тёмный логотип)', 'pokrov'),
							'black'   => esc_html__('Прозрачная (тёмный логотип)', 'pokrov'),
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
	Container::make('post_meta', esc_html__('Главная страница', 'pokrov'))
		->show_on_template('front-page.php')
		->add_tab(
			esc_html__('Intro', 'pokrov'),
			array(
				Field::make('image', 'main_intro_bg', esc_html__('Фон секции', 'pokrov'))
					->set_width(50)
					->set_value_type('id'),
				Field::make('textarea', 'main_intro_descr', esc_html__('Верхняя подпись', 'pokrov'))
					->set_width(50),
				Field::make('text', 'main_intro_subtitle', esc_html__('Подзаголовок', 'pokrov'))
					->set_width(50),
				Field::make('text', 'main_intro_subtitle_accent', esc_html__('Подзаголовок: акцентная строка', 'pokrov'))
					->set_width(50),
				Field::make('textarea', 'main_intro_title', esc_html__('Заголовок H1', 'pokrov'))
					->set_width(50),
				Field::make('text', 'main_intro_btn_text', esc_html__('Текст кнопки', 'pokrov'))
					->set_width(50),
			)
		)
		->add_tab(
			esc_html__('Направления', 'pokrov'),
			array(
				Field::make('text', 'main_ways_label', esc_html__('Подпись секции', 'pokrov'))
					->set_width(50),
				Field::make('textarea', 'main_ways_descr', esc_html__('Описание', 'pokrov'))
					->set_width(50),
				Field::make('text', 'main_ways_btn_text', esc_html__('Текст кнопки', 'pokrov'))
					->set_width(50),
				Field::make('text', 'main_ways_btn_text_mobile', esc_html__('Текст кнопки (мобильный)', 'pokrov'))
					->set_width(50),
				Field::make('complex', 'main_ways_cards', esc_html__('Карточки направлений', 'pokrov'))
					->set_layout('tabbed-horizontal')
					->add_fields(
						array(
							Field::make('text', 'title', esc_html__('Заголовок', 'pokrov'))
								->set_width(50),
							Field::make('select', 'text_style', esc_html__('Цвет текста', 'pokrov'))
								->set_width(50)
								->set_options(
									array(
										'dark'  => esc_html__('Тёмный', 'pokrov'),
										'white' => esc_html__('Белый', 'pokrov'),
									)
								),
							Field::make('textarea', 'descr', esc_html__('Описание', 'pokrov'))
								->set_width(50),
							Field::make('color', 'bg_color', esc_html__('Цвет фона', 'pokrov'))
								->set_width(50),
							Field::make('text', 'btn_text', esc_html__('Текст кнопки (опционально)', 'pokrov'))
								->set_width(50),
						)
					),
			)
		)
		->add_tab(
			esc_html__('Банкротство', 'pokrov'),
			array(
				Field::make('image', 'main_help_bg', esc_html__('Фон секции', 'pokrov'))
					->set_width(50)
					->set_value_type('id'),
				Field::make('image', 'main_help_video_image', esc_html__('Превью видео', 'pokrov'))
					->set_width(50)
					->set_value_type('id'),
				Field::make('text', 'main_help_label', esc_html__('Подпись секции', 'pokrov'))
					->set_width(50),
				Field::make('textarea', 'main_help_title', esc_html__('Заголовок', 'pokrov'))
					->set_width(50),
				Field::make('textarea', 'main_help_descr', esc_html__('Описание', 'pokrov'))
					->set_width(50),
				Field::make('text', 'main_help_count', esc_html__('Количество (например, 1000+)', 'pokrov'))
					->set_width(50),
				Field::make('textarea', 'main_help_count_descr', esc_html__('Подпись к количеству', 'pokrov'))
					->set_width(50),
				Field::make('text', 'main_help_btn_text', esc_html__('Текст кнопки', 'pokrov'))
					->set_width(50),
				Field::make('text', 'main_help_btn_text_mobile', esc_html__('Текст кнопки (мобильный)', 'pokrov'))
					->set_width(50),
				Field::make('text', 'main_help_video_link', esc_html__('Ссылка на видео', 'pokrov'))
					->set_width(50),
				Field::make('textarea', 'main_help_video_descr', esc_html__('Описание видео-карточки', 'pokrov'))
					->set_width(50),
			)
		)
		->add_tab(
			esc_html__('Решения', 'pokrov'),
			array(
				Field::make('complex', 'main_solutions_groups', esc_html__('Группы решений', 'pokrov'))
					->set_layout('tabbed-horizontal')
					->add_fields(
						array(
							Field::make('text', 'title', esc_html__('Заголовок группы', 'pokrov'))
								->set_width(50),
							Field::make('complex', 'cards', esc_html__('Карточки', 'pokrov'))
								->set_layout('tabbed-horizontal')
								->add_fields(
									array(
										Field::make('text', 'title', esc_html__('Заголовок', 'pokrov'))
											->set_width(50),
										Field::make('textarea', 'descr', esc_html__('Описание', 'pokrov'))
											->set_width(50),
									)
								),
						)
					),
			)
		)
		->add_tab(
			esc_html__('Почему мы', 'pokrov'),
			array(
				Field::make('image', 'main_why_bg', esc_html__('Фон секции (десктоп)', 'pokrov'))
					->set_width(50)
					->set_value_type('id'),
				Field::make('image', 'main_why_bg_sm', esc_html__('Фон (мобильный)', 'pokrov'))
					->set_width(50)
					->set_value_type('id'),
				Field::make('text', 'main_why_label', esc_html__('Подпись секции', 'pokrov'))
					->set_width(50),
				Field::make('textarea', 'main_why_title', esc_html__('Заголовок', 'pokrov'))
					->set_width(50),
				Field::make('complex', 'main_why_cards', esc_html__('Карточки', 'pokrov'))
					->set_layout('tabbed-horizontal')
					->add_fields(
						array(
							Field::make('text', 'title', esc_html__('Заголовок', 'pokrov'))
								->set_width(50),
							Field::make('select', 'text_style', esc_html__('Цвет текста', 'pokrov'))
								->set_width(50)
								->set_options(
									array(
										'dark'  => esc_html__('Тёмный', 'pokrov'),
										'white' => esc_html__('Белый', 'pokrov'),
									)
								),
							Field::make('textarea', 'descr', esc_html__('Описание', 'pokrov'))
								->set_width(50),
							Field::make('color', 'bg_color', esc_html__('Цвет фона', 'pokrov'))
								->set_width(50),
						)
					),
			)
		)
		->add_tab(
			esc_html__('Этапы', 'pokrov'),
			array(
				Field::make('image', 'main_steps_image', esc_html__('Изображение секции', 'pokrov'))
					->set_width(50)
					->set_value_type('id'),
				Field::make('text', 'main_steps_label', esc_html__('Подпись секции', 'pokrov'))
					->set_width(50),
				Field::make('textarea', 'main_steps_title', esc_html__('Заголовок', 'pokrov'))
					->set_width(50),
				Field::make('textarea', 'main_steps_descr', esc_html__('Описание', 'pokrov'))
					->set_width(50),
				Field::make('textarea', 'main_steps_quote', esc_html__('Цитата на изображении', 'pokrov'))
					->set_width(50),
				Field::make('complex', 'main_steps_items', esc_html__('Этапы', 'pokrov'))
					->set_layout('tabbed-horizontal')
					->add_fields(
						array(
							Field::make('text', 'title', esc_html__('Заголовок этапа', 'pokrov'))
								->set_width(50),
							Field::make('textarea', 'descr', esc_html__('Описание этапа', 'pokrov'))
								->set_width(50),
							Field::make('text', 'btn_text', esc_html__('Текст кнопки (опционально)', 'pokrov'))
								->set_width(50),
						)
					),
				Field::make('text', 'main_steps_about_label', esc_html__('Подпись нижнего блока', 'pokrov'))
					->set_width(50),
				Field::make('textarea', 'main_steps_about_descr', esc_html__('Текст нижнего блока', 'pokrov'))
					->set_width(50),
				Field::make('text', 'main_steps_about_btn_text', esc_html__('Текст кнопки нижнего блока', 'pokrov'))
					->set_width(50),
				Field::make('text', 'main_steps_about_btn_link', esc_html__('Ссылка кнопки нижнего блока', 'pokrov'))
					->set_width(50),
			)
		)
		->add_tab(
			esc_html__('Руководитель', 'pokrov'),
			array(
				Field::make('image', 'main_dir_image', esc_html__('Фон (десктоп)', 'pokrov'))
					->set_width(50)
					->set_value_type('id'),
				Field::make('image', 'main_dir_image_sm', esc_html__('Фон (мобильный)', 'pokrov'))
					->set_width(50)
					->set_value_type('id'),
				Field::make('text', 'main_dir_label', esc_html__('Подпись', 'pokrov'))
					->set_width(50),
				Field::make('text', 'main_dir_name', esc_html__('Имя', 'pokrov'))
					->set_width(50),
				Field::make('textarea', 'main_dir_quote', esc_html__('Цитата', 'pokrov'))
					->set_width(50),
				Field::make('text', 'main_dir_video_link', esc_html__('Ссылка на видео', 'pokrov'))
					->set_width(50),
			)
		)
		->add_tab(
			esc_html__('Наши принципы', 'pokrov'),
			array(
				Field::make('text', 'main_princip_label', esc_html__('Подпись секции', 'pokrov'))
					->set_width(50),
				Field::make('textarea', 'main_princip_descr', esc_html__('Описание', 'pokrov'))
					->set_width(50),
				Field::make('complex', 'main_princip_cards', esc_html__('Карточки принципов', 'pokrov'))
					->set_layout('tabbed-horizontal')
					->add_fields(
						array(
							Field::make('text', 'title', esc_html__('Заголовок', 'pokrov'))
								->set_width(50),
							Field::make('select', 'text_style', esc_html__('Цвет текста', 'pokrov'))
								->set_width(50)
								->set_options(
									array(
										'dark'  => esc_html__('Тёмный', 'pokrov'),
										'white' => esc_html__('Белый', 'pokrov'),
									)
								),
							Field::make('textarea', 'descr', esc_html__('Описание', 'pokrov'))
								->set_width(50),
							Field::make('color', 'bg_color', esc_html__('Цвет фона', 'pokrov'))
								->set_width(50),
							Field::make('text', 'btn_text', esc_html__('Текст кнопки (опционально)', 'pokrov'))
								->set_width(50),
						)
					),
			)
		);

	/*
	 * Кейсы (CPT portfolio).
	 */
	Container::make('post_meta', esc_html__('Кейс', 'pokrov'))
		->where('post_type', '=', 'portfolio')
		->add_fields(
			array(
				Field::make('text', 'portfolio_num', esc_html__('Номер дела', 'pokrov'))
					->set_width(50)
					->set_help_text(esc_html__('Например: №3224/32142. Заголовок карточки — название записи.', 'pokrov')),
				Field::make('image', 'portfolio_doc_preview', esc_html__('Превью документа', 'pokrov'))
					->set_width(50)
					->set_value_type('id'),
				Field::make('image', 'portfolio_doc_full', esc_html__('Документ (полное изображение)', 'pokrov'))
					->set_width(50)
					->set_value_type('id')
					->set_help_text(esc_html__('Открывается по клику в галерее. Если не задано — открывается превью.', 'pokrov')),
				Field::make('image', 'portfolio_avatar', esc_html__('Аватар специалиста', 'pokrov'))
					->set_width(50)
					->set_value_type('id'),
				Field::make('text', 'portfolio_person_name', esc_html__('Имя специалиста', 'pokrov'))
					->set_width(50),
				Field::make('text', 'portfolio_person_role', esc_html__('Направление специалиста', 'pokrov'))
					->set_width(50),
				Field::make('text', 'portfolio_btn_text', esc_html__('Текст кнопки (опционально)', 'pokrov'))
					->set_width(50),
				Field::make('textarea', 'portfolio_situation', esc_html__('Ситуация', 'pokrov'))
					->set_width(50),
				Field::make('textarea', 'portfolio_what_done', esc_html__('Что сделали', 'pokrov'))
					->set_width(50),
				Field::make('textarea', 'portfolio_result', esc_html__('Результат', 'pokrov'))
					->set_width(50),
			)
		);

	/*
	 * Отзывы (CPT reviews).
	 */
	Container::make('post_meta', esc_html__('Отзыв', 'pokrov'))
		->where('post_type', '=', 'reviews')
		->add_fields(
			array(
				Field::make('select', 'review_type', esc_html__('Тип отзыва', 'pokrov'))
					->set_width(50)
					->set_options(
						array(
							'text'  => esc_html__('Текстовый', 'pokrov'),
							'video' => esc_html__('Видео', 'pokrov'),
						)
					),
				Field::make('select', 'review_stars', esc_html__('Звёзды', 'pokrov'))
					->set_width(50)
					->set_options(
						array(
							'1' => '1',
							'2' => '2',
							'3' => '3',
							'4' => '4',
							'5' => '5',
						)
					),
				Field::make('text', 'review_source', esc_html__('Источник (например, 2ГИС)', 'pokrov'))
					->set_width(50),
				Field::make('text', 'review_source_link', esc_html__('Ссылка на источник', 'pokrov'))
					->set_width(50),
				Field::make('text', 'review_date', esc_html__('Дата', 'pokrov'))
					->set_width(50),
				Field::make('textarea', 'review_text', esc_html__('Текст отзыва', 'pokrov'))
					->set_width(50),
				Field::make('image', 'review_video_image', esc_html__('Превью видео', 'pokrov'))
					->set_width(50)
					->set_value_type('id'),
				Field::make('text', 'review_video_link', esc_html__('Ссылка на видео', 'pokrov'))
					->set_width(50),
			)
		);

	Container::make('post_meta', 'Контакты страница')
		->show_on_template('page-contacts.php')
		->add_tab(__('Основной'), array(
			Field::make('complex', 'map_blocks', 'Блоки карты')
				->add_fields(array(
					Field::make('text', 'iframe', 'Ссылка iframe карты')
						->set_width(35),
					Field::make('text', 'time_days', 'Время работы (дни)')
						->set_width(16),
					Field::make('text', 'time_clock', 'Время работы (часы)')
						->set_width(16),
					Field::make('complex', 'rows', 'Строки блока')
						->add_fields(array(
							Field::make('text', 'rows_title', 'Название')
								->set_width(33),
							Field::make('text', 'rows_text', 'Текст')
								->set_width(33),
							Field::make('select', 'rows_type', 'Телефон/e-mail/об.поле')
								->add_options(array(
									'default' => 'Текстовое поле',
									'email' => 'E-mail',
									'phone' => 'Phone',
								)),
							Field::make('text', 'rows_link', 'Ссылка (если нужна)')
								->set_width(33)
								->set_conditional_logic(array(
									'relation' => 'OR', // Optional, defaults to "AND"
									array(
										'field' => 'rows_type',
										'value' => 'email', // Optional, defaults to "". Should be an array if "IN" or "NOT IN" operators are used.
										'compare' => '=', // Optional, defaults to "=". Available operators: =, <, >, <=, >=, IN, NOT IN
									),
									array(
										'field' => 'rows_type',
										'value' => 'phone',
										'compare' => '=',
									),
								)),
						)),
				)),
		))
		->add_tab(__('Реквизиты'), array(
			Field::make('text', 'cont_req_title', 'Заголовок')
				->set_width(33),
			Field::make('text', 'cont_req_text', 'Текст')
				->set_width(33),
			Field::make('text', 'cont_req_link', 'Ссылка')
				->set_width(33),
		));

	/*
	 * Страница «Банкротство» (page-bank.php).
	 */
	Container::make('post_meta', esc_html__('Страница «Банкротство»', 'pokrov'))
		->show_on_template('page-bank.php')
		->add_tab(
			esc_html__('Intro', 'pokrov'),
			array(
				Field::make('image', 'bank_intro_bg', esc_html__('Фон секции (десктоп)', 'pokrov'))
					->set_width(50)
					->set_value_type('id'),
				Field::make('image', 'bank_intro_bg_sm', esc_html__('Фон секции (мобильный)', 'pokrov'))
					->set_width(50)
					->set_value_type('id'),
				Field::make('textarea', 'bank_intro_title', esc_html__('Заголовок H1', 'pokrov'))
					->set_width(50),
				Field::make('text', 'bank_intro_btn_text', esc_html__('Текст кнопки', 'pokrov'))
					->set_width(50),
				Field::make('textarea', 'bank_intro_descr', esc_html__('Описание', 'pokrov'))
					->set_width(50),
				Field::make('complex', 'bank_intro_advantages', esc_html__('Преимущества (список)', 'pokrov'))
					->set_layout('tabbed-horizontal')
					->add_fields(
						array(
							Field::make('text', 'text', esc_html__('Текст пункта', 'pokrov')),
						)
					),
			)
		)
		->add_tab(
			esc_html__('Help', 'pokrov'),
			array(
				Field::make('image', 'bank_help_bg', esc_html__('Фон секции (десктоп)', 'pokrov'))
					->set_width(50)
					->set_value_type('id'),
				Field::make('image', 'bank_help_bg_sm', esc_html__('Фон секции (мобильный)', 'pokrov'))
					->set_width(50)
					->set_value_type('id'),
				Field::make('text', 'bank_help_label', esc_html__('Подпись секции', 'pokrov'))
					->set_width(50),
				Field::make('text', 'bank_help_count', esc_html__('Количество (например, 1000+)', 'pokrov'))
					->set_width(50),
				Field::make('textarea', 'bank_help_title', esc_html__('Заголовок', 'pokrov'))
					->set_width(50),
				Field::make('textarea', 'bank_help_count_descr', esc_html__('Подпись к количеству', 'pokrov'))
					->set_width(50),
				Field::make('textarea', 'bank_help_descr', esc_html__('Описание', 'pokrov'))
					->set_width(50),
				Field::make('image', 'bank_help_video_image', esc_html__('Превью видео', 'pokrov'))
					->set_width(50)
					->set_value_type('id'),
				Field::make('text', 'bank_help_video_link', esc_html__('Ссылка на видео', 'pokrov'))
					->set_width(50),
				Field::make('textarea', 'bank_help_video_descr', esc_html__('Описание видео-карточки', 'pokrov'))
					->set_width(50),
			)
		)
		->add_tab(
			esc_html__('Проблемы', 'pokrov'),
			array(
				Field::make('text', 'bank_problems_label', esc_html__('Подпись секции', 'pokrov'))
					->set_width(50),
				Field::make('textarea', 'bank_problems_title', esc_html__('Заголовок', 'pokrov'))
					->set_width(50),
				Field::make('textarea', 'bank_problems_descr', esc_html__('Описание', 'pokrov'))
					->set_width(50),
				Field::make('complex', 'bank_problems_cards', esc_html__('Карточки проблем', 'pokrov'))
					->set_layout('tabbed-horizontal')
					->add_fields(
						array(
							Field::make('text', 'title', esc_html__('Заголовок', 'pokrov'))
								->set_width(50),
							Field::make('select', 'text_style', esc_html__('Цвет текста', 'pokrov'))
								->set_width(50)
								->set_options(
									array(
										'dark'  => esc_html__('Тёмный', 'pokrov'),
										'white' => esc_html__('Белый', 'pokrov'),
									)
								),
							Field::make('textarea', 'descr', esc_html__('Описание', 'pokrov'))
								->set_width(50),
							Field::make('color', 'bg_color', esc_html__('Цвет фона', 'pokrov'))
								->set_width(50),
						)
					),
			)
		)
		->add_tab(
			esc_html__('Виды долгов', 'pokrov'),
			array(
				Field::make('image', 'bank_why_bg', esc_html__('Фон секции (десктоп)', 'pokrov'))
					->set_width(50)
					->set_value_type('id'),
				Field::make('image', 'bank_why_bg_sm', esc_html__('Фон (мобильный)', 'pokrov'))
					->set_width(50)
					->set_value_type('id'),
				Field::make('text', 'bank_why_label', esc_html__('Подпись секции', 'pokrov'))
					->set_width(50),
				Field::make('textarea', 'bank_why_title', esc_html__('Заголовок', 'pokrov'))
					->set_width(50),
				Field::make('textarea', 'bank_why_descr', esc_html__('Описание', 'pokrov'))
					->set_width(50),
				Field::make('complex', 'bank_why_cards', esc_html__('Карточки видов долгов', 'pokrov'))
					->set_layout('tabbed-horizontal')
					->add_fields(
						array(
							Field::make('text', 'title', esc_html__('Заголовок', 'pokrov'))
								->set_width(50),
							Field::make('select', 'text_style', esc_html__('Цвет текста', 'pokrov'))
								->set_width(50)
								->set_options(
									array(
										'dark'  => esc_html__('Тёмный', 'pokrov'),
										'white' => esc_html__('Белый', 'pokrov'),
									)
								),
							Field::make('textarea', 'descr', esc_html__('Описание', 'pokrov'))
								->set_width(50),
							Field::make('color', 'bg_color', esc_html__('Цвет фона', 'pokrov'))
								->set_width(50),
						)
					),
			)
		)
		->add_tab(
			esc_html__('Этапы', 'pokrov'),
			array(
				Field::make('image', 'bank_steps_banner_bg', esc_html__('Фон баннера', 'pokrov'))
					->set_width(50)
					->set_value_type('id'),
				Field::make('text', 'bank_steps_banner_btn_text', esc_html__('Текст кнопки баннера', 'pokrov'))
					->set_width(50),
				Field::make('textarea', 'bank_steps_banner_title', esc_html__('Заголовок баннера', 'pokrov'))
					->set_width(50),
				Field::make('textarea', 'bank_steps_banner_descr', esc_html__('Описание баннера', 'pokrov'))
					->set_width(50),
				Field::make('text', 'bank_steps_label', esc_html__('Подпись секции', 'pokrov'))
					->set_width(50),
				Field::make('textarea', 'bank_steps_title', esc_html__('Заголовок', 'pokrov'))
					->set_width(50),
				Field::make('textarea', 'bank_steps_descr', esc_html__('Описание', 'pokrov'))
					->set_width(50),
				Field::make('text', 'bank_steps_cons_title', esc_html__('Заголовок блока «Обременения»', 'pokrov'))
					->set_width(50),
				Field::make('text', 'bank_steps_opp_title', esc_html__('Заголовок блока «Возможности»', 'pokrov'))
					->set_width(50),
				Field::make('complex', 'bank_steps_cons_items', esc_html__('Список «Обременения»', 'pokrov'))
					->set_layout('tabbed-horizontal')
					->add_fields(
						array(
							Field::make('text', 'text', esc_html__('Текст пункта', 'pokrov')),
						)
					),
				Field::make('complex', 'bank_steps_opp_items', esc_html__('Список «Возможности»', 'pokrov'))
					->set_layout('tabbed-horizontal')
					->add_fields(
						array(
							Field::make('text', 'text', esc_html__('Текст пункта', 'pokrov')),
						)
					),
			)
		)
		->add_tab(
			esc_html__('Процедура', 'pokrov'),
			array(
				Field::make('image', 'bank_proc_image', esc_html__('Изображение секции', 'pokrov'))
					->set_width(50)
					->set_value_type('id'),
				Field::make('textarea', 'bank_proc_quote', esc_html__('Цитата на изображении', 'pokrov'))
					->set_width(50),
				Field::make('text', 'bank_proc_label', esc_html__('Подпись секции', 'pokrov'))
					->set_width(50),
				Field::make('textarea', 'bank_proc_title', esc_html__('Заголовок', 'pokrov'))
					->set_width(50),
				Field::make('textarea', 'bank_proc_descr', esc_html__('Описание', 'pokrov'))
					->set_width(50),
				Field::make('complex', 'bank_proc_items', esc_html__('Этапы процедуры', 'pokrov'))
					->set_layout('tabbed-horizontal')
					->add_fields(
						array(
							Field::make('text', 'title_accent', esc_html__('Акцент в заголовке (зелёным)', 'pokrov'))
								->set_width(50),
							Field::make('text', 'btn_text', esc_html__('Текст кнопки (опционально)', 'pokrov'))
								->set_width(50),
							Field::make('textarea', 'title', esc_html__('Заголовок этапа', 'pokrov'))
								->set_width(50),
							Field::make('textarea', 'descr', esc_html__('Описание этапа', 'pokrov'))
								->set_width(50),
						)
					),
			)
		)
		->add_tab(
			esc_html__('Без стресса', 'pokrov'),
			array(
				Field::make('image', 'bank_stress_bg', esc_html__('Фон секции (десктоп)', 'pokrov'))
					->set_width(50)
					->set_value_type('id'),
				Field::make('image', 'bank_stress_bg_sm', esc_html__('Фон (мобильный)', 'pokrov'))
					->set_width(50)
					->set_value_type('id'),
				Field::make('text', 'bank_stress_label', esc_html__('Подпись секции', 'pokrov'))
					->set_width(50),
				Field::make('textarea', 'bank_stress_title', esc_html__('Заголовок', 'pokrov'))
					->set_width(50),
				Field::make('complex', 'bank_stress_cards', esc_html__('Карточки', 'pokrov'))
					->set_layout('tabbed-horizontal')
					->add_fields(
						array(
							Field::make('text', 'title', esc_html__('Заголовок', 'pokrov'))
								->set_width(50),
							Field::make('select', 'text_style', esc_html__('Цвет текста', 'pokrov'))
								->set_width(50)
								->set_options(
									array(
										'dark'  => esc_html__('Тёмный', 'pokrov'),
										'white' => esc_html__('Белый', 'pokrov'),
									)
								),
							Field::make('textarea', 'descr', esc_html__('Описание', 'pokrov'))
								->set_width(50),
							Field::make('color', 'bg_color', esc_html__('Цвет фона', 'pokrov'))
								->set_width(50),
						)
					),
			)
		);

	/*
	 * Страница «О компании» (page-about.php).
	 */
	Container::make('post_meta', esc_html__('Страница «О компании»', 'pokrov'))
		->show_on_template('page-about.php')
		->add_tab(
			esc_html__('Intro', 'pokrov'),
			array(
				Field::make('image', 'about_intro_bg', esc_html__('Фон секции', 'pokrov'))
					->set_width(50)
					->set_value_type('id'),
				Field::make('text', 'about_intro_label', esc_html__('Подпись секции', 'pokrov'))
					->set_width(50),
				Field::make('textarea', 'about_intro_title', esc_html__('Заголовок H1', 'pokrov'))
					->set_width(50),
				Field::make('textarea', 'about_intro_descr', esc_html__('Описание', 'pokrov'))
					->set_width(50),
				Field::make('complex', 'about_intro_stats', esc_html__('Карточки статистики', 'pokrov'))					
					->add_fields(
						array(
							Field::make('text', 'stat_value', esc_html__('Значение (например, 1000+)', 'pokrov'))
								->set_width(50),
							Field::make('text', 'accent', esc_html__('Подпись-суффикс (например, МЛН. ₽)', 'pokrov'))
								->set_width(50),
							Field::make('textarea', 'descr', esc_html__('Описание', 'pokrov'))
								->set_width(50),
							Field::make('color', 'bg_color', esc_html__('Цвет фона', 'pokrov'))
								->set_width(25),
							Field::make('select', 'text_style', esc_html__('Цвет текста', 'pokrov'))
								->set_width(25)
								->set_options(
									array(
										'dark'  => esc_html__('Тёмный', 'pokrov'),
										'white' => esc_html__('Белый', 'pokrov'),
										)
								),
						)
					),
			)
		)
		->add_tab(
			esc_html__('Этапы', 'pokrov'),
			array(
				Field::make('text', 'about_steps_label', esc_html__('Подпись секции', 'pokrov'))
					->set_width(50),
				Field::make('textarea', 'about_steps_title', esc_html__('Заголовок', 'pokrov'))
					->set_width(50),
				Field::make('textarea', 'about_steps_descr', esc_html__('Описание', 'pokrov'))
					->set_width(50),
				Field::make('complex', 'about_steps_cards', esc_html__('Карточки', 'pokrov'))
					->set_layout('tabbed-horizontal')
					->add_fields(
						array(
							Field::make('text', 'title', esc_html__('Заголовок', 'pokrov'))
								->set_width(50),
							Field::make('select', 'text_style', esc_html__('Цвет текста', 'pokrov'))
								->set_width(50)
								->set_options(
									array(
										'dark'  => esc_html__('Тёмный', 'pokrov'),
										'white' => esc_html__('Белый', 'pokrov'),
										)
								),
							Field::make('textarea', 'descr', esc_html__('Описание', 'pokrov'))
								->set_width(50),
							Field::make('color', 'bg_color', esc_html__('Цвет фона', 'pokrov'))
								->set_width(50),
						)
					),
			)
		)
		->add_tab(
			esc_html__('Галерея', 'pokrov'),
			array(
				Field::make('text', 'about_gal_label', esc_html__('Подпись секции', 'pokrov'))
					->set_width(50),
				Field::make('textarea', 'about_gal_title', esc_html__('Заголовок', 'pokrov'))
					->set_width(50),
				Field::make('textarea', 'about_gal_descr', esc_html__('Описание', 'pokrov'))
					->set_width(50),
				Field::make('complex', 'about_gal_sliders', esc_html__('Слайдеры галереи', 'pokrov'))
					->set_layout('tabbed-horizontal')
					->add_fields(
						array(
							Field::make('media_gallery', 'images', esc_html__('Изображения', 'pokrov'))
								->set_type('image')
								->set_help_text(esc_html__('Все фото секции открываются в единой галерее Fancybox.', 'pokrov')),
						)
					),
				Field::make('text', 'about_gal_btn_text', esc_html__('Текст кнопки «Открыть всю фотогалерею»', 'pokrov'))
					->set_width(50)
					->set_help_text(esc_html__('Кнопка открывает Fancybox-галерею со всеми фото всех слайдеров.', 'pokrov')),
			)
		)
		->add_tab(
			esc_html__('Медиа', 'pokrov'),
			array(
				Field::make('text', 'about_media_label', esc_html__('Подпись секции', 'pokrov'))
					->set_width(50),
				Field::make('textarea', 'about_media_title', esc_html__('Заголовок', 'pokrov'))
					->set_width(50),
				Field::make('textarea', 'about_media_descr', esc_html__('Описание', 'pokrov'))
					->set_width(50),
				Field::make('media_gallery', 'about_media_logos', esc_html__('Логотипы', 'pokrov'))
					->set_type('image'),
			)
		)
		->add_tab(
			esc_html__('Мнения', 'pokrov'),
			array(
				Field::make('text', 'about_think_label', esc_html__('Подпись секции', 'pokrov'))
					->set_width(50),
				Field::make('textarea', 'about_think_title', esc_html__('Заголовок', 'pokrov'))
					->set_width(50),
				Field::make('textarea', 'about_think_descr', esc_html__('Описание', 'pokrov'))
					->set_width(50),
				Field::make('complex', 'about_think_items', esc_html__('Карточки', 'pokrov'))
					->set_layout('tabbed-horizontal')
					->add_fields(
						array(
							Field::make('image', 'logo', esc_html__('Логотип издания', 'pokrov'))
								->set_width(50)
								->set_value_type('id'),
							Field::make('text', 'title', esc_html__('Заголовок', 'pokrov'))
								->set_width(50),
							Field::make('textarea', 'descr', esc_html__('Описание', 'pokrov'))
								->set_width(50),
							Field::make('text', 'link', esc_html__('Ссылка на материал', 'pokrov'))
								->set_width(50)
								->set_help_text(esc_html__('Открывается в новом окне.', 'pokrov')),
							Field::make('text', 'link_text', esc_html__('Текст ссылки', 'pokrov'))
								->set_width(50)
								->set_default_value(esc_html__('Читать материал', 'pokrov')),
						)
					),
			)
		)
		->add_tab(
			esc_html__('Документы', 'pokrov'),
			array(
				Field::make('text', 'about_doc_label', esc_html__('Подпись секции', 'pokrov'))
					->set_width(50),
				Field::make('textarea', 'about_doc_descr', esc_html__('Описание (десктоп)', 'pokrov'))
					->set_width(50),
				Field::make('textarea', 'about_doc_descr_mobile', esc_html__('Описание (мобильный)', 'pokrov'))
					->set_width(50)
					->set_help_text(esc_html__('Если не заполнено, используется описание для десктопа.', 'pokrov')),
				Field::make('media_gallery', 'about_doc_items', esc_html__('Документы', 'pokrov'))
					->set_type('image'),
			)
		);

	/*
	 * Страница «Кейсы» (page-portfolio.php).
	 */
	Container::make('post_meta', esc_html__('Страница «Кейсы»', 'pokrov'))
		->show_on_template('page-portfolio.php')
		->add_fields(
			array(
				Field::make('text', 'portfolio_initial_count', esc_html__('Сколько кейсов показывать изначально', 'pokrov'))
					->set_width(50)
					->set_attribute('type', 'number')
					->set_attribute('min', 1)
					->set_default_value(6),
				Field::make('text', 'portfolio_load_count', esc_html__('Сколько кейсов показывать по кнопке', 'pokrov'))
					->set_width(50)
					->set_attribute('type', 'number')
					->set_attribute('min', 1)
					->set_default_value(4),
			)
		);
}
