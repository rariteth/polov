<?php
/**
 * @var IndexController $this
 * @var array $_data_
 * @var ProductCategory[] $popularCategories
 * @var BannerList $bannerList
 * @var \argilla\core\group\GroupList $publicationGroupList
 * @var \argilla\modules\news\models\News $item
 * @var BannerList $bannerSolutionsList
 */
?>

<?php $this->renderPartial('_rotator', ['bannerList' => $bannerList])?>

<?php if($advantages = $this->textBlock('main-advantages') ) {?>
  <section class="shop-features">
    <div class="wrapper">
      <div class="shop-features__list js-mobile-features-slider js-scrollbar">
        <?php echo $advantages;?>
      </div>
    </div>
  </section>
<?php }?>

<?php if($catalog = $this->textBlock('main-catalog') ) {?>
<section class="catalogue-groups">
  <div class="wrapper">
    <div class="catalogue-groups__caption caption">Каталог товаров</div>
    <?php echo $catalog;?>
  </div>
</section>
<?php }?>

<?php $this->renderPartial('_rotator_solutions', ['bannerList' => $bannerSolutionsList])?>

<?php if($services = $this->textBlock('main-services') ) {?>
  <section class="services-section">
  <div class="wrapper">
    <div class="services-section__caption caption">Наши услуги</div>
    <?php echo $services;?>
  </div>
</section>
<?php }?>

<?php if($this->beginCache('index/showcase', array('duration' => 300))) { ?>
  <?php $this->renderPartial('_showcase', array('showcase' => $this->getShowCase())); ?>
<?php $this->endCache(); } ?>

<?php if( $aboutCompany = $this->textBlockRegister('Текст О компании на главной') ) {?>
  <section class="about-company">
    <div class="wrapper">
      <?php echo $aboutCompany?>
    </div>
  </section>
<?php }?>

<section class="reviews-section">
  <div class="wrapper">
    <div class="reviews-section__header">
      <div class="caption">Отзывы о нас</div>
      <a class="reviews-section__more-link" href="">Смотреть все <i class="icon"></i></a>
    </div>
    <div class="reviews-list reviews-list--handheld-scroll js-mobile-reviews-slider">
      <div class="item">
        <div class="item__header">
          <div class="item__name">Максим К</div>
          <div class="item__date">02.02.2020</div>
        </div>
        <div class="item__body text-container">
          <p>
            Спасибо за&nbsp;быструю доставку и&nbsp;качественное обслуживание! Материал привезли в&nbsp;целости, коробок даже царапанных не&nbsp;было.
          </p>
          <p>
            Альпайн Флор&nbsp;&mdash; очень качественный и&nbsp;красивый материал. У&nbsp;многих знакомых лежит и&nbsp;все довольны
          </p>
        </div>
      </div>
      <div class="item">
        <div class="item__header">
          <div class="item__name">Максим К</div>
          <div class="item__date">02.02.2020</div>
        </div>
        <div class="item__body text-container">
          <p>
            Спасибо за&nbsp;быструю доставку и&nbsp;качественное обслуживание! Материал привезли в&nbsp;целости, коробок даже царапанных не&nbsp;было.
          </p>
          <p>
            Альпайн Флор&nbsp;&mdash; очень качественный и&nbsp;красивый материал. У&nbsp;многих знакомых лежит и&nbsp;все довольны
          </p>
        </div>
      </div>
      <div class="item">
        <div class="item__header">
          <div class="item__name">Максим К</div>
          <div class="item__date">02.02.2020</div>
        </div>
        <div class="item__body text-container">
          <p>
            Спасибо за&nbsp;быструю доставку и&nbsp;качественное обслуживание! Материал привезли в&nbsp;целости, коробок даже царапанных не&nbsp;было.
          </p>
          <p>
            Альпайн Флор&nbsp;&mdash; очень качественный и&nbsp;красивый материал. У&nbsp;многих знакомых лежит и&nbsp;все довольны
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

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
              <div class="news-list news-list--scroll js-mobile-news-slider">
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

<?php // Критические стили для текущей страницы ?>
<?php Yii::app()->css->head('homepage-critical.css')?>

<?php // Критические стили для общих блоков, используемые на текущей странице как некритические ?>
<?php echo Yii::app()->css->link('vitrine-critical.css')?>
<?php echo Yii::app()->css->link('reviews-critical.css')?>
<?php echo Yii::app()->css->link('news-critical.css')?>
