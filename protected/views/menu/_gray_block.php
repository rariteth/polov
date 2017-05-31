<?php
/**
 * @var FController $this
 * @var MenuElement $groupMenu
 * @var array $_data_
 */
?>
<?php if( $columnList = $groupMenu->items()->getFilteredList('column') ) {?>
  <li class="menu--filters column-group-menu">
    <ul>
      <?php foreach($columnList as $column) {?>
        <?php if( $column->items()->isEmpty() ) continue;?>
        <li class="menu--column">
          <ul>
            <?php foreach($column->items()->getList() as $columnMenu) {?>
              <?php echo WineHelper::createSubmenu($columnMenu->getLabel(), $columnMenu->items()->getList(),  $columnMenu->getSysname() === 'color' ? 'colors-group' : '');?>
            <?php }?>
          </ul>
        </li>
      <?php }?>
    </ul>
  </li>
<?php }?>