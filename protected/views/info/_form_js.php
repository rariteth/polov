<script language="JavaScript">
  document.addEventListener('DOMContentLoaded', function() {
    $('.js-change-form-category').on('change input', function() {
      $('.js-form-category').val($(this).find('option[value='+$(this).val()+']').text());
    });

    $('.js-change-form-category').change();
  });
</script>
