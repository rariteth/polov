<?php
/**
 * @var FController $this
 * @var MenuElement $item
 * @var array $_data_
 */
?>
<div class="dropdown-wrapper">
  <ul class="dropdown double-dropdown">
    <?php if( $groupMenu = $item->items()->getFilteredElement('gray') ) $this->renderPartial('/menu/_gray_block', ['groupMenu' => $groupMenu]);?>
    <?php if( $groupMenu = $item->items()->getFilteredElement('white') ) $this->renderPartial('/menu/_white_block', ['groupMenu' => $groupMenu, 'sectionId' => $item->getSysname()]);?>
  </ul>
</div>