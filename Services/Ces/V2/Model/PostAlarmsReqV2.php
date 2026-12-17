<?php

namespace HuaweiCloud\SDK\Ces\V2\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class PostAlarmsReqV2 implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'PostAlarmsReqV2';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * name  **参数解释**： 告警规则名称。 **约束限制**： 不涉及。 **取值范围**： 只能包含0-9/a-z/A-Z/_/-或汉字，长度1到128个字符。           **默认取值**： 不涉及。
    * description  **参数解释**： 告警规则描述信息。     **约束限制**： 不涉及。 **取值范围**： 长度为0到256个字符。        **默认取值**： 不涉及。
    * namespace  **参数解释**： 查询服务的命名空间，各服务命名空间请参阅[[支持监控的服务列表](https://support.huaweicloud.com/api-ces/ces_03_0059.html)](tag:hc)[[支持监控的服务列表](https://support.huaweicloud.com/intl/zh-cn/api-ces/ces_03_0059.html)](tag:hk)[[支持监控的服务列表](https://support.huaweicloud.com/eu/en-us/api-ces/ces_03_0059.html)](tag:hws_eu)[[支持监控的服务列表](ces_03_0059.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)。    **约束限制**： 不涉及。 **取值范围**： 格式为service.item，如SYS.ECS（弹性云服务器）；service和item必须是字符串，必须以字母开头，只能包含0-9/a-z/A-Z/_。字符串的长度在 0 到 32个字符之间。        **默认取值**： 不涉及。
    * resourceGroupId  **参数解释**： 资源分组ID，通过[[查询资源分组列表](https://support.huaweicloud.com/api-ces/ListResourceGroups.html)](tag:hc)[[查询资源分组列表](https://support.huaweicloud.com/intl/zh-cn/api-ces/ListResourceGroups.html)](tag:hk)[[查询资源分组列表](https://support.huaweicloud.com/eu/api-ces/ListResourceGroups.html)](tag:hws_eu)[[查询资源分组列表](ListResourceGroups.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)接口获取资源分组ID。 **约束限制**： 不涉及。  **取值范围**： 以rg开头，后跟22位由字母或数字组成的字符串。长度为2到24个字符。       **默认取值**： 不涉及。
    * resources  **参数解释**： 资源列表。 **约束限制**： - 告警规则类型为全部资源时，资源维度值传空。 - 告警规则类型为资源分组时，资源维度值必填。 - 告警规则类型为指定资源时，资源维度值必填，可以同时指定监控多个资源。最多可以指定1000个资源维度。
    * policies  **参数解释**： 告警策略。 **约束限制**： 当alarm_template_id字段为空时必填，不为空时不填。最多包含50个策略，最少为0个。当policies不为空时，policy中的必填项不能为空。
    * type  type
    * ruleType  ruleType
    * alarmNotifications  **参数解释**： 触发告警时，联系组/主题订阅的信息。 **约束限制**： 包含的通知信息的数量最多为10个，最少为0个，当notification_enabled字段为true时，该字段和ok_notifications至少其中一个字段不为0个。
    * okNotifications  **参数解释**： 告警恢复时，联系组/主题订阅的信息。 **约束限制**： 包含的通知信息的数量最多为10个，最少为0个，当notification_enabled字段为true时，该字段和alarm_notifications至少其中一个字段不为0个。
    * notificationBeginTime  **参数解释**： 告警通知开启时间，如：00:00。 **约束限制**： 当notification_enabled字段为true时，该字段必填。 **取值范围**： 只能包含数字、“:”，长度为1到64个字符。           **默认取值**： 不涉及。
    * notificationEndTime  **参数解释**： 告警通知关闭时间。如 08:00  **约束限制**： 当notification_enabled字段为true时，该字段必填。 **取值范围**： 只能包含数字、“:”，长度为1到64个字符。           **默认取值**： 不涉及。
    * effectiveTimezone  **参数解释**： 时区，形如：\"GMT-08:00\"、\"GMT+08:00\"、\"GMT+0:00\"。    **约束限制**： 不涉及。 **取值范围**： 长度为1到16个字符。           **默认取值**： 不涉及。
    * enterpriseProjectId  **参数解释**： 企业项目ID。如何查询企业项目ID，请参考[[获取企业项目ID](https://support.huaweicloud.com/api-ces/ces_03_0061.html)](tag:hc)[[获取企业项目ID](https://support.huaweicloud.com/intl/zh-cn/api-ces/ces_03_0061.html)](tag:hk)[[获取企业项目ID](https://support.huaweicloud.com/eu/en-us/api-ces/ces_03_0061.html)](tag:hws_eu)[[获取企业项目ID](ces_03_0061.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)。     **约束限制**： 不涉及。 **取值范围**： 只能包含小写字母、数字、“-”。0 代表默认企业项目ID。 **默认取值**： 不涉及。
    * enabled  **参数解释**： 是否开启告警规则。     **约束限制**： 不涉及。 **取值范围**： 布尔值。 - true:开启。 - false:关闭。 **默认取值**： false
    * ignoreInsufficientData  **参数解释**： 指标无数据上报时无数据处理方法，是否忽略数据不足状态的告警（废弃字段，请使用新参数no_data_processing_mode）。 **约束限制**： 不涉及 **取值范围**： - true：忽略，不产生无数据告警。 - false：不忽略，产生无数据告警。 **默认取值**： false
    * noDataProcessingMode  noDataProcessingMode
    * notificationEnabled  **参数解释**： 是否开启告警通知。   **约束限制**： 若notification_enabled为true，对应的alarm_notifications、ok_notifications至少有一个不能为空。若notification_enabled为false，对应的alarm_notifications、ok_notifications都为空。  **取值范围**： - true：开启。 - false：关闭。 **默认取值**： true
    * alarmTemplateId  **参数解释**： 告警规则关联告警模板ID，通过[[查询告警模板列表](https://support.huaweicloud.com/api-ces/ListAlarmTemplates.html)](tag:hc)[[查询告警模板列表](https://support.huaweicloud.com/intl/zh-cn/api-ces/ListAlarmTemplates.html)](tag:hk)[[查询告警模板列表](https://support.huaweicloud.com/eu/api-ces/ListAlarmTemplates.html)](tag:hws_eu)[[查询告警模板列表](ListAlarmTemplates.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)接口获取告警模板ID。 **约束限制**： 如果传了，告警规则关联的策略会和告警模板策略联动变化。 **取值范围**： 以at开头，只包含字母、数字，长度为2到64个字符。          **默认取值**： 不涉及。
    * tags  **参数解释**： 租户标签列表。 **约束限制**： 最多包含20个标签，最少可以不填。
    * productName  **参数解释**： [天翼云、移动云不支持该字段。](tag:ctc,cmcc)创建告警规则，资源层级为云产品时，需要指明规则的云产品名称，一般由\"服务命名空间,服务首层维度名称\"组成，如\"SYS.ECS,instance_id\"。 **约束限制**： 不涉及。 **取值范围**： 长度为0到128个字符。 **默认取值**： 不涉及。
    * resourceLevel  **参数解释**： [天翼云、移动云不支持该字段。](tag:ctc,cmcc)创建告警规则，需要指定的资源层级。 **约束限制**： 不涉及。 **取值范围**： - product：云产品类型。 - dimension：子维度类型。 **默认取值**： 子维度。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'name' => 'string',
            'description' => 'string',
            'namespace' => 'string',
            'resourceGroupId' => 'string',
            'resources' => '\HuaweiCloud\SDK\Ces\V2\Model\Dimension[][]',
            'policies' => '\HuaweiCloud\SDK\Ces\V2\Model\AlarmRulePolicy[]',
            'type' => '\HuaweiCloud\SDK\Ces\V2\Model\AlarmType',
            'ruleType' => '\HuaweiCloud\SDK\Ces\V2\Model\RuleType',
            'alarmNotifications' => '\HuaweiCloud\SDK\Ces\V2\Model\Notification[]',
            'okNotifications' => '\HuaweiCloud\SDK\Ces\V2\Model\Notification[]',
            'notificationBeginTime' => 'string',
            'notificationEndTime' => 'string',
            'effectiveTimezone' => 'string',
            'enterpriseProjectId' => 'string',
            'enabled' => 'bool',
            'ignoreInsufficientData' => 'bool',
            'noDataProcessingMode' => '\HuaweiCloud\SDK\Ces\V2\Model\NoDataProcessingMode',
            'notificationEnabled' => 'bool',
            'alarmTemplateId' => 'string',
            'tags' => '\HuaweiCloud\SDK\Ces\V2\Model\ResourceTag[]',
            'productName' => 'string',
            'resourceLevel' => 'string'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * name  **参数解释**： 告警规则名称。 **约束限制**： 不涉及。 **取值范围**： 只能包含0-9/a-z/A-Z/_/-或汉字，长度1到128个字符。           **默认取值**： 不涉及。
    * description  **参数解释**： 告警规则描述信息。     **约束限制**： 不涉及。 **取值范围**： 长度为0到256个字符。        **默认取值**： 不涉及。
    * namespace  **参数解释**： 查询服务的命名空间，各服务命名空间请参阅[[支持监控的服务列表](https://support.huaweicloud.com/api-ces/ces_03_0059.html)](tag:hc)[[支持监控的服务列表](https://support.huaweicloud.com/intl/zh-cn/api-ces/ces_03_0059.html)](tag:hk)[[支持监控的服务列表](https://support.huaweicloud.com/eu/en-us/api-ces/ces_03_0059.html)](tag:hws_eu)[[支持监控的服务列表](ces_03_0059.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)。    **约束限制**： 不涉及。 **取值范围**： 格式为service.item，如SYS.ECS（弹性云服务器）；service和item必须是字符串，必须以字母开头，只能包含0-9/a-z/A-Z/_。字符串的长度在 0 到 32个字符之间。        **默认取值**： 不涉及。
    * resourceGroupId  **参数解释**： 资源分组ID，通过[[查询资源分组列表](https://support.huaweicloud.com/api-ces/ListResourceGroups.html)](tag:hc)[[查询资源分组列表](https://support.huaweicloud.com/intl/zh-cn/api-ces/ListResourceGroups.html)](tag:hk)[[查询资源分组列表](https://support.huaweicloud.com/eu/api-ces/ListResourceGroups.html)](tag:hws_eu)[[查询资源分组列表](ListResourceGroups.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)接口获取资源分组ID。 **约束限制**： 不涉及。  **取值范围**： 以rg开头，后跟22位由字母或数字组成的字符串。长度为2到24个字符。       **默认取值**： 不涉及。
    * resources  **参数解释**： 资源列表。 **约束限制**： - 告警规则类型为全部资源时，资源维度值传空。 - 告警规则类型为资源分组时，资源维度值必填。 - 告警规则类型为指定资源时，资源维度值必填，可以同时指定监控多个资源。最多可以指定1000个资源维度。
    * policies  **参数解释**： 告警策略。 **约束限制**： 当alarm_template_id字段为空时必填，不为空时不填。最多包含50个策略，最少为0个。当policies不为空时，policy中的必填项不能为空。
    * type  type
    * ruleType  ruleType
    * alarmNotifications  **参数解释**： 触发告警时，联系组/主题订阅的信息。 **约束限制**： 包含的通知信息的数量最多为10个，最少为0个，当notification_enabled字段为true时，该字段和ok_notifications至少其中一个字段不为0个。
    * okNotifications  **参数解释**： 告警恢复时，联系组/主题订阅的信息。 **约束限制**： 包含的通知信息的数量最多为10个，最少为0个，当notification_enabled字段为true时，该字段和alarm_notifications至少其中一个字段不为0个。
    * notificationBeginTime  **参数解释**： 告警通知开启时间，如：00:00。 **约束限制**： 当notification_enabled字段为true时，该字段必填。 **取值范围**： 只能包含数字、“:”，长度为1到64个字符。           **默认取值**： 不涉及。
    * notificationEndTime  **参数解释**： 告警通知关闭时间。如 08:00  **约束限制**： 当notification_enabled字段为true时，该字段必填。 **取值范围**： 只能包含数字、“:”，长度为1到64个字符。           **默认取值**： 不涉及。
    * effectiveTimezone  **参数解释**： 时区，形如：\"GMT-08:00\"、\"GMT+08:00\"、\"GMT+0:00\"。    **约束限制**： 不涉及。 **取值范围**： 长度为1到16个字符。           **默认取值**： 不涉及。
    * enterpriseProjectId  **参数解释**： 企业项目ID。如何查询企业项目ID，请参考[[获取企业项目ID](https://support.huaweicloud.com/api-ces/ces_03_0061.html)](tag:hc)[[获取企业项目ID](https://support.huaweicloud.com/intl/zh-cn/api-ces/ces_03_0061.html)](tag:hk)[[获取企业项目ID](https://support.huaweicloud.com/eu/en-us/api-ces/ces_03_0061.html)](tag:hws_eu)[[获取企业项目ID](ces_03_0061.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)。     **约束限制**： 不涉及。 **取值范围**： 只能包含小写字母、数字、“-”。0 代表默认企业项目ID。 **默认取值**： 不涉及。
    * enabled  **参数解释**： 是否开启告警规则。     **约束限制**： 不涉及。 **取值范围**： 布尔值。 - true:开启。 - false:关闭。 **默认取值**： false
    * ignoreInsufficientData  **参数解释**： 指标无数据上报时无数据处理方法，是否忽略数据不足状态的告警（废弃字段，请使用新参数no_data_processing_mode）。 **约束限制**： 不涉及 **取值范围**： - true：忽略，不产生无数据告警。 - false：不忽略，产生无数据告警。 **默认取值**： false
    * noDataProcessingMode  noDataProcessingMode
    * notificationEnabled  **参数解释**： 是否开启告警通知。   **约束限制**： 若notification_enabled为true，对应的alarm_notifications、ok_notifications至少有一个不能为空。若notification_enabled为false，对应的alarm_notifications、ok_notifications都为空。  **取值范围**： - true：开启。 - false：关闭。 **默认取值**： true
    * alarmTemplateId  **参数解释**： 告警规则关联告警模板ID，通过[[查询告警模板列表](https://support.huaweicloud.com/api-ces/ListAlarmTemplates.html)](tag:hc)[[查询告警模板列表](https://support.huaweicloud.com/intl/zh-cn/api-ces/ListAlarmTemplates.html)](tag:hk)[[查询告警模板列表](https://support.huaweicloud.com/eu/api-ces/ListAlarmTemplates.html)](tag:hws_eu)[[查询告警模板列表](ListAlarmTemplates.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)接口获取告警模板ID。 **约束限制**： 如果传了，告警规则关联的策略会和告警模板策略联动变化。 **取值范围**： 以at开头，只包含字母、数字，长度为2到64个字符。          **默认取值**： 不涉及。
    * tags  **参数解释**： 租户标签列表。 **约束限制**： 最多包含20个标签，最少可以不填。
    * productName  **参数解释**： [天翼云、移动云不支持该字段。](tag:ctc,cmcc)创建告警规则，资源层级为云产品时，需要指明规则的云产品名称，一般由\"服务命名空间,服务首层维度名称\"组成，如\"SYS.ECS,instance_id\"。 **约束限制**： 不涉及。 **取值范围**： 长度为0到128个字符。 **默认取值**： 不涉及。
    * resourceLevel  **参数解释**： [天翼云、移动云不支持该字段。](tag:ctc,cmcc)创建告警规则，需要指定的资源层级。 **约束限制**： 不涉及。 **取值范围**： - product：云产品类型。 - dimension：子维度类型。 **默认取值**： 子维度。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'name' => null,
        'description' => null,
        'namespace' => null,
        'resourceGroupId' => null,
        'resources' => null,
        'policies' => null,
        'type' => null,
        'ruleType' => null,
        'alarmNotifications' => null,
        'okNotifications' => null,
        'notificationBeginTime' => null,
        'notificationEndTime' => null,
        'effectiveTimezone' => null,
        'enterpriseProjectId' => null,
        'enabled' => null,
        'ignoreInsufficientData' => null,
        'noDataProcessingMode' => null,
        'notificationEnabled' => null,
        'alarmTemplateId' => null,
        'tags' => null,
        'productName' => null,
        'resourceLevel' => null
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
    * name  **参数解释**： 告警规则名称。 **约束限制**： 不涉及。 **取值范围**： 只能包含0-9/a-z/A-Z/_/-或汉字，长度1到128个字符。           **默认取值**： 不涉及。
    * description  **参数解释**： 告警规则描述信息。     **约束限制**： 不涉及。 **取值范围**： 长度为0到256个字符。        **默认取值**： 不涉及。
    * namespace  **参数解释**： 查询服务的命名空间，各服务命名空间请参阅[[支持监控的服务列表](https://support.huaweicloud.com/api-ces/ces_03_0059.html)](tag:hc)[[支持监控的服务列表](https://support.huaweicloud.com/intl/zh-cn/api-ces/ces_03_0059.html)](tag:hk)[[支持监控的服务列表](https://support.huaweicloud.com/eu/en-us/api-ces/ces_03_0059.html)](tag:hws_eu)[[支持监控的服务列表](ces_03_0059.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)。    **约束限制**： 不涉及。 **取值范围**： 格式为service.item，如SYS.ECS（弹性云服务器）；service和item必须是字符串，必须以字母开头，只能包含0-9/a-z/A-Z/_。字符串的长度在 0 到 32个字符之间。        **默认取值**： 不涉及。
    * resourceGroupId  **参数解释**： 资源分组ID，通过[[查询资源分组列表](https://support.huaweicloud.com/api-ces/ListResourceGroups.html)](tag:hc)[[查询资源分组列表](https://support.huaweicloud.com/intl/zh-cn/api-ces/ListResourceGroups.html)](tag:hk)[[查询资源分组列表](https://support.huaweicloud.com/eu/api-ces/ListResourceGroups.html)](tag:hws_eu)[[查询资源分组列表](ListResourceGroups.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)接口获取资源分组ID。 **约束限制**： 不涉及。  **取值范围**： 以rg开头，后跟22位由字母或数字组成的字符串。长度为2到24个字符。       **默认取值**： 不涉及。
    * resources  **参数解释**： 资源列表。 **约束限制**： - 告警规则类型为全部资源时，资源维度值传空。 - 告警规则类型为资源分组时，资源维度值必填。 - 告警规则类型为指定资源时，资源维度值必填，可以同时指定监控多个资源。最多可以指定1000个资源维度。
    * policies  **参数解释**： 告警策略。 **约束限制**： 当alarm_template_id字段为空时必填，不为空时不填。最多包含50个策略，最少为0个。当policies不为空时，policy中的必填项不能为空。
    * type  type
    * ruleType  ruleType
    * alarmNotifications  **参数解释**： 触发告警时，联系组/主题订阅的信息。 **约束限制**： 包含的通知信息的数量最多为10个，最少为0个，当notification_enabled字段为true时，该字段和ok_notifications至少其中一个字段不为0个。
    * okNotifications  **参数解释**： 告警恢复时，联系组/主题订阅的信息。 **约束限制**： 包含的通知信息的数量最多为10个，最少为0个，当notification_enabled字段为true时，该字段和alarm_notifications至少其中一个字段不为0个。
    * notificationBeginTime  **参数解释**： 告警通知开启时间，如：00:00。 **约束限制**： 当notification_enabled字段为true时，该字段必填。 **取值范围**： 只能包含数字、“:”，长度为1到64个字符。           **默认取值**： 不涉及。
    * notificationEndTime  **参数解释**： 告警通知关闭时间。如 08:00  **约束限制**： 当notification_enabled字段为true时，该字段必填。 **取值范围**： 只能包含数字、“:”，长度为1到64个字符。           **默认取值**： 不涉及。
    * effectiveTimezone  **参数解释**： 时区，形如：\"GMT-08:00\"、\"GMT+08:00\"、\"GMT+0:00\"。    **约束限制**： 不涉及。 **取值范围**： 长度为1到16个字符。           **默认取值**： 不涉及。
    * enterpriseProjectId  **参数解释**： 企业项目ID。如何查询企业项目ID，请参考[[获取企业项目ID](https://support.huaweicloud.com/api-ces/ces_03_0061.html)](tag:hc)[[获取企业项目ID](https://support.huaweicloud.com/intl/zh-cn/api-ces/ces_03_0061.html)](tag:hk)[[获取企业项目ID](https://support.huaweicloud.com/eu/en-us/api-ces/ces_03_0061.html)](tag:hws_eu)[[获取企业项目ID](ces_03_0061.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)。     **约束限制**： 不涉及。 **取值范围**： 只能包含小写字母、数字、“-”。0 代表默认企业项目ID。 **默认取值**： 不涉及。
    * enabled  **参数解释**： 是否开启告警规则。     **约束限制**： 不涉及。 **取值范围**： 布尔值。 - true:开启。 - false:关闭。 **默认取值**： false
    * ignoreInsufficientData  **参数解释**： 指标无数据上报时无数据处理方法，是否忽略数据不足状态的告警（废弃字段，请使用新参数no_data_processing_mode）。 **约束限制**： 不涉及 **取值范围**： - true：忽略，不产生无数据告警。 - false：不忽略，产生无数据告警。 **默认取值**： false
    * noDataProcessingMode  noDataProcessingMode
    * notificationEnabled  **参数解释**： 是否开启告警通知。   **约束限制**： 若notification_enabled为true，对应的alarm_notifications、ok_notifications至少有一个不能为空。若notification_enabled为false，对应的alarm_notifications、ok_notifications都为空。  **取值范围**： - true：开启。 - false：关闭。 **默认取值**： true
    * alarmTemplateId  **参数解释**： 告警规则关联告警模板ID，通过[[查询告警模板列表](https://support.huaweicloud.com/api-ces/ListAlarmTemplates.html)](tag:hc)[[查询告警模板列表](https://support.huaweicloud.com/intl/zh-cn/api-ces/ListAlarmTemplates.html)](tag:hk)[[查询告警模板列表](https://support.huaweicloud.com/eu/api-ces/ListAlarmTemplates.html)](tag:hws_eu)[[查询告警模板列表](ListAlarmTemplates.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)接口获取告警模板ID。 **约束限制**： 如果传了，告警规则关联的策略会和告警模板策略联动变化。 **取值范围**： 以at开头，只包含字母、数字，长度为2到64个字符。          **默认取值**： 不涉及。
    * tags  **参数解释**： 租户标签列表。 **约束限制**： 最多包含20个标签，最少可以不填。
    * productName  **参数解释**： [天翼云、移动云不支持该字段。](tag:ctc,cmcc)创建告警规则，资源层级为云产品时，需要指明规则的云产品名称，一般由\"服务命名空间,服务首层维度名称\"组成，如\"SYS.ECS,instance_id\"。 **约束限制**： 不涉及。 **取值范围**： 长度为0到128个字符。 **默认取值**： 不涉及。
    * resourceLevel  **参数解释**： [天翼云、移动云不支持该字段。](tag:ctc,cmcc)创建告警规则，需要指定的资源层级。 **约束限制**： 不涉及。 **取值范围**： - product：云产品类型。 - dimension：子维度类型。 **默认取值**： 子维度。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'name' => 'name',
            'description' => 'description',
            'namespace' => 'namespace',
            'resourceGroupId' => 'resource_group_id',
            'resources' => 'resources',
            'policies' => 'policies',
            'type' => 'type',
            'ruleType' => 'rule_type',
            'alarmNotifications' => 'alarm_notifications',
            'okNotifications' => 'ok_notifications',
            'notificationBeginTime' => 'notification_begin_time',
            'notificationEndTime' => 'notification_end_time',
            'effectiveTimezone' => 'effective_timezone',
            'enterpriseProjectId' => 'enterprise_project_id',
            'enabled' => 'enabled',
            'ignoreInsufficientData' => 'ignore_insufficient_data',
            'noDataProcessingMode' => 'no_data_processing_mode',
            'notificationEnabled' => 'notification_enabled',
            'alarmTemplateId' => 'alarm_template_id',
            'tags' => 'tags',
            'productName' => 'product_name',
            'resourceLevel' => 'resource_level'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * name  **参数解释**： 告警规则名称。 **约束限制**： 不涉及。 **取值范围**： 只能包含0-9/a-z/A-Z/_/-或汉字，长度1到128个字符。           **默认取值**： 不涉及。
    * description  **参数解释**： 告警规则描述信息。     **约束限制**： 不涉及。 **取值范围**： 长度为0到256个字符。        **默认取值**： 不涉及。
    * namespace  **参数解释**： 查询服务的命名空间，各服务命名空间请参阅[[支持监控的服务列表](https://support.huaweicloud.com/api-ces/ces_03_0059.html)](tag:hc)[[支持监控的服务列表](https://support.huaweicloud.com/intl/zh-cn/api-ces/ces_03_0059.html)](tag:hk)[[支持监控的服务列表](https://support.huaweicloud.com/eu/en-us/api-ces/ces_03_0059.html)](tag:hws_eu)[[支持监控的服务列表](ces_03_0059.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)。    **约束限制**： 不涉及。 **取值范围**： 格式为service.item，如SYS.ECS（弹性云服务器）；service和item必须是字符串，必须以字母开头，只能包含0-9/a-z/A-Z/_。字符串的长度在 0 到 32个字符之间。        **默认取值**： 不涉及。
    * resourceGroupId  **参数解释**： 资源分组ID，通过[[查询资源分组列表](https://support.huaweicloud.com/api-ces/ListResourceGroups.html)](tag:hc)[[查询资源分组列表](https://support.huaweicloud.com/intl/zh-cn/api-ces/ListResourceGroups.html)](tag:hk)[[查询资源分组列表](https://support.huaweicloud.com/eu/api-ces/ListResourceGroups.html)](tag:hws_eu)[[查询资源分组列表](ListResourceGroups.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)接口获取资源分组ID。 **约束限制**： 不涉及。  **取值范围**： 以rg开头，后跟22位由字母或数字组成的字符串。长度为2到24个字符。       **默认取值**： 不涉及。
    * resources  **参数解释**： 资源列表。 **约束限制**： - 告警规则类型为全部资源时，资源维度值传空。 - 告警规则类型为资源分组时，资源维度值必填。 - 告警规则类型为指定资源时，资源维度值必填，可以同时指定监控多个资源。最多可以指定1000个资源维度。
    * policies  **参数解释**： 告警策略。 **约束限制**： 当alarm_template_id字段为空时必填，不为空时不填。最多包含50个策略，最少为0个。当policies不为空时，policy中的必填项不能为空。
    * type  type
    * ruleType  ruleType
    * alarmNotifications  **参数解释**： 触发告警时，联系组/主题订阅的信息。 **约束限制**： 包含的通知信息的数量最多为10个，最少为0个，当notification_enabled字段为true时，该字段和ok_notifications至少其中一个字段不为0个。
    * okNotifications  **参数解释**： 告警恢复时，联系组/主题订阅的信息。 **约束限制**： 包含的通知信息的数量最多为10个，最少为0个，当notification_enabled字段为true时，该字段和alarm_notifications至少其中一个字段不为0个。
    * notificationBeginTime  **参数解释**： 告警通知开启时间，如：00:00。 **约束限制**： 当notification_enabled字段为true时，该字段必填。 **取值范围**： 只能包含数字、“:”，长度为1到64个字符。           **默认取值**： 不涉及。
    * notificationEndTime  **参数解释**： 告警通知关闭时间。如 08:00  **约束限制**： 当notification_enabled字段为true时，该字段必填。 **取值范围**： 只能包含数字、“:”，长度为1到64个字符。           **默认取值**： 不涉及。
    * effectiveTimezone  **参数解释**： 时区，形如：\"GMT-08:00\"、\"GMT+08:00\"、\"GMT+0:00\"。    **约束限制**： 不涉及。 **取值范围**： 长度为1到16个字符。           **默认取值**： 不涉及。
    * enterpriseProjectId  **参数解释**： 企业项目ID。如何查询企业项目ID，请参考[[获取企业项目ID](https://support.huaweicloud.com/api-ces/ces_03_0061.html)](tag:hc)[[获取企业项目ID](https://support.huaweicloud.com/intl/zh-cn/api-ces/ces_03_0061.html)](tag:hk)[[获取企业项目ID](https://support.huaweicloud.com/eu/en-us/api-ces/ces_03_0061.html)](tag:hws_eu)[[获取企业项目ID](ces_03_0061.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)。     **约束限制**： 不涉及。 **取值范围**： 只能包含小写字母、数字、“-”。0 代表默认企业项目ID。 **默认取值**： 不涉及。
    * enabled  **参数解释**： 是否开启告警规则。     **约束限制**： 不涉及。 **取值范围**： 布尔值。 - true:开启。 - false:关闭。 **默认取值**： false
    * ignoreInsufficientData  **参数解释**： 指标无数据上报时无数据处理方法，是否忽略数据不足状态的告警（废弃字段，请使用新参数no_data_processing_mode）。 **约束限制**： 不涉及 **取值范围**： - true：忽略，不产生无数据告警。 - false：不忽略，产生无数据告警。 **默认取值**： false
    * noDataProcessingMode  noDataProcessingMode
    * notificationEnabled  **参数解释**： 是否开启告警通知。   **约束限制**： 若notification_enabled为true，对应的alarm_notifications、ok_notifications至少有一个不能为空。若notification_enabled为false，对应的alarm_notifications、ok_notifications都为空。  **取值范围**： - true：开启。 - false：关闭。 **默认取值**： true
    * alarmTemplateId  **参数解释**： 告警规则关联告警模板ID，通过[[查询告警模板列表](https://support.huaweicloud.com/api-ces/ListAlarmTemplates.html)](tag:hc)[[查询告警模板列表](https://support.huaweicloud.com/intl/zh-cn/api-ces/ListAlarmTemplates.html)](tag:hk)[[查询告警模板列表](https://support.huaweicloud.com/eu/api-ces/ListAlarmTemplates.html)](tag:hws_eu)[[查询告警模板列表](ListAlarmTemplates.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)接口获取告警模板ID。 **约束限制**： 如果传了，告警规则关联的策略会和告警模板策略联动变化。 **取值范围**： 以at开头，只包含字母、数字，长度为2到64个字符。          **默认取值**： 不涉及。
    * tags  **参数解释**： 租户标签列表。 **约束限制**： 最多包含20个标签，最少可以不填。
    * productName  **参数解释**： [天翼云、移动云不支持该字段。](tag:ctc,cmcc)创建告警规则，资源层级为云产品时，需要指明规则的云产品名称，一般由\"服务命名空间,服务首层维度名称\"组成，如\"SYS.ECS,instance_id\"。 **约束限制**： 不涉及。 **取值范围**： 长度为0到128个字符。 **默认取值**： 不涉及。
    * resourceLevel  **参数解释**： [天翼云、移动云不支持该字段。](tag:ctc,cmcc)创建告警规则，需要指定的资源层级。 **约束限制**： 不涉及。 **取值范围**： - product：云产品类型。 - dimension：子维度类型。 **默认取值**： 子维度。
    *
    * @var string[]
    */
    protected static $setters = [
            'name' => 'setName',
            'description' => 'setDescription',
            'namespace' => 'setNamespace',
            'resourceGroupId' => 'setResourceGroupId',
            'resources' => 'setResources',
            'policies' => 'setPolicies',
            'type' => 'setType',
            'ruleType' => 'setRuleType',
            'alarmNotifications' => 'setAlarmNotifications',
            'okNotifications' => 'setOkNotifications',
            'notificationBeginTime' => 'setNotificationBeginTime',
            'notificationEndTime' => 'setNotificationEndTime',
            'effectiveTimezone' => 'setEffectiveTimezone',
            'enterpriseProjectId' => 'setEnterpriseProjectId',
            'enabled' => 'setEnabled',
            'ignoreInsufficientData' => 'setIgnoreInsufficientData',
            'noDataProcessingMode' => 'setNoDataProcessingMode',
            'notificationEnabled' => 'setNotificationEnabled',
            'alarmTemplateId' => 'setAlarmTemplateId',
            'tags' => 'setTags',
            'productName' => 'setProductName',
            'resourceLevel' => 'setResourceLevel'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * name  **参数解释**： 告警规则名称。 **约束限制**： 不涉及。 **取值范围**： 只能包含0-9/a-z/A-Z/_/-或汉字，长度1到128个字符。           **默认取值**： 不涉及。
    * description  **参数解释**： 告警规则描述信息。     **约束限制**： 不涉及。 **取值范围**： 长度为0到256个字符。        **默认取值**： 不涉及。
    * namespace  **参数解释**： 查询服务的命名空间，各服务命名空间请参阅[[支持监控的服务列表](https://support.huaweicloud.com/api-ces/ces_03_0059.html)](tag:hc)[[支持监控的服务列表](https://support.huaweicloud.com/intl/zh-cn/api-ces/ces_03_0059.html)](tag:hk)[[支持监控的服务列表](https://support.huaweicloud.com/eu/en-us/api-ces/ces_03_0059.html)](tag:hws_eu)[[支持监控的服务列表](ces_03_0059.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)。    **约束限制**： 不涉及。 **取值范围**： 格式为service.item，如SYS.ECS（弹性云服务器）；service和item必须是字符串，必须以字母开头，只能包含0-9/a-z/A-Z/_。字符串的长度在 0 到 32个字符之间。        **默认取值**： 不涉及。
    * resourceGroupId  **参数解释**： 资源分组ID，通过[[查询资源分组列表](https://support.huaweicloud.com/api-ces/ListResourceGroups.html)](tag:hc)[[查询资源分组列表](https://support.huaweicloud.com/intl/zh-cn/api-ces/ListResourceGroups.html)](tag:hk)[[查询资源分组列表](https://support.huaweicloud.com/eu/api-ces/ListResourceGroups.html)](tag:hws_eu)[[查询资源分组列表](ListResourceGroups.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)接口获取资源分组ID。 **约束限制**： 不涉及。  **取值范围**： 以rg开头，后跟22位由字母或数字组成的字符串。长度为2到24个字符。       **默认取值**： 不涉及。
    * resources  **参数解释**： 资源列表。 **约束限制**： - 告警规则类型为全部资源时，资源维度值传空。 - 告警规则类型为资源分组时，资源维度值必填。 - 告警规则类型为指定资源时，资源维度值必填，可以同时指定监控多个资源。最多可以指定1000个资源维度。
    * policies  **参数解释**： 告警策略。 **约束限制**： 当alarm_template_id字段为空时必填，不为空时不填。最多包含50个策略，最少为0个。当policies不为空时，policy中的必填项不能为空。
    * type  type
    * ruleType  ruleType
    * alarmNotifications  **参数解释**： 触发告警时，联系组/主题订阅的信息。 **约束限制**： 包含的通知信息的数量最多为10个，最少为0个，当notification_enabled字段为true时，该字段和ok_notifications至少其中一个字段不为0个。
    * okNotifications  **参数解释**： 告警恢复时，联系组/主题订阅的信息。 **约束限制**： 包含的通知信息的数量最多为10个，最少为0个，当notification_enabled字段为true时，该字段和alarm_notifications至少其中一个字段不为0个。
    * notificationBeginTime  **参数解释**： 告警通知开启时间，如：00:00。 **约束限制**： 当notification_enabled字段为true时，该字段必填。 **取值范围**： 只能包含数字、“:”，长度为1到64个字符。           **默认取值**： 不涉及。
    * notificationEndTime  **参数解释**： 告警通知关闭时间。如 08:00  **约束限制**： 当notification_enabled字段为true时，该字段必填。 **取值范围**： 只能包含数字、“:”，长度为1到64个字符。           **默认取值**： 不涉及。
    * effectiveTimezone  **参数解释**： 时区，形如：\"GMT-08:00\"、\"GMT+08:00\"、\"GMT+0:00\"。    **约束限制**： 不涉及。 **取值范围**： 长度为1到16个字符。           **默认取值**： 不涉及。
    * enterpriseProjectId  **参数解释**： 企业项目ID。如何查询企业项目ID，请参考[[获取企业项目ID](https://support.huaweicloud.com/api-ces/ces_03_0061.html)](tag:hc)[[获取企业项目ID](https://support.huaweicloud.com/intl/zh-cn/api-ces/ces_03_0061.html)](tag:hk)[[获取企业项目ID](https://support.huaweicloud.com/eu/en-us/api-ces/ces_03_0061.html)](tag:hws_eu)[[获取企业项目ID](ces_03_0061.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)。     **约束限制**： 不涉及。 **取值范围**： 只能包含小写字母、数字、“-”。0 代表默认企业项目ID。 **默认取值**： 不涉及。
    * enabled  **参数解释**： 是否开启告警规则。     **约束限制**： 不涉及。 **取值范围**： 布尔值。 - true:开启。 - false:关闭。 **默认取值**： false
    * ignoreInsufficientData  **参数解释**： 指标无数据上报时无数据处理方法，是否忽略数据不足状态的告警（废弃字段，请使用新参数no_data_processing_mode）。 **约束限制**： 不涉及 **取值范围**： - true：忽略，不产生无数据告警。 - false：不忽略，产生无数据告警。 **默认取值**： false
    * noDataProcessingMode  noDataProcessingMode
    * notificationEnabled  **参数解释**： 是否开启告警通知。   **约束限制**： 若notification_enabled为true，对应的alarm_notifications、ok_notifications至少有一个不能为空。若notification_enabled为false，对应的alarm_notifications、ok_notifications都为空。  **取值范围**： - true：开启。 - false：关闭。 **默认取值**： true
    * alarmTemplateId  **参数解释**： 告警规则关联告警模板ID，通过[[查询告警模板列表](https://support.huaweicloud.com/api-ces/ListAlarmTemplates.html)](tag:hc)[[查询告警模板列表](https://support.huaweicloud.com/intl/zh-cn/api-ces/ListAlarmTemplates.html)](tag:hk)[[查询告警模板列表](https://support.huaweicloud.com/eu/api-ces/ListAlarmTemplates.html)](tag:hws_eu)[[查询告警模板列表](ListAlarmTemplates.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)接口获取告警模板ID。 **约束限制**： 如果传了，告警规则关联的策略会和告警模板策略联动变化。 **取值范围**： 以at开头，只包含字母、数字，长度为2到64个字符。          **默认取值**： 不涉及。
    * tags  **参数解释**： 租户标签列表。 **约束限制**： 最多包含20个标签，最少可以不填。
    * productName  **参数解释**： [天翼云、移动云不支持该字段。](tag:ctc,cmcc)创建告警规则，资源层级为云产品时，需要指明规则的云产品名称，一般由\"服务命名空间,服务首层维度名称\"组成，如\"SYS.ECS,instance_id\"。 **约束限制**： 不涉及。 **取值范围**： 长度为0到128个字符。 **默认取值**： 不涉及。
    * resourceLevel  **参数解释**： [天翼云、移动云不支持该字段。](tag:ctc,cmcc)创建告警规则，需要指定的资源层级。 **约束限制**： 不涉及。 **取值范围**： - product：云产品类型。 - dimension：子维度类型。 **默认取值**： 子维度。
    *
    * @var string[]
    */
    protected static $getters = [
            'name' => 'getName',
            'description' => 'getDescription',
            'namespace' => 'getNamespace',
            'resourceGroupId' => 'getResourceGroupId',
            'resources' => 'getResources',
            'policies' => 'getPolicies',
            'type' => 'getType',
            'ruleType' => 'getRuleType',
            'alarmNotifications' => 'getAlarmNotifications',
            'okNotifications' => 'getOkNotifications',
            'notificationBeginTime' => 'getNotificationBeginTime',
            'notificationEndTime' => 'getNotificationEndTime',
            'effectiveTimezone' => 'getEffectiveTimezone',
            'enterpriseProjectId' => 'getEnterpriseProjectId',
            'enabled' => 'getEnabled',
            'ignoreInsufficientData' => 'getIgnoreInsufficientData',
            'noDataProcessingMode' => 'getNoDataProcessingMode',
            'notificationEnabled' => 'getNotificationEnabled',
            'alarmTemplateId' => 'getAlarmTemplateId',
            'tags' => 'getTags',
            'productName' => 'getProductName',
            'resourceLevel' => 'getResourceLevel'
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
    const RESOURCE_LEVEL_PRODUCT = 'product';
    const RESOURCE_LEVEL_DIMENSION = 'dimension';
    

    /**
    * Gets allowable values of the enum
    *
    * @return string[]
    */
    public function getResourceLevelAllowableValues()
    {
        return [
            self::RESOURCE_LEVEL_PRODUCT,
            self::RESOURCE_LEVEL_DIMENSION,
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
        $this->container['name'] = isset($data['name']) ? $data['name'] : null;
        $this->container['description'] = isset($data['description']) ? $data['description'] : null;
        $this->container['namespace'] = isset($data['namespace']) ? $data['namespace'] : null;
        $this->container['resourceGroupId'] = isset($data['resourceGroupId']) ? $data['resourceGroupId'] : null;
        $this->container['resources'] = isset($data['resources']) ? $data['resources'] : null;
        $this->container['policies'] = isset($data['policies']) ? $data['policies'] : null;
        $this->container['type'] = isset($data['type']) ? $data['type'] : null;
        $this->container['ruleType'] = isset($data['ruleType']) ? $data['ruleType'] : null;
        $this->container['alarmNotifications'] = isset($data['alarmNotifications']) ? $data['alarmNotifications'] : null;
        $this->container['okNotifications'] = isset($data['okNotifications']) ? $data['okNotifications'] : null;
        $this->container['notificationBeginTime'] = isset($data['notificationBeginTime']) ? $data['notificationBeginTime'] : null;
        $this->container['notificationEndTime'] = isset($data['notificationEndTime']) ? $data['notificationEndTime'] : null;
        $this->container['effectiveTimezone'] = isset($data['effectiveTimezone']) ? $data['effectiveTimezone'] : null;
        $this->container['enterpriseProjectId'] = isset($data['enterpriseProjectId']) ? $data['enterpriseProjectId'] : null;
        $this->container['enabled'] = isset($data['enabled']) ? $data['enabled'] : null;
        $this->container['ignoreInsufficientData'] = isset($data['ignoreInsufficientData']) ? $data['ignoreInsufficientData'] : null;
        $this->container['noDataProcessingMode'] = isset($data['noDataProcessingMode']) ? $data['noDataProcessingMode'] : null;
        $this->container['notificationEnabled'] = isset($data['notificationEnabled']) ? $data['notificationEnabled'] : null;
        $this->container['alarmTemplateId'] = isset($data['alarmTemplateId']) ? $data['alarmTemplateId'] : null;
        $this->container['tags'] = isset($data['tags']) ? $data['tags'] : null;
        $this->container['productName'] = isset($data['productName']) ? $data['productName'] : null;
        $this->container['resourceLevel'] = isset($data['resourceLevel']) ? $data['resourceLevel'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
        if ($this->container['name'] === null) {
            $invalidProperties[] = "'name' can't be null";
        }
            if ((mb_strlen($this->container['name']) > 128)) {
                $invalidProperties[] = "invalid value for 'name', the character length must be smaller than or equal to 128.";
            }
            if ((mb_strlen($this->container['name']) < 1)) {
                $invalidProperties[] = "invalid value for 'name', the character length must be bigger than or equal to 1.";
            }
            if (!preg_match("/^([\\u4E00-\\u9FFF]|[a-z]|[A-Z]|[0-9]|_|-)+$/", $this->container['name'])) {
                $invalidProperties[] = "invalid value for 'name', must be conform to the pattern /^([\\u4E00-\\u9FFF]|[a-z]|[A-Z]|[0-9]|_|-)+$/.";
            }
            if (!is_null($this->container['description']) && (mb_strlen($this->container['description']) > 256)) {
                $invalidProperties[] = "invalid value for 'description', the character length must be smaller than or equal to 256.";
            }
        if ($this->container['namespace'] === null) {
            $invalidProperties[] = "'namespace' can't be null";
        }
            if ((mb_strlen($this->container['namespace']) > 32)) {
                $invalidProperties[] = "invalid value for 'namespace', the character length must be smaller than or equal to 32.";
            }
            if ((mb_strlen($this->container['namespace']) < 0)) {
                $invalidProperties[] = "invalid value for 'namespace', the character length must be bigger than or equal to 0.";
            }
            if (!preg_match("/^((([a-z]|[A-Z]){1}([a-z]|[A-Z]|[0-9]|_)*\\.([a-z]|[A-Z]){1}([a-z]|[A-Z]|[0-9]|_)*)|)$/", $this->container['namespace'])) {
                $invalidProperties[] = "invalid value for 'namespace', must be conform to the pattern /^((([a-z]|[A-Z]){1}([a-z]|[A-Z]|[0-9]|_)*\\.([a-z]|[A-Z]){1}([a-z]|[A-Z]|[0-9]|_)*)|)$/.";
            }
            if (!is_null($this->container['resourceGroupId']) && (mb_strlen($this->container['resourceGroupId']) > 24)) {
                $invalidProperties[] = "invalid value for 'resourceGroupId', the character length must be smaller than or equal to 24.";
            }
            if (!is_null($this->container['resourceGroupId']) && (mb_strlen($this->container['resourceGroupId']) < 2)) {
                $invalidProperties[] = "invalid value for 'resourceGroupId', the character length must be bigger than or equal to 2.";
            }
            if (!is_null($this->container['resourceGroupId']) && !preg_match("/^rg([a-z]|[A-Z]|[0-9]){22}$/", $this->container['resourceGroupId'])) {
                $invalidProperties[] = "invalid value for 'resourceGroupId', must be conform to the pattern /^rg([a-z]|[A-Z]|[0-9]){22}$/.";
            }
        if ($this->container['resources'] === null) {
            $invalidProperties[] = "'resources' can't be null";
        }
        if ($this->container['type'] === null) {
            $invalidProperties[] = "'type' can't be null";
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
            if (!is_null($this->container['enterpriseProjectId']) && !preg_match("/^((([a-z]|[0-9]){8}-([a-z]|[0-9]){4}-([a-z]|[0-9]){4}-([a-z]|[0-9]){4}-([a-z]|[0-9]){12})|0)$/", $this->container['enterpriseProjectId'])) {
                $invalidProperties[] = "invalid value for 'enterpriseProjectId', must be conform to the pattern /^((([a-z]|[0-9]){8}-([a-z]|[0-9]){4}-([a-z]|[0-9]){4}-([a-z]|[0-9]){4}-([a-z]|[0-9]){12})|0)$/.";
            }
        if ($this->container['enabled'] === null) {
            $invalidProperties[] = "'enabled' can't be null";
        }
        if ($this->container['notificationEnabled'] === null) {
            $invalidProperties[] = "'notificationEnabled' can't be null";
        }
            if (!is_null($this->container['alarmTemplateId']) && (mb_strlen($this->container['alarmTemplateId']) > 64)) {
                $invalidProperties[] = "invalid value for 'alarmTemplateId', the character length must be smaller than or equal to 64.";
            }
            if (!is_null($this->container['alarmTemplateId']) && (mb_strlen($this->container['alarmTemplateId']) < 2)) {
                $invalidProperties[] = "invalid value for 'alarmTemplateId', the character length must be bigger than or equal to 2.";
            }
            if (!is_null($this->container['alarmTemplateId']) && !preg_match("/^at([0-9A-Za-z]){0,62}$/", $this->container['alarmTemplateId'])) {
                $invalidProperties[] = "invalid value for 'alarmTemplateId', must be conform to the pattern /^at([0-9A-Za-z]){0,62}$/.";
            }
            if (!is_null($this->container['productName']) && (mb_strlen($this->container['productName']) > 128)) {
                $invalidProperties[] = "invalid value for 'productName', the character length must be smaller than or equal to 128.";
            }
            if (!is_null($this->container['productName']) && (mb_strlen($this->container['productName']) < 0)) {
                $invalidProperties[] = "invalid value for 'productName', the character length must be bigger than or equal to 0.";
            }
            if (!is_null($this->container['productName']) && !preg_match("/^(([a-z]|[A-Z]){1}([a-z]|[A-Z]|[0-9]|_|-|\\.){0,31}(,([a-z]|[A-Z]){1}([a-z]|[A-Z]|[0-9]|_|-|\\.){0,31}){0,3}|)$/", $this->container['productName'])) {
                $invalidProperties[] = "invalid value for 'productName', must be conform to the pattern /^(([a-z]|[A-Z]){1}([a-z]|[A-Z]|[0-9]|_|-|\\.){0,31}(,([a-z]|[A-Z]){1}([a-z]|[A-Z]|[0-9]|_|-|\\.){0,31}){0,3}|)$/.";
            }
            $allowedValues = $this->getResourceLevelAllowableValues();
                if (!is_null($this->container['resourceLevel']) && !in_array($this->container['resourceLevel'], $allowedValues, true)) {
                $invalidProperties[] = sprintf(
                "invalid value for 'resourceLevel', must be one of '%s'",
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
    * Gets name
    *  **参数解释**： 告警规则名称。 **约束限制**： 不涉及。 **取值范围**： 只能包含0-9/a-z/A-Z/_/-或汉字，长度1到128个字符。           **默认取值**： 不涉及。
    *
    * @return string
    */
    public function getName()
    {
        return $this->container['name'];
    }

    /**
    * Sets name
    *
    * @param string $name **参数解释**： 告警规则名称。 **约束限制**： 不涉及。 **取值范围**： 只能包含0-9/a-z/A-Z/_/-或汉字，长度1到128个字符。           **默认取值**： 不涉及。
    *
    * @return $this
    */
    public function setName($name)
    {
        $this->container['name'] = $name;
        return $this;
    }

    /**
    * Gets description
    *  **参数解释**： 告警规则描述信息。     **约束限制**： 不涉及。 **取值范围**： 长度为0到256个字符。        **默认取值**： 不涉及。
    *
    * @return string|null
    */
    public function getDescription()
    {
        return $this->container['description'];
    }

    /**
    * Sets description
    *
    * @param string|null $description **参数解释**： 告警规则描述信息。     **约束限制**： 不涉及。 **取值范围**： 长度为0到256个字符。        **默认取值**： 不涉及。
    *
    * @return $this
    */
    public function setDescription($description)
    {
        $this->container['description'] = $description;
        return $this;
    }

    /**
    * Gets namespace
    *  **参数解释**： 查询服务的命名空间，各服务命名空间请参阅[[支持监控的服务列表](https://support.huaweicloud.com/api-ces/ces_03_0059.html)](tag:hc)[[支持监控的服务列表](https://support.huaweicloud.com/intl/zh-cn/api-ces/ces_03_0059.html)](tag:hk)[[支持监控的服务列表](https://support.huaweicloud.com/eu/en-us/api-ces/ces_03_0059.html)](tag:hws_eu)[[支持监控的服务列表](ces_03_0059.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)。    **约束限制**： 不涉及。 **取值范围**： 格式为service.item，如SYS.ECS（弹性云服务器）；service和item必须是字符串，必须以字母开头，只能包含0-9/a-z/A-Z/_。字符串的长度在 0 到 32个字符之间。        **默认取值**： 不涉及。
    *
    * @return string
    */
    public function getNamespace()
    {
        return $this->container['namespace'];
    }

    /**
    * Sets namespace
    *
    * @param string $namespace **参数解释**： 查询服务的命名空间，各服务命名空间请参阅[[支持监控的服务列表](https://support.huaweicloud.com/api-ces/ces_03_0059.html)](tag:hc)[[支持监控的服务列表](https://support.huaweicloud.com/intl/zh-cn/api-ces/ces_03_0059.html)](tag:hk)[[支持监控的服务列表](https://support.huaweicloud.com/eu/en-us/api-ces/ces_03_0059.html)](tag:hws_eu)[[支持监控的服务列表](ces_03_0059.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)。    **约束限制**： 不涉及。 **取值范围**： 格式为service.item，如SYS.ECS（弹性云服务器）；service和item必须是字符串，必须以字母开头，只能包含0-9/a-z/A-Z/_。字符串的长度在 0 到 32个字符之间。        **默认取值**： 不涉及。
    *
    * @return $this
    */
    public function setNamespace($namespace)
    {
        $this->container['namespace'] = $namespace;
        return $this;
    }

    /**
    * Gets resourceGroupId
    *  **参数解释**： 资源分组ID，通过[[查询资源分组列表](https://support.huaweicloud.com/api-ces/ListResourceGroups.html)](tag:hc)[[查询资源分组列表](https://support.huaweicloud.com/intl/zh-cn/api-ces/ListResourceGroups.html)](tag:hk)[[查询资源分组列表](https://support.huaweicloud.com/eu/api-ces/ListResourceGroups.html)](tag:hws_eu)[[查询资源分组列表](ListResourceGroups.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)接口获取资源分组ID。 **约束限制**： 不涉及。  **取值范围**： 以rg开头，后跟22位由字母或数字组成的字符串。长度为2到24个字符。       **默认取值**： 不涉及。
    *
    * @return string|null
    */
    public function getResourceGroupId()
    {
        return $this->container['resourceGroupId'];
    }

    /**
    * Sets resourceGroupId
    *
    * @param string|null $resourceGroupId **参数解释**： 资源分组ID，通过[[查询资源分组列表](https://support.huaweicloud.com/api-ces/ListResourceGroups.html)](tag:hc)[[查询资源分组列表](https://support.huaweicloud.com/intl/zh-cn/api-ces/ListResourceGroups.html)](tag:hk)[[查询资源分组列表](https://support.huaweicloud.com/eu/api-ces/ListResourceGroups.html)](tag:hws_eu)[[查询资源分组列表](ListResourceGroups.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)接口获取资源分组ID。 **约束限制**： 不涉及。  **取值范围**： 以rg开头，后跟22位由字母或数字组成的字符串。长度为2到24个字符。       **默认取值**： 不涉及。
    *
    * @return $this
    */
    public function setResourceGroupId($resourceGroupId)
    {
        $this->container['resourceGroupId'] = $resourceGroupId;
        return $this;
    }

    /**
    * Gets resources
    *  **参数解释**： 资源列表。 **约束限制**： - 告警规则类型为全部资源时，资源维度值传空。 - 告警规则类型为资源分组时，资源维度值必填。 - 告警规则类型为指定资源时，资源维度值必填，可以同时指定监控多个资源。最多可以指定1000个资源维度。
    *
    * @return \HuaweiCloud\SDK\Ces\V2\Model\Dimension[][]
    */
    public function getResources()
    {
        return $this->container['resources'];
    }

    /**
    * Sets resources
    *
    * @param \HuaweiCloud\SDK\Ces\V2\Model\Dimension[][] $resources **参数解释**： 资源列表。 **约束限制**： - 告警规则类型为全部资源时，资源维度值传空。 - 告警规则类型为资源分组时，资源维度值必填。 - 告警规则类型为指定资源时，资源维度值必填，可以同时指定监控多个资源。最多可以指定1000个资源维度。
    *
    * @return $this
    */
    public function setResources($resources)
    {
        $this->container['resources'] = $resources;
        return $this;
    }

    /**
    * Gets policies
    *  **参数解释**： 告警策略。 **约束限制**： 当alarm_template_id字段为空时必填，不为空时不填。最多包含50个策略，最少为0个。当policies不为空时，policy中的必填项不能为空。
    *
    * @return \HuaweiCloud\SDK\Ces\V2\Model\AlarmRulePolicy[]|null
    */
    public function getPolicies()
    {
        return $this->container['policies'];
    }

    /**
    * Sets policies
    *
    * @param \HuaweiCloud\SDK\Ces\V2\Model\AlarmRulePolicy[]|null $policies **参数解释**： 告警策略。 **约束限制**： 当alarm_template_id字段为空时必填，不为空时不填。最多包含50个策略，最少为0个。当policies不为空时，policy中的必填项不能为空。
    *
    * @return $this
    */
    public function setPolicies($policies)
    {
        $this->container['policies'] = $policies;
        return $this;
    }

    /**
    * Gets type
    *  type
    *
    * @return \HuaweiCloud\SDK\Ces\V2\Model\AlarmType
    */
    public function getType()
    {
        return $this->container['type'];
    }

    /**
    * Sets type
    *
    * @param \HuaweiCloud\SDK\Ces\V2\Model\AlarmType $type type
    *
    * @return $this
    */
    public function setType($type)
    {
        $this->container['type'] = $type;
        return $this;
    }

    /**
    * Gets ruleType
    *  ruleType
    *
    * @return \HuaweiCloud\SDK\Ces\V2\Model\RuleType|null
    */
    public function getRuleType()
    {
        return $this->container['ruleType'];
    }

    /**
    * Sets ruleType
    *
    * @param \HuaweiCloud\SDK\Ces\V2\Model\RuleType|null $ruleType ruleType
    *
    * @return $this
    */
    public function setRuleType($ruleType)
    {
        $this->container['ruleType'] = $ruleType;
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
    * Gets enterpriseProjectId
    *  **参数解释**： 企业项目ID。如何查询企业项目ID，请参考[[获取企业项目ID](https://support.huaweicloud.com/api-ces/ces_03_0061.html)](tag:hc)[[获取企业项目ID](https://support.huaweicloud.com/intl/zh-cn/api-ces/ces_03_0061.html)](tag:hk)[[获取企业项目ID](https://support.huaweicloud.com/eu/en-us/api-ces/ces_03_0061.html)](tag:hws_eu)[[获取企业项目ID](ces_03_0061.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)。     **约束限制**： 不涉及。 **取值范围**： 只能包含小写字母、数字、“-”。0 代表默认企业项目ID。 **默认取值**： 不涉及。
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
    * @param string|null $enterpriseProjectId **参数解释**： 企业项目ID。如何查询企业项目ID，请参考[[获取企业项目ID](https://support.huaweicloud.com/api-ces/ces_03_0061.html)](tag:hc)[[获取企业项目ID](https://support.huaweicloud.com/intl/zh-cn/api-ces/ces_03_0061.html)](tag:hk)[[获取企业项目ID](https://support.huaweicloud.com/eu/en-us/api-ces/ces_03_0061.html)](tag:hws_eu)[[获取企业项目ID](ces_03_0061.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)。     **约束限制**： 不涉及。 **取值范围**： 只能包含小写字母、数字、“-”。0 代表默认企业项目ID。 **默认取值**： 不涉及。
    *
    * @return $this
    */
    public function setEnterpriseProjectId($enterpriseProjectId)
    {
        $this->container['enterpriseProjectId'] = $enterpriseProjectId;
        return $this;
    }

    /**
    * Gets enabled
    *  **参数解释**： 是否开启告警规则。     **约束限制**： 不涉及。 **取值范围**： 布尔值。 - true:开启。 - false:关闭。 **默认取值**： false
    *
    * @return bool
    */
    public function getEnabled()
    {
        return $this->container['enabled'];
    }

    /**
    * Sets enabled
    *
    * @param bool $enabled **参数解释**： 是否开启告警规则。     **约束限制**： 不涉及。 **取值范围**： 布尔值。 - true:开启。 - false:关闭。 **默认取值**： false
    *
    * @return $this
    */
    public function setEnabled($enabled)
    {
        $this->container['enabled'] = $enabled;
        return $this;
    }

    /**
    * Gets ignoreInsufficientData
    *  **参数解释**： 指标无数据上报时无数据处理方法，是否忽略数据不足状态的告警（废弃字段，请使用新参数no_data_processing_mode）。 **约束限制**： 不涉及 **取值范围**： - true：忽略，不产生无数据告警。 - false：不忽略，产生无数据告警。 **默认取值**： false
    *
    * @return bool|null
    */
    public function getIgnoreInsufficientData()
    {
        return $this->container['ignoreInsufficientData'];
    }

    /**
    * Sets ignoreInsufficientData
    *
    * @param bool|null $ignoreInsufficientData **参数解释**： 指标无数据上报时无数据处理方法，是否忽略数据不足状态的告警（废弃字段，请使用新参数no_data_processing_mode）。 **约束限制**： 不涉及 **取值范围**： - true：忽略，不产生无数据告警。 - false：不忽略，产生无数据告警。 **默认取值**： false
    *
    * @return $this
    */
    public function setIgnoreInsufficientData($ignoreInsufficientData)
    {
        $this->container['ignoreInsufficientData'] = $ignoreInsufficientData;
        return $this;
    }

    /**
    * Gets noDataProcessingMode
    *  noDataProcessingMode
    *
    * @return \HuaweiCloud\SDK\Ces\V2\Model\NoDataProcessingMode|null
    */
    public function getNoDataProcessingMode()
    {
        return $this->container['noDataProcessingMode'];
    }

    /**
    * Sets noDataProcessingMode
    *
    * @param \HuaweiCloud\SDK\Ces\V2\Model\NoDataProcessingMode|null $noDataProcessingMode noDataProcessingMode
    *
    * @return $this
    */
    public function setNoDataProcessingMode($noDataProcessingMode)
    {
        $this->container['noDataProcessingMode'] = $noDataProcessingMode;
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
    * Gets alarmTemplateId
    *  **参数解释**： 告警规则关联告警模板ID，通过[[查询告警模板列表](https://support.huaweicloud.com/api-ces/ListAlarmTemplates.html)](tag:hc)[[查询告警模板列表](https://support.huaweicloud.com/intl/zh-cn/api-ces/ListAlarmTemplates.html)](tag:hk)[[查询告警模板列表](https://support.huaweicloud.com/eu/api-ces/ListAlarmTemplates.html)](tag:hws_eu)[[查询告警模板列表](ListAlarmTemplates.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)接口获取告警模板ID。 **约束限制**： 如果传了，告警规则关联的策略会和告警模板策略联动变化。 **取值范围**： 以at开头，只包含字母、数字，长度为2到64个字符。          **默认取值**： 不涉及。
    *
    * @return string|null
    */
    public function getAlarmTemplateId()
    {
        return $this->container['alarmTemplateId'];
    }

    /**
    * Sets alarmTemplateId
    *
    * @param string|null $alarmTemplateId **参数解释**： 告警规则关联告警模板ID，通过[[查询告警模板列表](https://support.huaweicloud.com/api-ces/ListAlarmTemplates.html)](tag:hc)[[查询告警模板列表](https://support.huaweicloud.com/intl/zh-cn/api-ces/ListAlarmTemplates.html)](tag:hk)[[查询告警模板列表](https://support.huaweicloud.com/eu/api-ces/ListAlarmTemplates.html)](tag:hws_eu)[[查询告警模板列表](ListAlarmTemplates.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)接口获取告警模板ID。 **约束限制**： 如果传了，告警规则关联的策略会和告警模板策略联动变化。 **取值范围**： 以at开头，只包含字母、数字，长度为2到64个字符。          **默认取值**： 不涉及。
    *
    * @return $this
    */
    public function setAlarmTemplateId($alarmTemplateId)
    {
        $this->container['alarmTemplateId'] = $alarmTemplateId;
        return $this;
    }

    /**
    * Gets tags
    *  **参数解释**： 租户标签列表。 **约束限制**： 最多包含20个标签，最少可以不填。
    *
    * @return \HuaweiCloud\SDK\Ces\V2\Model\ResourceTag[]|null
    */
    public function getTags()
    {
        return $this->container['tags'];
    }

    /**
    * Sets tags
    *
    * @param \HuaweiCloud\SDK\Ces\V2\Model\ResourceTag[]|null $tags **参数解释**： 租户标签列表。 **约束限制**： 最多包含20个标签，最少可以不填。
    *
    * @return $this
    */
    public function setTags($tags)
    {
        $this->container['tags'] = $tags;
        return $this;
    }

    /**
    * Gets productName
    *  **参数解释**： [天翼云、移动云不支持该字段。](tag:ctc,cmcc)创建告警规则，资源层级为云产品时，需要指明规则的云产品名称，一般由\"服务命名空间,服务首层维度名称\"组成，如\"SYS.ECS,instance_id\"。 **约束限制**： 不涉及。 **取值范围**： 长度为0到128个字符。 **默认取值**： 不涉及。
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
    * @param string|null $productName **参数解释**： [天翼云、移动云不支持该字段。](tag:ctc,cmcc)创建告警规则，资源层级为云产品时，需要指明规则的云产品名称，一般由\"服务命名空间,服务首层维度名称\"组成，如\"SYS.ECS,instance_id\"。 **约束限制**： 不涉及。 **取值范围**： 长度为0到128个字符。 **默认取值**： 不涉及。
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
    *  **参数解释**： [天翼云、移动云不支持该字段。](tag:ctc,cmcc)创建告警规则，需要指定的资源层级。 **约束限制**： 不涉及。 **取值范围**： - product：云产品类型。 - dimension：子维度类型。 **默认取值**： 子维度。
    *
    * @return string|null
    */
    public function getResourceLevel()
    {
        return $this->container['resourceLevel'];
    }

    /**
    * Sets resourceLevel
    *
    * @param string|null $resourceLevel **参数解释**： [天翼云、移动云不支持该字段。](tag:ctc,cmcc)创建告警规则，需要指定的资源层级。 **约束限制**： 不涉及。 **取值范围**： - product：云产品类型。 - dimension：子维度类型。 **默认取值**： 子维度。
    *
    * @return $this
    */
    public function setResourceLevel($resourceLevel)
    {
        $this->container['resourceLevel'] = $resourceLevel;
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

