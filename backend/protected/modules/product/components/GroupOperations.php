<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
class GroupOperations
{
  private $daoProduct;

  public function __construct()
  {
    $this->daoProduct = new DaoProduct();
  }

  public function setVisible($idList)
  {
    $criteria = new CDbCriteria();
    $criteria->addInCondition('id', $idList);

    return $this->daoProduct->updateProductByCriteria(['visible' => 1], $criteria);
  }

  public function setInvisible($idList)
  {
    $criteria = new CDbCriteria();
    $criteria->addInCondition('id', $idList);

    return $this->daoProduct->updateProductByCriteria(['visible' => 0], $criteria);
  }
}