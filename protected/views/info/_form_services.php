<?php
$form = $this->getQuestionForm('frontend.forms.info.ServicesForm');
$form->model->categoryId = $model->id;
//;
?>

<section class="feedback-section feedback-section--with-bg" id="service-order">
  <div class="subcaption">Заказать услугу</div>
  <?php echo $form->render();?>
</section>
<?php $this->renderPartial('_form_js', $_data_);?>