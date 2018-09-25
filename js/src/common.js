import './modules/modals';
import './modules/forms';
import './modules/masks';
import './modules/spinner';
import './modules/scroll';
import './modules/menus';
import './modules/tabs';
import './modules/galleries';
import './modules/rotators';
import './modules/filters';
import './modules/catalogue';
import './modules/alphabet-filter';
import './modules/back-button';
import './modules/card';
import './modules/spoilers';
import './modules/profile';
import './modules/chat';
import ClosableTeaser from './modules/widgets/closable-teaser';


// Init closable teasers
// ---------------------

const $preHeader = $('.js-pre-header');
if ($preHeader.length) {
  const storageKey = `TEASER_HIDE_DATE_${$preHeader.data('storage-id')}`;
  const teaser = new ClosableTeaser({
    selector: '.js-pre-header',
    closeSelector: '.js-close-pre-header',
    storageKey,
    daysToHide: 7,
  });
}

const $promocodeLink = $('.js-promocode-popup-link');
if ($promocodeLink.length) {
  const storageKey = 'PROMOCODE_TEASER_HIDE_DATE';
  const teaser = new ClosableTeaser({
    selector: '.js-promocode-popup-link',
    closeSelector: '.js-close-promocode-teaser, .promocode-popup .js-close-popup',
    storageKey,
    daysToHide: 7,
  });
}
$('.js-close-promocode-teaser').click(function(e) {
  e.preventDefault();
  e.stopPropagation();
});

$(function() {
  console.log(1);
});
