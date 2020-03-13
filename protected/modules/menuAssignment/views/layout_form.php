<?php
/**
 * @var BController $this
 * @var BActiveForm $form
 * @var BackendActiveRecordTrait $model
 * @var string $view
 */
?>
<?php
extract($data);
$form = $this->beginWidget(\BActiveForm::class, ['id' => $model->getFormId()]);
$formFields = require $this->getViewFile($view);
$this->renderPartial('//_form_buttons', ['model' => $model]);
echo $form->errorSummary($model);
echo $form->renderRequire();
?>
  <table class="detail-view table table-striped table-bordered">
    <tbody>
    <?php foreach($formFields as $field) { ?>
      <?php echo $field; ?>
    <?php } ?>
    </tbody>
  </table>
<?php
$this->renderPartial('//_form_buttons', ['model' => $model]);
$this->endWidget();
?>