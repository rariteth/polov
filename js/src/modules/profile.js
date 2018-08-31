import StorageDateChecker from './widgets/shared/storage-date-checker';
import { PORTRAIT_TABLET_WIDTH } from './globals';
import { WINDOW_WIDTH } from './helpers';

$(function() {
  if ($('.order-history-table--number').length < 1) return false; // Нет заказов в истории

  if (WINDOW_WIDTH <= PORTRAIT_TABLET_WIDTH) return false; // Для мобильников не показываем экран помощи

  const storageDateChecker = new StorageDateChecker({
    storageKey: 'ORDER_HISTORY_HELP_SHOWN',
    daysToHide: 365,
  });

  if (!storageDateChecker.itsTimeToShow()) return false; // Экран с помощью уже был закрыт

  const $help = $(`
    <div class="order-history-help">
      <div class="order-history-help--text">
        Для отображения детальной информации по заказу<br> нажмите на "Номер заказа"<br>
        <button class="order-history-help--close">Ок, понятно</button>
      </div>
    </div>`);

  $help.appendTo('body').fadeIn();

  const $button = $('.order-history-table--number:first');

  $help.append($button.clone().css({
    width: $button.width(),
    position: 'absolute',
    left: $button.offset().left,
    top: $button.offset().top,
    pointerEvents: 'none',
  }));

  $('.order-history-help--text').css({
    left: $button.offset().left + $button.outerWidth() / 2,
    top: $button.offset().top + $button.height() + 45,
  });

  $('.order-history-help--close').click(function() {
    $help.stop(true, true).fadeOut();
    storageDateChecker.setHideDate(new Date().getTime());
  });
});
