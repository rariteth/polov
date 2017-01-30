<?php
/**
 * @var ProductController $this
 * @var array $customTypeMenu
 */
?>
<?php if( !empty($customTypeMenu) ) {?>
  <div class="wrapper tag-nav is-collapsed normal-m js-tag-nav">
    <span class="tag-nav--caption bb">
      Популярные запросы:
    </span>
    <?php foreach($customTypeMenu as $id => $item) {?>
      <a class="tag-nav--link" href="<?php echo $item['normalizedUrl']?>"><?php echo $item['label']?></a>
    <?php }?>
    <span class="tag-nav--expand js-toggle">Ещё</span>
    <span class="tag-nav--collapse js-toggle">Свернуть</span>
  </div>
<?php }?>