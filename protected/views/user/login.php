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

  <?php echo $loginForm->render();?>
  <a href="<?php echo $this->createUrl('user/registration')?>" class="btn wide-btn blue-btn h41btn">Регистрация</a>
</div>