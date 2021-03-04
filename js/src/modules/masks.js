(function() {

  $('input[type="tel"]').each(function() {

    const $input = $(this);
    const defaultPlaceholder = $input.attr('placeholder');
    const defaultPlaceholderMask = '+7 (___) ___-__-__';
    const phoneMask = '+7 (000) 000-00-00';
    let pasted = false;

    $input.on('focus', function() {
      $input.attr('placeholder', defaultPlaceholderMask);
    }).on('blur', function() {
      $input.attr('placeholder', defaultPlaceholder);
    });

    $input.on('paste drop', function() {
      let isEmpty = !$input.val();
      let element = $input.get(0);
      let selectionLength = element.selectionEnd - element.selectionStart;

      if (!isEmpty && $input.val().length !== selectionLength) {
        return;
      }

      pasted = true;
    });

    $input.on('input', function(e) {
      let value = $input.val();

      if (value.startsWith('8')) {
        if (pasted && value.length !== 11) {
          pasted = false;
          return;
        }

        pasted = false;

        e.stopPropagation();

        value = value.replace('8', '+7');
        $input.val(value);
      }
    });

    $input.mask(phoneMask);
  });

})();
