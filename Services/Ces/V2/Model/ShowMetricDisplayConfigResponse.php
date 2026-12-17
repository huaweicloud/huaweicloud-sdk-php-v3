<?php

namespace HuaweiCloud\SDK\Ces\V2\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class ShowMetricDisplayConfigResponse implements ModelInterface, ArrayAccess
{
    use SdkResponse;
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'ShowMetricDisplayConfigResponse';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * storageRegion  **参数解释** 指标数据是否存储在当前区域。 **取值范围** - local：指标数据存储在当前区域。 - remote：指标数据存储不在当前区域[，请前往新加坡查看指标数据](tag:hk)。 - none：未对接CES,无相关数据。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'storageRegion' => 'string'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * storageRegion  **参数解释** 指标数据是否存储在当前区域。 **取值范围** - local：指标数据存储在当前区域。 - remote：指标数据存储不在当前区域[，请前往新加坡查看指标数据](tag:hk)。 - none：未对接CES,无相关数据。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'storageRegion' => null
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
    * storageRegion  **参数解释** 指标数据是否存储在当前区域。 **取值范围** - local：指标数据存储在当前区域。 - remote：指标数据存储不在当前区域[，请前往新加坡查看指标数据](tag:hk)。 - none：未对接CES,无相关数据。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'storageRegion' => 'storage_region'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * storageRegion  **参数解释** 指标数据是否存储在当前区域。 **取值范围** - local：指标数据存储在当前区域。 - remote：指标数据存储不在当前区域[，请前往新加坡查看指标数据](tag:hk)。 - none：未对接CES,无相关数据。
    *
    * @var string[]
    */
    protected static $setters = [
            'storageRegion' => 'setStorageRegion'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * storageRegion  **参数解释** 指标数据是否存储在当前区域。 **取值范围** - local：指标数据存储在当前区域。 - remote：指标数据存储不在当前区域[，请前往新加坡查看指标数据](tag:hk)。 - none：未对接CES,无相关数据。
    *
    * @var string[]
    */
    protected static $getters = [
            'storageRegion' => 'getStorageRegion'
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
    const STORAGE_REGION_LOCAL = 'local';
    const STORAGE_REGION_REMOTE = 'remote';
    const STORAGE_REGION_NONE = 'none';
    

    /**
    * Gets allowable values of the enum
    *
    * @return string[]
    */
    public function getStorageRegionAllowableValues()
    {
        return [
            self::STORAGE_REGION_LOCAL,
            self::STORAGE_REGION_REMOTE,
            self::STORAGE_REGION_NONE,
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
        $this->container['storageRegion'] = isset($data['storageRegion']) ? $data['storageRegion'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
            $allowedValues = $this->getStorageRegionAllowableValues();
                if (!is_null($this->container['storageRegion']) && !in_array($this->container['storageRegion'], $allowedValues, true)) {
                $invalidProperties[] = sprintf(
                "invalid value for 'storageRegion', must be one of '%s'",
                implode("', '", $allowedValues)
                );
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
    * Gets storageRegion
    *  **参数解释** 指标数据是否存储在当前区域。 **取值范围** - local：指标数据存储在当前区域。 - remote：指标数据存储不在当前区域[，请前往新加坡查看指标数据](tag:hk)。 - none：未对接CES,无相关数据。
    *
    * @return string|null
    */
    public function getStorageRegion()
    {
        return $this->container['storageRegion'];
    }

    /**
    * Sets storageRegion
    *
    * @param string|null $storageRegion **参数解释** 指标数据是否存储在当前区域。 **取值范围** - local：指标数据存储在当前区域。 - remote：指标数据存储不在当前区域[，请前往新加坡查看指标数据](tag:hk)。 - none：未对接CES,无相关数据。
    *
    * @return $this
    */
    public function setStorageRegion($storageRegion)
    {
        $this->container['storageRegion'] = $storageRegion;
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

