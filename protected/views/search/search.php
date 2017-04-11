<?php
/**
 * @var SearchController $this
 * @var FPagination $pages
 * @var string $query
 */
?>
<div class="wrapper wide">
    <?php $this->renderPartial('/_breadcrumbs');?>
</div>

<div class="wrapper wide">
  <form action="<?php echo ($this->createUrl('search/index'))?>" method="get" class="form search-results-form normal-m">
    <?php $this->widget('SearchWidget', array(
      'name' => 'text',
      'url' => $this->createUrl('search/predictive'),
      'value' => $query,
      'inputOptions' => array(
        'class' => 'inp search-inp',
        'title' => 'Поиск товара...',
        'placeholder' => 'Поиск товара...',
      )));
    ?>
    <input type="submit" value="Найти" class="btn blue-btn search-btn h35btn s17 light">
  </form>
</div>

<div class="no-overflow">
  <div class="wrapper wide">
  <?php if( empty($data) && !empty($_GET['text'] ) ) { ?>
      <h1 class="h1"><?php echo Yii::app()->meta->setHeader('Результаты поиска')?></h1>
    <?php }?>

    <?php if( !empty($data) ) {?>
        <?php $this->widget('FListView', array(
          'itemsCssClass' => 'vitrine catalogue line-view',
          'columnsCount' => 5,
          'productDummy' => '<div class="product product-dummy"></div>',
          'dataProvider' => new FArrayDataProvider($data, array(
            'pagination' => array(
              'pageSize' => 12,
            ))),
          'template' => '{items}<div class="catalogue-sorting">{pager}</div>',
          'itemView' => '/product/_product_block',
          'pager' => array(
            'class' => 'FLinkPager',
            'maxButtonCount' => 5,
          )));
        ?>
    <?php } ?>

    <?php if( empty($data) && !empty($_GET['text'] ) ) { ?>
        <div class="nofloat m20"></div>
        <p class="normal-m">По запросу <span class="bb"><?php echo(CHtml::encode($query))?></span> ничего не найдено.</p>
    <?php } ?>
  </div>
</div>

