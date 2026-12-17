<?php

namespace HuaweiCloud\SDK\CloudTable\V3\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class FeatureSpec implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'FeatureSpec';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * featureKey  **参数解释**：feature_map 的键名。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    * required  **参数解释**：该键的必选性。 **约束限制**：不涉及。 **取值范围**：required（创建时必须传）、conditional（满足条件时必传）、optional（可选）。 **默认取值**：不涉及。
    * valueType  **参数解释**：该键的取值类型。 **约束限制**：不涉及。 **取值范围**：enum（枚举）、boolean（布尔字符串）、string（自由字符串）、integer（整数字符串）。 **默认取值**：不涉及。
    * allowedValues  **参数解释**：value_type 为 enum 或 boolean 时的全部可选值。 **约束限制**：不涉及。 **取值范围**：数组元素个数 0-32；value_type 为 string 或 integer 时返回空数组。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'featureKey' => 'string',
            'required' => 'string',
            'valueType' => 'string',
            'allowedValues' => 'string[]'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * featureKey  **参数解释**：feature_map 的键名。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    * required  **参数解释**：该键的必选性。 **约束限制**：不涉及。 **取值范围**：required（创建时必须传）、conditional（满足条件时必传）、optional（可选）。 **默认取值**：不涉及。
    * valueType  **参数解释**：该键的取值类型。 **约束限制**：不涉及。 **取值范围**：enum（枚举）、boolean（布尔字符串）、string（自由字符串）、integer（整数字符串）。 **默认取值**：不涉及。
    * allowedValues  **参数解释**：value_type 为 enum 或 boolean 时的全部可选值。 **约束限制**：不涉及。 **取值范围**：数组元素个数 0-32；value_type 为 string 或 integer 时返回空数组。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'featureKey' => null,
        'required' => null,
        'valueType' => null,
        'allowedValues' => null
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
    * featureKey  **参数解释**：feature_map 的键名。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    * required  **参数解释**：该键的必选性。 **约束限制**：不涉及。 **取值范围**：required（创建时必须传）、conditional（满足条件时必传）、optional（可选）。 **默认取值**：不涉及。
    * valueType  **参数解释**：该键的取值类型。 **约束限制**：不涉及。 **取值范围**：enum（枚举）、boolean（布尔字符串）、string（自由字符串）、integer（整数字符串）。 **默认取值**：不涉及。
    * allowedValues  **参数解释**：value_type 为 enum 或 boolean 时的全部可选值。 **约束限制**：不涉及。 **取值范围**：数组元素个数 0-32；value_type 为 string 或 integer 时返回空数组。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'featureKey' => 'feature_key',
            'required' => 'required',
            'valueType' => 'value_type',
            'allowedValues' => 'allowed_values'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * featureKey  **参数解释**：feature_map 的键名。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    * required  **参数解释**：该键的必选性。 **约束限制**：不涉及。 **取值范围**：required（创建时必须传）、conditional（满足条件时必传）、optional（可选）。 **默认取值**：不涉及。
    * valueType  **参数解释**：该键的取值类型。 **约束限制**：不涉及。 **取值范围**：enum（枚举）、boolean（布尔字符串）、string（自由字符串）、integer（整数字符串）。 **默认取值**：不涉及。
    * allowedValues  **参数解释**：value_type 为 enum 或 boolean 时的全部可选值。 **约束限制**：不涉及。 **取值范围**：数组元素个数 0-32；value_type 为 string 或 integer 时返回空数组。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $setters = [
            'featureKey' => 'setFeatureKey',
            'required' => 'setRequired',
            'valueType' => 'setValueType',
            'allowedValues' => 'setAllowedValues'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * featureKey  **参数解释**：feature_map 的键名。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    * required  **参数解释**：该键的必选性。 **约束限制**：不涉及。 **取值范围**：required（创建时必须传）、conditional（满足条件时必传）、optional（可选）。 **默认取值**：不涉及。
    * valueType  **参数解释**：该键的取值类型。 **约束限制**：不涉及。 **取值范围**：enum（枚举）、boolean（布尔字符串）、string（自由字符串）、integer（整数字符串）。 **默认取值**：不涉及。
    * allowedValues  **参数解释**：value_type 为 enum 或 boolean 时的全部可选值。 **约束限制**：不涉及。 **取值范围**：数组元素个数 0-32；value_type 为 string 或 integer 时返回空数组。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $getters = [
            'featureKey' => 'getFeatureKey',
            'required' => 'getRequired',
            'valueType' => 'getValueType',
            'allowedValues' => 'getAllowedValues'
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
    const REQUIRED_REQUIRED = 'required';
    const REQUIRED_CONDITIONAL = 'conditional';
    const REQUIRED_OPTIONAL = 'optional';
    const VALUE_TYPE_ENUM = 'enum';
    const VALUE_TYPE_BOOLEAN = 'boolean';
    const VALUE_TYPE_STRING = 'string';
    const VALUE_TYPE_INTEGER = 'integer';
    

    /**
    * Gets allowable values of the enum
    *
    * @return string[]
    */
    public function getRequiredAllowableValues()
    {
        return [
            self::REQUIRED_REQUIRED,
            self::REQUIRED_CONDITIONAL,
            self::REQUIRED_OPTIONAL,
        ];
    }

    /**
    * Gets allowable values of the enum
    *
    * @return string[]
    */
    public function getValueTypeAllowableValues()
    {
        return [
            self::VALUE_TYPE_ENUM,
            self::VALUE_TYPE_BOOLEAN,
            self::VALUE_TYPE_STRING,
            self::VALUE_TYPE_INTEGER,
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
        $this->container['featureKey'] = isset($data['featureKey']) ? $data['featureKey'] : null;
        $this->container['required'] = isset($data['required']) ? $data['required'] : null;
        $this->container['valueType'] = isset($data['valueType']) ? $data['valueType'] : null;
        $this->container['allowedValues'] = isset($data['allowedValues']) ? $data['allowedValues'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
        if ($this->container['featureKey'] === null) {
            $invalidProperties[] = "'featureKey' can't be null";
        }
            if ((mb_strlen($this->container['featureKey']) > 64)) {
                $invalidProperties[] = "invalid value for 'featureKey', the character length must be smaller than or equal to 64.";
            }
            if ((mb_strlen($this->container['featureKey']) < 1)) {
                $invalidProperties[] = "invalid value for 'featureKey', the character length must be bigger than or equal to 1.";
            }
        if ($this->container['required'] === null) {
            $invalidProperties[] = "'required' can't be null";
        }
            $allowedValues = $this->getRequiredAllowableValues();
                if (!is_null($this->container['required']) && !in_array($this->container['required'], $allowedValues, true)) {
                $invalidProperties[] = sprintf(
                "invalid value for 'required', must be one of '%s'",
                implode("', '", $allowedValues)
                );
            }

        if ($this->container['valueType'] === null) {
            $invalidProperties[] = "'valueType' can't be null";
        }
            $allowedValues = $this->getValueTypeAllowableValues();
                if (!is_null($this->container['valueType']) && !in_array($this->container['valueType'], $allowedValues, true)) {
                $invalidProperties[] = sprintf(
                "invalid value for 'valueType', must be one of '%s'",
                implode("', '", $allowedValues)
                );
            }

        if ($this->container['allowedValues'] === null) {
            $invalidProperties[] = "'allowedValues' can't be null";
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
    * Gets featureKey
    *  **参数解释**：feature_map 的键名。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    *
    * @return string
    */
    public function getFeatureKey()
    {
        return $this->container['featureKey'];
    }

    /**
    * Sets featureKey
    *
    * @param string $featureKey **参数解释**：feature_map 的键名。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setFeatureKey($featureKey)
    {
        $this->container['featureKey'] = $featureKey;
        return $this;
    }

    /**
    * Gets required
    *  **参数解释**：该键的必选性。 **约束限制**：不涉及。 **取值范围**：required（创建时必须传）、conditional（满足条件时必传）、optional（可选）。 **默认取值**：不涉及。
    *
    * @return string
    */
    public function getRequired()
    {
        return $this->container['required'];
    }

    /**
    * Sets required
    *
    * @param string $required **参数解释**：该键的必选性。 **约束限制**：不涉及。 **取值范围**：required（创建时必须传）、conditional（满足条件时必传）、optional（可选）。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setRequired($required)
    {
        $this->container['required'] = $required;
        return $this;
    }

    /**
    * Gets valueType
    *  **参数解释**：该键的取值类型。 **约束限制**：不涉及。 **取值范围**：enum（枚举）、boolean（布尔字符串）、string（自由字符串）、integer（整数字符串）。 **默认取值**：不涉及。
    *
    * @return string
    */
    public function getValueType()
    {
        return $this->container['valueType'];
    }

    /**
    * Sets valueType
    *
    * @param string $valueType **参数解释**：该键的取值类型。 **约束限制**：不涉及。 **取值范围**：enum（枚举）、boolean（布尔字符串）、string（自由字符串）、integer（整数字符串）。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setValueType($valueType)
    {
        $this->container['valueType'] = $valueType;
        return $this;
    }

    /**
    * Gets allowedValues
    *  **参数解释**：value_type 为 enum 或 boolean 时的全部可选值。 **约束限制**：不涉及。 **取值范围**：数组元素个数 0-32；value_type 为 string 或 integer 时返回空数组。 **默认取值**：不涉及。
    *
    * @return string[]
    */
    public function getAllowedValues()
    {
        return $this->container['allowedValues'];
    }

    /**
    * Sets allowedValues
    *
    * @param string[] $allowedValues **参数解释**：value_type 为 enum 或 boolean 时的全部可选值。 **约束限制**：不涉及。 **取值范围**：数组元素个数 0-32；value_type 为 string 或 integer 时返回空数组。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setAllowedValues($allowedValues)
    {
        $this->container['allowedValues'] = $allowedValues;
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

