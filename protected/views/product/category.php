<?php
/**
 * @var ProductController $this
 * @var ProductCategory $category
 * @var string $header
 */
?>
<div class="brands-page">
  <div class="wrapper">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>

  <div class="wrapper">
    <h1 class="brands-page__caption subcaption">
      <?php echo Yii::app()->meta->setHeader($header)?>
    </h1>
  </div>

  <div class="wrapper">

    <div class="brands-page__text-block">
      <div class="text-container text-spoiler text-spoiler--mobile js-spoiler">
        <p class="text-spoiler__announce">
          <?php echo $category->notice;?>
        </p>
        <?php if( !empty($category->content) ) {?>
          <div class="text-spoiler__body js-spoiler-body">
              <?php echo $category->content;?>
          </div>
          <?php /* <button class="text-spoiler__trigger js-toggle-spoiler"><span class="collapsed-text">Показать ещё</span><span class="expanded-text">Свернуть</span></button>*/?>
        <?php }?>
      </div>
      <?php if( $category->image ) {?>
        <div class="brands-page__logo">
          <div class="brands-page__logo-canvas">
            <img src="<?php echo $category->image;?>" alt="">
          </div>
        </div>
      <?php }?>
    </div>

    <?php if( $menu ) {?>
      <div class="brands-page__categories">
        <div class="brands-page__categories-caption h3 big">
          Категории бренда: <?php echo $category->name;?>
        </div>
        <div class="text-container">
          <ul class="brands-page__categories-list">
            <?php foreach($menu as $item) {?>
              <li><a href="<?php echo CHtml::normalizeUrl($item['url'])?>"><?php echo $item['label'];?></a></li>
            <?php }?>
          </ul>
        </div>
      </div>
    <?php }?>
  </div>

</div>

<?php $this->renderPartial('/_subscribe', $_data_);?>

<?php // Критические стили для текущей страницы ?>
<?php Yii::app()->css->head('brands-critical.css')?>
