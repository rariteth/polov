<?php
/**
 * @author Gennady Miroshnichenko <miroshnichenko@shogo.ru>
 * @date 30.08.2018 15:48
 * @project oboima-gm
 */

namespace oboima\api\import;

use oboima\api\response\XmlResponse;
use oboima\model\OboimaToken;

class ImportToken extends AbstractImportXml
{
    public function run()
    {
        $response = new XmlResponse();

        try
        {
            $reader = $this->createXmlReader();

            $reader->setFilters([
                new \XmlFilter('token', function (\XMLReader $reader) use ($response)
                {
                    $guid = $reader->getAttribute('guid');

                    if (empty($guid))
                        throw new \Exception('GUID не указан');

                    /** @var OboimaToken $model */
                    $model = OboimaToken::model()->findByPk($guid);
                    if (!$model)
                        $model = new OboimaToken();

                    foreach ($model->attributeNames() as $attributeName)
                    {
                        $value = $reader->getAttribute($attributeName);
                        if (!is_null($value))
                            $model->$attributeName = $value;
                    }

                    if (!$model)
                        throw new \Exception('Неизвестная ошибка');// Здесь модель должна по-любому быть!

                    if ($model->save())
                        $response->success('Токен сохранен');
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