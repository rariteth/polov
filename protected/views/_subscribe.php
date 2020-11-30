<?php
/**
 * @var FController $this
 */
?>
<section class="email-section">
  <div class="wrapper">
    <div class="email-section__caption hero-caption">Будь первым</div>
    <div class="email-section__text">
      <p>
        Подпишись и&nbsp;получай важную информацию о&nbsp;новинках, скидках, акциях первым! Никакого спама, обещаем.
      </p>
    </div>
    <?php $this->widget(argilla\modules\subscribe\components\SubscribeWidget::class, [
        'formHtmlOptions' => ['class' => 'email-form'],
        'buttonHtmlOptions' => ['class' => 'btn'],
        'buttonText' => '<i class="icon"></i>'
    ])
    ?>
  </div>
</section>
