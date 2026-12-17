<?php

namespace HuaweiCloud\SDK\Ces\V2\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class UpdateWidgetInfo implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'UpdateWidgetInfo';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * groupId  **参数解释**： 视图分区id。 **约束限制**： 不涉及。 **取值范围**： 字符串必须以dg开头，后跟22个字母和数字，总长度为24个字符或者为default，default代表不分组。 **默认取值**： 不涉及。
    * widgetId  **参数解释**： 视图id。 **约束限制**： 不涉及。 **取值范围**： 字符串必须以wg开头，后跟22个字母和数字，总长度为24个字符。 **默认取值**： 不涉及。
    * metrics  **参数解释**： 指标列表。 **约束限制**： 包含的指标对象个数为1到200。
    * title  **参数解释**： 监控视图标题。 **约束限制**： 不涉及。 **取值范围**： 字符串可以包含中文字符，字母，数字，下划线（_），横线（-），冒号（:），分号（;），左圆括号（(），右圆括号（)），句号（.），波浪线（~）， 中文左括号（（），中文右括号（））长度为1到128个字符。 **默认取值**： 不涉及。
    * threshold  **参数解释**： 监控视图指标的阈值。 **约束限制**： 不涉及。 **取值范围**： 阈值为0到1.7976931348623157e+308。 **默认取值**： 不涉及。
    * thresholdEnabled  **参数解释**： 阈值是否展示。 **约束限制**： 不涉及。 **取值范围**： - true：展示 - false：不展示 **默认取值**： 不涉及。
    * view  **参数解释**： 监控视图图表类型。 **约束限制**： 不涉及。 **取值范围**： - bar：条形图 - line：折线图 - bar_chart：柱状图 - table：表格 - circular_bar：环形柱状图 - area_chart：面积图 - gauge：仪表盘 - stat：数字 **默认取值**： 不涉及
    * metricDisplayMode  **参数解释**： 指标展示类型。 **约束限制**： 不涉及。 **取值范围**： - single：单指标展示 - multiple：多指标展示 **默认取值**： 不涉及。
    * properties  properties
    * location  location
    * unit  **参数解释**： 单位。 **约束限制**： 不涉及。 **取值范围**： 长度为0到32个字符。 **默认取值**： 不涉及。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'groupId' => 'string',
            'widgetId' => 'string',
            'metrics' => '\HuaweiCloud\SDK\Ces\V2\Model\WidgetMetric[]',
            'title' => 'string',
            'threshold' => 'double',
            'thresholdEnabled' => 'bool',
            'view' => 'string',
            'metricDisplayMode' => 'string',
            'properties' => '\HuaweiCloud\SDK\Ces\V2\Model\UpdateWidgetInfoProperties',
            'location' => '\HuaweiCloud\SDK\Ces\V2\Model\UpdateWidgetInfoLocation',
            'unit' => 'string'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * groupId  **参数解释**： 视图分区id。 **约束限制**： 不涉及。 **取值范围**： 字符串必须以dg开头，后跟22个字母和数字，总长度为24个字符或者为default，default代表不分组。 **默认取值**： 不涉及。
    * widgetId  **参数解释**： 视图id。 **约束限制**： 不涉及。 **取值范围**： 字符串必须以wg开头，后跟22个字母和数字，总长度为24个字符。 **默认取值**： 不涉及。
    * metrics  **参数解释**： 指标列表。 **约束限制**： 包含的指标对象个数为1到200。
    * title  **参数解释**： 监控视图标题。 **约束限制**： 不涉及。 **取值范围**： 字符串可以包含中文字符，字母，数字，下划线（_），横线（-），冒号（:），分号（;），左圆括号（(），右圆括号（)），句号（.），波浪线（~）， 中文左括号（（），中文右括号（））长度为1到128个字符。 **默认取值**： 不涉及。
    * threshold  **参数解释**： 监控视图指标的阈值。 **约束限制**： 不涉及。 **取值范围**： 阈值为0到1.7976931348623157e+308。 **默认取值**： 不涉及。
    * thresholdEnabled  **参数解释**： 阈值是否展示。 **约束限制**： 不涉及。 **取值范围**： - true：展示 - false：不展示 **默认取值**： 不涉及。
    * view  **参数解释**： 监控视图图表类型。 **约束限制**： 不涉及。 **取值范围**： - bar：条形图 - line：折线图 - bar_chart：柱状图 - table：表格 - circular_bar：环形柱状图 - area_chart：面积图 - gauge：仪表盘 - stat：数字 **默认取值**： 不涉及
    * metricDisplayMode  **参数解释**： 指标展示类型。 **约束限制**： 不涉及。 **取值范围**： - single：单指标展示 - multiple：多指标展示 **默认取值**： 不涉及。
    * properties  properties
    * location  location
    * unit  **参数解释**： 单位。 **约束限制**： 不涉及。 **取值范围**： 长度为0到32个字符。 **默认取值**： 不涉及。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'groupId' => null,
        'widgetId' => null,
        'metrics' => null,
        'title' => null,
        'threshold' => 'double',
        'thresholdEnabled' => null,
        'view' => null,
        'metricDisplayMode' => null,
        'properties' => null,
        'location' => null,
        'unit' => null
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
    * groupId  **参数解释**： 视图分区id。 **约束限制**： 不涉及。 **取值范围**： 字符串必须以dg开头，后跟22个字母和数字，总长度为24个字符或者为default，default代表不分组。 **默认取值**： 不涉及。
    * widgetId  **参数解释**： 视图id。 **约束限制**： 不涉及。 **取值范围**： 字符串必须以wg开头，后跟22个字母和数字，总长度为24个字符。 **默认取值**： 不涉及。
    * metrics  **参数解释**： 指标列表。 **约束限制**： 包含的指标对象个数为1到200。
    * title  **参数解释**： 监控视图标题。 **约束限制**： 不涉及。 **取值范围**： 字符串可以包含中文字符，字母，数字，下划线（_），横线（-），冒号（:），分号（;），左圆括号（(），右圆括号（)），句号（.），波浪线（~）， 中文左括号（（），中文右括号（））长度为1到128个字符。 **默认取值**： 不涉及。
    * threshold  **参数解释**： 监控视图指标的阈值。 **约束限制**： 不涉及。 **取值范围**： 阈值为0到1.7976931348623157e+308。 **默认取值**： 不涉及。
    * thresholdEnabled  **参数解释**： 阈值是否展示。 **约束限制**： 不涉及。 **取值范围**： - true：展示 - false：不展示 **默认取值**： 不涉及。
    * view  **参数解释**： 监控视图图表类型。 **约束限制**： 不涉及。 **取值范围**： - bar：条形图 - line：折线图 - bar_chart：柱状图 - table：表格 - circular_bar：环形柱状图 - area_chart：面积图 - gauge：仪表盘 - stat：数字 **默认取值**： 不涉及
    * metricDisplayMode  **参数解释**： 指标展示类型。 **约束限制**： 不涉及。 **取值范围**： - single：单指标展示 - multiple：多指标展示 **默认取值**： 不涉及。
    * properties  properties
    * location  location
    * unit  **参数解释**： 单位。 **约束限制**： 不涉及。 **取值范围**： 长度为0到32个字符。 **默认取值**： 不涉及。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'groupId' => 'group_id',
            'widgetId' => 'widget_id',
            'metrics' => 'metrics',
            'title' => 'title',
            'threshold' => 'threshold',
            'thresholdEnabled' => 'threshold_enabled',
            'view' => 'view',
            'metricDisplayMode' => 'metric_display_mode',
            'properties' => 'properties',
            'location' => 'location',
            'unit' => 'unit'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * groupId  **参数解释**： 视图分区id。 **约束限制**： 不涉及。 **取值范围**： 字符串必须以dg开头，后跟22个字母和数字，总长度为24个字符或者为default，default代表不分组。 **默认取值**： 不涉及。
    * widgetId  **参数解释**： 视图id。 **约束限制**： 不涉及。 **取值范围**： 字符串必须以wg开头，后跟22个字母和数字，总长度为24个字符。 **默认取值**： 不涉及。
    * metrics  **参数解释**： 指标列表。 **约束限制**： 包含的指标对象个数为1到200。
    * title  **参数解释**： 监控视图标题。 **约束限制**： 不涉及。 **取值范围**： 字符串可以包含中文字符，字母，数字，下划线（_），横线（-），冒号（:），分号（;），左圆括号（(），右圆括号（)），句号（.），波浪线（~）， 中文左括号（（），中文右括号（））长度为1到128个字符。 **默认取值**： 不涉及。
    * threshold  **参数解释**： 监控视图指标的阈值。 **约束限制**： 不涉及。 **取值范围**： 阈值为0到1.7976931348623157e+308。 **默认取值**： 不涉及。
    * thresholdEnabled  **参数解释**： 阈值是否展示。 **约束限制**： 不涉及。 **取值范围**： - true：展示 - false：不展示 **默认取值**： 不涉及。
    * view  **参数解释**： 监控视图图表类型。 **约束限制**： 不涉及。 **取值范围**： - bar：条形图 - line：折线图 - bar_chart：柱状图 - table：表格 - circular_bar：环形柱状图 - area_chart：面积图 - gauge：仪表盘 - stat：数字 **默认取值**： 不涉及
    * metricDisplayMode  **参数解释**： 指标展示类型。 **约束限制**： 不涉及。 **取值范围**： - single：单指标展示 - multiple：多指标展示 **默认取值**： 不涉及。
    * properties  properties
    * location  location
    * unit  **参数解释**： 单位。 **约束限制**： 不涉及。 **取值范围**： 长度为0到32个字符。 **默认取值**： 不涉及。
    *
    * @var string[]
    */
    protected static $setters = [
            'groupId' => 'setGroupId',
            'widgetId' => 'setWidgetId',
            'metrics' => 'setMetrics',
            'title' => 'setTitle',
            'threshold' => 'setThreshold',
            'thresholdEnabled' => 'setThresholdEnabled',
            'view' => 'setView',
            'metricDisplayMode' => 'setMetricDisplayMode',
            'properties' => 'setProperties',
            'location' => 'setLocation',
            'unit' => 'setUnit'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * groupId  **参数解释**： 视图分区id。 **约束限制**： 不涉及。 **取值范围**： 字符串必须以dg开头，后跟22个字母和数字，总长度为24个字符或者为default，default代表不分组。 **默认取值**： 不涉及。
    * widgetId  **参数解释**： 视图id。 **约束限制**： 不涉及。 **取值范围**： 字符串必须以wg开头，后跟22个字母和数字，总长度为24个字符。 **默认取值**： 不涉及。
    * metrics  **参数解释**： 指标列表。 **约束限制**： 包含的指标对象个数为1到200。
    * title  **参数解释**： 监控视图标题。 **约束限制**： 不涉及。 **取值范围**： 字符串可以包含中文字符，字母，数字，下划线（_），横线（-），冒号（:），分号（;），左圆括号（(），右圆括号（)），句号（.），波浪线（~）， 中文左括号（（），中文右括号（））长度为1到128个字符。 **默认取值**： 不涉及。
    * threshold  **参数解释**： 监控视图指标的阈值。 **约束限制**： 不涉及。 **取值范围**： 阈值为0到1.7976931348623157e+308。 **默认取值**： 不涉及。
    * thresholdEnabled  **参数解释**： 阈值是否展示。 **约束限制**： 不涉及。 **取值范围**： - true：展示 - false：不展示 **默认取值**： 不涉及。
    * view  **参数解释**： 监控视图图表类型。 **约束限制**： 不涉及。 **取值范围**： - bar：条形图 - line：折线图 - bar_chart：柱状图 - table：表格 - circular_bar：环形柱状图 - area_chart：面积图 - gauge：仪表盘 - stat：数字 **默认取值**： 不涉及
    * metricDisplayMode  **参数解释**： 指标展示类型。 **约束限制**： 不涉及。 **取值范围**： - single：单指标展示 - multiple：多指标展示 **默认取值**： 不涉及。
    * properties  properties
    * location  location
    * unit  **参数解释**： 单位。 **约束限制**： 不涉及。 **取值范围**： 长度为0到32个字符。 **默认取值**： 不涉及。
    *
    * @var string[]
    */
    protected static $getters = [
            'groupId' => 'getGroupId',
            'widgetId' => 'getWidgetId',
            'metrics' => 'getMetrics',
            'title' => 'getTitle',
            'threshold' => 'getThreshold',
            'thresholdEnabled' => 'getThresholdEnabled',
            'view' => 'getView',
            'metricDisplayMode' => 'getMetricDisplayMode',
            'properties' => 'getProperties',
            'location' => 'getLocation',
            'unit' => 'getUnit'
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
    const VIEW_BAR = 'bar';
    const VIEW_LINE = 'line';
    const VIEW_BAR_CHART = 'bar_chart';
    const VIEW_TABLE = 'table';
    const VIEW_CIRCULAR_BAR = 'circular_bar';
    const VIEW_AREA_CHART = 'area_chart';
    const VIEW_GAUGE = 'gauge';
    const VIEW_STAT = 'stat';
    const METRIC_DISPLAY_MODE_SINGLE = 'single';
    const METRIC_DISPLAY_MODE_MULTIPLE = 'multiple';
    

    /**
    * Gets allowable values of the enum
    *
    * @return string[]
    */
    public function getViewAllowableValues()
    {
        return [
            self::VIEW_BAR,
            self::VIEW_LINE,
            self::VIEW_BAR_CHART,
            self::VIEW_TABLE,
            self::VIEW_CIRCULAR_BAR,
            self::VIEW_AREA_CHART,
            self::VIEW_GAUGE,
            self::VIEW_STAT,
        ];
    }

    /**
    * Gets allowable values of the enum
    *
    * @return string[]
    */
    public function getMetricDisplayModeAllowableValues()
    {
        return [
            self::METRIC_DISPLAY_MODE_SINGLE,
            self::METRIC_DISPLAY_MODE_MULTIPLE,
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
        $this->container['groupId'] = isset($data['groupId']) ? $data['groupId'] : null;
        $this->container['widgetId'] = isset($data['widgetId']) ? $data['widgetId'] : null;
        $this->container['metrics'] = isset($data['metrics']) ? $data['metrics'] : null;
        $this->container['title'] = isset($data['title']) ? $data['title'] : null;
        $this->container['threshold'] = isset($data['threshold']) ? $data['threshold'] : null;
        $this->container['thresholdEnabled'] = isset($data['thresholdEnabled']) ? $data['thresholdEnabled'] : null;
        $this->container['view'] = isset($data['view']) ? $data['view'] : null;
        $this->container['metricDisplayMode'] = isset($data['metricDisplayMode']) ? $data['metricDisplayMode'] : null;
        $this->container['properties'] = isset($data['properties']) ? $data['properties'] : null;
        $this->container['location'] = isset($data['location']) ? $data['location'] : null;
        $this->container['unit'] = isset($data['unit']) ? $data['unit'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
            if (!is_null($this->container['groupId']) && !preg_match("/^dg([a-z]|[A-Z]|[0-9]){22}|default$/", $this->container['groupId'])) {
                $invalidProperties[] = "invalid value for 'groupId', must be conform to the pattern /^dg([a-z]|[A-Z]|[0-9]){22}|default$/.";
            }
        if ($this->container['widgetId'] === null) {
            $invalidProperties[] = "'widgetId' can't be null";
        }
            if (!preg_match("/^wg([a-z]|[A-Z]|[0-9]){22}$/", $this->container['widgetId'])) {
                $invalidProperties[] = "invalid value for 'widgetId', must be conform to the pattern /^wg([a-z]|[A-Z]|[0-9]){22}$/.";
            }
            if (!is_null($this->container['title']) && (mb_strlen($this->container['title']) > 128)) {
                $invalidProperties[] = "invalid value for 'title', the character length must be smaller than or equal to 128.";
            }
            if (!is_null($this->container['title']) && (mb_strlen($this->container['title']) < 1)) {
                $invalidProperties[] = "invalid value for 'title', the character length must be bigger than or equal to 1.";
            }
            if (!is_null($this->container['title']) && !preg_match("/^([\\u4E00-\\u9FFF]|[a-z]|[A-Z]|[0-9]|_|-|:|;|\\(|\\)|\\.|~|（|）)+$/", $this->container['title'])) {
                $invalidProperties[] = "invalid value for 'title', must be conform to the pattern /^([\\u4E00-\\u9FFF]|[a-z]|[A-Z]|[0-9]|_|-|:|;|\\(|\\)|\\.|~|（|）)+$/.";
            }
            if (!is_null($this->container['threshold']) && ($this->container['threshold'] > 1.7976931348623157E+308)) {
                $invalidProperties[] = "invalid value for 'threshold', must be smaller than or equal to 1.7976931348623157E+308.";
            }
            if (!is_null($this->container['threshold']) && ($this->container['threshold'] < 0)) {
                $invalidProperties[] = "invalid value for 'threshold', must be bigger than or equal to 0.";
            }
            $allowedValues = $this->getViewAllowableValues();
                if (!is_null($this->container['view']) && !in_array($this->container['view'], $allowedValues, true)) {
                $invalidProperties[] = sprintf(
                "invalid value for 'view', must be one of '%s'",
                implode("', '", $allowedValues)
                );
            }

            $allowedValues = $this->getMetricDisplayModeAllowableValues();
                if (!is_null($this->container['metricDisplayMode']) && !in_array($this->container['metricDisplayMode'], $allowedValues, true)) {
                $invalidProperties[] = sprintf(
                "invalid value for 'metricDisplayMode', must be one of '%s'",
                implode("', '", $allowedValues)
                );
            }

            if (!is_null($this->container['unit']) && (mb_strlen($this->container['unit']) > 32)) {
                $invalidProperties[] = "invalid value for 'unit', the character length must be smaller than or equal to 32.";
            }
            if (!is_null($this->container['unit']) && (mb_strlen($this->container['unit']) < 0)) {
                $invalidProperties[] = "invalid value for 'unit', the character length must be bigger than or equal to 0.";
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
    * Gets groupId
    *  **参数解释**： 视图分区id。 **约束限制**： 不涉及。 **取值范围**： 字符串必须以dg开头，后跟22个字母和数字，总长度为24个字符或者为default，default代表不分组。 **默认取值**： 不涉及。
    *
    * @return string|null
    */
    public function getGroupId()
    {
        return $this->container['groupId'];
    }

    /**
    * Sets groupId
    *
    * @param string|null $groupId **参数解释**： 视图分区id。 **约束限制**： 不涉及。 **取值范围**： 字符串必须以dg开头，后跟22个字母和数字，总长度为24个字符或者为default，default代表不分组。 **默认取值**： 不涉及。
    *
    * @return $this
    */
    public function setGroupId($groupId)
    {
        $this->container['groupId'] = $groupId;
        return $this;
    }

    /**
    * Gets widgetId
    *  **参数解释**： 视图id。 **约束限制**： 不涉及。 **取值范围**： 字符串必须以wg开头，后跟22个字母和数字，总长度为24个字符。 **默认取值**： 不涉及。
    *
    * @return string
    */
    public function getWidgetId()
    {
        return $this->container['widgetId'];
    }

    /**
    * Sets widgetId
    *
    * @param string $widgetId **参数解释**： 视图id。 **约束限制**： 不涉及。 **取值范围**： 字符串必须以wg开头，后跟22个字母和数字，总长度为24个字符。 **默认取值**： 不涉及。
    *
    * @return $this
    */
    public function setWidgetId($widgetId)
    {
        $this->container['widgetId'] = $widgetId;
        return $this;
    }

    /**
    * Gets metrics
    *  **参数解释**： 指标列表。 **约束限制**： 包含的指标对象个数为1到200。
    *
    * @return \HuaweiCloud\SDK\Ces\V2\Model\WidgetMetric[]|null
    */
    public function getMetrics()
    {
        return $this->container['metrics'];
    }

    /**
    * Sets metrics
    *
    * @param \HuaweiCloud\SDK\Ces\V2\Model\WidgetMetric[]|null $metrics **参数解释**： 指标列表。 **约束限制**： 包含的指标对象个数为1到200。
    *
    * @return $this
    */
    public function setMetrics($metrics)
    {
        $this->container['metrics'] = $metrics;
        return $this;
    }

    /**
    * Gets title
    *  **参数解释**： 监控视图标题。 **约束限制**： 不涉及。 **取值范围**： 字符串可以包含中文字符，字母，数字，下划线（_），横线（-），冒号（:），分号（;），左圆括号（(），右圆括号（)），句号（.），波浪线（~）， 中文左括号（（），中文右括号（））长度为1到128个字符。 **默认取值**： 不涉及。
    *
    * @return string|null
    */
    public function getTitle()
    {
        return $this->container['title'];
    }

    /**
    * Sets title
    *
    * @param string|null $title **参数解释**： 监控视图标题。 **约束限制**： 不涉及。 **取值范围**： 字符串可以包含中文字符，字母，数字，下划线（_），横线（-），冒号（:），分号（;），左圆括号（(），右圆括号（)），句号（.），波浪线（~）， 中文左括号（（），中文右括号（））长度为1到128个字符。 **默认取值**： 不涉及。
    *
    * @return $this
    */
    public function setTitle($title)
    {
        $this->container['title'] = $title;
        return $this;
    }

    /**
    * Gets threshold
    *  **参数解释**： 监控视图指标的阈值。 **约束限制**： 不涉及。 **取值范围**： 阈值为0到1.7976931348623157e+308。 **默认取值**： 不涉及。
    *
    * @return double|null
    */
    public function getThreshold()
    {
        return $this->container['threshold'];
    }

    /**
    * Sets threshold
    *
    * @param double|null $threshold **参数解释**： 监控视图指标的阈值。 **约束限制**： 不涉及。 **取值范围**： 阈值为0到1.7976931348623157e+308。 **默认取值**： 不涉及。
    *
    * @return $this
    */
    public function setThreshold($threshold)
    {
        $this->container['threshold'] = $threshold;
        return $this;
    }

    /**
    * Gets thresholdEnabled
    *  **参数解释**： 阈值是否展示。 **约束限制**： 不涉及。 **取值范围**： - true：展示 - false：不展示 **默认取值**： 不涉及。
    *
    * @return bool|null
    */
    public function getThresholdEnabled()
    {
        return $this->container['thresholdEnabled'];
    }

    /**
    * Sets thresholdEnabled
    *
    * @param bool|null $thresholdEnabled **参数解释**： 阈值是否展示。 **约束限制**： 不涉及。 **取值范围**： - true：展示 - false：不展示 **默认取值**： 不涉及。
    *
    * @return $this
    */
    public function setThresholdEnabled($thresholdEnabled)
    {
        $this->container['thresholdEnabled'] = $thresholdEnabled;
        return $this;
    }

    /**
    * Gets view
    *  **参数解释**： 监控视图图表类型。 **约束限制**： 不涉及。 **取值范围**： - bar：条形图 - line：折线图 - bar_chart：柱状图 - table：表格 - circular_bar：环形柱状图 - area_chart：面积图 - gauge：仪表盘 - stat：数字 **默认取值**： 不涉及
    *
    * @return string|null
    */
    public function getView()
    {
        return $this->container['view'];
    }

    /**
    * Sets view
    *
    * @param string|null $view **参数解释**： 监控视图图表类型。 **约束限制**： 不涉及。 **取值范围**： - bar：条形图 - line：折线图 - bar_chart：柱状图 - table：表格 - circular_bar：环形柱状图 - area_chart：面积图 - gauge：仪表盘 - stat：数字 **默认取值**： 不涉及
    *
    * @return $this
    */
    public function setView($view)
    {
        $this->container['view'] = $view;
        return $this;
    }

    /**
    * Gets metricDisplayMode
    *  **参数解释**： 指标展示类型。 **约束限制**： 不涉及。 **取值范围**： - single：单指标展示 - multiple：多指标展示 **默认取值**： 不涉及。
    *
    * @return string|null
    */
    public function getMetricDisplayMode()
    {
        return $this->container['metricDisplayMode'];
    }

    /**
    * Sets metricDisplayMode
    *
    * @param string|null $metricDisplayMode **参数解释**： 指标展示类型。 **约束限制**： 不涉及。 **取值范围**： - single：单指标展示 - multiple：多指标展示 **默认取值**： 不涉及。
    *
    * @return $this
    */
    public function setMetricDisplayMode($metricDisplayMode)
    {
        $this->container['metricDisplayMode'] = $metricDisplayMode;
        return $this;
    }

    /**
    * Gets properties
    *  properties
    *
    * @return \HuaweiCloud\SDK\Ces\V2\Model\UpdateWidgetInfoProperties|null
    */
    public function getProperties()
    {
        return $this->container['properties'];
    }

    /**
    * Sets properties
    *
    * @param \HuaweiCloud\SDK\Ces\V2\Model\UpdateWidgetInfoProperties|null $properties properties
    *
    * @return $this
    */
    public function setProperties($properties)
    {
        $this->container['properties'] = $properties;
        return $this;
    }

    /**
    * Gets location
    *  location
    *
    * @return \HuaweiCloud\SDK\Ces\V2\Model\UpdateWidgetInfoLocation|null
    */
    public function getLocation()
    {
        return $this->container['location'];
    }

    /**
    * Sets location
    *
    * @param \HuaweiCloud\SDK\Ces\V2\Model\UpdateWidgetInfoLocation|null $location location
    *
    * @return $this
    */
    public function setLocation($location)
    {
        $this->container['location'] = $location;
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

