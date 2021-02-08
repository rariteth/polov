<?php
/**
 * @var \argilla\modules\quiz\controllers\BQuizQuestionController $this
 * @var \argilla\modules\quiz\models\BQuizQuestion $model
 * @var BActiveForm $form
 */

use argilla\modules\quiz\components\QuizBackendService;

?>

<?php Yii::app()->breadcrumbs->show(); ?>

<?php
$form = $this->beginWidget('BActiveForm', array('id' => $model->getFormId()));
?>

<?php $this->renderPartial('_form_buttons', array('model' => $model)); ?>
<?php echo $form->errorSummary($model); ?>
<?php echo $form->renderRequire(); ?>

  <table class="detail-view table table-striped table-bordered">
    <tbody>
    <?php echo $form->textAreaRow($model, 'text'); ?>

    <?php echo $form->textFieldRow($model, 'position'); ?>

    <?php echo $form->dropDownListRow($model, 'type', \argilla\modules\quiz\models\QuizQuestion::$types); ?>

    <?php echo $form->textFieldRow($model, 'css_style'); ?>

    <?php echo $form->dropDownListDefaultRow($model, 'filter_element', (new QuizBackendService)->getFilterElementsIdList([])); ?>
    <?php $filterVariantsList = $model->filter_element ? (new QuizBackendService())->getFilterVariantsIdList($model->filter_element) : []?>
    <?php echo $this->widget(RelatedItemsWidget::class, [
      'model' => $model,
      'relation' => 'answers',
      'label' => 'Ответы',
      'className' => \argilla\core\json\JsonField::class,
      'attributes' => [
        'position' => [
          'columnClass' => 'col-md-1',
          'label' => 'Позиция',
        ],
        'text' => [
            'columnClass' => 'col-md-4',
            'label' => 'Текст',
            'tag' => 'textarea'
          ],
        'filter_value' => [
          'columnClass' => 'col-md-2',
          'label' => 'Значение фильтра',
          'tag' => 'dropdownlist',
          'items' => $filterVariantsList
        ],
        'css_class' => [
          'columnClass' => 'col-md-2',
          'label' => 'Сss class'
        ],
        'image' => [
          'class' => 'span1',
          'tag' => 'image'
        ],
      ]
    ], true); ?>

    </tbody>
  </table>

<?php $this->renderPartial('_form_buttons', array('model' => $model)); ?>
<?php $this->endWidget(); ?>