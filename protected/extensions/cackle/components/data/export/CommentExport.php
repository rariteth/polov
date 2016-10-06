<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class CommentExport
{
  protected $data;

  public function addComment(CackleComment $comment)
  {
    $this->setChanel($comment);
    $this->setComment($comment);
  }

  public function getJson()
  {
    $data = [];

    foreach($this->data as $item)
      $data[] = CJSON::encode($item);

    return implode(', ', $data);
  }

  protected function setChanel(CackleComment $review)
  {
    if( isset($this->data[$review->channel]) )
      return;

    $this->data[$review->channel] = [
      'chan' => $review->channel,
      'url' => $review->url,
      'title' => '',
    ];
  }

  protected function setComment(CackleComment $comment)
  {
    $time = round(DateTime::createFromFormat('Y-m-d H:i:s', $comment->date)->getTimestamp() * 1000);

    $data = [
      'id' => $comment->id,
      'msg' => $comment->comment,
      //'parent' => '',
      //'media' => '',
      'ip' => $comment->ip,
      'status' => $comment->status,
      'created' => $time,
    ];

    $this->setUser($comment, $data);
    $this->data[$comment->channel]['comments'][] = $data;
  }

  protected function setUser(CackleComment $comment, &$reviewData)
  {
    if( isset($comment->userId) ) // Зарегистринованный пользователь (на будующее)
    {
      $reviewData['user'] = [
        'id' => '',
        'name' => $comment->author,
        'email' => $comment->email,
        'avatar' => $comment->avatar
      ];
    }
    else
    {
      $reviewData['name'] = $comment->author;
      $reviewData['email'] = $comment->email;
    }
  }
}