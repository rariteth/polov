<?php
/**
 * @var SitemapController $this
 */
?>
<div class="wrapper nofloat">
  <section id="main" class="wide">
    <?php $this->renderPartial('/_breadcrumbs') ?>

    <h1 class="uppercase m20"><?php echo Yii::app()->meta->setHeader('Карта сайта') ?></h1>

    <div class="text-container m30 sitemap">
      <div class="l-main unhova">
        <div class="m15 bb">Общая информация</div>
        <?php $this->widget('FMenu', array('items' => $this->getSiteMapMenu()))?>
      </div>
      <div class="r-main unhova">
        <?php foreach($this->getCustomCatalogMenu() as $menu){?>
        
        <div class="m15 bb"><a  <?php  echo(!empty($menu->url) ? 'href="'.$menu->url.'"' : '')?> ><?php  echo $menu->name ?></a></div>
           <?php $this->widget('FMenu', array('items' => $menu->getItems()))?>
        <?php }?>
        
      </div>
      
    </div>

  </section>
</div>
