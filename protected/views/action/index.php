<?php
/**
 * @var FController $this
 * @var Action[] $actions
 */
?>

<div class="wrapper level-1-paddings">
  <div class="normal-m">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>
  <h1 class="h1 uppercase half-m"><?php echo Yii::app()->meta->setHeader('Акции и скидки')?></h1>

  <div class="actions-list">
    <?php foreach($actions as $action) { ?>
    <div class="action">
      <?php if( $image = $action->image ) { ?>
        <a href="<?php echo $this->createUrl('action/one', array('url' => $action->url))?>" class="action--image"><img src="<?php echo $image?>" alt="" /></a>
      <?php } ?>
      <div class="action--name"><a href="<?php echo $this->createUrl('action/one', array('url' => $action->url))?>"><?php echo $action->name?></a></div>
      <?php if( !empty($action->timer_until) ) { ?>
        <div class="action--date">до <?php echo Yii::app()->format->formatDate($action->timer_until)?></div>
      <?php } ?>
      <div class="action--description"><?php echo $action->notice?></div>
    </div>
    <?php } ?>
  </div>
</div>