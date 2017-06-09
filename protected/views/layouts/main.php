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
<script language="JavaScript">
  window.dataLayer = window.dataLayer || [];
</script>
<?php echo Yii::app()->tagmanager->getBodyCode();?>

<div id="structure">

  <?php $this->renderOverride('header');?>

  <div id="content">
    <?php echo $content; ?>
  </div>

</div>

<?php $this->renderOverride('footer');?>

<?php //if( YII_DEBUG ) $this->renderPartial('//template/_templates_navigation'); ?>

<script type="text/javascript">
  cackle_widget.push({widget: 'CommentCount', id: <?php echo BlogHelper::CACKLE_WIDGET_ID ?>});
  (function() {
    var mc = document.createElement('script');
    mc.type = 'text/javascript';
    mc.async = true;
    mc.src = ('https:' == document.location.protocol ? 'https' : 'http') + '://cackle.me/widget.js';
    var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(mc, s.nextSibling);
  })();
</script>
</body>
</html>