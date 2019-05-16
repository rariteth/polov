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

<?php $this->renderPartial('/layouts/head');?>

<body>

<script type="text/javascript">
    var yaParams = {/*Здесь параметры визита*/};
</script>

<div id="structure">

  <?php $this->renderOverride('header');?>

  <div id="content">
    <?php echo $content; ?>
  </div>

</div>

<?php $this->renderOverride('footer');?>

<div class="rotate-device-warning">
  <span>Пожалуйста,<br> переверните устройство</span>
</div>

<?php if( env('APP_TEMPLATE_PANEL', env('APP_DEBUG', false)) ) $this->renderPartial('//template/_templates_navigation'); ?>

<?php echo Yii::app()->css->link('st.css')?>

</body>
</html>
