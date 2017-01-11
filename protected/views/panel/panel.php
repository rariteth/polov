<?php
/**
 * @var FController $this
 */
?>
<?php
$this->basket->ui->addAfterAjaxScript(new CJavaScriptExpression("
     if( action == 'add' )
     {
       image = element.closest('.product, .product-card, .full-view-container').find('.animate-image');
       $('#js-argilla-panel')['argillaPanel']('animate', image, 'right');
     }
     $('#js-argilla-panel')['argillaPanel']('update', response);
  "));

$this->favorite->ui->addAfterAjaxScript(new CJavaScriptExpression("
     if( action == 'add' )
       $('#js-argilla-panel')['argillaPanel']('animate', element.closest('.product, .product-card, .full-view-container').find('.animate-image'), 'left');
     $('#js-argilla-panel')['argillaPanel']('update', response);
  "));

$this->compare->ui->addAfterAjaxScript(new CJavaScriptExpression("
     if( action == 'add' )
       $('#js-argilla-panel')['argillaPanel']('animate', element.closest('.product, .product-card, .full-view-container').find('.animate-image'), 'compare');

     $('#js-argilla-panel')['argillaPanel']('update', response);
  "));
?>

<script language="JavaScript">
  document.addEventListener('DOMContentLoaded', function() {
    var rowSize = 5,
        windowWidth = window.innerWidth || $WINDOW.width();

    if ( windowWidth <= 1400 ) {
      rowSize = 4;
    }

    if ( windowWidth <= 1024 ) {
      rowSize = 3;
    }

    if ( windowWidth <= 800 ) {
      rowSize = 2;
    }

    $(function() {
      $('#js-argilla-panel')['argillaPanel']({
        selectors : {
          'compare': {
            header: '#js-panel-header-compare',
            body: '#js-panel-body-compare',
            footer: null,
            carousel: $('#js-panel-carousel-compare').panelCarousel({
              controls : {
                container : '.js-products-carousel'
              },
              items: rowSize
            })
          },
          'left': {
            header: '#js-panel-header-left',
            body: '#js-panel-body-left',
            footer: null,
            carousel: $('#js-panel-carousel-left').panelCarousel({
              controls : {
                container : '.js-products-carousel'
              },
              items: rowSize
            })
          },
          'seen': {
            header: '#js-panel-header-seen',
            body: '#js-panel-body-seen',
            footer: null,
            carousel: $('#js-panel-carousel-seen').panelCarousel({
              controls : {
                container : '.js-products-carousel'
              },
              items: rowSize
            })
          },
          'right': {
            header: '#js-panel-header-right',
            body: '#js-panel-body-right',
            footer: '#js-panel-footer-right',
            carousel: $('#js-panel-carousel-right').panelCarousel({
              controls : {
                container : '.js-products-carousel'
              },
              items: rowSize
            })
          }
        },
        ajaxUpdateSelectors : [],
        hidePanelButton: '#panel-hide-button',
        activeClass : 'active',
        collapseClass : 'collapsed',
        panelItemElement : 'li'
      });

      $('body').on('argillaPanelUpdated', function(event, id, response) {
        $('#' + id).find('input[type="tel"], .phone-input').each(function() {
          var $_this = $(this), val;
          $_this.mask('+7 (999) 999-99-99', {autoclear: false});
        })
      });
    });
  });
</script>
<?php //Дописываем стиль чтобы панель не моргала при перезагрузке страницы
$isEmptyPanel = $this->basket->isEmpty() && $this->favorite->isEmpty() && $this->compare->isEmpty() && $this->getVisited()->isEmpty();
?>
<div class="products-panel collapsed" id="js-argilla-panel" <?php echo $isEmptyPanel ? ' style="opacity: 0; visibility: hidden;"' : ''?>>
  <div class="products-panel--header">
    <div class="wrapper">

      <div class="products-panel--trigger fl" id="js-panel-header-compare">
        <span class="icon compare"></span>
        <span class="uppercase">Сравнение</span>
        <span class="white s16 light">
          <span class="s18 medium counter-icon"><?php echo $this->compare->count()?></span>
        </span>
      </div>

      <div class="products-panel--trigger fav-trigger fl" id="js-panel-header-left">
        <span class="icon fav"></span>
        <span class="uppercase">Избранное</span>
        <span class="white s16 light">
          <span class="s18 medium counter-icon"><?php echo $this->favorite->count()?></span>
        </span>
      </div>

      <div class="products-panel--trigger seen-trigger fl" id="js-panel-header-seen">
        <span class="icon seen"></span>
        <span class="uppercase">Просмотренные товары</span>
        <span class="white s16 light">
          <span class="s18 medium counter-icon"><?php echo $this->getVisited()->count()?></span>
        </span>
      </div>

      <div class="products-panel--trigger common-trigger fr js-panel-trigger"></div>
      <script>
        document.addEventListener('DOMContentLoaded', function() {
          $('.js-panel-trigger').click(function() {
            if ( $('.products-panel.collapsed').length ) {
              $(this).siblings('.products-panel--trigger:not(.js-panel-trigger)').filter(function() {
                return $(this).css('visibility') == 'visible';
              }).last().click();
            } else {
              $('.products-panel--trigger.active').click();
            }
          });
        });
      </script>

      <div class="products-panel--trigger fr" id="js-panel-header-right">
        <span class="uppercase">Корзина</span>
        <span class="icon basket"><span class="counter"><?php echo $this->basket->countAmount()?></span></span>
        <span class="basket-text">
          <?php echo Utils::plural($this->basket->countAmount(), 'товар,товара,товаров')?> на сумму <?php echo PriceHelper::price($this->basket->getSumTotal(), ' руб.')?>
        </span>
      </div>
    </div>
  </div>
  <div class="products-panel--body">
    <div class="wrapper">
      <?php $this->renderPartial('/panel/_tab_compare')?>
      <?php $this->renderPartial('/panel/_tab_favorite')?>
      <?php $this->renderPartial('/panel/_tab_basket')?>
      <?php $this->renderPartial('/panel/_tab_seen')?>
    </div>
  </div>
</div>
