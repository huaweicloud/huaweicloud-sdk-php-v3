<?php

namespace HuaweiCloud\SDK\ModelArts\V1\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class ResourceFlavorAnnotation implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'ResourceFlavorAnnotation';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * osModelartsFlavorImageFilter  **参数解释**：资源规格支持的私有镜像的过滤条件。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    * osModelartsResourceflavorVolumeConfigs  **参数解释**：资源规格额外挂载磁盘的约束信息。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'osModelartsFlavorImageFilter' => 'string',
            'osModelartsResourceflavorVolumeConfigs' => 'string'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * osModelartsFlavorImageFilter  **参数解释**：资源规格支持的私有镜像的过滤条件。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    * osModelartsResourceflavorVolumeConfigs  **参数解释**：资源规格额外挂载磁盘的约束信息。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'osModelartsFlavorImageFilter' => null,
        'osModelartsResourceflavorVolumeConfigs' => null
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
    * osModelartsFlavorImageFilter  **参数解释**：资源规格支持的私有镜像的过滤条件。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    * osModelartsResourceflavorVolumeConfigs  **参数解释**：资源规格额外挂载磁盘的约束信息。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'osModelartsFlavorImageFilter' => 'os.modelarts.flavor/image.filter',
            'osModelartsResourceflavorVolumeConfigs' => 'os.modelarts.resourceflavor/volume.configs'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * osModelartsFlavorImageFilter  **参数解释**：资源规格支持的私有镜像的过滤条件。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    * osModelartsResourceflavorVolumeConfigs  **参数解释**：资源规格额外挂载磁盘的约束信息。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $setters = [
            'osModelartsFlavorImageFilter' => 'setOsModelartsFlavorImageFilter',
            'osModelartsResourceflavorVolumeConfigs' => 'setOsModelartsResourceflavorVolumeConfigs'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * osModelartsFlavorImageFilter  **参数解释**：资源规格支持的私有镜像的过滤条件。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    * osModelartsResourceflavorVolumeConfigs  **参数解释**：资源规格额外挂载磁盘的约束信息。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $getters = [
            'osModelartsFlavorImageFilter' => 'getOsModelartsFlavorImageFilter',
            'osModelartsResourceflavorVolumeConfigs' => 'getOsModelartsResourceflavorVolumeConfigs'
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
        $this->container['osModelartsFlavorImageFilter'] = isset($data['osModelartsFlavorImageFilter']) ? $data['osModelartsFlavorImageFilter'] : null;
        $this->container['osModelartsResourceflavorVolumeConfigs'] = isset($data['osModelartsResourceflavorVolumeConfigs']) ? $data['osModelartsResourceflavorVolumeConfigs'] : null;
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
    * Gets osModelartsFlavorImageFilter
    *  **参数解释**：资源规格支持的私有镜像的过滤条件。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    *
    * @return string|null
    */
    public function getOsModelartsFlavorImageFilter()
    {
        return $this->container['osModelartsFlavorImageFilter'];
    }

    /**
    * Sets osModelartsFlavorImageFilter
    *
    * @param string|null $osModelartsFlavorImageFilter **参数解释**：资源规格支持的私有镜像的过滤条件。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setOsModelartsFlavorImageFilter($osModelartsFlavorImageFilter)
    {
        $this->container['osModelartsFlavorImageFilter'] = $osModelartsFlavorImageFilter;
        return $this;
    }

    /**
    * Gets osModelartsResourceflavorVolumeConfigs
    *  **参数解释**：资源规格额外挂载磁盘的约束信息。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    *
    * @return string|null
    */
    public function getOsModelartsResourceflavorVolumeConfigs()
    {
        return $this->container['osModelartsResourceflavorVolumeConfigs'];
    }

    /**
    * Sets osModelartsResourceflavorVolumeConfigs
    *
    * @param string|null $osModelartsResourceflavorVolumeConfigs **参数解释**：资源规格额外挂载磁盘的约束信息。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setOsModelartsResourceflavorVolumeConfigs($osModelartsResourceflavorVolumeConfigs)
    {
        $this->container['osModelartsResourceflavorVolumeConfigs'] = $osModelartsResourceflavorVolumeConfigs;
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

