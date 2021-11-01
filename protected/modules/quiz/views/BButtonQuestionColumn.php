<?php

namespace argilla\modules\quiz\views;

use BButtonColumn;
use CJavaScriptExpression;
use Yii;

Yii::import('backend.widgets.grid.BButtonColumn');

class BButtonQuestionColumn extends BButtonColumn
{
  public $template = '{update} {delete}';

  public $deleteButtonUrl = 'Yii::app()->controller->createUrl("/quiz/quizQuestion/delete/",array("id"=>$data->primaryKey))';

  public function init()
  {
    $script = "function(e) {
      e.preventDefault();
      assigner.open(this.href, {'updateGridId' : '{$this->grid->id}'});
    }";

    $this->buttons['update'] = array(
      'url' => function ($data) {
        return Yii::app()->controller->createUrl("/quiz/quizQuestion/update/", ["id" => $data->primaryKey, 'popup' => true]);
      },
      'click' => new CJavaScriptExpression($script),
    );

    parent::init();

    $this->buttons['delete']['url'] = 'Yii::app()->controller->createUrl("/quiz/quizQuestion/delete", array("id" => $data->primaryKey))';
  }
}