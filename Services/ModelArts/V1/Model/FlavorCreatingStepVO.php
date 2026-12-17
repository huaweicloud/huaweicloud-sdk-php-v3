<?php

namespace HuaweiCloud\SDK\ModelArts\V1\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class FlavorCreatingStepVO implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'FlavorCreatingStepVO';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * displayInfo  displayInfo
    * step  **参数解释**：步长。 **取值范围**：不涉及。
    * type  **参数解释**：批量类型。 **取值范围**：不涉及。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'displayInfo' => '\HuaweiCloud\SDK\ModelArts\V1\Model\DisplayInfo',
            'step' => 'int',
            'type' => 'string'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * displayInfo  displayInfo
    * step  **参数解释**：步长。 **取值范围**：不涉及。
    * type  **参数解释**：批量类型。 **取值范围**：不涉及。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'displayInfo' => null,
        'step' => 'int32',
        'type' => null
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
    * displayInfo  displayInfo
    * step  **参数解释**：步长。 **取值范围**：不涉及。
    * type  **参数解释**：批量类型。 **取值范围**：不涉及。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'displayInfo' => 'displayInfo',
            'step' => 'step',
            'type' => 'type'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * displayInfo  displayInfo
    * step  **参数解释**：步长。 **取值范围**：不涉及。
    * type  **参数解释**：批量类型。 **取值范围**：不涉及。
    *
    * @var string[]
    */
    protected static $setters = [
            'displayInfo' => 'setDisplayInfo',
            'step' => 'setStep',
            'type' => 'setType'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * displayInfo  displayInfo
    * step  **参数解释**：步长。 **取值范围**：不涉及。
    * type  **参数解释**：批量类型。 **取值范围**：不涉及。
    *
    * @var string[]
    */
    protected static $getters = [
            'displayInfo' => 'getDisplayInfo',
            'step' => 'getStep',
            'type' => 'getType'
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
    const TYPE_RACK = 'rack';
    const TYPE_HYPERINSTANCE = 'hyperinstance';
    const TYPE_EMPTY = '';
    

    /**
    * Gets allowable values of the enum
    *
    * @return string[]
    */
    public function getTypeAllowableValues()
    {
        return [
            self::TYPE_RACK,
            self::TYPE_HYPERINSTANCE,
            self::TYPE_EMPTY,
        ];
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
        $this->container['displayInfo'] = isset($data['displayInfo']) ? $data['displayInfo'] : null;
        $this->container['step'] = isset($data['step']) ? $data['step'] : null;
        $this->container['type'] = isset($data['type']) ? $data['type'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
            $allowedValues = $this->getTypeAllowableValues();
                if (!is_null($this->container['type']) && !in_array($this->container['type'], $allowedValues, true)) {
                $invalidProperties[] = sprintf(
                "invalid value for 'type', must be one of '%s'",
                implode("', '", $allowedValues)
                );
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
    * Gets displayInfo
    *  displayInfo
    *
    * @return \HuaweiCloud\SDK\ModelArts\V1\Model\DisplayInfo|null
    */
    public function getDisplayInfo()
    {
        return $this->container['displayInfo'];
    }

    /**
    * Sets displayInfo
    *
    * @param \HuaweiCloud\SDK\ModelArts\V1\Model\DisplayInfo|null $displayInfo displayInfo
    *
    * @return $this
    */
    public function setDisplayInfo($displayInfo)
    {
        $this->container['displayInfo'] = $displayInfo;
        return $this;
    }

    /**
    * Gets step
    *  **参数解释**：步长。 **取值范围**：不涉及。
    *
    * @return int|null
    */
    public function getStep()
    {
        return $this->container['step'];
    }

    /**
    * Sets step
    *
    * @param int|null $step **参数解释**：步长。 **取值范围**：不涉及。
    *
    * @return $this
    */
    public function setStep($step)
    {
        $this->container['step'] = $step;
        return $this;
    }

    /**
    * Gets type
    *  **参数解释**：批量类型。 **取值范围**：不涉及。
    *
    * @return string|null
    */
    public function getType()
    {
        return $this->container['type'];
    }

    /**
    * Sets type
    *
    * @param string|null $type **参数解释**：批量类型。 **取值范围**：不涉及。
    *
    * @return $this
    */
    public function setType($type)
    {
        $this->container['type'] = $type;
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

