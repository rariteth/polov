<?php
namespace argilla\modules\viewCounter;

use argilla\core\traits\Singleton;

/**
 * Class ViewedPage
 * @method static self getInstance()
 */
class ViewedPage
{
  use Singleton;

  protected $sessionKey = 's_queue';

  public function rememberAndGet(\CActiveRecord $model, $maxSize, $key = 'default'): array
  {
    $data = $this->getData(get_class($model), $key);
    $this->rememberModel($model, $maxSize, $key);
    return $data;
  }

  public function rememberModel(\CActiveRecord $model, $maxSize, $key = 'default')
  {
    $this->toQueue($key.get_class($model), $model->getPrimaryKey(), $maxSize);
  }

  public function getData(string $modelName, $key): array
  {
    return array_reverse($this->getQueue($key.$modelName));
  }

  protected function getQueue($key)
  {
    return $queue = \Yii::app()->session->get($this->sessionKey.'@'.$key, []);
  }

  protected function toQueue($key, $data, $length, $unique = true)
  {
    $queue = $this->getQueue($key);

    if( $unique && array_search($data, $queue) !== false )
      return;

    if( count($queue) >= $length)
    {
      array_shift($queue);
    }

    array_push($queue, $data);

    \Yii::app()->session[$this->sessionKey.'@'.$key] = $queue;
  }

}