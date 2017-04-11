<?php
/**
 * @var FController $this
 */
?>
<nav class="header--menu only-desktop">
  <?php $this->widget('FMenu', array('items' => $this->getMenuBuilder()->getTopMenu(), 'htmlOptions' => ['class' => 'wrapper']))?>
</nav>