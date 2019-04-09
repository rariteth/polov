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
            'items' => isset(Yii::app()->menu) ? Yii::app()->menu->getFirstLevel() : []
          ])?>
        </div>
      </nav>
    </header>

    <aside class="main-sidebar">
      <section class="sidebar">
        <?php
          if( Yii::app()->controller->route == 'base/index') $this->renderPartial('//layouts/_fast_links_menu', $_data_);
          else $this->renderPartial('//layouts/_modules_menu', $_data_);
         ?>
      </section>
    </aside>

    <div class="content-wrapper">
      <?php echo $content;?>
    </div>

    <?php $this->renderPartial('//layouts/footer')?>

  </div>

  <?php Yii::app()->alert->renderAlertWidget();?>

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

      $(window).on('gridViewUpdated initScrollbar', function() {
        initScrollbar();
      }).trigger('initScrollbar');

      function initScrollbar() {
        var $table = $('#table-responsive');
        if ($table.length) {
          new PerfectScrollbar('#table-responsive');

          $(window).scroll(function() {
            var $window = $(window);
            var windowHeight = $window.height();
            var scrollTop = $window.scrollTop();
            var scrollBottom = scrollTop + windowHeight;
            var tableBottom = $table.offset().top + $table.height();
            var delta = scrollBottom - tableBottom;

            $table.find('.ps__rail-x').css('marginBottom', delta > 0 ? delta : '0');
          });
        }
      }
    });
  </script>
</body>
</html>
