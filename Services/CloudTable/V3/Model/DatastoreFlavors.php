<?php

namespace HuaweiCloud\SDK\CloudTable\V3\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class DatastoreFlavors implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'DatastoreFlavors';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * datastore  datastore
    * supportedFeatures  **参数解释**：该引擎版本支持的 feature_map 键及其取值规则。 **约束限制**：不涉及。 **取值范围**：数组元素个数 0-64。 **默认取值**：不涉及，无特性配置时返回空数组。
    * flavorGroups  **参数解释**：按节点类型分组的规格列表。 **约束限制**：不涉及。 **取值范围**：数组元素个数 0-16。 **默认取值**：不涉及，无匹配规格时返回空数组。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'datastore' => '\HuaweiCloud\SDK\CloudTable\V3\Model\ClusterDatastore',
            'supportedFeatures' => '\HuaweiCloud\SDK\CloudTable\V3\Model\FeatureSpec[]',
            'flavorGroups' => '\HuaweiCloud\SDK\CloudTable\V3\Model\InstanceTypeFlavorGroup[]'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * datastore  datastore
    * supportedFeatures  **参数解释**：该引擎版本支持的 feature_map 键及其取值规则。 **约束限制**：不涉及。 **取值范围**：数组元素个数 0-64。 **默认取值**：不涉及，无特性配置时返回空数组。
    * flavorGroups  **参数解释**：按节点类型分组的规格列表。 **约束限制**：不涉及。 **取值范围**：数组元素个数 0-16。 **默认取值**：不涉及，无匹配规格时返回空数组。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'datastore' => null,
        'supportedFeatures' => null,
        'flavorGroups' => null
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
    * datastore  datastore
    * supportedFeatures  **参数解释**：该引擎版本支持的 feature_map 键及其取值规则。 **约束限制**：不涉及。 **取值范围**：数组元素个数 0-64。 **默认取值**：不涉及，无特性配置时返回空数组。
    * flavorGroups  **参数解释**：按节点类型分组的规格列表。 **约束限制**：不涉及。 **取值范围**：数组元素个数 0-16。 **默认取值**：不涉及，无匹配规格时返回空数组。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'datastore' => 'datastore',
            'supportedFeatures' => 'supported_features',
            'flavorGroups' => 'flavor_groups'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * datastore  datastore
    * supportedFeatures  **参数解释**：该引擎版本支持的 feature_map 键及其取值规则。 **约束限制**：不涉及。 **取值范围**：数组元素个数 0-64。 **默认取值**：不涉及，无特性配置时返回空数组。
    * flavorGroups  **参数解释**：按节点类型分组的规格列表。 **约束限制**：不涉及。 **取值范围**：数组元素个数 0-16。 **默认取值**：不涉及，无匹配规格时返回空数组。
    *
    * @var string[]
    */
    protected static $setters = [
            'datastore' => 'setDatastore',
            'supportedFeatures' => 'setSupportedFeatures',
            'flavorGroups' => 'setFlavorGroups'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * datastore  datastore
    * supportedFeatures  **参数解释**：该引擎版本支持的 feature_map 键及其取值规则。 **约束限制**：不涉及。 **取值范围**：数组元素个数 0-64。 **默认取值**：不涉及，无特性配置时返回空数组。
    * flavorGroups  **参数解释**：按节点类型分组的规格列表。 **约束限制**：不涉及。 **取值范围**：数组元素个数 0-16。 **默认取值**：不涉及，无匹配规格时返回空数组。
    *
    * @var string[]
    */
    protected static $getters = [
            'datastore' => 'getDatastore',
            'supportedFeatures' => 'getSupportedFeatures',
            'flavorGroups' => 'getFlavorGroups'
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
        $this->container['datastore'] = isset($data['datastore']) ? $data['datastore'] : null;
        $this->container['supportedFeatures'] = isset($data['supportedFeatures']) ? $data['supportedFeatures'] : null;
        $this->container['flavorGroups'] = isset($data['flavorGroups']) ? $data['flavorGroups'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
        if ($this->container['datastore'] === null) {
            $invalidProperties[] = "'datastore' can't be null";
        }
        if ($this->container['supportedFeatures'] === null) {
            $invalidProperties[] = "'supportedFeatures' can't be null";
        }
        if ($this->container['flavorGroups'] === null) {
            $invalidProperties[] = "'flavorGroups' can't be null";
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
    * Gets datastore
    *  datastore
    *
    * @return \HuaweiCloud\SDK\CloudTable\V3\Model\ClusterDatastore
    */
    public function getDatastore()
    {
        return $this->container['datastore'];
    }

    /**
    * Sets datastore
    *
    * @param \HuaweiCloud\SDK\CloudTable\V3\Model\ClusterDatastore $datastore datastore
    *
    * @return $this
    */
    public function setDatastore($datastore)
    {
        $this->container['datastore'] = $datastore;
        return $this;
    }

    /**
    * Gets supportedFeatures
    *  **参数解释**：该引擎版本支持的 feature_map 键及其取值规则。 **约束限制**：不涉及。 **取值范围**：数组元素个数 0-64。 **默认取值**：不涉及，无特性配置时返回空数组。
    *
    * @return \HuaweiCloud\SDK\CloudTable\V3\Model\FeatureSpec[]
    */
    public function getSupportedFeatures()
    {
        return $this->container['supportedFeatures'];
    }

    /**
    * Sets supportedFeatures
    *
    * @param \HuaweiCloud\SDK\CloudTable\V3\Model\FeatureSpec[] $supportedFeatures **参数解释**：该引擎版本支持的 feature_map 键及其取值规则。 **约束限制**：不涉及。 **取值范围**：数组元素个数 0-64。 **默认取值**：不涉及，无特性配置时返回空数组。
    *
    * @return $this
    */
    public function setSupportedFeatures($supportedFeatures)
    {
        $this->container['supportedFeatures'] = $supportedFeatures;
        return $this;
    }

    /**
    * Gets flavorGroups
    *  **参数解释**：按节点类型分组的规格列表。 **约束限制**：不涉及。 **取值范围**：数组元素个数 0-16。 **默认取值**：不涉及，无匹配规格时返回空数组。
    *
    * @return \HuaweiCloud\SDK\CloudTable\V3\Model\InstanceTypeFlavorGroup[]
    */
    public function getFlavorGroups()
    {
        return $this->container['flavorGroups'];
    }

    /**
    * Sets flavorGroups
    *
    * @param \HuaweiCloud\SDK\CloudTable\V3\Model\InstanceTypeFlavorGroup[] $flavorGroups **参数解释**：按节点类型分组的规格列表。 **约束限制**：不涉及。 **取值范围**：数组元素个数 0-16。 **默认取值**：不涉及，无匹配规格时返回空数组。
    *
    * @return $this
    */
    public function setFlavorGroups($flavorGroups)
    {
        $this->container['flavorGroups'] = $flavorGroups;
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

