<?php

namespace HuaweiCloud\SDK\Elb\V3\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class CreateLogtankOption implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'CreateLogtankOption';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * loadbalancerId  **参数解释**： 负载均衡器ID。获取方式请参见[查询负载均衡器列表](ListLoadBalancers.xml)。  **约束限制**： 不涉及  **取值范围**： 不涉及  **默认取值**： 不涉及
    * logGroupId  **参数解释**： 日志组ID，由其他（非ELB）服务提供。获取方式请参见LTS服务获取日志组ID（云日志服务LTS）。  **约束限制**： 不涉及  **取值范围**： 不涉及  **默认取值**： 不涉及
    * logTopicId  **参数解释**： 日志主题ID，由其他（非ELB）服务提供。获取方式请参见LTS服务获取日志主题ID（云日志服务LTS）  **约束限制**： 不涉及  **取值范围**： 不涉及  **默认取值**： 不涉及
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'loadbalancerId' => 'string',
            'logGroupId' => 'string',
            'logTopicId' => 'string'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * loadbalancerId  **参数解释**： 负载均衡器ID。获取方式请参见[查询负载均衡器列表](ListLoadBalancers.xml)。  **约束限制**： 不涉及  **取值范围**： 不涉及  **默认取值**： 不涉及
    * logGroupId  **参数解释**： 日志组ID，由其他（非ELB）服务提供。获取方式请参见LTS服务获取日志组ID（云日志服务LTS）。  **约束限制**： 不涉及  **取值范围**： 不涉及  **默认取值**： 不涉及
    * logTopicId  **参数解释**： 日志主题ID，由其他（非ELB）服务提供。获取方式请参见LTS服务获取日志主题ID（云日志服务LTS）  **约束限制**： 不涉及  **取值范围**： 不涉及  **默认取值**： 不涉及
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'loadbalancerId' => null,
        'logGroupId' => null,
        'logTopicId' => null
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
    * loadbalancerId  **参数解释**： 负载均衡器ID。获取方式请参见[查询负载均衡器列表](ListLoadBalancers.xml)。  **约束限制**： 不涉及  **取值范围**： 不涉及  **默认取值**： 不涉及
    * logGroupId  **参数解释**： 日志组ID，由其他（非ELB）服务提供。获取方式请参见LTS服务获取日志组ID（云日志服务LTS）。  **约束限制**： 不涉及  **取值范围**： 不涉及  **默认取值**： 不涉及
    * logTopicId  **参数解释**： 日志主题ID，由其他（非ELB）服务提供。获取方式请参见LTS服务获取日志主题ID（云日志服务LTS）  **约束限制**： 不涉及  **取值范围**： 不涉及  **默认取值**： 不涉及
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'loadbalancerId' => 'loadbalancer_id',
            'logGroupId' => 'log_group_id',
            'logTopicId' => 'log_topic_id'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * loadbalancerId  **参数解释**： 负载均衡器ID。获取方式请参见[查询负载均衡器列表](ListLoadBalancers.xml)。  **约束限制**： 不涉及  **取值范围**： 不涉及  **默认取值**： 不涉及
    * logGroupId  **参数解释**： 日志组ID，由其他（非ELB）服务提供。获取方式请参见LTS服务获取日志组ID（云日志服务LTS）。  **约束限制**： 不涉及  **取值范围**： 不涉及  **默认取值**： 不涉及
    * logTopicId  **参数解释**： 日志主题ID，由其他（非ELB）服务提供。获取方式请参见LTS服务获取日志主题ID（云日志服务LTS）  **约束限制**： 不涉及  **取值范围**： 不涉及  **默认取值**： 不涉及
    *
    * @var string[]
    */
    protected static $setters = [
            'loadbalancerId' => 'setLoadbalancerId',
            'logGroupId' => 'setLogGroupId',
            'logTopicId' => 'setLogTopicId'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * loadbalancerId  **参数解释**： 负载均衡器ID。获取方式请参见[查询负载均衡器列表](ListLoadBalancers.xml)。  **约束限制**： 不涉及  **取值范围**： 不涉及  **默认取值**： 不涉及
    * logGroupId  **参数解释**： 日志组ID，由其他（非ELB）服务提供。获取方式请参见LTS服务获取日志组ID（云日志服务LTS）。  **约束限制**： 不涉及  **取值范围**： 不涉及  **默认取值**： 不涉及
    * logTopicId  **参数解释**： 日志主题ID，由其他（非ELB）服务提供。获取方式请参见LTS服务获取日志主题ID（云日志服务LTS）  **约束限制**： 不涉及  **取值范围**： 不涉及  **默认取值**： 不涉及
    *
    * @var string[]
    */
    protected static $getters = [
            'loadbalancerId' => 'getLoadbalancerId',
            'logGroupId' => 'getLogGroupId',
            'logTopicId' => 'getLogTopicId'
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
        $this->container['loadbalancerId'] = isset($data['loadbalancerId']) ? $data['loadbalancerId'] : null;
        $this->container['logGroupId'] = isset($data['logGroupId']) ? $data['logGroupId'] : null;
        $this->container['logTopicId'] = isset($data['logTopicId']) ? $data['logTopicId'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
        if ($this->container['loadbalancerId'] === null) {
            $invalidProperties[] = "'loadbalancerId' can't be null";
        }
            if ((mb_strlen($this->container['loadbalancerId']) > 36)) {
                $invalidProperties[] = "invalid value for 'loadbalancerId', the character length must be smaller than or equal to 36.";
            }
            if ((mb_strlen($this->container['loadbalancerId']) < 1)) {
                $invalidProperties[] = "invalid value for 'loadbalancerId', the character length must be bigger than or equal to 1.";
            }
        if ($this->container['logGroupId'] === null) {
            $invalidProperties[] = "'logGroupId' can't be null";
        }
            if ((mb_strlen($this->container['logGroupId']) > 36)) {
                $invalidProperties[] = "invalid value for 'logGroupId', the character length must be smaller than or equal to 36.";
            }
            if ((mb_strlen($this->container['logGroupId']) < 1)) {
                $invalidProperties[] = "invalid value for 'logGroupId', the character length must be bigger than or equal to 1.";
            }
        if ($this->container['logTopicId'] === null) {
            $invalidProperties[] = "'logTopicId' can't be null";
        }
            if ((mb_strlen($this->container['logTopicId']) > 36)) {
                $invalidProperties[] = "invalid value for 'logTopicId', the character length must be smaller than or equal to 36.";
            }
            if ((mb_strlen($this->container['logTopicId']) < 1)) {
                $invalidProperties[] = "invalid value for 'logTopicId', the character length must be bigger than or equal to 1.";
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
    * Gets loadbalancerId
    *  **参数解释**： 负载均衡器ID。获取方式请参见[查询负载均衡器列表](ListLoadBalancers.xml)。  **约束限制**： 不涉及  **取值范围**： 不涉及  **默认取值**： 不涉及
    *
    * @return string
    */
    public function getLoadbalancerId()
    {
        return $this->container['loadbalancerId'];
    }

    /**
    * Sets loadbalancerId
    *
    * @param string $loadbalancerId **参数解释**： 负载均衡器ID。获取方式请参见[查询负载均衡器列表](ListLoadBalancers.xml)。  **约束限制**： 不涉及  **取值范围**： 不涉及  **默认取值**： 不涉及
    *
    * @return $this
    */
    public function setLoadbalancerId($loadbalancerId)
    {
        $this->container['loadbalancerId'] = $loadbalancerId;
        return $this;
    }

    /**
    * Gets logGroupId
    *  **参数解释**： 日志组ID，由其他（非ELB）服务提供。获取方式请参见LTS服务获取日志组ID（云日志服务LTS）。  **约束限制**： 不涉及  **取值范围**： 不涉及  **默认取值**： 不涉及
    *
    * @return string
    */
    public function getLogGroupId()
    {
        return $this->container['logGroupId'];
    }

    /**
    * Sets logGroupId
    *
    * @param string $logGroupId **参数解释**： 日志组ID，由其他（非ELB）服务提供。获取方式请参见LTS服务获取日志组ID（云日志服务LTS）。  **约束限制**： 不涉及  **取值范围**： 不涉及  **默认取值**： 不涉及
    *
    * @return $this
    */
    public function setLogGroupId($logGroupId)
    {
        $this->container['logGroupId'] = $logGroupId;
        return $this;
    }

    /**
    * Gets logTopicId
    *  **参数解释**： 日志主题ID，由其他（非ELB）服务提供。获取方式请参见LTS服务获取日志主题ID（云日志服务LTS）  **约束限制**： 不涉及  **取值范围**： 不涉及  **默认取值**： 不涉及
    *
    * @return string
    */
    public function getLogTopicId()
    {
        return $this->container['logTopicId'];
    }

    /**
    * Sets logTopicId
    *
    * @param string $logTopicId **参数解释**： 日志主题ID，由其他（非ELB）服务提供。获取方式请参见LTS服务获取日志主题ID（云日志服务LTS）  **约束限制**： 不涉及  **取值范围**： 不涉及  **默认取值**： 不涉及
    *
    * @return $this
    */
    public function setLogTopicId($logTopicId)
    {
        $this->container['logTopicId'] = $logTopicId;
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

