<?php
/**
 * @var SearchController $this
 * @var FPagination $pages
 * @var string $query
 */
?>
<div class="wrapper level-1-paddings">

  <div class="normal-m">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>

  <h1 class="h1 uppercase normal-m"><?php echo Yii::app()->meta->setHeader('Результаты поиска')?></h1>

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
    <input type="submit" value="Найти" class="btn green-btn h35btn p12btn s18 uppercase medium">
  </form>

  <?php if( !empty($data) ) {?>
    <section class="main-section">
      <?php $this->widget('FListView', array(
        'itemsCssClass' => 'vitrine catalogue',
        'pagerCssClass' => 'pager fr',
        'columnsCount' => 4,
        'productDummy' => '<div class="product product-dummy"></div>',
        'dataProvider' => new FArrayDataProvider($data, array(
          'pagination' => array(
            'pageSize' => 24,
          ))),
        'template' => '<div class="sort-block group normal-m">{pager}</div>{items}<div class="sort-block sort-block-bottom group normal-m">{pager}</div>',
        'itemView' => '/product/_product_block',
        'pager' => array(
          'class' => 'FLinkPager',
          'maxButtonCount' => 10,
        )));
      ?>
    </section>
  <?php } else { ?>
    <div class="nofloat m20"></div>
    <p class="m20">По запросу <b><?php echo(CHtml::encode($query))?></b> ничего не найденно.</p>
  <?php } ?>

</div>