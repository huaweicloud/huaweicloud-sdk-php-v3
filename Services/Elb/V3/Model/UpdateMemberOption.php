<?php

namespace HuaweiCloud\SDK\Elb\V3\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class UpdateMemberOption implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'UpdateMemberOption';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * adminStateUp  **参数解释**： 后端服务器的管理状态。 虽然创建、更新请求支持该字段，但实际取值决定于后端服务器对应的弹性云服务器是否存在。若存在，该值为true，否则，该值为false。  **约束限制**： 请勿传入该字段。  **取值范围**： - true：后端服务器对应的弹性云服务器存在。 - false：后端服务器对应的弹性云服务器不存在。  **默认取值**： 不涉及
    * availabilityZone  **参数解释**： 后端服务器的可用区。  **约束限制**： 仅支持IP类型后端服务器更新该字段。且后端服务器组开启可用区亲和时，IP类型后端服务器必须配置该字段，且无法更新为\"\"。  **取值范围**： 本region中ECS可选择的可用区。  **默认取值**： 不涉及
    * name  **参数解释**： 后端服务器名称。  **约束限制**： 不涉及  **取值范围**： 不涉及  **默认取值**： 不涉及
    * weight  **参数解释**： 后端服务器的权重，请求将根据pool配置的负载均衡算法和后端服务器的权重进行负载分发。权重值越大，分发的请求越多。权重为0的后端不再接受新的请求。  **约束限制**： 若所在pool的lb_algorithm取值为SOURCE_IP或QUIC_CID，该字段无效。  **取值范围**： 0-100  **默认取值**： 1
    * protocolPort  **参数解释**： 后端服务器端口。  **约束限制**： - 在开启端口透传的pool下的member，该字段无法更新。 - 网关型LB，即pool协议为IP时，protocol_port必须设置为0。  **取值范围**： 0-65535，其中0仅适用于网关型LB（pool协议为IP）场景或者该组开启了 any_port_enable（端口透传），其余场景取值范围为1-65535。 **默认取值**： 不涉及
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'adminStateUp' => 'bool',
            'availabilityZone' => 'string',
            'name' => 'string',
            'weight' => 'int',
            'protocolPort' => 'int'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * adminStateUp  **参数解释**： 后端服务器的管理状态。 虽然创建、更新请求支持该字段，但实际取值决定于后端服务器对应的弹性云服务器是否存在。若存在，该值为true，否则，该值为false。  **约束限制**： 请勿传入该字段。  **取值范围**： - true：后端服务器对应的弹性云服务器存在。 - false：后端服务器对应的弹性云服务器不存在。  **默认取值**： 不涉及
    * availabilityZone  **参数解释**： 后端服务器的可用区。  **约束限制**： 仅支持IP类型后端服务器更新该字段。且后端服务器组开启可用区亲和时，IP类型后端服务器必须配置该字段，且无法更新为\"\"。  **取值范围**： 本region中ECS可选择的可用区。  **默认取值**： 不涉及
    * name  **参数解释**： 后端服务器名称。  **约束限制**： 不涉及  **取值范围**： 不涉及  **默认取值**： 不涉及
    * weight  **参数解释**： 后端服务器的权重，请求将根据pool配置的负载均衡算法和后端服务器的权重进行负载分发。权重值越大，分发的请求越多。权重为0的后端不再接受新的请求。  **约束限制**： 若所在pool的lb_algorithm取值为SOURCE_IP或QUIC_CID，该字段无效。  **取值范围**： 0-100  **默认取值**： 1
    * protocolPort  **参数解释**： 后端服务器端口。  **约束限制**： - 在开启端口透传的pool下的member，该字段无法更新。 - 网关型LB，即pool协议为IP时，protocol_port必须设置为0。  **取值范围**： 0-65535，其中0仅适用于网关型LB（pool协议为IP）场景或者该组开启了 any_port_enable（端口透传），其余场景取值范围为1-65535。 **默认取值**： 不涉及
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'adminStateUp' => null,
        'availabilityZone' => null,
        'name' => null,
        'weight' => 'int32',
        'protocolPort' => 'int32'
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
    * adminStateUp  **参数解释**： 后端服务器的管理状态。 虽然创建、更新请求支持该字段，但实际取值决定于后端服务器对应的弹性云服务器是否存在。若存在，该值为true，否则，该值为false。  **约束限制**： 请勿传入该字段。  **取值范围**： - true：后端服务器对应的弹性云服务器存在。 - false：后端服务器对应的弹性云服务器不存在。  **默认取值**： 不涉及
    * availabilityZone  **参数解释**： 后端服务器的可用区。  **约束限制**： 仅支持IP类型后端服务器更新该字段。且后端服务器组开启可用区亲和时，IP类型后端服务器必须配置该字段，且无法更新为\"\"。  **取值范围**： 本region中ECS可选择的可用区。  **默认取值**： 不涉及
    * name  **参数解释**： 后端服务器名称。  **约束限制**： 不涉及  **取值范围**： 不涉及  **默认取值**： 不涉及
    * weight  **参数解释**： 后端服务器的权重，请求将根据pool配置的负载均衡算法和后端服务器的权重进行负载分发。权重值越大，分发的请求越多。权重为0的后端不再接受新的请求。  **约束限制**： 若所在pool的lb_algorithm取值为SOURCE_IP或QUIC_CID，该字段无效。  **取值范围**： 0-100  **默认取值**： 1
    * protocolPort  **参数解释**： 后端服务器端口。  **约束限制**： - 在开启端口透传的pool下的member，该字段无法更新。 - 网关型LB，即pool协议为IP时，protocol_port必须设置为0。  **取值范围**： 0-65535，其中0仅适用于网关型LB（pool协议为IP）场景或者该组开启了 any_port_enable（端口透传），其余场景取值范围为1-65535。 **默认取值**： 不涉及
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'adminStateUp' => 'admin_state_up',
            'availabilityZone' => 'availability_zone',
            'name' => 'name',
            'weight' => 'weight',
            'protocolPort' => 'protocol_port'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * adminStateUp  **参数解释**： 后端服务器的管理状态。 虽然创建、更新请求支持该字段，但实际取值决定于后端服务器对应的弹性云服务器是否存在。若存在，该值为true，否则，该值为false。  **约束限制**： 请勿传入该字段。  **取值范围**： - true：后端服务器对应的弹性云服务器存在。 - false：后端服务器对应的弹性云服务器不存在。  **默认取值**： 不涉及
    * availabilityZone  **参数解释**： 后端服务器的可用区。  **约束限制**： 仅支持IP类型后端服务器更新该字段。且后端服务器组开启可用区亲和时，IP类型后端服务器必须配置该字段，且无法更新为\"\"。  **取值范围**： 本region中ECS可选择的可用区。  **默认取值**： 不涉及
    * name  **参数解释**： 后端服务器名称。  **约束限制**： 不涉及  **取值范围**： 不涉及  **默认取值**： 不涉及
    * weight  **参数解释**： 后端服务器的权重，请求将根据pool配置的负载均衡算法和后端服务器的权重进行负载分发。权重值越大，分发的请求越多。权重为0的后端不再接受新的请求。  **约束限制**： 若所在pool的lb_algorithm取值为SOURCE_IP或QUIC_CID，该字段无效。  **取值范围**： 0-100  **默认取值**： 1
    * protocolPort  **参数解释**： 后端服务器端口。  **约束限制**： - 在开启端口透传的pool下的member，该字段无法更新。 - 网关型LB，即pool协议为IP时，protocol_port必须设置为0。  **取值范围**： 0-65535，其中0仅适用于网关型LB（pool协议为IP）场景或者该组开启了 any_port_enable（端口透传），其余场景取值范围为1-65535。 **默认取值**： 不涉及
    *
    * @var string[]
    */
    protected static $setters = [
            'adminStateUp' => 'setAdminStateUp',
            'availabilityZone' => 'setAvailabilityZone',
            'name' => 'setName',
            'weight' => 'setWeight',
            'protocolPort' => 'setProtocolPort'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * adminStateUp  **参数解释**： 后端服务器的管理状态。 虽然创建、更新请求支持该字段，但实际取值决定于后端服务器对应的弹性云服务器是否存在。若存在，该值为true，否则，该值为false。  **约束限制**： 请勿传入该字段。  **取值范围**： - true：后端服务器对应的弹性云服务器存在。 - false：后端服务器对应的弹性云服务器不存在。  **默认取值**： 不涉及
    * availabilityZone  **参数解释**： 后端服务器的可用区。  **约束限制**： 仅支持IP类型后端服务器更新该字段。且后端服务器组开启可用区亲和时，IP类型后端服务器必须配置该字段，且无法更新为\"\"。  **取值范围**： 本region中ECS可选择的可用区。  **默认取值**： 不涉及
    * name  **参数解释**： 后端服务器名称。  **约束限制**： 不涉及  **取值范围**： 不涉及  **默认取值**： 不涉及
    * weight  **参数解释**： 后端服务器的权重，请求将根据pool配置的负载均衡算法和后端服务器的权重进行负载分发。权重值越大，分发的请求越多。权重为0的后端不再接受新的请求。  **约束限制**： 若所在pool的lb_algorithm取值为SOURCE_IP或QUIC_CID，该字段无效。  **取值范围**： 0-100  **默认取值**： 1
    * protocolPort  **参数解释**： 后端服务器端口。  **约束限制**： - 在开启端口透传的pool下的member，该字段无法更新。 - 网关型LB，即pool协议为IP时，protocol_port必须设置为0。  **取值范围**： 0-65535，其中0仅适用于网关型LB（pool协议为IP）场景或者该组开启了 any_port_enable（端口透传），其余场景取值范围为1-65535。 **默认取值**： 不涉及
    *
    * @var string[]
    */
    protected static $getters = [
            'adminStateUp' => 'getAdminStateUp',
            'availabilityZone' => 'getAvailabilityZone',
            'name' => 'getName',
            'weight' => 'getWeight',
            'protocolPort' => 'getProtocolPort'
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
        $this->container['adminStateUp'] = isset($data['adminStateUp']) ? $data['adminStateUp'] : null;
        $this->container['availabilityZone'] = isset($data['availabilityZone']) ? $data['availabilityZone'] : null;
        $this->container['name'] = isset($data['name']) ? $data['name'] : null;
        $this->container['weight'] = isset($data['weight']) ? $data['weight'] : null;
        $this->container['protocolPort'] = isset($data['protocolPort']) ? $data['protocolPort'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
            if (!is_null($this->container['name']) && (mb_strlen($this->container['name']) > 255)) {
                $invalidProperties[] = "invalid value for 'name', the character length must be smaller than or equal to 255.";
            }
            if (!is_null($this->container['name']) && (mb_strlen($this->container['name']) < 0)) {
                $invalidProperties[] = "invalid value for 'name', the character length must be bigger than or equal to 0.";
            }
            if (!is_null($this->container['weight']) && ($this->container['weight'] > 100)) {
                $invalidProperties[] = "invalid value for 'weight', must be smaller than or equal to 100.";
            }
            if (!is_null($this->container['weight']) && ($this->container['weight'] < 0)) {
                $invalidProperties[] = "invalid value for 'weight', must be bigger than or equal to 0.";
            }
            if (!is_null($this->container['protocolPort']) && ($this->container['protocolPort'] > 65535)) {
                $invalidProperties[] = "invalid value for 'protocolPort', must be smaller than or equal to 65535.";
            }
            if (!is_null($this->container['protocolPort']) && ($this->container['protocolPort'] < 0)) {
                $invalidProperties[] = "invalid value for 'protocolPort', must be bigger than or equal to 0.";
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
    * Gets adminStateUp
    *  **参数解释**： 后端服务器的管理状态。 虽然创建、更新请求支持该字段，但实际取值决定于后端服务器对应的弹性云服务器是否存在。若存在，该值为true，否则，该值为false。  **约束限制**： 请勿传入该字段。  **取值范围**： - true：后端服务器对应的弹性云服务器存在。 - false：后端服务器对应的弹性云服务器不存在。  **默认取值**： 不涉及
    *
    * @return bool|null
    */
    public function getAdminStateUp()
    {
        return $this->container['adminStateUp'];
    }

    /**
    * Sets adminStateUp
    *
    * @param bool|null $adminStateUp **参数解释**： 后端服务器的管理状态。 虽然创建、更新请求支持该字段，但实际取值决定于后端服务器对应的弹性云服务器是否存在。若存在，该值为true，否则，该值为false。  **约束限制**： 请勿传入该字段。  **取值范围**： - true：后端服务器对应的弹性云服务器存在。 - false：后端服务器对应的弹性云服务器不存在。  **默认取值**： 不涉及
    *
    * @return $this
    */
    public function setAdminStateUp($adminStateUp)
    {
        $this->container['adminStateUp'] = $adminStateUp;
        return $this;
    }

    /**
    * Gets availabilityZone
    *  **参数解释**： 后端服务器的可用区。  **约束限制**： 仅支持IP类型后端服务器更新该字段。且后端服务器组开启可用区亲和时，IP类型后端服务器必须配置该字段，且无法更新为\"\"。  **取值范围**： 本region中ECS可选择的可用区。  **默认取值**： 不涉及
    *
    * @return string|null
    */
    public function getAvailabilityZone()
    {
        return $this->container['availabilityZone'];
    }

    /**
    * Sets availabilityZone
    *
    * @param string|null $availabilityZone **参数解释**： 后端服务器的可用区。  **约束限制**： 仅支持IP类型后端服务器更新该字段。且后端服务器组开启可用区亲和时，IP类型后端服务器必须配置该字段，且无法更新为\"\"。  **取值范围**： 本region中ECS可选择的可用区。  **默认取值**： 不涉及
    *
    * @return $this
    */
    public function setAvailabilityZone($availabilityZone)
    {
        $this->container['availabilityZone'] = $availabilityZone;
        return $this;
    }

    /**
    * Gets name
    *  **参数解释**： 后端服务器名称。  **约束限制**： 不涉及  **取值范围**： 不涉及  **默认取值**： 不涉及
    *
    * @return string|null
    */
    public function getName()
    {
        return $this->container['name'];
    }

    /**
    * Sets name
    *
    * @param string|null $name **参数解释**： 后端服务器名称。  **约束限制**： 不涉及  **取值范围**： 不涉及  **默认取值**： 不涉及
    *
    * @return $this
    */
    public function setName($name)
    {
        $this->container['name'] = $name;
        return $this;
    }

    /**
    * Gets weight
    *  **参数解释**： 后端服务器的权重，请求将根据pool配置的负载均衡算法和后端服务器的权重进行负载分发。权重值越大，分发的请求越多。权重为0的后端不再接受新的请求。  **约束限制**： 若所在pool的lb_algorithm取值为SOURCE_IP或QUIC_CID，该字段无效。  **取值范围**： 0-100  **默认取值**： 1
    *
    * @return int|null
    */
    public function getWeight()
    {
        return $this->container['weight'];
    }

    /**
    * Sets weight
    *
    * @param int|null $weight **参数解释**： 后端服务器的权重，请求将根据pool配置的负载均衡算法和后端服务器的权重进行负载分发。权重值越大，分发的请求越多。权重为0的后端不再接受新的请求。  **约束限制**： 若所在pool的lb_algorithm取值为SOURCE_IP或QUIC_CID，该字段无效。  **取值范围**： 0-100  **默认取值**： 1
    *
    * @return $this
    */
    public function setWeight($weight)
    {
        $this->container['weight'] = $weight;
        return $this;
    }

    /**
    * Gets protocolPort
    *  **参数解释**： 后端服务器端口。  **约束限制**： - 在开启端口透传的pool下的member，该字段无法更新。 - 网关型LB，即pool协议为IP时，protocol_port必须设置为0。  **取值范围**： 0-65535，其中0仅适用于网关型LB（pool协议为IP）场景或者该组开启了 any_port_enable（端口透传），其余场景取值范围为1-65535。 **默认取值**： 不涉及
    *
    * @return int|null
    */
    public function getProtocolPort()
    {
        return $this->container['protocolPort'];
    }

    /**
    * Sets protocolPort
    *
    * @param int|null $protocolPort **参数解释**： 后端服务器端口。  **约束限制**： - 在开启端口透传的pool下的member，该字段无法更新。 - 网关型LB，即pool协议为IP时，protocol_port必须设置为0。  **取值范围**： 0-65535，其中0仅适用于网关型LB（pool协议为IP）场景或者该组开启了 any_port_enable（端口透传），其余场景取值范围为1-65535。 **默认取值**： 不涉及
    *
    * @return $this
    */
    public function setProtocolPort($protocolPort)
    {
        $this->container['protocolPort'] = $protocolPort;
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

