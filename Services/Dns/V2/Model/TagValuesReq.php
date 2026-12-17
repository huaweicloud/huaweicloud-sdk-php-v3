<?php

namespace HuaweiCloud\SDK\Dns\V2\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class TagValuesReq implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'tagValuesReq';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * key  **参数解释：** 标签键。 **约束限制：** key不能为空（搜索时不对此参数做校验）。 **取值范围：** - 长度不超过128个字符。 - 取值可以包含任意语种字母、数字、空格，以及_ . : = + - @特殊字符。 **默认取值：** 不涉及。
    * values  **参数解释：** 标签值列表。 该字段为字符串数组，每个元素为一个标签值，与对应的标签键配合使用用于资源筛选。标签值长度不超过255个字符，取值可以包含任意语种字母、数字、空格，以及_ . : / = + - @特殊字符。 **约束限制：** - &ast;为系统保留字符。 - 如果里面的value是以&ast;开头时，表示按照&ast;后面的值全模糊匹配。 - 如果values缺失，则表示匹配任意值。 - value之间为或的关系。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'key' => 'string',
            'values' => 'string[]'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * key  **参数解释：** 标签键。 **约束限制：** key不能为空（搜索时不对此参数做校验）。 **取值范围：** - 长度不超过128个字符。 - 取值可以包含任意语种字母、数字、空格，以及_ . : = + - @特殊字符。 **默认取值：** 不涉及。
    * values  **参数解释：** 标签值列表。 该字段为字符串数组，每个元素为一个标签值，与对应的标签键配合使用用于资源筛选。标签值长度不超过255个字符，取值可以包含任意语种字母、数字、空格，以及_ . : / = + - @特殊字符。 **约束限制：** - &ast;为系统保留字符。 - 如果里面的value是以&ast;开头时，表示按照&ast;后面的值全模糊匹配。 - 如果values缺失，则表示匹配任意值。 - value之间为或的关系。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'key' => null,
        'values' => null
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
    * key  **参数解释：** 标签键。 **约束限制：** key不能为空（搜索时不对此参数做校验）。 **取值范围：** - 长度不超过128个字符。 - 取值可以包含任意语种字母、数字、空格，以及_ . : = + - @特殊字符。 **默认取值：** 不涉及。
    * values  **参数解释：** 标签值列表。 该字段为字符串数组，每个元素为一个标签值，与对应的标签键配合使用用于资源筛选。标签值长度不超过255个字符，取值可以包含任意语种字母、数字、空格，以及_ . : / = + - @特殊字符。 **约束限制：** - &ast;为系统保留字符。 - 如果里面的value是以&ast;开头时，表示按照&ast;后面的值全模糊匹配。 - 如果values缺失，则表示匹配任意值。 - value之间为或的关系。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'key' => 'key',
            'values' => 'values'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * key  **参数解释：** 标签键。 **约束限制：** key不能为空（搜索时不对此参数做校验）。 **取值范围：** - 长度不超过128个字符。 - 取值可以包含任意语种字母、数字、空格，以及_ . : = + - @特殊字符。 **默认取值：** 不涉及。
    * values  **参数解释：** 标签值列表。 该字段为字符串数组，每个元素为一个标签值，与对应的标签键配合使用用于资源筛选。标签值长度不超过255个字符，取值可以包含任意语种字母、数字、空格，以及_ . : / = + - @特殊字符。 **约束限制：** - &ast;为系统保留字符。 - 如果里面的value是以&ast;开头时，表示按照&ast;后面的值全模糊匹配。 - 如果values缺失，则表示匹配任意值。 - value之间为或的关系。
    *
    * @var string[]
    */
    protected static $setters = [
            'key' => 'setKey',
            'values' => 'setValues'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * key  **参数解释：** 标签键。 **约束限制：** key不能为空（搜索时不对此参数做校验）。 **取值范围：** - 长度不超过128个字符。 - 取值可以包含任意语种字母、数字、空格，以及_ . : = + - @特殊字符。 **默认取值：** 不涉及。
    * values  **参数解释：** 标签值列表。 该字段为字符串数组，每个元素为一个标签值，与对应的标签键配合使用用于资源筛选。标签值长度不超过255个字符，取值可以包含任意语种字母、数字、空格，以及_ . : / = + - @特殊字符。 **约束限制：** - &ast;为系统保留字符。 - 如果里面的value是以&ast;开头时，表示按照&ast;后面的值全模糊匹配。 - 如果values缺失，则表示匹配任意值。 - value之间为或的关系。
    *
    * @var string[]
    */
    protected static $getters = [
            'key' => 'getKey',
            'values' => 'getValues'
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
        $this->container['values'] = isset($data['values']) ? $data['values'] : null;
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
    * Gets key
    *  **参数解释：** 标签键。 **约束限制：** key不能为空（搜索时不对此参数做校验）。 **取值范围：** - 长度不超过128个字符。 - 取值可以包含任意语种字母、数字、空格，以及_ . : = + - @特殊字符。 **默认取值：** 不涉及。
    *
    * @return string|null
    */
    public function getKey()
    {
        return $this->container['key'];
    }

    /**
    * Sets key
    *
    * @param string|null $key **参数解释：** 标签键。 **约束限制：** key不能为空（搜索时不对此参数做校验）。 **取值范围：** - 长度不超过128个字符。 - 取值可以包含任意语种字母、数字、空格，以及_ . : = + - @特殊字符。 **默认取值：** 不涉及。
    *
    * @return $this
    */
    public function setKey($key)
    {
        $this->container['key'] = $key;
        return $this;
    }

    /**
    * Gets values
    *  **参数解释：** 标签值列表。 该字段为字符串数组，每个元素为一个标签值，与对应的标签键配合使用用于资源筛选。标签值长度不超过255个字符，取值可以包含任意语种字母、数字、空格，以及_ . : / = + - @特殊字符。 **约束限制：** - &ast;为系统保留字符。 - 如果里面的value是以&ast;开头时，表示按照&ast;后面的值全模糊匹配。 - 如果values缺失，则表示匹配任意值。 - value之间为或的关系。
    *
    * @return string[]|null
    */
    public function getValues()
    {
        return $this->container['values'];
    }

    /**
    * Sets values
    *
    * @param string[]|null $values **参数解释：** 标签值列表。 该字段为字符串数组，每个元素为一个标签值，与对应的标签键配合使用用于资源筛选。标签值长度不超过255个字符，取值可以包含任意语种字母、数字、空格，以及_ . : / = + - @特殊字符。 **约束限制：** - &ast;为系统保留字符。 - 如果里面的value是以&ast;开头时，表示按照&ast;后面的值全模糊匹配。 - 如果values缺失，则表示匹配任意值。 - value之间为或的关系。
    *
    * @return $this
    */
    public function setValues($values)
    {
        $this->container['values'] = $values;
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

