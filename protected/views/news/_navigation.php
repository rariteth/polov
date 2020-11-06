<?php
use argilla\modules\news\controllers\NewsController;
use argilla\modules\news\models\NewsSection;
/**
 * @var NewsController $this
 * @var NewsSection $section
 * @var NewsSection[] $sections
 * @var FActiveDataProvider $dataProvider
 */
?>

<ul class="tabs-nav">
  <?php foreach($sections as $item) {?>
    <?php if( $section->id == $item->id ) {?>
      <li class="is-active"><a><?php echo $item->name;?><i class="icon"></i></a></li>
    <?php } else {?>
      <li><a href="<?php echo $item->getUrl();?>"><?php echo $item->name;?><i class="icon"></i></a></li>
    <?php }?>
  <?php }?>

  <li><a href="/">Вопросы и ответы<i class="icon"></i></a></li>
</ul>

