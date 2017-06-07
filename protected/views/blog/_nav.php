<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
?>



<div class="blog--sections">
  <div class="blog-sections--caption">Рубрики</div>
  <div class="blog-sections--list">
    <?php foreach(BlogSection::model()->with('postsCount')->findAll() as $item) { ?>
      <div class="item">
        <a href="<?php echo $item->getUrl() ?>">
          <span class="item--pic"><img src="<?php echo $item->getImage('icon') ?>" alt="" /></span>
          <?php echo $item->name ?>
          (<?php echo $item->postsCount ?>)
        </a>
      </div>
    <?php } ?>
  </div>
</div>
