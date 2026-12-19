((Drupal, once) => {
  Drupal.behaviors.ironforgePricing = {
    attach(context) {
      once('ironforge-pricing', '.pricing', context).forEach((section) => {
        const cards = section.querySelectorAll('.plan[data-plan-id]');
        const detailItems = section.querySelectorAll('.pricing__details-item[data-plan-id]');

        cards[0].classList.add("is-active");

        cards.forEach((selectedCard) => {
          selectedCard.addEventListener('click', () => {
            const targetId = selectedCard.dataset.planId;

            cards.forEach((card) => card.classList.toggle('is-active', card === selectedCard));
            detailItems.forEach((item) => {
              item.classList.toggle('is-active', item.dataset.planId === targetId);
            });
          });
        });
      });
    },
  };
})(Drupal, once);
