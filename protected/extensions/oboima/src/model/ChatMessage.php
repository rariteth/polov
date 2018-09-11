<?php
/**
 * @author Gennady Miroshnichenko <miroshnichenko@shogo.ru>
 * @date 27.08.2018 11:21
 * @project oboima-gm
 */

namespace oboima\model;

/**
 * Class ChatMessage
 *
 * @property string $guid - PrimaryKey!
 * @property string $date
 * @property string $order_guid
 * @property string $customer_guid
 * @property string $manager_guid
 * @property string $detail
 * @property string $status
 * @property int $reciever
 * @property int $read
 * @property int $userread
 * @property int $in1c
 * @property int $type
 * @property string $manager_photo
 * @property string $manager_name
 * @property string $manager_phone
 * @property string $manager_position
 * @property int $reload
 * @property int $predeffined_message
 *
 * @property \User $manager
 *
 * @method default():self
 */
class ChatMessage extends \FActiveRecord
{
    const SCENARIO_READONLY = 'readonly';

    const SCENARIO_FROM_USER = 'from_user';

    const SCENARIO_FROM_1C = 'from_1c';

    const SCENARIO_BACKEND_FORM = 'backend';

    const TYPE_FROM_USER = 0; // Сообщение создал пользователь сайта

    const TYPE_FROM_1C = 1; // Сообщение пришло из 1С от менеджера

    public static $dateFormatDefault = 'd.m.Y H:i';

    protected $manager;

    public function tableName()
    {
        return 'jos_ishop_messages_1c';
    }

    public static function getTypesList()
    {
        return [
            self::TYPE_FROM_USER => 'От пользователя',
            self::TYPE_FROM_1C => 'От менеджера',
        ];
    }

    public static function getPredefinedMessagesList()
    {
        /*
        return [
            1 => 'Планирую оплатить',
            3 => 'Оплачу при получении',
            5 => 'Планирую посетить шоурум',
            7 => 'Надо подумать, еще не решил/а',
            9 => 'Выберу другие артикулы',
        ];
        */
        return [
            1 => "Планирую оплатить",
            3 => "Оплачу при получении",
            5 => "Планирую посетить шоурум",
            7 => "Надо подумать, еще не решил/а",
            9 => "Выберу другие артикулы",
            11 => "Выставьте мне счет на онлайн-оплату",
            13 => "Пришлите мне договор",
            15 => "Выставьте мне счет на оплату",
            17 => "Запрос на смену персональных данных",
            19 => "Запрос на смену данных заказа",
            21 => "Подписаться на уведомления по СМС",
            22 => "Подписаться на уведомления по почте",
            23 => "Отписаться от уведомлений по СМС",
            24 => "Отписаться от уведомлений по почте",
        ];
    }

    public static function getReceiversList()
    {
        return [
            3 => 'Отправить логисту',
            5 => 'Отправить директору',
        ];
    }

    /**
     * @param string $className
     * @return self
     */
    public static function model($className = __CLASS__)
    {
        $model = parent::model();
        $model->resetScope(false);
        $model->scenario = static::SCENARIO_READONLY;

        return $model;
    }

    /**
     * @return self
     */
    public static function modelReadOnly()
    {
        return static::model();
    }

    /**
     * @return self
     */
    public static function modelFromUser()
    {
        $model = static::model();
        $model->scenario = static::SCENARIO_FROM_USER;

        return $model;
    }

    /**
     * @return self
     */
    public static function newFromUser()
    {
        $model = new static(static::SCENARIO_FROM_USER);

        return $model;
    }

    /**
     * @return self
     */
    public static function modelFrom1c()
    {
        $model = static::model();
        $model->scenario = static::SCENARIO_FROM_1C;

        return $model;
    }

    /**
     * @return self
     */
    public static function newFrom1c()
    {
        $model = new static(static::SCENARIO_FROM_1C);

        return $model;
    }

    /**
     * @return self
     */
    public static function modelBackend()
    {
        $model = static::model();
        $model->scenario = static::SCENARIO_BACKEND_FORM;

        return $model;
    }

    public function attributeLabels()
    {
        return array(
            'guid' => 'GUID сообщения (Primary Key!)',
            'date' => 'Дата',
            'order_guid' => 'GUID заказа',
            'customer_guid' => 'GUID контрагента',
            'manager_guid' => 'GUID менеджера',
            'detail' => 'Детальный текст',
            'status' => 'Статус',
            'reciever' => 'Получатель(?)',
            'userread' => 'Прочитано пользователем (?)',
            'read' => 'Прочитано менеджером (?)',
            'in1c' => 'in1c (?)',
            'type' => 'Тип (?)',
            'manager_photo' => 'Фото менеджера',
            'manager_name' => 'Имя менеджера',
            'manager_phone' => 'Телефон менеджера',
            'manager_position' => 'Должность менеджера',
            'reload' => 'Обновить заказ при получении такого сообщения (?)',
            'predeffined_message' => 'Предустановленное собщение',
        );
    }

    public function rules()
    {
        switch ($this->scenario)
        {
            case self::SCENARIO_FROM_USER:
                return [
                    ['guid', 'default', 'value' => uniqid('msg', true)],
                    ['guid', 'required'],

                    ['userread', 'default', 'value' => 1],
                    ['in1c', 'default', 'value' => 0],
                    ['type', 'default', 'value' => 0],
                    ['date', 'default', 'value' => date('Y-m-d H:i:s')],

                    [['order_guid', 'customer_guid', 'detail', 'status','predeffined_message'], 'safe'],
                ];

            case self::SCENARIO_FROM_1C:
            case self::SCENARIO_BACKEND_FORM:
                return [
                    ['guid', 'required'],
                    ['order_guid', 'required'],
                    ['userread', 'default', 'value' => 0],
                    ['in1c', 'default', 'value' => 1],
                    ['type', 'default', 'value' => 1],
                    [$this->attributeNames(), 'safe'],
                ];
        }

        // SCENARIO_READONLY
        return [];
    }

    public function relations()
    {
        return [
            'order' => [self::HAS_ONE, \OrderHistory::class, ['external_id' => 'order_guid'], 'alias' => 'order'],
        ];
    }

    public function scopes()
    {
        return [];
    }

    public function defaultScope()
    {
        return [
            'order' => "UNIX_TIMESTAMP(date) ASC",
        ];
    }

    /**
     * @param $orderId
     * @return self
     */
    public function whereOrderId($orderId)
    {
        $criteria = new \CDbCriteria();
        $criteria->with = [
            'order' => [
                'select' => false,
            ],
        ];
        $criteria->compare('order.id', $orderId);

        $this->getDbCriteria()->mergeWith($criteria);

        return $this;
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

    public function orderBy($attribute, $direction = 'ASC')
    {
        $direction = ('ASC' === mb_strtoupper($direction) ? 'ASC' : 'DESC');

        $alias = $this->tableAlias;
        $criteria = $this->getDbCriteria();
        $criteria->order = implode(', ', array_filter([
            $criteria->order,
            "$alias.$attribute $direction",
        ]));

        return $this;
    }

    /**
     * @param $guid
     * @return $this
     */
    public function whereUnread()
    {
        $alias = $this->tableAlias;
        $criteria = $this->getDbCriteria();
        $criteria->compare("{$alias}.userread", '<>1');

        return $this;
    }

    public function hasUserRead()
    {
        return ($this->userread > 0);
    }

    public function isUserMessage()
    {
        return (self::TYPE_FROM_USER == $this->type);
    }

    public function isManagerMessage()
    {
        return (self::TYPE_FROM_1C == $this->type);
    }

    public function formatDate($format = false)
    {
        if (empty($format))
            $format = self::$dateFormatDefault;

        $date = new \DateTime($this->date);
        return $date->format($format);
    }

    /**
     * @return \User
     */
    public function getManager()
    {
        if (empty($this->manager_guid))
            return null;

        if (null === $this->manager)
        {
            $user = \User::model()->findByAttributes(['external_id' => $this->manager_guid, 'manager' => 1]);
            $this->manager = $user;
        }

        return $this->manager;
    }
}