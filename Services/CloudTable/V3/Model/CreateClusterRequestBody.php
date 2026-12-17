<?php

namespace HuaweiCloud\SDK\CloudTable\V3\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class CreateClusterRequestBody implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'CreateClusterRequestBody';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * clusterName  **参数解释**：集群名称。 **约束限制**：必选，不允许空白；创建后不可修改；名称会用作主机名，因此不允许包含下划线。 **取值范围**：长度 4-64 个字符，以字母开头，只允许字母、数字和连字符。 **默认取值**：不涉及。
    * datastore  datastore
    * availabilityZone  **参数解释**：集群所在可用区，多可用区部署时用逗号分隔多个可用区编码。 **约束限制**：必选，不允许空白；取值必须是当前 region 下已纳管的可用区。 本接口不支持指定节点级可用区，多可用区部署时节点落位由控制台编排，开放 API 侧按控制台使用的可用区编码传入。 **取值范围**：单个可用区编码，或多个以逗号分隔的可用区编码；编码以字母开头，只含字母、数字、点、下划线和连字符。 **默认取值**：不涉及。
    * nics  网络信息列表。
    * clusterInfo  clusterInfo
    * enterpriseProjectId  **参数解释**：企业项目ID。 **约束限制**：可选。个人账号无企业项目时无需传入；取值须为已存在的企业项目ID。 **取值范围**：长度 0-255，匹配 ^[a-zA-Z0-9_-]{0,255}$；取 0 表示 default 企业项目。 **默认取值**：0，即 default 企业项目。
    * vpcId  **参数解释**：虚拟私有云ID。 **约束限制**：必选，不允许空白；须为 UUID 且在当前账号下真实存在，否则返回 VPC 不存在。 **取值范围**：UUID 字符串。 **默认取值**：不涉及。
    * dbuserpwd  **参数解释**：数据库管理员账号 admin 的初始密码，由调用方在创建集群时设置。 **约束限制**：doris、starrocks、clickhouse 必选，必须同时包含大写字母、小写字母、数字， 以及 $ @ ! % * ? & . _ { } ( ) + = ^ < > 中的至少一个特殊字符； hbase 引擎无需传入。 **取值范围**：长度 8-16 个字符。 **默认取值**：不涉及。
    * tags  标签列表。创建集群时最多 20 个，创建接口会校验数量、键是否重复以及键值的长度与字符集。 键名不能以 _sys_ 开头。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'clusterName' => 'string',
            'datastore' => '\HuaweiCloud\SDK\CloudTable\V3\Model\Datastore',
            'availabilityZone' => 'string',
            'nics' => '\HuaweiCloud\SDK\CloudTable\V3\Model\Nics[]',
            'clusterInfo' => '\HuaweiCloud\SDK\CloudTable\V3\Model\ClusterInfoBody',
            'enterpriseProjectId' => 'string',
            'vpcId' => 'string',
            'dbuserpwd' => 'string',
            'tags' => '\HuaweiCloud\SDK\CloudTable\V3\Model\ResourceTag[]'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * clusterName  **参数解释**：集群名称。 **约束限制**：必选，不允许空白；创建后不可修改；名称会用作主机名，因此不允许包含下划线。 **取值范围**：长度 4-64 个字符，以字母开头，只允许字母、数字和连字符。 **默认取值**：不涉及。
    * datastore  datastore
    * availabilityZone  **参数解释**：集群所在可用区，多可用区部署时用逗号分隔多个可用区编码。 **约束限制**：必选，不允许空白；取值必须是当前 region 下已纳管的可用区。 本接口不支持指定节点级可用区，多可用区部署时节点落位由控制台编排，开放 API 侧按控制台使用的可用区编码传入。 **取值范围**：单个可用区编码，或多个以逗号分隔的可用区编码；编码以字母开头，只含字母、数字、点、下划线和连字符。 **默认取值**：不涉及。
    * nics  网络信息列表。
    * clusterInfo  clusterInfo
    * enterpriseProjectId  **参数解释**：企业项目ID。 **约束限制**：可选。个人账号无企业项目时无需传入；取值须为已存在的企业项目ID。 **取值范围**：长度 0-255，匹配 ^[a-zA-Z0-9_-]{0,255}$；取 0 表示 default 企业项目。 **默认取值**：0，即 default 企业项目。
    * vpcId  **参数解释**：虚拟私有云ID。 **约束限制**：必选，不允许空白；须为 UUID 且在当前账号下真实存在，否则返回 VPC 不存在。 **取值范围**：UUID 字符串。 **默认取值**：不涉及。
    * dbuserpwd  **参数解释**：数据库管理员账号 admin 的初始密码，由调用方在创建集群时设置。 **约束限制**：doris、starrocks、clickhouse 必选，必须同时包含大写字母、小写字母、数字， 以及 $ @ ! % * ? & . _ { } ( ) + = ^ < > 中的至少一个特殊字符； hbase 引擎无需传入。 **取值范围**：长度 8-16 个字符。 **默认取值**：不涉及。
    * tags  标签列表。创建集群时最多 20 个，创建接口会校验数量、键是否重复以及键值的长度与字符集。 键名不能以 _sys_ 开头。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'clusterName' => null,
        'datastore' => null,
        'availabilityZone' => null,
        'nics' => null,
        'clusterInfo' => null,
        'enterpriseProjectId' => null,
        'vpcId' => null,
        'dbuserpwd' => null,
        'tags' => null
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
    * clusterName  **参数解释**：集群名称。 **约束限制**：必选，不允许空白；创建后不可修改；名称会用作主机名，因此不允许包含下划线。 **取值范围**：长度 4-64 个字符，以字母开头，只允许字母、数字和连字符。 **默认取值**：不涉及。
    * datastore  datastore
    * availabilityZone  **参数解释**：集群所在可用区，多可用区部署时用逗号分隔多个可用区编码。 **约束限制**：必选，不允许空白；取值必须是当前 region 下已纳管的可用区。 本接口不支持指定节点级可用区，多可用区部署时节点落位由控制台编排，开放 API 侧按控制台使用的可用区编码传入。 **取值范围**：单个可用区编码，或多个以逗号分隔的可用区编码；编码以字母开头，只含字母、数字、点、下划线和连字符。 **默认取值**：不涉及。
    * nics  网络信息列表。
    * clusterInfo  clusterInfo
    * enterpriseProjectId  **参数解释**：企业项目ID。 **约束限制**：可选。个人账号无企业项目时无需传入；取值须为已存在的企业项目ID。 **取值范围**：长度 0-255，匹配 ^[a-zA-Z0-9_-]{0,255}$；取 0 表示 default 企业项目。 **默认取值**：0，即 default 企业项目。
    * vpcId  **参数解释**：虚拟私有云ID。 **约束限制**：必选，不允许空白；须为 UUID 且在当前账号下真实存在，否则返回 VPC 不存在。 **取值范围**：UUID 字符串。 **默认取值**：不涉及。
    * dbuserpwd  **参数解释**：数据库管理员账号 admin 的初始密码，由调用方在创建集群时设置。 **约束限制**：doris、starrocks、clickhouse 必选，必须同时包含大写字母、小写字母、数字， 以及 $ @ ! % * ? & . _ { } ( ) + = ^ < > 中的至少一个特殊字符； hbase 引擎无需传入。 **取值范围**：长度 8-16 个字符。 **默认取值**：不涉及。
    * tags  标签列表。创建集群时最多 20 个，创建接口会校验数量、键是否重复以及键值的长度与字符集。 键名不能以 _sys_ 开头。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'clusterName' => 'cluster_name',
            'datastore' => 'datastore',
            'availabilityZone' => 'availability_zone',
            'nics' => 'nics',
            'clusterInfo' => 'cluster_info',
            'enterpriseProjectId' => 'enterprise_project_id',
            'vpcId' => 'vpc_id',
            'dbuserpwd' => 'dbuserpwd',
            'tags' => 'tags'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * clusterName  **参数解释**：集群名称。 **约束限制**：必选，不允许空白；创建后不可修改；名称会用作主机名，因此不允许包含下划线。 **取值范围**：长度 4-64 个字符，以字母开头，只允许字母、数字和连字符。 **默认取值**：不涉及。
    * datastore  datastore
    * availabilityZone  **参数解释**：集群所在可用区，多可用区部署时用逗号分隔多个可用区编码。 **约束限制**：必选，不允许空白；取值必须是当前 region 下已纳管的可用区。 本接口不支持指定节点级可用区，多可用区部署时节点落位由控制台编排，开放 API 侧按控制台使用的可用区编码传入。 **取值范围**：单个可用区编码，或多个以逗号分隔的可用区编码；编码以字母开头，只含字母、数字、点、下划线和连字符。 **默认取值**：不涉及。
    * nics  网络信息列表。
    * clusterInfo  clusterInfo
    * enterpriseProjectId  **参数解释**：企业项目ID。 **约束限制**：可选。个人账号无企业项目时无需传入；取值须为已存在的企业项目ID。 **取值范围**：长度 0-255，匹配 ^[a-zA-Z0-9_-]{0,255}$；取 0 表示 default 企业项目。 **默认取值**：0，即 default 企业项目。
    * vpcId  **参数解释**：虚拟私有云ID。 **约束限制**：必选，不允许空白；须为 UUID 且在当前账号下真实存在，否则返回 VPC 不存在。 **取值范围**：UUID 字符串。 **默认取值**：不涉及。
    * dbuserpwd  **参数解释**：数据库管理员账号 admin 的初始密码，由调用方在创建集群时设置。 **约束限制**：doris、starrocks、clickhouse 必选，必须同时包含大写字母、小写字母、数字， 以及 $ @ ! % * ? & . _ { } ( ) + = ^ < > 中的至少一个特殊字符； hbase 引擎无需传入。 **取值范围**：长度 8-16 个字符。 **默认取值**：不涉及。
    * tags  标签列表。创建集群时最多 20 个，创建接口会校验数量、键是否重复以及键值的长度与字符集。 键名不能以 _sys_ 开头。
    *
    * @var string[]
    */
    protected static $setters = [
            'clusterName' => 'setClusterName',
            'datastore' => 'setDatastore',
            'availabilityZone' => 'setAvailabilityZone',
            'nics' => 'setNics',
            'clusterInfo' => 'setClusterInfo',
            'enterpriseProjectId' => 'setEnterpriseProjectId',
            'vpcId' => 'setVpcId',
            'dbuserpwd' => 'setDbuserpwd',
            'tags' => 'setTags'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * clusterName  **参数解释**：集群名称。 **约束限制**：必选，不允许空白；创建后不可修改；名称会用作主机名，因此不允许包含下划线。 **取值范围**：长度 4-64 个字符，以字母开头，只允许字母、数字和连字符。 **默认取值**：不涉及。
    * datastore  datastore
    * availabilityZone  **参数解释**：集群所在可用区，多可用区部署时用逗号分隔多个可用区编码。 **约束限制**：必选，不允许空白；取值必须是当前 region 下已纳管的可用区。 本接口不支持指定节点级可用区，多可用区部署时节点落位由控制台编排，开放 API 侧按控制台使用的可用区编码传入。 **取值范围**：单个可用区编码，或多个以逗号分隔的可用区编码；编码以字母开头，只含字母、数字、点、下划线和连字符。 **默认取值**：不涉及。
    * nics  网络信息列表。
    * clusterInfo  clusterInfo
    * enterpriseProjectId  **参数解释**：企业项目ID。 **约束限制**：可选。个人账号无企业项目时无需传入；取值须为已存在的企业项目ID。 **取值范围**：长度 0-255，匹配 ^[a-zA-Z0-9_-]{0,255}$；取 0 表示 default 企业项目。 **默认取值**：0，即 default 企业项目。
    * vpcId  **参数解释**：虚拟私有云ID。 **约束限制**：必选，不允许空白；须为 UUID 且在当前账号下真实存在，否则返回 VPC 不存在。 **取值范围**：UUID 字符串。 **默认取值**：不涉及。
    * dbuserpwd  **参数解释**：数据库管理员账号 admin 的初始密码，由调用方在创建集群时设置。 **约束限制**：doris、starrocks、clickhouse 必选，必须同时包含大写字母、小写字母、数字， 以及 $ @ ! % * ? & . _ { } ( ) + = ^ < > 中的至少一个特殊字符； hbase 引擎无需传入。 **取值范围**：长度 8-16 个字符。 **默认取值**：不涉及。
    * tags  标签列表。创建集群时最多 20 个，创建接口会校验数量、键是否重复以及键值的长度与字符集。 键名不能以 _sys_ 开头。
    *
    * @var string[]
    */
    protected static $getters = [
            'clusterName' => 'getClusterName',
            'datastore' => 'getDatastore',
            'availabilityZone' => 'getAvailabilityZone',
            'nics' => 'getNics',
            'clusterInfo' => 'getClusterInfo',
            'enterpriseProjectId' => 'getEnterpriseProjectId',
            'vpcId' => 'getVpcId',
            'dbuserpwd' => 'getDbuserpwd',
            'tags' => 'getTags'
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
        $this->container['clusterName'] = isset($data['clusterName']) ? $data['clusterName'] : null;
        $this->container['datastore'] = isset($data['datastore']) ? $data['datastore'] : null;
        $this->container['availabilityZone'] = isset($data['availabilityZone']) ? $data['availabilityZone'] : null;
        $this->container['nics'] = isset($data['nics']) ? $data['nics'] : null;
        $this->container['clusterInfo'] = isset($data['clusterInfo']) ? $data['clusterInfo'] : null;
        $this->container['enterpriseProjectId'] = isset($data['enterpriseProjectId']) ? $data['enterpriseProjectId'] : null;
        $this->container['vpcId'] = isset($data['vpcId']) ? $data['vpcId'] : null;
        $this->container['dbuserpwd'] = isset($data['dbuserpwd']) ? $data['dbuserpwd'] : null;
        $this->container['tags'] = isset($data['tags']) ? $data['tags'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
        if ($this->container['clusterName'] === null) {
            $invalidProperties[] = "'clusterName' can't be null";
        }
            if ((mb_strlen($this->container['clusterName']) > 64)) {
                $invalidProperties[] = "invalid value for 'clusterName', the character length must be smaller than or equal to 64.";
            }
            if ((mb_strlen($this->container['clusterName']) < 4)) {
                $invalidProperties[] = "invalid value for 'clusterName', the character length must be bigger than or equal to 4.";
            }
            if (!preg_match("/^[a-zA-Z][a-zA-Z0-9-]*$/", $this->container['clusterName'])) {
                $invalidProperties[] = "invalid value for 'clusterName', must be conform to the pattern /^[a-zA-Z][a-zA-Z0-9-]*$/.";
            }
        if ($this->container['datastore'] === null) {
            $invalidProperties[] = "'datastore' can't be null";
        }
        if ($this->container['availabilityZone'] === null) {
            $invalidProperties[] = "'availabilityZone' can't be null";
        }
            if ((mb_strlen($this->container['availabilityZone']) > 255)) {
                $invalidProperties[] = "invalid value for 'availabilityZone', the character length must be smaller than or equal to 255.";
            }
            if ((mb_strlen($this->container['availabilityZone']) < 1)) {
                $invalidProperties[] = "invalid value for 'availabilityZone', the character length must be bigger than or equal to 1.";
            }
            if (!preg_match("/^([a-zA-Z][a-z0-9A-Z_.-]*)(,[a-zA-Z][a-z0-9A-Z_.-]*)*$/", $this->container['availabilityZone'])) {
                $invalidProperties[] = "invalid value for 'availabilityZone', must be conform to the pattern /^([a-zA-Z][a-z0-9A-Z_.-]*)(,[a-zA-Z][a-z0-9A-Z_.-]*)*$/.";
            }
        if ($this->container['nics'] === null) {
            $invalidProperties[] = "'nics' can't be null";
        }
        if ($this->container['clusterInfo'] === null) {
            $invalidProperties[] = "'clusterInfo' can't be null";
        }
            if (!is_null($this->container['enterpriseProjectId']) && (mb_strlen($this->container['enterpriseProjectId']) > 64)) {
                $invalidProperties[] = "invalid value for 'enterpriseProjectId', the character length must be smaller than or equal to 64.";
            }
            if (!is_null($this->container['enterpriseProjectId']) && (mb_strlen($this->container['enterpriseProjectId']) < 0)) {
                $invalidProperties[] = "invalid value for 'enterpriseProjectId', the character length must be bigger than or equal to 0.";
            }
            if (!is_null($this->container['enterpriseProjectId']) && !preg_match("/^[a-zA-Z0-9_-]{0,255}$/", $this->container['enterpriseProjectId'])) {
                $invalidProperties[] = "invalid value for 'enterpriseProjectId', must be conform to the pattern /^[a-zA-Z0-9_-]{0,255}$/.";
            }
        if ($this->container['vpcId'] === null) {
            $invalidProperties[] = "'vpcId' can't be null";
        }
            if ((mb_strlen($this->container['vpcId']) > 64)) {
                $invalidProperties[] = "invalid value for 'vpcId', the character length must be smaller than or equal to 64.";
            }
            if ((mb_strlen($this->container['vpcId']) < 1)) {
                $invalidProperties[] = "invalid value for 'vpcId', the character length must be bigger than or equal to 1.";
            }
            if (!preg_match("/^[a-zA-Z0-9_-]{0,255}$/", $this->container['vpcId'])) {
                $invalidProperties[] = "invalid value for 'vpcId', must be conform to the pattern /^[a-zA-Z0-9_-]{0,255}$/.";
            }
            if (!is_null($this->container['dbuserpwd']) && (mb_strlen($this->container['dbuserpwd']) > 16)) {
                $invalidProperties[] = "invalid value for 'dbuserpwd', the character length must be smaller than or equal to 16.";
            }
            if (!is_null($this->container['dbuserpwd']) && (mb_strlen($this->container['dbuserpwd']) < 8)) {
                $invalidProperties[] = "invalid value for 'dbuserpwd', the character length must be bigger than or equal to 8.";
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
    * Gets clusterName
    *  **参数解释**：集群名称。 **约束限制**：必选，不允许空白；创建后不可修改；名称会用作主机名，因此不允许包含下划线。 **取值范围**：长度 4-64 个字符，以字母开头，只允许字母、数字和连字符。 **默认取值**：不涉及。
    *
    * @return string
    */
    public function getClusterName()
    {
        return $this->container['clusterName'];
    }

    /**
    * Sets clusterName
    *
    * @param string $clusterName **参数解释**：集群名称。 **约束限制**：必选，不允许空白；创建后不可修改；名称会用作主机名，因此不允许包含下划线。 **取值范围**：长度 4-64 个字符，以字母开头，只允许字母、数字和连字符。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setClusterName($clusterName)
    {
        $this->container['clusterName'] = $clusterName;
        return $this;
    }

    /**
    * Gets datastore
    *  datastore
    *
    * @return \HuaweiCloud\SDK\CloudTable\V3\Model\Datastore
    */
    public function getDatastore()
    {
        return $this->container['datastore'];
    }

    /**
    * Sets datastore
    *
    * @param \HuaweiCloud\SDK\CloudTable\V3\Model\Datastore $datastore datastore
    *
    * @return $this
    */
    public function setDatastore($datastore)
    {
        $this->container['datastore'] = $datastore;
        return $this;
    }

    /**
    * Gets availabilityZone
    *  **参数解释**：集群所在可用区，多可用区部署时用逗号分隔多个可用区编码。 **约束限制**：必选，不允许空白；取值必须是当前 region 下已纳管的可用区。 本接口不支持指定节点级可用区，多可用区部署时节点落位由控制台编排，开放 API 侧按控制台使用的可用区编码传入。 **取值范围**：单个可用区编码，或多个以逗号分隔的可用区编码；编码以字母开头，只含字母、数字、点、下划线和连字符。 **默认取值**：不涉及。
    *
    * @return string
    */
    public function getAvailabilityZone()
    {
        return $this->container['availabilityZone'];
    }

    /**
    * Sets availabilityZone
    *
    * @param string $availabilityZone **参数解释**：集群所在可用区，多可用区部署时用逗号分隔多个可用区编码。 **约束限制**：必选，不允许空白；取值必须是当前 region 下已纳管的可用区。 本接口不支持指定节点级可用区，多可用区部署时节点落位由控制台编排，开放 API 侧按控制台使用的可用区编码传入。 **取值范围**：单个可用区编码，或多个以逗号分隔的可用区编码；编码以字母开头，只含字母、数字、点、下划线和连字符。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setAvailabilityZone($availabilityZone)
    {
        $this->container['availabilityZone'] = $availabilityZone;
        return $this;
    }

    /**
    * Gets nics
    *  网络信息列表。
    *
    * @return \HuaweiCloud\SDK\CloudTable\V3\Model\Nics[]
    */
    public function getNics()
    {
        return $this->container['nics'];
    }

    /**
    * Sets nics
    *
    * @param \HuaweiCloud\SDK\CloudTable\V3\Model\Nics[] $nics 网络信息列表。
    *
    * @return $this
    */
    public function setNics($nics)
    {
        $this->container['nics'] = $nics;
        return $this;
    }

    /**
    * Gets clusterInfo
    *  clusterInfo
    *
    * @return \HuaweiCloud\SDK\CloudTable\V3\Model\ClusterInfoBody
    */
    public function getClusterInfo()
    {
        return $this->container['clusterInfo'];
    }

    /**
    * Sets clusterInfo
    *
    * @param \HuaweiCloud\SDK\CloudTable\V3\Model\ClusterInfoBody $clusterInfo clusterInfo
    *
    * @return $this
    */
    public function setClusterInfo($clusterInfo)
    {
        $this->container['clusterInfo'] = $clusterInfo;
        return $this;
    }

    /**
    * Gets enterpriseProjectId
    *  **参数解释**：企业项目ID。 **约束限制**：可选。个人账号无企业项目时无需传入；取值须为已存在的企业项目ID。 **取值范围**：长度 0-255，匹配 ^[a-zA-Z0-9_-]{0,255}$；取 0 表示 default 企业项目。 **默认取值**：0，即 default 企业项目。
    *
    * @return string|null
    */
    public function getEnterpriseProjectId()
    {
        return $this->container['enterpriseProjectId'];
    }

    /**
    * Sets enterpriseProjectId
    *
    * @param string|null $enterpriseProjectId **参数解释**：企业项目ID。 **约束限制**：可选。个人账号无企业项目时无需传入；取值须为已存在的企业项目ID。 **取值范围**：长度 0-255，匹配 ^[a-zA-Z0-9_-]{0,255}$；取 0 表示 default 企业项目。 **默认取值**：0，即 default 企业项目。
    *
    * @return $this
    */
    public function setEnterpriseProjectId($enterpriseProjectId)
    {
        $this->container['enterpriseProjectId'] = $enterpriseProjectId;
        return $this;
    }

    /**
    * Gets vpcId
    *  **参数解释**：虚拟私有云ID。 **约束限制**：必选，不允许空白；须为 UUID 且在当前账号下真实存在，否则返回 VPC 不存在。 **取值范围**：UUID 字符串。 **默认取值**：不涉及。
    *
    * @return string
    */
    public function getVpcId()
    {
        return $this->container['vpcId'];
    }

    /**
    * Sets vpcId
    *
    * @param string $vpcId **参数解释**：虚拟私有云ID。 **约束限制**：必选，不允许空白；须为 UUID 且在当前账号下真实存在，否则返回 VPC 不存在。 **取值范围**：UUID 字符串。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setVpcId($vpcId)
    {
        $this->container['vpcId'] = $vpcId;
        return $this;
    }

    /**
    * Gets dbuserpwd
    *  **参数解释**：数据库管理员账号 admin 的初始密码，由调用方在创建集群时设置。 **约束限制**：doris、starrocks、clickhouse 必选，必须同时包含大写字母、小写字母、数字， 以及 $ @ ! % * ? & . _ { } ( ) + = ^ < > 中的至少一个特殊字符； hbase 引擎无需传入。 **取值范围**：长度 8-16 个字符。 **默认取值**：不涉及。
    *
    * @return string|null
    */
    public function getDbuserpwd()
    {
        return $this->container['dbuserpwd'];
    }

    /**
    * Sets dbuserpwd
    *
    * @param string|null $dbuserpwd **参数解释**：数据库管理员账号 admin 的初始密码，由调用方在创建集群时设置。 **约束限制**：doris、starrocks、clickhouse 必选，必须同时包含大写字母、小写字母、数字， 以及 $ @ ! % * ? & . _ { } ( ) + = ^ < > 中的至少一个特殊字符； hbase 引擎无需传入。 **取值范围**：长度 8-16 个字符。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setDbuserpwd($dbuserpwd)
    {
        $this->container['dbuserpwd'] = $dbuserpwd;
        return $this;
    }

    /**
    * Gets tags
    *  标签列表。创建集群时最多 20 个，创建接口会校验数量、键是否重复以及键值的长度与字符集。 键名不能以 _sys_ 开头。
    *
    * @return \HuaweiCloud\SDK\CloudTable\V3\Model\ResourceTag[]|null
    */
    public function getTags()
    {
        return $this->container['tags'];
    }

    /**
    * Sets tags
    *
    * @param \HuaweiCloud\SDK\CloudTable\V3\Model\ResourceTag[]|null $tags 标签列表。创建集群时最多 20 个，创建接口会校验数量、键是否重复以及键值的长度与字符集。 键名不能以 _sys_ 开头。
    *
    * @return $this
    */
    public function setTags($tags)
    {
        $this->container['tags'] = $tags;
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

