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
$productId = $model->getAttribute('id');
$cityId = $this->curcity['id'];
$isActive = ViewHelper::isProductActiveByCurrentCity($productId, $cityId);
if(!$isActive)
{
	throw new CHttpException(404, 'Некорректный запрос.');
}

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

    <div class="product-card_before_header">
      <h1  class="product-card__caption subcaption"><?php echo $H1 ?></h1>
      <div class="product-card__main-header">
          <?php /* if ( $model->dump == ProductDump::NOT_AVAILABLE ) { ?>
            <div class="product-card__availability product-card__availability--not-avail not-small-handheld">
              Нет в наличии
              <?php $this->renderPartial('components/hint', ['hint' => $this->textBlock('hint-not-available')]);?>
            </div>
          <?php } else if ( $model->dump == ProductDump::AVAILABLE_ORDER ) { ?>
            <div class="product-card__availability product-card__availability--not-avail not-small-handheld">
              Под заказ
              <?php $this->renderPartial('components/hint', ['hint' => $this->renderPartial('/default/product/default_card_hint', null, true)]);?>
            </div>
          <?php } else { ?>
            <div class="product-card__availability product-card__availability--avail not-small-handheld">
              В наличии
              <?php $this->renderPartial('components/hint', ['hint' => $this->textBlock('hint-available')]);?>
            </div>
          <?php } */?>

          <?php //echo $this->basket->ui->getDumpOrderUI()->button(['product_id' => $model->id], 'Узнать о наличии', ['class' => 'product-card__availability-btn btn orange-bordered-btn not-small-handheld'])?>

          <div class="product-card__actions">
            <?php echo $this->favorite->ui->buttonAdd(
                $model,
                [
                  '<i class="icon">'.svg('/i/favorite-icon-lines.svg').'</i>В избранное',
                  '<i class="icon">'.svg('/i/favorite-icon-lines.svg').'</i>В избранном'
                ],
                array('class' => 'item item--favorite', 'encode' => false),
                \argilla\collection\ui\FavoriteUI::BT_TOGGLE
              )?>
            <?php echo $this->compare->ui->buttonAdd(
                $model,
                [
                  '<i class="icon">'.svg('/i/compare-icon-lines.svg').'</i>Сравнить',
                  '<i class="icon">'.svg('/i/compare-icon-lines.svg').'</i>В сравнении',
                ],
                array('class' => 'item item--compare'),
                \argilla\collection\ui\FavoriteUI::BT_TOGGLE
              )?>
          </div>

          <?php if( $model->category &&  $model->category->image ) {?>
            <a class="product-card__producer" href="<?php echo $model->category->getUrl();?>">
              <img src="<?php echo $model->category->image->pre;?>" alt="">
            </a>
          <?php }?>
        </div>
    </div>

    <section class="product-card__layout">
      <?php $this->renderPartial('one/_gallery', $_data_)?>

      <?php $this->renderPartial('gift/_gifts', ['dataProvider' => $giftsDataProvider])?>

      <div class="product-card__main">
        <?php if ( $model->dump == ProductDump::NOT_AVAILABLE ) { ?>
          <div class="product-card__availability product-card__availability--not-avail only-small-handheld">
            Нет в наличии
            <?php $this->renderPartial('components/hint', ['hint' => $this->textBlock('hint-not-available')]);?>
          </div>
        <?php } else if ( $model->dump == ProductDump::AVAILABLE_ORDER ) { ?>
          <div class="product-card__availability product-card__availability--not-avail only-small-handheld">
            Под заказ
            <?php $this->renderPartial('components/hint', ['hint' => $this->renderPartial('/default/product/default_card_hint', null, true)]);?>
          </div>
        <?php } else { ?>
          <div class="product-card__availability product-card__availability--avail only-small-handheld">
            В наличии
            <?php $this->renderPartial('components/hint', ['hint' => $this->textBlock('hint-available')]);?>
          </div>
        <?php }?>

        <?php //echo $this->basket->ui->getDumpOrderUI()->button(['product_id' => $model->id], 'Узнать о наличии', ['class' => 'product-card__availability-btn btn orange-bordered-btn only-small-handheld'])?>

        <?php Yii::app()->meta->registerVar('цена', $model->getPrice().' руб.');?>
        <div class="product-card__article">Артикул: <?php echo ($model->getSomeOffer() ? $model->getSomeOffer()->getArticul() : $model->getArticul()); ?></div>
        <?php $this->renderPartial('one/_commerce', $_data_);?>
        <?php $this->renderPartial('one/_parameters', array('parameters' => $model->getParametersCardWithFilterLinks(), 'model' => $model))?>
      </div>
      <div class="product-card__photos">
        <span class="product-card__photos-title">Мы можем сфотографировать образец и выслать вам</span>
        <a href="#product-card__photos-popup" class="product-card__photos-btn btn orange-bordered-btn js-overlay">Хочу фото образца</a>
      </div>

      <div class="popup product-card__photos-popup" id="product-card__photos-popup">
        <div class="popup__inner">
          <button class="popup__close js-close-popup"></button>
          <div class="popup__title">Фото образцов</div>
          <?php
            $form = $this->getSampleRequestForm();
            $form->model->product_id = $model->id;
            echo $form->render();
          ?>
        </div>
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
        <li><a href="#delivery">Доставка</a></li>
        <li><a href="#payment">Оплата</a></li>

        <?php if($assignmentContent = $this->getAssignmentContent('card-packing', [$model->section, $model->type])){?>
          <li><a href="#laying">Укладка</a></li>
        <?php }?>

        <li><a href="#warranty">Гарантии</a></li>
        <?php if( /*$reviewsDataProvider->totalItemCount*/false) {?>
          <li><a href="#reviews">Отзывы <span>(<?php echo $reviewsDataProvider->totalItemCount;?>)</span></a></li>
        <?php } else {?>
          <li><a href="#reviews">Отзывы</a></li>
        <?php }?>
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
            <?php
            $find_city = array('в Москве');
            $search_city_tag = 'msk';
            foreach($this->citys as $city) {
              $find_city[] = 'в г.'.$city->name;
              $search_city_tag .= $city->url . '|';
            }
            preg_match_all('~##('.trim($search_city_tag, '|').')##~sim', $description, $region_text);
            ?>
            <?php if(empty($region_text[0])) echo str_replace($find_city, 'в г.'.$this->curcity['name'], $description);
            else{
              if(!empty($this->curcity['url']))
                $c_search = array_search(trim($this->curcity['url'],'/'), $region_text[1]);
              $current_text = preg_split('~##('.trim($search_city_tag, '|').')##~sim', $description);
              if(empty($this->curcity['url'])) echo $current_text[1];
              else if(!empty($c_search) && $c_search > 0) echo $current_text[$c_search + 1];
            }
            ?>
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

        <div class="tabs-panel delivery-tab mobile-spoiler js-spoiler" id="delivery">
          <div class="mobile-spoiler__header js-toggle-spoiler">Доставка<i class="icon"></i></div>
          <div class="mobile-spoiler__body js-spoiler-body">
            <?php $this->renderPartial('one/_delivery', $_data_);?>
          </div>
        </div>

        <div class="tabs-panel mobile-spoiler js-spoiler" id="payment">
          <div class="mobile-spoiler__header js-toggle-spoiler">Оплата<i class="icon"></i></div>
          <div class="mobile-spoiler__body js-spoiler-body">
            <?php echo $this->textTemplateRegister('card-payment', '//default/product/card/payment', []);?>
          </div>
        </div>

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

        <div class="tabs-panel warranty-tab mobile-spoiler js-spoiler" id="warranty">
          <div class="mobile-spoiler__header js-toggle-spoiler">Гарантии<i class="icon"></i></div>
          <div class="mobile-spoiler__body js-spoiler-body">
            <div class="text-container">
              <?php echo $this->textTemplateRegister('card-warranty', '//default/product/card/warranty', []);?>
            </div>
          </div>
        </div>

        <div class="tabs-panel mobile-spoiler js-spoiler" id="reviews">
          <?php if( /*$reviewsDataProvider->totalItemCount*/ false) {?>
            <div class="mobile-spoiler__header js-toggle-spoiler">Отзывы <span><?php echo $reviewsDataProvider->totalItemCount;?></span><i class="icon"></i></div>
          <?php } else {?>
            <div class="mobile-spoiler__header js-toggle-spoiler">Отзывы<i class="icon"></i></div>
          <?php }?>
          <div class="mobile-spoiler__body js-spoiler-body">
            <div class="product-reviews">
              <div class="product-reviews-form">
                <button class="h3 big product-reviews-form-toggler js-toggle-reviews-form js-ajax-page-form"
                        data-replase="js-ajax-data-review"
                        data-type="post"
                        data-ajax-url="<?php  echo $reviewsFormUrl?>"
                        data-ajax-params =<?php echo json_encode(['model' => get_class($model), 'modelId' => $model->primaryKey])?>  >
                  Оставить отзыв <i class="icon"></i>
                </button>
                <script>
                  document.addEventListener('DOMContentLoaded', function() {
                    $('.js-toggle-reviews-form').click(function() {
                      $(this).closest('.product-reviews-form').toggleClass('is-expanded');
                    });
                  });
                </script>

                <?php //форма для отзыва AJAX подгрузка ?>
                <div id="js-ajax-data-review"></div>

              </div>

              <div class="product-reviews-content">
              <?php if(  /*$reviewsDataProvider->totalItemCount*/false ) {?>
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
              <?php }?>
              <div class="sw-app" data-app="8f4255fb2c4035d555ec82d3631fff98"></div>
              </div>
            
            </div>
          </div>
        </div>

      </div>

    </section>

    <?php if( $similarDataProvider->itemCount > 0 ) {?>
      <section class="vitrine-section">
        <div class="vitrine-section__caption subcaption">Аналоги</div>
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


    <?php if( $relatedDataProvider->itemCount > 0 ) {?>
      <section class="vitrine-section">
        <div class="vitrine-section__caption subcaption">Сопутствующие товары</div>
        <?php $this->widget('FListView', [
          'pagerContainerTag' => null,
          // 'itemsCssClass' => 'vitrine vitrine--two-lines vitrine--handheld-scroll js-mobile-vitrine-slider',
          'itemsCssClass' => 'vitrine vitrine--two-lines vitrine--handheld-scroll css-mobile-vitrine-slider',
          'dataProvider' => $relatedDataProvider,
          'template' => '{items}',
          'itemView' => '/product/_product_block',
        ]);
        ?>
      </section>
    <?php } ?>

    <?php if( $viewedProductsDataProvider->itemCount > 0 ) {?>
      <section class="vitrine-section">
        <div class="vitrine-section__caption subcaption">Просмотренные товары</div>
        <?php $this->widget('FListView', [
          'pagerContainerTag' => null,
          // 'itemsCssClass' => 'vitrine vitrine--two-lines vitrine--handheld-scroll js-mobile-vitrine-slider',
          'itemsCssClass' => 'vitrine vitrine--two-lines vitrine--handheld-scroll css-mobile-vitrine-slider',
          'dataProvider' => $viewedProductsDataProvider,
          'template' => '{items}',
          'itemView' => '/product/_product_block',
        ]);
        ?>
      </section>
    <?php }?>
  
    <?php $this->renderPartial('/review/_view_items', ['data' => $_data_]);?>

  </div>
</div>
<div class="product_fixed_panel">
  <div class="product_fixed_panel_wrap wrapper">
    <div class="prod_panel_body">
      <div class="prod_panel_img">
        <?php if( $image = $model->getImage() ) { ?>
            <img src="<?php echo $image->pre?>" alt="<?php echo CHtml::encode($model->getHeader());?>">
        <?php }?>
      </div>
      <div class="prod_panel_info">
        <div class="prod_panel_name"><?php echo CHtml::encode($model->getHeader());?></div>
        <div class="prod_panel_icons">
          <div class="product-card__actions"></div>
          <div class="prod_panel_soc">
            <a href="<?php echo $this->getCopyright('wa');?>" target="_blank"><img src="/i/whatsapp.svg" alt="whatsapp" title="whatsapp" width="28px"></a>
            <a href="<?php echo $this->getCopyright('tg');?>" target="_blank"><img src="/i/Telegram.svg" alt="telegram" title="telegram" width="28px"></a>
          </div>
        </div>
      </div>
    </div>
    <div class="prod_panel_btns">

    </div>
  </div>
</div>
<div class="product_fixed_btn"><span>Заказать в один клик</span></div>

<?php // Критические стили для текущей страницы ?>
<?php Yii::app()->css->head('card-critical.css')?>

<?php // Критические стили для общих блоков, используемые на текущей странице как некритические ?>
<?php echo Yii::app()->css->link('vitrine-critical.css')?>
<?php echo Yii::app()->css->link('news-critical.css')?>
<script src="https://res.smartwidgets.ru/app.js" defer></script>