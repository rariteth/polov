<!DOCTYPE html>
<!--[if lt IE 7]>      <html class="no-js lt-ie9 lt-ie8 lt-ie7" lang="ru"> <![endif]-->
<!--[if IE 7]>         <html class="no-js lt-ie9 lt-ie8" lang="ru"> <![endif]-->
<!--[if IE 8]>         <html class="no-js lt-ie9" lang="ru"> <![endif]-->
<!--[if gt IE 8]><!--> <html class="no-js" lang="ru"> <!--<![endif]-->

<?php
/**
 * @var FController $this
 * @var string $content
 */
?>
<head>
  <?php $this->renderPartial('/layouts/head');?>
  <?php echo Yii::app()->tagmanager->getHeadCode();?>
</head>
<body>
<?php echo Yii::app()->tagmanager->getBodyCode();?>

<div id="structure">

  <?php $this->renderOverride('/landing/header');?>

  <div id="content" class="landing-content">
    <?php echo $content; ?>
  </div>

</div>

<?php $this->renderOverride('/landing/footer');?>

<?php //if( YII_DEBUG ) $this->renderPartial('//template/_templates_navigation'); ?>

</body>
</html>