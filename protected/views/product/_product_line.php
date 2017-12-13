<?php
/**
 * @var FController $this
 * @var Product $data
 * @var array $_data_
 */
?>
<div class="product js-ecommerce-impression" data-ecommerce="<?php echo $this->eeCommerce->json('impression', [$data, $widget->listName]) ?>">
  <div class="product--first-column">
    <div class="product--actions">
      <?php if( $data->recommendable ) { ?>
        <span class="icon leader">Лидер продаж</span>
      <?php } ?>
      <?php if( $data->novelty ) { ?>
        <span class="icon new">Новинка</span>
      <?php } ?>
      <?php if ( $data->discount ) { ?>
        <span class="icon sale">Акция</span>
      <?php } ?>
    </div>

    <div class="product--image-wrapper">
      <a href="<?php echo $data->getUrl()?>" class="product--image js-ecommerce-click" data-ecommerce="<?php echo $this->eeCommerce->json('click', [$data, $widget->listName]) ?>">
        <?php if( $image = $data->getImage() ) { ?>
          <img src="/i/sp.gif" alt="<?php echo CHtml::encode($data->getHeader())?>" class="js-animate-image js-lazy-pic" data-src="<?php echo $image->pre?>" />
        <?php } ?>
      </a>
      <?php if( $image = $data->getImage() ) { ?>
        <div class="product--gallery js-gallery">
          <a href="<?php echo $image->big?>" class="product--zoom js-gallery-item"></a>
          <?php if( $images = $data->getImages('gallery') ) { ?>
            <div class="product--other-photos">
              <?php foreach($images as $image) { ?>
                <a href="<?php echo $image?>" class="js-gallery-item"></a>
              <?php } ?>
            </div>
          <?php } ?>
        </div>
      <?php } ?>
    </div>
  </div>

  <div class="product--second-column">
    <div class="product--name">
      <a href="<?php echo $data->getUrl()?>" class="js-ecommerce-click" data-ecommerce="<?php echo $this->eeCommerce->json('click', [$data, $widget->listName]) ?>">
        <?php echo $data->getHeader()?>
      </a>

      <?php if( $data->alt_name ) {?>
        <div class="product--sort">
          <?php echo $data->alt_name;?>
        </div>
      <?php }?>
    </div>
    <div class="product--params">
      <?php /*if( PriceHelper::isNotEmpty($data->rating) ) {?>
        <dl class="param">
          <dt class="product--param-name">Рейтинги пользователей</dt>
          <dd class="product--param-value">
            <div class="product--rating"><?php echo $data->rating;?></div>
          </dd>
        </dl>
      <?php }*/?>

      <?php $this->renderPartial('_choose_volume', $_data_);?>

      <?php if( $ratingCritics = WineHelper::getRatingCritics($data) ) {?>
        <dl class="param">
          <dt class="product--param-name">Рейтинги критиков</dt>
          <dd class="product--param-value">
            <div class="product--tags">
              <?php foreach($ratingCritics as $ratingCritic) {?>
                <?php WineHelper::renderRatingCritics($ratingCritic)?>
              <?php }?>
            </div>
          </dd>
        </dl>
      <?php }?>

      <?php if( $data->volume ) {?>
        <dl class="param">
          <dt class="product--param-name">Объем:</dt>
          <dd class="product--param-value">
            <a href="<?php echo WineHelper::createFilterUrl($data, $data->volume);?>"><?php echo $data->volume->name;?></a>
          </dd>
        </dl>
      <?php }?>

      <?php if( $regionUrl = WineHelper::getRegionUrl($data) ) {?>
        <dl class="param">
          <dt class="product--param-name">Регион:</dt>
          <dd class="product--param-value">
            <?php echo $regionUrl?>
          </dd>
        </dl>
      <?php }?>

      <?php if( $data->category ) {?>
        <dl class="param">
          <dt class="product--param-name">Производитель:</dt>
          <dd class="product--param-value">
            <a href="<?php echo WineHelper::createFilterUrl($data, $data->category);?>"><?php echo $data->category->name;?></a>
          </dd>
        </dl>
      <?php }?>

      <?php if( $data->type ) {?>
        <dl class="param">
          <dt class="product--param-name">Цвет:</dt>
          <dd class="product--param-value">
            <a href="<?php echo $this->createUrl('product/type', ['type' => $data->type->url]);?>"><?php echo $data->type->name;?></a>
          </dd>
        </dl>
      <?php }?>

      <?php foreach($data->getParametersLine() as $parameter) {?>
        <dl class="param">
          <dt class="product--param-name"><?php echo $parameter->name;?>:</dt>
          <dd class="product--param-value">
            <?php echo WineHelper::createFilterParamUrl($data, $parameter);?>
          </dd>
        </dl>
      <?php }?>
    </div>
  </div>

  <div class="product--third-column">
    <div class="product--article"><?php echo $data->getCode()?></div>

    <?php if( Yii::app()->user->isCallcenterOperator() ) {?>
      <?php if( $data->dump == ProductDump::AVAILABLE ) { ?>
        <div class="product--availability is-avail">В наличии</div>
      <?php } else if ( $data->dump == ProductDump::NOT_AVAILABLE ) { ?>
        <!--noindex--><div class="product--availability avail-not">Нет в наличии</div><!--/noindex-->
      <?php } else if( $data->dump == ProductDump::AVAILABLE_ORDER ) { ?>
        <div class="product--availability avail-order">Под заказ</div>
      <?php } ?>
      <?php if ($data->margin == 0 ) { ?>
        <div class="product--icon-unprofitable"><span>Маленькая<br> прибыль</span></div>
      <?php } ?>
    <?php }?>

    <div class="product--price">
      <div class="product-price--label">
        Цена
      </div>
      <div class="group">
        <?php if( PriceHelper::isNotEmpty($data->getPriceOld()) ) { ?>
          <div class="old-price"><?php echo PriceHelper::price($data->getPriceOld(), null)?></div>
        <?php } ?>
        <div class="price"><?php echo PriceHelper::price($data->getPrice(), null)?></div>
      </div>
      <div class="product-price--currency">
        руб.
      </div>
    </div>

    <?php if( $score = $data->getScore() ) {?>
      <div class="product--bonuses">
        <?php echo WineHelper::score($score);?> <a href="#bonuses--hint" data-ajax-url="popup/_bonuses" class="product--hint js-ajax-overlay"></a>
      </div>
    <?php }?>

    <div class="product--buttons">
      <?php if( true /*$data->dump != ProductDump::NOT_AVAILABLE*/ ) {?>
        <!--noindex-->
        <?php echo $this->basket->ui->buttonAdd($data, ['В корзину', 'В корзине'], [
          'class' => 'product--buy-btn js-ecommerce-add',
          'data-ecommerce' => json_encode($this->eeCommerce->add($data, $widget->listName)),
        ], \argilla\collection\ui\BasketUI::BT_GO_TO_COLLECTION)?>
        <!--/noindex-->
        <?php WineHelper::fastOrderButton($data)?>
      <?php } else {?>
        <?php WineHelper::requestOrderButton($data)?>
      <?php }?>
      <?php echo $this->favorite->ui->buttonAdd($data, '', [
        'class' => 'product--fav-btn js-ecommerce-click',
        'data-ecommerce' => json_encode($this->eeCommerce->click($data, $widget->listName)),
      ], \argilla\collection\ui\FavoriteUI::BT_TOGGLE)?>
    </div>
  </div>

  <?php echo $this->renderPartial('_product_line_right_params', $_data_);?>
</div>
