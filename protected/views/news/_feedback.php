<?php
use argilla\modules\news\controllers\NewsController;
use argilla\modules\news\models\News;
use argilla\modules\news\models\NewsSection;
/**
 * @var NewsController $this
 * @var News $model
 * @var News[] $relatedItems
 * @var FArrayDataProvider $relatedProductDataProvider
 */
?>

<section class="feedback-section js-feedback-section">
  <div class="subcaption">Возникли вопросы?<br> Пишите, мы ответим.</div>
  <?php echo $this->getQuestionForm()->render();?>
</section>