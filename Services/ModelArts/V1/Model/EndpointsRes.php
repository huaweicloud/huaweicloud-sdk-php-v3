<?php

namespace HuaweiCloud\SDK\ModelArts\V1\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class EndpointsRes implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'EndpointsRes';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * devService  **参数解释**：访问Notebook的途径。 **取值范围**：枚举类型，取值如下： - NOTEBOOK：可以通过https协议访问Notebook。 - SSH：可以通过SSH协议远程连接Notebook。
    * keyPairNames  **参数解释**：SSH密钥对名称列表，允许设置多个密钥对实现同时对SSH实例的访问。 **取值范围**：不涉及。
    * service  **参数解释**：访问Notebook的途径。 **取值范围**：枚举类型，取值如下： - SSH：可以通过SSH协议远程连接Notebook。 - NOTEBOOK：可以通过Jupyter方式接入Notebook。（创建接口不返回） - CODE_SERVER：可以通过Code-Server方式接入Notebook。（创建接口不返回）
    * uri  **参数解释**：实例私有IP地址。 **取值范围**：不涉及。
    * version  **参数解释**：返回Jupyter或Code-Server使用的版本号 **取值范围**：不涉及。
    * extensions  **参数解释**：通过应用专属URL直接打开应用进入远程开发模式 **取值范围**：不涉及。
    * allowedAccessIps  **参数解释**：允许通过SSH协议访问Notebook的公网IP地址白名单列表，默认都可以访问。当配置指定IP后，则仅允许IP所在的客户端实现对Notebook的访问。 **取值范围**：不涉及。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'devService' => 'string',
            'keyPairNames' => 'string[]',
            'service' => 'string',
            'uri' => 'string',
            'version' => 'string',
            'extensions' => 'map[string,string]',
            'allowedAccessIps' => 'string[]'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * devService  **参数解释**：访问Notebook的途径。 **取值范围**：枚举类型，取值如下： - NOTEBOOK：可以通过https协议访问Notebook。 - SSH：可以通过SSH协议远程连接Notebook。
    * keyPairNames  **参数解释**：SSH密钥对名称列表，允许设置多个密钥对实现同时对SSH实例的访问。 **取值范围**：不涉及。
    * service  **参数解释**：访问Notebook的途径。 **取值范围**：枚举类型，取值如下： - SSH：可以通过SSH协议远程连接Notebook。 - NOTEBOOK：可以通过Jupyter方式接入Notebook。（创建接口不返回） - CODE_SERVER：可以通过Code-Server方式接入Notebook。（创建接口不返回）
    * uri  **参数解释**：实例私有IP地址。 **取值范围**：不涉及。
    * version  **参数解释**：返回Jupyter或Code-Server使用的版本号 **取值范围**：不涉及。
    * extensions  **参数解释**：通过应用专属URL直接打开应用进入远程开发模式 **取值范围**：不涉及。
    * allowedAccessIps  **参数解释**：允许通过SSH协议访问Notebook的公网IP地址白名单列表，默认都可以访问。当配置指定IP后，则仅允许IP所在的客户端实现对Notebook的访问。 **取值范围**：不涉及。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'devService' => null,
        'keyPairNames' => null,
        'service' => null,
        'uri' => null,
        'version' => null,
        'extensions' => null,
        'allowedAccessIps' => null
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
    * devService  **参数解释**：访问Notebook的途径。 **取值范围**：枚举类型，取值如下： - NOTEBOOK：可以通过https协议访问Notebook。 - SSH：可以通过SSH协议远程连接Notebook。
    * keyPairNames  **参数解释**：SSH密钥对名称列表，允许设置多个密钥对实现同时对SSH实例的访问。 **取值范围**：不涉及。
    * service  **参数解释**：访问Notebook的途径。 **取值范围**：枚举类型，取值如下： - SSH：可以通过SSH协议远程连接Notebook。 - NOTEBOOK：可以通过Jupyter方式接入Notebook。（创建接口不返回） - CODE_SERVER：可以通过Code-Server方式接入Notebook。（创建接口不返回）
    * uri  **参数解释**：实例私有IP地址。 **取值范围**：不涉及。
    * version  **参数解释**：返回Jupyter或Code-Server使用的版本号 **取值范围**：不涉及。
    * extensions  **参数解释**：通过应用专属URL直接打开应用进入远程开发模式 **取值范围**：不涉及。
    * allowedAccessIps  **参数解释**：允许通过SSH协议访问Notebook的公网IP地址白名单列表，默认都可以访问。当配置指定IP后，则仅允许IP所在的客户端实现对Notebook的访问。 **取值范围**：不涉及。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'devService' => 'dev_service',
            'keyPairNames' => 'key_pair_names',
            'service' => 'service',
            'uri' => 'uri',
            'version' => 'version',
            'extensions' => 'extensions',
            'allowedAccessIps' => 'allowed_access_ips'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * devService  **参数解释**：访问Notebook的途径。 **取值范围**：枚举类型，取值如下： - NOTEBOOK：可以通过https协议访问Notebook。 - SSH：可以通过SSH协议远程连接Notebook。
    * keyPairNames  **参数解释**：SSH密钥对名称列表，允许设置多个密钥对实现同时对SSH实例的访问。 **取值范围**：不涉及。
    * service  **参数解释**：访问Notebook的途径。 **取值范围**：枚举类型，取值如下： - SSH：可以通过SSH协议远程连接Notebook。 - NOTEBOOK：可以通过Jupyter方式接入Notebook。（创建接口不返回） - CODE_SERVER：可以通过Code-Server方式接入Notebook。（创建接口不返回）
    * uri  **参数解释**：实例私有IP地址。 **取值范围**：不涉及。
    * version  **参数解释**：返回Jupyter或Code-Server使用的版本号 **取值范围**：不涉及。
    * extensions  **参数解释**：通过应用专属URL直接打开应用进入远程开发模式 **取值范围**：不涉及。
    * allowedAccessIps  **参数解释**：允许通过SSH协议访问Notebook的公网IP地址白名单列表，默认都可以访问。当配置指定IP后，则仅允许IP所在的客户端实现对Notebook的访问。 **取值范围**：不涉及。
    *
    * @var string[]
    */
    protected static $setters = [
            'devService' => 'setDevService',
            'keyPairNames' => 'setKeyPairNames',
            'service' => 'setService',
            'uri' => 'setUri',
            'version' => 'setVersion',
            'extensions' => 'setExtensions',
            'allowedAccessIps' => 'setAllowedAccessIps'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * devService  **参数解释**：访问Notebook的途径。 **取值范围**：枚举类型，取值如下： - NOTEBOOK：可以通过https协议访问Notebook。 - SSH：可以通过SSH协议远程连接Notebook。
    * keyPairNames  **参数解释**：SSH密钥对名称列表，允许设置多个密钥对实现同时对SSH实例的访问。 **取值范围**：不涉及。
    * service  **参数解释**：访问Notebook的途径。 **取值范围**：枚举类型，取值如下： - SSH：可以通过SSH协议远程连接Notebook。 - NOTEBOOK：可以通过Jupyter方式接入Notebook。（创建接口不返回） - CODE_SERVER：可以通过Code-Server方式接入Notebook。（创建接口不返回）
    * uri  **参数解释**：实例私有IP地址。 **取值范围**：不涉及。
    * version  **参数解释**：返回Jupyter或Code-Server使用的版本号 **取值范围**：不涉及。
    * extensions  **参数解释**：通过应用专属URL直接打开应用进入远程开发模式 **取值范围**：不涉及。
    * allowedAccessIps  **参数解释**：允许通过SSH协议访问Notebook的公网IP地址白名单列表，默认都可以访问。当配置指定IP后，则仅允许IP所在的客户端实现对Notebook的访问。 **取值范围**：不涉及。
    *
    * @var string[]
    */
    protected static $getters = [
            'devService' => 'getDevService',
            'keyPairNames' => 'getKeyPairNames',
            'service' => 'getService',
            'uri' => 'getUri',
            'version' => 'getVersion',
            'extensions' => 'getExtensions',
            'allowedAccessIps' => 'getAllowedAccessIps'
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
    const SERVICE_NOTEBOOK = 'NOTEBOOK';
    const SERVICE_SSH = 'SSH';
    const SERVICE_CODE_SERVER = 'CODE_SERVER';
    

    /**
    * Gets allowable values of the enum
    *
    * @return string[]
    */
    public function getServiceAllowableValues()
    {
        return [
            self::SERVICE_NOTEBOOK,
            self::SERVICE_SSH,
            self::SERVICE_CODE_SERVER,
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
        $this->container['devService'] = isset($data['devService']) ? $data['devService'] : null;
        $this->container['keyPairNames'] = isset($data['keyPairNames']) ? $data['keyPairNames'] : null;
        $this->container['service'] = isset($data['service']) ? $data['service'] : null;
        $this->container['uri'] = isset($data['uri']) ? $data['uri'] : null;
        $this->container['version'] = isset($data['version']) ? $data['version'] : null;
        $this->container['extensions'] = isset($data['extensions']) ? $data['extensions'] : null;
        $this->container['allowedAccessIps'] = isset($data['allowedAccessIps']) ? $data['allowedAccessIps'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
            $allowedValues = $this->getServiceAllowableValues();
                if (!is_null($this->container['service']) && !in_array($this->container['service'], $allowedValues, true)) {
                $invalidProperties[] = sprintf(
                "invalid value for 'service', must be one of '%s'",
                implode("', '", $allowedValues)
                );
            }

            if (!is_null($this->container['uri']) && (mb_strlen($this->container['uri']) > 256)) {
                $invalidProperties[] = "invalid value for 'uri', the character length must be smaller than or equal to 256.";
            }
            if (!is_null($this->container['uri']) && (mb_strlen($this->container['uri']) < 0)) {
                $invalidProperties[] = "invalid value for 'uri', the character length must be bigger than or equal to 0.";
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
    * Gets devService
    *  **参数解释**：访问Notebook的途径。 **取值范围**：枚举类型，取值如下： - NOTEBOOK：可以通过https协议访问Notebook。 - SSH：可以通过SSH协议远程连接Notebook。
    *
    * @return string|null
    */
    public function getDevService()
    {
        return $this->container['devService'];
    }

    /**
    * Sets devService
    *
    * @param string|null $devService **参数解释**：访问Notebook的途径。 **取值范围**：枚举类型，取值如下： - NOTEBOOK：可以通过https协议访问Notebook。 - SSH：可以通过SSH协议远程连接Notebook。
    *
    * @return $this
    */
    public function setDevService($devService)
    {
        $this->container['devService'] = $devService;
        return $this;
    }

    /**
    * Gets keyPairNames
    *  **参数解释**：SSH密钥对名称列表，允许设置多个密钥对实现同时对SSH实例的访问。 **取值范围**：不涉及。
    *
    * @return string[]|null
    */
    public function getKeyPairNames()
    {
        return $this->container['keyPairNames'];
    }

    /**
    * Sets keyPairNames
    *
    * @param string[]|null $keyPairNames **参数解释**：SSH密钥对名称列表，允许设置多个密钥对实现同时对SSH实例的访问。 **取值范围**：不涉及。
    *
    * @return $this
    */
    public function setKeyPairNames($keyPairNames)
    {
        $this->container['keyPairNames'] = $keyPairNames;
        return $this;
    }

    /**
    * Gets service
    *  **参数解释**：访问Notebook的途径。 **取值范围**：枚举类型，取值如下： - SSH：可以通过SSH协议远程连接Notebook。 - NOTEBOOK：可以通过Jupyter方式接入Notebook。（创建接口不返回） - CODE_SERVER：可以通过Code-Server方式接入Notebook。（创建接口不返回）
    *
    * @return string|null
    */
    public function getService()
    {
        return $this->container['service'];
    }

    /**
    * Sets service
    *
    * @param string|null $service **参数解释**：访问Notebook的途径。 **取值范围**：枚举类型，取值如下： - SSH：可以通过SSH协议远程连接Notebook。 - NOTEBOOK：可以通过Jupyter方式接入Notebook。（创建接口不返回） - CODE_SERVER：可以通过Code-Server方式接入Notebook。（创建接口不返回）
    *
    * @return $this
    */
    public function setService($service)
    {
        $this->container['service'] = $service;
        return $this;
    }

    /**
    * Gets uri
    *  **参数解释**：实例私有IP地址。 **取值范围**：不涉及。
    *
    * @return string|null
    */
    public function getUri()
    {
        return $this->container['uri'];
    }

    /**
    * Sets uri
    *
    * @param string|null $uri **参数解释**：实例私有IP地址。 **取值范围**：不涉及。
    *
    * @return $this
    */
    public function setUri($uri)
    {
        $this->container['uri'] = $uri;
        return $this;
    }

    /**
    * Gets version
    *  **参数解释**：返回Jupyter或Code-Server使用的版本号 **取值范围**：不涉及。
    *
    * @return string|null
    */
    public function getVersion()
    {
        return $this->container['version'];
    }

    /**
    * Sets version
    *
    * @param string|null $version **参数解释**：返回Jupyter或Code-Server使用的版本号 **取值范围**：不涉及。
    *
    * @return $this
    */
    public function setVersion($version)
    {
        $this->container['version'] = $version;
        return $this;
    }

    /**
    * Gets extensions
    *  **参数解释**：通过应用专属URL直接打开应用进入远程开发模式 **取值范围**：不涉及。
    *
    * @return map[string,string]|null
    */
    public function getExtensions()
    {
        return $this->container['extensions'];
    }

    /**
    * Sets extensions
    *
    * @param map[string,string]|null $extensions **参数解释**：通过应用专属URL直接打开应用进入远程开发模式 **取值范围**：不涉及。
    *
    * @return $this
    */
    public function setExtensions($extensions)
    {
        $this->container['extensions'] = $extensions;
        return $this;
    }

    /**
    * Gets allowedAccessIps
    *  **参数解释**：允许通过SSH协议访问Notebook的公网IP地址白名单列表，默认都可以访问。当配置指定IP后，则仅允许IP所在的客户端实现对Notebook的访问。 **取值范围**：不涉及。
    *
    * @return string[]|null
    */
    public function getAllowedAccessIps()
    {
        return $this->container['allowedAccessIps'];
    }

    /**
    * Sets allowedAccessIps
    *
    * @param string[]|null $allowedAccessIps **参数解释**：允许通过SSH协议访问Notebook的公网IP地址白名单列表，默认都可以访问。当配置指定IP后，则仅允许IP所在的客户端实现对Notebook的访问。 **取值范围**：不涉及。
    *
    * @return $this
    */
    public function setAllowedAccessIps($allowedAccessIps)
    {
        $this->container['allowedAccessIps'] = $allowedAccessIps;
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

