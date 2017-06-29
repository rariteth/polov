<?php
/**
 * @var BLogViewController $this
 * @var array $navigation
 * @var string $dataLog
 * @var string $index
 */
?>
<?php Yii::app()->controller->widget('bootstrap.widgets.TbMenu', $navigation)?>

<div style="text-align: right; margin-right: 15px;" class="m10">
  <?php
  $this->widget('BButton', [
    'label' => 'Очистить',
    'url' => $this->createUrl('clear', ['index' => $index]),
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
