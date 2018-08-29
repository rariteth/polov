<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.components.dao.DaoParameter');
Yii::import('frontend.share.components.CurrentTransaction');
/**
 * Class ParamManager
 */
class ParamManager
{
  const TYPE_TEXT = 'text';

  /**
   * @var DaoParameter
   */
  protected $dao;

  /**
   * @var CurrentTransaction
   */
  protected $transaction;

  public function __construct()
  {
    $this->dao = new DaoParameter();
    $this->transaction = new CurrentTransaction();
  }

  public function changeType($paramNameId, $newType)
  {
    $paramName = $this->getParamNameById($paramNameId);

    if( $paramName['parent'] <= 1 )
      throw new RuntimeException('Ошибка. paramNameId не может быт id группы '.$paramNameId);

    $oldType = $paramName['type'];

    //throw new RuntimeException('Ошибка. Не допустимый тип '.$newType);

    if( $oldType == $newType )
      throw new RuntimeException('Ошибка. Параметр уже типа '.$newType);

    if( $newType == self::TYPE_TEXT )
    {
      $this->changeToText($paramName);
    }

    //todo: Метод не закончен
  }

  /**
   * Удаляет все варианты не привязанные к продуктам
   */
  public function removeVariantsWithoutAssignment()
  {
    $this->transaction->beginTransaction();

    $idList = Yii::app()->db->createCommand()
      ->select('v.id')
      ->from(DaoParameter::VARIANT_TABLE.' AS v')
      ->leftJoin(DaoParameter::PARAMETER_TABLE.' AS p', 'v.id = p.variant_id')
      ->where('p.id IS NULL')->queryColumn();

    if( !empty($idList) )
      $this->dao->deleteVariants(['id' => $idList]);

    $this->transaction->commitTransaction();
  }

  public function removeEmptyCheckBox()
  {
    $idList = Yii::app()->db->createCommand()
      ->select('id')
      ->from(DaoParameter::PARAMETER_TABLE)
      ->where('variant_id IS NULL AND `value` IS NULL 
                  AND param_id IN ( SELECT id FROM  `'.DaoParameter::PARAMETER_NAME_TABLE.'` WHERE  `type` =  "checkbox")')->queryColumn();

    if( !empty($idList) )
    {
      $this->dao->deleteParameters(['id' => $idList]);
    }

    return count($idList);
  }

  protected function changeToText($paramNameId)
  {
    $variants = $this->getParamVariants($paramNameId);
  }

  protected function getParamNameById($paramNameId)
  {
    if( !($paramName = $this->dao->getParameterNameByAttributes(['id' => $paramNameId])) )
      throw new RuntimeException('Не удалось найти парметр с  id = '.$paramNameId);

    return $paramName;
  }

  protected function getParamVariants($paramNameId)
  {
    return $this->dao->getVariantsByAttributes(['id' => $paramNameId]);
  }
}