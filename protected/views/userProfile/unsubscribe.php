<?php
/**
 * @var UserProfileController $this
 * @var string $message
 */
?>
  <div class="wrapper wide">
    <?php $this->renderPartial('/_breadcrumbs');?>

    <div class="group">
      <section class="profile-page">
        <div class="profile-header">
          <h1 class="h1 light m15"><?php echo Yii::app()->meta->setHeader('Личный кабинет')?></h1>
        </div>
      </section>
    </div>

    <div class="group m30">
      <section class="profile-page">
        <div class="h3 bb uppercase m15"><?php echo $message;?></div>
      </section>
    </div>
  </div>
