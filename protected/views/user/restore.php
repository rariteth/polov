<?php
/**
 * @var FForm $restoreForm
 * @var UserController $this
 */
?>
<div class="wrapper level-1-paddings">
  <div class="normal-m">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>
  <h1 class="h1 uppercase half-m"><?php echo Yii::app()->meta->setHeader('Восстановление пароля') ?></h1>
</div>

<div class="light-gray-body profile-section">
  <div class="wrapper level-1-paddings group">
    <section class="main-section profile-page double-m">
      <?php echo $restoreForm; ?>
    </section>
  </div>
</div>