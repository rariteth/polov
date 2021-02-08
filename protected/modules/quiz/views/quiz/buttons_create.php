<div class="pull-right">
  <?php
  $this->widget('BAssignerButton', array(
    'label' => 'Добавить',
    'assignerOptions' => array(
      'iframeUrl' => $this->createUrl("/quiz/quizQuestion/create", array('argilla_modules_quiz_models_BQuizQuestion[quiz_id]' => $grid->skin['model']->id, 'popup' => true)),
      'updateGridId' => $grid->id
    ),
    'type' => 'info',
    'popupDepended' => true,
  ));
  ?>
</div>