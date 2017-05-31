<?php
/**
 * @var FController $this
 * @var MenuElement $item
 * @var array $_data_
 * @var integer $sectionId
 */
?>
<?php if( $columnList = $groupMenu->items()->getFilteredList('column') ) {?>
  <li class="menu--body column-group-menu">
    <ul>
      <?php foreach($columnList as $column) {?>
        <?php if( $column->items()->isEmpty() ) continue;?>
        <li class="menu--column">
          <ul>
            <?php foreach($column->items()->getList() as $columnMenu) {?>
              <?php echo WineHelper::createSubmenu($columnMenu->getLabel(), $columnMenu->items()->getList(),  $columnMenu->getSysname() === 'country' ? 'countries-group' : '');?>
            <?php }?>
          </ul>
        </li>
      <?php }?>

      <?php echo Yii::app()->controller->renderPartial('/menu/_wine_day_menu', ['sectionId' => $sectionId], true);?>
      <?php /*

      <li class="menu--column">
        <ul>
          <li class="menu--group countries-group">
            <a href="#" class="menu-group--caption">Страны</a>
            <ul>
              <li class="flag-au"><a href="#">Австралия <span class="counter">1441</span></a></li>
              <li class="flag-de"><a href="#">Германия <span class="counter">655</span></a></li>
              <li class="flag-ge"><a href="#">Грузия <span class="counter">420</span></a></li>
              <li class="flag-es"><a href="#">Испания <span class="counter">4080</span></a></li>
              <li class="flag-it"><a href="#">Италия <span class="counter">16848</span></a></li>
              <li class="flag-fr"><a href="#">Франция <span class="counter">18025</span></a></li>
              <li class="flag-cl"><a href="#">Чили <span class="counter">2683</span></a></li>
              <li class="flag-za"><a href="#">ЮАР <span class="counter">1012</span></a></li>
              <li class="all"><a href="#">ВСЕ</a></li>
            </ul>
          </li>
        </ul>
      </li>

      <li class="menu--column">
        <ul>
          <li class="menu--group">
            <a href="#" class="menu-group--caption">Популярное вино</a>
            <ul>
              <li><a href="#">Кьянти</a></li>
              <li><a href="#">Бордо</a></li>
              <li><a href="#">Просекко</a></li>
              <li><a href="#">Риоха</a></li>
              <li><a href="#">Шабли</a></li>
              <li><a href="#">Бургундия</a></li>
              <li><a href="#">Тоскана</a></li>
              <li><a href="#">ВСЕ</a></li>
            </ul>
          </li>

          <li class="menu--group extra-menu-group">
            <ul>
              <li><a href="#">Вино в подарочной коробке</a></li>
              <li><a href="#">Винные наборы</a></li>
            </ul>
          </li>
        </ul>
      </li>



      <li class="menu--column menu-slider-column">
        <div class="menu-slider-column--caption">Вина<br> со срочной доставкой</div>
        <div class="vitrine tile-view menu-slider js-menu-slider">


          <div class="tos-wrapper tos-inline tos-fx-slide tos-fit tos-has-prev tos-has-next tos-opening tos-hover tos-opened"><div class="tos-slider" style="left: 0%;"><div class="tos-slide" style="width: 100%;"><a href="#" class="product">
                  <div class="product--image">
                    <img src="/f/images/product.jpg" alt="">
                  </div>
                  <div class="product--name">
                    Вино Castro Ventosa, "El Castro de Valtuille" Joven, Bierzo DO, 2015
                  </div>
                  <div class="product--price">
                    <div class="product-price--label">
                      Цена
                    </div>
                    <div class="group">
                      <div class="old-price">500 000</div>
                      <div class="price">265 855</div>
                    </div>
                    <div cpass="product-price--currency">
                      руб.
                    </div>
                  </div>
                </a></div><div class="tos-slide" style="width: 100%;"><a href="#" class="product">
                  <div class="product--image">
                    <img src="/f/images/product.jpg" alt="">
                  </div>
                  <div class="product--name">
                    Вино Castro Ventosa, "El Castro de Valtuille" Joven, Bierzo DO, 2015
                  </div>
                  <div class="product--price">
                    <div class="product-price--label">
                      Цена
                    </div>
                    <div class="group">
                      <div class="old-price">500 000</div>
                      <div class="price">265 855</div>
                    </div>
                    <div cpass="product-price--currency">
                      руб.
                    </div>
                  </div>
                </a></div></div><a class="tos-prev" href="#"><span></span></a><a class="tos-next" href="#"><span></span></a></div></div>
      </li>

      */?>
    </ul>
  </li>
<?php }?>