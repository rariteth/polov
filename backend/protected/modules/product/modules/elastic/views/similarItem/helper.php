<?php
/**
 * @var string $type
 * @var array $list
 */
?>
<div class="js-response">
  <?php if( $type === 'parameter' ) {?>
    <div class="tabbable">
      <ul class="nav nav-tabs">
        <?php foreach($list as $groupId => $group) {?>
          <li <?php if( !empty($group['active']) ) {?> class="active"<?php }?>><a href="#tab<?php echo $groupId;?>" data-toggle="tab"><?php echo $group['name'];?></a></li>
        <?php }?>
      </ul>
      <div class="tab-content">
        <?php foreach($list as $groupId => $group) {?>
          <div class="tab-pane<?php if( !empty($group['active']) ) {?> active<?php }?>" id="tab<?php echo $groupId;?>">
            <ul class="nav nav-pills">
              <?php foreach($group['items'] as $attribute => $item) {?>
                <li <?php if( $item['active'] ) echo ' class="disabled"'?>><a href="#" class="js-parameter-value" data-attribute="<?php echo $attribute;?>"><?php echo $item['label']?></a></li>
              <?php }?>
            </ul>
          </div>
        <?php }?>
      </div>
    </div>
  <?php } else {?>
    <ul class="nav nav-pills">
      <?php foreach($list as $attribute => $item) {?>
        <li <?php if( $item['active'] ) echo ' class="disabled"'?>><a href="#" class="js-parameter-value" data-attribute="<?php echo $attribute;?>"><?php echo $item['label']?></a></li>
      <?php }?>
    </ul>
  <?php }?>
</div>