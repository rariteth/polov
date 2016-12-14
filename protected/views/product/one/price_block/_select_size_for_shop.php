<?php
/**
 * @var ProductController $this
 * @var Product $model
 * @var FActiveDataProvider $similarDataProvider
 * @var FActiveDataProvider $relatedDataProvider
 * @var FActiveDataProvider $colorsDataProvider
 * @var array $_data_
 * @var Product $product
 */
?>
<?php if( $model->getRemainderList() && !$model->getRemainderList()->isEmpty() ) {?>
  <?php $isSetNamePartOne = ViewHelper::isSetNamePart($model->getRemainderList()->getOffers(), 1)?>
  <?php $isSetNamePartTwo = ViewHelper::isSetNamePart($model->getRemainderList()->getOffers(), 2)?>
  <table class="product-card--sizes table-view js-size-toggler">
    <tr>
      <?php if( $isSetNamePartOne ) {?><th>Рама</th><?php }?>
      <?php if( $isSetNamePartTwo ) {?><th>Рост</th><?php }?>
      <th>Наличие</th>
      <th class="extra">Самовывоз</th>
      <th></th>
    </tr>

    <?php foreach($model->getRemainderList()->getOffers() as $offer) {?>
      <tr>
        <?php if( $isSetNamePartOne ) {?><td class="bb"><?php echo $offer->getShortNamePart(1);?></td><?php }?>
        <?php if( $isSetNamePartTwo ) {?><td><?php echo $offer->getShortNamePart(2);?></td><?php }?>
          <?php $details = ViewHelper::getAmountDetails($model->getRemainderList(), $offer);?>
          <td>
            <?php if( $details['shopsAvailableAmount'] > 0 ) {?>
              <a href="#availability-popup" class="js-overlay">в <?php echo $details['shopsAvailableAmount'].Utils::plural($details['shopsAvailableAmount'], '-ом магазине,-х магазинах');?></a>
            <?php } else if( $details['allWarehousesAvailableAmount'] > 0 ) {?>
              На складах
            <?php } else {?>
              Нет в наличии
            <?php }?>
          </td>
        <td class="text-center extra">
          <?php if( $details['shopsAvailableAmount'] > 0 ) {?>
            <span class="icon-yes"></span>
          <?php } else {?>
            <span class="icon-no"></span>
          <?php }?>
        </td>
        <td>
          <?php if( $details['shopsAvailableAmount'] > 0 ) {?>
            <?php echo ViewHelper::getOfferElement($offer, array('class' => 'size allowedBuy'));?>
          <?php } else if( $details['allWarehousesAvailableAmount'] > 0 ) {?>
            <?php echo ViewHelper::getOfferElement($offer, array('class' => 'size disabled allowedBuy'));?>
          <?php } else {?>
            <?php echo ViewHelper::getOfferElement($offer, array('class' => 'size disabled'));?>
          <?php }?>
        </td>
      </tr>
    <?php }?>
  </table>

  <div class="avail-buttons">
    <div class="product-card--buttons group half-m">
      <a class="btn blue-btn h70btn wide-btn s34 light js-basket-button-mirror" href="#">Забронировать*</a>
    </div>
    <div class="product-card--buttons wide s12">
      <?php echo $this->textBlockRegister('Текст о бронировании', '<span class="blue s30 reserv-hint">*</span> Бронь снимается через 20 минут после назначенного времени')?>
    </div>
  </div>

  <div class="not-avail-buttons" style="display: none">
    <div class="product-card--buttons group half-m">
      <a class="btn blue-btn h70btn wide-btn s20 light js-overlay" href="#wait-incoming-popup">Сообщить о поступлении</a>
    </div>
  </div>

<?php }?>