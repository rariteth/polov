<?php
/**
 * @var FController $this
 */
?>

<div class="info-page--form">
  <div class="bookmarks-page--caption">
    <div class="h1">Напишите нам</div>
  </div>
  <div class="wrapper wrapper_small">
    <div class="bookmarks-page--form-container">
      <?php echo $this->contactsForm ?>

      <div class="bookmarks-page--form-description">
        <?php echo $this->textBlockRegister('Форма Напишите нам - Отправьте запрос','
        <span>
          Отправьте запрос<br>
          и получите дополнительную скидку!
        </span>
        Наши менеджеры оперативно сообщат о&nbsp;наличии, условия, сроки доставки в Ваш город и индивидуальное предложение, в зависимости от суммы заказа.
        '); ?>
      </div>
    </div>
  </div>
</div>