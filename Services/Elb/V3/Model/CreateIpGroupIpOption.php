<?php

namespace HuaweiCloud\SDK\Elb\V3\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class CreateIpGroupIpOption implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'CreateIpGroupIpOption';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * ip  **参数解释**： IP地址组中的IP信息。  **约束限制**： 不涉及  **取值范围**： 支持IPv4和IPv6地址类型，格式为单个IP地址、IP地址段或连续IP地址范围，IP地址范围格式为ip-ip，例如192.168.1.2-192.168.2.253或者2001:0DB8:02de::0e12-2001:0DB8:02de::0e13，终止IP需要大于起始IP。  **默认取值**： 不涉及  [不支持IPv6，请勿设置为IPv6地址。](tag:dt)
    * description  **参数解释**： 备注信息。  **约束限制**： 不涉及  **取值范围**： 长度为0-255个字符。  **默认取值**： 不涉及
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'ip' => 'string',
            'description' => 'string'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * ip  **参数解释**： IP地址组中的IP信息。  **约束限制**： 不涉及  **取值范围**： 支持IPv4和IPv6地址类型，格式为单个IP地址、IP地址段或连续IP地址范围，IP地址范围格式为ip-ip，例如192.168.1.2-192.168.2.253或者2001:0DB8:02de::0e12-2001:0DB8:02de::0e13，终止IP需要大于起始IP。  **默认取值**： 不涉及  [不支持IPv6，请勿设置为IPv6地址。](tag:dt)
    * description  **参数解释**： 备注信息。  **约束限制**： 不涉及  **取值范围**： 长度为0-255个字符。  **默认取值**： 不涉及
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'ip' => null,
        'description' => null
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
    * ip  **参数解释**： IP地址组中的IP信息。  **约束限制**： 不涉及  **取值范围**： 支持IPv4和IPv6地址类型，格式为单个IP地址、IP地址段或连续IP地址范围，IP地址范围格式为ip-ip，例如192.168.1.2-192.168.2.253或者2001:0DB8:02de::0e12-2001:0DB8:02de::0e13，终止IP需要大于起始IP。  **默认取值**： 不涉及  [不支持IPv6，请勿设置为IPv6地址。](tag:dt)
    * description  **参数解释**： 备注信息。  **约束限制**： 不涉及  **取值范围**： 长度为0-255个字符。  **默认取值**： 不涉及
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'ip' => 'ip',
            'description' => 'description'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * ip  **参数解释**： IP地址组中的IP信息。  **约束限制**： 不涉及  **取值范围**： 支持IPv4和IPv6地址类型，格式为单个IP地址、IP地址段或连续IP地址范围，IP地址范围格式为ip-ip，例如192.168.1.2-192.168.2.253或者2001:0DB8:02de::0e12-2001:0DB8:02de::0e13，终止IP需要大于起始IP。  **默认取值**： 不涉及  [不支持IPv6，请勿设置为IPv6地址。](tag:dt)
    * description  **参数解释**： 备注信息。  **约束限制**： 不涉及  **取值范围**： 长度为0-255个字符。  **默认取值**： 不涉及
    *
    * @var string[]
    */
    protected static $setters = [
            'ip' => 'setIp',
            'description' => 'setDescription'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * ip  **参数解释**： IP地址组中的IP信息。  **约束限制**： 不涉及  **取值范围**： 支持IPv4和IPv6地址类型，格式为单个IP地址、IP地址段或连续IP地址范围，IP地址范围格式为ip-ip，例如192.168.1.2-192.168.2.253或者2001:0DB8:02de::0e12-2001:0DB8:02de::0e13，终止IP需要大于起始IP。  **默认取值**： 不涉及  [不支持IPv6，请勿设置为IPv6地址。](tag:dt)
    * description  **参数解释**： 备注信息。  **约束限制**： 不涉及  **取值范围**： 长度为0-255个字符。  **默认取值**： 不涉及
    *
    * @var string[]
    */
    protected static $getters = [
            'ip' => 'getIp',
            'description' => 'getDescription'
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
        $this->container['ip'] = isset($data['ip']) ? $data['ip'] : null;
        $this->container['description'] = isset($data['description']) ? $data['description'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
        if ($this->container['ip'] === null) {
            $invalidProperties[] = "'ip' can't be null";
        }
            if (!is_null($this->container['description']) && (mb_strlen($this->container['description']) > 255)) {
                $invalidProperties[] = "invalid value for 'description', the character length must be smaller than or equal to 255.";
            }
            if (!is_null($this->container['description']) && (mb_strlen($this->container['description']) < 0)) {
                $invalidProperties[] = "invalid value for 'description', the character length must be bigger than or equal to 0.";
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
    * Gets ip
    *  **参数解释**： IP地址组中的IP信息。  **约束限制**： 不涉及  **取值范围**： 支持IPv4和IPv6地址类型，格式为单个IP地址、IP地址段或连续IP地址范围，IP地址范围格式为ip-ip，例如192.168.1.2-192.168.2.253或者2001:0DB8:02de::0e12-2001:0DB8:02de::0e13，终止IP需要大于起始IP。  **默认取值**： 不涉及  [不支持IPv6，请勿设置为IPv6地址。](tag:dt)
    *
    * @return string
    */
    public function getIp()
    {
        return $this->container['ip'];
    }

    /**
    * Sets ip
    *
    * @param string $ip **参数解释**： IP地址组中的IP信息。  **约束限制**： 不涉及  **取值范围**： 支持IPv4和IPv6地址类型，格式为单个IP地址、IP地址段或连续IP地址范围，IP地址范围格式为ip-ip，例如192.168.1.2-192.168.2.253或者2001:0DB8:02de::0e12-2001:0DB8:02de::0e13，终止IP需要大于起始IP。  **默认取值**： 不涉及  [不支持IPv6，请勿设置为IPv6地址。](tag:dt)
    *
    * @return $this
    */
    public function setIp($ip)
    {
        $this->container['ip'] = $ip;
        return $this;
    }

    /**
    * Gets description
    *  **参数解释**： 备注信息。  **约束限制**： 不涉及  **取值范围**： 长度为0-255个字符。  **默认取值**： 不涉及
    *
    * @return string|null
    */
    public function getDescription()
    {
        return $this->container['description'];
    }

    /**
    * Sets description
    *
    * @param string|null $description **参数解释**： 备注信息。  **约束限制**： 不涉及  **取值范围**： 长度为0-255个字符。  **默认取值**： 不涉及
    *
    * @return $this
    */
    public function setDescription($description)
    {
        $this->container['description'] = $description;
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

