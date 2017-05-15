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

  <div class="group caption-group m20">
    <h1 class="h1 light">Вино</h1>
    <span class="caption-amount">Найдено 600 000 товаров</span>
    <a href="" class="caption-link">Смотреть все</a>
  </div>

  <div class="text-container text-wrapper left-aligned line-height-big m20">
    <p>
    <span class="medium">Белое полусухое вино "Фронтера" Совиньон Блан наделено восхитительным вкусом и ароматом</span>, который обязательно понравится даже знатоку вин и Вы будете заказывать его снова и снова.
    </p>
  </div>
</div>

<section class="selection">
  <div class="wrapper">
    <div class="selection--popular popular-vitrine">
      <a href="#" class="product">
        <div class="product--rating">
          <div class="star"></div>
          <div class="star"></div>
          <div class="star"></div>
          <div class="star"></div>
          <div class="star"></div>
        </div>
        <div class="product--heading">Популярное</div>
        <div class="product--image">
          <img src="/f/images/product.jpg" alt="" />
        </div>
        <div class="product--name">
          Вино Castro Ventosa, "El Castro de Valtuille" Joven, Bierzo DO, 2015
        </div>
        <div class="product--price">
          <div class="product-price--label">
            Цена
          </div>
          <div class="group">
            <div class="old-price">500 000</div>
            <div class="price">265 855</div>
          </div>
          <div class="product-price--currency">
            руб.
          </div>
        </div>
      </a>
    </div>

    <div class="selection--inner">
      <div class="selection--caption h1 thin">
        Быстрый <span class="bb">подбор</span>
      </div>
      <div class="selection--text">
        В нашем ассортименте более 60 000 наименований. Все товары разделены по различным характеристикам для того, чтобы&nbsp;Вы быстро могли найти то, что Вас интересует.
      </div>
      <form class="selection--form" action="/" method="post">
        <div class="selection-form--row double-row">
          <div class="selection-form--group">
            <div class="selection-form--label">Вид напитка</div>
            <div class="selection-form--field">
              <div class="select-container">
                <select>
                  <option>Вино</option>
                  <option>Водка</option>
                </select>
              </div>
            </div>
          </div>

          <div class="selection-form--group color-group">
            <div class="selection-form--label">Цвет</div>
            <div class="selection-form--field js-colors-group">
              <label class="wine-color color-1 js-checkbox js-wine-checkbox" data-color="Красный">
                <input type="checkbox" />
              </label>
              <label class="wine-color color-2 js-checkbox js-wine-checkbox" data-color="Розовый">
                <input type="checkbox" />
              </label>
              <label class="wine-color color-3 js-checkbox js-wine-checkbox" data-color="Белый">
                <input type="checkbox" />
              </label>
              <div class="wine-color-text js-color-text"></div>
            </div>
          </div>
        </div>

        <div class="selection-form--row">
          <div class="selection-form--label">Содержание сахара</div>
          <div class="selection-form--field">
            <div class="not-small-mobile">
              <label class="selection-check-item js-checkbox">Сухое <input type="checkbox" /></label>
              <label class="selection-check-item js-checkbox">Полусухое <input type="checkbox" /></label>
              <label class="selection-check-item js-checkbox">Полусладкое <input type="checkbox" /></label>
              <label class="selection-check-item js-checkbox">Сладкое <input type="checkbox" /></label>
            </div>
            <div class="select-container only-small-mobile">
              <select>
                <option>Сухое</option>
                <option>Полусухое</option>
                <option>Полусладкое</option>
                <option>Сладкое</option>
              </select>
            </div>
          </div>
        </div>

        <div class="selection-form--row">
          <div class="selection-form--label">Цена</div>
          <div class="selection-form--field">
            <div class="not-small-mobile">
              <label class="selection-check-item js-checkbox">500 - 1 000 руб. <input type="checkbox" /></label>
              <label class="selection-check-item js-checkbox">1 000 - 1 500 руб. <input type="checkbox" /></label>
              <label class="selection-check-item js-checkbox">1 500 - 3 000 руб. <input type="checkbox" /></label>
              <label class="selection-check-item js-checkbox">3 000 - 5 000 руб. <input type="checkbox" /></label>
              <label class="selection-check-item js-checkbox">5 000 - 15 000 руб. <input type="checkbox" /></label>
              <label class="selection-check-item js-checkbox">15 000 - 30 000 руб. <input type="checkbox" /></label>
              <label class="selection-check-item js-checkbox">30 000 - 50 000 руб. <input type="checkbox" /></label>
            </div>
            <div class="select-container only-small-mobile">
              <select>
                <option>500 - 1 000 руб.</option>
                <option>1 000 - 1 500 руб.</option>
                <option>1 500 - 3 000 руб.</option>
                <option>3 000 - 5 000 руб.</option>
                <option>5 000 - 15 000 руб.</option>
                <option>15 000 - 30 000 руб.</option>
                <option>30 000 - 50 000 руб.</option>
              </select>
            </div>
          </div>
        </div>

        <div class="selection-form--submit">
          <button type="submit" class="select-btn">Подобрать</button>
          <a href="#" class="selection-form--more">Больше фильтров</a>
        </div>
      </form>
    </div>
  </div>
</section>

<div class="wrapper wide">
  <div class="h1 bb text-center m20">Результаты подбора</div>
</div>
<div class="selection-results-wrapper">
  <section class="selection-results">
    <div class="wrapper wide">
      <div class="catalogue-tags">
        <a href="#" class="tag">Популярные</a>
        <a href="#" class="tag">Бордо</a>
        <a href="#" class="tag">Подходят к мясу</a>
        <a href="#" class="tag">С необычным вкусом</a>
        <a href="#" class="tag">Терпкие вина</a>
        <a href="#" class="tag">Для коктейлей</a>
        <a href="#" class="tag">Лучший подарок</a>
        <a href="#" class="tag">С высоким рейтингом 90+</a>
      </div>
    </div>
    <div class="wrapper wide no-overflow">
      <div class="catalogue-sorting">
        <div class="catalogue-sorting--item">
          <div class="sort-label">Сортировка</div>
          <select>
            <option>Не важно</option>
            <option>Важно</option>
          </select>
        </div>

        <div class="catalogue-sorting--item">
          <div class="sort-label">Показывать по</div>
          <select>
            <option>90</option>
            <option>60</option>
          </select>
        </div>

        <div class="catalogue-sorting--item">
          <div class="sort-label">Отображение</div>
          <a data-list-id="product_list" id="tablet" class="catalogue-view-icon tile-view is-active" href="#"></a>
          <a data-list-id="product_list" id="line" class="catalogue-view-icon line-view" href="#"></a>
        </div>
      </div>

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
            <div class="product-price--currency">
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
            <div class="product-price--currency">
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
            <div class="product-price--currency">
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
            <div class="product-price--currency">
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
            <div class="product-price--currency">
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
            <div class="product-price--currency">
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

      <div class="text-center">
        <a href="#" class="btn h50btn p15btn beige-bordered-btn s18 light">Посмотреть все</a>
      </div>
    </div>
  </section>
</div>

<div class="wrapper wide no-overflow">
  <div class="h1 thin text-center m30">Лучшие <span class="bb">подборки</span></div>

  <div class="group m30">
    <div class="l-main s14">
      <p>
        Предлагаем ознакомиться с нашими подборками.
      </p>
      <p>
        Здесь всё самое востребованное: наборы для коктейлей, встреч с друзьями, для мужскй компании и многое другое.
      </p>
    </div>

    <div class="r-main s18">
      <p>
        Если у Вас возникли вопросы, задайте их нашему сомелье.
      </p>
      <p>
        Закажите звонок в удобное для Вас время: 8 800 684-80-80
      </p>
    </div>
  </div>

  <div class="categories-vitrine">
    <a href="#" class="category">
      <div class="category--image" style="background-image: url(/f/images/cat-1.jpg)"></div>
      <div class="category--name">
        <span>Для коктейлей</span>
      </div>
    </a>

    <a href="#" class="category">
      <div class="category--image" style="background-image: url(/f/images/cat-2.jpg)"></div>
      <div class="category--name">
        <span>Для вечеринки</span>
      </div>
    </a>

    <a href="#" class="category">
      <div class="category--image" style="background-image: url(/f/images/cat-3.jpg)"></div>
      <div class="category--name">
        <span>Восемнадцатилетний виски</span>
      </div>
    </a>

    <a href="#" class="category">
      <div class="category--image" style="background-image: url(/f/images/cat-4.jpg)"></div>
      <div class="category--name">
        <span>Бордо</span>
      </div>
    </a>

    <a href="#" class="category">
      <div class="category--image" style="background-image: url(/f/images/cat-5.jpg)"></div>
      <div class="category--name">
        <span>С рейтингом критиков 90+</span>
      </div>
    </a>

    <a href="#" class="category">
      <div class="category--image" style="background-image: url(/f/images/cat-6.jpg)"></div>
      <div class="category--name">
        <span>Вермут</span>
      </div>
    </a>

    <a href="#" class="category">
      <div class="category--image" style="background-image: url(/f/images/cat-7.jpg)"></div>
      <div class="category--name">
        <span>Бурбон</span>
      </div>
    </a>

    <a href="#" class="category">
      <div class="category--image" style="background-image: url(/f/images/cat-8.jpg)"></div>
      <div class="category--name">
        <span>Десертное вино</span>
      </div>
    </a>

    <a href="#" class="category">
      <div class="category--image" style="background-image: url(/f/images/cat-9.jpg)"></div>
      <div class="category--name">
        <span>К мясу</span>
      </div>
    </a>

    <a href="#" class="category">
      <div class="category--image" style="background-image: url(/f/images/cat-10.jpg)"></div>
      <div class="category--name">
        <span>С нотами ванили</span>
      </div>
    </a>

    <a href="#" class="category">
      <div class="category--image" style="background-image: url(/f/images/cat-11.jpg)"></div>
      <div class="category--name">
        <span>Красные французские вина</span>
      </div>
    </a>

    <a href="#" class="category">
      <div class="category--image" style="background-image: url(/f/images/cat-12.jpg)"></div>
      <div class="category--name">
        <span>Шотландский виски</span>
      </div>
    </a>
  </div>
</div>

<div class="wrapper wide m30">
  <div class="h1 thin text-center m40">Детальный <span class="bb">подбор</span></div>

  <div class="detail-selection">
    <div class="detail-selection--group wine-color-group">
      <div class="group--caption">Цвет</div>
      <ul>
        <li class="wine-color-red"><a href="">Красное <span class="counter">655</span></a></li>
        <li class="wine-color-pink"><a href="">Розовое <span class="counter">65</span></a></li>
        <li class="wine-color-white"><a href="">Белое <span class="counter">10 000</span></a></li>
      </ul>
    </div>

    <div class="detail-selection--group">
      <div class="group--caption">Содержание сахара</div>
      <ul>
        <li><a href="">Сухое <span class="counter">10 000</span></a></li>
        <li><a href="">Полусухое <span class="counter">145</span></a></li>
        <li><a href="">Полусладкое <span class="counter">18</span></a></li>
        <li><a href="">Сладкое <span class="counter">180</span></a></li>
      </ul>
    </div>

    <div class="detail-selection--group">
      <div class="group--caption">Цена</div>
      <ul>
        <li><a href="">500 - 1 000 руб. <span class="counter">145</span></a></li>
        <li><a href="">1 000 - 1 500 руб. <span class="counter">190</span></a></li>
        <li><a href="">1 500 - 3 000 руб. <span class="counter">145</span></a></li>
        <li><a href="">3 000 - 5 000 руб. <span class="counter">120</span></a></li>
        <li><a href="">5 000 - 15 000 руб. <span class="counter">160</span></a></li>
        <li><a href="">15 000 - 30 000 руб. <span class="counter">690</span></a></li>
        <li><a href="">30 000 и выше <span class="counter">12 000</span></a></li>
      </ul>
    </div>

    <div class="detail-selection--group">
      <div class="group--caption">По событиям</div>
      <ul>
        <li><a href="">Вино в подарок <span class="counter">190</span></a></li>
        <li><a href="">Для шумных вечеринок <span class="counter">190</span></a></li>
        <li><a href="">На природе <span class="counter">190</span></a></li>
        <li><a href="">Для двоих <span class="counter">190</span></a></li>
      </ul>
    </div>

    <div class="detail-selection--group countries-group">
      <div class="group--caption">Страны</div>
      <ul>
        <li class="flag-au"><a href="">Австралия <span class="counter">1441</span></a></li>
        <li class="flag-de"><a href="">Германия <span class="counter">655</span></a></li>
        <li class="flag-ge"><a href="">Грузия <span class="counter">420</span></a></li>
        <li class="flag-es"><a href="">Испания <span class="counter">4080</span></a></li>
        <li class="flag-it"><a href="">Италия <span class="counter">16848</span></a></li>
        <li class="all"><a href="">Все страны</a></li>
      </ul>
    </div>

    <div class="detail-selection--group">
      <div class="group--caption">Популярное вино</div>
      <ul>
        <li><a href="">Кьянти <span class="counter">190</span></a></li>
        <li><a href="">Бордо <span class="counter">190</span></a></li>
        <li><a href="">Просекко <span class="counter">190</span></a></li>
        <li><a href="">ВСЕ <span class="counter">4080</span></a></li>
      </ul>
      <ul>
        <li><a href="">Вино в подарочной коробке <span class="counter">190</span></a></li>
        <li><a href="">Винные наборы <span class="counter">190</span></a></li>
      </ul>
    </div>
  </div>

  <hr class="gray"></div>
</div>

<div class="wrapper text-center">
  <div class="h1 thin m15">Хиты <span class="bb">продаж</span></div>
</div>

<?php /* if($this->beginCache('index/showcase', array('duration' => 300))) { ?>
  <?php $this->renderPartial('_showcase', array('showcase' => $this->getShowCase())); ?>
<?php $this->endCache(); } */ ?>