<?php

namespace HuaweiCloud\SDK\Cce\V3\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class NodeProvisionOptions implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'NodeProvisionOptions';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * allocationStrategy  **参数解释**： 多规格实例分配策略。当配置了多个规格时，弹性伸缩（AS）服务根据该策略选择实际创建的实例规格。 **约束限制**： 不涉及 **取值范围**： - capacity-optimized-prioritized：在规格容量满足范围内按用户指定的规格列表顺序排序，适用于竞价计费模式。 - price-capacity-optimized：按规格容量+价格数据排序，适用于竞价计费模式。 - capacity-optimized：按规格容量排序，适用于竞价计费模式。 - lowest-price：按规格价格排序，适用于竞价/按需计费模式。 - prioritized：按用户指定的规格列表顺序排序，适用于按需计费模式。  **默认取值**： 竞价计费时默认为lowest-price；按需计费时默认为prioritized。
    * availableZones  **参数解释**： 待创建节点可用的可用区列表，弹性伸缩（AS）服务将从该列表中为每个实例选择合适的可用区。 **约束限制**： - 至少需要指定1个可用区 - 当集群为分布式集群时，所选可用区必须归属于当前分区（partition）。  **取值范围**： [CCE支持的可用区请参考[地区和终端节点](https://console.huaweicloud.com/apiexplorer/#/endpoint/CCE)。](tag:hws) [CCE支持的可用区请参考[地区和终端节点](https://console-intl.huaweicloud.com/apiexplorer/#/endpoint/CCE)。](tag:hws_hk) **默认取值**： 不涉及
    * flavors  **参数解释**： 待创建节点可用的规格列表，弹性伸缩（AS）服务将从该列表中为每个实例选择合适的规格。 **约束限制**： - 数量为1~10。 - 不支持按需计费规格和竞价计费规格混用 - 不支持x86和ARM规格混用 - 不支持裸金属服务器 BMS 规格  **取值范围**： 不涉及 **默认取值**： 不涉及
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'allocationStrategy' => 'string',
            'availableZones' => 'string[]',
            'flavors' => 'string[]'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * allocationStrategy  **参数解释**： 多规格实例分配策略。当配置了多个规格时，弹性伸缩（AS）服务根据该策略选择实际创建的实例规格。 **约束限制**： 不涉及 **取值范围**： - capacity-optimized-prioritized：在规格容量满足范围内按用户指定的规格列表顺序排序，适用于竞价计费模式。 - price-capacity-optimized：按规格容量+价格数据排序，适用于竞价计费模式。 - capacity-optimized：按规格容量排序，适用于竞价计费模式。 - lowest-price：按规格价格排序，适用于竞价/按需计费模式。 - prioritized：按用户指定的规格列表顺序排序，适用于按需计费模式。  **默认取值**： 竞价计费时默认为lowest-price；按需计费时默认为prioritized。
    * availableZones  **参数解释**： 待创建节点可用的可用区列表，弹性伸缩（AS）服务将从该列表中为每个实例选择合适的可用区。 **约束限制**： - 至少需要指定1个可用区 - 当集群为分布式集群时，所选可用区必须归属于当前分区（partition）。  **取值范围**： [CCE支持的可用区请参考[地区和终端节点](https://console.huaweicloud.com/apiexplorer/#/endpoint/CCE)。](tag:hws) [CCE支持的可用区请参考[地区和终端节点](https://console-intl.huaweicloud.com/apiexplorer/#/endpoint/CCE)。](tag:hws_hk) **默认取值**： 不涉及
    * flavors  **参数解释**： 待创建节点可用的规格列表，弹性伸缩（AS）服务将从该列表中为每个实例选择合适的规格。 **约束限制**： - 数量为1~10。 - 不支持按需计费规格和竞价计费规格混用 - 不支持x86和ARM规格混用 - 不支持裸金属服务器 BMS 规格  **取值范围**： 不涉及 **默认取值**： 不涉及
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'allocationStrategy' => null,
        'availableZones' => null,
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
    * allocationStrategy  **参数解释**： 多规格实例分配策略。当配置了多个规格时，弹性伸缩（AS）服务根据该策略选择实际创建的实例规格。 **约束限制**： 不涉及 **取值范围**： - capacity-optimized-prioritized：在规格容量满足范围内按用户指定的规格列表顺序排序，适用于竞价计费模式。 - price-capacity-optimized：按规格容量+价格数据排序，适用于竞价计费模式。 - capacity-optimized：按规格容量排序，适用于竞价计费模式。 - lowest-price：按规格价格排序，适用于竞价/按需计费模式。 - prioritized：按用户指定的规格列表顺序排序，适用于按需计费模式。  **默认取值**： 竞价计费时默认为lowest-price；按需计费时默认为prioritized。
    * availableZones  **参数解释**： 待创建节点可用的可用区列表，弹性伸缩（AS）服务将从该列表中为每个实例选择合适的可用区。 **约束限制**： - 至少需要指定1个可用区 - 当集群为分布式集群时，所选可用区必须归属于当前分区（partition）。  **取值范围**： [CCE支持的可用区请参考[地区和终端节点](https://console.huaweicloud.com/apiexplorer/#/endpoint/CCE)。](tag:hws) [CCE支持的可用区请参考[地区和终端节点](https://console-intl.huaweicloud.com/apiexplorer/#/endpoint/CCE)。](tag:hws_hk) **默认取值**： 不涉及
    * flavors  **参数解释**： 待创建节点可用的规格列表，弹性伸缩（AS）服务将从该列表中为每个实例选择合适的规格。 **约束限制**： - 数量为1~10。 - 不支持按需计费规格和竞价计费规格混用 - 不支持x86和ARM规格混用 - 不支持裸金属服务器 BMS 规格  **取值范围**： 不涉及 **默认取值**： 不涉及
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'allocationStrategy' => 'allocationStrategy',
            'availableZones' => 'availableZones',
            'flavors' => 'flavors'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * allocationStrategy  **参数解释**： 多规格实例分配策略。当配置了多个规格时，弹性伸缩（AS）服务根据该策略选择实际创建的实例规格。 **约束限制**： 不涉及 **取值范围**： - capacity-optimized-prioritized：在规格容量满足范围内按用户指定的规格列表顺序排序，适用于竞价计费模式。 - price-capacity-optimized：按规格容量+价格数据排序，适用于竞价计费模式。 - capacity-optimized：按规格容量排序，适用于竞价计费模式。 - lowest-price：按规格价格排序，适用于竞价/按需计费模式。 - prioritized：按用户指定的规格列表顺序排序，适用于按需计费模式。  **默认取值**： 竞价计费时默认为lowest-price；按需计费时默认为prioritized。
    * availableZones  **参数解释**： 待创建节点可用的可用区列表，弹性伸缩（AS）服务将从该列表中为每个实例选择合适的可用区。 **约束限制**： - 至少需要指定1个可用区 - 当集群为分布式集群时，所选可用区必须归属于当前分区（partition）。  **取值范围**： [CCE支持的可用区请参考[地区和终端节点](https://console.huaweicloud.com/apiexplorer/#/endpoint/CCE)。](tag:hws) [CCE支持的可用区请参考[地区和终端节点](https://console-intl.huaweicloud.com/apiexplorer/#/endpoint/CCE)。](tag:hws_hk) **默认取值**： 不涉及
    * flavors  **参数解释**： 待创建节点可用的规格列表，弹性伸缩（AS）服务将从该列表中为每个实例选择合适的规格。 **约束限制**： - 数量为1~10。 - 不支持按需计费规格和竞价计费规格混用 - 不支持x86和ARM规格混用 - 不支持裸金属服务器 BMS 规格  **取值范围**： 不涉及 **默认取值**： 不涉及
    *
    * @var string[]
    */
    protected static $setters = [
            'allocationStrategy' => 'setAllocationStrategy',
            'availableZones' => 'setAvailableZones',
            'flavors' => 'setFlavors'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * allocationStrategy  **参数解释**： 多规格实例分配策略。当配置了多个规格时，弹性伸缩（AS）服务根据该策略选择实际创建的实例规格。 **约束限制**： 不涉及 **取值范围**： - capacity-optimized-prioritized：在规格容量满足范围内按用户指定的规格列表顺序排序，适用于竞价计费模式。 - price-capacity-optimized：按规格容量+价格数据排序，适用于竞价计费模式。 - capacity-optimized：按规格容量排序，适用于竞价计费模式。 - lowest-price：按规格价格排序，适用于竞价/按需计费模式。 - prioritized：按用户指定的规格列表顺序排序，适用于按需计费模式。  **默认取值**： 竞价计费时默认为lowest-price；按需计费时默认为prioritized。
    * availableZones  **参数解释**： 待创建节点可用的可用区列表，弹性伸缩（AS）服务将从该列表中为每个实例选择合适的可用区。 **约束限制**： - 至少需要指定1个可用区 - 当集群为分布式集群时，所选可用区必须归属于当前分区（partition）。  **取值范围**： [CCE支持的可用区请参考[地区和终端节点](https://console.huaweicloud.com/apiexplorer/#/endpoint/CCE)。](tag:hws) [CCE支持的可用区请参考[地区和终端节点](https://console-intl.huaweicloud.com/apiexplorer/#/endpoint/CCE)。](tag:hws_hk) **默认取值**： 不涉及
    * flavors  **参数解释**： 待创建节点可用的规格列表，弹性伸缩（AS）服务将从该列表中为每个实例选择合适的规格。 **约束限制**： - 数量为1~10。 - 不支持按需计费规格和竞价计费规格混用 - 不支持x86和ARM规格混用 - 不支持裸金属服务器 BMS 规格  **取值范围**： 不涉及 **默认取值**： 不涉及
    *
    * @var string[]
    */
    protected static $getters = [
            'allocationStrategy' => 'getAllocationStrategy',
            'availableZones' => 'getAvailableZones',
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
        $this->container['allocationStrategy'] = isset($data['allocationStrategy']) ? $data['allocationStrategy'] : null;
        $this->container['availableZones'] = isset($data['availableZones']) ? $data['availableZones'] : null;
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
        if ($this->container['availableZones'] === null) {
            $invalidProperties[] = "'availableZones' can't be null";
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
    * Gets allocationStrategy
    *  **参数解释**： 多规格实例分配策略。当配置了多个规格时，弹性伸缩（AS）服务根据该策略选择实际创建的实例规格。 **约束限制**： 不涉及 **取值范围**： - capacity-optimized-prioritized：在规格容量满足范围内按用户指定的规格列表顺序排序，适用于竞价计费模式。 - price-capacity-optimized：按规格容量+价格数据排序，适用于竞价计费模式。 - capacity-optimized：按规格容量排序，适用于竞价计费模式。 - lowest-price：按规格价格排序，适用于竞价/按需计费模式。 - prioritized：按用户指定的规格列表顺序排序，适用于按需计费模式。  **默认取值**： 竞价计费时默认为lowest-price；按需计费时默认为prioritized。
    *
    * @return string|null
    */
    public function getAllocationStrategy()
    {
        return $this->container['allocationStrategy'];
    }

    /**
    * Sets allocationStrategy
    *
    * @param string|null $allocationStrategy **参数解释**： 多规格实例分配策略。当配置了多个规格时，弹性伸缩（AS）服务根据该策略选择实际创建的实例规格。 **约束限制**： 不涉及 **取值范围**： - capacity-optimized-prioritized：在规格容量满足范围内按用户指定的规格列表顺序排序，适用于竞价计费模式。 - price-capacity-optimized：按规格容量+价格数据排序，适用于竞价计费模式。 - capacity-optimized：按规格容量排序，适用于竞价计费模式。 - lowest-price：按规格价格排序，适用于竞价/按需计费模式。 - prioritized：按用户指定的规格列表顺序排序，适用于按需计费模式。  **默认取值**： 竞价计费时默认为lowest-price；按需计费时默认为prioritized。
    *
    * @return $this
    */
    public function setAllocationStrategy($allocationStrategy)
    {
        $this->container['allocationStrategy'] = $allocationStrategy;
        return $this;
    }

    /**
    * Gets availableZones
    *  **参数解释**： 待创建节点可用的可用区列表，弹性伸缩（AS）服务将从该列表中为每个实例选择合适的可用区。 **约束限制**： - 至少需要指定1个可用区 - 当集群为分布式集群时，所选可用区必须归属于当前分区（partition）。  **取值范围**： [CCE支持的可用区请参考[地区和终端节点](https://console.huaweicloud.com/apiexplorer/#/endpoint/CCE)。](tag:hws) [CCE支持的可用区请参考[地区和终端节点](https://console-intl.huaweicloud.com/apiexplorer/#/endpoint/CCE)。](tag:hws_hk) **默认取值**： 不涉及
    *
    * @return string[]
    */
    public function getAvailableZones()
    {
        return $this->container['availableZones'];
    }

    /**
    * Sets availableZones
    *
    * @param string[] $availableZones **参数解释**： 待创建节点可用的可用区列表，弹性伸缩（AS）服务将从该列表中为每个实例选择合适的可用区。 **约束限制**： - 至少需要指定1个可用区 - 当集群为分布式集群时，所选可用区必须归属于当前分区（partition）。  **取值范围**： [CCE支持的可用区请参考[地区和终端节点](https://console.huaweicloud.com/apiexplorer/#/endpoint/CCE)。](tag:hws) [CCE支持的可用区请参考[地区和终端节点](https://console-intl.huaweicloud.com/apiexplorer/#/endpoint/CCE)。](tag:hws_hk) **默认取值**： 不涉及
    *
    * @return $this
    */
    public function setAvailableZones($availableZones)
    {
        $this->container['availableZones'] = $availableZones;
        return $this;
    }

    /**
    * Gets flavors
    *  **参数解释**： 待创建节点可用的规格列表，弹性伸缩（AS）服务将从该列表中为每个实例选择合适的规格。 **约束限制**： - 数量为1~10。 - 不支持按需计费规格和竞价计费规格混用 - 不支持x86和ARM规格混用 - 不支持裸金属服务器 BMS 规格  **取值范围**： 不涉及 **默认取值**： 不涉及
    *
    * @return string[]
    */
    public function getFlavors()
    {
        return $this->container['flavors'];
    }

    /**
    * Sets flavors
    *
    * @param string[] $flavors **参数解释**： 待创建节点可用的规格列表，弹性伸缩（AS）服务将从该列表中为每个实例选择合适的规格。 **约束限制**： - 数量为1~10。 - 不支持按需计费规格和竞价计费规格混用 - 不支持x86和ARM规格混用 - 不支持裸金属服务器 BMS 规格  **取值范围**： 不涉及 **默认取值**： 不涉及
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

