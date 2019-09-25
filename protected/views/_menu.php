<?php
/**
 * @var FController $this
 */
?>
<nav class="main-menu js-menu">
  <?php // ViewHelper::menu($this->getMenuBuilder()->getPartitionMenu())?>
  <ul>
    <?php /*
      getTopMenu([
        'itemClass' => '???', // Класс элемента верхнего меню, для которого должно раскрываться субменю
        'wrapperClass' => '???', // Класс того блока, в котором всплывает субменю
      ]);
    */ ?>
    <?php ViewHelper::menu($this->getMenuBuilder()->getTopMenu(['itemClass' => 'has-dropdown', 'wrapperClass' => 'wrapper']), [], ['menuWrapperTag' => false]) ?>
  </ul>
</nav>
