<?php
/**
 * @var FController $this
 */
?>
<div class="mobile-menu" id="mobile-menu">
  <div class="mobile-menu__header">
    <button class="mobile-menu__close js-toggle-mobile-menu"></button>
  </div>
  <div class="mobile-menu__catalogue js-menu">
    <?php //$menu = ViewHelper::mergeMenu($this->getMenuBuilder()->getCatalogExtendedMenu());?>
    <?php $menu = ViewHelper::mergeMenu($this->getMenuBuilder()->getCatalogMobileMenu());?>
    <ul>
      <?php foreach($menu as $item) {?>
        <?php  $url = (FMenu::isActiveItem($item)) ? null : CHtml::normalizeUrl($item['url']);?>
        <?
        $prefix = true;
        if(in_array($url, array('/services/', '/discounts/'))) $prefix = false;
        ?>
        <?php if( true || empty($item['items']) ) {?>
          <li class="<?php echo !empty($item['cssclass']) ? $item['cssclass'] : '';?>"><a <?php echo $url ? 'href="'.($prefix ? $this->curcity['url'] : '').$url.'"' : '' ?> ><?php echo $item['label'];?></a></li>
        <?php /*} else {?>
          <li class="has-dropdown">
            <a  <?php echo $url ? 'href="'.$url.'"' : '' ?> ><?php echo $item['label'];?></a>
            <ul class="dropdown dropdown--first-level">
              <li class="dropdown__back-link js-menu-back"></li>
              <?php if( $item instanceof MenuElement && $item->getSysname() == 'services') {?>
                <li class="back-link"><a <?php echo $url ? 'href="'.$url.'"' : '' ?> >Все услуги</a></li>
              <?php } else {?>
                <li class="back-link"><a <?php echo $url ? 'href="'.$url.'"' : '' ?> >Все товары</a></li>
              <?php }?>
              <?php foreach($item['items'] as $level2) {?>
                <?php  $url = (FMenu::isActiveItem($level2)) ? null : CHtml::normalizeUrl($level2['url']);?>
                <?php if( empty($level2['items']) ) {?>
                  <li><a <?php echo $url ? 'href="'.$url.'"' : '' ?> ><?php echo $level2['label'];?></a></li>
                <?php } else {?>
                  <li class="has-dropdown">
                    <a <?php echo $url ? 'href="'.$url.'"' : '' ?> ><?php echo $level2['label'];?></a>
                    <ul class="dropdown dropdown--second-level">
                      <li class="dropdown__back-link js-menu-back"></li>
                      <li class="back-link"><a <?php echo $url ? 'href="'.$url.'"' : '' ?> >Все товары</a></li>
                      <?php foreach($level2['items'] as $level3) {?>
                        <?php  $url = (FMenu::isActiveItem($level3)) ? null : CHtml::normalizeUrl($level3['url']);?>
                        <?php if( $level3['sysname'] =='column' && !empty($level3['items']) ) {?>
                          <li class="dropdown__column">
                            <span class="dropdown__caption"><?php echo $level3['label'];?></span>
                            <ul>
                              <?php foreach($level3['items'] as $level4) {?>
                                <?php  $url = (FMenu::isActiveItem($level4)) ? null : CHtml::normalizeUrl($level4['url']);?>
                                <li><a <?php echo $url ? 'href="'.$url.'"' : '' ?> ><?php echo $level4['label'];?></a></li>
                              <?php }?>
                            </ul>
                          </li>
                        <?php } else {?>
                          <li><a <?php echo $url ? 'href="'.$url.'"' : '' ?> ><?php echo $level3['label'];?></a></li>
                        <?php }?>
                      <?php }?>
                    </ul>
                  </li>
                <?php }?>
              <?php }?>
            </ul>
          </li>
        <?php */} ?>
      <?php }?>
    </ul>
  </div>
  <div class="mobile-menu__info js-menu">
    <?php ViewHelper::menu($this->getMenuBuilder()->getTopMenu()) ?>
    <a class="mobile-menu__address">Ваш регион: <span><?=$this->curcity['real']?></span></a>
  </div>
  <?php if( ViewHelper::contact() ) {?>
    <div class="mobile-menu__phones">
      <?php foreach(ViewHelper::phones() as $phone) {?>
        <div class="item">
          <a href="tel:<?php echo $phone->getClearPhone();?>" data-event="click" data-event-name="clicktel" >
            <?php echo $phone->value.' '.$phone->description;?>
          </a>
        </div>
      <?php }?>
    </div>
  <?php }?>
</div>
