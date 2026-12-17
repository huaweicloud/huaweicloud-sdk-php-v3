<?php

namespace HuaweiCloud\SDK\ModelArts\V1\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class NodeResizeEvaluationTargetCreatingStepTemplate implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'NodeResizeEvaluationTargetCreatingStepTemplate';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * flavor  **参数解释**：超节点的规格。 **取值范围**：不涉及。
    * creatingSteps  **参数解释**：超节点的步长信息。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'flavor' => 'string',
            'creatingSteps' => '\HuaweiCloud\SDK\ModelArts\V1\Model\SuperCreatingStep[]'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * flavor  **参数解释**：超节点的规格。 **取值范围**：不涉及。
    * creatingSteps  **参数解释**：超节点的步长信息。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'flavor' => null,
        'creatingSteps' => null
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
    * flavor  **参数解释**：超节点的规格。 **取值范围**：不涉及。
    * creatingSteps  **参数解释**：超节点的步长信息。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'flavor' => 'flavor',
            'creatingSteps' => 'creatingSteps'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * flavor  **参数解释**：超节点的规格。 **取值范围**：不涉及。
    * creatingSteps  **参数解释**：超节点的步长信息。
    *
    * @var string[]
    */
    protected static $setters = [
            'flavor' => 'setFlavor',
            'creatingSteps' => 'setCreatingSteps'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * flavor  **参数解释**：超节点的规格。 **取值范围**：不涉及。
    * creatingSteps  **参数解释**：超节点的步长信息。
    *
    * @var string[]
    */
    protected static $getters = [
            'flavor' => 'getFlavor',
            'creatingSteps' => 'getCreatingSteps'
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
        $this->container['flavor'] = isset($data['flavor']) ? $data['flavor'] : null;
        $this->container['creatingSteps'] = isset($data['creatingSteps']) ? $data['creatingSteps'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
        if ($this->container['flavor'] === null) {
            $invalidProperties[] = "'flavor' can't be null";
        }
        if ($this->container['creatingSteps'] === null) {
            $invalidProperties[] = "'creatingSteps' can't be null";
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
    * Gets flavor
    *  **参数解释**：超节点的规格。 **取值范围**：不涉及。
    *
    * @return string
    */
    public function getFlavor()
    {
        return $this->container['flavor'];
    }

    /**
    * Sets flavor
    *
    * @param string $flavor **参数解释**：超节点的规格。 **取值范围**：不涉及。
    *
    * @return $this
    */
    public function setFlavor($flavor)
    {
        $this->container['flavor'] = $flavor;
        return $this;
    }

    /**
    * Gets creatingSteps
    *  **参数解释**：超节点的步长信息。
    *
    * @return \HuaweiCloud\SDK\ModelArts\V1\Model\SuperCreatingStep[]
    */
    public function getCreatingSteps()
    {
        return $this->container['creatingSteps'];
    }

    /**
    * Sets creatingSteps
    *
    * @param \HuaweiCloud\SDK\ModelArts\V1\Model\SuperCreatingStep[] $creatingSteps **参数解释**：超节点的步长信息。
    *
    * @return $this
    */
    public function setCreatingSteps($creatingSteps)
    {
        $this->container['creatingSteps'] = $creatingSteps;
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

