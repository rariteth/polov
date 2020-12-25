<?php
/**
 * @var ProductController $this
 * @var Banner|null $banner
 */
?>
<?php if( $banner = Arr::get($this->getVarProxy(), 'productListBanner') ) {?>

  <a class="vitrine-teaser vitrine-teaser--pos-2-1" <?php echo $banner->url ? 'href="'.$banner->url.'"' : ''?> <?php echo $banner->new_window ? ' target="__blank"' : ""?>>
    <?php if($banner->code) {?>
      <?php echo $banner->code?>
    <?php } else if($banner->image) {?>
      <img src="<?php echo $banner->image;?>" alt="">
    <?php }?>
  </a>
<?php }?>