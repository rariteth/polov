module.exports = {
  'make an order': function(browser) {
    const catalogue = browser.page.catalogue();
    const orderFirstStep = browser.page.orderFirstStep();

    catalogue.navigate()
      .click('@firstProductBuyButton')
      .expect.element('@basketCounter').text.to.contain('1');
    catalogue.click('@basketLink')
      .assert.urlContains('order_first_step');

    orderFirstStep
      .setValue('@nameInput', 'nightwatch test')
      .setValue('@phoneInput', '79991234567')
      .click('@submitButton')
      .assert.urlContains('order_third_step');

    browser.end();
  }
};
