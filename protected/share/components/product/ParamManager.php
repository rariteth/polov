<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.components.dao.DaoParameter');
Yii::import('frontend.share.components.CurrentTransaction');

/**
 * Class ParamManager
 */
class ParamManager
{
    const TYPE_TEXT = 'text';

    /**
     * @var DaoParameter
     */
    protected $dao;

    /**
     * @var CurrentTransaction
     */
    protected $transaction;

    public function __construct()
    {
        $this->dao = new DaoParameter();
        $this->transaction = new CurrentTransaction();
    }

    public function changeType($paramNameId, $newType)
    {
        $paramName = $this->getParamNameById($paramNameId, true)
            ?? $this->getParamNameByKey($paramNameId, true);

        //echo __METHOD__, ' ', var_export($paramName, true), PHP_EOL;

        if ($paramName['parent'] <= 1)
        {
            throw new RuntimeException('Ошибка. paramNameId не может быт id группы ' . $paramNameId);
        }

        $oldType = $paramName['type'];

        if ($oldType == $newType)
        {
            $this->echo('Отлично, параметр [' . $paramName['id'] . ', ' . $paramName['key'] . '] "' . $paramName['name'] .  '" уже типа ' . $newType);
            return true;
        }

        $switcher = "switch{$oldType}to{$newType}";
        if (method_exists($this, $switcher))
        {
            return $this->$switcher($paramName);
        }
        else
        {
            throw new RuntimeException(static::class . ": Я ещё не умею менять '{$oldType}' на '{$newType}', доработай меня!");
        }
    }

    public function switchTextToCheckbox($paramName)
    {
        if (!is_array($paramName))
        {
            $paramName = $this->getParamNameById($paramName, true)
                || $this->getParamNameByKey($paramName, true);
        }

        if (!is_array($paramName))
        {
            throw new RuntimeException(__METHOD__ . ": Ты просишь что-то сделать с " . var_export($paramName) . ", это не то, с чем я работаю, не надо так!");
        }

        if ('text' !== $paramName['type'])
        {
            throw new RuntimeException(__METHOD__ . ": Я могу менять только 'text' на 'checkbox', а ты просишь что-то сделать с '{$paramName['type']}', не надо так!");
        }

        $tParam2Variant = $this->dao::PARAMETER_TABLE;
        $tVariants = $this->dao::VARIANT_TABLE;
        $tParams = $this->dao::PARAMETER_NAME_TABLE;
        $paramId = $paramName['id'];

        try
        {
            $this->transaction->beginTransaction();

            $sql = "SELECT DISTINCT(value) FROM {$tParam2Variant} WHERE `param_id` = '{$paramId}'";
            $reader = $this->getDbConnection()
                ->createCommand($sql)
                ->query();

            while ($row = $reader->read())
            {
                $value = trim($row['value']);
                if (empty($value))
                {
                    $this->echo('Параметр [' . $paramId . '] пустое значение, пропускаю');
                    continue;
                }

                $this->echo('Параметр [' . $paramId . '] значение "' . $value . '", пытаюсь добавить');

                $columns = [
                    'param_id' => $paramId,
                    'name' => mb_strtoupper(mb_substr($value, 0, 1)) . mb_substr($value, 1),
                ];

                $sql = "SELECT `id` FROM {$tVariants} WHERE " . implode(' AND ', array_map(function ($k, $v) {
                        return "{$k} = '{$v}'";
                    }, array_keys($columns), array_values($columns)));
                $sql .= ' LIMIT 1';
                $variantId = Arr::get($this->getDbConnection()
                    ->createCommand($sql)
                    ->queryRow(), 'id', null, true);

                if ($variantId > 0)
                {
                    $this->echo("Найден существующий вариант [{$variantId}]");
                }
                else
                {
                    $variantId = $this->insert($tVariants, $columns);
                }

                if ($variantId > 0)
                {
                    $sql = "UPDATE {$tParam2Variant} SET `variant_id` = '{$variantId}' WHERE `param_id` = '{$paramId}' AND `value` = '{$value}'";
                    $this->execute($sql);
                }
                else
                {
                    throw new Exception('Не удалось добавить значение "' . $value . '" параметра [' . $paramId . '] "' . $paramName['name'] . '" в таблицу вариантов "' . $tVariants . '"');
                }
            }

            $sql = "UPDATE {$tParams} SET `type` = 'checkbox' WHERE `id` = '{$paramId}' LIMIT 1";
            $this->execute($sql);
        }
        catch (\Exception $e)
        {
            $this->transaction->rollbackTransaction();
            throw $e;
        }

        $this->transaction->commitTransaction();

        return true;
    }

    /**
     * Удаляет все варианты не привязанные к продуктам
     */
    public function removeVariantsWithoutAssignment()
    {
        $this->transaction->beginTransaction();

        $idList = Yii::app()->db->createCommand()
            ->select('v.id')
            ->from(DaoParameter::VARIANT_TABLE . ' AS v')
            ->leftJoin(DaoParameter::PARAMETER_TABLE . ' AS p', 'v.id = p.variant_id')
            ->where('p.id IS NULL')
            ->queryColumn();

        if (!empty($idList))
        {
            $this->dao->deleteVariants(['id' => $idList]);
        }

        $this->transaction->commitTransaction();
    }

    public function removeEmptyCheckBox()
    {
        $idList = Yii::app()->db->createCommand()
            ->select('id')
            ->from(DaoParameter::PARAMETER_TABLE)
            ->where('variant_id IS NULL AND `value` IS NULL 
                  AND param_id IN ( SELECT id FROM  `' . DaoParameter::PARAMETER_NAME_TABLE . '` WHERE  `type` =  "checkbox")')
            ->queryColumn();

        if (!empty($idList))
        {
            $this->dao->deleteParameters(['id' => $idList]);
        }

        return count($idList);
    }

    protected function getParamNameById($paramNameId, $silent = false)
    {
        $paramName = $this->dao->getParameterNameByAttributes(['id' => $paramNameId]);
        //echo __METHOD__,' ', var_export($paramName, true), PHP_EOL;

        if ($paramName)
            return $paramName;

        if ($silent)
            return null;

        throw new RuntimeException('Не удалось найти параметр с id = [' . $paramNameId . ']');
    }

    protected function getParamNameByKey($paramNameKey, $silent = false)
    {
        $paramName = $this->dao->getParameterNameByAttributes(['key' => $paramNameKey]);
        //echo __METHOD__, ' ', var_export($paramName, true), PHP_EOL;

        if ($paramName)
            return $paramName;

        if ($silent)
            return null;

        throw new RuntimeException('Не удалось найти параметр с key = "' . $paramNameKey . '"');
    }

    protected function getParamVariants($paramNameId)
    {
        return $this->dao->getVariantsByAttributes(['id' => $paramNameId]);
    }

    /**
     * @return CDbConnection
     */
    protected function getDbConnection()
    {
        return Yii::app()->db;
    }

    protected function echo($line)
    {
        if (Yii::app() instanceof CConsoleApplication)
        {
            echo $line, PHP_EOL;
        }
    }

    protected function execute($sql)
    {
        return $this->getDbConnection()
            ->createCommand($sql)
            ->execute();
    }

    protected function insert($table, $columns)
    {
        $db = $this->getDbConnection();
        $done = $db->createCommand()
            ->insert($table, $columns);
        if ($done)
        {
            return $db->getLastInsertID();
        }

        return null;
    }
}