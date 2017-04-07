<?php
/**
 * @var ProductController $this
 * @var FActiveRecord $model
 * @var array $_data_
 * @var FArrayDataProvider $dataProvider
 */
?>

<div class="wrapper wide">
  <?php $this->renderPartial('/_breadcrumbs');?>
</div>

<div class="no-overflow">
  <div class="wrapper wide">
    <div class="group">
      <aside id="left" class="left-aside">
        <div class="mobile-filters-close js-popup-close only-mobile"></div>

        <div class="filters-border">

          <?php // $this->renderPartial('_menu', $_data_)?>
          <?php $this->renderPartial('filter/_filters', $_data_);?>

        </div>

        <div class="somelier not-mobile">
          <div class="somelier--image">
            <img src="/f/images/somelier.jpg" alt="" />

            <div class="somelier--name">
              Татьяна Гуназова
              <div>сомелье</div>
            </div>
          </div>
          <div class="somelier--text">
            Знакомьтесь, это наш специалист по<br>
            винам. Отлично разбирается в винах<br>
            и поможет Вам сделать покупку.
          </div>
          <div class="somelier--link"><a href="#" class="js-overlay">Звоните!</a></div>
          <div class="somelier--phone">8 (800) 684-80-80</div>
        </div>

        <div class="wine-of-the-day not-mobile">
          <div class="h2 bb text-center m35">Вино дня</div>
          <div class="vitrine tile-view">
            <div class="product">
              <div class="product--rating">9.6</div>
              <div class="product--article">PUG78900</div>
              <a href="/vino_castro_ventosa_el_castro_de_valtuille_joven_bierzo_do_2015/" class="product--image">
                <img src="/f/product/pre_product_8.jpg" alt="Вино Castro Ventosa, " el="" castro="" de="" valtuille"="" joven,="" bierzo="" do,="" 2015"="">
              </a>
              <div class="product--name">
                <a href="/vino_castro_ventosa_el_castro_de_valtuille_joven_bierzo_do_2015/">Вино Castro Ventosa, "El Castro de Valtuille" Joven, Bierzo DO, 2015</a>
              </div>
              <div class="product--icons">
                <img src="/i/icon.png" alt="" class="icon">
                <img src="/i/icon.png" alt="" class="icon">
                <img src="/i/icon.png" alt="" class="icon">
                <img src="/i/icon.png" alt="" class="icon">
              </div>
              <div class="product--price">
                <div class="product-price--label">
                  Цена
                </div>
                <div class="group">
                  <div class="old-price">500 000</div>
                  <div class="price">265 855</div>
                </div>
                <div cpass="product-price--currency">
                  руб.
                </div>
              </div>
              <div class="product--buttons">
                <a data-id="1" data-type="product" class="product--buy-btn to-basket" href="#" data-not-added-text="В корзину" data-added-text="В корзине">В корзину</a>    <a data-id="1" data-type="product" class="product--fav-btn to-favorite" data-do-not-add="0" data-remove-toggle="0" data-not-added-text="" data-added-text="" href="#"></a>  </div>
              <div class="product--tags">
                <a href="" class="tag js-ajax-overlay">BA-100 87</a>
                <a href="" class="tag js-ajax-overlay">ST 92</a>
                <a href="" class="tag js-ajax-overlay">RP 90</a>
                <a href="" class="tag js-ajax-overlay">Ещё</a>
              </div>
            </div>
          </div>
        </div>

        <div class="not-mobile">
          <?php foreach(Banner::model()->getByCurrentUrlAll('catalog_left') as $banner) {?>
            <?php if( !empty($banner->code) ) {?>
              <?php echo $banner->code;?>
            <?php } else {?>
              <div class="m20">
                <?php echo $banner->render();?>
              </div>
            <?php }?>
          <?php }?>
        </div>

      </aside>

      <section id="main" class="main-section">

        <h1 class="h1 light m10 catalogue--caption"><?php echo Yii::app()->meta->setHeader($model->name)?></h1>

        <div class="mobile-filters-link only-mobile">
          <a href="#left" class="js-overlay">Фильтры</a>
        </div>

        <?php $this->widget('FListView', array(
          'id' => 'product_list',
          'itemsCssClass' => 'vitrine catalogue'.($this->isTable() ? ' tile-view' : ' line-view'),
          'dataProvider' => $dataProvider,
          'template' => $this->renderPartial('_list_template', $_data_, true),
          'sorterTemplate' => '_sorting',
          'itemView' => $this->getViewTemplate(),
          'ajaxUpdate' => 'left-filter',
          'ajaxVar' => null,
          'enableHistory' => true,
          'ajaxType' => 'post',
          'pager' => array(
            'class' => 'FLinkPager',
            'maxButtonCount' => 5,
          )));
        ?>

      </section>
    </div>
  </div>
</div>

<div class="style-bg">
  <div class="wrapper">
    <div class="h1 thin uppercase text-center m30">Розовые сухие вина <span class="bb">в&nbsp;магазине KupimVamVino</span></div>

    <div class="text-wrapper">
      <div class="homepage--about">
        <img src="/i/illustration-3.jpg" alt="" class="homepage-about--pic" />
        <div class="homepage-about--text">
          Тщательно отобранные розовые вина Вы можете посмотреть на нашем сайте и в магазине по адресу:<br>
          г. Москва, 2й Котляровский пер., д.1, стр. 37.<br>
          Мы работаем с 10 утра до 22 часов. Ждем Вас в гости :-)
        </div>
      </div>

      <div class="homepage--about">
        <img src="/i/illustration-4.jpg" alt="" class="homepage-about--pic" />
        <div class="homepage-about--text">
          <div class="m20">
            Более всего ценят ярко-розовые с малиновым тоном, ароматные и свежие молодые розовые вина. Их получают кратко­временным (8—16 ч) настаиванием красных сортов винограда с неокрашенным соком (Каберне-Совиньон, Мерло, Матраса и др.) или прессованием целых гроздей.
          </div>
          <a href="#" class="homepage-about--more-btn">Подробнее о нас</a>
        </div>
      </div>
    </div>
  </div>
</div>