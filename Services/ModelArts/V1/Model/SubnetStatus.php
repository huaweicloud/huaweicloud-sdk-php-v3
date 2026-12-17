<?php

namespace HuaweiCloud\SDK\ModelArts\V1\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class SubnetStatus implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'SubnetStatus';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * cidr  **参数解释**：子网的cidr。 **取值范围**：不涉及。
    * name  **参数解释**：子网的名称。 **取值范围**：不涉及。
    * type  **参数解释**：子网类型。 **取值范围**：可选值如下： - 空：普通子网 - baremetal-dedicated：裸金属专用子网 - clouddcn：CloudDCN子网
    * remark  **参数解释**：子网的备注信息。 **取值范围**：不涉及。
    * networkId  **参数解释**：子网对应的network ID，取值可用于查询网络可用IP数量（network_id参数）。 **取值范围**：不涉及。
    * state  **参数解释**：子网的当前状态。 **取值范围**：可选值如下： - Creating：子网创建中 - Active：子网正常 - Abnormal：子网不正常
    * message  **参数解释**：子网状态异常时的原因描述。 **取值范围**：不涉及。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'cidr' => 'string',
            'name' => 'string',
            'type' => 'string',
            'remark' => 'string',
            'networkId' => 'string',
            'state' => 'string',
            'message' => 'string'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * cidr  **参数解释**：子网的cidr。 **取值范围**：不涉及。
    * name  **参数解释**：子网的名称。 **取值范围**：不涉及。
    * type  **参数解释**：子网类型。 **取值范围**：可选值如下： - 空：普通子网 - baremetal-dedicated：裸金属专用子网 - clouddcn：CloudDCN子网
    * remark  **参数解释**：子网的备注信息。 **取值范围**：不涉及。
    * networkId  **参数解释**：子网对应的network ID，取值可用于查询网络可用IP数量（network_id参数）。 **取值范围**：不涉及。
    * state  **参数解释**：子网的当前状态。 **取值范围**：可选值如下： - Creating：子网创建中 - Active：子网正常 - Abnormal：子网不正常
    * message  **参数解释**：子网状态异常时的原因描述。 **取值范围**：不涉及。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'cidr' => null,
        'name' => null,
        'type' => null,
        'remark' => null,
        'networkId' => null,
        'state' => null,
        'message' => null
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
    * cidr  **参数解释**：子网的cidr。 **取值范围**：不涉及。
    * name  **参数解释**：子网的名称。 **取值范围**：不涉及。
    * type  **参数解释**：子网类型。 **取值范围**：可选值如下： - 空：普通子网 - baremetal-dedicated：裸金属专用子网 - clouddcn：CloudDCN子网
    * remark  **参数解释**：子网的备注信息。 **取值范围**：不涉及。
    * networkId  **参数解释**：子网对应的network ID，取值可用于查询网络可用IP数量（network_id参数）。 **取值范围**：不涉及。
    * state  **参数解释**：子网的当前状态。 **取值范围**：可选值如下： - Creating：子网创建中 - Active：子网正常 - Abnormal：子网不正常
    * message  **参数解释**：子网状态异常时的原因描述。 **取值范围**：不涉及。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'cidr' => 'cidr',
            'name' => 'name',
            'type' => 'type',
            'remark' => 'remark',
            'networkId' => 'networkId',
            'state' => 'state',
            'message' => 'message'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * cidr  **参数解释**：子网的cidr。 **取值范围**：不涉及。
    * name  **参数解释**：子网的名称。 **取值范围**：不涉及。
    * type  **参数解释**：子网类型。 **取值范围**：可选值如下： - 空：普通子网 - baremetal-dedicated：裸金属专用子网 - clouddcn：CloudDCN子网
    * remark  **参数解释**：子网的备注信息。 **取值范围**：不涉及。
    * networkId  **参数解释**：子网对应的network ID，取值可用于查询网络可用IP数量（network_id参数）。 **取值范围**：不涉及。
    * state  **参数解释**：子网的当前状态。 **取值范围**：可选值如下： - Creating：子网创建中 - Active：子网正常 - Abnormal：子网不正常
    * message  **参数解释**：子网状态异常时的原因描述。 **取值范围**：不涉及。
    *
    * @var string[]
    */
    protected static $setters = [
            'cidr' => 'setCidr',
            'name' => 'setName',
            'type' => 'setType',
            'remark' => 'setRemark',
            'networkId' => 'setNetworkId',
            'state' => 'setState',
            'message' => 'setMessage'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * cidr  **参数解释**：子网的cidr。 **取值范围**：不涉及。
    * name  **参数解释**：子网的名称。 **取值范围**：不涉及。
    * type  **参数解释**：子网类型。 **取值范围**：可选值如下： - 空：普通子网 - baremetal-dedicated：裸金属专用子网 - clouddcn：CloudDCN子网
    * remark  **参数解释**：子网的备注信息。 **取值范围**：不涉及。
    * networkId  **参数解释**：子网对应的network ID，取值可用于查询网络可用IP数量（network_id参数）。 **取值范围**：不涉及。
    * state  **参数解释**：子网的当前状态。 **取值范围**：可选值如下： - Creating：子网创建中 - Active：子网正常 - Abnormal：子网不正常
    * message  **参数解释**：子网状态异常时的原因描述。 **取值范围**：不涉及。
    *
    * @var string[]
    */
    protected static $getters = [
            'cidr' => 'getCidr',
            'name' => 'getName',
            'type' => 'getType',
            'remark' => 'getRemark',
            'networkId' => 'getNetworkId',
            'state' => 'getState',
            'message' => 'getMessage'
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
        $this->container['cidr'] = isset($data['cidr']) ? $data['cidr'] : null;
        $this->container['name'] = isset($data['name']) ? $data['name'] : null;
        $this->container['type'] = isset($data['type']) ? $data['type'] : null;
        $this->container['remark'] = isset($data['remark']) ? $data['remark'] : null;
        $this->container['networkId'] = isset($data['networkId']) ? $data['networkId'] : null;
        $this->container['state'] = isset($data['state']) ? $data['state'] : null;
        $this->container['message'] = isset($data['message']) ? $data['message'] : null;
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
        if ($this->container['name'] === null) {
            $invalidProperties[] = "'name' can't be null";
        }
        if ($this->container['state'] === null) {
            $invalidProperties[] = "'state' can't be null";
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
    * Gets cidr
    *  **参数解释**：子网的cidr。 **取值范围**：不涉及。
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
    * @param string $cidr **参数解释**：子网的cidr。 **取值范围**：不涉及。
    *
    * @return $this
    */
    public function setCidr($cidr)
    {
        $this->container['cidr'] = $cidr;
        return $this;
    }

    /**
    * Gets name
    *  **参数解释**：子网的名称。 **取值范围**：不涉及。
    *
    * @return string
    */
    public function getName()
    {
        return $this->container['name'];
    }

    /**
    * Sets name
    *
    * @param string $name **参数解释**：子网的名称。 **取值范围**：不涉及。
    *
    * @return $this
    */
    public function setName($name)
    {
        $this->container['name'] = $name;
        return $this;
    }

    /**
    * Gets type
    *  **参数解释**：子网类型。 **取值范围**：可选值如下： - 空：普通子网 - baremetal-dedicated：裸金属专用子网 - clouddcn：CloudDCN子网
    *
    * @return string|null
    */
    public function getType()
    {
        return $this->container['type'];
    }

    /**
    * Sets type
    *
    * @param string|null $type **参数解释**：子网类型。 **取值范围**：可选值如下： - 空：普通子网 - baremetal-dedicated：裸金属专用子网 - clouddcn：CloudDCN子网
    *
    * @return $this
    */
    public function setType($type)
    {
        $this->container['type'] = $type;
        return $this;
    }

    /**
    * Gets remark
    *  **参数解释**：子网的备注信息。 **取值范围**：不涉及。
    *
    * @return string|null
    */
    public function getRemark()
    {
        return $this->container['remark'];
    }

    /**
    * Sets remark
    *
    * @param string|null $remark **参数解释**：子网的备注信息。 **取值范围**：不涉及。
    *
    * @return $this
    */
    public function setRemark($remark)
    {
        $this->container['remark'] = $remark;
        return $this;
    }

    /**
    * Gets networkId
    *  **参数解释**：子网对应的network ID，取值可用于查询网络可用IP数量（network_id参数）。 **取值范围**：不涉及。
    *
    * @return string|null
    */
    public function getNetworkId()
    {
        return $this->container['networkId'];
    }

    /**
    * Sets networkId
    *
    * @param string|null $networkId **参数解释**：子网对应的network ID，取值可用于查询网络可用IP数量（network_id参数）。 **取值范围**：不涉及。
    *
    * @return $this
    */
    public function setNetworkId($networkId)
    {
        $this->container['networkId'] = $networkId;
        return $this;
    }

    /**
    * Gets state
    *  **参数解释**：子网的当前状态。 **取值范围**：可选值如下： - Creating：子网创建中 - Active：子网正常 - Abnormal：子网不正常
    *
    * @return string
    */
    public function getState()
    {
        return $this->container['state'];
    }

    /**
    * Sets state
    *
    * @param string $state **参数解释**：子网的当前状态。 **取值范围**：可选值如下： - Creating：子网创建中 - Active：子网正常 - Abnormal：子网不正常
    *
    * @return $this
    */
    public function setState($state)
    {
        $this->container['state'] = $state;
        return $this;
    }

    /**
    * Gets message
    *  **参数解释**：子网状态异常时的原因描述。 **取值范围**：不涉及。
    *
    * @return string|null
    */
    public function getMessage()
    {
        return $this->container['message'];
    }

    /**
    * Sets message
    *
    * @param string|null $message **参数解释**：子网状态异常时的原因描述。 **取值范围**：不涉及。
    *
    * @return $this
    */
    public function setMessage($message)
    {
        $this->container['message'] = $message;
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

