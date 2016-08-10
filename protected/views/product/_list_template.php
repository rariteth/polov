<?php
/**
 * @var ProductController $this
 * @var FActiveRecord|ProductSection $model
 * @var array $_data_
 * @var Banner[] $banners
 */
?>

<?php if( $model instanceof FActiveRecord && ($text = $this->getModelText($model)) && $this->isFirstPage() ) { ?>
  <div class="text-container infopage-text-container extended-m"><?php echo $text?></div>
<?php } ?>

  <div class="sort-block sort-block-top group normal-m">
    {sorter}
    {pager}
  </div>

{items}

<div class="sort-block sort-block-bottom group normal-m">
  {pager}
</div>

<?php if( ($text = $this->getBottomText()) && $this->isFirstPage() ) { ?>
  <div class="text-container normal-m"><?php echo $text?></div>
<?php } ?>

<script language="JavaScript">

  document.addEventListener('DOMContentLoaded', function() {
    $(function() {

      $('body').on('updateContent', function(e) {
        $('#gift-product-list-popup').show();
      });

      $('body').on('click', '.js-gift-ajax-link', function(e) {
        e.preventDefault();
        var ajaxUrl = $(this).attr('href').length > 0 && $(this).attr('href') != '#' ? $(this).attr('href') : $(this).data('ajax-url');
        var data = {};
        $.post(ajaxUrl, data, function(response) {
          $.mouseLoader(true);
          var content = $('<div></div>').append(response);
            var element = $('#gift-product-list-popup').html('<div></div>');
            element.children().replaceWith(content.find('.gift-popup').html());
            $('body').trigger('updateContent');
            $.mouseLoader(false);
        }, 'html');
      });
    });
  });
</script>
<div class="gift-popup popup" id="gift-product-list-popup"></div>
