<?php
/**
 * @var ProductController $this
 * @var Product $model
 * @var FActiveDataProvider $similarDataProvider
 * @var FActiveDataProvider $relatedDataProvider
 * @var array $_data_
 * @var Product $product
 * @var argilla\ext\onTime\DeliveryInformation $deliveryInformation
 */
?>

<div class="wrapper">
  <div class="product-card">
    <?php ViewHelper::header($model->getHeader(), 'div', array('class' => 'product-card--caption only-small-handheld'))?>
    <div class="row">
      <div class="column column_left only-desktop"></div>
      <div class="column column_right">
        <?php $this->renderPartial('/_breadcrumbs');?>
      </div>
    </div>
    <div class="row row_no-margin">
      <div class="column column_left column_gallery">
        <?php $this->renderPartial('one/_gallery', $_data_)?>
        <div class="product-card--icons">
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
        </div>
      </div>

      <div class="column column_right">
        <div class="product-card--caption-group">
          <?php ViewHelper::header($model->getHeader(), 'h1', array('class' => 'product-card--caption not-small-handheld'))?>
          <div class="product-card--article">
            <?php echo $model->getArticul(); ?>
          </div>
        </div>

        <div class="product-card--avail-row">
          <div class="product-card--variants">
            <?php if( $colors = $model->getColors() ) {?>
              <?php foreach($colors as $color) {?>
                <?php $item_style = $color['color'] != '#ffffff' ? 'background: '.$color['color'] : 'border: 1px solid #333' ?>
                &nbsp;<a class="item<?php echo  $color['active'] ? ' active' : ''?>" href="<?php echo $color['url']?>" style="<?php echo $item_style ?>" title="<?php echo $color['label'];?>"></a>
              <?php }?>

              <?php /*
              <a class="item" href="">
                <img src="/f/images/color-1.png" alt="" />
              </a>
              <a class="item" href="">
                <img src="/f/images/color-2.png" alt="" />
              </a>
              <a class="item" href="">
                <img src="/f/images/color-3.png" alt="" />
              </a>
              <a class="item" href="">
                <img src="/f/images/color-4.png" alt="" />
              </a>
              */?>
            <?php }?>
          </div>

          <div class="product-card--group">
            <?php if ( $model->dump == ProductDump::NOT_AVAILABLE ) { ?>
              <div class="product-card--avail">Нет в наличии</div>
            <?php } else if ( $model->dump == ProductDump::AVAILABLE_ORDER ) { ?>
              <div class="product-card--avail">Под заказ</div>
            <?php } else { ?>
              <div class="product-card--avail">В наличии</div>
            <?php }?>
          </div>
        </div>

        <div class="product-card--delivery">
          <div class="product-card--delivery-header">
            <div class="product-card--delivery-caption">
              Доставка и оплата в <a class="product-card--delivery-city js-change-delivery-city" style="cursor: pointer">г. <?php echo Yii::app()->location->getCurrentLocation()->getCity();?></a>
            </div>
            <?php echo $this->favorite->ui->buttonAdd($model, ['В избранное', 'В избранном'], array('class' => 'product-card--fav-btn'), \argilla\collection\ui\BasketUI::BT_TOGGLE)?>
          </div>
          <div class="product-card--delivery-content">
            <?php echo GitinvestHelper::renderDeliveryInfo($deliveryInformation);?>
            <?php if( $deliveryInformation->isValid() ) {?>
              <p>
                Принимаем к оплате
                <img alt="МИР" src="/i/pay-mir-color.png">
                <img alt="MasterCard" src="/i/pay-mastercard-color.png">
                <img alt="VISA" src="/i/pay-visa-color.png">
                <img alt="Наличные" src="/i/pay-cash-color.png">
              </p>
            <?php }?>
            <?php //echo $this->textBlockRegister('Текст о доставке в карточке', 'Текст о доставке');?>
          </div>
        </div>

        <div class="product-card--buy-block">
          <div class="product-card--group product-card--group_buttons text-center">
            <?php if( $model->dump != ProductDump::NOT_AVAILABLE ) {?>
              <div>
                <?php echo $this->basket->ui->buttonAdd($model, array('Купить', 'В корзину'), array('class' => 'product-card--buy-btn', 'href' => $this->createUrl('order/firstStep')), \argilla\collection\ui\BasketUI::BT_GO_TO_COLLECTION)?>
              </div>
              <?php GitinvestHelper::fastOrderButton($model)?>
            <?php } else {?>
              <?php GitinvestHelper::requestOrderButton($model)?>
            <?php }?>
          </div>


          <?php if( $model->dump != ProductDump::NOT_AVAILABLE ) {?>
            <div class="product-card--group product-card--group_amount">
              <div class="spinner js-spinner">
                <button class="spinner-down js-spinner-down">-</button>
                <?php echo $this->basket->ui->inputAmountButtonAdd('.product-card--buy-btn', ['class' => 'inp']);?>
                <button class="spinner-up js-spinner-up">+</button>
              </div>
            </div>
          <?php }?>

          <div class="product-card--group product-card--group_price">
            <?php if( PriceHelper::isNotEmpty($model->getPriceOld()) ) { ?>
              <div class="product-card--old-price"><?php echo PriceHelper::price($model->getPriceOld())?></div>
            <?php } ?>
            <div class="product-card--price">
              <?php echo PriceHelper::price($model->getPrice(), ' <span class="currency"><span>₽</span></span>')?>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="column column_left">
        <?php if( !empty($model->notice) ) { ?>
          <div class="spoiler js-spoiler">
            <div class="spoiler--header js-spoiler-anchor">
              Описание
              <i class="icon"></i>
            </div>
            <div class="spoiler--body js-spoiler-body">
              <div class="text-container">
                <?php echo $model->notice?>
              </div>
            </div>
          </div>
        <?php } ?>

        <div class="product-card--sharing">
          <div class="product-card--sharing-caption">Поделиться:</div>
          <div class="ya-share2" data-services="vkontakte,facebook,odnoklassniki,gplus,twitter" data-bare></div>
        </div>
      </div>

      <div class="column column_right">
        <?php $this->renderPartial('one/_parameters', array('parameters' => $model->getParametersCard()))?>

        <?php $this->renderPartial('one/_cackle', ['model' => $model])?>
      </div>
    </div>
  </div>
</div>

<div class="product-card--additional">
  <?php  if( $relatedDataProvider->totalItemCount > 0 ) { ?>
  <div class="spoiler spoiler_mobile js-mobile-spoiler is-collapsed-on-mobile">
    <div class="wrapper only-mobile">
      <div class="spoiler--header js-mobile-spoiler-anchor">
        Сопутствующие товары
        <i class="icon"></i>
      </div>
    </div>
    <div class="spoiler--body js-mobile-spoiler-body">
      <section class="additional-vitrine js-vitrine-wrapper">
        <header class="additional-vitrine--header">
          <div class="additional-vitrine--header-content">
            <?php echo $this->textBlockRegister('Текст сопутствующие товары в карточке', '<div class="additional-vitrine--caption">сопутствующие товары</div>
            <div class="additional-vitrine--description">
              <p>Рекомендуем также обратить внимание на эти товары</p>
              <p>Они вам пригодятся.</p>
            </div>', null);?>
            <div class="additional-vitrine--controls">
              <button class="additional-vitrine--arrow additional-vitrine--arrow_prev js-vitrine-prev"></button>
              <button class="additional-vitrine--arrow additional-vitrine--arrow_next js-vitrine-next"></button>
            </div>
          </div>
        </header>
        <?php $this->widget('FListView', array(
            'htmlOptions' => array('class' => 'vitrine vitrine_slider vitrine_no-top-border js-vitrine-slider'),
            'dataProvider' => $relatedDataProvider,
            'itemsTagName' => null,
            'itemView' => '/product/_product_block',
          )); ?>
      </section>
    </div>
  </div>
  <?php } ?>

  <?php  if( $similarDataProvider->totalItemCount > 0 ) { ?>
  <div class="spoiler spoiler_mobile js-mobile-spoiler is-collapsed-on-mobile">
    <div class="wrapper only-mobile">
      <div class="spoiler--header js-mobile-spoiler-anchor">
        Аналоги
        <i class="icon"></i>
      </div>
    </div>
    <div class="spoiler--body js-mobile-spoiler-body">
      <section class="additional-vitrine js-vitrine-wrapper">
        <?php $this->widget('FListView', array(
            'htmlOptions' => array('class' => 'vitrine vitrine_slider vitrine_no-top-border js-vitrine-slider'),
            'itemsTagName' => null,
            'dataProvider' => $similarDataProvider,
            'itemView' => '/product/_product_block',
          )); ?>
        <header class="additional-vitrine--header additional-vitrine--header_with-bg">
          <div class="additional-vitrine--header-content">
            <?php echo $this->textBlockRegister('Текст аналоги в карточке', '<div class="additional-vitrine--caption">аналоги</div>
            <div class="additional-vitrine--description">
              <p>Рекомендуем также обратить внимание на эти товары</p>
              <p>Они вам пригодятся.</p>
            </div>', null);?>
            <div class="additional-vitrine--controls">
              <button class="additional-vitrine--arrow additional-vitrine--arrow_prev js-vitrine-prev"></button>
              <button class="additional-vitrine--arrow additional-vitrine--arrow_next js-vitrine-next"></button>
            </div>
          </div>
        </header>
      </section>
    </div>
  </div>
  <?php  } ?>

  <div class="catalogue-menu-spoiler js-catalogue-menu-spoiler not-mobile">
    <?php $this->renderPartial('/_catalogue_menu', $_data_)?>

    <button class="bottom-catalogue-link js-toggle-catalogue-menu">Каталог товаров</button>
  </div>
</div>
