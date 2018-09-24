<?php
/**
 * @var ProductController $this
 * @var array $_data_
 * @var FArrayDataProvider $dataProvider
 * @var string $categoryName
 * @var bool $expanded
 */
?>

<div class="collections-section">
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
    ]);
    ?>

    <div class="only-small-mobile">
        <div class="wrapper mobile-collections-selector">
            <div class="mobile-collections-selector--label">
                Коллекции <?php echo $categoryName?>
            </div>
            <select class="js-collection-links-select">
              <?php foreach($dataProvider->getData() as $collection) { ?>
                  <option value="<?php echo $collection->getUrl()?>"<?php echo $collection->url->isSelected() ? ' selected="selected"' : ''?>><?php echo $collection->name?></option>
              <?php } ?>
            </select>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            $(function() {
                if ($(window).width() < 480) return;
                if ($('.collections--list .is-active').length) {
                    $('.collections').addClass('is-expanded');
                    setTimeout(function() {
                        $(window).scrollTo($('#product_list'), {
                            offset: -20,
                            duration: 200
                        });
                    }, 250);
                }
            });
        });
    </script>
</div>
