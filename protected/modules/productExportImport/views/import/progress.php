<?php
/**
 * @var \argilla\modules\productExportImport\controllers\BProductExportImport $this
 * @var string $processName
 */
?>
<?php
/*$this->widget(\argilla\core\process\widget\ProgressProcessWidget::class, [
  'processName' => $processName
]);*/

$this->widget(\argilla\core\process\widget\ProcessWidget::class, ['processName' => $processName]);