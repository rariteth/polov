<?php
/**
 * @var ProductController $this
 * @var argilla\filter\components\Filter $filter
 * @var Banner $vitrineBannerFilter
 * @var array $_data_
 */
?>
<?php if( isset($filter) ) { ?>

  <aside class="left-aside left-aside_filter-aside" id="filter-aside">
    <button class="filter-aside-close not-desktop js-close-mobile-filter"></button>
      <?php $form = $filter->ui()->form()?>

      <?php echo $form->begin(null, null, null, 'product_list',  ['class' => 'filter']) ?>

        <?php $this->renderPartial('filter/_selected_elements', $_data_);?>

        <fieldset class="filter--group filter--group_static">
          <div class="filter--group-caption">Основной раздел</div>
          <div class="filter--group-body">

            <?php if( $menu = $this->getMenuBuilder()->getPartitionMenu() ) {?>
              <div class="filter--links-group">
                <?php foreach($menu as $item) {?>
                  <div class="item">
                    <label class="radio js-radio <?php echo $item->isActive() ? ' is-checked' : '';?>">
                      <a href="<?php echo $item->getNormalUrl();?>"><?php echo $item->getLabel();?></a>
                    </label>
                  </div>
                <?php }?>
              </div>
            <?php }?>

          </div>
        </fieldset>

      <?php $counter = 1;?>
      <?php foreach($filter->elements()->filter()->onlyMultipleItems()->getAll() as $element) { ?>
        <?php if( $element->isColor() ) { ?>
          <?php $this->renderPartial('filter/_filter_color', array('element' => $element, 'counter' => $counter) )?>
        <?php } else if( $element->isSlider() ) {?>
          <?php $this->renderPartial('filter/_filter_price', array('element' => $element, 'counter' => $counter, 'filter' => $filter))?>
        <?php } else {?>
          <?php $this->renderPartial('filter/_filter_element', array('element' => $element, 'counter' => $counter, 'filter' => $filter))?>
        <?php } ?>
        <?php $counter++;?>
      <?php } ?>

      <?php echo $form->end()?>

      <?php if ($vitrineBannerFilter instanceof Banner) {?>
        <div class="catalogue-page--filter-banner">
          <a href="<?php echo $vitrineBannerFilter->url ?>" <?php if ($vitrineBannerFilter->new_window) {?>target="_blank"<?php } ?>>
            <img src="<?php echo $vitrineBannerFilter->image ?>" style="width:100%;">
          </a>
        </div>
      <?php } ?>

  </aside>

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
