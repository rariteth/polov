<?php
/**
 * @var BController $this
 * @var FilterModel $model
 * @var BGridView $grid
 */
?>

<div class="pull-right">
  <?php
    $modelName = Arr::get($grid->skin, 'destination', 'BProduct');
    $url = $modelName == 'BProduct' ?  "/product/product/index" : "/product/product/indexReverse";


    $this->widget('BAssignerButton', [
      'label' => 'Создать',
      'assignerOptions' => [
        'iframeUrl' => $this->createUrl($url, ['popup' => true, 'noChangeId' => true]),
        'updateGridId' => $grid->id,
        'addButton' => false,
        'buttons' => [[
          'text' => 'Создать',
          'cssClass' => 'btn btn-primary btn-flat',
          'onClick' => new CJavaScriptExpression("function(){
            var createUrl = '".$this->createUrl("/filter/filter/create")."';
            var filterData = $('iframe').contents().find('.filters select, .filters input').serialize();
            
            var descriptionArray = [];
            $.each($('iframe').contents().find('.filters .filter-container div'), function() {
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
              'BFilterModel[destination]': '".$modelName."',
              'BFilterModel[source_id]': '{$model->id}',
              'BFilterModel[source]': '".addslashes(get_class($model))."',
              'BFilterModel[description]': description
            });
          }"),
          'close' => true,
          'updateGrid' => true
        ]]
      ],
      'type' => 'primary',
      'popupDepended' => false,
    ]);
  ?>
</div>