$('.js-alphabet-filter').each(function() {
  const $filter = $(this);
  const alphabet = $.map($('[data-letter]'), (item) => {
    return $(item).data('letter');
  });

  alphabet.forEach((letter) => {
    $filter.append(
      $(`<a class="item">${letter}</a>`).click(function() {
        const $letter = $(this);
        const $group = $(`[data-letter=${letter}]`);
        $letter.toggleClass('is-active').siblings().removeClass('is-active');
        if ($letter.hasClass('is-active')) {
          $group.stop(true, true).fadeIn().siblings().hide();
        } else {
          $group.add($group.siblings()).stop(true, true).fadeIn();
        }
        $(window).scrollTo('.brands-list', { offset: -$('.header__bottom').height() - 20, duration: 200 });
      })
    );
  });
});

$('.js-country-filter').each(function() {
  const $filter = $(this);
  const countriesList = $.map($('[data-country]'), (item) => {
    return $(item).data('country');
  }).filter(onlyUnique).filter(notEmpty);

  function onlyUnique(value, index, self) {
    return self.indexOf(value) === index;
  }

  function notEmpty(value, index, self) {
    return value != '';
  }

  countriesList.forEach((country) => {
    $filter.append(
      $(`<a class="item">${country}</a>`).click(function() {
        const $country = $(this);
        const $group = $(`[data-country=${country}]`);
        $country.toggleClass('is-active');
        if ($filter.find('.is-active').length) {
          $('[data-country]').hide();
          $filter.find('.is-active').each(function() {
            const country = $(this).text();
            $(`[data-country="${country}"]`).stop(true, true).fadeIn();
          });
          hideEmptyGroups();
        } else {
          if ($('.js-alphabet-filter').find('.is-active').length) {
            $('.js-alphabet-filter').find('.is-active').each(function() {
              $(`[data-letter="${$(this).text()}"]`).stop(true, true).show();
              $('[data-country]').stop(true, true).show();
            });
          } else {
            $('[data-letter]').add('[data-country]').stop(true, true).show();
          }
        }
      })
    );
  });

  function hideEmptyGroups() {
    if ($('.js-alphabet-filter').find('.is-active').length) {
      $('.js-alphabet-filter').find('.is-active').each(function() {
        $(`[data-letter="${$(this).text()}"]`).stop(true, true).show();
      });
    } else {
      $('[data-letter]').stop(true, true).show();
    }
    $('[data-letter]').each(function() {
      const $group = $(this);
      if ($group.find('li:visible').length) {
        $group.show();
      } else {
        $group.hide();
      }
    });
  }
});
