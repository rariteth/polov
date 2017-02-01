<?php
/**
 * @var ProductController $this
 * @var array $_data_
 * @var integer|null $typeId
 * @var array $typeMenu
 */?>
<div class="wrapper categories-list normal-m not-mobile">
  <?php foreach($typeMenu as $id => $item) {?>
    <a href="<?php echo isset($item['normalizedUrl']) ?  $item['normalizedUrl'] : CHtml::normalizeUrl($item['url'])?>" <?php echo isset($typeId) && $typeId == $id ? 'class="active"' : '';?>><?php echo $item['label']?></a>
  <?php }?>
</div>

<div class="wrapper categories-list normal-m gray-select only-mobile">
  <select class="js-category-selector h36btn">
    <?php foreach($typeMenu as $id => $item) {?>
      <option value="<?php echo isset($item['normalizedUrl']) ?  $item['normalizedUrl'] : CHtml::normalizeUrl($item['url'])?>" <?php echo isset($typeId) && $typeId == $id ? 'selected="selected"' : '';?>><?php echo $item['label']?></option>
    <?php }?>
  </select>
</div>
