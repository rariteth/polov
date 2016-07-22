<?php
/**
 * @var FForm $form
 * @var UserProfileController $this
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

    <section class="main-section profile-page double-m">
      <div class="extended-m">
        <div class="gray-caption">Регистрационная информация</div>
      </div>

      <?php echo $form; ?>
    </section>
  </div>
</div>