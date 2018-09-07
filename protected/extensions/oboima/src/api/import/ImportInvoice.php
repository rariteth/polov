<?php
/**
 * @author Gennady Miroshnichenko <miroshnichenko@shogo.ru>
 * @date 06.09.2018 16:04
 * @project oboima-gm
 */

namespace oboima\api\import;


use oboima\api\response\XmlResponse;
use oboima\model\OboimaInvoice;

/*
<?xml version="1.0" encoding="windows-1251"?>
<invoice
    guid="fc31cd56-306a-11e8-a0a0-005056be36ef"
    date="2018.03.25T23:28"
    number="0033"
    order_guid="f49948e5-2e13-11e8-a903-005056be36ef"
    manager_guid="7838356e-19d2-11e5-a55b-005056af0002"
    customer_guid="5beae22f-9927-11e6-b71c-005056be36ef"
    detail="привет"
    type="1"
    status=""
/>
*/
class ImportInvoice extends AbstractImportXml
{
    public function run()
    {
        $response = new XmlResponse();

        try
        {
            $reader = $this->createXmlReader();

            $reader->setFilters([
                new \XmlFilter('invoice', function (\XMLReader $reader) use ($response)
                {
                    $attrs = ['guid', 'GUID', 'Guid'];
                    foreach ($attrs as $a)
                    {
                        $guid = $reader->getAttribute($a);
                        if ($guid) break;
                    }

                    /** @var OboimaInvoice $model */
                    if (empty($guid))
                    {
                        $model = OboimaInvoice::model()->whereGuid($guid)->find();
                        $message = 'Счет обновлен';
                    }

                    if (!$model)
                    {
                        $model = new OboimaInvoice();
                        $message = 'Счет добавлен';
                        $model->guid = (string) $guid;
                    }

                    if ($val = $reader->getAttribute('order_guid'))
                        $model->order_guid = $val;

                    if ($val = $reader->getAttribute('customer_guid'))
                        $model->customer_guid = $val;

                    if ($val = $reader->getAttribute('Номер'))
                        $model->order_number = $val;

                    if ($val = $reader->getAttribute('ДатаОплаты'))
                        $model->paydate = date("Y-m-d 12:00", strtotime($val));

                    if ($val = $reader->getAttribute('Сумма'))
                        $model->amount = (str_replace(',', '.', $val)) * 100;

                    if ($val = $reader->getAttribute('Заблокирован'))
                        $model->block = ('Нет' == $val ? 0 : 1);

                    if (empty($model->order_description) && !empty($model->order_number))
                        $model->order_description = $model->order_number;

                    if ($model->save())
                        $response->success($message);
                    else
                        throw new \Exception(implode(', ', $model->getErrors()));
                }),
            ]);
        }
        catch (\Exception $e)
        {
            $response->error($e->getMessage());
        }

        return $response;
    }
}