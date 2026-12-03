<?php

namespace HuaweiCloud\SDK\Swr\V2\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class ShowRepoTagConfigResponse implements ModelInterface, ArrayAccess
{
    use SdkResponse;
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'ShowRepoTagConfigResponse';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * architecture  镜像的CPU架构
    * config  config
    * container  创建镜像的容器ID
    * containerConfig  containerConfig
    * created  镜像的创建时间，UTC时间格式
    * dockerVersion  构建镜像的Docker版本
    * history  镜像的构建历史列表
    * os  镜像的操作系统类型
    * rootfs  rootfs
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'architecture' => 'string',
            'config' => '\HuaweiCloud\SDK\Swr\V2\Model\ImageContainerConfig',
            'container' => 'string',
            'containerConfig' => '\HuaweiCloud\SDK\Swr\V2\Model\ImageContainerConfig',
            'created' => 'string',
            'dockerVersion' => 'string',
            'history' => '\HuaweiCloud\SDK\Swr\V2\Model\ImageConfigHistory[]',
            'os' => 'string',
            'rootfs' => '\HuaweiCloud\SDK\Swr\V2\Model\ImageConfigRootfs'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * architecture  镜像的CPU架构
    * config  config
    * container  创建镜像的容器ID
    * containerConfig  containerConfig
    * created  镜像的创建时间，UTC时间格式
    * dockerVersion  构建镜像的Docker版本
    * history  镜像的构建历史列表
    * os  镜像的操作系统类型
    * rootfs  rootfs
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'architecture' => null,
        'config' => null,
        'container' => null,
        'containerConfig' => null,
        'created' => null,
        'dockerVersion' => null,
        'history' => null,
        'os' => null,
        'rootfs' => null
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
    * architecture  镜像的CPU架构
    * config  config
    * container  创建镜像的容器ID
    * containerConfig  containerConfig
    * created  镜像的创建时间，UTC时间格式
    * dockerVersion  构建镜像的Docker版本
    * history  镜像的构建历史列表
    * os  镜像的操作系统类型
    * rootfs  rootfs
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'architecture' => 'architecture',
            'config' => 'config',
            'container' => 'container',
            'containerConfig' => 'container_config',
            'created' => 'created',
            'dockerVersion' => 'docker_version',
            'history' => 'history',
            'os' => 'os',
            'rootfs' => 'rootfs'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * architecture  镜像的CPU架构
    * config  config
    * container  创建镜像的容器ID
    * containerConfig  containerConfig
    * created  镜像的创建时间，UTC时间格式
    * dockerVersion  构建镜像的Docker版本
    * history  镜像的构建历史列表
    * os  镜像的操作系统类型
    * rootfs  rootfs
    *
    * @var string[]
    */
    protected static $setters = [
            'architecture' => 'setArchitecture',
            'config' => 'setConfig',
            'container' => 'setContainer',
            'containerConfig' => 'setContainerConfig',
            'created' => 'setCreated',
            'dockerVersion' => 'setDockerVersion',
            'history' => 'setHistory',
            'os' => 'setOs',
            'rootfs' => 'setRootfs'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * architecture  镜像的CPU架构
    * config  config
    * container  创建镜像的容器ID
    * containerConfig  containerConfig
    * created  镜像的创建时间，UTC时间格式
    * dockerVersion  构建镜像的Docker版本
    * history  镜像的构建历史列表
    * os  镜像的操作系统类型
    * rootfs  rootfs
    *
    * @var string[]
    */
    protected static $getters = [
            'architecture' => 'getArchitecture',
            'config' => 'getConfig',
            'container' => 'getContainer',
            'containerConfig' => 'getContainerConfig',
            'created' => 'getCreated',
            'dockerVersion' => 'getDockerVersion',
            'history' => 'getHistory',
            'os' => 'getOs',
            'rootfs' => 'getRootfs'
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
        $this->container['architecture'] = isset($data['architecture']) ? $data['architecture'] : null;
        $this->container['config'] = isset($data['config']) ? $data['config'] : null;
        $this->container['container'] = isset($data['container']) ? $data['container'] : null;
        $this->container['containerConfig'] = isset($data['containerConfig']) ? $data['containerConfig'] : null;
        $this->container['created'] = isset($data['created']) ? $data['created'] : null;
        $this->container['dockerVersion'] = isset($data['dockerVersion']) ? $data['dockerVersion'] : null;
        $this->container['history'] = isset($data['history']) ? $data['history'] : null;
        $this->container['os'] = isset($data['os']) ? $data['os'] : null;
        $this->container['rootfs'] = isset($data['rootfs']) ? $data['rootfs'] : null;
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
    * Gets architecture
    *  镜像的CPU架构
    *
    * @return string|null
    */
    public function getArchitecture()
    {
        return $this->container['architecture'];
    }

    /**
    * Sets architecture
    *
    * @param string|null $architecture 镜像的CPU架构
    *
    * @return $this
    */
    public function setArchitecture($architecture)
    {
        $this->container['architecture'] = $architecture;
        return $this;
    }

    /**
    * Gets config
    *  config
    *
    * @return \HuaweiCloud\SDK\Swr\V2\Model\ImageContainerConfig|null
    */
    public function getConfig()
    {
        return $this->container['config'];
    }

    /**
    * Sets config
    *
    * @param \HuaweiCloud\SDK\Swr\V2\Model\ImageContainerConfig|null $config config
    *
    * @return $this
    */
    public function setConfig($config)
    {
        $this->container['config'] = $config;
        return $this;
    }

    /**
    * Gets container
    *  创建镜像的容器ID
    *
    * @return string|null
    */
    public function getContainer()
    {
        return $this->container['container'];
    }

    /**
    * Sets container
    *
    * @param string|null $container 创建镜像的容器ID
    *
    * @return $this
    */
    public function setContainer($container)
    {
        $this->container['container'] = $container;
        return $this;
    }

    /**
    * Gets containerConfig
    *  containerConfig
    *
    * @return \HuaweiCloud\SDK\Swr\V2\Model\ImageContainerConfig|null
    */
    public function getContainerConfig()
    {
        return $this->container['containerConfig'];
    }

    /**
    * Sets containerConfig
    *
    * @param \HuaweiCloud\SDK\Swr\V2\Model\ImageContainerConfig|null $containerConfig containerConfig
    *
    * @return $this
    */
    public function setContainerConfig($containerConfig)
    {
        $this->container['containerConfig'] = $containerConfig;
        return $this;
    }

    /**
    * Gets created
    *  镜像的创建时间，UTC时间格式
    *
    * @return string|null
    */
    public function getCreated()
    {
        return $this->container['created'];
    }

    /**
    * Sets created
    *
    * @param string|null $created 镜像的创建时间，UTC时间格式
    *
    * @return $this
    */
    public function setCreated($created)
    {
        $this->container['created'] = $created;
        return $this;
    }

    /**
    * Gets dockerVersion
    *  构建镜像的Docker版本
    *
    * @return string|null
    */
    public function getDockerVersion()
    {
        return $this->container['dockerVersion'];
    }

    /**
    * Sets dockerVersion
    *
    * @param string|null $dockerVersion 构建镜像的Docker版本
    *
    * @return $this
    */
    public function setDockerVersion($dockerVersion)
    {
        $this->container['dockerVersion'] = $dockerVersion;
        return $this;
    }

    /**
    * Gets history
    *  镜像的构建历史列表
    *
    * @return \HuaweiCloud\SDK\Swr\V2\Model\ImageConfigHistory[]|null
    */
    public function getHistory()
    {
        return $this->container['history'];
    }

    /**
    * Sets history
    *
    * @param \HuaweiCloud\SDK\Swr\V2\Model\ImageConfigHistory[]|null $history 镜像的构建历史列表
    *
    * @return $this
    */
    public function setHistory($history)
    {
        $this->container['history'] = $history;
        return $this;
    }

    /**
    * Gets os
    *  镜像的操作系统类型
    *
    * @return string|null
    */
    public function getOs()
    {
        return $this->container['os'];
    }

    /**
    * Sets os
    *
    * @param string|null $os 镜像的操作系统类型
    *
    * @return $this
    */
    public function setOs($os)
    {
        $this->container['os'] = $os;
        return $this;
    }

    /**
    * Gets rootfs
    *  rootfs
    *
    * @return \HuaweiCloud\SDK\Swr\V2\Model\ImageConfigRootfs|null
    */
    public function getRootfs()
    {
        return $this->container['rootfs'];
    }

    /**
    * Sets rootfs
    *
    * @param \HuaweiCloud\SDK\Swr\V2\Model\ImageConfigRootfs|null $rootfs rootfs
    *
    * @return $this
    */
    public function setRootfs($rootfs)
    {
        $this->container['rootfs'] = $rootfs;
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

