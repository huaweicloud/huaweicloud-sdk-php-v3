<?php

namespace HuaweiCloud\SDK\ModelArts\V1\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class ShowOsConfigResponse implements ModelInterface, ArrayAccess
{
    use SdkResponse;
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'ShowOsConfigResponse';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * networkCidrs  **参数解释**：网络配置项。
    * networkQuota  **参数解释**：用户可创建网络个数配额。 **取值范围**：不涉及
    * networkSubnetTypes  **参数解释**：可选的网络子网类型列表。
    * poolQuota  **参数解释**：用户可创建资源池个数配额。 **取值范围**：不涉及
    * poolHighAvailable  **参数解释**：当前环境/局点是否支持创建高可用资源池。 **取值范围**： - true：支持 - false：不支持
    * maxPoolFlavors  **参数解释**：资源池支持包含的最多的资源规格数量。 **取值范围**：不涉及。
    * clusterFlavorSpecs  **参数解释**：k8s集群管理节点规格列表。 **取值范围**：不涉及。
    * licenseScopeType  **参数解释**：当前环境导入的license支持创建的作业类型。 **取值范围**：可选值如下：   - single：标识只支持创建单训练、单推理的资源池   - multi：表示支持创建训推共池。
    * nodeOsVersionSupport  **参数解释**：支持选择的节点镜像版本列表。
    * volumeTypes  **参数解释**：支持的磁盘类型。
    * poolScopePlugins  **参数解释**：资源池作业类型相关配置信息。
    * liteClusterSupportCceVersions  参数解释：创建lite cluster支持选择的cce集群版本列表。 取值范围：不涉及。
    * autoRecoveryDefaults  autoRecoveryDefaults
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'networkCidrs' => 'string[]',
            'networkQuota' => 'int',
            'networkSubnetTypes' => 'string[]',
            'poolQuota' => 'int',
            'poolHighAvailable' => 'bool',
            'maxPoolFlavors' => 'int',
            'clusterFlavorSpecs' => 'string',
            'licenseScopeType' => 'string',
            'nodeOsVersionSupport' => '\HuaweiCloud\SDK\ModelArts\V1\Model\OsVersion[]',
            'volumeTypes' => 'string[]',
            'poolScopePlugins' => '\HuaweiCloud\SDK\ModelArts\V1\Model\PoolScopePlugin[]',
            'liteClusterSupportCceVersions' => 'string[]',
            'autoRecoveryDefaults' => '\HuaweiCloud\SDK\ModelArts\V1\Model\IdleAutoRecoveryDefaults'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * networkCidrs  **参数解释**：网络配置项。
    * networkQuota  **参数解释**：用户可创建网络个数配额。 **取值范围**：不涉及
    * networkSubnetTypes  **参数解释**：可选的网络子网类型列表。
    * poolQuota  **参数解释**：用户可创建资源池个数配额。 **取值范围**：不涉及
    * poolHighAvailable  **参数解释**：当前环境/局点是否支持创建高可用资源池。 **取值范围**： - true：支持 - false：不支持
    * maxPoolFlavors  **参数解释**：资源池支持包含的最多的资源规格数量。 **取值范围**：不涉及。
    * clusterFlavorSpecs  **参数解释**：k8s集群管理节点规格列表。 **取值范围**：不涉及。
    * licenseScopeType  **参数解释**：当前环境导入的license支持创建的作业类型。 **取值范围**：可选值如下：   - single：标识只支持创建单训练、单推理的资源池   - multi：表示支持创建训推共池。
    * nodeOsVersionSupport  **参数解释**：支持选择的节点镜像版本列表。
    * volumeTypes  **参数解释**：支持的磁盘类型。
    * poolScopePlugins  **参数解释**：资源池作业类型相关配置信息。
    * liteClusterSupportCceVersions  参数解释：创建lite cluster支持选择的cce集群版本列表。 取值范围：不涉及。
    * autoRecoveryDefaults  autoRecoveryDefaults
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'networkCidrs' => null,
        'networkQuota' => null,
        'networkSubnetTypes' => null,
        'poolQuota' => null,
        'poolHighAvailable' => null,
        'maxPoolFlavors' => 'int32',
        'clusterFlavorSpecs' => null,
        'licenseScopeType' => null,
        'nodeOsVersionSupport' => null,
        'volumeTypes' => null,
        'poolScopePlugins' => null,
        'liteClusterSupportCceVersions' => null,
        'autoRecoveryDefaults' => null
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
    * networkCidrs  **参数解释**：网络配置项。
    * networkQuota  **参数解释**：用户可创建网络个数配额。 **取值范围**：不涉及
    * networkSubnetTypes  **参数解释**：可选的网络子网类型列表。
    * poolQuota  **参数解释**：用户可创建资源池个数配额。 **取值范围**：不涉及
    * poolHighAvailable  **参数解释**：当前环境/局点是否支持创建高可用资源池。 **取值范围**： - true：支持 - false：不支持
    * maxPoolFlavors  **参数解释**：资源池支持包含的最多的资源规格数量。 **取值范围**：不涉及。
    * clusterFlavorSpecs  **参数解释**：k8s集群管理节点规格列表。 **取值范围**：不涉及。
    * licenseScopeType  **参数解释**：当前环境导入的license支持创建的作业类型。 **取值范围**：可选值如下：   - single：标识只支持创建单训练、单推理的资源池   - multi：表示支持创建训推共池。
    * nodeOsVersionSupport  **参数解释**：支持选择的节点镜像版本列表。
    * volumeTypes  **参数解释**：支持的磁盘类型。
    * poolScopePlugins  **参数解释**：资源池作业类型相关配置信息。
    * liteClusterSupportCceVersions  参数解释：创建lite cluster支持选择的cce集群版本列表。 取值范围：不涉及。
    * autoRecoveryDefaults  autoRecoveryDefaults
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'networkCidrs' => 'networkCidrs',
            'networkQuota' => 'networkQuota',
            'networkSubnetTypes' => 'networkSubnetTypes',
            'poolQuota' => 'poolQuota',
            'poolHighAvailable' => 'poolHighAvailable',
            'maxPoolFlavors' => 'maxPoolFlavors',
            'clusterFlavorSpecs' => 'clusterFlavorSpecs',
            'licenseScopeType' => 'licenseScopeType',
            'nodeOsVersionSupport' => 'nodeOSVersionSupport',
            'volumeTypes' => 'volumeTypes',
            'poolScopePlugins' => 'poolScopePlugins',
            'liteClusterSupportCceVersions' => 'liteClusterSupportCceVersions',
            'autoRecoveryDefaults' => 'autoRecoveryDefaults'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * networkCidrs  **参数解释**：网络配置项。
    * networkQuota  **参数解释**：用户可创建网络个数配额。 **取值范围**：不涉及
    * networkSubnetTypes  **参数解释**：可选的网络子网类型列表。
    * poolQuota  **参数解释**：用户可创建资源池个数配额。 **取值范围**：不涉及
    * poolHighAvailable  **参数解释**：当前环境/局点是否支持创建高可用资源池。 **取值范围**： - true：支持 - false：不支持
    * maxPoolFlavors  **参数解释**：资源池支持包含的最多的资源规格数量。 **取值范围**：不涉及。
    * clusterFlavorSpecs  **参数解释**：k8s集群管理节点规格列表。 **取值范围**：不涉及。
    * licenseScopeType  **参数解释**：当前环境导入的license支持创建的作业类型。 **取值范围**：可选值如下：   - single：标识只支持创建单训练、单推理的资源池   - multi：表示支持创建训推共池。
    * nodeOsVersionSupport  **参数解释**：支持选择的节点镜像版本列表。
    * volumeTypes  **参数解释**：支持的磁盘类型。
    * poolScopePlugins  **参数解释**：资源池作业类型相关配置信息。
    * liteClusterSupportCceVersions  参数解释：创建lite cluster支持选择的cce集群版本列表。 取值范围：不涉及。
    * autoRecoveryDefaults  autoRecoveryDefaults
    *
    * @var string[]
    */
    protected static $setters = [
            'networkCidrs' => 'setNetworkCidrs',
            'networkQuota' => 'setNetworkQuota',
            'networkSubnetTypes' => 'setNetworkSubnetTypes',
            'poolQuota' => 'setPoolQuota',
            'poolHighAvailable' => 'setPoolHighAvailable',
            'maxPoolFlavors' => 'setMaxPoolFlavors',
            'clusterFlavorSpecs' => 'setClusterFlavorSpecs',
            'licenseScopeType' => 'setLicenseScopeType',
            'nodeOsVersionSupport' => 'setNodeOsVersionSupport',
            'volumeTypes' => 'setVolumeTypes',
            'poolScopePlugins' => 'setPoolScopePlugins',
            'liteClusterSupportCceVersions' => 'setLiteClusterSupportCceVersions',
            'autoRecoveryDefaults' => 'setAutoRecoveryDefaults'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * networkCidrs  **参数解释**：网络配置项。
    * networkQuota  **参数解释**：用户可创建网络个数配额。 **取值范围**：不涉及
    * networkSubnetTypes  **参数解释**：可选的网络子网类型列表。
    * poolQuota  **参数解释**：用户可创建资源池个数配额。 **取值范围**：不涉及
    * poolHighAvailable  **参数解释**：当前环境/局点是否支持创建高可用资源池。 **取值范围**： - true：支持 - false：不支持
    * maxPoolFlavors  **参数解释**：资源池支持包含的最多的资源规格数量。 **取值范围**：不涉及。
    * clusterFlavorSpecs  **参数解释**：k8s集群管理节点规格列表。 **取值范围**：不涉及。
    * licenseScopeType  **参数解释**：当前环境导入的license支持创建的作业类型。 **取值范围**：可选值如下：   - single：标识只支持创建单训练、单推理的资源池   - multi：表示支持创建训推共池。
    * nodeOsVersionSupport  **参数解释**：支持选择的节点镜像版本列表。
    * volumeTypes  **参数解释**：支持的磁盘类型。
    * poolScopePlugins  **参数解释**：资源池作业类型相关配置信息。
    * liteClusterSupportCceVersions  参数解释：创建lite cluster支持选择的cce集群版本列表。 取值范围：不涉及。
    * autoRecoveryDefaults  autoRecoveryDefaults
    *
    * @var string[]
    */
    protected static $getters = [
            'networkCidrs' => 'getNetworkCidrs',
            'networkQuota' => 'getNetworkQuota',
            'networkSubnetTypes' => 'getNetworkSubnetTypes',
            'poolQuota' => 'getPoolQuota',
            'poolHighAvailable' => 'getPoolHighAvailable',
            'maxPoolFlavors' => 'getMaxPoolFlavors',
            'clusterFlavorSpecs' => 'getClusterFlavorSpecs',
            'licenseScopeType' => 'getLicenseScopeType',
            'nodeOsVersionSupport' => 'getNodeOsVersionSupport',
            'volumeTypes' => 'getVolumeTypes',
            'poolScopePlugins' => 'getPoolScopePlugins',
            'liteClusterSupportCceVersions' => 'getLiteClusterSupportCceVersions',
            'autoRecoveryDefaults' => 'getAutoRecoveryDefaults'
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
        $this->container['networkCidrs'] = isset($data['networkCidrs']) ? $data['networkCidrs'] : null;
        $this->container['networkQuota'] = isset($data['networkQuota']) ? $data['networkQuota'] : null;
        $this->container['networkSubnetTypes'] = isset($data['networkSubnetTypes']) ? $data['networkSubnetTypes'] : null;
        $this->container['poolQuota'] = isset($data['poolQuota']) ? $data['poolQuota'] : null;
        $this->container['poolHighAvailable'] = isset($data['poolHighAvailable']) ? $data['poolHighAvailable'] : null;
        $this->container['maxPoolFlavors'] = isset($data['maxPoolFlavors']) ? $data['maxPoolFlavors'] : null;
        $this->container['clusterFlavorSpecs'] = isset($data['clusterFlavorSpecs']) ? $data['clusterFlavorSpecs'] : null;
        $this->container['licenseScopeType'] = isset($data['licenseScopeType']) ? $data['licenseScopeType'] : null;
        $this->container['nodeOsVersionSupport'] = isset($data['nodeOsVersionSupport']) ? $data['nodeOsVersionSupport'] : null;
        $this->container['volumeTypes'] = isset($data['volumeTypes']) ? $data['volumeTypes'] : null;
        $this->container['poolScopePlugins'] = isset($data['poolScopePlugins']) ? $data['poolScopePlugins'] : null;
        $this->container['liteClusterSupportCceVersions'] = isset($data['liteClusterSupportCceVersions']) ? $data['liteClusterSupportCceVersions'] : null;
        $this->container['autoRecoveryDefaults'] = isset($data['autoRecoveryDefaults']) ? $data['autoRecoveryDefaults'] : null;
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
    * Gets networkCidrs
    *  **参数解释**：网络配置项。
    *
    * @return string[]|null
    */
    public function getNetworkCidrs()
    {
        return $this->container['networkCidrs'];
    }

    /**
    * Sets networkCidrs
    *
    * @param string[]|null $networkCidrs **参数解释**：网络配置项。
    *
    * @return $this
    */
    public function setNetworkCidrs($networkCidrs)
    {
        $this->container['networkCidrs'] = $networkCidrs;
        return $this;
    }

    /**
    * Gets networkQuota
    *  **参数解释**：用户可创建网络个数配额。 **取值范围**：不涉及
    *
    * @return int|null
    */
    public function getNetworkQuota()
    {
        return $this->container['networkQuota'];
    }

    /**
    * Sets networkQuota
    *
    * @param int|null $networkQuota **参数解释**：用户可创建网络个数配额。 **取值范围**：不涉及
    *
    * @return $this
    */
    public function setNetworkQuota($networkQuota)
    {
        $this->container['networkQuota'] = $networkQuota;
        return $this;
    }

    /**
    * Gets networkSubnetTypes
    *  **参数解释**：可选的网络子网类型列表。
    *
    * @return string[]|null
    */
    public function getNetworkSubnetTypes()
    {
        return $this->container['networkSubnetTypes'];
    }

    /**
    * Sets networkSubnetTypes
    *
    * @param string[]|null $networkSubnetTypes **参数解释**：可选的网络子网类型列表。
    *
    * @return $this
    */
    public function setNetworkSubnetTypes($networkSubnetTypes)
    {
        $this->container['networkSubnetTypes'] = $networkSubnetTypes;
        return $this;
    }

    /**
    * Gets poolQuota
    *  **参数解释**：用户可创建资源池个数配额。 **取值范围**：不涉及
    *
    * @return int|null
    */
    public function getPoolQuota()
    {
        return $this->container['poolQuota'];
    }

    /**
    * Sets poolQuota
    *
    * @param int|null $poolQuota **参数解释**：用户可创建资源池个数配额。 **取值范围**：不涉及
    *
    * @return $this
    */
    public function setPoolQuota($poolQuota)
    {
        $this->container['poolQuota'] = $poolQuota;
        return $this;
    }

    /**
    * Gets poolHighAvailable
    *  **参数解释**：当前环境/局点是否支持创建高可用资源池。 **取值范围**： - true：支持 - false：不支持
    *
    * @return bool|null
    */
    public function getPoolHighAvailable()
    {
        return $this->container['poolHighAvailable'];
    }

    /**
    * Sets poolHighAvailable
    *
    * @param bool|null $poolHighAvailable **参数解释**：当前环境/局点是否支持创建高可用资源池。 **取值范围**： - true：支持 - false：不支持
    *
    * @return $this
    */
    public function setPoolHighAvailable($poolHighAvailable)
    {
        $this->container['poolHighAvailable'] = $poolHighAvailable;
        return $this;
    }

    /**
    * Gets maxPoolFlavors
    *  **参数解释**：资源池支持包含的最多的资源规格数量。 **取值范围**：不涉及。
    *
    * @return int|null
    */
    public function getMaxPoolFlavors()
    {
        return $this->container['maxPoolFlavors'];
    }

    /**
    * Sets maxPoolFlavors
    *
    * @param int|null $maxPoolFlavors **参数解释**：资源池支持包含的最多的资源规格数量。 **取值范围**：不涉及。
    *
    * @return $this
    */
    public function setMaxPoolFlavors($maxPoolFlavors)
    {
        $this->container['maxPoolFlavors'] = $maxPoolFlavors;
        return $this;
    }

    /**
    * Gets clusterFlavorSpecs
    *  **参数解释**：k8s集群管理节点规格列表。 **取值范围**：不涉及。
    *
    * @return string|null
    */
    public function getClusterFlavorSpecs()
    {
        return $this->container['clusterFlavorSpecs'];
    }

    /**
    * Sets clusterFlavorSpecs
    *
    * @param string|null $clusterFlavorSpecs **参数解释**：k8s集群管理节点规格列表。 **取值范围**：不涉及。
    *
    * @return $this
    */
    public function setClusterFlavorSpecs($clusterFlavorSpecs)
    {
        $this->container['clusterFlavorSpecs'] = $clusterFlavorSpecs;
        return $this;
    }

    /**
    * Gets licenseScopeType
    *  **参数解释**：当前环境导入的license支持创建的作业类型。 **取值范围**：可选值如下：   - single：标识只支持创建单训练、单推理的资源池   - multi：表示支持创建训推共池。
    *
    * @return string|null
    */
    public function getLicenseScopeType()
    {
        return $this->container['licenseScopeType'];
    }

    /**
    * Sets licenseScopeType
    *
    * @param string|null $licenseScopeType **参数解释**：当前环境导入的license支持创建的作业类型。 **取值范围**：可选值如下：   - single：标识只支持创建单训练、单推理的资源池   - multi：表示支持创建训推共池。
    *
    * @return $this
    */
    public function setLicenseScopeType($licenseScopeType)
    {
        $this->container['licenseScopeType'] = $licenseScopeType;
        return $this;
    }

    /**
    * Gets nodeOsVersionSupport
    *  **参数解释**：支持选择的节点镜像版本列表。
    *
    * @return \HuaweiCloud\SDK\ModelArts\V1\Model\OsVersion[]|null
    */
    public function getNodeOsVersionSupport()
    {
        return $this->container['nodeOsVersionSupport'];
    }

    /**
    * Sets nodeOsVersionSupport
    *
    * @param \HuaweiCloud\SDK\ModelArts\V1\Model\OsVersion[]|null $nodeOsVersionSupport **参数解释**：支持选择的节点镜像版本列表。
    *
    * @return $this
    */
    public function setNodeOsVersionSupport($nodeOsVersionSupport)
    {
        $this->container['nodeOsVersionSupport'] = $nodeOsVersionSupport;
        return $this;
    }

    /**
    * Gets volumeTypes
    *  **参数解释**：支持的磁盘类型。
    *
    * @return string[]|null
    */
    public function getVolumeTypes()
    {
        return $this->container['volumeTypes'];
    }

    /**
    * Sets volumeTypes
    *
    * @param string[]|null $volumeTypes **参数解释**：支持的磁盘类型。
    *
    * @return $this
    */
    public function setVolumeTypes($volumeTypes)
    {
        $this->container['volumeTypes'] = $volumeTypes;
        return $this;
    }

    /**
    * Gets poolScopePlugins
    *  **参数解释**：资源池作业类型相关配置信息。
    *
    * @return \HuaweiCloud\SDK\ModelArts\V1\Model\PoolScopePlugin[]|null
    */
    public function getPoolScopePlugins()
    {
        return $this->container['poolScopePlugins'];
    }

    /**
    * Sets poolScopePlugins
    *
    * @param \HuaweiCloud\SDK\ModelArts\V1\Model\PoolScopePlugin[]|null $poolScopePlugins **参数解释**：资源池作业类型相关配置信息。
    *
    * @return $this
    */
    public function setPoolScopePlugins($poolScopePlugins)
    {
        $this->container['poolScopePlugins'] = $poolScopePlugins;
        return $this;
    }

    /**
    * Gets liteClusterSupportCceVersions
    *  参数解释：创建lite cluster支持选择的cce集群版本列表。 取值范围：不涉及。
    *
    * @return string[]|null
    */
    public function getLiteClusterSupportCceVersions()
    {
        return $this->container['liteClusterSupportCceVersions'];
    }

    /**
    * Sets liteClusterSupportCceVersions
    *
    * @param string[]|null $liteClusterSupportCceVersions 参数解释：创建lite cluster支持选择的cce集群版本列表。 取值范围：不涉及。
    *
    * @return $this
    */
    public function setLiteClusterSupportCceVersions($liteClusterSupportCceVersions)
    {
        $this->container['liteClusterSupportCceVersions'] = $liteClusterSupportCceVersions;
        return $this;
    }

    /**
    * Gets autoRecoveryDefaults
    *  autoRecoveryDefaults
    *
    * @return \HuaweiCloud\SDK\ModelArts\V1\Model\IdleAutoRecoveryDefaults|null
    */
    public function getAutoRecoveryDefaults()
    {
        return $this->container['autoRecoveryDefaults'];
    }

    /**
    * Sets autoRecoveryDefaults
    *
    * @param \HuaweiCloud\SDK\ModelArts\V1\Model\IdleAutoRecoveryDefaults|null $autoRecoveryDefaults autoRecoveryDefaults
    *
    * @return $this
    */
    public function setAutoRecoveryDefaults($autoRecoveryDefaults)
    {
        $this->container['autoRecoveryDefaults'] = $autoRecoveryDefaults;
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

