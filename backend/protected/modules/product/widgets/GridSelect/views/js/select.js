window.selectGridItems = function(gridId) {
  var checkboxes = $('#' + gridId).find('input[type=checkbox].select');
  checkboxes.prop('checked', true);
};

window.unselectGridItems = function(gridId) {
  var checkboxes = $('#' + gridId).find('input[type=checkbox].select');
  checkboxes.prop('checked', false);
};

window.getSelectedGridItemsId = function(gridId) {
  var checkboxes = $('#' + gridId).find('input[type=checkbox].select');
  var data = [];
  $(checkboxes).each(function() {
    var id = $(this).attr('id').match(/pk_(\d+)/)[1];
    if( $(this).prop('checked') )
      data.push(id);
  });

  return data;
};

document.addEventListener('DOMContentLoaded', function() {

  $('body').on('click', '.js-select-grid-items', function(e) {
    e.preventDefault();
    var gridId = $(this).closest('.grid-view').attr('id')
    window.selectGridItems(gridId);
  });

  $('body').on('click', '.js-unselect-grid-items', function(e) {
    e.preventDefault();
    var gridId = $(this).closest('.grid-view').attr('id')
    window.unselectGridItems(gridId);
  });

});