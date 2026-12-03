<?php

namespace HuaweiCloud\SDK\Swr\V2\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class ManifestDescriptor implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'ManifestDescriptor';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * mediaType  被引用对象的MIME类型
    * size  被引用对象的大小，单位为字节
    * digest  被引用对象的摘要
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'mediaType' => 'string',
            'size' => 'int',
            'digest' => 'string'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * mediaType  被引用对象的MIME类型
    * size  被引用对象的大小，单位为字节
    * digest  被引用对象的摘要
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'mediaType' => null,
        'size' => 'int64',
        'digest' => null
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
    * mediaType  被引用对象的MIME类型
    * size  被引用对象的大小，单位为字节
    * digest  被引用对象的摘要
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'mediaType' => 'mediaType',
            'size' => 'size',
            'digest' => 'digest'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * mediaType  被引用对象的MIME类型
    * size  被引用对象的大小，单位为字节
    * digest  被引用对象的摘要
    *
    * @var string[]
    */
    protected static $setters = [
            'mediaType' => 'setMediaType',
            'size' => 'setSize',
            'digest' => 'setDigest'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * mediaType  被引用对象的MIME类型
    * size  被引用对象的大小，单位为字节
    * digest  被引用对象的摘要
    *
    * @var string[]
    */
    protected static $getters = [
            'mediaType' => 'getMediaType',
            'size' => 'getSize',
            'digest' => 'getDigest'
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
        $this->container['mediaType'] = isset($data['mediaType']) ? $data['mediaType'] : null;
        $this->container['size'] = isset($data['size']) ? $data['size'] : null;
        $this->container['digest'] = isset($data['digest']) ? $data['digest'] : null;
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
    * Gets mediaType
    *  被引用对象的MIME类型
    *
    * @return string|null
    */
    public function getMediaType()
    {
        return $this->container['mediaType'];
    }

    /**
    * Sets mediaType
    *
    * @param string|null $mediaType 被引用对象的MIME类型
    *
    * @return $this
    */
    public function setMediaType($mediaType)
    {
        $this->container['mediaType'] = $mediaType;
        return $this;
    }

    /**
    * Gets size
    *  被引用对象的大小，单位为字节
    *
    * @return int|null
    */
    public function getSize()
    {
        return $this->container['size'];
    }

    /**
    * Sets size
    *
    * @param int|null $size 被引用对象的大小，单位为字节
    *
    * @return $this
    */
    public function setSize($size)
    {
        $this->container['size'] = $size;
        return $this;
    }

    /**
    * Gets digest
    *  被引用对象的摘要
    *
    * @return string|null
    */
    public function getDigest()
    {
        return $this->container['digest'];
    }

    /**
    * Sets digest
    *
    * @param string|null $digest 被引用对象的摘要
    *
    * @return $this
    */
    public function setDigest($digest)
    {
        $this->container['digest'] = $digest;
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

