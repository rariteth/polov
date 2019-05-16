<?php

namespace backend\components\alert;

use Yii;

class AlertDashboardWidget implements \backend\dashboard\IDashboardWidget
{
  const ID = 'js-alert-counter';

  public static $typeClassList = [
    Alert::TYPE_WARNING => 'alert-warning',
    Alert::TYPE_DANGER => 'alert-danger',
    Alert::TYPE_INFO => 'alert-info',
    Alert::TYPE_ERROR => 'alert-danger',
    Alert::TYPE_SUCCESS => 'alert-success',
  ];

  /**
   * @var AlertRepository
   */
  private $repository;

  private $closeButtonClass = 'js-ajax-hide-alert';

  private $alertList;

  public function __construct()
  {
    $this->repository = new AlertRepository();
    $this->alertList = $this->repository->getListVisible();
  }

  public function render()
  {
    $content = $this->createList();

    echo $this->getTemplate($content);
  }

  public function isVisible()
  {
    return !empty($this->alertList);
  }

  private function createList()
  {
    $list = [];
    foreach($this->alertList as $alert)
    {
      $list[] = $this->getListItem($alert);
    }

    return implode("\n", $list);
  }

  private function getListItem(AlertDto $alert)
  {
    $this->registerScript();

    return ' <div class="alert '.self::$typeClassList[$alert->type].' alert-dismissible">
                <button type="button" class="close '.$this->closeButtonClass.'" data-id="'.$alert->id.'" data-dismiss="alert" aria-hidden="true">×</button>
                '.$alert->message.'<br/>
                '.$alert->details.'
              </div>';
  }

  private function getTemplate($content)
  {
    return '
          <div class="box box-default">
            <div class="box-header with-border">
              <i class="fa fa-warning"></i>

              <h3 class="box-title">Уведомления</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
            '.$content.'
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
       ';
  }

  private function registerScript()
  {
    $url = Yii::app()->createUrl('alert/hide');
    $counterId = self::ID;

    Yii::app()->clientScript->registerScript(__CLASS__, "
      $('body').on('click', '.{$this->closeButtonClass}', function() {
        var url = '{$url}' + '/' + $(this).data('id');
        $.get(url, {}, function(response) {
         $('#{$counterId}').replaceWith($('<div>'+response+'</div>').find('#{$counterId}'));
        });
      });
    ");
  }
}