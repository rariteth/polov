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
 *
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
        $model->resetScope();
        return $model;
    }
}