<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.components.ar
 */
Yii::import('frontend.share.components.SActiveRecord');
/**
 * Class FActiveRecord
 */
class FActiveRecord extends SActiveRecord
{
  public function attributeLabels()
  {
    return array(
      'name' => 'Имя',
      'content' => 'Сообщение',
    );
  }

  /**
   * @param $url
   * @param bool $throwException
   *
   * @return FActiveRecord
   * @throws CHttpException
   */
  public function findByUrl($url, $throwException = true)
  {
    $result = $this->findByAttributes(array('url' => $url));
    if( !$result && $throwException )
      throw new CHttpException(404, 'Страница не найдена');

    return $result;
  }
}