<?php
/**
 * Site settings fields (Carbon Fields Theme Options).
 *
 * @package pokrov
 */

use Carbon_Fields\Container;
use Carbon_Fields\Field;

add_action( 'carbon_fields_register_fields', 'pokrov_register_theme_options' );

/**
 * Register theme options fields.
 */
function pokrov_register_theme_options() {
	Container::make( 'theme_options', esc_html__( 'Настройки сайта', 'pokrov' ) )
		->set_page_file( 'pokrov-theme-options' )
		->set_icon( 'dashicons-admin-site-alt3' )
		->add_tab(
			esc_html__( 'Контакты', 'pokrov' ),
			array(
				Field::make( 'text', 'contacts_phone', esc_html__( 'Телефон', 'pokrov' ) )
					->set_width( 50 )
					->set_help_text( esc_html__( 'Используется в шапке и подвале сайта.', 'pokrov' ) ),
				Field::make( 'text', 'contacts_email', esc_html__( 'E-mail', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'image', 'site_favicon', esc_html__( 'Favicon', 'pokrov' ) )
					->set_width( 50 )
					->set_value_type( 'id' ),
			)
		)
		->add_tab(
			esc_html__( 'Шапка', 'pokrov' ),
			array(
				Field::make( 'image', 'header_logo_white', esc_html__( 'Логотип (светлый)', 'pokrov' ) )
					->set_width( 50 )
					->set_value_type( 'id' )
					->set_help_text( esc_html__( 'Для тёмной (прозрачной) шапки.', 'pokrov' ) ),
				Field::make( 'image', 'header_logo_black', esc_html__( 'Логотип (тёмный)', 'pokrov' ) )
					->set_width( 50 )
					->set_value_type( 'id' )
					->set_help_text( esc_html__( 'Для шапки на светлом фоне.', 'pokrov' ) ),
				Field::make( 'text', 'header_consult_text', esc_html__( 'Текст кнопки консультации', 'pokrov' ) )
					->set_width( 50 ),
			)
		)
		->add_tab(
			esc_html__( 'Подвал', 'pokrov' ),
			array(
				Field::make( 'complex', 'footer_addresses', esc_html__( 'Адреса', 'pokrov' ) )
					->set_layout( 'tabbed-horizontal' )
					->add_fields(
						array(
							Field::make( 'text', 'address', esc_html__( 'Адрес', 'pokrov' ) ),
						)
					),
				Field::make( 'text', 'footer_work_days', esc_html__( 'Дни работы', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'text', 'footer_work_hours', esc_html__( 'Часы работы', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'text', 'footer_copyright', esc_html__( 'Копирайт', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'text', 'footer_company', esc_html__( 'Название компании', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'text', 'footer_inn', esc_html__( 'ИНН', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'text', 'footer_ogrn', esc_html__( 'ОГРН', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'text', 'footer_privacy_text', esc_html__( 'Текст ссылки на политику', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'text', 'footer_privacy_link', esc_html__( 'Ссылка на политику', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'textarea', 'footer_disclaimer', esc_html__( 'Дисклеймер', 'pokrov' ) ),
				Field::make( 'text', 'footer_dev_label', esc_html__( 'Подпись разработчика', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'text', 'footer_dev_link', esc_html__( 'Ссылка разработчика', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'image', 'footer_dev_logo', esc_html__( 'Логотип разработчика', 'pokrov' ) )
					->set_width( 50 )
					->set_value_type( 'id' ),
			)
		)
		->add_tab(
			esc_html__( 'Модальное окно', 'pokrov' ),
			array(
				Field::make( 'text', 'modal_title', esc_html__( 'Заголовок', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'textarea', 'modal_descr', esc_html__( 'Описание', 'pokrov' ) ),
			)
		)
		->add_tab(
			esc_html__( 'Команда', 'pokrov' ),
			array(
				Field::make( 'text', 'team_label', esc_html__( 'Подпись секции', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'textarea', 'team_title', esc_html__( 'Заголовок', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'complex', 'team_members', esc_html__( 'Сотрудники', 'pokrov' ) )
					->set_layout( 'tabbed-horizontal' )
					->add_fields(
						array(
							Field::make( 'image', 'image', esc_html__( 'Фото', 'pokrov' ) )
								->set_width( 50 )
								->set_value_type( 'id' ),
							Field::make( 'text', 'name', esc_html__( 'Имя', 'pokrov' ) )
								->set_width( 50 ),
							Field::make( 'text', 'descr', esc_html__( 'Специализация', 'pokrov' ) )
								->set_width( 50 ),
						)
					),
			)
		)
		->add_tab(
			esc_html__( 'Кейсы', 'pokrov' ),
			array(
				Field::make( 'text', 'portfolio_label', esc_html__( 'Подпись секции', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'textarea', 'portfolio_title', esc_html__( 'Заголовок', 'pokrov' ) )
					->set_width( 50 )
					->set_help_text( esc_html__( 'Карточки кейсов добавляются в разделе «Кейсы» админки.', 'pokrov' ) ),
			)
		)
		->add_tab(
			esc_html__( 'Отзывы', 'pokrov' ),
			array(
				Field::make( 'text', 'reviews_label', esc_html__( 'Подпись секции', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'textarea', 'reviews_title', esc_html__( 'Заголовок', 'pokrov' ) )
					->set_width( 50 )
					->set_help_text( esc_html__( 'Карточки отзывов добавляются в разделе «Отзывы» админки.', 'pokrov' ) ),
				Field::make( 'complex', 'reviews_stats', esc_html__( 'Рейтинги на сторонних ресурсах', 'pokrov' ) )
					->set_layout( 'tabbed-horizontal' )
					->add_fields(
						array(
							Field::make( 'text', 'rating', esc_html__( 'Оценка (например, 5.0)', 'pokrov' ) )
								->set_width( 50 ),
							Field::make( 'select', 'stars', esc_html__( 'Звёзды', 'pokrov' ) )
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
							Field::make( 'image', 'logo', esc_html__( 'Логотип ресурса', 'pokrov' ) )
								->set_width( 50 )
								->set_value_type( 'id' ),
							Field::make( 'text', 'link', esc_html__( 'Ссылка на ресурс', 'pokrov' ) )
								->set_width( 50 ),
						)
					),
				Field::make( 'textarea', 'reviews_about_descr', esc_html__( 'Текст блока «Мы дорожим репутацией»', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'text', 'reviews_about_btn_text', esc_html__( 'Текст кнопки «Все отзывы»', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'text', 'reviews_about_btn_link', esc_html__( 'Ссылка кнопки «Все отзывы»', 'pokrov' ) )
					->set_width( 50 ),
			)
		)
		->add_tab(
			esc_html__( 'FAQ', 'pokrov' ),
			array(
				Field::make( 'text', 'faq_label', esc_html__( 'Подпись секции', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'textarea', 'faq_title', esc_html__( 'Заголовок', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'image', 'faq_image', esc_html__( 'Фото спикера', 'pokrov' ) )
					->set_width( 50 )
					->set_value_type( 'id' ),
				Field::make( 'text', 'faq_person_name', esc_html__( 'Имя спикера', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'text', 'faq_person_role', esc_html__( 'Должность спикера', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'textarea', 'faq_person_quote', esc_html__( 'Цитата спикера', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'text', 'faq_btn_text', esc_html__( 'Текст кнопки', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'complex', 'faq_items', esc_html__( 'Вопросы и ответы', 'pokrov' ) )
					->set_layout( 'tabbed-horizontal' )
					->add_fields(
						array(
							Field::make( 'text', 'question', esc_html__( 'Вопрос', 'pokrov' ) )
								->set_width( 50 ),
							Field::make( 'textarea', 'answer', esc_html__( 'Ответ', 'pokrov' ) )
								->set_width( 50 ),
						)
					),
			)
		)
		->add_tab(
			esc_html__( 'Консультация', 'pokrov' ),
			array(
				Field::make( 'image', 'consult_bg', esc_html__( 'Фон секции (десктоп)', 'pokrov' ) )
					->set_width( 50 )
					->set_value_type( 'id' ),
				Field::make( 'image', 'consult_bg_sm', esc_html__( 'Фон (мобильный)', 'pokrov' ) )
					->set_width( 50 )
					->set_value_type( 'id' ),
				Field::make( 'text', 'consult_label', esc_html__( 'Подпись секции', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'textarea', 'consult_title', esc_html__( 'Заголовок', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'textarea', 'consult_descr', esc_html__( 'Описание', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'text', 'consult_phone', esc_html__( 'Телефон', 'pokrov' ) )
					->set_width( 50 ),
				Field::make( 'text', 'consult_form_shortcode', esc_html__( 'Шорткод формы (Contact Form 7)', 'pokrov' ) )
					->set_width( 50 )
					->set_help_text( esc_html__( 'Например: [contact-form-7 id="123"]. Форма выводится в правой колонке блока.', 'pokrov' ) ),
				Field::make( 'complex', 'consult_socials', esc_html__( 'Соцсети', 'pokrov' ) )
					->set_layout( 'tabbed-horizontal' )
					->add_fields(
						array(
							Field::make( 'select', 'icon', esc_html__( 'Иконка', 'pokrov' ) )
								->set_width( 50 )
								->set_options(
									array(
										'max' => 'MAX',
										'tg'  => 'Telegram',
										'wh'  => 'WhatsApp',
									)
								),
							Field::make( 'text', 'link', esc_html__( 'Ссылка', 'pokrov' ) )
								->set_width( 50 ),
						)
					),
			)
		);
}
