<?php

namespace HuaweiCloud\SDK\Ces\V2\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class MetricItem implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'MetricItem';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * namespace  **参数解释**： 云服务命名空间。 **取值范围**： 字符串类型，长度为3-32个字符。
    * namespaceLabel  **参数解释**： 云服务命名空间国际化词条。 **取值范围**： 字符串类型，长度为1-128个字符。
    * dimName  **参数解释**： 维度名：多维度场景时,维度名之间逗号分隔，例如：\"instance_id,node_id\"。 **取值范围**： 字符串类型，长度为1-131个字符。
    * dimNameLabel  **参数解释**： 维度名国际化词条。 **取值范围**： 字符串类型，长度为1-515个字符。
    * metricName  **参数解释**： 系统指标名。 **取值范围**： 字符串类型，长度为1-96个字符。
    * metricNameLabel  **参数解释**： 系统指标名国际化词条。 **取值范围**： 字符串类型，长度为1-128个字符。
    * description  **参数解释**： 系统指标名国际化描述词条。 **取值范围**： 字符串类型，长度为1-512个字符。
    * period  **参数解释**： 指标上周周期，单位：秒。 **取值范围**： - 5: 5秒 - 10: 10秒 - 30: 30秒 - 60: 60秒 - 240: 240秒 - 300: 300秒 - 600: 600秒 - 900: 900秒 - 1800: 1800秒
    * unit  **参数解释**： 指标单位。 **取值范围**： 字符串类型，长度为0-64个字符。
    * isReportContinuously  **参数解释**  控制指标是否连续上报。true 表示云服务按照配置的周期连续上报监控指标；false 表示云服务非连续周期上报指标。影响监控图表连续性与告警的实时性。  **取值范围**  - true：按上报周期持续上报指标  - false：非周期上报指标
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'namespace' => 'string',
            'namespaceLabel' => 'string',
            'dimName' => 'string',
            'dimNameLabel' => 'string',
            'metricName' => 'string',
            'metricNameLabel' => 'string',
            'description' => 'string',
            'period' => 'int',
            'unit' => 'string',
            'isReportContinuously' => 'bool'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * namespace  **参数解释**： 云服务命名空间。 **取值范围**： 字符串类型，长度为3-32个字符。
    * namespaceLabel  **参数解释**： 云服务命名空间国际化词条。 **取值范围**： 字符串类型，长度为1-128个字符。
    * dimName  **参数解释**： 维度名：多维度场景时,维度名之间逗号分隔，例如：\"instance_id,node_id\"。 **取值范围**： 字符串类型，长度为1-131个字符。
    * dimNameLabel  **参数解释**： 维度名国际化词条。 **取值范围**： 字符串类型，长度为1-515个字符。
    * metricName  **参数解释**： 系统指标名。 **取值范围**： 字符串类型，长度为1-96个字符。
    * metricNameLabel  **参数解释**： 系统指标名国际化词条。 **取值范围**： 字符串类型，长度为1-128个字符。
    * description  **参数解释**： 系统指标名国际化描述词条。 **取值范围**： 字符串类型，长度为1-512个字符。
    * period  **参数解释**： 指标上周周期，单位：秒。 **取值范围**： - 5: 5秒 - 10: 10秒 - 30: 30秒 - 60: 60秒 - 240: 240秒 - 300: 300秒 - 600: 600秒 - 900: 900秒 - 1800: 1800秒
    * unit  **参数解释**： 指标单位。 **取值范围**： 字符串类型，长度为0-64个字符。
    * isReportContinuously  **参数解释**  控制指标是否连续上报。true 表示云服务按照配置的周期连续上报监控指标；false 表示云服务非连续周期上报指标。影响监控图表连续性与告警的实时性。  **取值范围**  - true：按上报周期持续上报指标  - false：非周期上报指标
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'namespace' => null,
        'namespaceLabel' => null,
        'dimName' => null,
        'dimNameLabel' => null,
        'metricName' => null,
        'metricNameLabel' => null,
        'description' => null,
        'period' => null,
        'unit' => null,
        'isReportContinuously' => null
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
    * namespace  **参数解释**： 云服务命名空间。 **取值范围**： 字符串类型，长度为3-32个字符。
    * namespaceLabel  **参数解释**： 云服务命名空间国际化词条。 **取值范围**： 字符串类型，长度为1-128个字符。
    * dimName  **参数解释**： 维度名：多维度场景时,维度名之间逗号分隔，例如：\"instance_id,node_id\"。 **取值范围**： 字符串类型，长度为1-131个字符。
    * dimNameLabel  **参数解释**： 维度名国际化词条。 **取值范围**： 字符串类型，长度为1-515个字符。
    * metricName  **参数解释**： 系统指标名。 **取值范围**： 字符串类型，长度为1-96个字符。
    * metricNameLabel  **参数解释**： 系统指标名国际化词条。 **取值范围**： 字符串类型，长度为1-128个字符。
    * description  **参数解释**： 系统指标名国际化描述词条。 **取值范围**： 字符串类型，长度为1-512个字符。
    * period  **参数解释**： 指标上周周期，单位：秒。 **取值范围**： - 5: 5秒 - 10: 10秒 - 30: 30秒 - 60: 60秒 - 240: 240秒 - 300: 300秒 - 600: 600秒 - 900: 900秒 - 1800: 1800秒
    * unit  **参数解释**： 指标单位。 **取值范围**： 字符串类型，长度为0-64个字符。
    * isReportContinuously  **参数解释**  控制指标是否连续上报。true 表示云服务按照配置的周期连续上报监控指标；false 表示云服务非连续周期上报指标。影响监控图表连续性与告警的实时性。  **取值范围**  - true：按上报周期持续上报指标  - false：非周期上报指标
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'namespace' => 'namespace',
            'namespaceLabel' => 'namespace_label',
            'dimName' => 'dim_name',
            'dimNameLabel' => 'dim_name_label',
            'metricName' => 'metric_name',
            'metricNameLabel' => 'metric_name_label',
            'description' => 'description',
            'period' => 'period',
            'unit' => 'unit',
            'isReportContinuously' => 'is_report_continuously'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * namespace  **参数解释**： 云服务命名空间。 **取值范围**： 字符串类型，长度为3-32个字符。
    * namespaceLabel  **参数解释**： 云服务命名空间国际化词条。 **取值范围**： 字符串类型，长度为1-128个字符。
    * dimName  **参数解释**： 维度名：多维度场景时,维度名之间逗号分隔，例如：\"instance_id,node_id\"。 **取值范围**： 字符串类型，长度为1-131个字符。
    * dimNameLabel  **参数解释**： 维度名国际化词条。 **取值范围**： 字符串类型，长度为1-515个字符。
    * metricName  **参数解释**： 系统指标名。 **取值范围**： 字符串类型，长度为1-96个字符。
    * metricNameLabel  **参数解释**： 系统指标名国际化词条。 **取值范围**： 字符串类型，长度为1-128个字符。
    * description  **参数解释**： 系统指标名国际化描述词条。 **取值范围**： 字符串类型，长度为1-512个字符。
    * period  **参数解释**： 指标上周周期，单位：秒。 **取值范围**： - 5: 5秒 - 10: 10秒 - 30: 30秒 - 60: 60秒 - 240: 240秒 - 300: 300秒 - 600: 600秒 - 900: 900秒 - 1800: 1800秒
    * unit  **参数解释**： 指标单位。 **取值范围**： 字符串类型，长度为0-64个字符。
    * isReportContinuously  **参数解释**  控制指标是否连续上报。true 表示云服务按照配置的周期连续上报监控指标；false 表示云服务非连续周期上报指标。影响监控图表连续性与告警的实时性。  **取值范围**  - true：按上报周期持续上报指标  - false：非周期上报指标
    *
    * @var string[]
    */
    protected static $setters = [
            'namespace' => 'setNamespace',
            'namespaceLabel' => 'setNamespaceLabel',
            'dimName' => 'setDimName',
            'dimNameLabel' => 'setDimNameLabel',
            'metricName' => 'setMetricName',
            'metricNameLabel' => 'setMetricNameLabel',
            'description' => 'setDescription',
            'period' => 'setPeriod',
            'unit' => 'setUnit',
            'isReportContinuously' => 'setIsReportContinuously'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * namespace  **参数解释**： 云服务命名空间。 **取值范围**： 字符串类型，长度为3-32个字符。
    * namespaceLabel  **参数解释**： 云服务命名空间国际化词条。 **取值范围**： 字符串类型，长度为1-128个字符。
    * dimName  **参数解释**： 维度名：多维度场景时,维度名之间逗号分隔，例如：\"instance_id,node_id\"。 **取值范围**： 字符串类型，长度为1-131个字符。
    * dimNameLabel  **参数解释**： 维度名国际化词条。 **取值范围**： 字符串类型，长度为1-515个字符。
    * metricName  **参数解释**： 系统指标名。 **取值范围**： 字符串类型，长度为1-96个字符。
    * metricNameLabel  **参数解释**： 系统指标名国际化词条。 **取值范围**： 字符串类型，长度为1-128个字符。
    * description  **参数解释**： 系统指标名国际化描述词条。 **取值范围**： 字符串类型，长度为1-512个字符。
    * period  **参数解释**： 指标上周周期，单位：秒。 **取值范围**： - 5: 5秒 - 10: 10秒 - 30: 30秒 - 60: 60秒 - 240: 240秒 - 300: 300秒 - 600: 600秒 - 900: 900秒 - 1800: 1800秒
    * unit  **参数解释**： 指标单位。 **取值范围**： 字符串类型，长度为0-64个字符。
    * isReportContinuously  **参数解释**  控制指标是否连续上报。true 表示云服务按照配置的周期连续上报监控指标；false 表示云服务非连续周期上报指标。影响监控图表连续性与告警的实时性。  **取值范围**  - true：按上报周期持续上报指标  - false：非周期上报指标
    *
    * @var string[]
    */
    protected static $getters = [
            'namespace' => 'getNamespace',
            'namespaceLabel' => 'getNamespaceLabel',
            'dimName' => 'getDimName',
            'dimNameLabel' => 'getDimNameLabel',
            'metricName' => 'getMetricName',
            'metricNameLabel' => 'getMetricNameLabel',
            'description' => 'getDescription',
            'period' => 'getPeriod',
            'unit' => 'getUnit',
            'isReportContinuously' => 'getIsReportContinuously'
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
        $this->container['namespace'] = isset($data['namespace']) ? $data['namespace'] : null;
        $this->container['namespaceLabel'] = isset($data['namespaceLabel']) ? $data['namespaceLabel'] : null;
        $this->container['dimName'] = isset($data['dimName']) ? $data['dimName'] : null;
        $this->container['dimNameLabel'] = isset($data['dimNameLabel']) ? $data['dimNameLabel'] : null;
        $this->container['metricName'] = isset($data['metricName']) ? $data['metricName'] : null;
        $this->container['metricNameLabel'] = isset($data['metricNameLabel']) ? $data['metricNameLabel'] : null;
        $this->container['description'] = isset($data['description']) ? $data['description'] : null;
        $this->container['period'] = isset($data['period']) ? $data['period'] : null;
        $this->container['unit'] = isset($data['unit']) ? $data['unit'] : null;
        $this->container['isReportContinuously'] = isset($data['isReportContinuously']) ? $data['isReportContinuously'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
            if (!is_null($this->container['namespace']) && (mb_strlen($this->container['namespace']) > 32)) {
                $invalidProperties[] = "invalid value for 'namespace', the character length must be smaller than or equal to 32.";
            }
            if (!is_null($this->container['namespace']) && (mb_strlen($this->container['namespace']) < 3)) {
                $invalidProperties[] = "invalid value for 'namespace', the character length must be bigger than or equal to 3.";
            }
            if (!is_null($this->container['namespace']) && !preg_match("/^([a-z]|[A-Z]){1}([a-z]|[A-Z]|[0-9]|_)*\\.([a-z]|[A-Z]){1}([a-z]|[A-Z]|[0-9]|_)*$/", $this->container['namespace'])) {
                $invalidProperties[] = "invalid value for 'namespace', must be conform to the pattern /^([a-z]|[A-Z]){1}([a-z]|[A-Z]|[0-9]|_)*\\.([a-z]|[A-Z]){1}([a-z]|[A-Z]|[0-9]|_)*$/.";
            }
            if (!is_null($this->container['namespaceLabel']) && (mb_strlen($this->container['namespaceLabel']) > 128)) {
                $invalidProperties[] = "invalid value for 'namespaceLabel', the character length must be smaller than or equal to 128.";
            }
            if (!is_null($this->container['namespaceLabel']) && (mb_strlen($this->container['namespaceLabel']) < 1)) {
                $invalidProperties[] = "invalid value for 'namespaceLabel', the character length must be bigger than or equal to 1.";
            }
            if (!is_null($this->container['dimName']) && (mb_strlen($this->container['dimName']) > 131)) {
                $invalidProperties[] = "invalid value for 'dimName', the character length must be smaller than or equal to 131.";
            }
            if (!is_null($this->container['dimName']) && (mb_strlen($this->container['dimName']) < 1)) {
                $invalidProperties[] = "invalid value for 'dimName', the character length must be bigger than or equal to 1.";
            }
            if (!is_null($this->container['dimName']) && !preg_match("/^([a-z]|[A-Z]|\/|#|\\(|\\)){1}([a-z]|[A-Z]|[0-9]|_|-|\/|#|\\(|\\)){0,31}(,([a-z]|[A-Z]|\/|#|\\(|\\)){1}([a-z]|[A-Z]|[0-9]|_|-|\/|#|\\(|\\)){0,31}){0,3}$/", $this->container['dimName'])) {
                $invalidProperties[] = "invalid value for 'dimName', must be conform to the pattern /^([a-z]|[A-Z]|\/|#|\\(|\\)){1}([a-z]|[A-Z]|[0-9]|_|-|\/|#|\\(|\\)){0,31}(,([a-z]|[A-Z]|\/|#|\\(|\\)){1}([a-z]|[A-Z]|[0-9]|_|-|\/|#|\\(|\\)){0,31}){0,3}$/.";
            }
            if (!is_null($this->container['dimNameLabel']) && (mb_strlen($this->container['dimNameLabel']) > 515)) {
                $invalidProperties[] = "invalid value for 'dimNameLabel', the character length must be smaller than or equal to 515.";
            }
            if (!is_null($this->container['dimNameLabel']) && (mb_strlen($this->container['dimNameLabel']) < 1)) {
                $invalidProperties[] = "invalid value for 'dimNameLabel', the character length must be bigger than or equal to 1.";
            }
            if (!is_null($this->container['metricName']) && (mb_strlen($this->container['metricName']) > 96)) {
                $invalidProperties[] = "invalid value for 'metricName', the character length must be smaller than or equal to 96.";
            }
            if (!is_null($this->container['metricName']) && (mb_strlen($this->container['metricName']) < 1)) {
                $invalidProperties[] = "invalid value for 'metricName', the character length must be bigger than or equal to 1.";
            }
            if (!is_null($this->container['metricName']) && !preg_match("/^([A-Za-z]){1}([0-9A-Za-z]|_|-)*$/", $this->container['metricName'])) {
                $invalidProperties[] = "invalid value for 'metricName', must be conform to the pattern /^([A-Za-z]){1}([0-9A-Za-z]|_|-)*$/.";
            }
            if (!is_null($this->container['metricNameLabel']) && (mb_strlen($this->container['metricNameLabel']) > 128)) {
                $invalidProperties[] = "invalid value for 'metricNameLabel', the character length must be smaller than or equal to 128.";
            }
            if (!is_null($this->container['metricNameLabel']) && (mb_strlen($this->container['metricNameLabel']) < 1)) {
                $invalidProperties[] = "invalid value for 'metricNameLabel', the character length must be bigger than or equal to 1.";
            }
            if (!is_null($this->container['description']) && (mb_strlen($this->container['description']) > 512)) {
                $invalidProperties[] = "invalid value for 'description', the character length must be smaller than or equal to 512.";
            }
            if (!is_null($this->container['description']) && (mb_strlen($this->container['description']) < 1)) {
                $invalidProperties[] = "invalid value for 'description', the character length must be bigger than or equal to 1.";
            }
            if (!is_null($this->container['period']) && ($this->container['period'] > 1800)) {
                $invalidProperties[] = "invalid value for 'period', must be smaller than or equal to 1800.";
            }
            if (!is_null($this->container['period']) && ($this->container['period'] < 5)) {
                $invalidProperties[] = "invalid value for 'period', must be bigger than or equal to 5.";
            }
            if (!is_null($this->container['unit']) && (mb_strlen($this->container['unit']) > 64)) {
                $invalidProperties[] = "invalid value for 'unit', the character length must be smaller than or equal to 64.";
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
    * Gets namespace
    *  **参数解释**： 云服务命名空间。 **取值范围**： 字符串类型，长度为3-32个字符。
    *
    * @return string|null
    */
    public function getNamespace()
    {
        return $this->container['namespace'];
    }

    /**
    * Sets namespace
    *
    * @param string|null $namespace **参数解释**： 云服务命名空间。 **取值范围**： 字符串类型，长度为3-32个字符。
    *
    * @return $this
    */
    public function setNamespace($namespace)
    {
        $this->container['namespace'] = $namespace;
        return $this;
    }

    /**
    * Gets namespaceLabel
    *  **参数解释**： 云服务命名空间国际化词条。 **取值范围**： 字符串类型，长度为1-128个字符。
    *
    * @return string|null
    */
    public function getNamespaceLabel()
    {
        return $this->container['namespaceLabel'];
    }

    /**
    * Sets namespaceLabel
    *
    * @param string|null $namespaceLabel **参数解释**： 云服务命名空间国际化词条。 **取值范围**： 字符串类型，长度为1-128个字符。
    *
    * @return $this
    */
    public function setNamespaceLabel($namespaceLabel)
    {
        $this->container['namespaceLabel'] = $namespaceLabel;
        return $this;
    }

    /**
    * Gets dimName
    *  **参数解释**： 维度名：多维度场景时,维度名之间逗号分隔，例如：\"instance_id,node_id\"。 **取值范围**： 字符串类型，长度为1-131个字符。
    *
    * @return string|null
    */
    public function getDimName()
    {
        return $this->container['dimName'];
    }

    /**
    * Sets dimName
    *
    * @param string|null $dimName **参数解释**： 维度名：多维度场景时,维度名之间逗号分隔，例如：\"instance_id,node_id\"。 **取值范围**： 字符串类型，长度为1-131个字符。
    *
    * @return $this
    */
    public function setDimName($dimName)
    {
        $this->container['dimName'] = $dimName;
        return $this;
    }

    /**
    * Gets dimNameLabel
    *  **参数解释**： 维度名国际化词条。 **取值范围**： 字符串类型，长度为1-515个字符。
    *
    * @return string|null
    */
    public function getDimNameLabel()
    {
        return $this->container['dimNameLabel'];
    }

    /**
    * Sets dimNameLabel
    *
    * @param string|null $dimNameLabel **参数解释**： 维度名国际化词条。 **取值范围**： 字符串类型，长度为1-515个字符。
    *
    * @return $this
    */
    public function setDimNameLabel($dimNameLabel)
    {
        $this->container['dimNameLabel'] = $dimNameLabel;
        return $this;
    }

    /**
    * Gets metricName
    *  **参数解释**： 系统指标名。 **取值范围**： 字符串类型，长度为1-96个字符。
    *
    * @return string|null
    */
    public function getMetricName()
    {
        return $this->container['metricName'];
    }

    /**
    * Sets metricName
    *
    * @param string|null $metricName **参数解释**： 系统指标名。 **取值范围**： 字符串类型，长度为1-96个字符。
    *
    * @return $this
    */
    public function setMetricName($metricName)
    {
        $this->container['metricName'] = $metricName;
        return $this;
    }

    /**
    * Gets metricNameLabel
    *  **参数解释**： 系统指标名国际化词条。 **取值范围**： 字符串类型，长度为1-128个字符。
    *
    * @return string|null
    */
    public function getMetricNameLabel()
    {
        return $this->container['metricNameLabel'];
    }

    /**
    * Sets metricNameLabel
    *
    * @param string|null $metricNameLabel **参数解释**： 系统指标名国际化词条。 **取值范围**： 字符串类型，长度为1-128个字符。
    *
    * @return $this
    */
    public function setMetricNameLabel($metricNameLabel)
    {
        $this->container['metricNameLabel'] = $metricNameLabel;
        return $this;
    }

    /**
    * Gets description
    *  **参数解释**： 系统指标名国际化描述词条。 **取值范围**： 字符串类型，长度为1-512个字符。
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
    * @param string|null $description **参数解释**： 系统指标名国际化描述词条。 **取值范围**： 字符串类型，长度为1-512个字符。
    *
    * @return $this
    */
    public function setDescription($description)
    {
        $this->container['description'] = $description;
        return $this;
    }

    /**
    * Gets period
    *  **参数解释**： 指标上周周期，单位：秒。 **取值范围**： - 5: 5秒 - 10: 10秒 - 30: 30秒 - 60: 60秒 - 240: 240秒 - 300: 300秒 - 600: 600秒 - 900: 900秒 - 1800: 1800秒
    *
    * @return int|null
    */
    public function getPeriod()
    {
        return $this->container['period'];
    }

    /**
    * Sets period
    *
    * @param int|null $period **参数解释**： 指标上周周期，单位：秒。 **取值范围**： - 5: 5秒 - 10: 10秒 - 30: 30秒 - 60: 60秒 - 240: 240秒 - 300: 300秒 - 600: 600秒 - 900: 900秒 - 1800: 1800秒
    *
    * @return $this
    */
    public function setPeriod($period)
    {
        $this->container['period'] = $period;
        return $this;
    }

    /**
    * Gets unit
    *  **参数解释**： 指标单位。 **取值范围**： 字符串类型，长度为0-64个字符。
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
    * @param string|null $unit **参数解释**： 指标单位。 **取值范围**： 字符串类型，长度为0-64个字符。
    *
    * @return $this
    */
    public function setUnit($unit)
    {
        $this->container['unit'] = $unit;
        return $this;
    }

    /**
    * Gets isReportContinuously
    *  **参数解释**  控制指标是否连续上报。true 表示云服务按照配置的周期连续上报监控指标；false 表示云服务非连续周期上报指标。影响监控图表连续性与告警的实时性。  **取值范围**  - true：按上报周期持续上报指标  - false：非周期上报指标
    *
    * @return bool|null
    */
    public function getIsReportContinuously()
    {
        return $this->container['isReportContinuously'];
    }

    /**
    * Sets isReportContinuously
    *
    * @param bool|null $isReportContinuously **参数解释**  控制指标是否连续上报。true 表示云服务按照配置的周期连续上报监控指标；false 表示云服务非连续周期上报指标。影响监控图表连续性与告警的实时性。  **取值范围**  - true：按上报周期持续上报指标  - false：非周期上报指标
    *
    * @return $this
    */
    public function setIsReportContinuously($isReportContinuously)
    {
        $this->container['isReportContinuously'] = $isReportContinuously;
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

