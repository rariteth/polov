<?php
/**
 * @var IndexController $this
 * @var array $_data_
 */
?>
<div class="wrapper">
  <section class="homepage-actions">
    <div class="group">
      <a href="#" class="action top-left">
        <img src="/f/images/action-1.jpg" alt="" />
        <div class="action--inner">
          <div class="bb">Дисконтная карта</div>
          всем покупателям
        </div>
      </a>

      <a href="#" class="action bottom-left">
        <img src="/f/images/action-2.jpg" alt="" />
        <div class="action--inner">
          <div class="bb">Срочная доставка</div>
          заказа на дом
        </div>
      </a>
    </div>

    <a href="#" class="action right">
      <img src="/f/images/action-3.jpg" alt="" />
      <div class="action--inner">
        Новые
        <div class="bb">французские вина</div>
      </div>
    </a>
  </section>
</div>

<section class="selection homepage-selection">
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

<section class="selection-results">
  <div class="wrapper wide no-overflow">
    <div class="h1 bb text-center m60">Результаты подбора</div>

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

<div class="wrapper m40 not-small-mobile">
  <div class="text-wrapper">
    <h1 class="h1 thin text-center m35">Kupimvamvino &mdash; <span class="bb">сеть винных магазинов</span></h1>

    <div class="homepage--about">
      <img src="/i/illustration-1.jpg" alt="" class="homepage-about--pic" />
      <div class="homepage-about--text">
        На сайте представлена информация об ассортименте магазинов Kupimvamvino.<br>
        Он включает более 60 000 наименований.<br>
        Возможность купить доступные и элитные вина, шампанское, крепкий алкоголь, воду.
      </div>
    </div>

    <div class="homepage--about">
      <img src="/i/illustration-2.jpg" alt="" class="homepage-about--pic" />
      <div class="homepage-about--text">
        <div class="m20">
          Консультации опытного сомелье.<br>
          Гарантия подлинности: сертификаты на всю продукцию по запросу. Все материалы, размещенные на сайте, носят информационный характер<br>
          и не являются рекламой
        </div>
        <a href="#" class="homepage-about--more-btn">Подробнее о нас</a>
      </div>
    </div>
    <?php // echo $this->textBlockRegister('Текст на главной после ротатора') ?>
    <?php // в пизду сюда выносить, половина сломается, половина проебется ?>
  </div>
</div>

<section class="shop-features not-small-mobile m35">
  <div class="wrapper wide">
    <div class="shop-features-list">
      <div class="feature">
        <a href="#" class="feature--caption">
          <img src="/i/feature-1.svg" alt="" width="55" />
          <span>Официальные поставки</span>
        </a>
        <div class="feature--text">
          Мы работаем напрямую<br>
          с производителями<br>
          и международными ритейлерами,<br>
          которые следят за качеством<br>
          и сроками поставок
        </div>
        <a href="#" class="feature--more-btn"></a>
      </div>

      <div class="feature">
        <a href="#" class="feature--caption">
          <img src="/i/feature-2.svg" alt="" width="57" />
          <span>Гарантия качества</span>
        </a>
        <div class="feature--text">
          Ведем постоянную опись<br>
          и оценку нашего ассоритимента,<br>
          следим за обзорами и рейтингами,<br>
          даже за качеством урожая<br>
          винограда в регионах
        </div>
        <a href="#" class="feature--more-btn"></a>
      </div>

      <div class="feature">
        <a href="#" class="feature--caption">
          <img src="/i/feature-3.svg" alt="" width="43" />
          <span>Скидочная система</span>
        </a>
        <div class="feature--text">
          Ценим наших постоянных клиентов<br>
          и предлагаем им специальные<br>
          условия покупки, поздравляем<br>
          их с днём рождения<br>
          и всячески дружим
        </div>
        <a href="#" class="feature--more-btn"></a>
      </div>

      <div class="feature">
        <a href="#" class="feature--caption">
          <img src="/i/feature-4.svg" alt="" width="44" />
          <span>Консультация сомелье</span>
        </a>
        <div class="feature--text">
          Наши специалисты открыты для<br>
          общения. Закажите обратный<br>
          звонок. Вам расскажут<br>
          о специфике нужного напитка,<br>
          его вкусе и сочетании с блюдами
        </div>
        <a href="#" class="feature--more-btn"></a>
      </div>

      <?php // echo $this->textBlockRegister('Текст на главной') ?>
      <?php // в пизду сюда выносить, половина сломается, половина проебется ?>
    </div>
  </div>
</section>

<div class="wrapper text-center">
  <div class="h1 thin m15">Хиты <span class="bb">продаж</span></div>
</div>

<?php if($this->beginCache('index/showcase', array('duration' => 300))) { ?>
  <?php $this->renderPartial('_showcase', array('showcase' => $this->getShowCase())); ?>
<?php $this->endCache(); } ?>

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