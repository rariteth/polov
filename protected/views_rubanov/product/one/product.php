<?php
/**
 * @var ProductController $this
 * @var Product $model
 * @var FActiveDataProvider $similarDataProvider
 * @var FActiveDataProvider $relatedDataProvider
 * @var FActiveDataProvider $colorsDataProvider
 * @var array $_data_
 * @var Product $product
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
          <?php if( $model->discount ) { ?>
            <span class="icon icon_discount" title="Скидка"></span>
          <?php } ?>
          <?php if( $model->spec ) { ?>
            <span class="icon icon_leader" title="Хит продаж"></span>
          <?php } ?>
          <?php if( $model->novelty ) { ?>
            <span class="icon icon_new" title="Новинка"></span>
          <?php } ?>
        </div>
      </div>

      <div class="column column_right">
        <?php ViewHelper::header($model->getHeader(), 'h1', array('class' => 'product-card--caption not-small-handheld'))?>

        <div class="product-card--avail-row">
          <div class="product-card--variants">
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
          </div>

          <div class="product-card--group">
            <div class="product-card--avail">В наличии</div>
            <a class="product-card--fav-btn" href="#">В избранное</a>
          </div>
        </div>

        <div class="product-card--delivery">
          <div class="product-card--delivery-header">
            <div class="product-card--delivery-caption">
              Доставка и оплата в <a href="#" class="product-card--delivery-city js-change-delivery-city">г. Москва</a>
            </div>
            <div class="product-card--article">
              <?php echo $model->articul; ?>
            </div>
          </div>
          <div class="product-card--delivery-content">
            <?php echo $this->textBlockRegister('Текст о доставке в карточке', 'Текст о доставке');?>
          </div>
        </div>

        <div class="product-card--buy-block">
          <div class="product-card--group product-card--group_buttons text-center">
            <?php if( $model->dump ) {?>
              <div>
                <?php echo $this->basket->buttonAdd($model, array('В корзину', 'В корзине'), array('class' => 'product-card--buy-btn', 'href' => $this->createUrl('order/firstStep')))?>
              </div>
              <?php echo $this->basket->buttonFastOrder($model, 'Купить в 1 клик', array('class' => 'product-card--fast-order-btn'), array(
                'url' => $model->getUrl(),
                'price' => PriceHelper::price($model->getPrice(), ' <span class="currency">руб.</span>'),
                'img' => $model->getImage()->pre,
                'name' => $model->name
              ))?>
            <?php } else {?>
              <a class="product-card--buy-btn disabled">Нет в наличии</a>
            <?php }?>
          </div>
          <div class="product-card--group product-card--group_amount">
            <div class="spinner js-spinner">
              <button class="spinner-down js-spinner-down">-</button>
              <input class="inp" type="text" value="1" />
              <button class="spinner-up js-spinner-up">+</button>
            </div>
          </div>
          <div class="product-card--group product-card--group_price">
            <?php if( PriceHelper::isNotEmpty($model->getPriceOld()) ) { ?>
              <div class="product-card--old-price"><?php echo PriceHelper::price($model->getPriceOld())?></div>
            <?php } ?>
            <div class="product-card--price">
              <?php echo PriceHelper::price($model->getPrice(), ' <span class="currency">руб</span>')?>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="column column_left">
        <?php if( !empty($model->content) ) { ?>
          <div class="spoiler js-spoiler">
            <div class="spoiler--header js-spoiler-anchor">
              Описание
              <i class="icon"></i>
            </div>
            <div class="spoiler--body js-spoiler-body">
              <div class="text-container">
                <?php echo $model->content?>
              </div>
            </div>
          </div>
        <?php } ?>

        <div class="ya-share2 product-card--sharing" data-services="vkontakte,facebook,odnoklassniki,gplus,twitter" data-bare></div>
      </div>

      <div class="column column_right">
        <?php $this->renderPartial('one/_parameters', array('parameters' => $model->parameters))?>

        <div class="product-card--responses">
          <div class="product-card--responses-hint">
            Используете этот товар, знаете его плюсы и минусы?<br> Поделитесь мнением с другими пользователями.
          </div>
          <div class="spoiler js-mobile-spoiler is-collapsed-on-mobile">
            <div class="spoiler--header js-mobile-spoiler-anchor">
              Отзывы
              <i class="icon only-mobile"></i>
            </div>
            <div class="spoiler--body js-mobile-spoiler-body">
              Каколь
              <?php //echo Yii::app()->cackle->comments($model);?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="product-card--additional">
  <?php // if( $relatedDataProvider->totalItemCount > 0 ) { ?>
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
              <div class="additional-vitrine--caption">сопутствующие товары</div>
              <div class="additional-vitrine--description">
                <p>Рекомендуем также обратить внимание на эти товары</p>
                <p>Они вам пригодятся.</p>
              </div>
              <div class="additional-vitrine--controls">
                <button class="additional-vitrine--arrow additional-vitrine--arrow_prev js-vitrine-prev"></button>
                <button class="additional-vitrine--arrow additional-vitrine--arrow_next js-vitrine-next"></button>
              </div>
            </div>
          </header>
          <div class="vitrine vitrine_slider vitrine_no-top-border js-vitrine-slider">
            <div class="product">
              <div class="product--content">
                <a class="product--image" href="">
                  <img src="/f/product/product_1.jpg" alt="" />
                </a>
                <div class="product--availability">нет в наличии</div>
                <div class="product--icons">
                  <div class="icon icon_discount"></div>
                  <div class="icon icon_leader"></div>
                  <div class="icon icon_new"></div>
                </div>
                <div class="product--name">
                  <a href="">Ваза для цветов</a>
                </div>
                <div class="product--footer">
                  <div class="product--price-group">
                    <div class="product--price">300 <span class="currency">руб</span></div>
                  </div>
                  <a href="" class="product--buy-btn">Купить</a>
                </div>
              </div>
            </div>
            <div class="product">
              <div class="product--content">
                <a class="product--image" href="">
                  <img src="/f/product/product_1.jpg" alt="" />
                </a>
                <div class="product--availability">под заказ</div>
                <div class="product--icons">
                  <div class="icon icon_discount"></div>
                  <div class="icon icon_leader"></div>
                </div>
                <div class="product--name">
                  <a href="">Блюдо для выпечки</a>
                </div>
                <div class="product--footer">
                  <div class="product--price-group">
                    <div class="product--old-price">350 <span class="currency">руб</span></div>
                    <div class="product--price">300 <span class="currency">руб</span></div>
                  </div>
                  <a href="" class="product--buy-btn">Купить</a>
                </div>
              </div>
            </div>
            <div class="product">
              <div class="product--content">
                <a class="product--image" href="">
                  <img src="/f/product/product_1.jpg" alt="" />
                </a>
                <div class="product--availability">в наличии</div>
                <div class="product--icons">
                  <div class="icon icon_discount"></div>
                </div>
                <div class="product--name">
                  <a href="">Корзина для хлеба</a>
                </div>
                <div class="product--footer">
                  <div class="product--price-group">
                    <div class="product--old-price">350 <span class="currency">руб</span></div>
                    <div class="product--price">300 <span class="currency">руб</span></div>
                  </div>
                  <a href="" class="product--buy-btn">Купить</a>
                </div>
              </div>
            </div>
            <div class="product">
              <div class="product--content">
                <a class="product--image" href="">
                  <img src="/f/product/product_1.jpg" alt="" />
                </a>
                <div class="product--availability">нет в наличии</div>
                <div class="product--icons">
                  <div class="icon icon_discount"></div>
                  <div class="icon icon_leader"></div>
                  <div class="icon icon_new"></div>
                </div>
                <div class="product--name">
                  <a href="">Ваза для цветов</a>
                </div>
                <div class="product--footer">
                  <div class="product--price-group">
                    <div class="product--old-price">350 <span class="currency">руб</span></div>
                    <div class="product--price">300 <span class="currency">руб</span></div>
                  </div>
                  <a href="" class="product--buy-btn">Купить</a>
                </div>
              </div>
            </div>
            <div class="product">
              <div class="product--content">
                <a class="product--image" href="">
                  <img src="/f/product/product_1.jpg" alt="" />
                </a>
                <div class="product--availability">под заказ</div>
                <div class="product--icons">
                  <div class="icon icon_discount"></div>
                  <div class="icon icon_leader"></div>
                </div>
                <div class="product--name">
                  <a href="">Блюдо для выпечки</a>
                </div>
                <div class="product--footer">
                  <div class="product--price-group">
                    <div class="product--old-price">350 <span class="currency">руб</span></div>
                    <div class="product--price">300 <span class="currency">руб</span></div>
                  </div>
                  <a href="" class="product--buy-btn">Купить</a>
                </div>
              </div>
            </div>
            <div class="product">
              <div class="product--content">
                <a class="product--image" href="">
                  <img src="/f/product/product_1.jpg" alt="" />
                </a>
                <div class="product--availability">в наличии</div>
                <div class="product--icons">
                  <div class="icon icon_discount"></div>
                </div>
                <div class="product--name">
                  <a href="">Корзина для хлеба</a>
                </div>
                <div class="product--footer">
                  <div class="product--price-group">
                    <div class="product--old-price">350 <span class="currency">руб</span></div>
                    <div class="product--price">300 <span class="currency">руб</span></div>
                  </div>
                  <a href="" class="product--buy-btn">Купить</a>
                </div>
              </div>
            </div>
          </div>
          <?php /* $this->widget('FListView', array(
            'htmlOptions' => array('class' => 'vitrine m30'),
            'dataProvider' => $relatedDataProvider,
            'itemView' => '/product/_product_block',
          )); */ ?>
        </section>
      </div>
    </div>
  <?php // } ?>

  <?php // if( $similarDataProvider->totalItemCount > 0 ) { ?>
    <div class="spoiler spoiler_mobile js-mobile-spoiler is-collapsed-on-mobile">
      <div class="wrapper only-mobile">
        <div class="spoiler--header js-mobile-spoiler-anchor">
          Аналоги
          <i class="icon"></i>
        </div>
      </div>
      <div class="spoiler--body js-mobile-spoiler-body">
        <section class="additional-vitrine js-vitrine-wrapper">
          <div class="vitrine vitrine_slider vitrine_no-top-border js-vitrine-slider">
            <div class="product">
              <div class="product--content">
                <a class="product--image" href="">
                  <img src="/f/product/product_1.jpg" alt="" />
                </a>
                <div class="product--availability">нет в наличии</div>
                <div class="product--icons">
                  <div class="icon icon_discount"></div>
                  <div class="icon icon_leader"></div>
                  <div class="icon icon_new"></div>
                </div>
                <div class="product--name">
                  <a href="">Ваза для цветов</a>
                </div>
                <div class="product--footer">
                  <div class="product--price-group">
                    <div class="product--old-price">350 <span class="currency">руб</span></div>
                    <div class="product--price">300 <span class="currency">руб</span></div>
                  </div>
                  <a href="" class="product--buy-btn">Купить</a>
                </div>
              </div>
            </div>
            <div class="product">
              <div class="product--content">
                <a class="product--image" href="">
                  <img src="/f/product/product_1.jpg" alt="" />
                </a>
                <div class="product--availability">под заказ</div>
                <div class="product--icons">
                  <div class="icon icon_discount"></div>
                  <div class="icon icon_leader"></div>
                </div>
                <div class="product--name">
                  <a href="">Блюдо для выпечки</a>
                </div>
                <div class="product--footer">
                  <div class="product--price-group">
                    <div class="product--old-price">350 <span class="currency">руб</span></div>
                    <div class="product--price">300 <span class="currency">руб</span></div>
                  </div>
                  <a href="" class="product--buy-btn">Купить</a>
                </div>
              </div>
            </div>
            <div class="product">
              <div class="product--content">
                <a class="product--image" href="">
                  <img src="/f/product/product_1.jpg" alt="" />
                </a>
                <div class="product--availability">в наличии</div>
                <div class="product--icons">
                  <div class="icon icon_discount"></div>
                </div>
                <div class="product--name">
                  <a href="">Корзина для хлеба</a>
                </div>
                <div class="product--footer">
                  <div class="product--price-group">
                    <div class="product--old-price">350 <span class="currency">руб</span></div>
                    <div class="product--price">300 <span class="currency">руб</span></div>
                  </div>
                  <a href="" class="product--buy-btn">Купить</a>
                </div>
              </div>
            </div>
            <div class="product">
              <div class="product--content">
                <a class="product--image" href="">
                  <img src="/f/product/product_1.jpg" alt="" />
                </a>
                <div class="product--availability">нет в наличии</div>
                <div class="product--icons">
                  <div class="icon icon_discount"></div>
                  <div class="icon icon_leader"></div>
                  <div class="icon icon_new"></div>
                </div>
                <div class="product--name">
                  <a href="">Ваза для цветов</a>
                </div>
                <div class="product--footer">
                  <div class="product--price-group">
                    <div class="product--old-price">350 <span class="currency">руб</span></div>
                    <div class="product--price">300 <span class="currency">руб</span></div>
                  </div>
                  <a href="" class="product--buy-btn">Купить</a>
                </div>
              </div>
            </div>
            <div class="product">
              <div class="product--content">
                <a class="product--image" href="">
                  <img src="/f/product/product_1.jpg" alt="" />
                </a>
                <div class="product--availability">под заказ</div>
                <div class="product--icons">
                  <div class="icon icon_discount"></div>
                  <div class="icon icon_leader"></div>
                </div>
                <div class="product--name">
                  <a href="">Блюдо для выпечки</a>
                </div>
                <div class="product--footer">
                  <div class="product--price-group">
                    <div class="product--old-price">350 <span class="currency">руб</span></div>
                    <div class="product--price">300 <span class="currency">руб</span></div>
                  </div>
                  <a href="" class="product--buy-btn">Купить</a>
                </div>
              </div>
            </div>
            <div class="product">
              <div class="product--content">
                <a class="product--image" href="">
                  <img src="/f/product/product_1.jpg" alt="" />
                </a>
                <div class="product--availability">в наличии</div>
                <div class="product--icons">
                  <div class="icon icon_discount"></div>
                </div>
                <div class="product--name">
                  <a href="">Корзина для хлеба</a>
                </div>
                <div class="product--footer">
                  <div class="product--price-group">
                    <div class="product--old-price">350 <span class="currency">руб</span></div>
                    <div class="product--price">300 <span class="currency">руб</span></div>
                  </div>
                  <a href="" class="product--buy-btn">Купить</a>
                </div>
              </div>
            </div>
          </div>
          <?php /* $this->widget('FListView', array(
            'htmlOptions' => array('class' => 'vitrine m30'),
            'dataProvider' => $similarDataProvider,
            'itemView' => '/product/_product_block',
          )); */?>
          <header class="additional-vitrine--header additional-vitrine--header_with-bg">
            <div class="additional-vitrine--header-content">
              <div class="additional-vitrine--caption">аналоги</div>
              <div class="additional-vitrine--description">
                <p>Рекомендуем также обратить внимание на эти товары</p>
                <p>Они вам пригодятся.</p>
              </div>
              <div class="additional-vitrine--controls">
                <button class="additional-vitrine--arrow additional-vitrine--arrow_prev js-vitrine-prev"></button>
                <button class="additional-vitrine--arrow additional-vitrine--arrow_next js-vitrine-next"></button>
              </div>
            </div>
          </header>
        </section>
      </div>
    </div>
  <?php // } ?>

  <div class="catalogue-menu-spoiler js-catalogue-menu-spoiler">
    <?php $this->renderPartial('/_catalogue_menu', $_data_)?>

    <button class="bottom-catalogue-link js-toggle-catalogue-menu">Каталог товаров</button>
  </div>
</div>
