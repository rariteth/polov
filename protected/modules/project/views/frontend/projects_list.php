<?php
/**
 * @var \argilla\modules\project\controllers\ProjectController $this
 * @var ProductSection[] $sections
 * @var ProductSection|null $currentSection
 * @var FActiveDataProvider $projectsDataProvider
 */
?>
<div class="projects-page">
  <div class="wrapper">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>

  <div class="wrapper">
    <h1 class="projects-page__caption subcaption">
      <?php echo Yii::app()->meta->setHeader('Реализованные проекты: фото клиентов')?>
    </h1>
  </div>

  <div class="wrapper">

    <?php if( $sections ) {?>
    <div class="projects-page__tags tags-list">
      <?php foreach($sections as $section) {?>
          <a class="item<?php echo !empty($currentSection) && $currentSection->id == $section->id ? ' item--active' : ''?>"
             href="<?php echo $this->createUrl('project/section', ['sectionUrl' => $section->url]);?>">
            <?php echo $section->name;?> (<?php echo $section->getProperty('amount');?>)
          </a>
        <?php }?>
    </div>
    <?php }?>


    <?php
    /**
     * @var FListView $listView
     */
    $listView = $this->widget('FListView', array(
      'dataProvider' => $projectsDataProvider,
      'itemsCssClass' => 'projects-list',
      'itemView' => '_view',
      'template' => '{items}{pager}',
      'pagerCssClass' => 'pager pager--bottom',
    )); ?>

  </div>

</div>

<?php $this->renderPartialFirst(['/_subscribe']);?>

<?php // Критические стили для текущей страницы ?>
<?php Yii::app()->css->head('projects-critical.css')?>
