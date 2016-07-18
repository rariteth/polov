<div class="popup" id="add-through-popup">
  <a href="" class="popup-close js-popup-close"></a>
  Выберите размер:
  <div class="add-through-popup-block"></div>
</div>

<?php $this->basket->addAfterAjaxScript(new CJavaScriptExpression("
  if( action == 'add') {
    $.overlayLoader(false);
  }
"));?>