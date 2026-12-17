<?php

namespace HuaweiCloud\SDK\Ces\V2\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class EnableOneClickAlarmRequestBody implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'EnableOneClickAlarmRequestBody';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * oneClickAlarmId  **参数解释**： 一键告警ID，通过[[查询一键告警列表](https://support.huaweicloud.com/api-ces/ListOneClickAlarms.html)](tag:hc)[[查询一键告警列表](https://support.huaweicloud.com/intl/zh-cn/api-ces/ListOneClickAlarms.html)](tag:hk)[[查询一键告警列表](https://support.huaweicloud.com/eu/api-ces/ListOneClickAlarms.html)](tag:hws_eu)[[查询一键告警列表](ListOneClickAlarms.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)接口获取一键告警ID。 **约束限制**： 不涉及。 **取值范围**： 只能为字母或者数字，字符长度为1到64。 **默认取值**： 不涉及。
    * dimensionNames  dimensionNames
    * notificationEnabled  **参数解释**： 是否开启告警通知。   **约束限制**： 若notification_enabled为true，对应的alarm_notifications、ok_notifications至少有一个不能为空。若notification_enabled为false，对应的alarm_notifications、ok_notifications都为空。  **取值范围**： - true：开启。 - false：关闭。 **默认取值**： true
    * alarmNotifications  **参数解释**： 触发告警时，联系组/主题订阅的信息。 **约束限制**： 包含的通知信息的数量最多为10个，最少为0个，当notification_enabled字段为true时，该字段和ok_notifications至少其中一个字段不为0个。
    * okNotifications  **参数解释**： 告警恢复时，联系组/主题订阅的信息。 **约束限制**： 包含的通知信息的数量最多为10个，最少为0个，当notification_enabled字段为true时，该字段和alarm_notifications至少其中一个字段不为0个。
    * notificationBeginTime  **参数解释**： 告警通知开启时间，如：00:00。 **约束限制**： 当notification_enabled字段为true时，该字段必填。 **取值范围**： 只能包含数字、“:”，长度为1到64个字符。           **默认取值**： 不涉及。
    * notificationEndTime  **参数解释**： 告警通知关闭时间。如 08:00  **约束限制**： 当notification_enabled字段为true时，该字段必填。 **取值范围**： 只能包含数字、“:”，长度为1到64个字符。           **默认取值**： 不涉及。
    * effectiveTimezone  **参数解释**： 时区，形如：\"GMT-08:00\"、\"GMT+08:00\"、\"GMT+0:00\"。    **约束限制**： 不涉及。 **取值范围**： 长度为1到16个字符。           **默认取值**： 不涉及。
    * notificationManner  **参数解释**： 告警的通知方式。 **约束限制**： 当通知方式为联系组/主题订阅时，notification_manner为空。当通知方式为NOTIFICATION_POLICY（通知策略）时，notification_policy_ids必填。 **取值范围**： - NOTIFICATION_GROUP: （**已废弃**）联系组 - TOPIC_SUBSCRIPTION: （**已废弃**）主题订阅 - NOTIFICATION_POLICY：通知策略 **默认取值**： 不涉及
    * notificationPolicyIds  **参数解释**： 关联的通知策略ID列表。 **约束限制**： 包含的通知策略ID最多为20个，最少可以不填。对应的notification_manner为NOTIFICATION_POLICY，且notification_enabled为true。
    * isReset  **参数解释**： 是否以系统一键告警规则重置创建。 **约束限制**： 当one_click_alarm_id为系统一键告警ID时，不会修改任何东西。当one_click_alarm_id为自定义一键告警ID时，如果一键告警处于关闭状态，则会删除该一键告警。如果处于开启状态，则会恢复一键告警的所有状态，之前的修改都不会保留。 **取值范围**： - true: 一键告警规则重置创建 - false: 一键告警规则不重置创建 **默认取值**： 不涉及。
    * enabledAlarmIds  **参数解释**： 以系统一键告警ID开启一键告警时可选择需要开启的一键告警规则ID，默认为该服务下的所有一键告警规则ID。以自定义一键告警ID修改时，为修改的告警规则ID，否则告警规则不开启。 **约束限制**： 数组元素个数0到50。
    * oneClickUpdateAlarms  **参数解释**： 需要同时修改告警策略时传递的参数。 **约束限制**： 不涉及。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'oneClickAlarmId' => 'string',
            'dimensionNames' => '\HuaweiCloud\SDK\Ces\V2\Model\DimensionNames',
            'notificationEnabled' => 'bool',
            'alarmNotifications' => '\HuaweiCloud\SDK\Ces\V2\Model\Notification[]',
            'okNotifications' => '\HuaweiCloud\SDK\Ces\V2\Model\Notification[]',
            'notificationBeginTime' => 'string',
            'notificationEndTime' => 'string',
            'effectiveTimezone' => 'string',
            'notificationManner' => 'string',
            'notificationPolicyIds' => 'string[]',
            'isReset' => 'bool',
            'enabledAlarmIds' => 'string[]',
            'oneClickUpdateAlarms' => '\HuaweiCloud\SDK\Ces\V2\Model\EnableOneClickAlarmRequestBodyOneClickUpdateAlarms[]'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * oneClickAlarmId  **参数解释**： 一键告警ID，通过[[查询一键告警列表](https://support.huaweicloud.com/api-ces/ListOneClickAlarms.html)](tag:hc)[[查询一键告警列表](https://support.huaweicloud.com/intl/zh-cn/api-ces/ListOneClickAlarms.html)](tag:hk)[[查询一键告警列表](https://support.huaweicloud.com/eu/api-ces/ListOneClickAlarms.html)](tag:hws_eu)[[查询一键告警列表](ListOneClickAlarms.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)接口获取一键告警ID。 **约束限制**： 不涉及。 **取值范围**： 只能为字母或者数字，字符长度为1到64。 **默认取值**： 不涉及。
    * dimensionNames  dimensionNames
    * notificationEnabled  **参数解释**： 是否开启告警通知。   **约束限制**： 若notification_enabled为true，对应的alarm_notifications、ok_notifications至少有一个不能为空。若notification_enabled为false，对应的alarm_notifications、ok_notifications都为空。  **取值范围**： - true：开启。 - false：关闭。 **默认取值**： true
    * alarmNotifications  **参数解释**： 触发告警时，联系组/主题订阅的信息。 **约束限制**： 包含的通知信息的数量最多为10个，最少为0个，当notification_enabled字段为true时，该字段和ok_notifications至少其中一个字段不为0个。
    * okNotifications  **参数解释**： 告警恢复时，联系组/主题订阅的信息。 **约束限制**： 包含的通知信息的数量最多为10个，最少为0个，当notification_enabled字段为true时，该字段和alarm_notifications至少其中一个字段不为0个。
    * notificationBeginTime  **参数解释**： 告警通知开启时间，如：00:00。 **约束限制**： 当notification_enabled字段为true时，该字段必填。 **取值范围**： 只能包含数字、“:”，长度为1到64个字符。           **默认取值**： 不涉及。
    * notificationEndTime  **参数解释**： 告警通知关闭时间。如 08:00  **约束限制**： 当notification_enabled字段为true时，该字段必填。 **取值范围**： 只能包含数字、“:”，长度为1到64个字符。           **默认取值**： 不涉及。
    * effectiveTimezone  **参数解释**： 时区，形如：\"GMT-08:00\"、\"GMT+08:00\"、\"GMT+0:00\"。    **约束限制**： 不涉及。 **取值范围**： 长度为1到16个字符。           **默认取值**： 不涉及。
    * notificationManner  **参数解释**： 告警的通知方式。 **约束限制**： 当通知方式为联系组/主题订阅时，notification_manner为空。当通知方式为NOTIFICATION_POLICY（通知策略）时，notification_policy_ids必填。 **取值范围**： - NOTIFICATION_GROUP: （**已废弃**）联系组 - TOPIC_SUBSCRIPTION: （**已废弃**）主题订阅 - NOTIFICATION_POLICY：通知策略 **默认取值**： 不涉及
    * notificationPolicyIds  **参数解释**： 关联的通知策略ID列表。 **约束限制**： 包含的通知策略ID最多为20个，最少可以不填。对应的notification_manner为NOTIFICATION_POLICY，且notification_enabled为true。
    * isReset  **参数解释**： 是否以系统一键告警规则重置创建。 **约束限制**： 当one_click_alarm_id为系统一键告警ID时，不会修改任何东西。当one_click_alarm_id为自定义一键告警ID时，如果一键告警处于关闭状态，则会删除该一键告警。如果处于开启状态，则会恢复一键告警的所有状态，之前的修改都不会保留。 **取值范围**： - true: 一键告警规则重置创建 - false: 一键告警规则不重置创建 **默认取值**： 不涉及。
    * enabledAlarmIds  **参数解释**： 以系统一键告警ID开启一键告警时可选择需要开启的一键告警规则ID，默认为该服务下的所有一键告警规则ID。以自定义一键告警ID修改时，为修改的告警规则ID，否则告警规则不开启。 **约束限制**： 数组元素个数0到50。
    * oneClickUpdateAlarms  **参数解释**： 需要同时修改告警策略时传递的参数。 **约束限制**： 不涉及。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'oneClickAlarmId' => null,
        'dimensionNames' => null,
        'notificationEnabled' => null,
        'alarmNotifications' => null,
        'okNotifications' => null,
        'notificationBeginTime' => null,
        'notificationEndTime' => null,
        'effectiveTimezone' => null,
        'notificationManner' => null,
        'notificationPolicyIds' => null,
        'isReset' => null,
        'enabledAlarmIds' => null,
        'oneClickUpdateAlarms' => null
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
    * oneClickAlarmId  **参数解释**： 一键告警ID，通过[[查询一键告警列表](https://support.huaweicloud.com/api-ces/ListOneClickAlarms.html)](tag:hc)[[查询一键告警列表](https://support.huaweicloud.com/intl/zh-cn/api-ces/ListOneClickAlarms.html)](tag:hk)[[查询一键告警列表](https://support.huaweicloud.com/eu/api-ces/ListOneClickAlarms.html)](tag:hws_eu)[[查询一键告警列表](ListOneClickAlarms.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)接口获取一键告警ID。 **约束限制**： 不涉及。 **取值范围**： 只能为字母或者数字，字符长度为1到64。 **默认取值**： 不涉及。
    * dimensionNames  dimensionNames
    * notificationEnabled  **参数解释**： 是否开启告警通知。   **约束限制**： 若notification_enabled为true，对应的alarm_notifications、ok_notifications至少有一个不能为空。若notification_enabled为false，对应的alarm_notifications、ok_notifications都为空。  **取值范围**： - true：开启。 - false：关闭。 **默认取值**： true
    * alarmNotifications  **参数解释**： 触发告警时，联系组/主题订阅的信息。 **约束限制**： 包含的通知信息的数量最多为10个，最少为0个，当notification_enabled字段为true时，该字段和ok_notifications至少其中一个字段不为0个。
    * okNotifications  **参数解释**： 告警恢复时，联系组/主题订阅的信息。 **约束限制**： 包含的通知信息的数量最多为10个，最少为0个，当notification_enabled字段为true时，该字段和alarm_notifications至少其中一个字段不为0个。
    * notificationBeginTime  **参数解释**： 告警通知开启时间，如：00:00。 **约束限制**： 当notification_enabled字段为true时，该字段必填。 **取值范围**： 只能包含数字、“:”，长度为1到64个字符。           **默认取值**： 不涉及。
    * notificationEndTime  **参数解释**： 告警通知关闭时间。如 08:00  **约束限制**： 当notification_enabled字段为true时，该字段必填。 **取值范围**： 只能包含数字、“:”，长度为1到64个字符。           **默认取值**： 不涉及。
    * effectiveTimezone  **参数解释**： 时区，形如：\"GMT-08:00\"、\"GMT+08:00\"、\"GMT+0:00\"。    **约束限制**： 不涉及。 **取值范围**： 长度为1到16个字符。           **默认取值**： 不涉及。
    * notificationManner  **参数解释**： 告警的通知方式。 **约束限制**： 当通知方式为联系组/主题订阅时，notification_manner为空。当通知方式为NOTIFICATION_POLICY（通知策略）时，notification_policy_ids必填。 **取值范围**： - NOTIFICATION_GROUP: （**已废弃**）联系组 - TOPIC_SUBSCRIPTION: （**已废弃**）主题订阅 - NOTIFICATION_POLICY：通知策略 **默认取值**： 不涉及
    * notificationPolicyIds  **参数解释**： 关联的通知策略ID列表。 **约束限制**： 包含的通知策略ID最多为20个，最少可以不填。对应的notification_manner为NOTIFICATION_POLICY，且notification_enabled为true。
    * isReset  **参数解释**： 是否以系统一键告警规则重置创建。 **约束限制**： 当one_click_alarm_id为系统一键告警ID时，不会修改任何东西。当one_click_alarm_id为自定义一键告警ID时，如果一键告警处于关闭状态，则会删除该一键告警。如果处于开启状态，则会恢复一键告警的所有状态，之前的修改都不会保留。 **取值范围**： - true: 一键告警规则重置创建 - false: 一键告警规则不重置创建 **默认取值**： 不涉及。
    * enabledAlarmIds  **参数解释**： 以系统一键告警ID开启一键告警时可选择需要开启的一键告警规则ID，默认为该服务下的所有一键告警规则ID。以自定义一键告警ID修改时，为修改的告警规则ID，否则告警规则不开启。 **约束限制**： 数组元素个数0到50。
    * oneClickUpdateAlarms  **参数解释**： 需要同时修改告警策略时传递的参数。 **约束限制**： 不涉及。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'oneClickAlarmId' => 'one_click_alarm_id',
            'dimensionNames' => 'dimension_names',
            'notificationEnabled' => 'notification_enabled',
            'alarmNotifications' => 'alarm_notifications',
            'okNotifications' => 'ok_notifications',
            'notificationBeginTime' => 'notification_begin_time',
            'notificationEndTime' => 'notification_end_time',
            'effectiveTimezone' => 'effective_timezone',
            'notificationManner' => 'notification_manner',
            'notificationPolicyIds' => 'notification_policy_ids',
            'isReset' => 'is_reset',
            'enabledAlarmIds' => 'enabled_alarm_ids',
            'oneClickUpdateAlarms' => 'one_click_update_alarms'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * oneClickAlarmId  **参数解释**： 一键告警ID，通过[[查询一键告警列表](https://support.huaweicloud.com/api-ces/ListOneClickAlarms.html)](tag:hc)[[查询一键告警列表](https://support.huaweicloud.com/intl/zh-cn/api-ces/ListOneClickAlarms.html)](tag:hk)[[查询一键告警列表](https://support.huaweicloud.com/eu/api-ces/ListOneClickAlarms.html)](tag:hws_eu)[[查询一键告警列表](ListOneClickAlarms.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)接口获取一键告警ID。 **约束限制**： 不涉及。 **取值范围**： 只能为字母或者数字，字符长度为1到64。 **默认取值**： 不涉及。
    * dimensionNames  dimensionNames
    * notificationEnabled  **参数解释**： 是否开启告警通知。   **约束限制**： 若notification_enabled为true，对应的alarm_notifications、ok_notifications至少有一个不能为空。若notification_enabled为false，对应的alarm_notifications、ok_notifications都为空。  **取值范围**： - true：开启。 - false：关闭。 **默认取值**： true
    * alarmNotifications  **参数解释**： 触发告警时，联系组/主题订阅的信息。 **约束限制**： 包含的通知信息的数量最多为10个，最少为0个，当notification_enabled字段为true时，该字段和ok_notifications至少其中一个字段不为0个。
    * okNotifications  **参数解释**： 告警恢复时，联系组/主题订阅的信息。 **约束限制**： 包含的通知信息的数量最多为10个，最少为0个，当notification_enabled字段为true时，该字段和alarm_notifications至少其中一个字段不为0个。
    * notificationBeginTime  **参数解释**： 告警通知开启时间，如：00:00。 **约束限制**： 当notification_enabled字段为true时，该字段必填。 **取值范围**： 只能包含数字、“:”，长度为1到64个字符。           **默认取值**： 不涉及。
    * notificationEndTime  **参数解释**： 告警通知关闭时间。如 08:00  **约束限制**： 当notification_enabled字段为true时，该字段必填。 **取值范围**： 只能包含数字、“:”，长度为1到64个字符。           **默认取值**： 不涉及。
    * effectiveTimezone  **参数解释**： 时区，形如：\"GMT-08:00\"、\"GMT+08:00\"、\"GMT+0:00\"。    **约束限制**： 不涉及。 **取值范围**： 长度为1到16个字符。           **默认取值**： 不涉及。
    * notificationManner  **参数解释**： 告警的通知方式。 **约束限制**： 当通知方式为联系组/主题订阅时，notification_manner为空。当通知方式为NOTIFICATION_POLICY（通知策略）时，notification_policy_ids必填。 **取值范围**： - NOTIFICATION_GROUP: （**已废弃**）联系组 - TOPIC_SUBSCRIPTION: （**已废弃**）主题订阅 - NOTIFICATION_POLICY：通知策略 **默认取值**： 不涉及
    * notificationPolicyIds  **参数解释**： 关联的通知策略ID列表。 **约束限制**： 包含的通知策略ID最多为20个，最少可以不填。对应的notification_manner为NOTIFICATION_POLICY，且notification_enabled为true。
    * isReset  **参数解释**： 是否以系统一键告警规则重置创建。 **约束限制**： 当one_click_alarm_id为系统一键告警ID时，不会修改任何东西。当one_click_alarm_id为自定义一键告警ID时，如果一键告警处于关闭状态，则会删除该一键告警。如果处于开启状态，则会恢复一键告警的所有状态，之前的修改都不会保留。 **取值范围**： - true: 一键告警规则重置创建 - false: 一键告警规则不重置创建 **默认取值**： 不涉及。
    * enabledAlarmIds  **参数解释**： 以系统一键告警ID开启一键告警时可选择需要开启的一键告警规则ID，默认为该服务下的所有一键告警规则ID。以自定义一键告警ID修改时，为修改的告警规则ID，否则告警规则不开启。 **约束限制**： 数组元素个数0到50。
    * oneClickUpdateAlarms  **参数解释**： 需要同时修改告警策略时传递的参数。 **约束限制**： 不涉及。
    *
    * @var string[]
    */
    protected static $setters = [
            'oneClickAlarmId' => 'setOneClickAlarmId',
            'dimensionNames' => 'setDimensionNames',
            'notificationEnabled' => 'setNotificationEnabled',
            'alarmNotifications' => 'setAlarmNotifications',
            'okNotifications' => 'setOkNotifications',
            'notificationBeginTime' => 'setNotificationBeginTime',
            'notificationEndTime' => 'setNotificationEndTime',
            'effectiveTimezone' => 'setEffectiveTimezone',
            'notificationManner' => 'setNotificationManner',
            'notificationPolicyIds' => 'setNotificationPolicyIds',
            'isReset' => 'setIsReset',
            'enabledAlarmIds' => 'setEnabledAlarmIds',
            'oneClickUpdateAlarms' => 'setOneClickUpdateAlarms'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * oneClickAlarmId  **参数解释**： 一键告警ID，通过[[查询一键告警列表](https://support.huaweicloud.com/api-ces/ListOneClickAlarms.html)](tag:hc)[[查询一键告警列表](https://support.huaweicloud.com/intl/zh-cn/api-ces/ListOneClickAlarms.html)](tag:hk)[[查询一键告警列表](https://support.huaweicloud.com/eu/api-ces/ListOneClickAlarms.html)](tag:hws_eu)[[查询一键告警列表](ListOneClickAlarms.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)接口获取一键告警ID。 **约束限制**： 不涉及。 **取值范围**： 只能为字母或者数字，字符长度为1到64。 **默认取值**： 不涉及。
    * dimensionNames  dimensionNames
    * notificationEnabled  **参数解释**： 是否开启告警通知。   **约束限制**： 若notification_enabled为true，对应的alarm_notifications、ok_notifications至少有一个不能为空。若notification_enabled为false，对应的alarm_notifications、ok_notifications都为空。  **取值范围**： - true：开启。 - false：关闭。 **默认取值**： true
    * alarmNotifications  **参数解释**： 触发告警时，联系组/主题订阅的信息。 **约束限制**： 包含的通知信息的数量最多为10个，最少为0个，当notification_enabled字段为true时，该字段和ok_notifications至少其中一个字段不为0个。
    * okNotifications  **参数解释**： 告警恢复时，联系组/主题订阅的信息。 **约束限制**： 包含的通知信息的数量最多为10个，最少为0个，当notification_enabled字段为true时，该字段和alarm_notifications至少其中一个字段不为0个。
    * notificationBeginTime  **参数解释**： 告警通知开启时间，如：00:00。 **约束限制**： 当notification_enabled字段为true时，该字段必填。 **取值范围**： 只能包含数字、“:”，长度为1到64个字符。           **默认取值**： 不涉及。
    * notificationEndTime  **参数解释**： 告警通知关闭时间。如 08:00  **约束限制**： 当notification_enabled字段为true时，该字段必填。 **取值范围**： 只能包含数字、“:”，长度为1到64个字符。           **默认取值**： 不涉及。
    * effectiveTimezone  **参数解释**： 时区，形如：\"GMT-08:00\"、\"GMT+08:00\"、\"GMT+0:00\"。    **约束限制**： 不涉及。 **取值范围**： 长度为1到16个字符。           **默认取值**： 不涉及。
    * notificationManner  **参数解释**： 告警的通知方式。 **约束限制**： 当通知方式为联系组/主题订阅时，notification_manner为空。当通知方式为NOTIFICATION_POLICY（通知策略）时，notification_policy_ids必填。 **取值范围**： - NOTIFICATION_GROUP: （**已废弃**）联系组 - TOPIC_SUBSCRIPTION: （**已废弃**）主题订阅 - NOTIFICATION_POLICY：通知策略 **默认取值**： 不涉及
    * notificationPolicyIds  **参数解释**： 关联的通知策略ID列表。 **约束限制**： 包含的通知策略ID最多为20个，最少可以不填。对应的notification_manner为NOTIFICATION_POLICY，且notification_enabled为true。
    * isReset  **参数解释**： 是否以系统一键告警规则重置创建。 **约束限制**： 当one_click_alarm_id为系统一键告警ID时，不会修改任何东西。当one_click_alarm_id为自定义一键告警ID时，如果一键告警处于关闭状态，则会删除该一键告警。如果处于开启状态，则会恢复一键告警的所有状态，之前的修改都不会保留。 **取值范围**： - true: 一键告警规则重置创建 - false: 一键告警规则不重置创建 **默认取值**： 不涉及。
    * enabledAlarmIds  **参数解释**： 以系统一键告警ID开启一键告警时可选择需要开启的一键告警规则ID，默认为该服务下的所有一键告警规则ID。以自定义一键告警ID修改时，为修改的告警规则ID，否则告警规则不开启。 **约束限制**： 数组元素个数0到50。
    * oneClickUpdateAlarms  **参数解释**： 需要同时修改告警策略时传递的参数。 **约束限制**： 不涉及。
    *
    * @var string[]
    */
    protected static $getters = [
            'oneClickAlarmId' => 'getOneClickAlarmId',
            'dimensionNames' => 'getDimensionNames',
            'notificationEnabled' => 'getNotificationEnabled',
            'alarmNotifications' => 'getAlarmNotifications',
            'okNotifications' => 'getOkNotifications',
            'notificationBeginTime' => 'getNotificationBeginTime',
            'notificationEndTime' => 'getNotificationEndTime',
            'effectiveTimezone' => 'getEffectiveTimezone',
            'notificationManner' => 'getNotificationManner',
            'notificationPolicyIds' => 'getNotificationPolicyIds',
            'isReset' => 'getIsReset',
            'enabledAlarmIds' => 'getEnabledAlarmIds',
            'oneClickUpdateAlarms' => 'getOneClickUpdateAlarms'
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
    const NOTIFICATION_MANNER_NOTIFICATION_GROUP = 'NOTIFICATION_GROUP';
    const NOTIFICATION_MANNER_TOPIC_SUBSCRIPTION = 'TOPIC_SUBSCRIPTION';
    const NOTIFICATION_MANNER_NOTIFICATION_POLICY = 'NOTIFICATION_POLICY';
    

    /**
    * Gets allowable values of the enum
    *
    * @return string[]
    */
    public function getNotificationMannerAllowableValues()
    {
        return [
            self::NOTIFICATION_MANNER_NOTIFICATION_GROUP,
            self::NOTIFICATION_MANNER_TOPIC_SUBSCRIPTION,
            self::NOTIFICATION_MANNER_NOTIFICATION_POLICY,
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
        $this->container['oneClickAlarmId'] = isset($data['oneClickAlarmId']) ? $data['oneClickAlarmId'] : null;
        $this->container['dimensionNames'] = isset($data['dimensionNames']) ? $data['dimensionNames'] : null;
        $this->container['notificationEnabled'] = isset($data['notificationEnabled']) ? $data['notificationEnabled'] : null;
        $this->container['alarmNotifications'] = isset($data['alarmNotifications']) ? $data['alarmNotifications'] : null;
        $this->container['okNotifications'] = isset($data['okNotifications']) ? $data['okNotifications'] : null;
        $this->container['notificationBeginTime'] = isset($data['notificationBeginTime']) ? $data['notificationBeginTime'] : null;
        $this->container['notificationEndTime'] = isset($data['notificationEndTime']) ? $data['notificationEndTime'] : null;
        $this->container['effectiveTimezone'] = isset($data['effectiveTimezone']) ? $data['effectiveTimezone'] : null;
        $this->container['notificationManner'] = isset($data['notificationManner']) ? $data['notificationManner'] : null;
        $this->container['notificationPolicyIds'] = isset($data['notificationPolicyIds']) ? $data['notificationPolicyIds'] : null;
        $this->container['isReset'] = isset($data['isReset']) ? $data['isReset'] : null;
        $this->container['enabledAlarmIds'] = isset($data['enabledAlarmIds']) ? $data['enabledAlarmIds'] : null;
        $this->container['oneClickUpdateAlarms'] = isset($data['oneClickUpdateAlarms']) ? $data['oneClickUpdateAlarms'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
        if ($this->container['oneClickAlarmId'] === null) {
            $invalidProperties[] = "'oneClickAlarmId' can't be null";
        }
            if ((mb_strlen($this->container['oneClickAlarmId']) > 64)) {
                $invalidProperties[] = "invalid value for 'oneClickAlarmId', the character length must be smaller than or equal to 64.";
            }
            if ((mb_strlen($this->container['oneClickAlarmId']) < 1)) {
                $invalidProperties[] = "invalid value for 'oneClickAlarmId', the character length must be bigger than or equal to 1.";
            }
            if (!preg_match("/^([a-z]|[A-Z]|[0-9]){1,64}$/", $this->container['oneClickAlarmId'])) {
                $invalidProperties[] = "invalid value for 'oneClickAlarmId', must be conform to the pattern /^([a-z]|[A-Z]|[0-9]){1,64}$/.";
            }
        if ($this->container['dimensionNames'] === null) {
            $invalidProperties[] = "'dimensionNames' can't be null";
        }
        if ($this->container['notificationEnabled'] === null) {
            $invalidProperties[] = "'notificationEnabled' can't be null";
        }
            if (!is_null($this->container['notificationBeginTime']) && (mb_strlen($this->container['notificationBeginTime']) > 64)) {
                $invalidProperties[] = "invalid value for 'notificationBeginTime', the character length must be smaller than or equal to 64.";
            }
            if (!is_null($this->container['notificationBeginTime']) && (mb_strlen($this->container['notificationBeginTime']) < 1)) {
                $invalidProperties[] = "invalid value for 'notificationBeginTime', the character length must be bigger than or equal to 1.";
            }
            if (!is_null($this->container['notificationBeginTime']) && !preg_match("/^([01][0-9]|2[0-3]):([0-5][0-9])$/", $this->container['notificationBeginTime'])) {
                $invalidProperties[] = "invalid value for 'notificationBeginTime', must be conform to the pattern /^([01][0-9]|2[0-3]):([0-5][0-9])$/.";
            }
            if (!is_null($this->container['notificationEndTime']) && (mb_strlen($this->container['notificationEndTime']) > 64)) {
                $invalidProperties[] = "invalid value for 'notificationEndTime', the character length must be smaller than or equal to 64.";
            }
            if (!is_null($this->container['notificationEndTime']) && (mb_strlen($this->container['notificationEndTime']) < 1)) {
                $invalidProperties[] = "invalid value for 'notificationEndTime', the character length must be bigger than or equal to 1.";
            }
            if (!is_null($this->container['notificationEndTime']) && !preg_match("/^([01][0-9]|2[0-3]):([0-5][0-9])$/", $this->container['notificationEndTime'])) {
                $invalidProperties[] = "invalid value for 'notificationEndTime', must be conform to the pattern /^([01][0-9]|2[0-3]):([0-5][0-9])$/.";
            }
            if (!is_null($this->container['effectiveTimezone']) && (mb_strlen($this->container['effectiveTimezone']) > 16)) {
                $invalidProperties[] = "invalid value for 'effectiveTimezone', the character length must be smaller than or equal to 16.";
            }
            if (!is_null($this->container['effectiveTimezone']) && (mb_strlen($this->container['effectiveTimezone']) < 1)) {
                $invalidProperties[] = "invalid value for 'effectiveTimezone', the character length must be bigger than or equal to 1.";
            }
            if (!is_null($this->container['effectiveTimezone']) && !preg_match("/^(GMT[+-](0|0[1-9]|1[0-2]):00)$/", $this->container['effectiveTimezone'])) {
                $invalidProperties[] = "invalid value for 'effectiveTimezone', must be conform to the pattern /^(GMT[+-](0|0[1-9]|1[0-2]):00)$/.";
            }
            $allowedValues = $this->getNotificationMannerAllowableValues();
                if (!is_null($this->container['notificationManner']) && !in_array($this->container['notificationManner'], $allowedValues, true)) {
                $invalidProperties[] = sprintf(
                "invalid value for 'notificationManner', must be one of '%s'",
                implode("', '", $allowedValues)
                );
            }

            if (!is_null($this->container['notificationManner']) && (mb_strlen($this->container['notificationManner']) > 64)) {
                $invalidProperties[] = "invalid value for 'notificationManner', the character length must be smaller than or equal to 64.";
            }
            if (!is_null($this->container['notificationManner']) && (mb_strlen($this->container['notificationManner']) < 0)) {
                $invalidProperties[] = "invalid value for 'notificationManner', the character length must be bigger than or equal to 0.";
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
    * Gets oneClickAlarmId
    *  **参数解释**： 一键告警ID，通过[[查询一键告警列表](https://support.huaweicloud.com/api-ces/ListOneClickAlarms.html)](tag:hc)[[查询一键告警列表](https://support.huaweicloud.com/intl/zh-cn/api-ces/ListOneClickAlarms.html)](tag:hk)[[查询一键告警列表](https://support.huaweicloud.com/eu/api-ces/ListOneClickAlarms.html)](tag:hws_eu)[[查询一键告警列表](ListOneClickAlarms.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)接口获取一键告警ID。 **约束限制**： 不涉及。 **取值范围**： 只能为字母或者数字，字符长度为1到64。 **默认取值**： 不涉及。
    *
    * @return string
    */
    public function getOneClickAlarmId()
    {
        return $this->container['oneClickAlarmId'];
    }

    /**
    * Sets oneClickAlarmId
    *
    * @param string $oneClickAlarmId **参数解释**： 一键告警ID，通过[[查询一键告警列表](https://support.huaweicloud.com/api-ces/ListOneClickAlarms.html)](tag:hc)[[查询一键告警列表](https://support.huaweicloud.com/intl/zh-cn/api-ces/ListOneClickAlarms.html)](tag:hk)[[查询一键告警列表](https://support.huaweicloud.com/eu/api-ces/ListOneClickAlarms.html)](tag:hws_eu)[[查询一键告警列表](ListOneClickAlarms.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)接口获取一键告警ID。 **约束限制**： 不涉及。 **取值范围**： 只能为字母或者数字，字符长度为1到64。 **默认取值**： 不涉及。
    *
    * @return $this
    */
    public function setOneClickAlarmId($oneClickAlarmId)
    {
        $this->container['oneClickAlarmId'] = $oneClickAlarmId;
        return $this;
    }

    /**
    * Gets dimensionNames
    *  dimensionNames
    *
    * @return \HuaweiCloud\SDK\Ces\V2\Model\DimensionNames
    */
    public function getDimensionNames()
    {
        return $this->container['dimensionNames'];
    }

    /**
    * Sets dimensionNames
    *
    * @param \HuaweiCloud\SDK\Ces\V2\Model\DimensionNames $dimensionNames dimensionNames
    *
    * @return $this
    */
    public function setDimensionNames($dimensionNames)
    {
        $this->container['dimensionNames'] = $dimensionNames;
        return $this;
    }

    /**
    * Gets notificationEnabled
    *  **参数解释**： 是否开启告警通知。   **约束限制**： 若notification_enabled为true，对应的alarm_notifications、ok_notifications至少有一个不能为空。若notification_enabled为false，对应的alarm_notifications、ok_notifications都为空。  **取值范围**： - true：开启。 - false：关闭。 **默认取值**： true
    *
    * @return bool
    */
    public function getNotificationEnabled()
    {
        return $this->container['notificationEnabled'];
    }

    /**
    * Sets notificationEnabled
    *
    * @param bool $notificationEnabled **参数解释**： 是否开启告警通知。   **约束限制**： 若notification_enabled为true，对应的alarm_notifications、ok_notifications至少有一个不能为空。若notification_enabled为false，对应的alarm_notifications、ok_notifications都为空。  **取值范围**： - true：开启。 - false：关闭。 **默认取值**： true
    *
    * @return $this
    */
    public function setNotificationEnabled($notificationEnabled)
    {
        $this->container['notificationEnabled'] = $notificationEnabled;
        return $this;
    }

    /**
    * Gets alarmNotifications
    *  **参数解释**： 触发告警时，联系组/主题订阅的信息。 **约束限制**： 包含的通知信息的数量最多为10个，最少为0个，当notification_enabled字段为true时，该字段和ok_notifications至少其中一个字段不为0个。
    *
    * @return \HuaweiCloud\SDK\Ces\V2\Model\Notification[]|null
    */
    public function getAlarmNotifications()
    {
        return $this->container['alarmNotifications'];
    }

    /**
    * Sets alarmNotifications
    *
    * @param \HuaweiCloud\SDK\Ces\V2\Model\Notification[]|null $alarmNotifications **参数解释**： 触发告警时，联系组/主题订阅的信息。 **约束限制**： 包含的通知信息的数量最多为10个，最少为0个，当notification_enabled字段为true时，该字段和ok_notifications至少其中一个字段不为0个。
    *
    * @return $this
    */
    public function setAlarmNotifications($alarmNotifications)
    {
        $this->container['alarmNotifications'] = $alarmNotifications;
        return $this;
    }

    /**
    * Gets okNotifications
    *  **参数解释**： 告警恢复时，联系组/主题订阅的信息。 **约束限制**： 包含的通知信息的数量最多为10个，最少为0个，当notification_enabled字段为true时，该字段和alarm_notifications至少其中一个字段不为0个。
    *
    * @return \HuaweiCloud\SDK\Ces\V2\Model\Notification[]|null
    */
    public function getOkNotifications()
    {
        return $this->container['okNotifications'];
    }

    /**
    * Sets okNotifications
    *
    * @param \HuaweiCloud\SDK\Ces\V2\Model\Notification[]|null $okNotifications **参数解释**： 告警恢复时，联系组/主题订阅的信息。 **约束限制**： 包含的通知信息的数量最多为10个，最少为0个，当notification_enabled字段为true时，该字段和alarm_notifications至少其中一个字段不为0个。
    *
    * @return $this
    */
    public function setOkNotifications($okNotifications)
    {
        $this->container['okNotifications'] = $okNotifications;
        return $this;
    }

    /**
    * Gets notificationBeginTime
    *  **参数解释**： 告警通知开启时间，如：00:00。 **约束限制**： 当notification_enabled字段为true时，该字段必填。 **取值范围**： 只能包含数字、“:”，长度为1到64个字符。           **默认取值**： 不涉及。
    *
    * @return string|null
    */
    public function getNotificationBeginTime()
    {
        return $this->container['notificationBeginTime'];
    }

    /**
    * Sets notificationBeginTime
    *
    * @param string|null $notificationBeginTime **参数解释**： 告警通知开启时间，如：00:00。 **约束限制**： 当notification_enabled字段为true时，该字段必填。 **取值范围**： 只能包含数字、“:”，长度为1到64个字符。           **默认取值**： 不涉及。
    *
    * @return $this
    */
    public function setNotificationBeginTime($notificationBeginTime)
    {
        $this->container['notificationBeginTime'] = $notificationBeginTime;
        return $this;
    }

    /**
    * Gets notificationEndTime
    *  **参数解释**： 告警通知关闭时间。如 08:00  **约束限制**： 当notification_enabled字段为true时，该字段必填。 **取值范围**： 只能包含数字、“:”，长度为1到64个字符。           **默认取值**： 不涉及。
    *
    * @return string|null
    */
    public function getNotificationEndTime()
    {
        return $this->container['notificationEndTime'];
    }

    /**
    * Sets notificationEndTime
    *
    * @param string|null $notificationEndTime **参数解释**： 告警通知关闭时间。如 08:00  **约束限制**： 当notification_enabled字段为true时，该字段必填。 **取值范围**： 只能包含数字、“:”，长度为1到64个字符。           **默认取值**： 不涉及。
    *
    * @return $this
    */
    public function setNotificationEndTime($notificationEndTime)
    {
        $this->container['notificationEndTime'] = $notificationEndTime;
        return $this;
    }

    /**
    * Gets effectiveTimezone
    *  **参数解释**： 时区，形如：\"GMT-08:00\"、\"GMT+08:00\"、\"GMT+0:00\"。    **约束限制**： 不涉及。 **取值范围**： 长度为1到16个字符。           **默认取值**： 不涉及。
    *
    * @return string|null
    */
    public function getEffectiveTimezone()
    {
        return $this->container['effectiveTimezone'];
    }

    /**
    * Sets effectiveTimezone
    *
    * @param string|null $effectiveTimezone **参数解释**： 时区，形如：\"GMT-08:00\"、\"GMT+08:00\"、\"GMT+0:00\"。    **约束限制**： 不涉及。 **取值范围**： 长度为1到16个字符。           **默认取值**： 不涉及。
    *
    * @return $this
    */
    public function setEffectiveTimezone($effectiveTimezone)
    {
        $this->container['effectiveTimezone'] = $effectiveTimezone;
        return $this;
    }

    /**
    * Gets notificationManner
    *  **参数解释**： 告警的通知方式。 **约束限制**： 当通知方式为联系组/主题订阅时，notification_manner为空。当通知方式为NOTIFICATION_POLICY（通知策略）时，notification_policy_ids必填。 **取值范围**： - NOTIFICATION_GROUP: （**已废弃**）联系组 - TOPIC_SUBSCRIPTION: （**已废弃**）主题订阅 - NOTIFICATION_POLICY：通知策略 **默认取值**： 不涉及
    *
    * @return string|null
    */
    public function getNotificationManner()
    {
        return $this->container['notificationManner'];
    }

    /**
    * Sets notificationManner
    *
    * @param string|null $notificationManner **参数解释**： 告警的通知方式。 **约束限制**： 当通知方式为联系组/主题订阅时，notification_manner为空。当通知方式为NOTIFICATION_POLICY（通知策略）时，notification_policy_ids必填。 **取值范围**： - NOTIFICATION_GROUP: （**已废弃**）联系组 - TOPIC_SUBSCRIPTION: （**已废弃**）主题订阅 - NOTIFICATION_POLICY：通知策略 **默认取值**： 不涉及
    *
    * @return $this
    */
    public function setNotificationManner($notificationManner)
    {
        $this->container['notificationManner'] = $notificationManner;
        return $this;
    }

    /**
    * Gets notificationPolicyIds
    *  **参数解释**： 关联的通知策略ID列表。 **约束限制**： 包含的通知策略ID最多为20个，最少可以不填。对应的notification_manner为NOTIFICATION_POLICY，且notification_enabled为true。
    *
    * @return string[]|null
    */
    public function getNotificationPolicyIds()
    {
        return $this->container['notificationPolicyIds'];
    }

    /**
    * Sets notificationPolicyIds
    *
    * @param string[]|null $notificationPolicyIds **参数解释**： 关联的通知策略ID列表。 **约束限制**： 包含的通知策略ID最多为20个，最少可以不填。对应的notification_manner为NOTIFICATION_POLICY，且notification_enabled为true。
    *
    * @return $this
    */
    public function setNotificationPolicyIds($notificationPolicyIds)
    {
        $this->container['notificationPolicyIds'] = $notificationPolicyIds;
        return $this;
    }

    /**
    * Gets isReset
    *  **参数解释**： 是否以系统一键告警规则重置创建。 **约束限制**： 当one_click_alarm_id为系统一键告警ID时，不会修改任何东西。当one_click_alarm_id为自定义一键告警ID时，如果一键告警处于关闭状态，则会删除该一键告警。如果处于开启状态，则会恢复一键告警的所有状态，之前的修改都不会保留。 **取值范围**： - true: 一键告警规则重置创建 - false: 一键告警规则不重置创建 **默认取值**： 不涉及。
    *
    * @return bool|null
    */
    public function getIsReset()
    {
        return $this->container['isReset'];
    }

    /**
    * Sets isReset
    *
    * @param bool|null $isReset **参数解释**： 是否以系统一键告警规则重置创建。 **约束限制**： 当one_click_alarm_id为系统一键告警ID时，不会修改任何东西。当one_click_alarm_id为自定义一键告警ID时，如果一键告警处于关闭状态，则会删除该一键告警。如果处于开启状态，则会恢复一键告警的所有状态，之前的修改都不会保留。 **取值范围**： - true: 一键告警规则重置创建 - false: 一键告警规则不重置创建 **默认取值**： 不涉及。
    *
    * @return $this
    */
    public function setIsReset($isReset)
    {
        $this->container['isReset'] = $isReset;
        return $this;
    }

    /**
    * Gets enabledAlarmIds
    *  **参数解释**： 以系统一键告警ID开启一键告警时可选择需要开启的一键告警规则ID，默认为该服务下的所有一键告警规则ID。以自定义一键告警ID修改时，为修改的告警规则ID，否则告警规则不开启。 **约束限制**： 数组元素个数0到50。
    *
    * @return string[]|null
    */
    public function getEnabledAlarmIds()
    {
        return $this->container['enabledAlarmIds'];
    }

    /**
    * Sets enabledAlarmIds
    *
    * @param string[]|null $enabledAlarmIds **参数解释**： 以系统一键告警ID开启一键告警时可选择需要开启的一键告警规则ID，默认为该服务下的所有一键告警规则ID。以自定义一键告警ID修改时，为修改的告警规则ID，否则告警规则不开启。 **约束限制**： 数组元素个数0到50。
    *
    * @return $this
    */
    public function setEnabledAlarmIds($enabledAlarmIds)
    {
        $this->container['enabledAlarmIds'] = $enabledAlarmIds;
        return $this;
    }

    /**
    * Gets oneClickUpdateAlarms
    *  **参数解释**： 需要同时修改告警策略时传递的参数。 **约束限制**： 不涉及。
    *
    * @return \HuaweiCloud\SDK\Ces\V2\Model\EnableOneClickAlarmRequestBodyOneClickUpdateAlarms[]|null
    */
    public function getOneClickUpdateAlarms()
    {
        return $this->container['oneClickUpdateAlarms'];
    }

    /**
    * Sets oneClickUpdateAlarms
    *
    * @param \HuaweiCloud\SDK\Ces\V2\Model\EnableOneClickAlarmRequestBodyOneClickUpdateAlarms[]|null $oneClickUpdateAlarms **参数解释**： 需要同时修改告警策略时传递的参数。 **约束限制**： 不涉及。
    *
    * @return $this
    */
    public function setOneClickUpdateAlarms($oneClickUpdateAlarms)
    {
        $this->container['oneClickUpdateAlarms'] = $oneClickUpdateAlarms;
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

