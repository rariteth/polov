<?php

namespace argilla\modules\project\components;

use argilla\modules\project\models\Project;
use CDbCriteria;
use ProductSection;

class ProjectService
{
  protected $dao;

  public function __construct()
  {
    $this->dao = new \DaoCommon(Project::table());
  }

  /**
   * @return ProductSection[]
   */
  public function getSections(): array
  {
    if( !($idListVisibleProducts = $this->getIdListVisibleProjects()) )
      return [];

    $idListSectionsWithAmount = $this->getIdListSectionsWithAmount($idListVisibleProducts);
    $sections = ProductSection::model()->findAllByPk(array_keys($idListSectionsWithAmount));

    array_walk($sections, function (ProductSection $section) use($idListSectionsWithAmount) {
      $section->setPropertyValue('amount', $idListSectionsWithAmount[$section->id]);
    });

    return $sections;
  }

  public function getProjectsDataProvider(string $sectionId = null): \FActiveDataProvider
  {
    $criteria = new CDbCriteria();
    $criteria->order = 'date DESC, IF(position = 0, 1, 0), position, id DESC';
    if($sectionId)
    {
      if($productIdList = $this->getIdListProductsBySectionId($sectionId))
        $criteria->addInCondition('id', $productIdList);
      else
        $criteria->condition = 0;
    }

    $dataProvider = new \FActiveDataProvider(Project::class);
    $dataProvider->setCriteria($criteria);

    return $dataProvider;
  }
  
  public function getProjectsCountItems(string $sectionId = null): int
  {
    $dataProvider = $this->getProjectsDataProvider($sectionId);
    
    return $dataProvider->getTotalItemCount();
  }
  
  public function getRelatedProjects(Project $project)
  {
    $nextCriteria = new CDbCriteria();
    $nextCriteria->addCondition('id != '.intval($project->id));
    //$nextCriteria->compare('section_id', $project->section_id);
    $nextCriteria->limit = 4;

    $previousCriteria = clone $nextCriteria;
    $nextCriteria->addCondition("date >= '{$project->date}'");
    $nextCriteria->order = 'date ASC, IF(position = 0, 1, 0), position ASC, id ASC';

    $previousCriteria->addCondition("date <= '{$project->date}'");
    $previousCriteria->order = 'date DESC, IF(position = 0, 1, 0), position DESC, id DESC';

    $next = Project::model()->visible()->findAll($nextCriteria);

    if( count($next) < 4)
    {
      $previousCriteria->addNotInCondition('id', \CHtml::listData($next, 'id', 'id'));
      $previousCriteria->limit = $previousCriteria->limit - count($next);
      $previous = array_reverse(Project::model()->visible()->findAll($previousCriteria));
      $next = array_merge($previous, $next);
    }

    return array_reverse($next);
  }
  protected function getIdListVisibleProjects(): array
  {
    $criteria = new CDbCriteria();
    $criteria->compare('visible', 1);
    $criteria->select = 'id';

    $data = $this->dao->getAllCriteria($criteria);

    return array_map(function ($item){
      return $item['id'];
    }, $data);
  }

  protected function getIdListSectionsWithAmount($idListVisibleProducts): array
  {
    $criteria = new CDbCriteria();
    $criteria->select = 'dst_id, count(dst_id) as amount';
    $criteria->distinct = true;
    $criteria->addColumnCondition([
      'src_frontend' => Project::class,
      'dst_frontend' => ProductSection::class,
    ]);
    $criteria->addInCondition('src_id', $idListVisibleProducts);

    $criteria->group = 'dst_id';

    $dao = new \DaoAssociation();
    $data = $dao->getAssociationsByCriteria($criteria);
    $sectionIdListWithAmount = \CHtml::listData($data, 'dst_id', 'amount');

    return $sectionIdListWithAmount;
  }

  protected function getIdListProductsBySectionId($sectionId): array
  {
    $criteria = new CDbCriteria();
    $criteria->select = 'src_id';
    $criteria->distinct = true;
    $criteria->addColumnCondition([
      'dst_id' => $sectionId,
      'src_frontend' => Project::class,
      'dst_frontend' => ProductSection::class,
    ]);

    $dao = new \DaoAssociation();
    $data = $dao->getAssociationsByCriteria($criteria);

    return array_map(function ($item) {
      return $item['src_id'];
    }, $data);
  }
}