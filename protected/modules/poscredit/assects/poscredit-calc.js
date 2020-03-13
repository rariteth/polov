poscreditServices('paymentCalculation', window.poscreditId, { products: window.poscreditProductList }, function(result) {
  if(result.success === false){
    alert('Произошла ошибка запуска калькулятора. Попробуйте позднее...'); //Как возможный пример
  }
});