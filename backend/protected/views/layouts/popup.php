<?php
/**
 * @var $this BController
 */
?>
<!DOCTYPE html>
<html>

<?php $this->renderPartial('//layouts/head')?>
<?php Yii::app()->getClientScript()->registerCoreScript('jquery')?>

<body style="padding-top: 0px;">
<div class="row-fluid">
  <div class="container-fluid s-container" id="top">
    <section id="content">
      <?php echo $content; ?>
    </section>
  </div>
</div>
</body>