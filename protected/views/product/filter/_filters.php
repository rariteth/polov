<?php
/**
 * @var ProductController $this
 * @var Filter $filter
 */
?>

<?php if( isset($filter) ) { ?>
  <div class="filters" id="left-filter">
    <div class="filters--caption">Отобрать <span>вино</span></div>

    <?php echo $filter->render->begin() ?>

    <div class="filters--group">
      <div class="filters--clear-btn js-reset-filters">
        <a href="#">Сбросить все фильтры</a>
      </div>
    </div>


    <?php if( $items = $filter->getSelectedItems() ) { ?>
      <div class="box">
        <h4>Ваш выбор:</h4>
        <div class="product-chosen">
          <?php foreach($items as $item) { ?>
            <div class="input-group input-group-small m5">
              <input type="text" class="form-control form-control-small" value="<?php echo CHtml::encode((isset($item->parent) ? $item->parent->label.': ' : '').'  '.($item->label))?>" disabled>
              <?php if( !($item instanceof FilterElementItemSelected) ) { ?>
                <div class="input-group-addon input-group-addon-small">
                  <?php $item->renderRemoveButton('', ['class' => 'icon icon-close'])?>
                </div>
              <?php } ?>
            </div>
          <?php } ?>
        </div>

        <?php if( $filter->showClearButton() ) { ?>
          <div class="text-center half-m">
            <?php $filter->render->renderClearFilterButton('Очистить выбор', array('class' => 'btn gray-contour-btn h33btn p30btn s14 js-clear-filters'))?>
          </div>
        <?php } ?>
      </div>
    <?php } ?>

    <?php foreach($filter->getElements() as $element) { ?>
      <?php if( $element->key == ProductFilterBehavior::FILTER_COLOR ) { ?>
        <?php $this->renderPartial('filter/_filter_color', array('element' => $element) )?>
      <?php } else {?>
        <?php $this->renderPartial('filter/_filter_element', array('element' => $element))?>
      <?php } ?>
    <?php } ?>

    <?php echo $filter->render->end()?>

  </div>
<?php }?>

<?php /* if( isset($filter) ) { ?>

<div class="filters" id="left-filter">
  <div class="filters--caption">Отобрать <span>вино</span></div>

  <?php echo $filter->render->begin() ?>

  <div class="filters--group">
    <div class="filters--clear-btn js-reset-filters">
      <a href="#">Сбросить все фильтры</a>
    </div>
  </div>

  <div class="filters--group">
    <div class="filters-group--caption">
      Цвет
      <span class="filters-group--toggler js-toggle-filters-group"></span>
    </div>
    <div class="filters-group--body">
      <div class="colors-group">
        <label class="wine-color color-1 js-checkbox js-wine-checkbox">
          <input type="checkbox" />
          <span class="color-name">Красный</span>
        </label>
        <label class="wine-color color-2 js-checkbox js-wine-checkbox">
          <input type="checkbox" />
          <span class="color-name">Розовый</span>
        </label>
        <label class="wine-color color-3 js-checkbox js-wine-checkbox">
          <input type="checkbox" />
          <span class="color-name">Белый</span>
        </label>
      </div>
    </div>
  </div>

  <div class="filters--group">
    <div class="filters-group--caption">
      Содержание сахара
      <a href="#" class="filters-group--hint js-ajax-overlay"></a>
      <span class="filters-group--toggler js-toggle-filters-group"></span>
    </div>
    <div class="filters-group--body">
      <div class="checkbox-item">
        <label class="checkbox js-checkbox">Сухое <input type="checkbox" /></label>
      </div>
      <div class="checkbox-item">
        <label class="checkbox js-checkbox">Полусухое <input type="checkbox" /></label>
      </div>
      <div class="checkbox-item">
        <label class="checkbox js-checkbox">Полусладкое <input type="checkbox" /></label>
      </div>
      <div class="checkbox-item">
        <label class="checkbox js-checkbox">Сладкое <input type="checkbox" /></label>
      </div>
    </div>
  </div>

  <div class="filters--group">
    <div class="filters-group--caption">
      Цена
      <a href="#" class="filters-group-caption--control js-chose-price">Указать точно</a>
      <span class="filters-group--toggler js-toggle-filters-group"></span>
    </div>
    <div class="filters-group--body">
      <div class="checkbox-item">
        <label class="checkbox js-checkbox">500 - 1 000 руб. <input type="checkbox" /></label>
      </div>
      <div class="checkbox-item">
        <label class="checkbox js-checkbox">1 000 - 1 500 руб. <input type="checkbox" /></label>
      </div>
      <div class="checkbox-item">
        <label class="checkbox js-checkbox">1 500 - 3 000 руб. <input type="checkbox" /></label>
      </div>
      <div class="checkbox-item">
        <label class="checkbox js-checkbox">3 000 - 5 000 руб. <input type="checkbox" /></label>
      </div>
      <div class="checkbox-item">
        <label class="checkbox js-checkbox">5 000 - 15 000 руб. <input type="checkbox" /></label>
      </div>
      <div class="checkbox-item">
        <label class="checkbox js-checkbox">15 000 - 30 000 руб. <input type="checkbox" /></label>
      </div>
      <div class="checkbox-item">
        <label class="checkbox js-checkbox">30 000 - 50 000 руб. <input type="checkbox" /></label>
      </div>
    </div>
  </div>

  <div class="filters--group">
    <div class="filters-group--caption">
      Регион
      <a href="#" class="filters-group--hint js-ajax-overlay"></a>
      <span class="filters-group--toggler js-toggle-filters-group"></span>
    </div>
    <div class="filters-group--body">
      <div class="countries-group">
        <div class="checkbox-item">
          <label class="item js-checkbox flag-au">Австралия <span class="counter">1441</span> <input type="checkbox" /></label>
        </div>
        <div class="checkbox-item">
          <label class="item js-checkbox flag-de">Германия <span class="counter">655</span> <input type="checkbox" /></label>
        </div>
        <div class="checkbox-item">
          <label class="item js-checkbox flag-ge">Грузия <span class="counter">420</span> <input type="checkbox" /></label>
        </div>
        <div class="checkbox-item">
          <label class="item js-checkbox flag-es">Испания <span class="counter">4080</span> <input type="checkbox" /></label>
        </div>
        <div class="checkbox-item">
          <label class="item js-checkbox flag-it">Италия <span class="counter">16848</span> <input type="checkbox" /></label>
        </div>
        <div class="checkbox-item">
          <label class="item js-checkbox flag-fr">Франция <span class="counter">18025</span> <input type="checkbox" /></label>
        </div>
        <div class="checkbox-item">
          <label class="item js-checkbox flag-cl">Чили <span class="counter">2683</span> <input type="checkbox" /></label>
        </div>
        <div class="checkbox-item">
          <label class="item js-checkbox flag-za">ЮАР <span class="counter">1012</span> <input type="checkbox" /></label>
        </div>
      </div>
    </div>
  </div>

  <div class="filters--group is-collapsed">
    <div class="filters-group--caption">
      Срочная доставка
      <a href="#" class="filters-group--hint js-ajax-overlay"></a>
      <span class="filters-group--toggler js-toggle-filters-group"></span>
    </div>
    <div class="filters-group--body">
      <div class="checkbox-item">
        <label class="checkbox js-checkbox">Параметр <input type="checkbox" /></label>
      </div>
      <div class="checkbox-item">
        <label class="checkbox js-checkbox">Параметр <input type="checkbox" /></label>
      </div>
    </div>
  </div>

  <div class="filters--group is-collapsed">
    <div class="filters-group--caption">
      Объем
      <span class="filters-group--toggler js-toggle-filters-group"></span>
    </div>
    <div class="filters-group--body">
      <div class="checkbox-item">
        <label class="checkbox js-checkbox">Параметр <input type="checkbox" /></label>
      </div>
      <div class="checkbox-item">
        <label class="checkbox js-checkbox">Параметр <input type="checkbox" /></label>
      </div>
    </div>
  </div>

  <div class="filters--group is-collapsed">
    <div class="filters-group--caption">
      Год урожая
      <span class="filters-group--toggler js-toggle-filters-group"></span>
    </div>
    <div class="filters-group--body">
      <div class="checkbox-item">
        <label class="checkbox js-checkbox">Параметр <input type="checkbox" /></label>
      </div>
      <div class="checkbox-item">
        <label class="checkbox js-checkbox">Параметр <input type="checkbox" /></label>
      </div>
    </div>
  </div>

  <div class="filters--group is-collapsed">
    <div class="filters-group--caption">
      Сочетания
      <a href="#" class="filters-group--hint js-ajax-overlay"></a>
      <span class="filters-group--toggler js-toggle-filters-group"></span>
    </div>
    <div class="filters-group--body">
      <div class="checkbox-item">
        <label class="checkbox js-checkbox">Параметр <input type="checkbox" /></label>
      </div>
      <div class="checkbox-item">
        <label class="checkbox js-checkbox">Параметр <input type="checkbox" /></label>
      </div>
    </div>
  </div>

  <div class="filters--group is-collapsed">
    <div class="filters-group--caption">
      Сорт винограда
      <a href="#" class="filters-group--hint js-ajax-overlay"></a>
      <span class="filters-group--toggler js-toggle-filters-group"></span>
    </div>
    <div class="filters-group--body">
      <div class="checkbox-item">
        <label class="checkbox js-checkbox">Параметр <input type="checkbox" /></label>
      </div>
      <div class="checkbox-item">
        <label class="checkbox js-checkbox">Параметр <input type="checkbox" /></label>
      </div>
    </div>
  </div>

  <div class="filters--group is-collapsed">
    <div class="filters-group--caption">
      Тип вина
      <a href="#" class="filters-group--hint js-ajax-overlay"></a>
      <span class="filters-group--toggler js-toggle-filters-group"></span>
    </div>
    <div class="filters-group--body">
      <div class="checkbox-item">
        <label class="checkbox js-checkbox">Параметр <input type="checkbox" /></label>
      </div>
      <div class="checkbox-item">
        <label class="checkbox js-checkbox">Параметр <input type="checkbox" /></label>
      </div>
    </div>
  </div>

  <div class="filters--group is-collapsed">
    <div class="filters-group--caption">
      Рейтинг Wine Spectator
      <span class="filters-group--toggler js-toggle-filters-group"></span>
    </div>
    <div class="filters-group--body">
      <div class="checkbox-item">
        <label class="checkbox js-checkbox">Параметр <input type="checkbox" /></label>
      </div>
      <div class="checkbox-item">
        <label class="checkbox js-checkbox">Параметр <input type="checkbox" /></label>
      </div>
    </div>
  </div>

  <?php echo $filter->render->end()?>

</div>

<?php } */?>