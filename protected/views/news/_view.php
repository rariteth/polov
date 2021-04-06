<?php
use argilla\modules\news\controllers\NewsController;
use argilla\modules\news\models\News;
use argilla\modules\news\models\NewsSection;
/**
 * @var NewsController $this
 * @var News $data
 * @var integer $index
 */
?>

<div class="item <?php echo $index < 10 ? ' first-ten' : ''?>">
  <?php if( $data->image ) { ?>
    <a href="<?php echo $data->getUrl()?>" class="item__image">
      <img class="js-lazy-pic" src="/i/sp.gif" data-src="<?php echo $data->image->pre?>" alt=""
        width="<?php echo getimagesize(Yii::getPathOfAlias('webroot').$image->pre)[0] ?>"
        height="<?php echo getimagesize(Yii::getPathOfAlias('webroot').$image->pre)[1] ?>" />
    </a>
  <?php } ?>
  <div class="item__content">
    <div class="item__date"><?php echo $data->getFormatDate()?></div>
    <div class="item__name">
      <a href="<?php echo $data->getUrl()?>">
        <?php echo $data->name?>
      </a>
    </div>
    <div class="item__text">
      <p>
        <?php echo $data->notice?>
      </p>
    </div>
  </div>
</div>
