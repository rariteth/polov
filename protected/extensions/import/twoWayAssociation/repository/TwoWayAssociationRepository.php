<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\import\twoWayAssociation\repository;

use Yii, DaoCommon;

Yii::import('share.components.dao.DaoCommon');

class TwoWayAssociationRepository
{
  private $dao;

  public function __construct()
  {
    $this->dao = new DaoCommon('{{product_common_association}}');
  }

  /**
   * @param array $primaryKeyList
   * @param $associationGroup
   */
  public function associateList(array $primaryKeyList, $associationGroup)
  {
    if( count($primaryKeyList) <= 1 )
      return;

    $tag = $this->findOrCreateTag($primaryKeyList, $associationGroup);
    $this->createItems($primaryKeyList, $tag, $associationGroup);
  }

  /**
   * @param integer $parentPk - id инициатора привязки
   * @param integer $childPk - id с которым связывем
   * @param string $associationGroup - группа связей
   */
  public function associate($parentPk, $childPk, $associationGroup)
  {
    $tag = $this->findOrCreateTag([$parentPk, $childPk], $associationGroup);

    $this->createItem($childPk, $tag, $associationGroup);
  }

  /**
   * @param integer $parentPk - id инициатора привязки
   * @param integer $childPk - id с которым связывем
   * @param string $associationGroup - группа связей
   */
  public function dissociate($parentPk, $childPk, $associationGroup)
  {
    $tag = $this->findOrCreateTag([$parentPk, $childPk], $associationGroup);

    $this->clearItem($childPk, $tag, $associationGroup);

    if( count($this->dao->getAll(['tag' => $tag, 'association_group' => $associationGroup])) == 1 )
    {
      $this->clearItem($parentPk, $tag, $associationGroup);
    }
  }

  private function findOrCreateTag($primaryKeyList, $associationGroup)
  {
    $tag = $this->findTag($primaryKeyList, $associationGroup);
    if( !$tag )
      $tag = $this->createTag(reset($primaryKeyList), $associationGroup);

    return $tag;
  }

  private function createTag($primaryKey, $associationGroup)
  {
    while($tag = md5(microtime()))
    {
      if( !$this->findTag($primaryKey, $associationGroup) )
        break;
    }

    $this->createItem($primaryKey, $tag, $associationGroup);

    return $tag;
  }

  /**
   * @param array | int $pk
   * @param $associationGroup
   *
   * @return null
   */
  private function findTag($pk, $associationGroup)
  {
    if( $record = $this->dao->getOne(['pk' => $pk, 'association_group' => $associationGroup]) )
      return $record['tag'];

    return null;
  }

  private function createItem($pk, $tag, $associationGroup)
  {
    if( $this->findTag($pk, $associationGroup) == $tag )
      return;

    if( $this->dao->getOne(['pk' => $pk, 'tag' => $tag, 'association_group' => $associationGroup]) )
      return;

    $this->dao->insert([
      'pk' => $pk,
      'tag' => $tag,
      'association_group' => $associationGroup
    ]);
  }

  private function createItems($primaryKeyList, $tag, $associationGroup)
  {
    $inserter = $this->dao->createInsertor(500, \ManyRecordInserter::INSERT_IGNORE_INTO_MODE);
    $inserter->setAttributesList(array_map(function ($pk) use($tag, $associationGroup) {
      return [
        'pk' => $pk,
        'tag' => $tag,
        'association_group' => $associationGroup
      ];
    }, $primaryKeyList));

    $inserter->save(true);
  }

  private function clearItem($pk, $tag, $associationGroup)
  {
    $this->dao->delete(['pk' => $pk, 'tag' => $tag, 'association_group' => $associationGroup]);
  }
}