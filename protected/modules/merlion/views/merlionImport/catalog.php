<?php
/**
 * @var BActiveForm $form
 * @var ArrayObject[] $tree
 * @var CModel $model
 */
?>
<?php Yii::app()->breadcrumbs->show(); ?>

<?php
$form = $this->beginWidget('BActiveForm', array('id' => 'merlionCatalog', 'action' => $url));
?>

<?php $this->renderPartial('_form_buttons'); ?>
<?php echo $form->renderRequire(); ?>

  <div class="import-filters">
    <div class="import-radio-group">
      <label>
        <input type="radio" name="import-visible-items" value="0" checked>
        все категории
      </label>
      <label>
        <input type="radio" name="import-visible-items" value="1">
        загружены на сайт
      </label>
      <label>
        <input type="radio" name="import-visible-items" value="2">
        не загружены на сайт
      </label>
    </div>
    <div class="import-buttons-group">
      <button class="btn btn-primary btn-flat btn js-check-visible-import">Выбрать все</button>
      <button class="btn btn-primary btn-flat btn js-uncheck-visible-import">Снять все</button>
    </div>
    <div class="import-buttons-group">
      <button class="btn btn-primary btn-flat btn js-expand-import">Развернуть все</button>
      <button class="btn btn-primary btn-flat btn js-collapse-import">Свернуть все</button>
    </div>
  </div>
  <div class="import-search">
    <label for="import-search">Поиск</label>
    <input type="search" class="form-control input-sm js-import-search" id="import-search">
  </div>

  <table class="detail-view table table-striped table-bordered import-table js-import-table">
    <tbody>
    <?php echo $form->inputRow('checkboxTree', $model, 'Каталог Мерлион', $tree, []); ?>
    </tbody>
  </table>

  <script>
    $('.js-import-table input[type="checkbox"]').on('change', function() {
      setSubmitState();
    });

    setSubmitState();
    loadExpanded();

    function setSubmitState() {
      if ($('.js-import-table input[type="checkbox"]:checked').length) {
        $('.js-import-table').parent().find('.btn[type="submit"]').removeClass('disabled');
      } else {
        $('.js-import-table').parent().find('.btn[type="submit"]').addClass('disabled');
      }
    }

    var visibleOption = localStorage.getItem('BACKEND_MERLION_IMPORT_VISIBLE');
    if (visibleOption) {
      $('input[name="import-visible-items"][value="' + visibleOption + '"]').prop('checked', true);
    }
    $('input[name="import-visible-items"]').on('change', function() {
      var value = $('input[name="import-visible-items"]:checked').val();
      localStorage.setItem('BACKEND_MERLION_IMPORT_VISIBLE', value);
      if (value == 0) {
        $('.js-import-table .checkboxes-tree .spoiler').show();
      } else if (value == 1) {
        $('.js-import-table .checkboxes-tree .spoiler').hide();
        $('.field-merlion').parents('.spoiler').show();
      } else {
        $('.js-import-table .checkboxes-tree .spoiler').show();
        $('.field-merlion').closest('.spoiler').hide();
        $('.field-merlion').each(function() {
          if ($(this).closest('.spoiler').siblings().find('> div:not(.field-merlion)').length < 1) {
            $(this).closest('.spoiler').parent().closest('.spoiler').hide();
          }
        });
      }
    }).trigger('change');

    $('.js-check-visible-import').click(function(e) {
      e.preventDefault();
      $('.js-import-table input[type="checkbox"]:visible').parents('.spoiler').find('input[type="checkbox"]').prop('checked', true).change();
    });

    $('.js-uncheck-visible-import').click(function(e) {
      e.preventDefault();
      $('.js-import-table input[type="checkbox"]:visible').parents('.spoiler').find('input[type="checkbox"]').prop('checked', false).change();
    });

    $('.js-expand-import').click(function(e) {
      e.preventDefault();
      $('.js-import-table .spoiler').addClass('expanded');
      saveExpanded();
    });

    $('.js-collapse-import').click(function(e) {
      e.preventDefault();
      $('.js-import-table .spoiler').removeClass('expanded');
      saveExpanded();
    });

    $('.js-import-search').on('keyup paste change input', function() {
      var searchString = $(this).val();
      if (searchString.length > 2) {
        $('.js-import-table .spoiler').addClass('filtered');
        $('.js-import-table label').each(function() {
          var $this = $(this);
          if ($this.text().indexOf(searchString) != -1) {
            $this.parents('.spoiler').removeClass('filtered').addClass('expanded');
          }
        });
      } else {
        $('.js-import-table .spoiler').removeClass('filtered');
      }
    });

    $('.checkboxes-tree .spoiler-anchor').click(function() {
      setTimeout(function() {
        saveExpanded();
      }, 200);
    });

    function saveExpanded() {
      var expandedItems = [];
      $('.checkboxes-tree .spoiler.expanded').each(function() {
        expandedItems.push($(this).data('id'));
      });
      localStorage.setItem('MERLION_EXPANDED_ITEMS', JSON.stringify(expandedItems));
    }

    function loadExpanded() {
      var expandedItems = JSON.parse(localStorage.getItem('MERLION_EXPANDED_ITEMS')) || [];
      if (expandedItems.length) {
        expandedItems.forEach(function(id) {
          $('.checkboxes-tree .spoiler[data-id="' + id + '"]').addClass('expanded');
        })
      }
    }
  </script>

<?php $this->renderPartial('_form_buttons'); ?>
<?php $this->endWidget(); ?>
