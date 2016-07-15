<?php
/**
 * @var UserController $this
 * @var FForm $loginForm
 * @var array $_data_
 */
?>

<div class="wrapper level-1-paddings">
  <div class="normal-m">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>
  <h1 class="h1 uppercase half-m"><?php echo Yii::app()->meta->setHeader('Авторизация')?></h1>
</div>

<div class="light-gray-body profile-section">
  <div class="wrapper level-1-paddings group">
    <section class="main-section profile-page double-m">
      <div class="callback-form centered-form extended-m">
        <div class="gray-caption">Вход</div>
        <div class="gray-caption"><a href="<?php echo $this->createUrl('user/registration')?>">Регистрация</a></div>
      </div>
      <?php echo $loginForm->render();?>
    </section>
  </div>
</div>