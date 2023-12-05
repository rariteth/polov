<?php
use argilla\modules\news\controllers\NewsController;
use argilla\modules\news\models\News;
use argilla\modules\news\models\NewsSection;
/**
 * @var NewsController $this
 * @var News $model
 * @var News[] $relatedItems
 * @var FArrayDataProvider $relatedProductDataProvider
 */
?>
  <div class="article-content-page">
    <div class="wrapper">
      <?php $this->renderPartial('/_breadcrumbs');?>
    </div>

    <div class="wrapper">
      <h1 class="article-content-page__caption subcaption">
        <?php echo Yii::app()->meta->setHeader($model->name)?>
      </h1>
      <div class="article-content-page__info">
          <?php /* <time class="article-content-page__date" datetime="<?php echo $model->getFormatDate('Y-m-d')?>"><?php echo $model->getFormatDate()?></time> */?>
      <div class="article-content-page__views"><?php echo \argilla\modules\viewCounter\ViewCounter::getInstance($model)->increaseAndGetAmount();?></div>

      </div>
    </div>

    <div class="wrapper">

      <div class="article-content-page__text-container text-container">
        <?php echo $model->content?>
        <div class="vitrine article--vitrine">
          <?php for ($i=0; $i < 3; $i++) { ?>
            <div class="product">
              <a class="product__image" href="/p-laminat_spc_fargo_classic_65w965_dub_florenciya/">
                <img class="" src="/i/default.png" data-src="/i/default.png" alt="Кварцевый ламинат Fargo Classic 65W965 Дуб Флоренция" />
              </a>

              <div class="product__icons action-icons">
                <div class="item item--discount item--discount-red">-30%</div>
                <div class="item hint-anchor" style="background-image: url(/f/product/feature/obrazec.svg) !important;">
                  <div class="hint-content data-hint-content" data-content='<div class="bb m3">Есть образец в салоне</div><div class="text-container"><p>Салоны находятся в&nbsp;Москве и&nbsp;Одинцово</p></div>'></div>
                </div>
                <div class="item hint-anchor" style="background-image: url(/f/product/feature/spc.svg) !important;">
                  <div class="hint-content data-hint-content" data-content='<div class="bb m3">SPС ламинат</div><div class="text-container"><p>SPC напольные и настенные покрытия обладают повышенной жёсткостью при укладке на не очень ровные основания, совместимы с любыми типами «тёплых полов».&nbsp;<a href="/articles/spc/">Подробно</a>&nbsp;об SPC</p></div>'></div>
                </div>
                <div class="item hint-anchor" style="background-image: url(/f/product/feature/podlozka.svg) !important;" aria-expanded="false">
                  <div class="hint-content data-hint-content" data-content='<div class="bb m3">Укладка на специальную подложку</div><div class="text-container"><p>При укладке SPC ламината рекомендуется использовать специальную подложку. Вы избавитесь от посторонних звуков при ходьбе и сгладите незначительные неровности основания (стяжки). В некоторых коллекциях подложка есть в структуре</p></div>'></div>
                </div>
              </div>

              <div class="product__name">
                <a href="/p-laminat_spc_fargo_classic_65w965_dub_florenciya/">Кварцевый ламинат Fargo Classic 65W965 Дуб Флоренция</a>
              </div>
              <div class="product__description">Замковые соединения, 34 класс, 150х1220х3,5/0,3 мм, Фаска 4V</div>

              <div class="product__footer">
                <div class="product__price">
                  <div class="old-price">1 690 руб.</div>
                  <div class="price">1 190 руб.</div>
                </div>
                <div class="product__unit">/ м2</div>
                <a data-id="2566"
                  data-type="product_offer"
                  data-price="1190"
                  data-btn-index="product-14946"
                  data-min-value="1"
                  data-amount="1"
                  class="product__buy-button to-basket"
                  data-articul="10035"
                  data-do-not-add="0"
                  data-go-collection="1"
                  data-not-added-text="0JrRg9C/0LjRgtGM"
                  data-added-text="0JIg0LrQvtGA0LfQuNC90YM="
                  href="#">Купить
                </a>
              </div>

              <div class="product__item-price">
                <span class="nowrap">2 816 руб./уп. - 2.2 м2</span>
              </div>

              <div class="product__actions">
                <a data-id="14946" data-type="product" data-price="1190" data-btn-index="product-14946" data-min-value="1" data-amount="1" class="item item--favorite to-favorite" data-do-not-add="0" data-remove-toggle="0" href="#"></a>
                <a data-id="14946" data-type="product" data-price="1190" data-btn-index="product-14946" data-min-value="1" data-amount="1" class="item item--compare to-compare" data-do-not-add="0" data-remove-toggle="0" href="#"></a>
                <a class="item item--zoom js-ajax-overlay"
                  href="#quick-view-popup"
                  data-ajax-url="/p-laminat_spc_fargo_classic_65w965_dub_florenciya/"
                  data-replase="quick-view-data"
                  data-all-update="1"
                  data-event="click"
                  data-event-name="detailsClick">
                </a>
              </div>
            </div>
          <?php }?>
        </div>
      </div>

      <?php $this->renderPartial('_feedback', $_data_);?>

      <?php $this->renderPartial('_related_products', $_data_);?>

      <?php $this->renderPartial('_related_items', ['model' => $model, 'relatedItems' => $relatedItems]);?>

    </div>

    <nav class="articles-navigation js-articles-nav" style="display: none">
      <span class="articles-navigation__title">Содержание</span>
      <ol></ol>
    </nav>

  </div>

<?php $this->renderOverride('_subscribe', $_data_);?>

<?php // Критические стили для текущей страницы ?>
<?php Yii::app()->css->head('news-critical.css')?>

<?php // Критические стили для общих блоков, используемые на текущей странице как некритические ?>
<?php echo Yii::app()->css->link('vitrine-critical.css')?>
