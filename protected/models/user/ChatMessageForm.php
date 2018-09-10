<?php
/**
 * @author Gennady Miroshnichenko <miroshnichenko@shogo.ru>
 * @date 06.09.2018 12:03
 * @project oboima-gm
 */

use \oboima\model\ChatMessage;

/**
 * Class ChatMessageForm
 *
 * @property string $fileSavedAs
 * @property string $fileUrl
 * @property \argilla\order\domains\Order $order
 */
class ChatMessageForm extends CFormModel
{
    public $text;
    public $predef;

    /** @var \CUploadedFile */
    public $file;

    /** @var \argilla\order\domains\Order */
    protected $order;

    protected $fileSaveDir = '/f/chat/';
    protected $fileSavedAs;
    protected $fileUrl;

    public function rules()
    {
        return [
            ['text', 'required'],
            ['text', 'length', 'min' => 3],
            ['predef', 'checkPredef', 'interval' => 18000],
            ['file', 'checkFile'],
        ];
    }

    public function setAttribute($name,$value)
    {
        if(property_exists($this,$name))
            $this->$name=$value;

        return true;
    }

    public function setAttributes($values, $safeOnly = true)
    {
        parent::setAttributes($values, $safeOnly);

        if (!empty($_FILES))
        {
            if (!$this->hasFile())
                $this->file = CUploadedFile::getInstance($this, 'file');
        }
    }

    public function hasFile()
    {
        return ($this->file instanceof \CUploadedFile);
    }

    /**
     * @param null $baseDir
     * @return bool
     */
    public function saveFile($baseDir = null)
    {
        $this->fileSavedAs = null;
        $this->fileUrl = null;

        if ($this->hasFile())
        {
            if ($this->file->hasError)
                return false;

            $errors = $this->getErrors('file');
            if (!empty($errors))
                return false;

            if (empty($baseDir))
                $baseDir = \Yii::getPathOfAlias('webroot');

            $dir = $baseDir . '/' . ltrim($this->fileSaveDir, '/');

            if (@mkdir($dir, 0775, true) || is_dir($dir))
            {
                $fname = rtrim($dir, '/') . '/' . UploadHelper::createUniqueFileNameRandom($dir, $this->file->name);
                if ($this->file->saveAs($fname))
                {
                    $this->fileSavedAs = $fname;
                    $this->fileUrl = '/' . ltrim(mb_substr($this->fileSavedAs, mb_strlen($baseDir)), '/');
                    return true;
                }
            }

            return false;
        }

        return true;
    }

    /**
     * @return string|null
     */
    public function getFileSavedAs()
    {
        return $this->fileSavedAs;
    }

    /**
     * @return string|null
     */
    public function getFileUrl($absolute = true)
    {
        if (!empty($this->fileUrl))
            return \Yii::app()->getBaseUrl($absolute) . $this->fileUrl;

        return null;
    }

    public function checkPredef($attribute, $params = [])
    {
        $inteval = (int) ($params['interval'] ?? 18000);
        if (empty($this->predef) || $inteval <= 0)
            return true;

        $val = $this->$attribute;

        $predefs = ChatMessage::getPredefinedMessagesList();
        if (isset($predefs[$val]))
        {
            // Алгоритм со старого сайта: отправляем такие сообщения не чаще чем раз в пять часов
            if ($inteval > 0 && $val > 9 && $val < 17)
            {
                $criteria = new CDbCriteria();
                $criteria->compare('order_guid', $this->order->externalId);
                $criteria->compare('predeffined_message', $val);
                $criteria->addCondition('date < NOW() - INTERVAL ' . $inteval . ' SECOND');
                $criteria->limit = 1;
                $exists = (bool) ChatMessage::model()->count($criteria);

                if ($exists)
                    $this->addError($attribute, 'Сообщение "' . $predefs[$val] . '" было недавно отправлено');

                return !$exists;
            }

            return true;
        }

        $this->addError($attribute, 'Недопустимое значение');

        return false;
    }

    public function checkFile($attribute)
    {
        if ($this->hasFile())
        {
            if ($this->file->hasError)
                $this->addError($attribute, 'Ошибка при загрузке файла');

            $ext = $this->file->extensionName;
            if(in_array($ext, array('exe', 'com', 'bat', 'php', 'sh', '')) or strlen($ext) > 4)
            {
                $this->addError($attribute, 'Недопустимый формат файла');
            }
        }

        return true;
    }

    /**
     * @return \argilla\order\domains\Order
     */
    public function getOrder()
    {
        return $this->order;
    }

    /**
     * @param \argilla\order\domains\Order $order
     */
    public function setOrder($order)
    {
        $this->order = $order;
    }

    public function createMessage()
    {
        $errors = $this->getErrors();
        if (!empty($errors))
            return null;

        $model = ChatMessage::newFromUser();
        $model->order_guid = $this->order->externalId;
        $model->customer_guid = \Yii::app()->user->data->external_id;

        $model->detail = $this->text;
        $model->predeffined_message = $this->predef;

        $predefs = ChatMessage::getPredefinedMessagesList();
        if (isset($predefs[$this->predef]))
        {
            if (false === mb_stripos($model->detail, $predefs[$this->predef]))
                $model->detail .= "\n" . $predefs[$this->predef];
        }

        if ($this->hasFile() && $this->saveFile())
            $model->detail .= "\n" . $this->getFileUrl(true);

        return $model;
    }
}