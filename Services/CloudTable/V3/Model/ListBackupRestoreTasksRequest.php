<?php

namespace HuaweiCloud\SDK\CloudTable\V3\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class ListBackupRestoreTasksRequest implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'ListBackupRestoreTasksRequest';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * projectId  **参数解释**：项目编号。获取方法，请参见[获取项目ID](https://support.huaweicloud.com/api-cloudtable/cloudtable_api_0013.html)。 **约束限制**：不涉及 **取值范围**：只能由英文字母和数字组成，且长度为1-64个字符。 **默认取值**：不涉及
    * clusterId  **参数解释**：集群ID。获取方法，请参见[获取集群ID](cloudtable_api_0016.html)。 **约束限制**：不涉及 **取值范围**：只能由英文字母、数字以及“-”组成，且长度为1-64个字符。 **默认取值**：不涉及
    * xLanguage  **参数解释**：语言类型。 **约束限制**：不涉及 **取值范围**： - zh-cn：中文 - en-us：英文  **默认取值**：en-us。
    * contentType  **参数解释**：请求内容类型。 **约束限制**：不涉及 **取值范围**：application/json。 **默认取值**：不涉及
    * limit  **参数解释**：每页返回的数据条数，用于分页控制。 **约束限制**：不涉及 **取值范围**：1到100之间（含1和100）的整数。 **默认取值**：10。
    * offset  **参数解释**：分页偏移量，从0开始。 **约束限制**：不涉及 **取值范围**：大于等于0。 **默认取值**：0。
    * taskType  **参数解释**：任务类型筛选，不传表示查询所有类型。 **约束限制**：不涉及 **取值范围**： - BACKUP：备份任务 - RESTORE：恢复任务  **默认取值**：不涉及
    * taskId  **参数解释**：任务ID筛选。 **约束限制**：不涉及 **取值范围**：由英文字母、数字以及“-”组成，且长度为1-64个字符。 **默认取值**：不涉及
    * sortKey  **参数解释**：排序字段。 **约束限制**：不涉及 **取值范围**： - start_time：开始时间 - end_time：结束时间  **默认取值**：start_time
    * sortDir  **参数解释**：排序方向。 **约束限制**：不涉及 **取值范围**： - asc：升序 - desc：降序  **默认取值**：desc。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'projectId' => 'string',
            'clusterId' => 'string',
            'xLanguage' => 'string',
            'contentType' => 'string',
            'limit' => 'int',
            'offset' => 'int',
            'taskType' => 'string',
            'taskId' => 'string',
            'sortKey' => 'string',
            'sortDir' => 'string'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * projectId  **参数解释**：项目编号。获取方法，请参见[获取项目ID](https://support.huaweicloud.com/api-cloudtable/cloudtable_api_0013.html)。 **约束限制**：不涉及 **取值范围**：只能由英文字母和数字组成，且长度为1-64个字符。 **默认取值**：不涉及
    * clusterId  **参数解释**：集群ID。获取方法，请参见[获取集群ID](cloudtable_api_0016.html)。 **约束限制**：不涉及 **取值范围**：只能由英文字母、数字以及“-”组成，且长度为1-64个字符。 **默认取值**：不涉及
    * xLanguage  **参数解释**：语言类型。 **约束限制**：不涉及 **取值范围**： - zh-cn：中文 - en-us：英文  **默认取值**：en-us。
    * contentType  **参数解释**：请求内容类型。 **约束限制**：不涉及 **取值范围**：application/json。 **默认取值**：不涉及
    * limit  **参数解释**：每页返回的数据条数，用于分页控制。 **约束限制**：不涉及 **取值范围**：1到100之间（含1和100）的整数。 **默认取值**：10。
    * offset  **参数解释**：分页偏移量，从0开始。 **约束限制**：不涉及 **取值范围**：大于等于0。 **默认取值**：0。
    * taskType  **参数解释**：任务类型筛选，不传表示查询所有类型。 **约束限制**：不涉及 **取值范围**： - BACKUP：备份任务 - RESTORE：恢复任务  **默认取值**：不涉及
    * taskId  **参数解释**：任务ID筛选。 **约束限制**：不涉及 **取值范围**：由英文字母、数字以及“-”组成，且长度为1-64个字符。 **默认取值**：不涉及
    * sortKey  **参数解释**：排序字段。 **约束限制**：不涉及 **取值范围**： - start_time：开始时间 - end_time：结束时间  **默认取值**：start_time
    * sortDir  **参数解释**：排序方向。 **约束限制**：不涉及 **取值范围**： - asc：升序 - desc：降序  **默认取值**：desc。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'projectId' => null,
        'clusterId' => null,
        'xLanguage' => null,
        'contentType' => null,
        'limit' => 'int32',
        'offset' => 'int32',
        'taskType' => null,
        'taskId' => null,
        'sortKey' => null,
        'sortDir' => null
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
    * projectId  **参数解释**：项目编号。获取方法，请参见[获取项目ID](https://support.huaweicloud.com/api-cloudtable/cloudtable_api_0013.html)。 **约束限制**：不涉及 **取值范围**：只能由英文字母和数字组成，且长度为1-64个字符。 **默认取值**：不涉及
    * clusterId  **参数解释**：集群ID。获取方法，请参见[获取集群ID](cloudtable_api_0016.html)。 **约束限制**：不涉及 **取值范围**：只能由英文字母、数字以及“-”组成，且长度为1-64个字符。 **默认取值**：不涉及
    * xLanguage  **参数解释**：语言类型。 **约束限制**：不涉及 **取值范围**： - zh-cn：中文 - en-us：英文  **默认取值**：en-us。
    * contentType  **参数解释**：请求内容类型。 **约束限制**：不涉及 **取值范围**：application/json。 **默认取值**：不涉及
    * limit  **参数解释**：每页返回的数据条数，用于分页控制。 **约束限制**：不涉及 **取值范围**：1到100之间（含1和100）的整数。 **默认取值**：10。
    * offset  **参数解释**：分页偏移量，从0开始。 **约束限制**：不涉及 **取值范围**：大于等于0。 **默认取值**：0。
    * taskType  **参数解释**：任务类型筛选，不传表示查询所有类型。 **约束限制**：不涉及 **取值范围**： - BACKUP：备份任务 - RESTORE：恢复任务  **默认取值**：不涉及
    * taskId  **参数解释**：任务ID筛选。 **约束限制**：不涉及 **取值范围**：由英文字母、数字以及“-”组成，且长度为1-64个字符。 **默认取值**：不涉及
    * sortKey  **参数解释**：排序字段。 **约束限制**：不涉及 **取值范围**： - start_time：开始时间 - end_time：结束时间  **默认取值**：start_time
    * sortDir  **参数解释**：排序方向。 **约束限制**：不涉及 **取值范围**： - asc：升序 - desc：降序  **默认取值**：desc。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'projectId' => 'project_id',
            'clusterId' => 'cluster_id',
            'xLanguage' => 'X-Language',
            'contentType' => 'Content-Type',
            'limit' => 'limit',
            'offset' => 'offset',
            'taskType' => 'task_type',
            'taskId' => 'task_id',
            'sortKey' => 'sort_key',
            'sortDir' => 'sort_dir'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * projectId  **参数解释**：项目编号。获取方法，请参见[获取项目ID](https://support.huaweicloud.com/api-cloudtable/cloudtable_api_0013.html)。 **约束限制**：不涉及 **取值范围**：只能由英文字母和数字组成，且长度为1-64个字符。 **默认取值**：不涉及
    * clusterId  **参数解释**：集群ID。获取方法，请参见[获取集群ID](cloudtable_api_0016.html)。 **约束限制**：不涉及 **取值范围**：只能由英文字母、数字以及“-”组成，且长度为1-64个字符。 **默认取值**：不涉及
    * xLanguage  **参数解释**：语言类型。 **约束限制**：不涉及 **取值范围**： - zh-cn：中文 - en-us：英文  **默认取值**：en-us。
    * contentType  **参数解释**：请求内容类型。 **约束限制**：不涉及 **取值范围**：application/json。 **默认取值**：不涉及
    * limit  **参数解释**：每页返回的数据条数，用于分页控制。 **约束限制**：不涉及 **取值范围**：1到100之间（含1和100）的整数。 **默认取值**：10。
    * offset  **参数解释**：分页偏移量，从0开始。 **约束限制**：不涉及 **取值范围**：大于等于0。 **默认取值**：0。
    * taskType  **参数解释**：任务类型筛选，不传表示查询所有类型。 **约束限制**：不涉及 **取值范围**： - BACKUP：备份任务 - RESTORE：恢复任务  **默认取值**：不涉及
    * taskId  **参数解释**：任务ID筛选。 **约束限制**：不涉及 **取值范围**：由英文字母、数字以及“-”组成，且长度为1-64个字符。 **默认取值**：不涉及
    * sortKey  **参数解释**：排序字段。 **约束限制**：不涉及 **取值范围**： - start_time：开始时间 - end_time：结束时间  **默认取值**：start_time
    * sortDir  **参数解释**：排序方向。 **约束限制**：不涉及 **取值范围**： - asc：升序 - desc：降序  **默认取值**：desc。
    *
    * @var string[]
    */
    protected static $setters = [
            'projectId' => 'setProjectId',
            'clusterId' => 'setClusterId',
            'xLanguage' => 'setXLanguage',
            'contentType' => 'setContentType',
            'limit' => 'setLimit',
            'offset' => 'setOffset',
            'taskType' => 'setTaskType',
            'taskId' => 'setTaskId',
            'sortKey' => 'setSortKey',
            'sortDir' => 'setSortDir'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * projectId  **参数解释**：项目编号。获取方法，请参见[获取项目ID](https://support.huaweicloud.com/api-cloudtable/cloudtable_api_0013.html)。 **约束限制**：不涉及 **取值范围**：只能由英文字母和数字组成，且长度为1-64个字符。 **默认取值**：不涉及
    * clusterId  **参数解释**：集群ID。获取方法，请参见[获取集群ID](cloudtable_api_0016.html)。 **约束限制**：不涉及 **取值范围**：只能由英文字母、数字以及“-”组成，且长度为1-64个字符。 **默认取值**：不涉及
    * xLanguage  **参数解释**：语言类型。 **约束限制**：不涉及 **取值范围**： - zh-cn：中文 - en-us：英文  **默认取值**：en-us。
    * contentType  **参数解释**：请求内容类型。 **约束限制**：不涉及 **取值范围**：application/json。 **默认取值**：不涉及
    * limit  **参数解释**：每页返回的数据条数，用于分页控制。 **约束限制**：不涉及 **取值范围**：1到100之间（含1和100）的整数。 **默认取值**：10。
    * offset  **参数解释**：分页偏移量，从0开始。 **约束限制**：不涉及 **取值范围**：大于等于0。 **默认取值**：0。
    * taskType  **参数解释**：任务类型筛选，不传表示查询所有类型。 **约束限制**：不涉及 **取值范围**： - BACKUP：备份任务 - RESTORE：恢复任务  **默认取值**：不涉及
    * taskId  **参数解释**：任务ID筛选。 **约束限制**：不涉及 **取值范围**：由英文字母、数字以及“-”组成，且长度为1-64个字符。 **默认取值**：不涉及
    * sortKey  **参数解释**：排序字段。 **约束限制**：不涉及 **取值范围**： - start_time：开始时间 - end_time：结束时间  **默认取值**：start_time
    * sortDir  **参数解释**：排序方向。 **约束限制**：不涉及 **取值范围**： - asc：升序 - desc：降序  **默认取值**：desc。
    *
    * @var string[]
    */
    protected static $getters = [
            'projectId' => 'getProjectId',
            'clusterId' => 'getClusterId',
            'xLanguage' => 'getXLanguage',
            'contentType' => 'getContentType',
            'limit' => 'getLimit',
            'offset' => 'getOffset',
            'taskType' => 'getTaskType',
            'taskId' => 'getTaskId',
            'sortKey' => 'getSortKey',
            'sortDir' => 'getSortDir'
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
    const X_LANGUAGE_ZH_CN = 'zh-cn';
    const X_LANGUAGE_EN_US = 'en-us';
    const CONTENT_TYPE_APPLICATION_JSON = 'application/json';
    const SORT_KEY_START_TIME = 'start_time';
    const SORT_KEY_END_TIME = 'end_time';
    const SORT_DIR_ASC = 'asc';
    const SORT_DIR_DESC = 'desc';
    

    /**
    * Gets allowable values of the enum
    *
    * @return string[]
    */
    public function getXLanguageAllowableValues()
    {
        return [
            self::X_LANGUAGE_ZH_CN,
            self::X_LANGUAGE_EN_US,
        ];
    }

    /**
    * Gets allowable values of the enum
    *
    * @return string[]
    */
    public function getContentTypeAllowableValues()
    {
        return [
            self::CONTENT_TYPE_APPLICATION_JSON,
        ];
    }

    /**
    * Gets allowable values of the enum
    *
    * @return string[]
    */
    public function getSortKeyAllowableValues()
    {
        return [
            self::SORT_KEY_START_TIME,
            self::SORT_KEY_END_TIME,
        ];
    }

    /**
    * Gets allowable values of the enum
    *
    * @return string[]
    */
    public function getSortDirAllowableValues()
    {
        return [
            self::SORT_DIR_ASC,
            self::SORT_DIR_DESC,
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
        $this->container['projectId'] = isset($data['projectId']) ? $data['projectId'] : null;
        $this->container['clusterId'] = isset($data['clusterId']) ? $data['clusterId'] : null;
        $this->container['xLanguage'] = isset($data['xLanguage']) ? $data['xLanguage'] : null;
        $this->container['contentType'] = isset($data['contentType']) ? $data['contentType'] : null;
        $this->container['limit'] = isset($data['limit']) ? $data['limit'] : null;
        $this->container['offset'] = isset($data['offset']) ? $data['offset'] : null;
        $this->container['taskType'] = isset($data['taskType']) ? $data['taskType'] : null;
        $this->container['taskId'] = isset($data['taskId']) ? $data['taskId'] : null;
        $this->container['sortKey'] = isset($data['sortKey']) ? $data['sortKey'] : null;
        $this->container['sortDir'] = isset($data['sortDir']) ? $data['sortDir'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
        if ($this->container['projectId'] === null) {
            $invalidProperties[] = "'projectId' can't be null";
        }
            if ((mb_strlen($this->container['projectId']) > 255)) {
                $invalidProperties[] = "invalid value for 'projectId', the character length must be smaller than or equal to 255.";
            }
            if ((mb_strlen($this->container['projectId']) < 1)) {
                $invalidProperties[] = "invalid value for 'projectId', the character length must be bigger than or equal to 1.";
            }
            if (!preg_match("/^[a-zA-Z0-9_-]{1,255}$/", $this->container['projectId'])) {
                $invalidProperties[] = "invalid value for 'projectId', must be conform to the pattern /^[a-zA-Z0-9_-]{1,255}$/.";
            }
        if ($this->container['clusterId'] === null) {
            $invalidProperties[] = "'clusterId' can't be null";
        }
            if ((mb_strlen($this->container['clusterId']) > 255)) {
                $invalidProperties[] = "invalid value for 'clusterId', the character length must be smaller than or equal to 255.";
            }
            if ((mb_strlen($this->container['clusterId']) < 1)) {
                $invalidProperties[] = "invalid value for 'clusterId', the character length must be bigger than or equal to 1.";
            }
            if (!preg_match("/^[a-zA-Z0-9_-]{1,255}$/", $this->container['clusterId'])) {
                $invalidProperties[] = "invalid value for 'clusterId', must be conform to the pattern /^[a-zA-Z0-9_-]{1,255}$/.";
            }
            $allowedValues = $this->getXLanguageAllowableValues();
                if (!is_null($this->container['xLanguage']) && !in_array($this->container['xLanguage'], $allowedValues, true)) {
                $invalidProperties[] = sprintf(
                "invalid value for 'xLanguage', must be one of '%s'",
                implode("', '", $allowedValues)
                );
            }

        if ($this->container['contentType'] === null) {
            $invalidProperties[] = "'contentType' can't be null";
        }
            $allowedValues = $this->getContentTypeAllowableValues();
                if (!is_null($this->container['contentType']) && !in_array($this->container['contentType'], $allowedValues, true)) {
                $invalidProperties[] = sprintf(
                "invalid value for 'contentType', must be one of '%s'",
                implode("', '", $allowedValues)
                );
            }

            if (!is_null($this->container['limit']) && ($this->container['limit'] > 100)) {
                $invalidProperties[] = "invalid value for 'limit', must be smaller than or equal to 100.";
            }
            if (!is_null($this->container['limit']) && ($this->container['limit'] < 1)) {
                $invalidProperties[] = "invalid value for 'limit', must be bigger than or equal to 1.";
            }
            if (!is_null($this->container['offset']) && ($this->container['offset'] > 2147483647)) {
                $invalidProperties[] = "invalid value for 'offset', must be smaller than or equal to 2147483647.";
            }
            if (!is_null($this->container['offset']) && ($this->container['offset'] < 0)) {
                $invalidProperties[] = "invalid value for 'offset', must be bigger than or equal to 0.";
            }
            if (!is_null($this->container['taskType']) && (mb_strlen($this->container['taskType']) > 255)) {
                $invalidProperties[] = "invalid value for 'taskType', the character length must be smaller than or equal to 255.";
            }
            if (!is_null($this->container['taskType']) && (mb_strlen($this->container['taskType']) < 1)) {
                $invalidProperties[] = "invalid value for 'taskType', the character length must be bigger than or equal to 1.";
            }
            if (!is_null($this->container['taskId']) && (mb_strlen($this->container['taskId']) > 255)) {
                $invalidProperties[] = "invalid value for 'taskId', the character length must be smaller than or equal to 255.";
            }
            if (!is_null($this->container['taskId']) && (mb_strlen($this->container['taskId']) < 1)) {
                $invalidProperties[] = "invalid value for 'taskId', the character length must be bigger than or equal to 1.";
            }
            if (!is_null($this->container['taskId']) && !preg_match("/^[a-zA-Z0-9_-]{1,255}$/", $this->container['taskId'])) {
                $invalidProperties[] = "invalid value for 'taskId', must be conform to the pattern /^[a-zA-Z0-9_-]{1,255}$/.";
            }
            $allowedValues = $this->getSortKeyAllowableValues();
                if (!is_null($this->container['sortKey']) && !in_array($this->container['sortKey'], $allowedValues, true)) {
                $invalidProperties[] = sprintf(
                "invalid value for 'sortKey', must be one of '%s'",
                implode("', '", $allowedValues)
                );
            }

            $allowedValues = $this->getSortDirAllowableValues();
                if (!is_null($this->container['sortDir']) && !in_array($this->container['sortDir'], $allowedValues, true)) {
                $invalidProperties[] = sprintf(
                "invalid value for 'sortDir', must be one of '%s'",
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
    * Gets projectId
    *  **参数解释**：项目编号。获取方法，请参见[获取项目ID](https://support.huaweicloud.com/api-cloudtable/cloudtable_api_0013.html)。 **约束限制**：不涉及 **取值范围**：只能由英文字母和数字组成，且长度为1-64个字符。 **默认取值**：不涉及
    *
    * @return string
    */
    public function getProjectId()
    {
        return $this->container['projectId'];
    }

    /**
    * Sets projectId
    *
    * @param string $projectId **参数解释**：项目编号。获取方法，请参见[获取项目ID](https://support.huaweicloud.com/api-cloudtable/cloudtable_api_0013.html)。 **约束限制**：不涉及 **取值范围**：只能由英文字母和数字组成，且长度为1-64个字符。 **默认取值**：不涉及
    *
    * @return $this
    */
    public function setProjectId($projectId)
    {
        $this->container['projectId'] = $projectId;
        return $this;
    }

    /**
    * Gets clusterId
    *  **参数解释**：集群ID。获取方法，请参见[获取集群ID](cloudtable_api_0016.html)。 **约束限制**：不涉及 **取值范围**：只能由英文字母、数字以及“-”组成，且长度为1-64个字符。 **默认取值**：不涉及
    *
    * @return string
    */
    public function getClusterId()
    {
        return $this->container['clusterId'];
    }

    /**
    * Sets clusterId
    *
    * @param string $clusterId **参数解释**：集群ID。获取方法，请参见[获取集群ID](cloudtable_api_0016.html)。 **约束限制**：不涉及 **取值范围**：只能由英文字母、数字以及“-”组成，且长度为1-64个字符。 **默认取值**：不涉及
    *
    * @return $this
    */
    public function setClusterId($clusterId)
    {
        $this->container['clusterId'] = $clusterId;
        return $this;
    }

    /**
    * Gets xLanguage
    *  **参数解释**：语言类型。 **约束限制**：不涉及 **取值范围**： - zh-cn：中文 - en-us：英文  **默认取值**：en-us。
    *
    * @return string|null
    */
    public function getXLanguage()
    {
        return $this->container['xLanguage'];
    }

    /**
    * Sets xLanguage
    *
    * @param string|null $xLanguage **参数解释**：语言类型。 **约束限制**：不涉及 **取值范围**： - zh-cn：中文 - en-us：英文  **默认取值**：en-us。
    *
    * @return $this
    */
    public function setXLanguage($xLanguage)
    {
        $this->container['xLanguage'] = $xLanguage;
        return $this;
    }

    /**
    * Gets contentType
    *  **参数解释**：请求内容类型。 **约束限制**：不涉及 **取值范围**：application/json。 **默认取值**：不涉及
    *
    * @return string
    */
    public function getContentType()
    {
        return $this->container['contentType'];
    }

    /**
    * Sets contentType
    *
    * @param string $contentType **参数解释**：请求内容类型。 **约束限制**：不涉及 **取值范围**：application/json。 **默认取值**：不涉及
    *
    * @return $this
    */
    public function setContentType($contentType)
    {
        $this->container['contentType'] = $contentType;
        return $this;
    }

    /**
    * Gets limit
    *  **参数解释**：每页返回的数据条数，用于分页控制。 **约束限制**：不涉及 **取值范围**：1到100之间（含1和100）的整数。 **默认取值**：10。
    *
    * @return int|null
    */
    public function getLimit()
    {
        return $this->container['limit'];
    }

    /**
    * Sets limit
    *
    * @param int|null $limit **参数解释**：每页返回的数据条数，用于分页控制。 **约束限制**：不涉及 **取值范围**：1到100之间（含1和100）的整数。 **默认取值**：10。
    *
    * @return $this
    */
    public function setLimit($limit)
    {
        $this->container['limit'] = $limit;
        return $this;
    }

    /**
    * Gets offset
    *  **参数解释**：分页偏移量，从0开始。 **约束限制**：不涉及 **取值范围**：大于等于0。 **默认取值**：0。
    *
    * @return int|null
    */
    public function getOffset()
    {
        return $this->container['offset'];
    }

    /**
    * Sets offset
    *
    * @param int|null $offset **参数解释**：分页偏移量，从0开始。 **约束限制**：不涉及 **取值范围**：大于等于0。 **默认取值**：0。
    *
    * @return $this
    */
    public function setOffset($offset)
    {
        $this->container['offset'] = $offset;
        return $this;
    }

    /**
    * Gets taskType
    *  **参数解释**：任务类型筛选，不传表示查询所有类型。 **约束限制**：不涉及 **取值范围**： - BACKUP：备份任务 - RESTORE：恢复任务  **默认取值**：不涉及
    *
    * @return string|null
    */
    public function getTaskType()
    {
        return $this->container['taskType'];
    }

    /**
    * Sets taskType
    *
    * @param string|null $taskType **参数解释**：任务类型筛选，不传表示查询所有类型。 **约束限制**：不涉及 **取值范围**： - BACKUP：备份任务 - RESTORE：恢复任务  **默认取值**：不涉及
    *
    * @return $this
    */
    public function setTaskType($taskType)
    {
        $this->container['taskType'] = $taskType;
        return $this;
    }

    /**
    * Gets taskId
    *  **参数解释**：任务ID筛选。 **约束限制**：不涉及 **取值范围**：由英文字母、数字以及“-”组成，且长度为1-64个字符。 **默认取值**：不涉及
    *
    * @return string|null
    */
    public function getTaskId()
    {
        return $this->container['taskId'];
    }

    /**
    * Sets taskId
    *
    * @param string|null $taskId **参数解释**：任务ID筛选。 **约束限制**：不涉及 **取值范围**：由英文字母、数字以及“-”组成，且长度为1-64个字符。 **默认取值**：不涉及
    *
    * @return $this
    */
    public function setTaskId($taskId)
    {
        $this->container['taskId'] = $taskId;
        return $this;
    }

    /**
    * Gets sortKey
    *  **参数解释**：排序字段。 **约束限制**：不涉及 **取值范围**： - start_time：开始时间 - end_time：结束时间  **默认取值**：start_time
    *
    * @return string|null
    */
    public function getSortKey()
    {
        return $this->container['sortKey'];
    }

    /**
    * Sets sortKey
    *
    * @param string|null $sortKey **参数解释**：排序字段。 **约束限制**：不涉及 **取值范围**： - start_time：开始时间 - end_time：结束时间  **默认取值**：start_time
    *
    * @return $this
    */
    public function setSortKey($sortKey)
    {
        $this->container['sortKey'] = $sortKey;
        return $this;
    }

    /**
    * Gets sortDir
    *  **参数解释**：排序方向。 **约束限制**：不涉及 **取值范围**： - asc：升序 - desc：降序  **默认取值**：desc。
    *
    * @return string|null
    */
    public function getSortDir()
    {
        return $this->container['sortDir'];
    }

    /**
    * Sets sortDir
    *
    * @param string|null $sortDir **参数解释**：排序方向。 **约束限制**：不涉及 **取值范围**： - asc：升序 - desc：降序  **默认取值**：desc。
    *
    * @return $this
    */
    public function setSortDir($sortDir)
    {
        $this->container['sortDir'] = $sortDir;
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

