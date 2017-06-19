<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
class CackleCommentWidget extends CackleWidget
{
  protected function getWidgetOptions()
  {
    $options = [
      'id' => $this->siteId,
      'widget' => 'Comment',
      'channel' => $this->getChannel(),
      'container' => $this->getContainer(),
    ];

    if( !empty($this->ssoAuth) )
    {
      $options['ssoAuth'] = $this->ssoAuth;
      $options['ssoProvider'] = [
        'name' => 'Вход через сайт'.Yii::app()->params->project,
        'url' => Yii::app()->createUrl('user/login', array('light' => 'true')),
        'logo' => '/i/logo.png ',
      ];
    }

    return $options;
  }

  protected function getContent()
  {
    /**
     * @var CackleComment[] $comments
     */
    if( $comments = CackleComment::model()->getCommentByChannel($this->getChannel()) )
    {
      $items = array();
      foreach($comments as $comment)
      {
        $items[] = strtr($this->getTemplate('comment'), array(
          '{id}' => $comment->id,
          '{comment}' => $comment->comment,
          '{name}' => $comment->author,
          '{avatar}' => !empty($comment->avatar) ? strtr($this->getTemplate('comment_avatar'), array('{image}' => $comment->avatar)) : '',
          //'{dateRaw}' => $comment->date,
          '{date}' => $this->getDate($comment),
          '{rating}' => $comment->rating
        ));
      }

      return strtr($this->getTemplate('comments'), array(
        '{items}' => implode('', $items),
        '{comments_amount}' => count($comments).' '.Utils::plural(count($comments), 'комментарий,комментария,комментариев')
      ));
    }

    return '';
  }
}