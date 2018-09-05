<?php
/**
 * @author Gennady Miroshnichenko <miroshnichenko@shogo.ru>
 * @date 05.09.2018 11:14
 * @project oboima-gm
 */

namespace argilla\order\entity;


trait GetSetTrait
{
    public function __get($name)
    {
        $getter = 'get' . $name;
        if (method_exists($this, $getter))
            return $this->$getter();

        if (method_exists($this, 'getCustomField'))
            return $this->getCustomField($name);

        return null;
    }

    public function __set($name, $value)
    {
        $setter = 'set' . $name;
        if (method_exists($this, $setter))
            return $this->$setter($value);

        if (method_exists($this, 'setCustomField'))
            return $this->setCustomField($name, $value);

        return null;
    }
}