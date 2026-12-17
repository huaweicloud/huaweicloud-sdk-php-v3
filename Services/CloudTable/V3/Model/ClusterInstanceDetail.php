<?php

namespace HuaweiCloud\SDK\CloudTable\V3\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class ClusterInstanceDetail implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'ClusterInstanceDetail';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * instanceName  **参数解释**：实例名称。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    * instanceIp  **参数解释**：实例业务 IP。 **约束限制**：不涉及。 **取值范围**：IPv4 点分十进制地址。 **默认取值**：不涉及。
    * instanceId  **参数解释**：实例ID。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    * instanceType  **参数解释**：节点类型。 **约束限制**：不涉及。 **取值范围**：hmaster 表示 HBase 主节点；regionserver 表示 HBase 数据节点； zookeeper 表示 ZooKeeper 协调节点（HBase 与 ClickHouse 共用）；backend 表示 Doris、StarRocks 的后端节点； frontend 表示 Doris、StarRocks 的前端节点；server 表示 ClickHouse 服务节点。 **默认取值**：不涉及。
    * isMasterNode  **参数解释**：是否为主节点。 **约束限制**：不涉及。 **取值范围**：true、false。 **默认取值**：false。
    * isLastDecommissed  **参数解释**：是否参与最近一次缩容。 **约束限制**：不涉及。 **取值范围**：true、false。 **默认取值**：false。
    * lastDecommissedStatus  **参数解释**：最近一次缩容的状态。 **约束限制**：不涉及。 **取值范围**：200（缩容成功）、300（缩容失败）。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'instanceName' => 'string',
            'instanceIp' => 'string',
            'instanceId' => 'string',
            'instanceType' => 'string',
            'isMasterNode' => 'bool',
            'isLastDecommissed' => 'bool',
            'lastDecommissedStatus' => 'string'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * instanceName  **参数解释**：实例名称。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    * instanceIp  **参数解释**：实例业务 IP。 **约束限制**：不涉及。 **取值范围**：IPv4 点分十进制地址。 **默认取值**：不涉及。
    * instanceId  **参数解释**：实例ID。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    * instanceType  **参数解释**：节点类型。 **约束限制**：不涉及。 **取值范围**：hmaster 表示 HBase 主节点；regionserver 表示 HBase 数据节点； zookeeper 表示 ZooKeeper 协调节点（HBase 与 ClickHouse 共用）；backend 表示 Doris、StarRocks 的后端节点； frontend 表示 Doris、StarRocks 的前端节点；server 表示 ClickHouse 服务节点。 **默认取值**：不涉及。
    * isMasterNode  **参数解释**：是否为主节点。 **约束限制**：不涉及。 **取值范围**：true、false。 **默认取值**：false。
    * isLastDecommissed  **参数解释**：是否参与最近一次缩容。 **约束限制**：不涉及。 **取值范围**：true、false。 **默认取值**：false。
    * lastDecommissedStatus  **参数解释**：最近一次缩容的状态。 **约束限制**：不涉及。 **取值范围**：200（缩容成功）、300（缩容失败）。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'instanceName' => null,
        'instanceIp' => null,
        'instanceId' => null,
        'instanceType' => null,
        'isMasterNode' => null,
        'isLastDecommissed' => null,
        'lastDecommissedStatus' => null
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
    * instanceName  **参数解释**：实例名称。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    * instanceIp  **参数解释**：实例业务 IP。 **约束限制**：不涉及。 **取值范围**：IPv4 点分十进制地址。 **默认取值**：不涉及。
    * instanceId  **参数解释**：实例ID。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    * instanceType  **参数解释**：节点类型。 **约束限制**：不涉及。 **取值范围**：hmaster 表示 HBase 主节点；regionserver 表示 HBase 数据节点； zookeeper 表示 ZooKeeper 协调节点（HBase 与 ClickHouse 共用）；backend 表示 Doris、StarRocks 的后端节点； frontend 表示 Doris、StarRocks 的前端节点；server 表示 ClickHouse 服务节点。 **默认取值**：不涉及。
    * isMasterNode  **参数解释**：是否为主节点。 **约束限制**：不涉及。 **取值范围**：true、false。 **默认取值**：false。
    * isLastDecommissed  **参数解释**：是否参与最近一次缩容。 **约束限制**：不涉及。 **取值范围**：true、false。 **默认取值**：false。
    * lastDecommissedStatus  **参数解释**：最近一次缩容的状态。 **约束限制**：不涉及。 **取值范围**：200（缩容成功）、300（缩容失败）。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'instanceName' => 'instance_name',
            'instanceIp' => 'instance_ip',
            'instanceId' => 'instance_id',
            'instanceType' => 'instance_type',
            'isMasterNode' => 'is_master_node',
            'isLastDecommissed' => 'is_last_decommissed',
            'lastDecommissedStatus' => 'last_decommissed_status'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * instanceName  **参数解释**：实例名称。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    * instanceIp  **参数解释**：实例业务 IP。 **约束限制**：不涉及。 **取值范围**：IPv4 点分十进制地址。 **默认取值**：不涉及。
    * instanceId  **参数解释**：实例ID。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    * instanceType  **参数解释**：节点类型。 **约束限制**：不涉及。 **取值范围**：hmaster 表示 HBase 主节点；regionserver 表示 HBase 数据节点； zookeeper 表示 ZooKeeper 协调节点（HBase 与 ClickHouse 共用）；backend 表示 Doris、StarRocks 的后端节点； frontend 表示 Doris、StarRocks 的前端节点；server 表示 ClickHouse 服务节点。 **默认取值**：不涉及。
    * isMasterNode  **参数解释**：是否为主节点。 **约束限制**：不涉及。 **取值范围**：true、false。 **默认取值**：false。
    * isLastDecommissed  **参数解释**：是否参与最近一次缩容。 **约束限制**：不涉及。 **取值范围**：true、false。 **默认取值**：false。
    * lastDecommissedStatus  **参数解释**：最近一次缩容的状态。 **约束限制**：不涉及。 **取值范围**：200（缩容成功）、300（缩容失败）。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $setters = [
            'instanceName' => 'setInstanceName',
            'instanceIp' => 'setInstanceIp',
            'instanceId' => 'setInstanceId',
            'instanceType' => 'setInstanceType',
            'isMasterNode' => 'setIsMasterNode',
            'isLastDecommissed' => 'setIsLastDecommissed',
            'lastDecommissedStatus' => 'setLastDecommissedStatus'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * instanceName  **参数解释**：实例名称。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    * instanceIp  **参数解释**：实例业务 IP。 **约束限制**：不涉及。 **取值范围**：IPv4 点分十进制地址。 **默认取值**：不涉及。
    * instanceId  **参数解释**：实例ID。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    * instanceType  **参数解释**：节点类型。 **约束限制**：不涉及。 **取值范围**：hmaster 表示 HBase 主节点；regionserver 表示 HBase 数据节点； zookeeper 表示 ZooKeeper 协调节点（HBase 与 ClickHouse 共用）；backend 表示 Doris、StarRocks 的后端节点； frontend 表示 Doris、StarRocks 的前端节点；server 表示 ClickHouse 服务节点。 **默认取值**：不涉及。
    * isMasterNode  **参数解释**：是否为主节点。 **约束限制**：不涉及。 **取值范围**：true、false。 **默认取值**：false。
    * isLastDecommissed  **参数解释**：是否参与最近一次缩容。 **约束限制**：不涉及。 **取值范围**：true、false。 **默认取值**：false。
    * lastDecommissedStatus  **参数解释**：最近一次缩容的状态。 **约束限制**：不涉及。 **取值范围**：200（缩容成功）、300（缩容失败）。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $getters = [
            'instanceName' => 'getInstanceName',
            'instanceIp' => 'getInstanceIp',
            'instanceId' => 'getInstanceId',
            'instanceType' => 'getInstanceType',
            'isMasterNode' => 'getIsMasterNode',
            'isLastDecommissed' => 'getIsLastDecommissed',
            'lastDecommissedStatus' => 'getLastDecommissedStatus'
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
    const INSTANCE_TYPE_SERVER = 'server';
    const INSTANCE_TYPE_ZOOKEEPER = 'zookeeper';
    const INSTANCE_TYPE_REGIONSERVER = 'regionserver';
    const INSTANCE_TYPE_HMASTER = 'hmaster';
    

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
            self::INSTANCE_TYPE_SERVER,
            self::INSTANCE_TYPE_ZOOKEEPER,
            self::INSTANCE_TYPE_REGIONSERVER,
            self::INSTANCE_TYPE_HMASTER,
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
        $this->container['instanceName'] = isset($data['instanceName']) ? $data['instanceName'] : null;
        $this->container['instanceIp'] = isset($data['instanceIp']) ? $data['instanceIp'] : null;
        $this->container['instanceId'] = isset($data['instanceId']) ? $data['instanceId'] : null;
        $this->container['instanceType'] = isset($data['instanceType']) ? $data['instanceType'] : null;
        $this->container['isMasterNode'] = isset($data['isMasterNode']) ? $data['isMasterNode'] : null;
        $this->container['isLastDecommissed'] = isset($data['isLastDecommissed']) ? $data['isLastDecommissed'] : null;
        $this->container['lastDecommissedStatus'] = isset($data['lastDecommissedStatus']) ? $data['lastDecommissedStatus'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
        if ($this->container['instanceName'] === null) {
            $invalidProperties[] = "'instanceName' can't be null";
        }
            if ((mb_strlen($this->container['instanceName']) > 64)) {
                $invalidProperties[] = "invalid value for 'instanceName', the character length must be smaller than or equal to 64.";
            }
            if ((mb_strlen($this->container['instanceName']) < 1)) {
                $invalidProperties[] = "invalid value for 'instanceName', the character length must be bigger than or equal to 1.";
            }
            if (!preg_match("/^[a-zA-Z0-9\\u4e00-\\u9fa5_.+= :@!#-]{0,255}$/", $this->container['instanceName'])) {
                $invalidProperties[] = "invalid value for 'instanceName', must be conform to the pattern /^[a-zA-Z0-9\\u4e00-\\u9fa5_.+= :@!#-]{0,255}$/.";
            }
        if ($this->container['instanceIp'] === null) {
            $invalidProperties[] = "'instanceIp' can't be null";
        }
            if ((mb_strlen($this->container['instanceIp']) > 255)) {
                $invalidProperties[] = "invalid value for 'instanceIp', the character length must be smaller than or equal to 255.";
            }
            if ((mb_strlen($this->container['instanceIp']) < 1)) {
                $invalidProperties[] = "invalid value for 'instanceIp', the character length must be bigger than or equal to 1.";
            }
            if (!preg_match("/^$|^(\\d+\\.){3}(\\d+)$/", $this->container['instanceIp'])) {
                $invalidProperties[] = "invalid value for 'instanceIp', must be conform to the pattern /^$|^(\\d+\\.){3}(\\d+)$/.";
            }
        if ($this->container['instanceId'] === null) {
            $invalidProperties[] = "'instanceId' can't be null";
        }
            if ((mb_strlen($this->container['instanceId']) > 64)) {
                $invalidProperties[] = "invalid value for 'instanceId', the character length must be smaller than or equal to 64.";
            }
            if ((mb_strlen($this->container['instanceId']) < 1)) {
                $invalidProperties[] = "invalid value for 'instanceId', the character length must be bigger than or equal to 1.";
            }
            if (!preg_match("/^[a-zA-Z0-9_-]{0,255}$/", $this->container['instanceId'])) {
                $invalidProperties[] = "invalid value for 'instanceId', must be conform to the pattern /^[a-zA-Z0-9_-]{0,255}$/.";
            }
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

        if ($this->container['isMasterNode'] === null) {
            $invalidProperties[] = "'isMasterNode' can't be null";
        }
            if (!is_null($this->container['lastDecommissedStatus']) && (mb_strlen($this->container['lastDecommissedStatus']) > 255)) {
                $invalidProperties[] = "invalid value for 'lastDecommissedStatus', the character length must be smaller than or equal to 255.";
            }
            if (!is_null($this->container['lastDecommissedStatus']) && (mb_strlen($this->container['lastDecommissedStatus']) < 1)) {
                $invalidProperties[] = "invalid value for 'lastDecommissedStatus', the character length must be bigger than or equal to 1.";
            }
            if (!is_null($this->container['lastDecommissedStatus']) && !preg_match("/^[a-zA-Z0-9\/._:-]{0,255}$/", $this->container['lastDecommissedStatus'])) {
                $invalidProperties[] = "invalid value for 'lastDecommissedStatus', must be conform to the pattern /^[a-zA-Z0-9\/._:-]{0,255}$/.";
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
    * Gets instanceName
    *  **参数解释**：实例名称。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    *
    * @return string
    */
    public function getInstanceName()
    {
        return $this->container['instanceName'];
    }

    /**
    * Sets instanceName
    *
    * @param string $instanceName **参数解释**：实例名称。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setInstanceName($instanceName)
    {
        $this->container['instanceName'] = $instanceName;
        return $this;
    }

    /**
    * Gets instanceIp
    *  **参数解释**：实例业务 IP。 **约束限制**：不涉及。 **取值范围**：IPv4 点分十进制地址。 **默认取值**：不涉及。
    *
    * @return string
    */
    public function getInstanceIp()
    {
        return $this->container['instanceIp'];
    }

    /**
    * Sets instanceIp
    *
    * @param string $instanceIp **参数解释**：实例业务 IP。 **约束限制**：不涉及。 **取值范围**：IPv4 点分十进制地址。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setInstanceIp($instanceIp)
    {
        $this->container['instanceIp'] = $instanceIp;
        return $this;
    }

    /**
    * Gets instanceId
    *  **参数解释**：实例ID。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    *
    * @return string
    */
    public function getInstanceId()
    {
        return $this->container['instanceId'];
    }

    /**
    * Sets instanceId
    *
    * @param string $instanceId **参数解释**：实例ID。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setInstanceId($instanceId)
    {
        $this->container['instanceId'] = $instanceId;
        return $this;
    }

    /**
    * Gets instanceType
    *  **参数解释**：节点类型。 **约束限制**：不涉及。 **取值范围**：hmaster 表示 HBase 主节点；regionserver 表示 HBase 数据节点； zookeeper 表示 ZooKeeper 协调节点（HBase 与 ClickHouse 共用）；backend 表示 Doris、StarRocks 的后端节点； frontend 表示 Doris、StarRocks 的前端节点；server 表示 ClickHouse 服务节点。 **默认取值**：不涉及。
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
    * @param string $instanceType **参数解释**：节点类型。 **约束限制**：不涉及。 **取值范围**：hmaster 表示 HBase 主节点；regionserver 表示 HBase 数据节点； zookeeper 表示 ZooKeeper 协调节点（HBase 与 ClickHouse 共用）；backend 表示 Doris、StarRocks 的后端节点； frontend 表示 Doris、StarRocks 的前端节点；server 表示 ClickHouse 服务节点。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setInstanceType($instanceType)
    {
        $this->container['instanceType'] = $instanceType;
        return $this;
    }

    /**
    * Gets isMasterNode
    *  **参数解释**：是否为主节点。 **约束限制**：不涉及。 **取值范围**：true、false。 **默认取值**：false。
    *
    * @return bool
    */
    public function getIsMasterNode()
    {
        return $this->container['isMasterNode'];
    }

    /**
    * Sets isMasterNode
    *
    * @param bool $isMasterNode **参数解释**：是否为主节点。 **约束限制**：不涉及。 **取值范围**：true、false。 **默认取值**：false。
    *
    * @return $this
    */
    public function setIsMasterNode($isMasterNode)
    {
        $this->container['isMasterNode'] = $isMasterNode;
        return $this;
    }

    /**
    * Gets isLastDecommissed
    *  **参数解释**：是否参与最近一次缩容。 **约束限制**：不涉及。 **取值范围**：true、false。 **默认取值**：false。
    *
    * @return bool|null
    */
    public function getIsLastDecommissed()
    {
        return $this->container['isLastDecommissed'];
    }

    /**
    * Sets isLastDecommissed
    *
    * @param bool|null $isLastDecommissed **参数解释**：是否参与最近一次缩容。 **约束限制**：不涉及。 **取值范围**：true、false。 **默认取值**：false。
    *
    * @return $this
    */
    public function setIsLastDecommissed($isLastDecommissed)
    {
        $this->container['isLastDecommissed'] = $isLastDecommissed;
        return $this;
    }

    /**
    * Gets lastDecommissedStatus
    *  **参数解释**：最近一次缩容的状态。 **约束限制**：不涉及。 **取值范围**：200（缩容成功）、300（缩容失败）。 **默认取值**：不涉及。
    *
    * @return string|null
    */
    public function getLastDecommissedStatus()
    {
        return $this->container['lastDecommissedStatus'];
    }

    /**
    * Sets lastDecommissedStatus
    *
    * @param string|null $lastDecommissedStatus **参数解释**：最近一次缩容的状态。 **约束限制**：不涉及。 **取值范围**：200（缩容成功）、300（缩容失败）。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setLastDecommissedStatus($lastDecommissedStatus)
    {
        $this->container['lastDecommissedStatus'] = $lastDecommissedStatus;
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

