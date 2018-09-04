<?php
/**
 * @author Gennady Miroshnichenko <miroshnichenko@shogo.ru>
 * @date 04.09.2018 9:13
 * @project oboima-gm
 */

Yii::import('frontend.share.helpers.*');

class ImportDiscountCommand extends LoggingCommand
{
    public function init()
    {
        if( empty($this->logFileName) )
            $this->logFileName = Utils::toSnakeCase(str_replace('Command', '', get_class($this))). date('-YmdHis') .'.log';

        parent::init();
    }

    public function actionIndex()
    {
        echo $this->getHelp();
    }

    public function actionFromCsv($args)
    {
        $fname = (string) Arr::get($args, 0, null, false);
        $columnSku = (string) Arr::get($args, 1, null, false);
        $columnPrice = (string) Arr::get($args, 2, null, false);
        $skip = (string) Arr::get($args, 3, 0, false);

        $errors = [];

        if (empty($fname))
            $errors['fname'] = 'Нужно ввести имя файла - первый параметр';
        else
        {
            /** @var CConsoleApplication $app */
            $app = Yii::app();
            $path = $app->getBasePath() . '/../' . ltrim($fname, '/');
            if (!is_readable($path))
                $errors['fname'] = "Файл '{$path}' недоступен для чтения";
        }


        if (empty($columnSku) && '0' !== $columnSku)
            $errors['columnSku'] = 'Нужно ввести номер колонки, содержащей SKU товара - второй параметр';

        if (empty($columnPrice) && '0' !== $columnPrice)
            $errors['columnPrice'] = 'Нужно ввести номер колонки, содержащей цену товара - третий параметр';

        if (!empty($errors))
            throw new RuntimeException(implode(', ', $errors));

        $h = fopen($path, 'r', false);
        try
        {
            for ($i = 0; $i < $skip; $i++)
                fgetcsv($h);

            $db = Yii::app()->db;
            $db->enableProfiling = true;
            $db->enableParamLogging = true;

            $setter = $db->createCommand();
            $pricer = [];

            while ($line = fgetcsv($h))
            {
                $sku = (string) $line[$columnSku];
                $price = (string) $line[$columnPrice];

                $this->logger->log("Прочитана строка sku = '{$sku}' price = '{$price}'");

                if (empty($sku))
                {
                    $this->logger->log("     > Пустой sku, пропускаю");
                    continue;
                }

                if (empty($price))
                    $price = '0';

                $pricer[$price][] = $sku;

                /*

                $rows = $getter->queryAll(true, ['sku' => $sku]);
                if (!empty($rows))
                {
                    if (count($rows) > 1)
                        $this->logger->log("     > Проблема. Несколько товаров с sync_id = '{$sku}'");

                    foreach ($rows as $data)
                        $this->logger->log("     > Найден товар [{$data['id']}] sync_id = '{$sku}' '{$data['name']}' price_old = '{$data['price_old']}'");

                    if (count($rows) > 1)
                        continue;

                    foreach ($rows as $data)
                    {
                        $ret = $setter->execute(['id' => $data['id'], 'price_old' => $price]);
                        $this->logger->log("     > Обновлено [{$ret}] товаров");
                    }
                }
                else
                {
                    $this->logger->log("     > Товар по sync_id = '{$sku}' не найден");
                }*/
            }

            foreach ($pricer as $price => $skues)
            {
                $count = count($skues);

                $getter = $db->createCommand();
                $getter->from = '{{product}}';
                $getter->select = 'id, name, sync_id, price_old';
                $getter->andWhere(['IN', 'sync_id', $skues]);

                $rows = $getter->queryAll();
                if (!empty($rows))
                {
                    $ids = Arr::getColumn($rows, 'id', false);
                    $setter = $db->createCommand();
                    $ret = $setter->update('{{product}}', ['price_old' => $price], ['IN', 'id', $ids]);

                    $this->logger->log("     > Найдено [" . count($rows) . "], обновлено [{$ret}] товаров из [{$count}] для цены '$price'");
                }
                else
                {
                    //$this->logger->log("     > Товар по sync_id = '{$sku}' не найден");
                    $s = implode(', ', array_map(function($value){return "'{$value}'";}, $skues));
                    $this->logger->log("     > Товар для цены '$price' не найден ({$count} товаров) {$s}");
                }
            }

            fclose($h);
        }
        catch (\Exception $e)
        {
            fclose($h);
            throw $e;
        }
    }

    public function getOptionHelp()
    {
        $options = parent::getOptionHelp();

        foreach ($options as $k => $option)
        {
            if (0 === stripos($option, 'index'))
                unset($options[$k]);
            elseif (0 === stripos($option, 'FromCsv'))
                $options[$k] = 'fromCsv путь_к_файлу номер_колонки_с_sync_id номер_колонки_с_ценой [сколько_строк_пропустить = 0]';
        }

        $options = array_values($options);

        return $options;
    }
}