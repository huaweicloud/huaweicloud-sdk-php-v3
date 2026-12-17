<?php

namespace HuaweiCloud\SDK\ModelArts\V1\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class IdleAutoRecoveryDefaults implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'IdleAutoRecoveryDefaults';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * namespaceBlackList  **参数解释**：命名空间黑名单列表，黑名单内命名空间的 Pod 不参与空闲判定。
    * podBlackList  **参数解释**：Pod 名称黑名单列表，名称包含此处字段的 Pod 不参与空闲判定。
    * excludeDaemonSet  **参数解释**：是否排除 DaemonSet Pod（不参与空闲判定）。 **取值范围**：可选值如下：  - true：排除，DaemonSet Pod 作为系统Pod，不参与空闲判定。  - false：不排除，DaemonSet Pod 作为业务Pod，参与空闲判定。
    * maxBlackListItems  **参数解释**：用户新增配置的黑名单最大条目数。默认为10项。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'namespaceBlackList' => 'string[]',
            'podBlackList' => 'string[]',
            'excludeDaemonSet' => 'bool',
            'maxBlackListItems' => 'int'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * namespaceBlackList  **参数解释**：命名空间黑名单列表，黑名单内命名空间的 Pod 不参与空闲判定。
    * podBlackList  **参数解释**：Pod 名称黑名单列表，名称包含此处字段的 Pod 不参与空闲判定。
    * excludeDaemonSet  **参数解释**：是否排除 DaemonSet Pod（不参与空闲判定）。 **取值范围**：可选值如下：  - true：排除，DaemonSet Pod 作为系统Pod，不参与空闲判定。  - false：不排除，DaemonSet Pod 作为业务Pod，参与空闲判定。
    * maxBlackListItems  **参数解释**：用户新增配置的黑名单最大条目数。默认为10项。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'namespaceBlackList' => null,
        'podBlackList' => null,
        'excludeDaemonSet' => null,
        'maxBlackListItems' => 'int32'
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
    * namespaceBlackList  **参数解释**：命名空间黑名单列表，黑名单内命名空间的 Pod 不参与空闲判定。
    * podBlackList  **参数解释**：Pod 名称黑名单列表，名称包含此处字段的 Pod 不参与空闲判定。
    * excludeDaemonSet  **参数解释**：是否排除 DaemonSet Pod（不参与空闲判定）。 **取值范围**：可选值如下：  - true：排除，DaemonSet Pod 作为系统Pod，不参与空闲判定。  - false：不排除，DaemonSet Pod 作为业务Pod，参与空闲判定。
    * maxBlackListItems  **参数解释**：用户新增配置的黑名单最大条目数。默认为10项。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'namespaceBlackList' => 'namespaceBlackList',
            'podBlackList' => 'podBlackList',
            'excludeDaemonSet' => 'excludeDaemonSet',
            'maxBlackListItems' => 'maxBlackListItems'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * namespaceBlackList  **参数解释**：命名空间黑名单列表，黑名单内命名空间的 Pod 不参与空闲判定。
    * podBlackList  **参数解释**：Pod 名称黑名单列表，名称包含此处字段的 Pod 不参与空闲判定。
    * excludeDaemonSet  **参数解释**：是否排除 DaemonSet Pod（不参与空闲判定）。 **取值范围**：可选值如下：  - true：排除，DaemonSet Pod 作为系统Pod，不参与空闲判定。  - false：不排除，DaemonSet Pod 作为业务Pod，参与空闲判定。
    * maxBlackListItems  **参数解释**：用户新增配置的黑名单最大条目数。默认为10项。
    *
    * @var string[]
    */
    protected static $setters = [
            'namespaceBlackList' => 'setNamespaceBlackList',
            'podBlackList' => 'setPodBlackList',
            'excludeDaemonSet' => 'setExcludeDaemonSet',
            'maxBlackListItems' => 'setMaxBlackListItems'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * namespaceBlackList  **参数解释**：命名空间黑名单列表，黑名单内命名空间的 Pod 不参与空闲判定。
    * podBlackList  **参数解释**：Pod 名称黑名单列表，名称包含此处字段的 Pod 不参与空闲判定。
    * excludeDaemonSet  **参数解释**：是否排除 DaemonSet Pod（不参与空闲判定）。 **取值范围**：可选值如下：  - true：排除，DaemonSet Pod 作为系统Pod，不参与空闲判定。  - false：不排除，DaemonSet Pod 作为业务Pod，参与空闲判定。
    * maxBlackListItems  **参数解释**：用户新增配置的黑名单最大条目数。默认为10项。
    *
    * @var string[]
    */
    protected static $getters = [
            'namespaceBlackList' => 'getNamespaceBlackList',
            'podBlackList' => 'getPodBlackList',
            'excludeDaemonSet' => 'getExcludeDaemonSet',
            'maxBlackListItems' => 'getMaxBlackListItems'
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
        $this->container['namespaceBlackList'] = isset($data['namespaceBlackList']) ? $data['namespaceBlackList'] : null;
        $this->container['podBlackList'] = isset($data['podBlackList']) ? $data['podBlackList'] : null;
        $this->container['excludeDaemonSet'] = isset($data['excludeDaemonSet']) ? $data['excludeDaemonSet'] : null;
        $this->container['maxBlackListItems'] = isset($data['maxBlackListItems']) ? $data['maxBlackListItems'] : null;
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
    * Gets namespaceBlackList
    *  **参数解释**：命名空间黑名单列表，黑名单内命名空间的 Pod 不参与空闲判定。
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
    * @param string[]|null $namespaceBlackList **参数解释**：命名空间黑名单列表，黑名单内命名空间的 Pod 不参与空闲判定。
    *
    * @return $this
    */
    public function setNamespaceBlackList($namespaceBlackList)
    {
        $this->container['namespaceBlackList'] = $namespaceBlackList;
        return $this;
    }

    /**
    * Gets podBlackList
    *  **参数解释**：Pod 名称黑名单列表，名称包含此处字段的 Pod 不参与空闲判定。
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
    * @param string[]|null $podBlackList **参数解释**：Pod 名称黑名单列表，名称包含此处字段的 Pod 不参与空闲判定。
    *
    * @return $this
    */
    public function setPodBlackList($podBlackList)
    {
        $this->container['podBlackList'] = $podBlackList;
        return $this;
    }

    /**
    * Gets excludeDaemonSet
    *  **参数解释**：是否排除 DaemonSet Pod（不参与空闲判定）。 **取值范围**：可选值如下：  - true：排除，DaemonSet Pod 作为系统Pod，不参与空闲判定。  - false：不排除，DaemonSet Pod 作为业务Pod，参与空闲判定。
    *
    * @return bool|null
    */
    public function getExcludeDaemonSet()
    {
        return $this->container['excludeDaemonSet'];
    }

    /**
    * Sets excludeDaemonSet
    *
    * @param bool|null $excludeDaemonSet **参数解释**：是否排除 DaemonSet Pod（不参与空闲判定）。 **取值范围**：可选值如下：  - true：排除，DaemonSet Pod 作为系统Pod，不参与空闲判定。  - false：不排除，DaemonSet Pod 作为业务Pod，参与空闲判定。
    *
    * @return $this
    */
    public function setExcludeDaemonSet($excludeDaemonSet)
    {
        $this->container['excludeDaemonSet'] = $excludeDaemonSet;
        return $this;
    }

    /**
    * Gets maxBlackListItems
    *  **参数解释**：用户新增配置的黑名单最大条目数。默认为10项。
    *
    * @return int|null
    */
    public function getMaxBlackListItems()
    {
        return $this->container['maxBlackListItems'];
    }

    /**
    * Sets maxBlackListItems
    *
    * @param int|null $maxBlackListItems **参数解释**：用户新增配置的黑名单最大条目数。默认为10项。
    *
    * @return $this
    */
    public function setMaxBlackListItems($maxBlackListItems)
    {
        $this->container['maxBlackListItems'] = $maxBlackListItems;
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

