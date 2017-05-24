<?php
/**
 * @var ProductController $this
 * @var Filter $filter
 */
?>

<?php if( isset($filter) ) { ?>
  <div class="filters" id="left-filter">
    <div class="filters--caption"><span>Фильтры</span></div>

    <?php echo $filter->render->begin() ?>

    <div class="filters--group">
      <?php if( $filter->showClearButton() ) { ?>
        <div class="filters--clear-btn">
          <?php //echo $filter->render->renderClearFilterButton('Сбросить все фильтры');?>
          <a href="<?php echo Yii::app()->request->getFilterUrl([])?>">Сбросить все фильтры</a>
        </div>
      <?php } ?>

      <?php /*if( $items = $filter->getSelectedItems() ) { ?>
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
      <?php }*/?>
    </div>

    <?php $counter = 1;?>
    <?php foreach($filter->getElements(true/*, ['region_id', 'district_id']*/) as $element) { ?>
      <?php /*if( $element->key == 'country_id' ) { ?>
        <?php $this->renderPartial('filter/_filter_tree', array('filter' => $filter, 'counter' => $counter) )?>
      <?php } else */
        if( $element->key == ProductFilterBehavior::FILTER_COLOR ) { ?>
        <?php $this->renderPartial('filter/_filter_color', array('element' => $element, 'counter' => $counter) )?>
      <?php } else {?>
        <?php $this->renderPartial('filter/_filter_element', array('element' => $element, 'counter' => $counter))?>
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
      var setCollapsedFilters = function() {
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

        $('body').on('click', '.' + collapseButtonClass, function() {
          var $item = $(this).closest('.' + toggleBlockClass);
          var index = $item.data(dataStorageKey) + $item.data(dataToggleBlockIndex);
          $item.toggleClass(collapsedClass);
          if ($(this).closest('.' + toggleBlockClass).hasClass(collapsedClass)) {
            localStorage.setItem(index, 'collapsed');
          } else {
            localStorage.setItem(index, 'opened');
          }
        });
      }

      setCollapsedFilters();

      $(document).on('yiiListViewUpdated', function() {
        setCollapsedFilters();
      });
    });

  </script>

  <div class="popup param-description-popup" id="param-description-popup">
    <div class="popup--close js-close-popup"></div>
    <div class="js-ajax-data">
      Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod
      tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam,
      quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo
      consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse
      cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non
      proident, sunt in culpa qui officia deserunt mollit anim id est laborum.
    </div>
  </div>
<?php }?>