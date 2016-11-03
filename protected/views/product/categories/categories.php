<?php
/**
 * @var ProductController $this
 * @var ProductPartition $model
 * @var ProductCategory[] $categories
 * @var ProductCategory[] $popularCategories
 *
 */
?>
<div class="wrapper level-1-paddings">
  <div class="normal-m">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>
</div>

<div class="wrapper">
  <div class="group level-1-paddings">

    <?php if( !empty($popularCategories) ) {?>
      <div class="m50">
        <h1 class="h1 bb extended-m">Популярные бренды</h1>
       </div>

        <div class="group">
          <div class="main-brands m30">
            <?php foreach($popularCategories as $category) {?>
              <div class="brand js-brand">
                <div class="brand--logo js-brand-info-link"><img src="<?php echo $category->image;?>" alt="" /></div>
                <div class="brand--popup js-popup">
                  <span class="brand-popup--close js-brand-popup-close"></span>
                  <div class="brand-popup--inner">
                    <?php if( $model->isBikes() ) {?>
                      <?php $menu = Arr::divide($this->getMenuBuilder()->getTypeMenu(ProductSection::BIKES_ID), 2)?>
                      <div class="brand-popup--sections">
                        <ul class="row">
                          <?php foreach($menu as $part) {?>
                            <li class="column">
                              <ul>
                                <?php foreach($part as $item) {?>
                                  <li><a href="<?php echo CHtml::normalizeUrl($item['url']);?>"><img src="<?php echo $item['img'];?>" alt="<?php echo CHtml::encode($item['label']);?>" /><?php echo $item['label'];?></a></li>
                                <?php }?>
                               </ul>
                            </li>
                          <?php }?>
                        </ul>
                      </div>
                    <?php } else {?>
                      <div class="brand-popup--sections">
                        <?php $menus = $this->getMenuBuilder()->getSectionTypeByPartitionMenu($model->id)?>
                        <?php foreach($menus as $menu) {?>
                          <div class="select-container">
                            <select class="js-page-selector">
                              <option value="<?php echo CHtml::normalizeUrl($menu['url']);?>"><?php echo $menu['label'];?></option>
                              <?php foreach($menu['items'] as $item) {?>
                                <option value="<?php echo CHtml::normalizeUrl($item['url']);?>"><?php echo $item['label'];?></option>
                              <?php }?>
                            </select>
                          </div>
                        <?php }?>
                      </div>
                    <?php }?>
                    <div class="brand-popup--text">
                      <div class="s18 bb uppercase normal-m"><?php echo $category->name;?></div>
                      <div class="normal-m s15">
                        <?php echo $category->notice;?>
                      </div>
                      <a class="s18 blue" href="<?php echo $this->createUrl('product/category', ['partition' => $model->url, 'category' => $category->url]);?>">Все велосипеды <?php echo $category->name;?></a>
                    </div>
                  </div>
                </div>
              </div>
            <?php }?>
          </div>
        </div>
      </div>
    <?php }?>
    <div class="group">
      <div class="h2 bb normal-m">Все бренды</div>

      <ul class="alphabet-list">
        <?php foreach($categories as $letter => $data) { ?>
        <li>
          <span class="alphabet-letter"><?php echo $letter?></span>
          <ul>
            <?php foreach($data as $category) { ?>
            <li>
              <a href="<?php echo $this->createUrl('product/category', array('partition' => $model->url, 'category' => $category->url))?>">
                <?php echo $category->name?>
              </a>
            </li>
            <?php } ?>
          </ul>
        </li>
        <?php } ?>
      </ul>
    </div>
  </div>
</div>