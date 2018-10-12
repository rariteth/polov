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
      <div class="dropdown">
        <ul class="wrapper">
          <li class="dropdown--column">
            <span class="dropdown--caption">Помещение</span>
            <?php echo ViewHelper::menu($this->getMenuBuilder()->getCatalogRoomMenu()) ?>
          </li>
          <li class="dropdown--column">
            <span class="dropdown--caption">Вид</span>
            <?php echo ViewHelper::menu($this->getMenuBuilder()->getCatalogVidMenu()) ?>
          </li>
          <li class="dropdown--column">
            <span class="dropdown--caption">Цена</span>
            <?php echo ViewHelper::menu($this->getMenuBuilder()->getCatalogPriceMenu()) ?>
          </li>
          <li class="dropdown--column dropdown--column_colors">
            <span class="dropdown--caption">Цвет</span>
            <?php echo ViewHelper::menu($this->getMenuBuilder()->getCatalogColorMenu()) ?>
          </li>
          <li class="dropdown--column">
            <span class="dropdown--caption">
              Популярные рисунки
              <?php ?><a href="<?php echo $this->createUrl('product/catalog')?>" class="dropdown--more-link">Все рисунки</a><?php ?>
            </span>
            <?php echo ViewHelper::menu($this->getMenuBuilder()->getCatalogPictureMenu()) ?>
          </li>
          <li class="dropdown--column dropdown--column_multicolumn">
            <span class="dropdown--caption">
              Популярные фабрики
              <a href="<?php echo $this->createUrl('product/collections') ?>" class="dropdown--more-link">Все фабрики</a>
            </span>
            <?php echo ViewHelper::menu($this->getMenuBuilder()->getCatalogBrandsMenu()) ?>
            <div class="dropdown--catalogue-link">
              <a href="<?php echo ViewHelper::getCatalogUrl() ?>">Показать все обои (около 50 000 артикулов)</a>
            </div>
          </li>
        </ul>
      </div>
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
