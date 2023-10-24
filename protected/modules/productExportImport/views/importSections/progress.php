<?php
/**
 * @var \argilla\modules\productExportImport\controllers\BProductImportController $this
 * @var string $processName
 * @var string $processProgressName
 */
?>
<section class="content">

  <div class="box" style="text-align: center">
    <div class="box-header with-border">
      <h3 class="box-title">Процесс импорта</h3>

      <br>
      <br>
      <div сlass="box-body">
        <div>
          <?php
          $this->widget(\argilla\core\process\widget\ProcessWidget::class, [
              'processName' => $processName,
              'dependedBlockCssClass' => 'box-footer'
          ]);?>
        </div>

        <div>
          <?php
          $this->widget(\argilla\core\process\widget\ProgressProcessWidget::class, [
            'processName' => $processProgressName
          ]);
          ?>
        </div>
      <div>
        <div class="box-footer" style="display: none">
          <div style="display: inline-block; width: 150px;"><a href="<?php echo parse_url($_SERVER['HTTP_REFERER'], PHP_URL_PATH);?>"><button type="button" class="btn btn-block btn-primary" >Назад</button></a><div>
        </div>

    </div>
  </div>
</section>


