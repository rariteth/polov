<?php
/**
 * @var FController $this
 */
?>

<div class="popup basket-success-popup" id="basket-success-popup">
  <button class="popup--close js-close-popup"></button>
  <div class="basket-success-popup--content">
    <p>Артикул: <span class="basket-success-popup--highlighted-text">7539-15</span></p>
    <p>Количество: <span class="basket-success-popup--highlighted-text">1 рулон</span></p>
    <p>Добавлен в корзину</p>
    <p class="basket-success-popup--discount">
      Отправьте запрос и получите дополнительную скидку!
    </p>
  </div>
  <div class="basket-success-popup--controls">
    <a class="basket-success-popup--back-button js-close-popup">Продолжить покупки</a>
    <a class="basket-success-popup--order-button" href="<?php echo $this->createUrl('order/firstStep'); ?>">Оформить заказ</a>
  </div>
</div>
