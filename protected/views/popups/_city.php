<?php
/**
 * @var FController $this
 */
?>
<div class="popup city-popup" id="city-popup">
  <button class="popup__close js-close-popup"></button>
  <div class="popup__caption"><span>Укажите Ваш город</span></div>
  <ul>
  <?php foreach($this->citys as $city) {?>
    <li data-url="<?php echo $city->url;?>" data-id="<?php echo $city->id;?>"<?=($this->curcity['name'] == $city->name ? ' class="active"' : '')?>><?php echo $city->name?></li>
  <?php }?>
  </ul>
</div>
