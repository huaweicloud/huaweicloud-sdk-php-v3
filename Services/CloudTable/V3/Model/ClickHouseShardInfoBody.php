<?php

namespace HuaweiCloud\SDK\CloudTable\V3\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class ClickHouseShardInfoBody implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'ClickHouseShardInfoBody';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * firstNodeIp  **参数解释**：分片第一个节点的 IP。 **约束限制**：不涉及。 **取值范围**：IPv4 点分十进制地址。 **默认取值**：不涉及。
    * firstNodeName  **参数解释**：分片第一个节点的节点名。 **约束限制**：不涉及。 **取值范围**：长度 1-255 个字符。 **默认取值**：不涉及。
    * firstNodeId  **参数解释**：分片第一个节点的实例ID。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    * secondNodeIp  **参数解释**：分片第二个节点的 IP。 **约束限制**：不涉及。 **取值范围**：IPv4 点分十进制地址。 **默认取值**：不涉及，单副本部署不返回。
    * secondNodeName  **参数解释**：分片第二个节点的节点名。 **约束限制**：不涉及。 **取值范围**：长度 1-255 个字符。 **默认取值**：不涉及，单副本部署不返回。
    * secondNodeId  **参数解释**：分片第二个节点的实例ID。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及，单副本部署不返回。
    * lastDecommissedStatus  **参数解释**：最近一次缩容的状态。 **约束限制**：不涉及。 **取值范围**：100（缩容中）、150（等待校验）、200（缩容成功）、300（缩容失败）。 **默认取值**：不涉及，无缩容记录时为空串。
    * isLastDecommissed  **参数解释**：该分片节点是否参与最近一次缩容。 **约束限制**：不涉及。 **取值范围**：true、false。 **默认取值**：false。
    * isTargetNode  **参数解释**：该分片节点是否为缩容的目标节点。 **约束限制**：不涉及。 **取值范围**：true、false。 **默认取值**：false。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'firstNodeIp' => 'string',
            'firstNodeName' => 'string',
            'firstNodeId' => 'string',
            'secondNodeIp' => 'string',
            'secondNodeName' => 'string',
            'secondNodeId' => 'string',
            'lastDecommissedStatus' => 'string',
            'isLastDecommissed' => 'bool',
            'isTargetNode' => 'bool'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * firstNodeIp  **参数解释**：分片第一个节点的 IP。 **约束限制**：不涉及。 **取值范围**：IPv4 点分十进制地址。 **默认取值**：不涉及。
    * firstNodeName  **参数解释**：分片第一个节点的节点名。 **约束限制**：不涉及。 **取值范围**：长度 1-255 个字符。 **默认取值**：不涉及。
    * firstNodeId  **参数解释**：分片第一个节点的实例ID。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    * secondNodeIp  **参数解释**：分片第二个节点的 IP。 **约束限制**：不涉及。 **取值范围**：IPv4 点分十进制地址。 **默认取值**：不涉及，单副本部署不返回。
    * secondNodeName  **参数解释**：分片第二个节点的节点名。 **约束限制**：不涉及。 **取值范围**：长度 1-255 个字符。 **默认取值**：不涉及，单副本部署不返回。
    * secondNodeId  **参数解释**：分片第二个节点的实例ID。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及，单副本部署不返回。
    * lastDecommissedStatus  **参数解释**：最近一次缩容的状态。 **约束限制**：不涉及。 **取值范围**：100（缩容中）、150（等待校验）、200（缩容成功）、300（缩容失败）。 **默认取值**：不涉及，无缩容记录时为空串。
    * isLastDecommissed  **参数解释**：该分片节点是否参与最近一次缩容。 **约束限制**：不涉及。 **取值范围**：true、false。 **默认取值**：false。
    * isTargetNode  **参数解释**：该分片节点是否为缩容的目标节点。 **约束限制**：不涉及。 **取值范围**：true、false。 **默认取值**：false。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'firstNodeIp' => null,
        'firstNodeName' => null,
        'firstNodeId' => null,
        'secondNodeIp' => null,
        'secondNodeName' => null,
        'secondNodeId' => null,
        'lastDecommissedStatus' => null,
        'isLastDecommissed' => null,
        'isTargetNode' => null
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
    * firstNodeIp  **参数解释**：分片第一个节点的 IP。 **约束限制**：不涉及。 **取值范围**：IPv4 点分十进制地址。 **默认取值**：不涉及。
    * firstNodeName  **参数解释**：分片第一个节点的节点名。 **约束限制**：不涉及。 **取值范围**：长度 1-255 个字符。 **默认取值**：不涉及。
    * firstNodeId  **参数解释**：分片第一个节点的实例ID。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    * secondNodeIp  **参数解释**：分片第二个节点的 IP。 **约束限制**：不涉及。 **取值范围**：IPv4 点分十进制地址。 **默认取值**：不涉及，单副本部署不返回。
    * secondNodeName  **参数解释**：分片第二个节点的节点名。 **约束限制**：不涉及。 **取值范围**：长度 1-255 个字符。 **默认取值**：不涉及，单副本部署不返回。
    * secondNodeId  **参数解释**：分片第二个节点的实例ID。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及，单副本部署不返回。
    * lastDecommissedStatus  **参数解释**：最近一次缩容的状态。 **约束限制**：不涉及。 **取值范围**：100（缩容中）、150（等待校验）、200（缩容成功）、300（缩容失败）。 **默认取值**：不涉及，无缩容记录时为空串。
    * isLastDecommissed  **参数解释**：该分片节点是否参与最近一次缩容。 **约束限制**：不涉及。 **取值范围**：true、false。 **默认取值**：false。
    * isTargetNode  **参数解释**：该分片节点是否为缩容的目标节点。 **约束限制**：不涉及。 **取值范围**：true、false。 **默认取值**：false。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'firstNodeIp' => 'first_node_ip',
            'firstNodeName' => 'first_node_name',
            'firstNodeId' => 'first_node_id',
            'secondNodeIp' => 'second_node_ip',
            'secondNodeName' => 'second_node_name',
            'secondNodeId' => 'second_node_id',
            'lastDecommissedStatus' => 'last_decommissed_status',
            'isLastDecommissed' => 'is_last_decommissed',
            'isTargetNode' => 'is_target_node'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * firstNodeIp  **参数解释**：分片第一个节点的 IP。 **约束限制**：不涉及。 **取值范围**：IPv4 点分十进制地址。 **默认取值**：不涉及。
    * firstNodeName  **参数解释**：分片第一个节点的节点名。 **约束限制**：不涉及。 **取值范围**：长度 1-255 个字符。 **默认取值**：不涉及。
    * firstNodeId  **参数解释**：分片第一个节点的实例ID。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    * secondNodeIp  **参数解释**：分片第二个节点的 IP。 **约束限制**：不涉及。 **取值范围**：IPv4 点分十进制地址。 **默认取值**：不涉及，单副本部署不返回。
    * secondNodeName  **参数解释**：分片第二个节点的节点名。 **约束限制**：不涉及。 **取值范围**：长度 1-255 个字符。 **默认取值**：不涉及，单副本部署不返回。
    * secondNodeId  **参数解释**：分片第二个节点的实例ID。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及，单副本部署不返回。
    * lastDecommissedStatus  **参数解释**：最近一次缩容的状态。 **约束限制**：不涉及。 **取值范围**：100（缩容中）、150（等待校验）、200（缩容成功）、300（缩容失败）。 **默认取值**：不涉及，无缩容记录时为空串。
    * isLastDecommissed  **参数解释**：该分片节点是否参与最近一次缩容。 **约束限制**：不涉及。 **取值范围**：true、false。 **默认取值**：false。
    * isTargetNode  **参数解释**：该分片节点是否为缩容的目标节点。 **约束限制**：不涉及。 **取值范围**：true、false。 **默认取值**：false。
    *
    * @var string[]
    */
    protected static $setters = [
            'firstNodeIp' => 'setFirstNodeIp',
            'firstNodeName' => 'setFirstNodeName',
            'firstNodeId' => 'setFirstNodeId',
            'secondNodeIp' => 'setSecondNodeIp',
            'secondNodeName' => 'setSecondNodeName',
            'secondNodeId' => 'setSecondNodeId',
            'lastDecommissedStatus' => 'setLastDecommissedStatus',
            'isLastDecommissed' => 'setIsLastDecommissed',
            'isTargetNode' => 'setIsTargetNode'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * firstNodeIp  **参数解释**：分片第一个节点的 IP。 **约束限制**：不涉及。 **取值范围**：IPv4 点分十进制地址。 **默认取值**：不涉及。
    * firstNodeName  **参数解释**：分片第一个节点的节点名。 **约束限制**：不涉及。 **取值范围**：长度 1-255 个字符。 **默认取值**：不涉及。
    * firstNodeId  **参数解释**：分片第一个节点的实例ID。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    * secondNodeIp  **参数解释**：分片第二个节点的 IP。 **约束限制**：不涉及。 **取值范围**：IPv4 点分十进制地址。 **默认取值**：不涉及，单副本部署不返回。
    * secondNodeName  **参数解释**：分片第二个节点的节点名。 **约束限制**：不涉及。 **取值范围**：长度 1-255 个字符。 **默认取值**：不涉及，单副本部署不返回。
    * secondNodeId  **参数解释**：分片第二个节点的实例ID。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及，单副本部署不返回。
    * lastDecommissedStatus  **参数解释**：最近一次缩容的状态。 **约束限制**：不涉及。 **取值范围**：100（缩容中）、150（等待校验）、200（缩容成功）、300（缩容失败）。 **默认取值**：不涉及，无缩容记录时为空串。
    * isLastDecommissed  **参数解释**：该分片节点是否参与最近一次缩容。 **约束限制**：不涉及。 **取值范围**：true、false。 **默认取值**：false。
    * isTargetNode  **参数解释**：该分片节点是否为缩容的目标节点。 **约束限制**：不涉及。 **取值范围**：true、false。 **默认取值**：false。
    *
    * @var string[]
    */
    protected static $getters = [
            'firstNodeIp' => 'getFirstNodeIp',
            'firstNodeName' => 'getFirstNodeName',
            'firstNodeId' => 'getFirstNodeId',
            'secondNodeIp' => 'getSecondNodeIp',
            'secondNodeName' => 'getSecondNodeName',
            'secondNodeId' => 'getSecondNodeId',
            'lastDecommissedStatus' => 'getLastDecommissedStatus',
            'isLastDecommissed' => 'getIsLastDecommissed',
            'isTargetNode' => 'getIsTargetNode'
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
        $this->container['firstNodeIp'] = isset($data['firstNodeIp']) ? $data['firstNodeIp'] : null;
        $this->container['firstNodeName'] = isset($data['firstNodeName']) ? $data['firstNodeName'] : null;
        $this->container['firstNodeId'] = isset($data['firstNodeId']) ? $data['firstNodeId'] : null;
        $this->container['secondNodeIp'] = isset($data['secondNodeIp']) ? $data['secondNodeIp'] : null;
        $this->container['secondNodeName'] = isset($data['secondNodeName']) ? $data['secondNodeName'] : null;
        $this->container['secondNodeId'] = isset($data['secondNodeId']) ? $data['secondNodeId'] : null;
        $this->container['lastDecommissedStatus'] = isset($data['lastDecommissedStatus']) ? $data['lastDecommissedStatus'] : null;
        $this->container['isLastDecommissed'] = isset($data['isLastDecommissed']) ? $data['isLastDecommissed'] : null;
        $this->container['isTargetNode'] = isset($data['isTargetNode']) ? $data['isTargetNode'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
        if ($this->container['firstNodeIp'] === null) {
            $invalidProperties[] = "'firstNodeIp' can't be null";
        }
            if ((mb_strlen($this->container['firstNodeIp']) > 255)) {
                $invalidProperties[] = "invalid value for 'firstNodeIp', the character length must be smaller than or equal to 255.";
            }
            if ((mb_strlen($this->container['firstNodeIp']) < 1)) {
                $invalidProperties[] = "invalid value for 'firstNodeIp', the character length must be bigger than or equal to 1.";
            }
            if (!preg_match("/^$|^(\\d+\\.){3}(\\d+)$/", $this->container['firstNodeIp'])) {
                $invalidProperties[] = "invalid value for 'firstNodeIp', must be conform to the pattern /^$|^(\\d+\\.){3}(\\d+)$/.";
            }
        if ($this->container['firstNodeName'] === null) {
            $invalidProperties[] = "'firstNodeName' can't be null";
        }
            if ((mb_strlen($this->container['firstNodeName']) > 255)) {
                $invalidProperties[] = "invalid value for 'firstNodeName', the character length must be smaller than or equal to 255.";
            }
            if ((mb_strlen($this->container['firstNodeName']) < 1)) {
                $invalidProperties[] = "invalid value for 'firstNodeName', the character length must be bigger than or equal to 1.";
            }
            if (!preg_match("/^[a-zA-Z0-9\\u4e00-\\u9fa5_.+= :@!#-]{0,255}$/", $this->container['firstNodeName'])) {
                $invalidProperties[] = "invalid value for 'firstNodeName', must be conform to the pattern /^[a-zA-Z0-9\\u4e00-\\u9fa5_.+= :@!#-]{0,255}$/.";
            }
        if ($this->container['firstNodeId'] === null) {
            $invalidProperties[] = "'firstNodeId' can't be null";
        }
            if ((mb_strlen($this->container['firstNodeId']) > 64)) {
                $invalidProperties[] = "invalid value for 'firstNodeId', the character length must be smaller than or equal to 64.";
            }
            if ((mb_strlen($this->container['firstNodeId']) < 1)) {
                $invalidProperties[] = "invalid value for 'firstNodeId', the character length must be bigger than or equal to 1.";
            }
            if (!preg_match("/^[a-zA-Z0-9_-]{0,255}$/", $this->container['firstNodeId'])) {
                $invalidProperties[] = "invalid value for 'firstNodeId', must be conform to the pattern /^[a-zA-Z0-9_-]{0,255}$/.";
            }
            if (!is_null($this->container['secondNodeIp']) && (mb_strlen($this->container['secondNodeIp']) > 255)) {
                $invalidProperties[] = "invalid value for 'secondNodeIp', the character length must be smaller than or equal to 255.";
            }
            if (!is_null($this->container['secondNodeIp']) && (mb_strlen($this->container['secondNodeIp']) < 1)) {
                $invalidProperties[] = "invalid value for 'secondNodeIp', the character length must be bigger than or equal to 1.";
            }
            if (!is_null($this->container['secondNodeIp']) && !preg_match("/^$|^(\\d+\\.){3}(\\d+)$/", $this->container['secondNodeIp'])) {
                $invalidProperties[] = "invalid value for 'secondNodeIp', must be conform to the pattern /^$|^(\\d+\\.){3}(\\d+)$/.";
            }
            if (!is_null($this->container['secondNodeName']) && (mb_strlen($this->container['secondNodeName']) > 255)) {
                $invalidProperties[] = "invalid value for 'secondNodeName', the character length must be smaller than or equal to 255.";
            }
            if (!is_null($this->container['secondNodeName']) && (mb_strlen($this->container['secondNodeName']) < 1)) {
                $invalidProperties[] = "invalid value for 'secondNodeName', the character length must be bigger than or equal to 1.";
            }
            if (!is_null($this->container['secondNodeName']) && !preg_match("/^[a-zA-Z0-9\\u4e00-\\u9fa5_.+= :@!#-]{0,255}$/", $this->container['secondNodeName'])) {
                $invalidProperties[] = "invalid value for 'secondNodeName', must be conform to the pattern /^[a-zA-Z0-9\\u4e00-\\u9fa5_.+= :@!#-]{0,255}$/.";
            }
            if (!is_null($this->container['secondNodeId']) && (mb_strlen($this->container['secondNodeId']) > 64)) {
                $invalidProperties[] = "invalid value for 'secondNodeId', the character length must be smaller than or equal to 64.";
            }
            if (!is_null($this->container['secondNodeId']) && (mb_strlen($this->container['secondNodeId']) < 1)) {
                $invalidProperties[] = "invalid value for 'secondNodeId', the character length must be bigger than or equal to 1.";
            }
            if (!is_null($this->container['secondNodeId']) && !preg_match("/^[a-zA-Z0-9_-]{0,255}$/", $this->container['secondNodeId'])) {
                $invalidProperties[] = "invalid value for 'secondNodeId', must be conform to the pattern /^[a-zA-Z0-9_-]{0,255}$/.";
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
    * Gets firstNodeIp
    *  **参数解释**：分片第一个节点的 IP。 **约束限制**：不涉及。 **取值范围**：IPv4 点分十进制地址。 **默认取值**：不涉及。
    *
    * @return string
    */
    public function getFirstNodeIp()
    {
        return $this->container['firstNodeIp'];
    }

    /**
    * Sets firstNodeIp
    *
    * @param string $firstNodeIp **参数解释**：分片第一个节点的 IP。 **约束限制**：不涉及。 **取值范围**：IPv4 点分十进制地址。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setFirstNodeIp($firstNodeIp)
    {
        $this->container['firstNodeIp'] = $firstNodeIp;
        return $this;
    }

    /**
    * Gets firstNodeName
    *  **参数解释**：分片第一个节点的节点名。 **约束限制**：不涉及。 **取值范围**：长度 1-255 个字符。 **默认取值**：不涉及。
    *
    * @return string
    */
    public function getFirstNodeName()
    {
        return $this->container['firstNodeName'];
    }

    /**
    * Sets firstNodeName
    *
    * @param string $firstNodeName **参数解释**：分片第一个节点的节点名。 **约束限制**：不涉及。 **取值范围**：长度 1-255 个字符。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setFirstNodeName($firstNodeName)
    {
        $this->container['firstNodeName'] = $firstNodeName;
        return $this;
    }

    /**
    * Gets firstNodeId
    *  **参数解释**：分片第一个节点的实例ID。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    *
    * @return string
    */
    public function getFirstNodeId()
    {
        return $this->container['firstNodeId'];
    }

    /**
    * Sets firstNodeId
    *
    * @param string $firstNodeId **参数解释**：分片第一个节点的实例ID。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setFirstNodeId($firstNodeId)
    {
        $this->container['firstNodeId'] = $firstNodeId;
        return $this;
    }

    /**
    * Gets secondNodeIp
    *  **参数解释**：分片第二个节点的 IP。 **约束限制**：不涉及。 **取值范围**：IPv4 点分十进制地址。 **默认取值**：不涉及，单副本部署不返回。
    *
    * @return string|null
    */
    public function getSecondNodeIp()
    {
        return $this->container['secondNodeIp'];
    }

    /**
    * Sets secondNodeIp
    *
    * @param string|null $secondNodeIp **参数解释**：分片第二个节点的 IP。 **约束限制**：不涉及。 **取值范围**：IPv4 点分十进制地址。 **默认取值**：不涉及，单副本部署不返回。
    *
    * @return $this
    */
    public function setSecondNodeIp($secondNodeIp)
    {
        $this->container['secondNodeIp'] = $secondNodeIp;
        return $this;
    }

    /**
    * Gets secondNodeName
    *  **参数解释**：分片第二个节点的节点名。 **约束限制**：不涉及。 **取值范围**：长度 1-255 个字符。 **默认取值**：不涉及，单副本部署不返回。
    *
    * @return string|null
    */
    public function getSecondNodeName()
    {
        return $this->container['secondNodeName'];
    }

    /**
    * Sets secondNodeName
    *
    * @param string|null $secondNodeName **参数解释**：分片第二个节点的节点名。 **约束限制**：不涉及。 **取值范围**：长度 1-255 个字符。 **默认取值**：不涉及，单副本部署不返回。
    *
    * @return $this
    */
    public function setSecondNodeName($secondNodeName)
    {
        $this->container['secondNodeName'] = $secondNodeName;
        return $this;
    }

    /**
    * Gets secondNodeId
    *  **参数解释**：分片第二个节点的实例ID。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及，单副本部署不返回。
    *
    * @return string|null
    */
    public function getSecondNodeId()
    {
        return $this->container['secondNodeId'];
    }

    /**
    * Sets secondNodeId
    *
    * @param string|null $secondNodeId **参数解释**：分片第二个节点的实例ID。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及，单副本部署不返回。
    *
    * @return $this
    */
    public function setSecondNodeId($secondNodeId)
    {
        $this->container['secondNodeId'] = $secondNodeId;
        return $this;
    }

    /**
    * Gets lastDecommissedStatus
    *  **参数解释**：最近一次缩容的状态。 **约束限制**：不涉及。 **取值范围**：100（缩容中）、150（等待校验）、200（缩容成功）、300（缩容失败）。 **默认取值**：不涉及，无缩容记录时为空串。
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
    * @param string|null $lastDecommissedStatus **参数解释**：最近一次缩容的状态。 **约束限制**：不涉及。 **取值范围**：100（缩容中）、150（等待校验）、200（缩容成功）、300（缩容失败）。 **默认取值**：不涉及，无缩容记录时为空串。
    *
    * @return $this
    */
    public function setLastDecommissedStatus($lastDecommissedStatus)
    {
        $this->container['lastDecommissedStatus'] = $lastDecommissedStatus;
        return $this;
    }

    /**
    * Gets isLastDecommissed
    *  **参数解释**：该分片节点是否参与最近一次缩容。 **约束限制**：不涉及。 **取值范围**：true、false。 **默认取值**：false。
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
    * @param bool|null $isLastDecommissed **参数解释**：该分片节点是否参与最近一次缩容。 **约束限制**：不涉及。 **取值范围**：true、false。 **默认取值**：false。
    *
    * @return $this
    */
    public function setIsLastDecommissed($isLastDecommissed)
    {
        $this->container['isLastDecommissed'] = $isLastDecommissed;
        return $this;
    }

    /**
    * Gets isTargetNode
    *  **参数解释**：该分片节点是否为缩容的目标节点。 **约束限制**：不涉及。 **取值范围**：true、false。 **默认取值**：false。
    *
    * @return bool|null
    */
    public function getIsTargetNode()
    {
        return $this->container['isTargetNode'];
    }

    /**
    * Sets isTargetNode
    *
    * @param bool|null $isTargetNode **参数解释**：该分片节点是否为缩容的目标节点。 **约束限制**：不涉及。 **取值范围**：true、false。 **默认取值**：false。
    *
    * @return $this
    */
    public function setIsTargetNode($isTargetNode)
    {
        $this->container['isTargetNode'] = $isTargetNode;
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

