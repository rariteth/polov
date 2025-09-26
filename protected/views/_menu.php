<?php
/**
 * @var FController $this
 */
?>
<nav class="header__catalogue js-menu">
  <?php $menu = ViewHelper::mergeMenu($this->getMenuBuilder()->getCatalogExtendedMenu());?>
  <ul>
    <?php foreach($menu as $item) {?>
      <?php  $url = (FMenu::isActiveItem($item)) ? null : CHtml::normalizeUrl($item['url']);?>
      <?php if( empty($item['items']) ) {?>
        <li class="<?php echo !empty($item['cssclass']) ? $item['cssclass'] : '';?>">
          <a <?php echo $url ? 'href="'.(!in_array($url, array('/discounts/')) ? $this->curcity['url'] : '').$url.'"' : '' ?> ><?php echo $item['label'];?></a></li>
      <?php } else {?>
        <?
        $prefix = true;
        if(in_array($url, array('/services/'))) $prefix = false;?>
        <li class="has-dropdown">
          <a <?php echo $url ? 'href="'.($prefix ? $this->curcity['url'] : '').$url.'"' : '' ?> ><?php echo $item['label'];?></a>
          <ul class="dropdown dropdown--first-level">
            <?php foreach($item['items'] as $level2) {?>
				<?if(isset($level2['section_id']) && !ViewHelper::isSectionActiveByCurrentCity($level2['section_id'], $this->curcity['id'])) {
                  continue;
			  }
              ?>
              <?php  $url = (FMenu::isActiveItem($level2)) ? null : CHtml::normalizeUrl($level2['url']);?>
              <?php if( empty($level2['items']) ) {?>
                <li><a <?php echo $url ? 'href="'.($prefix ? $this->curcity['url'] : '').$url.'"' : '' ?> ><?php echo $level2['label'];?></a></li>
              <?php } else {?>
              <li class="has-dropdown">
                <a <?php echo $url ? 'href="'.($prefix ? $this->curcity['url'] : '').$url.'"' : '' ?>><?php echo $level2['label'];?></a>
                <ul class="dropdown dropdown--second-level">
                  <?php foreach($level2['items'] as $level3) {?>
                    <?php  $url = (FMenu::isActiveItem($level3)) ? null : CHtml::normalizeUrl($level3['url']);?>
                    <?php if( $level3['sysname'] =='column' && !empty($level3['items']) ) {?>
                      <li class="dropdown__column">
                        <span class="dropdown__caption"><?php echo $level3['label'];?></span>
                        <ul>
                          <?php foreach($level3['items'] as $level4) {?>
                            <?php  $url = (FMenu::isActiveItem($level4)) ? null : CHtml::normalizeUrl($level4['url']);?>
                            <li><a <?php echo $url ? 'href="'.($prefix ? $this->curcity['url'] : '').$url.'"' : '' ?> ><?php echo $level4['label'];?></a></li>
                          <?php }?>
                        </ul>
                      </li>
                    <?php } else {?>
                      <li><a <?php echo $url ? 'href="'.($prefix ? $this->curcity['url'] : '').$url.'"' : '' ?> ><?php echo $level3['label'];?></a></li>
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
