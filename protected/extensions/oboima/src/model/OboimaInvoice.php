<?php
/**
 * @author Gennady Miroshnichenko <miroshnichenko@shogo.ru>
 * @date 06.09.2018 16:48
 * @project oboima-gm
 */

namespace oboima\model;

/**
 * Class OboimaInvoice
 *
 * @property int $id
 * @property string $guid
 * @property string $order_guid
 * @property string $customer_guid
 * @property string $date
 * @property string $paydate
 * @property string $order_number
 * @property string $order_description
 * @property float $amount
 * @property string $client_name
 * @property string $client_phone
 * @property string $client_email
 * @property string $client_address
 * @property string $client_ip
 * @property string $ok_code
 * @property string $failure_code
 * @property string $ticket
 * @property string $password
 * @property int $status
 * @property int $block
 * @property float $bank_amount
 * @property string $bank_date
 * @property int $sended1C
 */
class OboimaInvoice extends \SActiveRecord
{
    public function tableName()
    {
        return 'jos_acquiring';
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
            [$this->attributeNames(), 'safe'],
        ];
    }

    /**
     * @param $guid
     * @return $this
     */
    public function whereGuid($guid)
    {
        $alias = $this->tableAlias;
        $criteria = $this->getDbCriteria();
        $criteria->compare("{$alias}.guid", $guid);

        return $this;
    }

    public function whereOrder($guid)
    {
        $alias = $this->tableAlias;
        $criteria = $this->getDbCriteria();
        $criteria->compare("{$alias}.order_guid", $guid);

        return $this;
    }

    public function whereCustomer($guid)
    {
        $alias = $this->tableAlias;
        $criteria = $this->getDbCriteria();
        $criteria->compare("{$alias}.customer_guid", $guid);

        return $this;
    }

    public function orderByDate($direction = 'DESC')
    {
        $direction = ('DESC' == mb_strtoupper($direction) ? 'DESC' : 'ASC');

        $alias = $this->tableAlias;
        $criteria = $this->getDbCriteria();
        $criteria->order = implode(', ', array_filter([
            $criteria->order,
            $alias . '.date ' . $direction,
        ]));

        return $this;
    }
}