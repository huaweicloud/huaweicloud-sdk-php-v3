<?php

namespace HuaweiCloud\SDK\ModelArts\V1\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class PortConfig implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'PortConfig';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * port  **参数解释：** 端口号。 **取值范围：** [1, 65535]。
    * protocol  **参数解释：** 端口协议。 **取值范围：** - HTTP：HTTP协议。 - HTTPS：HTTPS协议。 - WS：WebSocket协议。 - WSS：WebSocket Secure协议。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'port' => 'int',
            'protocol' => 'string'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * port  **参数解释：** 端口号。 **取值范围：** [1, 65535]。
    * protocol  **参数解释：** 端口协议。 **取值范围：** - HTTP：HTTP协议。 - HTTPS：HTTPS协议。 - WS：WebSocket协议。 - WSS：WebSocket Secure协议。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'port' => 'int32',
        'protocol' => null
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
    * port  **参数解释：** 端口号。 **取值范围：** [1, 65535]。
    * protocol  **参数解释：** 端口协议。 **取值范围：** - HTTP：HTTP协议。 - HTTPS：HTTPS协议。 - WS：WebSocket协议。 - WSS：WebSocket Secure协议。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'port' => 'port',
            'protocol' => 'protocol'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * port  **参数解释：** 端口号。 **取值范围：** [1, 65535]。
    * protocol  **参数解释：** 端口协议。 **取值范围：** - HTTP：HTTP协议。 - HTTPS：HTTPS协议。 - WS：WebSocket协议。 - WSS：WebSocket Secure协议。
    *
    * @var string[]
    */
    protected static $setters = [
            'port' => 'setPort',
            'protocol' => 'setProtocol'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * port  **参数解释：** 端口号。 **取值范围：** [1, 65535]。
    * protocol  **参数解释：** 端口协议。 **取值范围：** - HTTP：HTTP协议。 - HTTPS：HTTPS协议。 - WS：WebSocket协议。 - WSS：WebSocket Secure协议。
    *
    * @var string[]
    */
    protected static $getters = [
            'port' => 'getPort',
            'protocol' => 'getProtocol'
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
        $this->container['port'] = isset($data['port']) ? $data['port'] : null;
        $this->container['protocol'] = isset($data['protocol']) ? $data['protocol'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
        if ($this->container['port'] === null) {
            $invalidProperties[] = "'port' can't be null";
        }
        if ($this->container['protocol'] === null) {
            $invalidProperties[] = "'protocol' can't be null";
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
    * Gets port
    *  **参数解释：** 端口号。 **取值范围：** [1, 65535]。
    *
    * @return int
    */
    public function getPort()
    {
        return $this->container['port'];
    }

    /**
    * Sets port
    *
    * @param int $port **参数解释：** 端口号。 **取值范围：** [1, 65535]。
    *
    * @return $this
    */
    public function setPort($port)
    {
        $this->container['port'] = $port;
        return $this;
    }

    /**
    * Gets protocol
    *  **参数解释：** 端口协议。 **取值范围：** - HTTP：HTTP协议。 - HTTPS：HTTPS协议。 - WS：WebSocket协议。 - WSS：WebSocket Secure协议。
    *
    * @return string
    */
    public function getProtocol()
    {
        return $this->container['protocol'];
    }

    /**
    * Sets protocol
    *
    * @param string $protocol **参数解释：** 端口协议。 **取值范围：** - HTTP：HTTP协议。 - HTTPS：HTTPS协议。 - WS：WebSocket协议。 - WSS：WebSocket Secure协议。
    *
    * @return $this
    */
    public function setProtocol($protocol)
    {
        $this->container['protocol'] = $protocol;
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

