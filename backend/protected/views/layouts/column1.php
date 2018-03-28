<?php $this->beginContent('//layouts/main'); ?>

<div class="content-header">
  <?php if( isset($this->module) ) { ?>
    <h1 class=""><i class="fa fa-edit <?php echo $this->module->getHeaderCssClass();?>"></i> <?php echo $this->module->name;?></h1>
  <?php } ?>

  <?php /*if( isset($this->breadcrumbs) && !Yii::app()->user->isGuest ) { ?>
    <?php $this->widget('zii.widgets.CMenu', array(
      'htmlOptions' => array('class' => 'breadcrumb'),
      'items' => $this->breadcrumbs,
    )); ?>
  <?php } */?>

  <ol class="breadcrumb">
    <li><a href="#"><i class="fa fa-dashboard"></i> Backend</a></li>
    <?php foreach($this->breadcrumbs as $breadcrumb) { ?>
      <li class="active"><?php echo $breadcrumb?></li>
    <?php } ?>
  </ol>
</div>

<?php /*if( !Yii::app()->user->isGuest ) { ?>
<div class="alert alert-warning alert-dismissible">
  <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
  <h4><i class="icon fa fa-warning"></i> Alert!</h4>
  Warning alert preview. This alert is dismissable.
</div>

<div class="flash" id="flash-message">
  <?php $this->widget('bootstrap.widgets.TbAlert'); ?>
</div>
<?php } */?>


<section class="content">
  <?php echo $content; ?>
</section>

<?php $this->endContent(); ?>