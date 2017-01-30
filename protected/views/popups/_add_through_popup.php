<div class="popup sizes-popup" id="add-through-popup">
  <a href="" class="popup--close js-popup-close"></a>
  Выберите размер:
  <div class="add-through-popup-block product-card--sizes"></div>
</div>

<?php $this->basket->ui->addAfterAjaxScript(new CJavaScriptExpression("
  if( action == 'add') {
    $.overlayLoader(false);
  }
"));?>