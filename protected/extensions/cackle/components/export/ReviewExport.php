<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class ReviewExport extends AbstractCackleExport
{
  /**
   * @param CackleReview $model
   */
  protected function setData($model)
  {
    $data = [
      'id' => $model->id,
      'star' => $model->stars,
      'pros' => $model->dignity,
      'cons' => $model->lack,
      'comment' => $model->comment,
      'recom' => $model->recommended ? 'true' : 'false',
      'up' => $model->like,
      'down' => $model->dislike,
      'ip' => $model->ip,
      'status' => $model->status,
      'created' => $this->getConvertedTime($model->date),
    ];

    $this->setUser($model, $data);
    $this->data[$model->channel]['reviews'][] = $data;
  }

  protected function exportChannel($channelData)
  {
    $this->api->exportReviews(CJSON::encode($channelData));
  }
}