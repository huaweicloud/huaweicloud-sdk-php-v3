<?php

namespace HuaweiCloud\SDK\CloudTable\V3\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class ExpandClusterDiskRequestBody implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'ExpandClusterDiskRequestBody';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * instanceType  **参数解释**：扩容磁盘的节点类型。 **约束限制**：HBase集群仅regionserver支持磁盘容量扩容，hmaster不支持。 **取值范围**： - frontend：Doris与StarRocks的FE节点 - backend：Doris与StarRocks的BE节点 - regionserver：HBase的RegionServer节点 - server：ClickHouse的Server节点 - zookeeper：ClickHouse的ZooKeeper节点  **默认取值**：不涉及
    * diskSize  **参数解释**：扩容后的单盘容量，单位GB。 **约束限制**：必须大于当前单盘容量，且必须为100的整数倍（已开启增加磁盘能力的集群为10的整数倍）。 **取值范围**：1-30000，实际取值受上述引擎与节点类型约束。上限按节点类型区分：frontend不超过2000GB。ClickHouse的zookeeper不超过1000GB。HBase的regionserver不超过30000GB。Doris的backend、StarRocks的backend、ClickHouse的server不超过账号对应的配额上限。 **默认取值**：不涉及
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'instanceType' => 'string',
            'diskSize' => 'int'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * instanceType  **参数解释**：扩容磁盘的节点类型。 **约束限制**：HBase集群仅regionserver支持磁盘容量扩容，hmaster不支持。 **取值范围**： - frontend：Doris与StarRocks的FE节点 - backend：Doris与StarRocks的BE节点 - regionserver：HBase的RegionServer节点 - server：ClickHouse的Server节点 - zookeeper：ClickHouse的ZooKeeper节点  **默认取值**：不涉及
    * diskSize  **参数解释**：扩容后的单盘容量，单位GB。 **约束限制**：必须大于当前单盘容量，且必须为100的整数倍（已开启增加磁盘能力的集群为10的整数倍）。 **取值范围**：1-30000，实际取值受上述引擎与节点类型约束。上限按节点类型区分：frontend不超过2000GB。ClickHouse的zookeeper不超过1000GB。HBase的regionserver不超过30000GB。Doris的backend、StarRocks的backend、ClickHouse的server不超过账号对应的配额上限。 **默认取值**：不涉及
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'instanceType' => null,
        'diskSize' => 'int32'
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
    * instanceType  **参数解释**：扩容磁盘的节点类型。 **约束限制**：HBase集群仅regionserver支持磁盘容量扩容，hmaster不支持。 **取值范围**： - frontend：Doris与StarRocks的FE节点 - backend：Doris与StarRocks的BE节点 - regionserver：HBase的RegionServer节点 - server：ClickHouse的Server节点 - zookeeper：ClickHouse的ZooKeeper节点  **默认取值**：不涉及
    * diskSize  **参数解释**：扩容后的单盘容量，单位GB。 **约束限制**：必须大于当前单盘容量，且必须为100的整数倍（已开启增加磁盘能力的集群为10的整数倍）。 **取值范围**：1-30000，实际取值受上述引擎与节点类型约束。上限按节点类型区分：frontend不超过2000GB。ClickHouse的zookeeper不超过1000GB。HBase的regionserver不超过30000GB。Doris的backend、StarRocks的backend、ClickHouse的server不超过账号对应的配额上限。 **默认取值**：不涉及
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'instanceType' => 'instance_type',
            'diskSize' => 'disk_size'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * instanceType  **参数解释**：扩容磁盘的节点类型。 **约束限制**：HBase集群仅regionserver支持磁盘容量扩容，hmaster不支持。 **取值范围**： - frontend：Doris与StarRocks的FE节点 - backend：Doris与StarRocks的BE节点 - regionserver：HBase的RegionServer节点 - server：ClickHouse的Server节点 - zookeeper：ClickHouse的ZooKeeper节点  **默认取值**：不涉及
    * diskSize  **参数解释**：扩容后的单盘容量，单位GB。 **约束限制**：必须大于当前单盘容量，且必须为100的整数倍（已开启增加磁盘能力的集群为10的整数倍）。 **取值范围**：1-30000，实际取值受上述引擎与节点类型约束。上限按节点类型区分：frontend不超过2000GB。ClickHouse的zookeeper不超过1000GB。HBase的regionserver不超过30000GB。Doris的backend、StarRocks的backend、ClickHouse的server不超过账号对应的配额上限。 **默认取值**：不涉及
    *
    * @var string[]
    */
    protected static $setters = [
            'instanceType' => 'setInstanceType',
            'diskSize' => 'setDiskSize'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * instanceType  **参数解释**：扩容磁盘的节点类型。 **约束限制**：HBase集群仅regionserver支持磁盘容量扩容，hmaster不支持。 **取值范围**： - frontend：Doris与StarRocks的FE节点 - backend：Doris与StarRocks的BE节点 - regionserver：HBase的RegionServer节点 - server：ClickHouse的Server节点 - zookeeper：ClickHouse的ZooKeeper节点  **默认取值**：不涉及
    * diskSize  **参数解释**：扩容后的单盘容量，单位GB。 **约束限制**：必须大于当前单盘容量，且必须为100的整数倍（已开启增加磁盘能力的集群为10的整数倍）。 **取值范围**：1-30000，实际取值受上述引擎与节点类型约束。上限按节点类型区分：frontend不超过2000GB。ClickHouse的zookeeper不超过1000GB。HBase的regionserver不超过30000GB。Doris的backend、StarRocks的backend、ClickHouse的server不超过账号对应的配额上限。 **默认取值**：不涉及
    *
    * @var string[]
    */
    protected static $getters = [
            'instanceType' => 'getInstanceType',
            'diskSize' => 'getDiskSize'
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
    const INSTANCE_TYPE_FRONTEND = 'frontend';
    const INSTANCE_TYPE_BACKEND = 'backend';
    const INSTANCE_TYPE_REGIONSERVER = 'regionserver';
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
            self::INSTANCE_TYPE_FRONTEND,
            self::INSTANCE_TYPE_BACKEND,
            self::INSTANCE_TYPE_REGIONSERVER,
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
        $this->container['diskSize'] = isset($data['diskSize']) ? $data['diskSize'] : null;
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

        if ($this->container['diskSize'] === null) {
            $invalidProperties[] = "'diskSize' can't be null";
        }
            if (($this->container['diskSize'] > 30000)) {
                $invalidProperties[] = "invalid value for 'diskSize', must be smaller than or equal to 30000.";
            }
            if (($this->container['diskSize'] < 1)) {
                $invalidProperties[] = "invalid value for 'diskSize', must be bigger than or equal to 1.";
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
    *  **参数解释**：扩容磁盘的节点类型。 **约束限制**：HBase集群仅regionserver支持磁盘容量扩容，hmaster不支持。 **取值范围**： - frontend：Doris与StarRocks的FE节点 - backend：Doris与StarRocks的BE节点 - regionserver：HBase的RegionServer节点 - server：ClickHouse的Server节点 - zookeeper：ClickHouse的ZooKeeper节点  **默认取值**：不涉及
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
    * @param string $instanceType **参数解释**：扩容磁盘的节点类型。 **约束限制**：HBase集群仅regionserver支持磁盘容量扩容，hmaster不支持。 **取值范围**： - frontend：Doris与StarRocks的FE节点 - backend：Doris与StarRocks的BE节点 - regionserver：HBase的RegionServer节点 - server：ClickHouse的Server节点 - zookeeper：ClickHouse的ZooKeeper节点  **默认取值**：不涉及
    *
    * @return $this
    */
    public function setInstanceType($instanceType)
    {
        $this->container['instanceType'] = $instanceType;
        return $this;
    }

    /**
    * Gets diskSize
    *  **参数解释**：扩容后的单盘容量，单位GB。 **约束限制**：必须大于当前单盘容量，且必须为100的整数倍（已开启增加磁盘能力的集群为10的整数倍）。 **取值范围**：1-30000，实际取值受上述引擎与节点类型约束。上限按节点类型区分：frontend不超过2000GB。ClickHouse的zookeeper不超过1000GB。HBase的regionserver不超过30000GB。Doris的backend、StarRocks的backend、ClickHouse的server不超过账号对应的配额上限。 **默认取值**：不涉及
    *
    * @return int
    */
    public function getDiskSize()
    {
        return $this->container['diskSize'];
    }

    /**
    * Sets diskSize
    *
    * @param int $diskSize **参数解释**：扩容后的单盘容量，单位GB。 **约束限制**：必须大于当前单盘容量，且必须为100的整数倍（已开启增加磁盘能力的集群为10的整数倍）。 **取值范围**：1-30000，实际取值受上述引擎与节点类型约束。上限按节点类型区分：frontend不超过2000GB。ClickHouse的zookeeper不超过1000GB。HBase的regionserver不超过30000GB。Doris的backend、StarRocks的backend、ClickHouse的server不超过账号对应的配额上限。 **默认取值**：不涉及
    *
    * @return $this
    */
    public function setDiskSize($diskSize)
    {
        $this->container['diskSize'] = $diskSize;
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

