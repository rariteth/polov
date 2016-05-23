<?php
/**
 * @var UserProfileController $this
 * @var User $model
 * @var array $_data_
 */
?>
<div class="wrapper level-1-paddings">
  <div class="normal-m">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>
  <h1 class="h1 uppercase half-m"><?php echo Yii::app()->meta->setHeader('Личный кабинет')?></h1>
</div>

<div class="light-gray-body profile-section">
  <div class="wrapper level-1-paddings group">
    <?php $this->renderPartial('_menu', $_data_) ?>

    <section class="main-section profile-page">
      <div><?php echo $model->profile->name?></div>
      <div><?php echo $model->login?></div>
    </section>
  </div>
</div>