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
         <?php /* <a href="#product-card__availability-popup" class="product-card__availability-btn btn orange-bordered-btn js-overlay only-small-handheld">Узнать о наличии</a>*/?>
        <div class="product-card__main-header">
          <?php if ( $model->dump == ProductDump::NOT_AVAILABLE ) { ?>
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
          <?php }?>
          <?php /* <a href="#product-card__availability-popup" class="product-card__availability-btn btn orange-bordered-btn js-overlay not-small-handheld">Узнать о наличии</a>*/?>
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
        <?php ViewHelper::header($model->getHeader(), 'h1', array('class' => 'product-card__caption subcaption'))?>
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
          <?php echo $this->getSampleRequestForm()->render();?>
        </div>
      </div>

      <div class="popup product-card__availability-popup" id="product-card__availability-popup">
        <div class="popup__inner">
          <button class="popup__close js-close-popup"></button>
          <div class="popup__title">Узнать о наличии</div>
          <form action="/" method="post">
            <div class="form-row">
              <div class="form-label">
                <label for="availability_name" class="required">Имя <span class="required">*</span></label>
              </div>
              <div class="form-field">
                <input placeholder="Ваше имя" class="inp" id="availability_name" type="text" />
                <div class="errorMessage"></div>
              </div>
            </div>
            <div class="form-row">
              <div class="form-label">
                <label for="availability_email">Необходимое количество</label>
              </div>
              <div class="form-field">
                <input class="inp" type="number" id="availability_email" type="text" />
                <div class="errorMessage"></div>
              </div>
            </div>
            <div class="form-row">
              <div class="form-label">
                <label for="availability_date">Срок поставки</label>
              </div>
              <div class="form-field">
                <input placeholder="Срок поставки" class="inp" id="availability_date" type="date" />
                <div class="errorMessage"></div>
              </div>
            </div>
            <div class="form-row">
              <div class="form-label">
                <label for="availability_phone">Контакт для связи</label>
              </div>
              <div class="form-field">
                <input placeholder="Телефон" class="inp" id="availability_phone" type="tel" maxlength="18" />
                <div class="errorMessage"></div>
              </div>
            </div>

            <div class="form-submit"><input class="submit-button btn orange-btn" value="Отправить" id="yw0_submit" name="submit" type="submit" /></div>
          </form>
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
        <li><a href="#laying">Укладка</a></li>
        <li><a href="#warranty">Гарантии</a></li>
        <?php if( $reviewsDataProvider->totalItemCount) {?>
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
            <?php echo $description;?>
          </div>
          <button class="text-spoiler__trigger js-toggle-spoiler js-scroll-to-closed-spoiler not-small-mobile"><span class="collapsed-text">Читать далее</span><span class="expanded-text">Свернуть</span></button>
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
            <div class="text-container small-text">

              <?php $deliveryText = !empty($model->section) && !empty($model->section->delivery) ? $model->section->delivery : $this->textTemplateRegister('card-delivery', '//default/product/card/delivery', [])?>
              <?php echo $deliveryText;?>
            </div>
          </div>
        </div>

        <div class="tabs-panel mobile-spoiler js-spoiler" id="payment">
          <div class="mobile-spoiler__header js-toggle-spoiler">Оплата<i class="icon"></i></div>
          <div class="mobile-spoiler__body js-spoiler-body">
            <?php echo $this->textTemplateRegister('card-payment', '//default/product/card/payment', []);?>
          </div>
        </div>

        <div class="tabs-panel laying-tab mobile-spoiler js-spoiler" id="laying">
          <div class="mobile-spoiler__header js-toggle-spoiler">Укладка<i class="icon"></i></div>
          <div class="mobile-spoiler__body js-spoiler-body">
            <div class="text-container small-text">
              <?php echo $this->textTemplateRegister('card-laying', '//default/product/card/laying', []);?>
            </div>
          </div>
        </div>

        <div class="tabs-panel warranty-tab mobile-spoiler js-spoiler" id="warranty">
          <div class="mobile-spoiler__header js-toggle-spoiler">Гарантии<i class="icon"></i></div>
          <div class="mobile-spoiler__body js-spoiler-body">
            <div class="text-container">
              <?php echo $this->textTemplateRegister('card-warranty', '//default/product/card/warranty', []);?>
            </div>
          </div>
        </div>

        <div class="tabs-panel mobile-spoiler js-spoiler" id="reviews">
          <?php if( $reviewsDataProvider->totalItemCount) {?>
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

  </div>
</div>

<?php // Критические стили для текущей страницы ?>
<?php Yii::app()->css->head('card-critical.css')?>

<?php // Критические стили для общих блоков, используемые на текущей странице как некритические ?>
<?php echo Yii::app()->css->link('vitrine-critical.css')?>
<?php echo Yii::app()->css->link('news-critical.css')?>
