<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class Contractor
{
  public $role = 'Покупатель';

  public $name;

  public $email;

  public $phone;

  public $address;

  protected $id;

  protected $operatorId;

  public function __construct($data)
  {
    $this->id = $data['user_id'];
    $this->operatorId = $data['operator_id'];
    $this->name = $data['name'];
    $this->fullName = $data['name'];
    $this->email = $data['email'];
    $this->phone = ViewHelper::getClearPhone($data['phone'], 8);
    $this->address = $data['address'];
  }

  public function getId()
  {
    //return '1#admin#Отдел Тест';

    if( !empty($this->id) )
      return $this->id;

    if( !empty($this->email) )
      return $this->email;

    $phone = PriceHelper::clear($this->phone);
    if( !empty($phone) )
      return $phone;

    return $this->fullName;
  }

  public function getOperatorId()
  {
    return $this->operatorId;
  }
}