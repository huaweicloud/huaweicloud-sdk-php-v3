<?php

namespace HuaweiCloud\SDK\Ces\V2\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class SystemEventI18n implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'SystemEventI18n';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * eventType  **参数解释**： 事件类别的国际化显示文本。 **取值范围**： 字符串类型，长度为1-128个字符。
    * eventName  **参数解释**： 事件名称的中文显示文本。 **取值范围**： 字符串类型，长度为1-128个字符。
    * namespace  **参数解释**： 云服务命名空间的国际化显示文本。 **取值范围**： 字符串类型，长度为1-128个字符。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'eventType' => 'string',
            'eventName' => 'string',
            'namespace' => 'string'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * eventType  **参数解释**： 事件类别的国际化显示文本。 **取值范围**： 字符串类型，长度为1-128个字符。
    * eventName  **参数解释**： 事件名称的中文显示文本。 **取值范围**： 字符串类型，长度为1-128个字符。
    * namespace  **参数解释**： 云服务命名空间的国际化显示文本。 **取值范围**： 字符串类型，长度为1-128个字符。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'eventType' => null,
        'eventName' => null,
        'namespace' => null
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
    * eventType  **参数解释**： 事件类别的国际化显示文本。 **取值范围**： 字符串类型，长度为1-128个字符。
    * eventName  **参数解释**： 事件名称的中文显示文本。 **取值范围**： 字符串类型，长度为1-128个字符。
    * namespace  **参数解释**： 云服务命名空间的国际化显示文本。 **取值范围**： 字符串类型，长度为1-128个字符。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'eventType' => 'event_type',
            'eventName' => 'event_name',
            'namespace' => 'namespace'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * eventType  **参数解释**： 事件类别的国际化显示文本。 **取值范围**： 字符串类型，长度为1-128个字符。
    * eventName  **参数解释**： 事件名称的中文显示文本。 **取值范围**： 字符串类型，长度为1-128个字符。
    * namespace  **参数解释**： 云服务命名空间的国际化显示文本。 **取值范围**： 字符串类型，长度为1-128个字符。
    *
    * @var string[]
    */
    protected static $setters = [
            'eventType' => 'setEventType',
            'eventName' => 'setEventName',
            'namespace' => 'setNamespace'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * eventType  **参数解释**： 事件类别的国际化显示文本。 **取值范围**： 字符串类型，长度为1-128个字符。
    * eventName  **参数解释**： 事件名称的中文显示文本。 **取值范围**： 字符串类型，长度为1-128个字符。
    * namespace  **参数解释**： 云服务命名空间的国际化显示文本。 **取值范围**： 字符串类型，长度为1-128个字符。
    *
    * @var string[]
    */
    protected static $getters = [
            'eventType' => 'getEventType',
            'eventName' => 'getEventName',
            'namespace' => 'getNamespace'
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
        $this->container['eventType'] = isset($data['eventType']) ? $data['eventType'] : null;
        $this->container['eventName'] = isset($data['eventName']) ? $data['eventName'] : null;
        $this->container['namespace'] = isset($data['namespace']) ? $data['namespace'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
            if (!is_null($this->container['eventType']) && (mb_strlen($this->container['eventType']) > 128)) {
                $invalidProperties[] = "invalid value for 'eventType', the character length must be smaller than or equal to 128.";
            }
            if (!is_null($this->container['eventType']) && (mb_strlen($this->container['eventType']) < 1)) {
                $invalidProperties[] = "invalid value for 'eventType', the character length must be bigger than or equal to 1.";
            }
            if (!is_null($this->container['eventName']) && (mb_strlen($this->container['eventName']) > 128)) {
                $invalidProperties[] = "invalid value for 'eventName', the character length must be smaller than or equal to 128.";
            }
            if (!is_null($this->container['eventName']) && (mb_strlen($this->container['eventName']) < 1)) {
                $invalidProperties[] = "invalid value for 'eventName', the character length must be bigger than or equal to 1.";
            }
            if (!is_null($this->container['namespace']) && (mb_strlen($this->container['namespace']) > 128)) {
                $invalidProperties[] = "invalid value for 'namespace', the character length must be smaller than or equal to 128.";
            }
            if (!is_null($this->container['namespace']) && (mb_strlen($this->container['namespace']) < 1)) {
                $invalidProperties[] = "invalid value for 'namespace', the character length must be bigger than or equal to 1.";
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
    * Gets eventType
    *  **参数解释**： 事件类别的国际化显示文本。 **取值范围**： 字符串类型，长度为1-128个字符。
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
    * @param string|null $eventType **参数解释**： 事件类别的国际化显示文本。 **取值范围**： 字符串类型，长度为1-128个字符。
    *
    * @return $this
    */
    public function setEventType($eventType)
    {
        $this->container['eventType'] = $eventType;
        return $this;
    }

    /**
    * Gets eventName
    *  **参数解释**： 事件名称的中文显示文本。 **取值范围**： 字符串类型，长度为1-128个字符。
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
    * @param string|null $eventName **参数解释**： 事件名称的中文显示文本。 **取值范围**： 字符串类型，长度为1-128个字符。
    *
    * @return $this
    */
    public function setEventName($eventName)
    {
        $this->container['eventName'] = $eventName;
        return $this;
    }

    /**
    * Gets namespace
    *  **参数解释**： 云服务命名空间的国际化显示文本。 **取值范围**： 字符串类型，长度为1-128个字符。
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
    * @param string|null $namespace **参数解释**： 云服务命名空间的国际化显示文本。 **取值范围**： 字符串类型，长度为1-128个字符。
    *
    * @return $this
    */
    public function setNamespace($namespace)
    {
        $this->container['namespace'] = $namespace;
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

