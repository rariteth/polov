<?php
/**
 * @var ProductController $this
 * @var Product $model
 * @var FActiveDataProvider $similarDataProvider
 * @var FActiveDataProvider $relatedDataProvider
 * @var array $_data_
 * @var Product $model
 */
?>

<div class="wrapper wide">
  <?php $this->renderPartial('/_breadcrumbs');?>
</div>

<script type="text/javascript" src="//yastatic.net/share2/share.js" charset="utf-8"></script>

<div class="product-card">
  <div class="wrapper wide">

    <div class="product--actions">
      <?php if( $model->recommendable ) { ?>
        <span class="icon leader">Рекомендуем</span>
      <?php } ?>
      <?php if( $model->novelty ) { ?>
        <span class="icon new">Новинка</span>
      <?php } ?>
      <?php if ( $model->discount ) { ?>
        <span class="icon sale">Акция</span>
      <?php } ?>
    </div>

    <?php ViewHelper::header($model->getHeader(), 'h1', array('class' => 'h1 light m10'))?>

    <div class="product-card--main">
      <div class="product-card--first-column js-mobile-spoiler is-collapsed">
        <div class="js-mobile-spoiler-anchor only-mobile">Характеристики</div>

        <div class="js-mobile-spoiler-body">
          <div class="product-card--sort">
            <?php echo $model->alt_name;?>
          </div>
          <?php $this->renderPartial('one/_parameters', $_data_);?>
        </div>
      </div>

      <div class="product-card--second-column js-gallery">
        <?php if( $image = $model->getImage() ) { ?>
          <a href="<?php echo $image?>" class="js-gallery-item">
            <img src="<?php echo $image->big?>" alt="<?php echo $model->getHeader()?>" class="js-animate-image" />
          </a>
        <?php } ?>
        <?php $this->renderPartial('one/_gallery', $_data_);?>
        <div class="product-card--article">Арт: <?php echo $model->articul?></div>
      </div>

      <div class="product-card--third-column">
        <div class="product-card--buy-block">
          <div class="product-card--price-block">
            <?php if( $economy = PriceHelper::getEconomyPercent($model->getPriceOld(), $model->getPrice()) ) { ?>
              <div class="product-card--economy">-<?php echo $economy?>%</div>
            <?php } ?>
            <div class="product-card--price">
              <div class="product-price--label">
                Цена
              </div>
              <div class="group">
                <?php if( PriceHelper::isNotEmpty($model->getPriceOld()) ) { ?>
                  <div class="old-price"><?php echo PriceHelper::price($model->getPriceOld(), null)?></div>
                <?php } ?>
                <div class="price"><?php echo PriceHelper::price($model->getPrice(), null)?></div>
              </div>
              <div class="product-price--currency">
                руб.
              </div>
            </div>
            <?php /*
            <div class="product-card--bonuses">
              +660 бонусов <a href="#" class="product-card--hint js-ajax-overlay"></a>
            </div>
            */?>
          </div>
          <div class="product-card--amount-block">
            <div class="spinner js-spinner">
              <span class="spinner--down js-spinner-down"></span>
              <input type="text" class="inp" value="1" />
              <span class="spinner--up js-spinner-up"></span>
              <span class="spinner--units">шт.</span>
            </div>
          </div>
          <div class="product-card--buttons">
            <?php echo $this->favorite->ui->buttonAdd($model, array('', ''), array('class' => 'product-card--fav-btn'), argilla\collection\ui\FavoriteUI::BT_TOGGLE)?>
            <?php if( $model->dump == ProductDump::AVAILABLE ) { ?>
              <div class="product--availability is-avail">В наличии</div>
            <?php } else if ( $model->dump == ProductDump::NOT_AVAILABLE ) { ?>
              <div class="product--availability avail-not">Нет в наличии</div>
            <?php } else if( $model->dump == ProductDump::AVAILABLE_ORDER ) { ?>
              <div class="product--availability avail-order">Под заказ</div>
            <?php } ?>
            <?php if( $model->dump != ProductDump::NOT_AVAILABLE ) {?>
              <?php echo $this->basket->ui->buttonAdd($model, array('Купить', 'В корзине'), array('class' => 'product-card--buy-btn', 'href' => $this->createUrl('order/firstStep')))?>
              <?php WineHelper::fastOrderButton($model)?>
            <?php } else {?>
              <?php WineHelper::requestOrderButton($model)?>
            <?php }?>
          </div>
        </div>

        <div class="product-card--features">
          <a href="#" class="feature feature-delivery">Срочная доставка</a>
          <a href="#" class="feature feature-card">Оплата банковской картой</a>
          <a href="#" class="feature feature-rst">Сертифицированная продукция</a>
          <a href="#" class="feature feature-discount">Программа лояльности</a>
        </div>

        <?php /*
        <div class="product-card--availability">
          <a href="#" class="product-card--shop is-avail">
            м. Ленинский пр-т &mdash; в наличии
          </a>

          <a href="#" class="product-card--shop not-avail">
            м. Савеловская &mdash; под заказ
          </a>
        </div>
        */ ?>

        <div class="share-block only-mobile">
          <div class="share-block--caption">
            Поделиться
          </div>
          <div class="ya-share2"
               data-bare="true"
               data-services="vkontakte,facebook,odnoklassniki,twitter,gplus"
               data-title="<?php echo CHtml::encode($model->getHeader())?>"
               data-image="<?php echo ($image = $model->getImage()) ? $image->getAbsolutePath() : ''?>"
               data-description="<?php echo CHtml::encode(strip_tags($model->notice))?>">
          </div>
        </div>

        <?php $this->renderPartial('one/_volume_list', $_data_);?>

        <?php $this->renderPartial('one/_years_list', $_data_);?>

      </div>
    </div>

    <?php if ( !empty($model->notice) ) { ?>
      <div class="product-card--description js-mobile-spoiler">
        <div class="h1 thin text-center m15 js-mobile-spoiler-anchor">Описание</div>

        <div class="text-container js-mobile-spoiler-body">
          <?php echo $model->notice?>
        </div>
      </div>
    <?php } ?>

  </div>

  <div class="somelier-section js-mobile-spoiler is-collapsed">
    <div class="js-mobile-spoiler-anchor only-mobile">Сомелье</div>
    <div class="inner js-mobile-spoiler-body">
      <div class="somelier--image">
        <img src="/f/images/somelier-card.jpg" alt="" />
        <div class="somelier--name">
          Татьяна Гуназова
          <div>сомелье</div>
        </div>
      </div>
      <div class="somelier--content">
        <div class="somelier--text">
          Знакомьтесь, это наш специалист по<br>
          винам. Отлично разбирается в винах<br>
          и поможет Вам сделать покупку.
          <span class="bb">Звоните!</span>
        </div>
        <div class="somelier--phone">8 (800) 684-80-80</div>
      </div>
    </div>
  </div>

  <div class="wrapper wide responses-double-section">
    <div class="advices-section">
      <div class="h2 bb uppercase m10 text-center">Винные советы</div>

      <div class="text-slider-wrapper">
        <div class="advices-slider js-text-slider">
          <div class="item">
            <div class="item--inner">
              Вина, особенно старые вина, требуют очень деликатного обращения.
              Они должны храниться при определенной температуре и влажности,
              в определенном положении. Желательно для этих целей выделить отдельные или хорошо изолированные помещения, но далеко не у всех есть оборудованный погреб.
            </div>
          </div>
          <div class="item">
            <div class="item--inner">
              Вина, особенно старые вина, требуют очень деликатного обращения.
            </div>
          </div>
        </div>
        <div class="text-slider-prev js-text-slider-prev"></div>
        <div class="text-slider-next js-text-slider-next"></div>
      </div>
    </div>

    <?php $this->renderPartial('one/_reviews', $_data_);?>
  </div>

  <div class="wrapper wide producer-double-section">

    <?php //$this->renderPartial('one/_recommendable', $_data_);?>

    <?php if( $model->content ) {?>
      <div class="producer-section js-mobile-spoiler is-collapsed">
        <div class="h1 thin uppercase m25 text-center js-mobile-spoiler-anchor">О производителе</div>
        <div class="text-container js-mobile-spoiler-body">
          <?php echo $model->content;?>
        </div>
      </div>
    <?php }?>
  </div>

  <?php $this->renderPartial('one/_similar_products', $_data_);?>

</div>