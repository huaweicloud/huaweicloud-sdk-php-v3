<?php

namespace HuaweiCloud\SDK\ModelArts\V1\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class ShowResourceFlavorRequest implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'ShowResourceFlavorRequest';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * resourceflavorName  **参数解释**：资源规格名称。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    * pool  **参数解释**：使用该资源规格的资源池。 **约束限制**：可选。与nodePool参数配合使用，适用于A3资源规格。 **取值范围**：资源池id。 **默认取值**：不涉及。
    * nodePool  **参数解释**：使用该资源规格的节点池。 **约束限制**：可选。与pool参数配合使用，适用于A3资源规格。 **取值范围**：节点池名称。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'resourceflavorName' => 'string',
            'pool' => 'string',
            'nodePool' => 'string'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * resourceflavorName  **参数解释**：资源规格名称。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    * pool  **参数解释**：使用该资源规格的资源池。 **约束限制**：可选。与nodePool参数配合使用，适用于A3资源规格。 **取值范围**：资源池id。 **默认取值**：不涉及。
    * nodePool  **参数解释**：使用该资源规格的节点池。 **约束限制**：可选。与pool参数配合使用，适用于A3资源规格。 **取值范围**：节点池名称。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'resourceflavorName' => null,
        'pool' => null,
        'nodePool' => null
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
    * resourceflavorName  **参数解释**：资源规格名称。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    * pool  **参数解释**：使用该资源规格的资源池。 **约束限制**：可选。与nodePool参数配合使用，适用于A3资源规格。 **取值范围**：资源池id。 **默认取值**：不涉及。
    * nodePool  **参数解释**：使用该资源规格的节点池。 **约束限制**：可选。与pool参数配合使用，适用于A3资源规格。 **取值范围**：节点池名称。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'resourceflavorName' => 'resourceflavor_name',
            'pool' => 'pool',
            'nodePool' => 'nodePool'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * resourceflavorName  **参数解释**：资源规格名称。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    * pool  **参数解释**：使用该资源规格的资源池。 **约束限制**：可选。与nodePool参数配合使用，适用于A3资源规格。 **取值范围**：资源池id。 **默认取值**：不涉及。
    * nodePool  **参数解释**：使用该资源规格的节点池。 **约束限制**：可选。与pool参数配合使用，适用于A3资源规格。 **取值范围**：节点池名称。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $setters = [
            'resourceflavorName' => 'setResourceflavorName',
            'pool' => 'setPool',
            'nodePool' => 'setNodePool'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * resourceflavorName  **参数解释**：资源规格名称。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    * pool  **参数解释**：使用该资源规格的资源池。 **约束限制**：可选。与nodePool参数配合使用，适用于A3资源规格。 **取值范围**：资源池id。 **默认取值**：不涉及。
    * nodePool  **参数解释**：使用该资源规格的节点池。 **约束限制**：可选。与pool参数配合使用，适用于A3资源规格。 **取值范围**：节点池名称。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $getters = [
            'resourceflavorName' => 'getResourceflavorName',
            'pool' => 'getPool',
            'nodePool' => 'getNodePool'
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
        $this->container['resourceflavorName'] = isset($data['resourceflavorName']) ? $data['resourceflavorName'] : null;
        $this->container['pool'] = isset($data['pool']) ? $data['pool'] : null;
        $this->container['nodePool'] = isset($data['nodePool']) ? $data['nodePool'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
        if ($this->container['resourceflavorName'] === null) {
            $invalidProperties[] = "'resourceflavorName' can't be null";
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
    * Gets resourceflavorName
    *  **参数解释**：资源规格名称。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    *
    * @return string
    */
    public function getResourceflavorName()
    {
        return $this->container['resourceflavorName'];
    }

    /**
    * Sets resourceflavorName
    *
    * @param string $resourceflavorName **参数解释**：资源规格名称。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setResourceflavorName($resourceflavorName)
    {
        $this->container['resourceflavorName'] = $resourceflavorName;
        return $this;
    }

    /**
    * Gets pool
    *  **参数解释**：使用该资源规格的资源池。 **约束限制**：可选。与nodePool参数配合使用，适用于A3资源规格。 **取值范围**：资源池id。 **默认取值**：不涉及。
    *
    * @return string|null
    */
    public function getPool()
    {
        return $this->container['pool'];
    }

    /**
    * Sets pool
    *
    * @param string|null $pool **参数解释**：使用该资源规格的资源池。 **约束限制**：可选。与nodePool参数配合使用，适用于A3资源规格。 **取值范围**：资源池id。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setPool($pool)
    {
        $this->container['pool'] = $pool;
        return $this;
    }

    /**
    * Gets nodePool
    *  **参数解释**：使用该资源规格的节点池。 **约束限制**：可选。与pool参数配合使用，适用于A3资源规格。 **取值范围**：节点池名称。 **默认取值**：不涉及。
    *
    * @return string|null
    */
    public function getNodePool()
    {
        return $this->container['nodePool'];
    }

    /**
    * Sets nodePool
    *
    * @param string|null $nodePool **参数解释**：使用该资源规格的节点池。 **约束限制**：可选。与pool参数配合使用，适用于A3资源规格。 **取值范围**：节点池名称。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setNodePool($nodePool)
    {
        $this->container['nodePool'] = $nodePool;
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

