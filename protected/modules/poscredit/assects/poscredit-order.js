poscreditOpenForm = function() {
  poscreditServices('creditProcess', window.poscreditId, window.poscreditOrder, function(result){
    if(result.success === false){
      alert('Произошла ошибка при попытке оформить кредит. Попробуйте позднее...');
    }
  });
};
