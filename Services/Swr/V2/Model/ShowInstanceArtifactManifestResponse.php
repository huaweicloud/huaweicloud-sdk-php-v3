<?php

namespace HuaweiCloud\SDK\Swr\V2\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class ShowInstanceArtifactManifestResponse implements ModelInterface, ArrayAccess
{
    use SdkResponse;
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'ShowInstanceArtifactManifestResponse';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * schemaVersion  Manifest的schema版本号
    * mediaType  Manifest的MIME类型
    * config  config
    * layers  Manifest引用的镜像层描述信息列表
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'schemaVersion' => 'int',
            'mediaType' => 'string',
            'config' => '\HuaweiCloud\SDK\Swr\V2\Model\ManifestDescriptor',
            'layers' => '\HuaweiCloud\SDK\Swr\V2\Model\ManifestDescriptor[]'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * schemaVersion  Manifest的schema版本号
    * mediaType  Manifest的MIME类型
    * config  config
    * layers  Manifest引用的镜像层描述信息列表
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'schemaVersion' => null,
        'mediaType' => null,
        'config' => null,
        'layers' => null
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
    * schemaVersion  Manifest的schema版本号
    * mediaType  Manifest的MIME类型
    * config  config
    * layers  Manifest引用的镜像层描述信息列表
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'schemaVersion' => 'schemaVersion',
            'mediaType' => 'mediaType',
            'config' => 'config',
            'layers' => 'layers'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * schemaVersion  Manifest的schema版本号
    * mediaType  Manifest的MIME类型
    * config  config
    * layers  Manifest引用的镜像层描述信息列表
    *
    * @var string[]
    */
    protected static $setters = [
            'schemaVersion' => 'setSchemaVersion',
            'mediaType' => 'setMediaType',
            'config' => 'setConfig',
            'layers' => 'setLayers'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * schemaVersion  Manifest的schema版本号
    * mediaType  Manifest的MIME类型
    * config  config
    * layers  Manifest引用的镜像层描述信息列表
    *
    * @var string[]
    */
    protected static $getters = [
            'schemaVersion' => 'getSchemaVersion',
            'mediaType' => 'getMediaType',
            'config' => 'getConfig',
            'layers' => 'getLayers'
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
        $this->container['schemaVersion'] = isset($data['schemaVersion']) ? $data['schemaVersion'] : null;
        $this->container['mediaType'] = isset($data['mediaType']) ? $data['mediaType'] : null;
        $this->container['config'] = isset($data['config']) ? $data['config'] : null;
        $this->container['layers'] = isset($data['layers']) ? $data['layers'] : null;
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
    * Gets schemaVersion
    *  Manifest的schema版本号
    *
    * @return int|null
    */
    public function getSchemaVersion()
    {
        return $this->container['schemaVersion'];
    }

    /**
    * Sets schemaVersion
    *
    * @param int|null $schemaVersion Manifest的schema版本号
    *
    * @return $this
    */
    public function setSchemaVersion($schemaVersion)
    {
        $this->container['schemaVersion'] = $schemaVersion;
        return $this;
    }

    /**
    * Gets mediaType
    *  Manifest的MIME类型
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
    * @param string|null $mediaType Manifest的MIME类型
    *
    * @return $this
    */
    public function setMediaType($mediaType)
    {
        $this->container['mediaType'] = $mediaType;
        return $this;
    }

    /**
    * Gets config
    *  config
    *
    * @return \HuaweiCloud\SDK\Swr\V2\Model\ManifestDescriptor|null
    */
    public function getConfig()
    {
        return $this->container['config'];
    }

    /**
    * Sets config
    *
    * @param \HuaweiCloud\SDK\Swr\V2\Model\ManifestDescriptor|null $config config
    *
    * @return $this
    */
    public function setConfig($config)
    {
        $this->container['config'] = $config;
        return $this;
    }

    /**
    * Gets layers
    *  Manifest引用的镜像层描述信息列表
    *
    * @return \HuaweiCloud\SDK\Swr\V2\Model\ManifestDescriptor[]|null
    */
    public function getLayers()
    {
        return $this->container['layers'];
    }

    /**
    * Sets layers
    *
    * @param \HuaweiCloud\SDK\Swr\V2\Model\ManifestDescriptor[]|null $layers Manifest引用的镜像层描述信息列表
    *
    * @return $this
    */
    public function setLayers($layers)
    {
        $this->container['layers'] = $layers;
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

