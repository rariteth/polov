<?php
/**
 * @var ContactController $this
 * @var Contact $model
 */
?>

<div class="contact-page">
  <div class="wrapper">
    <?php $this->renderPartial('/_breadcrumbs');?>

    <h1 class="contact--caption"><?php echo Yii::app()->meta->setHeader('Контакты')?></h1>

    <div class="contact--info">
      <div class="row row_justify">
        <div class="column">
          <div class="contact--group">
            <div class="contact--group-caption">Адрес</div>
            <div class="contact--group-text">
              <?php echo $model->address?>
            </div>
          </div>
          <?php if( $work_hours = $model->getFields('work_hours') ) { ?>
            <?php foreach($work_hours as $item) { ?>
              <div class="contact--group">
                <div class="contact--group-caption"><?php echo $item->description?></div>
                <div class="contact--group-text">
                  <?php echo $item->value?>
                </div>
              </div>
            <?php } ?>
          <?php } ?>
        </div>

        <?php if( $phones = $model->getFields('phones') ) { ?>
          <div class="column">
            <div class="contact--group contact--group_phones">
              <div class="contact--group-caption">Телефоны</div>
              <div class="contact--group-text">
                <?php foreach($phones as $phone) { ?>
                  <p class="item"><?php echo $phone->value?> <?php echo $phone->description?></p>
                <?php } ?>
              </div>
            </div>
          </div>
        <?php } ?>

        <?php if( $emails = $model->getFields('emails') ) { ?>
          <div class="column">
            <div class="contact--group contact--group_emails">
              <div class="contact--group-caption">Почта</div>
              <div class="contact--group-text">
                <?php foreach($emails as $email) { ?>
                  <p class="item">
                    <a href="mailto:<?php echo $email->value?>"><?php echo $email->value?></a>
                    <span class="item--description"><?php echo $email->description?></span>
                  </p>
                <?php } ?>
                <p class="item item_callback-link">
                  <a class="js-overlay" href="#callback-popup">через форму обратной связи</a>
                </p>
              </div>
            </div>
          </div>
        <?php } ?>

        <div class="column">
          <div class="contact--group">
            <div class="contact--group-caption">Юридическая информация</div>
            <div class="contact--group-text">
              <?php echo $model->notice?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="contact--map">
    <?php echo $model->map?>
  </div>
</div>
