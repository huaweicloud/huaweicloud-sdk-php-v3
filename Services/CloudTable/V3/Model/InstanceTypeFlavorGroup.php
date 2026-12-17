<?php

namespace HuaweiCloud\SDK\CloudTable\V3\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class InstanceTypeFlavorGroup implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'InstanceTypeFlavorGroup';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * instanceType  **参数解释**：节点类型，与创建集群请求中 cluster_instance_info.instance_type 取值一致。 **约束限制**：不涉及。 **取值范围**：hbase 为 hmaster、regionserver；doris 与 starrocks 为 frontend、backend； clickhouse 为 server、zookeeper。 **默认取值**：不涉及。
    * instanceNumRange  **参数解释**：该节点类型可创建的节点数量范围，与创建集群请求中 cluster_instance_info.instance_num 对应。 **约束限制**：不涉及。范围由引擎的副本与集群规模规则决定，实际可创建数量还受租户配额限制。 **取值范围**：形如 3-100 的区间字符串。 **默认取值**：不涉及。
    * volumeTypes  **参数解释**：该节点类型可选的磁盘类型列表，每种类型带有各可用区的售卖状态。 **约束限制**：不涉及。不同节点类型可选的磁盘类型可能不同，例如 clickhouse 的 zookeeper 节点仅支持部分磁盘类型。 **取值范围**：数组元素个数 0-32。 **默认取值**：不涉及，无可用磁盘类型时返回空数组。
    * flavors  **参数解释**：该节点类型下的规格列表。 **约束限制**：不涉及。 **取值范围**：数组元素个数 0-1024。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'instanceType' => 'string',
            'instanceNumRange' => 'string',
            'volumeTypes' => '\HuaweiCloud\SDK\CloudTable\V3\Model\VolumeTypeDetail[]',
            'flavors' => '\HuaweiCloud\SDK\CloudTable\V3\Model\FlavorDetail[]'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * instanceType  **参数解释**：节点类型，与创建集群请求中 cluster_instance_info.instance_type 取值一致。 **约束限制**：不涉及。 **取值范围**：hbase 为 hmaster、regionserver；doris 与 starrocks 为 frontend、backend； clickhouse 为 server、zookeeper。 **默认取值**：不涉及。
    * instanceNumRange  **参数解释**：该节点类型可创建的节点数量范围，与创建集群请求中 cluster_instance_info.instance_num 对应。 **约束限制**：不涉及。范围由引擎的副本与集群规模规则决定，实际可创建数量还受租户配额限制。 **取值范围**：形如 3-100 的区间字符串。 **默认取值**：不涉及。
    * volumeTypes  **参数解释**：该节点类型可选的磁盘类型列表，每种类型带有各可用区的售卖状态。 **约束限制**：不涉及。不同节点类型可选的磁盘类型可能不同，例如 clickhouse 的 zookeeper 节点仅支持部分磁盘类型。 **取值范围**：数组元素个数 0-32。 **默认取值**：不涉及，无可用磁盘类型时返回空数组。
    * flavors  **参数解释**：该节点类型下的规格列表。 **约束限制**：不涉及。 **取值范围**：数组元素个数 0-1024。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'instanceType' => null,
        'instanceNumRange' => null,
        'volumeTypes' => null,
        'flavors' => null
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
    * instanceType  **参数解释**：节点类型，与创建集群请求中 cluster_instance_info.instance_type 取值一致。 **约束限制**：不涉及。 **取值范围**：hbase 为 hmaster、regionserver；doris 与 starrocks 为 frontend、backend； clickhouse 为 server、zookeeper。 **默认取值**：不涉及。
    * instanceNumRange  **参数解释**：该节点类型可创建的节点数量范围，与创建集群请求中 cluster_instance_info.instance_num 对应。 **约束限制**：不涉及。范围由引擎的副本与集群规模规则决定，实际可创建数量还受租户配额限制。 **取值范围**：形如 3-100 的区间字符串。 **默认取值**：不涉及。
    * volumeTypes  **参数解释**：该节点类型可选的磁盘类型列表，每种类型带有各可用区的售卖状态。 **约束限制**：不涉及。不同节点类型可选的磁盘类型可能不同，例如 clickhouse 的 zookeeper 节点仅支持部分磁盘类型。 **取值范围**：数组元素个数 0-32。 **默认取值**：不涉及，无可用磁盘类型时返回空数组。
    * flavors  **参数解释**：该节点类型下的规格列表。 **约束限制**：不涉及。 **取值范围**：数组元素个数 0-1024。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'instanceType' => 'instance_type',
            'instanceNumRange' => 'instance_num_range',
            'volumeTypes' => 'volume_types',
            'flavors' => 'flavors'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * instanceType  **参数解释**：节点类型，与创建集群请求中 cluster_instance_info.instance_type 取值一致。 **约束限制**：不涉及。 **取值范围**：hbase 为 hmaster、regionserver；doris 与 starrocks 为 frontend、backend； clickhouse 为 server、zookeeper。 **默认取值**：不涉及。
    * instanceNumRange  **参数解释**：该节点类型可创建的节点数量范围，与创建集群请求中 cluster_instance_info.instance_num 对应。 **约束限制**：不涉及。范围由引擎的副本与集群规模规则决定，实际可创建数量还受租户配额限制。 **取值范围**：形如 3-100 的区间字符串。 **默认取值**：不涉及。
    * volumeTypes  **参数解释**：该节点类型可选的磁盘类型列表，每种类型带有各可用区的售卖状态。 **约束限制**：不涉及。不同节点类型可选的磁盘类型可能不同，例如 clickhouse 的 zookeeper 节点仅支持部分磁盘类型。 **取值范围**：数组元素个数 0-32。 **默认取值**：不涉及，无可用磁盘类型时返回空数组。
    * flavors  **参数解释**：该节点类型下的规格列表。 **约束限制**：不涉及。 **取值范围**：数组元素个数 0-1024。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $setters = [
            'instanceType' => 'setInstanceType',
            'instanceNumRange' => 'setInstanceNumRange',
            'volumeTypes' => 'setVolumeTypes',
            'flavors' => 'setFlavors'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * instanceType  **参数解释**：节点类型，与创建集群请求中 cluster_instance_info.instance_type 取值一致。 **约束限制**：不涉及。 **取值范围**：hbase 为 hmaster、regionserver；doris 与 starrocks 为 frontend、backend； clickhouse 为 server、zookeeper。 **默认取值**：不涉及。
    * instanceNumRange  **参数解释**：该节点类型可创建的节点数量范围，与创建集群请求中 cluster_instance_info.instance_num 对应。 **约束限制**：不涉及。范围由引擎的副本与集群规模规则决定，实际可创建数量还受租户配额限制。 **取值范围**：形如 3-100 的区间字符串。 **默认取值**：不涉及。
    * volumeTypes  **参数解释**：该节点类型可选的磁盘类型列表，每种类型带有各可用区的售卖状态。 **约束限制**：不涉及。不同节点类型可选的磁盘类型可能不同，例如 clickhouse 的 zookeeper 节点仅支持部分磁盘类型。 **取值范围**：数组元素个数 0-32。 **默认取值**：不涉及，无可用磁盘类型时返回空数组。
    * flavors  **参数解释**：该节点类型下的规格列表。 **约束限制**：不涉及。 **取值范围**：数组元素个数 0-1024。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $getters = [
            'instanceType' => 'getInstanceType',
            'instanceNumRange' => 'getInstanceNumRange',
            'volumeTypes' => 'getVolumeTypes',
            'flavors' => 'getFlavors'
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
    const INSTANCE_TYPE_HMASTER = 'hmaster';
    const INSTANCE_TYPE_REGIONSERVER = 'regionserver';
    const INSTANCE_TYPE_FRONTEND = 'frontend';
    const INSTANCE_TYPE_BACKEND = 'backend';
    const INSTANCE_TYPE_SERVER = 'server';
    const INSTANCE_TYPE_ZOOKEEPER = 'zookeeper';
    

    /**
    * Gets allowable values of the enum
    *
    * @return string[]
    */
    public function getInstanceTypeAllowableValues()
    {
        return [
            self::INSTANCE_TYPE_HMASTER,
            self::INSTANCE_TYPE_REGIONSERVER,
            self::INSTANCE_TYPE_FRONTEND,
            self::INSTANCE_TYPE_BACKEND,
            self::INSTANCE_TYPE_SERVER,
            self::INSTANCE_TYPE_ZOOKEEPER,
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
        $this->container['instanceType'] = isset($data['instanceType']) ? $data['instanceType'] : null;
        $this->container['instanceNumRange'] = isset($data['instanceNumRange']) ? $data['instanceNumRange'] : null;
        $this->container['volumeTypes'] = isset($data['volumeTypes']) ? $data['volumeTypes'] : null;
        $this->container['flavors'] = isset($data['flavors']) ? $data['flavors'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
        if ($this->container['instanceType'] === null) {
            $invalidProperties[] = "'instanceType' can't be null";
        }
            $allowedValues = $this->getInstanceTypeAllowableValues();
                if (!is_null($this->container['instanceType']) && !in_array($this->container['instanceType'], $allowedValues, true)) {
                $invalidProperties[] = sprintf(
                "invalid value for 'instanceType', must be one of '%s'",
                implode("', '", $allowedValues)
                );
            }

            if ((mb_strlen($this->container['instanceType']) > 32)) {
                $invalidProperties[] = "invalid value for 'instanceType', the character length must be smaller than or equal to 32.";
            }
            if ((mb_strlen($this->container['instanceType']) < 1)) {
                $invalidProperties[] = "invalid value for 'instanceType', the character length must be bigger than or equal to 1.";
            }
        if ($this->container['instanceNumRange'] === null) {
            $invalidProperties[] = "'instanceNumRange' can't be null";
        }
            if (!preg_match("/^[0-9]+-[0-9]+$/", $this->container['instanceNumRange'])) {
                $invalidProperties[] = "invalid value for 'instanceNumRange', must be conform to the pattern /^[0-9]+-[0-9]+$/.";
            }
        if ($this->container['volumeTypes'] === null) {
            $invalidProperties[] = "'volumeTypes' can't be null";
        }
        if ($this->container['flavors'] === null) {
            $invalidProperties[] = "'flavors' can't be null";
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
    * Gets instanceType
    *  **参数解释**：节点类型，与创建集群请求中 cluster_instance_info.instance_type 取值一致。 **约束限制**：不涉及。 **取值范围**：hbase 为 hmaster、regionserver；doris 与 starrocks 为 frontend、backend； clickhouse 为 server、zookeeper。 **默认取值**：不涉及。
    *
    * @return string
    */
    public function getInstanceType()
    {
        return $this->container['instanceType'];
    }

    /**
    * Sets instanceType
    *
    * @param string $instanceType **参数解释**：节点类型，与创建集群请求中 cluster_instance_info.instance_type 取值一致。 **约束限制**：不涉及。 **取值范围**：hbase 为 hmaster、regionserver；doris 与 starrocks 为 frontend、backend； clickhouse 为 server、zookeeper。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setInstanceType($instanceType)
    {
        $this->container['instanceType'] = $instanceType;
        return $this;
    }

    /**
    * Gets instanceNumRange
    *  **参数解释**：该节点类型可创建的节点数量范围，与创建集群请求中 cluster_instance_info.instance_num 对应。 **约束限制**：不涉及。范围由引擎的副本与集群规模规则决定，实际可创建数量还受租户配额限制。 **取值范围**：形如 3-100 的区间字符串。 **默认取值**：不涉及。
    *
    * @return string
    */
    public function getInstanceNumRange()
    {
        return $this->container['instanceNumRange'];
    }

    /**
    * Sets instanceNumRange
    *
    * @param string $instanceNumRange **参数解释**：该节点类型可创建的节点数量范围，与创建集群请求中 cluster_instance_info.instance_num 对应。 **约束限制**：不涉及。范围由引擎的副本与集群规模规则决定，实际可创建数量还受租户配额限制。 **取值范围**：形如 3-100 的区间字符串。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setInstanceNumRange($instanceNumRange)
    {
        $this->container['instanceNumRange'] = $instanceNumRange;
        return $this;
    }

    /**
    * Gets volumeTypes
    *  **参数解释**：该节点类型可选的磁盘类型列表，每种类型带有各可用区的售卖状态。 **约束限制**：不涉及。不同节点类型可选的磁盘类型可能不同，例如 clickhouse 的 zookeeper 节点仅支持部分磁盘类型。 **取值范围**：数组元素个数 0-32。 **默认取值**：不涉及，无可用磁盘类型时返回空数组。
    *
    * @return \HuaweiCloud\SDK\CloudTable\V3\Model\VolumeTypeDetail[]
    */
    public function getVolumeTypes()
    {
        return $this->container['volumeTypes'];
    }

    /**
    * Sets volumeTypes
    *
    * @param \HuaweiCloud\SDK\CloudTable\V3\Model\VolumeTypeDetail[] $volumeTypes **参数解释**：该节点类型可选的磁盘类型列表，每种类型带有各可用区的售卖状态。 **约束限制**：不涉及。不同节点类型可选的磁盘类型可能不同，例如 clickhouse 的 zookeeper 节点仅支持部分磁盘类型。 **取值范围**：数组元素个数 0-32。 **默认取值**：不涉及，无可用磁盘类型时返回空数组。
    *
    * @return $this
    */
    public function setVolumeTypes($volumeTypes)
    {
        $this->container['volumeTypes'] = $volumeTypes;
        return $this;
    }

    /**
    * Gets flavors
    *  **参数解释**：该节点类型下的规格列表。 **约束限制**：不涉及。 **取值范围**：数组元素个数 0-1024。 **默认取值**：不涉及。
    *
    * @return \HuaweiCloud\SDK\CloudTable\V3\Model\FlavorDetail[]
    */
    public function getFlavors()
    {
        return $this->container['flavors'];
    }

    /**
    * Sets flavors
    *
    * @param \HuaweiCloud\SDK\CloudTable\V3\Model\FlavorDetail[] $flavors **参数解释**：该节点类型下的规格列表。 **约束限制**：不涉及。 **取值范围**：数组元素个数 0-1024。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setFlavors($flavors)
    {
        $this->container['flavors'] = $flavors;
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

