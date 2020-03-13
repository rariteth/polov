<?php
/**
 * @var BActiveForm $form
 * @var CModel $model
 * @var \argilla\modules\assignment\models\Assignment $assignmentModel
 */
return [
  $form->dynamicStructureRow($assignmentModel, ['partition', 'section']),
  $form->dropDownListDefaultRow($assignmentModel, 'category_id', \BProductCategory::listData()),
  $form->textFieldRow($model, 'name'),
  $this->widget('RelatedItemsWidget', [
    'model' => $model,
    'relation' => 'json_data',
    'className' => \argilla\core\json\JsonField::class,
    'attributes' => [
      'position' => ['class' => 'span1', 'label' => 'Позиция'],
      'label' => ['class' => 'span1', 'label' => 'Название'],
      'url' => ['class' => 'span1'],
    ]
  ], true),
  $form->textAreaRow($model, 'description'),
];