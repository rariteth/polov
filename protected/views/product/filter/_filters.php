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
      <?php $maxOpenedPosition = 3;?>
      <?php foreach($filter->elements()->filter()->onlyMultipleItems()->getAll() as $element) { ?>
        <?php if( $element->isColor() ) { ?>
          <?php $this->renderPartial('filter/_filter_color', array('element' => $element, 'counter' => $counter, 'maxOpenedPosition' => $maxOpenedPosition) )?>
        <?php } else if( $element->isSlider() ) {?>
          <?php $this->renderPartial('filter/_filter_slider', array('element' => $element, 'counter' => $counter, 'filter' => $filter, 'maxOpenedPosition' => $maxOpenedPosition))?>
        <?php } else if ('collection_id' === $element->key) {?>
          <?php /* Этот элемент выводится особым образом, не здесь, @see ProductController::renderPage() */?>
        <?php } else {?>
          <?php $this->renderPartial('filter/_filter_element', array('element' => $element, 'counter' => $counter, 'filter' => $filter, 'maxOpenedPosition' => $maxOpenedPosition))?>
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