<?php
/**
 * @var UserController $this
 * @var FForm $loginForm
 */
?>
<div class="wrapper wide">
  <?php $this->renderOverride('_breadcrumbs');?>

  <h1 class="h1 light m20"><?php echo Yii::app()->meta->setHeader('Вход')?></h1>

  <?php echo $loginForm->render();?>
</div>