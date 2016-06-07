<?php
/**
 * @var NewsController $this
 * @var News $data
 */
?>
<article class="news-announce">
  <?php if( $data->image ) { ?>
    <a href="<?php echo $data->getUrl()?>" class="news-announce--image">
      <img src="<?php echo $data->image->pre?>" alt="" />
    </a>
  <?php } ?>
  <div class="inner">
    <?php if( $data->section_id == NewsSection::ID_NEWS ) {?>
      <time datetime="<?php echo $data->getFormatDate('Y-m-d')?>" class="news-announce--date"><?php echo $data->getFormatDate()?></time>
    <?php }?>
    <a href="<?php echo $data->getUrl()?>" class="news-announce--caption"><?php echo $data->name?></a>
    <div class="news-announce--text">
      <?php echo $data->notice?>
    </div>
    <div class="text-center">
      <a href="<?php echo $data->getUrl()?>" class="btn black-contour-btn thick-border h31btn p15btn s14 uppercase light">Подробнее</a>
    </div>
  </div>
</article>