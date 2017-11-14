export default class Teaser {
  constructor(options) {
    this.STORAGE_KEY = 'CATALOGUE_TEASER_HIDE_DATE';
    this.ANIMATION_DURATION = 500;
    this.HIDE_PERIOD = 1000 * 60 * 60 * 24 * 7; // 7 days
    this.$teaser = $(options.selector);

    this.init();
  }

  init() {
    if ( this.$teaser.length && this.itsTimeToShow() ) {
      this.enable();
      this.onScroll();
      this.$teaser.find('.js-close').on('click', (e) => {
        e.preventDefault();
        e.stopPropagation();
        this.offScroll();
        this.disable();
      });
    }
  }

  onScroll() {
    let catalogue_pos = $('.catalogue').offset().top;
    let footer_pos = $('.footer').offset().top;

    $WINDOW.on('scroll.teaser-scroll', () => {
      let scroll_top = $WINDOW.scrollTop();

      if ( scroll_top > catalogue_pos &&
           scroll_top + WINDOW_HEIGHT < footer_pos ) {
        this.show();
      } else {
        this.hide();
      }
    });
  }

  offScroll() {
    $WINDOW.off('scroll.teaser-scroll');
  }

  show() {
    this.$teaser.addClass('is-active');
  }

  hide() {
    this.$teaser.removeClass('is-active');
  }

  itsTimeToShow() {
    let hide_date = localStorage.getItem(this.STORAGE_KEY);
    let show_date = hide_date * 1 + this.HIDE_PERIOD;
    let current_date = new Date().getTime();

    if ( !hide_date || current_date > show_date ) {
      return true;
    } else {
      return false;
    }
  }

  enable() {
    this.$teaser.addClass('is-enabled');
  }

  disable() {
    let current_date = new Date().getTime();

    this.hide();
    setTimeout(() => { this.$teaser.removeClass('is-enabled'); }, this.ANIMATION_DURATION);

    localStorage.setItem(this.STORAGE_KEY, current_date);
  }
}
