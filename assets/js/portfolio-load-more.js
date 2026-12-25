/**
 * Страница «Кейсы»: кнопка «Показать ещё».
 *
 * Все кейсы выводятся в HTML сразу, скрытые помечены классом d-none.
 * По клику на кнопку показываем следующую порцию карточек.
 */
(function () {
  const buttons = document.querySelectorAll('.js-portfolio-more');

  buttons.forEach((button) => {
    const section = button.closest('section');
    const grid = section ? section.querySelector('.js-portfolio-grid') : null;

    if (!grid) return;

    const perClick = parseInt(button.dataset.loadCount, 10) || 4;

    const getHiddenCards = () => Array.from(grid.querySelectorAll('.portfolio-col.d-none'));

    const hideButton = () => {
      button.classList.add('d-none');
    };

    if (!getHiddenCards().length) {
      hideButton();
      return;
    }

    button.addEventListener('click', () => {
      const hiddenCards = getHiddenCards();

      hiddenCards.slice(0, perClick).forEach((card) => {
        card.classList.remove('d-none');
      });

      if (hiddenCards.length <= perClick) {
        hideButton();
      }
    });
  });
})();
