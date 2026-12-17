<?php

namespace HuaweiCloud\SDK\Ces\V2\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class ListServiceEventMetaResponse implements ModelInterface, ArrayAccess
{
    use SdkResponse;
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'ListServiceEventMetaResponse';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * systemEvents  **参数解释**： 云服务事件列表响应体，包含云服务系统事件的详细信息。
    * count  **参数解释**： 查询记录总数。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'systemEvents' => '\HuaweiCloud\SDK\Ces\V2\Model\SystemEvent[]',
            'count' => 'int'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * systemEvents  **参数解释**： 云服务事件列表响应体，包含云服务系统事件的详细信息。
    * count  **参数解释**： 查询记录总数。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'systemEvents' => null,
        'count' => null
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
    * systemEvents  **参数解释**： 云服务事件列表响应体，包含云服务系统事件的详细信息。
    * count  **参数解释**： 查询记录总数。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'systemEvents' => 'system_events',
            'count' => 'count'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * systemEvents  **参数解释**： 云服务事件列表响应体，包含云服务系统事件的详细信息。
    * count  **参数解释**： 查询记录总数。
    *
    * @var string[]
    */
    protected static $setters = [
            'systemEvents' => 'setSystemEvents',
            'count' => 'setCount'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * systemEvents  **参数解释**： 云服务事件列表响应体，包含云服务系统事件的详细信息。
    * count  **参数解释**： 查询记录总数。
    *
    * @var string[]
    */
    protected static $getters = [
            'systemEvents' => 'getSystemEvents',
            'count' => 'getCount'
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
        $this->container['systemEvents'] = isset($data['systemEvents']) ? $data['systemEvents'] : null;
        $this->container['count'] = isset($data['count']) ? $data['count'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
            if (!is_null($this->container['count']) && ($this->container['count'] > 999999999)) {
                $invalidProperties[] = "invalid value for 'count', must be smaller than or equal to 999999999.";
            }
            if (!is_null($this->container['count']) && ($this->container['count'] < 0)) {
                $invalidProperties[] = "invalid value for 'count', must be bigger than or equal to 0.";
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
    * Gets systemEvents
    *  **参数解释**： 云服务事件列表响应体，包含云服务系统事件的详细信息。
    *
    * @return \HuaweiCloud\SDK\Ces\V2\Model\SystemEvent[]|null
    */
    public function getSystemEvents()
    {
        return $this->container['systemEvents'];
    }

    /**
    * Sets systemEvents
    *
    * @param \HuaweiCloud\SDK\Ces\V2\Model\SystemEvent[]|null $systemEvents **参数解释**： 云服务事件列表响应体，包含云服务系统事件的详细信息。
    *
    * @return $this
    */
    public function setSystemEvents($systemEvents)
    {
        $this->container['systemEvents'] = $systemEvents;
        return $this;
    }

    /**
    * Gets count
    *  **参数解释**： 查询记录总数。
    *
    * @return int|null
    */
    public function getCount()
    {
        return $this->container['count'];
    }

    /**
    * Sets count
    *
    * @param int|null $count **参数解释**： 查询记录总数。
    *
    * @return $this
    */
    public function setCount($count)
    {
        $this->container['count'] = $count;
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

