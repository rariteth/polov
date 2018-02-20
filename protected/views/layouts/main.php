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


<?php if(!in_array(Yii::app()->controller->route,array('basket/index','basket/checkout','basket/success'))) {?>

  <div class="mission">
    <div class="bg">
      <div class="wrapper wrapper_1">
        <div class="block-a"></div>
        <div class="block-b">Социальная миссия проекта КупимВамВино бороться с фальсификатом, незаконной торговлей алкоголем, информировать вас о лучших предложениях и ценах на качественную алкогольную продукцию! Мы НЕ являемся интернет витриной, интернет магазином, площадкой по продаже алкоголя. Мы НЕ продаём алкоголь, но мы знаем о нем многое и готовы делится этой информацией с вами! Наши эксперты проконсультируют вас, предоставят исчерпывающую информацию по вашему запросу. При необходимости, мы подберем и отрекомендуем надёжного поставщика, с качественной, легальной продукцией и с гарантированно лучшей ценой!</div>
        <div class="block-c"><div class="btn-x"></div></div>
      </div>
    </div>
    <div class="wrapper_2">
      <div class="message">
        <span class="spoiler-text">Мы не продаем алкоголь,<br class="mission--spacer-xxs"> а делимся информацией</span>
        <span class="btn-ok"></span>
      </div>
    </div>
  </div>

<?php }?>


<div id="structure">

  <?php $this->renderOverride('header');?>

  <div id="content">
    <?php echo $content; ?>
  </div>

</div>

<?php $this->renderOverride('footer');?>

<?php //if( YII_DEBUG ) $this->renderPartial('//template/_templates_navigation'); ?>

</body>
</html>