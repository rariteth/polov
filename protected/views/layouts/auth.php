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

<body class="auth-page">

<a class="mobile-menu-link not-desktop js-toggle-mobile-menu" href="#mobile-menu"><span class="bars"></span></a>

<?php $this->renderPartial('/_mobile-menu', $_data_);?>


<?php echo $content; ?>

<?php if( YII_DEBUG ) $this->renderPartial('//template/_templates_navigation'); ?>

<?php echo Yii::app()->css->link('st.css')?>

</body>
</html>
