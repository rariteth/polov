<?php
/**
 * @var ProductController $this
 * @var Product $model
 * @var FActiveDataProvider $similarDataProvider
 * @var FActiveDataProvider $relatedDataProvider
 * @var array $_data_
 */
?>

<div class="wrapper">
  <?php $this->renderPartial('/_breadcrumbs');?>
</div>

<div class="product-card">
  <div class="wrapper">

    <section class="product-card__layout">
      <?php $this->renderPartial('one/_gallery', $_data_)?>

      <?php $this->renderPartial('one/_gift', $_data_)?>

      <div class="product-card__main">
        <?php if ( $model->dump == ProductDump::NOT_AVAILABLE ) { ?>
          <div class="product-card__availability product-card__availability--not-avail only-small-handheld">
            Под заказ
            <?php $this->renderPartial('components/hint', ['hint' => $this->renderPartial('/default/product/default_card_hint', null, true)]);?>
          </div>
        <?php } else if ( $model->dump == ProductDump::AVAILABLE_ORDER ) { ?>
          <div class="product-card__availability product-card__availability--not-avail only-small-handheld">
            Под заказ
            <?php $this->renderPartial('components/hint', ['hint' => $this->renderPartial('/default/product/default_card_hint', null, true)]);?>
          </div>
        <?php } else { ?>
          <div class="product-card__availability product-card__availability--avail only-small-handheld">
            В наличии
            <?php $this->renderPartial('components/hint', ['hint' => $this->renderPartial('/default/product/default_card_hint', null, true)]);?>
          </div>
        <?php }?>
        <div class="product-card__main-header">
          <?php if ( $model->dump == ProductDump::NOT_AVAILABLE ) { ?>
            <div class="product-card__availability product-card__availability--not-avail not-small-handheld">
              Под заказ
              <?php $this->renderPartial('components/hint', ['hint' => $this->renderPartial('/default/product/default_card_hint', null, true)]);?>
            </div>
          <?php } else if ( $model->dump == ProductDump::AVAILABLE_ORDER ) { ?>
            <div class="product-card__availability product-card__availability--not-avail not-small-handheld">
              Под заказ
              <?php $this->renderPartial('components/hint', ['hint' => $this->renderPartial('/default/product/default_card_hint', null, true)]);?>
            </div>
          <?php } else { ?>
            <div class="product-card__availability product-card__availability--avail not-small-handheld">
              В наличии
              <?php $this->renderPartial('components/hint', ['hint' => $this->renderPartial('/default/product/default_card_hint', null, true)]);?>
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
        <?php $this->renderPartial('one/_parameters', array('parameters' => $model->getParametersCard(), 'model' => $model))?>
      </div>
    </section>

    <section class="tabs tabs--default tabs--mobile-spoilers card-tabs js-tabs">

      <ul class="tabs-nav">
        <?php if( $description = $model->content ) {?>
          <li><a href="#description">Описание</a></li>
        <?php }?>
        <li><a href="#articles">Статьи</a></li>
        <li><a href="#delivery">Доставка</a></li>
        <li><a href="#payment">Оплата</a></li>
        <li><a href="#laying">Укладка</a></li>
        <li><a href="#warranty">Гарантии</a></li>
      </ul>

      <div class="tabs-content">

        <?php if( $description ) {?>
        <div class="tabs-panel mobile-spoiler js-spoiler" id="description">
          <div class="mobile-spoiler__header js-toggle-spoiler">Описание<i class="icon"></i></div>
          <div class="mobile-spoiler__body js-spoiler-body">
            <div class="text-container">
              <?php echo $description;?>
            </div>
          </div>
        </div>
        <?php }?>

        <div class="tabs-panel mobile-spoiler js-spoiler" id="articles">
          <div class="mobile-spoiler__header js-toggle-spoiler">Статьи<i class="icon"></i></div>
          <div class="mobile-spoiler__body js-spoiler-body">
            <div class="news-list news-list--scroll js-mobile-news-slider">
              <div class="item">
                <a class="item__image" href="">
                  <img src="/f/news-1.jpg" alt="">
                </a>
                <div class="item__content">
                  <div class="item__date">02.02.2020</div>
                  <div class="item__name">
                    <a href="">
                      Новинка! Замковая LVT плитка Moduleo LayRed с&nbsp;подложкой!
                    </a>
                  </div>
                  <div class="item__text">
                    <p>
                      Мы&nbsp;предлагаем безопасные и&nbsp;экологичные продукты, которые прослужат вам долго.
                    </p>
                  </div>
                </div>
              </div>
              <div class="item">
                <a class="item__image" href="">
                  <img src="/f/news-2.jpg" alt="">
                </a>
                <div class="item__content">
                  <div class="item__date">02.02.2020</div>
                  <div class="item__name">
                    <a href="">
                      Новинка! Замковая LVT плитка Moduleo LayRed с&nbsp;подложкой!
                    </a>
                  </div>
                  <div class="item__text">
                    <p>
                      Мы&nbsp;предлагаем безопасные и&nbsp;экологичные продукты, которые прослужат вам долго.
                    </p>
                  </div>
                </div>
              </div>
              <div class="item">
                <a class="item__image" href="">
                  <img src="/f/news-3.jpg" alt="">
                </a>
                <div class="item__content">
                  <div class="item__date">02.02.2020</div>
                  <div class="item__name">
                    <a href="">
                      Новинка! Замковая LVT плитка Moduleo LayRed с&nbsp;подложкой!
                    </a>
                  </div>
                  <div class="item__text">
                    <p>
                      Мы&nbsp;предлагаем безопасные и&nbsp;экологичные продукты, которые прослужат вам долго.
                    </p>
                  </div>
                </div>
              </div>
              <div class="item">
                <a class="item__image" href="">
                  <img src="/f/news-4.jpg" alt="">
                </a>
                <div class="item__content">
                  <div class="item__date">02.02.2020</div>
                  <div class="item__name">
                    <a href="">
                      Новинка! Замковая LVT плитка Moduleo LayRed с&nbsp;подложкой!
                    </a>
                  </div>
                  <div class="item__text">
                    <p>
                      Мы&nbsp;предлагаем безопасные и&nbsp;экологичные продукты, которые прослужат вам долго.
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="tabs-panel delivery-tab mobile-spoiler js-spoiler" id="delivery">
          <div class="mobile-spoiler__header js-toggle-spoiler">Доставка<i class="icon"></i></div>
          <div class="mobile-spoiler__body js-spoiler-body">
            <div class="text-container small-text">
              <?php echo $this->textTemplateRegister('card-delivery', '//default/product/card/delivery', []);?>
            </div>
          </div>
        </div>

        <div class="tabs-panel mobile-spoiler js-spoiler" id="payment">
          <div class="mobile-spoiler__header js-toggle-spoiler">Оплата<i class="icon"></i></div>
          <div class="mobile-spoiler__body js-spoiler-body">
            <?php echo $this->textTemplateRegister('card-payment', '//default/product/card/payment', []);?>
          </div>
        </div>

        <div class="tabs-panel laying-tab mobile-spoiler js-spoiler" id="laying">
          <div class="mobile-spoiler__header js-toggle-spoiler">Укладка<i class="icon"></i></div>
          <div class="mobile-spoiler__body js-spoiler-body">
            <div class="text-container small-text">
              <?php echo $this->textTemplateRegister('card-laying', '//default/product/card/laying', []);?>
            </div>
          </div>
        </div>

        <div class="tabs-panel warranty-tab mobile-spoiler js-spoiler" id="warranty">
          <div class="mobile-spoiler__header js-toggle-spoiler">Гарантии<i class="icon"></i></div>
          <div class="mobile-spoiler__body js-spoiler-body">
            <div class="text-container">
              <?php echo $this->textTemplateRegister('card-warranty', '//default/product/card/warranty', []);?>
            </div>
          </div>
        </div>

      </div>

    </section>

    <section class="vitrine-section">
      <div class="vitrine-section__caption subcaption">Аналоги</div>
      <div class="vitrine vitrine--two-lines vitrine--handheld-scroll js-mobile-vitrine-slider">
        <?php for ($i = 0; $i < 8; $i++) {?>
          <div class="product">
            <a class="product__image" href="">
              <img src="/f/product-<?php echo ($i % 4 + 1)?>.jpg" alt="">
            </a>
            <div class="product__icons action-icons">
              <?php if ($i == 0) {?>
                <div class="item item--gift"></div>
                <div class="item item--samples"></div>
                <div class="item item--spc"></div>
              <?php } else if ($i == 1) {?>
                <div class="item item--floor"></div>
                <div class="item item--plinth"></div>
              <?php } else if ($i == 2) {?>
                <div class="item item--discount">-5%</div>
                <div class="item item--spc"></div>
              <?php } ?>
            </div>
            <div class="product__name">
              <a href="">SPC винил Alpine Floor Grand Sequoia ECO 11-5 Камфора</a>
            </div>
            <div class="product__description">
              122x12, (400-1200)мм, Мербау, Однополосный, Лак, Смешанная, 122x12, (400-1200)мм, Мербау,
            </div>
            <div class="product__footer">
              <div class="product__price">
                <div class="old-price">2 999 руб.</div>
                <div class="price">1 999 руб.</div>
              </div>
              <div class="product__unit">
                /м&sup2;
              </div>
              <a class="product__buy-button" href="">Купить</a>
            </div>
            <div class="product__actions">
              <a class="item item--favorite" href=""></a>
              <a class="item item--compare" href=""></a>
              <a class="item item--zoom" href="/f/product-<?php echo (($i + 1) % 4)?>.jpg" data-fancybox></a>
            </div>
          </div>
        <?php } ?>
      </div>
    </section>

    <section class="vitrine-section">
      <div class="vitrine-section__caption subcaption">Сопутствующие товары</div>
      <div class="vitrine vitrine--one-line vitrine--handheld-scroll js-mobile-vitrine-slider">
        <?php for ($i = 0; $i < 4; $i++) {?>
          <div class="product">
            <a class="product__image" href="">
              <img src="/f/product-<?php echo ($i % 4 + 1)?>.jpg" alt="">
            </a>
            <div class="product__icons action-icons">
              <?php if ($i == 0) {?>
                <div class="item item--gift"></div>
                <div class="item item--samples"></div>
                <div class="item item--spc"></div>
              <?php } else if ($i == 1) {?>
                <div class="item item--floor"></div>
                <div class="item item--plinth"></div>
              <?php } else if ($i == 2) {?>
                <div class="item item--discount">-5%</div>
                <div class="item item--spc"></div>
              <?php } ?>
            </div>
            <div class="product__name">
              <a href="">SPC винил Alpine Floor Grand Sequoia ECO 11-5 Камфора</a>
            </div>
            <div class="product__description">
              122x12, (400-1200)мм, Мербау, Однополосный, Лак, Смешанная, 122x12, (400-1200)мм, Мербау,
            </div>
            <div class="product__footer">
              <div class="product__price">
                <div class="old-price">2 999 руб.</div>
                <div class="price">1 999 руб.</div>
              </div>
              <div class="product__unit">
                /м&sup2;
              </div>
              <a class="product__buy-button" href="">Купить</a>
            </div>
            <div class="product__actions">
              <a class="item item--favorite" href=""></a>
              <a class="item item--compare" href=""></a>
              <a class="item item--zoom" href="/f/product-<?php echo (($i + 1) % 4)?>.jpg" data-fancybox></a>
            </div>
          </div>
        <?php } ?>
      </div>
    </section>

  </div>
</div>

<?php // Критические стили для текущей страницы ?>
<?php Yii::app()->css->head('card-critical.css')?>

<?php // Критические стили для общих блоков, используемые на текущей странице как некритические ?>
<?php echo Yii::app()->css->link('vitrine-critical.css')?>
<?php echo Yii::app()->css->link('news-critical.css')?>
