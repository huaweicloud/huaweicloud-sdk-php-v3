<?php

namespace HuaweiCloud\SDK\Ces\V2\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class Notification implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'Notification';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * type  **参数解释**： 通知类型。 **约束限制**： 不涉及。 **取值范围**： - notification：联系组或主题订阅。 - contact：云账号联系人。 - contactGroup：（**已废弃**）通知组。 - autoscaling：AS通知，只在AS中使用。 - groupwatch：**已废弃**，不推荐使用。 - ecsRecovery：**已废弃**，不推荐使用。 - iecAction：**已废弃**，不推荐使用。 **默认取值**： 不涉及。
    * notificationList  **参数解释**： 告警状态发生变化时，被通知对象的列表。topicUrn可从SMN获取，具体操作请参《消息通知服务API参考》中[查询主题列表](tag:hc,hk,hws_eu,ax,cmcc,ctc,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)[[查询主题列表](https://support.huaweicloud.com/api-smn/smn_api_51004.html)](tag:hc)[[查询主题列表](https://support.huaweicloud.com/intl/zh-cn/api-smn/smn_api_51004.html)](tag:hk)[[查询主题列表](https://support.huaweicloud.com/eu/api-smn/smn_api_51004.html)](tag:hws_eu)[[查询主题列表](https://docs.otc.t-systems.com/api/smn/en-us_topic_0036016755.html)](tag:hws_eu)[[查询主题列表](https://docs.otc.t-systems.com/simple-message-notification/api-ref/apis/topic_operations/querying_topics.html#en-us-topic-0036016755)](tag:dt,dt_test)章节。  **约束限制**： 最多包含20个通知对象，最少可以为0个。 - 若notification_enabled为true，对应的alarm_notifications、ok_notifications至少有一个不能为空。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'type' => 'string',
            'notificationList' => 'string[]'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * type  **参数解释**： 通知类型。 **约束限制**： 不涉及。 **取值范围**： - notification：联系组或主题订阅。 - contact：云账号联系人。 - contactGroup：（**已废弃**）通知组。 - autoscaling：AS通知，只在AS中使用。 - groupwatch：**已废弃**，不推荐使用。 - ecsRecovery：**已废弃**，不推荐使用。 - iecAction：**已废弃**，不推荐使用。 **默认取值**： 不涉及。
    * notificationList  **参数解释**： 告警状态发生变化时，被通知对象的列表。topicUrn可从SMN获取，具体操作请参《消息通知服务API参考》中[查询主题列表](tag:hc,hk,hws_eu,ax,cmcc,ctc,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)[[查询主题列表](https://support.huaweicloud.com/api-smn/smn_api_51004.html)](tag:hc)[[查询主题列表](https://support.huaweicloud.com/intl/zh-cn/api-smn/smn_api_51004.html)](tag:hk)[[查询主题列表](https://support.huaweicloud.com/eu/api-smn/smn_api_51004.html)](tag:hws_eu)[[查询主题列表](https://docs.otc.t-systems.com/api/smn/en-us_topic_0036016755.html)](tag:hws_eu)[[查询主题列表](https://docs.otc.t-systems.com/simple-message-notification/api-ref/apis/topic_operations/querying_topics.html#en-us-topic-0036016755)](tag:dt,dt_test)章节。  **约束限制**： 最多包含20个通知对象，最少可以为0个。 - 若notification_enabled为true，对应的alarm_notifications、ok_notifications至少有一个不能为空。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'type' => null,
        'notificationList' => null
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
    * type  **参数解释**： 通知类型。 **约束限制**： 不涉及。 **取值范围**： - notification：联系组或主题订阅。 - contact：云账号联系人。 - contactGroup：（**已废弃**）通知组。 - autoscaling：AS通知，只在AS中使用。 - groupwatch：**已废弃**，不推荐使用。 - ecsRecovery：**已废弃**，不推荐使用。 - iecAction：**已废弃**，不推荐使用。 **默认取值**： 不涉及。
    * notificationList  **参数解释**： 告警状态发生变化时，被通知对象的列表。topicUrn可从SMN获取，具体操作请参《消息通知服务API参考》中[查询主题列表](tag:hc,hk,hws_eu,ax,cmcc,ctc,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)[[查询主题列表](https://support.huaweicloud.com/api-smn/smn_api_51004.html)](tag:hc)[[查询主题列表](https://support.huaweicloud.com/intl/zh-cn/api-smn/smn_api_51004.html)](tag:hk)[[查询主题列表](https://support.huaweicloud.com/eu/api-smn/smn_api_51004.html)](tag:hws_eu)[[查询主题列表](https://docs.otc.t-systems.com/api/smn/en-us_topic_0036016755.html)](tag:hws_eu)[[查询主题列表](https://docs.otc.t-systems.com/simple-message-notification/api-ref/apis/topic_operations/querying_topics.html#en-us-topic-0036016755)](tag:dt,dt_test)章节。  **约束限制**： 最多包含20个通知对象，最少可以为0个。 - 若notification_enabled为true，对应的alarm_notifications、ok_notifications至少有一个不能为空。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'type' => 'type',
            'notificationList' => 'notification_list'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * type  **参数解释**： 通知类型。 **约束限制**： 不涉及。 **取值范围**： - notification：联系组或主题订阅。 - contact：云账号联系人。 - contactGroup：（**已废弃**）通知组。 - autoscaling：AS通知，只在AS中使用。 - groupwatch：**已废弃**，不推荐使用。 - ecsRecovery：**已废弃**，不推荐使用。 - iecAction：**已废弃**，不推荐使用。 **默认取值**： 不涉及。
    * notificationList  **参数解释**： 告警状态发生变化时，被通知对象的列表。topicUrn可从SMN获取，具体操作请参《消息通知服务API参考》中[查询主题列表](tag:hc,hk,hws_eu,ax,cmcc,ctc,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)[[查询主题列表](https://support.huaweicloud.com/api-smn/smn_api_51004.html)](tag:hc)[[查询主题列表](https://support.huaweicloud.com/intl/zh-cn/api-smn/smn_api_51004.html)](tag:hk)[[查询主题列表](https://support.huaweicloud.com/eu/api-smn/smn_api_51004.html)](tag:hws_eu)[[查询主题列表](https://docs.otc.t-systems.com/api/smn/en-us_topic_0036016755.html)](tag:hws_eu)[[查询主题列表](https://docs.otc.t-systems.com/simple-message-notification/api-ref/apis/topic_operations/querying_topics.html#en-us-topic-0036016755)](tag:dt,dt_test)章节。  **约束限制**： 最多包含20个通知对象，最少可以为0个。 - 若notification_enabled为true，对应的alarm_notifications、ok_notifications至少有一个不能为空。
    *
    * @var string[]
    */
    protected static $setters = [
            'type' => 'setType',
            'notificationList' => 'setNotificationList'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * type  **参数解释**： 通知类型。 **约束限制**： 不涉及。 **取值范围**： - notification：联系组或主题订阅。 - contact：云账号联系人。 - contactGroup：（**已废弃**）通知组。 - autoscaling：AS通知，只在AS中使用。 - groupwatch：**已废弃**，不推荐使用。 - ecsRecovery：**已废弃**，不推荐使用。 - iecAction：**已废弃**，不推荐使用。 **默认取值**： 不涉及。
    * notificationList  **参数解释**： 告警状态发生变化时，被通知对象的列表。topicUrn可从SMN获取，具体操作请参《消息通知服务API参考》中[查询主题列表](tag:hc,hk,hws_eu,ax,cmcc,ctc,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)[[查询主题列表](https://support.huaweicloud.com/api-smn/smn_api_51004.html)](tag:hc)[[查询主题列表](https://support.huaweicloud.com/intl/zh-cn/api-smn/smn_api_51004.html)](tag:hk)[[查询主题列表](https://support.huaweicloud.com/eu/api-smn/smn_api_51004.html)](tag:hws_eu)[[查询主题列表](https://docs.otc.t-systems.com/api/smn/en-us_topic_0036016755.html)](tag:hws_eu)[[查询主题列表](https://docs.otc.t-systems.com/simple-message-notification/api-ref/apis/topic_operations/querying_topics.html#en-us-topic-0036016755)](tag:dt,dt_test)章节。  **约束限制**： 最多包含20个通知对象，最少可以为0个。 - 若notification_enabled为true，对应的alarm_notifications、ok_notifications至少有一个不能为空。
    *
    * @var string[]
    */
    protected static $getters = [
            'type' => 'getType',
            'notificationList' => 'getNotificationList'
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
    const TYPE_NOTIFICATION = 'notification';
    const TYPE_AUTOSCALING = 'autoscaling';
    const TYPE_GROUPWATCH = 'groupwatch';
    const TYPE_ECS_RECOVERY = 'ecsRecovery';
    const TYPE_CONTACT = 'contact';
    const TYPE_CONTACT_GROUP = 'contactGroup';
    const TYPE_IEC_ACTION = 'iecAction';
    

    /**
    * Gets allowable values of the enum
    *
    * @return string[]
    */
    public function getTypeAllowableValues()
    {
        return [
            self::TYPE_NOTIFICATION,
            self::TYPE_AUTOSCALING,
            self::TYPE_GROUPWATCH,
            self::TYPE_ECS_RECOVERY,
            self::TYPE_CONTACT,
            self::TYPE_CONTACT_GROUP,
            self::TYPE_IEC_ACTION,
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
        $this->container['type'] = isset($data['type']) ? $data['type'] : null;
        $this->container['notificationList'] = isset($data['notificationList']) ? $data['notificationList'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
        if ($this->container['type'] === null) {
            $invalidProperties[] = "'type' can't be null";
        }
            $allowedValues = $this->getTypeAllowableValues();
                if (!is_null($this->container['type']) && !in_array($this->container['type'], $allowedValues, true)) {
                $invalidProperties[] = sprintf(
                "invalid value for 'type', must be one of '%s'",
                implode("', '", $allowedValues)
                );
            }

        if ($this->container['notificationList'] === null) {
            $invalidProperties[] = "'notificationList' can't be null";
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
    * Gets type
    *  **参数解释**： 通知类型。 **约束限制**： 不涉及。 **取值范围**： - notification：联系组或主题订阅。 - contact：云账号联系人。 - contactGroup：（**已废弃**）通知组。 - autoscaling：AS通知，只在AS中使用。 - groupwatch：**已废弃**，不推荐使用。 - ecsRecovery：**已废弃**，不推荐使用。 - iecAction：**已废弃**，不推荐使用。 **默认取值**： 不涉及。
    *
    * @return string
    */
    public function getType()
    {
        return $this->container['type'];
    }

    /**
    * Sets type
    *
    * @param string $type **参数解释**： 通知类型。 **约束限制**： 不涉及。 **取值范围**： - notification：联系组或主题订阅。 - contact：云账号联系人。 - contactGroup：（**已废弃**）通知组。 - autoscaling：AS通知，只在AS中使用。 - groupwatch：**已废弃**，不推荐使用。 - ecsRecovery：**已废弃**，不推荐使用。 - iecAction：**已废弃**，不推荐使用。 **默认取值**： 不涉及。
    *
    * @return $this
    */
    public function setType($type)
    {
        $this->container['type'] = $type;
        return $this;
    }

    /**
    * Gets notificationList
    *  **参数解释**： 告警状态发生变化时，被通知对象的列表。topicUrn可从SMN获取，具体操作请参《消息通知服务API参考》中[查询主题列表](tag:hc,hk,hws_eu,ax,cmcc,ctc,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)[[查询主题列表](https://support.huaweicloud.com/api-smn/smn_api_51004.html)](tag:hc)[[查询主题列表](https://support.huaweicloud.com/intl/zh-cn/api-smn/smn_api_51004.html)](tag:hk)[[查询主题列表](https://support.huaweicloud.com/eu/api-smn/smn_api_51004.html)](tag:hws_eu)[[查询主题列表](https://docs.otc.t-systems.com/api/smn/en-us_topic_0036016755.html)](tag:hws_eu)[[查询主题列表](https://docs.otc.t-systems.com/simple-message-notification/api-ref/apis/topic_operations/querying_topics.html#en-us-topic-0036016755)](tag:dt,dt_test)章节。  **约束限制**： 最多包含20个通知对象，最少可以为0个。 - 若notification_enabled为true，对应的alarm_notifications、ok_notifications至少有一个不能为空。
    *
    * @return string[]
    */
    public function getNotificationList()
    {
        return $this->container['notificationList'];
    }

    /**
    * Sets notificationList
    *
    * @param string[] $notificationList **参数解释**： 告警状态发生变化时，被通知对象的列表。topicUrn可从SMN获取，具体操作请参《消息通知服务API参考》中[查询主题列表](tag:hc,hk,hws_eu,ax,cmcc,ctc,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)[[查询主题列表](https://support.huaweicloud.com/api-smn/smn_api_51004.html)](tag:hc)[[查询主题列表](https://support.huaweicloud.com/intl/zh-cn/api-smn/smn_api_51004.html)](tag:hk)[[查询主题列表](https://support.huaweicloud.com/eu/api-smn/smn_api_51004.html)](tag:hws_eu)[[查询主题列表](https://docs.otc.t-systems.com/api/smn/en-us_topic_0036016755.html)](tag:hws_eu)[[查询主题列表](https://docs.otc.t-systems.com/simple-message-notification/api-ref/apis/topic_operations/querying_topics.html#en-us-topic-0036016755)](tag:dt,dt_test)章节。  **约束限制**： 最多包含20个通知对象，最少可以为0个。 - 若notification_enabled为true，对应的alarm_notifications、ok_notifications至少有一个不能为空。
    *
    * @return $this
    */
    public function setNotificationList($notificationList)
    {
        $this->container['notificationList'] = $notificationList;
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

