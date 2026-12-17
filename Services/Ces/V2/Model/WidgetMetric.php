<?php

namespace HuaweiCloud\SDK\Ces\V2\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class WidgetMetric implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'WidgetMetric';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * namespace  **参数解释**： 查询服务的命名空间，各服务命名空间请参阅[[支持监控的服务列表](https://support.huaweicloud.com/api-ces/ces_03_0059.html)](tag:hc)[[支持监控的服务列表](https://support.huaweicloud.com/intl/zh-cn/api-ces/ces_03_0059.html)](tag:hk)[[支持监控的服务列表](https://support.huaweicloud.com/eu/en-us/api-ces/ces_03_0059.html)](tag:hws_eu)[[支持监控的服务列表](ces_03_0059.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)。 **约束限制**： 不涉及。 **取值范围**： 格式为service.item，如SYS.ECS（弹性云服务器）；service和item必须是字符串，必须以字母开头，只能包含0-9/a-z/A-Z/_。字符串的长度必须在 3 到 32个字符之间。 **默认取值**： 不涉及。
    * dimensions  dimensions
    * metricName  **参数解释**： 多个指标名称。 **约束限制**： 当view为table时，才能传该参数。 **取值范围**： 长度为1到1080个字符，只能选择同维度下多个指标，多个指标名称之间用逗号隔开。 **默认取值**： 不涉及。
    * alias  **参数解释**： 监控视图的指标别名列表。 **约束限制**： 当filter_type为specific_instances时，才允许传该参数。 包含的指标别名对象个数为0到200。
    * extraInfo  extraInfo
    * yAxisPosition  **参数解释**： 阈值线所在的Y轴位置。 **约束限制**： 当view的值为table或circular_bar时，不支持该参数。 **取值范围**： - left：左Y轴 - right：右Y轴 **默认取值**： 不涉及。
    * rollupEnable  **参数解释**： 是否开启聚合。 **约束限制**： 当filter_type为all_instances或resource_groups时，该值必须为true。 当前仅以下region支持开启聚合： 华东-上海一、西南-贵阳一、华北-乌兰察布一、亚太-新加坡、华北-北京一、华北-北京四、华南-广州、华东-上海二、中国-香港。 **取值范围**： - true：表示开启聚合 - false：表示不开启聚合 **默认取值**： false
    * rollupFilter  rollupFilter
    * rollupDimension  **参数解释**： 聚合维度。 **约束限制**： 当rollup_enable为true时必填。 **取值范围**： 长度为1到32个字符，可以聚合到指标所属维度及指标所属维度的上层维度，当指标所在维度是一维时，可以聚合到用户维度。 **默认取值**： 不涉及。
    * lastWeekCompareEnable  **参数解释**： 是否展示同比（上周同一时间）数据。 **约束限制**： 不涉及。 **取值范围**： - true：展示 - false：不展示 **默认取值**： 不涉及。
    * yesterdayCompareEnable  **参数解释**： 是否展示环比（昨天同一时间）数据。 **约束限制**： 不涉及。 **取值范围**： - true：展示 - false：不展示 **默认取值**： 不涉及。
    * metricDimension  **参数解释**： 维度名称。各服务资源的维度名称，请参阅具体云服务的文档。您可以直接从[[支持监控的服务列表](https://support.huaweicloud.com/api-ces/ces_03_0059.html)](tag:hc)[[支持监控的服务列表](https://support.huaweicloud.com/intl/zh-cn/api-ces/ces_03_0059.html)](tag:hk)[[支持监控的服务列表](https://support.huaweicloud.com/eu/en-us/api-ces/ces_03_0059.html)](tag:hws_eu)[[支持监控的服务列表](ces_03_0059.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)页面导航至相应文档 **约束限制**： 不涉及。 **取值范围**： 必须以字母开头，只能包含0-9/a-z/A-Z/_/-，多维度用\",\"分隔，每个维度的最大长度为32。总长度为1到131个字符。目前最大支持4个维度。举例：单维度场景：instance_id；多维度场景：instance_id,disk。 **默认取值**： 不涉及。
    * topNum  **参数解释**： 展示数据数量。 **约束限制**： 不涉及。 **取值范围**： 最小值为1，最大值为200。 **默认取值**： 不涉及。
    * unit  **参数解释**： 单位。 **约束限制**： 不涉及。 **取值范围**： 长度为0到32个字符。 **默认取值**： 不涉及。
    * order  **参数解释**： 排序字段。 **约束限制**： 不涉及。 **取值范围**： - asc：正序 - desc：倒序 **默认取值**： 不涉及。
    * topnMetricName  **参数解释**： 资源的监控指标名称，必须以字母开头，只能包含0-9/a-z/A-Z/_，字符长度最短为1，最大为64；如：弹性云服务器中的监控指标cpu_util，表示弹性服务器的CPU使用率；文档数据库中的指标mongo001_command_ps，表示command执行频率；各服务资源的指标名称，请参阅具体云服务的文档。您可以直接从[[支持监控的服务列表](https://support.huaweicloud.com/api-ces/ces_03_0059.html)](tag:hc)[[支持监控的服务列表](https://support.huaweicloud.com/intl/zh-cn/api-ces/ces_03_0059.html)](tag:hk)[[支持监控的服务列表](https://support.huaweicloud.com/eu/en-us/api-ces/ces_03_0059.html)](tag:hws_eu)[[支持监控的服务列表](ces_03_0059.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)页面导航至相应文档。 **约束限制**： 当view为table时，才能传该参数。 **取值范围**： 长度为1到96个字符。 **默认取值**： 不涉及。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'namespace' => 'string',
            'dimensions' => '\HuaweiCloud\SDK\Ces\V2\Model\DimensionInfo',
            'metricName' => 'string',
            'alias' => 'string[]',
            'extraInfo' => '\HuaweiCloud\SDK\Ces\V2\Model\ExtraInfo',
            'yAxisPosition' => 'string',
            'rollupEnable' => 'bool',
            'rollupFilter' => '\HuaweiCloud\SDK\Ces\V2\Model\RollupFilter',
            'rollupDimension' => 'string',
            'lastWeekCompareEnable' => 'bool',
            'yesterdayCompareEnable' => 'bool',
            'metricDimension' => 'string',
            'topNum' => 'int',
            'unit' => 'string',
            'order' => 'string',
            'topnMetricName' => 'string'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * namespace  **参数解释**： 查询服务的命名空间，各服务命名空间请参阅[[支持监控的服务列表](https://support.huaweicloud.com/api-ces/ces_03_0059.html)](tag:hc)[[支持监控的服务列表](https://support.huaweicloud.com/intl/zh-cn/api-ces/ces_03_0059.html)](tag:hk)[[支持监控的服务列表](https://support.huaweicloud.com/eu/en-us/api-ces/ces_03_0059.html)](tag:hws_eu)[[支持监控的服务列表](ces_03_0059.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)。 **约束限制**： 不涉及。 **取值范围**： 格式为service.item，如SYS.ECS（弹性云服务器）；service和item必须是字符串，必须以字母开头，只能包含0-9/a-z/A-Z/_。字符串的长度必须在 3 到 32个字符之间。 **默认取值**： 不涉及。
    * dimensions  dimensions
    * metricName  **参数解释**： 多个指标名称。 **约束限制**： 当view为table时，才能传该参数。 **取值范围**： 长度为1到1080个字符，只能选择同维度下多个指标，多个指标名称之间用逗号隔开。 **默认取值**： 不涉及。
    * alias  **参数解释**： 监控视图的指标别名列表。 **约束限制**： 当filter_type为specific_instances时，才允许传该参数。 包含的指标别名对象个数为0到200。
    * extraInfo  extraInfo
    * yAxisPosition  **参数解释**： 阈值线所在的Y轴位置。 **约束限制**： 当view的值为table或circular_bar时，不支持该参数。 **取值范围**： - left：左Y轴 - right：右Y轴 **默认取值**： 不涉及。
    * rollupEnable  **参数解释**： 是否开启聚合。 **约束限制**： 当filter_type为all_instances或resource_groups时，该值必须为true。 当前仅以下region支持开启聚合： 华东-上海一、西南-贵阳一、华北-乌兰察布一、亚太-新加坡、华北-北京一、华北-北京四、华南-广州、华东-上海二、中国-香港。 **取值范围**： - true：表示开启聚合 - false：表示不开启聚合 **默认取值**： false
    * rollupFilter  rollupFilter
    * rollupDimension  **参数解释**： 聚合维度。 **约束限制**： 当rollup_enable为true时必填。 **取值范围**： 长度为1到32个字符，可以聚合到指标所属维度及指标所属维度的上层维度，当指标所在维度是一维时，可以聚合到用户维度。 **默认取值**： 不涉及。
    * lastWeekCompareEnable  **参数解释**： 是否展示同比（上周同一时间）数据。 **约束限制**： 不涉及。 **取值范围**： - true：展示 - false：不展示 **默认取值**： 不涉及。
    * yesterdayCompareEnable  **参数解释**： 是否展示环比（昨天同一时间）数据。 **约束限制**： 不涉及。 **取值范围**： - true：展示 - false：不展示 **默认取值**： 不涉及。
    * metricDimension  **参数解释**： 维度名称。各服务资源的维度名称，请参阅具体云服务的文档。您可以直接从[[支持监控的服务列表](https://support.huaweicloud.com/api-ces/ces_03_0059.html)](tag:hc)[[支持监控的服务列表](https://support.huaweicloud.com/intl/zh-cn/api-ces/ces_03_0059.html)](tag:hk)[[支持监控的服务列表](https://support.huaweicloud.com/eu/en-us/api-ces/ces_03_0059.html)](tag:hws_eu)[[支持监控的服务列表](ces_03_0059.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)页面导航至相应文档 **约束限制**： 不涉及。 **取值范围**： 必须以字母开头，只能包含0-9/a-z/A-Z/_/-，多维度用\",\"分隔，每个维度的最大长度为32。总长度为1到131个字符。目前最大支持4个维度。举例：单维度场景：instance_id；多维度场景：instance_id,disk。 **默认取值**： 不涉及。
    * topNum  **参数解释**： 展示数据数量。 **约束限制**： 不涉及。 **取值范围**： 最小值为1，最大值为200。 **默认取值**： 不涉及。
    * unit  **参数解释**： 单位。 **约束限制**： 不涉及。 **取值范围**： 长度为0到32个字符。 **默认取值**： 不涉及。
    * order  **参数解释**： 排序字段。 **约束限制**： 不涉及。 **取值范围**： - asc：正序 - desc：倒序 **默认取值**： 不涉及。
    * topnMetricName  **参数解释**： 资源的监控指标名称，必须以字母开头，只能包含0-9/a-z/A-Z/_，字符长度最短为1，最大为64；如：弹性云服务器中的监控指标cpu_util，表示弹性服务器的CPU使用率；文档数据库中的指标mongo001_command_ps，表示command执行频率；各服务资源的指标名称，请参阅具体云服务的文档。您可以直接从[[支持监控的服务列表](https://support.huaweicloud.com/api-ces/ces_03_0059.html)](tag:hc)[[支持监控的服务列表](https://support.huaweicloud.com/intl/zh-cn/api-ces/ces_03_0059.html)](tag:hk)[[支持监控的服务列表](https://support.huaweicloud.com/eu/en-us/api-ces/ces_03_0059.html)](tag:hws_eu)[[支持监控的服务列表](ces_03_0059.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)页面导航至相应文档。 **约束限制**： 当view为table时，才能传该参数。 **取值范围**： 长度为1到96个字符。 **默认取值**： 不涉及。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'namespace' => null,
        'dimensions' => null,
        'metricName' => null,
        'alias' => null,
        'extraInfo' => null,
        'yAxisPosition' => null,
        'rollupEnable' => null,
        'rollupFilter' => null,
        'rollupDimension' => null,
        'lastWeekCompareEnable' => null,
        'yesterdayCompareEnable' => null,
        'metricDimension' => null,
        'topNum' => 'int32',
        'unit' => null,
        'order' => null,
        'topnMetricName' => null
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
    * namespace  **参数解释**： 查询服务的命名空间，各服务命名空间请参阅[[支持监控的服务列表](https://support.huaweicloud.com/api-ces/ces_03_0059.html)](tag:hc)[[支持监控的服务列表](https://support.huaweicloud.com/intl/zh-cn/api-ces/ces_03_0059.html)](tag:hk)[[支持监控的服务列表](https://support.huaweicloud.com/eu/en-us/api-ces/ces_03_0059.html)](tag:hws_eu)[[支持监控的服务列表](ces_03_0059.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)。 **约束限制**： 不涉及。 **取值范围**： 格式为service.item，如SYS.ECS（弹性云服务器）；service和item必须是字符串，必须以字母开头，只能包含0-9/a-z/A-Z/_。字符串的长度必须在 3 到 32个字符之间。 **默认取值**： 不涉及。
    * dimensions  dimensions
    * metricName  **参数解释**： 多个指标名称。 **约束限制**： 当view为table时，才能传该参数。 **取值范围**： 长度为1到1080个字符，只能选择同维度下多个指标，多个指标名称之间用逗号隔开。 **默认取值**： 不涉及。
    * alias  **参数解释**： 监控视图的指标别名列表。 **约束限制**： 当filter_type为specific_instances时，才允许传该参数。 包含的指标别名对象个数为0到200。
    * extraInfo  extraInfo
    * yAxisPosition  **参数解释**： 阈值线所在的Y轴位置。 **约束限制**： 当view的值为table或circular_bar时，不支持该参数。 **取值范围**： - left：左Y轴 - right：右Y轴 **默认取值**： 不涉及。
    * rollupEnable  **参数解释**： 是否开启聚合。 **约束限制**： 当filter_type为all_instances或resource_groups时，该值必须为true。 当前仅以下region支持开启聚合： 华东-上海一、西南-贵阳一、华北-乌兰察布一、亚太-新加坡、华北-北京一、华北-北京四、华南-广州、华东-上海二、中国-香港。 **取值范围**： - true：表示开启聚合 - false：表示不开启聚合 **默认取值**： false
    * rollupFilter  rollupFilter
    * rollupDimension  **参数解释**： 聚合维度。 **约束限制**： 当rollup_enable为true时必填。 **取值范围**： 长度为1到32个字符，可以聚合到指标所属维度及指标所属维度的上层维度，当指标所在维度是一维时，可以聚合到用户维度。 **默认取值**： 不涉及。
    * lastWeekCompareEnable  **参数解释**： 是否展示同比（上周同一时间）数据。 **约束限制**： 不涉及。 **取值范围**： - true：展示 - false：不展示 **默认取值**： 不涉及。
    * yesterdayCompareEnable  **参数解释**： 是否展示环比（昨天同一时间）数据。 **约束限制**： 不涉及。 **取值范围**： - true：展示 - false：不展示 **默认取值**： 不涉及。
    * metricDimension  **参数解释**： 维度名称。各服务资源的维度名称，请参阅具体云服务的文档。您可以直接从[[支持监控的服务列表](https://support.huaweicloud.com/api-ces/ces_03_0059.html)](tag:hc)[[支持监控的服务列表](https://support.huaweicloud.com/intl/zh-cn/api-ces/ces_03_0059.html)](tag:hk)[[支持监控的服务列表](https://support.huaweicloud.com/eu/en-us/api-ces/ces_03_0059.html)](tag:hws_eu)[[支持监控的服务列表](ces_03_0059.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)页面导航至相应文档 **约束限制**： 不涉及。 **取值范围**： 必须以字母开头，只能包含0-9/a-z/A-Z/_/-，多维度用\",\"分隔，每个维度的最大长度为32。总长度为1到131个字符。目前最大支持4个维度。举例：单维度场景：instance_id；多维度场景：instance_id,disk。 **默认取值**： 不涉及。
    * topNum  **参数解释**： 展示数据数量。 **约束限制**： 不涉及。 **取值范围**： 最小值为1，最大值为200。 **默认取值**： 不涉及。
    * unit  **参数解释**： 单位。 **约束限制**： 不涉及。 **取值范围**： 长度为0到32个字符。 **默认取值**： 不涉及。
    * order  **参数解释**： 排序字段。 **约束限制**： 不涉及。 **取值范围**： - asc：正序 - desc：倒序 **默认取值**： 不涉及。
    * topnMetricName  **参数解释**： 资源的监控指标名称，必须以字母开头，只能包含0-9/a-z/A-Z/_，字符长度最短为1，最大为64；如：弹性云服务器中的监控指标cpu_util，表示弹性服务器的CPU使用率；文档数据库中的指标mongo001_command_ps，表示command执行频率；各服务资源的指标名称，请参阅具体云服务的文档。您可以直接从[[支持监控的服务列表](https://support.huaweicloud.com/api-ces/ces_03_0059.html)](tag:hc)[[支持监控的服务列表](https://support.huaweicloud.com/intl/zh-cn/api-ces/ces_03_0059.html)](tag:hk)[[支持监控的服务列表](https://support.huaweicloud.com/eu/en-us/api-ces/ces_03_0059.html)](tag:hws_eu)[[支持监控的服务列表](ces_03_0059.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)页面导航至相应文档。 **约束限制**： 当view为table时，才能传该参数。 **取值范围**： 长度为1到96个字符。 **默认取值**： 不涉及。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'namespace' => 'namespace',
            'dimensions' => 'dimensions',
            'metricName' => 'metric_name',
            'alias' => 'alias',
            'extraInfo' => 'extra_info',
            'yAxisPosition' => 'y_axis_position',
            'rollupEnable' => 'rollup_enable',
            'rollupFilter' => 'rollup_filter',
            'rollupDimension' => 'rollup_dimension',
            'lastWeekCompareEnable' => 'last_week_compare_enable',
            'yesterdayCompareEnable' => 'yesterday_compare_enable',
            'metricDimension' => 'metric_dimension',
            'topNum' => 'top_num',
            'unit' => 'unit',
            'order' => 'order',
            'topnMetricName' => 'topn_metric_name'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * namespace  **参数解释**： 查询服务的命名空间，各服务命名空间请参阅[[支持监控的服务列表](https://support.huaweicloud.com/api-ces/ces_03_0059.html)](tag:hc)[[支持监控的服务列表](https://support.huaweicloud.com/intl/zh-cn/api-ces/ces_03_0059.html)](tag:hk)[[支持监控的服务列表](https://support.huaweicloud.com/eu/en-us/api-ces/ces_03_0059.html)](tag:hws_eu)[[支持监控的服务列表](ces_03_0059.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)。 **约束限制**： 不涉及。 **取值范围**： 格式为service.item，如SYS.ECS（弹性云服务器）；service和item必须是字符串，必须以字母开头，只能包含0-9/a-z/A-Z/_。字符串的长度必须在 3 到 32个字符之间。 **默认取值**： 不涉及。
    * dimensions  dimensions
    * metricName  **参数解释**： 多个指标名称。 **约束限制**： 当view为table时，才能传该参数。 **取值范围**： 长度为1到1080个字符，只能选择同维度下多个指标，多个指标名称之间用逗号隔开。 **默认取值**： 不涉及。
    * alias  **参数解释**： 监控视图的指标别名列表。 **约束限制**： 当filter_type为specific_instances时，才允许传该参数。 包含的指标别名对象个数为0到200。
    * extraInfo  extraInfo
    * yAxisPosition  **参数解释**： 阈值线所在的Y轴位置。 **约束限制**： 当view的值为table或circular_bar时，不支持该参数。 **取值范围**： - left：左Y轴 - right：右Y轴 **默认取值**： 不涉及。
    * rollupEnable  **参数解释**： 是否开启聚合。 **约束限制**： 当filter_type为all_instances或resource_groups时，该值必须为true。 当前仅以下region支持开启聚合： 华东-上海一、西南-贵阳一、华北-乌兰察布一、亚太-新加坡、华北-北京一、华北-北京四、华南-广州、华东-上海二、中国-香港。 **取值范围**： - true：表示开启聚合 - false：表示不开启聚合 **默认取值**： false
    * rollupFilter  rollupFilter
    * rollupDimension  **参数解释**： 聚合维度。 **约束限制**： 当rollup_enable为true时必填。 **取值范围**： 长度为1到32个字符，可以聚合到指标所属维度及指标所属维度的上层维度，当指标所在维度是一维时，可以聚合到用户维度。 **默认取值**： 不涉及。
    * lastWeekCompareEnable  **参数解释**： 是否展示同比（上周同一时间）数据。 **约束限制**： 不涉及。 **取值范围**： - true：展示 - false：不展示 **默认取值**： 不涉及。
    * yesterdayCompareEnable  **参数解释**： 是否展示环比（昨天同一时间）数据。 **约束限制**： 不涉及。 **取值范围**： - true：展示 - false：不展示 **默认取值**： 不涉及。
    * metricDimension  **参数解释**： 维度名称。各服务资源的维度名称，请参阅具体云服务的文档。您可以直接从[[支持监控的服务列表](https://support.huaweicloud.com/api-ces/ces_03_0059.html)](tag:hc)[[支持监控的服务列表](https://support.huaweicloud.com/intl/zh-cn/api-ces/ces_03_0059.html)](tag:hk)[[支持监控的服务列表](https://support.huaweicloud.com/eu/en-us/api-ces/ces_03_0059.html)](tag:hws_eu)[[支持监控的服务列表](ces_03_0059.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)页面导航至相应文档 **约束限制**： 不涉及。 **取值范围**： 必须以字母开头，只能包含0-9/a-z/A-Z/_/-，多维度用\",\"分隔，每个维度的最大长度为32。总长度为1到131个字符。目前最大支持4个维度。举例：单维度场景：instance_id；多维度场景：instance_id,disk。 **默认取值**： 不涉及。
    * topNum  **参数解释**： 展示数据数量。 **约束限制**： 不涉及。 **取值范围**： 最小值为1，最大值为200。 **默认取值**： 不涉及。
    * unit  **参数解释**： 单位。 **约束限制**： 不涉及。 **取值范围**： 长度为0到32个字符。 **默认取值**： 不涉及。
    * order  **参数解释**： 排序字段。 **约束限制**： 不涉及。 **取值范围**： - asc：正序 - desc：倒序 **默认取值**： 不涉及。
    * topnMetricName  **参数解释**： 资源的监控指标名称，必须以字母开头，只能包含0-9/a-z/A-Z/_，字符长度最短为1，最大为64；如：弹性云服务器中的监控指标cpu_util，表示弹性服务器的CPU使用率；文档数据库中的指标mongo001_command_ps，表示command执行频率；各服务资源的指标名称，请参阅具体云服务的文档。您可以直接从[[支持监控的服务列表](https://support.huaweicloud.com/api-ces/ces_03_0059.html)](tag:hc)[[支持监控的服务列表](https://support.huaweicloud.com/intl/zh-cn/api-ces/ces_03_0059.html)](tag:hk)[[支持监控的服务列表](https://support.huaweicloud.com/eu/en-us/api-ces/ces_03_0059.html)](tag:hws_eu)[[支持监控的服务列表](ces_03_0059.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)页面导航至相应文档。 **约束限制**： 当view为table时，才能传该参数。 **取值范围**： 长度为1到96个字符。 **默认取值**： 不涉及。
    *
    * @var string[]
    */
    protected static $setters = [
            'namespace' => 'setNamespace',
            'dimensions' => 'setDimensions',
            'metricName' => 'setMetricName',
            'alias' => 'setAlias',
            'extraInfo' => 'setExtraInfo',
            'yAxisPosition' => 'setYAxisPosition',
            'rollupEnable' => 'setRollupEnable',
            'rollupFilter' => 'setRollupFilter',
            'rollupDimension' => 'setRollupDimension',
            'lastWeekCompareEnable' => 'setLastWeekCompareEnable',
            'yesterdayCompareEnable' => 'setYesterdayCompareEnable',
            'metricDimension' => 'setMetricDimension',
            'topNum' => 'setTopNum',
            'unit' => 'setUnit',
            'order' => 'setOrder',
            'topnMetricName' => 'setTopnMetricName'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * namespace  **参数解释**： 查询服务的命名空间，各服务命名空间请参阅[[支持监控的服务列表](https://support.huaweicloud.com/api-ces/ces_03_0059.html)](tag:hc)[[支持监控的服务列表](https://support.huaweicloud.com/intl/zh-cn/api-ces/ces_03_0059.html)](tag:hk)[[支持监控的服务列表](https://support.huaweicloud.com/eu/en-us/api-ces/ces_03_0059.html)](tag:hws_eu)[[支持监控的服务列表](ces_03_0059.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)。 **约束限制**： 不涉及。 **取值范围**： 格式为service.item，如SYS.ECS（弹性云服务器）；service和item必须是字符串，必须以字母开头，只能包含0-9/a-z/A-Z/_。字符串的长度必须在 3 到 32个字符之间。 **默认取值**： 不涉及。
    * dimensions  dimensions
    * metricName  **参数解释**： 多个指标名称。 **约束限制**： 当view为table时，才能传该参数。 **取值范围**： 长度为1到1080个字符，只能选择同维度下多个指标，多个指标名称之间用逗号隔开。 **默认取值**： 不涉及。
    * alias  **参数解释**： 监控视图的指标别名列表。 **约束限制**： 当filter_type为specific_instances时，才允许传该参数。 包含的指标别名对象个数为0到200。
    * extraInfo  extraInfo
    * yAxisPosition  **参数解释**： 阈值线所在的Y轴位置。 **约束限制**： 当view的值为table或circular_bar时，不支持该参数。 **取值范围**： - left：左Y轴 - right：右Y轴 **默认取值**： 不涉及。
    * rollupEnable  **参数解释**： 是否开启聚合。 **约束限制**： 当filter_type为all_instances或resource_groups时，该值必须为true。 当前仅以下region支持开启聚合： 华东-上海一、西南-贵阳一、华北-乌兰察布一、亚太-新加坡、华北-北京一、华北-北京四、华南-广州、华东-上海二、中国-香港。 **取值范围**： - true：表示开启聚合 - false：表示不开启聚合 **默认取值**： false
    * rollupFilter  rollupFilter
    * rollupDimension  **参数解释**： 聚合维度。 **约束限制**： 当rollup_enable为true时必填。 **取值范围**： 长度为1到32个字符，可以聚合到指标所属维度及指标所属维度的上层维度，当指标所在维度是一维时，可以聚合到用户维度。 **默认取值**： 不涉及。
    * lastWeekCompareEnable  **参数解释**： 是否展示同比（上周同一时间）数据。 **约束限制**： 不涉及。 **取值范围**： - true：展示 - false：不展示 **默认取值**： 不涉及。
    * yesterdayCompareEnable  **参数解释**： 是否展示环比（昨天同一时间）数据。 **约束限制**： 不涉及。 **取值范围**： - true：展示 - false：不展示 **默认取值**： 不涉及。
    * metricDimension  **参数解释**： 维度名称。各服务资源的维度名称，请参阅具体云服务的文档。您可以直接从[[支持监控的服务列表](https://support.huaweicloud.com/api-ces/ces_03_0059.html)](tag:hc)[[支持监控的服务列表](https://support.huaweicloud.com/intl/zh-cn/api-ces/ces_03_0059.html)](tag:hk)[[支持监控的服务列表](https://support.huaweicloud.com/eu/en-us/api-ces/ces_03_0059.html)](tag:hws_eu)[[支持监控的服务列表](ces_03_0059.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)页面导航至相应文档 **约束限制**： 不涉及。 **取值范围**： 必须以字母开头，只能包含0-9/a-z/A-Z/_/-，多维度用\",\"分隔，每个维度的最大长度为32。总长度为1到131个字符。目前最大支持4个维度。举例：单维度场景：instance_id；多维度场景：instance_id,disk。 **默认取值**： 不涉及。
    * topNum  **参数解释**： 展示数据数量。 **约束限制**： 不涉及。 **取值范围**： 最小值为1，最大值为200。 **默认取值**： 不涉及。
    * unit  **参数解释**： 单位。 **约束限制**： 不涉及。 **取值范围**： 长度为0到32个字符。 **默认取值**： 不涉及。
    * order  **参数解释**： 排序字段。 **约束限制**： 不涉及。 **取值范围**： - asc：正序 - desc：倒序 **默认取值**： 不涉及。
    * topnMetricName  **参数解释**： 资源的监控指标名称，必须以字母开头，只能包含0-9/a-z/A-Z/_，字符长度最短为1，最大为64；如：弹性云服务器中的监控指标cpu_util，表示弹性服务器的CPU使用率；文档数据库中的指标mongo001_command_ps，表示command执行频率；各服务资源的指标名称，请参阅具体云服务的文档。您可以直接从[[支持监控的服务列表](https://support.huaweicloud.com/api-ces/ces_03_0059.html)](tag:hc)[[支持监控的服务列表](https://support.huaweicloud.com/intl/zh-cn/api-ces/ces_03_0059.html)](tag:hk)[[支持监控的服务列表](https://support.huaweicloud.com/eu/en-us/api-ces/ces_03_0059.html)](tag:hws_eu)[[支持监控的服务列表](ces_03_0059.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)页面导航至相应文档。 **约束限制**： 当view为table时，才能传该参数。 **取值范围**： 长度为1到96个字符。 **默认取值**： 不涉及。
    *
    * @var string[]
    */
    protected static $getters = [
            'namespace' => 'getNamespace',
            'dimensions' => 'getDimensions',
            'metricName' => 'getMetricName',
            'alias' => 'getAlias',
            'extraInfo' => 'getExtraInfo',
            'yAxisPosition' => 'getYAxisPosition',
            'rollupEnable' => 'getRollupEnable',
            'rollupFilter' => 'getRollupFilter',
            'rollupDimension' => 'getRollupDimension',
            'lastWeekCompareEnable' => 'getLastWeekCompareEnable',
            'yesterdayCompareEnable' => 'getYesterdayCompareEnable',
            'metricDimension' => 'getMetricDimension',
            'topNum' => 'getTopNum',
            'unit' => 'getUnit',
            'order' => 'getOrder',
            'topnMetricName' => 'getTopnMetricName'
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
    const Y_AXIS_POSITION_LEFT = 'left';
    const Y_AXIS_POSITION_RIGHT = 'right';
    const ORDER_ASC = 'asc';
    const ORDER_DESC = 'desc';
    

    /**
    * Gets allowable values of the enum
    *
    * @return string[]
    */
    public function getYAxisPositionAllowableValues()
    {
        return [
            self::Y_AXIS_POSITION_LEFT,
            self::Y_AXIS_POSITION_RIGHT,
        ];
    }

    /**
    * Gets allowable values of the enum
    *
    * @return string[]
    */
    public function getOrderAllowableValues()
    {
        return [
            self::ORDER_ASC,
            self::ORDER_DESC,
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
        $this->container['namespace'] = isset($data['namespace']) ? $data['namespace'] : null;
        $this->container['dimensions'] = isset($data['dimensions']) ? $data['dimensions'] : null;
        $this->container['metricName'] = isset($data['metricName']) ? $data['metricName'] : null;
        $this->container['alias'] = isset($data['alias']) ? $data['alias'] : null;
        $this->container['extraInfo'] = isset($data['extraInfo']) ? $data['extraInfo'] : null;
        $this->container['yAxisPosition'] = isset($data['yAxisPosition']) ? $data['yAxisPosition'] : null;
        $this->container['rollupEnable'] = isset($data['rollupEnable']) ? $data['rollupEnable'] : null;
        $this->container['rollupFilter'] = isset($data['rollupFilter']) ? $data['rollupFilter'] : null;
        $this->container['rollupDimension'] = isset($data['rollupDimension']) ? $data['rollupDimension'] : null;
        $this->container['lastWeekCompareEnable'] = isset($data['lastWeekCompareEnable']) ? $data['lastWeekCompareEnable'] : null;
        $this->container['yesterdayCompareEnable'] = isset($data['yesterdayCompareEnable']) ? $data['yesterdayCompareEnable'] : null;
        $this->container['metricDimension'] = isset($data['metricDimension']) ? $data['metricDimension'] : null;
        $this->container['topNum'] = isset($data['topNum']) ? $data['topNum'] : null;
        $this->container['unit'] = isset($data['unit']) ? $data['unit'] : null;
        $this->container['order'] = isset($data['order']) ? $data['order'] : null;
        $this->container['topnMetricName'] = isset($data['topnMetricName']) ? $data['topnMetricName'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
        if ($this->container['namespace'] === null) {
            $invalidProperties[] = "'namespace' can't be null";
        }
            if ((mb_strlen($this->container['namespace']) > 32)) {
                $invalidProperties[] = "invalid value for 'namespace', the character length must be smaller than or equal to 32.";
            }
            if ((mb_strlen($this->container['namespace']) < 3)) {
                $invalidProperties[] = "invalid value for 'namespace', the character length must be bigger than or equal to 3.";
            }
            if (!preg_match("/^([a-z]|[A-Z]){1}([a-z]|[A-Z]|[0-9]|_)*\\.([a-z]|[A-Z]){1}([a-z]|[A-Z]|[0-9]|_)*$/", $this->container['namespace'])) {
                $invalidProperties[] = "invalid value for 'namespace', must be conform to the pattern /^([a-z]|[A-Z]){1}([a-z]|[A-Z]|[0-9]|_)*\\.([a-z]|[A-Z]){1}([a-z]|[A-Z]|[0-9]|_)*$/.";
            }
        if ($this->container['dimensions'] === null) {
            $invalidProperties[] = "'dimensions' can't be null";
        }
        if ($this->container['metricName'] === null) {
            $invalidProperties[] = "'metricName' can't be null";
        }
            if ((mb_strlen($this->container['metricName']) > 1080)) {
                $invalidProperties[] = "invalid value for 'metricName', the character length must be smaller than or equal to 1080.";
            }
            if ((mb_strlen($this->container['metricName']) < 1)) {
                $invalidProperties[] = "invalid value for 'metricName', the character length must be bigger than or equal to 1.";
            }
            if (!preg_match("/^([A-Za-z]){1}([0-9A-Za-z]|_|-|,)*$/", $this->container['metricName'])) {
                $invalidProperties[] = "invalid value for 'metricName', must be conform to the pattern /^([A-Za-z]){1}([0-9A-Za-z]|_|-|,)*$/.";
            }
            $allowedValues = $this->getYAxisPositionAllowableValues();
                if (!is_null($this->container['yAxisPosition']) && !in_array($this->container['yAxisPosition'], $allowedValues, true)) {
                $invalidProperties[] = sprintf(
                "invalid value for 'yAxisPosition', must be one of '%s'",
                implode("', '", $allowedValues)
                );
            }

            if (!is_null($this->container['rollupDimension']) && (mb_strlen($this->container['rollupDimension']) > 32)) {
                $invalidProperties[] = "invalid value for 'rollupDimension', the character length must be smaller than or equal to 32.";
            }
            if (!is_null($this->container['rollupDimension']) && (mb_strlen($this->container['rollupDimension']) < 1)) {
                $invalidProperties[] = "invalid value for 'rollupDimension', the character length must be bigger than or equal to 1.";
            }
            if (!is_null($this->container['rollupDimension']) && !preg_match("/^([a-z]|[A-Z]){1}([a-z]|[A-Z]|[0-9]|_|-)*$/", $this->container['rollupDimension'])) {
                $invalidProperties[] = "invalid value for 'rollupDimension', must be conform to the pattern /^([a-z]|[A-Z]){1}([a-z]|[A-Z]|[0-9]|_|-)*$/.";
            }
            if (!is_null($this->container['metricDimension']) && (mb_strlen($this->container['metricDimension']) > 131)) {
                $invalidProperties[] = "invalid value for 'metricDimension', the character length must be smaller than or equal to 131.";
            }
            if (!is_null($this->container['metricDimension']) && (mb_strlen($this->container['metricDimension']) < 1)) {
                $invalidProperties[] = "invalid value for 'metricDimension', the character length must be bigger than or equal to 1.";
            }
            if (!is_null($this->container['metricDimension']) && !preg_match("/^([a-z]|[A-Z]){1}([a-z]|[A-Z]|[0-9]|_|-){0,31}(,([a-z]|[A-Z]){1}([a-z]|[A-Z]|[0-9]|_|-){0,31}){0,3}$/", $this->container['metricDimension'])) {
                $invalidProperties[] = "invalid value for 'metricDimension', must be conform to the pattern /^([a-z]|[A-Z]){1}([a-z]|[A-Z]|[0-9]|_|-){0,31}(,([a-z]|[A-Z]){1}([a-z]|[A-Z]|[0-9]|_|-){0,31}){0,3}$/.";
            }
            if (!is_null($this->container['topNum']) && ($this->container['topNum'] > 200)) {
                $invalidProperties[] = "invalid value for 'topNum', must be smaller than or equal to 200.";
            }
            if (!is_null($this->container['topNum']) && ($this->container['topNum'] < 1)) {
                $invalidProperties[] = "invalid value for 'topNum', must be bigger than or equal to 1.";
            }
            if (!is_null($this->container['unit']) && (mb_strlen($this->container['unit']) > 32)) {
                $invalidProperties[] = "invalid value for 'unit', the character length must be smaller than or equal to 32.";
            }
            if (!is_null($this->container['unit']) && (mb_strlen($this->container['unit']) < 0)) {
                $invalidProperties[] = "invalid value for 'unit', the character length must be bigger than or equal to 0.";
            }
            $allowedValues = $this->getOrderAllowableValues();
                if (!is_null($this->container['order']) && !in_array($this->container['order'], $allowedValues, true)) {
                $invalidProperties[] = sprintf(
                "invalid value for 'order', must be one of '%s'",
                implode("', '", $allowedValues)
                );
            }

            if (!is_null($this->container['topnMetricName']) && (mb_strlen($this->container['topnMetricName']) > 96)) {
                $invalidProperties[] = "invalid value for 'topnMetricName', the character length must be smaller than or equal to 96.";
            }
            if (!is_null($this->container['topnMetricName']) && (mb_strlen($this->container['topnMetricName']) < 1)) {
                $invalidProperties[] = "invalid value for 'topnMetricName', the character length must be bigger than or equal to 1.";
            }
            if (!is_null($this->container['topnMetricName']) && !preg_match("/^([A-Za-z]){1}([0-9A-Za-z]|_|-)*$/", $this->container['topnMetricName'])) {
                $invalidProperties[] = "invalid value for 'topnMetricName', must be conform to the pattern /^([A-Za-z]){1}([0-9A-Za-z]|_|-)*$/.";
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
    * Gets namespace
    *  **参数解释**： 查询服务的命名空间，各服务命名空间请参阅[[支持监控的服务列表](https://support.huaweicloud.com/api-ces/ces_03_0059.html)](tag:hc)[[支持监控的服务列表](https://support.huaweicloud.com/intl/zh-cn/api-ces/ces_03_0059.html)](tag:hk)[[支持监控的服务列表](https://support.huaweicloud.com/eu/en-us/api-ces/ces_03_0059.html)](tag:hws_eu)[[支持监控的服务列表](ces_03_0059.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)。 **约束限制**： 不涉及。 **取值范围**： 格式为service.item，如SYS.ECS（弹性云服务器）；service和item必须是字符串，必须以字母开头，只能包含0-9/a-z/A-Z/_。字符串的长度必须在 3 到 32个字符之间。 **默认取值**： 不涉及。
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
    * @param string $namespace **参数解释**： 查询服务的命名空间，各服务命名空间请参阅[[支持监控的服务列表](https://support.huaweicloud.com/api-ces/ces_03_0059.html)](tag:hc)[[支持监控的服务列表](https://support.huaweicloud.com/intl/zh-cn/api-ces/ces_03_0059.html)](tag:hk)[[支持监控的服务列表](https://support.huaweicloud.com/eu/en-us/api-ces/ces_03_0059.html)](tag:hws_eu)[[支持监控的服务列表](ces_03_0059.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)。 **约束限制**： 不涉及。 **取值范围**： 格式为service.item，如SYS.ECS（弹性云服务器）；service和item必须是字符串，必须以字母开头，只能包含0-9/a-z/A-Z/_。字符串的长度必须在 3 到 32个字符之间。 **默认取值**： 不涉及。
    *
    * @return $this
    */
    public function setNamespace($namespace)
    {
        $this->container['namespace'] = $namespace;
        return $this;
    }

    /**
    * Gets dimensions
    *  dimensions
    *
    * @return \HuaweiCloud\SDK\Ces\V2\Model\DimensionInfo
    */
    public function getDimensions()
    {
        return $this->container['dimensions'];
    }

    /**
    * Sets dimensions
    *
    * @param \HuaweiCloud\SDK\Ces\V2\Model\DimensionInfo $dimensions dimensions
    *
    * @return $this
    */
    public function setDimensions($dimensions)
    {
        $this->container['dimensions'] = $dimensions;
        return $this;
    }

    /**
    * Gets metricName
    *  **参数解释**： 多个指标名称。 **约束限制**： 当view为table时，才能传该参数。 **取值范围**： 长度为1到1080个字符，只能选择同维度下多个指标，多个指标名称之间用逗号隔开。 **默认取值**： 不涉及。
    *
    * @return string
    */
    public function getMetricName()
    {
        return $this->container['metricName'];
    }

    /**
    * Sets metricName
    *
    * @param string $metricName **参数解释**： 多个指标名称。 **约束限制**： 当view为table时，才能传该参数。 **取值范围**： 长度为1到1080个字符，只能选择同维度下多个指标，多个指标名称之间用逗号隔开。 **默认取值**： 不涉及。
    *
    * @return $this
    */
    public function setMetricName($metricName)
    {
        $this->container['metricName'] = $metricName;
        return $this;
    }

    /**
    * Gets alias
    *  **参数解释**： 监控视图的指标别名列表。 **约束限制**： 当filter_type为specific_instances时，才允许传该参数。 包含的指标别名对象个数为0到200。
    *
    * @return string[]|null
    */
    public function getAlias()
    {
        return $this->container['alias'];
    }

    /**
    * Sets alias
    *
    * @param string[]|null $alias **参数解释**： 监控视图的指标别名列表。 **约束限制**： 当filter_type为specific_instances时，才允许传该参数。 包含的指标别名对象个数为0到200。
    *
    * @return $this
    */
    public function setAlias($alias)
    {
        $this->container['alias'] = $alias;
        return $this;
    }

    /**
    * Gets extraInfo
    *  extraInfo
    *
    * @return \HuaweiCloud\SDK\Ces\V2\Model\ExtraInfo|null
    */
    public function getExtraInfo()
    {
        return $this->container['extraInfo'];
    }

    /**
    * Sets extraInfo
    *
    * @param \HuaweiCloud\SDK\Ces\V2\Model\ExtraInfo|null $extraInfo extraInfo
    *
    * @return $this
    */
    public function setExtraInfo($extraInfo)
    {
        $this->container['extraInfo'] = $extraInfo;
        return $this;
    }

    /**
    * Gets yAxisPosition
    *  **参数解释**： 阈值线所在的Y轴位置。 **约束限制**： 当view的值为table或circular_bar时，不支持该参数。 **取值范围**： - left：左Y轴 - right：右Y轴 **默认取值**： 不涉及。
    *
    * @return string|null
    */
    public function getYAxisPosition()
    {
        return $this->container['yAxisPosition'];
    }

    /**
    * Sets yAxisPosition
    *
    * @param string|null $yAxisPosition **参数解释**： 阈值线所在的Y轴位置。 **约束限制**： 当view的值为table或circular_bar时，不支持该参数。 **取值范围**： - left：左Y轴 - right：右Y轴 **默认取值**： 不涉及。
    *
    * @return $this
    */
    public function setYAxisPosition($yAxisPosition)
    {
        $this->container['yAxisPosition'] = $yAxisPosition;
        return $this;
    }

    /**
    * Gets rollupEnable
    *  **参数解释**： 是否开启聚合。 **约束限制**： 当filter_type为all_instances或resource_groups时，该值必须为true。 当前仅以下region支持开启聚合： 华东-上海一、西南-贵阳一、华北-乌兰察布一、亚太-新加坡、华北-北京一、华北-北京四、华南-广州、华东-上海二、中国-香港。 **取值范围**： - true：表示开启聚合 - false：表示不开启聚合 **默认取值**： false
    *
    * @return bool|null
    */
    public function getRollupEnable()
    {
        return $this->container['rollupEnable'];
    }

    /**
    * Sets rollupEnable
    *
    * @param bool|null $rollupEnable **参数解释**： 是否开启聚合。 **约束限制**： 当filter_type为all_instances或resource_groups时，该值必须为true。 当前仅以下region支持开启聚合： 华东-上海一、西南-贵阳一、华北-乌兰察布一、亚太-新加坡、华北-北京一、华北-北京四、华南-广州、华东-上海二、中国-香港。 **取值范围**： - true：表示开启聚合 - false：表示不开启聚合 **默认取值**： false
    *
    * @return $this
    */
    public function setRollupEnable($rollupEnable)
    {
        $this->container['rollupEnable'] = $rollupEnable;
        return $this;
    }

    /**
    * Gets rollupFilter
    *  rollupFilter
    *
    * @return \HuaweiCloud\SDK\Ces\V2\Model\RollupFilter|null
    */
    public function getRollupFilter()
    {
        return $this->container['rollupFilter'];
    }

    /**
    * Sets rollupFilter
    *
    * @param \HuaweiCloud\SDK\Ces\V2\Model\RollupFilter|null $rollupFilter rollupFilter
    *
    * @return $this
    */
    public function setRollupFilter($rollupFilter)
    {
        $this->container['rollupFilter'] = $rollupFilter;
        return $this;
    }

    /**
    * Gets rollupDimension
    *  **参数解释**： 聚合维度。 **约束限制**： 当rollup_enable为true时必填。 **取值范围**： 长度为1到32个字符，可以聚合到指标所属维度及指标所属维度的上层维度，当指标所在维度是一维时，可以聚合到用户维度。 **默认取值**： 不涉及。
    *
    * @return string|null
    */
    public function getRollupDimension()
    {
        return $this->container['rollupDimension'];
    }

    /**
    * Sets rollupDimension
    *
    * @param string|null $rollupDimension **参数解释**： 聚合维度。 **约束限制**： 当rollup_enable为true时必填。 **取值范围**： 长度为1到32个字符，可以聚合到指标所属维度及指标所属维度的上层维度，当指标所在维度是一维时，可以聚合到用户维度。 **默认取值**： 不涉及。
    *
    * @return $this
    */
    public function setRollupDimension($rollupDimension)
    {
        $this->container['rollupDimension'] = $rollupDimension;
        return $this;
    }

    /**
    * Gets lastWeekCompareEnable
    *  **参数解释**： 是否展示同比（上周同一时间）数据。 **约束限制**： 不涉及。 **取值范围**： - true：展示 - false：不展示 **默认取值**： 不涉及。
    *
    * @return bool|null
    */
    public function getLastWeekCompareEnable()
    {
        return $this->container['lastWeekCompareEnable'];
    }

    /**
    * Sets lastWeekCompareEnable
    *
    * @param bool|null $lastWeekCompareEnable **参数解释**： 是否展示同比（上周同一时间）数据。 **约束限制**： 不涉及。 **取值范围**： - true：展示 - false：不展示 **默认取值**： 不涉及。
    *
    * @return $this
    */
    public function setLastWeekCompareEnable($lastWeekCompareEnable)
    {
        $this->container['lastWeekCompareEnable'] = $lastWeekCompareEnable;
        return $this;
    }

    /**
    * Gets yesterdayCompareEnable
    *  **参数解释**： 是否展示环比（昨天同一时间）数据。 **约束限制**： 不涉及。 **取值范围**： - true：展示 - false：不展示 **默认取值**： 不涉及。
    *
    * @return bool|null
    */
    public function getYesterdayCompareEnable()
    {
        return $this->container['yesterdayCompareEnable'];
    }

    /**
    * Sets yesterdayCompareEnable
    *
    * @param bool|null $yesterdayCompareEnable **参数解释**： 是否展示环比（昨天同一时间）数据。 **约束限制**： 不涉及。 **取值范围**： - true：展示 - false：不展示 **默认取值**： 不涉及。
    *
    * @return $this
    */
    public function setYesterdayCompareEnable($yesterdayCompareEnable)
    {
        $this->container['yesterdayCompareEnable'] = $yesterdayCompareEnable;
        return $this;
    }

    /**
    * Gets metricDimension
    *  **参数解释**： 维度名称。各服务资源的维度名称，请参阅具体云服务的文档。您可以直接从[[支持监控的服务列表](https://support.huaweicloud.com/api-ces/ces_03_0059.html)](tag:hc)[[支持监控的服务列表](https://support.huaweicloud.com/intl/zh-cn/api-ces/ces_03_0059.html)](tag:hk)[[支持监控的服务列表](https://support.huaweicloud.com/eu/en-us/api-ces/ces_03_0059.html)](tag:hws_eu)[[支持监控的服务列表](ces_03_0059.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)页面导航至相应文档 **约束限制**： 不涉及。 **取值范围**： 必须以字母开头，只能包含0-9/a-z/A-Z/_/-，多维度用\",\"分隔，每个维度的最大长度为32。总长度为1到131个字符。目前最大支持4个维度。举例：单维度场景：instance_id；多维度场景：instance_id,disk。 **默认取值**： 不涉及。
    *
    * @return string|null
    */
    public function getMetricDimension()
    {
        return $this->container['metricDimension'];
    }

    /**
    * Sets metricDimension
    *
    * @param string|null $metricDimension **参数解释**： 维度名称。各服务资源的维度名称，请参阅具体云服务的文档。您可以直接从[[支持监控的服务列表](https://support.huaweicloud.com/api-ces/ces_03_0059.html)](tag:hc)[[支持监控的服务列表](https://support.huaweicloud.com/intl/zh-cn/api-ces/ces_03_0059.html)](tag:hk)[[支持监控的服务列表](https://support.huaweicloud.com/eu/en-us/api-ces/ces_03_0059.html)](tag:hws_eu)[[支持监控的服务列表](ces_03_0059.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)页面导航至相应文档 **约束限制**： 不涉及。 **取值范围**： 必须以字母开头，只能包含0-9/a-z/A-Z/_/-，多维度用\",\"分隔，每个维度的最大长度为32。总长度为1到131个字符。目前最大支持4个维度。举例：单维度场景：instance_id；多维度场景：instance_id,disk。 **默认取值**： 不涉及。
    *
    * @return $this
    */
    public function setMetricDimension($metricDimension)
    {
        $this->container['metricDimension'] = $metricDimension;
        return $this;
    }

    /**
    * Gets topNum
    *  **参数解释**： 展示数据数量。 **约束限制**： 不涉及。 **取值范围**： 最小值为1，最大值为200。 **默认取值**： 不涉及。
    *
    * @return int|null
    */
    public function getTopNum()
    {
        return $this->container['topNum'];
    }

    /**
    * Sets topNum
    *
    * @param int|null $topNum **参数解释**： 展示数据数量。 **约束限制**： 不涉及。 **取值范围**： 最小值为1，最大值为200。 **默认取值**： 不涉及。
    *
    * @return $this
    */
    public function setTopNum($topNum)
    {
        $this->container['topNum'] = $topNum;
        return $this;
    }

    /**
    * Gets unit
    *  **参数解释**： 单位。 **约束限制**： 不涉及。 **取值范围**： 长度为0到32个字符。 **默认取值**： 不涉及。
    *
    * @return string|null
    */
    public function getUnit()
    {
        return $this->container['unit'];
    }

    /**
    * Sets unit
    *
    * @param string|null $unit **参数解释**： 单位。 **约束限制**： 不涉及。 **取值范围**： 长度为0到32个字符。 **默认取值**： 不涉及。
    *
    * @return $this
    */
    public function setUnit($unit)
    {
        $this->container['unit'] = $unit;
        return $this;
    }

    /**
    * Gets order
    *  **参数解释**： 排序字段。 **约束限制**： 不涉及。 **取值范围**： - asc：正序 - desc：倒序 **默认取值**： 不涉及。
    *
    * @return string|null
    */
    public function getOrder()
    {
        return $this->container['order'];
    }

    /**
    * Sets order
    *
    * @param string|null $order **参数解释**： 排序字段。 **约束限制**： 不涉及。 **取值范围**： - asc：正序 - desc：倒序 **默认取值**： 不涉及。
    *
    * @return $this
    */
    public function setOrder($order)
    {
        $this->container['order'] = $order;
        return $this;
    }

    /**
    * Gets topnMetricName
    *  **参数解释**： 资源的监控指标名称，必须以字母开头，只能包含0-9/a-z/A-Z/_，字符长度最短为1，最大为64；如：弹性云服务器中的监控指标cpu_util，表示弹性服务器的CPU使用率；文档数据库中的指标mongo001_command_ps，表示command执行频率；各服务资源的指标名称，请参阅具体云服务的文档。您可以直接从[[支持监控的服务列表](https://support.huaweicloud.com/api-ces/ces_03_0059.html)](tag:hc)[[支持监控的服务列表](https://support.huaweicloud.com/intl/zh-cn/api-ces/ces_03_0059.html)](tag:hk)[[支持监控的服务列表](https://support.huaweicloud.com/eu/en-us/api-ces/ces_03_0059.html)](tag:hws_eu)[[支持监控的服务列表](ces_03_0059.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)页面导航至相应文档。 **约束限制**： 当view为table时，才能传该参数。 **取值范围**： 长度为1到96个字符。 **默认取值**： 不涉及。
    *
    * @return string|null
    */
    public function getTopnMetricName()
    {
        return $this->container['topnMetricName'];
    }

    /**
    * Sets topnMetricName
    *
    * @param string|null $topnMetricName **参数解释**： 资源的监控指标名称，必须以字母开头，只能包含0-9/a-z/A-Z/_，字符长度最短为1，最大为64；如：弹性云服务器中的监控指标cpu_util，表示弹性服务器的CPU使用率；文档数据库中的指标mongo001_command_ps，表示command执行频率；各服务资源的指标名称，请参阅具体云服务的文档。您可以直接从[[支持监控的服务列表](https://support.huaweicloud.com/api-ces/ces_03_0059.html)](tag:hc)[[支持监控的服务列表](https://support.huaweicloud.com/intl/zh-cn/api-ces/ces_03_0059.html)](tag:hk)[[支持监控的服务列表](https://support.huaweicloud.com/eu/en-us/api-ces/ces_03_0059.html)](tag:hws_eu)[[支持监控的服务列表](ces_03_0059.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)页面导航至相应文档。 **约束限制**： 当view为table时，才能传该参数。 **取值范围**： 长度为1到96个字符。 **默认取值**： 不涉及。
    *
    * @return $this
    */
    public function setTopnMetricName($topnMetricName)
    {
        $this->container['topnMetricName'] = $topnMetricName;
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

