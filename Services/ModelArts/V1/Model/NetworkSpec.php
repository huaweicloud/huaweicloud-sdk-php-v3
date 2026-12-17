<?php

namespace HuaweiCloud\SDK\ModelArts\V1\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class NetworkSpec implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'NetworkSpec';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * ipv6enable  **参数解释**：是否启用ipv6，一旦开启，将不能关闭。 **取值范围**：不涉及。
    * cidr  **参数解释**：网络的cidr值。 **取值范围**： - 172.16.0.0/12~24 - 192.168.0.0/16~24
    * extendCidrs  **参数解释**：扩展网段列表，主网段IP不足时可添加扩展网段扩充MA网段。 **约束限制**：最多5个；仅支持IPv4；掩码范围为3~28。 **取值范围**：不涉及。
    * subnets  **参数解释**：子网列表。更新时支持新增或删除子网，删除的子网需未被任何资源使用。 **约束限制**：子网名称不能重复；每个子网的cidr必须包含在网络cidr或某个扩展网段内，且子网间cidr不能重叠；至少包含一个普通子网。 **取值范围**：不涉及。
    * expressGateway  expressGateway
    * connection  connection
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'ipv6enable' => 'bool',
            'cidr' => 'string',
            'extendCidrs' => 'string[]',
            'subnets' => '\HuaweiCloud\SDK\ModelArts\V1\Model\Subnet[]',
            'expressGateway' => '\HuaweiCloud\SDK\ModelArts\V1\Model\ExpressGateway',
            'connection' => '\HuaweiCloud\SDK\ModelArts\V1\Model\NetworkConnection'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * ipv6enable  **参数解释**：是否启用ipv6，一旦开启，将不能关闭。 **取值范围**：不涉及。
    * cidr  **参数解释**：网络的cidr值。 **取值范围**： - 172.16.0.0/12~24 - 192.168.0.0/16~24
    * extendCidrs  **参数解释**：扩展网段列表，主网段IP不足时可添加扩展网段扩充MA网段。 **约束限制**：最多5个；仅支持IPv4；掩码范围为3~28。 **取值范围**：不涉及。
    * subnets  **参数解释**：子网列表。更新时支持新增或删除子网，删除的子网需未被任何资源使用。 **约束限制**：子网名称不能重复；每个子网的cidr必须包含在网络cidr或某个扩展网段内，且子网间cidr不能重叠；至少包含一个普通子网。 **取值范围**：不涉及。
    * expressGateway  expressGateway
    * connection  connection
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'ipv6enable' => null,
        'cidr' => null,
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
    * ipv6enable  **参数解释**：是否启用ipv6，一旦开启，将不能关闭。 **取值范围**：不涉及。
    * cidr  **参数解释**：网络的cidr值。 **取值范围**： - 172.16.0.0/12~24 - 192.168.0.0/16~24
    * extendCidrs  **参数解释**：扩展网段列表，主网段IP不足时可添加扩展网段扩充MA网段。 **约束限制**：最多5个；仅支持IPv4；掩码范围为3~28。 **取值范围**：不涉及。
    * subnets  **参数解释**：子网列表。更新时支持新增或删除子网，删除的子网需未被任何资源使用。 **约束限制**：子网名称不能重复；每个子网的cidr必须包含在网络cidr或某个扩展网段内，且子网间cidr不能重叠；至少包含一个普通子网。 **取值范围**：不涉及。
    * expressGateway  expressGateway
    * connection  connection
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'ipv6enable' => 'ipv6enable',
            'cidr' => 'cidr',
            'extendCidrs' => 'extendCidrs',
            'subnets' => 'subnets',
            'expressGateway' => 'expressGateway',
            'connection' => 'connection'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * ipv6enable  **参数解释**：是否启用ipv6，一旦开启，将不能关闭。 **取值范围**：不涉及。
    * cidr  **参数解释**：网络的cidr值。 **取值范围**： - 172.16.0.0/12~24 - 192.168.0.0/16~24
    * extendCidrs  **参数解释**：扩展网段列表，主网段IP不足时可添加扩展网段扩充MA网段。 **约束限制**：最多5个；仅支持IPv4；掩码范围为3~28。 **取值范围**：不涉及。
    * subnets  **参数解释**：子网列表。更新时支持新增或删除子网，删除的子网需未被任何资源使用。 **约束限制**：子网名称不能重复；每个子网的cidr必须包含在网络cidr或某个扩展网段内，且子网间cidr不能重叠；至少包含一个普通子网。 **取值范围**：不涉及。
    * expressGateway  expressGateway
    * connection  connection
    *
    * @var string[]
    */
    protected static $setters = [
            'ipv6enable' => 'setIpv6enable',
            'cidr' => 'setCidr',
            'extendCidrs' => 'setExtendCidrs',
            'subnets' => 'setSubnets',
            'expressGateway' => 'setExpressGateway',
            'connection' => 'setConnection'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * ipv6enable  **参数解释**：是否启用ipv6，一旦开启，将不能关闭。 **取值范围**：不涉及。
    * cidr  **参数解释**：网络的cidr值。 **取值范围**： - 172.16.0.0/12~24 - 192.168.0.0/16~24
    * extendCidrs  **参数解释**：扩展网段列表，主网段IP不足时可添加扩展网段扩充MA网段。 **约束限制**：最多5个；仅支持IPv4；掩码范围为3~28。 **取值范围**：不涉及。
    * subnets  **参数解释**：子网列表。更新时支持新增或删除子网，删除的子网需未被任何资源使用。 **约束限制**：子网名称不能重复；每个子网的cidr必须包含在网络cidr或某个扩展网段内，且子网间cidr不能重叠；至少包含一个普通子网。 **取值范围**：不涉及。
    * expressGateway  expressGateway
    * connection  connection
    *
    * @var string[]
    */
    protected static $getters = [
            'ipv6enable' => 'getIpv6enable',
            'cidr' => 'getCidr',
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
        $this->container['cidr'] = isset($data['cidr']) ? $data['cidr'] : null;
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
        if ($this->container['cidr'] === null) {
            $invalidProperties[] = "'cidr' can't be null";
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
    * Gets ipv6enable
    *  **参数解释**：是否启用ipv6，一旦开启，将不能关闭。 **取值范围**：不涉及。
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
    * @param bool|null $ipv6enable **参数解释**：是否启用ipv6，一旦开启，将不能关闭。 **取值范围**：不涉及。
    *
    * @return $this
    */
    public function setIpv6enable($ipv6enable)
    {
        $this->container['ipv6enable'] = $ipv6enable;
        return $this;
    }

    /**
    * Gets cidr
    *  **参数解释**：网络的cidr值。 **取值范围**： - 172.16.0.0/12~24 - 192.168.0.0/16~24
    *
    * @return string
    */
    public function getCidr()
    {
        return $this->container['cidr'];
    }

    /**
    * Sets cidr
    *
    * @param string $cidr **参数解释**：网络的cidr值。 **取值范围**： - 172.16.0.0/12~24 - 192.168.0.0/16~24
    *
    * @return $this
    */
    public function setCidr($cidr)
    {
        $this->container['cidr'] = $cidr;
        return $this;
    }

    /**
    * Gets extendCidrs
    *  **参数解释**：扩展网段列表，主网段IP不足时可添加扩展网段扩充MA网段。 **约束限制**：最多5个；仅支持IPv4；掩码范围为3~28。 **取值范围**：不涉及。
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
    * @param string[]|null $extendCidrs **参数解释**：扩展网段列表，主网段IP不足时可添加扩展网段扩充MA网段。 **约束限制**：最多5个；仅支持IPv4；掩码范围为3~28。 **取值范围**：不涉及。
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
    *  **参数解释**：子网列表。更新时支持新增或删除子网，删除的子网需未被任何资源使用。 **约束限制**：子网名称不能重复；每个子网的cidr必须包含在网络cidr或某个扩展网段内，且子网间cidr不能重叠；至少包含一个普通子网。 **取值范围**：不涉及。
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
    * @param \HuaweiCloud\SDK\ModelArts\V1\Model\Subnet[]|null $subnets **参数解释**：子网列表。更新时支持新增或删除子网，删除的子网需未被任何资源使用。 **约束限制**：子网名称不能重复；每个子网的cidr必须包含在网络cidr或某个扩展网段内，且子网间cidr不能重叠；至少包含一个普通子网。 **取值范围**：不涉及。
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

