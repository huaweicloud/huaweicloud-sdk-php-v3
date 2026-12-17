<?php

namespace HuaweiCloud\SDK\Dns\V2\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class DisassociateEndpointIpaddressRequest implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'DisassociateEndpointIpaddressRequest';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * endpointId  **参数解释：** 终端节点ID。 获取方式：通过查询终端节点列表（ListEndpoints）接口获取。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    * ipaddressId  **参数解释：** IP地址ID。 获取方式：通过查询终端节点IP地址列表接口获取。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'endpointId' => 'string',
            'ipaddressId' => 'string'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * endpointId  **参数解释：** 终端节点ID。 获取方式：通过查询终端节点列表（ListEndpoints）接口获取。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    * ipaddressId  **参数解释：** IP地址ID。 获取方式：通过查询终端节点IP地址列表接口获取。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'endpointId' => null,
        'ipaddressId' => null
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
    * endpointId  **参数解释：** 终端节点ID。 获取方式：通过查询终端节点列表（ListEndpoints）接口获取。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    * ipaddressId  **参数解释：** IP地址ID。 获取方式：通过查询终端节点IP地址列表接口获取。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'endpointId' => 'endpoint_id',
            'ipaddressId' => 'ipaddress_id'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * endpointId  **参数解释：** 终端节点ID。 获取方式：通过查询终端节点列表（ListEndpoints）接口获取。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    * ipaddressId  **参数解释：** IP地址ID。 获取方式：通过查询终端节点IP地址列表接口获取。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    *
    * @var string[]
    */
    protected static $setters = [
            'endpointId' => 'setEndpointId',
            'ipaddressId' => 'setIpaddressId'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * endpointId  **参数解释：** 终端节点ID。 获取方式：通过查询终端节点列表（ListEndpoints）接口获取。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    * ipaddressId  **参数解释：** IP地址ID。 获取方式：通过查询终端节点IP地址列表接口获取。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    *
    * @var string[]
    */
    protected static $getters = [
            'endpointId' => 'getEndpointId',
            'ipaddressId' => 'getIpaddressId'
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
        $this->container['endpointId'] = isset($data['endpointId']) ? $data['endpointId'] : null;
        $this->container['ipaddressId'] = isset($data['ipaddressId']) ? $data['ipaddressId'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
        if ($this->container['endpointId'] === null) {
            $invalidProperties[] = "'endpointId' can't be null";
        }
            if (!preg_match("/[0-9a-fA-F]{32}/", $this->container['endpointId'])) {
                $invalidProperties[] = "invalid value for 'endpointId', must be conform to the pattern /[0-9a-fA-F]{32}/.";
            }
        if ($this->container['ipaddressId'] === null) {
            $invalidProperties[] = "'ipaddressId' can't be null";
        }
            if (!preg_match("/[0-9a-fA-F]{32}/", $this->container['ipaddressId'])) {
                $invalidProperties[] = "invalid value for 'ipaddressId', must be conform to the pattern /[0-9a-fA-F]{32}/.";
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
    * Gets endpointId
    *  **参数解释：** 终端节点ID。 获取方式：通过查询终端节点列表（ListEndpoints）接口获取。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    *
    * @return string
    */
    public function getEndpointId()
    {
        return $this->container['endpointId'];
    }

    /**
    * Sets endpointId
    *
    * @param string $endpointId **参数解释：** 终端节点ID。 获取方式：通过查询终端节点列表（ListEndpoints）接口获取。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    *
    * @return $this
    */
    public function setEndpointId($endpointId)
    {
        $this->container['endpointId'] = $endpointId;
        return $this;
    }

    /**
    * Gets ipaddressId
    *  **参数解释：** IP地址ID。 获取方式：通过查询终端节点IP地址列表接口获取。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    *
    * @return string
    */
    public function getIpaddressId()
    {
        return $this->container['ipaddressId'];
    }

    /**
    * Sets ipaddressId
    *
    * @param string $ipaddressId **参数解释：** IP地址ID。 获取方式：通过查询终端节点IP地址列表接口获取。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    *
    * @return $this
    */
    public function setIpaddressId($ipaddressId)
    {
        $this->container['ipaddressId'] = $ipaddressId;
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

