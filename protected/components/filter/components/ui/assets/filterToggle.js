window.setCollapsedFilters = function(attachHeaderListener) {
  var toggleBlockClass = 'filter--group';
  var collapseButtonClass = 'js-toggle-filters-group';
  var collapsedClass = 'is-collapsed';

  var dataStorageKey = 'storage-key';
  var dataToggleBlockIndex = 'index';
  var dataDefaultShow = 'default-show';

  if (typeof(localStorage) == 'undefined') {
    console.log('This browser does not support HTML5 localStorage. Try upgrading.');
  }
  else {
    $('.' + toggleBlockClass).each(function() {
      var index = $(this).data(dataStorageKey) + $(this).data(dataToggleBlockIndex);
      if (localStorage[index] == 'collapsed')
      {
        $(this).addClass(collapsedClass);
      }
      else if(localStorage[index] == 'opened')
      {
        $(this).removeClass(collapsedClass);
      }
      else if($(this).data(dataDefaultShow) === 1)
      {
        $(this).removeClass(collapsedClass);
      }
    });
  }

  if( attachHeaderListener ) {
    $('body').on('click', '.' + collapseButtonClass, function() {
      console.log(1);
      var $item = $(this).closest('.' + toggleBlockClass);
      var index = $item.data(dataStorageKey) + $item.data(dataToggleBlockIndex);
      $item.toggleClass(collapsedClass);
      if($(this).closest('.' + toggleBlockClass).hasClass(collapsedClass)) {
        localStorage.setItem(index, 'collapsed');
      } else {
        localStorage.setItem(index, 'opened');
      }
    });
  }
};

document.addEventListener('DOMContentLoaded', function() {
  window.setCollapsedFilters(true);

  $(document).on('yiiListViewUpdated', function() {
    window.setCollapsedFilters(false);
  });
});
