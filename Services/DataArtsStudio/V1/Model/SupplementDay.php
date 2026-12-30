<?php

namespace HuaweiCloud\SDK\DataArtsStudio\V1\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class SupplementDay implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'SupplementDay';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * day  **参数解释**： 补数据业务日期，13位毫秒时间戳（当天0点）。 **取值范围**： 13位毫秒时间戳。
    * status  **参数解释**： 补数据天状态。 **取值范围**： - SUCCESS：成功 - RUNNING：运行中 - WAITING：等待 - FAIL：失败 - EXCEPTION：运行异常
    * zoneOffset  **参数解释**： 时区偏移。 **取值范围**： 形如+08:00的时区偏移。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'day' => 'int',
            'status' => 'string',
            'zoneOffset' => 'string'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * day  **参数解释**： 补数据业务日期，13位毫秒时间戳（当天0点）。 **取值范围**： 13位毫秒时间戳。
    * status  **参数解释**： 补数据天状态。 **取值范围**： - SUCCESS：成功 - RUNNING：运行中 - WAITING：等待 - FAIL：失败 - EXCEPTION：运行异常
    * zoneOffset  **参数解释**： 时区偏移。 **取值范围**： 形如+08:00的时区偏移。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'day' => 'int64',
        'status' => null,
        'zoneOffset' => null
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
    * day  **参数解释**： 补数据业务日期，13位毫秒时间戳（当天0点）。 **取值范围**： 13位毫秒时间戳。
    * status  **参数解释**： 补数据天状态。 **取值范围**： - SUCCESS：成功 - RUNNING：运行中 - WAITING：等待 - FAIL：失败 - EXCEPTION：运行异常
    * zoneOffset  **参数解释**： 时区偏移。 **取值范围**： 形如+08:00的时区偏移。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'day' => 'day',
            'status' => 'status',
            'zoneOffset' => 'zone_offset'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * day  **参数解释**： 补数据业务日期，13位毫秒时间戳（当天0点）。 **取值范围**： 13位毫秒时间戳。
    * status  **参数解释**： 补数据天状态。 **取值范围**： - SUCCESS：成功 - RUNNING：运行中 - WAITING：等待 - FAIL：失败 - EXCEPTION：运行异常
    * zoneOffset  **参数解释**： 时区偏移。 **取值范围**： 形如+08:00的时区偏移。
    *
    * @var string[]
    */
    protected static $setters = [
            'day' => 'setDay',
            'status' => 'setStatus',
            'zoneOffset' => 'setZoneOffset'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * day  **参数解释**： 补数据业务日期，13位毫秒时间戳（当天0点）。 **取值范围**： 13位毫秒时间戳。
    * status  **参数解释**： 补数据天状态。 **取值范围**： - SUCCESS：成功 - RUNNING：运行中 - WAITING：等待 - FAIL：失败 - EXCEPTION：运行异常
    * zoneOffset  **参数解释**： 时区偏移。 **取值范围**： 形如+08:00的时区偏移。
    *
    * @var string[]
    */
    protected static $getters = [
            'day' => 'getDay',
            'status' => 'getStatus',
            'zoneOffset' => 'getZoneOffset'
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
        $this->container['day'] = isset($data['day']) ? $data['day'] : null;
        $this->container['status'] = isset($data['status']) ? $data['status'] : null;
        $this->container['zoneOffset'] = isset($data['zoneOffset']) ? $data['zoneOffset'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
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
    * Gets day
    *  **参数解释**： 补数据业务日期，13位毫秒时间戳（当天0点）。 **取值范围**： 13位毫秒时间戳。
    *
    * @return int|null
    */
    public function getDay()
    {
        return $this->container['day'];
    }

    /**
    * Sets day
    *
    * @param int|null $day **参数解释**： 补数据业务日期，13位毫秒时间戳（当天0点）。 **取值范围**： 13位毫秒时间戳。
    *
    * @return $this
    */
    public function setDay($day)
    {
        $this->container['day'] = $day;
        return $this;
    }

    /**
    * Gets status
    *  **参数解释**： 补数据天状态。 **取值范围**： - SUCCESS：成功 - RUNNING：运行中 - WAITING：等待 - FAIL：失败 - EXCEPTION：运行异常
    *
    * @return string|null
    */
    public function getStatus()
    {
        return $this->container['status'];
    }

    /**
    * Sets status
    *
    * @param string|null $status **参数解释**： 补数据天状态。 **取值范围**： - SUCCESS：成功 - RUNNING：运行中 - WAITING：等待 - FAIL：失败 - EXCEPTION：运行异常
    *
    * @return $this
    */
    public function setStatus($status)
    {
        $this->container['status'] = $status;
        return $this;
    }

    /**
    * Gets zoneOffset
    *  **参数解释**： 时区偏移。 **取值范围**： 形如+08:00的时区偏移。
    *
    * @return string|null
    */
    public function getZoneOffset()
    {
        return $this->container['zoneOffset'];
    }

    /**
    * Sets zoneOffset
    *
    * @param string|null $zoneOffset **参数解释**： 时区偏移。 **取值范围**： 形如+08:00的时区偏移。
    *
    * @return $this
    */
    public function setZoneOffset($zoneOffset)
    {
        $this->container['zoneOffset'] = $zoneOffset;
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

