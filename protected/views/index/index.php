<?php
/**
 * @var IndexController $this
 * @var array $_data_
 * @var ProductCategory[] $popularCategories
 * @var BannerList $bannerList
 * @var \argilla\core\group\GroupList $publicationGroupList
 * @var \argilla\modules\news\models\News $item
 * @var BannerList $bannerSolutionsList
 * @var \argilla\modules\review\models\Review[] $reviewList
 */
?>

<?php $this->renderPartial('_rotator', ['bannerList' => $bannerList])?>

<?php if($advantages = $this->textBlock('main-advantages') ) {?>
  <section class="shop-features">
    <div class="wrapper">
      <div class="shop-features__list<?php if( !isset($_GET['speed_test']) ) { ?> js-mobile-features-slider js-scrollbar<?php } ?>">
        <?php echo $advantages;?>
      </div>
    </div>
  </section>
<?php }?>

<?php if($catalog = $this->textBlock('main-catalog') ) {?>
<section class="catalogue-groups">
  <div class="wrapper">
    <div class="catalogue-groups__caption caption">Каталог товаров</div>
    <?php
      $find_city = array(); 
      foreach($this->citys as $city) {
        $find_city[] = 'href="'.$city->url;
      }
    ?>
    <?php echo str_replace($find_city, 'href="'.$this->curcity['url'], $catalog);?>
  </div>
</section>
<?php }?>

<?php if($this->beginCache('index/showcase', array('duration' => 300))) { ?>
  <?php $this->renderPartial('_showcase', array('showcase' => $this->getShowCase())); ?>
<?php $this->endCache(); } ?>

<?php if( $publicationGroupList->isNotEmpty() ) {?>
  <section class="news-section">
    <div class="wrapper">
      <div class="tabs tabs--default tabs--big tabs--compact tabs--handheld-list js-tabs">

        <ul class="tabs-nav">
          <?php foreach($publicationGroupList->getAllFilled() as $group) {?>
            <li><a href="#<?php echo $group->getId();?>"><?php echo $group->getName();?></a></li>
          <?php }?>
        </ul>

        <div class="tabs-content">
          <?php foreach($publicationGroupList->getAllFilled() as $group) {?>
            <div class="tabs-panel" id="<?php echo $group->getId();?>">
              <div class="tabs-handheld-header">
                <div class="tabs-handheld-caption"><?php echo $group->getName();?></div>
                <a class="vitrine-more" href="<?php echo $group->getProperty('url')?>">Смотреть все <i class="icon"></i></a>
              </div>
              <div class="news-list news-list--scroll<?php if( !isset($_GET['speed_test']) ) { ?> js-mobile-news-slider<?php } ?>">
                <?php foreach($group->getLimitedItems(4) as $item) {?>
                    <?php $this->renderPartial('_news', ['item' => $item]);?>
                <?php }?>
              </div>
              <a class="news-list__more-link only-desktop" href="<?php echo $group->getProperty('url')?>">Смотреть все <i class="icon"></i></a>
            </div>
          <?php }?>
        </div>

      </div>
    </div>
  </section>
<?php }?>

<?php $this->renderOverride('_subscribe', $_data_);?>

<?php $this->renderPartial('_rotator_solutions', ['bannerList' => $bannerSolutionsList])?>

<?php if($services = $this->textBlock('main-services') ) {?>
  <section class="services-section">
  <div class="wrapper">
    <div class="services-section__caption caption">Наши услуги</div>
    <?php echo $services;?>
  </div>
</section>
<?php }?>

<?php if( $reviewList ) {?>
  <section class="reviews-section">
    <div class="wrapper">
      <div class="reviews-section__header">
        <div class="caption">Отзывы о нас</div>
        <a class="reviews-section__more-link" href="<?php echo $this->createUrl('review/index')?>">Смотреть все <i class="icon"></i></a>
      </div>
      <div class="reviews-list reviews-list--handheld-scroll<?php if( !isset($_GET['speed_test']) ) { ?> js-mobile-reviews-slider<?php } ?>">
        <?php foreach($reviewList as $review) {?>
          <?php $this->renderPartial('review/_view', ['data' => $review]);?>
        <?php }?>
      </div>
    </div>
  </section>
<?php }?>

<?php if( $aboutCompany = $this->textBlockRegister('Текст О компании на главной') ) {?>
  <section class="about-company">
    <div class="wrapper">
      <?php echo $aboutCompany?>
    </div>
  </section>
<?php }?>

<?php // Критические стили для текущей страницы ?>
<?php Yii::app()->css->head('homepage-critical.css')?>

<?php // Критические стили для общих блоков, используемые на текущей странице как некритические ?>
<?php echo Yii::app()->css->link('vitrine-critical.css')?>
<?php echo Yii::app()->css->link('reviews-critical.css')?>
<?php echo Yii::app()->css->link('news-critical.css')?>
