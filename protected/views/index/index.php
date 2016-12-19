<?php
/**
 * @var IndexController $this
 * @var array $_data_
 */
?>

<div class="wrapper m15">
  <?php ViewHelper::header('Сеть экспертных магазинов велосипедов и спортивных товаров', 'h1', ['class' => 'h1 bb', 'style' => 'margin-top: 1rem'])?>
</div>

<?php $this->renderPartial('_banners', $_data_)?>

<?php if( $items = $this->getMenuBuilder()->getPartitionsMenu(null, false) ) { ?>
<div class="only-mobile index-links">
  <div class="wrapper">
    <div class="index-links-container level-1-paddings">
      <?php foreach($items as $item) { ?>
        <?php echo CHtml::link('<span>'.$item['label'].'</span>', $item['url'])?>
      <?php } ?>
      <!--<a href="" class="highlighted"><span>Акции и скидки</span></a>
      <a href="" class="highlighted"><span>Услуги</span></a>-->
    </div>
  </div>
</div>
<?php } ?>

<?php //$this->renderPartial('_actions', $_data_)?>

<?php if($this->beginCache('index/showcase', array('duration' => 300))) { ?>
  <?php $this->renderPartial('_showcase', array('showcase' => $this->getShowCase())); ?>
<?php $this->endCache(); } ?>

<div class="double-m mobile-m0">
  <div class="index-description-block">
    <div class="wrapper">
      <div class="inner">
        <?php echo $this->textBlockRegister('Текст на главной')?>
      </div>
    </div>
  </div>
</div>

<?php $this->renderPartial('/_shop_features')?>
<?php //$this->renderPartial('_responses')?>