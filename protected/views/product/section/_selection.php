<?php
/**
 * @var ProductController $this
 * @var ProductType[] $types
 * @var FActiveDataProvider $actionDataProvider
 * @var Tag[] $tags
 * @var array $_data_
 * @var array $typeMenu
 * @var Banner[] $banners
 * @var Product[] $services
 * @var ProductSection $model
 */
?>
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