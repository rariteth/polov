<?php

namespace argilla\catalog\yml\repository;

use CActiveDataProvider;
use CComponent;
use argilla\catalog\yml\activeRecord\Offer;
use CDataProviderIterator;
use CDbCriteria;

/**
 * Class YmlRepository
 * @package argilla\catalog\yml\repository
 *
 * @property CDbCriteria|array $criteria
 */
class YmlRepository extends CComponent implements YmlRepositoryOffersInterface
{
  public $_criteria = [
    'condition' => 't.visible = 1 and t.dump > 0 and t.price > 0',
    'with' => [

      'product' => [
        'condition' => 'product.visible = 1 and product.dump > 0',
      ],

      'product.partition',
      'product.section',
      'product.type',
      'product.image',

    ],
  ];

  /**
   * @return Offer[] | CDataProviderIterator
   */
  public function getOffers()
  {
    $criteria = $this->criteria;
    $dataProvider = new CActiveDataProvider(Offer::class, [
      'criteria' => $criteria,
    ]);

    return new CDataProviderIterator($dataProvider);
  }

  public function setCriteria($criteria)
  {
    $this->_criteria = $criteria;
    return $this;
  }

  public function getCriteria()
  {
    if (!($this->_criteria instanceof CDbCriteria)) {
      $this->_criteria = new CDbCriteria($this->_criteria);
    }
    return $this->_criteria;
  }
}

