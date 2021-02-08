<?php
/**
 * @var BQuizController $this
 * @var BQuiz $model
 * @var BActiveForm $form
 * @var array $_data
 */

use argilla\modules\quiz\components\QuizBackendService;
use argilla\modules\quiz\controllers\BQuizController;
use argilla\modules\quiz\models\BQuiz;

Yii::app()->clientScript->registerCssFile(Yii::app()->assetManager->publish(Yii::getPathOfAlias('frontend.modules.quiz.views.assets.quiz-backend').'.css'));

$isQuestion = function ($row, $data) {
  return $data instanceof \argilla\modules\quiz\models\BQuizQuestion ? 0 : 1;
};

$filterElements = (new QuizBackendService)->getFilterElementsIdList();
$filterVariants = (new QuizBackendService)->getFilterVariantsIdList(null);
?>

<tr class="">
  <th class=""><label for="argilla_modules_quiz_models_BQuiz_description">Вопросы</label></th>
  <td>
    <?php
    $grid = $this->widget(BGridView::class, [
      'skin' => ['model' => $model],
      'dataProvider' => (new \argilla\modules\quiz\components\QuizBackendService())->getQuestionsWithAnswersDataProvider($model->id),
      'buttonsTemplate' => 'frontend.modules.quiz.views.quiz.buttons_create',
      'columns' => array(
        //array('name' => 'id', 'class' => 'BPkColumn', 'htmlOptions' => array('class' => 'center span1'), 'filter' => false),
        [
          'name' => 'position',
          'header' => 'Позиция',
          'htmlOptions' => ['class' => 'span1'],
          'filter' => false,
          'class' => BConditionDataColumn::class,
          'columns' => array(
            ['class' => OnFlyEditField::class, 'ajaxUrl' => function ($row, $data) {
              return Yii::app()->controller->createUrl('/quiz/quizQuestion/onflyedit');
            }],
            ['class' => BDataColumn::class],
            /*                ['class' => OnFlyEditField::class, 'ajaxUrl' => function ($row, $data) {
                              return Yii::app()->controller->createUrl('/quiz/quizQuestion/onflyedit');
                            }],*/
          ),
          'condition' => $isQuestion
        ],
        [
          'name' => 'text',
          'header' => 'Вопрос/ответ',
          'htmlOptions' => ['class' => 'span6 span-bold',],
          'filter' => false,
          'class' => BConditionDataColumn::class,
          'columns' => array(
            ['class' => OnFlyEditField::class, 'ajaxUrl' => function ($row, $data) {
              return Yii::app()->controller->createUrl('/quiz/quizQuestion/onflyedit');
            }],
            [
              'class' => BDataColumn::class,
              'type' => 'html',
              'value' => function ($data) {
                return '<span class="answer">'.$data['text'].'</span>';
              }
            ],
          ),
          'condition' => $isQuestion
        ],
        [
          'name' => 'filter_element',
          'header' => 'Элемент фильтра',
          'htmlOptions' => ['class' => 'span2'],
          'filter' => false,
          'class' => BConditionDataColumn::class,
          'columns' => array(
            [
              'class' => BDataColumn::class,
              'value' => function ($data) use ($filterElements) {
                return Arr::get($filterElements, $data['filter_element']);
              }
            ],
            /*
                            [
                              'class' => OnFlyEditField::class,
                              'dropDown' => $filterElements,
                              'ajaxUrl' => function ($row, $data) {
                              return Yii::app()->controller->createUrl('/quiz/quizQuestion/onflyedit');
                            }],*/
            [
              'class' => BDataColumn::class,
              'value' => function ($data) use ($filterVariants) {
                return Arr::get($filterVariants, $data['filter_value']);
              }
            ],
          ),
          'condition' => $isQuestion
        ],
        [
          'name' => 'image',
          'header' => 'Изображение',
          'htmlOptions' => ['class' => 'span2'],
          'filter' => false,
          'class' => BConditionDataColumn::class,
          'columns' => array(
            ['class' => BDataColumn::class],
            [
              'class' => BDataColumn::class,
              'type' => 'html',
              'value' => function ($data) {
                return CHtml::tag('div', ['style' => 'max-height: 25px; max-width: 25px;'],CHtml::tag('img', [
                  'src' => $data->getImage('image'),
                ]));
              }
            ],
          ),
          'condition' => $isQuestion
        ],
        [
          'name' => 'actions',
          'header' => 'Действия',
          'htmlOptions' => ['class' => 'button-column'],
          'filter' => false,
          'class' => BConditionDataColumn::class,
          'columns' => array(
            [
              'class' => \argilla\modules\quiz\views\BButtonQuestionColumn::class,
            ],
            ['class' => BDataColumn::class],
          ),
          'condition' => $isQuestion
        ],
      ),
    ]);
    ?>
  </td>
</tr>