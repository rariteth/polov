<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.commands
 */
Yii::import('backend.components.*');
Yii::import('backend.components.db.*');
Yii::import('backend.components.interfaces.*');
Yii::import('backend.modules.product.models.*');
Yii::import('backend.models.behaviors.*');
Yii::import('frontend.share.behaviors.*');
Yii::import('frontend.share.helpers.*');
Yii::import('frontend.share.formatters.*');
Yii::import('frontend.share.validators.*');
Yii::import('frontend.extensions.upload.components.*');
Yii::import('frontend.share.validators.*');

Yii::import('backend.modules.product.components.facet.FacetIndexer');
Yii::import('frontend.commands.components.*');
Yii::import('frontend.share.helpers.WineHelper');
Yii::import('frontend.share.components.dao.DaoParameter');

/**
 * Class SearchIndexerCommand
 * Комана для индексирования полнотекстового поиска
 */
class SearchIndexerCommand extends LoggingCommand
{
  /**
   * @var CDbCommandBuilder
   */
  private $builder;

  /**
   * @var DaoParameter
   */
  private $daoParameter;

  public function init()
  {
    parent::init();

    $this->builder = new CDbCommandBuilder(Yii::app()->db->getSchema());
    $this->logger->startTimer(get_class($this));
    $this->daoParameter = new DaoParameter();
  }

  public function actionRefresh()
  {
    $this->logger->log('Начало индексации поиска');
    $this->index();
    $this->logger->log('Индексеция фильтров завершена', true, true);
  }

  protected function index()
  {
    Yii::app()->db->beginTransaction();
    $this->delete();
    $this->insert();
    Yii::app()->db->currentTransaction->commit();
  }

  protected function delete()
  {
    $this->builder->createSqlCommand("DELETE FROM {{fulltext_search}} WHERE 1")->execute();
  }

  protected function insert()
  {
    $criteria = new CDbCriteria();
    $criteria->compare('t.key', WineHelper::SUGAR_PARAMETER_KEY);
    $sugarParams = $this->daoParameter->getParametersNameByCriteria($criteria, false, 'id');

    /**
     * Для корректного создания индекса нужно установить переменные в mysql
     * innodb_ft_min_token_size=2 - innodb
     * ft_min_word_len=2 - myisam
     * и перестроить индекс
     * REPAIR TABLE <TableName> QUICK;
     */

    $selectAttributeString = 'p.name, p.alt_name, p.articul, p.sync_id, p.id, t.name, c.name, country.name, volume.name';
    /*    if( !empty($sugarParams) )
          $selectAttributeString .= ', variant.name';*/

    $sql = "INSERT INTO {{fulltext_search}} SELECT DISTINCT a.id, p.id, CAST(LOWER(CONCAT_WS(' ', ".$selectAttributeString.")) AS CHAR) AS name  FROM {{product}} AS p
        JOIN {{product_assignment}} AS a ON p.id = a.product_id
        LEFT OUTER JOIN {{product_section}} AS s ON a.section_id = s.id
        LEFT OUTER JOIN {{product_category}} AS c ON a.category_id = c.id
        LEFT OUTER JOIN {{product_type}} AS t ON a.type_id = t.id
        LEFT OUTER JOIN {{product_country}} AS country ON a.country_id = country.id
        LEFT OUTER JOIN {{product_year}} AS year ON a.year_id = year.id
        LEFT OUTER JOIN {{product_volume}} AS volume ON p.volume_id = volume.id        
        ";

    /*    if( !empty($sugarParams) )
        {
          $sql .= ' LEFT OUTER JOIN {{product_param}} AS param ON param.product_id = p.id AND param.param_id IN ('.implode(', ', array_keys($sugarParams)).')';
          $sql .= ' LEFT OUTER JOIN {{product_param_variant}} AS variant ON variant.id = param.variant_id';
        }*/

    $command = $this->builder->createSqlCommand($sql);
    $command->execute();
  }
}