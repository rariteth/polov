<?php
/**
 * @var FController $this
 */
?>
<nav class="main-menu only-desktop js-menu">
  <?php // ViewHelper::menu($this->getMenuBuilder()->getPartitionMenu())?>
  <ul>
    <li class="has-dropdown catalogue-item">
      <a href="<?php echo ViewHelper::getCatalogUrl() ?>">Каталог обоев</a>
    </li>
    <?php /*
      getTopMenu([
        'itemClass' => '???', // Класс элемента верхнего меню, для которого должно раскрываться субменю
        'wrapperClass' => '???', // Класс того блока, в котором всплывает субменю
      ]);
    */ ?>
    <?php ViewHelper::menu($this->getMenuBuilder()->getTopMenu(['itemClass' => 'has-dropdown', 'wrapperClass' => 'wrapper']), [], ['menuWrapperTag' => false]) ?>
  </ul>
</nav>
