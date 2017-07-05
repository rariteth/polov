<?php
/**
 * @var FController $this
 */
?>
<ul class="wrapper">
  <?php foreach($this->getMenuBuilder()->getMenu('catalog') as $item) {?>
    <li<?php if( $item->items()->isNotEmpty() ) echo " class=\"has-dropdown\""?>>
      <?php if( $url = $item->getUrl(false) ) {?>
        <a href="<?php echo $item->getUrl();?>"><?php echo $item->getLabel();?></a>
      <?php } else {?>
        <a><?php echo $item->getLabel();?></a>
      <?php }?>
      <?php if( $item->items()->isNotEmpty() ) $this->renderPartial('/menu/_structure_submenu', ['item' => $item]);?>
    </li>
  <?php }?>
</ul>