<?php

namespace HuaweiCloud\SDK\ModelArts\V1\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class AdvancedConfigResponse implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'AdvancedConfigResponse';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * deployTimeoutMinutes  **参数解释：** 部署超时时间。
    * upgradeConfig  upgradeConfig
    * serviceSecret  serviceSecret
    * dynamicRoutingEnable  **参数解释：** 智能路由开关。 **取值范围：** - TRUE：开启智能路由。 - FALSE：不开启智能路由。
    * strategy  **参数解释：** 智能路由策略。 **取值范围：** - ROUND_ROBIN：轮询。 - ORIGIN_IP_HASH：源IP哈希。 - MIN_CONN：最小连接数。 - MIN_FIRST_TOKEN_TIME：最小首token时延。 - COMPOSITE：综合负载。 - SLO_BASED：SLO优先级。
    * metricApiScheme  **参数解释：** 指标接口服务请求协议。 **取值范围：** - HTTP：HTTP协议。 - HTTPS：HTTPS协议。
    * metricApiPort  **参数解释：** 指标接口端口号。 **取值范围：** [1, 65535]。
    * metricApiPath  **参数解释：** 指标接口path。 **取值范围：** 默认值metrics。
    * emsEnable  **参数解释：** 是否开启EMS加速。 **取值范围：** - TRUE：开启EMS加速。 - FALSE：不开启EMS加速。
    * customMetricsPath  **参数解释：** 自定义监控采集指标地址。
    * mooncakeEnable  **参数解释：** Mooncake缓存开关。 **约束限制：** 不涉及。 **取值范围：** - true：开启Mooncake缓存开关。 - false：关闭Mooncake缓存开关。 **默认取值：** false
    * port  **参数解释：** 容器端口号。 **取值范围：** [1, 65535]。
    * protocol  **参数解释：** 服务请求协议。当选择WSS与WS时，服务接口会升级为WebSocket。开启WebSocket时，不支持同时设置“服务流量限制”。 **取值范围：** - HTTP：HTTP协议。 - HTTPS：HTTPS协议。 - WSS：WebSocket Secure协议。 - WS：WebSocket协议。 - [TCP：传输控制协议。](tag:hws,hws_hk) - [NA：不使用任何协议。](tag:hws,hws_hk)
    * networkIsolationEnable  **参数解释：** 网络隔离开关。开启后，部署实例之间的网络流量将被隔离，提升安全性。 **约束限制：** - 专属资源池：可传 true 或 false，不传时默认 true。 - 公共资源池：强制 true，传入 false 将返回 400 错误。 **取值范围：** - true：开启网络隔离。 - false：关闭网络隔离。 **默认取值：** true
    * ports  **参数解释：** 额外端口列表。除主端口（port 字段）外的其他监听端口。 **约束限制：** - 专属资源池：最多配置 10 个额外端口，端口号不能与主端口重复。 - 公共资源池：不支持额外端口，传入非空值将返回 400 错误。 **默认取值：** 不涉及（为空表示无额外端口）。
    * internalAccess  internalAccess
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'deployTimeoutMinutes' => 'int',
            'upgradeConfig' => '\HuaweiCloud\SDK\ModelArts\V1\Model\UpgradeConfigResponse',
            'serviceSecret' => '\HuaweiCloud\SDK\ModelArts\V1\Model\ServiceSecretResponse',
            'dynamicRoutingEnable' => 'bool',
            'strategy' => 'string',
            'metricApiScheme' => 'string',
            'metricApiPort' => 'string',
            'metricApiPath' => 'string',
            'emsEnable' => 'bool',
            'customMetricsPath' => 'string',
            'mooncakeEnable' => 'bool',
            'port' => 'int',
            'protocol' => 'string',
            'networkIsolationEnable' => 'bool',
            'ports' => '\HuaweiCloud\SDK\ModelArts\V1\Model\PortConfig[]',
            'internalAccess' => '\HuaweiCloud\SDK\ModelArts\V1\Model\InternalAccess'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * deployTimeoutMinutes  **参数解释：** 部署超时时间。
    * upgradeConfig  upgradeConfig
    * serviceSecret  serviceSecret
    * dynamicRoutingEnable  **参数解释：** 智能路由开关。 **取值范围：** - TRUE：开启智能路由。 - FALSE：不开启智能路由。
    * strategy  **参数解释：** 智能路由策略。 **取值范围：** - ROUND_ROBIN：轮询。 - ORIGIN_IP_HASH：源IP哈希。 - MIN_CONN：最小连接数。 - MIN_FIRST_TOKEN_TIME：最小首token时延。 - COMPOSITE：综合负载。 - SLO_BASED：SLO优先级。
    * metricApiScheme  **参数解释：** 指标接口服务请求协议。 **取值范围：** - HTTP：HTTP协议。 - HTTPS：HTTPS协议。
    * metricApiPort  **参数解释：** 指标接口端口号。 **取值范围：** [1, 65535]。
    * metricApiPath  **参数解释：** 指标接口path。 **取值范围：** 默认值metrics。
    * emsEnable  **参数解释：** 是否开启EMS加速。 **取值范围：** - TRUE：开启EMS加速。 - FALSE：不开启EMS加速。
    * customMetricsPath  **参数解释：** 自定义监控采集指标地址。
    * mooncakeEnable  **参数解释：** Mooncake缓存开关。 **约束限制：** 不涉及。 **取值范围：** - true：开启Mooncake缓存开关。 - false：关闭Mooncake缓存开关。 **默认取值：** false
    * port  **参数解释：** 容器端口号。 **取值范围：** [1, 65535]。
    * protocol  **参数解释：** 服务请求协议。当选择WSS与WS时，服务接口会升级为WebSocket。开启WebSocket时，不支持同时设置“服务流量限制”。 **取值范围：** - HTTP：HTTP协议。 - HTTPS：HTTPS协议。 - WSS：WebSocket Secure协议。 - WS：WebSocket协议。 - [TCP：传输控制协议。](tag:hws,hws_hk) - [NA：不使用任何协议。](tag:hws,hws_hk)
    * networkIsolationEnable  **参数解释：** 网络隔离开关。开启后，部署实例之间的网络流量将被隔离，提升安全性。 **约束限制：** - 专属资源池：可传 true 或 false，不传时默认 true。 - 公共资源池：强制 true，传入 false 将返回 400 错误。 **取值范围：** - true：开启网络隔离。 - false：关闭网络隔离。 **默认取值：** true
    * ports  **参数解释：** 额外端口列表。除主端口（port 字段）外的其他监听端口。 **约束限制：** - 专属资源池：最多配置 10 个额外端口，端口号不能与主端口重复。 - 公共资源池：不支持额外端口，传入非空值将返回 400 错误。 **默认取值：** 不涉及（为空表示无额外端口）。
    * internalAccess  internalAccess
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'deployTimeoutMinutes' => 'int32',
        'upgradeConfig' => null,
        'serviceSecret' => null,
        'dynamicRoutingEnable' => null,
        'strategy' => null,
        'metricApiScheme' => null,
        'metricApiPort' => null,
        'metricApiPath' => null,
        'emsEnable' => null,
        'customMetricsPath' => null,
        'mooncakeEnable' => null,
        'port' => 'int32',
        'protocol' => null,
        'networkIsolationEnable' => null,
        'ports' => null,
        'internalAccess' => null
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
    * deployTimeoutMinutes  **参数解释：** 部署超时时间。
    * upgradeConfig  upgradeConfig
    * serviceSecret  serviceSecret
    * dynamicRoutingEnable  **参数解释：** 智能路由开关。 **取值范围：** - TRUE：开启智能路由。 - FALSE：不开启智能路由。
    * strategy  **参数解释：** 智能路由策略。 **取值范围：** - ROUND_ROBIN：轮询。 - ORIGIN_IP_HASH：源IP哈希。 - MIN_CONN：最小连接数。 - MIN_FIRST_TOKEN_TIME：最小首token时延。 - COMPOSITE：综合负载。 - SLO_BASED：SLO优先级。
    * metricApiScheme  **参数解释：** 指标接口服务请求协议。 **取值范围：** - HTTP：HTTP协议。 - HTTPS：HTTPS协议。
    * metricApiPort  **参数解释：** 指标接口端口号。 **取值范围：** [1, 65535]。
    * metricApiPath  **参数解释：** 指标接口path。 **取值范围：** 默认值metrics。
    * emsEnable  **参数解释：** 是否开启EMS加速。 **取值范围：** - TRUE：开启EMS加速。 - FALSE：不开启EMS加速。
    * customMetricsPath  **参数解释：** 自定义监控采集指标地址。
    * mooncakeEnable  **参数解释：** Mooncake缓存开关。 **约束限制：** 不涉及。 **取值范围：** - true：开启Mooncake缓存开关。 - false：关闭Mooncake缓存开关。 **默认取值：** false
    * port  **参数解释：** 容器端口号。 **取值范围：** [1, 65535]。
    * protocol  **参数解释：** 服务请求协议。当选择WSS与WS时，服务接口会升级为WebSocket。开启WebSocket时，不支持同时设置“服务流量限制”。 **取值范围：** - HTTP：HTTP协议。 - HTTPS：HTTPS协议。 - WSS：WebSocket Secure协议。 - WS：WebSocket协议。 - [TCP：传输控制协议。](tag:hws,hws_hk) - [NA：不使用任何协议。](tag:hws,hws_hk)
    * networkIsolationEnable  **参数解释：** 网络隔离开关。开启后，部署实例之间的网络流量将被隔离，提升安全性。 **约束限制：** - 专属资源池：可传 true 或 false，不传时默认 true。 - 公共资源池：强制 true，传入 false 将返回 400 错误。 **取值范围：** - true：开启网络隔离。 - false：关闭网络隔离。 **默认取值：** true
    * ports  **参数解释：** 额外端口列表。除主端口（port 字段）外的其他监听端口。 **约束限制：** - 专属资源池：最多配置 10 个额外端口，端口号不能与主端口重复。 - 公共资源池：不支持额外端口，传入非空值将返回 400 错误。 **默认取值：** 不涉及（为空表示无额外端口）。
    * internalAccess  internalAccess
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'deployTimeoutMinutes' => 'deploy_timeout_minutes',
            'upgradeConfig' => 'upgrade_config',
            'serviceSecret' => 'service_secret',
            'dynamicRoutingEnable' => 'dynamic_routing_enable',
            'strategy' => 'strategy',
            'metricApiScheme' => 'metric_api_scheme',
            'metricApiPort' => 'metric_api_port',
            'metricApiPath' => 'metric_api_path',
            'emsEnable' => 'ems_enable',
            'customMetricsPath' => 'custom_metrics_path',
            'mooncakeEnable' => 'mooncake_enable',
            'port' => 'port',
            'protocol' => 'protocol',
            'networkIsolationEnable' => 'network_isolation_enable',
            'ports' => 'ports',
            'internalAccess' => 'internal_access'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * deployTimeoutMinutes  **参数解释：** 部署超时时间。
    * upgradeConfig  upgradeConfig
    * serviceSecret  serviceSecret
    * dynamicRoutingEnable  **参数解释：** 智能路由开关。 **取值范围：** - TRUE：开启智能路由。 - FALSE：不开启智能路由。
    * strategy  **参数解释：** 智能路由策略。 **取值范围：** - ROUND_ROBIN：轮询。 - ORIGIN_IP_HASH：源IP哈希。 - MIN_CONN：最小连接数。 - MIN_FIRST_TOKEN_TIME：最小首token时延。 - COMPOSITE：综合负载。 - SLO_BASED：SLO优先级。
    * metricApiScheme  **参数解释：** 指标接口服务请求协议。 **取值范围：** - HTTP：HTTP协议。 - HTTPS：HTTPS协议。
    * metricApiPort  **参数解释：** 指标接口端口号。 **取值范围：** [1, 65535]。
    * metricApiPath  **参数解释：** 指标接口path。 **取值范围：** 默认值metrics。
    * emsEnable  **参数解释：** 是否开启EMS加速。 **取值范围：** - TRUE：开启EMS加速。 - FALSE：不开启EMS加速。
    * customMetricsPath  **参数解释：** 自定义监控采集指标地址。
    * mooncakeEnable  **参数解释：** Mooncake缓存开关。 **约束限制：** 不涉及。 **取值范围：** - true：开启Mooncake缓存开关。 - false：关闭Mooncake缓存开关。 **默认取值：** false
    * port  **参数解释：** 容器端口号。 **取值范围：** [1, 65535]。
    * protocol  **参数解释：** 服务请求协议。当选择WSS与WS时，服务接口会升级为WebSocket。开启WebSocket时，不支持同时设置“服务流量限制”。 **取值范围：** - HTTP：HTTP协议。 - HTTPS：HTTPS协议。 - WSS：WebSocket Secure协议。 - WS：WebSocket协议。 - [TCP：传输控制协议。](tag:hws,hws_hk) - [NA：不使用任何协议。](tag:hws,hws_hk)
    * networkIsolationEnable  **参数解释：** 网络隔离开关。开启后，部署实例之间的网络流量将被隔离，提升安全性。 **约束限制：** - 专属资源池：可传 true 或 false，不传时默认 true。 - 公共资源池：强制 true，传入 false 将返回 400 错误。 **取值范围：** - true：开启网络隔离。 - false：关闭网络隔离。 **默认取值：** true
    * ports  **参数解释：** 额外端口列表。除主端口（port 字段）外的其他监听端口。 **约束限制：** - 专属资源池：最多配置 10 个额外端口，端口号不能与主端口重复。 - 公共资源池：不支持额外端口，传入非空值将返回 400 错误。 **默认取值：** 不涉及（为空表示无额外端口）。
    * internalAccess  internalAccess
    *
    * @var string[]
    */
    protected static $setters = [
            'deployTimeoutMinutes' => 'setDeployTimeoutMinutes',
            'upgradeConfig' => 'setUpgradeConfig',
            'serviceSecret' => 'setServiceSecret',
            'dynamicRoutingEnable' => 'setDynamicRoutingEnable',
            'strategy' => 'setStrategy',
            'metricApiScheme' => 'setMetricApiScheme',
            'metricApiPort' => 'setMetricApiPort',
            'metricApiPath' => 'setMetricApiPath',
            'emsEnable' => 'setEmsEnable',
            'customMetricsPath' => 'setCustomMetricsPath',
            'mooncakeEnable' => 'setMooncakeEnable',
            'port' => 'setPort',
            'protocol' => 'setProtocol',
            'networkIsolationEnable' => 'setNetworkIsolationEnable',
            'ports' => 'setPorts',
            'internalAccess' => 'setInternalAccess'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * deployTimeoutMinutes  **参数解释：** 部署超时时间。
    * upgradeConfig  upgradeConfig
    * serviceSecret  serviceSecret
    * dynamicRoutingEnable  **参数解释：** 智能路由开关。 **取值范围：** - TRUE：开启智能路由。 - FALSE：不开启智能路由。
    * strategy  **参数解释：** 智能路由策略。 **取值范围：** - ROUND_ROBIN：轮询。 - ORIGIN_IP_HASH：源IP哈希。 - MIN_CONN：最小连接数。 - MIN_FIRST_TOKEN_TIME：最小首token时延。 - COMPOSITE：综合负载。 - SLO_BASED：SLO优先级。
    * metricApiScheme  **参数解释：** 指标接口服务请求协议。 **取值范围：** - HTTP：HTTP协议。 - HTTPS：HTTPS协议。
    * metricApiPort  **参数解释：** 指标接口端口号。 **取值范围：** [1, 65535]。
    * metricApiPath  **参数解释：** 指标接口path。 **取值范围：** 默认值metrics。
    * emsEnable  **参数解释：** 是否开启EMS加速。 **取值范围：** - TRUE：开启EMS加速。 - FALSE：不开启EMS加速。
    * customMetricsPath  **参数解释：** 自定义监控采集指标地址。
    * mooncakeEnable  **参数解释：** Mooncake缓存开关。 **约束限制：** 不涉及。 **取值范围：** - true：开启Mooncake缓存开关。 - false：关闭Mooncake缓存开关。 **默认取值：** false
    * port  **参数解释：** 容器端口号。 **取值范围：** [1, 65535]。
    * protocol  **参数解释：** 服务请求协议。当选择WSS与WS时，服务接口会升级为WebSocket。开启WebSocket时，不支持同时设置“服务流量限制”。 **取值范围：** - HTTP：HTTP协议。 - HTTPS：HTTPS协议。 - WSS：WebSocket Secure协议。 - WS：WebSocket协议。 - [TCP：传输控制协议。](tag:hws,hws_hk) - [NA：不使用任何协议。](tag:hws,hws_hk)
    * networkIsolationEnable  **参数解释：** 网络隔离开关。开启后，部署实例之间的网络流量将被隔离，提升安全性。 **约束限制：** - 专属资源池：可传 true 或 false，不传时默认 true。 - 公共资源池：强制 true，传入 false 将返回 400 错误。 **取值范围：** - true：开启网络隔离。 - false：关闭网络隔离。 **默认取值：** true
    * ports  **参数解释：** 额外端口列表。除主端口（port 字段）外的其他监听端口。 **约束限制：** - 专属资源池：最多配置 10 个额外端口，端口号不能与主端口重复。 - 公共资源池：不支持额外端口，传入非空值将返回 400 错误。 **默认取值：** 不涉及（为空表示无额外端口）。
    * internalAccess  internalAccess
    *
    * @var string[]
    */
    protected static $getters = [
            'deployTimeoutMinutes' => 'getDeployTimeoutMinutes',
            'upgradeConfig' => 'getUpgradeConfig',
            'serviceSecret' => 'getServiceSecret',
            'dynamicRoutingEnable' => 'getDynamicRoutingEnable',
            'strategy' => 'getStrategy',
            'metricApiScheme' => 'getMetricApiScheme',
            'metricApiPort' => 'getMetricApiPort',
            'metricApiPath' => 'getMetricApiPath',
            'emsEnable' => 'getEmsEnable',
            'customMetricsPath' => 'getCustomMetricsPath',
            'mooncakeEnable' => 'getMooncakeEnable',
            'port' => 'getPort',
            'protocol' => 'getProtocol',
            'networkIsolationEnable' => 'getNetworkIsolationEnable',
            'ports' => 'getPorts',
            'internalAccess' => 'getInternalAccess'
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
        $this->container['deployTimeoutMinutes'] = isset($data['deployTimeoutMinutes']) ? $data['deployTimeoutMinutes'] : null;
        $this->container['upgradeConfig'] = isset($data['upgradeConfig']) ? $data['upgradeConfig'] : null;
        $this->container['serviceSecret'] = isset($data['serviceSecret']) ? $data['serviceSecret'] : null;
        $this->container['dynamicRoutingEnable'] = isset($data['dynamicRoutingEnable']) ? $data['dynamicRoutingEnable'] : null;
        $this->container['strategy'] = isset($data['strategy']) ? $data['strategy'] : null;
        $this->container['metricApiScheme'] = isset($data['metricApiScheme']) ? $data['metricApiScheme'] : null;
        $this->container['metricApiPort'] = isset($data['metricApiPort']) ? $data['metricApiPort'] : null;
        $this->container['metricApiPath'] = isset($data['metricApiPath']) ? $data['metricApiPath'] : null;
        $this->container['emsEnable'] = isset($data['emsEnable']) ? $data['emsEnable'] : null;
        $this->container['customMetricsPath'] = isset($data['customMetricsPath']) ? $data['customMetricsPath'] : null;
        $this->container['mooncakeEnable'] = isset($data['mooncakeEnable']) ? $data['mooncakeEnable'] : null;
        $this->container['port'] = isset($data['port']) ? $data['port'] : null;
        $this->container['protocol'] = isset($data['protocol']) ? $data['protocol'] : null;
        $this->container['networkIsolationEnable'] = isset($data['networkIsolationEnable']) ? $data['networkIsolationEnable'] : null;
        $this->container['ports'] = isset($data['ports']) ? $data['ports'] : null;
        $this->container['internalAccess'] = isset($data['internalAccess']) ? $data['internalAccess'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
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
    * Gets deployTimeoutMinutes
    *  **参数解释：** 部署超时时间。
    *
    * @return int|null
    */
    public function getDeployTimeoutMinutes()
    {
        return $this->container['deployTimeoutMinutes'];
    }

    /**
    * Sets deployTimeoutMinutes
    *
    * @param int|null $deployTimeoutMinutes **参数解释：** 部署超时时间。
    *
    * @return $this
    */
    public function setDeployTimeoutMinutes($deployTimeoutMinutes)
    {
        $this->container['deployTimeoutMinutes'] = $deployTimeoutMinutes;
        return $this;
    }

    /**
    * Gets upgradeConfig
    *  upgradeConfig
    *
    * @return \HuaweiCloud\SDK\ModelArts\V1\Model\UpgradeConfigResponse|null
    */
    public function getUpgradeConfig()
    {
        return $this->container['upgradeConfig'];
    }

    /**
    * Sets upgradeConfig
    *
    * @param \HuaweiCloud\SDK\ModelArts\V1\Model\UpgradeConfigResponse|null $upgradeConfig upgradeConfig
    *
    * @return $this
    */
    public function setUpgradeConfig($upgradeConfig)
    {
        $this->container['upgradeConfig'] = $upgradeConfig;
        return $this;
    }

    /**
    * Gets serviceSecret
    *  serviceSecret
    *
    * @return \HuaweiCloud\SDK\ModelArts\V1\Model\ServiceSecretResponse|null
    */
    public function getServiceSecret()
    {
        return $this->container['serviceSecret'];
    }

    /**
    * Sets serviceSecret
    *
    * @param \HuaweiCloud\SDK\ModelArts\V1\Model\ServiceSecretResponse|null $serviceSecret serviceSecret
    *
    * @return $this
    */
    public function setServiceSecret($serviceSecret)
    {
        $this->container['serviceSecret'] = $serviceSecret;
        return $this;
    }

    /**
    * Gets dynamicRoutingEnable
    *  **参数解释：** 智能路由开关。 **取值范围：** - TRUE：开启智能路由。 - FALSE：不开启智能路由。
    *
    * @return bool|null
    */
    public function getDynamicRoutingEnable()
    {
        return $this->container['dynamicRoutingEnable'];
    }

    /**
    * Sets dynamicRoutingEnable
    *
    * @param bool|null $dynamicRoutingEnable **参数解释：** 智能路由开关。 **取值范围：** - TRUE：开启智能路由。 - FALSE：不开启智能路由。
    *
    * @return $this
    */
    public function setDynamicRoutingEnable($dynamicRoutingEnable)
    {
        $this->container['dynamicRoutingEnable'] = $dynamicRoutingEnable;
        return $this;
    }

    /**
    * Gets strategy
    *  **参数解释：** 智能路由策略。 **取值范围：** - ROUND_ROBIN：轮询。 - ORIGIN_IP_HASH：源IP哈希。 - MIN_CONN：最小连接数。 - MIN_FIRST_TOKEN_TIME：最小首token时延。 - COMPOSITE：综合负载。 - SLO_BASED：SLO优先级。
    *
    * @return string|null
    */
    public function getStrategy()
    {
        return $this->container['strategy'];
    }

    /**
    * Sets strategy
    *
    * @param string|null $strategy **参数解释：** 智能路由策略。 **取值范围：** - ROUND_ROBIN：轮询。 - ORIGIN_IP_HASH：源IP哈希。 - MIN_CONN：最小连接数。 - MIN_FIRST_TOKEN_TIME：最小首token时延。 - COMPOSITE：综合负载。 - SLO_BASED：SLO优先级。
    *
    * @return $this
    */
    public function setStrategy($strategy)
    {
        $this->container['strategy'] = $strategy;
        return $this;
    }

    /**
    * Gets metricApiScheme
    *  **参数解释：** 指标接口服务请求协议。 **取值范围：** - HTTP：HTTP协议。 - HTTPS：HTTPS协议。
    *
    * @return string|null
    */
    public function getMetricApiScheme()
    {
        return $this->container['metricApiScheme'];
    }

    /**
    * Sets metricApiScheme
    *
    * @param string|null $metricApiScheme **参数解释：** 指标接口服务请求协议。 **取值范围：** - HTTP：HTTP协议。 - HTTPS：HTTPS协议。
    *
    * @return $this
    */
    public function setMetricApiScheme($metricApiScheme)
    {
        $this->container['metricApiScheme'] = $metricApiScheme;
        return $this;
    }

    /**
    * Gets metricApiPort
    *  **参数解释：** 指标接口端口号。 **取值范围：** [1, 65535]。
    *
    * @return string|null
    */
    public function getMetricApiPort()
    {
        return $this->container['metricApiPort'];
    }

    /**
    * Sets metricApiPort
    *
    * @param string|null $metricApiPort **参数解释：** 指标接口端口号。 **取值范围：** [1, 65535]。
    *
    * @return $this
    */
    public function setMetricApiPort($metricApiPort)
    {
        $this->container['metricApiPort'] = $metricApiPort;
        return $this;
    }

    /**
    * Gets metricApiPath
    *  **参数解释：** 指标接口path。 **取值范围：** 默认值metrics。
    *
    * @return string|null
    */
    public function getMetricApiPath()
    {
        return $this->container['metricApiPath'];
    }

    /**
    * Sets metricApiPath
    *
    * @param string|null $metricApiPath **参数解释：** 指标接口path。 **取值范围：** 默认值metrics。
    *
    * @return $this
    */
    public function setMetricApiPath($metricApiPath)
    {
        $this->container['metricApiPath'] = $metricApiPath;
        return $this;
    }

    /**
    * Gets emsEnable
    *  **参数解释：** 是否开启EMS加速。 **取值范围：** - TRUE：开启EMS加速。 - FALSE：不开启EMS加速。
    *
    * @return bool|null
    */
    public function getEmsEnable()
    {
        return $this->container['emsEnable'];
    }

    /**
    * Sets emsEnable
    *
    * @param bool|null $emsEnable **参数解释：** 是否开启EMS加速。 **取值范围：** - TRUE：开启EMS加速。 - FALSE：不开启EMS加速。
    *
    * @return $this
    */
    public function setEmsEnable($emsEnable)
    {
        $this->container['emsEnable'] = $emsEnable;
        return $this;
    }

    /**
    * Gets customMetricsPath
    *  **参数解释：** 自定义监控采集指标地址。
    *
    * @return string|null
    */
    public function getCustomMetricsPath()
    {
        return $this->container['customMetricsPath'];
    }

    /**
    * Sets customMetricsPath
    *
    * @param string|null $customMetricsPath **参数解释：** 自定义监控采集指标地址。
    *
    * @return $this
    */
    public function setCustomMetricsPath($customMetricsPath)
    {
        $this->container['customMetricsPath'] = $customMetricsPath;
        return $this;
    }

    /**
    * Gets mooncakeEnable
    *  **参数解释：** Mooncake缓存开关。 **约束限制：** 不涉及。 **取值范围：** - true：开启Mooncake缓存开关。 - false：关闭Mooncake缓存开关。 **默认取值：** false
    *
    * @return bool|null
    */
    public function getMooncakeEnable()
    {
        return $this->container['mooncakeEnable'];
    }

    /**
    * Sets mooncakeEnable
    *
    * @param bool|null $mooncakeEnable **参数解释：** Mooncake缓存开关。 **约束限制：** 不涉及。 **取值范围：** - true：开启Mooncake缓存开关。 - false：关闭Mooncake缓存开关。 **默认取值：** false
    *
    * @return $this
    */
    public function setMooncakeEnable($mooncakeEnable)
    {
        $this->container['mooncakeEnable'] = $mooncakeEnable;
        return $this;
    }

    /**
    * Gets port
    *  **参数解释：** 容器端口号。 **取值范围：** [1, 65535]。
    *
    * @return int|null
    */
    public function getPort()
    {
        return $this->container['port'];
    }

    /**
    * Sets port
    *
    * @param int|null $port **参数解释：** 容器端口号。 **取值范围：** [1, 65535]。
    *
    * @return $this
    */
    public function setPort($port)
    {
        $this->container['port'] = $port;
        return $this;
    }

    /**
    * Gets protocol
    *  **参数解释：** 服务请求协议。当选择WSS与WS时，服务接口会升级为WebSocket。开启WebSocket时，不支持同时设置“服务流量限制”。 **取值范围：** - HTTP：HTTP协议。 - HTTPS：HTTPS协议。 - WSS：WebSocket Secure协议。 - WS：WebSocket协议。 - [TCP：传输控制协议。](tag:hws,hws_hk) - [NA：不使用任何协议。](tag:hws,hws_hk)
    *
    * @return string|null
    */
    public function getProtocol()
    {
        return $this->container['protocol'];
    }

    /**
    * Sets protocol
    *
    * @param string|null $protocol **参数解释：** 服务请求协议。当选择WSS与WS时，服务接口会升级为WebSocket。开启WebSocket时，不支持同时设置“服务流量限制”。 **取值范围：** - HTTP：HTTP协议。 - HTTPS：HTTPS协议。 - WSS：WebSocket Secure协议。 - WS：WebSocket协议。 - [TCP：传输控制协议。](tag:hws,hws_hk) - [NA：不使用任何协议。](tag:hws,hws_hk)
    *
    * @return $this
    */
    public function setProtocol($protocol)
    {
        $this->container['protocol'] = $protocol;
        return $this;
    }

    /**
    * Gets networkIsolationEnable
    *  **参数解释：** 网络隔离开关。开启后，部署实例之间的网络流量将被隔离，提升安全性。 **约束限制：** - 专属资源池：可传 true 或 false，不传时默认 true。 - 公共资源池：强制 true，传入 false 将返回 400 错误。 **取值范围：** - true：开启网络隔离。 - false：关闭网络隔离。 **默认取值：** true
    *
    * @return bool|null
    */
    public function getNetworkIsolationEnable()
    {
        return $this->container['networkIsolationEnable'];
    }

    /**
    * Sets networkIsolationEnable
    *
    * @param bool|null $networkIsolationEnable **参数解释：** 网络隔离开关。开启后，部署实例之间的网络流量将被隔离，提升安全性。 **约束限制：** - 专属资源池：可传 true 或 false，不传时默认 true。 - 公共资源池：强制 true，传入 false 将返回 400 错误。 **取值范围：** - true：开启网络隔离。 - false：关闭网络隔离。 **默认取值：** true
    *
    * @return $this
    */
    public function setNetworkIsolationEnable($networkIsolationEnable)
    {
        $this->container['networkIsolationEnable'] = $networkIsolationEnable;
        return $this;
    }

    /**
    * Gets ports
    *  **参数解释：** 额外端口列表。除主端口（port 字段）外的其他监听端口。 **约束限制：** - 专属资源池：最多配置 10 个额外端口，端口号不能与主端口重复。 - 公共资源池：不支持额外端口，传入非空值将返回 400 错误。 **默认取值：** 不涉及（为空表示无额外端口）。
    *
    * @return \HuaweiCloud\SDK\ModelArts\V1\Model\PortConfig[]|null
    */
    public function getPorts()
    {
        return $this->container['ports'];
    }

    /**
    * Sets ports
    *
    * @param \HuaweiCloud\SDK\ModelArts\V1\Model\PortConfig[]|null $ports **参数解释：** 额外端口列表。除主端口（port 字段）外的其他监听端口。 **约束限制：** - 专属资源池：最多配置 10 个额外端口，端口号不能与主端口重复。 - 公共资源池：不支持额外端口，传入非空值将返回 400 错误。 **默认取值：** 不涉及（为空表示无额外端口）。
    *
    * @return $this
    */
    public function setPorts($ports)
    {
        $this->container['ports'] = $ports;
        return $this;
    }

    /**
    * Gets internalAccess
    *  internalAccess
    *
    * @return \HuaweiCloud\SDK\ModelArts\V1\Model\InternalAccess|null
    */
    public function getInternalAccess()
    {
        return $this->container['internalAccess'];
    }

    /**
    * Sets internalAccess
    *
    * @param \HuaweiCloud\SDK\ModelArts\V1\Model\InternalAccess|null $internalAccess internalAccess
    *
    * @return $this
    */
    public function setInternalAccess($internalAccess)
    {
        $this->container['internalAccess'] = $internalAccess;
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

