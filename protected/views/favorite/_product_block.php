<?php
/**
 * @var FController $this
 * @var Product $data
 */
?>

<div class="product">
  <div class="product--image">
    <a href="<?php echo $data->getUrl()?>">
      <?php if( $image = $data->getImage() ) { ?>
        <img src="<?php echo $image->pre?>" alt="<?php echo CHtml::encode($data->getHeader())?>" />
      <?php } ?>
    </a>
    <?php
    // Здесь выводится не <button>, а <a> - надо поменять вёрстку!!!
    //echo $this->favorite->ui->buttonRemove($data, '', ['class' => 'product--remove']);?>
    <button class="product--remove"></button>
  </div>
  <div class="product--controls">
    <label class="product--check js-checkbox">
      <?php echo $this->favorite->ui->inputCheckElement($data) ?>
      <!--<input type="checkbox" checked />-->
    </label>
    <div class="spinner js-spinner">
      <button class="spinner-down js-spinner-down">–</button>
      <?php echo $this->favorite->ui->inputAmountCollection($data, array('class' => 'inp')) ?>
      <button class="spinner-up js-spinner-up">+</button>
      <div class="spinner-unit"><?php echo Yii::t('app', 'рулон|рулона|рулонов', $data->collectionAmount) ?></div>
    </div>
  </div>

  <table class="product--params">
    <?php if ($data->articul) {?>
    <tr>
      <th>Артикул:</th>
      <td><?php echo $data->articul ?></td>
    </tr>
    <?php } ?>

    <?php if ($data->collection) {?>
    <tr>
      <th>Коллекция:</th>
      <td><?php echo $data->collection->name ?></td>
    </tr>
    <?php } ?>

    <?php if ($data->category) {?>
    <tr>
      <th>Фабрика:</th>
      <td><?php echo $data->category->name ?></td>
    </tr>
    <?php } ?>

    <?php if ($size = $data->size()->getLengthWidthMeter()) {?>
    <tr>
      <th>Размер:</th>
      <td><?php echo $size ?></td>
    </tr>
    <?php } ?>

    <tr>
      <th>Цена:</th>
      <td><?php echo PriceHelper::price($data->getPrice(), ' <span class="currency">₽</span>')?></td>
    </tr>
  </table>

  <?php echo $this->favorite->ui->inputCommentElement($data, array('class' => 'textarea product--comment', 'placeholder' => 'Комментарий, например: "Для детской"', 'rows' => 4)) ?>
  <!--<a class="product--buy-btn" href="">Купить</a>-->
  <?php if ( $data->dump != ProductDump::NOT_AVAILABLE ) { ?>
    <?php echo $this->basket->ui->buttonAdd($data, ['Купить', 'В корзину'], ['class' => 'product--buy-btn'], \argilla\collection\ui\BasketUI::BT_GO_TO_COLLECTION)?>
  <?php }?>

</div>



<?php /*

<div class="product">
    <div class="product--image">
      <a href="<?php echo $data->getUrl()?>">
        <?php if( $image = $data->getImage() ) { ?>
          <img src="<?php echo $image->pre?>" alt="<?php echo CHtml::encode($data->getHeader())?>" />
        <?php } ?>
      </a>
      <div class="product--icons">
        <?php if( $data->discount ) { ?>
          <div class="icon icon_discount"></div>
        <?php } ?>
        <?php if( $data->spec ) { ?>
          <div class="icon icon_leader"></div>
        <?php } ?>
        <?php if( $data->novelty ) { ?>
          <div class="icon icon_new"></div>
        <?php } ?>
      </div>
    </div>
    <?php echo $this->favorite->ui->buttonRemove($data, '[x]', ['class' => 'product--remove']);?>
    <?php if ( $data->dump == ProductDump::NOT_AVAILABLE ) { ?>
      <div class="product--availability">нет в наличии</div>
    <?php } else if ( $data->dump == ProductDump::AVAILABLE_ORDER ) { ?>
      <div class="product--availability">под заказ</div>
    <?php } else { ?>
      <div class="product--availability">в наличии</div>
    <?php }?>
    <div class="product--name">
      <a href="<?php echo $data->getUrl()?>"><?php echo $data->getHeader();?></a>
    </div>
    <div class="product--footer">
      <?php if ($data->articul) {?><div>Артикул: <?php echo $data->articul ?></div><?php } ?>
      <?php if ($data->collection) {?><div>Коллекция: <?php echo $data->collection->name ?></div><?php } ?>
      <?php if ($data->category) {?><div>Фабрика: <?php echo $data->category->name ?></div><?php } ?>
      <?php if ($size = $data->size()->getLengthWidthMeter()) {?><div>Размер: <?php echo $size ?></div><?php } ?>
      <div>Цена: <?php echo PriceHelper::price($data->getPrice(), ' <span class="currency"><span>₽</span></span>')?></div>

      <?php if ( $data->dump != ProductDump::NOT_AVAILABLE ) { ?>
        <?php echo $this->basket->ui->buttonAdd($data, ['Купить', 'В корзину'], ['class' => 'product--buy-btn'], \argilla\collection\ui\BasketUI::BT_GO_TO_COLLECTION)?>
      <?php }?>
    </div>
</div>

 */ ?>


