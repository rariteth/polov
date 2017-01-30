<?php
/**
 * @var ProductController $this
 * @var ProductPartition $model
 * @var ProductCategory[] $categories
 * @var ProductCategory[] $popularCategories
 */
?>

<?php if( !empty($popularCategories) ) {?>
  <div class="m50">
    <?php if( $model->isBikes() ) {?>
      <h1 class="h1 bb extended-m">Популярные велобренды</h1>
    <?php } else {?>
      <h1 class="h1 bb extended-m">Популярные бренды</h1>
    <?php }?>
  </div>

  <?php $categoryMenu = $this->getMenuBuilder()->getCategorySectionTypeByPartitionMenu($model->id, Arr::extractColumns($popularCategories, 'id'))?>

  <div class="group">
    <div class="main-brands m30">
      <?php foreach($popularCategories as $category) {?>
        <?php if( $menu = Arr::get($categoryMenu, $category->id) ) {?>
          <div class="brand js-brand">
            <div class="brand--logo js-brand-info-link"><img src="<?php echo $category->image;?>" alt="" /></div>
            <div class="brand--popup js-popup">
              <span class="brand-popup--close js-brand-popup-close"></span>
              <div class="brand-popup--inner">
                <?php if( $model->isBikes() ) {?>
                  <?php if( $sectionMenu = Arr::get($menu['items'], ProductSection::BIKES_ID) ) {?>
                    <?php $menu = Arr::divide($sectionMenu['items'], 2)?>
                    <div class="brand-popup--sections">
                      <ul class="row">
                        <?php foreach($menu as $part) {?>
                          <li class="column">
                            <ul>
                              <?php foreach($part as $item) {?>
                                <li><a href="<?php echo CHtml::normalizeUrl($item['url']);?>"><img src="<?php echo $item['icon'];?>" alt="<?php echo CHtml::encode($item['label']);?>" /><?php echo $item['label'];?></a></li>
                              <?php }?>
                            </ul>
                          </li>
                        <?php }?>
                      </ul>
                    </div>
                <?php }?>
                <?php } else {?>
                  <div class="brand-popup--sections">
                    <?php foreach($menu['items'] as $sectionMenu) {?>
                      <div class="select-container">
                        <select class="js-page-selector">
                          <option value="<?php echo CHtml::normalizeUrl($sectionMenu['url']);?>"><?php echo $sectionMenu['label'];?></option>
                          <?php foreach($sectionMenu['items'] as $item) {?>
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
                  <a class="s18 blue" href="<?php echo $this->createUrl('product/category', ['partition' => $model->url, 'category' => $category->url]);?>">Все товары <?php echo $category->name;?></a>
                </div>
              </div>
            </div>
          </div>
        <?php }?>
      <?php }?>
    </div>
  </div>
  </div>
<?php }?>