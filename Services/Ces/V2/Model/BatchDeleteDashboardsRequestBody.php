<?php

namespace HuaweiCloud\SDK\Ces\V2\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class BatchDeleteDashboardsRequestBody implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'BatchDeleteDashboardsRequestBody';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * dashboardIds  **参数解释**： 监控看板ID列表。 **约束限制**： 包含的监控看板ID对象个数为1到50。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'dashboardIds' => 'string[]'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * dashboardIds  **参数解释**： 监控看板ID列表。 **约束限制**： 包含的监控看板ID对象个数为1到50。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'dashboardIds' => null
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
    * dashboardIds  **参数解释**： 监控看板ID列表。 **约束限制**： 包含的监控看板ID对象个数为1到50。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'dashboardIds' => 'dashboard_ids'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * dashboardIds  **参数解释**： 监控看板ID列表。 **约束限制**： 包含的监控看板ID对象个数为1到50。
    *
    * @var string[]
    */
    protected static $setters = [
            'dashboardIds' => 'setDashboardIds'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * dashboardIds  **参数解释**： 监控看板ID列表。 **约束限制**： 包含的监控看板ID对象个数为1到50。
    *
    * @var string[]
    */
    protected static $getters = [
            'dashboardIds' => 'getDashboardIds'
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
        $this->container['dashboardIds'] = isset($data['dashboardIds']) ? $data['dashboardIds'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
        if ($this->container['dashboardIds'] === null) {
            $invalidProperties[] = "'dashboardIds' can't be null";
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
    * Gets dashboardIds
    *  **参数解释**： 监控看板ID列表。 **约束限制**： 包含的监控看板ID对象个数为1到50。
    *
    * @return string[]
    */
    public function getDashboardIds()
    {
        return $this->container['dashboardIds'];
    }

    /**
    * Sets dashboardIds
    *
    * @param string[] $dashboardIds **参数解释**： 监控看板ID列表。 **约束限制**： 包含的监控看板ID对象个数为1到50。
    *
    * @return $this
    */
    public function setDashboardIds($dashboardIds)
    {
        $this->container['dashboardIds'] = $dashboardIds;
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

