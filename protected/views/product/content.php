<?php
/**
 * @var ProductController $this
 * @var SActiveRecord $model
 * @var array $_data_
 * @var FArrayDataProvider $dataProvider
 * @var FArrayDataProvider $filterElementCollectionsDataProvider
 * @var string $filterElementCollectionsCategoryName
 * @var HeaderManager $headerManager
 * @var $bottom_banner Banner
 */
?>
<div class="catalogue-page">
  <div class="wrapper">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>

  <?php if (isset($model->brag) && !empty($model->brag)) { ?>
  <div class="attention-block">
    <div class="attention-block--content">
      <?php echo $model->brag; ?>
    </div>
  </div>
  <?php } ?>

  <div class="wrapper">
    <h1 class="catalogue-page__caption caption">
      <?php echo Yii::app()->meta->setHeader($headerManager->createHeader())?>
      <?php if( $hint = trim($this->getHeaderHint()) ) {?>
      <i class="text-hint">
        <div class="text-hint__content">
          <div class="text-container">
            <?php echo $hint;?>
          </div>
        </div>
      </i>
      <?php }?>
    </h1>
  </div>

  <div class="wrapper">

    <div class="catalogue-page__layout">
      <?php $this->renderPartial('filter/_filters', $_data_);?>

      <div class="catalogue-page__content">
        <?php /*
        <div class="catalogue-page__tags tags-list">
          <button class="item item--active">Жилые/Коммерческие помещения <i class="icon"></i></button>
          <button class="item">Толщина 5.5 (11)</button>
          <button class="item">Тёплый пол</button>
          <button class="item">Влагостойкость</button>
          <button class="item">Жилые/Коммерческие помещения</button>
          <button class="item">Тёплый пол</button>
          <button class="item">Влагостойкость</button>
        </div>
        */?>

        <?php if (true !== Arr::getValue($_data_, 'noProductList', false)) {?>
          <?php $this->widget('FListView', [
            'id' => 'product_list',
            'pagerContainerTag' => null,
            'itemsCssClass' => 'vitrine '.($this->isTable() ? ' vitrine--catalogue' : ' vitrine--lines'),
            'dataProvider' => $dataProvider,
            'template' => $this->renderPartial('_list_template', $_data_, true),
            'sorterTemplate' => '_sorting',
            'itemView' => $this->getViewTemplate(),
            'ajaxUpdate' => 'filter-aside',
            'enableHistory' => true,
            'ajaxType' => 'POST',
            'pager' => [
              'class' => 'IASPager',
              'maxButtonCount' => 10,
              'itemsContainer' => '.vitrine',
              'showButtonNextAfter' => 0
            ]
          ]);
          ?>
        <?php } ?>

<?php /*
        <div class="pager pager--bottom">
          <ul>
            <li class="previous"><a href=""></a></li>
            <li class="page"><a href="">1</a></li>
            <li class="page active"><a href="">2</a></li>
            <li class="page not-small-mobile"><a href="">3</a></li>
            <li class="page not-small-mobile"><a href="">4</a></li>
            <li class="page not-small-mobile"><a href="">5</a></li>
            <li class="page page--separator">...</li>
            <li class="page"><a href="">12</a></li>
            <li class="next"><a href=""></a></li>
          </ul>
        </div>
*/?>

<?php /*
        <div class="catalogue-page__text catalogue-page__text--bottom text-container text-spoiler js-spoiler">
          <p class="subcaption">
            Минерально-полимерная плитка &laquo;Альпин Флор&raquo; 43&nbsp;класса
          </p>
          <div class="text-spoiler__announce">
            <p>
              Каменный SPC ламинат Alpine Floor по&nbsp;эксплуатационным характеристикам предназначен для коммерческого применения: максимальный 43&nbsp;класс износостойкости (защитный слой 0,55&nbsp;мм)...
            </p>
          </div>
          <div class="text-spoiler__body js-spoiler-body">
            <p>
              Каменный SPC ламинат Alpine Floor по&nbsp;эксплуатационным характеристикам предназначен для коммерческого применения: максимальный 43&nbsp;класс износостойкости (защитный слой 0,55&nbsp;мм)...
            </p>
            <p>
              Каменный SPC ламинат Alpine Floor по&nbsp;эксплуатационным характеристикам предназначен для коммерческого применения: максимальный 43&nbsp;класс износостойкости (защитный слой 0,55&nbsp;мм)...
            </p>
          </div>
          <button class="text-spoiler__trigger js-toggle-spoiler"><span class="collapsed-text">Показать ещё</span><span class="expanded-text">Свернуть</span></button>
        </div>
*/?>

      </div>

    </div>

  </div>

</div>


<section class="subscribe-section">
  <div class="wrapper">
    <div class="subscribe-section__caption hero-caption">Будь первым</div>
    <div class="subscribe-section__text">
      <p>
        Подпишись и&nbsp;получай важную информацию о&nbsp;новинках, скидках, акциях первым! Никакого спама, обещаем.
      </p>
    </div>
    <form class="subscribe-form" action="/" method="post">
      <input class="inp" type="email" placeholder="E-mail">
      <button class="btn" type="submit"><i class="icon"></i></button>
    </form>
  </div>
</section>

<?php // Критические стили для текущей страницы ?>
<?php Yii::app()->css->head('catalogue-critical.css')?>
<?php Yii::app()->css->head('filter-critical.css')?>
<?php Yii::app()->css->head('vitrine-critical.css')?>

