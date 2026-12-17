<?php

namespace HuaweiCloud\SDK\Ces\V2\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class ListI18nsResponse implements ModelInterface, ArrayAccess
{
    use SdkResponse;
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'ListI18nsResponse';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * i18ns  **参数解释**: 国际化词条列表。 **取值范围**: 不涉及
    * count  **参数解释**: 国际化词条总数。 **取值范围**: 不涉及
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'i18ns' => 'map[string,object]',
            'count' => 'int'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * i18ns  **参数解释**: 国际化词条列表。 **取值范围**: 不涉及
    * count  **参数解释**: 国际化词条总数。 **取值范围**: 不涉及
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'i18ns' => null,
        'count' => null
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
    * i18ns  **参数解释**: 国际化词条列表。 **取值范围**: 不涉及
    * count  **参数解释**: 国际化词条总数。 **取值范围**: 不涉及
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'i18ns' => 'i18ns',
            'count' => 'count'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * i18ns  **参数解释**: 国际化词条列表。 **取值范围**: 不涉及
    * count  **参数解释**: 国际化词条总数。 **取值范围**: 不涉及
    *
    * @var string[]
    */
    protected static $setters = [
            'i18ns' => 'setI18ns',
            'count' => 'setCount'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * i18ns  **参数解释**: 国际化词条列表。 **取值范围**: 不涉及
    * count  **参数解释**: 国际化词条总数。 **取值范围**: 不涉及
    *
    * @var string[]
    */
    protected static $getters = [
            'i18ns' => 'getI18ns',
            'count' => 'getCount'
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
        $this->container['i18ns'] = isset($data['i18ns']) ? $data['i18ns'] : null;
        $this->container['count'] = isset($data['count']) ? $data['count'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
            if (!is_null($this->container['count']) && ($this->container['count'] > 2147483647)) {
                $invalidProperties[] = "invalid value for 'count', must be smaller than or equal to 2147483647.";
            }
            if (!is_null($this->container['count']) && ($this->container['count'] < 0)) {
                $invalidProperties[] = "invalid value for 'count', must be bigger than or equal to 0.";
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
    * Gets i18ns
    *  **参数解释**: 国际化词条列表。 **取值范围**: 不涉及
    *
    * @return map[string,object]|null
    */
    public function getI18ns()
    {
        return $this->container['i18ns'];
    }

    /**
    * Sets i18ns
    *
    * @param map[string,object]|null $i18ns **参数解释**: 国际化词条列表。 **取值范围**: 不涉及
    *
    * @return $this
    */
    public function setI18ns($i18ns)
    {
        $this->container['i18ns'] = $i18ns;
        return $this;
    }

    /**
    * Gets count
    *  **参数解释**: 国际化词条总数。 **取值范围**: 不涉及
    *
    * @return int|null
    */
    public function getCount()
    {
        return $this->container['count'];
    }

    /**
    * Sets count
    *
    * @param int|null $count **参数解释**: 国际化词条总数。 **取值范围**: 不涉及
    *
    * @return $this
    */
    public function setCount($count)
    {
        $this->container['count'] = $count;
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

