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

<ul class="tabs-nav only-small-mobile">
  <?php foreach($sections as $item) {?>
    <li class="link"><a href="<?php echo $item->getUrl();?>"><?php echo $item->name;?><i class="icon"></i></a></li>
  <?php }?>
  <li class="link"><a href="">Вопросы и ответы<i class="icon"></i></a></li>
</ul>
