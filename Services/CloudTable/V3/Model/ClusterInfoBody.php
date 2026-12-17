<?php

namespace HuaweiCloud\SDK\CloudTable\V3\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class ClusterInfoBody implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'ClusterInfoBody';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * featureMap  **参数解释**：集群特性开关集合，键为特性名，值为字符串。不同引擎允许的键不同，传入当前引擎不支持的键时请求会被拒绝。 **约束限制**：必选，不能为空对象。按键的必选性与支持的引擎见下表：必选表示创建时必须传；条件必选表示满足条件时必须传；可选表示不传时保持默认或关闭。 enable 开头的键只接受字符串 true 或 false。 **取值范围**：键值对个数 1-100，每个值长度 1-255。只被单个引擎支持的键归入引擎专属配置，被多个引擎共用的键归入通用配置，两者互不重叠。 **默认取值**：不涉及。  通用配置（多个引擎共用）：  | 键 | 必选性 | 支持的引擎 | 作用与取值 | | --- | --- | --- | --- | | flavor_disk_type | 必选 | hbase、doris、starrocks、clickhouse | 磁盘形态。固定取值 evs_type（云存储）；缺失或取其他值时请求会被拒绝 | | enable_broker | 可选 | doris、starrocks | 开启 Broker，用于访问 OBS 冷数据。取值 true、false | | enable_http_auth | 可选 | doris、starrocks | 开启 HTTP 认证。取值 true、false；doris 指 8040 端口 HTTP 认证，版本需在支持清单内，否则实际按 false 生效；starrocks 为通用 HTTP 认证开关 |  引擎专属配置（仅该引擎支持）：  | 引擎 | 键 | 必选性 | 作用与取值 | | --- | --- | --- | --- | | hbase | storage_io_type | 条件必选 | 磁盘 IO 类型。取值 COMMON、HIGH、NORMALHIGH、ULTRAHIGH、EXTREMEHIGH；hbase 引擎创建时必填，缺失时请求会被拒绝；取 COMMON（普通 IO）时 storage_size 由服务端置为上限值 | | hbase | storage_size | 可选 | 单节点存储容量。取值 800-10240，单位 GB；仅磁盘 IO 类型不为 COMMON 时有效，越界时取最小值；COMMON 场景下该字段不生效 | | hbase | thrift_enable | 可选 | 开启 Thrift Server。取值 true、false；安全模式下不允许开启 | | hbase | ssl_enable | 可选 | 开启安全通道，RPC 保护级别由 authentication 提升为 privacy。取值 true、false | | doris | compute_storage_mode | 可选 | 存算模式。取值 local（存算一体）、cloud（存算分离）；须与 datastore.version 匹配，不传时默认为 local；当 datastore.version 为存算分离版本时必须显式传 cloud，缺省按 local 处理会因版本与模式不匹配返回 CloudTable.4223 | | doris | enable_https | 可选 | 开启 HTTPS 访问并下发证书配置。取值 true、false | | clickhouse | ck_deploy_mode | 必选 | 部署模式。dual（双副本高可用）、singleReplica（单副本高可用）；缺失时请求会被拒绝| | clickhouse | ck_keeper_type | 必选 | 元数据组件类型，固定取 zookeeper；缺失时请求会被拒绝 | | clickhouse | ck_enable_ssl | 必选 | 是否开启通道加密。取值 true、false；缺失或非布尔值时请求会被拒绝 |
    * clusterInstanceInfo  **参数解释**：集群各角色节点的配置列表。 **约束限制**：必选，至少 1 个元素；同一引擎下各角色的规格与磁盘需分别给出，节点总数不能超过 300。 **取值范围**：数组元素个数 1-300。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'featureMap' => 'map[string,string]',
            'clusterInstanceInfo' => '\HuaweiCloud\SDK\CloudTable\V3\Model\CreateClusterInstanceBody[]'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * featureMap  **参数解释**：集群特性开关集合，键为特性名，值为字符串。不同引擎允许的键不同，传入当前引擎不支持的键时请求会被拒绝。 **约束限制**：必选，不能为空对象。按键的必选性与支持的引擎见下表：必选表示创建时必须传；条件必选表示满足条件时必须传；可选表示不传时保持默认或关闭。 enable 开头的键只接受字符串 true 或 false。 **取值范围**：键值对个数 1-100，每个值长度 1-255。只被单个引擎支持的键归入引擎专属配置，被多个引擎共用的键归入通用配置，两者互不重叠。 **默认取值**：不涉及。  通用配置（多个引擎共用）：  | 键 | 必选性 | 支持的引擎 | 作用与取值 | | --- | --- | --- | --- | | flavor_disk_type | 必选 | hbase、doris、starrocks、clickhouse | 磁盘形态。固定取值 evs_type（云存储）；缺失或取其他值时请求会被拒绝 | | enable_broker | 可选 | doris、starrocks | 开启 Broker，用于访问 OBS 冷数据。取值 true、false | | enable_http_auth | 可选 | doris、starrocks | 开启 HTTP 认证。取值 true、false；doris 指 8040 端口 HTTP 认证，版本需在支持清单内，否则实际按 false 生效；starrocks 为通用 HTTP 认证开关 |  引擎专属配置（仅该引擎支持）：  | 引擎 | 键 | 必选性 | 作用与取值 | | --- | --- | --- | --- | | hbase | storage_io_type | 条件必选 | 磁盘 IO 类型。取值 COMMON、HIGH、NORMALHIGH、ULTRAHIGH、EXTREMEHIGH；hbase 引擎创建时必填，缺失时请求会被拒绝；取 COMMON（普通 IO）时 storage_size 由服务端置为上限值 | | hbase | storage_size | 可选 | 单节点存储容量。取值 800-10240，单位 GB；仅磁盘 IO 类型不为 COMMON 时有效，越界时取最小值；COMMON 场景下该字段不生效 | | hbase | thrift_enable | 可选 | 开启 Thrift Server。取值 true、false；安全模式下不允许开启 | | hbase | ssl_enable | 可选 | 开启安全通道，RPC 保护级别由 authentication 提升为 privacy。取值 true、false | | doris | compute_storage_mode | 可选 | 存算模式。取值 local（存算一体）、cloud（存算分离）；须与 datastore.version 匹配，不传时默认为 local；当 datastore.version 为存算分离版本时必须显式传 cloud，缺省按 local 处理会因版本与模式不匹配返回 CloudTable.4223 | | doris | enable_https | 可选 | 开启 HTTPS 访问并下发证书配置。取值 true、false | | clickhouse | ck_deploy_mode | 必选 | 部署模式。dual（双副本高可用）、singleReplica（单副本高可用）；缺失时请求会被拒绝| | clickhouse | ck_keeper_type | 必选 | 元数据组件类型，固定取 zookeeper；缺失时请求会被拒绝 | | clickhouse | ck_enable_ssl | 必选 | 是否开启通道加密。取值 true、false；缺失或非布尔值时请求会被拒绝 |
    * clusterInstanceInfo  **参数解释**：集群各角色节点的配置列表。 **约束限制**：必选，至少 1 个元素；同一引擎下各角色的规格与磁盘需分别给出，节点总数不能超过 300。 **取值范围**：数组元素个数 1-300。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'featureMap' => null,
        'clusterInstanceInfo' => null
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
    * featureMap  **参数解释**：集群特性开关集合，键为特性名，值为字符串。不同引擎允许的键不同，传入当前引擎不支持的键时请求会被拒绝。 **约束限制**：必选，不能为空对象。按键的必选性与支持的引擎见下表：必选表示创建时必须传；条件必选表示满足条件时必须传；可选表示不传时保持默认或关闭。 enable 开头的键只接受字符串 true 或 false。 **取值范围**：键值对个数 1-100，每个值长度 1-255。只被单个引擎支持的键归入引擎专属配置，被多个引擎共用的键归入通用配置，两者互不重叠。 **默认取值**：不涉及。  通用配置（多个引擎共用）：  | 键 | 必选性 | 支持的引擎 | 作用与取值 | | --- | --- | --- | --- | | flavor_disk_type | 必选 | hbase、doris、starrocks、clickhouse | 磁盘形态。固定取值 evs_type（云存储）；缺失或取其他值时请求会被拒绝 | | enable_broker | 可选 | doris、starrocks | 开启 Broker，用于访问 OBS 冷数据。取值 true、false | | enable_http_auth | 可选 | doris、starrocks | 开启 HTTP 认证。取值 true、false；doris 指 8040 端口 HTTP 认证，版本需在支持清单内，否则实际按 false 生效；starrocks 为通用 HTTP 认证开关 |  引擎专属配置（仅该引擎支持）：  | 引擎 | 键 | 必选性 | 作用与取值 | | --- | --- | --- | --- | | hbase | storage_io_type | 条件必选 | 磁盘 IO 类型。取值 COMMON、HIGH、NORMALHIGH、ULTRAHIGH、EXTREMEHIGH；hbase 引擎创建时必填，缺失时请求会被拒绝；取 COMMON（普通 IO）时 storage_size 由服务端置为上限值 | | hbase | storage_size | 可选 | 单节点存储容量。取值 800-10240，单位 GB；仅磁盘 IO 类型不为 COMMON 时有效，越界时取最小值；COMMON 场景下该字段不生效 | | hbase | thrift_enable | 可选 | 开启 Thrift Server。取值 true、false；安全模式下不允许开启 | | hbase | ssl_enable | 可选 | 开启安全通道，RPC 保护级别由 authentication 提升为 privacy。取值 true、false | | doris | compute_storage_mode | 可选 | 存算模式。取值 local（存算一体）、cloud（存算分离）；须与 datastore.version 匹配，不传时默认为 local；当 datastore.version 为存算分离版本时必须显式传 cloud，缺省按 local 处理会因版本与模式不匹配返回 CloudTable.4223 | | doris | enable_https | 可选 | 开启 HTTPS 访问并下发证书配置。取值 true、false | | clickhouse | ck_deploy_mode | 必选 | 部署模式。dual（双副本高可用）、singleReplica（单副本高可用）；缺失时请求会被拒绝| | clickhouse | ck_keeper_type | 必选 | 元数据组件类型，固定取 zookeeper；缺失时请求会被拒绝 | | clickhouse | ck_enable_ssl | 必选 | 是否开启通道加密。取值 true、false；缺失或非布尔值时请求会被拒绝 |
    * clusterInstanceInfo  **参数解释**：集群各角色节点的配置列表。 **约束限制**：必选，至少 1 个元素；同一引擎下各角色的规格与磁盘需分别给出，节点总数不能超过 300。 **取值范围**：数组元素个数 1-300。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'featureMap' => 'feature_map',
            'clusterInstanceInfo' => 'cluster_instance_info'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * featureMap  **参数解释**：集群特性开关集合，键为特性名，值为字符串。不同引擎允许的键不同，传入当前引擎不支持的键时请求会被拒绝。 **约束限制**：必选，不能为空对象。按键的必选性与支持的引擎见下表：必选表示创建时必须传；条件必选表示满足条件时必须传；可选表示不传时保持默认或关闭。 enable 开头的键只接受字符串 true 或 false。 **取值范围**：键值对个数 1-100，每个值长度 1-255。只被单个引擎支持的键归入引擎专属配置，被多个引擎共用的键归入通用配置，两者互不重叠。 **默认取值**：不涉及。  通用配置（多个引擎共用）：  | 键 | 必选性 | 支持的引擎 | 作用与取值 | | --- | --- | --- | --- | | flavor_disk_type | 必选 | hbase、doris、starrocks、clickhouse | 磁盘形态。固定取值 evs_type（云存储）；缺失或取其他值时请求会被拒绝 | | enable_broker | 可选 | doris、starrocks | 开启 Broker，用于访问 OBS 冷数据。取值 true、false | | enable_http_auth | 可选 | doris、starrocks | 开启 HTTP 认证。取值 true、false；doris 指 8040 端口 HTTP 认证，版本需在支持清单内，否则实际按 false 生效；starrocks 为通用 HTTP 认证开关 |  引擎专属配置（仅该引擎支持）：  | 引擎 | 键 | 必选性 | 作用与取值 | | --- | --- | --- | --- | | hbase | storage_io_type | 条件必选 | 磁盘 IO 类型。取值 COMMON、HIGH、NORMALHIGH、ULTRAHIGH、EXTREMEHIGH；hbase 引擎创建时必填，缺失时请求会被拒绝；取 COMMON（普通 IO）时 storage_size 由服务端置为上限值 | | hbase | storage_size | 可选 | 单节点存储容量。取值 800-10240，单位 GB；仅磁盘 IO 类型不为 COMMON 时有效，越界时取最小值；COMMON 场景下该字段不生效 | | hbase | thrift_enable | 可选 | 开启 Thrift Server。取值 true、false；安全模式下不允许开启 | | hbase | ssl_enable | 可选 | 开启安全通道，RPC 保护级别由 authentication 提升为 privacy。取值 true、false | | doris | compute_storage_mode | 可选 | 存算模式。取值 local（存算一体）、cloud（存算分离）；须与 datastore.version 匹配，不传时默认为 local；当 datastore.version 为存算分离版本时必须显式传 cloud，缺省按 local 处理会因版本与模式不匹配返回 CloudTable.4223 | | doris | enable_https | 可选 | 开启 HTTPS 访问并下发证书配置。取值 true、false | | clickhouse | ck_deploy_mode | 必选 | 部署模式。dual（双副本高可用）、singleReplica（单副本高可用）；缺失时请求会被拒绝| | clickhouse | ck_keeper_type | 必选 | 元数据组件类型，固定取 zookeeper；缺失时请求会被拒绝 | | clickhouse | ck_enable_ssl | 必选 | 是否开启通道加密。取值 true、false；缺失或非布尔值时请求会被拒绝 |
    * clusterInstanceInfo  **参数解释**：集群各角色节点的配置列表。 **约束限制**：必选，至少 1 个元素；同一引擎下各角色的规格与磁盘需分别给出，节点总数不能超过 300。 **取值范围**：数组元素个数 1-300。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $setters = [
            'featureMap' => 'setFeatureMap',
            'clusterInstanceInfo' => 'setClusterInstanceInfo'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * featureMap  **参数解释**：集群特性开关集合，键为特性名，值为字符串。不同引擎允许的键不同，传入当前引擎不支持的键时请求会被拒绝。 **约束限制**：必选，不能为空对象。按键的必选性与支持的引擎见下表：必选表示创建时必须传；条件必选表示满足条件时必须传；可选表示不传时保持默认或关闭。 enable 开头的键只接受字符串 true 或 false。 **取值范围**：键值对个数 1-100，每个值长度 1-255。只被单个引擎支持的键归入引擎专属配置，被多个引擎共用的键归入通用配置，两者互不重叠。 **默认取值**：不涉及。  通用配置（多个引擎共用）：  | 键 | 必选性 | 支持的引擎 | 作用与取值 | | --- | --- | --- | --- | | flavor_disk_type | 必选 | hbase、doris、starrocks、clickhouse | 磁盘形态。固定取值 evs_type（云存储）；缺失或取其他值时请求会被拒绝 | | enable_broker | 可选 | doris、starrocks | 开启 Broker，用于访问 OBS 冷数据。取值 true、false | | enable_http_auth | 可选 | doris、starrocks | 开启 HTTP 认证。取值 true、false；doris 指 8040 端口 HTTP 认证，版本需在支持清单内，否则实际按 false 生效；starrocks 为通用 HTTP 认证开关 |  引擎专属配置（仅该引擎支持）：  | 引擎 | 键 | 必选性 | 作用与取值 | | --- | --- | --- | --- | | hbase | storage_io_type | 条件必选 | 磁盘 IO 类型。取值 COMMON、HIGH、NORMALHIGH、ULTRAHIGH、EXTREMEHIGH；hbase 引擎创建时必填，缺失时请求会被拒绝；取 COMMON（普通 IO）时 storage_size 由服务端置为上限值 | | hbase | storage_size | 可选 | 单节点存储容量。取值 800-10240，单位 GB；仅磁盘 IO 类型不为 COMMON 时有效，越界时取最小值；COMMON 场景下该字段不生效 | | hbase | thrift_enable | 可选 | 开启 Thrift Server。取值 true、false；安全模式下不允许开启 | | hbase | ssl_enable | 可选 | 开启安全通道，RPC 保护级别由 authentication 提升为 privacy。取值 true、false | | doris | compute_storage_mode | 可选 | 存算模式。取值 local（存算一体）、cloud（存算分离）；须与 datastore.version 匹配，不传时默认为 local；当 datastore.version 为存算分离版本时必须显式传 cloud，缺省按 local 处理会因版本与模式不匹配返回 CloudTable.4223 | | doris | enable_https | 可选 | 开启 HTTPS 访问并下发证书配置。取值 true、false | | clickhouse | ck_deploy_mode | 必选 | 部署模式。dual（双副本高可用）、singleReplica（单副本高可用）；缺失时请求会被拒绝| | clickhouse | ck_keeper_type | 必选 | 元数据组件类型，固定取 zookeeper；缺失时请求会被拒绝 | | clickhouse | ck_enable_ssl | 必选 | 是否开启通道加密。取值 true、false；缺失或非布尔值时请求会被拒绝 |
    * clusterInstanceInfo  **参数解释**：集群各角色节点的配置列表。 **约束限制**：必选，至少 1 个元素；同一引擎下各角色的规格与磁盘需分别给出，节点总数不能超过 300。 **取值范围**：数组元素个数 1-300。 **默认取值**：不涉及。
    *
    * @var string[]
    */
    protected static $getters = [
            'featureMap' => 'getFeatureMap',
            'clusterInstanceInfo' => 'getClusterInstanceInfo'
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
        $this->container['featureMap'] = isset($data['featureMap']) ? $data['featureMap'] : null;
        $this->container['clusterInstanceInfo'] = isset($data['clusterInstanceInfo']) ? $data['clusterInstanceInfo'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
        if ($this->container['featureMap'] === null) {
            $invalidProperties[] = "'featureMap' can't be null";
        }
        if ($this->container['clusterInstanceInfo'] === null) {
            $invalidProperties[] = "'clusterInstanceInfo' can't be null";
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
    * Gets featureMap
    *  **参数解释**：集群特性开关集合，键为特性名，值为字符串。不同引擎允许的键不同，传入当前引擎不支持的键时请求会被拒绝。 **约束限制**：必选，不能为空对象。按键的必选性与支持的引擎见下表：必选表示创建时必须传；条件必选表示满足条件时必须传；可选表示不传时保持默认或关闭。 enable 开头的键只接受字符串 true 或 false。 **取值范围**：键值对个数 1-100，每个值长度 1-255。只被单个引擎支持的键归入引擎专属配置，被多个引擎共用的键归入通用配置，两者互不重叠。 **默认取值**：不涉及。  通用配置（多个引擎共用）：  | 键 | 必选性 | 支持的引擎 | 作用与取值 | | --- | --- | --- | --- | | flavor_disk_type | 必选 | hbase、doris、starrocks、clickhouse | 磁盘形态。固定取值 evs_type（云存储）；缺失或取其他值时请求会被拒绝 | | enable_broker | 可选 | doris、starrocks | 开启 Broker，用于访问 OBS 冷数据。取值 true、false | | enable_http_auth | 可选 | doris、starrocks | 开启 HTTP 认证。取值 true、false；doris 指 8040 端口 HTTP 认证，版本需在支持清单内，否则实际按 false 生效；starrocks 为通用 HTTP 认证开关 |  引擎专属配置（仅该引擎支持）：  | 引擎 | 键 | 必选性 | 作用与取值 | | --- | --- | --- | --- | | hbase | storage_io_type | 条件必选 | 磁盘 IO 类型。取值 COMMON、HIGH、NORMALHIGH、ULTRAHIGH、EXTREMEHIGH；hbase 引擎创建时必填，缺失时请求会被拒绝；取 COMMON（普通 IO）时 storage_size 由服务端置为上限值 | | hbase | storage_size | 可选 | 单节点存储容量。取值 800-10240，单位 GB；仅磁盘 IO 类型不为 COMMON 时有效，越界时取最小值；COMMON 场景下该字段不生效 | | hbase | thrift_enable | 可选 | 开启 Thrift Server。取值 true、false；安全模式下不允许开启 | | hbase | ssl_enable | 可选 | 开启安全通道，RPC 保护级别由 authentication 提升为 privacy。取值 true、false | | doris | compute_storage_mode | 可选 | 存算模式。取值 local（存算一体）、cloud（存算分离）；须与 datastore.version 匹配，不传时默认为 local；当 datastore.version 为存算分离版本时必须显式传 cloud，缺省按 local 处理会因版本与模式不匹配返回 CloudTable.4223 | | doris | enable_https | 可选 | 开启 HTTPS 访问并下发证书配置。取值 true、false | | clickhouse | ck_deploy_mode | 必选 | 部署模式。dual（双副本高可用）、singleReplica（单副本高可用）；缺失时请求会被拒绝| | clickhouse | ck_keeper_type | 必选 | 元数据组件类型，固定取 zookeeper；缺失时请求会被拒绝 | | clickhouse | ck_enable_ssl | 必选 | 是否开启通道加密。取值 true、false；缺失或非布尔值时请求会被拒绝 |
    *
    * @return map[string,string]
    */
    public function getFeatureMap()
    {
        return $this->container['featureMap'];
    }

    /**
    * Sets featureMap
    *
    * @param map[string,string] $featureMap **参数解释**：集群特性开关集合，键为特性名，值为字符串。不同引擎允许的键不同，传入当前引擎不支持的键时请求会被拒绝。 **约束限制**：必选，不能为空对象。按键的必选性与支持的引擎见下表：必选表示创建时必须传；条件必选表示满足条件时必须传；可选表示不传时保持默认或关闭。 enable 开头的键只接受字符串 true 或 false。 **取值范围**：键值对个数 1-100，每个值长度 1-255。只被单个引擎支持的键归入引擎专属配置，被多个引擎共用的键归入通用配置，两者互不重叠。 **默认取值**：不涉及。  通用配置（多个引擎共用）：  | 键 | 必选性 | 支持的引擎 | 作用与取值 | | --- | --- | --- | --- | | flavor_disk_type | 必选 | hbase、doris、starrocks、clickhouse | 磁盘形态。固定取值 evs_type（云存储）；缺失或取其他值时请求会被拒绝 | | enable_broker | 可选 | doris、starrocks | 开启 Broker，用于访问 OBS 冷数据。取值 true、false | | enable_http_auth | 可选 | doris、starrocks | 开启 HTTP 认证。取值 true、false；doris 指 8040 端口 HTTP 认证，版本需在支持清单内，否则实际按 false 生效；starrocks 为通用 HTTP 认证开关 |  引擎专属配置（仅该引擎支持）：  | 引擎 | 键 | 必选性 | 作用与取值 | | --- | --- | --- | --- | | hbase | storage_io_type | 条件必选 | 磁盘 IO 类型。取值 COMMON、HIGH、NORMALHIGH、ULTRAHIGH、EXTREMEHIGH；hbase 引擎创建时必填，缺失时请求会被拒绝；取 COMMON（普通 IO）时 storage_size 由服务端置为上限值 | | hbase | storage_size | 可选 | 单节点存储容量。取值 800-10240，单位 GB；仅磁盘 IO 类型不为 COMMON 时有效，越界时取最小值；COMMON 场景下该字段不生效 | | hbase | thrift_enable | 可选 | 开启 Thrift Server。取值 true、false；安全模式下不允许开启 | | hbase | ssl_enable | 可选 | 开启安全通道，RPC 保护级别由 authentication 提升为 privacy。取值 true、false | | doris | compute_storage_mode | 可选 | 存算模式。取值 local（存算一体）、cloud（存算分离）；须与 datastore.version 匹配，不传时默认为 local；当 datastore.version 为存算分离版本时必须显式传 cloud，缺省按 local 处理会因版本与模式不匹配返回 CloudTable.4223 | | doris | enable_https | 可选 | 开启 HTTPS 访问并下发证书配置。取值 true、false | | clickhouse | ck_deploy_mode | 必选 | 部署模式。dual（双副本高可用）、singleReplica（单副本高可用）；缺失时请求会被拒绝| | clickhouse | ck_keeper_type | 必选 | 元数据组件类型，固定取 zookeeper；缺失时请求会被拒绝 | | clickhouse | ck_enable_ssl | 必选 | 是否开启通道加密。取值 true、false；缺失或非布尔值时请求会被拒绝 |
    *
    * @return $this
    */
    public function setFeatureMap($featureMap)
    {
        $this->container['featureMap'] = $featureMap;
        return $this;
    }

    /**
    * Gets clusterInstanceInfo
    *  **参数解释**：集群各角色节点的配置列表。 **约束限制**：必选，至少 1 个元素；同一引擎下各角色的规格与磁盘需分别给出，节点总数不能超过 300。 **取值范围**：数组元素个数 1-300。 **默认取值**：不涉及。
    *
    * @return \HuaweiCloud\SDK\CloudTable\V3\Model\CreateClusterInstanceBody[]
    */
    public function getClusterInstanceInfo()
    {
        return $this->container['clusterInstanceInfo'];
    }

    /**
    * Sets clusterInstanceInfo
    *
    * @param \HuaweiCloud\SDK\CloudTable\V3\Model\CreateClusterInstanceBody[] $clusterInstanceInfo **参数解释**：集群各角色节点的配置列表。 **约束限制**：必选，至少 1 个元素；同一引擎下各角色的规格与磁盘需分别给出，节点总数不能超过 300。 **取值范围**：数组元素个数 1-300。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setClusterInstanceInfo($clusterInstanceInfo)
    {
        $this->container['clusterInstanceInfo'] = $clusterInstanceInfo;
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

