<?php
/**
 * @var UserController $this
 * @var FForm $loginForm
 * @var array $_data_
 */
?>

<div class="inner">
  <div class="text-center normal-m">
    <a href="<?php echo $this->createUrl('index/index')?>" rel="home"><img src="/i/sportiv-alternative-logo.png" alt="Sportiv" /></a>
  </div>

  <div class="normal-m">
    <?php echo $loginForm->render();?>
    <a href="<?php echo $this->createUrl('user/registration')?>" class="btn wide-btn blue-btn h41btn">Регистрация</a>
  </div>

  <?php $this->renderPartial('/user/_login_social', $_data_);?>
</div>