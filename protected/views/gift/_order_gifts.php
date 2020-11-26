<?php
/**
 * @var OrderController $this
 * @var FArrayDataProvider $dataProvider
 */

use argilla\modules\gift\components\GiftManager;

$dataProvider = GiftManager::getInstance()->getGiftsDataProviderByCollection($this->basket);
?>

<?php if( $dataProvider->itemCount > 0 ) {?>

  <div class="product-card__gifts">
    <div class="product-card__gifts-caption">Ваш подарок</div>
    <?php
    /**
     * @var FListView $listView
     */
    $listView = $this->widget('FListView', array(
      'dataProvider' => $dataProvider,
      'itemsTagName' => null,
      'pagerContainerTag' => null,
      'itemView' => '/gift/_gift',
      'template' => '{items}',
      'htmlOptions' => array('class' => 'order-page__gifts-list gifts-list'),
    )); ?>
    <div class="order-page__gifts-hint">
      Необходимое количество рассчитает менеджер магазина при&nbsp;подтверждении заказа.
    </div>
  </div>
<?php }?>
