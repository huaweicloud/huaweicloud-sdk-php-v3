<?php

namespace HuaweiCloud\SDK\ModelArts\V1\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class NodeStatus implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'NodeStatus';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * phase  **参数解释**：节点当前状态。 **取值范围**：可选值如下： - Available：节点可用。 - Creating：节点创建中。 - Deleting：节点删除中。 - Abnormal：节点异常。 - Checking: 节点自检中。
    * az  **参数解释**：节点所在的az。 **取值范围**：不涉及。
    * privateIp  **参数解释**：节点的IP地址。 **取值范围**：不涉及。
    * privateIpV6  **参数解释**：节点的IPV6地址。 **取值范围**：不涉及。
    * resources  resources
    * availableResources  availableResources
    * remainingResources  remainingResources
    * abnormalReason  节点异常原因。
    * workloadCount  节点上运行中的工作负载数量。
    * workloadCountByBatch  同一批次超节点内节点上运行中的工作负载数量总和。
    * workloadCountBySpod  同一批次超节点内同一Slice内节点上运行中的工作负载数量总和。
    * fragmentCards  碎片NPU/GPU卡数，节点上使用部分NPU/GPU卡，剩余未使用的卡计入碎片卡数，节点未被使用NPU/GPU的情况不计入碎片卡数。
    * fragmentCardsByBatch  同一批次超节点内节点碎片总和。
    * fragmentCardsBySpod  同一批次超节点内同一Slice内节点碎片总和。
    * plugins  **参数解释**：节点上的插件状态信息。
    * driver  driver
    * os  os
    * taints  **参数解释**：节点上存在的污点。
    * rootVolume  rootVolume
    * dataVolumes  **参数解释**：节点上挂载的数据盘。
    * unschedulable  **参数解释**：节点被调度开关，用于控制是否接受新作业调度。 **取值范围**：可选值如下： - False：默认值，节点可正常调度。 - True：节点不可调度。
    * faults  **参数解释**：节点故障信息
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'phase' => 'string',
            'az' => 'string',
            'privateIp' => 'string',
            'privateIpV6' => 'string',
            'resources' => '\HuaweiCloud\SDK\ModelArts\V1\Model\NodeResource',
            'availableResources' => '\HuaweiCloud\SDK\ModelArts\V1\Model\NodeResource',
            'remainingResources' => '\HuaweiCloud\SDK\ModelArts\V1\Model\NodeResource',
            'abnormalReason' => 'string',
            'workloadCount' => 'int',
            'workloadCountByBatch' => 'int',
            'workloadCountBySpod' => 'int',
            'fragmentCards' => 'string',
            'fragmentCardsByBatch' => 'string',
            'fragmentCardsBySpod' => 'string',
            'plugins' => '\HuaweiCloud\SDK\ModelArts\V1\Model\NodePluginCondition[]',
            'driver' => '\HuaweiCloud\SDK\ModelArts\V1\Model\NodeDriverStatus',
            'os' => '\HuaweiCloud\SDK\ModelArts\V1\Model\Osvo',
            'taints' => '\HuaweiCloud\SDK\ModelArts\V1\Model\Taint[]',
            'rootVolume' => '\HuaweiCloud\SDK\ModelArts\V1\Model\VolumeVO',
            'dataVolumes' => '\HuaweiCloud\SDK\ModelArts\V1\Model\VolumeVO[]',
            'unschedulable' => 'bool',
            'faults' => '\HuaweiCloud\SDK\ModelArts\V1\Model\NodeFault[]'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * phase  **参数解释**：节点当前状态。 **取值范围**：可选值如下： - Available：节点可用。 - Creating：节点创建中。 - Deleting：节点删除中。 - Abnormal：节点异常。 - Checking: 节点自检中。
    * az  **参数解释**：节点所在的az。 **取值范围**：不涉及。
    * privateIp  **参数解释**：节点的IP地址。 **取值范围**：不涉及。
    * privateIpV6  **参数解释**：节点的IPV6地址。 **取值范围**：不涉及。
    * resources  resources
    * availableResources  availableResources
    * remainingResources  remainingResources
    * abnormalReason  节点异常原因。
    * workloadCount  节点上运行中的工作负载数量。
    * workloadCountByBatch  同一批次超节点内节点上运行中的工作负载数量总和。
    * workloadCountBySpod  同一批次超节点内同一Slice内节点上运行中的工作负载数量总和。
    * fragmentCards  碎片NPU/GPU卡数，节点上使用部分NPU/GPU卡，剩余未使用的卡计入碎片卡数，节点未被使用NPU/GPU的情况不计入碎片卡数。
    * fragmentCardsByBatch  同一批次超节点内节点碎片总和。
    * fragmentCardsBySpod  同一批次超节点内同一Slice内节点碎片总和。
    * plugins  **参数解释**：节点上的插件状态信息。
    * driver  driver
    * os  os
    * taints  **参数解释**：节点上存在的污点。
    * rootVolume  rootVolume
    * dataVolumes  **参数解释**：节点上挂载的数据盘。
    * unschedulable  **参数解释**：节点被调度开关，用于控制是否接受新作业调度。 **取值范围**：可选值如下： - False：默认值，节点可正常调度。 - True：节点不可调度。
    * faults  **参数解释**：节点故障信息
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'phase' => null,
        'az' => null,
        'privateIp' => null,
        'privateIpV6' => null,
        'resources' => null,
        'availableResources' => null,
        'remainingResources' => null,
        'abnormalReason' => null,
        'workloadCount' => 'int32',
        'workloadCountByBatch' => 'int32',
        'workloadCountBySpod' => 'int32',
        'fragmentCards' => null,
        'fragmentCardsByBatch' => null,
        'fragmentCardsBySpod' => null,
        'plugins' => null,
        'driver' => null,
        'os' => null,
        'taints' => null,
        'rootVolume' => null,
        'dataVolumes' => null,
        'unschedulable' => null,
        'faults' => null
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
    * phase  **参数解释**：节点当前状态。 **取值范围**：可选值如下： - Available：节点可用。 - Creating：节点创建中。 - Deleting：节点删除中。 - Abnormal：节点异常。 - Checking: 节点自检中。
    * az  **参数解释**：节点所在的az。 **取值范围**：不涉及。
    * privateIp  **参数解释**：节点的IP地址。 **取值范围**：不涉及。
    * privateIpV6  **参数解释**：节点的IPV6地址。 **取值范围**：不涉及。
    * resources  resources
    * availableResources  availableResources
    * remainingResources  remainingResources
    * abnormalReason  节点异常原因。
    * workloadCount  节点上运行中的工作负载数量。
    * workloadCountByBatch  同一批次超节点内节点上运行中的工作负载数量总和。
    * workloadCountBySpod  同一批次超节点内同一Slice内节点上运行中的工作负载数量总和。
    * fragmentCards  碎片NPU/GPU卡数，节点上使用部分NPU/GPU卡，剩余未使用的卡计入碎片卡数，节点未被使用NPU/GPU的情况不计入碎片卡数。
    * fragmentCardsByBatch  同一批次超节点内节点碎片总和。
    * fragmentCardsBySpod  同一批次超节点内同一Slice内节点碎片总和。
    * plugins  **参数解释**：节点上的插件状态信息。
    * driver  driver
    * os  os
    * taints  **参数解释**：节点上存在的污点。
    * rootVolume  rootVolume
    * dataVolumes  **参数解释**：节点上挂载的数据盘。
    * unschedulable  **参数解释**：节点被调度开关，用于控制是否接受新作业调度。 **取值范围**：可选值如下： - False：默认值，节点可正常调度。 - True：节点不可调度。
    * faults  **参数解释**：节点故障信息
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'phase' => 'phase',
            'az' => 'az',
            'privateIp' => 'privateIp',
            'privateIpV6' => 'privateIpV6',
            'resources' => 'resources',
            'availableResources' => 'availableResources',
            'remainingResources' => 'remainingResources',
            'abnormalReason' => 'abnormalReason',
            'workloadCount' => 'workloadCount',
            'workloadCountByBatch' => 'workloadCountByBatch',
            'workloadCountBySpod' => 'workloadCountBySpod',
            'fragmentCards' => 'fragmentCards',
            'fragmentCardsByBatch' => 'fragmentCardsByBatch',
            'fragmentCardsBySpod' => 'fragmentCardsBySpod',
            'plugins' => 'plugins',
            'driver' => 'driver',
            'os' => 'os',
            'taints' => 'taints',
            'rootVolume' => 'rootVolume',
            'dataVolumes' => 'dataVolumes',
            'unschedulable' => 'unschedulable',
            'faults' => 'faults'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * phase  **参数解释**：节点当前状态。 **取值范围**：可选值如下： - Available：节点可用。 - Creating：节点创建中。 - Deleting：节点删除中。 - Abnormal：节点异常。 - Checking: 节点自检中。
    * az  **参数解释**：节点所在的az。 **取值范围**：不涉及。
    * privateIp  **参数解释**：节点的IP地址。 **取值范围**：不涉及。
    * privateIpV6  **参数解释**：节点的IPV6地址。 **取值范围**：不涉及。
    * resources  resources
    * availableResources  availableResources
    * remainingResources  remainingResources
    * abnormalReason  节点异常原因。
    * workloadCount  节点上运行中的工作负载数量。
    * workloadCountByBatch  同一批次超节点内节点上运行中的工作负载数量总和。
    * workloadCountBySpod  同一批次超节点内同一Slice内节点上运行中的工作负载数量总和。
    * fragmentCards  碎片NPU/GPU卡数，节点上使用部分NPU/GPU卡，剩余未使用的卡计入碎片卡数，节点未被使用NPU/GPU的情况不计入碎片卡数。
    * fragmentCardsByBatch  同一批次超节点内节点碎片总和。
    * fragmentCardsBySpod  同一批次超节点内同一Slice内节点碎片总和。
    * plugins  **参数解释**：节点上的插件状态信息。
    * driver  driver
    * os  os
    * taints  **参数解释**：节点上存在的污点。
    * rootVolume  rootVolume
    * dataVolumes  **参数解释**：节点上挂载的数据盘。
    * unschedulable  **参数解释**：节点被调度开关，用于控制是否接受新作业调度。 **取值范围**：可选值如下： - False：默认值，节点可正常调度。 - True：节点不可调度。
    * faults  **参数解释**：节点故障信息
    *
    * @var string[]
    */
    protected static $setters = [
            'phase' => 'setPhase',
            'az' => 'setAz',
            'privateIp' => 'setPrivateIp',
            'privateIpV6' => 'setPrivateIpV6',
            'resources' => 'setResources',
            'availableResources' => 'setAvailableResources',
            'remainingResources' => 'setRemainingResources',
            'abnormalReason' => 'setAbnormalReason',
            'workloadCount' => 'setWorkloadCount',
            'workloadCountByBatch' => 'setWorkloadCountByBatch',
            'workloadCountBySpod' => 'setWorkloadCountBySpod',
            'fragmentCards' => 'setFragmentCards',
            'fragmentCardsByBatch' => 'setFragmentCardsByBatch',
            'fragmentCardsBySpod' => 'setFragmentCardsBySpod',
            'plugins' => 'setPlugins',
            'driver' => 'setDriver',
            'os' => 'setOs',
            'taints' => 'setTaints',
            'rootVolume' => 'setRootVolume',
            'dataVolumes' => 'setDataVolumes',
            'unschedulable' => 'setUnschedulable',
            'faults' => 'setFaults'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * phase  **参数解释**：节点当前状态。 **取值范围**：可选值如下： - Available：节点可用。 - Creating：节点创建中。 - Deleting：节点删除中。 - Abnormal：节点异常。 - Checking: 节点自检中。
    * az  **参数解释**：节点所在的az。 **取值范围**：不涉及。
    * privateIp  **参数解释**：节点的IP地址。 **取值范围**：不涉及。
    * privateIpV6  **参数解释**：节点的IPV6地址。 **取值范围**：不涉及。
    * resources  resources
    * availableResources  availableResources
    * remainingResources  remainingResources
    * abnormalReason  节点异常原因。
    * workloadCount  节点上运行中的工作负载数量。
    * workloadCountByBatch  同一批次超节点内节点上运行中的工作负载数量总和。
    * workloadCountBySpod  同一批次超节点内同一Slice内节点上运行中的工作负载数量总和。
    * fragmentCards  碎片NPU/GPU卡数，节点上使用部分NPU/GPU卡，剩余未使用的卡计入碎片卡数，节点未被使用NPU/GPU的情况不计入碎片卡数。
    * fragmentCardsByBatch  同一批次超节点内节点碎片总和。
    * fragmentCardsBySpod  同一批次超节点内同一Slice内节点碎片总和。
    * plugins  **参数解释**：节点上的插件状态信息。
    * driver  driver
    * os  os
    * taints  **参数解释**：节点上存在的污点。
    * rootVolume  rootVolume
    * dataVolumes  **参数解释**：节点上挂载的数据盘。
    * unschedulable  **参数解释**：节点被调度开关，用于控制是否接受新作业调度。 **取值范围**：可选值如下： - False：默认值，节点可正常调度。 - True：节点不可调度。
    * faults  **参数解释**：节点故障信息
    *
    * @var string[]
    */
    protected static $getters = [
            'phase' => 'getPhase',
            'az' => 'getAz',
            'privateIp' => 'getPrivateIp',
            'privateIpV6' => 'getPrivateIpV6',
            'resources' => 'getResources',
            'availableResources' => 'getAvailableResources',
            'remainingResources' => 'getRemainingResources',
            'abnormalReason' => 'getAbnormalReason',
            'workloadCount' => 'getWorkloadCount',
            'workloadCountByBatch' => 'getWorkloadCountByBatch',
            'workloadCountBySpod' => 'getWorkloadCountBySpod',
            'fragmentCards' => 'getFragmentCards',
            'fragmentCardsByBatch' => 'getFragmentCardsByBatch',
            'fragmentCardsBySpod' => 'getFragmentCardsBySpod',
            'plugins' => 'getPlugins',
            'driver' => 'getDriver',
            'os' => 'getOs',
            'taints' => 'getTaints',
            'rootVolume' => 'getRootVolume',
            'dataVolumes' => 'getDataVolumes',
            'unschedulable' => 'getUnschedulable',
            'faults' => 'getFaults'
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
        $this->container['phase'] = isset($data['phase']) ? $data['phase'] : null;
        $this->container['az'] = isset($data['az']) ? $data['az'] : null;
        $this->container['privateIp'] = isset($data['privateIp']) ? $data['privateIp'] : null;
        $this->container['privateIpV6'] = isset($data['privateIpV6']) ? $data['privateIpV6'] : null;
        $this->container['resources'] = isset($data['resources']) ? $data['resources'] : null;
        $this->container['availableResources'] = isset($data['availableResources']) ? $data['availableResources'] : null;
        $this->container['remainingResources'] = isset($data['remainingResources']) ? $data['remainingResources'] : null;
        $this->container['abnormalReason'] = isset($data['abnormalReason']) ? $data['abnormalReason'] : null;
        $this->container['workloadCount'] = isset($data['workloadCount']) ? $data['workloadCount'] : null;
        $this->container['workloadCountByBatch'] = isset($data['workloadCountByBatch']) ? $data['workloadCountByBatch'] : null;
        $this->container['workloadCountBySpod'] = isset($data['workloadCountBySpod']) ? $data['workloadCountBySpod'] : null;
        $this->container['fragmentCards'] = isset($data['fragmentCards']) ? $data['fragmentCards'] : null;
        $this->container['fragmentCardsByBatch'] = isset($data['fragmentCardsByBatch']) ? $data['fragmentCardsByBatch'] : null;
        $this->container['fragmentCardsBySpod'] = isset($data['fragmentCardsBySpod']) ? $data['fragmentCardsBySpod'] : null;
        $this->container['plugins'] = isset($data['plugins']) ? $data['plugins'] : null;
        $this->container['driver'] = isset($data['driver']) ? $data['driver'] : null;
        $this->container['os'] = isset($data['os']) ? $data['os'] : null;
        $this->container['taints'] = isset($data['taints']) ? $data['taints'] : null;
        $this->container['rootVolume'] = isset($data['rootVolume']) ? $data['rootVolume'] : null;
        $this->container['dataVolumes'] = isset($data['dataVolumes']) ? $data['dataVolumes'] : null;
        $this->container['unschedulable'] = isset($data['unschedulable']) ? $data['unschedulable'] : null;
        $this->container['faults'] = isset($data['faults']) ? $data['faults'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
        if ($this->container['phase'] === null) {
            $invalidProperties[] = "'phase' can't be null";
        }
        if ($this->container['resources'] === null) {
            $invalidProperties[] = "'resources' can't be null";
        }
        if ($this->container['availableResources'] === null) {
            $invalidProperties[] = "'availableResources' can't be null";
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
    * Gets phase
    *  **参数解释**：节点当前状态。 **取值范围**：可选值如下： - Available：节点可用。 - Creating：节点创建中。 - Deleting：节点删除中。 - Abnormal：节点异常。 - Checking: 节点自检中。
    *
    * @return string
    */
    public function getPhase()
    {
        return $this->container['phase'];
    }

    /**
    * Sets phase
    *
    * @param string $phase **参数解释**：节点当前状态。 **取值范围**：可选值如下： - Available：节点可用。 - Creating：节点创建中。 - Deleting：节点删除中。 - Abnormal：节点异常。 - Checking: 节点自检中。
    *
    * @return $this
    */
    public function setPhase($phase)
    {
        $this->container['phase'] = $phase;
        return $this;
    }

    /**
    * Gets az
    *  **参数解释**：节点所在的az。 **取值范围**：不涉及。
    *
    * @return string|null
    */
    public function getAz()
    {
        return $this->container['az'];
    }

    /**
    * Sets az
    *
    * @param string|null $az **参数解释**：节点所在的az。 **取值范围**：不涉及。
    *
    * @return $this
    */
    public function setAz($az)
    {
        $this->container['az'] = $az;
        return $this;
    }

    /**
    * Gets privateIp
    *  **参数解释**：节点的IP地址。 **取值范围**：不涉及。
    *
    * @return string|null
    */
    public function getPrivateIp()
    {
        return $this->container['privateIp'];
    }

    /**
    * Sets privateIp
    *
    * @param string|null $privateIp **参数解释**：节点的IP地址。 **取值范围**：不涉及。
    *
    * @return $this
    */
    public function setPrivateIp($privateIp)
    {
        $this->container['privateIp'] = $privateIp;
        return $this;
    }

    /**
    * Gets privateIpV6
    *  **参数解释**：节点的IPV6地址。 **取值范围**：不涉及。
    *
    * @return string|null
    */
    public function getPrivateIpV6()
    {
        return $this->container['privateIpV6'];
    }

    /**
    * Sets privateIpV6
    *
    * @param string|null $privateIpV6 **参数解释**：节点的IPV6地址。 **取值范围**：不涉及。
    *
    * @return $this
    */
    public function setPrivateIpV6($privateIpV6)
    {
        $this->container['privateIpV6'] = $privateIpV6;
        return $this;
    }

    /**
    * Gets resources
    *  resources
    *
    * @return \HuaweiCloud\SDK\ModelArts\V1\Model\NodeResource
    */
    public function getResources()
    {
        return $this->container['resources'];
    }

    /**
    * Sets resources
    *
    * @param \HuaweiCloud\SDK\ModelArts\V1\Model\NodeResource $resources resources
    *
    * @return $this
    */
    public function setResources($resources)
    {
        $this->container['resources'] = $resources;
        return $this;
    }

    /**
    * Gets availableResources
    *  availableResources
    *
    * @return \HuaweiCloud\SDK\ModelArts\V1\Model\NodeResource
    */
    public function getAvailableResources()
    {
        return $this->container['availableResources'];
    }

    /**
    * Sets availableResources
    *
    * @param \HuaweiCloud\SDK\ModelArts\V1\Model\NodeResource $availableResources availableResources
    *
    * @return $this
    */
    public function setAvailableResources($availableResources)
    {
        $this->container['availableResources'] = $availableResources;
        return $this;
    }

    /**
    * Gets remainingResources
    *  remainingResources
    *
    * @return \HuaweiCloud\SDK\ModelArts\V1\Model\NodeResource|null
    */
    public function getRemainingResources()
    {
        return $this->container['remainingResources'];
    }

    /**
    * Sets remainingResources
    *
    * @param \HuaweiCloud\SDK\ModelArts\V1\Model\NodeResource|null $remainingResources remainingResources
    *
    * @return $this
    */
    public function setRemainingResources($remainingResources)
    {
        $this->container['remainingResources'] = $remainingResources;
        return $this;
    }

    /**
    * Gets abnormalReason
    *  节点异常原因。
    *
    * @return string|null
    */
    public function getAbnormalReason()
    {
        return $this->container['abnormalReason'];
    }

    /**
    * Sets abnormalReason
    *
    * @param string|null $abnormalReason 节点异常原因。
    *
    * @return $this
    */
    public function setAbnormalReason($abnormalReason)
    {
        $this->container['abnormalReason'] = $abnormalReason;
        return $this;
    }

    /**
    * Gets workloadCount
    *  节点上运行中的工作负载数量。
    *
    * @return int|null
    */
    public function getWorkloadCount()
    {
        return $this->container['workloadCount'];
    }

    /**
    * Sets workloadCount
    *
    * @param int|null $workloadCount 节点上运行中的工作负载数量。
    *
    * @return $this
    */
    public function setWorkloadCount($workloadCount)
    {
        $this->container['workloadCount'] = $workloadCount;
        return $this;
    }

    /**
    * Gets workloadCountByBatch
    *  同一批次超节点内节点上运行中的工作负载数量总和。
    *
    * @return int|null
    */
    public function getWorkloadCountByBatch()
    {
        return $this->container['workloadCountByBatch'];
    }

    /**
    * Sets workloadCountByBatch
    *
    * @param int|null $workloadCountByBatch 同一批次超节点内节点上运行中的工作负载数量总和。
    *
    * @return $this
    */
    public function setWorkloadCountByBatch($workloadCountByBatch)
    {
        $this->container['workloadCountByBatch'] = $workloadCountByBatch;
        return $this;
    }

    /**
    * Gets workloadCountBySpod
    *  同一批次超节点内同一Slice内节点上运行中的工作负载数量总和。
    *
    * @return int|null
    */
    public function getWorkloadCountBySpod()
    {
        return $this->container['workloadCountBySpod'];
    }

    /**
    * Sets workloadCountBySpod
    *
    * @param int|null $workloadCountBySpod 同一批次超节点内同一Slice内节点上运行中的工作负载数量总和。
    *
    * @return $this
    */
    public function setWorkloadCountBySpod($workloadCountBySpod)
    {
        $this->container['workloadCountBySpod'] = $workloadCountBySpod;
        return $this;
    }

    /**
    * Gets fragmentCards
    *  碎片NPU/GPU卡数，节点上使用部分NPU/GPU卡，剩余未使用的卡计入碎片卡数，节点未被使用NPU/GPU的情况不计入碎片卡数。
    *
    * @return string|null
    */
    public function getFragmentCards()
    {
        return $this->container['fragmentCards'];
    }

    /**
    * Sets fragmentCards
    *
    * @param string|null $fragmentCards 碎片NPU/GPU卡数，节点上使用部分NPU/GPU卡，剩余未使用的卡计入碎片卡数，节点未被使用NPU/GPU的情况不计入碎片卡数。
    *
    * @return $this
    */
    public function setFragmentCards($fragmentCards)
    {
        $this->container['fragmentCards'] = $fragmentCards;
        return $this;
    }

    /**
    * Gets fragmentCardsByBatch
    *  同一批次超节点内节点碎片总和。
    *
    * @return string|null
    */
    public function getFragmentCardsByBatch()
    {
        return $this->container['fragmentCardsByBatch'];
    }

    /**
    * Sets fragmentCardsByBatch
    *
    * @param string|null $fragmentCardsByBatch 同一批次超节点内节点碎片总和。
    *
    * @return $this
    */
    public function setFragmentCardsByBatch($fragmentCardsByBatch)
    {
        $this->container['fragmentCardsByBatch'] = $fragmentCardsByBatch;
        return $this;
    }

    /**
    * Gets fragmentCardsBySpod
    *  同一批次超节点内同一Slice内节点碎片总和。
    *
    * @return string|null
    */
    public function getFragmentCardsBySpod()
    {
        return $this->container['fragmentCardsBySpod'];
    }

    /**
    * Sets fragmentCardsBySpod
    *
    * @param string|null $fragmentCardsBySpod 同一批次超节点内同一Slice内节点碎片总和。
    *
    * @return $this
    */
    public function setFragmentCardsBySpod($fragmentCardsBySpod)
    {
        $this->container['fragmentCardsBySpod'] = $fragmentCardsBySpod;
        return $this;
    }

    /**
    * Gets plugins
    *  **参数解释**：节点上的插件状态信息。
    *
    * @return \HuaweiCloud\SDK\ModelArts\V1\Model\NodePluginCondition[]|null
    */
    public function getPlugins()
    {
        return $this->container['plugins'];
    }

    /**
    * Sets plugins
    *
    * @param \HuaweiCloud\SDK\ModelArts\V1\Model\NodePluginCondition[]|null $plugins **参数解释**：节点上的插件状态信息。
    *
    * @return $this
    */
    public function setPlugins($plugins)
    {
        $this->container['plugins'] = $plugins;
        return $this;
    }

    /**
    * Gets driver
    *  driver
    *
    * @return \HuaweiCloud\SDK\ModelArts\V1\Model\NodeDriverStatus|null
    */
    public function getDriver()
    {
        return $this->container['driver'];
    }

    /**
    * Sets driver
    *
    * @param \HuaweiCloud\SDK\ModelArts\V1\Model\NodeDriverStatus|null $driver driver
    *
    * @return $this
    */
    public function setDriver($driver)
    {
        $this->container['driver'] = $driver;
        return $this;
    }

    /**
    * Gets os
    *  os
    *
    * @return \HuaweiCloud\SDK\ModelArts\V1\Model\Osvo|null
    */
    public function getOs()
    {
        return $this->container['os'];
    }

    /**
    * Sets os
    *
    * @param \HuaweiCloud\SDK\ModelArts\V1\Model\Osvo|null $os os
    *
    * @return $this
    */
    public function setOs($os)
    {
        $this->container['os'] = $os;
        return $this;
    }

    /**
    * Gets taints
    *  **参数解释**：节点上存在的污点。
    *
    * @return \HuaweiCloud\SDK\ModelArts\V1\Model\Taint[]|null
    */
    public function getTaints()
    {
        return $this->container['taints'];
    }

    /**
    * Sets taints
    *
    * @param \HuaweiCloud\SDK\ModelArts\V1\Model\Taint[]|null $taints **参数解释**：节点上存在的污点。
    *
    * @return $this
    */
    public function setTaints($taints)
    {
        $this->container['taints'] = $taints;
        return $this;
    }

    /**
    * Gets rootVolume
    *  rootVolume
    *
    * @return \HuaweiCloud\SDK\ModelArts\V1\Model\VolumeVO|null
    */
    public function getRootVolume()
    {
        return $this->container['rootVolume'];
    }

    /**
    * Sets rootVolume
    *
    * @param \HuaweiCloud\SDK\ModelArts\V1\Model\VolumeVO|null $rootVolume rootVolume
    *
    * @return $this
    */
    public function setRootVolume($rootVolume)
    {
        $this->container['rootVolume'] = $rootVolume;
        return $this;
    }

    /**
    * Gets dataVolumes
    *  **参数解释**：节点上挂载的数据盘。
    *
    * @return \HuaweiCloud\SDK\ModelArts\V1\Model\VolumeVO[]|null
    */
    public function getDataVolumes()
    {
        return $this->container['dataVolumes'];
    }

    /**
    * Sets dataVolumes
    *
    * @param \HuaweiCloud\SDK\ModelArts\V1\Model\VolumeVO[]|null $dataVolumes **参数解释**：节点上挂载的数据盘。
    *
    * @return $this
    */
    public function setDataVolumes($dataVolumes)
    {
        $this->container['dataVolumes'] = $dataVolumes;
        return $this;
    }

    /**
    * Gets unschedulable
    *  **参数解释**：节点被调度开关，用于控制是否接受新作业调度。 **取值范围**：可选值如下： - False：默认值，节点可正常调度。 - True：节点不可调度。
    *
    * @return bool|null
    */
    public function getUnschedulable()
    {
        return $this->container['unschedulable'];
    }

    /**
    * Sets unschedulable
    *
    * @param bool|null $unschedulable **参数解释**：节点被调度开关，用于控制是否接受新作业调度。 **取值范围**：可选值如下： - False：默认值，节点可正常调度。 - True：节点不可调度。
    *
    * @return $this
    */
    public function setUnschedulable($unschedulable)
    {
        $this->container['unschedulable'] = $unschedulable;
        return $this;
    }

    /**
    * Gets faults
    *  **参数解释**：节点故障信息
    *
    * @return \HuaweiCloud\SDK\ModelArts\V1\Model\NodeFault[]|null
    */
    public function getFaults()
    {
        return $this->container['faults'];
    }

    /**
    * Sets faults
    *
    * @param \HuaweiCloud\SDK\ModelArts\V1\Model\NodeFault[]|null $faults **参数解释**：节点故障信息
    *
    * @return $this
    */
    public function setFaults($faults)
    {
        $this->container['faults'] = $faults;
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

