<?php $this->beginContent('//layouts/main'); ?>

<div class="content-header">
  <?php if( isset($this->module) ) { ?>
    <h1 class=""><i class="fa fa-edit <?php echo $this->module->getHeaderCssClass();?>"></i> <?php echo $this->module->name;?></h1>
  <?php } ?>

  <?php $this->widget('bootstrap.widgets.TbBreadcrumbs', array(
    'separator' => '',
    'htmlOptions' => array('class' => 'breadcrumb'),
    'links' => $this->breadcrumbs,
  )); ?>
</div>

<section class="content">
  <?php echo $content; ?>
</section>

<?php $this->endContent(); ?>

<div class="flash" id="flash-message">
  <?php $this->widget('bootstrap.widgets.TbAlert', [
    'alerts' => [
      'success' => [
        'htmlOptions' => ['class' => 'alert alert-success alert-floating col-xs-3 disabled'],
      ],
      'closeText' => '<button type="button" class="close" data-dismiss="alert">×</button>'
    ],
  ]); ?>
</div>