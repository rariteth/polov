<?php
/**
 * @var FController $this
 */
?>
<ul class="wrapper">
  <?php foreach($this->getMenuBuilder()->getMenu('catalog') as $item) {?>
    <li<?php if( $item->items()->isNotEmpty() ) echo " class=\"has-dropdown\""?>>
      <a href="<?php echo $item->getUrl();?>"><?php echo $item->getLabel();?></a>
      <?php if( $item->items()->isNotEmpty() ) $this->renderPartial('/menu/_structure_submenu', ['item' => $item]);?>
    </li>
  <?php }?>
</ul>