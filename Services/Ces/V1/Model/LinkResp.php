<?php

namespace HuaweiCloud\SDK\Ces\V1\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class LinkResp implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'LinkResp';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * href  **参数解释**： 当前API版本的引用地址。 **取值范围**： 长度为0到128的字符串。
    * rel  **参数解释**： 当前API版本和被引用地址的关系。 **取值范围**： 固定为self。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'href' => 'string',
            'rel' => 'string'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * href  **参数解释**： 当前API版本的引用地址。 **取值范围**： 长度为0到128的字符串。
    * rel  **参数解释**： 当前API版本和被引用地址的关系。 **取值范围**： 固定为self。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'href' => null,
        'rel' => null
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
    * href  **参数解释**： 当前API版本的引用地址。 **取值范围**： 长度为0到128的字符串。
    * rel  **参数解释**： 当前API版本和被引用地址的关系。 **取值范围**： 固定为self。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'href' => 'href',
            'rel' => 'rel'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * href  **参数解释**： 当前API版本的引用地址。 **取值范围**： 长度为0到128的字符串。
    * rel  **参数解释**： 当前API版本和被引用地址的关系。 **取值范围**： 固定为self。
    *
    * @var string[]
    */
    protected static $setters = [
            'href' => 'setHref',
            'rel' => 'setRel'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * href  **参数解释**： 当前API版本的引用地址。 **取值范围**： 长度为0到128的字符串。
    * rel  **参数解释**： 当前API版本和被引用地址的关系。 **取值范围**： 固定为self。
    *
    * @var string[]
    */
    protected static $getters = [
            'href' => 'getHref',
            'rel' => 'getRel'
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
        $this->container['href'] = isset($data['href']) ? $data['href'] : null;
        $this->container['rel'] = isset($data['rel']) ? $data['rel'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
            if (!is_null($this->container['href']) && (mb_strlen($this->container['href']) > 128)) {
                $invalidProperties[] = "invalid value for 'href', the character length must be smaller than or equal to 128.";
            }
            if (!is_null($this->container['href']) && (mb_strlen($this->container['href']) < 0)) {
                $invalidProperties[] = "invalid value for 'href', the character length must be bigger than or equal to 0.";
            }
            if (!is_null($this->container['rel']) && (mb_strlen($this->container['rel']) > 32)) {
                $invalidProperties[] = "invalid value for 'rel', the character length must be smaller than or equal to 32.";
            }
            if (!is_null($this->container['rel']) && (mb_strlen($this->container['rel']) < 0)) {
                $invalidProperties[] = "invalid value for 'rel', the character length must be bigger than or equal to 0.";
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
    * Gets href
    *  **参数解释**： 当前API版本的引用地址。 **取值范围**： 长度为0到128的字符串。
    *
    * @return string|null
    */
    public function getHref()
    {
        return $this->container['href'];
    }

    /**
    * Sets href
    *
    * @param string|null $href **参数解释**： 当前API版本的引用地址。 **取值范围**： 长度为0到128的字符串。
    *
    * @return $this
    */
    public function setHref($href)
    {
        $this->container['href'] = $href;
        return $this;
    }

    /**
    * Gets rel
    *  **参数解释**： 当前API版本和被引用地址的关系。 **取值范围**： 固定为self。
    *
    * @return string|null
    */
    public function getRel()
    {
        return $this->container['rel'];
    }

    /**
    * Sets rel
    *
    * @param string|null $rel **参数解释**： 当前API版本和被引用地址的关系。 **取值范围**： 固定为self。
    *
    * @return $this
    */
    public function setRel($rel)
    {
        $this->container['rel'] = $rel;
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

