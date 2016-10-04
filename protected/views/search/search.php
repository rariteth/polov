<?php
/**
 * @var SearchController $this
 * @var FPagination $pages
 * @var string $query
 */
?>
<div class="wrapper level-1-paddings group double-m">
  <div class="normal-m">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>

  <form action="<?php echo ($this->createUrl('search/index'))?>" method="get" class="form search-results-form normal-m">
    <?php $this->widget('PredictiveSearchWidget', array(
      'name' => 'text',
      'url' => $this->createUrl('search/predictive'),
      'value' => $query,
      'htmlOptions' => array(
        'class' => 'inp search-inp',
        'title' => 'Поиск товара...',
        'placeholder' => 'Поиск товара...',
      )));
    ?>
    <input type="submit" value="Найти" class="btn blue-btn search-btn h35btn s17 light">
  </form>
</div>

<div class="light-gray-body normal-m">
  <?php if( empty($data) && !empty($_GET['text'] ) ) { ?>
      <div class="wrapper level-1-paddings" style="padding-top: .5rem">
      <h1 class="h1"><?php echo Yii::app()->meta->setHeader('Результаты поиска')?></h1>
    <?php }?>

    <?php if( !empty($data) ) {?>
      <section class="product-results level-1-paddings">

        <?php $this->widget('FListView', array(
          'itemsCssClass' => 'vitrine normal-m',
          'pagerCssClass' => 'pager fr pager-negative-offset',
          'columnsCount' => 5,
          'productDummy' => '<div class="product product-dummy"></div>',
          'dataProvider' => new FArrayDataProvider($data, array(
            'pagination' => array(
              'pageSize' => 12,
            ))),
          'template' => '<div class="sort-block group">{pager}</div>{items}<div class="sort-block sort-block-bottom group normal-m"></div>',
          'itemView' => '/product/_product_block',
          'pager' => array(
            'class' => 'FLinkPager',
            'maxButtonCount' => 5,
          )));
        ?>

      </section>

    <?php } ?>

    <?php if( empty($data) && !empty($_GET['text'] ) ) { ?>
      <div class="wrapper level-1-paddings no-overflow">
        <div class="nofloat m20"></div>
        <p class="normal-m">По запросу <span class="bb"><?php echo(CHtml::encode($query))?></span> ничего не найдено.</p>
      </div>
    <?php } ?>
  </div>
</div>

<?php //$this->renderPartial('_articles')?>
<?php //$this->renderPartial('_video')?>


