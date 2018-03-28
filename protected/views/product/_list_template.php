<?php
/**
 * @var ProductController $this
 * @var FActiveRecord|ProductSection $model
 * @var array $_data_
 * @var Banner[] $banners
 */
?>
  <div class="catalogue-page--group">

    <?php $this->renderPartial('filter/_filters', $_data_);?>

    <div class="catalogue-page--pre js-catalogue-pre">
      <div class="container">
        <?php $this->renderPartial('/_breadcrumbs');?>
        <div class="catalogue-page--caption-line">
          <h1 class="catalogue-page--caption"><?php echo Yii::app()->meta->setHeader($model->name)?></h1>

          <div class="catalogue--sorting">
            {sorter}
          </div>
        </div>
      </div>

      <?php if( $model instanceof ProductSection) {?>
        <?php if( $menu = $this->getMenuBuilder()->getTypeMenuByPartitionSectionId($model->partition->id, $model->id) ) {?>
          <div class="catalogue-page--categories-list">
            <div class="container">
              <ul>
                <?php foreach($menu as $id => $item) {?>
                  <li><a href="<?php echo CHtml::normalizeUrl($item['url'])?>"><?php echo $item['label']?></a></li>
                <?php }?>
              </ul>
            </div>
          </div>
        <?php }?>
      <?php } else if( $model instanceof ProductType ) {?>
        <?php if( $menu = $this->getMenuBuilder()->getTypeTagMenu($model) ) {?>
          <div class="catalogue-page--categories-list">
            <div class="container">
              <ul>
                <?php foreach($menu as $id => $item) {?>
                  <li><a href="<?php echo CHtml::normalizeUrl($item['url'])?>"><?php echo $item['label']?></a></li>
                <?php }?>
              </ul>
            </div>
          </div>
        <?php }?>
      <?php }?>

      <?php $text = $model instanceof FActiveRecord ? $this->getModelText($model) : $this->getText();  ?>
      <?php if($this->isFirstPage() && $text ) { ?>
        <div class="container">
          <div class="text-container"><?php echo $text?></div>
        </div>
      <?php } ?>

      <?php if (false) { ?>
        <div class="catalogue--tags">
          <div class="container">
            <a class="item" href="">Товары для ухода за одеждой и мебелью</a>
            <a class="item" href="">Лейки</a>
            <a class="item" href="">Стремянки алюминиевые</a>
            <a class="item" href="">Товары для дома</a>
            <a class="item" href="">Интерьер</a>
            <a class="item" href="">Товары для ухода за одеждой и мебелью</a>
            <a class="item" href="">Лейки</a>
            <a class="item" href="">Стремянки алюминиевые</a>
            <a class="item" href="">Товары для дома</a>
            <a class="item" href="">Интерьер</a>
            <a class="item" href="">Товары для ухода за одеждой и мебелью</a>
            <a class="item" href="">Лейки</a>
            <a class="item" href="">Стремянки алюминиевые</a>
            <a class="item" href="">Товары для дома</a>
            <a class="item" href="">Интерьер</a>
            <a class="item" href="">Товары для ухода за одеждой и мебелью</a>
            <a class="item" href="">Лейки</a>
            <a class="item" href="">Стремянки алюминиевые</a>
            <a class="item" href="">Товары для дома</a>
            <a class="item" href="">Интерьер</a>
            <a class="item" href="">Товары для ухода за одеждой и мебелью</a>
            <a class="item" href="">Лейки</a>
            <a class="item" href="">Стремянки алюминиевые</a>
            <a class="item" href="">Товары для дома</a>
            <a class="item" href="">Интерьер</a>
            <a class="item" href="">Товары для ухода за одеждой и мебелью</a>
            <a class="item" href="">Лейки</a>
            <a class="item" href="">Стремянки алюминиевые</a>
            <a class="item" href="">Товары для дома</a>
            <a class="item" href="">Интерьер</a>
          </div>
        </div>
      <?php } ?>

      <?php foreach($banners as $banner) {?>
        <?php $banner->render([], ['class' => 'catalogue-page--teaser not-mobile'])?>
        <?php $banner->render([], ['class' => 'catalogue-page--teaser only-mobile'], false, true)?>
      <?php }?>
    </div>
  </div>

{items}

<div class="wrapper">
  {pager}
</div>

<?php if( ($text = $this->getBottomText()) && $this->isFirstPage() ) { ?>
  <div class="wrapper catalogue-page--bottom">
    <div class="text-container">
      <?php echo $text?>
    </div>
  </div>
<?php } ?>
