<?php

namespace HuaweiCloud\SDK\ModelArts\V1\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class Taints implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'Taints';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * key  **参数解释**：键。 **取值范围**：不涉及。
    * value  **参数解释**：值。 **取值范围**：不涉及。
    * effect  **参数解释**：作用效果。 **取值范围**：不涉及。
    * timeAdded  **参数解释**：添加污点的时间。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'key' => 'string',
            'value' => 'string',
            'effect' => 'string',
            'timeAdded' => '\DateTime'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * key  **参数解释**：键。 **取值范围**：不涉及。
    * value  **参数解释**：值。 **取值范围**：不涉及。
    * effect  **参数解释**：作用效果。 **取值范围**：不涉及。
    * timeAdded  **参数解释**：添加污点的时间。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'key' => null,
        'value' => null,
        'effect' => null,
        'timeAdded' => 'date-time'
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
    * key  **参数解释**：键。 **取值范围**：不涉及。
    * value  **参数解释**：值。 **取值范围**：不涉及。
    * effect  **参数解释**：作用效果。 **取值范围**：不涉及。
    * timeAdded  **参数解释**：添加污点的时间。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'key' => 'key',
            'value' => 'value',
            'effect' => 'effect',
            'timeAdded' => 'timeAdded'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * key  **参数解释**：键。 **取值范围**：不涉及。
    * value  **参数解释**：值。 **取值范围**：不涉及。
    * effect  **参数解释**：作用效果。 **取值范围**：不涉及。
    * timeAdded  **参数解释**：添加污点的时间。
    *
    * @var string[]
    */
    protected static $setters = [
            'key' => 'setKey',
            'value' => 'setValue',
            'effect' => 'setEffect',
            'timeAdded' => 'setTimeAdded'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * key  **参数解释**：键。 **取值范围**：不涉及。
    * value  **参数解释**：值。 **取值范围**：不涉及。
    * effect  **参数解释**：作用效果。 **取值范围**：不涉及。
    * timeAdded  **参数解释**：添加污点的时间。
    *
    * @var string[]
    */
    protected static $getters = [
            'key' => 'getKey',
            'value' => 'getValue',
            'effect' => 'getEffect',
            'timeAdded' => 'getTimeAdded'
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
        $this->container['key'] = isset($data['key']) ? $data['key'] : null;
        $this->container['value'] = isset($data['value']) ? $data['value'] : null;
        $this->container['effect'] = isset($data['effect']) ? $data['effect'] : null;
        $this->container['timeAdded'] = isset($data['timeAdded']) ? $data['timeAdded'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
        if ($this->container['key'] === null) {
            $invalidProperties[] = "'key' can't be null";
        }
            if ((mb_strlen($this->container['key']) > 256)) {
                $invalidProperties[] = "invalid value for 'key', the character length must be smaller than or equal to 256.";
            }
            if ((mb_strlen($this->container['key']) < 1)) {
                $invalidProperties[] = "invalid value for 'key', the character length must be bigger than or equal to 1.";
            }
            if (!is_null($this->container['value']) && (mb_strlen($this->container['value']) > 256)) {
                $invalidProperties[] = "invalid value for 'value', the character length must be smaller than or equal to 256.";
            }
            if (!is_null($this->container['value']) && (mb_strlen($this->container['value']) < 1)) {
                $invalidProperties[] = "invalid value for 'value', the character length must be bigger than or equal to 1.";
            }
        if ($this->container['effect'] === null) {
            $invalidProperties[] = "'effect' can't be null";
        }
            if ((mb_strlen($this->container['effect']) > 256)) {
                $invalidProperties[] = "invalid value for 'effect', the character length must be smaller than or equal to 256.";
            }
            if ((mb_strlen($this->container['effect']) < 1)) {
                $invalidProperties[] = "invalid value for 'effect', the character length must be bigger than or equal to 1.";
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
    * Gets key
    *  **参数解释**：键。 **取值范围**：不涉及。
    *
    * @return string
    */
    public function getKey()
    {
        return $this->container['key'];
    }

    /**
    * Sets key
    *
    * @param string $key **参数解释**：键。 **取值范围**：不涉及。
    *
    * @return $this
    */
    public function setKey($key)
    {
        $this->container['key'] = $key;
        return $this;
    }

    /**
    * Gets value
    *  **参数解释**：值。 **取值范围**：不涉及。
    *
    * @return string|null
    */
    public function getValue()
    {
        return $this->container['value'];
    }

    /**
    * Sets value
    *
    * @param string|null $value **参数解释**：值。 **取值范围**：不涉及。
    *
    * @return $this
    */
    public function setValue($value)
    {
        $this->container['value'] = $value;
        return $this;
    }

    /**
    * Gets effect
    *  **参数解释**：作用效果。 **取值范围**：不涉及。
    *
    * @return string
    */
    public function getEffect()
    {
        return $this->container['effect'];
    }

    /**
    * Sets effect
    *
    * @param string $effect **参数解释**：作用效果。 **取值范围**：不涉及。
    *
    * @return $this
    */
    public function setEffect($effect)
    {
        $this->container['effect'] = $effect;
        return $this;
    }

    /**
    * Gets timeAdded
    *  **参数解释**：添加污点的时间。
    *
    * @return \DateTime|null
    */
    public function getTimeAdded()
    {
        return $this->container['timeAdded'];
    }

    /**
    * Sets timeAdded
    *
    * @param \DateTime|null $timeAdded **参数解释**：添加污点的时间。
    *
    * @return $this
    */
    public function setTimeAdded($timeAdded)
    {
        $this->container['timeAdded'] = $timeAdded;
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

