<?php

namespace HuaweiCloud\SDK\CloudTable\V3\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class ClickHouseNodeInfoBody implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'ClickHouseNodeInfoBody';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * vClusterName  **参数解释**：ClickHouse 逻辑集群名称。 **约束限制**：不涉及。 **取值范围**：逻辑集群名称，与查询分片信息接口返回的 node_info[].v_cluster_name 一致。 **默认取值**：不涉及。
    * nodeList  **参数解释**：该逻辑集群下的分片节点列表。 **约束限制**：不涉及。 **取值范围**：数组元素个数 1-1024。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'vClusterName' => 'string',
            'nodeList' => '\HuaweiCloud\SDK\CloudTable\V3\Model\ClickHouseShardInfoBody[]'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * vClusterName  **参数解释**：ClickHouse 逻辑集群名称。 **约束限制**：不涉及。 **取值范围**：逻辑集群名称，与查询分片信息接口返回的 node_info[].v_cluster_name 一致。 **默认取值**：不涉及。
    * nodeList  **参数解释**：该逻辑集群下的分片节点列表。 **约束限制**：不涉及。 **取值范围**：数组元素个数 1-1024。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'vClusterName' => null,
        'nodeList' => null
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
    * vClusterName  **参数解释**：ClickHouse 逻辑集群名称。 **约束限制**：不涉及。 **取值范围**：逻辑集群名称，与查询分片信息接口返回的 node_info[].v_cluster_name 一致。 **默认取值**：不涉及。
    * nodeList  **参数解释**：该逻辑集群下的分片节点列表。 **约束限制**：不涉及。 **取值范围**：数组元素个数 1-1024。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'vClusterName' => 'v_cluster_name',
            'nodeList' => 'node_list'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * vClusterName  **参数解释**：ClickHouse 逻辑集群名称。 **约束限制**：不涉及。 **取值范围**：逻辑集群名称，与查询分片信息接口返回的 node_info[].v_cluster_name 一致。 **默认取值**：不涉及。
    * nodeList  **参数解释**：该逻辑集群下的分片节点列表。 **约束限制**：不涉及。 **取值范围**：数组元素个数 1-1024。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $setters = [
            'vClusterName' => 'setVClusterName',
            'nodeList' => 'setNodeList'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * vClusterName  **参数解释**：ClickHouse 逻辑集群名称。 **约束限制**：不涉及。 **取值范围**：逻辑集群名称，与查询分片信息接口返回的 node_info[].v_cluster_name 一致。 **默认取值**：不涉及。
    * nodeList  **参数解释**：该逻辑集群下的分片节点列表。 **约束限制**：不涉及。 **取值范围**：数组元素个数 1-1024。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $getters = [
            'vClusterName' => 'getVClusterName',
            'nodeList' => 'getNodeList'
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
        $this->container['vClusterName'] = isset($data['vClusterName']) ? $data['vClusterName'] : null;
        $this->container['nodeList'] = isset($data['nodeList']) ? $data['nodeList'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
        if ($this->container['vClusterName'] === null) {
            $invalidProperties[] = "'vClusterName' can't be null";
        }
            if ((mb_strlen($this->container['vClusterName']) > 255)) {
                $invalidProperties[] = "invalid value for 'vClusterName', the character length must be smaller than or equal to 255.";
            }
            if ((mb_strlen($this->container['vClusterName']) < 1)) {
                $invalidProperties[] = "invalid value for 'vClusterName', the character length must be bigger than or equal to 1.";
            }
            if (!preg_match("/^[a-zA-Z0-9\\u4e00-\\u9fa5_.+= :@!#-]{0,255}$/", $this->container['vClusterName'])) {
                $invalidProperties[] = "invalid value for 'vClusterName', must be conform to the pattern /^[a-zA-Z0-9\\u4e00-\\u9fa5_.+= :@!#-]{0,255}$/.";
            }
        if ($this->container['nodeList'] === null) {
            $invalidProperties[] = "'nodeList' can't be null";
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
    * Gets vClusterName
    *  **参数解释**：ClickHouse 逻辑集群名称。 **约束限制**：不涉及。 **取值范围**：逻辑集群名称，与查询分片信息接口返回的 node_info[].v_cluster_name 一致。 **默认取值**：不涉及。
    *
    * @return string
    */
    public function getVClusterName()
    {
        return $this->container['vClusterName'];
    }

    /**
    * Sets vClusterName
    *
    * @param string $vClusterName **参数解释**：ClickHouse 逻辑集群名称。 **约束限制**：不涉及。 **取值范围**：逻辑集群名称，与查询分片信息接口返回的 node_info[].v_cluster_name 一致。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setVClusterName($vClusterName)
    {
        $this->container['vClusterName'] = $vClusterName;
        return $this;
    }

    /**
    * Gets nodeList
    *  **参数解释**：该逻辑集群下的分片节点列表。 **约束限制**：不涉及。 **取值范围**：数组元素个数 1-1024。 **默认取值**：不涉及。
    *
    * @return \HuaweiCloud\SDK\CloudTable\V3\Model\ClickHouseShardInfoBody[]
    */
    public function getNodeList()
    {
        return $this->container['nodeList'];
    }

    /**
    * Sets nodeList
    *
    * @param \HuaweiCloud\SDK\CloudTable\V3\Model\ClickHouseShardInfoBody[] $nodeList **参数解释**：该逻辑集群下的分片节点列表。 **约束限制**：不涉及。 **取值范围**：数组元素个数 1-1024。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setNodeList($nodeList)
    {
        $this->container['nodeList'] = $nodeList;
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

