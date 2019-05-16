<?php
namespace backend\components\alert;

use Yii, DaoCommon, CDbCriteria, DateTime;
Yii::import('share.components.dao.DaoCommon');

class AlertRepository
{
  /** @var DaoCommon  */
  private $dao;

  public function __construct()
  {
    $this->dao = new DaoCommon('{{dashboard_message}}');
  }

  public function addOrUpdate($type, $message, $details)
  {
    $data = [
      'type' => $type,
      'message' => $message,
      'details' => $details
    ];

    if( $record = $this->dao->getOne($data) )
    {
      $this->dao->insertOrUpdate(['id' => $record['id']], [
        'create_at' => date('Y-m-d H:i:s'),
        'visible' => 1
      ]);
    }
    else
    {
      $this->dao->insert($data);
    }
  }

  /**
   * @return AlertCounter
   */
  public function getCounter()
  {
    $records = $this->getListVisible();

    $counter = new AlertCounter();
    $counter->count = count($records);

    if( $counter->count )
      $counter->class = AlertDashboardWidget::$typeClassList[reset($records)->type];

    return $counter;
  }

  /**
   * @return AlertDto[]
   */
  public function getListVisible()
  {
    $criteria = new CDbCriteria();
    $criteria->condition = 'visible = 1';
    $criteria->order = 'create_at DESC';

    return array_map(function ($item) {
      $alert = new AlertDto();
      $alert->id = $item['id'];
      $alert->type = $item['type'];
      $alert->message = $item['message'];
      $alert->details = $item['details'];
      $alert->visible = $item['visible'];
      $alert->createAt = DateTime::createFromFormat('Y-m-d H:i:s', $item['create_at']);

      return $alert;
    }, $this->dao->getAllCriteria($criteria));
  }

  public function setInvisible($id)
  {
    $conditionAttribute = ['id' => $id];
    if( $this->dao->getOne($conditionAttribute) )
      $this->dao->insertOrUpdate($conditionAttribute, ['visible' => 0]);
  }
}