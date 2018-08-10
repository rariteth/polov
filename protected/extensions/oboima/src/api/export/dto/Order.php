<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace oboima\api\export\dto;

class Order
{
  public $name;
  public $region;
  public $ip_region;
  public $client_ip;
  public $email;
  public $phone;
  public $city;
  public $delivery;
  public $comments;
  /** @var double */
  public $total;
  public $delivery_code;
  public $manager_id;

  public $items = [];
  public $invite_code = '';
  public $customer_guid = '';
}