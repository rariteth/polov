<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 *
 * @var BCommandController $this
 * @var BCommand $model
 * @var $form BActiveForm
 */
?>
<?php Yii::app()->breadcrumbs->show();?>

<?php
/* @var $form BActiveForm */
$form = $this->beginWidget('BActiveForm', ['id' => $model->getFormId()]);
?>

<?php $this->renderPartial('//_form_buttons', ['model' => $model]);?>
<?php echo $form->errorSummary($model); ?>
<?php echo $form->renderRequire(); ?>

  <table class="detail-view table table-striped table-bordered">
    <tbody>
    <?php echo $form->textFieldRow($model, 'name'); ?>

    <?php echo $form->dropDownListRow($model, 'handler', ['-' => 'Не выбрано'] + $model::handlers()) ?>

    <?php if($model->isImportCommand() && $model->isReady() && !$model->file->isFileExist()) { ?>
    <?php echo $form->fileFieldRow($model, 'uploaded'); ?>
    <?php } ?>

    <?php if($model->isExportCommand() || ($model->isImportCommand() && $model->file->isFileExist())) { ?>
    <tr>
      <th>Статус</th>
      <td>
        <span class="command-progress"><?php echo $model->getStatusName() ?></span>
        &nbsp; &nbsp; &nbsp;
        <?php if ($model->isReady()) { ?>
          <a href="<?php echo $this->createUrl('run', ['id' => $model->id]) ?>" class="command-run">Выполнить</a>
        <?php } ?>
      </td>
    </tr>
    <?php } ?>

    <?php if($model->isExportCommand() && $model->isSuccess() && $model->file->isFileExist()) { ?>
      <tr>
        <th>Файл</th>
        <td>
          <a href="<?php echo $model->file->getUrl() ?>" target="_blank" download> Скачать</a>
        </td>
      </tr>
    <?php } ?>

    </tbody>
  </table>

<?php $this->renderPartial('//_form_buttons', ['model' => $model]);?>
<?php $this->endWidget(); ?>

<script type="text/javascript">
  $(document).ready(function(){
    $(document).on('click', '.command-run', function(e) {
      e.preventDefault();

      var url = $(this).attr('href');

      var updater = function() {
        $.ajax(url, {
          method: 'POST',
          dataType: 'json',
        }).done(function(response) {
          $('.command-progress').html(response.message);

          if(response.status == <?php echo BCommand::STATUS_SUCCESS ?> || response.status == <?php echo BCommand::STATUS_ERROR ?> ) {
            window.location.reload(true);
          }

        }).fail(function(xhr, status, error) {
          console.log(status);
          console.log(error);
        });
      }

      updater();
      setInterval(updater, 5000);

      var progress = function(){}

    });

  });
</script>
