<?php
/**
 * @var \argilla\modules\project\controllers\ProjectController $this
 * @var \argilla\modules\project\models\Project $project
 * @var FActiveDataProvider $relatedProductsDataProvider
 * @var FArrayDataProvider $relatedProjectsDataProvider
 */
?>

<div class="projects-page">
  <div class="wrapper">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>

  <div class="wrapper">
    <h1 class="projects-page__caption subcaption">
      <?php echo Yii::app()->meta->setHeader($project->name)?>
    </h1>
  </div>

  <div class="wrapper">
    <?php
    $gallery = [];
    if( $project->getImage() && !empty($project->getImage()->name) )
    {
      $gallery = [$project->getImage()];
    }
    $gallery = $gallery + $project->getImages('gallery')
    ?>
    <?php if( $gallery = [$project->getImage()] + $project->getImages('gallery') ) {?>
    <div class="content-gallery js-mobile-gallery-slider js-scrollbar">
      <?php foreach($gallery as $image) {?>
        <a class="item" href="<?php echo $image;?>" data-fancybox="project-gallery">
          <img src="<?php echo $image->big;?>" alt="">
        </a>
      <?php }?>
    </div>
    <?php }?>
    <div class="text-container">
      <?php echo $project->content;?>
    </div>
  </div>

  <?php if( $relatedProductsDataProvider->itemCount > 0 ) {?>
    <div class="wrapper">
      <section class="vitrine-section">
        <div class="vitrine-section__caption subcaption">Для этого проекта использованы</div>
          <?php
          /**
           * @var FListView $listView
           */
          $listView = $this->widget('FListView', array(
            'dataProvider' => $relatedProductsDataProvider,
            'itemsTagName' => null,
            'pagerContainerTag' => null,
            'itemView' => '_view_product',
            'template' => '{items}',
            'htmlOptions' => array('class' => 'vitrine vitrine--two-lines vitrine--handheld-scroll js-mobile-vitrine-slider'),
          )); ?>
      </section>
    </div>
  <?php }?>

  <?php if( $relatedProjectsDataProvider->itemCount > 0 ) {?>
  <section class="other-projects">
    <div class="wrapper">

      <div class="subcaption">Другие проекты</div>

      <?php
      /**
       * @var FListView $listView
       */
      $listView = $this->widget('FListView', array(
        'dataProvider' => $relatedProjectsDataProvider,
        'itemsCssClass' => 'projects-list',
        'itemView' => '_view',
        'template' => '{items}',
        'skin' => ['showDescription' => true]
      )); ?>

    </div>
  </section>
  <?php }?>
  <div class="wrapper">
    <?php $this->renderPartial('/review/_view_items', ['data' => $_data_]);?>
  </div>
</div>

<?php $this->renderPartialFirst(['/_subscribe']);?>

<?php // Критические стили для текущей страницы ?>
<?php Yii::app()->css->head('projects-critical.css')?>

<?php // Критические стили для общих блоков, используемые на текущей странице как некритические ?>
<?php echo Yii::app()->css->link('vitrine-critical.css')?>
