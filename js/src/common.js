import './modules/modals.js';
import './modules/forms.js';
import './modules/masks.js';
import './modules/spinner.js';
import './modules/spinner-calc.js';
import './modules/scroll.js';
import './modules/menus.js';
import './modules/tabs.js';
import './modules/spoilers.js';
import './modules/galleries.js';
import './modules/sliders.js';
import './modules/history.js';
import './modules/compare.js';
import './modules/order.js';
import './modules/layout.js';
import './modules/lazyload.js';
import './modules/jivosite.js';

import './modules/card-choose-offer.js';
import './modules/brands.js';
import './modules/quiz.js';

// import InstagramWidget from './modules/widgets/instagram.js';
// import ClosableTeaser from './modules/widgets/closable-teaser.js';


// Init instagram widget
// ---------------------

// const instagram = new InstagramWidget({
//   limit: {
//     default: 12,
//     mobile: 4,
//   },
// });


// Init whatsapp widget
// --------------------
(function() { 
  var s = document.createElement("script"); 
  s.type = "text/javascript"; 
  s.async = true; 
  s.src = "https://leadball.ru/whats/float.php?id=KSEfCdiWNloEsLCbfCaY"; 
  var wKSEfCd = document.getElementsByTagName("script")[0]; 
  wKSEfCd.parentNode.insertBefore(s, wKSEfCd); 
})();

// Init closable teaser
// --------------------

// const teaser = new ClosableTeaser({
//   selector: '.js-floating-teaser',
//   closeSelector: '.js-close-floating-teaser',
//   storageKey: 'TEASER_HIDE_DATE',
//   daysToHide: 7,
// });
