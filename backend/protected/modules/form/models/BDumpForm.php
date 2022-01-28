<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2020 Shogo
 * @license http://argilla.ru/LICENSE
 *
 * @method static BQuestionForm model(string $class = __CLASS__)
 *
 * @property string $id
 * @property string $name
 * @property string $phone
 * @property string $email
 * @property string $question
 * @property string $date
 * @property integer $viewed
 * @property string $url
 * @property string $category
 */
class BDumpForm extends BActiveRecord
{
  private $productInfo;
  
  public function behaviors()
  {
    return array(
      'deliveryDateFilterBehavior' => array(
        'class' => 'DateFilterBehavior',
        'attribute' => 'date',
      ),
      'deliveryDateFilterBehavior' => array(
        'class' => 'DateFilterBehavior',
        'attribute' => 'delivery_date',
      ),
    );
  }

  public function defaultScope()
  {
    return [
      'order' => 'date DESC'
    ];
  }


  public function rules()
  {
    return array(
      array('name, phone, email', 'required'),
      array('viewed, count', 'numerical', 'integerOnly' => true),
      array('name, phone, email, url', 'length', 'max' => 255),
      array('email', 'email'),
      array('question, category, delivery_date', 'safe'),
      array('id, name, phone, email, question, date, viewed, url', 'safe', 'on' => 'search'),
    );
  }

  public function attributeLabels()
  {
    return CMap::mergeArray(parent::attributeLabels(), array(
      'question' => 'Вопрос',
      'date' => 'Создано',
      'viewed' => 'Просмотрено',
      'url' => 'Отправлено со страницы',
      'category' => 'Нужно',
      'count' => 'Необходимое количество',
      'delivery_date' => 'Срок поставки',
      'productInfo' => 'Товар',
      'date_from' => 'Срок поставки c...',
      'date_to' => 'по...',
      'name' => 'Имя',
    ));
  }

  /**
  * @param CDbCriteria $criteria
  *
  * @return CDbCriteria
  */
  protected function getSearchCriteria(CDbCriteria $criteria)
  {
    $criteria->compare('id', $this->id, true);
    $criteria->compare('name', $this->name, true);
    $criteria->compare('phone', $this->phone, true);
    $criteria->compare('email', $this->email, true);
    $criteria->compare('question', $this->question, true);
    $criteria->compare('date', $this->date, true);
    $criteria->compare('viewed', $this->viewed);
    $criteria->compare('url', $this->url, true);
    $criteria->compare('category', $this->category, true);
    $criteria->compare('count', $this->count);

    return $criteria;
  }
  
  public function getProductUrl()
  {
    $product = BProduct::model()->findByPk($this->product_id);
    
    return $product ? $product->getFrontendUrl() : '';
  }
  
  public function getProductInfo($url = true)
  {
    $product = BProduct::model()->findByPk($this->product_id);
    
    return ($product && $url) ? '<a target="_blanck" href="'.$product->getFrontendUrl().'">'.$product->name.'</a>' : ($product && !$url ? $product->name : '-');
  }
  
}