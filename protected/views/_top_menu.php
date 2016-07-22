<?php
/**
 * @var FController $this
 */
?>

<div class="menu horizontal-menu top-menu fl">
  <?php $this->widget('FMenu', array(
    'items' => $this->getMenuBuilder()->getPartitionsMenu($this->getCurrentPartition()),
    'submenuHtmlOptions' => array('class' => 'dropdown')
  ))?>
</div>