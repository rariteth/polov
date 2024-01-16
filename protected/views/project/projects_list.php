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
      <a class="item<?php echo Yii::app()->controller->route == 'project/index' ? ' item--active' : ''?>"
         href="<?php echo $this->createUrl('project/index');?>">
        Все работы (<?php echo $allCount ?>)
      </a>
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
      'pager' => [
        'htmlOptions' => array('class' => 'pager pager--bottom'),
        'class' => 'IASPager',
        'maxButtonCount' => 10,
        'hideMobileCssClass' => 'not-small-mobile',
        'mobileSeparator' => '<li class="page page--separator">...</li>',
      ]
    )); ?>

    <?php /*
    <a class="projects-list-more" href="">Показать ещё 100</a>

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
    <?php $this->renderPartial('/review/_view_items', ['data' => $_data_]);?>
  </div>
</div>

<?php $this->renderPartialFirst(['/_subscribe']);?>

<?php // Критические стили для текущей страницы ?>
<?php Yii::app()->css->head('projects-critical.css')?>
