<?php
/**
 * @var SearchController $this
 * @var FPagination $pages
 * @var string $query
 * @var CDataProvider $dataProvider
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
    <?php if( $dataProvider && $dataProvider->itemCount > 0 ) { ?>
      <h1 class="catalogue-page__caption caption">Результаты поиска по запросу: <?php echo $query?> <span class="caption-amount">Найдено <?php echo $dataProvider->totalItemCount; ?></span></h1>
    <?php } ?>
  </div>

  <div class="wrapper">

    <div class="catalogue-page__layout">
      <?php $this->renderPartial('/product/filter/_filters', $_data_);?>

      <?php if( $dataProvider->totalItemCount != 0 ) {?>
        <div class="catalogue-page__content">
            <?php $this->widget('FListView', [
              'id' => 'product_list',
              'pagerContainerTag' => null,
              'itemsCssClass' => 'vitrine  vitrine--catalogue',
              'dataProvider' => $dataProvider,
              'template' => ' {sorter} {items} <div class="catalogue-page__pager">{pager}</div>',
              'itemView' => '/product/_product_block',
              'ajaxUpdate' => 'filter-aside',
              'enableHistory' => true,
              'ajaxType' => 'POST',
              'pager' => [
                'htmlOptions' => ['class' => 'pager pager--bottom'],
                'class' => IASPager::class,
                'maxButtonCount' => 10,
                'itemsContainer' => '.vitrine',
                'showButtonNextAfter' => 0,
                'hideMobileCssClass' => 'not-small-mobile',
                'mobileSeparator' => '<li class="page page--separator">...</li>',
              ]
            ]);
            ?>
        </div>
      <?php } else {?>
        <div class="text-container" style="margin-top: 30px;">
          <p>По запросу <span class="bb"><?php echo $query?></span> совпадений не найдено.</p>
        </div>
      <?php }?>
      <?php if(!$dataProvider) { ?>
        <div class="text-container"><p>Введите запрос</p></div>
      <?php } ?>

    </div>

  </div>

</div>

<?php $this->renderOverride('_subscribe', $_data_);?>

<?php // Критические стили для текущей страницы ?>
<?php Yii::app()->css->head('catalogue-critical.css')?>
<?php Yii::app()->css->head('filter-critical.css')?>
<?php Yii::app()->css->head('vitrine-critical.css')?>

<?php /*
<div class="search-page">
  <?php if($dataProvider && $dataProvider->itemCount > 0 ) { ?>
    <?php $this->widget('FListView', array(
    'itemsCssClass' => 'vitrine tile-view',
    'dataProvider' => $dataProvider,
    'template' => '{items}<div class="catalogue-sorting bottom-sorting">{pager}</div>',
    'itemView' => '/product/_product_block',
    'pager' => array(
      'class' => 'FLinkPager',
      'maxButtonCount' => 5,
    )));
    ?>
  <?php } ?>
</div>

<?php if(!$dataProvider) { ?>
   <div class="wrapper nofloat"><div class="text-container m20"><p class="m50">Введите запрос</p></div></div>
<?php }else if( $dataProvider->totalItemCount == 0 && !empty($_GET['text']) ){?>
<div class="wrapper nofloat">
  <div class="text-container m20">
    <p class="m50">По запросу <span class="bb"><?php echo $query?></span> совпадений не найдено.</p>
    <p>
      Не нашли нужный артикул?
    </p>
    <p>
      Пришлите нам номер артикула, или ссылку на интересующую вас позицию и мы постараемся решить Ваш вопрос в лучшем виде.
    </p>
    <p>
      Свяжитесь с менеджером, сделаем всё возможное, что бы решить Ваш вопрос!
    </p>
    <?php if( ViewHelper::contact() ) {?>
      <?php foreach(ViewHelper::phones() as $phone) {?>
        <p class="bb">
          <a href="tel:<?php echo $phone->getClearPhone();?>">
            <?php echo $phone->value.' '.$phone->description;?>
          </a>
        </p>
      <?php }?>
    <?php } ?>
    <p class="m50">
      <a href="mailto:info@oboi-ma.ru">info@oboi-ma.ru</a>
    </p>
  </div>
</div>

<script type="text/javascript">
    document.addEventListener('DOMContentLoaded', function () {
        setTimeout(function () {
            window.tagManager.getYa().reachGoal('search404', {query: '<?php echo $query ?>'});
        }, 1000);
    });
</script>
<?php } ?>

 */?>
