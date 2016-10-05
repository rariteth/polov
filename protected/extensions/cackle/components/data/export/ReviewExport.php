<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class ReviewExport
{
  protected $data;

  public function addReview(CackleReview $review)
  {
    $this->setChanel($review);
    $this->setReview($review);
  }

  public function getJson()
  {
    $data = [];

    foreach($this->data as $item)
      $data[] = CJSON::encode($item);

    return implode(', ', $data);
  }

  protected function setChanel(CackleReview $review)
  {
    if( isset($this->data[$review->channel]) )
      return;

    $this->data[$review->channel] = [
      'chan' => $review->channel,
      'url' => $review->url,
      'title' => '',
    ];
  }

  protected function setReview(CackleReview $review)
  {
    $time = round(DateTime::createFromFormat('Y-m-d H:i:s', $review->date)->getTimestamp() * 1000);

    $data = [
      'id' => $review->id,
      'star' => $review->stars,
      'pros' => $review->dignity,
      'cons' => $review->lack,
      'comment' => $review->comment,
      'recom' => $review->recommended ? 'true' : 'false',
      'up' => $review->like,
      'down' => $review->dislike,
      'ip' => $review->ip,
      'status' => $review->status,
      'created' => $time,
    ];

    $this->setUser($review, $data);
    $this->data[$review->channel]['reviews'][] = $data;
  }

  protected function setUser(CackleReview $review, &$reviewData)
  {
    if( isset($review->userId) ) // Зарегистринованный пользователь (на будующее)
    {
      $reviewData['user'] = [
        'id' => '',
        'name' => $review->author,
        'email' => $review->email,
        'avatar' => $review->avatar
      ];
    }
    else
    {
      $reviewData['name'] = $review->author;
      $reviewData['email'] = $review->email;
    }
  }

  protected function clearTemporaryData()
  {
    $this->data = array_values($this->data);
  }
}