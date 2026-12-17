<?php

namespace HuaweiCloud\SDK\ModelArts\V1\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class ResourceFlavorLabel implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'ResourceFlavorLabel';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * osModelartsScope  **参数解释**：资源规格支持作业类型，以“.”分割。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    * osModelartsFlavorBaremetal  **参数解释**：裸金属规格标志。true表示该规格是裸金属规格。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    * osModelartsFlavorLocaldisk  **参数解释**：是否含有本地盘标志。true表示该规格含有本地盘。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    * osModelartsRegion  **参数解释**：资源所属region。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    * osModelartsFlavorXParameterPlane  **参数解释**：该资源规格创建的节点间支持的跨参数面方案。 **约束限制**：不涉及。 **取值范围**：可选值如下： - tongtu：启用通途（SoftUB）协议实现跨物理集群之间的参数面数据传输。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'osModelartsScope' => 'string',
            'osModelartsFlavorBaremetal' => 'string',
            'osModelartsFlavorLocaldisk' => 'string',
            'osModelartsRegion' => 'string',
            'osModelartsFlavorXParameterPlane' => 'string'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * osModelartsScope  **参数解释**：资源规格支持作业类型，以“.”分割。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    * osModelartsFlavorBaremetal  **参数解释**：裸金属规格标志。true表示该规格是裸金属规格。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    * osModelartsFlavorLocaldisk  **参数解释**：是否含有本地盘标志。true表示该规格含有本地盘。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    * osModelartsRegion  **参数解释**：资源所属region。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    * osModelartsFlavorXParameterPlane  **参数解释**：该资源规格创建的节点间支持的跨参数面方案。 **约束限制**：不涉及。 **取值范围**：可选值如下： - tongtu：启用通途（SoftUB）协议实现跨物理集群之间的参数面数据传输。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'osModelartsScope' => null,
        'osModelartsFlavorBaremetal' => null,
        'osModelartsFlavorLocaldisk' => null,
        'osModelartsRegion' => null,
        'osModelartsFlavorXParameterPlane' => null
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
    * osModelartsScope  **参数解释**：资源规格支持作业类型，以“.”分割。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    * osModelartsFlavorBaremetal  **参数解释**：裸金属规格标志。true表示该规格是裸金属规格。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    * osModelartsFlavorLocaldisk  **参数解释**：是否含有本地盘标志。true表示该规格含有本地盘。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    * osModelartsRegion  **参数解释**：资源所属region。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    * osModelartsFlavorXParameterPlane  **参数解释**：该资源规格创建的节点间支持的跨参数面方案。 **约束限制**：不涉及。 **取值范围**：可选值如下： - tongtu：启用通途（SoftUB）协议实现跨物理集群之间的参数面数据传输。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'osModelartsScope' => 'os.modelarts/scope',
            'osModelartsFlavorBaremetal' => 'os.modelarts.flavor/baremetal',
            'osModelartsFlavorLocaldisk' => 'os.modelarts.flavor/localdisk',
            'osModelartsRegion' => 'os.modelarts/region',
            'osModelartsFlavorXParameterPlane' => 'os.modelarts.flavor/XParameterPlane'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * osModelartsScope  **参数解释**：资源规格支持作业类型，以“.”分割。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    * osModelartsFlavorBaremetal  **参数解释**：裸金属规格标志。true表示该规格是裸金属规格。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    * osModelartsFlavorLocaldisk  **参数解释**：是否含有本地盘标志。true表示该规格含有本地盘。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    * osModelartsRegion  **参数解释**：资源所属region。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    * osModelartsFlavorXParameterPlane  **参数解释**：该资源规格创建的节点间支持的跨参数面方案。 **约束限制**：不涉及。 **取值范围**：可选值如下： - tongtu：启用通途（SoftUB）协议实现跨物理集群之间的参数面数据传输。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $setters = [
            'osModelartsScope' => 'setOsModelartsScope',
            'osModelartsFlavorBaremetal' => 'setOsModelartsFlavorBaremetal',
            'osModelartsFlavorLocaldisk' => 'setOsModelartsFlavorLocaldisk',
            'osModelartsRegion' => 'setOsModelartsRegion',
            'osModelartsFlavorXParameterPlane' => 'setOsModelartsFlavorXParameterPlane'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * osModelartsScope  **参数解释**：资源规格支持作业类型，以“.”分割。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    * osModelartsFlavorBaremetal  **参数解释**：裸金属规格标志。true表示该规格是裸金属规格。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    * osModelartsFlavorLocaldisk  **参数解释**：是否含有本地盘标志。true表示该规格含有本地盘。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    * osModelartsRegion  **参数解释**：资源所属region。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    * osModelartsFlavorXParameterPlane  **参数解释**：该资源规格创建的节点间支持的跨参数面方案。 **约束限制**：不涉及。 **取值范围**：可选值如下： - tongtu：启用通途（SoftUB）协议实现跨物理集群之间的参数面数据传输。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $getters = [
            'osModelartsScope' => 'getOsModelartsScope',
            'osModelartsFlavorBaremetal' => 'getOsModelartsFlavorBaremetal',
            'osModelartsFlavorLocaldisk' => 'getOsModelartsFlavorLocaldisk',
            'osModelartsRegion' => 'getOsModelartsRegion',
            'osModelartsFlavorXParameterPlane' => 'getOsModelartsFlavorXParameterPlane'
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
        $this->container['osModelartsScope'] = isset($data['osModelartsScope']) ? $data['osModelartsScope'] : null;
        $this->container['osModelartsFlavorBaremetal'] = isset($data['osModelartsFlavorBaremetal']) ? $data['osModelartsFlavorBaremetal'] : null;
        $this->container['osModelartsFlavorLocaldisk'] = isset($data['osModelartsFlavorLocaldisk']) ? $data['osModelartsFlavorLocaldisk'] : null;
        $this->container['osModelartsRegion'] = isset($data['osModelartsRegion']) ? $data['osModelartsRegion'] : null;
        $this->container['osModelartsFlavorXParameterPlane'] = isset($data['osModelartsFlavorXParameterPlane']) ? $data['osModelartsFlavorXParameterPlane'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
        if ($this->container['osModelartsScope'] === null) {
            $invalidProperties[] = "'osModelartsScope' can't be null";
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
    * Gets osModelartsScope
    *  **参数解释**：资源规格支持作业类型，以“.”分割。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    *
    * @return string
    */
    public function getOsModelartsScope()
    {
        return $this->container['osModelartsScope'];
    }

    /**
    * Sets osModelartsScope
    *
    * @param string $osModelartsScope **参数解释**：资源规格支持作业类型，以“.”分割。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setOsModelartsScope($osModelartsScope)
    {
        $this->container['osModelartsScope'] = $osModelartsScope;
        return $this;
    }

    /**
    * Gets osModelartsFlavorBaremetal
    *  **参数解释**：裸金属规格标志。true表示该规格是裸金属规格。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    *
    * @return string|null
    */
    public function getOsModelartsFlavorBaremetal()
    {
        return $this->container['osModelartsFlavorBaremetal'];
    }

    /**
    * Sets osModelartsFlavorBaremetal
    *
    * @param string|null $osModelartsFlavorBaremetal **参数解释**：裸金属规格标志。true表示该规格是裸金属规格。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setOsModelartsFlavorBaremetal($osModelartsFlavorBaremetal)
    {
        $this->container['osModelartsFlavorBaremetal'] = $osModelartsFlavorBaremetal;
        return $this;
    }

    /**
    * Gets osModelartsFlavorLocaldisk
    *  **参数解释**：是否含有本地盘标志。true表示该规格含有本地盘。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    *
    * @return string|null
    */
    public function getOsModelartsFlavorLocaldisk()
    {
        return $this->container['osModelartsFlavorLocaldisk'];
    }

    /**
    * Sets osModelartsFlavorLocaldisk
    *
    * @param string|null $osModelartsFlavorLocaldisk **参数解释**：是否含有本地盘标志。true表示该规格含有本地盘。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setOsModelartsFlavorLocaldisk($osModelartsFlavorLocaldisk)
    {
        $this->container['osModelartsFlavorLocaldisk'] = $osModelartsFlavorLocaldisk;
        return $this;
    }

    /**
    * Gets osModelartsRegion
    *  **参数解释**：资源所属region。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    *
    * @return string|null
    */
    public function getOsModelartsRegion()
    {
        return $this->container['osModelartsRegion'];
    }

    /**
    * Sets osModelartsRegion
    *
    * @param string|null $osModelartsRegion **参数解释**：资源所属region。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setOsModelartsRegion($osModelartsRegion)
    {
        $this->container['osModelartsRegion'] = $osModelartsRegion;
        return $this;
    }

    /**
    * Gets osModelartsFlavorXParameterPlane
    *  **参数解释**：该资源规格创建的节点间支持的跨参数面方案。 **约束限制**：不涉及。 **取值范围**：可选值如下： - tongtu：启用通途（SoftUB）协议实现跨物理集群之间的参数面数据传输。 **默认取值**：不涉及。
    *
    * @return string|null
    */
    public function getOsModelartsFlavorXParameterPlane()
    {
        return $this->container['osModelartsFlavorXParameterPlane'];
    }

    /**
    * Sets osModelartsFlavorXParameterPlane
    *
    * @param string|null $osModelartsFlavorXParameterPlane **参数解释**：该资源规格创建的节点间支持的跨参数面方案。 **约束限制**：不涉及。 **取值范围**：可选值如下： - tongtu：启用通途（SoftUB）协议实现跨物理集群之间的参数面数据传输。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setOsModelartsFlavorXParameterPlane($osModelartsFlavorXParameterPlane)
    {
        $this->container['osModelartsFlavorXParameterPlane'] = $osModelartsFlavorXParameterPlane;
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

