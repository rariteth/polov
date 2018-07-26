<?php
/**
 * @var FController $this
 */
?>
<nav class="main-menu only-desktop js-menu">
  <div class="wrapper">
    <?php // ViewHelper::menu($this->getMenuBuilder()->getPartitionMenu())?>
    <ul>
      <li class="has-dropdown">
        <a href="">Каталог обоев</a>
        <div class="dropdown">
          <ul class="wrapper">
            <li class="dropdown--column">
              <span class="dropdown--caption">Помещение</span>
              <?php /*
              <ul>
                <li><a href="">Детская</a></li>
                <li><a href="">Кухня</a></li>
                <li><a href="">Прихожая</a></li>
                <li><a href="">Гостиная</a></li>
                <li><a href="">Спальня</a></li>
                <li><a href="">Комната</a></li>
                <li><a href="">Коридор</a></li>
                <li><a href="">Офис</a></li>
                <li><a href="">Кабинет</a></li>
              </ul>
              */?>
              <?php echo ViewHelper::menu($this->getMenuBuilder()->getCatalogRoomMenu()) ?>
            </li>
            <li class="dropdown--column">
              <span class="dropdown--caption">Вид</span>
              <?php /*
              <ul>
                <li><a href="">Обои под покраску</a></li>
                <li><a href="">Флизелиновые обои</a></li>
                <li><a href="">Текстильные обои</a></li>
                <li><a href="">Виниловые обои</a></li>
                <li><a href="">Бумажные обои</a></li>
                <li><a href="">Стеклярус</a></li>
                <li><a href="">Флоковые обои</a></li>
                <li><a href="">Натуральные обои</a></li>
              </ul>
              */?>
              <?php echo ViewHelper::menu($this->getMenuBuilder()->getCatalogVidMenu()) ?>
            </li>
            <li class="dropdown--column">
              <span class="dropdown--caption">Цена</span>
              <?php /*
              <ul>
                <li><a href="">До 2 000</a></li>
                <li><a href="">От 2 000 до 4 000</a></li>
                <li><a href="">От 4 000 до 6 000</a></li>
                <li><a href="">От 6 000 до 8 000</a></li>
                <li><a href="">Свыше 8 000</a></li>
              </ul>
              */?>
              <?php echo ViewHelper::menu($this->getMenuBuilder()->getCatalogPriceMenu()) ?>
            </li>
            <li class="dropdown--column dropdown--column_colors">
              <span class="dropdown--caption">Цвет</span>
              <?php /*
              <ul>
                <li class="item"><a href="" style="background-color: #eb5757"></a></li>
                <li class="item"><a href="" style="background-color: #f2c94c"></a></li>
                <li class="item"><a href="" style="background-color: #f2f2f2"></a></li>
                <li class="item"><a href="" style="background-color: #219653"></a></li>
                <li class="item"><a href="" style="background-color: #6fcf97"></a></li>
                <li class="item"><a href="" style="background-color: #2f80ed"></a></li>
                <li class="item"><a href="" style="background-color: #2d9cdb"></a></li>
                <li class="item"><a href="" style="background-color: #9b51e0"></a></li>
                <li class="item"><a href="" style="background-color: #7d94d8"></a></li>
                <li class="item"><a href="" style="background-color: #e7bd8d"></a></li>
                <li class="item"><a href="" style="background-color: #5ca5e1"></a></li>
                <li class="item"><a href="" style="background-color: #333146"></a></li>
                <li class="item"><a href="" style="background-color: #f2e4e8"></a></li>
                <li class="item"><a href="" style="background-color: #97cdfa"></a></li>
                <li class="item"><a href="" style="background-color: #828282"></a></li>
              </ul>
              */?>
              <?php echo ViewHelper::menu($this->getMenuBuilder()->getCatalogColorMenu()) ?>
            </li>
            <li class="dropdown--column">
              <span class="dropdown--caption">
                Популярные рисунки
                <a href="" class="dropdown--more-link">Все рисунки</a>
              </span>
              <?php /*
              <ul>
                <li><a href="">Детский для мальчиков</a></li>
                <li><a href="">Детский для девочек</a></li>
                <li><a href="">Дамаск</a></li>
                <li><a href="">Вензель</a></li>
                <li><a href="">Вазоны</a></li>
                <li><a href="">Медальоны</a></li>
                <li><a href="">Королевская лилия</a></li>
                <li><a href="">Восточный</a></li>
                <li><a href="">Цветы</a></li>
              </ul>
              */?>
              <?php echo ViewHelper::menu($this->getMenuBuilder()->getCatalogPictureMenu()) ?>
            </li>
            <li class="dropdown--column dropdown--column_multicolumn">
              <span class="dropdown--caption">
                Популярные бренды
                <a href="<?php echo $this->createUrl('product/categories') ?>" class="dropdown--more-link">Все бренды</a>
              </span>
              <?php /*
              <ul>
                <li><a href="">A Street Prints</a></li>
                <li><a href="">Alev Designs</a></li>
                <li><a href="">Arcadia (Thibaut)</a></li>
                <li><a href="">ARLIN</a></li>
                <li><a href="">A.S.CREATION</a></li>
                <li><a href="">Antonina Vella</a></li>
                <li><a href="">Architector</a></li>
                <li><a href="">ARTE</a></li>
                <li><a href="">Affresco</a></li>
                <li><a href="">Applico</a></li>
                <li><a href="">ARCHITECTS PAPER</a></li>
                <li><a href="">Arthouse</a></li>
              </ul>
              */?>
              <?php echo ViewHelper::menu($this->getMenuBuilder()->getCatalogBrandsMenu()) ?>
              <div class="dropdown--catalogue-link">
                <a href="">Показать все обои (около 50 000 артикулов)</a>
              </div>
            </li>
          </ul>
        </div>
      </li>
      <li><a href="">Коллекции</a></li>
      <li><a href="">Распродажа</a></li>
      <li><a href="">Доставка и оплата</a></li>
      <li><a href="/contacts/">Контакты</a></li>
    </ul>
  </div>
</nav>