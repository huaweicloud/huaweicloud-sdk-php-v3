<?php

namespace HuaweiCloud\SDK\Ces\V2\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class ListI18nsRequest implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'ListI18nsRequest';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * xLanguage  **参数解释**: 国际化语言 **约束限制**: 不涉及。 **取值范围**: - zh-cn：中文。 - en-us：英文。 - es-us：西班牙语。 - pt-br：葡萄牙语。 **默认取值**: en-us。
    * offset  **参数解释** 分页起始值。 **约束限制** 不涉及。 **取值范围** 在[0,1000000000]区间内。 **默认取值** 0
    * limit  **参数解释** 分页查询时每页的条目数。 **约束限制** 不涉及。 **取值范围** 在[1,10000]区间内。 **默认取值** 10000
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'xLanguage' => 'string',
            'offset' => 'int',
            'limit' => 'int'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * xLanguage  **参数解释**: 国际化语言 **约束限制**: 不涉及。 **取值范围**: - zh-cn：中文。 - en-us：英文。 - es-us：西班牙语。 - pt-br：葡萄牙语。 **默认取值**: en-us。
    * offset  **参数解释** 分页起始值。 **约束限制** 不涉及。 **取值范围** 在[0,1000000000]区间内。 **默认取值** 0
    * limit  **参数解释** 分页查询时每页的条目数。 **约束限制** 不涉及。 **取值范围** 在[1,10000]区间内。 **默认取值** 10000
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'xLanguage' => null,
        'offset' => null,
        'limit' => null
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
    * xLanguage  **参数解释**: 国际化语言 **约束限制**: 不涉及。 **取值范围**: - zh-cn：中文。 - en-us：英文。 - es-us：西班牙语。 - pt-br：葡萄牙语。 **默认取值**: en-us。
    * offset  **参数解释** 分页起始值。 **约束限制** 不涉及。 **取值范围** 在[0,1000000000]区间内。 **默认取值** 0
    * limit  **参数解释** 分页查询时每页的条目数。 **约束限制** 不涉及。 **取值范围** 在[1,10000]区间内。 **默认取值** 10000
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'xLanguage' => 'X-Language',
            'offset' => 'offset',
            'limit' => 'limit'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * xLanguage  **参数解释**: 国际化语言 **约束限制**: 不涉及。 **取值范围**: - zh-cn：中文。 - en-us：英文。 - es-us：西班牙语。 - pt-br：葡萄牙语。 **默认取值**: en-us。
    * offset  **参数解释** 分页起始值。 **约束限制** 不涉及。 **取值范围** 在[0,1000000000]区间内。 **默认取值** 0
    * limit  **参数解释** 分页查询时每页的条目数。 **约束限制** 不涉及。 **取值范围** 在[1,10000]区间内。 **默认取值** 10000
    *
    * @var string[]
    */
    protected static $setters = [
            'xLanguage' => 'setXLanguage',
            'offset' => 'setOffset',
            'limit' => 'setLimit'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * xLanguage  **参数解释**: 国际化语言 **约束限制**: 不涉及。 **取值范围**: - zh-cn：中文。 - en-us：英文。 - es-us：西班牙语。 - pt-br：葡萄牙语。 **默认取值**: en-us。
    * offset  **参数解释** 分页起始值。 **约束限制** 不涉及。 **取值范围** 在[0,1000000000]区间内。 **默认取值** 0
    * limit  **参数解释** 分页查询时每页的条目数。 **约束限制** 不涉及。 **取值范围** 在[1,10000]区间内。 **默认取值** 10000
    *
    * @var string[]
    */
    protected static $getters = [
            'xLanguage' => 'getXLanguage',
            'offset' => 'getOffset',
            'limit' => 'getLimit'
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
    const X_LANGUAGE_ZH_CN = 'zh-cn';
    const X_LANGUAGE_EN_US = 'en-us';
    const X_LANGUAGE_ES_US = 'es-us';
    const X_LANGUAGE_PT_BR = 'pt-br';
    

    /**
    * Gets allowable values of the enum
    *
    * @return string[]
    */
    public function getXLanguageAllowableValues()
    {
        return [
            self::X_LANGUAGE_ZH_CN,
            self::X_LANGUAGE_EN_US,
            self::X_LANGUAGE_ES_US,
            self::X_LANGUAGE_PT_BR,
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
        $this->container['xLanguage'] = isset($data['xLanguage']) ? $data['xLanguage'] : null;
        $this->container['offset'] = isset($data['offset']) ? $data['offset'] : null;
        $this->container['limit'] = isset($data['limit']) ? $data['limit'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
            $allowedValues = $this->getXLanguageAllowableValues();
                if (!is_null($this->container['xLanguage']) && !in_array($this->container['xLanguage'], $allowedValues, true)) {
                $invalidProperties[] = sprintf(
                "invalid value for 'xLanguage', must be one of '%s'",
                implode("', '", $allowedValues)
                );
            }

            if (!is_null($this->container['offset']) && ($this->container['offset'] > 1000000000)) {
                $invalidProperties[] = "invalid value for 'offset', must be smaller than or equal to 1000000000.";
            }
            if (!is_null($this->container['offset']) && ($this->container['offset'] < 0)) {
                $invalidProperties[] = "invalid value for 'offset', must be bigger than or equal to 0.";
            }
            if (!is_null($this->container['limit']) && ($this->container['limit'] > 10000)) {
                $invalidProperties[] = "invalid value for 'limit', must be smaller than or equal to 10000.";
            }
            if (!is_null($this->container['limit']) && ($this->container['limit'] < 1)) {
                $invalidProperties[] = "invalid value for 'limit', must be bigger than or equal to 1.";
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
    * Gets xLanguage
    *  **参数解释**: 国际化语言 **约束限制**: 不涉及。 **取值范围**: - zh-cn：中文。 - en-us：英文。 - es-us：西班牙语。 - pt-br：葡萄牙语。 **默认取值**: en-us。
    *
    * @return string|null
    */
    public function getXLanguage()
    {
        return $this->container['xLanguage'];
    }

    /**
    * Sets xLanguage
    *
    * @param string|null $xLanguage **参数解释**: 国际化语言 **约束限制**: 不涉及。 **取值范围**: - zh-cn：中文。 - en-us：英文。 - es-us：西班牙语。 - pt-br：葡萄牙语。 **默认取值**: en-us。
    *
    * @return $this
    */
    public function setXLanguage($xLanguage)
    {
        $this->container['xLanguage'] = $xLanguage;
        return $this;
    }

    /**
    * Gets offset
    *  **参数解释** 分页起始值。 **约束限制** 不涉及。 **取值范围** 在[0,1000000000]区间内。 **默认取值** 0
    *
    * @return int|null
    */
    public function getOffset()
    {
        return $this->container['offset'];
    }

    /**
    * Sets offset
    *
    * @param int|null $offset **参数解释** 分页起始值。 **约束限制** 不涉及。 **取值范围** 在[0,1000000000]区间内。 **默认取值** 0
    *
    * @return $this
    */
    public function setOffset($offset)
    {
        $this->container['offset'] = $offset;
        return $this;
    }

    /**
    * Gets limit
    *  **参数解释** 分页查询时每页的条目数。 **约束限制** 不涉及。 **取值范围** 在[1,10000]区间内。 **默认取值** 10000
    *
    * @return int|null
    */
    public function getLimit()
    {
        return $this->container['limit'];
    }

    /**
    * Sets limit
    *
    * @param int|null $limit **参数解释** 分页查询时每页的条目数。 **约束限制** 不涉及。 **取值范围** 在[1,10000]区间内。 **默认取值** 10000
    *
    * @return $this
    */
    public function setLimit($limit)
    {
        $this->container['limit'] = $limit;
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

