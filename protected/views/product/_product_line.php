<?php
/**
 * @var FController $this
 * @var Product $data
 */
?>
<div class="product js-product-list-element">
  <div class="nofloat js-parent-change-basket-parameter">
    <div class="product-icons">
      <?php if( $data->spec ) { ?>
        <span class="leader"></span>
      <?php } ?>
      <?php if( $data->novelty ) { ?>
        <span class="new">new</span>
      <?php } ?>
      <?php if( $economy = PriceHelper::getEconomyPercent($data->getPriceOld(), $data->getPrice()) ) {?>
        <span class="discount">
          -<?php echo $economy;?>%
        </span>
      <?php }?>
    </div>
    <a href="<?php echo $data->getUrl()?>" class="product-image">
      <?php if( $image = $data->getImage() ) { ?>
        <img src="<?php echo $image->pre?>" alt="<?php echo $data->getHeader()?>" />
      <?php } ?>
    </a>

    <div class="inner no-overflow">
      <div class="product-name">
        <a href="<?php echo $data->getUrl()?>"><?php echo $data->getHeader()?></a>
      </div>

      <?php if( $articul = $data->getArticul() ) {?>
        <div class="product-article">
          Артикул: <span class="articul-value"><?php echo $articul?></span>
        </div>
      <?php }?>

      <div class="product-avail-block">
        <div class="<?php echo $data->getDumpClass();?>">
          <?php if( $data->getDump() ) {?>
            <?php echo $data->getDumpName();?>
          <?php } else {?>
            <?php echo $data->getDumpName();?>
          <?php }?>
        </div>
      </div>

      <div class="product-fav-block">
        <?php if( $widget->skin != 'compare' ) { ?>
          <?php echo $this->compare->buttonAdd($data->getBasketElement(), array('в сравнение', 'в сравнении'), array('class' => 'compare-link', 'title' => 'В сравнение'))?>
        <?php } else { ?>
          <?php echo $this->compare->buttonRemove($data->getBasketElement(), '', array('class' => 'remove'))?>
        <?php } ?>

        <?php echo $this->favorite->buttonAdd($data->getBasketElement(), array('В избранное', 'В избранном'), array('title' => 'В избранное'), FBasket::BT_TOGGLE)?>
      </div>

      <div class="product-features">
        <?php foreach( $data->getFeatures() as $item ) { ?>
          <span class="feature" data-tooltip="<?php echo $item->name ?>" style="background-image: url(<?php echo $item->image?>)"></span>
        <?php } ?>
      </div>

      <?php if( $parameterName = $data->getBasketParameter() ) {?>
        <div class="m25">
          <?php $this->renderPartial('basket_parameter/_basket_parameter', array('parameterName' => $parameterName))?>
          <?php if( isset($data->section) && !empty($data->section->size) ) {?>
            <a style="font-size:17px;" href="" class="sizes-table-link sizetable-popup" data-url="<?php echo Yii::app()->createUrl('product/dynamicSizeTable', array('sectionId' => $data->section->id)); ?>"
               data-section-id="<?php echo $data->section->id ?>">Таблица размеров</a>
          <?php } ?>
        </div>
      <?php }?>

      <?php if( empty($data->modifications) ) {?>
        <div class="hr1 dotted"></div>
        <div class="no-overflow m20 center js-basket-amount-parent">
          <div class="price-block fl">
            <?php if( PriceHelper::isNotEmpty($data->getPriceOld()) ) {?>
              <div class="old-price"><?php echo PriceHelper::price($data->getPriceOld());?></div>
            <?php }?>
            <div class="product-price">
              <span class="price-label">Цена:</span>
                  <span class="price">
                    <span class="price-value"><?php echo PriceHelper::price($data->getPrice(), '</span> <span class="currency">руб.');?></span>
                  </span>
            </div>
          </div>

          <div class="fr">
            <?php if( $data->getDump() ) { ?>
              <?php echo $this->basket->buttonAdd($data->getBasketElement(), array('Купить', 'В корзине'), array('class' => 'btn green-contour-btn buy-btn'))?>
            <?php } else { ?>
              <a class="btn green-contour-btn buy-btn disabled-btn">Купить</a>
            <?php } ?>
          </div>

          <div class="amount-selector">
            Количество:
                <span class="spinner">
                  <span class="spinner-down"></span>
                  <?php echo $this->basket->inputAmountButtonAdd('.js-basket-amount-parent', array('class' => 'inp'))?>
                  <span class="spinner-up"></span>
                </span>
          </div>
        </div>
        <div class="hr1 dotted"></div>
      <?php }?>
      <div class="product-description">
        <?php echo $data->notice;?>
      </div>

      <div class="nofloat short-params">
        <div class="l-main">
          <div class="s16">Производитель: <a href="<?php echo Yii::app()->createUrl('product/category', array('category'=>$data->category->url))?>" class="bb"><?php echo $data->category->name;?></a></div>
        </div>
        <div class="r-main">
          <div class="s16">Модель: <a href="<?php echo $data->getUrl()?>" class="bb"><?php echo $data->model;?></a></div>
        </div>
      </div>

    </div>
  </div>

  <?php if( $data->modifications ) {?>
    <div class="models-block collapsed">
      <?php $this->renderPartial('modification/_table_modifications', array('model' => $data));?>
      <?php if( count($data->modifications) > 5 ) {?>
        <div class="center">
          <span class="toggler"><span>Свернуть</span><span>Показать все (<?php echo count($data->modifications);?> моделей)</span></span>
        </div>
      <?php }?>
    </div>
  <?php }?>
</div>