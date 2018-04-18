
<div class="pull-right">
  <div class="btn-group">
    <a class="btn dropdown-toggle btn-primary" data-toggle="dropdown" href="#">
      Действие
      <span class="caret"></span>
    </a>
    <ul class="dropdown-menu">
      <li><a href="#" class="js-action-visible">Включить вид</a></li>
      <li><a href="#" class="js-action-invisible">Выключить вид</a></li>
      <?php /*
    <li class="divider"></li>
    <li><a href="#" class="">Удалить</a></li>
     */?>
    </ul>
  </div>
</div>

<script language="JavaScript">
  document.addEventListener('DOMContentLoaded', function() {
    $('body').on('click', '.js-action-visible', function() {
      var gridId = $(this).closest('.grid-view').attr('id');
      var selectedIdList = window.getSelectedGridItemsId(gridId);

      $.post(location.href, {'operationAction' : 'visible', 'idList' : selectedIdList}, function(response) {
        location.reload();
      }).fail(function(xhr){ajaxUpdateError(xhr)});
    });

    $('body').on('click', '.js-action-invisible', function() {
      var gridId = $(this).closest('.grid-view').attr('id');
      var selectedIdList = window.getSelectedGridItemsId(gridId);

      $.post(location.href, {'operationAction' : 'invisible', 'idList' : selectedIdList}, function(response) {
        location.reload();
      }).fail(function(xhr){ajaxUpdateError(xhr)});
    });
  });
</script>