<?php
/**
 * @author Gennady Miroshnichenko <miroshnichenko@shogo.ru>
 * @date 30.08.2018 10:41
 * @project oboima-gm
 */

namespace oboima\model;

use Yii, Arr;

Yii::import('share.helpers.Arr');

/**
 * Class OboimaToken
 *
 * @property string $guid
 * @property string $date
 * @property string $customer_guid
 * @property string $order_guid
 * @property integer $status
 * @property string $date_used
 *
 */
class OboimaToken extends \SActiveRecord
{
    public function tableName()
    {
        return 'jos_ishop_tokens_1c';
    }

    /**
     * @param string $className
     * @return self
     */
    public static function model($className = __CLASS__)
    {
        $model = parent::model($className);
        $model->resetScope(false);
        return $model;
    }

    public function rules()
    {
        return [
            ['guid', 'unique'],
            ['guid', 'length', 'max' => 9],
            ['customer_guid, order_guid', 'length', 'max' => 255],
            ['status', 'default', 'value' => 1],
            ['status', 'numerical', 'integerOnly' => true],
            ['date, date_used', 'safe'],
        ];
    }

    public function getUrl($absolute = false)
    {
        $route = 'user/tokenLogin';
        $actionParams = ['token' => $this->guid];

        return $absolute ? \Yii::app()->createAbsoluteUrl($route, $actionParams) : \Yii::app()->createUrl($route, $actionParams);
    }

    /**
     * @param $guid
     * @return $this
     */
    public function whereToken($guid)
    {
        $alias = $this->tableAlias;
        $criteria = $this->getDbCriteria();
        $criteria->compare("{$alias}.guid", $guid);

        return $this;
    }

    /**
     * @param $guid
     * @return $this
     */
    public function whereOrder($guid)
    {
        $alias = $this->tableAlias;
        $criteria = $this->getDbCriteria();
        $criteria->compare("{$alias}.order_guid", $guid);

        return $this;
    }

    /**
     * @param $guid
     * @return $this
     */
    public function whereCustomer($guid)
    {
        $alias = $this->tableAlias;
        $criteria = $this->getDbCriteria();
        $criteria->compare("{$alias}.customer_guid", $guid);

        return $this;
    }

    /**
     * @param $status
     * @return $this
     */
    public function whereIsActive()
    {
        $alias = $this->tableAlias;
        $criteria = $this->getDbCriteria();
        $criteria->compare("{$alias}.status", 1);

        return $this;
    }

    /**
     * @param $status
     * @return $this
     */
    public function whereIsNotActive()
    {
        $alias = $this->tableAlias;
        $criteria = $this->getDbCriteria();
        $criteria->compare("{$alias}.status", '<>1');

        return $this;
    }

    public function indexBy($field)
    {
        $alias = $this->tableAlias;
        $criteria = $this->getDbCriteria();

        if (false === mb_strpos($field, $alias))
            $criteria->index = $alias . '.' . $field;
        else
            $criteria->index = $field;

        return $this;
    }

    public function indexByCustomerGuid()
    {
        return $this->indexBy('customer_guid');
    }

    public static function generate()
    {
        $length = 9;
        $prefix = 'tkn';
        $chars = array_merge(range(0,9), range('a','z'), range('A','Z'));
        do
        {
            $sketch = $prefix;
            for ($i = mb_strlen($sketch); $i < $length; $i ++)
            {
                $sketch .= Arr::random($chars);
            }
        }
        while (self::model()->findByAttributes(['guid' => $sketch]));

        return $sketch;
    }
}