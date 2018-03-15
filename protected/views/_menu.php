<?php
/**
 * @var FController $this
 */
?>
<div class="header--line header--line_2">
  <nav class="header--menu js-menu js-header-menu">
    <?php ViewHelper::menu($this->getMenuBuilder()->getTopMenu(), [], ['submenuHtmlOptions' => ['class' => 'dropdown dropdown_first-level']])?>
  </nav>
</div>