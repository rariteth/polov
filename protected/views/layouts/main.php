<!DOCTYPE html>
<html class="no-js" lang="ru">

<?php
/**
 * @var FController $this
 * @var string $content
 */
?>

<?php $this->renderPartial('/layouts/head');?>

<body<?php $this->renderOverride('body_attributes');?>>


<script type="text/javascript">
    var yaParams = {/*Здесь параметры визита*/};
</script>

<div class="site-container">

  <?php $this->renderOverride('header');?>

  <div class="site-content">
    <?php echo $content; ?>
  </div>

  <?php $this->renderOverride('footer');?>

</div>

<div class="hidden">
  <?php foreach($this->counters as $counter) {?>
    <?php echo $counter?>
  <?php } ?>
</div>

<?php if( env('APP_TEMPLATE_PANEL', env('APP_DEBUG', false)) ) $this->renderPartial('//template/_templates_navigation'); ?>

<?php //Yii::app()->clientScript->registerScriptFile('/js/events.handlers.js')?>

<?php echo Yii::app()->css->link('st.css')?>

<?php echo CHtml::script(file_get_contents(dirname(__DIR__, 3) . '/js/cssrelpreload.js')); ?>

<?php echo (new argilla\modules\jsBuilder\components\JsListRender())->getJsListHtml();?>

</body>
</html>
