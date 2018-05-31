(function() {

  const $filter = $('.js-collections-alphabet-filter');

  if (!$filter.length) return false;

  const $itemsList = $('.collections');
  const itemSelector = '.collections--caption';
  const letterActionClass = 'js-alphabet-filter-letter';
  const letters = [];

  function getItemLetter($item) {
    return $item.find(itemSelector).text()[0].toLowerCase();
  }

  function parseLetters() {
    $itemsList.each((key, item) => {
      let $item = $(item);
      let currentLetter = getItemLetter($item);

      $item.data('letter', currentLetter);
      if (!letters.includes(currentLetter)) {
        letters.push(currentLetter);
      }
    });
  }

  function appendLetters() {
    letters.sort().forEach((letter) => {
      let $letter = $(`<span class="item ${letterActionClass}" />`);
      $letter.text(letter).data('letter', letter);
      $filter.append($letter);
    });

    let $allLink = $(`<span class="item item_all ${letterActionClass}" />`);
    $allLink.text('Все');
    $filter.append($allLink);
  }

  parseLetters();
  appendLetters();

  $filter.on('click', '.' + letterActionClass, function() {
    let $this = $(this);
    let letter = $this.data('letter');

    if ($this.hasClass('is-active')) return;

    $itemsList.stop(true, true).hide();
    $itemsList.filter(function() {
      return letter ? $(this).data('letter') == letter : true;
    }).stop(true, true).fadeIn();
    $this.addClass('is-active').siblings().removeClass('is-active');
  });

})();
