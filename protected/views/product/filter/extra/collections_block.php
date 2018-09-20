<?php
/**
 * @var ProductController $this
 * @var array $_data_
 * @var FArrayDataProvider $dataProvider
 * @var string $categoryName
 * @var bool $expanded
 */
?>

<?php $this->widget('FListView', [
    'id' => 'filter_extra_collections_block',
    'htmlOptions' => [
        'class' => 'collections not-small-mobile ' . ($expanded ? 'is-expanded' : ''),
    ],
    'pagerContainerTag' => null,
    'itemsCssClass' => 'collections--list',
    'dataProvider' => $dataProvider,
    'template' => $this->renderPartial('filter/extra/_collections_block_list_template', $_data_, true),
    'sorterTemplate' => false,
    'itemView' => 'filter/extra/_collections_block_item',
    'ajaxUpdate' => true,
    'enableHistory' => false,
    'ajaxType' => 'POST',
    /*
    'pager' => [
        //'class' => 'IASPager',
        'class' => 'FLinkPager',
        //'maxButtonCount' => 5,
    ]
    */
]);
?>

<?php /*
<div class="only-small-mobile">
    <div class="wrapper mobile-collections-selector">
        <div class="mobile-collections-selector--label">
            Коллекции A.S.CREATION
        </div>
        <select class="js-collection-links-select">
            <option value="/oboi/f/brand-ascreation/collection_id-antivandal/">Antivandal</option>
            <option value="/oboi/f/brand-ascreation/collection_id-bohemian_burlesque/">Bohemian Burlesque</option>
            <option value="/oboi/f/brand-ascreation/collection_id-antivandal/">Antivandal</option>
            <option value="/oboi/f/brand-ascreation/collection_id-bohemian_burlesque/">Bohemian Burlesque</option>
        </select>
    </div>
</div>
*/ ?>

<?php /*
<div class="collections not-small-mobile">
    <div class="collections--header">
        <div class="collections--caption">Коллекции <?php echo $ategoryName ?></div>
        <button class="collections--toggle-button js-toggle-collections-list"><span class="collapsed-text">Показать коллекции</span><span class="expanded-text">Скрыть коллекции</span></button>
    </div>
    <div class="collections--body">
        <div class="collections--list">
            <div class="item">
                <a class="item--image" href="">
                    <img src="/f/images/collection-1.jpg" alt="" />
                </a>
                <a class="item--name" href="">ANTIVANDAL</a>
                <div class="item--amount">27 артикулов</div>
            </div>
            <div class="item">
                <a class="item--image" href="">
                    <img src="/f/images/collection-1.jpg" alt="" />
                </a>
                <a class="item--name" href="">ANTIVANDAL</a>
                <div class="item--amount">27 артикулов</div>
            </div>
            <div class="item">
                <a class="item--image" href="">
                    <img src="/f/images/collection-1.jpg" alt="" />
                </a>
                <a class="item--name" href="">ANTIVANDAL</a>
                <div class="item--amount">27 артикулов</div>
            </div>
            <div class="item">
                <a class="item--image" href="">
                    <img src="/f/images/collection-1.jpg" alt="" />
                </a>
                <a class="item--name" href="">ANTIVANDAL</a>
                <div class="item--amount">27 артикулов</div>
            </div>
            <div class="item">
                <a class="item--image" href="">
                    <img src="/f/images/collection-1.jpg" alt="" />
                </a>
                <a class="item--name" href="">ANTIVANDAL</a>
                <div class="item--amount">27 артикулов</div>
            </div>
        </div>
        <div class="collections--pager">
            <ul id="yw2" class="pager">
                <li class="previous hidden"><a href=""></a></li>
                <li class="page active"><a href="">1</a></li>
                <li class="page"><a href="">2</a></li>
                <li class="page"><a href="">3</a></li>
                <li class="page"><a href="">4</a></li>
                <li class="page"><a href="">5</a></li>
                <li class="next"><a href=""></a></li>
            </ul>
        </div>
    </div>
</div>
 */ ?>
