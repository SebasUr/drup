(function (Drupal) {
  'use strict';
  Drupal.behaviors.bookstoreEnhancements = {
    attach: function (context) {
      const ctas = context.querySelectorAll('.hero-cta-group .btn');
      ctas.forEach(btn => {
        if (btn.dataset.enhanced) return;
        btn.dataset.enhanced = '1';
        btn.addEventListener('mouseenter', () => btn.classList.add('is-hover'));
        btn.addEventListener('mouseleave', () => btn.classList.remove('is-hover'));
      });
      context.querySelectorAll('.product-card__summary').forEach(p => {
        if (p.textContent.length > 260) {
          p.textContent = p.textContent.slice(0, 257) + '…';
        }
      });
    }
  };
})(Drupal);
