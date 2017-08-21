<?php
/**
 * @var FForm $form
 * @var UserProfileController $this
 * @var array $_data_
 */
?>
<div class="wrapper wide">
  <?php $this->renderPartial('/_breadcrumbs');?>

  <div class="group">
    <section class="profile-page">
      <div class="profile-header">
        <h1 class="h1 light m15"><?php echo Yii::app()->meta->setHeader('Личный кабинет')?></h1>
        <?php $this->renderPartial('_menu', $_data_)?>
      </div>
    </section>
  </div>

  <div class="group m30">
    <section class="profile-page">
      <div class="h3 bb uppercase m15">Личные данные</div>
      <?php echo $form; ?>
    </section>


    <?php $this->renderPartial('_score_block', $_data_)?>

  </div>
</div>