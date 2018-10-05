<?php
/**
 * @var ProductController $this
 * @var Product $model
 * @var FActiveDataProvider $similarDataProvider
 * @var FActiveDataProvider $relatedDataProvider
 * @var FActiveDataProvider $visitedDataProvider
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
    <?php Yii::app()->meta->registerClip('цена', $model->getPrice().' руб.');?>
  </div>

  <div class="wrapper">
    <div class="product-card--article">Арт. <?php echo $model->getArticul(); ?></div>

    <?php if (isset($model->category->brag) && !empty($model->category->brag)) { ?>
    <div class="attention-block">
      <div class="attention-block--content">
        <?php echo $model->category->brag ?>
      </div>
    </div>
    <?php }?>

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
        <?php if( $model->quick_delivery ) { ?>
          <span class="icon icon_fast-delivery" title="Быстрая доставка"></span>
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
        <div class="product-card--primary-info-group">
          <div class="product-card--row">
            <div class="product-card--group product-card--group_avail-group">
              <?php if ( $model->dump == ProductDump::NOT_AVAILABLE ) { ?>
                <div class="product-card--avail">Под заказ</div>
              <?php } else if ( $model->dump == ProductDump::AVAILABLE_ORDER ) { ?>
                <div class="product-card--avail">Под заказ</div>
              <?php } else { ?>
                <div class="product-card--avail">В наличии на складе</div>
              <?php }?>


              <?php if( PriceHelper::isNotEmpty($model->getPriceOld()) ) { ?>
                <div class="product-card--old-price">
                  <span class="js-price" data-price="<?php echo PriceHelper::isNotEmpty($model->getPriceOld()) ? $model->getPriceOld() : ''?>">
                    <?php echo PriceHelper::price($model->getPriceOld(), ' <span class="currency"><span>₽</span></span>')?>
                  </span>
                </div>
              <?php } ?>

              <div class="product-card--price">

                <span class="js-price" data-price="<?php echo PriceHelper::isNotEmpty($model->getPrice()) ? $model->getPrice() : ''?>">
                  <?php echo PriceHelper::price($model->getPrice(), ' <span class="currency"><span>₽</span></span>')?>
                </span>
                <?php if( $economy = PriceHelper::getEconomyPercent($model->getPriceOld(), $model->getPrice()) ) { ?>
                  <div class="product-card--discount">
                    <?php echo $economy;?>%
                  </div>
                <?php } ?>

                <?php echo $this->favorite->ui->buttonAdd($model, 'избранное', array('class' => 'product-card--fav-btn-inline'), \argilla\collection\ui\FavoriteUI::BT_TOGGLE) ?>
              </div>
            </div>

            <div class="product-card--group product-card--group_params-group">
              <?php if( !empty($model->collection) && !empty($model->collection->delivery_time) ) {?>
                <div class="product-card--terms">Срок поставки: <?php echo $model->collection->delivery_time;?></div>
              <?php }?>

              <table class="product-card--short-params">
                <?php if( $length = $model->size()->getLengthMeter() ) {?>
                  <tr>
                    <td>Длина рулона (м):</td>
                    <td><?php echo $length?></td>
                  </tr>
                <?php }?>
                <?php if( $width = $model->size()->getWidthMeter() ) {?>
                  <tr>
                    <td>Ширина рулона (м):</td>
                    <td><?php echo $width?></td>
                  </tr>
                <?php }?>
                <?php if( $rapport = $model->size()->getRapportCentimeter()) {?>
                  <tr>
                    <td>Подгон в рулоне (см):</td>
                    <td><?php echo $rapport;?></td>
                  </tr>
                <?php }?>
              </table>
            </div>
          </div>

          <div class="product-card--row product-card--row_buy-block">
              <div class="product-card--buttons-group">

                <?php //if( $model->dump != ProductDump::NOT_AVAILABLE && $model->getPrice() > 0 ) {?>
                  <?php
                    echo $this->basket->ui->buttonAdd($model,
                        array('Купить', 'В корзину'),
                        array(
                            'class' => 'product-card--buy-btn',
                            'href' => $this->createUrl('order/firstStep'),
                        ),
                        \argilla\collection\ui\BasketUI::BT_GO_TO_COLLECTION
                    );
                    ?>
                  <div class="text-center">
                    <?php echo $this->basket->ui->getFastOrderUI()->button($model, 'Купить в 1 клик', ['class' => 'product-card--fast-order-link'], [
                        'name' => $model->getName(),
                        'url' => $model->getUrl(),
                        'img' => $model->image->pre
                    ])?>
                  </div>
                <?php //} ?>
              </div>
            <?php /*} else {?>
              <?php #OboimaHelper::requestOrderButton($model)?>
            <?php }*/?>

            <?php //if( $model->dump != ProductDump::NOT_AVAILABLE && $model->getPrice() > 0 ) {?>
              <div class="product-card--spinner spinner js-spinner">
                <button class="spinner-down js-spinner-down">–</button>
                <?php echo $this->basket->ui->inputAmountButtonAdd('.product-card--buy-btn', ['class' => 'inp', 'id' => 'number_of_rolls']);?>
                <button class="spinner-up js-spinner-up">+</button>
                <div class="spinner-unit"><?php echo $model->size()->getUnit();?></div>
              </div>
            <?php //}?>

            <?php if ($model->size()->exists()) {?>
            <div class="product-card--buttons-group">
              <a class="product-card--calculator-link js-overlay" href="#calculator-popup">Рассчитать количество</a>
            </div>
            <?php } ?>
          </div>

          <?php if ($model->category->show_cheaper) {?>
          <div class="product-card--found-cheaper">
            Нашли дешевле? Снизим цену!
            <a class="js-overlay" href="#found-cheaper-popup">Получить скидку</a>
          </div>
  
            <?php $this->renderPartial('/popups/_found_cheaper', $_data_)?>
          <?php } ?>

          <?php echo $this->textBlockRegister('delivery_and_payment_in_card', '', null);?>
        </div>

        <div class="product-card--collection-group">

          <?php if( !empty($model->category) && $model->category->image && $model->category->image->isNotEmpty() ) {?>
            <div class="product-card--producer">
              <div class="product-card--producer-caption">Фабрика</div>
              <div class="product-card--producer-logo">
                <a href="<?php echo $model->category->getUrl(false, $model->partition);?>">
                  <?php if( $image = $model->category->image ) {?>
                    <img src="<?php echo $image?>" alt="<?php echo CHtml::encode($model->category->name);?>" />
                  <?php }?>
                </a>
              </div>
            </div>
          <?php }?>

          <?php if( !empty($model->collection) && $model->collection->isShowUrl() ) {?>
            <div class="product-card--collection">
              <div class="product-card--collection-caption">Коллекция</div>
              <div class="product-card--collection-image">
                <a href="<?php echo $model->collection->getUrl(false, $model->partition);?>">
                  <?php if( $model->collection->image && $model->collection->image->isNotEmpty()) {?>
                    <img src="<?php echo $model->collection->image?>" alt="<?php echo CHtml::encode($model->collection->name);?>" />
                  <?php }?>
                </a>
              </div>
              <div class="product-card--collection-name">
                <a href="<?php echo $model->collection->getUrl(false, $model->partition);?>"><?php echo $model->collection->name;?></a>
              </div>
              <div class="product-card--collection-amount"><?php echo Yii::t('app', '{n} артикул|{n} артикула|{n} артикулов', $statistic->getCollectionProductsCount($model->collection->id)) ?></div>
            </div>
          <?php }?>
        </div>

        <?php $this->renderPartial('one/_parameters', array('parameters' => $model->getParametersCard(), 'model' => $model))?>
      </div>
    </div>
  </div>
</div>

<?php if( $pictureParameter = $model->getParameterByKey(OboimaHelper::PICTURE_PARAM_KEY) ) {?>

  <?php  if( $similarDataProvider->totalItemCount > 0 ) { ?>
    <section class="other-section mobile-spoiler js-mobile-spoiler is-collapsed">
      <div class="other-section--caption mobile-spoiler-header js-mobile-spoiler-anchor">
        <span>Похожие обои по рисунку</span>
      </div>
      <div class="wrapper mobile-spoiler-body js-mobile-spoiler-body">
        <div class="other-section--tags">
          <?php echo ViewHelper::createFilterParamUrl($model, $pictureParameter);?>
        </div>

        <div class="vitrine-slider-container">
        <?php $this->widget('FListView', array(
          'htmlOptions' => array('class' => 'vitrine-slider js-vitrine-slider'),
          'itemsTagName' => null,
          'dataProvider' => $similarDataProvider,
          'itemView' => '/product/_simple_product_block',
        )); ?>
        </div>
      </div>
    </section>
  <?php }?>

<?php }?>

<?php if ($visitedDataProvider->totalItemCount > 0) {?>
  <section class="other-section mobile-spoiler js-mobile-spoiler is-collapsed">
    <div class="other-section--caption mobile-spoiler-header js-mobile-spoiler-anchor">
      <span>Вы смотрели</span>
    </div>
    <div class="wrapper mobile-spoiler-body js-mobile-spoiler-body">
      <div class="vitrine-slider-container">

            <?php $this->widget('FListView', array(
              'htmlOptions' => array('class' => 'vitrine-slider js-vitrine-slider'),
              'itemsTagName' => null,
              'dataProvider' => $visitedDataProvider,
              'itemView' => '/product/one/_visited_product_block',
            )); ?>

      </div>
    </div>
  </section>
<?php } ?>

<section class="questions-section">
  <div class="wrapper">
    <div class="questions-section--content">
      <div class="group">
        <div class="questions-section--caption">Остались вопросы?</div>
        <div class="questions-section--text">
          <p>Мы всё знаем про обои, звоните прямо сейчас:</p>
          <p class="questions-section--phone">8-800-555-64-34</p>
          <p class="questions-section--phone">8(495)-737-64-34</p>
          <p>С удовольствием ответим на ваши вопросы</p>
        </div>
      </div>
    </div>
  </div>
</section>

<?php /* // refs #51485
<section class="responses-section mobile-spoiler js-mobile-spoiler is-collapsed">
  <div class="responses-section--caption mobile-spoiler-header js-mobile-spoiler-anchor">
    <span>Отзывы</span>
  </div>
  <div class="wrapper mobile-spoiler-body js-mobile-spoiler-body">
    <?php $this->renderPartial('one/_cackle', ['model' => $model])?>
  </div>
</section>
 */ ?>

<?php if ($model->size()->exists()) $this->renderPartial('one/_calculator', $_data_);?>
