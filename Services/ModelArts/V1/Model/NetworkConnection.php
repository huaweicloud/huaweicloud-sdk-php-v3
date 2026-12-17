<?php

namespace HuaweiCloud\SDK\ModelArts\V1\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class NetworkConnection implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'NetworkConnection';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * peerConnectionList  **参数解释**：Peer方式打通网络列表。
    * sfsTurboConnectionList  **参数解释**：挂载网卡方式打通sfsturbo列表。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'peerConnectionList' => '\HuaweiCloud\SDK\ModelArts\V1\Model\PeerConnectionItem[]',
            'sfsTurboConnectionList' => '\HuaweiCloud\SDK\ModelArts\V1\Model\SfsTurboConnectionItem[]'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * peerConnectionList  **参数解释**：Peer方式打通网络列表。
    * sfsTurboConnectionList  **参数解释**：挂载网卡方式打通sfsturbo列表。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'peerConnectionList' => null,
        'sfsTurboConnectionList' => null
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
    * peerConnectionList  **参数解释**：Peer方式打通网络列表。
    * sfsTurboConnectionList  **参数解释**：挂载网卡方式打通sfsturbo列表。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'peerConnectionList' => 'peerConnectionList',
            'sfsTurboConnectionList' => 'sfsTurboConnectionList'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * peerConnectionList  **参数解释**：Peer方式打通网络列表。
    * sfsTurboConnectionList  **参数解释**：挂载网卡方式打通sfsturbo列表。
    *
    * @var string[]
    */
    protected static $setters = [
            'peerConnectionList' => 'setPeerConnectionList',
            'sfsTurboConnectionList' => 'setSfsTurboConnectionList'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * peerConnectionList  **参数解释**：Peer方式打通网络列表。
    * sfsTurboConnectionList  **参数解释**：挂载网卡方式打通sfsturbo列表。
    *
    * @var string[]
    */
    protected static $getters = [
            'peerConnectionList' => 'getPeerConnectionList',
            'sfsTurboConnectionList' => 'getSfsTurboConnectionList'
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
        $this->container['peerConnectionList'] = isset($data['peerConnectionList']) ? $data['peerConnectionList'] : null;
        $this->container['sfsTurboConnectionList'] = isset($data['sfsTurboConnectionList']) ? $data['sfsTurboConnectionList'] : null;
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
    * Gets peerConnectionList
    *  **参数解释**：Peer方式打通网络列表。
    *
    * @return \HuaweiCloud\SDK\ModelArts\V1\Model\PeerConnectionItem[]|null
    */
    public function getPeerConnectionList()
    {
        return $this->container['peerConnectionList'];
    }

    /**
    * Sets peerConnectionList
    *
    * @param \HuaweiCloud\SDK\ModelArts\V1\Model\PeerConnectionItem[]|null $peerConnectionList **参数解释**：Peer方式打通网络列表。
    *
    * @return $this
    */
    public function setPeerConnectionList($peerConnectionList)
    {
        $this->container['peerConnectionList'] = $peerConnectionList;
        return $this;
    }

    /**
    * Gets sfsTurboConnectionList
    *  **参数解释**：挂载网卡方式打通sfsturbo列表。
    *
    * @return \HuaweiCloud\SDK\ModelArts\V1\Model\SfsTurboConnectionItem[]|null
    */
    public function getSfsTurboConnectionList()
    {
        return $this->container['sfsTurboConnectionList'];
    }

    /**
    * Sets sfsTurboConnectionList
    *
    * @param \HuaweiCloud\SDK\ModelArts\V1\Model\SfsTurboConnectionItem[]|null $sfsTurboConnectionList **参数解释**：挂载网卡方式打通sfsturbo列表。
    *
    * @return $this
    */
    public function setSfsTurboConnectionList($sfsTurboConnectionList)
    {
        $this->container['sfsTurboConnectionList'] = $sfsTurboConnectionList;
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

