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
              <?php echo WineHelper::createSubmenu($columnMenu->getLabel(), $columnMenu->items()->getList(),  $columnMenu->getCssClass());?>
            <?php }?>
          </ul>
        </li>
      <?php }?>

      <?php echo Yii::app()->controller->renderPartial('/menu/_wine_day_menu', ['sectionId' => $sectionId], true);?>
    </ul>
  </li>
<?php }?>