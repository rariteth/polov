<?php
/**
 * @var ProductController $this
 * @var FActiveRecord $model
 * @var array $_data_
 * @var FArrayDataProvider $dataProvider
 * @var FArrayDataProvider $filterElementCollectionsDataProvider
 * @var string $filterElementCollectionsCategoryName
 * @var HeaderManager $headerManager
 * @var $bottom_banner Banner
 */
?>
<div class="catalogue-page">
  <div class="wrapper">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>

  <div class="catalogue-page--caption">
    <h1 class="h1 uppercase"><?php echo Yii::app()->meta->setHeader('Каталог обоев для стен')?></h1>
  </div>

  <div class="no-overflow">
    <div class="wrapper">
      <div class="lists-section">
        
        <?php if($elements['category_id']){?>
          <?php $columnLetters = $elements['category_id']->getLettersItems([4,7,7,'*']) ;?>
          <div class="lists-section--producers-list">
            <div class="lists-section--caption">Все фабрики</div>
            <div class="lists-section--body">
              
              <?php foreach($columnLetters as $lettersCategorys){?>
                <div class="lists-section--column">
                  <?php foreach($lettersCategorys as $letter => $categorys){?>
                    <div class="lists-section--group">
                      <div class="lists-section--letter"><?php echo $letter ?></div>
                      <ul class="lists-section--list">
                        <?php foreach($categorys as $category){?>
                          <li><a href="<?php echo $category->getAlternativeUrl('/oboi/') ?>"><?php echo $category->label ?></a></li>
                        <?php }?>
                      </ul>
                    </div>
                  <?php }?>
                </div>
              <?php }?>
              
            </div>
          </div>
        <?php }?>
  
        <?php if(!empty($elements['9'])){?>
          <div class="lists-section--patterns-list">
            <div class="lists-section--caption">Все рисунки</div>
            <ul>
              <?php foreach(\Arr::uasort($elements['9']->getItems(),'label') as $item){?>
                <li><a href="<?php echo $item->getAlternativeUrl('/oboi/') ?>"><?php  echo $item->label ?></a></li>
              <?php }?>
            </ul>
          </div>
        <?php }?>
      </div>
    </div>
  </div>
  
  <?php if(!empty($elements['10'])){?>
    <div class="catalogue-page--categories-section">
      <div class="catalogue-page--caption">
        <div class="h1">Каталог по помещению</div>
      </div>
      <div class="wrapper">
        <div class="catalogue-page--categories-list">
  
          <?php foreach(\Arr::uasort($elements['10']->getItems(),'label') as $item){?>
            <a class="item" href="<?php echo $item->getAlternativeUrl('/oboi/') ?>">
              <div class="item--image">
                <img src="<?php echo $item->image ?>" alt="<?php echo $item->label ?>" />
              </div>
              <div class="item--name"><?php echo $item->label ?></div>
            </a>
          <?php } ?>
    
        </div>
      </div>
    </div>
  <?php }?>

  <?php if(!empty($elements['3'])){?>
    <div class="catalogue-page--categories-section">
      <div class="catalogue-page--caption">
        <div class="h1">Каталог по виду обоев</div>
      </div>
      <div class="wrapper">
        <div class="catalogue-page--categories-list">
  
          <?php foreach(\Arr::uasort($elements['3']->getItems(),'label') as $item){?>
            <a class="item" href="<?php echo $item->getAlternativeUrl('/oboi/') ?>">
              <div class="item--image">
                <img src="<?php echo $item->image ?>" alt="<?php echo $item->label ?>" />
              </div>
              <div class="item--name"><?php echo $item->label ?></div>
            </a>
          <?php } ?>
          
        </div>
      </div>
    </div>
  <?php }?>
</div>


<?php if(!empty($elements['8']) || !empty($elements['5'])){?>
    <div class="wrapper">
      <div class="lists-section">
        
        <?php if(!empty($elements['8'])){?>
        <div class="lists-section--patterns-list lists-section--patterns-list_half-page">
          <div class="lists-section--caption">Каталог по типу обоев</div>
          <ul>
            <ul>
              <?php foreach(\Arr::uasort($elements['8']->getItems(),'label') as $item){?>
                <li><a href="<?php echo $item->getAlternativeUrl('/oboi/') ?>"><?php  echo $item->label ?></a></li>
              <?php }?>
            </ul>
          </ul>
        </div>
        <?php }?>
      
        <?php if(!empty($elements['5'])){?>
        <div class="lists-section--patterns-list lists-section--patterns-list_half-page">
          <div class="lists-section--caption">Каталог по покрытию обоев</div>
          <ul>
            <ul>
              <?php foreach(\Arr::uasort($elements['5']->getItems(),'label') as $item){?>
                <li><a href="<?php echo $item->getAlternativeUrl('/oboi/') ?>"><?php  echo $item->label ?></a></li>
              <?php }?>
            </ul>
          </ul>
        </div>
        <?php }?>
        
      </div>
    </div>
<?php }?>