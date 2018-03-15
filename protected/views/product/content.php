<?php
/**
 * @var ProductController $this
 * @var FActiveRecord $model
 * @var array $_data_
 * @var FArrayDataProvider $dataProvider
 * @var HeaderManager $headerManager
 * @var $bottom_banner Banner
 */
?>
  <div class="catalogue-page">
    <div class="catalogue-page--group">
      <aside class="filter">
        <div class="filter--scroll js-filter-scroll">
          <div class="filter--group js-collapsible-filter-group">
            <div class="filter--group-header js-collapsible-filter-group-trigger">
              <div class="filter--group-name">Типы</div>
              <i class="filter--group-arrow"></i>
            </div>
            <div class="filter--group-body">
              <div class="filter--checkbox">
                <label class="js-checkbox">
                  10 ступеней
                  <input type="checkbox" />
                </label>
              </div>
              <div class="filter--checkbox">
                <label class="js-checkbox">
                  2 ступени
                  <input type="checkbox" />
                </label>
              </div>
              <div class="filter--checkbox">
                <label class="js-checkbox">
                  3 ступени
                  <input type="checkbox" />
                </label>
              </div>
              <div class="filter--checkbox">
                <label class="js-checkbox">
                  4 ступени
                  <input type="checkbox" />
                </label>
              </div>
              <div class="filter--checkbox">
                <label class="js-checkbox">
                  5 ступеней
                  <input type="checkbox" />
                </label>
              </div>
              <div class="filter--checkbox">
                <label class="js-checkbox">
                  6 ступеней
                  <input type="checkbox" />
                </label>
              </div>
              <div class="filter--checkbox">
                <label class="js-checkbox">
                  7 ступеней
                  <input type="checkbox" />
                </label>
              </div>
              <div class="filter--checkbox">
                <label class="js-checkbox">
                  8 ступеней
                  <input type="checkbox" />
                </label>
              </div>
              <div class="filter--checkbox">
                <label class="js-checkbox">
                  9 ступеней
                  <input type="checkbox" />
                </label>
              </div>
              <div class="filter--checkbox">
                <label class="js-checkbox">
                  Деревянные
                  <input type="checkbox" />
                </label>
              </div>
              <div class="filter--checkbox">
                <label class="js-checkbox">
                  Диэлектрические
                  <input type="checkbox" />
                </label>
              </div>
              <div class="filter--checkbox">
                <label class="js-checkbox">
                  Для кухни
                  <input type="checkbox" />
                </label>
              </div>
              <div class="filter--checkbox">
                <label class="js-checkbox">
                  Для кухни
                  <input type="checkbox" />
                </label>
              </div>
              <div class="filter--checkbox">
                <label class="js-checkbox">
                  Пластиковые
                  <input type="checkbox" />
                </label>
              </div>
              <div class="filter--checkbox">
                <label class="js-checkbox">
                  Приставные
                  <input type="checkbox" />
                </label>
              </div>
              <div class="filter--checkbox">
                <label class="js-checkbox">
                  Профессиональные
                  <input type="checkbox" />
                </label>
              </div>
              <div class="filter--checkbox">
                <label class="js-checkbox">
                  С резиновыми ступенями
                  <input type="checkbox" />
                </label>
              </div>
              <div class="filter--checkbox">
                <label class="js-checkbox">
                  Складные
                  <input type="checkbox" />
                </label>
              </div>
              <div class="filter--checkbox">
                <label class="js-checkbox">
                  Стальные
                  <input type="checkbox" />
                </label>
              </div>
              <div class="filter--checkbox">
                <label class="js-checkbox">
                  Стеклопластиковые
                  <input type="checkbox" />
                </label>
              </div>
              <div class="filter--checkbox">
                <label class="js-checkbox">
                  Стул-стремянка
                  <input type="checkbox" />
                </label>
              </div>
              <div class="filter--checkbox">
                <label class="js-checkbox">
                  Телескопические
                  <input type="checkbox" />
                </label>
              </div>
              <div class="filter--checkbox">
                <label class="js-checkbox">
                  Трансформеры
                  <input type="checkbox" />
                </label>
              </div>
              <div class="filter--checkbox">
                <label class="js-checkbox">
                  Трехсекционные
                  <input type="checkbox" />
                </label>
              </div>
            </div>
          </div>

          <div class="filter--group">
            <div class="filter--group-header">
              <div class="filter--group-name">Скидка</div>
            </div>
            <div class="filter--group-body">
              <div class="filter--checkbox">
                <label class="js-checkbox">
                  18 шт. товаров
                  <input type="checkbox" />
                </label>
              </div>
            </div>
          </div>

          <div class="filter--group filter--group_price">
            <div class="filter--group-header">
              <div class="filter--group-name">Цена</div>
            </div>
            <div class="filter--group-body filter--group-body_price">
              <div class="filter--price-labels">
                <div class="filter--group-part">
                  <label class="filter--price-label-item" for="filter-price-min">от</label>
                  <input type="text" class="inp" id="filter-price-min" />
                </div>
                <div class="filter--group-part">
                  <label class="filter--price-label-item" for="filter-price-max">до</label>
                  <input type="text" class="inp" id="filter-price-max" />
                </div>
              </div>
              <div class="filter--price-slider js-filter-price-slider"></div>
            </div>
          </div>

          <div class="filter--group js-collapsible-filter-group js-collapsible-filter-group">
            <div class="filter--group-header js-collapsible-filter-group-trigger">
              <div class="filter--group-name">Бренды</div>
              <i class="filter--group-arrow"></i>
            </div>
            <div class="filter--group-body js-short-filter-body">
              <div class="filter--checkbox">
                <label class="js-checkbox">
                  Алюмет / 1 шт
                  <input type="checkbox" />
                </label>
              </div>
              <div class="filter--checkbox">
                <label class="js-checkbox">
                  Вихрь / 2 шт
                  <input type="checkbox" />
                </label>
              </div>
              <div class="filter--checkbox">
                <label class="js-checkbox">
                  Зубр / 3 шт
                  <input type="checkbox" />
                </label>
              </div>
              <div class="filter--checkbox">
                <label class="js-checkbox">
                  Ника / 8 шт
                  <input type="checkbox" />
                </label>
              </div>
              <div class="filter--checkbox">
                <label class="js-checkbox">
                  Нова / 3 шт
                  <input type="checkbox" />
                </label>
              </div>
              <div class="filter--checkbox">
                <label class="js-checkbox">
                  Сибин / 4 шт
                  <input type="checkbox" />
                </label>
              </div>
              <div class="filter--checkbox">
                <label class="js-checkbox">
                  Сибртех / 9 шт
                  <input type="checkbox" />
                </label>
              </div>
              <div class="filter--checkbox">
                <label class="js-checkbox">
                  Алюмет / 1 шт
                  <input type="checkbox" />
                </label>
              </div>
              <div class="filter--checkbox">
                <label class="js-checkbox">
                  Вихрь / 2 шт
                  <input type="checkbox" />
                </label>
              </div>
              <div class="filter--checkbox">
                <label class="js-checkbox">
                  Зубр / 3 шт
                  <input type="checkbox" />
                </label>
              </div>
              <div class="filter--checkbox">
                <label class="js-checkbox">
                  Ника / 8 шт
                  <input type="checkbox" />
                </label>
              </div>
              <div class="filter--checkbox">
                <label class="js-checkbox">
                  Нова / 3 шт
                  <input type="checkbox" />
                </label>
              </div>
              <div class="filter--checkbox">
                <label class="js-checkbox">
                  Сибин / 4 шт
                  <input type="checkbox" />
                </label>
              </div>
              <div class="filter--checkbox">
                <label class="js-checkbox">
                  Сибртех / 9 шт
                  <input type="checkbox" />
                </label>
              </div>
              <button class="filter--toggler-button js-toggle-short-filter"></button>
            </div>
          </div>

          <div class="filter--group js-collapsible-filter-group is-collapsed">
            <div class="filter--group-header js-collapsible-filter-group-trigger">
              <div class="filter--group-name">Максимальная нагрузка</div>
              <i class="filter--group-arrow"></i>
            </div>
            <div class="filter--group-body">
              <div class="filter--checkbox">
                <label class="js-checkbox">
                  Алюмет / 1 шт
                  <input type="checkbox" />
                </label>
              </div>
              <div class="filter--checkbox">
                <label class="js-checkbox">
                  Вихрь / 2 шт
                  <input type="checkbox" />
                </label>
              </div>
              <div class="filter--checkbox">
                <label class="js-checkbox">
                  Зубр / 3 шт
                  <input type="checkbox" />
                </label>
              </div>
              <div class="filter--checkbox">
                <label class="js-checkbox">
                  Ника / 8 шт
                  <input type="checkbox" />
                </label>
              </div>
              <div class="filter--checkbox">
                <label class="js-checkbox">
                  Нова / 3 шт
                  <input type="checkbox" />
                </label>
              </div>
              <div class="filter--checkbox">
                <label class="js-checkbox">
                  Сибин / 4 шт
                  <input type="checkbox" />
                </label>
              </div>
              <div class="filter--checkbox">
                <label class="js-checkbox">
                  Сибртех / 9 шт
                  <input type="checkbox" />
                </label>
              </div>
            </div>
          </div>

          <div class="filter--group">
            <div class="filter--group-header">
              <div class="filter--group-name">Цвет</div>
            </div>
            <div class="filter--group-body filter--group-body_colors">
              <div class="filter--colorbox">
                <label class="js-checkbox" style="background: #c86692">
                  <input type="checkbox" />
                </label>
              </div>
              <div class="filter--colorbox">
                <label class="js-checkbox" style="background: #666dc8">
                  <input type="checkbox" />
                </label>
              </div>
              <div class="filter--colorbox">
                <label class="js-checkbox" style="background: #80618c">
                  <input type="checkbox" />
                </label>
              </div>
              <div class="filter--colorbox">
                <label class="js-checkbox" style="background: #75bcb9">
                  <input type="checkbox" />
                </label>
              </div>
              <div class="filter--colorbox">
                <label class="js-checkbox" style="background: #e0d484">
                  <input type="checkbox" />
                </label>
              </div>
              <div class="filter--colorbox">
                <label class="js-checkbox" style="background: #dc976d">
                  <input type="checkbox" />
                </label>
              </div>
              <div class="filter--colorbox">
                <label class="js-checkbox" style="background: #88cef2">
                  <input type="checkbox" />
                </label>
              </div>
              <div class="filter--colorbox">
                <label class="js-checkbox" style="background: #6a8d9f">
                  <input type="checkbox" />
                </label>
              </div>
            </div>
          </div>
        </div>
      </aside>

      <div class="catalogue-page--pre js-catalogue-pre">
        <div class="container">
          <?php $this->renderPartial('/_breadcrumbs');?>
          <div class="catalogue-page--caption-line">
            <h1 class="catalogue-page--caption">Садовая мебель</h1>
            <div class="catalogue--sorting">
              <div class="item">
                <div class="item--label">Выводить</div>
                <select>
                  <option>21</option>
                  <option>33</option>
                </select>
              </div>
              <div class="item">
                <select>
                  <option>Популярное</option>
                  <option>Дешевое</option>
                </select>
              </div>
            </div>
          </div>
        </div>

        <div class="catalogue-page--categories-list">
          <div class="container">
            <ul>
              <li><a href="">садовые качели</a></li>
              <li><a href="">гамаки</a></li>
              <li><a href="">подвесные кресла</a></li>
              <li><a href="">диваны садовые</a></li>
              <li><a href="">лежаки и шезлонги</a></li>
              <li><a href="">зонты от солнца</a></li>
              <li><a href="">комплекты садовой мебели</a></li>
              <li><a href="">столы садовые</a></li>
              <li class="is-active"><a href="">скамейки садовые</a></li>
              <li><a href="">тенты и шатры</a></li>
              <li><a href="">садовые стулья и кресла</a></li>
            </ul>
          </div>
        </div>

        <div class="container">
          <div class="text-container">
            <p>
              Магазин с собственным производством, в котором объединились современные графические и интерьерные дизайнеры для создания оригинальных предметов интерьера для вашего дома. У нас вы не найдете изображения из фотобанка, все картинки на нашем сайте нарисованы российскими художниками и дизайнерами. Качество исполнения и индивидуальность изделия для нас превыше всего!
            </p>
          </div>
        </div>
        <a href="" class="catalogue-page--teaser not-mobile">
          <img src="/f/images/teaser-1.jpg" alt="" />
        </a>
        <a href="" class="catalogue-page--teaser only-mobile">
          <img src="/f/images/teaser-1-mob.jpg" alt="" />
        </a>
      </div>
    </div>


    <?php $this->widget('FListView', [
      'listName' => $model instanceof ProductSection ? $model->name : '',
      'id' => 'product_list',
      'itemsCssClass' => 'vitrine '.($this->isTable() ? ' tile-view' : ' line-view'),
      'dataProvider' => $dataProvider,
      'template' => $this->renderPartial('_list_template', $_data_, true),
      'sorterTemplate' => '_sorting',
      'itemView' => $this->getViewTemplate(),
      'ajaxUpdate' => 'left-filter',
      'ajaxUrl' => Yii::app()->request->getCurrentFilterUrl(),
      'enableHistory' => true,
      'ajaxType' => 'POST',
      'afterAjaxUpdate' => 'function(id, data){
            $.fn.yiiListView.afterAjaxHandler(id, data);
            $(".js-lazy-pic").unveil(200); }',
      'pager' => [
        'class' => 'IASPager',
        'maxButtonCount' => 5,
        'header' => '<div class="sort-label">Страницы</div>',
        'renderFirstAndLast' => true,
      ]
    ]);
    ?>

    <div class="wrapper">
      <div class="pager">
        <ul id="yw1" class="pager">
          <li class="page"><a href="/vino/f/type-beloe/">1</a></li>
          <li class="page"><a href="/vino/f/type-beloe/2/">2</a></li>
          <li class="previous"><a href="/vino/f/type-beloe/2/"></a></li>
          <li class="page active"><a href="/vino/f/type-beloe/3/">3</a></li>
          <li class="next"><a href="/vino/f/type-beloe/4/"></a></li>
          <li class="page"><a href="/vino/f/type-beloe/4/">4</a></li>
          <li class="page"><a href="/vino/f/type-beloe/5/">5</a></li>
        </ul>
      </div>
    </div>

    <div class="wrapper catalogue-page--bottom">
      <div class="text-container">
        <p>
          Наш холдинг за свою, более чем 20 - летнюю историю, стал одним из лидеров по поставкам товаров в торговые сети России. В нашем ассортименте более 6 000 наименований товаров для дома, дачи и сада. Ведущие европейские производители доверяют нам дистрибуцию своей продукции на всей территории РФ.
        </p>
      </div>
    </div>

    <div class="catalogue-menu-spoiler js-catalogue-menu-spoiler">
      <?php $this->renderPartial('/_catalogue_menu', $_data_)?>

      <button class="bottom-catalogue-link js-toggle-catalogue-menu">Каталог товаров</button>
    </div>
  </div>
<?php /*
<div class="wrapper wide">
  <?php $this->renderPartial('/_breadcrumbs');?>
</div>

<div class="no-overflow">
  <div class="wrapper wide">
    <div class="group">
      <aside id="left" class="left-aside js-scrollable-aside">
        <div class="mobile-filters-close js-close-popup only-small-handheld"></div>

        <div class="filters-border">
          <?php // $this->renderPartial('_menu', $_data_)?>
          <!--noindex-->
          <?php $this->renderPartial('filter/_filters', $_data_);?>
          <!--/noindex-->
        </div>

        <?php if( $content = $this->getAssignmentContent('catalogLeft', [$this->getCurrentSection()]) ) {?>
          <!--noindex-->
          <?php echo $content;?>
          <!--/noindex-->
        <?php }?>

        <?php $this->renderPartial('_wine_day', $_data_);?>

        <div class="not-small-handheld">
          <?php foreach(Banner::model()->getByCurrentUrlAll('catalog_left') as $banner) {?>
            <?php if( !empty($banner->code) ) {?>
              <?php echo $banner->code;?>
            <?php } else {?>
              <div class="m20">
                <?php echo $banner->render();?>
              </div>
            <?php }?>
          <?php }?>
        </div>

      </aside>

      <section id="main" class="main-section">

        <div class="catalogue--caption"><?php ViewHelper::header($headerManager->createHeader(), 'h1', ['class' => 'h1 light'])?><?php echo '<span class="caption--counter">('.$dataProvider->totalItemCount.')</span>'?></div>

        <div class="mobile-filters-link only-small-handheld">
          <a href="#left" class="js-overlay">Фильтры</a>
        </div>

        <?php $this->widget('FListView', [
          'listName' => $model instanceof ProductSection ? $model->name : '',
          'id' => 'product_list',
          'itemsCssClass' => 'vitrine catalogue'.($this->isTable() ? ' tile-view' : ' line-view'),
          'dataProvider' => $dataProvider,
          'template' => $this->renderPartial('_list_template', $_data_, true),
          'sorterTemplate' => '_sorting',
          'itemView' => $this->getViewTemplate(),
          'ajaxUpdate' => 'left-filter',
          'ajaxUrl' => Yii::app()->request->getCurrentFilterUrl(),
          'enableHistory' => true,
          'ajaxType' => 'POST',
          'afterAjaxUpdate' => 'function(id, data){
            $.fn.yiiListView.afterAjaxHandler(id, data);
            if ($(".pager .next").length && !$(".pager .next").hasClass("hidden")) {
              $(".catalogue").append($("<a href=\'" + $(".pager .next a").attr("href") + "\' class=\'next-page-placeholder\'><span>Следующая страница</span></a>").on("click", function(e) {
                e.preventDefault();
                $(".bottom-sorting .pager .next a").click();
              }));
              var size = $(".catalogue .product").length;
              if ( size == 30 ) {
                $(".next-page-placeholder").addClass("thirty");
              } else if ( size == 60 ) {
                $(".next-page-placeholder").addClass("sixty");
              }
            }
            $(".js-lazy-pic").unveil(200); }',
          'pager' => [
            'class' => 'IASPager',
            'maxButtonCount' => 5,
            'header' => '<div class="sort-label">Страницы</div>',
            'renderFirstAndLast' => true,
          ]
        ]);
        ?>

        <script>
          document.addEventListener('DOMContentLoaded', function() {
            if ( $('.pager .next').length && !$('.pager .next').hasClass('hidden') ) {
              $('.catalogue').append( $('<a href="' + $('.pager .next a').attr('href') + '" class="next-page-placeholder"><span>Следующая страница</span></a>').on('click', function(e) {
                e.preventDefault();
                $('.bottom-sorting .pager .next a').click();
              }));
              var size = $('.catalogue .product').length;
              if ( size == 30 ) {
                $('.next-page-placeholder').addClass('thirty');
              } else if ( size == 60 ) {
                $('.next-page-placeholder').addClass('sixty');
              }
            }
          });
        </script>

        <?php if($bottom_banner !== false) { ?>
          <div class="catalogue-teaser js-catalogue-teaser">
            <a href="<?php echo $bottom_banner->url ?>">
              <?php if($bannerImage = $bottom_banner->image) { ?>
              <img src="<?php echo $bannerImage ?>" alt="" class="not-mobile" />
              <?php } ?>
              <?php if($bannerImage = $bottom_banner->mobileImage) { ?>
              <img src="<?php echo $bannerImage ?>" alt="" class="only-mobile" />
              <?php } ?>
              <span class="catalogue-teaser--close js-close"></span>
            </a>
          </div>
          <?php unset($bannerImage); ?>
        <?php } ?>

      </section>
    </div>
  </div>
</div>

<?php echo $this->textBlock('catalog_footer_text')?>
 */?>