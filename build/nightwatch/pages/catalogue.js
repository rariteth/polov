module.exports = {
  url: function() {
    return this.api.launchUrl + '/yablonya/';
  },
  elements: {
    firstProductBuyButton: '.vitrine .product .to-basket',
    basketCounter: '.header--basket-counter',
    basketLink: '#js-wrapper-basket-header'
  }
};
