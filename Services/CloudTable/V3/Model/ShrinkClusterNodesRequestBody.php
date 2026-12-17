<?php

namespace HuaweiCloud\SDK\CloudTable\V3\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class ShrinkClusterNodesRequestBody implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'ShrinkClusterNodesRequestBody';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * instanceType  **参数解释**：缩容的节点类型。 **约束限制**：必填；取值大小写不敏感。 **取值范围**：frontend、backend、regionserver、server。 **默认取值**：不涉及。
    * nodeList  **参数解释**：待缩容的实例ID列表。 **约束限制**：必填且不能为空；每个实例ID必须是集群中处于可用状态的实例；一次操作最多 50 个节点；集群需处于 ACTIVE 状态。 ClickHouse 集群的节点ID需取自查询分片信息接口（GET /v3/{project_id}/clusters/{cluster_id}/shard-info）， 在该接口返回的目标逻辑集群 node_info[].node_list 中挑选待下线节点，取其 first_node_id 或 second_node_id。 **取值范围**：数组元素个数 1-50。 **默认取值**：不涉及。
    * targetNodeList  **参数解释**：缩容时用于替换的目标节点列表。 **约束限制**：条件必选。 - ClickHouse 集群缩容时必填，元素必须为该集群同组件的现有节点； - 双副本（dual）集群目标节点数还必须为偶数。 - 缺失或为空时请求会被拒绝。 - 其他引擎不要求。 ClickHouse 集群的节点ID同样取自查询分片信息接口（GET /v3/{project_id}/clusters/{cluster_id}/shard-info）返回的 node_info[].node_list， 与 node_list 取自同一目标逻辑集群且不得重叠，双副本按分片成对指定。 **取值范围**：数组元素个数 1-50。 **默认取值**：不涉及。
    * vClusterName  **参数解释**：ClickHouse 逻辑集群名称。 **约束限制**：条件必选。 ClickHouse 集群缩容时必填， 取值来自查询分片信息接口（GET /v3/{project_id}/clusters/{cluster_id}/shard-info）返回的 node_info[].v_cluster_name； 未传或不属于允许取值时请求会被拒绝。其他引擎不涉及该参数。 **取值范围**：长度 1-255，取自查询分片信息接口返回的 node_info[].v_cluster_name， 匹配 ^[a-zA-Z0-9\\u4e00-\\u9fa5_.+= :@!#-]{0,255}$。 **默认取值**：不涉及，必填。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'instanceType' => 'string',
            'nodeList' => 'string[]',
            'targetNodeList' => 'string[]',
            'vClusterName' => 'string'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * instanceType  **参数解释**：缩容的节点类型。 **约束限制**：必填；取值大小写不敏感。 **取值范围**：frontend、backend、regionserver、server。 **默认取值**：不涉及。
    * nodeList  **参数解释**：待缩容的实例ID列表。 **约束限制**：必填且不能为空；每个实例ID必须是集群中处于可用状态的实例；一次操作最多 50 个节点；集群需处于 ACTIVE 状态。 ClickHouse 集群的节点ID需取自查询分片信息接口（GET /v3/{project_id}/clusters/{cluster_id}/shard-info）， 在该接口返回的目标逻辑集群 node_info[].node_list 中挑选待下线节点，取其 first_node_id 或 second_node_id。 **取值范围**：数组元素个数 1-50。 **默认取值**：不涉及。
    * targetNodeList  **参数解释**：缩容时用于替换的目标节点列表。 **约束限制**：条件必选。 - ClickHouse 集群缩容时必填，元素必须为该集群同组件的现有节点； - 双副本（dual）集群目标节点数还必须为偶数。 - 缺失或为空时请求会被拒绝。 - 其他引擎不要求。 ClickHouse 集群的节点ID同样取自查询分片信息接口（GET /v3/{project_id}/clusters/{cluster_id}/shard-info）返回的 node_info[].node_list， 与 node_list 取自同一目标逻辑集群且不得重叠，双副本按分片成对指定。 **取值范围**：数组元素个数 1-50。 **默认取值**：不涉及。
    * vClusterName  **参数解释**：ClickHouse 逻辑集群名称。 **约束限制**：条件必选。 ClickHouse 集群缩容时必填， 取值来自查询分片信息接口（GET /v3/{project_id}/clusters/{cluster_id}/shard-info）返回的 node_info[].v_cluster_name； 未传或不属于允许取值时请求会被拒绝。其他引擎不涉及该参数。 **取值范围**：长度 1-255，取自查询分片信息接口返回的 node_info[].v_cluster_name， 匹配 ^[a-zA-Z0-9\\u4e00-\\u9fa5_.+= :@!#-]{0,255}$。 **默认取值**：不涉及，必填。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'instanceType' => null,
        'nodeList' => null,
        'targetNodeList' => null,
        'vClusterName' => null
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
    * instanceType  **参数解释**：缩容的节点类型。 **约束限制**：必填；取值大小写不敏感。 **取值范围**：frontend、backend、regionserver、server。 **默认取值**：不涉及。
    * nodeList  **参数解释**：待缩容的实例ID列表。 **约束限制**：必填且不能为空；每个实例ID必须是集群中处于可用状态的实例；一次操作最多 50 个节点；集群需处于 ACTIVE 状态。 ClickHouse 集群的节点ID需取自查询分片信息接口（GET /v3/{project_id}/clusters/{cluster_id}/shard-info）， 在该接口返回的目标逻辑集群 node_info[].node_list 中挑选待下线节点，取其 first_node_id 或 second_node_id。 **取值范围**：数组元素个数 1-50。 **默认取值**：不涉及。
    * targetNodeList  **参数解释**：缩容时用于替换的目标节点列表。 **约束限制**：条件必选。 - ClickHouse 集群缩容时必填，元素必须为该集群同组件的现有节点； - 双副本（dual）集群目标节点数还必须为偶数。 - 缺失或为空时请求会被拒绝。 - 其他引擎不要求。 ClickHouse 集群的节点ID同样取自查询分片信息接口（GET /v3/{project_id}/clusters/{cluster_id}/shard-info）返回的 node_info[].node_list， 与 node_list 取自同一目标逻辑集群且不得重叠，双副本按分片成对指定。 **取值范围**：数组元素个数 1-50。 **默认取值**：不涉及。
    * vClusterName  **参数解释**：ClickHouse 逻辑集群名称。 **约束限制**：条件必选。 ClickHouse 集群缩容时必填， 取值来自查询分片信息接口（GET /v3/{project_id}/clusters/{cluster_id}/shard-info）返回的 node_info[].v_cluster_name； 未传或不属于允许取值时请求会被拒绝。其他引擎不涉及该参数。 **取值范围**：长度 1-255，取自查询分片信息接口返回的 node_info[].v_cluster_name， 匹配 ^[a-zA-Z0-9\\u4e00-\\u9fa5_.+= :@!#-]{0,255}$。 **默认取值**：不涉及，必填。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'instanceType' => 'instance_type',
            'nodeList' => 'node_list',
            'targetNodeList' => 'target_node_list',
            'vClusterName' => 'v_cluster_name'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * instanceType  **参数解释**：缩容的节点类型。 **约束限制**：必填；取值大小写不敏感。 **取值范围**：frontend、backend、regionserver、server。 **默认取值**：不涉及。
    * nodeList  **参数解释**：待缩容的实例ID列表。 **约束限制**：必填且不能为空；每个实例ID必须是集群中处于可用状态的实例；一次操作最多 50 个节点；集群需处于 ACTIVE 状态。 ClickHouse 集群的节点ID需取自查询分片信息接口（GET /v3/{project_id}/clusters/{cluster_id}/shard-info）， 在该接口返回的目标逻辑集群 node_info[].node_list 中挑选待下线节点，取其 first_node_id 或 second_node_id。 **取值范围**：数组元素个数 1-50。 **默认取值**：不涉及。
    * targetNodeList  **参数解释**：缩容时用于替换的目标节点列表。 **约束限制**：条件必选。 - ClickHouse 集群缩容时必填，元素必须为该集群同组件的现有节点； - 双副本（dual）集群目标节点数还必须为偶数。 - 缺失或为空时请求会被拒绝。 - 其他引擎不要求。 ClickHouse 集群的节点ID同样取自查询分片信息接口（GET /v3/{project_id}/clusters/{cluster_id}/shard-info）返回的 node_info[].node_list， 与 node_list 取自同一目标逻辑集群且不得重叠，双副本按分片成对指定。 **取值范围**：数组元素个数 1-50。 **默认取值**：不涉及。
    * vClusterName  **参数解释**：ClickHouse 逻辑集群名称。 **约束限制**：条件必选。 ClickHouse 集群缩容时必填， 取值来自查询分片信息接口（GET /v3/{project_id}/clusters/{cluster_id}/shard-info）返回的 node_info[].v_cluster_name； 未传或不属于允许取值时请求会被拒绝。其他引擎不涉及该参数。 **取值范围**：长度 1-255，取自查询分片信息接口返回的 node_info[].v_cluster_name， 匹配 ^[a-zA-Z0-9\\u4e00-\\u9fa5_.+= :@!#-]{0,255}$。 **默认取值**：不涉及，必填。
    *
    * @var string[]
    */
    protected static $setters = [
            'instanceType' => 'setInstanceType',
            'nodeList' => 'setNodeList',
            'targetNodeList' => 'setTargetNodeList',
            'vClusterName' => 'setVClusterName'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * instanceType  **参数解释**：缩容的节点类型。 **约束限制**：必填；取值大小写不敏感。 **取值范围**：frontend、backend、regionserver、server。 **默认取值**：不涉及。
    * nodeList  **参数解释**：待缩容的实例ID列表。 **约束限制**：必填且不能为空；每个实例ID必须是集群中处于可用状态的实例；一次操作最多 50 个节点；集群需处于 ACTIVE 状态。 ClickHouse 集群的节点ID需取自查询分片信息接口（GET /v3/{project_id}/clusters/{cluster_id}/shard-info）， 在该接口返回的目标逻辑集群 node_info[].node_list 中挑选待下线节点，取其 first_node_id 或 second_node_id。 **取值范围**：数组元素个数 1-50。 **默认取值**：不涉及。
    * targetNodeList  **参数解释**：缩容时用于替换的目标节点列表。 **约束限制**：条件必选。 - ClickHouse 集群缩容时必填，元素必须为该集群同组件的现有节点； - 双副本（dual）集群目标节点数还必须为偶数。 - 缺失或为空时请求会被拒绝。 - 其他引擎不要求。 ClickHouse 集群的节点ID同样取自查询分片信息接口（GET /v3/{project_id}/clusters/{cluster_id}/shard-info）返回的 node_info[].node_list， 与 node_list 取自同一目标逻辑集群且不得重叠，双副本按分片成对指定。 **取值范围**：数组元素个数 1-50。 **默认取值**：不涉及。
    * vClusterName  **参数解释**：ClickHouse 逻辑集群名称。 **约束限制**：条件必选。 ClickHouse 集群缩容时必填， 取值来自查询分片信息接口（GET /v3/{project_id}/clusters/{cluster_id}/shard-info）返回的 node_info[].v_cluster_name； 未传或不属于允许取值时请求会被拒绝。其他引擎不涉及该参数。 **取值范围**：长度 1-255，取自查询分片信息接口返回的 node_info[].v_cluster_name， 匹配 ^[a-zA-Z0-9\\u4e00-\\u9fa5_.+= :@!#-]{0,255}$。 **默认取值**：不涉及，必填。
    *
    * @var string[]
    */
    protected static $getters = [
            'instanceType' => 'getInstanceType',
            'nodeList' => 'getNodeList',
            'targetNodeList' => 'getTargetNodeList',
            'vClusterName' => 'getVClusterName'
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
        $this->container['nodeList'] = isset($data['nodeList']) ? $data['nodeList'] : null;
        $this->container['targetNodeList'] = isset($data['targetNodeList']) ? $data['targetNodeList'] : null;
        $this->container['vClusterName'] = isset($data['vClusterName']) ? $data['vClusterName'] : null;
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
            if ((mb_strlen($this->container['instanceType']) < 0)) {
                $invalidProperties[] = "invalid value for 'instanceType', the character length must be bigger than or equal to 0.";
            }
        if ($this->container['nodeList'] === null) {
            $invalidProperties[] = "'nodeList' can't be null";
        }
            if (!is_null($this->container['vClusterName']) && (mb_strlen($this->container['vClusterName']) > 255)) {
                $invalidProperties[] = "invalid value for 'vClusterName', the character length must be smaller than or equal to 255.";
            }
            if (!is_null($this->container['vClusterName']) && (mb_strlen($this->container['vClusterName']) < 1)) {
                $invalidProperties[] = "invalid value for 'vClusterName', the character length must be bigger than or equal to 1.";
            }
            if (!is_null($this->container['vClusterName']) && !preg_match("/^[a-zA-Z0-9\\u4e00-\\u9fa5_.+= :@!#-]{0,255}$/", $this->container['vClusterName'])) {
                $invalidProperties[] = "invalid value for 'vClusterName', must be conform to the pattern /^[a-zA-Z0-9\\u4e00-\\u9fa5_.+= :@!#-]{0,255}$/.";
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
    *  **参数解释**：缩容的节点类型。 **约束限制**：必填；取值大小写不敏感。 **取值范围**：frontend、backend、regionserver、server。 **默认取值**：不涉及。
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
    * @param string $instanceType **参数解释**：缩容的节点类型。 **约束限制**：必填；取值大小写不敏感。 **取值范围**：frontend、backend、regionserver、server。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setInstanceType($instanceType)
    {
        $this->container['instanceType'] = $instanceType;
        return $this;
    }

    /**
    * Gets nodeList
    *  **参数解释**：待缩容的实例ID列表。 **约束限制**：必填且不能为空；每个实例ID必须是集群中处于可用状态的实例；一次操作最多 50 个节点；集群需处于 ACTIVE 状态。 ClickHouse 集群的节点ID需取自查询分片信息接口（GET /v3/{project_id}/clusters/{cluster_id}/shard-info）， 在该接口返回的目标逻辑集群 node_info[].node_list 中挑选待下线节点，取其 first_node_id 或 second_node_id。 **取值范围**：数组元素个数 1-50。 **默认取值**：不涉及。
    *
    * @return string[]
    */
    public function getNodeList()
    {
        return $this->container['nodeList'];
    }

    /**
    * Sets nodeList
    *
    * @param string[] $nodeList **参数解释**：待缩容的实例ID列表。 **约束限制**：必填且不能为空；每个实例ID必须是集群中处于可用状态的实例；一次操作最多 50 个节点；集群需处于 ACTIVE 状态。 ClickHouse 集群的节点ID需取自查询分片信息接口（GET /v3/{project_id}/clusters/{cluster_id}/shard-info）， 在该接口返回的目标逻辑集群 node_info[].node_list 中挑选待下线节点，取其 first_node_id 或 second_node_id。 **取值范围**：数组元素个数 1-50。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setNodeList($nodeList)
    {
        $this->container['nodeList'] = $nodeList;
        return $this;
    }

    /**
    * Gets targetNodeList
    *  **参数解释**：缩容时用于替换的目标节点列表。 **约束限制**：条件必选。 - ClickHouse 集群缩容时必填，元素必须为该集群同组件的现有节点； - 双副本（dual）集群目标节点数还必须为偶数。 - 缺失或为空时请求会被拒绝。 - 其他引擎不要求。 ClickHouse 集群的节点ID同样取自查询分片信息接口（GET /v3/{project_id}/clusters/{cluster_id}/shard-info）返回的 node_info[].node_list， 与 node_list 取自同一目标逻辑集群且不得重叠，双副本按分片成对指定。 **取值范围**：数组元素个数 1-50。 **默认取值**：不涉及。
    *
    * @return string[]|null
    */
    public function getTargetNodeList()
    {
        return $this->container['targetNodeList'];
    }

    /**
    * Sets targetNodeList
    *
    * @param string[]|null $targetNodeList **参数解释**：缩容时用于替换的目标节点列表。 **约束限制**：条件必选。 - ClickHouse 集群缩容时必填，元素必须为该集群同组件的现有节点； - 双副本（dual）集群目标节点数还必须为偶数。 - 缺失或为空时请求会被拒绝。 - 其他引擎不要求。 ClickHouse 集群的节点ID同样取自查询分片信息接口（GET /v3/{project_id}/clusters/{cluster_id}/shard-info）返回的 node_info[].node_list， 与 node_list 取自同一目标逻辑集群且不得重叠，双副本按分片成对指定。 **取值范围**：数组元素个数 1-50。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setTargetNodeList($targetNodeList)
    {
        $this->container['targetNodeList'] = $targetNodeList;
        return $this;
    }

    /**
    * Gets vClusterName
    *  **参数解释**：ClickHouse 逻辑集群名称。 **约束限制**：条件必选。 ClickHouse 集群缩容时必填， 取值来自查询分片信息接口（GET /v3/{project_id}/clusters/{cluster_id}/shard-info）返回的 node_info[].v_cluster_name； 未传或不属于允许取值时请求会被拒绝。其他引擎不涉及该参数。 **取值范围**：长度 1-255，取自查询分片信息接口返回的 node_info[].v_cluster_name， 匹配 ^[a-zA-Z0-9\\u4e00-\\u9fa5_.+= :@!#-]{0,255}$。 **默认取值**：不涉及，必填。
    *
    * @return string|null
    */
    public function getVClusterName()
    {
        return $this->container['vClusterName'];
    }

    /**
    * Sets vClusterName
    *
    * @param string|null $vClusterName **参数解释**：ClickHouse 逻辑集群名称。 **约束限制**：条件必选。 ClickHouse 集群缩容时必填， 取值来自查询分片信息接口（GET /v3/{project_id}/clusters/{cluster_id}/shard-info）返回的 node_info[].v_cluster_name； 未传或不属于允许取值时请求会被拒绝。其他引擎不涉及该参数。 **取值范围**：长度 1-255，取自查询分片信息接口返回的 node_info[].v_cluster_name， 匹配 ^[a-zA-Z0-9\\u4e00-\\u9fa5_.+= :@!#-]{0,255}$。 **默认取值**：不涉及，必填。
    *
    * @return $this
    */
    public function setVClusterName($vClusterName)
    {
        $this->container['vClusterName'] = $vClusterName;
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

