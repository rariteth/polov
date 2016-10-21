<?php
/**
 * @var BBaseLogViewController $this
 */
?>
<?php Yii::app()->breadcrumbs->show();?>
<div style="text-align: right; margin-right: 15px;" class="m10">
  <?php
  $this->widget('BButton', [
    'label' => 'Очистить',
    'url' => $this->createUrl('clear'),
    'htmlOptions' => ['onclick' => "if( !confirm('Вы действительно хотите очистить лог \"".CHtml::encode($this->name)."\"') ) return false;"]
  ]);
  ?>
</div>
<div>
  <?php echo $dataLog;?>
</div>
<script type="text/javascript">
  //<![CDATA[
  $(function() {
    $('.log-header').on('click', function(e) {
      e.preventDefault();
      $(this).next('.log-body').toggle();
    });
  });
  //]]>
</script>
