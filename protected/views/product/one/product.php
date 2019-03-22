<?php
/**
 * @var ProductController $this
 * @var Product $model
 * @var FActiveDataProvider $similarDataProvider
 * @var FActiveDataProvider $relatedDataProvider
 * @var array $_data_
 * @var argilla\ext\onTime\DeliveryInformation $deliveryInformation
 * @var StatisticService $statistic
 */
?>

<div class="wrapper">
  <?php $this->renderPartial('/_breadcrumbs');?>
</div>

<div class="product-card">
  <div class="product-card--caption">
    <?php ViewHelper::header($model->getHeader(), 'h1', array('class' => 'h1'))?>
    <?php Yii::app()->meta->registerVar('цена', $model->getPrice().' руб.');?>
  </div>

  <div class="wrapper">
    <div class="product-card--article">Арт. <?php echo $model->getArticul(); ?></div>

    <div class="product-card--content">
      <div class="product-card--gallery-column">
        <?php $this->renderPartial('one/_gallery', $_data_)?>
        <?php /*
        <?php if( $model->action ) { ?>
          <span class="icon icon_discount" title="Акция"></span>
        <?php } ?>
        <?php if( $model->spec ) { ?>
          <span class="icon icon_leader" title="Хит продаж"></span>
        <?php } ?>
        <?php if( $model->novelty ) { ?>
          <span class="icon icon_new" title="Новинка"></span>
        <?php } ?>
        <?php if( $model->free_delivery ) { ?>
          <span class="icon icon_free-delivery" title="Бесплатная доставка"></span>
        <?php } ?>
        <?php if( $model->discount ) { ?>
          <span class="icon icon_best-price" title="Лучшая цена"></span>
        <?php } ?>
        */ ?>
        <div class="product-card--sharing">
          Поделиться
          <div class="ya-share2" data-services="facebook,vkontakte,odnoklassniki,twitter" data-bare></div>
        </div>
      </div>

      <div class="product-card--info-column">
        <?php $this->renderPartial('one/_commerce', $_data_);?>

        <?php $this->renderPartial('one/_parameters', array('parameters' => $model->getParametersCard(), 'model' => $model))?>
      </div>
    </div>
  </div>
</div>

