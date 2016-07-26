<?php
/**
 * @var ProductController $this
 * @var ProductType[] $types
 * @var DataProviderList $dataProviderList
 * @var array $tags
 * @var array $_data_
 */
?>

<div class="wrapper">
  <div class="normal-m">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>
</div>

<div class="wrapper categories-list half-m not-mobile">
  <?php foreach($types as $type) { ?>
    <a href="<?php echo $this->createUrl('product/type', array('partition' => $type->section->partition->url, 'type' => $type->url))?>"><?php echo $type->name?></a>
  <?php } ?>
</div>

<div class="wrapper categories-list normal-m gray-select only-mobile">
  <select class="js-category-selector h36btn">
    <?php foreach($types as $type) { ?>
      <option value="<?php echo $this->createUrl('product/type', array('partition' => $type->section->partition->url, 'type' => $type->url))?>"><?php echo $type->name?></option>
    <?php } ?>
  </select>
</div>

<?php if( !empty($banners) ) { ?>
  <div class="not-mobile index-action-links normal-m">
    <div class="wrapper group">
      <?php foreach($banners as $i => $banner) { ?>
        <div class="half-width <?php echo $i % 2 ? 'fl' : 'fr'?>">
          <a href="<?php echo $banner->url?>"><img src="<?php echo $banner->image?>" alt=""></a>
        </div>
      <?php } ?>
    </div>
  </div>
<?php } ?>

<div class="wrapper half-m">
  <div class="selection-group">
    <div class="link-image js-slideshow">
      <a href="">
        <img src="http://sportiv16.dev.shogo.ru/f/images/vip_main.jpg" alt="" />
      </a>
      <a href="">
        <img src="http://sportiv16.dev.shogo.ru/f/images/vip_main.jpg" alt="" />
      </a>
    </div>

    <div class="selection">
      <div class="selection--caption">Подбор велосипеда</div>
      <a href="" class="selection--clear">Очистить</a>

      <div class="group">
        <div class="selection--filters-container">
          <div class="selection--filter">
            <div class="selection--label">Тип</div>
            <div class="selection--input">
              <select>
                <option>Двухподвес</option>
                <option>Хардтейл</option>
              </select>
            </div>
          </div>
          <div class="selection--filter">
            <div class="selection--label">Пол</div>
            <div class="selection--input">
              <select>
                <option>Мужские</option>
                <option>Женские</option>
              </select>
            </div>
          </div>
          <div class="selection--filter">
            <div class="selection--label">Рост</div>
            <div class="selection--input">
              <select>
                <option>196 см</option>
                <option>185 см</option>
              </select>
            </div>
          </div>
          <div class="selection--filter">
            <div class="selection--label">Бренд</div>
            <div class="selection--input">
              <select>
                <option>CUBE</option>
                <option>Kona</option>
              </select>
            </div>
          </div>
          <div class="selection--filter">
            <div class="slider-inputs group double-m">
              <div class="fl">
                <span class="slider-inp-label">Цена от</span>
                <input id="filter-price-min" class="inp slider-inp" type="text" value="0" />
              </div>
              <div class="fr">
                <span class="slider-inp-label">до</span>
                <input id="filter-price-max" class="inp slider-inp" type="text" value="837000" />
                <span class="slider-inp-label">руб.</span>
              </div>
            </div>
            <div class="relative">
              <div id="filter-price-slider"></div>
              <input id="_bikes_catalog_gornye__price" type="hidden" name="_bikes_catalog_gornye_[price]" />
              <div class="slider-range group">
                <div class="fl">0</div>
                <div class="fr">837000</div>
              </div>
              <div class="slider-tooltip" id="filter-price-tooltip">
                Выбрано товаров:
                <span id="filter-price-tooltip-counter"></span>
                <a href="#" id="filter-price-tooltip-button">Показать</a>
              </div>
            </div>
            <script>
              var initFilter_price = function(){
                var key = 'price';
                $('#filter-price-slider').filterSlider({
                  'ranges' :  [0,837000,0,837000,100],
                  'controls' : {
                    hiddenInput    : '#filter-'+key+'-input',
                    minInput       : '#filter-'+key+'-min',
                    maxInput       : '#filter-'+key+'-max',
                    tooltip        : '#filter-'+key+'-tooltip',
                    tooltipButton  : '#filter-'+key+'-tooltip-button',
                    tooltipCounter : '#filter-'+key+'-tooltip-counter',
                    filterButton   : '#filter-submit'
                  }
                });
              };
              document.addEventListener('DOMContentLoaded', function() {
                $DOCUMENT.on('ready yiiListViewUpdated', function() {
                  initFilter_price();
                });
              });
            </script>
          </div>
        </div>

        <div class="selection-checkboxes">
          <div class="checkbox-item">
            <label class="checkbox">
              <input type="checkbox" />
              Со скидкой
            </label>
          </div>
          <div class="checkbox-item">
            <label class="checkbox">
              <input type="checkbox" />
              С подарком
            </label>
          </div>
        </div>

        <div class="text-center">
          <a href="" class="btn black-btn h33btn p12btn s14">Подобрать</a>
        </div>
      </div>
    </div>
  </div>
</div>

<?php //$this->renderPartial('section/_filters_horizontal', array('filter' => $this->getFilter()))?>

<div class="black-body normal-m">
  <div class="wrapper">
    <div class="bike-categories-list">
      <div class="category">
        <div class="group">
          <a href="" class="category--icon"><img src="/f/images/cat-icon-1.png" alt="" /></a>
          <div class="category--caption-block">
            <div class="inner">
              <div class="category--caption"><a href="">BMX</a></div>
              <div class="category--counter">2 000 моделей</div>
            </div>
          </div>
        </div>
        <div class="category--image">
          <a href=""><img src="/f/images/category-1.jpg" alt="" /></a>
        </div>
        <a href="#category-1-details" class="category--details-link js-overlay"></a>

        <div class="category-details popup" id="category-1-details">
          <span class="popup--close js-popup-close"></span>
          <div class="category-details--top">
            <div class="group m10">
              <a href="" class="category--icon"><img src="/f/images/cat-icon-1.png" alt="" /></a>
              <div class="category--caption-block">
                <div class="inner">
                  <div class="category--caption"><a href="">BMX</a></div>
                  <div class="category--counter">2 000 моделей</div>
                </div>
              </div>
            </div>
            <div class="group">
              <div class="category-details--description">
                Это чистой воды классика – жесткая вилка, стальная рама и три скорости (это в лучшем
                случае). Такие байки не приспособлены для езды по бездорожью, поэтому если вы
                планируете вылазки за город, переходите в раздел горных велосипедов. Эти модели
                выбирают те, кто хочет
              </div>
              <div class="category-details--links">
                <a href="">Велосипеды с колесами 29"</a>
                <a href="">Велосипеды с колесами 27,5"</a>
                <a href="">Хардтейл</a>
                <a href="">Горные двухподвесы</a>
                <a href="">Велосипеды для кросс-кантри</a>
                <a href="">Трейл велосипеды</a>
                <a href="">Велосипеды для пожилых людей</a>
                <a href="">Для похода</a>
                <a href="">Для дачи</a>
                <a href="">Для рыбалки</a>
                <a href="">Все городские велосипеды</a>
              </div>
            </div>
          </div>
          <div class="category-details--bottom">
            <div class="s18 light h3">Популярные модели</div>
            <div class="vitrine popup-catalogue one-line js-vitrine-swiper">
              <div class="product">
                <div class="product--icons">
                  <div class="discount">
                    <div class="discount-percent">33%</div>
                    <div class="economy">экономия<br>31 859 руб.</div>
                  </div>
                  <span class="simple-icon sale">sale</span>
                </div>
                <a href="/bikes/velosiped_cube_acid_29_siniy_2015/" class="product--image">
                  <img class="animate-image js-lazy-load-img" src="/f/product/pre_acid_29.jpg" data-src="/f/product/pre_acid_29.jpg" data-src-retina="/f/product/big_acid_29.jpg" alt="Велосипед CUBE ACID 29 синий (2015)">
                  <noscript>
                    <img src="/f/product/pre_acid_29.jpg" alt="Велосипед CUBE ACID 29 синий (2015)" />
                  </noscript>
                </a>
                <div class="product--name">
                  <a href="/bikes/velosiped_cube_acid_29_siniy_2015/">Велосипед CUBE ACID 29 синий (2015)</a>
                </div>
                <div class="product--article">арт. 130933</div>
                <div class="product--price-block half-m">
                  <div class="old-price">
                    97 208
                    <span class="currency">руб.</span>
                  </div>
                  <div class="price">
                    65 349
                    <span class="currency">руб.</span>
                  </div>
                </div>
                <div class="text-center">
                  <a data-id="170150" data-type="product" class="btn green-btn h33btn w142btn s20 buy-btn add-through-popup-basket" href="#" data-not-added-text="Купить" data-added-text="В корзине">Купить</a>
                </div>
                <div class="product--credit-link">
                  <a href="/bikes/velosiped_cube_acid_29_siniy_2015/">Кредит от 6 535 руб.</a>
                </div>
                <a data-id="170150" data-type="product" class="product--compare-link to-compare" data-do-not-add="0" data-remove-toggle="0" href="#"></a>
                <a data-id="170150" data-type="product" class="product--fav-link to-favorite" data-do-not-add="0" data-remove-toggle="0" href="#"></a>
                <a href="/bikes/velosiped_cube_acid_29_siniy_2015/" class="product--details-link js-show-product-details">+</a>
                <div class="product-details js-product-details">
                  <span class="product-details--close js-hide-product-details"></span>
                  <div class="product-details--inner js-product-details-data"></div>
                </div>
              </div>
              <div class="product">
                <div class="product--icons">
                  <div class="discount">
                    <div class="discount-percent">29%</div>
                    <div class="economy">экономия<br>11 100 руб.</div>
                  </div>
                  <span class="simple-icon sale">sale</span>
                </div>
                <a href="/bikes/velosiped_khs_winslow_siniy_2015/" class="product--image">
                  <img class="animate-image js-lazy-load-img" src="/f/product/pre_2015_tng_03_winslow_blue.jpg" data-src="/f/product/pre_2015_tng_03_winslow_blue.jpg" data-src-retina="/f/product/big_2015_tng_03_winslow_blue.jpg" alt="Велосипед KHS WINSLOW синий (2015)">
                  <noscript>
                    <img src="/f/product/pre_2015_tng_03_winslow_blue.jpg" alt="Велосипед KHS WINSLOW синий (2015)" />
                  </noscript>
                </a>
                <div class="product--name">
                  <a href="/bikes/velosiped_khs_winslow_siniy_2015/">Велосипед KHS WINSLOW синий (2015)</a>
                </div>
                <div class="product--article">арт. 132607</div>
                <div class="product--price-block half-m">
                  <div class="old-price">
                    39 000
                    <span class="currency">руб.</span>
                  </div>
                  <div class="price">
                    27 900
                    <span class="currency">руб.</span>
                  </div>
                </div>
                <div class="text-center">
                  <a data-id="170329" data-type="product" class="btn green-btn h33btn w142btn s20 buy-btn to-basket" href="#" data-not-added-text="Купить" data-added-text="В корзине">Купить</a>
                </div>
                <div class="product--credit-link">
                  <a href="/bikes/velosiped_khs_winslow_siniy_2015/">Кредит от 2 790 руб.</a>
                </div>
                <a data-id="170329" data-type="product" class="product--compare-link to-compare" data-do-not-add="0" data-remove-toggle="0" href="#"></a>
                <a data-id="170329" data-type="product" class="product--fav-link to-favorite" data-do-not-add="0" data-remove-toggle="0" href="#"></a>
                <a href="/bikes/velosiped_khs_winslow_siniy_2015/" class="product--details-link js-show-product-details">+</a>
                <div class="product-details js-product-details">
                  <span class="product-details--close js-hide-product-details"></span>
                  <div class="product-details--inner js-product-details-data"></div>
                </div>
              </div>
              <div class="product">
                <div class="product--icons">
                  <div class="discount">
                    <div class="discount-percent">31%</div>
                    <div class="economy">экономия<br>16 995 руб.</div>
                  </div>
                  <span class="simple-icon sale">sale</span>
                </div>
                <a href="/bikes/velosiped_stark_pusher_3_siniy_zelenyy_2015/" class="product--image">
                  <img class="animate-image js-lazy-load-img" src="/f/product/pre_stark_pusher_3_2015_blue_green_.jpg" data-src="/f/product/pre_stark_pusher_3_2015_blue_green_.jpg" data-src-retina="/f/product/big_stark_pusher_3_2015_blue_green_.jpg" alt="Велосипед Stark Pusher 3 синий-зеленый (2015)">
                  <noscript>
                    <img src="/f/product/pre_stark_pusher_3_2015_blue_green_.jpg" alt="Велосипед Stark Pusher 3 синий-зеленый (2015)" />
                  </noscript>
                </a>
                <div class="product--name">
                  <a href="/bikes/velosiped_stark_pusher_3_siniy_zelenyy_2015/">Велосипед Stark Pusher 3 синий-зеленый (2015)</a>
                </div>
                <div class="product--article">арт. 131693</div>
                <div class="product--price-block half-m">
                  <div class="old-price">
                    54 985
                    <span class="currency">руб.</span>
                  </div>
                  <div class="price">
                    37 990
                    <span class="currency">руб.</span>
                  </div>
                </div>
                <div class="text-center">
                  <a data-id="171142" data-type="product" class="btn green-btn h33btn w142btn s20 buy-btn to-basket" href="#" data-not-added-text="Купить" data-added-text="В корзине">Купить</a>
                </div>
                <div class="product--credit-link">
                  <a href="/bikes/velosiped_stark_pusher_3_siniy_zelenyy_2015/">Кредит от 3 799 руб.</a>
                </div>
                <a data-id="171142" data-type="product" class="product--compare-link to-compare" data-do-not-add="0" data-remove-toggle="0" href="#"></a>
                <a data-id="171142" data-type="product" class="product--fav-link to-favorite" data-do-not-add="0" data-remove-toggle="0" href="#"></a>
                <a href="/bikes/velosiped_stark_pusher_3_siniy_zelenyy_2015/" class="product--details-link js-show-product-details">+</a>
                <div class="product-details js-product-details">
                  <span class="product-details--close js-hide-product-details"></span>
                  <div class="product-details--inner js-product-details-data"></div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="category">
        <div class="group">
          <a href="" class="category--icon"><img src="/f/images/cat-icon-2.png" alt="" /></a>
          <div class="category--caption-block">
            <div class="inner">
              <div class="category--caption"><a href="">Горные велосипеды</a></div>
              <div class="category--counter">2 000 моделей</div>
            </div>
          </div>
        </div>
        <div class="category--image">
          <a href=""><img src="/f/images/category-1.jpg" alt="" /></a>
        </div>
        <a href="#category-1-details" class="category--details-link js-overlay"></a>
      </div>

      <div class="category">
        <div class="group">
          <a href="" class="category--icon"><img src="/f/images/cat-icon-3.png" alt="" /></a>
          <div class="category--caption-block">
            <div class="inner">
              <div class="category--caption"><a href="">Городские велосипеды</a></div>
              <div class="category--counter">2 000 моделей</div>
            </div>
          </div>
        </div>
        <div class="category--image">
          <a href=""><img src="/f/images/category-1.jpg" alt="" /></a>
        </div>
        <a href="#category-1-details" class="category--details-link js-overlay"></a>
      </div>

      <div class="category">
        <div class="group">
          <a href="" class="category--icon"><img src="/f/images/cat-icon-4.png" alt="" /></a>
          <div class="category--caption-block">
            <div class="inner">
              <div class="category--caption"><a href="">Женские велосипеды</a></div>
              <div class="category--counter">2 000 моделей</div>
            </div>
          </div>
        </div>
        <div class="category--image">
          <a href=""><img src="/f/images/category-1.jpg" alt="" /></a>
        </div>
        <a href="#category-1-details" class="category--details-link js-overlay"></a>
      </div>

      <div class="category">
        <div class="group">
          <a href="" class="category--icon"><img src="/f/images/cat-icon-5.png" alt="" /></a>
          <div class="category--caption-block">
            <div class="inner">
              <div class="category--caption"><a href="">Детские/Подростковые велосипеды</a></div>
              <div class="category--counter">2 000 моделей</div>
            </div>
          </div>
        </div>
        <div class="category--image">
          <a href=""><img src="/f/images/category-1.jpg" alt="" /></a>
        </div>
        <a href="#category-1-details" class="category--details-link js-overlay"></a>
      </div>

      <div class="category">
        <div class="group">
          <a href="" class="category--icon"><img src="/f/images/cat-icon-6.png" alt="" /></a>
          <div class="category--caption-block">
            <div class="inner">
              <div class="category--caption"><a href="">Универсальные велосипеды</a></div>
              <div class="category--counter">2 000 моделей</div>
            </div>
          </div>
        </div>
        <div class="category--image">
          <a href=""><img src="/f/images/category-1.jpg" alt="" /></a>
        </div>
        <a href="#category-1-details" class="category--details-link js-overlay"></a>
      </div>

      <div class="category">
        <div class="group">
          <a href="" class="category--icon"><img src="/f/images/cat-icon-7.png" alt="" /></a>
          <div class="category--caption-block">
            <div class="inner">
              <div class="category--caption"><a href="">Гоночные велосипеды</a></div>
              <div class="category--counter">2 000 моделей</div>
            </div>
          </div>
        </div>
        <div class="category--image">
          <a href=""><img src="/f/images/category-1.jpg" alt="" /></a>
        </div>
        <a href="#category-1-details" class="category--details-link js-overlay"></a>
      </div>

      <div class="category">
        <div class="group">
          <a href="" class="category--icon"><img src="/f/images/cat-icon-8.png" alt="" /></a>
          <div class="category--caption-block">
            <div class="inner">
              <div class="category--caption"><a href="">Складные велосипеды</a></div>
              <div class="category--counter">2 000 моделей</div>
            </div>
          </div>
        </div>
        <div class="category--image">
          <a href=""><img src="/f/images/category-1.jpg" alt="" /></a>
        </div>
        <a href="#category-1-details" class="category--details-link js-overlay"></a>
      </div>

      <div class="category">
        <div class="group">
          <a href="" class="category--icon"><img src="/f/images/cat-icon-9.png" alt="" /></a>
          <div class="category--caption-block">
            <div class="inner">
              <div class="category--caption"><a href="">Фэтбайки</a></div>
              <div class="category--counter">2 000 моделей</div>
            </div>
          </div>
        </div>
        <div class="category--image">
          <a href=""><img src="/f/images/category-1.jpg" alt="" /></a>
        </div>
        <a href="#category-1-details" class="category--details-link js-overlay"></a>
      </div>

      <div class="category">
        <div class="group">
          <a href="" class="category--icon"><img src="/f/images/cat-icon-10.png" alt="" /></a>
          <div class="category--caption-block">
            <div class="inner">
              <div class="category--caption"><a href="">Уцененные велосипеды</a></div>
              <div class="category--counter">2 000 моделей</div>
            </div>
          </div>
        </div>
        <div class="category--image">
          <a href=""><img src="/f/images/category-1.jpg" alt="" /></a>
        </div>
        <a href="#category-1-details" class="category--details-link js-overlay"></a>
      </div>

      <div class="category">
        <div class="group">
          <a href="" class="category--icon"><img src="/f/images/cat-icon-11.png" alt="" /></a>
          <div class="category--caption-block">
            <div class="inner">
              <div class="category--caption"><a href="">Электровелосипеды</a></div>
              <div class="category--counter">2 000 моделей</div>
            </div>
          </div>
        </div>
        <div class="category--image">
          <a href=""><img src="/f/images/category-1.jpg" alt="" /></a>
        </div>
        <a href="#category-1-details" class="category--details-link js-overlay"></a>
      </div>

      <div class="category-dummy"></div>
      <div class="category-dummy"></div>
      <div class="category-dummy"></div>
      <div class="category-dummy"></div>
    </div>
  </div>
</div>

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
    </div>
  </div>
<?php } ?>

<div class="wrapper normal-m mobile-m0 mobile-toggler js-mobile-toggler">
  <div class="h3 bb normal-m mobile-m0 mobile-toggler--caption">Часто спрашиваемые</div>

  <div class="mobile-toggler--body">
    <div class="category-details--links">
      <a href="">Велосипеды с колесами 29"</a>
      <a href="">Велосипеды с колесами 27,5"</a>
      <a href="">Хардтейл</a>
      <a href="">Горные двухподвесы</a>
      <a href="">Велосипеды для кросс-кантри</a>
      <a href="">Трейл велосипеды</a>
      <a href="">Велосипеды для пожилых людей</a>
      <a href="">Для похода</a>
      <a href="">Для дачи</a>
      <a href="">Для рыбалки</a>
      <a href="">Для поездок по пересеченной местности</a>
      <a href="">Элитный велосипед</a>
      <a href="">Необычный велосипед</a>
      <a href="">Велосипед для мальчика</a>
      <a href="">Велосипед для девочки</a>
      <a href="">Цирковой велосипед</a>
      <a href="">Велосипед с электросистемой</a>
      <a href="">Велосипед для метро</a>
      <a href="">Легкий велосипед</a>
      <a href="">Велосипед с удобной посадкой</a>
      <a href="">Розовый велосипед</a>
      <a href="">Мятный велосипед</a>
      <a href="">Спортивный велосипед</a>
      <a href="">Прогулочный велосипед</a>
      <a href="">Оригинальный велосипед</a>
    </div>
  </div>
</div>

<div class="light-gray-body">
  <div class="wrapper level-1-paddings">
    <div class="vitrine one-line js-vitrine-swiper">
      <div class="product">
        <div class="product--icons">
          <div class="discount">
            <div class="discount-percent">33%</div>
            <div class="economy">
              экономия
              <br>31 859 руб.</div>
          </div>
          <span class="simple-icon sale">sale</span>
        </div>

        <a href="/bikes/velosiped_cube_acid_29_siniy_2015/" class="product--image">
          <img class="animate-image js-lazy-load-img" src="/f/product/pre_acid_29.jpg" data-src="/f/product/pre_acid_29.jpg" data-src-retina="/f/product/big_acid_29.jpg" alt="Велосипед CUBE ACID 29 синий (2015)">
          <noscript>
            <img src="/f/product/pre_acid_29.jpg" alt="Велосипед CUBE ACID 29 синий (2015)" />
          </noscript>
        </a>

        <div class="product--name">
          <a href="/bikes/velosiped_cube_acid_29_siniy_2015/">Велосипед CUBE ACID 29 синий (2015)</a>
        </div>

        <div class="product--article">арт. 130933</div>

        <div class="product--price-block half-m">
          <div class="old-price">
            97 208
            <span class="currency">руб.</span>
          </div>
          <div class="price">
            65 349
            <span class="currency">руб.</span>
          </div>
        </div>

        <div class="text-center">
          <a data-id="170150" data-type="product" class="btn green-btn h33btn w142btn s20 buy-btn add-through-popup-basket" href="#" data-not-added-text="Купить" data-added-text="В корзине">Купить</a>
        </div>

        <div class="product--credit-link">
          <a href="/bikes/velosiped_cube_acid_29_siniy_2015/">Кредит от 6 535 руб.</a>
        </div>

        <a data-id="170150" data-type="product" class="product--compare-link to-compare" data-do-not-add="0" data-remove-toggle="0" href="#"></a>
        <a data-id="170150" data-type="product" class="product--fav-link to-favorite" data-do-not-add="0" data-remove-toggle="0" href="#"></a>
        <a href="/bikes/velosiped_cube_acid_29_siniy_2015/" class="product--details-link js-show-product-details">+</a>
        <div class="product-details js-product-details">
          <span class="product-details--close js-hide-product-details"></span>
          <div class="product-details--inner js-product-details-data"></div>
        </div>
      </div>
      <div class="product">
        <div class="product--icons">
          <div class="discount">
            <div class="discount-percent">29%</div>
            <div class="economy">
              экономия
              <br>11 100 руб.</div>
          </div>
          <span class="simple-icon sale">sale</span>
        </div>

        <a href="/bikes/velosiped_khs_winslow_siniy_2015/" class="product--image">
          <img class="animate-image js-lazy-load-img" src="/f/product/pre_2015_tng_03_winslow_blue.jpg" data-src="/f/product/pre_2015_tng_03_winslow_blue.jpg" data-src-retina="/f/product/big_2015_tng_03_winslow_blue.jpg" alt="Велосипед KHS WINSLOW синий (2015)">
          <noscript>
            <img src="/f/product/pre_2015_tng_03_winslow_blue.jpg" alt="Велосипед KHS WINSLOW синий (2015)" />
          </noscript>
        </a>

        <div class="product--name">
          <a href="/bikes/velosiped_khs_winslow_siniy_2015/">Велосипед KHS WINSLOW синий (2015)</a>
        </div>

        <div class="product--article">арт. 132607</div>

        <div class="product--price-block half-m">
          <div class="old-price">
            39 000
            <span class="currency">руб.</span>
          </div>
          <div class="price">
            27 900
            <span class="currency">руб.</span>
          </div>
        </div>

        <div class="text-center">
          <a data-id="170329" data-type="product" class="btn green-btn h33btn w142btn s20 buy-btn to-basket" href="#" data-not-added-text="Купить" data-added-text="В корзине">Купить</a>
        </div>

        <div class="product--credit-link">
          <a href="/bikes/velosiped_khs_winslow_siniy_2015/">Кредит от 2 790 руб.</a>
        </div>

        <a data-id="170329" data-type="product" class="product--compare-link to-compare" data-do-not-add="0" data-remove-toggle="0" href="#"></a>
        <a data-id="170329" data-type="product" class="product--fav-link to-favorite" data-do-not-add="0" data-remove-toggle="0" href="#"></a>
        <a href="/bikes/velosiped_khs_winslow_siniy_2015/" class="product--details-link js-show-product-details">+</a>
        <div class="product-details js-product-details">
          <span class="product-details--close js-hide-product-details"></span>
          <div class="product-details--inner js-product-details-data"></div>
        </div>
      </div>
      <div class="product">
        <div class="product--icons">
          <div class="discount">
            <div class="discount-percent">31%</div>
            <div class="economy">
              экономия
              <br>16 995 руб.</div>
          </div>
          <span class="simple-icon sale">sale</span>
        </div>

        <a href="/bikes/velosiped_stark_pusher_3_siniy_zelenyy_2015/" class="product--image">
          <img class="animate-image js-lazy-load-img" src="/f/product/pre_stark_pusher_3_2015_blue_green_.jpg" data-src="/f/product/pre_stark_pusher_3_2015_blue_green_.jpg" data-src-retina="/f/product/big_stark_pusher_3_2015_blue_green_.jpg" alt="Велосипед Stark Pusher 3 синий-зеленый (2015)">
          <noscript>
            <img src="/f/product/pre_stark_pusher_3_2015_blue_green_.jpg" alt="Велосипед Stark Pusher 3 синий-зеленый (2015)" />
          </noscript>
        </a>

        <div class="product--name">
          <a href="/bikes/velosiped_stark_pusher_3_siniy_zelenyy_2015/">Велосипед Stark Pusher 3 синий-зеленый (2015)</a>
        </div>

        <div class="product--article">арт. 131693</div>

        <div class="product--price-block half-m">
          <div class="old-price">
            54 985
            <span class="currency">руб.</span>
          </div>
          <div class="price">
            37 990
            <span class="currency">руб.</span>
          </div>
        </div>

        <div class="text-center">
          <a data-id="171142" data-type="product" class="btn green-btn h33btn w142btn s20 buy-btn to-basket" href="#" data-not-added-text="Купить" data-added-text="В корзине">Купить</a>
        </div>

        <div class="product--credit-link">
          <a href="/bikes/velosiped_stark_pusher_3_siniy_zelenyy_2015/">Кредит от 3 799 руб.</a>
        </div>

        <a data-id="171142" data-type="product" class="product--compare-link to-compare" data-do-not-add="0" data-remove-toggle="0" href="#"></a>
        <a data-id="171142" data-type="product" class="product--fav-link to-favorite" data-do-not-add="0" data-remove-toggle="0" href="#"></a>
        <a href="/bikes/velosiped_stark_pusher_3_siniy_zelenyy_2015/" class="product--details-link js-show-product-details">+</a>
        <div class="product-details js-product-details">
          <span class="product-details--close js-hide-product-details"></span>
          <div class="product-details--inner js-product-details-data"></div>
        </div>
      </div>
      <div class="product">
        <div class="product--icons">
          <div class="discount">
            <div class="discount-percent">15%</div>
            <div class="economy">
              экономия
              <br>41 240 руб.</div>
          </div>
          <span class="simple-icon sale">sale</span>
        </div>

        <a href="/bikes/velosiped_commencal_meta_sx_essential_rozovyy_chernyy_2015/" class="product--image">
          <img class="animate-image js-lazy-load-img" src="/f/product/pre_1_meta_sx_essential_pink_129.jpg" data-src="/f/product/pre_1_meta_sx_essential_pink_129.jpg" data-src-retina="/f/product/big_1_meta_sx_essential_pink_129.jpg" alt="Велосипед COMMENCAL META SX ESSENTIAL Розовый/Черный (2015)">
          <noscript>
            <img src="/f/product/pre_1_meta_sx_essential_pink_129.jpg" alt="Велосипед COMMENCAL META SX ESSENTIAL Розовый/Черный (2015)" />
          </noscript>
        </a>

        <div class="product--name">
          <a href="/bikes/velosiped_commencal_meta_sx_essential_rozovyy_chernyy_2015/">Велосипед COMMENCAL META SX ESSENTIAL Розовый/Черный (2015)</a>
        </div>

        <div class="product--article">арт. 132029</div>

        <div class="product--price-block half-m">
          <div class="old-price">
            274 970
            <span class="currency">руб.</span>
          </div>
          <div class="price">
            233 730
            <span class="currency">руб.</span>
          </div>
        </div>

        <div class="text-center">
          <a data-id="175724" data-type="product" class="btn green-btn h33btn w142btn s20 buy-btn add-through-popup-basket" href="#" data-not-added-text="Купить" data-added-text="В корзине">Купить</a>
        </div>

        <div class="product--credit-link">
          <a href="/bikes/velosiped_commencal_meta_sx_essential_rozovyy_chernyy_2015/">Кредит от 23 373 руб.</a>
        </div>

        <a data-id="175724" data-type="product" class="product--compare-link to-compare" data-do-not-add="0" data-remove-toggle="0" href="#"></a>
        <a data-id="175724" data-type="product" class="product--fav-link to-favorite" data-do-not-add="0" data-remove-toggle="0" href="#"></a>
        <a href="/bikes/velosiped_commencal_meta_sx_essential_rozovyy_chernyy_2015/" class="product--details-link js-show-product-details">+</a>
        <div class="product-details js-product-details">
          <span class="product-details--close js-hide-product-details"></span>
          <div class="product-details--inner js-product-details-data"></div>
        </div>
      </div>
      <div class="product">
        <div class="product--icons">
          <div class="discount">
            <div class="discount-percent">35%</div>
            <div class="economy">
              экономия
              <br>128 879 руб.</div>
          </div>
          <span class="simple-icon sale">sale</span>
        </div>

        <a href="/bikes/velosiped_cube_stereo_140_super_hpc_tm_27_5_chernyy_2015/" class="product--image">
          <img class="animate-image js-lazy-load-img" src="/f/product/pre_stereo_140_super_hpc_tm_27_black.jpg" data-src="/f/product/pre_stereo_140_super_hpc_tm_27_black.jpg" data-src-retina="/f/product/big_stereo_140_super_hpc_tm_27_black.jpg" alt="Велосипед Cube STEREO 140 Super HPC TM 27.5 черный (2015)">
          <noscript>
            <img src="/f/product/pre_stereo_140_super_hpc_tm_27_black.jpg" alt="Велосипед Cube STEREO 140 Super HPC TM 27.5 черный (2015)" />
          </noscript>
        </a>

        <div class="product--name">
          <a href="/bikes/velosiped_cube_stereo_140_super_hpc_tm_27_5_chernyy_2015/">Велосипед Cube STEREO 140 Super HPC TM 27.5 черный (2015)</a>
        </div>

        <div class="product--article">арт. 130953</div>

        <div class="product--price-block half-m">
          <div class="old-price">
            375 819
            <span class="currency">руб.</span>
          </div>
          <div class="price">
            246 940
            <span class="currency">руб.</span>
          </div>
        </div>

        <div class="text-center">
          <a data-id="170279" data-type="product" class="btn green-btn h33btn w142btn s20 buy-btn add-through-popup-basket" href="#" data-not-added-text="Купить" data-added-text="В корзине">Купить</a>
        </div>

        <div class="product--credit-link">
          <a href="/bikes/velosiped_cube_stereo_140_super_hpc_tm_27_5_chernyy_2015/">Кредит от 24 694 руб.</a>
        </div>

        <a data-id="170279" data-type="product" class="product--compare-link to-compare" data-do-not-add="0" data-remove-toggle="0" href="#"></a>
        <a data-id="170279" data-type="product" class="product--fav-link to-favorite" data-do-not-add="0" data-remove-toggle="0" href="#"></a>
        <a href="/bikes/velosiped_cube_stereo_140_super_hpc_tm_27_5_chernyy_2015/" class="product--details-link js-show-product-details">+</a>
        <div class="product-details js-product-details">
          <span class="product-details--close js-hide-product-details"></span>
          <div class="product-details--inner js-product-details-data"></div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="services-section">
  <div class="wrapper">
    <div class="h3 bb">Услуги</div>
  </div>
  <div class="wrapper level-1-paddings">
    <div class="vitrine js-vitrine-swiper">
      <div class="product">
        <div class="product--icons"></div>

        <a href="/bikes/khranenie_velosipeda_1_mesyats_/" class="product--image">
          <img class="animate-image js-lazy-load-img" src="/f/product/pre_khranenie_kartochka.jpg" data-src="/f/product/pre_khranenie_kartochka.jpg" data-src-retina="/f/product/big_khranenie_kartochka.jpg" alt="Хранение велосипеда 1 месяц">
          <noscript>
            <img src="/f/product/pre_khranenie_kartochka.jpg" alt="Хранение велосипеда 1 месяц" />
          </noscript>
        </a>

        <div class="product--name">
          <a href="/bikes/khranenie_velosipeda_1_mesyats_/">Хранение велосипеда 1 месяц</a>
        </div>

        <div class="product--article">арт. УТ-00001863</div>

        <div class="product--price-block half-m">
          <div class="price">
            600
            <span class="currency">руб.</span>
          </div>
        </div>

        <div class="text-center">
          <a data-id="246087" data-type="product" class="btn green-btn h33btn w142btn s20 to-basket" href="#" data-not-added-text="Купить" data-added-text="В корзине">Подробнее</a>
        </div>

        <a data-id="246087" data-type="product" class="product--compare-link to-compare" data-do-not-add="0" data-remove-toggle="0" href="#"></a>
        <a data-id="246087" data-type="product" class="product--fav-link to-favorite" data-do-not-add="0" data-remove-toggle="0" href="#"></a>
        <a href="/bikes/khranenie_velosipeda_1_mesyats_/" class="product--details-link js-show-product-details">+</a>
        <div class="product-details js-product-details">
          <span class="product-details--close js-hide-product-details"></span>
          <div class="product-details--inner js-product-details-data"></div>
        </div>
      </div>
      <div class="product">
        <div class="product--icons"></div>

        <a href="/bikes/khranenie_velosipeda_semeynyy_tarif_1_mesyats/" class="product--image">
          <img class="animate-image js-lazy-load-img" src="/f/product/pre_semeynoe_khranenie_kartochka.jpg" data-src="/f/product/pre_semeynoe_khranenie_kartochka.jpg" data-src-retina="/f/product/big_semeynoe_khranenie_kartochka.jpg" alt="Хранение велосипеда " Семейный="" тариф"="" 1="" месяц"="">
          <noscript>
            <img src="/f/product/pre_semeynoe_khranenie_kartochka.jpg" alt="Хранение велосипеда "Семейный тариф" 1 месяц" />
          </noscript>
        </a>

        <div class="product--name">
          <a href="/bikes/khranenie_velosipeda_semeynyy_tarif_1_mesyats/">Хранение велосипеда "Семейный тариф" 1 месяц</a>
        </div>

        <div class="product--article">арт. УТ-00001866</div>

        <div class="product--price-block half-m">
          <div class="price">
            900
            <span class="currency">руб.</span>
          </div>
        </div>

        <div class="text-center">
          <a data-id="246088" data-type="product" class="btn green-btn h33btn w142btn s20 to-basket" href="#" data-not-added-text="Купить" data-added-text="В корзине">Подробнее</a>
        </div>

        <a data-id="246088" data-type="product" class="product--compare-link to-compare" data-do-not-add="0" data-remove-toggle="0" href="#"></a>
        <a data-id="246088" data-type="product" class="product--fav-link to-favorite" data-do-not-add="0" data-remove-toggle="0" href="#"></a>
        <a href="/bikes/khranenie_velosipeda_semeynyy_tarif_1_mesyats/" class="product--details-link js-show-product-details">+</a>
        <div class="product-details js-product-details">
          <span class="product-details--close js-hide-product-details"></span>
          <div class="product-details--inner js-product-details-data"></div>
        </div>
      </div>
      <div class="product">
        <div class="product--icons"></div>

        <a href="/bikes/khranenie_velosipeda_semeynyy_tarif_3_mesyatsa/" class="product--image">
          <img class="animate-image js-lazy-load-img" src="/f/product/pre_semeynoe_khranenie_kartochka_885.jpg" data-src="/f/product/pre_semeynoe_khranenie_kartochka_885.jpg" data-src-retina="/f/product/big_semeynoe_khranenie_kartochka_885.jpg" alt="Хранение велосипеда " Семейный="" тариф"="" 3="" месяца"="">
          <noscript>
            <img src="/f/product/pre_semeynoe_khranenie_kartochka_885.jpg" alt="Хранение велосипеда "Семейный тариф" 3 месяца" />
          </noscript>
        </a>

        <div class="product--name">
          <a href="/bikes/khranenie_velosipeda_semeynyy_tarif_3_mesyatsa/">Хранение велосипеда "Семейный тариф" 3 месяца</a>
        </div>

        <div class="product--article">арт. УТ-00001867</div>

        <div class="product--price-block half-m">
          <div class="price">
            2 025
            <span class="currency">руб.</span>
          </div>
        </div>

        <div class="text-center">
          <a data-id="246092" data-type="product" class="btn green-btn h33btn w142btn s20 to-basket" href="#" data-not-added-text="Купить" data-added-text="В корзине">Подробнее</a>
        </div>

        <a data-id="246092" data-type="product" class="product--compare-link to-compare" data-do-not-add="0" data-remove-toggle="0" href="#"></a>
        <a data-id="246092" data-type="product" class="product--fav-link to-favorite" data-do-not-add="0" data-remove-toggle="0" href="#"></a>
        <a href="/bikes/khranenie_velosipeda_semeynyy_tarif_3_mesyatsa/" class="product--details-link js-show-product-details">+</a>
        <div class="product-details js-product-details">
          <span class="product-details--close js-hide-product-details"></span>
          <div class="product-details--inner js-product-details-data"></div>
        </div>
      </div>
      <div class="product">
        <div class="product--icons"></div>

        <a href="/bikes/khranenie_velosipeda_5_mesyatsev/" class="product--image">
          <img class="animate-image js-lazy-load-img" src="/f/product/pre_khranenie_kartochka_8.jpg" data-src="/f/product/pre_khranenie_kartochka_8.jpg" data-src-retina="/f/product/big_khranenie_kartochka_8.jpg" alt="Хранение велосипеда 5 месяцев">
          <noscript>
            <img src="/f/product/pre_khranenie_kartochka_8.jpg" alt="Хранение велосипеда 5 месяцев" />
          </noscript>
        </a>

        <div class="product--name">
          <a href="/bikes/khranenie_velosipeda_5_mesyatsev/">Хранение велосипеда 5 месяцев</a>
        </div>

        <div class="product--article">арт. УТ-00001865</div>

        <div class="product--price-block half-m">
          <div class="price">
            2 100
            <span class="currency">руб.</span>
          </div>
        </div>

        <div class="text-center">
          <a data-id="246093" data-type="product" class="btn green-btn h33btn w142btn s20 to-basket" href="#" data-not-added-text="Купить" data-added-text="В корзине">Подробнее</a>
        </div>

        <a data-id="246093" data-type="product" class="product--compare-link to-compare" data-do-not-add="0" data-remove-toggle="0" href="#"></a>
        <a data-id="246093" data-type="product" class="product--fav-link to-favorite" data-do-not-add="0" data-remove-toggle="0" href="#"></a>
        <a href="/bikes/khranenie_velosipeda_5_mesyatsev/" class="product--details-link js-show-product-details">+</a>
        <div class="product-details js-product-details">
          <span class="product-details--close js-hide-product-details"></span>
          <div class="product-details--inner js-product-details-data"></div>
        </div>
      </div>
      <div class="product">
        <div class="product--icons"></div>

        <a href="/bikes/khranenie_velosipeda_semeynyy_tarif_5_mesyatsev/" class="product--image">
          <img class="animate-image js-lazy-load-img" src="/f/product/pre_semeynoe_khranenie_kartochka_179.jpg" data-src="/f/product/pre_semeynoe_khranenie_kartochka_179.jpg" data-src-retina="/f/product/big_semeynoe_khranenie_kartochka_179.jpg" alt="Хранение велосипеда " Семейный="" тариф"="" 5="" месяцев"="">
          <noscript>
            <img src="/f/product/pre_semeynoe_khranenie_kartochka_179.jpg" alt="Хранение велосипеда "Семейный тариф" 5 месяцев" />
          </noscript>
        </a>

        <div class="product--name">
          <a href="/bikes/khranenie_velosipeda_semeynyy_tarif_5_mesyatsev/">Хранение велосипеда "Семейный тариф" 5 месяцев</a>
        </div>

        <div class="product--article">арт. УТ-00001868</div>

        <div class="product--price-block half-m">
          <div class="price">
            3 150
            <span class="currency">руб.</span>
          </div>
        </div>

        <div class="text-center">
          <a data-id="246095" data-type="product" class="btn green-btn h33btn w142btn s20 buy-btn to-basket" href="#" data-not-added-text="Купить" data-added-text="В корзине">Подробнее</a>
        </div>

        <div class="product--credit-link">
          <a href="/bikes/khranenie_velosipeda_semeynyy_tarif_5_mesyatsev/">Кредит от 315 руб.</a>
        </div>

        <a data-id="246095" data-type="product" class="product--compare-link to-compare" data-do-not-add="0" data-remove-toggle="0" href="#"></a>
        <a data-id="246095" data-type="product" class="product--fav-link to-favorite" data-do-not-add="0" data-remove-toggle="0" href="#"></a>
        <a href="/bikes/khranenie_velosipeda_semeynyy_tarif_5_mesyatsev/" class="product--details-link js-show-product-details">+</a>
        <div class="product-details js-product-details">
          <span class="product-details--close js-hide-product-details"></span>
          <div class="product-details--inner js-product-details-data"></div>
        </div>
      </div>
      <div class="product product-dummy"></div>
      <div class="product product-dummy"></div>
      <div class="product product-dummy"></div>
      <div class="product product-dummy"></div>
    </div>
  </div>
</div>

<?php /*
<div class="light-gray-body mobile-white-body">
  <div class="wrapper">

    <?php foreach($types as $type) { ?>
      <?php if( $dataProvider = $dataProviderList->getDataProvider($type->id) ) { ?>

      <section class="bikes-category">
        <div class="bikes-category--header<?php if( !empty($tags[$type->id]) ) echo " with-tags" ?>">
          <div class="caption-half">
            <?php if( $image = $type->image ) { ?>
            <div class="bikes-category--pic">
              <img src="<?php echo $type->image?>" alt="" />
            </div>
            <?php } ?>
            <div class="bikes-category--caption">
              <?php echo $type->name;?>
            </div>
            <div class="bikes-category--link">
              <?php echo CHtml::link('Все модели', array('product/type', 'partition' => $type->section->partition->url, 'type' => $type->url))?>
            </div>
          </div>

          <?php if( !empty($tags[$type->id]) ) { ?>
          <div class="tags-half">
            <div class="inner">
              Популярные запросы:
              <?php foreach($tags[$type->id] as $tag) { ?>
                <a href="<?php echo $this->createUrl('product/tag', array('id' => $tag['id']))?>"><?php echo $tag['name']?></a>
              <?php } ?>
            </div>
          </div>
          <?php } ?>
        </div>


        <?php $this->widget('FListView', array(
          'id' => 'product_list',
          'itemsCssClass' => 'vitrine one-line js-vitrine-swiper',
          'pagerCssClass' => 'pager fr',
          'columnsCount' => 5,
          'productDummy' => '<div class="product product-dummy"></div>',
          'dataProvider' => $dataProvider,
          'itemView' => '_product_block',
          ));
        ?>
      </section>

      <?php } ?>
    <?php } ?>

  </div>
</div>
*/ ?>

<?php //$this->renderPartial('/_shop_features')?>

<?php //$this->renderPartial('/product/_seen')?>