<ul class="sidebar-menu" data-widget="tree">
  <li class="header">МОДУЛИ</li>
  <?php if( $modules = Yii::app()->menu->getSecondLevel() ) { ?>
    <?php foreach($modules as $moduleKey => $module) { ?>
      <?php $submodules = Yii::app()->menu->getThirdLevel($moduleKey)?>
      <li class="<?php echo !empty($submodules) ? 'treeview1' : ''?><?php echo $module['active'] ? ' active' : ''?>">
        <a href="<?php echo $module['url']?>">
          <i class="fa <?php echo $module['icon']?>"></i> <span><?php echo $module['label']?></span>
          <?php if( $submodules ) {?>
            <span class="pull-right-container">
                      <i class="fa fa-angle-left pull-right"></i>
                    </span>
          <?php }?>
        </a>
        <?php if( $submodules ) { ?>
          <ul class="treeview-menu">
            <?php foreach($submodules as $submodule) { ?>
              <li class="<?php echo $submodule['active'] ? 'active' : ''?>">
                <a href="<?php echo $submodule['url']?>"><i class="fa fa-circle-o<?php echo $submodule['active'] ? ' text-light-blue' : ''?>"></i>
                  <?php echo $submodule['label']?>
                </a>
              </li>
            <?php } ?>
          </ul>
        <?php } ?>
      </li>
    <?php } ?>
  <?php } ?>
</ul>