<?php
/**
 * @var NewsController $this
 * @var News $data
 */
?>

<article class="item">
  <a href="<?php echo $data->getUrl()?>" class="item--image" style="background-image: url('<?php echo $data->image?>')"></a>
  <div class="item--body">
    <div class="group">
      <div class="item--top">
        <div class="item--section">
          <?php /*
          Рубрика <img src="/i/blog/section-icon-1.png" class="item--section-icon" alt="" /> Винные советы
          */ ?>
        </div>
        <time datetime="<?php echo $data->getFormatDate('Y-m-d')?>" class="item--date"><?php echo $data->getFormatDate()?></time>
      </div>
      <div class="item--caption">
        <a href="<?php echo $data->getUrl()?>"><?php echo $data->name?></a>
      </div>
      <div class="item--subcaption">
        <?php echo $data->subcaption?>
      </div>
      <div class="item--text">
        <?php echo $data->notice?>
      </div>
    </div>
    <div class="item--bottom">
      <a href="<?php echo $data->getUrl()?>" class="item--link">Читать статью</a>
      <?php /*
      <div class="item--stats">
        <div class="stat-item views">256</div>
        <div class="stat-item comments">1 комментарий</div>
        <div class="stat-item time">15 мин.</div>
      </div>
      */ ?>
    </div>
  </div>
</article>