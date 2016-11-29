<?php

namespace argilla\marketing\actionpay;

/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
class APRT
{
  /** Главная страница */
  const PAGETYPE_MAIN = 1;

  /** Страница одного товара */
  const PAGETYPE_PRODUCT = 2;

  /** Страница каталога/категории/подкатегории */
  const PAGETYPE_CATALOG = 3;

  /** Страница корзины */
  const PAGETYPE_BASKET = 4;

  /** Страница оформления заказа (после корзины и до страницы "спасибо за заказ") */
  const PAGETYPE_PURCHASE = 5;

  /** Страница оформленного заказа ("спасибо за заказ") */
  const PAGETYPE_THANKYOU = 6;

  /** Страница окна быстрого просмотра */
  const PAGETYPE_POPUP = 7;

  /** Событие добавления в корзину */
  const PAGETYPE_CART_ADD = 8;

  /** Событие удаления из корзины */
  const PAGETYPE_CART_REMOVE = 9;

  /** Событие добавления в отложенные/желаемые товары */
  const PAGETYPE_WISHLIST_ADD = 10;

  /** Событие удаления из отложенных/желаемых товаров */
  const PAGETYPE_WISHLIST_REMOVE = 11;

  /** Событие нажатия на кнопку "мне нравится"/"поделиться" */
  const PAGETYPE_SHARE_BUTTON = 12;

  /** Другая страница (ни одна из вышеперечисленных) */
  const PAGETYPE_OTHER = 0;

  public $partnerId = 'sportiv.ru';

  public $aim = '6335';

  /**
   * Необходимо установить код на весь сайт, вне зависимости от того,
   * с какого источника трафика пришел пользователь
   * @return string
   */
  public function getAprtCode()
  {
    return "
      <script type=\"text/javascript\">
          (function (w, d) {
              try {
                  var el = 'getElementsByTagName', rs = 'readyState';
                  if (d[rs] !== 'interactive' && d[rs] !== 'complete') {
                      var c = arguments.callee;
                      return setTimeout(function () { c(w, d) }, 100);
                  }
                  var s = d.createElement('script');
                  s.type = 'text/javascript';
                  s.async = s.defer = true;
                  s.src = '//aprtx.com/code/{$this->partnerId}/';
                  var p = d[el]('body')[0] || d[el]('head')[0];
                  if (p) p.appendChild(s);
              } catch (x) { if (w.console) w.console.log(x); }
      })(window, document);
      </script>
      ";
  }

  public function getAprtDataCode($data)
  {
    return '<script type="text/javascript"> window.APRT_DATA = ' . json_encode($data) . '; </script>';
  }

  public function getTrackingCode($actionpay, $apid, $price)
  {
    return "
      <script type=\"text/javascript\">
        window.APTRC = {
          aim: {$this->aim},
          track: \"{$actionpay}\",
          apid: \"{$apid}\",
          price: \"{$price}\"
        };
      </script>

      <script type=\"text/javascript\">
        (function (w, d) {
          try {
            var el = 'getElementsByTagName', rs = 'readyState';
            if (d[rs] !== 'interactive' && d[rs] !== 'complete') {
              var c = arguments.callee;
              return setTimeout(function () { c(w, d) }, 100);
            }
            if (!w.APTRC) return;
            var s = d.createElement('script');
            s.type = 'text/javascript';
            s.async = s.defer = true;
            s.src = '//apypxl.com/ok/'+w.APTRC.aim+'.js?actionpay='+w.APTRC.track+'&apid='+w.APTRC.apid;
            if (w.APTRC.price) { s.src += '&price='+w.APTRC.price }
            var p = d[el]('body')[0] || d[el]('head')[0];
            if (p) p.appendChild(s);
          } catch (x) { if (w.console) w.console.log(x); }
        })(window, document);
      </script>
    ";
  }
}