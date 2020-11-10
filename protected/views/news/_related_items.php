<?php
use argilla\modules\news\controllers\NewsController;
use argilla\modules\news\models\News;
use argilla\modules\news\models\NewsSection;
/**
 * @var NewsController $this
 * @var News $model
 * @var News[] $relatedItems
 */
?>

<?php if( !empty($relatedItems) ) {?>
<section class="other-articles">
  <div class="subcaption">Другие <?php echo mb_strtolower($model->section->name);?></div>


  <?php
  /**
   * @var FListView $listView
   */
  $listView = $this->widget('FListView', array(
    'dataProvider' => new FArrayDataProvider($relatedItems, ['pagination' => false]),
    'itemsTagName' => null,
    'pagerContainerTag' => null,
    'itemView' => '_view',
    'template' => '{items}',
    'htmlOptions' => array('class' => 'news-list'),
  )); ?>


</section>
<?php }?>