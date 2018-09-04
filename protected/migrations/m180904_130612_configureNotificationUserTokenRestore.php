<?php

class m180904_130612_configureNotificationUserTokenRestore extends CDbMigration
{
	protected static $tNotifications = '{{notification}}';
	protected static $index = 'TokenRestore';

	public function safeUp()
	{
	    $columns = [
            'index' => self::$index,
	        'name' => 'Получить короткую ссылку',
            'email' => '',
            'subject' => 'Письмо с сайта {projectName}',
            'view' => 'userRestoreToken',
            'message' => '',
            'visible' => 0,
        ];
	    $where = "`index` = :index";

	    $ret = $this->update(self::$tNotifications, $columns, $where, ['index' => self::$index]);
	    if ($ret)
        {
            echo "    > Обновлено {$ret} строк" . PHP_EOL;
        }
	    if (!$ret)
        {
            $ret = $this->insert(self::$tNotifications, $columns);
            echo "    > Добавлена строка id = [{$ret}]" . PHP_EOL;
        }

	    return true;
	}

	public function safeDown()
	{
	    $this->delete(self::$tNotifications, "`index` = :index", ['index' => self::$index]);
	    
        return true;
	}

    public function update($table, $columns, $conditions='', $params=array())
    {
        echo "    > update $table ...";
        $time=microtime(true);
        $ret = $this->getDbConnection()->createCommand()->update($table, $columns, $conditions, $params);
        echo " done (time: ".sprintf('%.3f', microtime(true)-$time)."s)\n";
        return ($ret > 0 ? $ret : false);
    }

    public function insert($table, $columns)
    {
        echo "    > insert into $table ...";
        $time=microtime(true);
        $ret = $this->getDbConnection()->createCommand()->insert($table, $columns);
        echo " done (time: ".sprintf('%.3f', microtime(true)-$time)."s)\n";

        return ($ret ? $this->getDbConnection()->getLastInsertID() : false);
    }
}