<?php

namespace HuaweiCloud\SDK\ModelArts\V1\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class IdleAutoRecovery implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'IdleAutoRecovery';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * actions  **参数解释**：自动授权的维修动作列表。节点故障产生计划事件时，若计划事件类型在列表中则自动授权。 **取值范围**：可选值如下：   - node_reboot：节点重启   - system_maintenance：系统维修   - localdisk_recovery：本地盘恢复
    * mode  **参数解释**：自动授权触发模式。 **取值范围**：可选值如下：  - idle：空闲时自动授权，节点无业务负载时才触发
    * podBlackList  **参数解释**：用户自定义 Pod 名称黑名单列表。名称包含此处字符串的 Pod 不纳入无业务判定范围。 **取值范围**：Pod 名称仅支持小写字母、数字、中划线和点号，以字母或数字开头和结尾，最长 253 个字符 **约束限制**：用户自定义黑名单字段最多可配置 maxBlackListItems 项，默认10项。
    * namespaceBlackList  **参数解释**：用户自定义命名空间黑名单列表。黑名单内命名空间的 Pod 不参与空闲判定。 **取值范围**：命名空间仅支持小写字母、数字和中划线，以字母或数字开头和结尾，最长 63 个字符 **约束限制**：用户自定义黑名单字段最多可配置 maxBlackListItems 项。默认10项。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'actions' => 'string[]',
            'mode' => 'string',
            'podBlackList' => 'string[]',
            'namespaceBlackList' => 'string[]'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * actions  **参数解释**：自动授权的维修动作列表。节点故障产生计划事件时，若计划事件类型在列表中则自动授权。 **取值范围**：可选值如下：   - node_reboot：节点重启   - system_maintenance：系统维修   - localdisk_recovery：本地盘恢复
    * mode  **参数解释**：自动授权触发模式。 **取值范围**：可选值如下：  - idle：空闲时自动授权，节点无业务负载时才触发
    * podBlackList  **参数解释**：用户自定义 Pod 名称黑名单列表。名称包含此处字符串的 Pod 不纳入无业务判定范围。 **取值范围**：Pod 名称仅支持小写字母、数字、中划线和点号，以字母或数字开头和结尾，最长 253 个字符 **约束限制**：用户自定义黑名单字段最多可配置 maxBlackListItems 项，默认10项。
    * namespaceBlackList  **参数解释**：用户自定义命名空间黑名单列表。黑名单内命名空间的 Pod 不参与空闲判定。 **取值范围**：命名空间仅支持小写字母、数字和中划线，以字母或数字开头和结尾，最长 63 个字符 **约束限制**：用户自定义黑名单字段最多可配置 maxBlackListItems 项。默认10项。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'actions' => null,
        'mode' => null,
        'podBlackList' => null,
        'namespaceBlackList' => null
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
    * actions  **参数解释**：自动授权的维修动作列表。节点故障产生计划事件时，若计划事件类型在列表中则自动授权。 **取值范围**：可选值如下：   - node_reboot：节点重启   - system_maintenance：系统维修   - localdisk_recovery：本地盘恢复
    * mode  **参数解释**：自动授权触发模式。 **取值范围**：可选值如下：  - idle：空闲时自动授权，节点无业务负载时才触发
    * podBlackList  **参数解释**：用户自定义 Pod 名称黑名单列表。名称包含此处字符串的 Pod 不纳入无业务判定范围。 **取值范围**：Pod 名称仅支持小写字母、数字、中划线和点号，以字母或数字开头和结尾，最长 253 个字符 **约束限制**：用户自定义黑名单字段最多可配置 maxBlackListItems 项，默认10项。
    * namespaceBlackList  **参数解释**：用户自定义命名空间黑名单列表。黑名单内命名空间的 Pod 不参与空闲判定。 **取值范围**：命名空间仅支持小写字母、数字和中划线，以字母或数字开头和结尾，最长 63 个字符 **约束限制**：用户自定义黑名单字段最多可配置 maxBlackListItems 项。默认10项。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'actions' => 'actions',
            'mode' => 'mode',
            'podBlackList' => 'podBlackList',
            'namespaceBlackList' => 'namespaceBlackList'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * actions  **参数解释**：自动授权的维修动作列表。节点故障产生计划事件时，若计划事件类型在列表中则自动授权。 **取值范围**：可选值如下：   - node_reboot：节点重启   - system_maintenance：系统维修   - localdisk_recovery：本地盘恢复
    * mode  **参数解释**：自动授权触发模式。 **取值范围**：可选值如下：  - idle：空闲时自动授权，节点无业务负载时才触发
    * podBlackList  **参数解释**：用户自定义 Pod 名称黑名单列表。名称包含此处字符串的 Pod 不纳入无业务判定范围。 **取值范围**：Pod 名称仅支持小写字母、数字、中划线和点号，以字母或数字开头和结尾，最长 253 个字符 **约束限制**：用户自定义黑名单字段最多可配置 maxBlackListItems 项，默认10项。
    * namespaceBlackList  **参数解释**：用户自定义命名空间黑名单列表。黑名单内命名空间的 Pod 不参与空闲判定。 **取值范围**：命名空间仅支持小写字母、数字和中划线，以字母或数字开头和结尾，最长 63 个字符 **约束限制**：用户自定义黑名单字段最多可配置 maxBlackListItems 项。默认10项。
    *
    * @var string[]
    */
    protected static $setters = [
            'actions' => 'setActions',
            'mode' => 'setMode',
            'podBlackList' => 'setPodBlackList',
            'namespaceBlackList' => 'setNamespaceBlackList'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * actions  **参数解释**：自动授权的维修动作列表。节点故障产生计划事件时，若计划事件类型在列表中则自动授权。 **取值范围**：可选值如下：   - node_reboot：节点重启   - system_maintenance：系统维修   - localdisk_recovery：本地盘恢复
    * mode  **参数解释**：自动授权触发模式。 **取值范围**：可选值如下：  - idle：空闲时自动授权，节点无业务负载时才触发
    * podBlackList  **参数解释**：用户自定义 Pod 名称黑名单列表。名称包含此处字符串的 Pod 不纳入无业务判定范围。 **取值范围**：Pod 名称仅支持小写字母、数字、中划线和点号，以字母或数字开头和结尾，最长 253 个字符 **约束限制**：用户自定义黑名单字段最多可配置 maxBlackListItems 项，默认10项。
    * namespaceBlackList  **参数解释**：用户自定义命名空间黑名单列表。黑名单内命名空间的 Pod 不参与空闲判定。 **取值范围**：命名空间仅支持小写字母、数字和中划线，以字母或数字开头和结尾，最长 63 个字符 **约束限制**：用户自定义黑名单字段最多可配置 maxBlackListItems 项。默认10项。
    *
    * @var string[]
    */
    protected static $getters = [
            'actions' => 'getActions',
            'mode' => 'getMode',
            'podBlackList' => 'getPodBlackList',
            'namespaceBlackList' => 'getNamespaceBlackList'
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
        $this->container['actions'] = isset($data['actions']) ? $data['actions'] : null;
        $this->container['mode'] = isset($data['mode']) ? $data['mode'] : null;
        $this->container['podBlackList'] = isset($data['podBlackList']) ? $data['podBlackList'] : null;
        $this->container['namespaceBlackList'] = isset($data['namespaceBlackList']) ? $data['namespaceBlackList'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
        if ($this->container['actions'] === null) {
            $invalidProperties[] = "'actions' can't be null";
        }
        if ($this->container['mode'] === null) {
            $invalidProperties[] = "'mode' can't be null";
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
    * Gets actions
    *  **参数解释**：自动授权的维修动作列表。节点故障产生计划事件时，若计划事件类型在列表中则自动授权。 **取值范围**：可选值如下：   - node_reboot：节点重启   - system_maintenance：系统维修   - localdisk_recovery：本地盘恢复
    *
    * @return string[]
    */
    public function getActions()
    {
        return $this->container['actions'];
    }

    /**
    * Sets actions
    *
    * @param string[] $actions **参数解释**：自动授权的维修动作列表。节点故障产生计划事件时，若计划事件类型在列表中则自动授权。 **取值范围**：可选值如下：   - node_reboot：节点重启   - system_maintenance：系统维修   - localdisk_recovery：本地盘恢复
    *
    * @return $this
    */
    public function setActions($actions)
    {
        $this->container['actions'] = $actions;
        return $this;
    }

    /**
    * Gets mode
    *  **参数解释**：自动授权触发模式。 **取值范围**：可选值如下：  - idle：空闲时自动授权，节点无业务负载时才触发
    *
    * @return string
    */
    public function getMode()
    {
        return $this->container['mode'];
    }

    /**
    * Sets mode
    *
    * @param string $mode **参数解释**：自动授权触发模式。 **取值范围**：可选值如下：  - idle：空闲时自动授权，节点无业务负载时才触发
    *
    * @return $this
    */
    public function setMode($mode)
    {
        $this->container['mode'] = $mode;
        return $this;
    }

    /**
    * Gets podBlackList
    *  **参数解释**：用户自定义 Pod 名称黑名单列表。名称包含此处字符串的 Pod 不纳入无业务判定范围。 **取值范围**：Pod 名称仅支持小写字母、数字、中划线和点号，以字母或数字开头和结尾，最长 253 个字符 **约束限制**：用户自定义黑名单字段最多可配置 maxBlackListItems 项，默认10项。
    *
    * @return string[]|null
    */
    public function getPodBlackList()
    {
        return $this->container['podBlackList'];
    }

    /**
    * Sets podBlackList
    *
    * @param string[]|null $podBlackList **参数解释**：用户自定义 Pod 名称黑名单列表。名称包含此处字符串的 Pod 不纳入无业务判定范围。 **取值范围**：Pod 名称仅支持小写字母、数字、中划线和点号，以字母或数字开头和结尾，最长 253 个字符 **约束限制**：用户自定义黑名单字段最多可配置 maxBlackListItems 项，默认10项。
    *
    * @return $this
    */
    public function setPodBlackList($podBlackList)
    {
        $this->container['podBlackList'] = $podBlackList;
        return $this;
    }

    /**
    * Gets namespaceBlackList
    *  **参数解释**：用户自定义命名空间黑名单列表。黑名单内命名空间的 Pod 不参与空闲判定。 **取值范围**：命名空间仅支持小写字母、数字和中划线，以字母或数字开头和结尾，最长 63 个字符 **约束限制**：用户自定义黑名单字段最多可配置 maxBlackListItems 项。默认10项。
    *
    * @return string[]|null
    */
    public function getNamespaceBlackList()
    {
        return $this->container['namespaceBlackList'];
    }

    /**
    * Sets namespaceBlackList
    *
    * @param string[]|null $namespaceBlackList **参数解释**：用户自定义命名空间黑名单列表。黑名单内命名空间的 Pod 不参与空闲判定。 **取值范围**：命名空间仅支持小写字母、数字和中划线，以字母或数字开头和结尾，最长 63 个字符 **约束限制**：用户自定义黑名单字段最多可配置 maxBlackListItems 项。默认10项。
    *
    * @return $this
    */
    public function setNamespaceBlackList($namespaceBlackList)
    {
        $this->container['namespaceBlackList'] = $namespaceBlackList;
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

