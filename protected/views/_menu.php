<?php
/**
 * @var FController $this
 */
?>
<nav class="header__catalogue js-menu">
  <?php  //ViewHelper::menu($this->getMenuBuilder()->getPartitionMenu())?>
  <ul>
    <?php foreach($this->getMenuBuilder()->getPartitionMenu() as $item) {?>
      <li><a href="<?php echo CHtml::normalizeUrl($item['url']);?>"><?php echo $item['label'];?></a></li>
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
    <li class="action-item"><a href="">Распродажа</a></li>
    <li><a href="">Укладка и уход</a></li>
    <li><a href="">Услуги</a></li>
    <li class="helper-item"><a href="">Онлайн-помощник</a></li>
  </ul>
</nav>
