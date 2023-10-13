<?php
/**
 * @var ProductController $this
 * @var Product $model
 * @var FActiveDataProvider $similarDataProvider
 * @var FActiveDataProvider $relatedDataProvider
 * @var FArrayDataProvider $publicationsDataProvider
 * @var FArrayDataProvider $viewedProductsDataProvider
 * @var FArrayDataProvider $giftsDataProvider
 * @var array $_data_
 * @var FForm $reviewsForm
 * @var CDataProvider $reviewsDataProvider
 * @var string $reviewsFormUrl
 */

$H1 = Yii::app()->meta->setHeader($model->getHeader());
$this->registerSocialShare($model->getHeader() , $model->getImage(), Yii::app()->meta->getDescription(), 600);
?>

<?php
$image = $model->getImage();
Yii::app()->clientScript->registerLinkTag('preload', null, $image->big, null, ['as'=>'image']);
?>

<div class="wrapper">
  <?php $this->renderPartial('/_breadcrumbs');?>
</div>

<div class="product-card">
  <div class="wrapper">

    <section class="product-card__layout">
      <?php $this->renderPartial('one/_gallery', $_data_)?>
      
      <div class="product-card__main">

        <div class="product-card__availability product-card__availability--not-avail only-small-handheld">
          Данный товар снят с продажи
        </div>
        
        <div class="product-card__main-header">
          <?php if( $model->category &&  $model->category->image ) {?>
            <a class="product-card__producer" href="<?php echo $model->category->getUrl();?>">
              <img src="<?php echo $model->category->image->pre;?>" alt="">
            </a>
          <?php }?>
        </div>

        <h1  class="product-card__caption subcaption"><?php echo $H1 ?></h1>
        
        <div class="product-card__article">Артикул: <?php echo ($model->getSomeOffer() ? $model->getSomeOffer()->getArticul() : $model->getArticul()); ?></div>

        <div class=" product-card__availability--not-avail bb m30">
          Данный товар снят с продажи
        </div>
        
        <?php $this->renderPartial('one/_parameters', array('parameters' => $model->getParametersCardWithFilterLinks(), 'model' => $model))?>
      </div>

    </section>

    <section class="tabs tabs--default tabs--mobile-spoilers card-tabs js-tabs">

      <ul class="tabs-nav">
        <?php if( $description = $model->content ) {?>
          <li><a href="#description">Описание</a></li>
        <?php }?>
        <?php if( $publicationsDataProvider->itemCount ) {?>
          <li><a href="#articles">Статьи</a></li>
        <?php }?>
        
        <?php if($assignmentContent = $this->getAssignmentContent('card-packing', [$model->section, $model->type])){?>
          <li><a href="#laying">Укладка</a></li>
        <?php }?>
        <?php if( $reviewsDataProvider->totalItemCount  > 0) {?>
          <li><a href="#reviews">Отзывы <span>(<?php echo $reviewsDataProvider->totalItemCount;?>)</span></a></li>
        <?php } ?>
      </ul>

      <div class="tabs-content">

        <?php if( $description ) {?>
        <div class="tabs-panel mobile-spoiler text-spoiler js-spoiler" id="description">
          <div class="mobile-spoiler__header js-toggle-spoiler">Описание<i class="icon"></i></div>
          <div class="mobile-spoiler__body text-spoiler__body text-container js-spoiler-body">
            <?php if( $model->section ) {?>
              <?php if( $manuals = $model->section->getAssociationForMe(\argilla\modules\news\models\News::class)->getModels(new CDbCriteria(['condition' => 't.visible = 1'])) ) {?>
                <?php foreach($manuals as $manual) {?>
                  <a class="product-card__instruction-link" href="<?php echo $manual->getUrl();?>"><i class="icon"></i>Инструкции по укладке</a>
                  <?php }?>
              <?php }?>
            <?php }?>
            <?php echo $description;?>
          </div>
          <?php /* <button class="text-spoiler__trigger js-toggle-spoiler js-scroll-to-closed-spoiler not-small-mobile"><span class="collapsed-text">Читать далее</span><span class="expanded-text">Свернуть</span></button> */?>
        </div>
        <?php }?>

        <?php if( $publicationsDataProvider->itemCount ) {?>
        <div class="tabs-panel mobile-spoiler js-spoiler" id="articles">
          <div class="mobile-spoiler__header js-toggle-spoiler">Статьи<i class="icon"></i></div>
          <div class="mobile-spoiler__body js-spoiler-body">
            <?php
            /**
             * @var FListView $listView
             */
            $listView = $this->widget('FListView', array(
              'id' => 'product_list',
              'dataProvider' => $publicationsDataProvider,
              'itemsTagName' => null,
              'pagerContainerTag' => null,
              'itemView' => '/news/_view',
              'template' => '{items}',
              'htmlOptions' => array('class' => 'news-list news-list--scroll js-mobile-news-slider'),
              'enableHistory' => true,
              'ajaxType' => 'POST',
            )); ?>
          </div>
        </div>
        <?php }?>

         <?php if($assignmentContent){?>
          <div class="tabs-panel laying-tab mobile-spoiler js-spoiler" id="laying">
            <div class="mobile-spoiler__header js-toggle-spoiler">Укладка<i class="icon"></i></div>
            <div class="mobile-spoiler__body js-spoiler-body">
              <div class="text-container small-text">
                <?php echo $assignmentContent ?>
              </div>
            </div>
          </div>
        <?php }?>

        <div class="tabs-panel mobile-spoiler js-spoiler" id="reviews">
          <?php if( $reviewsDataProvider->totalItemCount  > 0) {?>
            <div class="mobile-spoiler__header js-toggle-spoiler">Отзывы <span><?php echo $reviewsDataProvider->totalItemCount;?></span><i class="icon"></i></div>
          <?php } else {?>
            <div class="mobile-spoiler__header js-toggle-spoiler">Отзывы<i class="icon"></i></div>
          <?php }?>
          <div class="mobile-spoiler__body js-spoiler-body">
            <div class="product-reviews">
              <?php if(  $reviewsDataProvider->totalItemCount ) {?>
              <div class="product-reviews-content">
                <div class="product-reviews-caption h3 big">Все отзывы</div>
                <?php $listView = $this->widget(FListView::class, [
                    'id' => 'review_list',
                    'dataProvider' => $reviewsDataProvider,
                    'itemView' => '/review/_product_review',
                    //'template' => '{items}{pager}',
                    'template' => '{items}',
                    'htmlOptions' => array('class' => 'product-reviews-list'),
                    'itemsCssClass' => 'list-view',
                    'pagerCssClass' => 'pager',
                    'enableHistory' => false,
                  //  'ajaxType' => 'POST',
                  //  'ajaxUpdate' => 'review_list',
                    ]); ?>
<?php /*                <button class="product-reviews-more-link">Показать ещё 10 отзывов</button>*/ ?>
              </div>
              <?php }?>
            </div>
          </div>
        </div>

      </div>

    </section>

    <?php if( $similarDataProvider->itemCount > 0 ) {?>
      <section class="vitrine-section">
        <div class="vitrine-section__caption subcaption">Аналоги в наличии</div>
        <?php $this->widget('FListView', [
          'pagerContainerTag' => null,
          // 'itemsCssClass' => 'vitrine vitrine--two-lines vitrine--handheld-scroll js-mobile-vitrine-slider',
          'itemsCssClass' => 'vitrine vitrine--two-lines vitrine--handheld-scroll css-mobile-vitrine-slider',
          'dataProvider' => $similarDataProvider,
          'template' => '{items}',
          'itemView' => '/product/_product_block',
        ]);
        ?>
      </section>
    <?php } ?>
    
  </div>
</div>

<?php // Критические стили для текущей страницы ?>
<?php Yii::app()->css->head('card-critical.css')?>

<?php // Критические стили для общих блоков, используемые на текущей странице как некритические ?>
<?php echo Yii::app()->css->link('vitrine-critical.css')?>
<?php echo Yii::app()->css->link('news-critical.css')?>
