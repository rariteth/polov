<?php
/**
 * @var IndexController $this
 * @var Showcase|ShowcaseTab[] $showcase
 */
?>

<?php /* if( $showcase->count() ) { ?>
<div id="vitrine-tabs" class="main-tabs wrapper nofloat">
  <div class="main-tabs-menu menu m25">
    <ul>
      <?php foreach($showcase as $tab) { ?>
        <li>
          <a href="<?php echo $this->renderDynamic(array($tab, 'getUrl'));?>">
            <i class="icon card-icon card-icon-<?php echo $tab->index?>"></i> <span><?php echo $tab->name?></span>
          </a>
        </li>
      <?php } ?>
    </ul>
  </div>

  <?php foreach($showcase as $tab) { ?>
    <div id="<?php echo $tab->prefix?>">
      <?php $this->widget('FListView', array(
        'id' => 'showcase-list-'.$tab->index,
        'dataProvider' => $tab->getRandomDataProvider(),
        'itemView' => '/product/_product_block',
        'itemsCssClass' => 'omega-four nofloat',
      ));?>
    </div>
  <?php } ?>

</div>
<?php } */ ?>

<div class="tabs tabs_default js-tabs">
  <ul class="tabs-nav not-mobile">
    <li><a href="#tab-1">Акция</a></li>
    <li><a href="#tab-2">Лучшая цена</a></li>
    <li><a href="#tab-3">Быстрая доставка</a></li>
  </ul>

  <div class="tabs-content">
    <div class="tabs-panel" id="tab-1">
      <div class="vitrine vitrine_no-top-border vitrine_two-lines">
        <header class="vitrine--header">
          <div class="vitrine--header-content">
            <div class="vitrine--header-caption">Весеннее предложение</div>
            <div class="vitrine--header-description">
              <p>Начинается дачный сезон, пора обзавестись инструментами и топать на грядки.</p>
              <p>Сделал дело - гуляй смело. Не забудьте купить гамаки и мангалы. У нас большой выбор!</p>
            </div>
          </div>
        </header>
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
        <a class="additional-vitrine--header additional-vitrine--header_with-bg" href="">
          <div class="additional-vitrine--header-content">
            <div class="additional-vitrine--caption">
              Все<br> товары<br> со скидкой
              <i class="arrow-icon"></i>
            </div>
          </div>
        </a>
      </div>
    </div>

    <div class="tabs-panel" id="tab-2">
      <div class="vitrine vitrine_no-top-border vitrine_two-lines">
        <header class="vitrine--header">
          <div class="vitrine--header-content">
            <div class="vitrine--header-caption">Лучшая цена</div>
            <div class="vitrine--header-description">
              <p>Начинается дачный сезон, пора обзавестись инструментами и топать на грядки.</p>
              <p>Сделал дело - гуляй смело. Не забудьте купить гамаки и мангалы. У нас большой выбор!</p>
            </div>
          </div>
        </header>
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
      </div>
    </div>

    <div class="tabs-panel" id="tab-3">
      <div class="vitrine vitrine_no-top-border vitrine_two-lines">
        <header class="vitrine--header">
          <div class="vitrine--header-content">
            <div class="vitrine--header-caption">Быстрая доставка</div>
            <div class="vitrine--header-description">
              <p>Начинается дачный сезон, пора обзавестись инструментами и топать на грядки.</p>
              <p>Сделал дело - гуляй смело. Не забудьте купить гамаки и мангалы. У нас большой выбор!</p>
            </div>
          </div>
        </header>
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
      </div>
    </div>
  </div>
</div>
