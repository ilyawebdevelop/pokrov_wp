/* Проверка поддержки webp, добавление класса webp или no-webp для HTML */
export function isWebp() {
	// Проверка поддержки webp
	function testWebP(callback) {
		let webP = new Image();
		webP.onload = webP.onerror = function () {
			callback(webP.height == 2);
		};
		webP.src = "data:image/webp;base64,UklGRjoAAABXRUJQVlA4IC4AAACyAgCdASoCAAIALmk0mk0iIiIiIgBoSygABc6WWgAA/veff/0PP8bA//LwYAAA";
	}
	// Добавление класса _webp или _no-webp для HTML
	testWebP(function (support) {
		let className = support === true ? 'webp' : 'no-webp';
		document.documentElement.classList.add(className);
	});
}

// Подключение анимаций по скроллу
import AOS from 'aos';
AOS.init();

// Tabs
(function () {
	// Находим все независимые блоки табов на странице
	var containers = document.querySelectorAll('.wp-tabs');

	containers.forEach(function (container) {
		var buttons = container.querySelectorAll('.wp-tabs__btn');
		var panels = container.querySelectorAll('.wp-tabs__panel');

		buttons.forEach(function (btn) {
			btn.addEventListener('click', function () {
				var index = btn.getAttribute('data-index');

				buttons.forEach(function (b) { b.classList.remove('active'); });
				panels.forEach(function (p) { p.classList.remove('active'); });

				btn.classList.add('active');

				container.querySelectorAll('.wp-tabs__panel[data-index="' + index + '"]').forEach(function (panel) {
					panel.classList.add('active');
				});

			});
		});
	});
})();