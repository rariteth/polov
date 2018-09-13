<?php
/**
 * @var $this BController
 */
?>
<!DOCTYPE html>
<html>

<?php $this->renderPartial('//layouts/head')?>

<body class="hold-transition skin-blue sidebar-mini<?php echo Yii::app()->menu->menuIsCollapsed() ? ' sidebar-collapse' : ''?>">
  <div class="wrapper">

    <header class="main-header">
      <a href="<?php echo Yii::app()->getFrontendUrl()?>" target="_blank" class="logo">
        <span class="logo-mini"><?php echo mb_strtoupper(substr(Yii::app()->request->getServerName(), 0, 1))?></span>
        <span class="logo-lg small"><?php echo Yii::app()->request->getServerName()?></span>
      </a>

      <nav class="navbar navbar-static-top" role="navigation">

        <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
          <span class="sr-only">Свернуть</span>
          <span class="icon-bar"></span>
          <span class="icon-bar"></span>
          <span class="icon-bar"></span>
        </a>

        <div class="navbar-custom-menu">
          <?php $this->widget('zii.widgets.CMenu', [
            'htmlOptions' => ['class' => 'nav navbar-nav'],
            'encodeLabel' => false,
            'items' => CMap::mergeArray(isset(Yii::app()->menu) ? Yii::app()->menu->getFirstLevel() : [],
              [[
                'label' => '<i class="fa fa-user"></i> Выход ('.Yii::app()->user->name.')',
                'url' => array('/base/logout'),
                'itemOptions' => array('class' => 'logout'),
              ]]
            )
          ])?>
        </div>
      </nav>
    </header>

    <aside class="main-sidebar">
      <section class="sidebar">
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
      </section>
    </aside>

    <div class="content-wrapper">
      <?php echo $content;?>
    </div>

    <?php $this->renderPartial('//layouts/footer')?>

  </div>

  <script type="text/javascript">
    $(function() {
      // Запоминаем состояние меню (свернуто/развернуто)
      var $body = $('body');
      var STORAGE_KEY = 'BACKEND_MENU_IS_COLLAPSED';
      var collapsedClass = 'sidebar-collapse';

      $('.sidebar-toggle').click(function() {
        var menuIsCollapsed = !$body.hasClass(collapsedClass);
        setCookie(STORAGE_KEY, menuIsCollapsed, false);
      });

      // То же самое для фильтров, но для каждой конкретной страницы
      function initFiltersStateSaving() {
        var $filters = $('.filters');
        var FILTERS_STORAGE_KEY = 'BACKEND_FILTERS_IS_COLLAPSED';
        var collapsedFiltersClass = 'collapsed-box';

        $filters.find('.js-tool-collapse').click(function() {
          var filtersIsCollapsed = !$filters.hasClass(collapsedFiltersClass);
          setCookie(FILTERS_STORAGE_KEY, filtersIsCollapsed, true);
        });
      }

      initFiltersStateSaving();
      window.initFiltersStateSaving = initFiltersStateSaving;

      function setCookie(key, value, forCurrentPage) {
        var expires = new Date();
        expires.setTime(expires.getTime() + (1 * 24 * 60 * 60 * 1000));
        document.cookie = key + '=' + value + (forCurrentPage ? ';path=' + window.location.pathname : ';path=/') + ';expires=' + expires.toUTCString();
      }
    });
  </script>
</body>
</html>
