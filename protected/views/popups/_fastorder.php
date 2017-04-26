<?php
/**
 * @var FController $this
 */
?>
<?php $fastOrder = $this->basket->ui->getFastOrderUI();?>
<?php $fastOrder->beginPopup(['class' => 'popup fast-order-popup'])?>
  <!--noindex-->
<?php echo $fastOrder->buttonClose(['class' => 'popup--close']);?>

    <div class="fast-order-group">
      <div class="vitrine tile-view">
        <div class="fast-order--product">
          <?php $fastOrder->beginTemplate()?>
          {rating}
          {articul}
            <a href="{url}" class="product--image">
              <img src="{img}" alt="{name}" class="animate-image" />
            </a>
            <div class="product--name">
              <a href="{url}">{name}</a>
            </div>
            <div class="product--price">
              <div class="product-price--label">
                Цена
              </div>
              <div class="group">
                <?php /* <div class="old-price">500 000</div> */?>
                <div class="price">{price}</div>
              </div>
              <div class="product-price--currency">
                руб.
              </div>
            </div>
          <?php $fastOrder->endTemplate()?>
        </div>
      </div>

      <div class="fast-order--form">
        <div class="h3 medium text-center m30">Форма быстрой заявки</div>
        <div id="<?php echo $fastOrder->successMessageId?>" style="display: none">
          <?php echo $this->textBlockRegister('Успешный быстрый заказ', 'Заказ успешно отправлен')?>
        </div>
        <?php echo $this->fastOrderForm?>
      </div>
    </div>
  <!--/noindex-->
<?php $fastOrder->endPopup()?>