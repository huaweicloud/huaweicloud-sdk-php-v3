<?php

namespace HuaweiCloud\SDK\Ces\V2\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class GetResourceGroupResources implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'GetResourceGroupResources';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * status  **参数解释**： 按事件告警状态信息进行过滤。 **取值范围**： - health: 表示无告警。 - unhealthy: 表示告警中。 - no_alarm_rule: 表示未设置告警规则。
    * eventStatus  **参数解释**： 按事件告警状态信息进行过滤。 **取值范围**： - health: 表示无告警。 - unhealthy: 表示告警中。 - no_alarm_rule: 表示未设置告警规则。
    * dimensions  资源的维度信息
    * extendRelationId  **参数解释**： 企业项目ID。如何查询企业项目ID，请参考[[获取企业项目ID](https://support.huaweicloud.com/api-ces/ces_03_0061.html)](tag:hc)[[获取企业项目ID](https://support.huaweicloud.com/intl/zh-cn/api-ces/ces_03_0061.html)](tag:hk)[[获取企业项目ID](https://support.huaweicloud.com/eu/en-us/api-ces/ces_03_0061.html)](tag:hws_eu)[[获取企业项目ID](ces_03_0061.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)。     **取值范围**： 只能包含小写字母、数字、“-”。0 代表默认企业项目ID。
    * tags  **参数解释**： 资源的tag信息,格式为key/value的json字符串,样例为\"{\\\"sss\\\":\\\"aaa\\\"}\"。 **取值范围**： 字符串长度0到10240。
    * resourceName  **参数解释**： 资源名称。 **取值范围**： 长度0到128个字符。
    * productName  **参数解释**： 当资源层级为云产品时的云产品名称，一般由\"服务命名空间，服务首层维度名称\"组成，如\"SYS.ECS,instance_id\"。 **取值范围**： 长度为0到128个字符。
    * resourceLevel  resourceLevel
    * enterpriseProjectId  **参数解释**： 此字段**已废弃**。企业项目ID，值固定为空。 **取值范围**： 由数字、字母和-组成，字符串长度范围1到128。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'status' => 'string',
            'eventStatus' => 'string',
            'dimensions' => '\HuaweiCloud\SDK\Ces\V2\Model\ResourceDimension[]',
            'extendRelationId' => 'string',
            'tags' => 'string',
            'resourceName' => 'string',
            'productName' => 'string',
            'resourceLevel' => '\HuaweiCloud\SDK\Ces\V2\Model\ResourceLevelResp',
            'enterpriseProjectId' => 'string'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * status  **参数解释**： 按事件告警状态信息进行过滤。 **取值范围**： - health: 表示无告警。 - unhealthy: 表示告警中。 - no_alarm_rule: 表示未设置告警规则。
    * eventStatus  **参数解释**： 按事件告警状态信息进行过滤。 **取值范围**： - health: 表示无告警。 - unhealthy: 表示告警中。 - no_alarm_rule: 表示未设置告警规则。
    * dimensions  资源的维度信息
    * extendRelationId  **参数解释**： 企业项目ID。如何查询企业项目ID，请参考[[获取企业项目ID](https://support.huaweicloud.com/api-ces/ces_03_0061.html)](tag:hc)[[获取企业项目ID](https://support.huaweicloud.com/intl/zh-cn/api-ces/ces_03_0061.html)](tag:hk)[[获取企业项目ID](https://support.huaweicloud.com/eu/en-us/api-ces/ces_03_0061.html)](tag:hws_eu)[[获取企业项目ID](ces_03_0061.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)。     **取值范围**： 只能包含小写字母、数字、“-”。0 代表默认企业项目ID。
    * tags  **参数解释**： 资源的tag信息,格式为key/value的json字符串,样例为\"{\\\"sss\\\":\\\"aaa\\\"}\"。 **取值范围**： 字符串长度0到10240。
    * resourceName  **参数解释**： 资源名称。 **取值范围**： 长度0到128个字符。
    * productName  **参数解释**： 当资源层级为云产品时的云产品名称，一般由\"服务命名空间，服务首层维度名称\"组成，如\"SYS.ECS,instance_id\"。 **取值范围**： 长度为0到128个字符。
    * resourceLevel  resourceLevel
    * enterpriseProjectId  **参数解释**： 此字段**已废弃**。企业项目ID，值固定为空。 **取值范围**： 由数字、字母和-组成，字符串长度范围1到128。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'status' => null,
        'eventStatus' => null,
        'dimensions' => null,
        'extendRelationId' => null,
        'tags' => null,
        'resourceName' => null,
        'productName' => null,
        'resourceLevel' => null,
        'enterpriseProjectId' => null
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
    * status  **参数解释**： 按事件告警状态信息进行过滤。 **取值范围**： - health: 表示无告警。 - unhealthy: 表示告警中。 - no_alarm_rule: 表示未设置告警规则。
    * eventStatus  **参数解释**： 按事件告警状态信息进行过滤。 **取值范围**： - health: 表示无告警。 - unhealthy: 表示告警中。 - no_alarm_rule: 表示未设置告警规则。
    * dimensions  资源的维度信息
    * extendRelationId  **参数解释**： 企业项目ID。如何查询企业项目ID，请参考[[获取企业项目ID](https://support.huaweicloud.com/api-ces/ces_03_0061.html)](tag:hc)[[获取企业项目ID](https://support.huaweicloud.com/intl/zh-cn/api-ces/ces_03_0061.html)](tag:hk)[[获取企业项目ID](https://support.huaweicloud.com/eu/en-us/api-ces/ces_03_0061.html)](tag:hws_eu)[[获取企业项目ID](ces_03_0061.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)。     **取值范围**： 只能包含小写字母、数字、“-”。0 代表默认企业项目ID。
    * tags  **参数解释**： 资源的tag信息,格式为key/value的json字符串,样例为\"{\\\"sss\\\":\\\"aaa\\\"}\"。 **取值范围**： 字符串长度0到10240。
    * resourceName  **参数解释**： 资源名称。 **取值范围**： 长度0到128个字符。
    * productName  **参数解释**： 当资源层级为云产品时的云产品名称，一般由\"服务命名空间，服务首层维度名称\"组成，如\"SYS.ECS,instance_id\"。 **取值范围**： 长度为0到128个字符。
    * resourceLevel  resourceLevel
    * enterpriseProjectId  **参数解释**： 此字段**已废弃**。企业项目ID，值固定为空。 **取值范围**： 由数字、字母和-组成，字符串长度范围1到128。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'status' => 'status',
            'eventStatus' => 'event_status',
            'dimensions' => 'dimensions',
            'extendRelationId' => 'extend_relation_id',
            'tags' => 'tags',
            'resourceName' => 'resource_name',
            'productName' => 'product_name',
            'resourceLevel' => 'resource_level',
            'enterpriseProjectId' => 'enterprise_project_id'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * status  **参数解释**： 按事件告警状态信息进行过滤。 **取值范围**： - health: 表示无告警。 - unhealthy: 表示告警中。 - no_alarm_rule: 表示未设置告警规则。
    * eventStatus  **参数解释**： 按事件告警状态信息进行过滤。 **取值范围**： - health: 表示无告警。 - unhealthy: 表示告警中。 - no_alarm_rule: 表示未设置告警规则。
    * dimensions  资源的维度信息
    * extendRelationId  **参数解释**： 企业项目ID。如何查询企业项目ID，请参考[[获取企业项目ID](https://support.huaweicloud.com/api-ces/ces_03_0061.html)](tag:hc)[[获取企业项目ID](https://support.huaweicloud.com/intl/zh-cn/api-ces/ces_03_0061.html)](tag:hk)[[获取企业项目ID](https://support.huaweicloud.com/eu/en-us/api-ces/ces_03_0061.html)](tag:hws_eu)[[获取企业项目ID](ces_03_0061.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)。     **取值范围**： 只能包含小写字母、数字、“-”。0 代表默认企业项目ID。
    * tags  **参数解释**： 资源的tag信息,格式为key/value的json字符串,样例为\"{\\\"sss\\\":\\\"aaa\\\"}\"。 **取值范围**： 字符串长度0到10240。
    * resourceName  **参数解释**： 资源名称。 **取值范围**： 长度0到128个字符。
    * productName  **参数解释**： 当资源层级为云产品时的云产品名称，一般由\"服务命名空间，服务首层维度名称\"组成，如\"SYS.ECS,instance_id\"。 **取值范围**： 长度为0到128个字符。
    * resourceLevel  resourceLevel
    * enterpriseProjectId  **参数解释**： 此字段**已废弃**。企业项目ID，值固定为空。 **取值范围**： 由数字、字母和-组成，字符串长度范围1到128。
    *
    * @var string[]
    */
    protected static $setters = [
            'status' => 'setStatus',
            'eventStatus' => 'setEventStatus',
            'dimensions' => 'setDimensions',
            'extendRelationId' => 'setExtendRelationId',
            'tags' => 'setTags',
            'resourceName' => 'setResourceName',
            'productName' => 'setProductName',
            'resourceLevel' => 'setResourceLevel',
            'enterpriseProjectId' => 'setEnterpriseProjectId'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * status  **参数解释**： 按事件告警状态信息进行过滤。 **取值范围**： - health: 表示无告警。 - unhealthy: 表示告警中。 - no_alarm_rule: 表示未设置告警规则。
    * eventStatus  **参数解释**： 按事件告警状态信息进行过滤。 **取值范围**： - health: 表示无告警。 - unhealthy: 表示告警中。 - no_alarm_rule: 表示未设置告警规则。
    * dimensions  资源的维度信息
    * extendRelationId  **参数解释**： 企业项目ID。如何查询企业项目ID，请参考[[获取企业项目ID](https://support.huaweicloud.com/api-ces/ces_03_0061.html)](tag:hc)[[获取企业项目ID](https://support.huaweicloud.com/intl/zh-cn/api-ces/ces_03_0061.html)](tag:hk)[[获取企业项目ID](https://support.huaweicloud.com/eu/en-us/api-ces/ces_03_0061.html)](tag:hws_eu)[[获取企业项目ID](ces_03_0061.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)。     **取值范围**： 只能包含小写字母、数字、“-”。0 代表默认企业项目ID。
    * tags  **参数解释**： 资源的tag信息,格式为key/value的json字符串,样例为\"{\\\"sss\\\":\\\"aaa\\\"}\"。 **取值范围**： 字符串长度0到10240。
    * resourceName  **参数解释**： 资源名称。 **取值范围**： 长度0到128个字符。
    * productName  **参数解释**： 当资源层级为云产品时的云产品名称，一般由\"服务命名空间，服务首层维度名称\"组成，如\"SYS.ECS,instance_id\"。 **取值范围**： 长度为0到128个字符。
    * resourceLevel  resourceLevel
    * enterpriseProjectId  **参数解释**： 此字段**已废弃**。企业项目ID，值固定为空。 **取值范围**： 由数字、字母和-组成，字符串长度范围1到128。
    *
    * @var string[]
    */
    protected static $getters = [
            'status' => 'getStatus',
            'eventStatus' => 'getEventStatus',
            'dimensions' => 'getDimensions',
            'extendRelationId' => 'getExtendRelationId',
            'tags' => 'getTags',
            'resourceName' => 'getResourceName',
            'productName' => 'getProductName',
            'resourceLevel' => 'getResourceLevel',
            'enterpriseProjectId' => 'getEnterpriseProjectId'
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
    const STATUS_HEALTH = 'health';
    const STATUS_UNHEALTHY = 'unhealthy';
    const STATUS_NO_ALARM_RULE = 'no_alarm_rule';
    const EVENT_STATUS_HEALTH = 'health';
    const EVENT_STATUS_UNHEALTHY = 'unhealthy';
    const EVENT_STATUS_NO_ALARM_RULE = 'no_alarm_rule';
    

    /**
    * Gets allowable values of the enum
    *
    * @return string[]
    */
    public function getStatusAllowableValues()
    {
        return [
            self::STATUS_HEALTH,
            self::STATUS_UNHEALTHY,
            self::STATUS_NO_ALARM_RULE,
        ];
    }

    /**
    * Gets allowable values of the enum
    *
    * @return string[]
    */
    public function getEventStatusAllowableValues()
    {
        return [
            self::EVENT_STATUS_HEALTH,
            self::EVENT_STATUS_UNHEALTHY,
            self::EVENT_STATUS_NO_ALARM_RULE,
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
        $this->container['eventStatus'] = isset($data['eventStatus']) ? $data['eventStatus'] : null;
        $this->container['dimensions'] = isset($data['dimensions']) ? $data['dimensions'] : null;
        $this->container['extendRelationId'] = isset($data['extendRelationId']) ? $data['extendRelationId'] : null;
        $this->container['tags'] = isset($data['tags']) ? $data['tags'] : null;
        $this->container['resourceName'] = isset($data['resourceName']) ? $data['resourceName'] : null;
        $this->container['productName'] = isset($data['productName']) ? $data['productName'] : null;
        $this->container['resourceLevel'] = isset($data['resourceLevel']) ? $data['resourceLevel'] : null;
        $this->container['enterpriseProjectId'] = isset($data['enterpriseProjectId']) ? $data['enterpriseProjectId'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
        if ($this->container['status'] === null) {
            $invalidProperties[] = "'status' can't be null";
        }
            $allowedValues = $this->getStatusAllowableValues();
                if (!is_null($this->container['status']) && !in_array($this->container['status'], $allowedValues, true)) {
                $invalidProperties[] = sprintf(
                "invalid value for 'status', must be one of '%s'",
                implode("', '", $allowedValues)
                );
            }

            $allowedValues = $this->getEventStatusAllowableValues();
                if (!is_null($this->container['eventStatus']) && !in_array($this->container['eventStatus'], $allowedValues, true)) {
                $invalidProperties[] = sprintf(
                "invalid value for 'eventStatus', must be one of '%s'",
                implode("', '", $allowedValues)
                );
            }

        if ($this->container['dimensions'] === null) {
            $invalidProperties[] = "'dimensions' can't be null";
        }
            if (!is_null($this->container['extendRelationId']) && !preg_match("/^((([a-z]|[0-9]){8}-([a-z]|[0-9]){4}-([a-z]|[0-9]){4}-([a-z]|[0-9]){4}-([a-z]|[0-9]){12})|0)$/", $this->container['extendRelationId'])) {
                $invalidProperties[] = "invalid value for 'extendRelationId', must be conform to the pattern /^((([a-z]|[0-9]){8}-([a-z]|[0-9]){4}-([a-z]|[0-9]){4}-([a-z]|[0-9]){4}-([a-z]|[0-9]){12})|0)$/.";
            }
            if (!is_null($this->container['tags']) && (mb_strlen($this->container['tags']) > 10240)) {
                $invalidProperties[] = "invalid value for 'tags', the character length must be smaller than or equal to 10240.";
            }
            if (!is_null($this->container['tags']) && (mb_strlen($this->container['tags']) < 0)) {
                $invalidProperties[] = "invalid value for 'tags', the character length must be bigger than or equal to 0.";
            }
            if (!is_null($this->container['resourceName']) && (mb_strlen($this->container['resourceName']) > 128)) {
                $invalidProperties[] = "invalid value for 'resourceName', the character length must be smaller than or equal to 128.";
            }
            if (!is_null($this->container['resourceName']) && (mb_strlen($this->container['resourceName']) < 0)) {
                $invalidProperties[] = "invalid value for 'resourceName', the character length must be bigger than or equal to 0.";
            }
            if (!is_null($this->container['productName']) && (mb_strlen($this->container['productName']) > 128)) {
                $invalidProperties[] = "invalid value for 'productName', the character length must be smaller than or equal to 128.";
            }
            if (!is_null($this->container['productName']) && (mb_strlen($this->container['productName']) < 0)) {
                $invalidProperties[] = "invalid value for 'productName', the character length must be bigger than or equal to 0.";
            }
            if (!is_null($this->container['enterpriseProjectId']) && (mb_strlen($this->container['enterpriseProjectId']) > 128)) {
                $invalidProperties[] = "invalid value for 'enterpriseProjectId', the character length must be smaller than or equal to 128.";
            }
            if (!is_null($this->container['enterpriseProjectId']) && (mb_strlen($this->container['enterpriseProjectId']) < 0)) {
                $invalidProperties[] = "invalid value for 'enterpriseProjectId', the character length must be bigger than or equal to 0.";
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
    *  **参数解释**： 按事件告警状态信息进行过滤。 **取值范围**： - health: 表示无告警。 - unhealthy: 表示告警中。 - no_alarm_rule: 表示未设置告警规则。
    *
    * @return string
    */
    public function getStatus()
    {
        return $this->container['status'];
    }

    /**
    * Sets status
    *
    * @param string $status **参数解释**： 按事件告警状态信息进行过滤。 **取值范围**： - health: 表示无告警。 - unhealthy: 表示告警中。 - no_alarm_rule: 表示未设置告警规则。
    *
    * @return $this
    */
    public function setStatus($status)
    {
        $this->container['status'] = $status;
        return $this;
    }

    /**
    * Gets eventStatus
    *  **参数解释**： 按事件告警状态信息进行过滤。 **取值范围**： - health: 表示无告警。 - unhealthy: 表示告警中。 - no_alarm_rule: 表示未设置告警规则。
    *
    * @return string|null
    */
    public function getEventStatus()
    {
        return $this->container['eventStatus'];
    }

    /**
    * Sets eventStatus
    *
    * @param string|null $eventStatus **参数解释**： 按事件告警状态信息进行过滤。 **取值范围**： - health: 表示无告警。 - unhealthy: 表示告警中。 - no_alarm_rule: 表示未设置告警规则。
    *
    * @return $this
    */
    public function setEventStatus($eventStatus)
    {
        $this->container['eventStatus'] = $eventStatus;
        return $this;
    }

    /**
    * Gets dimensions
    *  资源的维度信息
    *
    * @return \HuaweiCloud\SDK\Ces\V2\Model\ResourceDimension[]
    */
    public function getDimensions()
    {
        return $this->container['dimensions'];
    }

    /**
    * Sets dimensions
    *
    * @param \HuaweiCloud\SDK\Ces\V2\Model\ResourceDimension[] $dimensions 资源的维度信息
    *
    * @return $this
    */
    public function setDimensions($dimensions)
    {
        $this->container['dimensions'] = $dimensions;
        return $this;
    }

    /**
    * Gets extendRelationId
    *  **参数解释**： 企业项目ID。如何查询企业项目ID，请参考[[获取企业项目ID](https://support.huaweicloud.com/api-ces/ces_03_0061.html)](tag:hc)[[获取企业项目ID](https://support.huaweicloud.com/intl/zh-cn/api-ces/ces_03_0061.html)](tag:hk)[[获取企业项目ID](https://support.huaweicloud.com/eu/en-us/api-ces/ces_03_0061.html)](tag:hws_eu)[[获取企业项目ID](ces_03_0061.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)。     **取值范围**： 只能包含小写字母、数字、“-”。0 代表默认企业项目ID。
    *
    * @return string|null
    */
    public function getExtendRelationId()
    {
        return $this->container['extendRelationId'];
    }

    /**
    * Sets extendRelationId
    *
    * @param string|null $extendRelationId **参数解释**： 企业项目ID。如何查询企业项目ID，请参考[[获取企业项目ID](https://support.huaweicloud.com/api-ces/ces_03_0061.html)](tag:hc)[[获取企业项目ID](https://support.huaweicloud.com/intl/zh-cn/api-ces/ces_03_0061.html)](tag:hk)[[获取企业项目ID](https://support.huaweicloud.com/eu/en-us/api-ces/ces_03_0061.html)](tag:hws_eu)[[获取企业项目ID](ces_03_0061.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)。     **取值范围**： 只能包含小写字母、数字、“-”。0 代表默认企业项目ID。
    *
    * @return $this
    */
    public function setExtendRelationId($extendRelationId)
    {
        $this->container['extendRelationId'] = $extendRelationId;
        return $this;
    }

    /**
    * Gets tags
    *  **参数解释**： 资源的tag信息,格式为key/value的json字符串,样例为\"{\\\"sss\\\":\\\"aaa\\\"}\"。 **取值范围**： 字符串长度0到10240。
    *
    * @return string|null
    */
    public function getTags()
    {
        return $this->container['tags'];
    }

    /**
    * Sets tags
    *
    * @param string|null $tags **参数解释**： 资源的tag信息,格式为key/value的json字符串,样例为\"{\\\"sss\\\":\\\"aaa\\\"}\"。 **取值范围**： 字符串长度0到10240。
    *
    * @return $this
    */
    public function setTags($tags)
    {
        $this->container['tags'] = $tags;
        return $this;
    }

    /**
    * Gets resourceName
    *  **参数解释**： 资源名称。 **取值范围**： 长度0到128个字符。
    *
    * @return string|null
    */
    public function getResourceName()
    {
        return $this->container['resourceName'];
    }

    /**
    * Sets resourceName
    *
    * @param string|null $resourceName **参数解释**： 资源名称。 **取值范围**： 长度0到128个字符。
    *
    * @return $this
    */
    public function setResourceName($resourceName)
    {
        $this->container['resourceName'] = $resourceName;
        return $this;
    }

    /**
    * Gets productName
    *  **参数解释**： 当资源层级为云产品时的云产品名称，一般由\"服务命名空间，服务首层维度名称\"组成，如\"SYS.ECS,instance_id\"。 **取值范围**： 长度为0到128个字符。
    *
    * @return string|null
    */
    public function getProductName()
    {
        return $this->container['productName'];
    }

    /**
    * Sets productName
    *
    * @param string|null $productName **参数解释**： 当资源层级为云产品时的云产品名称，一般由\"服务命名空间，服务首层维度名称\"组成，如\"SYS.ECS,instance_id\"。 **取值范围**： 长度为0到128个字符。
    *
    * @return $this
    */
    public function setProductName($productName)
    {
        $this->container['productName'] = $productName;
        return $this;
    }

    /**
    * Gets resourceLevel
    *  resourceLevel
    *
    * @return \HuaweiCloud\SDK\Ces\V2\Model\ResourceLevelResp|null
    */
    public function getResourceLevel()
    {
        return $this->container['resourceLevel'];
    }

    /**
    * Sets resourceLevel
    *
    * @param \HuaweiCloud\SDK\Ces\V2\Model\ResourceLevelResp|null $resourceLevel resourceLevel
    *
    * @return $this
    */
    public function setResourceLevel($resourceLevel)
    {
        $this->container['resourceLevel'] = $resourceLevel;
        return $this;
    }

    /**
    * Gets enterpriseProjectId
    *  **参数解释**： 此字段**已废弃**。企业项目ID，值固定为空。 **取值范围**： 由数字、字母和-组成，字符串长度范围1到128。
    *
    * @return string|null
    */
    public function getEnterpriseProjectId()
    {
        return $this->container['enterpriseProjectId'];
    }

    /**
    * Sets enterpriseProjectId
    *
    * @param string|null $enterpriseProjectId **参数解释**： 此字段**已废弃**。企业项目ID，值固定为空。 **取值范围**： 由数字、字母和-组成，字符串长度范围1到128。
    *
    * @return $this
    */
    public function setEnterpriseProjectId($enterpriseProjectId)
    {
        $this->container['enterpriseProjectId'] = $enterpriseProjectId;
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

