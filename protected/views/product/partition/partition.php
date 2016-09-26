<?php
/**
 * @var ProductController $this
 * @var array $_data_
 * @var ProductPartition $model
 * @var ProductCategory $categories
 */
?>

<?php $this->renderPartial('//index/_banners', $_data_)?>

<div class="wrapper">
  <div class="shop-mini-features line normal-m">
    <div class="feature">
      <div class="feature--icon">
        <img src="/i/mini-feature-1.png">
      </div>
      <div class="feature--content">
        <div class="feature--caption">Гарантия низких цен</div>
        <div class="feature--text">Скидки и подарки<br>с первой покупки!</div>
      </div>
    </div>

    <div class="feature">
      <div class="feature--icon">
        <img src="/i/mini-feature-2.png">
      </div>
      <div class="feature--content">
        <div class="feature--caption">Бесплатная доставка велосипедов</div>
        <div class="feature--text">по Москве</div>
      </div>
    </div>

    <a href="" class="feature">
      <div class="feature--icon">
        <img src="/i/mini-feature-3.png">
      </div>
      <div class="feature--content">
        <div class="feature--caption">Доставка по всей России</div>
        <div class="feature--text">Со скидкой или<br>наложенным платежом</div>
      </div>
    </a>

    <a href="" class="feature">
      <div class="feature--icon">
        <img src="/i/mini-feature-4.png">
      </div>
      <div class="feature--content">
        <div class="feature--caption">Крупнейший веломагазин в Москве</div>
        <div class="feature--text">600 кв. м велосипедов</div>
      </div>
    </a>

    <a href="" class="feature">
      <div class="feature--icon">
        <img src="/i/mini-feature-5.png">
      </div>
      <div class="feature--content">
        <div class="feature--caption">Статьи<br>и полезные видео</div>
      </div>
    </a>
  </div>

  <h1 class="h1 bb half-m"><?php echo Yii::app()->meta->setHeader($model->name)?></h1>

  <?php if($this->beginCache($model->getShowcaseHashPath(), array('duration' => 300))) { ?>
    <?php $this->renderPartial('/index/_showcase', array('showcase' => $this->getShowCase($model->id, 0))); ?>
  <?php $this->endCache(); } ?>

  <?php if( !empty($categories) ) { ?>
    <div class="wrapper level-1-paddings normal-m mobile-m0 mobile-toggler js-mobile-toggler">
      <div class="h3 bb normal-m mobile-m0 mobile-toggler--caption">Популярные бренды</div>

      <div class="brands-carousel mobile-toggler--body">
        <ul class="js-brands-carousel">
          <?php foreach($categories as $category) { ?>
            <?php if( !empty($category->image) ) { ?>
              <li><a href="<?php echo $this->createUrl('product/category', array('partition' => $model->url, 'category' => $category->url))?>"><img src="<?php echo $category->image?>" alt="" /></a></li>
            <?php } ?>
          <?php } ?>
        </ul>
        <div class="carousel-prev"></div>
        <div class="carousel-next"></div>
      </div>
    </div>
  <?php } ?>

  <?php if( ($text = $this->getText()) ) { ?>
    <div class="text-container normal-m"><?php echo $text?></div>
  <?php } ?>
</div>

<div class="light-gray-body" style="padding: 30px 0">
  <div class="wrapper">
    <div class="h3 uppercase m35">Преимущества Sportiv</div>

    <div class="sportiv-features">
      <div class="feature">
        <div class="feature--icon">
          <img src="/i/new-feature-1.png">
        </div>
        <div class="feature--caption">5 звезд на Яндекс.Маркете</div>
        <div class="feature--text">тысячи довольных<br>покупателей</div>
      </div>

      <div class="feature">
        <div class="feature--icon">
          <img src="/i/new-feature-2.png">
        </div>
        <div class="feature--caption">Бесплатная доставка, сборка и настройка</div>
        <div class="feature--text">велосипедов по Москве</div>
      </div>

      <div class="feature">
        <div class="feature--icon">
          <img src="/i/new-feature-3.png">
        </div>
        <div class="feature--caption">Доставка велосипедов в любой регион России</div>
      </div>

      <div class="feature">
        <div class="feature--icon">
          <img src="/i/new-feature-4.png">
        </div>
        <div class="feature--caption">Очень привлекательные цены,</div>
        <div class="feature--text">скидки, акции, подарки</div>
      </div>

      <div class="feature">
        <div class="feature--icon">
          <img src="/i/new-feature-5.png">
        </div>
        <div class="feature--caption">Огромный ассортимент:</div>
        <div class="feature--text">более 1000 моделей велосипедов всех типов на любой достаток,
          велоаксессуары, велозапчасти, велоэкипировка</div>
      </div>

      <div class="feature">
        <div class="feature--icon">
          <img src="/i/new-feature-6.png">
        </div>
        <div class="feature--caption">Крупнейший велосалон в Москве</div>
        <div class="feature--text">- более 500 моделей в наличии</div>
      </div>

      <div class="feature">
        <div class="feature--icon">
          <img src="/i/new-feature-7.png">
        </div>
        <div class="feature--caption">Своя мастерская</div>
        <div class="feature--text">гарантийного и послегарантийного ремонта</div>
      </div>

      <div class="feature">
        <div class="feature--icon">
          <img src="/i/new-feature-8.png">
        </div>
        <div class="feature--caption">Sportiv - официальный дилер многих марок</div>
      </div>

      <div class="feature">
        <div class="feature--icon">
          <img src="/i/new-feature-9.png">
        </div>
        <div class="feature--caption">Профессиональные консультации</div>
        <div class="feature--text">и подбор, вежливые продавцы</div>
      </div>

      <div class="feature">
        <div class="feature--icon">
          <img src="/i/new-feature-10.png">
        </div>
        <div class="feature--caption">Оплата любым удобным способом</div>
      </div>

      <div class="feature">
        <div class="feature--icon">
          <img src="/i/new-feature-11.png">
        </div>
        <div class="feature--caption">SMS-оповещение</div>
        <div class="feature--text">о статусе заказа</div>
      </div>

      <div class="feature">
        <div class="feature--icon">
          <img src="/i/new-feature-12.png">
        </div>
        <div class="feature--caption">Гибкие условия возврата,</div>
        <div class="feature--text">гарантийное обслуживание, дополнительная гарантия от магазина</div>
      </div>

      <div class="feature-dummy"></div>
      <div class="feature-dummy"></div>
      <div class="feature-dummy"></div>
      <div class="feature-dummy"></div>
      <div class="feature-dummy"></div>
    </div>
  </div>
</div>