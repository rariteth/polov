<?php
/**
 * @var BQuizController $this
 * @var BQuiz $model
 * @var BActiveForm $form
 * @var array $_data_
 */

use argilla\modules\quiz\controllers\BQuizController;
use argilla\modules\quiz\models\BQuiz;

?>

<?php Yii::app()->breadcrumbs->show(); ?>

<?php
$form = $this->beginWidget('BActiveForm', array('id' => $model->getFormId()));
?>

<?php $this->renderPartial('//_form_buttons', array('model' => $model)); ?>
<?php echo $form->errorSummary($model); ?>
<?php echo $form->renderRequire(); ?>

  <table class="detail-view table table-striped table-bordered">
    <tbody>

    <?php echo $form->textFieldRow($model, 'name'); ?>

    <?php echo $form->urlRow($model, 'url'); ?>

    <?php echo $form->textAreaRow($model, 'description'); ?>

    <?php echo $form->checkBoxRow($model, 'active'); ?>

    <?php if( !$model->isNewRecord ) $this->renderPartial('_question_list', $_data_);?>

    </tbody>
  </table>

<?php $this->renderPartial('//_form_buttons', array('model' => $model)); ?>
<?php $this->endWidget(); ?>