<?php
/**
 * @var ProductController $this
 * @var Filter $filter
 */
?>
<?php if( isset($filter) ) { ?>
  <aside class="filter">
    <div class="filter--scroll js-filter-scroll">
      <?php echo $filter->render->begin() ?>
      <?php $filter->render->setSubmitType(FilterRender::HISTORY_SUBMIT_TYPE)?>

      <?php /*
      <div class="filter--group">
        <div class="filter--group-header">
          <div class="filter--group-name">Ваш выбор</div>
        </div>
        <div class="filter--group-body">
          <div class="selected-item">
            Тип: Тенты и шатры для дачи
            <a class="selected-item--remove"></a>
          </div>
          <div class="selected-item">
            Тип: Садовые качели
            <a class="selected-item--remove"></a>
          </div>
        </div>
      </div>
      */ ?>

      <?php $counter = 1;?>
      <?php foreach($filter->getElements(true) as $element) { ?>
        <?php if( $element instanceof FilterElementParameterColor ) { ?>
          <?php $this->renderPartial('filter/_filter_color', array('element' => $element, 'counter' => $counter) )?>
        <?php } else if( $element instanceof FilterElementSlider  ) {?>
          <?php $this->renderPartial('filter/_filter_price', array('element' => $element, 'counter' => $counter, 'filter' => $filter))?>
        <?php } else {?>
          <?php $this->renderPartial('filter/_filter_element', array('element' => $element, 'counter' => $counter, 'filter' => $filter))?>
        <?php } ?>
        <?php $counter++;?>
      <?php } ?>

      <?php echo $filter->render->end()?>

      <?php /*
      <div class="filter--group js-collapsible-filter-group js-collapsible-filter-group">
        <div class="filter--group-header js-collapsible-filter-group-trigger">
          <div class="filter--group-name">Бренды</div>
          <i class="filter--group-arrow"></i>
        </div>
        <div class="filter--group-body js-short-filter-body">
          <div class="filter--checkbox">
            <label class="js-checkbox">
              Алюмет / 1 шт
              <input type="checkbox" />
            </label>
          </div>
          <div class="filter--checkbox">
            <label class="js-checkbox">
              Вихрь / 2 шт
              <input type="checkbox" />
            </label>
          </div>
          <div class="filter--checkbox">
            <label class="js-checkbox">
              Сибртех / 9 шт
              <input type="checkbox" />
            </label>
          </div>
          <button class="filter--toggler-button js-toggle-short-filter"></button>
        </div>
      </div>

      <div class="filter--group js-collapsible-filter-group is-collapsed">
        <div class="filter--group-header js-collapsible-filter-group-trigger">
          <div class="filter--group-name">Максимальная нагрузка</div>
          <i class="filter--group-arrow"></i>
        </div>
        <div class="filter--group-body">
          <div class="filter--checkbox">
            <label class="js-checkbox">
              Алюмет / 1 шт
              <input type="checkbox" />
            </label>
          </div>
        </div>
      </div>

      <div class="filter--group">
        <div class="filter--group-header">
          <div class="filter--group-name">Цвет</div>
        </div>
        <div class="filter--group-body filter--group-body_colors">
          <div class="filter--colorbox">
            <label class="js-checkbox" style="background: #c86692">
              <input type="checkbox" />
            </label>
          </div>
          <div class="filter--colorbox">
            <label class="js-checkbox" style="background: #666dc8">
              <input type="checkbox" />
            </label>
          </div>
        </div>
      </div>
      */?>
    </div>
  </aside>

  <script language="JavaScript">

/*    document.addEventListener('DOMContentLoaded', function() {
      var setCollapsedFilters = function(attachHeaderListener) {
        var toggleBlockClass = 'filters--group';
        var collapseButtonClass = 'js-toggle-filters-group';
        var collapsedClass = 'is-collapsed';

        var dataStorageKey = 'storage-key';
        var dataToggleBlockIndex = 'index';
        var dataDefaultShow = 'default-show';

        if (typeof(localStorage) == 'undefined') {
          console.log('This browser does not support HTML5 localStorage. Try upgrading.');
        }
        else {
          $('.' + toggleBlockClass).each(function() {
            var index = $(this).data(dataStorageKey) + $(this).data(dataToggleBlockIndex);
            if (localStorage[index] == 'collapsed')
            {
              $(this).addClass(collapsedClass);
            }
            else if(localStorage[index] == 'opened')
            {
              $(this).removeClass(collapsedClass);
            }
            else if($(this).data(dataDefaultShow) === 1)
            {
              $(this).removeClass(collapsedClass);
            }
          });
        }

        if( attachHeaderListener ) {
          $('body').on('click', '.' + collapseButtonClass, function() {
            var $item = $(this).closest('.' + toggleBlockClass);
            var index = $item.data(dataStorageKey) + $item.data(dataToggleBlockIndex);
            $item.toggleClass(collapsedClass);
            if($(this).closest('.' + toggleBlockClass).hasClass(collapsedClass)) {
              localStorage.setItem(index, 'collapsed');
            } else {
              localStorage.setItem(index, 'opened');
            }
          });
        }
      };



      setCollapsedFilters(true);



      $(document).on('yiiListViewUpdated', function() {
        setCollapsedFilters(false);
      });


    });*/

  </script>

<?php }?>

<?php /*
<?php if( isset($filter) ) { ?>
  <div class="filters" id="left-filter">
    <div class="filters--caption"><span>Фильтры</span></div>

    <?php echo $filter->render->begin() ?>

    <div class="filters--group">
      <?php if( $filter->showClearButton() ) { ?>
        <div class="filters--clear-btn">
          <!--noindex-->
          <?php //echo $filter->render->renderClearFilterButton('Сбросить все фильтры');?>
          <a href="<?php echo Yii::app()->request->getFilterUrl([])?>" rel="nofollow">Сбросить все фильтры</a>
          <!--/noindex-->
        </div>
      <?php } ?>

      <?php if( $items = $filter->getSelectedItems() ) { ?>
        <h4>Ваш выбор:</h4>
        <div class="filters--group">
          <?php foreach($items as $item) { ?>
            <?php if( $item instanceof FilterElementItemSelected ) { ?>
              <div><?php echo $item->label?></div>
            <?php } else {?>
              <div class="filters--clear-btn"><?php $item->renderRemoveButton($item->label, ['class' => 'icon icon-close'])?></div>
            <?php }?>
          <?php } ?>
        </div>
      <?php }?>
    </div>

    <?php $counter = 1;?>
    <?php foreach($filter->getElements(true, ['price_slider']) as $element) { ?>
      <?php if( $element->key == ProductFilterBehavior::FILTER_COLOR ) { ?>
        <?php $this->renderPartial('filter/_filter_color', array('element' => $element, 'counter' => $counter) )?>
      <?php } else {?>
        <?php $this->renderPartial('filter/_filter_element', array('element' => $element, 'counter' => $counter, 'filter' => $filter))?>
      <?php } ?>
      <?php $counter++;?>
    <?php } ?>

    <?php echo $filter->render->end()?>

  </div>

  <div class="popup more-filters-popup" id="more-filters-popup">
    <div class="popup--close js-close-popup"></div>

    <div class="h3 medium text-center m30 filter--caption"></div>

    <div class="filter--alphabet js-alphabet-filter"></div>

    <div class="filter--values">

    </div>
  </div>

  <script language="JavaScript">

    document.addEventListener('DOMContentLoaded', function() {
      var setCollapsedFilters = function(attachHeaderListener) {
        var toggleBlockClass = 'filters--group';
        var collapseButtonClass = 'js-toggle-filters-group';
        var collapsedClass = 'is-collapsed';

        var dataStorageKey = 'storage-key';
        var dataToggleBlockIndex = 'index';
        var dataDefaultShow = 'default-show';

        if (typeof(localStorage) == 'undefined') {
          console.log('This browser does not support HTML5 localStorage. Try upgrading.');
        }
        else {
          $('.' + toggleBlockClass).each(function() {
            var index = $(this).data(dataStorageKey) + $(this).data(dataToggleBlockIndex);
            if (localStorage[index] == 'collapsed')
            {
              $(this).addClass(collapsedClass);
            }
            else if(localStorage[index] == 'opened')
            {
              $(this).removeClass(collapsedClass);
            }
            else if($(this).data(dataDefaultShow) === 1)
            {
              $(this).removeClass(collapsedClass);
            }
          });
        }

        if( attachHeaderListener ) {
          $('body').on('click', '.' + collapseButtonClass, function() {
            var $item = $(this).closest('.' + toggleBlockClass);
            var index = $item.data(dataStorageKey) + $item.data(dataToggleBlockIndex);
            $item.toggleClass(collapsedClass);
            if($(this).closest('.' + toggleBlockClass).hasClass(collapsedClass)) {
              localStorage.setItem(index, 'collapsed');
            } else {
              localStorage.setItem(index, 'opened');
            }
          });
        }
      };

      setCollapsedFilters(true);

      $(document).on('yiiListViewUpdated', function() {
        setCollapsedFilters(false);
      });

      // На мобильных сразу открываем фильтры, если зашли на страницу по кнопке из подбора на главной
      if ( WINDOW_WIDTH < 800 ) {
        if ( document.location.hash == '#filters' )  {
          $('.mobile-filters-link a').trigger('click');
        }
      }
    });

  </script>

  <div class="popup param-description-popup" id="param-description-popup">
    <div class="popup--close js-close-popup"></div>
    <div class="js-ajax-data"></div>
  </div>
<?php }?>
 */?>
