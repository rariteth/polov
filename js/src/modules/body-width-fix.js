import {
  $WINDOW,
  $BODY,
  NOTEBOOK_WIDTH,
  TABLET_WIDTH,
} from './globals';
import { IS_MOBILE_WIDTH } from './helpers';

// Костыль для хитровыебанного лейаута: ширина сайта должна быть кратна числу колонок
// на любых разрешениях и с учтом скроллбара

const columns = {
  'DESKTOP_WIDTH': 6,
  'NOTEBOOK_WIDTH': 5,
  'TABLET_WIDTH': 4,
};

$WINDOW.on('resize windowInit', () => {
  let window_width = $WINDOW.width();
  $BODY.css('width', 'auto');
  if (!IS_MOBILE_WIDTH()) {
    $BODY.width(window_width - window_width % columns[getBreakpoint(window_width)]);
  }
}).trigger('windowInit');

function getBreakpoint(window_width) {
  if (window_width > NOTEBOOK_WIDTH) return 'DESKTOP_WIDTH';
  if (window_width > TABLET_WIDTH) return 'NOTEBOOK_WIDTH';
  return 'TABLET_WIDTH';
}
