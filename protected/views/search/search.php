<?php
/**
 * @var SearchController $this
 * @var FPagination $pages
 * @var string $query
 */
?>
<div class="wrapper wide">
  <?php $this->renderPartial('/_breadcrumbs'); ?>

  <?php if(count($data) > 0) { ?>
    <h1 class="h1 light m20">Результаты поиска по запросу: <?php echo $query?> <span class="caption-amount">Найдено <?php echo count($data); ?></span></h1>
  <?php } ?>
</div>

<div class="search-page">
  <?php if( !empty($data) ) { ?>
    <?php $this->widget('FListView', array(
    'itemsCssClass' => 'vitrine tile-view',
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
</div>

<?php if( empty($data) && !empty($_GET['text']) ) { ?>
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
