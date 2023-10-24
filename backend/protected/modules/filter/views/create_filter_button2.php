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
    $url = "/filter/filter/exportParams";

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
            var filterData = $('iframe').contents().find('.filters input:checked');
            //console.log(filterData);
            var descriptionArray = [];
            var descriptionAllArray = [];
            $.each($('iframe').contents().find('.filters .filter-container div'), function() {
            
              var element = $(this).find('input:checked');
              var label = $(this).find('label').text();
              
              descriptionAllArray.push(label);

              if( element.length == 0) return;

              descriptionArray.push(label);
            });
            
            var description = descriptionArray.length > 0 ? descriptionArray.join(', ') : 'Все: '+descriptionAllArray.join(', ');
            
            filterData = filterData.length==0 ?$('iframe').contents().find('.filters input').prop('checked',true):filterData;
            console.log(filterData);
           $.post(createUrl, {
              'BFilterModel[query]': filterData.serialize(),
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