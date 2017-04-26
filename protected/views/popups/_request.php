<?php
/**
 * @var FController $this
 */
?>
<?php $requestProduct = $this->basket->ui->getRequestUI();?>
<?php $requestProduct->beginPopup(['class' => 'popup fast-order-popup'])?>
  <!--noindex-->
<?php echo $requestProduct->buttonClose(['class' => 'popup--close']);?>

  <div class="fast-order-group">
    <div class="vitrine tile-view">
      <div class="fast-order--product">
        <?php $requestProduct->beginTemplate()?>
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
        <?php $requestProduct->endTemplate()?>
      </div>
    </div>

    <div class="fast-order--form">
      <div class="h3 medium text-center m30">Форма заявки</div>
      <div id="<?php echo $requestProduct->successMessageId?>" style="display: none">
        <?php echo $this->textBlockRegister('Успешный запрос', 'Запрос успешно отправлен')?>
      </div>
      <?php echo $this->getRequestForm()->render()?>
    </div>
  </div>
  <!--/noindex-->
<?php $requestProduct->endPopup()?>