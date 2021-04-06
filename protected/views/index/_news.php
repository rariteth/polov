    <?php
/**
 * @var \argilla\modules\news\models\News $item
 * @var integer $index
 */ ?>
    <div class="item">
      <?php if($item->image) {?>
        <a class="item__image" href="<?php echo $item->getUrl()?>">
          <img class="js-lazy-pic" src="/i/sp.gif" data-src="<?php echo $item->image->pre?>" alt=""
            width="<?php echo getimagesize(Yii::getPathOfAlias('webroot').$item->image->pre)[0] ?>"
            height="<?php echo getimagesize(Yii::getPathOfAlias('webroot').$item->image->pre)[1] ?>">
        </a>
      <?php }?>
      <div class="item__content">
        <?php if( $date = $item->getFormatDate() ) {?>
          <div class="item__date"><?php echo $date;?></div>
        <?php }?>
        <div class="item__name">
          <a href="<?php echo $item->getUrl();?>"><?php echo $item->name;?></a>
        </div>
        <div class="item__text">
          <?php echo $item->notice;?>
        </div>
      </div>
    </div>
