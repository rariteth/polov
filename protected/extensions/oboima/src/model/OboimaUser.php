<?php
/**
 * @author Gennady Miroshnichenko <miroshnichenko@shogo.ru>
 * @date 30.08.2018 9:28
 * @project oboima-gm
 */

namespace oboima\model;

/**
 * Class OboimaUser
 *
 * @property integer $id
 * @property string $guid
 * @property string $name
 * @property string $nameClean
 * @property string $username
 * @property string $email
 * @property string $password
 * @property string $usertype
 * @property integer $block
 * @property integer $sendEmail
 * @property integer $gid
 * @property string $registerDate
 * @property string $lastvisitDate
 * @property string $activation
 * @property string $params
 * @property string $phone
 * @property string $photo
 * @property integer $manager
 * @property string $position
 * @property string $city
 * @property bool $subscribe
 * @property bool $confirm_sms
 * @property bool $confirm_email
 * @property bool $in1c
 * @property integer $partner_type
 * @property bool $messages
 * @property bool $online
 * @property integer $online_time
 * @property bool $greeting
 * @property string $referal_id
 * @property string $referal_guid
 * @property integer $designer_bonus
 * @property integer $referal_bonus
 */
class OboimaUser extends \SActiveRecord
{
    public function tableName()
    {
        return 'jos_users';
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

    /*
    public function save($runValidation = true, $attributes = null)
    {
        throw new \CDbException('Нельзя сохранять данные в старой таблице '. $this->tableName());
    }

    public function delete()
    {
        throw new \CDbException('Нельзя удалять данные в старой таблице '. $this->tableName());
    }

    public function insert($attributes = null)
    {
        throw new \CDbException('Нельзя сохранять данные в старой таблице '. $this->tableName());
    }

    public function update($attributes = null)
    {
        throw new \CDbException('Нельзя сохранять данные в старой таблице '. $this->tableName());
    }
    */

    public function rules()
    {
        return [
            [$this->attributeNames(), 'safe'],
        ];
    }

    public function createWebUserProfile(\BFrontendUser $user, \BUserProfile $profile)
    {
        if (null === $user)
            $user = new \BFrontendUser();
        if (null === $profile)
            $profile = new \BUserProfile();

        $user->visible = 1;
        $user->manager = $this->manager;
        $user->login = $this->username;
        $user->external_id = $this->guid;
        $user->email = $this->email;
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

    /**
     * @param $email
     * @return $this
     */
    public function whereEmail($email)
    {
        $alias = $this->tableAlias;
        $criteria = $this->getDbCriteria();
        $criteria->compare("{$alias}.email", $email);

        return $this;
    }

    /**
     * @param $username
     * @return $this
     */
    public function whereUsername($username)
    {
        $alias = $this->tableAlias;
        $criteria = $this->getDbCriteria();
        $criteria->compare("{$alias}.username", $username);

        return $this;
    }

    public function whereIsManager()
    {
        $alias = $this->tableAlias;
        $criteria = $this->getDbCriteria();
        $criteria->compare("{$alias}.manager", 1);

        return $this;
    }

    /**
     * @return $this
     */
    public function whereIsNotManager()
    {
        $alias = $this->tableAlias;
        $criteria = $this->getDbCriteria();
        $criteria->compare("{$alias}.manager", '<>1');

        return $this;
    }

    /**
     * @return $this
     */
    public function whereIsBlock()
    {
        $alias = $this->tableAlias;
        $criteria = $this->getDbCriteria();
        $criteria->compare("{$alias}.block", 1);

        return $this;
    }

    /**
     * @return $this
     */
    public function whereIsNotBlock()
    {
        $alias = $this->tableAlias;
        $criteria = $this->getDbCriteria();
        $criteria->compare("{$alias}.block", '<>1');

        return $this;
    }

    public function getNameClean()
    {
        $name = trim($this->name);
        if (empty($name))
            return '';

        $pos = mb_stripos($name, ';');
        if (false !== $pos)
            $name = mb_substr($name, 0, $pos);

        $name = trim($name);

        return (empty($name) ? $this->name : $name);
    }

}