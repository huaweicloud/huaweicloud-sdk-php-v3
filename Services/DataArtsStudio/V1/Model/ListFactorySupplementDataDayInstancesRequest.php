<?php

namespace HuaweiCloud\SDK\DataArtsStudio\V1\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class ListFactorySupplementDataDayInstancesRequest implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'ListFactorySupplementDataDayInstancesRequest';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * workspace  工作空间ID，获取方法请参见[实例ID和工作空间ID](dataartsstudio_02_0350.xml)。
    * xProjectId  项目ID，获取方法请参见[项目ID和账号ID](projectid_accountid.xml)。  多project场景采用AK/SK认证的接口请求，则该字段必选。
    * instanceName  **参数解释**： 补数据实例名称。指定要查询作业实例列表的目标补数据实例名称，可通过\"查询补数据实例列表\"接口获取。 **约束限制**： 不涉及。 **取值范围**： 长度为1~128个字符。 **默认取值**： 不涉及。
    * day  **参数解释**： 补数据业务日期，13位毫秒时间戳（当天0点）。可通过\"查询补数据实例的天列表\"接口获取。 **约束限制**： 不涉及。 **取值范围**： 13位毫秒时间戳，当天0点整。 **默认取值**： 不涉及。
    * zoneString  **参数解释**： 时区偏移，用于按指定时区解释补数据业务日期。 **约束限制**： 必须传入。 **取值范围**： 形如+08:00的时区偏移，长度为1~6个字符，URL编码为%2B08:00。 **默认取值**： 不涉及。
    * status  **参数解释**： 实例运行状态，用于筛选指定状态的作业实例。 **约束限制**： 不涉及。 **取值范围**： 长度为0~32个字符，取值如下： - waiting：等待运行。 - running：运行中。 - success：运行成功。 - fail：运行失败。 - running-exception：运行异常。 - pause：暂停。 - manual-stop：取消。 - freeze：冻结。 - skip-by-depend：跳过。 不传入该参数时查询所有状态。 **默认取值**： 不涉及。
    * jobName  **参数解释**： 作业名称，用于筛选指定作业的实例。 **约束限制**： 不涉及。 **取值范围**： 长度为0~128个字符。 **默认取值**： 不涉及。
    * page  **参数解释**： 分页列表的起始页，指定返回第几页的数据。 **约束限制**： 不涉及。 **取值范围**： 大于等于0的整数。 **默认取值**： 0。
    * size  **参数解释**： 分页返回结果，指定每页最大记录数。 **约束限制**： 不涉及。 **取值范围**： 1~1000的整数。 **默认取值**： 20。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'workspace' => 'string',
            'xProjectId' => 'string',
            'instanceName' => 'string',
            'day' => 'int',
            'zoneString' => 'string',
            'status' => 'string',
            'jobName' => 'string',
            'page' => 'int',
            'size' => 'int'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * workspace  工作空间ID，获取方法请参见[实例ID和工作空间ID](dataartsstudio_02_0350.xml)。
    * xProjectId  项目ID，获取方法请参见[项目ID和账号ID](projectid_accountid.xml)。  多project场景采用AK/SK认证的接口请求，则该字段必选。
    * instanceName  **参数解释**： 补数据实例名称。指定要查询作业实例列表的目标补数据实例名称，可通过\"查询补数据实例列表\"接口获取。 **约束限制**： 不涉及。 **取值范围**： 长度为1~128个字符。 **默认取值**： 不涉及。
    * day  **参数解释**： 补数据业务日期，13位毫秒时间戳（当天0点）。可通过\"查询补数据实例的天列表\"接口获取。 **约束限制**： 不涉及。 **取值范围**： 13位毫秒时间戳，当天0点整。 **默认取值**： 不涉及。
    * zoneString  **参数解释**： 时区偏移，用于按指定时区解释补数据业务日期。 **约束限制**： 必须传入。 **取值范围**： 形如+08:00的时区偏移，长度为1~6个字符，URL编码为%2B08:00。 **默认取值**： 不涉及。
    * status  **参数解释**： 实例运行状态，用于筛选指定状态的作业实例。 **约束限制**： 不涉及。 **取值范围**： 长度为0~32个字符，取值如下： - waiting：等待运行。 - running：运行中。 - success：运行成功。 - fail：运行失败。 - running-exception：运行异常。 - pause：暂停。 - manual-stop：取消。 - freeze：冻结。 - skip-by-depend：跳过。 不传入该参数时查询所有状态。 **默认取值**： 不涉及。
    * jobName  **参数解释**： 作业名称，用于筛选指定作业的实例。 **约束限制**： 不涉及。 **取值范围**： 长度为0~128个字符。 **默认取值**： 不涉及。
    * page  **参数解释**： 分页列表的起始页，指定返回第几页的数据。 **约束限制**： 不涉及。 **取值范围**： 大于等于0的整数。 **默认取值**： 0。
    * size  **参数解释**： 分页返回结果，指定每页最大记录数。 **约束限制**： 不涉及。 **取值范围**： 1~1000的整数。 **默认取值**： 20。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'workspace' => null,
        'xProjectId' => null,
        'instanceName' => null,
        'day' => 'int64',
        'zoneString' => null,
        'status' => null,
        'jobName' => null,
        'page' => 'int32',
        'size' => 'int32'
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
    * workspace  工作空间ID，获取方法请参见[实例ID和工作空间ID](dataartsstudio_02_0350.xml)。
    * xProjectId  项目ID，获取方法请参见[项目ID和账号ID](projectid_accountid.xml)。  多project场景采用AK/SK认证的接口请求，则该字段必选。
    * instanceName  **参数解释**： 补数据实例名称。指定要查询作业实例列表的目标补数据实例名称，可通过\"查询补数据实例列表\"接口获取。 **约束限制**： 不涉及。 **取值范围**： 长度为1~128个字符。 **默认取值**： 不涉及。
    * day  **参数解释**： 补数据业务日期，13位毫秒时间戳（当天0点）。可通过\"查询补数据实例的天列表\"接口获取。 **约束限制**： 不涉及。 **取值范围**： 13位毫秒时间戳，当天0点整。 **默认取值**： 不涉及。
    * zoneString  **参数解释**： 时区偏移，用于按指定时区解释补数据业务日期。 **约束限制**： 必须传入。 **取值范围**： 形如+08:00的时区偏移，长度为1~6个字符，URL编码为%2B08:00。 **默认取值**： 不涉及。
    * status  **参数解释**： 实例运行状态，用于筛选指定状态的作业实例。 **约束限制**： 不涉及。 **取值范围**： 长度为0~32个字符，取值如下： - waiting：等待运行。 - running：运行中。 - success：运行成功。 - fail：运行失败。 - running-exception：运行异常。 - pause：暂停。 - manual-stop：取消。 - freeze：冻结。 - skip-by-depend：跳过。 不传入该参数时查询所有状态。 **默认取值**： 不涉及。
    * jobName  **参数解释**： 作业名称，用于筛选指定作业的实例。 **约束限制**： 不涉及。 **取值范围**： 长度为0~128个字符。 **默认取值**： 不涉及。
    * page  **参数解释**： 分页列表的起始页，指定返回第几页的数据。 **约束限制**： 不涉及。 **取值范围**： 大于等于0的整数。 **默认取值**： 0。
    * size  **参数解释**： 分页返回结果，指定每页最大记录数。 **约束限制**： 不涉及。 **取值范围**： 1~1000的整数。 **默认取值**： 20。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'workspace' => 'workspace',
            'xProjectId' => 'X-Project-Id',
            'instanceName' => 'instance_name',
            'day' => 'day',
            'zoneString' => 'zone_string',
            'status' => 'status',
            'jobName' => 'job_name',
            'page' => 'page',
            'size' => 'size'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * workspace  工作空间ID，获取方法请参见[实例ID和工作空间ID](dataartsstudio_02_0350.xml)。
    * xProjectId  项目ID，获取方法请参见[项目ID和账号ID](projectid_accountid.xml)。  多project场景采用AK/SK认证的接口请求，则该字段必选。
    * instanceName  **参数解释**： 补数据实例名称。指定要查询作业实例列表的目标补数据实例名称，可通过\"查询补数据实例列表\"接口获取。 **约束限制**： 不涉及。 **取值范围**： 长度为1~128个字符。 **默认取值**： 不涉及。
    * day  **参数解释**： 补数据业务日期，13位毫秒时间戳（当天0点）。可通过\"查询补数据实例的天列表\"接口获取。 **约束限制**： 不涉及。 **取值范围**： 13位毫秒时间戳，当天0点整。 **默认取值**： 不涉及。
    * zoneString  **参数解释**： 时区偏移，用于按指定时区解释补数据业务日期。 **约束限制**： 必须传入。 **取值范围**： 形如+08:00的时区偏移，长度为1~6个字符，URL编码为%2B08:00。 **默认取值**： 不涉及。
    * status  **参数解释**： 实例运行状态，用于筛选指定状态的作业实例。 **约束限制**： 不涉及。 **取值范围**： 长度为0~32个字符，取值如下： - waiting：等待运行。 - running：运行中。 - success：运行成功。 - fail：运行失败。 - running-exception：运行异常。 - pause：暂停。 - manual-stop：取消。 - freeze：冻结。 - skip-by-depend：跳过。 不传入该参数时查询所有状态。 **默认取值**： 不涉及。
    * jobName  **参数解释**： 作业名称，用于筛选指定作业的实例。 **约束限制**： 不涉及。 **取值范围**： 长度为0~128个字符。 **默认取值**： 不涉及。
    * page  **参数解释**： 分页列表的起始页，指定返回第几页的数据。 **约束限制**： 不涉及。 **取值范围**： 大于等于0的整数。 **默认取值**： 0。
    * size  **参数解释**： 分页返回结果，指定每页最大记录数。 **约束限制**： 不涉及。 **取值范围**： 1~1000的整数。 **默认取值**： 20。
    *
    * @var string[]
    */
    protected static $setters = [
            'workspace' => 'setWorkspace',
            'xProjectId' => 'setXProjectId',
            'instanceName' => 'setInstanceName',
            'day' => 'setDay',
            'zoneString' => 'setZoneString',
            'status' => 'setStatus',
            'jobName' => 'setJobName',
            'page' => 'setPage',
            'size' => 'setSize'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * workspace  工作空间ID，获取方法请参见[实例ID和工作空间ID](dataartsstudio_02_0350.xml)。
    * xProjectId  项目ID，获取方法请参见[项目ID和账号ID](projectid_accountid.xml)。  多project场景采用AK/SK认证的接口请求，则该字段必选。
    * instanceName  **参数解释**： 补数据实例名称。指定要查询作业实例列表的目标补数据实例名称，可通过\"查询补数据实例列表\"接口获取。 **约束限制**： 不涉及。 **取值范围**： 长度为1~128个字符。 **默认取值**： 不涉及。
    * day  **参数解释**： 补数据业务日期，13位毫秒时间戳（当天0点）。可通过\"查询补数据实例的天列表\"接口获取。 **约束限制**： 不涉及。 **取值范围**： 13位毫秒时间戳，当天0点整。 **默认取值**： 不涉及。
    * zoneString  **参数解释**： 时区偏移，用于按指定时区解释补数据业务日期。 **约束限制**： 必须传入。 **取值范围**： 形如+08:00的时区偏移，长度为1~6个字符，URL编码为%2B08:00。 **默认取值**： 不涉及。
    * status  **参数解释**： 实例运行状态，用于筛选指定状态的作业实例。 **约束限制**： 不涉及。 **取值范围**： 长度为0~32个字符，取值如下： - waiting：等待运行。 - running：运行中。 - success：运行成功。 - fail：运行失败。 - running-exception：运行异常。 - pause：暂停。 - manual-stop：取消。 - freeze：冻结。 - skip-by-depend：跳过。 不传入该参数时查询所有状态。 **默认取值**： 不涉及。
    * jobName  **参数解释**： 作业名称，用于筛选指定作业的实例。 **约束限制**： 不涉及。 **取值范围**： 长度为0~128个字符。 **默认取值**： 不涉及。
    * page  **参数解释**： 分页列表的起始页，指定返回第几页的数据。 **约束限制**： 不涉及。 **取值范围**： 大于等于0的整数。 **默认取值**： 0。
    * size  **参数解释**： 分页返回结果，指定每页最大记录数。 **约束限制**： 不涉及。 **取值范围**： 1~1000的整数。 **默认取值**： 20。
    *
    * @var string[]
    */
    protected static $getters = [
            'workspace' => 'getWorkspace',
            'xProjectId' => 'getXProjectId',
            'instanceName' => 'getInstanceName',
            'day' => 'getDay',
            'zoneString' => 'getZoneString',
            'status' => 'getStatus',
            'jobName' => 'getJobName',
            'page' => 'getPage',
            'size' => 'getSize'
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
        $this->container['workspace'] = isset($data['workspace']) ? $data['workspace'] : null;
        $this->container['xProjectId'] = isset($data['xProjectId']) ? $data['xProjectId'] : null;
        $this->container['instanceName'] = isset($data['instanceName']) ? $data['instanceName'] : null;
        $this->container['day'] = isset($data['day']) ? $data['day'] : null;
        $this->container['zoneString'] = isset($data['zoneString']) ? $data['zoneString'] : null;
        $this->container['status'] = isset($data['status']) ? $data['status'] : null;
        $this->container['jobName'] = isset($data['jobName']) ? $data['jobName'] : null;
        $this->container['page'] = isset($data['page']) ? $data['page'] : null;
        $this->container['size'] = isset($data['size']) ? $data['size'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
        if ($this->container['workspace'] === null) {
            $invalidProperties[] = "'workspace' can't be null";
        }
            if ((mb_strlen($this->container['workspace']) > 64)) {
                $invalidProperties[] = "invalid value for 'workspace', the character length must be smaller than or equal to 64.";
            }
            if ((mb_strlen($this->container['workspace']) < 3)) {
                $invalidProperties[] = "invalid value for 'workspace', the character length must be bigger than or equal to 3.";
            }
            if (!is_null($this->container['xProjectId']) && (mb_strlen($this->container['xProjectId']) > 64)) {
                $invalidProperties[] = "invalid value for 'xProjectId', the character length must be smaller than or equal to 64.";
            }
            if (!is_null($this->container['xProjectId']) && (mb_strlen($this->container['xProjectId']) < 3)) {
                $invalidProperties[] = "invalid value for 'xProjectId', the character length must be bigger than or equal to 3.";
            }
        if ($this->container['instanceName'] === null) {
            $invalidProperties[] = "'instanceName' can't be null";
        }
            if ((mb_strlen($this->container['instanceName']) > 128)) {
                $invalidProperties[] = "invalid value for 'instanceName', the character length must be smaller than or equal to 128.";
            }
            if ((mb_strlen($this->container['instanceName']) < 1)) {
                $invalidProperties[] = "invalid value for 'instanceName', the character length must be bigger than or equal to 1.";
            }
        if ($this->container['day'] === null) {
            $invalidProperties[] = "'day' can't be null";
        }
        if ($this->container['zoneString'] === null) {
            $invalidProperties[] = "'zoneString' can't be null";
        }
            if ((mb_strlen($this->container['zoneString']) > 6)) {
                $invalidProperties[] = "invalid value for 'zoneString', the character length must be smaller than or equal to 6.";
            }
            if (!is_null($this->container['status']) && (mb_strlen($this->container['status']) > 32)) {
                $invalidProperties[] = "invalid value for 'status', the character length must be smaller than or equal to 32.";
            }
            if (!is_null($this->container['jobName']) && (mb_strlen($this->container['jobName']) > 128)) {
                $invalidProperties[] = "invalid value for 'jobName', the character length must be smaller than or equal to 128.";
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
    * Gets workspace
    *  工作空间ID，获取方法请参见[实例ID和工作空间ID](dataartsstudio_02_0350.xml)。
    *
    * @return string
    */
    public function getWorkspace()
    {
        return $this->container['workspace'];
    }

    /**
    * Sets workspace
    *
    * @param string $workspace 工作空间ID，获取方法请参见[实例ID和工作空间ID](dataartsstudio_02_0350.xml)。
    *
    * @return $this
    */
    public function setWorkspace($workspace)
    {
        $this->container['workspace'] = $workspace;
        return $this;
    }

    /**
    * Gets xProjectId
    *  项目ID，获取方法请参见[项目ID和账号ID](projectid_accountid.xml)。  多project场景采用AK/SK认证的接口请求，则该字段必选。
    *
    * @return string|null
    */
    public function getXProjectId()
    {
        return $this->container['xProjectId'];
    }

    /**
    * Sets xProjectId
    *
    * @param string|null $xProjectId 项目ID，获取方法请参见[项目ID和账号ID](projectid_accountid.xml)。  多project场景采用AK/SK认证的接口请求，则该字段必选。
    *
    * @return $this
    */
    public function setXProjectId($xProjectId)
    {
        $this->container['xProjectId'] = $xProjectId;
        return $this;
    }

    /**
    * Gets instanceName
    *  **参数解释**： 补数据实例名称。指定要查询作业实例列表的目标补数据实例名称，可通过\"查询补数据实例列表\"接口获取。 **约束限制**： 不涉及。 **取值范围**： 长度为1~128个字符。 **默认取值**： 不涉及。
    *
    * @return string
    */
    public function getInstanceName()
    {
        return $this->container['instanceName'];
    }

    /**
    * Sets instanceName
    *
    * @param string $instanceName **参数解释**： 补数据实例名称。指定要查询作业实例列表的目标补数据实例名称，可通过\"查询补数据实例列表\"接口获取。 **约束限制**： 不涉及。 **取值范围**： 长度为1~128个字符。 **默认取值**： 不涉及。
    *
    * @return $this
    */
    public function setInstanceName($instanceName)
    {
        $this->container['instanceName'] = $instanceName;
        return $this;
    }

    /**
    * Gets day
    *  **参数解释**： 补数据业务日期，13位毫秒时间戳（当天0点）。可通过\"查询补数据实例的天列表\"接口获取。 **约束限制**： 不涉及。 **取值范围**： 13位毫秒时间戳，当天0点整。 **默认取值**： 不涉及。
    *
    * @return int
    */
    public function getDay()
    {
        return $this->container['day'];
    }

    /**
    * Sets day
    *
    * @param int $day **参数解释**： 补数据业务日期，13位毫秒时间戳（当天0点）。可通过\"查询补数据实例的天列表\"接口获取。 **约束限制**： 不涉及。 **取值范围**： 13位毫秒时间戳，当天0点整。 **默认取值**： 不涉及。
    *
    * @return $this
    */
    public function setDay($day)
    {
        $this->container['day'] = $day;
        return $this;
    }

    /**
    * Gets zoneString
    *  **参数解释**： 时区偏移，用于按指定时区解释补数据业务日期。 **约束限制**： 必须传入。 **取值范围**： 形如+08:00的时区偏移，长度为1~6个字符，URL编码为%2B08:00。 **默认取值**： 不涉及。
    *
    * @return string
    */
    public function getZoneString()
    {
        return $this->container['zoneString'];
    }

    /**
    * Sets zoneString
    *
    * @param string $zoneString **参数解释**： 时区偏移，用于按指定时区解释补数据业务日期。 **约束限制**： 必须传入。 **取值范围**： 形如+08:00的时区偏移，长度为1~6个字符，URL编码为%2B08:00。 **默认取值**： 不涉及。
    *
    * @return $this
    */
    public function setZoneString($zoneString)
    {
        $this->container['zoneString'] = $zoneString;
        return $this;
    }

    /**
    * Gets status
    *  **参数解释**： 实例运行状态，用于筛选指定状态的作业实例。 **约束限制**： 不涉及。 **取值范围**： 长度为0~32个字符，取值如下： - waiting：等待运行。 - running：运行中。 - success：运行成功。 - fail：运行失败。 - running-exception：运行异常。 - pause：暂停。 - manual-stop：取消。 - freeze：冻结。 - skip-by-depend：跳过。 不传入该参数时查询所有状态。 **默认取值**： 不涉及。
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
    * @param string|null $status **参数解释**： 实例运行状态，用于筛选指定状态的作业实例。 **约束限制**： 不涉及。 **取值范围**： 长度为0~32个字符，取值如下： - waiting：等待运行。 - running：运行中。 - success：运行成功。 - fail：运行失败。 - running-exception：运行异常。 - pause：暂停。 - manual-stop：取消。 - freeze：冻结。 - skip-by-depend：跳过。 不传入该参数时查询所有状态。 **默认取值**： 不涉及。
    *
    * @return $this
    */
    public function setStatus($status)
    {
        $this->container['status'] = $status;
        return $this;
    }

    /**
    * Gets jobName
    *  **参数解释**： 作业名称，用于筛选指定作业的实例。 **约束限制**： 不涉及。 **取值范围**： 长度为0~128个字符。 **默认取值**： 不涉及。
    *
    * @return string|null
    */
    public function getJobName()
    {
        return $this->container['jobName'];
    }

    /**
    * Sets jobName
    *
    * @param string|null $jobName **参数解释**： 作业名称，用于筛选指定作业的实例。 **约束限制**： 不涉及。 **取值范围**： 长度为0~128个字符。 **默认取值**： 不涉及。
    *
    * @return $this
    */
    public function setJobName($jobName)
    {
        $this->container['jobName'] = $jobName;
        return $this;
    }

    /**
    * Gets page
    *  **参数解释**： 分页列表的起始页，指定返回第几页的数据。 **约束限制**： 不涉及。 **取值范围**： 大于等于0的整数。 **默认取值**： 0。
    *
    * @return int|null
    */
    public function getPage()
    {
        return $this->container['page'];
    }

    /**
    * Sets page
    *
    * @param int|null $page **参数解释**： 分页列表的起始页，指定返回第几页的数据。 **约束限制**： 不涉及。 **取值范围**： 大于等于0的整数。 **默认取值**： 0。
    *
    * @return $this
    */
    public function setPage($page)
    {
        $this->container['page'] = $page;
        return $this;
    }

    /**
    * Gets size
    *  **参数解释**： 分页返回结果，指定每页最大记录数。 **约束限制**： 不涉及。 **取值范围**： 1~1000的整数。 **默认取值**： 20。
    *
    * @return int|null
    */
    public function getSize()
    {
        return $this->container['size'];
    }

    /**
    * Sets size
    *
    * @param int|null $size **参数解释**： 分页返回结果，指定每页最大记录数。 **约束限制**： 不涉及。 **取值范围**： 1~1000的整数。 **默认取值**： 20。
    *
    * @return $this
    */
    public function setSize($size)
    {
        $this->container['size'] = $size;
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

