export default class Teaser {
  constructor(options) {
    this.STORAGE_KEY = 'CATALOGUE_TEASER_HIDE_DATE';
    this.ANIMATION_DURATION = 500;

    this.$teaser = $(options.selector);
    this.hide_period = 1000 * 60 * 60 * 24 * options.daysToHide;

    this.init();
  }

  init() {
    if ( this.$teaser.length && this.itsTimeToShow() ) {
      this
        .enable()
        .onScroll();
      this.$teaser.find('.js-close').on('click', (e) => {
        e.preventDefault();
        e.stopPropagation();

        this
          .offScroll()
          .disable();
      });
    }
  }

  onScroll() {
    let catalogue_pos = $('.catalogue').offset().top;
    let footer_pos = $('.footer').offset().top;

    $WINDOW.on('scroll.teaser-scroll', () => {
      let scroll_top = $WINDOW.scrollTop();

      if (
        scroll_top > catalogue_pos
        && scroll_top + WINDOW_HEIGHT < footer_pos
      ) {
        this.show();
      } else {
        this.hide();
      }
    });

    return true;
  }

  offScroll() {
    $WINDOW.off('scroll.teaser-scroll');

    return true;
  }

  show() {
    this.$teaser.addClass('is-active');

    return true;
  }

  hide() {
    this.$teaser.removeClass('is-active');

    return true;
  }

  itsTimeToShow() {
    let hide_date = localStorage.getItem(this.STORAGE_KEY);
    let show_date = hide_date * 1 + this.hide_period;
    let current_date = new Date().getTime();

    if ( !hide_date || current_date > show_date ) {
      return true;
    } else {
      return false;
    }
  }

  enable() {
    this.$teaser.addClass('is-enabled');

    return true;
  }

  disable() {
    let current_date = new Date().getTime();

    this.hide();
    setTimeout(() => { this.$teaser.removeClass('is-enabled'); }, this.ANIMATION_DURATION);

    localStorage.setItem(this.STORAGE_KEY, current_date);

    return true;
  }
}
