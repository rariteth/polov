<?php
/**
 * @var ProductController $this
 * @var SActiveRecord|ProductSection $model
 * @var array $_data_
 * @var string $vitrineTextTop
 * @var string $vitrineTextBottom
 */
?>

<?php if( $menu ) { ?>
      <div class="catalogue-page__tags tags-list <?php echo !empty($cssClass) ? $cssClass : '';?>">
        <?php foreach($menu as $item) {?>
          <?php if( $item->isActive() ) {?>
            <a href="<?=(!preg_match('~/(articles|projects)/~', $item->getUrl()) ? $this->curcity['url'] : '')?><?php echo $item->getUrl();?>"><button class="item item--active"><?php echo $item->getLabel();?></button></a>
          <?php } else {?>
            <a href="<?=(!preg_match('~/(articles|projects)/~', $item->getUrl()) ? $this->curcity['url'] : '')?><?php echo $item->getUrl();?>"><button class="item"><?php echo $item->getLabel();?></button></a>
          <?php }?>
        <?php }?>
      </div>
<?php }?>