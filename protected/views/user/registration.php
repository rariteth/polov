<?php
/**
 * @var FForm $registrationForm
 * @var UserController $this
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
        <div class="gray-caption"><a href="<?php echo $this->createUrl('user/login')?>">Вход</a></div>
        <div class="gray-caption">Регистрация</div>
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
    </section>
  </div>
</div>