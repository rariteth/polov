<?php
/**
 * @var ProductController $this
 * @var SActiveRecord|ProductSection $model
 * @var array $_data_
 * @var string $vitrineTextTop
 * @var string $vitrineTextBottom
 */
if($_SERVER['REQUEST_URI'] != '/discounts/' && $_SERVER['REQUEST_URI'] != '/novelties/' && $_SERVER['REQUEST_URI'] != '/leaders/')
{
	$categoryId = $model->getAttribute('id');
	$cityId = $this->curcity['id'];
	$isActive = ViewHelper::isSectionActiveByCurrentCity($categoryId, $cityId);
	if(!$isActive)
	{
		throw new CHttpException(404, 'Некорректный запрос.');
	}
}
?>

<?php $this->renderPartial('_tag_list', array_merge($_data_, ['menu' => $this->getMenuBuilder()->getTopMenuFromCurrentUrl()]));?>

  <?php $text = $model instanceof SActiveRecord ? $this->getModelText($model) : $this->getText();  ?>
  <?php if($this->isFirstPage() && $text ) { ?>
    <div class="catalogue-page__text catalogue-page__text--bottom text-container m25">
      <div class="text-spoiler__announce">
        <?php echo $text?>
      </div>
    </div>
  <?php } ?>

  {sorter}

  {items}

  <div id="next-page"></div>

  <div class="catalogue-page--pager">
    {pager}
  </div>

  <?php if( ($text = $this->getBottomText()) && $this->isFirstPage() ) { ?>
    <div class="catalogue-page__text catalogue-page__text--bottom text-container text-spoiler js-spoiler js-save-spoiler-state" id="spoiler-<?php echo md5('catalogue-page__text--bottom'.Yii::app()->request->url) ?>">
      <div class="text-spoiler__body js-spoiler-body">
        <?php echo $text?>
      </div>
      <?php /* <button class="text-spoiler__trigger js-toggle-spoiler js-scroll-to-closed-spoiler"><span class="collapsed-text">Читать далее</span><span class="expanded-text">Свернуть</span></button>*/?>
    </div>
  <?php } ?>


  <?php if( $bannerList = Arr::get($this->getVarProxy(), 'productListFilterBanner') ) {?>
    <div class="catalogue-page__filter-under-banner only-small-handheld">
      <?php foreach($bannerList as $banner){?>
        <a <?php echo $banner->url ? 'href="'.$banner->url.'"' : ''?> <?php echo $banner->new_window ? ' target="__blank"' : ""?> >
          <?php if($banner->code) {?>
            <?php echo $banner->code?>
          <?php } else if($banner->image) {?>
            <img src="<?php echo $banner->mobileImage ? $banner->mobileImage : $banner->image ?>" alt="">
          <?php }?>
        </a>
      <?php }?>
    </div>
  <?php }?>

  <?php $this->renderPartial('_tag_list', array_merge($_data_, ['menu' => $this->getMenuBuilder()->getBottomMenuFromCurrentUrl(), 'cssClass' => 'catalogue-page__tags--bottom']));?>


<script language="JavaScript">
  document.addEventListener('DOMContentLoaded', function() {
    $(document).on('yiiListViewUpdated', function() {
      $('html, body').animate({
      scrollTop: $('#product_list').offset().top - $('.header').height() - 15
      }, 10, 'linear');
    });
  });
</script>