<?php

namespace HuaweiCloud\SDK\Ddm\V1\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class ChangeRelatedDnsReq implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'ChangeRelatedDnsReq';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * sourceDnIds  **参数解释**：  源DN实例ID列表，此参数是DN实例的唯一标识。  **约束限制**：  不涉及。  **取值范围**：  列表内的值只能由英文字母、数字组成，后缀为in01，长度为36个字符。  **默认取值**：  不涉及。
    * destinationDnIds  **参数解释**：  目标DN实例ID列表，此参数是DN实例的唯一标识。  **约束限制**：  不涉及。  **取值范围**：  列表内的值只能由英文字母、数字组成，后缀为in01，长度为36个字符。  **默认取值**：  不涉及。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'sourceDnIds' => 'string[]',
            'destinationDnIds' => 'string[]'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * sourceDnIds  **参数解释**：  源DN实例ID列表，此参数是DN实例的唯一标识。  **约束限制**：  不涉及。  **取值范围**：  列表内的值只能由英文字母、数字组成，后缀为in01，长度为36个字符。  **默认取值**：  不涉及。
    * destinationDnIds  **参数解释**：  目标DN实例ID列表，此参数是DN实例的唯一标识。  **约束限制**：  不涉及。  **取值范围**：  列表内的值只能由英文字母、数字组成，后缀为in01，长度为36个字符。  **默认取值**：  不涉及。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'sourceDnIds' => null,
        'destinationDnIds' => null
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
    * sourceDnIds  **参数解释**：  源DN实例ID列表，此参数是DN实例的唯一标识。  **约束限制**：  不涉及。  **取值范围**：  列表内的值只能由英文字母、数字组成，后缀为in01，长度为36个字符。  **默认取值**：  不涉及。
    * destinationDnIds  **参数解释**：  目标DN实例ID列表，此参数是DN实例的唯一标识。  **约束限制**：  不涉及。  **取值范围**：  列表内的值只能由英文字母、数字组成，后缀为in01，长度为36个字符。  **默认取值**：  不涉及。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'sourceDnIds' => 'source_dn_ids',
            'destinationDnIds' => 'destination_dn_ids'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * sourceDnIds  **参数解释**：  源DN实例ID列表，此参数是DN实例的唯一标识。  **约束限制**：  不涉及。  **取值范围**：  列表内的值只能由英文字母、数字组成，后缀为in01，长度为36个字符。  **默认取值**：  不涉及。
    * destinationDnIds  **参数解释**：  目标DN实例ID列表，此参数是DN实例的唯一标识。  **约束限制**：  不涉及。  **取值范围**：  列表内的值只能由英文字母、数字组成，后缀为in01，长度为36个字符。  **默认取值**：  不涉及。
    *
    * @var string[]
    */
    protected static $setters = [
            'sourceDnIds' => 'setSourceDnIds',
            'destinationDnIds' => 'setDestinationDnIds'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * sourceDnIds  **参数解释**：  源DN实例ID列表，此参数是DN实例的唯一标识。  **约束限制**：  不涉及。  **取值范围**：  列表内的值只能由英文字母、数字组成，后缀为in01，长度为36个字符。  **默认取值**：  不涉及。
    * destinationDnIds  **参数解释**：  目标DN实例ID列表，此参数是DN实例的唯一标识。  **约束限制**：  不涉及。  **取值范围**：  列表内的值只能由英文字母、数字组成，后缀为in01，长度为36个字符。  **默认取值**：  不涉及。
    *
    * @var string[]
    */
    protected static $getters = [
            'sourceDnIds' => 'getSourceDnIds',
            'destinationDnIds' => 'getDestinationDnIds'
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
        $this->container['sourceDnIds'] = isset($data['sourceDnIds']) ? $data['sourceDnIds'] : null;
        $this->container['destinationDnIds'] = isset($data['destinationDnIds']) ? $data['destinationDnIds'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
        if ($this->container['sourceDnIds'] === null) {
            $invalidProperties[] = "'sourceDnIds' can't be null";
        }
        if ($this->container['destinationDnIds'] === null) {
            $invalidProperties[] = "'destinationDnIds' can't be null";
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
    * Gets sourceDnIds
    *  **参数解释**：  源DN实例ID列表，此参数是DN实例的唯一标识。  **约束限制**：  不涉及。  **取值范围**：  列表内的值只能由英文字母、数字组成，后缀为in01，长度为36个字符。  **默认取值**：  不涉及。
    *
    * @return string[]
    */
    public function getSourceDnIds()
    {
        return $this->container['sourceDnIds'];
    }

    /**
    * Sets sourceDnIds
    *
    * @param string[] $sourceDnIds **参数解释**：  源DN实例ID列表，此参数是DN实例的唯一标识。  **约束限制**：  不涉及。  **取值范围**：  列表内的值只能由英文字母、数字组成，后缀为in01，长度为36个字符。  **默认取值**：  不涉及。
    *
    * @return $this
    */
    public function setSourceDnIds($sourceDnIds)
    {
        $this->container['sourceDnIds'] = $sourceDnIds;
        return $this;
    }

    /**
    * Gets destinationDnIds
    *  **参数解释**：  目标DN实例ID列表，此参数是DN实例的唯一标识。  **约束限制**：  不涉及。  **取值范围**：  列表内的值只能由英文字母、数字组成，后缀为in01，长度为36个字符。  **默认取值**：  不涉及。
    *
    * @return string[]
    */
    public function getDestinationDnIds()
    {
        return $this->container['destinationDnIds'];
    }

    /**
    * Sets destinationDnIds
    *
    * @param string[] $destinationDnIds **参数解释**：  目标DN实例ID列表，此参数是DN实例的唯一标识。  **约束限制**：  不涉及。  **取值范围**：  列表内的值只能由英文字母、数字组成，后缀为in01，长度为36个字符。  **默认取值**：  不涉及。
    *
    * @return $this
    */
    public function setDestinationDnIds($destinationDnIds)
    {
        $this->container['destinationDnIds'] = $destinationDnIds;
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

