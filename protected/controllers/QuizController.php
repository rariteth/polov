<?php
/**
 * Class QuizController
 * @mixin QuizFormBehavior
 */
class QuizController extends FController
{
  public $layout = 'lite';

 public function behaviors()
 {
   return CMap::mergeArray(parent::behaviors(), [
     'quizFormBehavior' => ['class' => QuizFormBehavior::class]
   ]);
 }

  public function actionIndex()
  {
    $this->render('index');
  }
}
