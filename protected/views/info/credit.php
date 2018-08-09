<?php
/**
 * @var FController $this
 * @var Info $model
 * @var Contact $contact
 * @var array $_data_
 */
?>
<section class="info-page">
  <div class="wrapper">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>

  <div class="info-page--caption">
    <h1 class="h1"><?php echo Yii::app()->meta->setHeader($model->name)?></h1>
  </div>

  <?php echo $model->content?>

  <section class="info-page--section">
    <div class="wrapper">
      <div class="credit-contact-caption h1 text-center">Контактная информация</div>

      <div class="credit-contact--content">
        <div class="credit-contact--column">
          <?php if( $phones = $contact->getFields('phones') ) { ?>
            <div class="credit-contact--phones">
              <?php foreach($phones as $phone) { ?>
                <div class="item">
                  <a href="tel:<?php echo $phone->getClearPhone();?>">
                    <?php echo $phone->value.' '.$phone->description;?>
                  </a>
                </div>
              <?php }?>
            </div>
          <?php } ?>
          <?php if( $messengers = $contact->getFields('messengers') ) { ?>
            <div class="credit-contact--messengers">
              <?php foreach($messengers as $item) { ?>
                <a class="item item_<?php echo $item->value?>" href="<?php echo $item->description?>"></a>
              <?php } ?>
            </div>
          <?php } ?>
        </div>

        <div class="credit-contact--column">
          <div class="credit-contact--address">
            <?php echo $contact->address?>
          </div>
          <?php if( $work_hours = $contact->getFields('work_hours') ) { ?>
            <div class="credit-contact--worktime">
              <?php foreach($work_hours as $item) { ?>
                <div class="item">
                  <?php echo ViewHelper::brToEndLine($item->value)?>
                  <?php echo ViewHelper::brToEndLine($item->description)?>
                </div>
              <?php } ?>
            </div>
          <?php } ?>
        </div>

        <div class="credit-contact--column">
          <div class="credit-contact--parking">
            <?php echo $this->textBlockRegister('Рассрочка - Контактная информация - Парковка', "
            <p>Для наших клиентов Шоурум в Москве зарезервированы парковочные места №26, 28.</p>
            <p>Позвоните, находясь перед шлагбаумом, слева от входа в БЦ Пальмира, мы вас встретим.</p>
            ")?>
          </div>
        </div>
      </div>

    </div>
  </section>

  <?php $this->renderPartial('/_features') ?>

</section>
