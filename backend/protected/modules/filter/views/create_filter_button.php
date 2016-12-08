<?php
/**
 * @var BController $this
 * @var BFilterModel $model
 * @var BGridView $grid
 */
?>

<div class="s-buttons s-buttons-top">
  <?php
    $this->widget('BAssignerButton', [
      'label' => 'Создать',
      'assignerOptions' => [
        'iframeUrl' => $this->createUrl("/product/product/index", ['popup' => true]),
        'updateGridId' => $grid->id,
        'addButton' => false,
        'buttons' => [[
          'text' => 'Создать',
          'cssClass' => 'btn btn-info mr5',
          'onClick' => new CJavaScriptExpression("function(){
            var createUrl = '".$this->createUrl("/filter/filter/create")."';
            var filterData = $('iframe').contents().find('.filters select, .filters input').serialize();
            
            var descriptionArray = [];
            $.each($('iframe').contents().find('.filters .filter-container'), function() {
              var element = $(this).find('input, select');
              var label = $(this).find('label').text();
              
              if( element.length == 0 )
                return;
              
              if( element.get(0).tagName.toLowerCase() == 'select' )
              {
                value = element.find('option[value=\'' + element.val() + '\']').text()
              }
              else
              {
                value = element.val();
              }
              
              if( value != '' )
                descriptionArray.push(label + ': ' + value);
            });
            
            var description = descriptionArray.length > 0 ? descriptionArray.join(', ') : 'все';
            
           $.post(createUrl, {
              'BFilterModel[query]': filterData,
              'BFilterModel[destination]': 'BProduct',
              'BFilterModel[source_id]': '{$model->id}',
              'BFilterModel[source]': '".get_class($model)."',
              'BFilterModel[description]': description
            });
          }"),
          'close' => true,
          'updateGrid' => true
        ]]
      ],
      'type' => 'info',
      'popupDepended' => false,
    ]);
  ?>
</div>