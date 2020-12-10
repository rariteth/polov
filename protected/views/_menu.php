<?php
/**
 * @var FController $this
 */
?>
<nav class="header__catalogue js-menu">
  <?php $menu = ViewHelper::mergeMenu($this->getMenuBuilder()->getCatalogExtendedMenu());?>
  <ul>
    <?php foreach($menu as $item) {?>
      <?php if( empty($item['items']) ) {?>
        <li class="<?php echo !empty($item['cssclass']) ? $item['cssclass'] : '';?>"><a href="<?php echo CHtml::normalizeUrl($item['url']);?>"><?php echo $item['label'];?></a></li>
      <?php } else {?>
        <li class="has-dropdown">
          <a href="<?php echo CHtml::normalizeUrl($item['url']);?>"><?php echo $item['label'];?></a>
          <ul class="dropdown dropdown--first-level">
            <?php foreach($item['items'] as $level2) {?>
              <?php if( empty($level2['items']) ) {?>
                <li><a href="<?php echo CHtml::normalizeUrl($level2['url']);?>"><?php echo $level2['label'];?></a></li>
              <?php } else {?>
              <li class="has-dropdown">
                <a href="<?php echo CHtml::normalizeUrl($level2['url']);?>"><?php echo $level2['label'];?></a>
                <ul class="dropdown dropdown--second-level">
                  <?php foreach($level2['items'] as $level3) {?>
                    <?php if( $level3['sysname'] =='column' && !empty($level3['items']) ) {?>
                      <li class="dropdown__column">
                        <span class="dropdown__caption"><?php echo $level3['label'];?></span>
                        <ul>
                          <?php foreach($level3['items'] as $level4) {?>
                            <li><a href="<?php echo CHtml::normalizeUrl($level4['url']);?>"><?php echo $level4['label'];?></a></li>
                          <?php }?>
                        </ul>
                      </li>
                    <?php } else {?>
                      <li><a href="<?php echo CHtml::normalizeUrl($level3['url']);?>"><?php echo $level3['label'];?></a></li>
                    <?php }?>
                  <?php }?>
                </ul>
              </li>
              <?php }?>
            <?php }?>
          </ul>
        </li>
        <?php }?>
    <?php }?>
  </ul>
</nav>
