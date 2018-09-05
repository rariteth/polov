<?php
/**
 * @author Gennady Miroshnichenko <miroshnichenko@shogo.ru>
 * @date 05.09.2018 8:49
 * @project oboima-gm
 */

namespace oboima\api\import;

use Yii;
use oboima\api\response\XmlResponse;
use oboima\model\OboimaUser;
use oboima\model\ChatMessage;

Yii::import('backend.components.*');
Yii::import('backend.components.db.*');
Yii::import('backend.components.interfaces.*');
Yii::import('backend.modules.user.components.*');
Yii::import('backend.modules.user.models.*');
Yii::import('backend.models.behaviors.*');

/*
<?xml version="1.0" encoding="windows-1251"?>
<message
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
class ImportMessage extends AbstractImportXml
{
    public function run()
    {
        $response = new XmlResponse();

        try
        {
            $reader = $this->createXmlReader();

            $reader->setFilters([
                new \XmlFilter('message', function (\XMLReader $reader) use ($response)
                {
                    $guid = $reader->getAttribute('guid');

                    if (empty($guid))
                        throw new \Exception('GUID не указан');

                    $message = ChatMessage::model()->findByAttributes(['guid' => $guid]);
                    $result = 'Собщение обновлено';

                    if (!$message)
                    {
                        $message = new ChatMessage();
                        $result = 'Сообщение создано';
                    }

                    $attributeNames = $message->attributeNames();
                    foreach ($attributeNames as $name)
                    {
                        $value = $reader->getAttribute($attributeName);
                        if (null !== $value)
                            $message->$name = $value;
                    }

                    if (!$message->save())
                        throw new \Exception(implode(', ', $message->getErrors()));

                    $response->success($result);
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