<?php
/**
 * @var ProductController $this
 * @var argilla\filter\components\Filter $filter
 * @var Banner $vitrineBannerFilter
 * @var array $_data_
 */
?>
<?php if( isset($filter) ) { ?>

  <div class="catalogue-page__aside" id="filter-aside">
    <button class="filter-close-button js-toggle-mobile-filters">Закрыть</button>
    <div class="catalogue-page__filter">

      <?php if (!empty($linckOnlineHelper)) { ?>
      <div class="filter__group">
        <a class="catalogue-page__aside-helper-link" href="/quiz/">Онлайн-помощник</a>
      </div>
      <?php } ?>

      <?php if( !empty($_data_['filterMenu']) ) $this->renderPartial('_filter_menu', ['menu' => $_data_['filterMenu']]);?>

      <?php $form = $filter->ui()->form()?>

      <?php echo $form->begin(null, null, null, 'product_list',  ['class' => 'filter']) ?>

      <?php if( $filter->showClearButton() ) { ?>
        <!--noindex-->
        <fieldset class="filter__group filter__group--reset">
          <?php echo $filter->ui()->form()->renderClearFilterButton('Очистить фильтры<i class="icon"></i>', ['class' => 'filter__reset js-collapse-filters']); ?>
        </fieldset>
        <!--/noindex-->
      <?php } ?>
      <script>
        document.addEventListener('DOMContentLoaded', function() {
          $(document).on('click', '.js-collapse-filters', function() {
            $(document).on('yiiListViewUpdated.clearFilters', function() {
              $('.filter__group--collapsible.is-expanded').removeClass('is-expanded');
              $(document).off('yiiListViewUpdated.clearFilters');
              $('.js-toggle-filter-list').each(function() {
                var $spoiler = $(this).closest('.js-spoiler');
                localStorage.setItem('SPOILER_STATE_UL' + $spoiler.attr('id'), false);
              });
            });
          });
        });
      </script>

      <?php $counter = 1; ?>
      <?php foreach($filter->elements()->filter()->onlyMultipleItems()->getAll() as $element) { ?>
        <?php if( $element->isColor() ) { ?>
          <?php $this->renderPartial('product/filter/_filter_color', array('element' => $element, 'counter' => $counter)) ?>
        <?php } else if( $element->isSlider() ) { ?>
          <?php $this->renderPartial('product/filter/_filter_slider', array('element' => $element, 'counter' => $counter, 'filter' => $filter)) ?>
        <?php } else { ?>
          <?php $this->renderPartial('product/filter/_filter_element', array(
              'element' => $element,
              'counter' => $counter,
              'filter' => $filter,
              'noindex' => $element->key == 'dump_city')
          ) ?>
        <?php } ?>
        <?php $counter++; ?>
      <?php } ?>

      <button class="filter__mobile-show-btn js-toggle-mobile-filters"><?php echo $dataProvider->getTotalItemCount(); ?>
        предложений
      </button>

      <?php echo $form->end()?>

    </div>
  
    <?php if( $bannerList = Arr::get($this->getVarProxy(), 'productListFilterBanner') ) {?>

      <a class="vitrine-teaser vitrine-teaser--pos-2-1" <?php echo $banner->url ? 'href="'.$banner->url.'"' : ''?> <?php echo $banner->new_window ? ' target="__blank"' : ""?>>
        <?php if($banner->code) {?>
          <?php echo $banner->code?>
        <?php } else if($banner->image) {?>
          <img src="<?php echo $banner->image;?>" alt="">
        <?php }?>
      </a>
    <?php }?>
  
  
    <?php if( $bannerList = Arr::get($this->getVarProxy(), 'productListFilterBanner') ) {?>
      <div class="catalogue-page__filter-under-banner not-small-handheld">
        <?php foreach($bannerList as $banner){?>
          <a <?php echo $banner->url ? 'href="'.$banner->url.'"' : ''?> <?php echo $banner->new_window ? ' target="__blank"' : ""?> >
            <?php if($banner->code) {?>
              <?php echo $banner->code?>
            <?php } else if($banner->image) {?>
              <img src="<?php echo $banner->image;?>" alt="">
            <?php }?>
          </a>
        <?php }?>
      </div>
    <?php }?>

    <script>
      document.addEventListener('DOMContentLoaded', function() {

        $(document).off('click.setFilterPosition').on('click.setFilterPosition', '#filter-aside .js-checkbox', function() {
          window.filterLastCheckedElement = $(this).attr('for') ? $(this).attr('for') : $(this).data('id');
          window.filterOffset = -$(this).offset().top;
        });

        $('body').off('argillaFilterUpdated.getFilterPosition')
          .on('argillaFilterUpdated.getFilterPosition', function() {

            $('.js-toggle-filter-list').each(function() {
              var $spoiler = $(this).closest('.js-spoiler');
              var $ul = $spoiler.find('ul');
              if (localStorage.getItem('SPOILER_STATE_UL' + $spoiler.attr('id')) == 'true') {
                $ul.addClass('is-expanded');
              }
            });

            if ($('.filter-is-opened').length && filterLastCheckedElement) {
              var $elementToScroll = $('.js-checkbox[for="' + filterLastCheckedElement + '"]');
              if (!$elementToScroll.length) {
                $elementToScroll = $('.js-checkbox[data-id="' + filterLastCheckedElement + '"]');
              }
              $('#filter-aside').scrollTo($elementToScroll, { offset: filterOffset });
            }

        });

      });
    </script>

  </div>

<?php }?>

