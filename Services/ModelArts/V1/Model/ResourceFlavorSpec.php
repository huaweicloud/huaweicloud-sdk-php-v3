<?php

namespace HuaweiCloud\SDK\ModelArts\V1\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class ResourceFlavorSpec implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'ResourceFlavorSpec';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * type  **参数解释**：资源规格类型。 **取值范围**：可选值如下： - Dedicate：物理资源规格。物理资源规格可以创建节点资源。 [- Logical：逻辑资源规格。](tag:hcso)
    * cpuArch  **参数解释**：资源规格实例的计算架构。 **取值范围**：可选值如下： - x86：x86架构。 - arm64：ARM架构。
    * cpu  **参数解释**：资源规格实例的CPU核心数量。 **取值范围**：不涉及。
    * memory  **参数解释**：资源规格实例的内存大小。以Gi为单位。 **取值范围**：不涉及。
    * gpu  gpu
    * npu  npu
    * dataVolume  **参数解释**：资源规格实例的存储资源信息。
    * billingModes  **参数解释**：资源规格支持的计费模式。
    * billingCode  **参数解释**：资源规格计费码。 **取值范围**：不涉及。
    * jobFlavors  **参数解释**：资源规格支持的作业类型列表。
    * dataVolumes  **参数解释**：规格内置的数据盘列表。
    * rootVolume  rootVolume
    * nodeConfigTemplate  **参数解释**：资源规格使用的节点配置模板。 **取值范围**：不涉及。
    * creatingSteps  **参数解释**：资源规格支持按步长创建节点的信息。
    * flavorBootType  **参数解释**：裸金属服务器启动源。 **取值范围**：枚举值如下： - LocalDisk：本地盘 - Volume：云硬盘（快速发放）
    * localDiskDetail  **参数解释**：磁盘物理规格描述信息。 **取值范围**：不涉及。
    * attachableQuantity  attachableQuantity
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'type' => 'string',
            'cpuArch' => 'string',
            'cpu' => 'string',
            'memory' => 'string',
            'gpu' => '\HuaweiCloud\SDK\ModelArts\V1\Model\ResourceFlavorXpu',
            'npu' => '\HuaweiCloud\SDK\ModelArts\V1\Model\ResourceFlavorXpu',
            'dataVolume' => '\HuaweiCloud\SDK\ModelArts\V1\Model\ResourceFlavorSpecDataVolume[]',
            'billingModes' => 'int[]',
            'billingCode' => 'string',
            'jobFlavors' => 'string[]',
            'dataVolumes' => '\HuaweiCloud\SDK\ModelArts\V1\Model\DataVolumeItem[]',
            'rootVolume' => '\HuaweiCloud\SDK\ModelArts\V1\Model\RootVolume',
            'nodeConfigTemplate' => 'string',
            'creatingSteps' => '\HuaweiCloud\SDK\ModelArts\V1\Model\FlavorCreatingStepVO[]',
            'flavorBootType' => 'string',
            'localDiskDetail' => 'string',
            'attachableQuantity' => '\HuaweiCloud\SDK\ModelArts\V1\Model\AttachableQuantityVO'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * type  **参数解释**：资源规格类型。 **取值范围**：可选值如下： - Dedicate：物理资源规格。物理资源规格可以创建节点资源。 [- Logical：逻辑资源规格。](tag:hcso)
    * cpuArch  **参数解释**：资源规格实例的计算架构。 **取值范围**：可选值如下： - x86：x86架构。 - arm64：ARM架构。
    * cpu  **参数解释**：资源规格实例的CPU核心数量。 **取值范围**：不涉及。
    * memory  **参数解释**：资源规格实例的内存大小。以Gi为单位。 **取值范围**：不涉及。
    * gpu  gpu
    * npu  npu
    * dataVolume  **参数解释**：资源规格实例的存储资源信息。
    * billingModes  **参数解释**：资源规格支持的计费模式。
    * billingCode  **参数解释**：资源规格计费码。 **取值范围**：不涉及。
    * jobFlavors  **参数解释**：资源规格支持的作业类型列表。
    * dataVolumes  **参数解释**：规格内置的数据盘列表。
    * rootVolume  rootVolume
    * nodeConfigTemplate  **参数解释**：资源规格使用的节点配置模板。 **取值范围**：不涉及。
    * creatingSteps  **参数解释**：资源规格支持按步长创建节点的信息。
    * flavorBootType  **参数解释**：裸金属服务器启动源。 **取值范围**：枚举值如下： - LocalDisk：本地盘 - Volume：云硬盘（快速发放）
    * localDiskDetail  **参数解释**：磁盘物理规格描述信息。 **取值范围**：不涉及。
    * attachableQuantity  attachableQuantity
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'type' => null,
        'cpuArch' => null,
        'cpu' => null,
        'memory' => null,
        'gpu' => null,
        'npu' => null,
        'dataVolume' => null,
        'billingModes' => 'int32',
        'billingCode' => null,
        'jobFlavors' => null,
        'dataVolumes' => null,
        'rootVolume' => null,
        'nodeConfigTemplate' => null,
        'creatingSteps' => null,
        'flavorBootType' => null,
        'localDiskDetail' => null,
        'attachableQuantity' => null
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
    * type  **参数解释**：资源规格类型。 **取值范围**：可选值如下： - Dedicate：物理资源规格。物理资源规格可以创建节点资源。 [- Logical：逻辑资源规格。](tag:hcso)
    * cpuArch  **参数解释**：资源规格实例的计算架构。 **取值范围**：可选值如下： - x86：x86架构。 - arm64：ARM架构。
    * cpu  **参数解释**：资源规格实例的CPU核心数量。 **取值范围**：不涉及。
    * memory  **参数解释**：资源规格实例的内存大小。以Gi为单位。 **取值范围**：不涉及。
    * gpu  gpu
    * npu  npu
    * dataVolume  **参数解释**：资源规格实例的存储资源信息。
    * billingModes  **参数解释**：资源规格支持的计费模式。
    * billingCode  **参数解释**：资源规格计费码。 **取值范围**：不涉及。
    * jobFlavors  **参数解释**：资源规格支持的作业类型列表。
    * dataVolumes  **参数解释**：规格内置的数据盘列表。
    * rootVolume  rootVolume
    * nodeConfigTemplate  **参数解释**：资源规格使用的节点配置模板。 **取值范围**：不涉及。
    * creatingSteps  **参数解释**：资源规格支持按步长创建节点的信息。
    * flavorBootType  **参数解释**：裸金属服务器启动源。 **取值范围**：枚举值如下： - LocalDisk：本地盘 - Volume：云硬盘（快速发放）
    * localDiskDetail  **参数解释**：磁盘物理规格描述信息。 **取值范围**：不涉及。
    * attachableQuantity  attachableQuantity
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'type' => 'type',
            'cpuArch' => 'cpuArch',
            'cpu' => 'cpu',
            'memory' => 'memory',
            'gpu' => 'gpu',
            'npu' => 'npu',
            'dataVolume' => 'dataVolume',
            'billingModes' => 'billingModes',
            'billingCode' => 'billingCode',
            'jobFlavors' => 'jobFlavors',
            'dataVolumes' => 'dataVolumes',
            'rootVolume' => 'rootVolume',
            'nodeConfigTemplate' => 'nodeConfigTemplate',
            'creatingSteps' => 'creatingSteps',
            'flavorBootType' => 'flavorBootType',
            'localDiskDetail' => 'localDiskDetail',
            'attachableQuantity' => 'attachableQuantity'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * type  **参数解释**：资源规格类型。 **取值范围**：可选值如下： - Dedicate：物理资源规格。物理资源规格可以创建节点资源。 [- Logical：逻辑资源规格。](tag:hcso)
    * cpuArch  **参数解释**：资源规格实例的计算架构。 **取值范围**：可选值如下： - x86：x86架构。 - arm64：ARM架构。
    * cpu  **参数解释**：资源规格实例的CPU核心数量。 **取值范围**：不涉及。
    * memory  **参数解释**：资源规格实例的内存大小。以Gi为单位。 **取值范围**：不涉及。
    * gpu  gpu
    * npu  npu
    * dataVolume  **参数解释**：资源规格实例的存储资源信息。
    * billingModes  **参数解释**：资源规格支持的计费模式。
    * billingCode  **参数解释**：资源规格计费码。 **取值范围**：不涉及。
    * jobFlavors  **参数解释**：资源规格支持的作业类型列表。
    * dataVolumes  **参数解释**：规格内置的数据盘列表。
    * rootVolume  rootVolume
    * nodeConfigTemplate  **参数解释**：资源规格使用的节点配置模板。 **取值范围**：不涉及。
    * creatingSteps  **参数解释**：资源规格支持按步长创建节点的信息。
    * flavorBootType  **参数解释**：裸金属服务器启动源。 **取值范围**：枚举值如下： - LocalDisk：本地盘 - Volume：云硬盘（快速发放）
    * localDiskDetail  **参数解释**：磁盘物理规格描述信息。 **取值范围**：不涉及。
    * attachableQuantity  attachableQuantity
    *
    * @var string[]
    */
    protected static $setters = [
            'type' => 'setType',
            'cpuArch' => 'setCpuArch',
            'cpu' => 'setCpu',
            'memory' => 'setMemory',
            'gpu' => 'setGpu',
            'npu' => 'setNpu',
            'dataVolume' => 'setDataVolume',
            'billingModes' => 'setBillingModes',
            'billingCode' => 'setBillingCode',
            'jobFlavors' => 'setJobFlavors',
            'dataVolumes' => 'setDataVolumes',
            'rootVolume' => 'setRootVolume',
            'nodeConfigTemplate' => 'setNodeConfigTemplate',
            'creatingSteps' => 'setCreatingSteps',
            'flavorBootType' => 'setFlavorBootType',
            'localDiskDetail' => 'setLocalDiskDetail',
            'attachableQuantity' => 'setAttachableQuantity'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * type  **参数解释**：资源规格类型。 **取值范围**：可选值如下： - Dedicate：物理资源规格。物理资源规格可以创建节点资源。 [- Logical：逻辑资源规格。](tag:hcso)
    * cpuArch  **参数解释**：资源规格实例的计算架构。 **取值范围**：可选值如下： - x86：x86架构。 - arm64：ARM架构。
    * cpu  **参数解释**：资源规格实例的CPU核心数量。 **取值范围**：不涉及。
    * memory  **参数解释**：资源规格实例的内存大小。以Gi为单位。 **取值范围**：不涉及。
    * gpu  gpu
    * npu  npu
    * dataVolume  **参数解释**：资源规格实例的存储资源信息。
    * billingModes  **参数解释**：资源规格支持的计费模式。
    * billingCode  **参数解释**：资源规格计费码。 **取值范围**：不涉及。
    * jobFlavors  **参数解释**：资源规格支持的作业类型列表。
    * dataVolumes  **参数解释**：规格内置的数据盘列表。
    * rootVolume  rootVolume
    * nodeConfigTemplate  **参数解释**：资源规格使用的节点配置模板。 **取值范围**：不涉及。
    * creatingSteps  **参数解释**：资源规格支持按步长创建节点的信息。
    * flavorBootType  **参数解释**：裸金属服务器启动源。 **取值范围**：枚举值如下： - LocalDisk：本地盘 - Volume：云硬盘（快速发放）
    * localDiskDetail  **参数解释**：磁盘物理规格描述信息。 **取值范围**：不涉及。
    * attachableQuantity  attachableQuantity
    *
    * @var string[]
    */
    protected static $getters = [
            'type' => 'getType',
            'cpuArch' => 'getCpuArch',
            'cpu' => 'getCpu',
            'memory' => 'getMemory',
            'gpu' => 'getGpu',
            'npu' => 'getNpu',
            'dataVolume' => 'getDataVolume',
            'billingModes' => 'getBillingModes',
            'billingCode' => 'getBillingCode',
            'jobFlavors' => 'getJobFlavors',
            'dataVolumes' => 'getDataVolumes',
            'rootVolume' => 'getRootVolume',
            'nodeConfigTemplate' => 'getNodeConfigTemplate',
            'creatingSteps' => 'getCreatingSteps',
            'flavorBootType' => 'getFlavorBootType',
            'localDiskDetail' => 'getLocalDiskDetail',
            'attachableQuantity' => 'getAttachableQuantity'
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
    const FLAVOR_BOOT_TYPE_LOCAL_DISK = 'LocalDisk';
    const FLAVOR_BOOT_TYPE_VOLUME = 'Volume';
    

    /**
    * Gets allowable values of the enum
    *
    * @return string[]
    */
    public function getFlavorBootTypeAllowableValues()
    {
        return [
            self::FLAVOR_BOOT_TYPE_LOCAL_DISK,
            self::FLAVOR_BOOT_TYPE_VOLUME,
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
        $this->container['type'] = isset($data['type']) ? $data['type'] : null;
        $this->container['cpuArch'] = isset($data['cpuArch']) ? $data['cpuArch'] : null;
        $this->container['cpu'] = isset($data['cpu']) ? $data['cpu'] : null;
        $this->container['memory'] = isset($data['memory']) ? $data['memory'] : null;
        $this->container['gpu'] = isset($data['gpu']) ? $data['gpu'] : null;
        $this->container['npu'] = isset($data['npu']) ? $data['npu'] : null;
        $this->container['dataVolume'] = isset($data['dataVolume']) ? $data['dataVolume'] : null;
        $this->container['billingModes'] = isset($data['billingModes']) ? $data['billingModes'] : null;
        $this->container['billingCode'] = isset($data['billingCode']) ? $data['billingCode'] : null;
        $this->container['jobFlavors'] = isset($data['jobFlavors']) ? $data['jobFlavors'] : null;
        $this->container['dataVolumes'] = isset($data['dataVolumes']) ? $data['dataVolumes'] : null;
        $this->container['rootVolume'] = isset($data['rootVolume']) ? $data['rootVolume'] : null;
        $this->container['nodeConfigTemplate'] = isset($data['nodeConfigTemplate']) ? $data['nodeConfigTemplate'] : null;
        $this->container['creatingSteps'] = isset($data['creatingSteps']) ? $data['creatingSteps'] : null;
        $this->container['flavorBootType'] = isset($data['flavorBootType']) ? $data['flavorBootType'] : null;
        $this->container['localDiskDetail'] = isset($data['localDiskDetail']) ? $data['localDiskDetail'] : null;
        $this->container['attachableQuantity'] = isset($data['attachableQuantity']) ? $data['attachableQuantity'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
            $allowedValues = $this->getFlavorBootTypeAllowableValues();
                if (!is_null($this->container['flavorBootType']) && !in_array($this->container['flavorBootType'], $allowedValues, true)) {
                $invalidProperties[] = sprintf(
                "invalid value for 'flavorBootType', must be one of '%s'",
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
    * Gets type
    *  **参数解释**：资源规格类型。 **取值范围**：可选值如下： - Dedicate：物理资源规格。物理资源规格可以创建节点资源。 [- Logical：逻辑资源规格。](tag:hcso)
    *
    * @return string|null
    */
    public function getType()
    {
        return $this->container['type'];
    }

    /**
    * Sets type
    *
    * @param string|null $type **参数解释**：资源规格类型。 **取值范围**：可选值如下： - Dedicate：物理资源规格。物理资源规格可以创建节点资源。 [- Logical：逻辑资源规格。](tag:hcso)
    *
    * @return $this
    */
    public function setType($type)
    {
        $this->container['type'] = $type;
        return $this;
    }

    /**
    * Gets cpuArch
    *  **参数解释**：资源规格实例的计算架构。 **取值范围**：可选值如下： - x86：x86架构。 - arm64：ARM架构。
    *
    * @return string|null
    */
    public function getCpuArch()
    {
        return $this->container['cpuArch'];
    }

    /**
    * Sets cpuArch
    *
    * @param string|null $cpuArch **参数解释**：资源规格实例的计算架构。 **取值范围**：可选值如下： - x86：x86架构。 - arm64：ARM架构。
    *
    * @return $this
    */
    public function setCpuArch($cpuArch)
    {
        $this->container['cpuArch'] = $cpuArch;
        return $this;
    }

    /**
    * Gets cpu
    *  **参数解释**：资源规格实例的CPU核心数量。 **取值范围**：不涉及。
    *
    * @return string|null
    */
    public function getCpu()
    {
        return $this->container['cpu'];
    }

    /**
    * Sets cpu
    *
    * @param string|null $cpu **参数解释**：资源规格实例的CPU核心数量。 **取值范围**：不涉及。
    *
    * @return $this
    */
    public function setCpu($cpu)
    {
        $this->container['cpu'] = $cpu;
        return $this;
    }

    /**
    * Gets memory
    *  **参数解释**：资源规格实例的内存大小。以Gi为单位。 **取值范围**：不涉及。
    *
    * @return string|null
    */
    public function getMemory()
    {
        return $this->container['memory'];
    }

    /**
    * Sets memory
    *
    * @param string|null $memory **参数解释**：资源规格实例的内存大小。以Gi为单位。 **取值范围**：不涉及。
    *
    * @return $this
    */
    public function setMemory($memory)
    {
        $this->container['memory'] = $memory;
        return $this;
    }

    /**
    * Gets gpu
    *  gpu
    *
    * @return \HuaweiCloud\SDK\ModelArts\V1\Model\ResourceFlavorXpu|null
    */
    public function getGpu()
    {
        return $this->container['gpu'];
    }

    /**
    * Sets gpu
    *
    * @param \HuaweiCloud\SDK\ModelArts\V1\Model\ResourceFlavorXpu|null $gpu gpu
    *
    * @return $this
    */
    public function setGpu($gpu)
    {
        $this->container['gpu'] = $gpu;
        return $this;
    }

    /**
    * Gets npu
    *  npu
    *
    * @return \HuaweiCloud\SDK\ModelArts\V1\Model\ResourceFlavorXpu|null
    */
    public function getNpu()
    {
        return $this->container['npu'];
    }

    /**
    * Sets npu
    *
    * @param \HuaweiCloud\SDK\ModelArts\V1\Model\ResourceFlavorXpu|null $npu npu
    *
    * @return $this
    */
    public function setNpu($npu)
    {
        $this->container['npu'] = $npu;
        return $this;
    }

    /**
    * Gets dataVolume
    *  **参数解释**：资源规格实例的存储资源信息。
    *
    * @return \HuaweiCloud\SDK\ModelArts\V1\Model\ResourceFlavorSpecDataVolume[]|null
    */
    public function getDataVolume()
    {
        return $this->container['dataVolume'];
    }

    /**
    * Sets dataVolume
    *
    * @param \HuaweiCloud\SDK\ModelArts\V1\Model\ResourceFlavorSpecDataVolume[]|null $dataVolume **参数解释**：资源规格实例的存储资源信息。
    *
    * @return $this
    */
    public function setDataVolume($dataVolume)
    {
        $this->container['dataVolume'] = $dataVolume;
        return $this;
    }

    /**
    * Gets billingModes
    *  **参数解释**：资源规格支持的计费模式。
    *
    * @return int[]|null
    */
    public function getBillingModes()
    {
        return $this->container['billingModes'];
    }

    /**
    * Sets billingModes
    *
    * @param int[]|null $billingModes **参数解释**：资源规格支持的计费模式。
    *
    * @return $this
    */
    public function setBillingModes($billingModes)
    {
        $this->container['billingModes'] = $billingModes;
        return $this;
    }

    /**
    * Gets billingCode
    *  **参数解释**：资源规格计费码。 **取值范围**：不涉及。
    *
    * @return string|null
    */
    public function getBillingCode()
    {
        return $this->container['billingCode'];
    }

    /**
    * Sets billingCode
    *
    * @param string|null $billingCode **参数解释**：资源规格计费码。 **取值范围**：不涉及。
    *
    * @return $this
    */
    public function setBillingCode($billingCode)
    {
        $this->container['billingCode'] = $billingCode;
        return $this;
    }

    /**
    * Gets jobFlavors
    *  **参数解释**：资源规格支持的作业类型列表。
    *
    * @return string[]|null
    */
    public function getJobFlavors()
    {
        return $this->container['jobFlavors'];
    }

    /**
    * Sets jobFlavors
    *
    * @param string[]|null $jobFlavors **参数解释**：资源规格支持的作业类型列表。
    *
    * @return $this
    */
    public function setJobFlavors($jobFlavors)
    {
        $this->container['jobFlavors'] = $jobFlavors;
        return $this;
    }

    /**
    * Gets dataVolumes
    *  **参数解释**：规格内置的数据盘列表。
    *
    * @return \HuaweiCloud\SDK\ModelArts\V1\Model\DataVolumeItem[]|null
    */
    public function getDataVolumes()
    {
        return $this->container['dataVolumes'];
    }

    /**
    * Sets dataVolumes
    *
    * @param \HuaweiCloud\SDK\ModelArts\V1\Model\DataVolumeItem[]|null $dataVolumes **参数解释**：规格内置的数据盘列表。
    *
    * @return $this
    */
    public function setDataVolumes($dataVolumes)
    {
        $this->container['dataVolumes'] = $dataVolumes;
        return $this;
    }

    /**
    * Gets rootVolume
    *  rootVolume
    *
    * @return \HuaweiCloud\SDK\ModelArts\V1\Model\RootVolume|null
    */
    public function getRootVolume()
    {
        return $this->container['rootVolume'];
    }

    /**
    * Sets rootVolume
    *
    * @param \HuaweiCloud\SDK\ModelArts\V1\Model\RootVolume|null $rootVolume rootVolume
    *
    * @return $this
    */
    public function setRootVolume($rootVolume)
    {
        $this->container['rootVolume'] = $rootVolume;
        return $this;
    }

    /**
    * Gets nodeConfigTemplate
    *  **参数解释**：资源规格使用的节点配置模板。 **取值范围**：不涉及。
    *
    * @return string|null
    */
    public function getNodeConfigTemplate()
    {
        return $this->container['nodeConfigTemplate'];
    }

    /**
    * Sets nodeConfigTemplate
    *
    * @param string|null $nodeConfigTemplate **参数解释**：资源规格使用的节点配置模板。 **取值范围**：不涉及。
    *
    * @return $this
    */
    public function setNodeConfigTemplate($nodeConfigTemplate)
    {
        $this->container['nodeConfigTemplate'] = $nodeConfigTemplate;
        return $this;
    }

    /**
    * Gets creatingSteps
    *  **参数解释**：资源规格支持按步长创建节点的信息。
    *
    * @return \HuaweiCloud\SDK\ModelArts\V1\Model\FlavorCreatingStepVO[]|null
    */
    public function getCreatingSteps()
    {
        return $this->container['creatingSteps'];
    }

    /**
    * Sets creatingSteps
    *
    * @param \HuaweiCloud\SDK\ModelArts\V1\Model\FlavorCreatingStepVO[]|null $creatingSteps **参数解释**：资源规格支持按步长创建节点的信息。
    *
    * @return $this
    */
    public function setCreatingSteps($creatingSteps)
    {
        $this->container['creatingSteps'] = $creatingSteps;
        return $this;
    }

    /**
    * Gets flavorBootType
    *  **参数解释**：裸金属服务器启动源。 **取值范围**：枚举值如下： - LocalDisk：本地盘 - Volume：云硬盘（快速发放）
    *
    * @return string|null
    */
    public function getFlavorBootType()
    {
        return $this->container['flavorBootType'];
    }

    /**
    * Sets flavorBootType
    *
    * @param string|null $flavorBootType **参数解释**：裸金属服务器启动源。 **取值范围**：枚举值如下： - LocalDisk：本地盘 - Volume：云硬盘（快速发放）
    *
    * @return $this
    */
    public function setFlavorBootType($flavorBootType)
    {
        $this->container['flavorBootType'] = $flavorBootType;
        return $this;
    }

    /**
    * Gets localDiskDetail
    *  **参数解释**：磁盘物理规格描述信息。 **取值范围**：不涉及。
    *
    * @return string|null
    */
    public function getLocalDiskDetail()
    {
        return $this->container['localDiskDetail'];
    }

    /**
    * Sets localDiskDetail
    *
    * @param string|null $localDiskDetail **参数解释**：磁盘物理规格描述信息。 **取值范围**：不涉及。
    *
    * @return $this
    */
    public function setLocalDiskDetail($localDiskDetail)
    {
        $this->container['localDiskDetail'] = $localDiskDetail;
        return $this;
    }

    /**
    * Gets attachableQuantity
    *  attachableQuantity
    *
    * @return \HuaweiCloud\SDK\ModelArts\V1\Model\AttachableQuantityVO|null
    */
    public function getAttachableQuantity()
    {
        return $this->container['attachableQuantity'];
    }

    /**
    * Sets attachableQuantity
    *
    * @param \HuaweiCloud\SDK\ModelArts\V1\Model\AttachableQuantityVO|null $attachableQuantity attachableQuantity
    *
    * @return $this
    */
    public function setAttachableQuantity($attachableQuantity)
    {
        $this->container['attachableQuantity'] = $attachableQuantity;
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

