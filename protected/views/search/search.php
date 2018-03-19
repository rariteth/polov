<?php
/**
 * @var SearchController $this
 * @var FPagination $pages
 * @var string $query
 */
?>
<div class="wrapper wide">
  <?php $this->renderPartial('/_breadcrumbs'); ?>

  <h1 class="h1 light m20">Результаты поиска по запросу: <?php echo $query?> <span
        class="caption-amount">Найдено <?php echo count($data); ?></span></h1>

  <?php /*
  <div class="catalogue-sorting">
    <div class="catalogue-sorting--item">
      <div class="sort-label">Сортировка</div>
      <select>
        <option>Не важно</option>
        <option>Важно</option>
      </select>
    </div>

    <div class="catalogue-sorting--item">
      <div class="sort-label">По объему</div>
      <select>
        <option>0,5 л</option>
        <option>1 л</option>
      </select>
    </div>

    <div class="catalogue-sorting--item">
      <div class="sort-label">По цене</div>
      <select>
        <option>500 руб.</option>
        <option>1 000 руб.</option>
      </select>
    </div>

    <div class="catalogue-sorting--item">
      <label class="checkbox js-checkbox">Показать только товары в наличии <input type="checkbox" /></label>
    </div>

    <div class="catalogue-sorting--item">
      <div class="sort-label">Отображение</div>
      <a data-list-id="product_list" id="tablet" class="catalogue-view-icon tile-view is-active" href="#"></a>
      <a data-list-id="product_list" id="line" class="catalogue-view-icon line-view" href="#"></a>
    </div>
  </div>
 */ ?>

  <form action="<?php echo ($this->createUrl('search/index'))?>" method="get" class="form search-results-form only-mobile m10">
    <?php $this->widget('SearchWidget', array(
      'name' => 'text',
      'url' => $this->createUrl('search/predictive'),
      'value' => $query,
      'inputOptions' => array(
        'class' => 'inp search-inp',
        'title' => 'Я ищу...',
        'placeholder' => 'Я ищу...',
      )));
    ?>
    <input type="submit" value="Найти" class="submit-btn" />
  </form>
</div>

<div class="search-results-wrapper no-overflow">
  <div class="wrapper wide">
    <?php /* if( empty($data) && !empty($_GET['text'] ) ) { ?>
      <h1 class="h1"><?php echo Yii::app()->meta->setHeader('Результаты поиска')?></h1>
    <?php } */ ?>

    <?php if( !empty($data) )
    { ?>
      <?php $this->widget('FListView', array(
      'itemsCssClass' => 'vitrine tile-view',
      // 'columnsCount' => 5,
      //'productDummy' => '<div class="product product-dummy"></div>',
      'dataProvider' => new FArrayDataProvider($data, array(
        'pagination' => array(
          'pageSize' => 12,
        ))),
      'template' => '{items}<div class="catalogue-sorting bottom-sorting">{pager}</div>',
      'itemView' => '/product/_product_block',
      'pager' => array(
        'class' => 'FLinkPager',
        'maxButtonCount' => 5,
      )));
      ?>
    <?php } ?>

    <?php if( empty($data) && !empty($_GET['text']) )
    { ?>
      <p class="m50">По запросу <span class="bb"><?php echo $query?></span> ничего не найдено.</p>
      <script type="text/javascript">
        document.addEventListener('DOMContentLoaded', function(){
          setTimeout(function(){
            window.tagManager.getYa().reachGoal('search404', {query: '<?php echo $query ?>'});
          }, 1000);
        });
      </script>
    <?php } ?>
  </div>
</div>

