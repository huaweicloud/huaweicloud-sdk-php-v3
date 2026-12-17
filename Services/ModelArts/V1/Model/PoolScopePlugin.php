<?php

namespace HuaweiCloud\SDK\ModelArts\V1\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class PoolScopePlugin implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'PoolScopePlugin';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * scope  **参数解释**：作业类型。 **取值范围**：可选值如下：   - Train：训练作业   - Infer：推理作业   - [Notebook：Notebook作业](tag:hc)   - [X-Infer：Kubeinfer作业](tag:hc)   - [X-Infer2.0: 推理2.0 X-In作业](tag:hcs)
    * plugins  **参数解释**：插件列表。
    * externalDependency  **参数解释**：是否有外部依赖。 **取值范围**：可选值如下：   - false： 启用该作业类型没有外部依赖。   - true：启用该作业类型有外部依赖。
    * supportRetry  **参数解释**：是否支持失败重试。 **取值范围**：可选值如下：   - false：不支持。   - true：支持。
    * reservedNetworkCidr  **参数解释**：保留网段。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'scope' => 'string',
            'plugins' => 'string[]',
            'externalDependency' => 'bool',
            'supportRetry' => 'bool',
            'reservedNetworkCidr' => 'string[]'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * scope  **参数解释**：作业类型。 **取值范围**：可选值如下：   - Train：训练作业   - Infer：推理作业   - [Notebook：Notebook作业](tag:hc)   - [X-Infer：Kubeinfer作业](tag:hc)   - [X-Infer2.0: 推理2.0 X-In作业](tag:hcs)
    * plugins  **参数解释**：插件列表。
    * externalDependency  **参数解释**：是否有外部依赖。 **取值范围**：可选值如下：   - false： 启用该作业类型没有外部依赖。   - true：启用该作业类型有外部依赖。
    * supportRetry  **参数解释**：是否支持失败重试。 **取值范围**：可选值如下：   - false：不支持。   - true：支持。
    * reservedNetworkCidr  **参数解释**：保留网段。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'scope' => null,
        'plugins' => null,
        'externalDependency' => null,
        'supportRetry' => null,
        'reservedNetworkCidr' => null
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
    * scope  **参数解释**：作业类型。 **取值范围**：可选值如下：   - Train：训练作业   - Infer：推理作业   - [Notebook：Notebook作业](tag:hc)   - [X-Infer：Kubeinfer作业](tag:hc)   - [X-Infer2.0: 推理2.0 X-In作业](tag:hcs)
    * plugins  **参数解释**：插件列表。
    * externalDependency  **参数解释**：是否有外部依赖。 **取值范围**：可选值如下：   - false： 启用该作业类型没有外部依赖。   - true：启用该作业类型有外部依赖。
    * supportRetry  **参数解释**：是否支持失败重试。 **取值范围**：可选值如下：   - false：不支持。   - true：支持。
    * reservedNetworkCidr  **参数解释**：保留网段。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'scope' => 'scope',
            'plugins' => 'plugins',
            'externalDependency' => 'externalDependency',
            'supportRetry' => 'supportRetry',
            'reservedNetworkCidr' => 'reservedNetworkCidr'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * scope  **参数解释**：作业类型。 **取值范围**：可选值如下：   - Train：训练作业   - Infer：推理作业   - [Notebook：Notebook作业](tag:hc)   - [X-Infer：Kubeinfer作业](tag:hc)   - [X-Infer2.0: 推理2.0 X-In作业](tag:hcs)
    * plugins  **参数解释**：插件列表。
    * externalDependency  **参数解释**：是否有外部依赖。 **取值范围**：可选值如下：   - false： 启用该作业类型没有外部依赖。   - true：启用该作业类型有外部依赖。
    * supportRetry  **参数解释**：是否支持失败重试。 **取值范围**：可选值如下：   - false：不支持。   - true：支持。
    * reservedNetworkCidr  **参数解释**：保留网段。
    *
    * @var string[]
    */
    protected static $setters = [
            'scope' => 'setScope',
            'plugins' => 'setPlugins',
            'externalDependency' => 'setExternalDependency',
            'supportRetry' => 'setSupportRetry',
            'reservedNetworkCidr' => 'setReservedNetworkCidr'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * scope  **参数解释**：作业类型。 **取值范围**：可选值如下：   - Train：训练作业   - Infer：推理作业   - [Notebook：Notebook作业](tag:hc)   - [X-Infer：Kubeinfer作业](tag:hc)   - [X-Infer2.0: 推理2.0 X-In作业](tag:hcs)
    * plugins  **参数解释**：插件列表。
    * externalDependency  **参数解释**：是否有外部依赖。 **取值范围**：可选值如下：   - false： 启用该作业类型没有外部依赖。   - true：启用该作业类型有外部依赖。
    * supportRetry  **参数解释**：是否支持失败重试。 **取值范围**：可选值如下：   - false：不支持。   - true：支持。
    * reservedNetworkCidr  **参数解释**：保留网段。
    *
    * @var string[]
    */
    protected static $getters = [
            'scope' => 'getScope',
            'plugins' => 'getPlugins',
            'externalDependency' => 'getExternalDependency',
            'supportRetry' => 'getSupportRetry',
            'reservedNetworkCidr' => 'getReservedNetworkCidr'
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
        $this->container['scope'] = isset($data['scope']) ? $data['scope'] : null;
        $this->container['plugins'] = isset($data['plugins']) ? $data['plugins'] : null;
        $this->container['externalDependency'] = isset($data['externalDependency']) ? $data['externalDependency'] : null;
        $this->container['supportRetry'] = isset($data['supportRetry']) ? $data['supportRetry'] : null;
        $this->container['reservedNetworkCidr'] = isset($data['reservedNetworkCidr']) ? $data['reservedNetworkCidr'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
        if ($this->container['scope'] === null) {
            $invalidProperties[] = "'scope' can't be null";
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
    * Gets scope
    *  **参数解释**：作业类型。 **取值范围**：可选值如下：   - Train：训练作业   - Infer：推理作业   - [Notebook：Notebook作业](tag:hc)   - [X-Infer：Kubeinfer作业](tag:hc)   - [X-Infer2.0: 推理2.0 X-In作业](tag:hcs)
    *
    * @return string
    */
    public function getScope()
    {
        return $this->container['scope'];
    }

    /**
    * Sets scope
    *
    * @param string $scope **参数解释**：作业类型。 **取值范围**：可选值如下：   - Train：训练作业   - Infer：推理作业   - [Notebook：Notebook作业](tag:hc)   - [X-Infer：Kubeinfer作业](tag:hc)   - [X-Infer2.0: 推理2.0 X-In作业](tag:hcs)
    *
    * @return $this
    */
    public function setScope($scope)
    {
        $this->container['scope'] = $scope;
        return $this;
    }

    /**
    * Gets plugins
    *  **参数解释**：插件列表。
    *
    * @return string[]|null
    */
    public function getPlugins()
    {
        return $this->container['plugins'];
    }

    /**
    * Sets plugins
    *
    * @param string[]|null $plugins **参数解释**：插件列表。
    *
    * @return $this
    */
    public function setPlugins($plugins)
    {
        $this->container['plugins'] = $plugins;
        return $this;
    }

    /**
    * Gets externalDependency
    *  **参数解释**：是否有外部依赖。 **取值范围**：可选值如下：   - false： 启用该作业类型没有外部依赖。   - true：启用该作业类型有外部依赖。
    *
    * @return bool|null
    */
    public function getExternalDependency()
    {
        return $this->container['externalDependency'];
    }

    /**
    * Sets externalDependency
    *
    * @param bool|null $externalDependency **参数解释**：是否有外部依赖。 **取值范围**：可选值如下：   - false： 启用该作业类型没有外部依赖。   - true：启用该作业类型有外部依赖。
    *
    * @return $this
    */
    public function setExternalDependency($externalDependency)
    {
        $this->container['externalDependency'] = $externalDependency;
        return $this;
    }

    /**
    * Gets supportRetry
    *  **参数解释**：是否支持失败重试。 **取值范围**：可选值如下：   - false：不支持。   - true：支持。
    *
    * @return bool|null
    */
    public function getSupportRetry()
    {
        return $this->container['supportRetry'];
    }

    /**
    * Sets supportRetry
    *
    * @param bool|null $supportRetry **参数解释**：是否支持失败重试。 **取值范围**：可选值如下：   - false：不支持。   - true：支持。
    *
    * @return $this
    */
    public function setSupportRetry($supportRetry)
    {
        $this->container['supportRetry'] = $supportRetry;
        return $this;
    }

    /**
    * Gets reservedNetworkCidr
    *  **参数解释**：保留网段。
    *
    * @return string[]|null
    */
    public function getReservedNetworkCidr()
    {
        return $this->container['reservedNetworkCidr'];
    }

    /**
    * Sets reservedNetworkCidr
    *
    * @param string[]|null $reservedNetworkCidr **参数解释**：保留网段。
    *
    * @return $this
    */
    public function setReservedNetworkCidr($reservedNetworkCidr)
    {
        $this->container['reservedNetworkCidr'] = $reservedNetworkCidr;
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

