<?php

namespace HuaweiCloud\SDK\Elb\V3\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class CloneLoadbalancerResponse implements ModelInterface, ArrayAccess
{
    use SdkResponse;
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'CloneLoadbalancerResponse';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * loadbalancerList  **参数解释**：新实例信息。
    * requestId  **参数解释**： 请求ID。  **取值范围**： 由数字、小写字母和中划线（-）组成的字符串，自动生成。
    * jobId  **参数解释**： 实例复制任务ID。  **取值范围**： 不涉及
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'loadbalancerList' => '\HuaweiCloud\SDK\Elb\V3\Model\CloneLoadbalancerResponseBodyLoadbalancerList[]',
            'requestId' => 'string',
            'jobId' => 'string'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * loadbalancerList  **参数解释**：新实例信息。
    * requestId  **参数解释**： 请求ID。  **取值范围**： 由数字、小写字母和中划线（-）组成的字符串，自动生成。
    * jobId  **参数解释**： 实例复制任务ID。  **取值范围**： 不涉及
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'loadbalancerList' => null,
        'requestId' => null,
        'jobId' => null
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
    * loadbalancerList  **参数解释**：新实例信息。
    * requestId  **参数解释**： 请求ID。  **取值范围**： 由数字、小写字母和中划线（-）组成的字符串，自动生成。
    * jobId  **参数解释**： 实例复制任务ID。  **取值范围**： 不涉及
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'loadbalancerList' => 'loadbalancer_list',
            'requestId' => 'request_id',
            'jobId' => 'job_id'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * loadbalancerList  **参数解释**：新实例信息。
    * requestId  **参数解释**： 请求ID。  **取值范围**： 由数字、小写字母和中划线（-）组成的字符串，自动生成。
    * jobId  **参数解释**： 实例复制任务ID。  **取值范围**： 不涉及
    *
    * @var string[]
    */
    protected static $setters = [
            'loadbalancerList' => 'setLoadbalancerList',
            'requestId' => 'setRequestId',
            'jobId' => 'setJobId'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * loadbalancerList  **参数解释**：新实例信息。
    * requestId  **参数解释**： 请求ID。  **取值范围**： 由数字、小写字母和中划线（-）组成的字符串，自动生成。
    * jobId  **参数解释**： 实例复制任务ID。  **取值范围**： 不涉及
    *
    * @var string[]
    */
    protected static $getters = [
            'loadbalancerList' => 'getLoadbalancerList',
            'requestId' => 'getRequestId',
            'jobId' => 'getJobId'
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
        $this->container['loadbalancerList'] = isset($data['loadbalancerList']) ? $data['loadbalancerList'] : null;
        $this->container['requestId'] = isset($data['requestId']) ? $data['requestId'] : null;
        $this->container['jobId'] = isset($data['jobId']) ? $data['jobId'] : null;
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
    * Gets loadbalancerList
    *  **参数解释**：新实例信息。
    *
    * @return \HuaweiCloud\SDK\Elb\V3\Model\CloneLoadbalancerResponseBodyLoadbalancerList[]|null
    */
    public function getLoadbalancerList()
    {
        return $this->container['loadbalancerList'];
    }

    /**
    * Sets loadbalancerList
    *
    * @param \HuaweiCloud\SDK\Elb\V3\Model\CloneLoadbalancerResponseBodyLoadbalancerList[]|null $loadbalancerList **参数解释**：新实例信息。
    *
    * @return $this
    */
    public function setLoadbalancerList($loadbalancerList)
    {
        $this->container['loadbalancerList'] = $loadbalancerList;
        return $this;
    }

    /**
    * Gets requestId
    *  **参数解释**： 请求ID。  **取值范围**： 由数字、小写字母和中划线（-）组成的字符串，自动生成。
    *
    * @return string|null
    */
    public function getRequestId()
    {
        return $this->container['requestId'];
    }

    /**
    * Sets requestId
    *
    * @param string|null $requestId **参数解释**： 请求ID。  **取值范围**： 由数字、小写字母和中划线（-）组成的字符串，自动生成。
    *
    * @return $this
    */
    public function setRequestId($requestId)
    {
        $this->container['requestId'] = $requestId;
        return $this;
    }

    /**
    * Gets jobId
    *  **参数解释**： 实例复制任务ID。  **取值范围**： 不涉及
    *
    * @return string|null
    */
    public function getJobId()
    {
        return $this->container['jobId'];
    }

    /**
    * Sets jobId
    *
    * @param string|null $jobId **参数解释**： 实例复制任务ID。  **取值范围**： 不涉及
    *
    * @return $this
    */
    public function setJobId($jobId)
    {
        $this->container['jobId'] = $jobId;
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

