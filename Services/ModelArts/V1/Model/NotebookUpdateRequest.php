<?php

namespace HuaweiCloud\SDK\ModelArts\V1\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class NotebookUpdateRequest implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'NotebookUpdateRequest';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * description  **参数解释**：支持更新实例描述信息。 **约束限制**：不涉及。 **取值范围**：长度限制为512字符，不可包含特殊字符<>，缺省值为空。 **默认取值**：不涉及。
    * endpoints  **参数解释**：仅在本地IDE（如PyCharm、VS Code）或SSH客户端接入Notebook。 **约束限制**：仅在本地IDE（如PyCharm、VS Code）或SSH客户端，通过SSH远程接入Notebook实例时需要的相关配置。
    * flavor  **参数解释**：支持变更实例的机器规格。支持变更的规格可以通过本章节的[查询支持可切换规格列表](ShowSwitchableFlavors.xml)的API获取。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    * customSpec  customSpec
    * imageId  **参数解释**：支持更新镜像ID，镜像ID参考[查询支持的镜像列表](ListImage.xml)获取。 **约束限制**：不涉及。 **取值范围**：调用[查询支持的镜像列表](ListImage.xml)接口获取的合法镜像ID列表。 **默认取值**：不涉及。
    * name  **参数解释**：支持更新实例名称。 **约束限制**：不涉及。 **取值范围**：长度限制为128个字符， 支持大小写字母、数字、中划线、下划线和中文，名称可重复。 **默认取值**：不涉及。
    * storageNewSize  **参数解释**：EVS实例支持动态扩充的容量，单位GB。只允许扩容，不允许缩容。 **约束限制**：不涉及。 **取值范围**：最大允许扩容至4096。 **默认取值**：不涉及。
    * hooks  hooks
    * affinity  affinity
    * dewSecretName  **参数解释**：DEW存储的用户AKSK凭据名称。 **参数约束**：当category为OBS时必填，仅支持大小写字母、数字、中划线、下划线，长度 1-64 字符。 **取值范围**：不涉及。 **默认取值**：不涉及。
    * dataVolumes  **参数解释**：扩展存储信息。 **约束限制**：不涉及。
    * publicNetworkConfig  publicNetworkConfig
    * volume  volume
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'description' => 'string',
            'endpoints' => '\HuaweiCloud\SDK\ModelArts\V1\Model\EndpointsReq[]',
            'flavor' => 'string',
            'customSpec' => '\HuaweiCloud\SDK\ModelArts\V1\Model\NotebookCustomSpec',
            'imageId' => 'string',
            'name' => 'string',
            'storageNewSize' => 'int',
            'hooks' => '\HuaweiCloud\SDK\ModelArts\V1\Model\CustomHooks',
            'affinity' => '\HuaweiCloud\SDK\ModelArts\V1\Model\AffinityType',
            'dewSecretName' => 'string',
            'dataVolumes' => '\HuaweiCloud\SDK\ModelArts\V1\Model\VolumeMountRequest[]',
            'publicNetworkConfig' => '\HuaweiCloud\SDK\ModelArts\V1\Model\PublicNetworkConfig',
            'volume' => '\HuaweiCloud\SDK\ModelArts\V1\Model\VolumeUpdateRequest'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * description  **参数解释**：支持更新实例描述信息。 **约束限制**：不涉及。 **取值范围**：长度限制为512字符，不可包含特殊字符<>，缺省值为空。 **默认取值**：不涉及。
    * endpoints  **参数解释**：仅在本地IDE（如PyCharm、VS Code）或SSH客户端接入Notebook。 **约束限制**：仅在本地IDE（如PyCharm、VS Code）或SSH客户端，通过SSH远程接入Notebook实例时需要的相关配置。
    * flavor  **参数解释**：支持变更实例的机器规格。支持变更的规格可以通过本章节的[查询支持可切换规格列表](ShowSwitchableFlavors.xml)的API获取。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    * customSpec  customSpec
    * imageId  **参数解释**：支持更新镜像ID，镜像ID参考[查询支持的镜像列表](ListImage.xml)获取。 **约束限制**：不涉及。 **取值范围**：调用[查询支持的镜像列表](ListImage.xml)接口获取的合法镜像ID列表。 **默认取值**：不涉及。
    * name  **参数解释**：支持更新实例名称。 **约束限制**：不涉及。 **取值范围**：长度限制为128个字符， 支持大小写字母、数字、中划线、下划线和中文，名称可重复。 **默认取值**：不涉及。
    * storageNewSize  **参数解释**：EVS实例支持动态扩充的容量，单位GB。只允许扩容，不允许缩容。 **约束限制**：不涉及。 **取值范围**：最大允许扩容至4096。 **默认取值**：不涉及。
    * hooks  hooks
    * affinity  affinity
    * dewSecretName  **参数解释**：DEW存储的用户AKSK凭据名称。 **参数约束**：当category为OBS时必填，仅支持大小写字母、数字、中划线、下划线，长度 1-64 字符。 **取值范围**：不涉及。 **默认取值**：不涉及。
    * dataVolumes  **参数解释**：扩展存储信息。 **约束限制**：不涉及。
    * publicNetworkConfig  publicNetworkConfig
    * volume  volume
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'description' => null,
        'endpoints' => null,
        'flavor' => null,
        'customSpec' => null,
        'imageId' => null,
        'name' => null,
        'storageNewSize' => 'int32',
        'hooks' => null,
        'affinity' => null,
        'dewSecretName' => null,
        'dataVolumes' => null,
        'publicNetworkConfig' => null,
        'volume' => null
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
    * description  **参数解释**：支持更新实例描述信息。 **约束限制**：不涉及。 **取值范围**：长度限制为512字符，不可包含特殊字符<>，缺省值为空。 **默认取值**：不涉及。
    * endpoints  **参数解释**：仅在本地IDE（如PyCharm、VS Code）或SSH客户端接入Notebook。 **约束限制**：仅在本地IDE（如PyCharm、VS Code）或SSH客户端，通过SSH远程接入Notebook实例时需要的相关配置。
    * flavor  **参数解释**：支持变更实例的机器规格。支持变更的规格可以通过本章节的[查询支持可切换规格列表](ShowSwitchableFlavors.xml)的API获取。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    * customSpec  customSpec
    * imageId  **参数解释**：支持更新镜像ID，镜像ID参考[查询支持的镜像列表](ListImage.xml)获取。 **约束限制**：不涉及。 **取值范围**：调用[查询支持的镜像列表](ListImage.xml)接口获取的合法镜像ID列表。 **默认取值**：不涉及。
    * name  **参数解释**：支持更新实例名称。 **约束限制**：不涉及。 **取值范围**：长度限制为128个字符， 支持大小写字母、数字、中划线、下划线和中文，名称可重复。 **默认取值**：不涉及。
    * storageNewSize  **参数解释**：EVS实例支持动态扩充的容量，单位GB。只允许扩容，不允许缩容。 **约束限制**：不涉及。 **取值范围**：最大允许扩容至4096。 **默认取值**：不涉及。
    * hooks  hooks
    * affinity  affinity
    * dewSecretName  **参数解释**：DEW存储的用户AKSK凭据名称。 **参数约束**：当category为OBS时必填，仅支持大小写字母、数字、中划线、下划线，长度 1-64 字符。 **取值范围**：不涉及。 **默认取值**：不涉及。
    * dataVolumes  **参数解释**：扩展存储信息。 **约束限制**：不涉及。
    * publicNetworkConfig  publicNetworkConfig
    * volume  volume
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'description' => 'description',
            'endpoints' => 'endpoints',
            'flavor' => 'flavor',
            'customSpec' => 'custom_spec',
            'imageId' => 'image_id',
            'name' => 'name',
            'storageNewSize' => 'storage_new_size',
            'hooks' => 'hooks',
            'affinity' => 'affinity',
            'dewSecretName' => 'dew_secret_name',
            'dataVolumes' => 'data_volumes',
            'publicNetworkConfig' => 'public_network_config',
            'volume' => 'volume'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * description  **参数解释**：支持更新实例描述信息。 **约束限制**：不涉及。 **取值范围**：长度限制为512字符，不可包含特殊字符<>，缺省值为空。 **默认取值**：不涉及。
    * endpoints  **参数解释**：仅在本地IDE（如PyCharm、VS Code）或SSH客户端接入Notebook。 **约束限制**：仅在本地IDE（如PyCharm、VS Code）或SSH客户端，通过SSH远程接入Notebook实例时需要的相关配置。
    * flavor  **参数解释**：支持变更实例的机器规格。支持变更的规格可以通过本章节的[查询支持可切换规格列表](ShowSwitchableFlavors.xml)的API获取。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    * customSpec  customSpec
    * imageId  **参数解释**：支持更新镜像ID，镜像ID参考[查询支持的镜像列表](ListImage.xml)获取。 **约束限制**：不涉及。 **取值范围**：调用[查询支持的镜像列表](ListImage.xml)接口获取的合法镜像ID列表。 **默认取值**：不涉及。
    * name  **参数解释**：支持更新实例名称。 **约束限制**：不涉及。 **取值范围**：长度限制为128个字符， 支持大小写字母、数字、中划线、下划线和中文，名称可重复。 **默认取值**：不涉及。
    * storageNewSize  **参数解释**：EVS实例支持动态扩充的容量，单位GB。只允许扩容，不允许缩容。 **约束限制**：不涉及。 **取值范围**：最大允许扩容至4096。 **默认取值**：不涉及。
    * hooks  hooks
    * affinity  affinity
    * dewSecretName  **参数解释**：DEW存储的用户AKSK凭据名称。 **参数约束**：当category为OBS时必填，仅支持大小写字母、数字、中划线、下划线，长度 1-64 字符。 **取值范围**：不涉及。 **默认取值**：不涉及。
    * dataVolumes  **参数解释**：扩展存储信息。 **约束限制**：不涉及。
    * publicNetworkConfig  publicNetworkConfig
    * volume  volume
    *
    * @var string[]
    */
    protected static $setters = [
            'description' => 'setDescription',
            'endpoints' => 'setEndpoints',
            'flavor' => 'setFlavor',
            'customSpec' => 'setCustomSpec',
            'imageId' => 'setImageId',
            'name' => 'setName',
            'storageNewSize' => 'setStorageNewSize',
            'hooks' => 'setHooks',
            'affinity' => 'setAffinity',
            'dewSecretName' => 'setDewSecretName',
            'dataVolumes' => 'setDataVolumes',
            'publicNetworkConfig' => 'setPublicNetworkConfig',
            'volume' => 'setVolume'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * description  **参数解释**：支持更新实例描述信息。 **约束限制**：不涉及。 **取值范围**：长度限制为512字符，不可包含特殊字符<>，缺省值为空。 **默认取值**：不涉及。
    * endpoints  **参数解释**：仅在本地IDE（如PyCharm、VS Code）或SSH客户端接入Notebook。 **约束限制**：仅在本地IDE（如PyCharm、VS Code）或SSH客户端，通过SSH远程接入Notebook实例时需要的相关配置。
    * flavor  **参数解释**：支持变更实例的机器规格。支持变更的规格可以通过本章节的[查询支持可切换规格列表](ShowSwitchableFlavors.xml)的API获取。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    * customSpec  customSpec
    * imageId  **参数解释**：支持更新镜像ID，镜像ID参考[查询支持的镜像列表](ListImage.xml)获取。 **约束限制**：不涉及。 **取值范围**：调用[查询支持的镜像列表](ListImage.xml)接口获取的合法镜像ID列表。 **默认取值**：不涉及。
    * name  **参数解释**：支持更新实例名称。 **约束限制**：不涉及。 **取值范围**：长度限制为128个字符， 支持大小写字母、数字、中划线、下划线和中文，名称可重复。 **默认取值**：不涉及。
    * storageNewSize  **参数解释**：EVS实例支持动态扩充的容量，单位GB。只允许扩容，不允许缩容。 **约束限制**：不涉及。 **取值范围**：最大允许扩容至4096。 **默认取值**：不涉及。
    * hooks  hooks
    * affinity  affinity
    * dewSecretName  **参数解释**：DEW存储的用户AKSK凭据名称。 **参数约束**：当category为OBS时必填，仅支持大小写字母、数字、中划线、下划线，长度 1-64 字符。 **取值范围**：不涉及。 **默认取值**：不涉及。
    * dataVolumes  **参数解释**：扩展存储信息。 **约束限制**：不涉及。
    * publicNetworkConfig  publicNetworkConfig
    * volume  volume
    *
    * @var string[]
    */
    protected static $getters = [
            'description' => 'getDescription',
            'endpoints' => 'getEndpoints',
            'flavor' => 'getFlavor',
            'customSpec' => 'getCustomSpec',
            'imageId' => 'getImageId',
            'name' => 'getName',
            'storageNewSize' => 'getStorageNewSize',
            'hooks' => 'getHooks',
            'affinity' => 'getAffinity',
            'dewSecretName' => 'getDewSecretName',
            'dataVolumes' => 'getDataVolumes',
            'publicNetworkConfig' => 'getPublicNetworkConfig',
            'volume' => 'getVolume'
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
        $this->container['description'] = isset($data['description']) ? $data['description'] : null;
        $this->container['endpoints'] = isset($data['endpoints']) ? $data['endpoints'] : null;
        $this->container['flavor'] = isset($data['flavor']) ? $data['flavor'] : null;
        $this->container['customSpec'] = isset($data['customSpec']) ? $data['customSpec'] : null;
        $this->container['imageId'] = isset($data['imageId']) ? $data['imageId'] : null;
        $this->container['name'] = isset($data['name']) ? $data['name'] : null;
        $this->container['storageNewSize'] = isset($data['storageNewSize']) ? $data['storageNewSize'] : null;
        $this->container['hooks'] = isset($data['hooks']) ? $data['hooks'] : null;
        $this->container['affinity'] = isset($data['affinity']) ? $data['affinity'] : null;
        $this->container['dewSecretName'] = isset($data['dewSecretName']) ? $data['dewSecretName'] : null;
        $this->container['dataVolumes'] = isset($data['dataVolumes']) ? $data['dataVolumes'] : null;
        $this->container['publicNetworkConfig'] = isset($data['publicNetworkConfig']) ? $data['publicNetworkConfig'] : null;
        $this->container['volume'] = isset($data['volume']) ? $data['volume'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
            if (!is_null($this->container['description']) && !preg_match("/^[^<>]{0,512}$/", $this->container['description'])) {
                $invalidProperties[] = "invalid value for 'description', must be conform to the pattern /^[^<>]{0,512}$/.";
            }
            if (!is_null($this->container['flavor']) && !preg_match("/^[a-zA-Z0-9.]{1,128}$/", $this->container['flavor'])) {
                $invalidProperties[] = "invalid value for 'flavor', must be conform to the pattern /^[a-zA-Z0-9.]{1,128}$/.";
            }
            if (!is_null($this->container['imageId']) && !preg_match("/^[0-9a-f]{8}-[0-9a-f]{4}-[1-5][0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/", $this->container['imageId'])) {
                $invalidProperties[] = "invalid value for 'imageId', must be conform to the pattern /^[0-9a-f]{8}-[0-9a-f]{4}-[1-5][0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/.";
            }
            if (!is_null($this->container['name']) && !preg_match("/^[-_a-zA-Z0-9\\u4e00-\\u9fa5]{1,128}$/", $this->container['name'])) {
                $invalidProperties[] = "invalid value for 'name', must be conform to the pattern /^[-_a-zA-Z0-9\\u4e00-\\u9fa5]{1,128}$/.";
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
    * Gets description
    *  **参数解释**：支持更新实例描述信息。 **约束限制**：不涉及。 **取值范围**：长度限制为512字符，不可包含特殊字符<>，缺省值为空。 **默认取值**：不涉及。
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
    * @param string|null $description **参数解释**：支持更新实例描述信息。 **约束限制**：不涉及。 **取值范围**：长度限制为512字符，不可包含特殊字符<>，缺省值为空。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setDescription($description)
    {
        $this->container['description'] = $description;
        return $this;
    }

    /**
    * Gets endpoints
    *  **参数解释**：仅在本地IDE（如PyCharm、VS Code）或SSH客户端接入Notebook。 **约束限制**：仅在本地IDE（如PyCharm、VS Code）或SSH客户端，通过SSH远程接入Notebook实例时需要的相关配置。
    *
    * @return \HuaweiCloud\SDK\ModelArts\V1\Model\EndpointsReq[]|null
    */
    public function getEndpoints()
    {
        return $this->container['endpoints'];
    }

    /**
    * Sets endpoints
    *
    * @param \HuaweiCloud\SDK\ModelArts\V1\Model\EndpointsReq[]|null $endpoints **参数解释**：仅在本地IDE（如PyCharm、VS Code）或SSH客户端接入Notebook。 **约束限制**：仅在本地IDE（如PyCharm、VS Code）或SSH客户端，通过SSH远程接入Notebook实例时需要的相关配置。
    *
    * @return $this
    */
    public function setEndpoints($endpoints)
    {
        $this->container['endpoints'] = $endpoints;
        return $this;
    }

    /**
    * Gets flavor
    *  **参数解释**：支持变更实例的机器规格。支持变更的规格可以通过本章节的[查询支持可切换规格列表](ShowSwitchableFlavors.xml)的API获取。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    *
    * @return string|null
    */
    public function getFlavor()
    {
        return $this->container['flavor'];
    }

    /**
    * Sets flavor
    *
    * @param string|null $flavor **参数解释**：支持变更实例的机器规格。支持变更的规格可以通过本章节的[查询支持可切换规格列表](ShowSwitchableFlavors.xml)的API获取。 **约束限制**：不涉及。 **取值范围**：不涉及。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setFlavor($flavor)
    {
        $this->container['flavor'] = $flavor;
        return $this;
    }

    /**
    * Gets customSpec
    *  customSpec
    *
    * @return \HuaweiCloud\SDK\ModelArts\V1\Model\NotebookCustomSpec|null
    */
    public function getCustomSpec()
    {
        return $this->container['customSpec'];
    }

    /**
    * Sets customSpec
    *
    * @param \HuaweiCloud\SDK\ModelArts\V1\Model\NotebookCustomSpec|null $customSpec customSpec
    *
    * @return $this
    */
    public function setCustomSpec($customSpec)
    {
        $this->container['customSpec'] = $customSpec;
        return $this;
    }

    /**
    * Gets imageId
    *  **参数解释**：支持更新镜像ID，镜像ID参考[查询支持的镜像列表](ListImage.xml)获取。 **约束限制**：不涉及。 **取值范围**：调用[查询支持的镜像列表](ListImage.xml)接口获取的合法镜像ID列表。 **默认取值**：不涉及。
    *
    * @return string|null
    */
    public function getImageId()
    {
        return $this->container['imageId'];
    }

    /**
    * Sets imageId
    *
    * @param string|null $imageId **参数解释**：支持更新镜像ID，镜像ID参考[查询支持的镜像列表](ListImage.xml)获取。 **约束限制**：不涉及。 **取值范围**：调用[查询支持的镜像列表](ListImage.xml)接口获取的合法镜像ID列表。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setImageId($imageId)
    {
        $this->container['imageId'] = $imageId;
        return $this;
    }

    /**
    * Gets name
    *  **参数解释**：支持更新实例名称。 **约束限制**：不涉及。 **取值范围**：长度限制为128个字符， 支持大小写字母、数字、中划线、下划线和中文，名称可重复。 **默认取值**：不涉及。
    *
    * @return string|null
    */
    public function getName()
    {
        return $this->container['name'];
    }

    /**
    * Sets name
    *
    * @param string|null $name **参数解释**：支持更新实例名称。 **约束限制**：不涉及。 **取值范围**：长度限制为128个字符， 支持大小写字母、数字、中划线、下划线和中文，名称可重复。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setName($name)
    {
        $this->container['name'] = $name;
        return $this;
    }

    /**
    * Gets storageNewSize
    *  **参数解释**：EVS实例支持动态扩充的容量，单位GB。只允许扩容，不允许缩容。 **约束限制**：不涉及。 **取值范围**：最大允许扩容至4096。 **默认取值**：不涉及。
    *
    * @return int|null
    */
    public function getStorageNewSize()
    {
        return $this->container['storageNewSize'];
    }

    /**
    * Sets storageNewSize
    *
    * @param int|null $storageNewSize **参数解释**：EVS实例支持动态扩充的容量，单位GB。只允许扩容，不允许缩容。 **约束限制**：不涉及。 **取值范围**：最大允许扩容至4096。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setStorageNewSize($storageNewSize)
    {
        $this->container['storageNewSize'] = $storageNewSize;
        return $this;
    }

    /**
    * Gets hooks
    *  hooks
    *
    * @return \HuaweiCloud\SDK\ModelArts\V1\Model\CustomHooks|null
    */
    public function getHooks()
    {
        return $this->container['hooks'];
    }

    /**
    * Sets hooks
    *
    * @param \HuaweiCloud\SDK\ModelArts\V1\Model\CustomHooks|null $hooks hooks
    *
    * @return $this
    */
    public function setHooks($hooks)
    {
        $this->container['hooks'] = $hooks;
        return $this;
    }

    /**
    * Gets affinity
    *  affinity
    *
    * @return \HuaweiCloud\SDK\ModelArts\V1\Model\AffinityType|null
    */
    public function getAffinity()
    {
        return $this->container['affinity'];
    }

    /**
    * Sets affinity
    *
    * @param \HuaweiCloud\SDK\ModelArts\V1\Model\AffinityType|null $affinity affinity
    *
    * @return $this
    */
    public function setAffinity($affinity)
    {
        $this->container['affinity'] = $affinity;
        return $this;
    }

    /**
    * Gets dewSecretName
    *  **参数解释**：DEW存储的用户AKSK凭据名称。 **参数约束**：当category为OBS时必填，仅支持大小写字母、数字、中划线、下划线，长度 1-64 字符。 **取值范围**：不涉及。 **默认取值**：不涉及。
    *
    * @return string|null
    */
    public function getDewSecretName()
    {
        return $this->container['dewSecretName'];
    }

    /**
    * Sets dewSecretName
    *
    * @param string|null $dewSecretName **参数解释**：DEW存储的用户AKSK凭据名称。 **参数约束**：当category为OBS时必填，仅支持大小写字母、数字、中划线、下划线，长度 1-64 字符。 **取值范围**：不涉及。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setDewSecretName($dewSecretName)
    {
        $this->container['dewSecretName'] = $dewSecretName;
        return $this;
    }

    /**
    * Gets dataVolumes
    *  **参数解释**：扩展存储信息。 **约束限制**：不涉及。
    *
    * @return \HuaweiCloud\SDK\ModelArts\V1\Model\VolumeMountRequest[]|null
    */
    public function getDataVolumes()
    {
        return $this->container['dataVolumes'];
    }

    /**
    * Sets dataVolumes
    *
    * @param \HuaweiCloud\SDK\ModelArts\V1\Model\VolumeMountRequest[]|null $dataVolumes **参数解释**：扩展存储信息。 **约束限制**：不涉及。
    *
    * @return $this
    */
    public function setDataVolumes($dataVolumes)
    {
        $this->container['dataVolumes'] = $dataVolumes;
        return $this;
    }

    /**
    * Gets publicNetworkConfig
    *  publicNetworkConfig
    *
    * @return \HuaweiCloud\SDK\ModelArts\V1\Model\PublicNetworkConfig|null
    */
    public function getPublicNetworkConfig()
    {
        return $this->container['publicNetworkConfig'];
    }

    /**
    * Sets publicNetworkConfig
    *
    * @param \HuaweiCloud\SDK\ModelArts\V1\Model\PublicNetworkConfig|null $publicNetworkConfig publicNetworkConfig
    *
    * @return $this
    */
    public function setPublicNetworkConfig($publicNetworkConfig)
    {
        $this->container['publicNetworkConfig'] = $publicNetworkConfig;
        return $this;
    }

    /**
    * Gets volume
    *  volume
    *
    * @return \HuaweiCloud\SDK\ModelArts\V1\Model\VolumeUpdateRequest|null
    */
    public function getVolume()
    {
        return $this->container['volume'];
    }

    /**
    * Sets volume
    *
    * @param \HuaweiCloud\SDK\ModelArts\V1\Model\VolumeUpdateRequest|null $volume volume
    *
    * @return $this
    */
    public function setVolume($volume)
    {
        $this->container['volume'] = $volume;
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

