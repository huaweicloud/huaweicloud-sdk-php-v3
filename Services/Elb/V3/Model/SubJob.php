<?php

namespace HuaweiCloud\SDK\Elb\V3\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class SubJob implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'SubJob';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * status  **参数解释**：任务状态
    * beginTime  **参数解释**： 任务开始时间。格式：yyyy-MM-dd'T'HH:mm:ss，UTC时间。 **取值范围**： 不涉及。
    * endTime  **参数解释**： 任务结束时间。格式：yyyy-MM-dd'T'HH:mm:ss，UTC时间。 **取值范围**： 不涉及。
    * jobId  **参数解释**： 任务ID。 **取值范围**： 不涉及。
    * jobType  **参数解释**： 任务类型。 **取值范围**： 不涉及。
    * errorCode  **参数解释**： 任务的错误码。 **取值范围**： 不涉及。
    * errorMsg  **参数解释**： 任务的错误信息。 **取值范围**： 不涉及。
    * projectId  **参数解释**： 项目ID。 **取值范围**： 不涉及。
    * resourceId  **参数解释**： 资源ID，资源类型包括负载均衡器、监听器等。负载均衡器ID可从查询负载均衡器接口的响应中获取，监听器ID可从查询监听器接口的响应中获取。 **取值范围**： 不涉及。
    * entities  **参数解释**： 任务关联的资源列表。 **取值范围**： 不涉及
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'status' => 'string',
            'beginTime' => 'string',
            'endTime' => 'string',
            'jobId' => 'string',
            'jobType' => 'string',
            'errorCode' => 'string',
            'errorMsg' => 'string',
            'projectId' => 'string',
            'resourceId' => 'string',
            'entities' => '\HuaweiCloud\SDK\Elb\V3\Model\JobEntities[]'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * status  **参数解释**：任务状态
    * beginTime  **参数解释**： 任务开始时间。格式：yyyy-MM-dd'T'HH:mm:ss，UTC时间。 **取值范围**： 不涉及。
    * endTime  **参数解释**： 任务结束时间。格式：yyyy-MM-dd'T'HH:mm:ss，UTC时间。 **取值范围**： 不涉及。
    * jobId  **参数解释**： 任务ID。 **取值范围**： 不涉及。
    * jobType  **参数解释**： 任务类型。 **取值范围**： 不涉及。
    * errorCode  **参数解释**： 任务的错误码。 **取值范围**： 不涉及。
    * errorMsg  **参数解释**： 任务的错误信息。 **取值范围**： 不涉及。
    * projectId  **参数解释**： 项目ID。 **取值范围**： 不涉及。
    * resourceId  **参数解释**： 资源ID，资源类型包括负载均衡器、监听器等。负载均衡器ID可从查询负载均衡器接口的响应中获取，监听器ID可从查询监听器接口的响应中获取。 **取值范围**： 不涉及。
    * entities  **参数解释**： 任务关联的资源列表。 **取值范围**： 不涉及
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'status' => null,
        'beginTime' => null,
        'endTime' => null,
        'jobId' => null,
        'jobType' => null,
        'errorCode' => null,
        'errorMsg' => null,
        'projectId' => null,
        'resourceId' => null,
        'entities' => null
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
    * status  **参数解释**：任务状态
    * beginTime  **参数解释**： 任务开始时间。格式：yyyy-MM-dd'T'HH:mm:ss，UTC时间。 **取值范围**： 不涉及。
    * endTime  **参数解释**： 任务结束时间。格式：yyyy-MM-dd'T'HH:mm:ss，UTC时间。 **取值范围**： 不涉及。
    * jobId  **参数解释**： 任务ID。 **取值范围**： 不涉及。
    * jobType  **参数解释**： 任务类型。 **取值范围**： 不涉及。
    * errorCode  **参数解释**： 任务的错误码。 **取值范围**： 不涉及。
    * errorMsg  **参数解释**： 任务的错误信息。 **取值范围**： 不涉及。
    * projectId  **参数解释**： 项目ID。 **取值范围**： 不涉及。
    * resourceId  **参数解释**： 资源ID，资源类型包括负载均衡器、监听器等。负载均衡器ID可从查询负载均衡器接口的响应中获取，监听器ID可从查询监听器接口的响应中获取。 **取值范围**： 不涉及。
    * entities  **参数解释**： 任务关联的资源列表。 **取值范围**： 不涉及
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'status' => 'status',
            'beginTime' => 'begin_time',
            'endTime' => 'end_time',
            'jobId' => 'job_id',
            'jobType' => 'job_type',
            'errorCode' => 'error_code',
            'errorMsg' => 'error_msg',
            'projectId' => 'project_id',
            'resourceId' => 'resource_id',
            'entities' => 'entities'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * status  **参数解释**：任务状态
    * beginTime  **参数解释**： 任务开始时间。格式：yyyy-MM-dd'T'HH:mm:ss，UTC时间。 **取值范围**： 不涉及。
    * endTime  **参数解释**： 任务结束时间。格式：yyyy-MM-dd'T'HH:mm:ss，UTC时间。 **取值范围**： 不涉及。
    * jobId  **参数解释**： 任务ID。 **取值范围**： 不涉及。
    * jobType  **参数解释**： 任务类型。 **取值范围**： 不涉及。
    * errorCode  **参数解释**： 任务的错误码。 **取值范围**： 不涉及。
    * errorMsg  **参数解释**： 任务的错误信息。 **取值范围**： 不涉及。
    * projectId  **参数解释**： 项目ID。 **取值范围**： 不涉及。
    * resourceId  **参数解释**： 资源ID，资源类型包括负载均衡器、监听器等。负载均衡器ID可从查询负载均衡器接口的响应中获取，监听器ID可从查询监听器接口的响应中获取。 **取值范围**： 不涉及。
    * entities  **参数解释**： 任务关联的资源列表。 **取值范围**： 不涉及
    *
    * @var string[]
    */
    protected static $setters = [
            'status' => 'setStatus',
            'beginTime' => 'setBeginTime',
            'endTime' => 'setEndTime',
            'jobId' => 'setJobId',
            'jobType' => 'setJobType',
            'errorCode' => 'setErrorCode',
            'errorMsg' => 'setErrorMsg',
            'projectId' => 'setProjectId',
            'resourceId' => 'setResourceId',
            'entities' => 'setEntities'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * status  **参数解释**：任务状态
    * beginTime  **参数解释**： 任务开始时间。格式：yyyy-MM-dd'T'HH:mm:ss，UTC时间。 **取值范围**： 不涉及。
    * endTime  **参数解释**： 任务结束时间。格式：yyyy-MM-dd'T'HH:mm:ss，UTC时间。 **取值范围**： 不涉及。
    * jobId  **参数解释**： 任务ID。 **取值范围**： 不涉及。
    * jobType  **参数解释**： 任务类型。 **取值范围**： 不涉及。
    * errorCode  **参数解释**： 任务的错误码。 **取值范围**： 不涉及。
    * errorMsg  **参数解释**： 任务的错误信息。 **取值范围**： 不涉及。
    * projectId  **参数解释**： 项目ID。 **取值范围**： 不涉及。
    * resourceId  **参数解释**： 资源ID，资源类型包括负载均衡器、监听器等。负载均衡器ID可从查询负载均衡器接口的响应中获取，监听器ID可从查询监听器接口的响应中获取。 **取值范围**： 不涉及。
    * entities  **参数解释**： 任务关联的资源列表。 **取值范围**： 不涉及
    *
    * @var string[]
    */
    protected static $getters = [
            'status' => 'getStatus',
            'beginTime' => 'getBeginTime',
            'endTime' => 'getEndTime',
            'jobId' => 'getJobId',
            'jobType' => 'getJobType',
            'errorCode' => 'getErrorCode',
            'errorMsg' => 'getErrorMsg',
            'projectId' => 'getProjectId',
            'resourceId' => 'getResourceId',
            'entities' => 'getEntities'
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
    const STATUS_INIT = 'INIT';
    const STATUS_RUNNING = 'RUNNING';
    const STATUS_FAIL = 'FAIL';
    const STATUS_SUCCESS = 'SUCCESS';
    const STATUS_ROLLBACKING = 'ROLLBACKING';
    const STATUS_COMPLETE = 'COMPLETE';
    const STATUS_ROLLBACK_FAIL = 'ROLLBACK_FAIL';
    const STATUS_CANCEL = 'CANCEL';
    

    /**
    * Gets allowable values of the enum
    *
    * @return string[]
    */
    public function getStatusAllowableValues()
    {
        return [
            self::STATUS_INIT,
            self::STATUS_RUNNING,
            self::STATUS_FAIL,
            self::STATUS_SUCCESS,
            self::STATUS_ROLLBACKING,
            self::STATUS_COMPLETE,
            self::STATUS_ROLLBACK_FAIL,
            self::STATUS_CANCEL,
        ];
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
        $this->container['status'] = isset($data['status']) ? $data['status'] : null;
        $this->container['beginTime'] = isset($data['beginTime']) ? $data['beginTime'] : null;
        $this->container['endTime'] = isset($data['endTime']) ? $data['endTime'] : null;
        $this->container['jobId'] = isset($data['jobId']) ? $data['jobId'] : null;
        $this->container['jobType'] = isset($data['jobType']) ? $data['jobType'] : null;
        $this->container['errorCode'] = isset($data['errorCode']) ? $data['errorCode'] : null;
        $this->container['errorMsg'] = isset($data['errorMsg']) ? $data['errorMsg'] : null;
        $this->container['projectId'] = isset($data['projectId']) ? $data['projectId'] : null;
        $this->container['resourceId'] = isset($data['resourceId']) ? $data['resourceId'] : null;
        $this->container['entities'] = isset($data['entities']) ? $data['entities'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
            $allowedValues = $this->getStatusAllowableValues();
                if (!is_null($this->container['status']) && !in_array($this->container['status'], $allowedValues, true)) {
                $invalidProperties[] = sprintf(
                "invalid value for 'status', must be one of '%s'",
                implode("', '", $allowedValues)
                );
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
    * Gets status
    *  **参数解释**：任务状态
    *
    * @return string|null
    */
    public function getStatus()
    {
        return $this->container['status'];
    }

    /**
    * Sets status
    *
    * @param string|null $status **参数解释**：任务状态
    *
    * @return $this
    */
    public function setStatus($status)
    {
        $this->container['status'] = $status;
        return $this;
    }

    /**
    * Gets beginTime
    *  **参数解释**： 任务开始时间。格式：yyyy-MM-dd'T'HH:mm:ss，UTC时间。 **取值范围**： 不涉及。
    *
    * @return string|null
    */
    public function getBeginTime()
    {
        return $this->container['beginTime'];
    }

    /**
    * Sets beginTime
    *
    * @param string|null $beginTime **参数解释**： 任务开始时间。格式：yyyy-MM-dd'T'HH:mm:ss，UTC时间。 **取值范围**： 不涉及。
    *
    * @return $this
    */
    public function setBeginTime($beginTime)
    {
        $this->container['beginTime'] = $beginTime;
        return $this;
    }

    /**
    * Gets endTime
    *  **参数解释**： 任务结束时间。格式：yyyy-MM-dd'T'HH:mm:ss，UTC时间。 **取值范围**： 不涉及。
    *
    * @return string|null
    */
    public function getEndTime()
    {
        return $this->container['endTime'];
    }

    /**
    * Sets endTime
    *
    * @param string|null $endTime **参数解释**： 任务结束时间。格式：yyyy-MM-dd'T'HH:mm:ss，UTC时间。 **取值范围**： 不涉及。
    *
    * @return $this
    */
    public function setEndTime($endTime)
    {
        $this->container['endTime'] = $endTime;
        return $this;
    }

    /**
    * Gets jobId
    *  **参数解释**： 任务ID。 **取值范围**： 不涉及。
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
    * @param string|null $jobId **参数解释**： 任务ID。 **取值范围**： 不涉及。
    *
    * @return $this
    */
    public function setJobId($jobId)
    {
        $this->container['jobId'] = $jobId;
        return $this;
    }

    /**
    * Gets jobType
    *  **参数解释**： 任务类型。 **取值范围**： 不涉及。
    *
    * @return string|null
    */
    public function getJobType()
    {
        return $this->container['jobType'];
    }

    /**
    * Sets jobType
    *
    * @param string|null $jobType **参数解释**： 任务类型。 **取值范围**： 不涉及。
    *
    * @return $this
    */
    public function setJobType($jobType)
    {
        $this->container['jobType'] = $jobType;
        return $this;
    }

    /**
    * Gets errorCode
    *  **参数解释**： 任务的错误码。 **取值范围**： 不涉及。
    *
    * @return string|null
    */
    public function getErrorCode()
    {
        return $this->container['errorCode'];
    }

    /**
    * Sets errorCode
    *
    * @param string|null $errorCode **参数解释**： 任务的错误码。 **取值范围**： 不涉及。
    *
    * @return $this
    */
    public function setErrorCode($errorCode)
    {
        $this->container['errorCode'] = $errorCode;
        return $this;
    }

    /**
    * Gets errorMsg
    *  **参数解释**： 任务的错误信息。 **取值范围**： 不涉及。
    *
    * @return string|null
    */
    public function getErrorMsg()
    {
        return $this->container['errorMsg'];
    }

    /**
    * Sets errorMsg
    *
    * @param string|null $errorMsg **参数解释**： 任务的错误信息。 **取值范围**： 不涉及。
    *
    * @return $this
    */
    public function setErrorMsg($errorMsg)
    {
        $this->container['errorMsg'] = $errorMsg;
        return $this;
    }

    /**
    * Gets projectId
    *  **参数解释**： 项目ID。 **取值范围**： 不涉及。
    *
    * @return string|null
    */
    public function getProjectId()
    {
        return $this->container['projectId'];
    }

    /**
    * Sets projectId
    *
    * @param string|null $projectId **参数解释**： 项目ID。 **取值范围**： 不涉及。
    *
    * @return $this
    */
    public function setProjectId($projectId)
    {
        $this->container['projectId'] = $projectId;
        return $this;
    }

    /**
    * Gets resourceId
    *  **参数解释**： 资源ID，资源类型包括负载均衡器、监听器等。负载均衡器ID可从查询负载均衡器接口的响应中获取，监听器ID可从查询监听器接口的响应中获取。 **取值范围**： 不涉及。
    *
    * @return string|null
    */
    public function getResourceId()
    {
        return $this->container['resourceId'];
    }

    /**
    * Sets resourceId
    *
    * @param string|null $resourceId **参数解释**： 资源ID，资源类型包括负载均衡器、监听器等。负载均衡器ID可从查询负载均衡器接口的响应中获取，监听器ID可从查询监听器接口的响应中获取。 **取值范围**： 不涉及。
    *
    * @return $this
    */
    public function setResourceId($resourceId)
    {
        $this->container['resourceId'] = $resourceId;
        return $this;
    }

    /**
    * Gets entities
    *  **参数解释**： 任务关联的资源列表。 **取值范围**： 不涉及
    *
    * @return \HuaweiCloud\SDK\Elb\V3\Model\JobEntities[]|null
    */
    public function getEntities()
    {
        return $this->container['entities'];
    }

    /**
    * Sets entities
    *
    * @param \HuaweiCloud\SDK\Elb\V3\Model\JobEntities[]|null $entities **参数解释**： 任务关联的资源列表。 **取值范围**： 不涉及
    *
    * @return $this
    */
    public function setEntities($entities)
    {
        $this->container['entities'] = $entities;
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

