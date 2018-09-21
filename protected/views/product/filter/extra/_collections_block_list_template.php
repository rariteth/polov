<?php
/**
 * @var ProductController $this
 * @var string $categoryName
 * @var bool $expanded
 */
?>

<div class="collections--header">
    <div class="collections--caption">Коллекции <?php echo $categoryName ?></div>
    <button class="collections--toggle-button js-toggle-collections-list"><span class="collapsed-text">Показать все коллекции</span><span class="expanded-text">Свернуть коллекции</span></button>
</div>

<div class="collections--body">
    {items}
</div>
