<div class="catalogue-page">
  <div class="wrapper">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>

  <div class="wrapper">
    <h1 class="catalogue-page__caption caption">
      <?php echo Yii::app()->meta->setHeader('Каменно-полимерная плитка Alpine Floor')?>
      <i class="text-hint">
        <div class="text-hint__content">
          <div class="text-container">
            <p>После того, как вы сделаете заказ в нашем магазине, мы проверим, достаточно ли товара на складе поставщика и свяжемся с вами.<br>Не волнуйтесь, мы всегда предложим альтернативу или сориентируем по сроку готовности вашего заказа, если по какой-то причине выбранного товара не окажется в наличии.</p>
            <p>Мы стремимся продавать по наиболее выгодной цене на рынке за счет прямого сотрудничества с поставщиками. К сожалению, не все из них могут в режиме online передавать нам остатки. Спасибо, что выбрали нас!</p>
          </div>
        </div>
      </i>
    </h1>
  </div>

  <div class="wrapper">

    <div class="catalogue-page__layout">

      <div class="catalogue-page__aside" id="filter-aside">
        <button class="filter-close-button js-toggle-mobile-filters"></button>
        <div class="catalogue-page__filter">
          <form class="filter" action="/" method="post">
            <fieldset class="filter__group filter__group--reset">
              <button class="filter__reset">Очистить фильтры<i class="icon"></i></button>
            </fieldset>
            <fieldset class="filter__group filter__group--collapsible js-spoiler is-expanded">
              <legend class="filter__group-caption js-toggle-spoiler">
                Цена
                <i class="filter__group-toggler"></i>
              </legend>
              <div class="filter__group-body filter__slider js-spoiler-body">
                <div class="filter__slider-inputs">
                  <input type="text" class="inp js-price-slider-min" id="filter-price-min" value="0">
                  <input type="text" class="inp js-price-slider-max" id="filter-price-max" value="12000">
                </div>
                <div class="filter__slider-widget js-price-slider"></div>
                <div class="filter__slider-tooltip" style="display: none" id="filter-tooltip">Найдено <span id="filter-tooltip-counter">0</span> товаров <a href="#" id="filter__slider-tooltip-button">Показать</a></div>
                <script>
                  // Здесь скрипт только для демонстрации работы слайдера
                  document.addEventListener('DOMContentLoaded', function() {
                    $('.js-price-slider').each(function() {
                      var $slider = $(this);
                      $slider.filterSlider({
                        ranges: [1, 20000, 0, 15000, 1]
                      });
                    });
                  });
                </script>
              </div>
            </fieldset>
            <fieldset class="filter__group filter__group--collapsible js-spoiler is-expanded">
              <legend class="filter__group-caption js-toggle-spoiler">
                Оттенок
                <i class="filter__group-toggler"></i>
              </legend>
              <div class="filter__group-body js-spoiler-body">
                <ul>
                  <li><label class="checkbox js-checkbox"><input type="checkbox" checked>Тёмный</label></li>
                  <li><label class="checkbox js-checkbox"><input type="checkbox">Светлый</label></li>
                  <li><label class="checkbox js-checkbox"><input type="checkbox" disabled>Радужный</label></li>
                </ul>
              </div>
            </fieldset>
            <fieldset class="filter__group filter__group--collapsible js-spoiler is-expanded">
              <legend class="filter__group-caption js-toggle-spoiler">
                Цвет
                <i class="filter__group-toggler"></i>
              </legend>
              <div class="filter__group-body js-spoiler-body">
                <ul class="colors-list">
                  <li><label class="colorbox js-checkbox" title="белый" style="background: #fff"><input type="checkbox" checked></label></li>
                  <li><label class="colorbox js-checkbox" title="коричневый" style="background: #473331"><input type="checkbox"></label></li>
                  <li><label class="colorbox js-checkbox" title="оранжевый" style="background: #f2874b"><input type="checkbox" checked></label></li>
                  <li><label class="colorbox js-checkbox" title="желтый" style="background: #ffa92c"><input type="checkbox"></label></li>
                  <li><label class="colorbox js-checkbox" title="серый" style="background: #595959"><input type="checkbox"></label></li>
                  <li><label class="colorbox js-checkbox" title="черный" style="background: #2b2b2b"><input type="checkbox"></label></li>
                  <li><label class="colorbox js-checkbox" title="бежевый" style="background: #ffe9d4"><input type="checkbox"></label></li>
                  <li><label class="colorbox js-checkbox" title="фиолетовый" style="background: #962877"><input type="checkbox"></label></li>
                  <li><label class="colorbox js-checkbox" title="синий" style="background: #035068"><input type="checkbox" checked></label></li>
                  <li><label class="colorbox js-checkbox" title="зеленый" style="background: #ddfdb4"><input type="checkbox" disabled></label></li>
                  <li><label class="colorbox js-checkbox" title="разноцветный" style="background: linear-gradient(180deg, #FFA92C 0%, #962877 46.35%, #0C82A8 100%)"><input type="checkbox"></label></li>
                </ul>
              </div>
            </fieldset>
            <fieldset class="filter__group filter__group--collapsible js-spoiler is-expanded">
              <legend class="filter__group-caption js-toggle-spoiler">
                Производитель
                <i class="filter__group-toggler"></i>
              </legend>
              <div class="filter__group-body js-spoiler-body">
                <ul>
                  <li><label class="checkbox js-checkbox"><input type="checkbox" checked>Tarkett</label><span class="filter__counter">123</span></li>
                  <li><label class="checkbox js-checkbox"><input type="checkbox">FineFloor</label><span class="filter__counter">234</span></li>
                  <li><label class="checkbox js-checkbox"><input type="checkbox" disabled>Pergo</label><span class="filter__counter">0</span></li>
                  <li><label class="checkbox js-checkbox"><input type="checkbox">Tarkett</label><span class="filter__counter">123</span></li>
                  <li><label class="checkbox js-checkbox"><input type="checkbox">FineFloor</label><span class="filter__counter">234</span></li>
                  <li><label class="checkbox js-checkbox"><input type="checkbox">Tarkett</label><span class="filter__counter">123</span></li>
                  <li><label class="checkbox js-checkbox"><input type="checkbox">FineFloor</label><span class="filter__counter">234</span></li>
                  <li><label class="checkbox js-checkbox"><input type="checkbox" disabled>Pergo</label><span class="filter__counter">0</span></li>
                  <li><label class="checkbox js-checkbox"><input type="checkbox">Tarkett</label><span class="filter__counter">123</span></li>
                  <li><label class="checkbox js-checkbox"><input type="checkbox">FineFloor</label><span class="filter__counter">234</span></li>
                  <li><label class="checkbox js-checkbox"><input type="checkbox">Tarkett</label><span class="filter__counter">123</span></li>
                  <li><label class="checkbox js-checkbox"><input type="checkbox">FineFloor</label><span class="filter__counter">234</span></li>
                  <li><label class="checkbox js-checkbox"><input type="checkbox">Pergo</label><span class="filter__counter">0</span></li>
                  <li><label class="checkbox js-checkbox"><input type="checkbox">Tarkett</label><span class="filter__counter">123</span></li>
                  <li><label class="checkbox js-checkbox"><input type="checkbox">FineFloor</label><span class="filter__counter">234</span></li>
                </ul>
                <button class="filter__group-list-toggler js-toggle-filter-list"><span class="collapsed-text">Показать ещё</span><span class="expanded-text">Свернуть</span></button>
              </div>
            </fieldset>
            <fieldset class="filter__group filter__group--collapsible js-spoiler">
              <legend class="filter__group-caption js-toggle-spoiler">
                Пробковые покрытия
                <i class="filter__group-toggler"></i>
              </legend>
              <div class="filter__group-body js-spoiler-body">
                <ul>
                  <li><label class="checkbox js-checkbox"><input type="checkbox">Классика</label></li>
                  <li><label class="checkbox js-checkbox"><input type="checkbox">Модерн</label></li>
                  <li><label class="checkbox js-checkbox"><input type="checkbox">Лофт</label></li>
                  <li><label class="checkbox js-checkbox"><input type="checkbox">Прованс</label></li>
                  <li><label class="checkbox js-checkbox"><input type="checkbox">Хай-тек</label></li>
                </ul>
              </div>
            </fieldset>
            <fieldset class="filter__group filter__group--collapsible js-spoiler">
              <legend class="filter__group-caption js-toggle-spoiler">
                Порода
                <i class="filter__group-toggler"></i>
              </legend>
              <div class="filter__group-body js-spoiler-body">
                <ul>
                  <li><label class="checkbox js-checkbox"><input type="checkbox">Дуб</label></li>
                  <li><label class="checkbox js-checkbox"><input type="checkbox">Ясень</label></li>
                </ul>
              </div>
            </fieldset>
            <fieldset class="filter__group filter__group--collapsible js-spoiler">
              <legend class="filter__group-caption js-toggle-spoiler">
                Страна
                <i class="filter__group-toggler"></i>
              </legend>
              <div class="filter__group-body js-spoiler-body">
                <ul>
                  <li><label class="checkbox js-checkbox"><input type="checkbox">Россия</label></li>
                  <li><label class="checkbox js-checkbox"><input type="checkbox">Турция</label></li>
                </ul>
              </div>
            </fieldset>
          </form>
        </div>
      </div>

      <div class="catalogue-page__content">

        <div class="catalogue-page__tags tags-list">
          <button class="item item--active">Жилые/Коммерческие помещения <i class="icon"></i></button>
          <button class="item">Толщина 5.5 (11)</button>
          <button class="item">Тёплый пол</button>
          <button class="item">Влагостойкость</button>
          <button class="item">Жилые/Коммерческие помещения</button>
          <button class="item">Тёплый пол</button>
          <button class="item">Влагостойкость</button>
        </div>

        <div class="catalogue-page__sorting">
          <div class="catalogue-page__sorting-group">
            <span class="catalogue-page__sorting-label">Сортировать по:</span>
            <span class="select-container">
              <select>
                <option>Цена по возрастанию</option>
                <option>По популярности</option>
              </select>
            </span>
          </div>
          <div class="catalogue-page__sorting-group not-small-handheld">
            <span class="catalogue-page__sorting-label">Смотреть по:</span>
            <span class="select-container">
              <select>
                <option>9</option>
                <option>18</option>
              </select>
            </span>
          </div>
          <div class="catalogue-page__sorting-group catalogue-page__sorting-group--last not-small-handheld">
            <span class="catalogue-page__sorting-label">Вид:</span>
            <div class="catalogue-page__view-icons">
              <button class="item item--tiles"><?php echo file_get_contents(dirname(__DIR__, 3) . '/i/view-icon-tiles.svg'); ?></button>
              <button class="item item--lines is-active"><?php echo file_get_contents(dirname(__DIR__, 3) . '/i/view-icon-lines.svg'); ?></button>
            </div>
          </div>
          <button class="catalogue-page__mobile-filters-link js-toggle-mobile-filters">Фильтры<span class="counter">3</span></button>
        </div>

        <div class="vitrine vitrine--lines">
          <?php for ($i = 0; $i < 5; $i++) {?>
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
              <div class="product__content">
                <div class="product__name">
                  <a href="">SPC винил Alpine Floor Grand Sequoia ECO 11-5 Камфора</a>
                </div>
                <div class="product__article">
                  Артикул: 10119
                </div>
                <table class="product__params">
                  <tr>
                    <th><span>Способ укладки</span></th>
                    <td>Механический замок</td>
                  </tr>
                  <tr>
                    <th><span>Тип напольного покрытия</span></th>
                    <td>SPC ламинат</td>
                  </tr>
                  <tr>
                    <th><span>Материал</span></th>
                    <td>ПВХ + карбонат кальция</td>
                  </tr>
                  <tr>
                    <th><span>Основа</span></th>
                    <td>Mineral Core (каменно-полимерный композит)</td>
                  </tr>
                  <tr>
                    <th><span>Обработка поверхности</span></th>
                    <td>Технология Easy Clean</td>
                  </tr>
                  <tr>
                    <th><span>Защитный слой</span></th>
                    <td>0.55 мм</td>
                  </tr>
                </table>
              </div>
              <div class="product__controls">
                <div class="product__actions">
                  <a class="item item--favorite" href=""><i class="icon"><?php echo file_get_contents(dirname(__DIR__, 3) . '/i/favorite-icon-lines.svg'); ?></i>В избранное</a>
                  <a class="item item--compare" href=""><i class="icon"><?php echo file_get_contents(dirname(__DIR__, 3) . '/i/compare-icon-lines.svg'); ?></i>Сравнить</a>
                </div>
                <div class="product__price-container">
                  <div class="product__price">
                    <div class="old-price">2 999 руб.</div>
                    <div class="price">1 999 руб.</div>
                  </div>
                  <div class="product__unit">
                    /м&sup2;
                  </div>
                </div>
                <a class="product__buy-button" href="">Купить</a>
              </div>
            </div>
          <?php } ?>
        </div>

        <button class="vitrine-more vitrine-more--wide">Показать ещё 100 товаров</button>

        <div class="pager pager--bottom">
          <ul>
            <li class="previous"><a href=""></a></li>
            <li class="page"><a href="">1</a></li>
            <li class="page active"><a href="">2</a></li>
            <li class="page not-small-mobile"><a href="">3</a></li>
            <li class="page not-small-mobile"><a href="">4</a></li>
            <li class="page not-small-mobile"><a href="">5</a></li>
            <li class="page page--separator">...</li>
            <li class="page"><a href="">12</a></li>
            <li class="next"><a href=""></a></li>
          </ul>
        </div>

        <div class="catalogue-page__text catalogue-page__text--bottom text-container text-spoiler js-spoiler">
          <p class="subcaption">
            Минерально-полимерная плитка &laquo;Альпин Флор&raquo; 43&nbsp;класса
          </p>
          <div class="text-spoiler__announce">
            <p>
              Каменный SPC ламинат Alpine Floor по&nbsp;эксплуатационным характеристикам предназначен для коммерческого применения: максимальный 43&nbsp;класс износостойкости (защитный слой 0,55&nbsp;мм)...
            </p>
          </div>
          <div class="text-spoiler__body js-spoiler-body">
            <p>
              Каменный SPC ламинат Alpine Floor по&nbsp;эксплуатационным характеристикам предназначен для коммерческого применения: максимальный 43&nbsp;класс износостойкости (защитный слой 0,55&nbsp;мм)...
            </p>
            <p>
              Каменный SPC ламинат Alpine Floor по&nbsp;эксплуатационным характеристикам предназначен для коммерческого применения: максимальный 43&nbsp;класс износостойкости (защитный слой 0,55&nbsp;мм)...
            </p>
          </div>
          <button class="text-spoiler__trigger js-toggle-spoiler"><span class="collapsed-text">Показать ещё</span><span class="expanded-text">Свернуть</span></button>
        </div>

      </div>

    </div>

  </div>

</div>

<section class="subscribe-section">
  <div class="wrapper">
    <div class="subscribe-section__caption hero-caption">Будь первым</div>
    <div class="subscribe-section__text">
      <p>
        Подпишись и&nbsp;получай важную информацию о&nbsp;новинках, скидках, акциях первым! Никакого спама, обещаем.
      </p>
    </div>
    <form class="subscribe-form" action="/" method="post">
      <input class="inp" type="email" placeholder="E-mail">
      <button class="btn" type="submit"><i class="icon"></i></button>
    </form>
  </div>
</section>

<?php // Критические стили для текущей страницы ?>
<?php Yii::app()->css->head('catalogue-critical.css')?>
<?php Yii::app()->css->head('filter-critical.css')?>
<?php Yii::app()->css->head('vitrine-critical.css')?>
