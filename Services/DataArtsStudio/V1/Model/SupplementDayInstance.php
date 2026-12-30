<?php

namespace HuaweiCloud\SDK\DataArtsStudio\V1\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class SupplementDayInstance implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'SupplementDayInstance';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * id  **参数解释**： 作业实例ID。 **取值范围**： 不涉及。
    * status  **参数解释**： 作业实例状态。 **取值范围**： - running：运行中 - success：运行成功 - fail：运行失败 - waiting：等待运行 - manual-stop：取消 - pause：暂停 - freeze：冻结 - running-exception：运行异常 - skip-by-depend：跳过
    * taskId  **参数解释**： 作业ID。 **取值范围**： 不涉及。
    * taskName  **参数解释**： 作业名称。 **取值范围**： 不涉及。
    * planTime  **参数解释**： 作业实例计划执行时间，13位毫秒时间戳。 **取值范围**： 13位毫秒时间戳。
    * submitTime  **参数解释**： 作业实例提交时间，13位毫秒时间戳。 **取值范围**： 13位毫秒时间戳。
    * startTime  **参数解释**： 作业实例实际执行开始时间，13位毫秒时间戳。未开始时不返回该字段。 **取值范围**： 13位毫秒时间戳。
    * endTime  **参数解释**： 作业实例实际执行结束时间，13位毫秒时间戳。未结束时该键不返回。 **取值范围**： 13位毫秒时间戳。
    * errorJobCount  **参数解释**： 失败节点数。 **取值范围**： 大于等于0的整数。
    * scheduType  **参数解释**： 调度类型。 **取值范围**： 5表示补数据调度。
    * version  **参数解释**： 作业实例版本。 **取值范围**： 不涉及。
    * forceSuccess  **参数解释**： 作业实例是否为强制成功。 **取值范围**： true、false。
    * ignoreSuccess  **参数解释**： 作业实例是否为忽略失败成功。 **取值范围**： true、false。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'id' => 'int',
            'status' => 'string',
            'taskId' => 'int',
            'taskName' => 'string',
            'planTime' => 'int',
            'submitTime' => 'int',
            'startTime' => 'int',
            'endTime' => 'int',
            'errorJobCount' => 'int',
            'scheduType' => 'int',
            'version' => 'int',
            'forceSuccess' => 'bool',
            'ignoreSuccess' => 'bool'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * id  **参数解释**： 作业实例ID。 **取值范围**： 不涉及。
    * status  **参数解释**： 作业实例状态。 **取值范围**： - running：运行中 - success：运行成功 - fail：运行失败 - waiting：等待运行 - manual-stop：取消 - pause：暂停 - freeze：冻结 - running-exception：运行异常 - skip-by-depend：跳过
    * taskId  **参数解释**： 作业ID。 **取值范围**： 不涉及。
    * taskName  **参数解释**： 作业名称。 **取值范围**： 不涉及。
    * planTime  **参数解释**： 作业实例计划执行时间，13位毫秒时间戳。 **取值范围**： 13位毫秒时间戳。
    * submitTime  **参数解释**： 作业实例提交时间，13位毫秒时间戳。 **取值范围**： 13位毫秒时间戳。
    * startTime  **参数解释**： 作业实例实际执行开始时间，13位毫秒时间戳。未开始时不返回该字段。 **取值范围**： 13位毫秒时间戳。
    * endTime  **参数解释**： 作业实例实际执行结束时间，13位毫秒时间戳。未结束时该键不返回。 **取值范围**： 13位毫秒时间戳。
    * errorJobCount  **参数解释**： 失败节点数。 **取值范围**： 大于等于0的整数。
    * scheduType  **参数解释**： 调度类型。 **取值范围**： 5表示补数据调度。
    * version  **参数解释**： 作业实例版本。 **取值范围**： 不涉及。
    * forceSuccess  **参数解释**： 作业实例是否为强制成功。 **取值范围**： true、false。
    * ignoreSuccess  **参数解释**： 作业实例是否为忽略失败成功。 **取值范围**： true、false。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'id' => 'int64',
        'status' => null,
        'taskId' => 'int64',
        'taskName' => null,
        'planTime' => 'int64',
        'submitTime' => 'int64',
        'startTime' => 'int64',
        'endTime' => 'int64',
        'errorJobCount' => 'int32',
        'scheduType' => 'int32',
        'version' => 'int32',
        'forceSuccess' => null,
        'ignoreSuccess' => null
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
    * id  **参数解释**： 作业实例ID。 **取值范围**： 不涉及。
    * status  **参数解释**： 作业实例状态。 **取值范围**： - running：运行中 - success：运行成功 - fail：运行失败 - waiting：等待运行 - manual-stop：取消 - pause：暂停 - freeze：冻结 - running-exception：运行异常 - skip-by-depend：跳过
    * taskId  **参数解释**： 作业ID。 **取值范围**： 不涉及。
    * taskName  **参数解释**： 作业名称。 **取值范围**： 不涉及。
    * planTime  **参数解释**： 作业实例计划执行时间，13位毫秒时间戳。 **取值范围**： 13位毫秒时间戳。
    * submitTime  **参数解释**： 作业实例提交时间，13位毫秒时间戳。 **取值范围**： 13位毫秒时间戳。
    * startTime  **参数解释**： 作业实例实际执行开始时间，13位毫秒时间戳。未开始时不返回该字段。 **取值范围**： 13位毫秒时间戳。
    * endTime  **参数解释**： 作业实例实际执行结束时间，13位毫秒时间戳。未结束时该键不返回。 **取值范围**： 13位毫秒时间戳。
    * errorJobCount  **参数解释**： 失败节点数。 **取值范围**： 大于等于0的整数。
    * scheduType  **参数解释**： 调度类型。 **取值范围**： 5表示补数据调度。
    * version  **参数解释**： 作业实例版本。 **取值范围**： 不涉及。
    * forceSuccess  **参数解释**： 作业实例是否为强制成功。 **取值范围**： true、false。
    * ignoreSuccess  **参数解释**： 作业实例是否为忽略失败成功。 **取值范围**： true、false。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'id' => 'id',
            'status' => 'status',
            'taskId' => 'task_id',
            'taskName' => 'task_name',
            'planTime' => 'plan_time',
            'submitTime' => 'submit_time',
            'startTime' => 'start_time',
            'endTime' => 'end_time',
            'errorJobCount' => 'error_job_count',
            'scheduType' => 'schedu_type',
            'version' => 'version',
            'forceSuccess' => 'force_success',
            'ignoreSuccess' => 'ignore_success'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * id  **参数解释**： 作业实例ID。 **取值范围**： 不涉及。
    * status  **参数解释**： 作业实例状态。 **取值范围**： - running：运行中 - success：运行成功 - fail：运行失败 - waiting：等待运行 - manual-stop：取消 - pause：暂停 - freeze：冻结 - running-exception：运行异常 - skip-by-depend：跳过
    * taskId  **参数解释**： 作业ID。 **取值范围**： 不涉及。
    * taskName  **参数解释**： 作业名称。 **取值范围**： 不涉及。
    * planTime  **参数解释**： 作业实例计划执行时间，13位毫秒时间戳。 **取值范围**： 13位毫秒时间戳。
    * submitTime  **参数解释**： 作业实例提交时间，13位毫秒时间戳。 **取值范围**： 13位毫秒时间戳。
    * startTime  **参数解释**： 作业实例实际执行开始时间，13位毫秒时间戳。未开始时不返回该字段。 **取值范围**： 13位毫秒时间戳。
    * endTime  **参数解释**： 作业实例实际执行结束时间，13位毫秒时间戳。未结束时该键不返回。 **取值范围**： 13位毫秒时间戳。
    * errorJobCount  **参数解释**： 失败节点数。 **取值范围**： 大于等于0的整数。
    * scheduType  **参数解释**： 调度类型。 **取值范围**： 5表示补数据调度。
    * version  **参数解释**： 作业实例版本。 **取值范围**： 不涉及。
    * forceSuccess  **参数解释**： 作业实例是否为强制成功。 **取值范围**： true、false。
    * ignoreSuccess  **参数解释**： 作业实例是否为忽略失败成功。 **取值范围**： true、false。
    *
    * @var string[]
    */
    protected static $setters = [
            'id' => 'setId',
            'status' => 'setStatus',
            'taskId' => 'setTaskId',
            'taskName' => 'setTaskName',
            'planTime' => 'setPlanTime',
            'submitTime' => 'setSubmitTime',
            'startTime' => 'setStartTime',
            'endTime' => 'setEndTime',
            'errorJobCount' => 'setErrorJobCount',
            'scheduType' => 'setScheduType',
            'version' => 'setVersion',
            'forceSuccess' => 'setForceSuccess',
            'ignoreSuccess' => 'setIgnoreSuccess'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * id  **参数解释**： 作业实例ID。 **取值范围**： 不涉及。
    * status  **参数解释**： 作业实例状态。 **取值范围**： - running：运行中 - success：运行成功 - fail：运行失败 - waiting：等待运行 - manual-stop：取消 - pause：暂停 - freeze：冻结 - running-exception：运行异常 - skip-by-depend：跳过
    * taskId  **参数解释**： 作业ID。 **取值范围**： 不涉及。
    * taskName  **参数解释**： 作业名称。 **取值范围**： 不涉及。
    * planTime  **参数解释**： 作业实例计划执行时间，13位毫秒时间戳。 **取值范围**： 13位毫秒时间戳。
    * submitTime  **参数解释**： 作业实例提交时间，13位毫秒时间戳。 **取值范围**： 13位毫秒时间戳。
    * startTime  **参数解释**： 作业实例实际执行开始时间，13位毫秒时间戳。未开始时不返回该字段。 **取值范围**： 13位毫秒时间戳。
    * endTime  **参数解释**： 作业实例实际执行结束时间，13位毫秒时间戳。未结束时该键不返回。 **取值范围**： 13位毫秒时间戳。
    * errorJobCount  **参数解释**： 失败节点数。 **取值范围**： 大于等于0的整数。
    * scheduType  **参数解释**： 调度类型。 **取值范围**： 5表示补数据调度。
    * version  **参数解释**： 作业实例版本。 **取值范围**： 不涉及。
    * forceSuccess  **参数解释**： 作业实例是否为强制成功。 **取值范围**： true、false。
    * ignoreSuccess  **参数解释**： 作业实例是否为忽略失败成功。 **取值范围**： true、false。
    *
    * @var string[]
    */
    protected static $getters = [
            'id' => 'getId',
            'status' => 'getStatus',
            'taskId' => 'getTaskId',
            'taskName' => 'getTaskName',
            'planTime' => 'getPlanTime',
            'submitTime' => 'getSubmitTime',
            'startTime' => 'getStartTime',
            'endTime' => 'getEndTime',
            'errorJobCount' => 'getErrorJobCount',
            'scheduType' => 'getScheduType',
            'version' => 'getVersion',
            'forceSuccess' => 'getForceSuccess',
            'ignoreSuccess' => 'getIgnoreSuccess'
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
        $this->container['id'] = isset($data['id']) ? $data['id'] : null;
        $this->container['status'] = isset($data['status']) ? $data['status'] : null;
        $this->container['taskId'] = isset($data['taskId']) ? $data['taskId'] : null;
        $this->container['taskName'] = isset($data['taskName']) ? $data['taskName'] : null;
        $this->container['planTime'] = isset($data['planTime']) ? $data['planTime'] : null;
        $this->container['submitTime'] = isset($data['submitTime']) ? $data['submitTime'] : null;
        $this->container['startTime'] = isset($data['startTime']) ? $data['startTime'] : null;
        $this->container['endTime'] = isset($data['endTime']) ? $data['endTime'] : null;
        $this->container['errorJobCount'] = isset($data['errorJobCount']) ? $data['errorJobCount'] : null;
        $this->container['scheduType'] = isset($data['scheduType']) ? $data['scheduType'] : null;
        $this->container['version'] = isset($data['version']) ? $data['version'] : null;
        $this->container['forceSuccess'] = isset($data['forceSuccess']) ? $data['forceSuccess'] : null;
        $this->container['ignoreSuccess'] = isset($data['ignoreSuccess']) ? $data['ignoreSuccess'] : null;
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
    * Gets id
    *  **参数解释**： 作业实例ID。 **取值范围**： 不涉及。
    *
    * @return int|null
    */
    public function getId()
    {
        return $this->container['id'];
    }

    /**
    * Sets id
    *
    * @param int|null $id **参数解释**： 作业实例ID。 **取值范围**： 不涉及。
    *
    * @return $this
    */
    public function setId($id)
    {
        $this->container['id'] = $id;
        return $this;
    }

    /**
    * Gets status
    *  **参数解释**： 作业实例状态。 **取值范围**： - running：运行中 - success：运行成功 - fail：运行失败 - waiting：等待运行 - manual-stop：取消 - pause：暂停 - freeze：冻结 - running-exception：运行异常 - skip-by-depend：跳过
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
    * @param string|null $status **参数解释**： 作业实例状态。 **取值范围**： - running：运行中 - success：运行成功 - fail：运行失败 - waiting：等待运行 - manual-stop：取消 - pause：暂停 - freeze：冻结 - running-exception：运行异常 - skip-by-depend：跳过
    *
    * @return $this
    */
    public function setStatus($status)
    {
        $this->container['status'] = $status;
        return $this;
    }

    /**
    * Gets taskId
    *  **参数解释**： 作业ID。 **取值范围**： 不涉及。
    *
    * @return int|null
    */
    public function getTaskId()
    {
        return $this->container['taskId'];
    }

    /**
    * Sets taskId
    *
    * @param int|null $taskId **参数解释**： 作业ID。 **取值范围**： 不涉及。
    *
    * @return $this
    */
    public function setTaskId($taskId)
    {
        $this->container['taskId'] = $taskId;
        return $this;
    }

    /**
    * Gets taskName
    *  **参数解释**： 作业名称。 **取值范围**： 不涉及。
    *
    * @return string|null
    */
    public function getTaskName()
    {
        return $this->container['taskName'];
    }

    /**
    * Sets taskName
    *
    * @param string|null $taskName **参数解释**： 作业名称。 **取值范围**： 不涉及。
    *
    * @return $this
    */
    public function setTaskName($taskName)
    {
        $this->container['taskName'] = $taskName;
        return $this;
    }

    /**
    * Gets planTime
    *  **参数解释**： 作业实例计划执行时间，13位毫秒时间戳。 **取值范围**： 13位毫秒时间戳。
    *
    * @return int|null
    */
    public function getPlanTime()
    {
        return $this->container['planTime'];
    }

    /**
    * Sets planTime
    *
    * @param int|null $planTime **参数解释**： 作业实例计划执行时间，13位毫秒时间戳。 **取值范围**： 13位毫秒时间戳。
    *
    * @return $this
    */
    public function setPlanTime($planTime)
    {
        $this->container['planTime'] = $planTime;
        return $this;
    }

    /**
    * Gets submitTime
    *  **参数解释**： 作业实例提交时间，13位毫秒时间戳。 **取值范围**： 13位毫秒时间戳。
    *
    * @return int|null
    */
    public function getSubmitTime()
    {
        return $this->container['submitTime'];
    }

    /**
    * Sets submitTime
    *
    * @param int|null $submitTime **参数解释**： 作业实例提交时间，13位毫秒时间戳。 **取值范围**： 13位毫秒时间戳。
    *
    * @return $this
    */
    public function setSubmitTime($submitTime)
    {
        $this->container['submitTime'] = $submitTime;
        return $this;
    }

    /**
    * Gets startTime
    *  **参数解释**： 作业实例实际执行开始时间，13位毫秒时间戳。未开始时不返回该字段。 **取值范围**： 13位毫秒时间戳。
    *
    * @return int|null
    */
    public function getStartTime()
    {
        return $this->container['startTime'];
    }

    /**
    * Sets startTime
    *
    * @param int|null $startTime **参数解释**： 作业实例实际执行开始时间，13位毫秒时间戳。未开始时不返回该字段。 **取值范围**： 13位毫秒时间戳。
    *
    * @return $this
    */
    public function setStartTime($startTime)
    {
        $this->container['startTime'] = $startTime;
        return $this;
    }

    /**
    * Gets endTime
    *  **参数解释**： 作业实例实际执行结束时间，13位毫秒时间戳。未结束时该键不返回。 **取值范围**： 13位毫秒时间戳。
    *
    * @return int|null
    */
    public function getEndTime()
    {
        return $this->container['endTime'];
    }

    /**
    * Sets endTime
    *
    * @param int|null $endTime **参数解释**： 作业实例实际执行结束时间，13位毫秒时间戳。未结束时该键不返回。 **取值范围**： 13位毫秒时间戳。
    *
    * @return $this
    */
    public function setEndTime($endTime)
    {
        $this->container['endTime'] = $endTime;
        return $this;
    }

    /**
    * Gets errorJobCount
    *  **参数解释**： 失败节点数。 **取值范围**： 大于等于0的整数。
    *
    * @return int|null
    */
    public function getErrorJobCount()
    {
        return $this->container['errorJobCount'];
    }

    /**
    * Sets errorJobCount
    *
    * @param int|null $errorJobCount **参数解释**： 失败节点数。 **取值范围**： 大于等于0的整数。
    *
    * @return $this
    */
    public function setErrorJobCount($errorJobCount)
    {
        $this->container['errorJobCount'] = $errorJobCount;
        return $this;
    }

    /**
    * Gets scheduType
    *  **参数解释**： 调度类型。 **取值范围**： 5表示补数据调度。
    *
    * @return int|null
    */
    public function getScheduType()
    {
        return $this->container['scheduType'];
    }

    /**
    * Sets scheduType
    *
    * @param int|null $scheduType **参数解释**： 调度类型。 **取值范围**： 5表示补数据调度。
    *
    * @return $this
    */
    public function setScheduType($scheduType)
    {
        $this->container['scheduType'] = $scheduType;
        return $this;
    }

    /**
    * Gets version
    *  **参数解释**： 作业实例版本。 **取值范围**： 不涉及。
    *
    * @return int|null
    */
    public function getVersion()
    {
        return $this->container['version'];
    }

    /**
    * Sets version
    *
    * @param int|null $version **参数解释**： 作业实例版本。 **取值范围**： 不涉及。
    *
    * @return $this
    */
    public function setVersion($version)
    {
        $this->container['version'] = $version;
        return $this;
    }

    /**
    * Gets forceSuccess
    *  **参数解释**： 作业实例是否为强制成功。 **取值范围**： true、false。
    *
    * @return bool|null
    */
    public function getForceSuccess()
    {
        return $this->container['forceSuccess'];
    }

    /**
    * Sets forceSuccess
    *
    * @param bool|null $forceSuccess **参数解释**： 作业实例是否为强制成功。 **取值范围**： true、false。
    *
    * @return $this
    */
    public function setForceSuccess($forceSuccess)
    {
        $this->container['forceSuccess'] = $forceSuccess;
        return $this;
    }

    /**
    * Gets ignoreSuccess
    *  **参数解释**： 作业实例是否为忽略失败成功。 **取值范围**： true、false。
    *
    * @return bool|null
    */
    public function getIgnoreSuccess()
    {
        return $this->container['ignoreSuccess'];
    }

    /**
    * Sets ignoreSuccess
    *
    * @param bool|null $ignoreSuccess **参数解释**： 作业实例是否为忽略失败成功。 **取值范围**： true、false。
    *
    * @return $this
    */
    public function setIgnoreSuccess($ignoreSuccess)
    {
        $this->container['ignoreSuccess'] = $ignoreSuccess;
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

