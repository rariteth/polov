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

<?php if( !isset($_GET['no_counters']) ) { ?>
<div class="hidden">
  <?php foreach($this->counters as $counter) {?>
    <?php echo $counter?>
  <?php } ?>
</div>
<?php } ?>

<div class="site-container">

  <?php $this->renderOverride('header');?>

  <div class="site-content" data-action="<?=$this->action->id?>">
    <?php echo $content; ?>
  </div>

  <?php $this->renderOverride('footer');?>

</div>

<?php if( env('APP_TEMPLATE_PANEL', env('APP_DEBUG', false)) ) $this->renderPartial('//template/_templates_navigation'); ?>

<?php echo Yii::app()->css->link('st.css')?>

<?php echo Yii::app()->css->link('custom.css')?>

<?php echo CHtml::script(file_get_contents(dirname(__DIR__, 3) . '/js/cssrelpreload.js')); ?>

<?php Yii::app()->clientScript->registerScriptFile('/js/custom.js?'.time())?>

<?php echo (new argilla\modules\jsBuilder\components\JsListRender())->getJsListHtml();?>

</body>
</html>
