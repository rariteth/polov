<?php
/**
 * @var FForm $registrationForm
 * @var UserController $this
 */
?>

<div class="inner relative-inner">
  <div class="text-center normal-m">
    <a href="<?php echo $this->createUrl('index/index')?>" rel="home"><img src="/i/sportiv-alternative-logo.png" alt="Sportiv" /></a>
  </div>

  <?php if( Yii::app()->user->isGuest ) {?>
    <?php if( !$registrationForm->getStatus() ) {?>
      <div class="text-container"><?php echo $this->textBlock('registration_text');?></div>
    <?php } ?>

    <div class="center s18 text-center light normal-m">Регистрация через соц. сети</div>
    <div class="normal-m">
      <?php $this->renderPartial('/user/_login_social', $_data_);?>
    </div>
    <div class="center s18 text-center light normal-m">или</div>
    <?php echo $registrationForm->render();?>

  <?php } else {?>
    <?php echo "Вы уже зарегистрированы."?>
  <?php }?>

  <a href="<?php echo $this->createUrl('user/login')?>" class="btn wide-btn blue-btn h41btn">Вход</a>
</div>