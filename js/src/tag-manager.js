/**
 * Created by dev on 06.06.17.
 */

tagManager = function() {
  return this;
};

tagManager._yaDummy = function() {
  return this;
};

tagManager._yaDummy.reachGoal = function(target) {
  argilla.message(target);
};

tagManager._gaDummy = function(param1, param2, param3, param4, value) {
  var data = [];
  data.push(param1);
  data.push(param2);
  data.push(param3);
  data.push(param4);
  data.push(value);

  argilla.message(data.join(' '));
};

tagManager.ya = (typeof(yaCounter44670661) == "undefined" || argilla.debug ? tagManager._yaDummy : yaCounter44670661);
tagManager.ga = (typeof(ga) == "undefined" || argilla.debug ? tagManager._gaDummy : ga);

tagManager.addToBasketFromCatalog = function() {
  this.ya.reachGoal('Buyvitrine');
  //argilla.message('Добавил товар в корзину на разводной');
};

tagManager.addToBasketFromAllPage = function() {
  this.ga('send', 'event', 'Карточка товара', 'Добавил в корзину');
};

tagManager.addToBasketFromOtherPage = function() {
  this.ya.reachGoal('Buyclick');
};

tagManager.addToBasketFromCard = function() {
  this.ya.reachGoal('Buycart');
  //argilla.message('Добавил товар в корзину в карточке');
};

tagManager.addToBasketFromFavorite = function() {
  this.ya.reachGoal('Buylike');
  //argilla.message('Добавил товар в корзину из избранного');
};

tagManager.submitOrder = function() {
  this.ya.reachGoal('OrderSend');
  this.ga('send', 'event', 'Корзина', 'Отправил');
  //argilla.message('Нажал кнопку купить в корзине');
};

tagManager.showOneClick = function() {
  this.ya.reachGoal('OneClickOpen');
  this.ga('send', 'event', 'Быстрый заказ', 'Вызов');
  //argilla.message('Открыл заказ в 1 клик');
};

tagManager.closeOneClick = function() {
  this.ya.reachGoal('OneClickClose');
  //argilla.message('Закрыл заказ в 1 клик');
};

tagManager.submitOneClick = function() {
  this.ya.reachGoal('OneClickSend');
  this.ga('send', 'event', 'Быстрый заказ', 'Отправил');
  //argilla.message('Отправил заявку в 1 клик');
};

tagManager.showCallback = function() {
  this.ya.reachGoal('CallOpen');
  this.ga('send', 'event', 'Заказ звонка', 'Вызов');
  //argilla.message('Открыл форму обратного звонка');
};

tagManager.closeCallback = function() {
  this.ya.reachGoal('CallClose');
  //argilla.message('Закрыл форму обратного звонка');
};

tagManager.submitCallback = function() {
  this.ya.reachGoal('CallSend');
  this.ga('send', 'event', 'Заказ звонка', 'Отправил');
  //argilla.message('Отправил заявку на обратный звонок');
};

tagManager.addToFavorite = function() {
  this.ya.reachGoal('ClickFavorites');
  //argilla.message('Добавил товар в избранное');
};

tagManager.shareFromCard = function() {
  this.ya.reachGoal('ClickShared');
  //argilla.message('Нажал поделиться в карточке');
};

tagManager.search = function(text) {
  //argilla.message('Поиск ' + escape(text));
};