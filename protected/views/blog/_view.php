<?php
/**
 * @var NewsController $this
 * @var News $data
 */
?>

<article class="item">
  <a href="<?php echo $data->getUrl()?>" class="item--image" style="background-image: url('<?php echo $data->getImage('preview') ?>')"></a>
  <div class="item--body">
    <div class="group">
      <div class="item--top">
        <div class="item--section">
          Рубрика <img src="<?php echo $data->section->getImage('icon') ?>" class="item--section-icon" alt="<?php echo $data->section->name ?>" /> <?php echo $data->section->name ?>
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
      <div class="item--stats">
        <div class="stat-item views"><?php echo $data->views ?></div>
        <div class="stat-item comments cackle-comment-count" data-cackle-channel="<?php echo BlogHelper::commentChannel($data->id)?>"></div>
        <div class="stat-item time"><?php echo $data->time_read ?></div>
      </div>
    </div>
  </div>
</article>