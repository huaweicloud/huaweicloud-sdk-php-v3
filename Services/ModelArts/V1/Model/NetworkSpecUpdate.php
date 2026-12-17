<?php

namespace HuaweiCloud\SDK\ModelArts\V1\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class NetworkSpecUpdate implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'NetworkSpecUpdate';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * ipv6enable  **参数解释**：是否启用ipv6，一旦开启，将不能关闭。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    * extendCidrs  **参数解释**：扩展网段列表，更新时支持新增或删除扩展网段；删除的扩展网段下不能仍有子网使用。 **约束限制**：最多5个；仅支持IPv4；掩码范围为3~28；新增的扩展网段不能与主网段、预留网段、其他扩展网段以及已打通的对端VPC网段重叠。 **取值范围**：不涉及。 **默认取值**：不涉及。
    * subnets  **参数解释**：子网列表，更新时支持新增或删除子网；删除的子网需未被资源池或其他网络资源使用，且无业务端口占用。 **约束限制**：子网名称不能重复；子网cidr一旦创建不可修改，新增子网的cidr必须包含在网络cidr或某个扩展网段内，且子网间cidr不能重叠；至少包含一个普通子网。 **取值范围**：不涉及。 **默认取值**：不涉及。
    * expressGateway  expressGateway
    * connection  connection
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'ipv6enable' => 'bool',
            'extendCidrs' => 'string[]',
            'subnets' => '\HuaweiCloud\SDK\ModelArts\V1\Model\Subnet[]',
            'expressGateway' => '\HuaweiCloud\SDK\ModelArts\V1\Model\ExpressGateway',
            'connection' => '\HuaweiCloud\SDK\ModelArts\V1\Model\NetworkConnection'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * ipv6enable  **参数解释**：是否启用ipv6，一旦开启，将不能关闭。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    * extendCidrs  **参数解释**：扩展网段列表，更新时支持新增或删除扩展网段；删除的扩展网段下不能仍有子网使用。 **约束限制**：最多5个；仅支持IPv4；掩码范围为3~28；新增的扩展网段不能与主网段、预留网段、其他扩展网段以及已打通的对端VPC网段重叠。 **取值范围**：不涉及。 **默认取值**：不涉及。
    * subnets  **参数解释**：子网列表，更新时支持新增或删除子网；删除的子网需未被资源池或其他网络资源使用，且无业务端口占用。 **约束限制**：子网名称不能重复；子网cidr一旦创建不可修改，新增子网的cidr必须包含在网络cidr或某个扩展网段内，且子网间cidr不能重叠；至少包含一个普通子网。 **取值范围**：不涉及。 **默认取值**：不涉及。
    * expressGateway  expressGateway
    * connection  connection
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'ipv6enable' => null,
        'extendCidrs' => null,
        'subnets' => null,
        'expressGateway' => null,
        'connection' => null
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
    * ipv6enable  **参数解释**：是否启用ipv6，一旦开启，将不能关闭。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    * extendCidrs  **参数解释**：扩展网段列表，更新时支持新增或删除扩展网段；删除的扩展网段下不能仍有子网使用。 **约束限制**：最多5个；仅支持IPv4；掩码范围为3~28；新增的扩展网段不能与主网段、预留网段、其他扩展网段以及已打通的对端VPC网段重叠。 **取值范围**：不涉及。 **默认取值**：不涉及。
    * subnets  **参数解释**：子网列表，更新时支持新增或删除子网；删除的子网需未被资源池或其他网络资源使用，且无业务端口占用。 **约束限制**：子网名称不能重复；子网cidr一旦创建不可修改，新增子网的cidr必须包含在网络cidr或某个扩展网段内，且子网间cidr不能重叠；至少包含一个普通子网。 **取值范围**：不涉及。 **默认取值**：不涉及。
    * expressGateway  expressGateway
    * connection  connection
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'ipv6enable' => 'ipv6enable',
            'extendCidrs' => 'extendCidrs',
            'subnets' => 'subnets',
            'expressGateway' => 'expressGateway',
            'connection' => 'connection'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * ipv6enable  **参数解释**：是否启用ipv6，一旦开启，将不能关闭。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    * extendCidrs  **参数解释**：扩展网段列表，更新时支持新增或删除扩展网段；删除的扩展网段下不能仍有子网使用。 **约束限制**：最多5个；仅支持IPv4；掩码范围为3~28；新增的扩展网段不能与主网段、预留网段、其他扩展网段以及已打通的对端VPC网段重叠。 **取值范围**：不涉及。 **默认取值**：不涉及。
    * subnets  **参数解释**：子网列表，更新时支持新增或删除子网；删除的子网需未被资源池或其他网络资源使用，且无业务端口占用。 **约束限制**：子网名称不能重复；子网cidr一旦创建不可修改，新增子网的cidr必须包含在网络cidr或某个扩展网段内，且子网间cidr不能重叠；至少包含一个普通子网。 **取值范围**：不涉及。 **默认取值**：不涉及。
    * expressGateway  expressGateway
    * connection  connection
    *
    * @var string[]
    */
    protected static $setters = [
            'ipv6enable' => 'setIpv6enable',
            'extendCidrs' => 'setExtendCidrs',
            'subnets' => 'setSubnets',
            'expressGateway' => 'setExpressGateway',
            'connection' => 'setConnection'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * ipv6enable  **参数解释**：是否启用ipv6，一旦开启，将不能关闭。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    * extendCidrs  **参数解释**：扩展网段列表，更新时支持新增或删除扩展网段；删除的扩展网段下不能仍有子网使用。 **约束限制**：最多5个；仅支持IPv4；掩码范围为3~28；新增的扩展网段不能与主网段、预留网段、其他扩展网段以及已打通的对端VPC网段重叠。 **取值范围**：不涉及。 **默认取值**：不涉及。
    * subnets  **参数解释**：子网列表，更新时支持新增或删除子网；删除的子网需未被资源池或其他网络资源使用，且无业务端口占用。 **约束限制**：子网名称不能重复；子网cidr一旦创建不可修改，新增子网的cidr必须包含在网络cidr或某个扩展网段内，且子网间cidr不能重叠；至少包含一个普通子网。 **取值范围**：不涉及。 **默认取值**：不涉及。
    * expressGateway  expressGateway
    * connection  connection
    *
    * @var string[]
    */
    protected static $getters = [
            'ipv6enable' => 'getIpv6enable',
            'extendCidrs' => 'getExtendCidrs',
            'subnets' => 'getSubnets',
            'expressGateway' => 'getExpressGateway',
            'connection' => 'getConnection'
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
        $this->container['ipv6enable'] = isset($data['ipv6enable']) ? $data['ipv6enable'] : null;
        $this->container['extendCidrs'] = isset($data['extendCidrs']) ? $data['extendCidrs'] : null;
        $this->container['subnets'] = isset($data['subnets']) ? $data['subnets'] : null;
        $this->container['expressGateway'] = isset($data['expressGateway']) ? $data['expressGateway'] : null;
        $this->container['connection'] = isset($data['connection']) ? $data['connection'] : null;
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
    * Gets ipv6enable
    *  **参数解释**：是否启用ipv6，一旦开启，将不能关闭。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    *
    * @return bool|null
    */
    public function getIpv6enable()
    {
        return $this->container['ipv6enable'];
    }

    /**
    * Sets ipv6enable
    *
    * @param bool|null $ipv6enable **参数解释**：是否启用ipv6，一旦开启，将不能关闭。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setIpv6enable($ipv6enable)
    {
        $this->container['ipv6enable'] = $ipv6enable;
        return $this;
    }

    /**
    * Gets extendCidrs
    *  **参数解释**：扩展网段列表，更新时支持新增或删除扩展网段；删除的扩展网段下不能仍有子网使用。 **约束限制**：最多5个；仅支持IPv4；掩码范围为3~28；新增的扩展网段不能与主网段、预留网段、其他扩展网段以及已打通的对端VPC网段重叠。 **取值范围**：不涉及。 **默认取值**：不涉及。
    *
    * @return string[]|null
    */
    public function getExtendCidrs()
    {
        return $this->container['extendCidrs'];
    }

    /**
    * Sets extendCidrs
    *
    * @param string[]|null $extendCidrs **参数解释**：扩展网段列表，更新时支持新增或删除扩展网段；删除的扩展网段下不能仍有子网使用。 **约束限制**：最多5个；仅支持IPv4；掩码范围为3~28；新增的扩展网段不能与主网段、预留网段、其他扩展网段以及已打通的对端VPC网段重叠。 **取值范围**：不涉及。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setExtendCidrs($extendCidrs)
    {
        $this->container['extendCidrs'] = $extendCidrs;
        return $this;
    }

    /**
    * Gets subnets
    *  **参数解释**：子网列表，更新时支持新增或删除子网；删除的子网需未被资源池或其他网络资源使用，且无业务端口占用。 **约束限制**：子网名称不能重复；子网cidr一旦创建不可修改，新增子网的cidr必须包含在网络cidr或某个扩展网段内，且子网间cidr不能重叠；至少包含一个普通子网。 **取值范围**：不涉及。 **默认取值**：不涉及。
    *
    * @return \HuaweiCloud\SDK\ModelArts\V1\Model\Subnet[]|null
    */
    public function getSubnets()
    {
        return $this->container['subnets'];
    }

    /**
    * Sets subnets
    *
    * @param \HuaweiCloud\SDK\ModelArts\V1\Model\Subnet[]|null $subnets **参数解释**：子网列表，更新时支持新增或删除子网；删除的子网需未被资源池或其他网络资源使用，且无业务端口占用。 **约束限制**：子网名称不能重复；子网cidr一旦创建不可修改，新增子网的cidr必须包含在网络cidr或某个扩展网段内，且子网间cidr不能重叠；至少包含一个普通子网。 **取值范围**：不涉及。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setSubnets($subnets)
    {
        $this->container['subnets'] = $subnets;
        return $this;
    }

    /**
    * Gets expressGateway
    *  expressGateway
    *
    * @return \HuaweiCloud\SDK\ModelArts\V1\Model\ExpressGateway|null
    */
    public function getExpressGateway()
    {
        return $this->container['expressGateway'];
    }

    /**
    * Sets expressGateway
    *
    * @param \HuaweiCloud\SDK\ModelArts\V1\Model\ExpressGateway|null $expressGateway expressGateway
    *
    * @return $this
    */
    public function setExpressGateway($expressGateway)
    {
        $this->container['expressGateway'] = $expressGateway;
        return $this;
    }

    /**
    * Gets connection
    *  connection
    *
    * @return \HuaweiCloud\SDK\ModelArts\V1\Model\NetworkConnection|null
    */
    public function getConnection()
    {
        return $this->container['connection'];
    }

    /**
    * Sets connection
    *
    * @param \HuaweiCloud\SDK\ModelArts\V1\Model\NetworkConnection|null $connection connection
    *
    * @return $this
    */
    public function setConnection($connection)
    {
        $this->container['connection'] = $connection;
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

