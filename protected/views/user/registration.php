<?php
/**
 * @var FForm $registrationForm
 * @var UserController $this
 */
?>
<div class="wrapper wide">
  <?php $this->renderOverride('_breadcrumbs');?>

  <h1 class="h1 light m20"><?php echo Yii::app()->meta->setHeader('Регистрация')?></h1>

  <?php if( Yii::app()->user->isGuest ) {?>
    <?php if( !$registrationForm->getStatus() ) {?>
      <div class="text-container"><?php echo $this->textBlock('registration_text');?></div>
    <?php } ?>

    <?php /*
    <div class="center s20 light m20">Регистрация через соц. сети</div>
    <?php $this->renderPartial('/user/_login_social', $_data_);?>
    */ ?>

    <?php echo $registrationForm->render();?>

  <?php } else {?>
    <?php echo "Вы уже зарегистрированы."?>
  <?php }?>
</div>