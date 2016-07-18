<?php
/**
 * @var FController $this
 */
?>

<?php if( $items = $this->getMenuBuilder()->getPartitionMenu($this->getCurrentPartition()) ) { ?>
  <div class="menu table-menu main-menu js-menu<?php echo count($items) < 4 ? ' short-menu' : ''?>" id="main-menu">
    <?php $this->widget('FMenu', array(
      'htmlOptions' => array('class' => 'mobile-categories-menu only-mobile'),
      'items' => $this->getMenuBuilder()->getPartitionsMenu($this->getCurrentPartition()),
      'submenuHtmlOptions' => array('class' => 'dropdown')
    ))?>

    <?php $this->widget('FMenu', array(
      'items' => $items,
      'htmlOptions' => array('class' => 'wrapper level-1-paddings'),
      'itemWrapperTag' => 'span',
      'submenuHtmlOptions' => array('class' => 'dropdown menu'),
    ))?>
  </div>
<?php } ?>