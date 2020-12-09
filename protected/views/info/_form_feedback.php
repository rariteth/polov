<?php
/**
 * @var InfoController $this
 */
?>
<section class="feedback-section feedback-section--with-bg">
  <div class="subcaption">Свяжитесь с нами</div>
  <?php echo $this->getQuestionForm('frontend.forms.info.FeedbackForm')->render();?>
</section>