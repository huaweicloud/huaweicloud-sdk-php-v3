<?php

namespace HuaweiCloud\SDK\Ces\V2\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class ListSimpleTopNDimsRequest implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'ListSimpleTopNDimsRequest';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * namespace  **参数解释**： 命名空间。 **约束限制**： 不涉及 **取值范围**： - SYS.NAT：NAT网关 - SYS.DCAAS：云专线 **默认取值**： 不涉及
    * metricName  **参数解释**： 资源的监控指标ID。 NAT网关指标ID请参见：[[NAT网关监控指标说明](https://support.huaweicloud.com/usermanual-natgateway/nat_ces_0002.html)](tag:hc)[[NAT网关监控指标说明](https://support.huaweicloud.com/intl/zh-cn/usermanual-natgateway/nat_ces_0002.html)](tag:hk)[《NAT网关用户指南》中“NAT网关监控指标说明”章节](tag:ax)。 云专线的指标ID请参见：[[支持的基础监控指标](https://support.huaweicloud.com/usermanual-dc/dc_04_0802.html)](tag:hc)[[支持的基础监控指标](https://support.huaweicloud.com/intl/zh-cn/usermanual-dc/dc_04_0802.html)](tag:hk)[《云专线用户指南》中“支持的基础监控指标”章节](tag:ax)。 **约束限制**： 不涉及 **取值范围**： NAT网关与云专线支持的指标ID。 **默认取值**： 不涉及
    * filterDims  **参数解释**： 资源所属维度，多维度逗号分隔，格式为dimName1:dimValue1,dimName2:dimValue2, 如nat_gateway_id:6f3c6f91-4b24-4e1b-b7d1-a94ac1cb011d。 NAT网关支持的维度请参见：[[NAT网关监控指标说明](https://support.huaweicloud.com/usermanual-natgateway/nat_ces_0002.html)](tag:hc)[[NAT网关监控指标说明](https://support.huaweicloud.com/intl/zh-cn/usermanual-natgateway/nat_ces_0002.html)](tag:hk)[《NAT网关用户指南》中“NAT网关监控指标说明”章节](tag:ax) 云专线支持的维度请参见：[[支持的基础监控指标](https://support.huaweicloud.com/usermanual-dc/dc_04_0802.html)](tag:hc)[[支持的基础监控指标](https://support.huaweicloud.com/intl/zh-cn/usermanual-dc/dc_04_0802.html)](tag:hk)[《云专线用户指南》中“支持的基础监控指标”章节](tag:ax) **约束限制**： 不涉及 **取值范围**： NAT网关和云专线支持的维度。 **默认取值**： 不涉及
    * timestamp  **参数解释**： 查询TopN数据的时间点，UNIX时间戳，单位毫秒，示例：1785837834807。  **约束限制**： 不涉及 **取值范围**： 毫秒级时间戳，范围为0到9999999999999的字符串。 **默认取值**： 不涉及
    * topN  **参数解释**： top排序值。 **约束限制**： 不涉及 **取值范围**： 1到200 **默认取值**： 200
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'namespace' => 'string',
            'metricName' => 'string',
            'filterDims' => 'string',
            'timestamp' => 'string',
            'topN' => 'int'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * namespace  **参数解释**： 命名空间。 **约束限制**： 不涉及 **取值范围**： - SYS.NAT：NAT网关 - SYS.DCAAS：云专线 **默认取值**： 不涉及
    * metricName  **参数解释**： 资源的监控指标ID。 NAT网关指标ID请参见：[[NAT网关监控指标说明](https://support.huaweicloud.com/usermanual-natgateway/nat_ces_0002.html)](tag:hc)[[NAT网关监控指标说明](https://support.huaweicloud.com/intl/zh-cn/usermanual-natgateway/nat_ces_0002.html)](tag:hk)[《NAT网关用户指南》中“NAT网关监控指标说明”章节](tag:ax)。 云专线的指标ID请参见：[[支持的基础监控指标](https://support.huaweicloud.com/usermanual-dc/dc_04_0802.html)](tag:hc)[[支持的基础监控指标](https://support.huaweicloud.com/intl/zh-cn/usermanual-dc/dc_04_0802.html)](tag:hk)[《云专线用户指南》中“支持的基础监控指标”章节](tag:ax)。 **约束限制**： 不涉及 **取值范围**： NAT网关与云专线支持的指标ID。 **默认取值**： 不涉及
    * filterDims  **参数解释**： 资源所属维度，多维度逗号分隔，格式为dimName1:dimValue1,dimName2:dimValue2, 如nat_gateway_id:6f3c6f91-4b24-4e1b-b7d1-a94ac1cb011d。 NAT网关支持的维度请参见：[[NAT网关监控指标说明](https://support.huaweicloud.com/usermanual-natgateway/nat_ces_0002.html)](tag:hc)[[NAT网关监控指标说明](https://support.huaweicloud.com/intl/zh-cn/usermanual-natgateway/nat_ces_0002.html)](tag:hk)[《NAT网关用户指南》中“NAT网关监控指标说明”章节](tag:ax) 云专线支持的维度请参见：[[支持的基础监控指标](https://support.huaweicloud.com/usermanual-dc/dc_04_0802.html)](tag:hc)[[支持的基础监控指标](https://support.huaweicloud.com/intl/zh-cn/usermanual-dc/dc_04_0802.html)](tag:hk)[《云专线用户指南》中“支持的基础监控指标”章节](tag:ax) **约束限制**： 不涉及 **取值范围**： NAT网关和云专线支持的维度。 **默认取值**： 不涉及
    * timestamp  **参数解释**： 查询TopN数据的时间点，UNIX时间戳，单位毫秒，示例：1785837834807。  **约束限制**： 不涉及 **取值范围**： 毫秒级时间戳，范围为0到9999999999999的字符串。 **默认取值**： 不涉及
    * topN  **参数解释**： top排序值。 **约束限制**： 不涉及 **取值范围**： 1到200 **默认取值**： 200
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'namespace' => null,
        'metricName' => null,
        'filterDims' => null,
        'timestamp' => null,
        'topN' => null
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
    * namespace  **参数解释**： 命名空间。 **约束限制**： 不涉及 **取值范围**： - SYS.NAT：NAT网关 - SYS.DCAAS：云专线 **默认取值**： 不涉及
    * metricName  **参数解释**： 资源的监控指标ID。 NAT网关指标ID请参见：[[NAT网关监控指标说明](https://support.huaweicloud.com/usermanual-natgateway/nat_ces_0002.html)](tag:hc)[[NAT网关监控指标说明](https://support.huaweicloud.com/intl/zh-cn/usermanual-natgateway/nat_ces_0002.html)](tag:hk)[《NAT网关用户指南》中“NAT网关监控指标说明”章节](tag:ax)。 云专线的指标ID请参见：[[支持的基础监控指标](https://support.huaweicloud.com/usermanual-dc/dc_04_0802.html)](tag:hc)[[支持的基础监控指标](https://support.huaweicloud.com/intl/zh-cn/usermanual-dc/dc_04_0802.html)](tag:hk)[《云专线用户指南》中“支持的基础监控指标”章节](tag:ax)。 **约束限制**： 不涉及 **取值范围**： NAT网关与云专线支持的指标ID。 **默认取值**： 不涉及
    * filterDims  **参数解释**： 资源所属维度，多维度逗号分隔，格式为dimName1:dimValue1,dimName2:dimValue2, 如nat_gateway_id:6f3c6f91-4b24-4e1b-b7d1-a94ac1cb011d。 NAT网关支持的维度请参见：[[NAT网关监控指标说明](https://support.huaweicloud.com/usermanual-natgateway/nat_ces_0002.html)](tag:hc)[[NAT网关监控指标说明](https://support.huaweicloud.com/intl/zh-cn/usermanual-natgateway/nat_ces_0002.html)](tag:hk)[《NAT网关用户指南》中“NAT网关监控指标说明”章节](tag:ax) 云专线支持的维度请参见：[[支持的基础监控指标](https://support.huaweicloud.com/usermanual-dc/dc_04_0802.html)](tag:hc)[[支持的基础监控指标](https://support.huaweicloud.com/intl/zh-cn/usermanual-dc/dc_04_0802.html)](tag:hk)[《云专线用户指南》中“支持的基础监控指标”章节](tag:ax) **约束限制**： 不涉及 **取值范围**： NAT网关和云专线支持的维度。 **默认取值**： 不涉及
    * timestamp  **参数解释**： 查询TopN数据的时间点，UNIX时间戳，单位毫秒，示例：1785837834807。  **约束限制**： 不涉及 **取值范围**： 毫秒级时间戳，范围为0到9999999999999的字符串。 **默认取值**： 不涉及
    * topN  **参数解释**： top排序值。 **约束限制**： 不涉及 **取值范围**： 1到200 **默认取值**： 200
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'namespace' => 'namespace',
            'metricName' => 'metric_name',
            'filterDims' => 'filter_dims',
            'timestamp' => 'timestamp',
            'topN' => 'top_n'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * namespace  **参数解释**： 命名空间。 **约束限制**： 不涉及 **取值范围**： - SYS.NAT：NAT网关 - SYS.DCAAS：云专线 **默认取值**： 不涉及
    * metricName  **参数解释**： 资源的监控指标ID。 NAT网关指标ID请参见：[[NAT网关监控指标说明](https://support.huaweicloud.com/usermanual-natgateway/nat_ces_0002.html)](tag:hc)[[NAT网关监控指标说明](https://support.huaweicloud.com/intl/zh-cn/usermanual-natgateway/nat_ces_0002.html)](tag:hk)[《NAT网关用户指南》中“NAT网关监控指标说明”章节](tag:ax)。 云专线的指标ID请参见：[[支持的基础监控指标](https://support.huaweicloud.com/usermanual-dc/dc_04_0802.html)](tag:hc)[[支持的基础监控指标](https://support.huaweicloud.com/intl/zh-cn/usermanual-dc/dc_04_0802.html)](tag:hk)[《云专线用户指南》中“支持的基础监控指标”章节](tag:ax)。 **约束限制**： 不涉及 **取值范围**： NAT网关与云专线支持的指标ID。 **默认取值**： 不涉及
    * filterDims  **参数解释**： 资源所属维度，多维度逗号分隔，格式为dimName1:dimValue1,dimName2:dimValue2, 如nat_gateway_id:6f3c6f91-4b24-4e1b-b7d1-a94ac1cb011d。 NAT网关支持的维度请参见：[[NAT网关监控指标说明](https://support.huaweicloud.com/usermanual-natgateway/nat_ces_0002.html)](tag:hc)[[NAT网关监控指标说明](https://support.huaweicloud.com/intl/zh-cn/usermanual-natgateway/nat_ces_0002.html)](tag:hk)[《NAT网关用户指南》中“NAT网关监控指标说明”章节](tag:ax) 云专线支持的维度请参见：[[支持的基础监控指标](https://support.huaweicloud.com/usermanual-dc/dc_04_0802.html)](tag:hc)[[支持的基础监控指标](https://support.huaweicloud.com/intl/zh-cn/usermanual-dc/dc_04_0802.html)](tag:hk)[《云专线用户指南》中“支持的基础监控指标”章节](tag:ax) **约束限制**： 不涉及 **取值范围**： NAT网关和云专线支持的维度。 **默认取值**： 不涉及
    * timestamp  **参数解释**： 查询TopN数据的时间点，UNIX时间戳，单位毫秒，示例：1785837834807。  **约束限制**： 不涉及 **取值范围**： 毫秒级时间戳，范围为0到9999999999999的字符串。 **默认取值**： 不涉及
    * topN  **参数解释**： top排序值。 **约束限制**： 不涉及 **取值范围**： 1到200 **默认取值**： 200
    *
    * @var string[]
    */
    protected static $setters = [
            'namespace' => 'setNamespace',
            'metricName' => 'setMetricName',
            'filterDims' => 'setFilterDims',
            'timestamp' => 'setTimestamp',
            'topN' => 'setTopN'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * namespace  **参数解释**： 命名空间。 **约束限制**： 不涉及 **取值范围**： - SYS.NAT：NAT网关 - SYS.DCAAS：云专线 **默认取值**： 不涉及
    * metricName  **参数解释**： 资源的监控指标ID。 NAT网关指标ID请参见：[[NAT网关监控指标说明](https://support.huaweicloud.com/usermanual-natgateway/nat_ces_0002.html)](tag:hc)[[NAT网关监控指标说明](https://support.huaweicloud.com/intl/zh-cn/usermanual-natgateway/nat_ces_0002.html)](tag:hk)[《NAT网关用户指南》中“NAT网关监控指标说明”章节](tag:ax)。 云专线的指标ID请参见：[[支持的基础监控指标](https://support.huaweicloud.com/usermanual-dc/dc_04_0802.html)](tag:hc)[[支持的基础监控指标](https://support.huaweicloud.com/intl/zh-cn/usermanual-dc/dc_04_0802.html)](tag:hk)[《云专线用户指南》中“支持的基础监控指标”章节](tag:ax)。 **约束限制**： 不涉及 **取值范围**： NAT网关与云专线支持的指标ID。 **默认取值**： 不涉及
    * filterDims  **参数解释**： 资源所属维度，多维度逗号分隔，格式为dimName1:dimValue1,dimName2:dimValue2, 如nat_gateway_id:6f3c6f91-4b24-4e1b-b7d1-a94ac1cb011d。 NAT网关支持的维度请参见：[[NAT网关监控指标说明](https://support.huaweicloud.com/usermanual-natgateway/nat_ces_0002.html)](tag:hc)[[NAT网关监控指标说明](https://support.huaweicloud.com/intl/zh-cn/usermanual-natgateway/nat_ces_0002.html)](tag:hk)[《NAT网关用户指南》中“NAT网关监控指标说明”章节](tag:ax) 云专线支持的维度请参见：[[支持的基础监控指标](https://support.huaweicloud.com/usermanual-dc/dc_04_0802.html)](tag:hc)[[支持的基础监控指标](https://support.huaweicloud.com/intl/zh-cn/usermanual-dc/dc_04_0802.html)](tag:hk)[《云专线用户指南》中“支持的基础监控指标”章节](tag:ax) **约束限制**： 不涉及 **取值范围**： NAT网关和云专线支持的维度。 **默认取值**： 不涉及
    * timestamp  **参数解释**： 查询TopN数据的时间点，UNIX时间戳，单位毫秒，示例：1785837834807。  **约束限制**： 不涉及 **取值范围**： 毫秒级时间戳，范围为0到9999999999999的字符串。 **默认取值**： 不涉及
    * topN  **参数解释**： top排序值。 **约束限制**： 不涉及 **取值范围**： 1到200 **默认取值**： 200
    *
    * @var string[]
    */
    protected static $getters = [
            'namespace' => 'getNamespace',
            'metricName' => 'getMetricName',
            'filterDims' => 'getFilterDims',
            'timestamp' => 'getTimestamp',
            'topN' => 'getTopN'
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
    const MODEL_NAMESPACE_SYS_NAT = 'SYS.NAT';
    const MODEL_NAMESPACE_SYS_DCAAS = 'SYS.DCAAS';
    

    /**
    * Gets allowable values of the enum
    *
    * @return string[]
    */
    public function getNamespaceAllowableValues()
    {
        return [
            self::MODEL_NAMESPACE_SYS_NAT,
            self::MODEL_NAMESPACE_SYS_DCAAS,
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
        $this->container['metricName'] = isset($data['metricName']) ? $data['metricName'] : null;
        $this->container['filterDims'] = isset($data['filterDims']) ? $data['filterDims'] : null;
        $this->container['timestamp'] = isset($data['timestamp']) ? $data['timestamp'] : null;
        $this->container['topN'] = isset($data['topN']) ? $data['topN'] : null;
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
            $allowedValues = $this->getNamespaceAllowableValues();
                if (!is_null($this->container['namespace']) && !in_array($this->container['namespace'], $allowedValues, true)) {
                $invalidProperties[] = sprintf(
                "invalid value for 'namespace', must be one of '%s'",
                implode("', '", $allowedValues)
                );
            }

            if ((mb_strlen($this->container['namespace']) > 32)) {
                $invalidProperties[] = "invalid value for 'namespace', the character length must be smaller than or equal to 32.";
            }
            if ((mb_strlen($this->container['namespace']) < 3)) {
                $invalidProperties[] = "invalid value for 'namespace', the character length must be bigger than or equal to 3.";
            }
        if ($this->container['metricName'] === null) {
            $invalidProperties[] = "'metricName' can't be null";
        }
            if ((mb_strlen($this->container['metricName']) > 64)) {
                $invalidProperties[] = "invalid value for 'metricName', the character length must be smaller than or equal to 64.";
            }
            if ((mb_strlen($this->container['metricName']) < 1)) {
                $invalidProperties[] = "invalid value for 'metricName', the character length must be bigger than or equal to 1.";
            }
            if (!preg_match("/^([A-Za-z]){1}([0-9A-Za-z]|_|-)*$/", $this->container['metricName'])) {
                $invalidProperties[] = "invalid value for 'metricName', must be conform to the pattern /^([A-Za-z]){1}([0-9A-Za-z]|_|-)*$/.";
            }
        if ($this->container['filterDims'] === null) {
            $invalidProperties[] = "'filterDims' can't be null";
        }
            if ((mb_strlen($this->container['filterDims']) > 1280)) {
                $invalidProperties[] = "invalid value for 'filterDims', the character length must be smaller than or equal to 1280.";
            }
            if ((mb_strlen($this->container['filterDims']) < 1)) {
                $invalidProperties[] = "invalid value for 'filterDims', the character length must be bigger than or equal to 1.";
            }
            if (!preg_match("/^([a-zA-Z]){1}([a-zA-Z0-9_-])*\\:([a-zA-Z0-9\/#\\(\\)]){1}([a-zA-Z0-9_]|-|\/|#|\\(|\\))*(,([a-zA-Z]){1}([a-zA-Z0-9_-])*\\:([a-zA-Z0-9\/#\\(\\)]){1}([a-zA-Z0-9_]|-|\/|#|\\(|\\))*){0,3}$/", $this->container['filterDims'])) {
                $invalidProperties[] = "invalid value for 'filterDims', must be conform to the pattern /^([a-zA-Z]){1}([a-zA-Z0-9_-])*\\:([a-zA-Z0-9\/#\\(\\)]){1}([a-zA-Z0-9_]|-|\/|#|\\(|\\))*(,([a-zA-Z]){1}([a-zA-Z0-9_-])*\\:([a-zA-Z0-9\/#\\(\\)]){1}([a-zA-Z0-9_]|-|\/|#|\\(|\\))*){0,3}$/.";
            }
        if ($this->container['timestamp'] === null) {
            $invalidProperties[] = "'timestamp' can't be null";
        }
            if ((mb_strlen($this->container['timestamp']) > 13)) {
                $invalidProperties[] = "invalid value for 'timestamp', the character length must be smaller than or equal to 13.";
            }
            if ((mb_strlen($this->container['timestamp']) < 1)) {
                $invalidProperties[] = "invalid value for 'timestamp', the character length must be bigger than or equal to 1.";
            }
            if (!preg_match("/^([0-9]|[1-9]([0-9]+))$/", $this->container['timestamp'])) {
                $invalidProperties[] = "invalid value for 'timestamp', must be conform to the pattern /^([0-9]|[1-9]([0-9]+))$/.";
            }
            if (!is_null($this->container['topN']) && ($this->container['topN'] > 200)) {
                $invalidProperties[] = "invalid value for 'topN', must be smaller than or equal to 200.";
            }
            if (!is_null($this->container['topN']) && ($this->container['topN'] < 1)) {
                $invalidProperties[] = "invalid value for 'topN', must be bigger than or equal to 1.";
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
    *  **参数解释**： 命名空间。 **约束限制**： 不涉及 **取值范围**： - SYS.NAT：NAT网关 - SYS.DCAAS：云专线 **默认取值**： 不涉及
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
    * @param string $namespace **参数解释**： 命名空间。 **约束限制**： 不涉及 **取值范围**： - SYS.NAT：NAT网关 - SYS.DCAAS：云专线 **默认取值**： 不涉及
    *
    * @return $this
    */
    public function setNamespace($namespace)
    {
        $this->container['namespace'] = $namespace;
        return $this;
    }

    /**
    * Gets metricName
    *  **参数解释**： 资源的监控指标ID。 NAT网关指标ID请参见：[[NAT网关监控指标说明](https://support.huaweicloud.com/usermanual-natgateway/nat_ces_0002.html)](tag:hc)[[NAT网关监控指标说明](https://support.huaweicloud.com/intl/zh-cn/usermanual-natgateway/nat_ces_0002.html)](tag:hk)[《NAT网关用户指南》中“NAT网关监控指标说明”章节](tag:ax)。 云专线的指标ID请参见：[[支持的基础监控指标](https://support.huaweicloud.com/usermanual-dc/dc_04_0802.html)](tag:hc)[[支持的基础监控指标](https://support.huaweicloud.com/intl/zh-cn/usermanual-dc/dc_04_0802.html)](tag:hk)[《云专线用户指南》中“支持的基础监控指标”章节](tag:ax)。 **约束限制**： 不涉及 **取值范围**： NAT网关与云专线支持的指标ID。 **默认取值**： 不涉及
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
    * @param string $metricName **参数解释**： 资源的监控指标ID。 NAT网关指标ID请参见：[[NAT网关监控指标说明](https://support.huaweicloud.com/usermanual-natgateway/nat_ces_0002.html)](tag:hc)[[NAT网关监控指标说明](https://support.huaweicloud.com/intl/zh-cn/usermanual-natgateway/nat_ces_0002.html)](tag:hk)[《NAT网关用户指南》中“NAT网关监控指标说明”章节](tag:ax)。 云专线的指标ID请参见：[[支持的基础监控指标](https://support.huaweicloud.com/usermanual-dc/dc_04_0802.html)](tag:hc)[[支持的基础监控指标](https://support.huaweicloud.com/intl/zh-cn/usermanual-dc/dc_04_0802.html)](tag:hk)[《云专线用户指南》中“支持的基础监控指标”章节](tag:ax)。 **约束限制**： 不涉及 **取值范围**： NAT网关与云专线支持的指标ID。 **默认取值**： 不涉及
    *
    * @return $this
    */
    public function setMetricName($metricName)
    {
        $this->container['metricName'] = $metricName;
        return $this;
    }

    /**
    * Gets filterDims
    *  **参数解释**： 资源所属维度，多维度逗号分隔，格式为dimName1:dimValue1,dimName2:dimValue2, 如nat_gateway_id:6f3c6f91-4b24-4e1b-b7d1-a94ac1cb011d。 NAT网关支持的维度请参见：[[NAT网关监控指标说明](https://support.huaweicloud.com/usermanual-natgateway/nat_ces_0002.html)](tag:hc)[[NAT网关监控指标说明](https://support.huaweicloud.com/intl/zh-cn/usermanual-natgateway/nat_ces_0002.html)](tag:hk)[《NAT网关用户指南》中“NAT网关监控指标说明”章节](tag:ax) 云专线支持的维度请参见：[[支持的基础监控指标](https://support.huaweicloud.com/usermanual-dc/dc_04_0802.html)](tag:hc)[[支持的基础监控指标](https://support.huaweicloud.com/intl/zh-cn/usermanual-dc/dc_04_0802.html)](tag:hk)[《云专线用户指南》中“支持的基础监控指标”章节](tag:ax) **约束限制**： 不涉及 **取值范围**： NAT网关和云专线支持的维度。 **默认取值**： 不涉及
    *
    * @return string
    */
    public function getFilterDims()
    {
        return $this->container['filterDims'];
    }

    /**
    * Sets filterDims
    *
    * @param string $filterDims **参数解释**： 资源所属维度，多维度逗号分隔，格式为dimName1:dimValue1,dimName2:dimValue2, 如nat_gateway_id:6f3c6f91-4b24-4e1b-b7d1-a94ac1cb011d。 NAT网关支持的维度请参见：[[NAT网关监控指标说明](https://support.huaweicloud.com/usermanual-natgateway/nat_ces_0002.html)](tag:hc)[[NAT网关监控指标说明](https://support.huaweicloud.com/intl/zh-cn/usermanual-natgateway/nat_ces_0002.html)](tag:hk)[《NAT网关用户指南》中“NAT网关监控指标说明”章节](tag:ax) 云专线支持的维度请参见：[[支持的基础监控指标](https://support.huaweicloud.com/usermanual-dc/dc_04_0802.html)](tag:hc)[[支持的基础监控指标](https://support.huaweicloud.com/intl/zh-cn/usermanual-dc/dc_04_0802.html)](tag:hk)[《云专线用户指南》中“支持的基础监控指标”章节](tag:ax) **约束限制**： 不涉及 **取值范围**： NAT网关和云专线支持的维度。 **默认取值**： 不涉及
    *
    * @return $this
    */
    public function setFilterDims($filterDims)
    {
        $this->container['filterDims'] = $filterDims;
        return $this;
    }

    /**
    * Gets timestamp
    *  **参数解释**： 查询TopN数据的时间点，UNIX时间戳，单位毫秒，示例：1785837834807。  **约束限制**： 不涉及 **取值范围**： 毫秒级时间戳，范围为0到9999999999999的字符串。 **默认取值**： 不涉及
    *
    * @return string
    */
    public function getTimestamp()
    {
        return $this->container['timestamp'];
    }

    /**
    * Sets timestamp
    *
    * @param string $timestamp **参数解释**： 查询TopN数据的时间点，UNIX时间戳，单位毫秒，示例：1785837834807。  **约束限制**： 不涉及 **取值范围**： 毫秒级时间戳，范围为0到9999999999999的字符串。 **默认取值**： 不涉及
    *
    * @return $this
    */
    public function setTimestamp($timestamp)
    {
        $this->container['timestamp'] = $timestamp;
        return $this;
    }

    /**
    * Gets topN
    *  **参数解释**： top排序值。 **约束限制**： 不涉及 **取值范围**： 1到200 **默认取值**： 200
    *
    * @return int|null
    */
    public function getTopN()
    {
        return $this->container['topN'];
    }

    /**
    * Sets topN
    *
    * @param int|null $topN **参数解释**： top排序值。 **约束限制**： 不涉及 **取值范围**： 1到200 **默认取值**： 200
    *
    * @return $this
    */
    public function setTopN($topN)
    {
        $this->container['topN'] = $topN;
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

