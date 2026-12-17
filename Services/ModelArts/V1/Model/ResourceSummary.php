<?php

namespace HuaweiCloud\SDK\ModelArts\V1\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class ResourceSummary implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'ResourceSummary';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * cpu  cpu
    * gpu  **参数解释：** GPU资源列表。 **取值范围：** 不涉及。
    * npu  **参数解释：** NPU资源列表。 **取值范围：** 不涉及。
    * memory  memory
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'cpu' => '\HuaweiCloud\SDK\ModelArts\V1\Model\CpuResource',
            'gpu' => '\HuaweiCloud\SDK\ModelArts\V1\Model\ResourceQuantity[]',
            'npu' => '\HuaweiCloud\SDK\ModelArts\V1\Model\ResourceQuantity[]',
            'memory' => '\HuaweiCloud\SDK\ModelArts\V1\Model\MemoryResource'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * cpu  cpu
    * gpu  **参数解释：** GPU资源列表。 **取值范围：** 不涉及。
    * npu  **参数解释：** NPU资源列表。 **取值范围：** 不涉及。
    * memory  memory
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'cpu' => null,
        'gpu' => null,
        'npu' => null,
        'memory' => null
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
    * cpu  cpu
    * gpu  **参数解释：** GPU资源列表。 **取值范围：** 不涉及。
    * npu  **参数解释：** NPU资源列表。 **取值范围：** 不涉及。
    * memory  memory
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'cpu' => 'cpu',
            'gpu' => 'gpu',
            'npu' => 'npu',
            'memory' => 'memory'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * cpu  cpu
    * gpu  **参数解释：** GPU资源列表。 **取值范围：** 不涉及。
    * npu  **参数解释：** NPU资源列表。 **取值范围：** 不涉及。
    * memory  memory
    *
    * @var string[]
    */
    protected static $setters = [
            'cpu' => 'setCpu',
            'gpu' => 'setGpu',
            'npu' => 'setNpu',
            'memory' => 'setMemory'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * cpu  cpu
    * gpu  **参数解释：** GPU资源列表。 **取值范围：** 不涉及。
    * npu  **参数解释：** NPU资源列表。 **取值范围：** 不涉及。
    * memory  memory
    *
    * @var string[]
    */
    protected static $getters = [
            'cpu' => 'getCpu',
            'gpu' => 'getGpu',
            'npu' => 'getNpu',
            'memory' => 'getMemory'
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
        $this->container['cpu'] = isset($data['cpu']) ? $data['cpu'] : null;
        $this->container['gpu'] = isset($data['gpu']) ? $data['gpu'] : null;
        $this->container['npu'] = isset($data['npu']) ? $data['npu'] : null;
        $this->container['memory'] = isset($data['memory']) ? $data['memory'] : null;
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
    * Gets cpu
    *  cpu
    *
    * @return \HuaweiCloud\SDK\ModelArts\V1\Model\CpuResource|null
    */
    public function getCpu()
    {
        return $this->container['cpu'];
    }

    /**
    * Sets cpu
    *
    * @param \HuaweiCloud\SDK\ModelArts\V1\Model\CpuResource|null $cpu cpu
    *
    * @return $this
    */
    public function setCpu($cpu)
    {
        $this->container['cpu'] = $cpu;
        return $this;
    }

    /**
    * Gets gpu
    *  **参数解释：** GPU资源列表。 **取值范围：** 不涉及。
    *
    * @return \HuaweiCloud\SDK\ModelArts\V1\Model\ResourceQuantity[]|null
    */
    public function getGpu()
    {
        return $this->container['gpu'];
    }

    /**
    * Sets gpu
    *
    * @param \HuaweiCloud\SDK\ModelArts\V1\Model\ResourceQuantity[]|null $gpu **参数解释：** GPU资源列表。 **取值范围：** 不涉及。
    *
    * @return $this
    */
    public function setGpu($gpu)
    {
        $this->container['gpu'] = $gpu;
        return $this;
    }

    /**
    * Gets npu
    *  **参数解释：** NPU资源列表。 **取值范围：** 不涉及。
    *
    * @return \HuaweiCloud\SDK\ModelArts\V1\Model\ResourceQuantity[]|null
    */
    public function getNpu()
    {
        return $this->container['npu'];
    }

    /**
    * Sets npu
    *
    * @param \HuaweiCloud\SDK\ModelArts\V1\Model\ResourceQuantity[]|null $npu **参数解释：** NPU资源列表。 **取值范围：** 不涉及。
    *
    * @return $this
    */
    public function setNpu($npu)
    {
        $this->container['npu'] = $npu;
        return $this;
    }

    /**
    * Gets memory
    *  memory
    *
    * @return \HuaweiCloud\SDK\ModelArts\V1\Model\MemoryResource|null
    */
    public function getMemory()
    {
        return $this->container['memory'];
    }

    /**
    * Sets memory
    *
    * @param \HuaweiCloud\SDK\ModelArts\V1\Model\MemoryResource|null $memory memory
    *
    * @return $this
    */
    public function setMemory($memory)
    {
        $this->container['memory'] = $memory;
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

