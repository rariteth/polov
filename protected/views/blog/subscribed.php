<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 *
 * @var BlogController $this
 */
?>
<?php
/**
 * @var $this BlogController
 * @var $section NewsSection
 * @var $dataProvider FActiveDataProvider
 */
?>

<section id="main">
  <div class="wrapper wide not-small-mobile">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>

  <div class="blog">
    <div class="wrapper wide">
      <h1 class="h2 m10"><?php echo Yii::app()->meta->setHeader('Подписка оформлена') ?></h1>
      <div class="text-container m10">
        <?php echo $this->textBlockRegister('Подписка оформлена', 'Подписка оформлена') ?>
      </div>
    </div>
  </div>
</section>