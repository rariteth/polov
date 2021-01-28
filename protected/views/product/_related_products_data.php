<div class="js-basket-list">
  <div class="popup__caption">Вам может понадобиться</div>

  <?php $this->widget(FListView::class, [
    'id' => 'related_popup_list',
    'skin' => ['showBanner' => 1],
    'itemsCssClass' => 'vitrine',
    'dataProvider' => $dataProvider,
    'itemView' => '/product/one/_buy_with_popup_item',
    'template' => '{items}'
  ]);
  ?>

  <div class="related-popup__footer">
    <a class="related-popup__buy-button js-related-list-to-basket" href="">Добавить всё в корзину</a>
    <a class="related-popup__to-basket-button" href="<?php echo $this->createUrl('order/firstStep')?>">Перейти в корзину</a>
  </div>
</div>
