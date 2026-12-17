<?php

namespace HuaweiCloud\SDK\CloudTable\V3\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class VolumeTypeDetail implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'VolumeTypeDetail';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * volumeType  **参数解释**：磁盘类型，与创建集群请求中 cluster_instance_info.volume_type 取值一致。 **约束限制**：不涉及。 **取值范围**：COMMON（普通IO）、HIGH（高IO）、NORMALHIGH（通用型SSD）、ULTRAHIGH（超高IO）、EXTREMEHIGH（极速型SSD）。 **默认取值**：不涉及。
    * azStatus  **参数解释**：该磁盘类型在本区域各可用区的售卖状态，每个元素是以可用区编码为键、售卖状态为值的对象。 **约束限制**：不涉及。数组覆盖本区域全部可用区，不支持该磁盘类型的可用区状态为 sellout。 **取值范围**：数组元素个数 1-64；值取 normal（可售）、sellout（当前不可售）。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'volumeType' => 'string',
            'azStatus' => 'map[string,string][]'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * volumeType  **参数解释**：磁盘类型，与创建集群请求中 cluster_instance_info.volume_type 取值一致。 **约束限制**：不涉及。 **取值范围**：COMMON（普通IO）、HIGH（高IO）、NORMALHIGH（通用型SSD）、ULTRAHIGH（超高IO）、EXTREMEHIGH（极速型SSD）。 **默认取值**：不涉及。
    * azStatus  **参数解释**：该磁盘类型在本区域各可用区的售卖状态，每个元素是以可用区编码为键、售卖状态为值的对象。 **约束限制**：不涉及。数组覆盖本区域全部可用区，不支持该磁盘类型的可用区状态为 sellout。 **取值范围**：数组元素个数 1-64；值取 normal（可售）、sellout（当前不可售）。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'volumeType' => null,
        'azStatus' => null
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
    * volumeType  **参数解释**：磁盘类型，与创建集群请求中 cluster_instance_info.volume_type 取值一致。 **约束限制**：不涉及。 **取值范围**：COMMON（普通IO）、HIGH（高IO）、NORMALHIGH（通用型SSD）、ULTRAHIGH（超高IO）、EXTREMEHIGH（极速型SSD）。 **默认取值**：不涉及。
    * azStatus  **参数解释**：该磁盘类型在本区域各可用区的售卖状态，每个元素是以可用区编码为键、售卖状态为值的对象。 **约束限制**：不涉及。数组覆盖本区域全部可用区，不支持该磁盘类型的可用区状态为 sellout。 **取值范围**：数组元素个数 1-64；值取 normal（可售）、sellout（当前不可售）。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'volumeType' => 'volume_type',
            'azStatus' => 'az_status'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * volumeType  **参数解释**：磁盘类型，与创建集群请求中 cluster_instance_info.volume_type 取值一致。 **约束限制**：不涉及。 **取值范围**：COMMON（普通IO）、HIGH（高IO）、NORMALHIGH（通用型SSD）、ULTRAHIGH（超高IO）、EXTREMEHIGH（极速型SSD）。 **默认取值**：不涉及。
    * azStatus  **参数解释**：该磁盘类型在本区域各可用区的售卖状态，每个元素是以可用区编码为键、售卖状态为值的对象。 **约束限制**：不涉及。数组覆盖本区域全部可用区，不支持该磁盘类型的可用区状态为 sellout。 **取值范围**：数组元素个数 1-64；值取 normal（可售）、sellout（当前不可售）。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $setters = [
            'volumeType' => 'setVolumeType',
            'azStatus' => 'setAzStatus'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * volumeType  **参数解释**：磁盘类型，与创建集群请求中 cluster_instance_info.volume_type 取值一致。 **约束限制**：不涉及。 **取值范围**：COMMON（普通IO）、HIGH（高IO）、NORMALHIGH（通用型SSD）、ULTRAHIGH（超高IO）、EXTREMEHIGH（极速型SSD）。 **默认取值**：不涉及。
    * azStatus  **参数解释**：该磁盘类型在本区域各可用区的售卖状态，每个元素是以可用区编码为键、售卖状态为值的对象。 **约束限制**：不涉及。数组覆盖本区域全部可用区，不支持该磁盘类型的可用区状态为 sellout。 **取值范围**：数组元素个数 1-64；值取 normal（可售）、sellout（当前不可售）。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $getters = [
            'volumeType' => 'getVolumeType',
            'azStatus' => 'getAzStatus'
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
    const VOLUME_TYPE_COMMON = 'COMMON';
    const VOLUME_TYPE_HIGH = 'HIGH';
    const VOLUME_TYPE_NORMALHIGH = 'NORMALHIGH';
    const VOLUME_TYPE_ULTRAHIGH = 'ULTRAHIGH';
    const VOLUME_TYPE_EXTREMEHIGH = 'EXTREMEHIGH';
    

    /**
    * Gets allowable values of the enum
    *
    * @return string[]
    */
    public function getVolumeTypeAllowableValues()
    {
        return [
            self::VOLUME_TYPE_COMMON,
            self::VOLUME_TYPE_HIGH,
            self::VOLUME_TYPE_NORMALHIGH,
            self::VOLUME_TYPE_ULTRAHIGH,
            self::VOLUME_TYPE_EXTREMEHIGH,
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
        $this->container['volumeType'] = isset($data['volumeType']) ? $data['volumeType'] : null;
        $this->container['azStatus'] = isset($data['azStatus']) ? $data['azStatus'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
        if ($this->container['volumeType'] === null) {
            $invalidProperties[] = "'volumeType' can't be null";
        }
            $allowedValues = $this->getVolumeTypeAllowableValues();
                if (!is_null($this->container['volumeType']) && !in_array($this->container['volumeType'], $allowedValues, true)) {
                $invalidProperties[] = sprintf(
                "invalid value for 'volumeType', must be one of '%s'",
                implode("', '", $allowedValues)
                );
            }

            if ((mb_strlen($this->container['volumeType']) > 32)) {
                $invalidProperties[] = "invalid value for 'volumeType', the character length must be smaller than or equal to 32.";
            }
            if ((mb_strlen($this->container['volumeType']) < 1)) {
                $invalidProperties[] = "invalid value for 'volumeType', the character length must be bigger than or equal to 1.";
            }
        if ($this->container['azStatus'] === null) {
            $invalidProperties[] = "'azStatus' can't be null";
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
    * Gets volumeType
    *  **参数解释**：磁盘类型，与创建集群请求中 cluster_instance_info.volume_type 取值一致。 **约束限制**：不涉及。 **取值范围**：COMMON（普通IO）、HIGH（高IO）、NORMALHIGH（通用型SSD）、ULTRAHIGH（超高IO）、EXTREMEHIGH（极速型SSD）。 **默认取值**：不涉及。
    *
    * @return string
    */
    public function getVolumeType()
    {
        return $this->container['volumeType'];
    }

    /**
    * Sets volumeType
    *
    * @param string $volumeType **参数解释**：磁盘类型，与创建集群请求中 cluster_instance_info.volume_type 取值一致。 **约束限制**：不涉及。 **取值范围**：COMMON（普通IO）、HIGH（高IO）、NORMALHIGH（通用型SSD）、ULTRAHIGH（超高IO）、EXTREMEHIGH（极速型SSD）。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setVolumeType($volumeType)
    {
        $this->container['volumeType'] = $volumeType;
        return $this;
    }

    /**
    * Gets azStatus
    *  **参数解释**：该磁盘类型在本区域各可用区的售卖状态，每个元素是以可用区编码为键、售卖状态为值的对象。 **约束限制**：不涉及。数组覆盖本区域全部可用区，不支持该磁盘类型的可用区状态为 sellout。 **取值范围**：数组元素个数 1-64；值取 normal（可售）、sellout（当前不可售）。 **默认取值**：不涉及。
    *
    * @return map[string,string][]
    */
    public function getAzStatus()
    {
        return $this->container['azStatus'];
    }

    /**
    * Sets azStatus
    *
    * @param map[string,string][] $azStatus **参数解释**：该磁盘类型在本区域各可用区的售卖状态，每个元素是以可用区编码为键、售卖状态为值的对象。 **约束限制**：不涉及。数组覆盖本区域全部可用区，不支持该磁盘类型的可用区状态为 sellout。 **取值范围**：数组元素个数 1-64；值取 normal（可售）、sellout（当前不可售）。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setAzStatus($azStatus)
    {
        $this->container['azStatus'] = $azStatus;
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

