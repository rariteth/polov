<?php
/**
 * @author Gennady Miroshnichenko <miroshnichenko@shogo.ru>
 * @date 05.09.2018 9:22
 * @project oboima-gm
 */

class OboimaMessageCommand extends LoggingCommand
{
    protected static $tMessagesTable = 'jos_ishop_messages_1c';

    public function actionIndex()
    {
        echo $this->getHelp();
    }

    public function actionMakeTable($drop = false)
    {
        if ($drop)
        {
            $sql = "DROP TABLE `{$this::$tMessagesTable}` IF EXISTS";
            $this->execute($sql);
        }

        $sql = <<<EOT
CREATE TABLE IF NOT EXISTS `{$this::$tMessagesTable}` (
  `guid` char(36) NOT NULL,
  `date` datetime NOT NULL,
  `order_guid` char(36) NOT NULL,
  `customer_guid` char(36) NOT NULL,
  `manager_guid` char(36) NOT NULL,
  `detail` text NOT NULL,
  `status` varchar(100) NOT NULL,
  `reciever` tinyint(4) NOT NULL DEFAULT '0',
  `read` varchar(10) NOT NULL DEFAULT '0',
  `userread` tinyint(4) NOT NULL DEFAULT '0',
  `in1c` tinyint(4) NOT NULL DEFAULT '1',
  `type` tinyint(4) NOT NULL DEFAULT '0',
  `manager_photo` varchar(100) NOT NULL,
  `manager_name` varchar(50) NOT NULL,
  `manager_phone` varchar(20) NOT NULL,
  `manager_position` varchar(50) NOT NULL,
  `reload` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Обновить заказ при получении такого сообщения',
  `predeffined_message` tinyint(4) NOT NULL DEFAULT '0',
  PRIMARY KEY (`guid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
EOT;
        $this->execute($sql);

        $sql = "SHOW TABLE `{$this::$tMessagesTable}`";
        $show = $this->queryRow($sql);

        if (!empty($show))
            $this->logger->log('TABLE `{$this::$tMessagesTable}` EXISTS: ' . var_export($show, true));
        else
            $this->logger->log('TABLE `{$this::$tMessagesTable}` NOT EXISTS');
    }

    public function actionClearTable()
    {
        $sql = "TRUNCATE TABLE `{$this::$tMessagesTable}`";
        $this->execute($sql);
    }



    /**
     * @param null|string $sql
     * @return CDbCommand
     */
    protected function createCommand($sql = null)
    {
        return Yii::app()->db->createCommand($sql);
    }

    /**
     * @param string $sql
     * @param array $params = []
     * @return int
     */
    protected function execute($sql, $params = [])
    {
        echo '----------', PHP_EOL;
        $this->logger->log(__METHOD__);
        $this->logger->log($sql);

        if (!empty($params))
            $this->logger->log('params: ' . var_export($params, true));

        $result = $this->createCommand($sql)->execute($params);
        $this->logger->log('result = ' . $result);

        return $result;
    }

    /**
     * @param string $sql
     * @param array $params = []
     * @return CDbDataReader
     */
    protected function query($sql, $params = [])
    {
        echo '----------', PHP_EOL;
        $this->logger->log(__METHOD__);
        $this->logger->log($sql);

        if (!empty($params))
            $this->logger->log('params: ' . var_export($params, true));

        $result = $this->createCommand($sql)->query($params);
        $this->logger->log('result count = ' . $result->count());

        return $result;
    }

    /**
     * @param string $sql
     * @param array $params = []
     * @param bool $assoc = true
     * @return array
     */
    protected function queryAll($sql, $params = [], $assoc = true)
    {
        echo '----------', PHP_EOL;
        $this->logger->log(__METHOD__);
        $this->logger->log($sql);

        if (!empty($params))
            $this->logger->log('params: ' . var_export($params, true));

        $result = $this->createCommand($sql)->queryAll($assoc, $params);
        if (!empty($result))
            $this->logger->log('result count = ' . count($result));
        else
            $this->logger->log('result is empty');

        return $result;
    }

    /**
     * @param string $sql
     * @param array $params = []
     * @param bool $assoc = true
     * @return array
     */
    protected function queryRow($sql, $params = [], $assoc = true)
    {
        echo '----------', PHP_EOL;
        $this->logger->log(__METHOD__);
        $this->logger->log($sql);

        if (!empty($params))
            $this->logger->log('params: ' . var_export($params, true));

        $result = $this->createCommand($sql)->queryRow($assoc, $params);
        if (!empty($result))
            $this->logger->log('result count = ' . count($result));
        else
            $this->logger->log('result is empty');

        return $result;
    }

    public function init()
    {
        if( empty($this->logFileName) )
            $this->logFileName = Utils::toSnakeCase(str_replace('Command', '', get_class($this))). date('-YmdHis') .'.log';

        parent::init();
    }
}