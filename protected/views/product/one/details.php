<?php
/**
 * @var ProductController $this
 * @var Product $model
 * @var FActiveDataProvider $similarDataProvider
 * @var FActiveDataProvider $relatedDataProvider
 * @var FArrayDataProvider $publicationsDataProvider
 * @var FArrayDataProvider $viewedProductsDataProvider
 * @var FArrayDataProvider $giftsDataProvider
 * @var array $_data_
 */
?>

<div class="product-card">
  <section class="product-card__layout">
    <?php $this->renderPartial('one/_gallery', $_data_)?>

    <?php // $this->renderPartial('gift/_gifts', ['dataProvider' => $giftsDataProvider])?>

    <div class="product-card__main">
      <?php if ( $model->dump == ProductDump::NOT_AVAILABLE ) { ?>
        <div class="product-card__availability product-card__availability--not-avail only-small-handheld">
          Нет в наличии
          <?php $this->renderPartial('components/hint', ['hint' => $this->textBlock('hint-not-available')]);?>
        </div>
      <?php } else if ( $model->dump == ProductDump::AVAILABLE_ORDER ) { ?>
        <div class="product-card__availability product-card__availability--not-avail only-small-handheld">
          Под заказ
          <?php //$this->renderPartial('components/hint', ['hint' => $this->renderPartial('/default/product/default_card_hint', null, true)]);?>
        </div>
      <?php } else { ?>
        <div class="product-card__availability product-card__availability--avail only-small-handheld">
          В наличии
          <?php $this->renderPartial('components/hint', ['hint' => $this->textBlock('hint-available')]);?>
        </div>
      <?php }?>
      <div class="product-card__main-header">
        <?php if ( $model->dump == ProductDump::NOT_AVAILABLE ) { ?>
          <div class="product-card__availability product-card__availability--not-avail not-small-handheld">
            Нет в наличии
            <?php $this->renderPartial('components/hint', ['hint' => $this->textBlock('hint-not-available')]);?>
          </div>
        <?php } else if ( $model->dump == ProductDump::AVAILABLE_ORDER ) { ?>
          <div class="product-card__availability product-card__availability--not-avail not-small-handheld">
            Под заказ
            <?php //$this->renderPartial('components/hint', ['hint' => $this->renderPartial('/default/product/default_card_hint', null, true)]);?>
          </div>
        <?php } else { ?>
          <div class="product-card__availability product-card__availability--avail not-small-handheld">
            В наличии
            <?php $this->renderPartial('components/hint', ['hint' => $this->textBlock('hint-available')]);?>
          </div>
        <?php }?>
        <div class="product-card__actions">
          <?php echo $this->favorite->ui->buttonAdd($model, '<i class="icon">'.file_get_contents(dirname(__DIR__, 4) . '/i/favorite-icon-lines.svg').'</i>В избранное', array('class' => 'item item--favorite'), \argilla\collection\ui\FavoriteUI::BT_TOGGLE)?>
          <?php echo $this->compare->ui->buttonAdd($model, '<i class="icon">'.file_get_contents(dirname(__DIR__, 4) . '/i/compare-icon-lines.svg').'</i>Сравнить', array('class' => 'item item--compare'), \argilla\collection\ui\FavoriteUI::BT_TOGGLE)?>
        </div>

        <?php if( $model->category &&  $model->category->image ) {?>
          <a class="product-card__producer" href="">
            <img src="<?php echo $model->category->image->pre;?>" alt="">
          </a>
        <?php }?>
      </div>
      <?php ViewHelper::header($model->getHeader(), 'h1', array('class' => 'product-card__caption subcaption'))?>
      <?php Yii::app()->meta->registerVar('цена', $model->getPrice().' руб.');?>
      <div class="product-card__article">Артикул: <?php echo $model->getArticul(); ?></div>
      <?php $this->renderPartial('one/_commerce', $_data_);?>
      <a class="quick-view-popup__more-link" href="<?php echo $this->curcity['url']?><?php echo $model->getUrl(); ?>">Подробнее <i class="icon"></i></a>
    </div>
  </section>
</div>

<?php // Критические стили для общих блоков, используемые на текущей странице как некритические ?>
<?php echo Yii::app()->css->link('card-critical.css')?>
<script src="/js/cssrelpreload.js"></script>
