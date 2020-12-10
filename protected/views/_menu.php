<?php
/**
 * @var FController $this
 */
?>
<nav class="header__catalogue js-menu">
  <?php  //ViewHelper::menu($this->getMenuBuilder()->getPartitionMenu())?>
  <?php $menu = ViewHelper::mergeMenu($this->getMenuBuilder()->getCatalogExtendedMenu());?>
  <ul>
    <?php foreach($menu as $item) {?>
      <?php if( empty($item['items']) ) {?>
        <li class="<?php echo !empty($item['cssclass']) ? $item['cssclass'] : '';?>"><a href="<?php echo CHtml::normalizeUrl($item['url']);?>"><?php echo $item['label'];?></a></li>
      <?php } else {?>
        <li class="has-dropdown">
          <a href="<?php echo CHtml::normalizeUrl($item['url']);?>"><?php echo $item['label'];?></a>
          <ul class="dropdown dropdown--first-level">
            <?php foreach($item['items'] as $level2) {?>
              <?php if( empty($level2['items']) ) {?>
                <li><a href="<?php echo CHtml::normalizeUrl($level2['url']);?>"><?php echo $level2['label'];?></a></li>
              <?php } else {?>
              <li class="has-dropdown">
                <a href="<?php echo CHtml::normalizeUrl($level2['url']);?>"><?php echo $level2['label'];?></a>
                <ul class="dropdown dropdown--second-level">
                  <?php foreach($level2['items'] as $level3) {?>
                    <?php if( $level3['sysname'] =='column' && !empty($level3['items']) ) {?>
                      <li class="dropdown__column">
                        <span class="dropdown__caption"><?php echo $level3['label'];?></span>
                        <ul>
                          <?php foreach($level3['items'] as $level4) {?>
                            <li><a href="<?php echo CHtml::normalizeUrl($level4['url']);?>"><?php echo $level4['label'];?></a></li>
                          <?php }?>
                        </ul>
                      </li>
                    <?php } else {?>
                      <li><a href="<?php echo CHtml::normalizeUrl($level3['url']);?>"><?php echo $level3['label'];?></a></li>
                    <?php }?>
                  <?php }?>
                </ul>
              </li>
              <?php }?>
            <?php }?>
          </ul>
        </li>
        <?php }?>
    <?php }?>
<!--    <li class="has-dropdown">
      <a href="">Напольные покрытия<i class="arrow"></i></a>
      <ul class="dropdown dropdown--first-level">
        <li class="has-dropdown">
          <a href="">SPC ламинат</a>
          <ul class="dropdown dropdown--second-level">
            <li class="dropdown__column">
              <span class="dropdown__caption">Бренд</span>
              <ul>
                <li><a href="">FloorFactor</a></li>
                <li><a href="">Aquafloor</a></li>
                <li><a href="">Alpine floor</a></li>
                <li><a href="">Vinilam</a></li>
                <li><a href="">Art East</a></li>
                <li><a href="">Cronaplast</a></li>
                <li><a href="">Fargo</a></li>
              </ul>
            </li>
            <li class="dropdown__column">
              <span class="dropdown__caption">Класс</span>
              <ul>
                <li><a href="">34</a></li>
                <li><a href="">43</a></li>
              </ul>
            </li>
            <li class="dropdown__column">
              <span class="dropdown__caption">Оттенок</span>
              <ul>
                <li><a href="">Светлый</a></li>
                <li><a href="">Тёмный</a></li>
              </ul>
            </li>
            <li class="dropdown__column">
              <span class="dropdown__caption">Цвет</span>
              <ul>
                <li><a href="">Бежевый</a></li>
                <li><a href="">Серый</a></li>
                <li><a href="">Коричневый</a></li>
              </ul>
            </li>
          </ul>
        </li>
        <li class="has-dropdown">
          <a href="">Виниловый пол</a>
          <ul class="dropdown dropdown--second-level">
            <li class="dropdown__column">
              <span class="dropdown__caption">Бренд</span>
              <ul>
                <li><a href="">FloorFactor</a></li>
                <li><a href="">Aquafloor</a></li>
                <li><a href="">Alpine floor</a></li>
                <li><a href="">Vinilam</a></li>
                <li><a href="">Art East</a></li>
                <li><a href="">Cronaplast</a></li>
                <li><a href="">Fargo</a></li>
              </ul>
            </li>
          </ul>
        </li>
        <li><a href="">Минеральный пол</a></li>
        <li class="has-dropdown">
          <a href="">Пробковый пол</a>
          <ul class="dropdown dropdown--second-level">
            <li class="dropdown__column">
              <span class="dropdown__caption">Бренд</span>
              <ul>
                <li><a href="">FloorFactor</a></li>
                <li><a href="">Aquafloor</a></li>
                <li><a href="">Alpine floor</a></li>
                <li><a href="">Vinilam</a></li>
                <li><a href="">Art East</a></li>
                <li><a href="">Cronaplast</a></li>
                <li><a href="">Fargo</a></li>
              </ul>
            </li>
          </ul>
        </li>
        <li><a href="">Массивная доска</a></li>
        <li class="has-dropdown">
          <a href="">Ламинат</a>
          <ul class="dropdown dropdown--second-level">
            <li class="dropdown__column">
              <span class="dropdown__caption">Бренд</span>
              <ul>
                <li><a href="">FloorFactor</a></li>
                <li><a href="">Aquafloor</a></li>
                <li><a href="">Alpine floor</a></li>
                <li><a href="">Vinilam</a></li>
                <li><a href="">Art East</a></li>
                <li><a href="">Cronaplast</a></li>
                <li><a href="">Fargo</a></li>
              </ul>
            </li>
          </ul>
        </li>
      </ul>
    </li>
    <li class="has-dropdown">
      <a href="">Стены и потолок<i class="arrow"></i></a>
      <ul class="dropdown dropdown--first-level">
        <li class="has-dropdown">
          <a href="">SPC ламинат</a>
          <ul class="dropdown dropdown--second-level">
            <li class="dropdown__column">
              <span class="dropdown__caption">Бренд</span>
              <ul>
                <li><a href="">FloorFactor</a></li>
                <li><a href="">Aquafloor</a></li>
                <li><a href="">Alpine floor</a></li>
                <li><a href="">Vinilam</a></li>
                <li><a href="">Art East</a></li>
                <li><a href="">Cronaplast</a></li>
                <li><a href="">Fargo</a></li>
              </ul>
            </li>
            <li class="dropdown__column">
              <span class="dropdown__caption">Класс</span>
              <ul>
                <li><a href="">34</a></li>
                <li><a href="">43</a></li>
              </ul>
            </li>
            <li class="dropdown__column">
              <span class="dropdown__caption">Оттенок</span>
              <ul>
                <li><a href="">Светлый</a></li>
                <li><a href="">Тёмный</a></li>
              </ul>
            </li>
            <li class="dropdown__column">
              <span class="dropdown__caption">Цвет</span>
              <ul>
                <li><a href="">Бежевый</a></li>
                <li><a href="">Серый</a></li>
                <li><a href="">Коричневый</a></li>
              </ul>
            </li>
          </ul>
        </li>
        <li class="has-dropdown">
          <a href="">Виниловый пол</a>
          <ul class="dropdown dropdown--second-level">
            <li class="dropdown__column">
              <span class="dropdown__caption">Бренд</span>
              <ul>
                <li><a href="">FloorFactor</a></li>
                <li><a href="">Aquafloor</a></li>
                <li><a href="">Alpine floor</a></li>
                <li><a href="">Vinilam</a></li>
                <li><a href="">Art East</a></li>
                <li><a href="">Cronaplast</a></li>
                <li><a href="">Fargo</a></li>
              </ul>
            </li>
          </ul>
        </li>
        <li><a href="">Минеральный пол</a></li>
        <li class="has-dropdown">
          <a href="">Пробковый пол</a>
          <ul class="dropdown dropdown--second-level">
            <li class="dropdown__column">
              <span class="dropdown__caption">Бренд</span>
              <ul>
                <li><a href="">FloorFactor</a></li>
                <li><a href="">Aquafloor</a></li>
                <li><a href="">Alpine floor</a></li>
                <li><a href="">Vinilam</a></li>
                <li><a href="">Art East</a></li>
                <li><a href="">Cronaplast</a></li>
                <li><a href="">Fargo</a></li>
              </ul>
            </li>
          </ul>
        </li>
        <li><a href="">Массивная доска</a></li>
        <li class="has-dropdown">
          <a href="">Ламинат</a>
          <ul class="dropdown dropdown--second-level">
            <li class="dropdown__column">
              <span class="dropdown__caption">Бренд</span>
              <ul>
                <li><a href="">FloorFactor</a></li>
                <li><a href="">Aquafloor</a></li>
                <li><a href="">Alpine floor</a></li>
                <li><a href="">Vinilam</a></li>
                <li><a href="">Art East</a></li>
                <li><a href="">Cronaplast</a></li>
                <li><a href="">Fargo</a></li>
              </ul>
            </li>
          </ul>
        </li>
      </ul>
    </li>
    <li class="has-dropdown">
      <a href="">Для террас<i class="arrow"></i></a>
      <ul class="dropdown dropdown--first-level">
        <li class="has-dropdown">
          <a href="">SPC ламинат</a>
          <ul class="dropdown dropdown--second-level">
            <li class="dropdown__column">
              <span class="dropdown__caption">Бренд</span>
              <ul>
                <li><a href="">FloorFactor</a></li>
                <li><a href="">Aquafloor</a></li>
                <li><a href="">Alpine floor</a></li>
                <li><a href="">Vinilam</a></li>
                <li><a href="">Art East</a></li>
                <li><a href="">Cronaplast</a></li>
                <li><a href="">Fargo</a></li>
              </ul>
            </li>
            <li class="dropdown__column">
              <span class="dropdown__caption">Класс</span>
              <ul>
                <li><a href="">34</a></li>
                <li><a href="">43</a></li>
              </ul>
            </li>
            <li class="dropdown__column">
              <span class="dropdown__caption">Оттенок</span>
              <ul>
                <li><a href="">Светлый</a></li>
                <li><a href="">Тёмный</a></li>
              </ul>
            </li>
            <li class="dropdown__column">
              <span class="dropdown__caption">Цвет</span>
              <ul>
                <li><a href="">Бежевый</a></li>
                <li><a href="">Серый</a></li>
                <li><a href="">Коричневый</a></li>
              </ul>
            </li>
          </ul>
        </li>
        <li class="has-dropdown">
          <a href="">Виниловый пол</a>
          <ul class="dropdown dropdown--second-level">
            <li class="dropdown__column">
              <span class="dropdown__caption">Бренд</span>
              <ul>
                <li><a href="">FloorFactor</a></li>
                <li><a href="">Aquafloor</a></li>
                <li><a href="">Alpine floor</a></li>
                <li><a href="">Vinilam</a></li>
                <li><a href="">Art East</a></li>
                <li><a href="">Cronaplast</a></li>
                <li><a href="">Fargo</a></li>
              </ul>
            </li>
          </ul>
        </li>
        <li><a href="">Минеральный пол</a></li>
        <li class="has-dropdown">
          <a href="">Пробковый пол</a>
          <ul class="dropdown dropdown--second-level">
            <li class="dropdown__column">
              <span class="dropdown__caption">Бренд</span>
              <ul>
                <li><a href="">FloorFactor</a></li>
                <li><a href="">Aquafloor</a></li>
                <li><a href="">Alpine floor</a></li>
                <li><a href="">Vinilam</a></li>
                <li><a href="">Art East</a></li>
                <li><a href="">Cronaplast</a></li>
                <li><a href="">Fargo</a></li>
              </ul>
            </li>
          </ul>
        </li>
        <li><a href="">Массивная доска</a></li>
        <li class="has-dropdown">
          <a href="">Ламинат</a>
          <ul class="dropdown dropdown--second-level">
            <li class="dropdown__column">
              <span class="dropdown__caption">Бренд</span>
              <ul>
                <li><a href="">FloorFactor</a></li>
                <li><a href="">Aquafloor</a></li>
                <li><a href="">Alpine floor</a></li>
                <li><a href="">Vinilam</a></li>
                <li><a href="">Art East</a></li>
                <li><a href="">Cronaplast</a></li>
                <li><a href="">Fargo</a></li>
              </ul>
            </li>
          </ul>
        </li>
      </ul>
    </li>-->

  </ul>
</nav>
