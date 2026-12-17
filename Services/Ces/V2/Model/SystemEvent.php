<?php

namespace HuaweiCloud\SDK\Ces\V2\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class SystemEvent implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'SystemEvent';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * namespace  **参数解释**： 事件所属的命名空间，用于标识云服务类型。 **取值范围**： 字符串类型，长度为3-32个字符。
    * eventName  **参数解释**： 事件的名称，标识具体的事件类型。 **取值范围**： 字符串类型，长度为1-128个字符。
    * eventType  **参数解释**： 事件的类别，系统事件。 **取值范围**： - EVENT.SYS：系统事件
    * i18n  i18n
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'namespace' => 'string',
            'eventName' => 'string',
            'eventType' => 'string',
            'i18n' => '\HuaweiCloud\SDK\Ces\V2\Model\SystemEventI18n'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * namespace  **参数解释**： 事件所属的命名空间，用于标识云服务类型。 **取值范围**： 字符串类型，长度为3-32个字符。
    * eventName  **参数解释**： 事件的名称，标识具体的事件类型。 **取值范围**： 字符串类型，长度为1-128个字符。
    * eventType  **参数解释**： 事件的类别，系统事件。 **取值范围**： - EVENT.SYS：系统事件
    * i18n  i18n
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'namespace' => null,
        'eventName' => null,
        'eventType' => null,
        'i18n' => null
    ];

    /**
    * Array of property to type mappings. Used for (de)serialization
    *
    * @return array
    */
    public static function openAPITypes()
    {
        return self::$openAPITypes;
    }

    /**
    * Array of property to format mappings. Used for (de)serialization
    *
    * @return array
    */
    public static function openAPIFormats()
    {
        return self::$openAPIFormats;
    }

    /**
    * Array of attributes where the key is the local name,
    * and the value is the original name
    * namespace  **参数解释**： 事件所属的命名空间，用于标识云服务类型。 **取值范围**： 字符串类型，长度为3-32个字符。
    * eventName  **参数解释**： 事件的名称，标识具体的事件类型。 **取值范围**： 字符串类型，长度为1-128个字符。
    * eventType  **参数解释**： 事件的类别，系统事件。 **取值范围**： - EVENT.SYS：系统事件
    * i18n  i18n
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'namespace' => 'namespace',
            'eventName' => 'event_name',
            'eventType' => 'event_type',
            'i18n' => 'i18n'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * namespace  **参数解释**： 事件所属的命名空间，用于标识云服务类型。 **取值范围**： 字符串类型，长度为3-32个字符。
    * eventName  **参数解释**： 事件的名称，标识具体的事件类型。 **取值范围**： 字符串类型，长度为1-128个字符。
    * eventType  **参数解释**： 事件的类别，系统事件。 **取值范围**： - EVENT.SYS：系统事件
    * i18n  i18n
    *
    * @var string[]
    */
    protected static $setters = [
            'namespace' => 'setNamespace',
            'eventName' => 'setEventName',
            'eventType' => 'setEventType',
            'i18n' => 'setI18n'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * namespace  **参数解释**： 事件所属的命名空间，用于标识云服务类型。 **取值范围**： 字符串类型，长度为3-32个字符。
    * eventName  **参数解释**： 事件的名称，标识具体的事件类型。 **取值范围**： 字符串类型，长度为1-128个字符。
    * eventType  **参数解释**： 事件的类别，系统事件。 **取值范围**： - EVENT.SYS：系统事件
    * i18n  i18n
    *
    * @var string[]
    */
    protected static $getters = [
            'namespace' => 'getNamespace',
            'eventName' => 'getEventName',
            'eventType' => 'getEventType',
            'i18n' => 'getI18n'
    ];

    /**
    * Array of attributes where the key is the local name,
    * and the value is the original name
    *
    * @return array
    */
    public static function attributeMap()
    {
        return self::$attributeMap;
    }

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    *
    * @return array
    */
    public static function setters()
    {
        return self::$setters;
    }

    /**
    * Array of attributes to getter functions (for serialization of requests)
    *
    * @return array
    */
    public static function getters()
    {
        return self::$getters;
    }

    /**
    * The original name of the model.
    *
    * @return string
    */
    public function getModelName()
    {
        return self::$openAPIModelName;
    }
    const EVENT_TYPE_EVENT_SYS = 'EVENT.SYS';
    

    /**
    * Gets allowable values of the enum
    *
    * @return string[]
    */
    public function getEventTypeAllowableValues()
    {
        return [
            self::EVENT_TYPE_EVENT_SYS,
        ];
    }


    /**
    * Associative array for storing property values
    *
    * @var mixed[]
    */
    protected $container = [];

    /**
    * Constructor
    *
    * @param mixed[] $data Associated array of property values
    *                      initializing the model
    */
    public function __construct(array $data = null)
    {
        $this->container['namespace'] = isset($data['namespace']) ? $data['namespace'] : null;
        $this->container['eventName'] = isset($data['eventName']) ? $data['eventName'] : null;
        $this->container['eventType'] = isset($data['eventType']) ? $data['eventType'] : null;
        $this->container['i18n'] = isset($data['i18n']) ? $data['i18n'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
            if (!is_null($this->container['namespace']) && (mb_strlen($this->container['namespace']) > 32)) {
                $invalidProperties[] = "invalid value for 'namespace', the character length must be smaller than or equal to 32.";
            }
            if (!is_null($this->container['namespace']) && (mb_strlen($this->container['namespace']) < 3)) {
                $invalidProperties[] = "invalid value for 'namespace', the character length must be bigger than or equal to 3.";
            }
            if (!is_null($this->container['eventName']) && (mb_strlen($this->container['eventName']) > 128)) {
                $invalidProperties[] = "invalid value for 'eventName', the character length must be smaller than or equal to 128.";
            }
            if (!is_null($this->container['eventName']) && (mb_strlen($this->container['eventName']) < 1)) {
                $invalidProperties[] = "invalid value for 'eventName', the character length must be bigger than or equal to 1.";
            }
            $allowedValues = $this->getEventTypeAllowableValues();
                if (!is_null($this->container['eventType']) && !in_array($this->container['eventType'], $allowedValues, true)) {
                $invalidProperties[] = sprintf(
                "invalid value for 'eventType', must be one of '%s'",
                implode("', '", $allowedValues)
                );
            }

            if (!is_null($this->container['eventType']) && (mb_strlen($this->container['eventType']) > 128)) {
                $invalidProperties[] = "invalid value for 'eventType', the character length must be smaller than or equal to 128.";
            }
            if (!is_null($this->container['eventType']) && (mb_strlen($this->container['eventType']) < 1)) {
                $invalidProperties[] = "invalid value for 'eventType', the character length must be bigger than or equal to 1.";
            }
        return $invalidProperties;
    }

    /**
    * Validate all the properties in the model
    * return true if all passed
    *
    * @return bool True if all properties are valid
    */
    public function valid()
    {
        return count($this->listInvalidProperties()) === 0;
    }

    /**
    * Gets namespace
    *  **参数解释**： 事件所属的命名空间，用于标识云服务类型。 **取值范围**： 字符串类型，长度为3-32个字符。
    *
    * @return string|null
    */
    public function getNamespace()
    {
        return $this->container['namespace'];
    }

    /**
    * Sets namespace
    *
    * @param string|null $namespace **参数解释**： 事件所属的命名空间，用于标识云服务类型。 **取值范围**： 字符串类型，长度为3-32个字符。
    *
    * @return $this
    */
    public function setNamespace($namespace)
    {
        $this->container['namespace'] = $namespace;
        return $this;
    }

    /**
    * Gets eventName
    *  **参数解释**： 事件的名称，标识具体的事件类型。 **取值范围**： 字符串类型，长度为1-128个字符。
    *
    * @return string|null
    */
    public function getEventName()
    {
        return $this->container['eventName'];
    }

    /**
    * Sets eventName
    *
    * @param string|null $eventName **参数解释**： 事件的名称，标识具体的事件类型。 **取值范围**： 字符串类型，长度为1-128个字符。
    *
    * @return $this
    */
    public function setEventName($eventName)
    {
        $this->container['eventName'] = $eventName;
        return $this;
    }

    /**
    * Gets eventType
    *  **参数解释**： 事件的类别，系统事件。 **取值范围**： - EVENT.SYS：系统事件
    *
    * @return string|null
    */
    public function getEventType()
    {
        return $this->container['eventType'];
    }

    /**
    * Sets eventType
    *
    * @param string|null $eventType **参数解释**： 事件的类别，系统事件。 **取值范围**： - EVENT.SYS：系统事件
    *
    * @return $this
    */
    public function setEventType($eventType)
    {
        $this->container['eventType'] = $eventType;
        return $this;
    }

    /**
    * Gets i18n
    *  i18n
    *
    * @return \HuaweiCloud\SDK\Ces\V2\Model\SystemEventI18n|null
    */
    public function getI18n()
    {
        return $this->container['i18n'];
    }

    /**
    * Sets i18n
    *
    * @param \HuaweiCloud\SDK\Ces\V2\Model\SystemEventI18n|null $i18n i18n
    *
    * @return $this
    */
    public function setI18n($i18n)
    {
        $this->container['i18n'] = $i18n;
        return $this;
    }

    /**
    * Returns true if offset exists. False otherwise.
    *
    * @param integer $offset Offset
    *
    * @return boolean
    */
    public function offsetExists($offset)
    {
        return isset($this->container[$offset]);
    }

    /**
    * Gets offset.
    *
    * @param integer $offset Offset
    *
    * @return mixed
    */
    public function offsetGet($offset)
    {
        return isset($this->container[$offset]) ? $this->container[$offset] : null;
    }

    /**
    * Sets value based on offset.
    *
    * @param integer $offset Offset
    * @param mixed   $value  Value to be set
    *
    * @return void
    */
    public function offsetSet($offset, $value)
    {
        if (is_null($offset)) {
                $this->container[] = $value;
            } else {
                $this->container[$offset] = $value;
        }
    }

    /**
    * Unsets offset.
    *
    * @param integer $offset Offset
    *
    * @return void
    */
    public function offsetUnset($offset)
    {
        unset($this->container[$offset]);
    }

    /**
    * Gets the string presentation of the object
    *
    * @return string
    */
    public function __toString()
    {
        return json_encode(
            ObjectSerializer::sanitizeForSerialization($this),
            JSON_PRETTY_PRINT
        );
    }
}

