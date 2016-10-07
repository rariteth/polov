<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class CommentExport extends AbstractCackleExport
{
  /**
   * @param CackleComment $model
   */
  protected function setData($model)
  {
    $data = [
      'id' => $model->id,
      'msg' => $this->clearContent($model->comment),
      //'parent' => '',
      //'media' => '',
      'ip' => $model->ip,
      'status' => $model->status,
      'created' => $this->getConvertedTime($model->date),
    ];

    $this->setUser($model, $data);
    $this->data[$model->channel]['comments'][] = $data;
  }

  protected function exportChannel($channelData)
  {
    $this->api->exportComments(CJSON::encode($channelData));
  }
}