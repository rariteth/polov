<?php
/**
 * @var ContactController $this
 * @var Contact $data
 */
?>
<div class="shop">
  <div class="shop--image">
    <img src="<?php echo $data->getImage('main');?>" alt="" />
  </div>
  <div class="shop--content">
    <div class="shop--name"><?php echo $data->name?></div>

    <?php if( $phones = $data->getFields('phones') ) { ?>
      <?php foreach($phones as $phone) { ?>
        <div class="shop--phone"><?php echo $phone->value?> <?php echo $phone->description?></div>
      <?php } ?>
    <?php } ?>

    <div class="shop--address">
      <?php echo $data->address?>
    </div>

    <div class="shop--worktime">
      <?php echo $data->notice?>
    </div>

    <div class="shop--link">
      <a href="<?php echo $this->createUrl('contact/shop', ['url' => $data->url]);?>"><span>Схема проезда и ассортимент</span></a>
    </div>
  </div>
</div>