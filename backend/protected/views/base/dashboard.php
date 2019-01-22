<?php
/**
 * @var BaseController $this
 * @var \backend\dashboard\Dashboard $dashboard
 * @var \backend\dashboard\IDashboardWidget[] $chunk
 */
?>
<section class="content">

  <?php foreach(array_chunk($dashboard->getWidgets(), 2) as $chunk) {?>

    <?php if( count($chunk) == 1 ) {?>
      <div class="row">
        <div class="col-md-12">
          <?php reset($chunk)->render();?>
        </div>
      </div>
    <?php } else {?>
      <!-- Main row -->
      <div class="row">
      <?php foreach($chunk as $key => $widget) {?>
        <!-- col -->
        <div class="<?php echo $key%2==0 ? 'col-md-8' : 'col-md-4'?>">
          <?php $widget->render();?>
        </div>
        <!-- /.col -->
      <?php }?>
      </div>
      <!-- /.row -->
    <?php }?>

  <?php }?>

</section>