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

<div class="wrapper wide">
  <?php $this->renderPartial('/_breadcrumbs');?>
</div>

<script type="text/javascript" src="//yastatic.net/share2/share.js" charset="utf-8"></script>

<div class="product-card">
  <div class="wrapper wide">

    <?php ViewHelper::header($model->getHeader(), 'h1', array('class' => 'h1 light m10'))?>

    <div class="product-card--main">
      <div class="product-card--first-column js-mobile-spoiler is-collapsed">
        <div class="js-mobile-spoiler-anchor only-mobile">Характеристики</div>

        <div class="js-mobile-spoiler-body">
          <div class="product-card--sort">
            "Эль Кастро де Вальтуилле" Ховен, 2015
          </div>

          <div class="product-card--params">
            <dl class="param">
              <dt class="product--param-name">Рейтинги критиков</dt>
              <dd class="product--param-value">
                <div class="product--tags">
                  <a href="" class="tag js-ajax-overlay">BA-100 87</a>
                  <a href="" class="tag js-ajax-overlay">ST 92</a>
                  <a href="" class="tag js-ajax-overlay">RP 90</a>
                  <a href="" class="tag js-ajax-overlay">Ещё</a>
                </div>
              </dd>
            </dl>
            <dl class="param">
              <dt class="product--param-name">Рейтинги критиков</dt>
              <dd class="product--param-value">
                <div class="product--rating">9.6</div>
              </dd>
            </dl>
            <dl class="param">
              <dt class="product--param-name">Вино:</dt>
              <dd class="product--param-value">
                <a href="#">Красное, Сухое</a>
              </dd>
            </dl>
            <dl class="param">
              <dt class="product--param-name">Регион:</dt>
              <dd class="product--param-value">
                <a href="#">Франция. Бургундия, Шабли</a>
              </dd>
            </dl>
            <dl class="param">
              <dt class="product--param-name">Производитель:</dt>
              <dd class="product--param-value">
                <a href="#">Domaine du Chardannay</a>
              </dd>
            </dl>
            <dl class="param">
              <dt class="product--param-name">Бренд:</dt>
              <dd class="product--param-value">
                <a href="#">Aine</a>
              </dd>
            </dl>
            <dl class="param">
              <dt class="product--param-name">Крепость:</dt>
              <dd class="product--param-value">
                <a href="#">14%</a>
              </dd>
            </dl>
            <dl class="param">
              <dt class="product--param-name">Сорт винограда:</dt>
              <dd class="product--param-value">
                <a href="#">Гренаш/Гарнача: 60%, Сира: 40%</a>
              </dd>
            </dl>
            <dl class="param">
              <dt class="product--param-name">Глубина цвета:</dt>
              <dd class="product--param-value">
                <a href="#">темное</a>
              </dd>
            </dl>
            <dl class="param">
              <dt class="product--param-name">Температура сервировки:</dt>
              <dd class="product--param-value">
                <a href="#">17-19 &deg;C</a>
              </dd>
            </dl>
            <dl class="param">
              <dt class="product--param-name">Тело/насыщенность:</dt>
              <dd class="product--param-value">
                <a href="#">полнотелое</a>
              </dd>
            </dl>
            <dl class="param">
              <dt class="product--param-name">Вкус:</dt>
              <dd class="product--param-value">
                <a href="#">фруктовый</a>
                <a href="#">сочный</a>
                <a href="#">специи\пряности</a>
                <a href="#">округлый</a>
                <a href="#">богатый</a>
                <a href="#">долгий\продолжительный</a>
                <a href="#">изысканный\элегантный</a>
                <a href="#">стойкий</a>
              </dd>
            </dl>
            <dl class="param">
              <dt class="product--param-name">Подходит к:</dt>
              <dd class="product--param-value">
                <a href="#">дичь</a>
                <a href="#">утка</a>
                <a href="#">грибы</a>
                <a href="#">крольчатина</a>
              </dd>
            </dl>
            <dl class="param socials-row not-mobile">
              <dt class="product--param-name">Поделиться:</dt>
              <dd class="product--param-value">
                <div class="share-block">
                  <div class="ya-share2"
                       data-bare="true"
                       data-services="vkontakte,facebook,odnoklassniki,twitter,gplus"
                       data-title="<?php echo CHtml::encode($model->getHeader())?>"
                       data-image="<?php echo ($image = $model->getImage()) ? $image->getAbsolutePath() : ''?>"
                       data-description="<?php echo CHtml::encode(strip_tags($model->notice))?>">
                  </div>
                </div>
              </dd>
            </dl>
          </div>
        </div>
      </div>

      <div class="product-card--second-column">
        <?php if( $image = $model->getImage() ) { ?>
          <a href="<?php echo $image?>" class="js-zoom">
            <img src="<?php echo $image->big?>" alt="<?php echo $model->getHeader()?>" class="animate-image" />
          </a>
        <?php } ?>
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
              <div cpass="product-price--currency">
                руб.
              </div>
            </div>
            <div class="product-card--bonuses">
              +660 бонусов <a href="#" class="product-card--hint js-ajax-overlay"></a>
            </div>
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
            <?php if( $model->dump ) {?>
              <?php echo $this->basket->ui->buttonAdd($model, array('Купить', 'В корзине'), array('class' => 'product-card--buy-btn', 'href' => $this->createUrl('order/firstStep')))?>
              <?php echo $this->basket->ui->buttonFastOrder($model, 'Купить в 1 клик', array('class' => 'product-card--fast-order-link'), array(
                'url' => $model->getUrl(),
                'price' => PriceHelper::price($model->getPrice(), ' <span class="currency">руб.</span>'),
                'img' => $model->getImage()->pre,
                'name' => $model->name
              ))?>
            <?php } else {?>
              <a class="product-card--buy-btn">Нет в наличии</a>
            <?php }?>
          </div>
        </div>

        <div class="product-card--features">
          <a href="#" class="feature feature-delivery">Срочная доставка</a>
          <a href="#" class="feature feature-card">Оплата банковской картой</a>
          <a href="#" class="feature feature-rst">Сертифицированная продукция</a>
          <a href="#" class="feature feature-discount">Программа лояльности</a>
        </div>

        <div class="product-card--availability">
          <a href="#" class="product-card--shop is-avail">
            м. Ленинский пр-т &mdash; в наличии
          </a>

          <a href="#" class="product-card--shop not-avail">
            м. Савеловская &mdash; под заказ
          </a>
        </div>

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

        <div class="product-card--choice-block js-choice-block js-mobile-spoiler">
          <div class="product-choice-block--label js-mobile-spoiler-anchor">Объем</div>
          <div class="product--choice-param js-mobile-spoiler-body">
            <label class="item js-radio">
              <div class="inner">
                375 мл
                <span>5 000 руб.</span>
                <input type="radio" name="product-<?php echo $model->id?>-volume" />
              </div>
            </label>
            <label class="item js-radio">
              <div class="inner">
                500 мл
                <span>15 000 руб.</span>
                <input type="radio" name="product-<?php echo $model->id?>-volume" />
              </div>
            </label>
            <label class="item js-radio">
              <div class="inner">
                750 мл
                <span>1 530 000 руб.</span>
                <input type="radio" checked name="product-<?php echo $model->id?>-volume" />
              </div>
            </label>
            <label class="item js-radio">
              <div class="inner">
                15 000 мл
                <span>5 000 руб.</span>
                <input type="radio" name="product-<?php echo $model->id?>-volume" />
              </div>
            </label>
            <span class="product-choice-block--toggle js-toggle-choice-block">Все объемы</span>
          </div>
        </div>

        <div class="product-card--choice-block js-choice-block js-mobile-spoiler">
          <div class="product-choice-block--label js-mobile-spoiler-anchor">Винтаж</div>
          <div class="product--choice-param js-mobile-spoiler-body">
            <label class="item js-radio">
              <div class="inner">
                1986
                <span>5 000 руб.</span>
                <input type="radio" name="product-<?php echo $model->id?>-vintage" />
              </div>
            </label>
            <label class="item js-radio">
              <div class="inner">
                2006
                <span>15 000 руб.</span>
                <input type="radio" name="product-<?php echo $model->id?>-vintage" />
              </div>
            </label>
            <label class="item js-radio">
              <div class="inner">
                2010
                <span>25 000 руб.</span>
                <input type="radio" checked name="product-<?php echo $model->id?>-vintage" />
              </div>
            </label>
            <label class="item js-radio">
              <div class="inner">
                2011
                <span>35 000 руб.</span>
                <input type="radio" name="product-<?php echo $model->id?>-vintage" />
              </div>
            </label>
            <span class="product-choice-block--toggle js-toggle-choice-block">Все винтажи</span>
          </div>
        </div>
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

    <div class="responses-section js-mobile-spoiler is-collapsed">
      <div class="js-mobile-spoiler-anchor only-mobile">Отзывы</div>

      <div class="responses-section--body js-mobile-spoiler-body">
        <div class="responses-section--caption h2 bb uppercase m10">Отзывы о покупке Paul Jaboulet Aine, "Parallele 45" Rouge, Cotes du Rhone, 2013</div>

        <div class="responses-section--rating">9.6</div>
        <div class="responses-section--intro">
          <p>Оставляй отзывы и копи бонусные баллы, которыми можно расплачиваться за покупку. Каждый отзыв равен 50 баллам, то есть 50 рублям!</p>
          <p>Каждый отзыв проходит модерацию. Нам нужны качественные отзывы. Дополнительные 50 бонусов начисляем за качество отзывов.</p>
        </div>
        <div class="responses-section--list">
          <div class="response">
            <div class="response--name">
              Елена
            </div>
            <div class="response--rating">
              <span class="response-rating--value">10</span>
              <span class="response-rating--star"></span>
              <span class="response-rating--star"></span>
              <span class="response-rating--star"></span>
              <span class="response-rating--star"></span>
              <span class="response-rating--star"></span>
              <span class="response-rating--star"></span>
              <span class="response-rating--star"></span>
              <span class="response-rating--star"></span>
              <span class="response-rating--star"></span>
              <span class="response-rating--star"></span>
            </div>
            <div class="response--text">
              Очень приятное, мягкое вино
            </div>
            <time dateime="2017-02-15" class="response--date">15.02.2017</time>
          </div>

          <div class="response">
            <div class="response--name">
              Антон
            </div>
            <div class="response--rating">
              <span class="response-rating--value">10</span>
              <span class="response-rating--star"></span>
              <span class="response-rating--star"></span>
              <span class="response-rating--star"></span>
              <span class="response-rating--star"></span>
              <span class="response-rating--star"></span>
              <span class="response-rating--star"></span>
              <span class="response-rating--star"></span>
              <span class="response-rating--star"></span>
              <span class="response-rating--star"></span>
              <span class="response-rating--star"></span>
            </div>
            <div class="response--text">
              Просто потрясающее вино. Одно из лучших в своем ценовом сегменте.
            </div>
            <time dateime="2017-02-15" class="response--date">15.02.2017</time>
          </div>

          <div class="response">
            <div class="response--name">
              Елена
            </div>
            <div class="response--rating">
              <span class="response-rating--value">10</span>
              <span class="response-rating--star"></span>
              <span class="response-rating--star"></span>
              <span class="response-rating--star"></span>
              <span class="response-rating--star"></span>
              <span class="response-rating--star"></span>
              <span class="response-rating--star"></span>
              <span class="response-rating--star"></span>
              <span class="response-rating--star"></span>
              <span class="response-rating--star"></span>
              <span class="response-rating--star"></span>
            </div>
            <div class="response--text">
              Очень приятное, мягкое вино
            </div>
            <time dateime="2017-02-15" class="response--date">15.02.2017</time>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="wrapper wide producer-double-section">
    <div class="recommend-section">
      <div class="h2 bb uppercase m10 text-center">Так же рекомендуем</div>

      <div class="text-center m20">
        <div class="select-container">
          <select>
            <option>Бокалы</option>
            <option>Кружки</option>
          </select>
        </div>
      </div>

      <div class="vitrine-wrapper">
        <div class="vitrine tile-view short-vitrine">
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
              <a data-id="1" data-type="product" class="product--buy-btn to-basket" href="#" data-not-added-text="В корзину" data-added-text="В корзине">В корзину</a>    <a data-id="1" data-type="product" class="product--fav-btn to-favorite" data-do-not-add="0" data-remove-toggle="0" data-not-added-text="" data-added-text="" href="#"></a>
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
              <div cpass="product-price--currency">
                руб.
              </div>
            </div>
            <div class="product--buttons">
              <a data-id="1" data-type="product" class="product--buy-btn to-basket" href="#" data-not-added-text="В корзину" data-added-text="В корзине">В корзину</a>    <a data-id="1" data-type="product" class="product--fav-btn to-favorite" data-do-not-add="0" data-remove-toggle="0" data-not-added-text="" data-added-text="" href="#"></a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="producer-section js-mobile-spoiler is-collapsed">
      <div class="h1 thin uppercase m25 text-center js-mobile-spoiler-anchor">О производителе</div>
      <div class="text-container js-mobile-spoiler-body">
        <p>
          Элегантное красное вино "Parallele 45" Rouge получило свое название благодаря 45-й параллели, которая проходит менее чем в двух километрах на север от погребов винного дома Поль Жабуле Эне. В деревне Пон-де-Изер установлен памятник, символизирующий 45 параллель, с надписью "Юг начинается здесь". Вино "Параллель 45" Руж представляет собой бленд сортов Гренаш и Сира с виноградных лоз возрастом около 25 лет. Виноград получен с виноградников Кот дю Рон, поэтому вино является чистым выражением этого терруара. Почвы этого региона состоят из гальки, известняка и глины. После сбора отсортированный виноград винифицируют в стальных чанах в течение 3-4 недель с целью извлечения из ягод элегантного аромата. Вино выдерживают от 3 месяцев до полугода, а затем разливают в бутылки.<br>
          Известный винный эксперт — издание "Wine Spectator" — назвал вино "Параллель 45" Руж одним из лучших в Кот дю Рон, вкусным, настоящей находкой! Винтаж 2013 года можно пить уже сейчас или хранить до 2017 года.
        </p>
        <p>
          В 1834 году Антуан Жабуле начал работать на землях в Долине Роны, тем самым связав судьбу своей семьи с судьбой этого плодородного терруара. Результатом упорного труда и страсти к виноделию стали вина исключительного качества, которые приобрели большую популярность при его сыновьях — Поле и Анри. Именем первого была названа семейная компания, которая с тех пор передавалась из поколения в поколение. В 2006 году компания Жабуле была приобретена семьей Фрей, которые являются давними виноделами Шампани и владельцами Chateau La Lagune в Бордо. Тем не менее, в компании продолжает работать представитель семейного клана Жабуле — Фредерик.<br>
          Сегодня компания Поль Жабуле Эне владеет сотней гектаров виноградников, засаженных в основном сорокалетними лозами.
        </p>
      </div>
    </div>
  </div>

  <div class="js-mobile-spoiler is-collapsed">
    <div class="wrapper text-center">
      <div class="h1 m15 bb js-mobile-spoiler-anchor">Аналоги</div>
    </div>

    <div class="vitrine-tabs js-tabs js-mobile-spoiler-body">
      <ul class="tabs-nav">
        <li><a href="#tab-1">Регион Бордо</a></li>
        <li><a href="#tab-2">Сорт винограда - Совиньон</a></li>
        <li><a href="#tab-3">Производитель Ciarli</a></li>
      </ul>

      <div class="tabs-content no-overflow">
        <div class="tabs-panel" id="tab-1">
          <div class="wrapper wide">
            <div class="vitrine tile-view">
              <div class="product">
                <div class="product--rating">9.6</div>

                <div class="product--article">PJkk98</div>

                <a href="/rapitala_grillo_sicilia_igt_20151/" class="product--image">
                        <img src="/f/product/pre_product_4.jpg" alt="" rapitala"="" grillo,="" sicilia="" igt,="" 2015"="">
                    </a>

                <div class="product--name">
                  <a href="/rapitala_grillo_sicilia_igt_20151/">"Rapitala" Grillo, Sicilia IGT, 2015</a>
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
                          <div class="price">1 000</div>
                  </div>
                  <div cpass="product-price--currency">
                    руб.
                  </div>
                </div>

                <div class="product--buttons">
                  <a data-id="4" data-type="product" class="product--buy-btn to-basket" href="#" data-not-added-text="В корзину" data-added-text="В корзине">В корзину</a>    <a data-id="4" data-type="product" class="product--fav-btn to-favorite" data-do-not-add="0" data-remove-toggle="0" data-not-added-text="" data-added-text="" href="#"></a>  </div>

                <div class="product--tags">
                  <a href="" class="tag js-ajax-overlay">BA-100 87</a>
                  <a href="" class="tag js-ajax-overlay">ST 92</a>
                  <a href="" class="tag js-ajax-overlay">RP 90</a>
                  <a href="" class="tag js-ajax-overlay">Ещё</a>
                </div>
              </div> <div class="product">
                <div class="product--rating">9.6</div>

                <div class="product--article">PUG78901</div>

                <a href="/vino_castro_ventosa_el_castro_de_valtuille_joven_bierzo_do_20152/" class="product--image">
                        <img src="/f/product/pre_product_1_205.jpg" alt="Вино Castro Ventosa, " el="" castro="" de="" valtuille"="" joven,="" bierzo="" do,="" 2015"="">
                    </a>

                <div class="product--name">
                  <a href="/vino_castro_ventosa_el_castro_de_valtuille_joven_bierzo_do_20152/">Вино Castro Ventosa, "El Castro de Valtuille" Joven, Bierzo DO, 2015</a>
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
                          <div class="price">265 855</div>
                  </div>
                  <div cpass="product-price--currency">
                    руб.
                  </div>
                </div>

                <div class="product--buttons">
                  <a data-id="6" data-type="product" class="product--buy-btn to-basket" href="#" data-not-added-text="В корзину" data-added-text="В корзине">В корзину</a>    <a data-id="6" data-type="product" class="product--fav-btn to-favorite" data-do-not-add="0" data-remove-toggle="0" data-not-added-text="" data-added-text="" href="#"></a>  </div>

                <div class="product--tags">
                  <a href="" class="tag js-ajax-overlay">BA-100 87</a>
                  <a href="" class="tag js-ajax-overlay">ST 92</a>
                  <a href="" class="tag js-ajax-overlay">RP 90</a>
                  <a href="" class="tag js-ajax-overlay">Ещё</a>
                </div>
              </div> <div class="product">
                <div class="product--rating">9.6</div>

                <div class="product--article">56nutyBNV</div>

                <a href="/feudi_di_san_marzano_sessantanni_primitivo_di_manduria_20133/" class="product--image">
                        <img src="/f/product/pre_product_7.jpg" alt="Feudi di San Marzano, " sessantanni"="" primitivo="" di="" manduria,="" 2013"="">
                    </a>

                <div class="product--name">
                  <a href="/feudi_di_san_marzano_sessantanni_primitivo_di_manduria_20133/">Feudi di San Marzano, "Sessantanni" Primitivo di Manduria, 2013</a>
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
                          <div class="price">20 000</div>
                  </div>
                  <div cpass="product-price--currency">
                    руб.
                  </div>
                </div>

                <div class="product--buttons">
                  <a data-id="8" data-type="product" class="product--buy-btn to-basket" href="#" data-not-added-text="В корзину" data-added-text="В корзине">В корзину</a>    <a data-id="8" data-type="product" class="product--fav-btn to-favorite" data-do-not-add="0" data-remove-toggle="0" data-not-added-text="" data-added-text="" href="#"></a>  </div>

                <div class="product--tags">
                  <a href="" class="tag js-ajax-overlay">BA-100 87</a>
                  <a href="" class="tag js-ajax-overlay">ST 92</a>
                  <a href="" class="tag js-ajax-overlay">RP 90</a>
                  <a href="" class="tag js-ajax-overlay">Ещё</a>
                </div>
              </div> <div class="product">
                <div class="product--rating">9.6</div>

                <div class="product--article">PJkk96</div>

                <a href="/rapitala_grillo_sicilia_igt_20156/" class="product--image">
                        <img src="/f/product/pre_product_9.jpg" alt="" rapitala"="" grillo,="" sicilia="" igt,="" 2015"="">
                    </a>

                <div class="product--name">
                  <a href="/rapitala_grillo_sicilia_igt_20156/">"Rapitala" Grillo, Sicilia IGT, 2015</a>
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
                          <div class="price">1 000</div>
                  </div>
                  <div cpass="product-price--currency">
                    руб.
                  </div>
                </div>

                <div class="product--buttons">
                  <a data-id="10" data-type="product" class="product--buy-btn to-basket" href="#" data-not-added-text="В корзину" data-added-text="В корзине">В корзину</a>    <a data-id="10" data-type="product" class="product--fav-btn to-favorite" data-do-not-add="0" data-remove-toggle="0" data-not-added-text="" data-added-text="" href="#"></a>  </div>

                <div class="product--tags">
                  <a href="" class="tag js-ajax-overlay">BA-100 87</a>
                  <a href="" class="tag js-ajax-overlay">ST 92</a>
                  <a href="" class="tag js-ajax-overlay">RP 90</a>
                  <a href="" class="tag js-ajax-overlay">Ещё</a>
                </div>
              </div> <div class="product">
                <div class="product--rating">9.6</div>

                <div class="product--article">nbYf6791</div>

                <a href="/kona_big_wave_golden_ale_355_ml2/" class="product--image">
                        <img src="/f/product/pre_product_10.jpg" alt="Kona, " big="" wave"="" golden="" ale,="" 355="" мл"="">
                    </a>

                <div class="product--name">
                  <a href="/kona_big_wave_golden_ale_355_ml2/">Kona, "Big Wave" Golden Ale, 355 мл</a>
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
                            <div class="old-price">2 000</div>
                          <div class="price">1 000</div>
                  </div>
                  <div cpass="product-price--currency">
                    руб.
                  </div>
                </div>

                <div class="product--buttons">
                  <a data-id="11" data-type="product" class="product--buy-btn to-basket" href="#" data-not-added-text="В корзину" data-added-text="В корзине">В корзину</a>    <a data-id="11" data-type="product" class="product--fav-btn to-favorite" data-do-not-add="0" data-remove-toggle="0" data-not-added-text="" data-added-text="" href="#"></a>  </div>

                <div class="product--tags">
                  <a href="" class="tag js-ajax-overlay">BA-100 87</a>
                  <a href="" class="tag js-ajax-overlay">ST 92</a>
                  <a href="" class="tag js-ajax-overlay">RP 90</a>
                  <a href="" class="tag js-ajax-overlay">Ещё</a>
                </div>
              </div> <div class="product">
                <div class="product--rating">9.6</div>

                <div class="product--article">34HJY_9</div>

                <a href="/rapitala_grillo_sicilia_igt_2015/" class="product--image">
                        <img src="/f/product/pre_product_3.jpg" alt="" rapitala"="" grillo,="" sicilia="" igt,="" 2015"="">
                    </a>

                <div class="product--name">
                  <a href="/rapitala_grillo_sicilia_igt_2015/">"Rapitala" Grillo, Sicilia IGT, 2015</a>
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
                          <div class="price">1 000</div>
                  </div>
                  <div cpass="product-price--currency">
                    руб.
                  </div>
                </div>

                <div class="product--buttons">
                  <a data-id="3" data-type="product" class="product--buy-btn to-basket" href="#" data-not-added-text="В корзину" data-added-text="В корзине">В корзину</a>    <a data-id="3" data-type="product" class="product--fav-btn to-favorite" data-do-not-add="0" data-remove-toggle="0" data-not-added-text="" data-added-text="" href="#"></a>  </div>

                <div class="product--tags">
                  <a href="" class="tag js-ajax-overlay">BA-100 87</a>
                  <a href="" class="tag js-ajax-overlay">ST 92</a>
                  <a href="" class="tag js-ajax-overlay">RP 90</a>
                  <a href="" class="tag js-ajax-overlay">Ещё</a>
                </div>
              </div> <div class="product">
                <div class="product--rating">9.6</div>

                <div class="product--article">56nutyBNU</div>

                <a href="/feudi_di_san_marzano_sessantanni_primitivo_di_manduria_2013/" class="product--image">
                        <img src="/f/product/pre_product_2.jpg" alt="Feudi di San Marzano, " sessantanni"="" primitivo="" di="" manduria,="" 2013"="">
                    </a>

                <div class="product--name">
                  <a href="/feudi_di_san_marzano_sessantanni_primitivo_di_manduria_2013/">Feudi di San Marzano, "Sessantanni" Primitivo di Manduria, 2013</a>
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
                          <div class="price">20 000</div>
                  </div>
                  <div cpass="product-price--currency">
                    руб.
                  </div>
                </div>

                <div class="product--buttons">
                  <a data-id="2" data-type="product" class="product--buy-btn to-basket" href="#" data-not-added-text="В корзину" data-added-text="В корзине">В корзину</a>    <a data-id="2" data-type="product" class="product--fav-btn to-favorite" data-do-not-add="0" data-remove-toggle="0" data-not-added-text="" data-added-text="" href="#"></a>  </div>

                <div class="product--tags">
                  <a href="" class="tag js-ajax-overlay">BA-100 87</a>
                  <a href="" class="tag js-ajax-overlay">ST 92</a>
                  <a href="" class="tag js-ajax-overlay">RP 90</a>
                  <a href="" class="tag js-ajax-overlay">Ещё</a>
                </div>
              </div> <div class="product">
                <div class="product--rating">9.6</div>

                <div class="product--article">PUG78900</div>

                <a href="/vino_castro_ventosa_el_castro_de_valtuille_joven_bierzo_do_2015/" class="product--image">
                        <img src="/f/product/pre_product_big.jpg" alt="Вино Castro Ventosa, " el="" castro="" de="" valtuille"="" joven,="" bierzo="" do,="" 2015"="">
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
                  <a data-id="1" data-type="product" class="product--buy-btn to-basket already-in-basket" href="#" data-not-added-text="В корзину" data-added-text="В корзине">В корзине</a>    <a data-id="1" data-type="product" class="product--fav-btn to-favorite already-in-favorite" data-do-not-add="1" data-remove-toggle="1" data-not-added-text="" data-added-text="" href="#"></a>  </div>

                <div class="product--tags">
                  <a href="" class="tag js-ajax-overlay">BA-100 87</a>
                  <a href="" class="tag js-ajax-overlay">ST 92</a>
                  <a href="" class="tag js-ajax-overlay">RP 90</a>
                  <a href="" class="tag js-ajax-overlay">Ещё</a>
                </div>
              </div> <div class="product">
                <div class="product--rating">9.6</div>

                <div class="product--article">nbYf6790</div>

                <a href="/kona_big_wave_golden_ale_355_ml/" class="product--image">
                        <img src="/f/product/pre_product_5.jpg" alt="Kona, " big="" wave"="" golden="" ale,="" 355="" мл"="">
                    </a>

                <div class="product--name">
                  <a href="/kona_big_wave_golden_ale_355_ml/">Kona, "Big Wave" Golden Ale, 355 мл</a>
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
                          <div class="price">1 000</div>
                  </div>
                  <div cpass="product-price--currency">
                    руб.
                  </div>
                </div>

                <div class="product--buttons">
                  <a data-id="5" data-type="product" class="product--buy-btn to-basket" href="#" data-not-added-text="В корзину" data-added-text="В корзине">В корзину</a>    <a data-id="5" data-type="product" class="product--fav-btn to-favorite" data-do-not-add="0" data-remove-toggle="0" data-not-added-text="" data-added-text="" href="#"></a>  </div>

                <div class="product--tags">
                  <a href="" class="tag js-ajax-overlay">BA-100 87</a>
                  <a href="" class="tag js-ajax-overlay">ST 92</a>
                  <a href="" class="tag js-ajax-overlay">RP 90</a>
                  <a href="" class="tag js-ajax-overlay">Ещё</a>
                </div>
              </div> <div class="product">
                <div class="product--rating">9.6</div>

                <div class="product--article">PUG78906</div>

                <a href="/vino_castro_ventosa_el_castro_de_valtuille_joven_bierzo_do_20155/" class="product--image">
                        <img src="/f/product/pre_product_1_882.jpg" alt="Вино Castro Ventosa, " el="" castro="" de="" valtuille"="" joven,="" bierzo="" do,="" 2015"="">
                    </a>

                <div class="product--name">
                  <a href="/vino_castro_ventosa_el_castro_de_valtuille_joven_bierzo_do_20155/">Вино Castro Ventosa, "El Castro de Valtuille" Joven, Bierzo DO, 2015</a>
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
                          <div class="price">3 000</div>
                  </div>
                  <div cpass="product-price--currency">
                    руб.
                  </div>
                </div>

                <div class="product--buttons">
                  <a data-id="12" data-type="product" class="product--buy-btn to-basket" href="#" data-not-added-text="В корзину" data-added-text="В корзине">В корзину</a>    <a data-id="12" data-type="product" class="product--fav-btn to-favorite" data-do-not-add="0" data-remove-toggle="0" data-not-added-text="" data-added-text="" href="#"></a>  </div>

                <div class="product--tags">
                  <a href="" class="tag js-ajax-overlay">BA-100 87</a>
                  <a href="" class="tag js-ajax-overlay">ST 92</a>
                  <a href="" class="tag js-ajax-overlay">RP 90</a>
                  <a href="" class="tag js-ajax-overlay">Ещё</a>
                </div>
              </div> <div class="product">
                <div class="product--rating">9.6</div>

                <div class="product--article">34HJY_5</div>

                <a href="/rapitala_grillo_sicilia_igt_20155/" class="product--image">
                        <img src="/f/product/pre_product_8.jpg" alt="" rapitala"="" grillo,="" sicilia="" igt,="" 2015"="">
                    </a>

                <div class="product--name">
                  <a href="/rapitala_grillo_sicilia_igt_20155/">"Rapitala" Grillo, Sicilia IGT, 2015</a>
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
                          <div class="price">1 000</div>
                  </div>
                  <div cpass="product-price--currency">
                    руб.
                  </div>
                </div>

                <div class="product--buttons">
                  <a data-id="9" data-type="product" class="product--buy-btn to-basket" href="#" data-not-added-text="В корзину" data-added-text="В корзине">В корзину</a>    <a data-id="9" data-type="product" class="product--fav-btn to-favorite" data-do-not-add="0" data-remove-toggle="0" data-not-added-text="" data-added-text="" href="#"></a>  </div>

                <div class="product--tags">
                  <a href="" class="tag js-ajax-overlay">BA-100 87</a>
                  <a href="" class="tag js-ajax-overlay">ST 92</a>
                  <a href="" class="tag js-ajax-overlay">RP 90</a>
                  <a href="" class="tag js-ajax-overlay">Ещё</a>
                </div>
              </div> <div class="product">
                <div class="product--rating">9.6</div>

                <div class="product--article">PUG78902</div>

                <a href="/vino_castro_ventosa_el_castro_de_valtuille_joven_bierzo_do_20153/" class="product--image">
                        <img src="/f/product/pre_product_6.jpg" alt="Вино Castro Ventosa, " el="" castro="" de="" valtuille"="" joven,="" bierzo="" do,="" 2015"="">
                    </a>

                <div class="product--name">
                  <a href="/vino_castro_ventosa_el_castro_de_valtuille_joven_bierzo_do_20153/">Вино Castro Ventosa, "El Castro de Valtuille" Joven, Bierzo DO, 2015</a>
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
                  <a data-id="7" data-type="product" class="product--buy-btn to-basket" href="#" data-not-added-text="В корзину" data-added-text="В корзине">В корзину</a>    <a data-id="7" data-type="product" class="product--fav-btn to-favorite" data-do-not-add="0" data-remove-toggle="0" data-not-added-text="" data-added-text="" href="#"></a>  </div>

                <div class="product--tags">
                  <a href="" class="tag js-ajax-overlay">BA-100 87</a>
                  <a href="" class="tag js-ajax-overlay">ST 92</a>
                  <a href="" class="tag js-ajax-overlay">RP 90</a>
                  <a href="" class="tag js-ajax-overlay">Ещё</a>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="tabs-panel" id="tab-2">

        </div>

        <div class="tabs-panel" id="tab-3">

        </div>
      </div>
    </div>
  </div>
</div>