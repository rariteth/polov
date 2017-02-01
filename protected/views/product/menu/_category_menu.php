<?php
/**
 * @var ProductController $this
 * @var array $menu
 */
?>
  <div class="group">
    <div class="main-brands m30">
      <div class="brand js-brand">
        <div class="brand-popup--inner">
              <?php $menu = Arr::divide($menu, 2)?>
            <div class="brand-popup--sections">
              <ul class="row">
                <?php foreach($menu as $part) {?>
                  <li class="column">
                    <ul>
                      <?php foreach($part as $item) {?>
                        <li><a href="<?php echo CHtml::normalizeUrl($item['url']);?>"><?php echo $item['label'];?></a></li>
                      <?php }?>
                    </ul>
                  </li>
                <?php }?>
              </ul>
            </div>
        </div>
      </div>
    </div>
  </div>