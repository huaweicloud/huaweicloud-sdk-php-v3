<?php

namespace HuaweiCloud\SDK\CloudTable\V3\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class ShowClusterDetailResponse implements ModelInterface, ArrayAccess
{
    use SdkResponse;
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'ShowClusterDetailResponse';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * actions  **参数解释**：集群当前正在执行的动作，或最近一次失败后尚未清除的失败记录，用于判断集群是否处于变更中。 **约束限制**：不涉及。 **取值范围**： - ADD_DISK：正在为集群增加磁盘（仅 StarRocks 支持）。 - RESIZING_DISK：正在扩容已有磁盘的容量。 - RESIZING_FLAVOR：正在变更节点规格。 - GROWING：正在扩容节点。 - GROWING_CLUSTER_RESOURCES：正在创建冷热分离所需的资源。 - SCALE_INING：正在缩容节点。 - SHRINKING：缩容后正在进行数据迁移。 - VIRTUAL_CLUSTER_UPDATING：正在变更虚拟集群配置（ClickHouse、Doris）。 - COPIER_TASK_EXECUTING：正在执行数据迁移任务（ClickHouse 副本搬运）。 - MODIFY_MOVE_FACTOR：正在修改 ClickHouse 副本迁移系数。 - DORIS_MODIFY_SETTING：正在修改 Doris 集群参数。 - BACKING_UP_SNAPSHOT：正在创建备份。 - RESTORING_SNAPSHOT：正在从备份恢复数据。 - CREATING_CATALOG_CONNECT：正在创建 StarRocks 外部 Catalog 连接。 - DELETING_CATALOG_CONNECT：正在删除 StarRocks 外部 Catalog 连接。 - STORAGE_OPERATING：正在执行磁盘挂载、卸载等存储操作。 - REBOOTING：正在重启节点。 - RESTART_INSTANCE_ACTION：正在重启单个实例。 - CREATING：集群仍在创建过程中。 - ADD_DISK_FAILED：上一次增加磁盘失败，记录未清除。 - RESIZING_DISK_FAILURE：上一次磁盘扩容失败，记录未清除。 - RESIZING_FLAVOR_FAILURE：上一次规格变更失败，记录未清除。 - GROWING_CLUSTER_RESOURCES_FAILURE：上一次冷热分离资源创建失败，记录未清除。 - VIRTUAL_CLUSTER_UPDATING_FAILURE：上一次虚拟集群配置变更失败，记录未清除。 - MODIFY_MOVE_FACTOR_FAILED：上一次副本迁移系数修改失败，记录未清除。 - STORAGE_ACTION_FAILED：上一次存储操作失败，记录未清除。 - RESTART_INSTANCE_FAILURE：上一次实例重启失败，记录未清除。 - SHRINKING_FAILED：上一次缩容或数据迁移失败，记录未清除。 - CLUSTER_CREATE_ECS_FAILED：集群创建时 ECS 资源创建失败。 - CLUSTER_CREATE_OBS_FAILED：集群创建时 OBS 资源创建失败。 - CLUSTER_CREATE_PORT_FAILED：集群创建时端口申请失败。 - CLUSTER_CREATE_SERVER_GROUP_FAILED：集群创建时云服务器组创建失败。 **默认取值**：不涉及。
    * actionsCount  **参数解释**：最近一次规格变更或容量变更的结果记录，用于提示变更失败的节点数量。 **约束限制**：不涉及。 **取值范围**：数组元素格式为「成功节点数,失败节点数」，例如 3,1 表示成功 3 个节点、失败 1 个节点； 仅当 actions 中包含 RESIZING_FLAVOR_FAILURE 或 RESIZING_DISK_FAILURE 时该记录才有实际展示意义； - 未发生过变更或记录已清理时返回空数组。 **默认取值**：不涉及。
    * tags  **参数解释**：集群的标签列表。 **约束限制**：不涉及。 **取值范围**：数组元素为标签键值对，见 ResourceTag；无标签时返回空数组。 **默认取值**：不涉及。
    * clusterId  **参数解释**：集群ID。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    * clusterName  **参数解释**：集群名称。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    * clusterAlias  **参数解释**：集群别名，用于控制台展示。 **约束限制**：不涉及。 **取值范围**：长度 4-32 个字符，以字母开头，只允许字母、数字与连字符；集群未设置别名时不返回该字段。 **默认取值**：不涉及。
    * status  **参数解释**：集群状态。 **约束限制**：不涉及。 **取值范围**：ACTIVE（运行中）、BUILD（创建中）、DELETE（已删除）、DOWN（不可用）、ERROR（异常）、PENDING_DELETE（删除中）、 PENDING_UPDATE（变更中）、UNKNOWN（状态未知）。 **默认取值**：不涉及。
    * datastore  datastore
    * availabilityZone  **参数解释**：集群所在可用区。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符，取值见可用区查询接口。 **默认取值**：不涉及。
    * createdAt  **参数解释**：集群创建时间。 **约束限制**：不涉及。 **取值范围**：符合 yyyy-MM-dd'T'HH:mm:ss 格式的时间字符串。 **默认取值**：不涉及。
    * updatedAt  **参数解释**：集群最近更新时间。 **约束限制**：不涉及。 **取值范围**：符合 yyyy-MM-dd'T'HH:mm:ss 格式的时间字符串。 **默认取值**：不涉及，无更新记录时取创建时间。
    * vpcId  **参数解释**：虚拟私有云ID。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    * subnetId  **参数解释**：子网ID。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    * securityGroupId  **参数解释**：安全组ID。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    * xRequestId  xRequestId
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'actions' => 'string[]',
            'actionsCount' => 'string[]',
            'tags' => '\HuaweiCloud\SDK\CloudTable\V3\Model\ResourceTag[]',
            'clusterId' => 'string',
            'clusterName' => 'string',
            'clusterAlias' => 'string',
            'status' => 'string',
            'datastore' => '\HuaweiCloud\SDK\CloudTable\V3\Model\ClusterDatastore',
            'availabilityZone' => 'string',
            'createdAt' => 'string',
            'updatedAt' => 'string',
            'vpcId' => 'string',
            'subnetId' => 'string',
            'securityGroupId' => 'string',
            'xRequestId' => 'string'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * actions  **参数解释**：集群当前正在执行的动作，或最近一次失败后尚未清除的失败记录，用于判断集群是否处于变更中。 **约束限制**：不涉及。 **取值范围**： - ADD_DISK：正在为集群增加磁盘（仅 StarRocks 支持）。 - RESIZING_DISK：正在扩容已有磁盘的容量。 - RESIZING_FLAVOR：正在变更节点规格。 - GROWING：正在扩容节点。 - GROWING_CLUSTER_RESOURCES：正在创建冷热分离所需的资源。 - SCALE_INING：正在缩容节点。 - SHRINKING：缩容后正在进行数据迁移。 - VIRTUAL_CLUSTER_UPDATING：正在变更虚拟集群配置（ClickHouse、Doris）。 - COPIER_TASK_EXECUTING：正在执行数据迁移任务（ClickHouse 副本搬运）。 - MODIFY_MOVE_FACTOR：正在修改 ClickHouse 副本迁移系数。 - DORIS_MODIFY_SETTING：正在修改 Doris 集群参数。 - BACKING_UP_SNAPSHOT：正在创建备份。 - RESTORING_SNAPSHOT：正在从备份恢复数据。 - CREATING_CATALOG_CONNECT：正在创建 StarRocks 外部 Catalog 连接。 - DELETING_CATALOG_CONNECT：正在删除 StarRocks 外部 Catalog 连接。 - STORAGE_OPERATING：正在执行磁盘挂载、卸载等存储操作。 - REBOOTING：正在重启节点。 - RESTART_INSTANCE_ACTION：正在重启单个实例。 - CREATING：集群仍在创建过程中。 - ADD_DISK_FAILED：上一次增加磁盘失败，记录未清除。 - RESIZING_DISK_FAILURE：上一次磁盘扩容失败，记录未清除。 - RESIZING_FLAVOR_FAILURE：上一次规格变更失败，记录未清除。 - GROWING_CLUSTER_RESOURCES_FAILURE：上一次冷热分离资源创建失败，记录未清除。 - VIRTUAL_CLUSTER_UPDATING_FAILURE：上一次虚拟集群配置变更失败，记录未清除。 - MODIFY_MOVE_FACTOR_FAILED：上一次副本迁移系数修改失败，记录未清除。 - STORAGE_ACTION_FAILED：上一次存储操作失败，记录未清除。 - RESTART_INSTANCE_FAILURE：上一次实例重启失败，记录未清除。 - SHRINKING_FAILED：上一次缩容或数据迁移失败，记录未清除。 - CLUSTER_CREATE_ECS_FAILED：集群创建时 ECS 资源创建失败。 - CLUSTER_CREATE_OBS_FAILED：集群创建时 OBS 资源创建失败。 - CLUSTER_CREATE_PORT_FAILED：集群创建时端口申请失败。 - CLUSTER_CREATE_SERVER_GROUP_FAILED：集群创建时云服务器组创建失败。 **默认取值**：不涉及。
    * actionsCount  **参数解释**：最近一次规格变更或容量变更的结果记录，用于提示变更失败的节点数量。 **约束限制**：不涉及。 **取值范围**：数组元素格式为「成功节点数,失败节点数」，例如 3,1 表示成功 3 个节点、失败 1 个节点； 仅当 actions 中包含 RESIZING_FLAVOR_FAILURE 或 RESIZING_DISK_FAILURE 时该记录才有实际展示意义； - 未发生过变更或记录已清理时返回空数组。 **默认取值**：不涉及。
    * tags  **参数解释**：集群的标签列表。 **约束限制**：不涉及。 **取值范围**：数组元素为标签键值对，见 ResourceTag；无标签时返回空数组。 **默认取值**：不涉及。
    * clusterId  **参数解释**：集群ID。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    * clusterName  **参数解释**：集群名称。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    * clusterAlias  **参数解释**：集群别名，用于控制台展示。 **约束限制**：不涉及。 **取值范围**：长度 4-32 个字符，以字母开头，只允许字母、数字与连字符；集群未设置别名时不返回该字段。 **默认取值**：不涉及。
    * status  **参数解释**：集群状态。 **约束限制**：不涉及。 **取值范围**：ACTIVE（运行中）、BUILD（创建中）、DELETE（已删除）、DOWN（不可用）、ERROR（异常）、PENDING_DELETE（删除中）、 PENDING_UPDATE（变更中）、UNKNOWN（状态未知）。 **默认取值**：不涉及。
    * datastore  datastore
    * availabilityZone  **参数解释**：集群所在可用区。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符，取值见可用区查询接口。 **默认取值**：不涉及。
    * createdAt  **参数解释**：集群创建时间。 **约束限制**：不涉及。 **取值范围**：符合 yyyy-MM-dd'T'HH:mm:ss 格式的时间字符串。 **默认取值**：不涉及。
    * updatedAt  **参数解释**：集群最近更新时间。 **约束限制**：不涉及。 **取值范围**：符合 yyyy-MM-dd'T'HH:mm:ss 格式的时间字符串。 **默认取值**：不涉及，无更新记录时取创建时间。
    * vpcId  **参数解释**：虚拟私有云ID。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    * subnetId  **参数解释**：子网ID。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    * securityGroupId  **参数解释**：安全组ID。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    * xRequestId  xRequestId
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'actions' => null,
        'actionsCount' => null,
        'tags' => null,
        'clusterId' => null,
        'clusterName' => null,
        'clusterAlias' => null,
        'status' => null,
        'datastore' => null,
        'availabilityZone' => null,
        'createdAt' => null,
        'updatedAt' => null,
        'vpcId' => null,
        'subnetId' => null,
        'securityGroupId' => null,
        'xRequestId' => null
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
    * actions  **参数解释**：集群当前正在执行的动作，或最近一次失败后尚未清除的失败记录，用于判断集群是否处于变更中。 **约束限制**：不涉及。 **取值范围**： - ADD_DISK：正在为集群增加磁盘（仅 StarRocks 支持）。 - RESIZING_DISK：正在扩容已有磁盘的容量。 - RESIZING_FLAVOR：正在变更节点规格。 - GROWING：正在扩容节点。 - GROWING_CLUSTER_RESOURCES：正在创建冷热分离所需的资源。 - SCALE_INING：正在缩容节点。 - SHRINKING：缩容后正在进行数据迁移。 - VIRTUAL_CLUSTER_UPDATING：正在变更虚拟集群配置（ClickHouse、Doris）。 - COPIER_TASK_EXECUTING：正在执行数据迁移任务（ClickHouse 副本搬运）。 - MODIFY_MOVE_FACTOR：正在修改 ClickHouse 副本迁移系数。 - DORIS_MODIFY_SETTING：正在修改 Doris 集群参数。 - BACKING_UP_SNAPSHOT：正在创建备份。 - RESTORING_SNAPSHOT：正在从备份恢复数据。 - CREATING_CATALOG_CONNECT：正在创建 StarRocks 外部 Catalog 连接。 - DELETING_CATALOG_CONNECT：正在删除 StarRocks 外部 Catalog 连接。 - STORAGE_OPERATING：正在执行磁盘挂载、卸载等存储操作。 - REBOOTING：正在重启节点。 - RESTART_INSTANCE_ACTION：正在重启单个实例。 - CREATING：集群仍在创建过程中。 - ADD_DISK_FAILED：上一次增加磁盘失败，记录未清除。 - RESIZING_DISK_FAILURE：上一次磁盘扩容失败，记录未清除。 - RESIZING_FLAVOR_FAILURE：上一次规格变更失败，记录未清除。 - GROWING_CLUSTER_RESOURCES_FAILURE：上一次冷热分离资源创建失败，记录未清除。 - VIRTUAL_CLUSTER_UPDATING_FAILURE：上一次虚拟集群配置变更失败，记录未清除。 - MODIFY_MOVE_FACTOR_FAILED：上一次副本迁移系数修改失败，记录未清除。 - STORAGE_ACTION_FAILED：上一次存储操作失败，记录未清除。 - RESTART_INSTANCE_FAILURE：上一次实例重启失败，记录未清除。 - SHRINKING_FAILED：上一次缩容或数据迁移失败，记录未清除。 - CLUSTER_CREATE_ECS_FAILED：集群创建时 ECS 资源创建失败。 - CLUSTER_CREATE_OBS_FAILED：集群创建时 OBS 资源创建失败。 - CLUSTER_CREATE_PORT_FAILED：集群创建时端口申请失败。 - CLUSTER_CREATE_SERVER_GROUP_FAILED：集群创建时云服务器组创建失败。 **默认取值**：不涉及。
    * actionsCount  **参数解释**：最近一次规格变更或容量变更的结果记录，用于提示变更失败的节点数量。 **约束限制**：不涉及。 **取值范围**：数组元素格式为「成功节点数,失败节点数」，例如 3,1 表示成功 3 个节点、失败 1 个节点； 仅当 actions 中包含 RESIZING_FLAVOR_FAILURE 或 RESIZING_DISK_FAILURE 时该记录才有实际展示意义； - 未发生过变更或记录已清理时返回空数组。 **默认取值**：不涉及。
    * tags  **参数解释**：集群的标签列表。 **约束限制**：不涉及。 **取值范围**：数组元素为标签键值对，见 ResourceTag；无标签时返回空数组。 **默认取值**：不涉及。
    * clusterId  **参数解释**：集群ID。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    * clusterName  **参数解释**：集群名称。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    * clusterAlias  **参数解释**：集群别名，用于控制台展示。 **约束限制**：不涉及。 **取值范围**：长度 4-32 个字符，以字母开头，只允许字母、数字与连字符；集群未设置别名时不返回该字段。 **默认取值**：不涉及。
    * status  **参数解释**：集群状态。 **约束限制**：不涉及。 **取值范围**：ACTIVE（运行中）、BUILD（创建中）、DELETE（已删除）、DOWN（不可用）、ERROR（异常）、PENDING_DELETE（删除中）、 PENDING_UPDATE（变更中）、UNKNOWN（状态未知）。 **默认取值**：不涉及。
    * datastore  datastore
    * availabilityZone  **参数解释**：集群所在可用区。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符，取值见可用区查询接口。 **默认取值**：不涉及。
    * createdAt  **参数解释**：集群创建时间。 **约束限制**：不涉及。 **取值范围**：符合 yyyy-MM-dd'T'HH:mm:ss 格式的时间字符串。 **默认取值**：不涉及。
    * updatedAt  **参数解释**：集群最近更新时间。 **约束限制**：不涉及。 **取值范围**：符合 yyyy-MM-dd'T'HH:mm:ss 格式的时间字符串。 **默认取值**：不涉及，无更新记录时取创建时间。
    * vpcId  **参数解释**：虚拟私有云ID。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    * subnetId  **参数解释**：子网ID。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    * securityGroupId  **参数解释**：安全组ID。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    * xRequestId  xRequestId
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'actions' => 'actions',
            'actionsCount' => 'actions_count',
            'tags' => 'tags',
            'clusterId' => 'cluster_id',
            'clusterName' => 'cluster_name',
            'clusterAlias' => 'cluster_alias',
            'status' => 'status',
            'datastore' => 'datastore',
            'availabilityZone' => 'availability_zone',
            'createdAt' => 'created_at',
            'updatedAt' => 'updated_at',
            'vpcId' => 'vpc_id',
            'subnetId' => 'subnet_id',
            'securityGroupId' => 'security_group_id',
            'xRequestId' => 'X-Request-Id'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * actions  **参数解释**：集群当前正在执行的动作，或最近一次失败后尚未清除的失败记录，用于判断集群是否处于变更中。 **约束限制**：不涉及。 **取值范围**： - ADD_DISK：正在为集群增加磁盘（仅 StarRocks 支持）。 - RESIZING_DISK：正在扩容已有磁盘的容量。 - RESIZING_FLAVOR：正在变更节点规格。 - GROWING：正在扩容节点。 - GROWING_CLUSTER_RESOURCES：正在创建冷热分离所需的资源。 - SCALE_INING：正在缩容节点。 - SHRINKING：缩容后正在进行数据迁移。 - VIRTUAL_CLUSTER_UPDATING：正在变更虚拟集群配置（ClickHouse、Doris）。 - COPIER_TASK_EXECUTING：正在执行数据迁移任务（ClickHouse 副本搬运）。 - MODIFY_MOVE_FACTOR：正在修改 ClickHouse 副本迁移系数。 - DORIS_MODIFY_SETTING：正在修改 Doris 集群参数。 - BACKING_UP_SNAPSHOT：正在创建备份。 - RESTORING_SNAPSHOT：正在从备份恢复数据。 - CREATING_CATALOG_CONNECT：正在创建 StarRocks 外部 Catalog 连接。 - DELETING_CATALOG_CONNECT：正在删除 StarRocks 外部 Catalog 连接。 - STORAGE_OPERATING：正在执行磁盘挂载、卸载等存储操作。 - REBOOTING：正在重启节点。 - RESTART_INSTANCE_ACTION：正在重启单个实例。 - CREATING：集群仍在创建过程中。 - ADD_DISK_FAILED：上一次增加磁盘失败，记录未清除。 - RESIZING_DISK_FAILURE：上一次磁盘扩容失败，记录未清除。 - RESIZING_FLAVOR_FAILURE：上一次规格变更失败，记录未清除。 - GROWING_CLUSTER_RESOURCES_FAILURE：上一次冷热分离资源创建失败，记录未清除。 - VIRTUAL_CLUSTER_UPDATING_FAILURE：上一次虚拟集群配置变更失败，记录未清除。 - MODIFY_MOVE_FACTOR_FAILED：上一次副本迁移系数修改失败，记录未清除。 - STORAGE_ACTION_FAILED：上一次存储操作失败，记录未清除。 - RESTART_INSTANCE_FAILURE：上一次实例重启失败，记录未清除。 - SHRINKING_FAILED：上一次缩容或数据迁移失败，记录未清除。 - CLUSTER_CREATE_ECS_FAILED：集群创建时 ECS 资源创建失败。 - CLUSTER_CREATE_OBS_FAILED：集群创建时 OBS 资源创建失败。 - CLUSTER_CREATE_PORT_FAILED：集群创建时端口申请失败。 - CLUSTER_CREATE_SERVER_GROUP_FAILED：集群创建时云服务器组创建失败。 **默认取值**：不涉及。
    * actionsCount  **参数解释**：最近一次规格变更或容量变更的结果记录，用于提示变更失败的节点数量。 **约束限制**：不涉及。 **取值范围**：数组元素格式为「成功节点数,失败节点数」，例如 3,1 表示成功 3 个节点、失败 1 个节点； 仅当 actions 中包含 RESIZING_FLAVOR_FAILURE 或 RESIZING_DISK_FAILURE 时该记录才有实际展示意义； - 未发生过变更或记录已清理时返回空数组。 **默认取值**：不涉及。
    * tags  **参数解释**：集群的标签列表。 **约束限制**：不涉及。 **取值范围**：数组元素为标签键值对，见 ResourceTag；无标签时返回空数组。 **默认取值**：不涉及。
    * clusterId  **参数解释**：集群ID。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    * clusterName  **参数解释**：集群名称。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    * clusterAlias  **参数解释**：集群别名，用于控制台展示。 **约束限制**：不涉及。 **取值范围**：长度 4-32 个字符，以字母开头，只允许字母、数字与连字符；集群未设置别名时不返回该字段。 **默认取值**：不涉及。
    * status  **参数解释**：集群状态。 **约束限制**：不涉及。 **取值范围**：ACTIVE（运行中）、BUILD（创建中）、DELETE（已删除）、DOWN（不可用）、ERROR（异常）、PENDING_DELETE（删除中）、 PENDING_UPDATE（变更中）、UNKNOWN（状态未知）。 **默认取值**：不涉及。
    * datastore  datastore
    * availabilityZone  **参数解释**：集群所在可用区。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符，取值见可用区查询接口。 **默认取值**：不涉及。
    * createdAt  **参数解释**：集群创建时间。 **约束限制**：不涉及。 **取值范围**：符合 yyyy-MM-dd'T'HH:mm:ss 格式的时间字符串。 **默认取值**：不涉及。
    * updatedAt  **参数解释**：集群最近更新时间。 **约束限制**：不涉及。 **取值范围**：符合 yyyy-MM-dd'T'HH:mm:ss 格式的时间字符串。 **默认取值**：不涉及，无更新记录时取创建时间。
    * vpcId  **参数解释**：虚拟私有云ID。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    * subnetId  **参数解释**：子网ID。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    * securityGroupId  **参数解释**：安全组ID。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    * xRequestId  xRequestId
    *
    * @var string[]
    */
    protected static $setters = [
            'actions' => 'setActions',
            'actionsCount' => 'setActionsCount',
            'tags' => 'setTags',
            'clusterId' => 'setClusterId',
            'clusterName' => 'setClusterName',
            'clusterAlias' => 'setClusterAlias',
            'status' => 'setStatus',
            'datastore' => 'setDatastore',
            'availabilityZone' => 'setAvailabilityZone',
            'createdAt' => 'setCreatedAt',
            'updatedAt' => 'setUpdatedAt',
            'vpcId' => 'setVpcId',
            'subnetId' => 'setSubnetId',
            'securityGroupId' => 'setSecurityGroupId',
            'xRequestId' => 'setXRequestId'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * actions  **参数解释**：集群当前正在执行的动作，或最近一次失败后尚未清除的失败记录，用于判断集群是否处于变更中。 **约束限制**：不涉及。 **取值范围**： - ADD_DISK：正在为集群增加磁盘（仅 StarRocks 支持）。 - RESIZING_DISK：正在扩容已有磁盘的容量。 - RESIZING_FLAVOR：正在变更节点规格。 - GROWING：正在扩容节点。 - GROWING_CLUSTER_RESOURCES：正在创建冷热分离所需的资源。 - SCALE_INING：正在缩容节点。 - SHRINKING：缩容后正在进行数据迁移。 - VIRTUAL_CLUSTER_UPDATING：正在变更虚拟集群配置（ClickHouse、Doris）。 - COPIER_TASK_EXECUTING：正在执行数据迁移任务（ClickHouse 副本搬运）。 - MODIFY_MOVE_FACTOR：正在修改 ClickHouse 副本迁移系数。 - DORIS_MODIFY_SETTING：正在修改 Doris 集群参数。 - BACKING_UP_SNAPSHOT：正在创建备份。 - RESTORING_SNAPSHOT：正在从备份恢复数据。 - CREATING_CATALOG_CONNECT：正在创建 StarRocks 外部 Catalog 连接。 - DELETING_CATALOG_CONNECT：正在删除 StarRocks 外部 Catalog 连接。 - STORAGE_OPERATING：正在执行磁盘挂载、卸载等存储操作。 - REBOOTING：正在重启节点。 - RESTART_INSTANCE_ACTION：正在重启单个实例。 - CREATING：集群仍在创建过程中。 - ADD_DISK_FAILED：上一次增加磁盘失败，记录未清除。 - RESIZING_DISK_FAILURE：上一次磁盘扩容失败，记录未清除。 - RESIZING_FLAVOR_FAILURE：上一次规格变更失败，记录未清除。 - GROWING_CLUSTER_RESOURCES_FAILURE：上一次冷热分离资源创建失败，记录未清除。 - VIRTUAL_CLUSTER_UPDATING_FAILURE：上一次虚拟集群配置变更失败，记录未清除。 - MODIFY_MOVE_FACTOR_FAILED：上一次副本迁移系数修改失败，记录未清除。 - STORAGE_ACTION_FAILED：上一次存储操作失败，记录未清除。 - RESTART_INSTANCE_FAILURE：上一次实例重启失败，记录未清除。 - SHRINKING_FAILED：上一次缩容或数据迁移失败，记录未清除。 - CLUSTER_CREATE_ECS_FAILED：集群创建时 ECS 资源创建失败。 - CLUSTER_CREATE_OBS_FAILED：集群创建时 OBS 资源创建失败。 - CLUSTER_CREATE_PORT_FAILED：集群创建时端口申请失败。 - CLUSTER_CREATE_SERVER_GROUP_FAILED：集群创建时云服务器组创建失败。 **默认取值**：不涉及。
    * actionsCount  **参数解释**：最近一次规格变更或容量变更的结果记录，用于提示变更失败的节点数量。 **约束限制**：不涉及。 **取值范围**：数组元素格式为「成功节点数,失败节点数」，例如 3,1 表示成功 3 个节点、失败 1 个节点； 仅当 actions 中包含 RESIZING_FLAVOR_FAILURE 或 RESIZING_DISK_FAILURE 时该记录才有实际展示意义； - 未发生过变更或记录已清理时返回空数组。 **默认取值**：不涉及。
    * tags  **参数解释**：集群的标签列表。 **约束限制**：不涉及。 **取值范围**：数组元素为标签键值对，见 ResourceTag；无标签时返回空数组。 **默认取值**：不涉及。
    * clusterId  **参数解释**：集群ID。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    * clusterName  **参数解释**：集群名称。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    * clusterAlias  **参数解释**：集群别名，用于控制台展示。 **约束限制**：不涉及。 **取值范围**：长度 4-32 个字符，以字母开头，只允许字母、数字与连字符；集群未设置别名时不返回该字段。 **默认取值**：不涉及。
    * status  **参数解释**：集群状态。 **约束限制**：不涉及。 **取值范围**：ACTIVE（运行中）、BUILD（创建中）、DELETE（已删除）、DOWN（不可用）、ERROR（异常）、PENDING_DELETE（删除中）、 PENDING_UPDATE（变更中）、UNKNOWN（状态未知）。 **默认取值**：不涉及。
    * datastore  datastore
    * availabilityZone  **参数解释**：集群所在可用区。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符，取值见可用区查询接口。 **默认取值**：不涉及。
    * createdAt  **参数解释**：集群创建时间。 **约束限制**：不涉及。 **取值范围**：符合 yyyy-MM-dd'T'HH:mm:ss 格式的时间字符串。 **默认取值**：不涉及。
    * updatedAt  **参数解释**：集群最近更新时间。 **约束限制**：不涉及。 **取值范围**：符合 yyyy-MM-dd'T'HH:mm:ss 格式的时间字符串。 **默认取值**：不涉及，无更新记录时取创建时间。
    * vpcId  **参数解释**：虚拟私有云ID。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    * subnetId  **参数解释**：子网ID。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    * securityGroupId  **参数解释**：安全组ID。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    * xRequestId  xRequestId
    *
    * @var string[]
    */
    protected static $getters = [
            'actions' => 'getActions',
            'actionsCount' => 'getActionsCount',
            'tags' => 'getTags',
            'clusterId' => 'getClusterId',
            'clusterName' => 'getClusterName',
            'clusterAlias' => 'getClusterAlias',
            'status' => 'getStatus',
            'datastore' => 'getDatastore',
            'availabilityZone' => 'getAvailabilityZone',
            'createdAt' => 'getCreatedAt',
            'updatedAt' => 'getUpdatedAt',
            'vpcId' => 'getVpcId',
            'subnetId' => 'getSubnetId',
            'securityGroupId' => 'getSecurityGroupId',
            'xRequestId' => 'getXRequestId'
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
    const STATUS_ACTIVE = 'ACTIVE';
    const STATUS_BUILD = 'BUILD';
    const STATUS_DELETE = 'DELETE';
    const STATUS_DOWN = 'DOWN';
    const STATUS_ERROR = 'ERROR';
    const STATUS_PENDING_DELETE = 'PENDING_DELETE';
    const STATUS_PENDING_UPDATE = 'PENDING_UPDATE';
    const STATUS_UNKNOWN = 'UNKNOWN';
    

    /**
    * Gets allowable values of the enum
    *
    * @return string[]
    */
    public function getStatusAllowableValues()
    {
        return [
            self::STATUS_ACTIVE,
            self::STATUS_BUILD,
            self::STATUS_DELETE,
            self::STATUS_DOWN,
            self::STATUS_ERROR,
            self::STATUS_PENDING_DELETE,
            self::STATUS_PENDING_UPDATE,
            self::STATUS_UNKNOWN,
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
        $this->container['actions'] = isset($data['actions']) ? $data['actions'] : null;
        $this->container['actionsCount'] = isset($data['actionsCount']) ? $data['actionsCount'] : null;
        $this->container['tags'] = isset($data['tags']) ? $data['tags'] : null;
        $this->container['clusterId'] = isset($data['clusterId']) ? $data['clusterId'] : null;
        $this->container['clusterName'] = isset($data['clusterName']) ? $data['clusterName'] : null;
        $this->container['clusterAlias'] = isset($data['clusterAlias']) ? $data['clusterAlias'] : null;
        $this->container['status'] = isset($data['status']) ? $data['status'] : null;
        $this->container['datastore'] = isset($data['datastore']) ? $data['datastore'] : null;
        $this->container['availabilityZone'] = isset($data['availabilityZone']) ? $data['availabilityZone'] : null;
        $this->container['createdAt'] = isset($data['createdAt']) ? $data['createdAt'] : null;
        $this->container['updatedAt'] = isset($data['updatedAt']) ? $data['updatedAt'] : null;
        $this->container['vpcId'] = isset($data['vpcId']) ? $data['vpcId'] : null;
        $this->container['subnetId'] = isset($data['subnetId']) ? $data['subnetId'] : null;
        $this->container['securityGroupId'] = isset($data['securityGroupId']) ? $data['securityGroupId'] : null;
        $this->container['xRequestId'] = isset($data['xRequestId']) ? $data['xRequestId'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
            if (!is_null($this->container['clusterId']) && (mb_strlen($this->container['clusterId']) > 64)) {
                $invalidProperties[] = "invalid value for 'clusterId', the character length must be smaller than or equal to 64.";
            }
            if (!is_null($this->container['clusterId']) && (mb_strlen($this->container['clusterId']) < 1)) {
                $invalidProperties[] = "invalid value for 'clusterId', the character length must be bigger than or equal to 1.";
            }
            if (!is_null($this->container['clusterId']) && !preg_match("/^[a-zA-Z0-9-]{0,64}$/", $this->container['clusterId'])) {
                $invalidProperties[] = "invalid value for 'clusterId', must be conform to the pattern /^[a-zA-Z0-9-]{0,64}$/.";
            }
            if (!is_null($this->container['clusterName']) && (mb_strlen($this->container['clusterName']) > 64)) {
                $invalidProperties[] = "invalid value for 'clusterName', the character length must be smaller than or equal to 64.";
            }
            if (!is_null($this->container['clusterName']) && (mb_strlen($this->container['clusterName']) < 1)) {
                $invalidProperties[] = "invalid value for 'clusterName', the character length must be bigger than or equal to 1.";
            }
            if (!is_null($this->container['clusterAlias']) && (mb_strlen($this->container['clusterAlias']) > 32)) {
                $invalidProperties[] = "invalid value for 'clusterAlias', the character length must be smaller than or equal to 32.";
            }
            if (!is_null($this->container['clusterAlias']) && (mb_strlen($this->container['clusterAlias']) < 4)) {
                $invalidProperties[] = "invalid value for 'clusterAlias', the character length must be bigger than or equal to 4.";
            }
            $allowedValues = $this->getStatusAllowableValues();
                if (!is_null($this->container['status']) && !in_array($this->container['status'], $allowedValues, true)) {
                $invalidProperties[] = sprintf(
                "invalid value for 'status', must be one of '%s'",
                implode("', '", $allowedValues)
                );
            }

            if (!is_null($this->container['status']) && (mb_strlen($this->container['status']) > 64)) {
                $invalidProperties[] = "invalid value for 'status', the character length must be smaller than or equal to 64.";
            }
            if (!is_null($this->container['status']) && (mb_strlen($this->container['status']) < 1)) {
                $invalidProperties[] = "invalid value for 'status', the character length must be bigger than or equal to 1.";
            }
            if (!is_null($this->container['availabilityZone']) && (mb_strlen($this->container['availabilityZone']) > 64)) {
                $invalidProperties[] = "invalid value for 'availabilityZone', the character length must be smaller than or equal to 64.";
            }
            if (!is_null($this->container['availabilityZone']) && (mb_strlen($this->container['availabilityZone']) < 1)) {
                $invalidProperties[] = "invalid value for 'availabilityZone', the character length must be bigger than or equal to 1.";
            }
            if (!is_null($this->container['createdAt']) && !preg_match("/^\\d{4}-\\d{2}-\\d{2}T\\d{2}:\\d{2}:\\d{2}$/", $this->container['createdAt'])) {
                $invalidProperties[] = "invalid value for 'createdAt', must be conform to the pattern /^\\d{4}-\\d{2}-\\d{2}T\\d{2}:\\d{2}:\\d{2}$/.";
            }
            if (!is_null($this->container['updatedAt']) && !preg_match("/^\\d{4}-\\d{2}-\\d{2}T\\d{2}:\\d{2}:\\d{2}$/", $this->container['updatedAt'])) {
                $invalidProperties[] = "invalid value for 'updatedAt', must be conform to the pattern /^\\d{4}-\\d{2}-\\d{2}T\\d{2}:\\d{2}:\\d{2}$/.";
            }
            if (!is_null($this->container['vpcId']) && (mb_strlen($this->container['vpcId']) > 64)) {
                $invalidProperties[] = "invalid value for 'vpcId', the character length must be smaller than or equal to 64.";
            }
            if (!is_null($this->container['vpcId']) && (mb_strlen($this->container['vpcId']) < 1)) {
                $invalidProperties[] = "invalid value for 'vpcId', the character length must be bigger than or equal to 1.";
            }
            if (!is_null($this->container['subnetId']) && (mb_strlen($this->container['subnetId']) > 64)) {
                $invalidProperties[] = "invalid value for 'subnetId', the character length must be smaller than or equal to 64.";
            }
            if (!is_null($this->container['subnetId']) && (mb_strlen($this->container['subnetId']) < 1)) {
                $invalidProperties[] = "invalid value for 'subnetId', the character length must be bigger than or equal to 1.";
            }
            if (!is_null($this->container['securityGroupId']) && (mb_strlen($this->container['securityGroupId']) > 64)) {
                $invalidProperties[] = "invalid value for 'securityGroupId', the character length must be smaller than or equal to 64.";
            }
            if (!is_null($this->container['securityGroupId']) && (mb_strlen($this->container['securityGroupId']) < 1)) {
                $invalidProperties[] = "invalid value for 'securityGroupId', the character length must be bigger than or equal to 1.";
            }
            if (!is_null($this->container['xRequestId']) && (mb_strlen($this->container['xRequestId']) > 255)) {
                $invalidProperties[] = "invalid value for 'xRequestId', the character length must be smaller than or equal to 255.";
            }
            if (!is_null($this->container['xRequestId']) && (mb_strlen($this->container['xRequestId']) < 1)) {
                $invalidProperties[] = "invalid value for 'xRequestId', the character length must be bigger than or equal to 1.";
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
    * Gets actions
    *  **参数解释**：集群当前正在执行的动作，或最近一次失败后尚未清除的失败记录，用于判断集群是否处于变更中。 **约束限制**：不涉及。 **取值范围**： - ADD_DISK：正在为集群增加磁盘（仅 StarRocks 支持）。 - RESIZING_DISK：正在扩容已有磁盘的容量。 - RESIZING_FLAVOR：正在变更节点规格。 - GROWING：正在扩容节点。 - GROWING_CLUSTER_RESOURCES：正在创建冷热分离所需的资源。 - SCALE_INING：正在缩容节点。 - SHRINKING：缩容后正在进行数据迁移。 - VIRTUAL_CLUSTER_UPDATING：正在变更虚拟集群配置（ClickHouse、Doris）。 - COPIER_TASK_EXECUTING：正在执行数据迁移任务（ClickHouse 副本搬运）。 - MODIFY_MOVE_FACTOR：正在修改 ClickHouse 副本迁移系数。 - DORIS_MODIFY_SETTING：正在修改 Doris 集群参数。 - BACKING_UP_SNAPSHOT：正在创建备份。 - RESTORING_SNAPSHOT：正在从备份恢复数据。 - CREATING_CATALOG_CONNECT：正在创建 StarRocks 外部 Catalog 连接。 - DELETING_CATALOG_CONNECT：正在删除 StarRocks 外部 Catalog 连接。 - STORAGE_OPERATING：正在执行磁盘挂载、卸载等存储操作。 - REBOOTING：正在重启节点。 - RESTART_INSTANCE_ACTION：正在重启单个实例。 - CREATING：集群仍在创建过程中。 - ADD_DISK_FAILED：上一次增加磁盘失败，记录未清除。 - RESIZING_DISK_FAILURE：上一次磁盘扩容失败，记录未清除。 - RESIZING_FLAVOR_FAILURE：上一次规格变更失败，记录未清除。 - GROWING_CLUSTER_RESOURCES_FAILURE：上一次冷热分离资源创建失败，记录未清除。 - VIRTUAL_CLUSTER_UPDATING_FAILURE：上一次虚拟集群配置变更失败，记录未清除。 - MODIFY_MOVE_FACTOR_FAILED：上一次副本迁移系数修改失败，记录未清除。 - STORAGE_ACTION_FAILED：上一次存储操作失败，记录未清除。 - RESTART_INSTANCE_FAILURE：上一次实例重启失败，记录未清除。 - SHRINKING_FAILED：上一次缩容或数据迁移失败，记录未清除。 - CLUSTER_CREATE_ECS_FAILED：集群创建时 ECS 资源创建失败。 - CLUSTER_CREATE_OBS_FAILED：集群创建时 OBS 资源创建失败。 - CLUSTER_CREATE_PORT_FAILED：集群创建时端口申请失败。 - CLUSTER_CREATE_SERVER_GROUP_FAILED：集群创建时云服务器组创建失败。 **默认取值**：不涉及。
    *
    * @return string[]|null
    */
    public function getActions()
    {
        return $this->container['actions'];
    }

    /**
    * Sets actions
    *
    * @param string[]|null $actions **参数解释**：集群当前正在执行的动作，或最近一次失败后尚未清除的失败记录，用于判断集群是否处于变更中。 **约束限制**：不涉及。 **取值范围**： - ADD_DISK：正在为集群增加磁盘（仅 StarRocks 支持）。 - RESIZING_DISK：正在扩容已有磁盘的容量。 - RESIZING_FLAVOR：正在变更节点规格。 - GROWING：正在扩容节点。 - GROWING_CLUSTER_RESOURCES：正在创建冷热分离所需的资源。 - SCALE_INING：正在缩容节点。 - SHRINKING：缩容后正在进行数据迁移。 - VIRTUAL_CLUSTER_UPDATING：正在变更虚拟集群配置（ClickHouse、Doris）。 - COPIER_TASK_EXECUTING：正在执行数据迁移任务（ClickHouse 副本搬运）。 - MODIFY_MOVE_FACTOR：正在修改 ClickHouse 副本迁移系数。 - DORIS_MODIFY_SETTING：正在修改 Doris 集群参数。 - BACKING_UP_SNAPSHOT：正在创建备份。 - RESTORING_SNAPSHOT：正在从备份恢复数据。 - CREATING_CATALOG_CONNECT：正在创建 StarRocks 外部 Catalog 连接。 - DELETING_CATALOG_CONNECT：正在删除 StarRocks 外部 Catalog 连接。 - STORAGE_OPERATING：正在执行磁盘挂载、卸载等存储操作。 - REBOOTING：正在重启节点。 - RESTART_INSTANCE_ACTION：正在重启单个实例。 - CREATING：集群仍在创建过程中。 - ADD_DISK_FAILED：上一次增加磁盘失败，记录未清除。 - RESIZING_DISK_FAILURE：上一次磁盘扩容失败，记录未清除。 - RESIZING_FLAVOR_FAILURE：上一次规格变更失败，记录未清除。 - GROWING_CLUSTER_RESOURCES_FAILURE：上一次冷热分离资源创建失败，记录未清除。 - VIRTUAL_CLUSTER_UPDATING_FAILURE：上一次虚拟集群配置变更失败，记录未清除。 - MODIFY_MOVE_FACTOR_FAILED：上一次副本迁移系数修改失败，记录未清除。 - STORAGE_ACTION_FAILED：上一次存储操作失败，记录未清除。 - RESTART_INSTANCE_FAILURE：上一次实例重启失败，记录未清除。 - SHRINKING_FAILED：上一次缩容或数据迁移失败，记录未清除。 - CLUSTER_CREATE_ECS_FAILED：集群创建时 ECS 资源创建失败。 - CLUSTER_CREATE_OBS_FAILED：集群创建时 OBS 资源创建失败。 - CLUSTER_CREATE_PORT_FAILED：集群创建时端口申请失败。 - CLUSTER_CREATE_SERVER_GROUP_FAILED：集群创建时云服务器组创建失败。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setActions($actions)
    {
        $this->container['actions'] = $actions;
        return $this;
    }

    /**
    * Gets actionsCount
    *  **参数解释**：最近一次规格变更或容量变更的结果记录，用于提示变更失败的节点数量。 **约束限制**：不涉及。 **取值范围**：数组元素格式为「成功节点数,失败节点数」，例如 3,1 表示成功 3 个节点、失败 1 个节点； 仅当 actions 中包含 RESIZING_FLAVOR_FAILURE 或 RESIZING_DISK_FAILURE 时该记录才有实际展示意义； - 未发生过变更或记录已清理时返回空数组。 **默认取值**：不涉及。
    *
    * @return string[]|null
    */
    public function getActionsCount()
    {
        return $this->container['actionsCount'];
    }

    /**
    * Sets actionsCount
    *
    * @param string[]|null $actionsCount **参数解释**：最近一次规格变更或容量变更的结果记录，用于提示变更失败的节点数量。 **约束限制**：不涉及。 **取值范围**：数组元素格式为「成功节点数,失败节点数」，例如 3,1 表示成功 3 个节点、失败 1 个节点； 仅当 actions 中包含 RESIZING_FLAVOR_FAILURE 或 RESIZING_DISK_FAILURE 时该记录才有实际展示意义； - 未发生过变更或记录已清理时返回空数组。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setActionsCount($actionsCount)
    {
        $this->container['actionsCount'] = $actionsCount;
        return $this;
    }

    /**
    * Gets tags
    *  **参数解释**：集群的标签列表。 **约束限制**：不涉及。 **取值范围**：数组元素为标签键值对，见 ResourceTag；无标签时返回空数组。 **默认取值**：不涉及。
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
    * @param \HuaweiCloud\SDK\CloudTable\V3\Model\ResourceTag[]|null $tags **参数解释**：集群的标签列表。 **约束限制**：不涉及。 **取值范围**：数组元素为标签键值对，见 ResourceTag；无标签时返回空数组。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setTags($tags)
    {
        $this->container['tags'] = $tags;
        return $this;
    }

    /**
    * Gets clusterId
    *  **参数解释**：集群ID。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    *
    * @return string|null
    */
    public function getClusterId()
    {
        return $this->container['clusterId'];
    }

    /**
    * Sets clusterId
    *
    * @param string|null $clusterId **参数解释**：集群ID。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setClusterId($clusterId)
    {
        $this->container['clusterId'] = $clusterId;
        return $this;
    }

    /**
    * Gets clusterName
    *  **参数解释**：集群名称。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    *
    * @return string|null
    */
    public function getClusterName()
    {
        return $this->container['clusterName'];
    }

    /**
    * Sets clusterName
    *
    * @param string|null $clusterName **参数解释**：集群名称。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setClusterName($clusterName)
    {
        $this->container['clusterName'] = $clusterName;
        return $this;
    }

    /**
    * Gets clusterAlias
    *  **参数解释**：集群别名，用于控制台展示。 **约束限制**：不涉及。 **取值范围**：长度 4-32 个字符，以字母开头，只允许字母、数字与连字符；集群未设置别名时不返回该字段。 **默认取值**：不涉及。
    *
    * @return string|null
    */
    public function getClusterAlias()
    {
        return $this->container['clusterAlias'];
    }

    /**
    * Sets clusterAlias
    *
    * @param string|null $clusterAlias **参数解释**：集群别名，用于控制台展示。 **约束限制**：不涉及。 **取值范围**：长度 4-32 个字符，以字母开头，只允许字母、数字与连字符；集群未设置别名时不返回该字段。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setClusterAlias($clusterAlias)
    {
        $this->container['clusterAlias'] = $clusterAlias;
        return $this;
    }

    /**
    * Gets status
    *  **参数解释**：集群状态。 **约束限制**：不涉及。 **取值范围**：ACTIVE（运行中）、BUILD（创建中）、DELETE（已删除）、DOWN（不可用）、ERROR（异常）、PENDING_DELETE（删除中）、 PENDING_UPDATE（变更中）、UNKNOWN（状态未知）。 **默认取值**：不涉及。
    *
    * @return string|null
    */
    public function getStatus()
    {
        return $this->container['status'];
    }

    /**
    * Sets status
    *
    * @param string|null $status **参数解释**：集群状态。 **约束限制**：不涉及。 **取值范围**：ACTIVE（运行中）、BUILD（创建中）、DELETE（已删除）、DOWN（不可用）、ERROR（异常）、PENDING_DELETE（删除中）、 PENDING_UPDATE（变更中）、UNKNOWN（状态未知）。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setStatus($status)
    {
        $this->container['status'] = $status;
        return $this;
    }

    /**
    * Gets datastore
    *  datastore
    *
    * @return \HuaweiCloud\SDK\CloudTable\V3\Model\ClusterDatastore|null
    */
    public function getDatastore()
    {
        return $this->container['datastore'];
    }

    /**
    * Sets datastore
    *
    * @param \HuaweiCloud\SDK\CloudTable\V3\Model\ClusterDatastore|null $datastore datastore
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
    *  **参数解释**：集群所在可用区。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符，取值见可用区查询接口。 **默认取值**：不涉及。
    *
    * @return string|null
    */
    public function getAvailabilityZone()
    {
        return $this->container['availabilityZone'];
    }

    /**
    * Sets availabilityZone
    *
    * @param string|null $availabilityZone **参数解释**：集群所在可用区。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符，取值见可用区查询接口。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setAvailabilityZone($availabilityZone)
    {
        $this->container['availabilityZone'] = $availabilityZone;
        return $this;
    }

    /**
    * Gets createdAt
    *  **参数解释**：集群创建时间。 **约束限制**：不涉及。 **取值范围**：符合 yyyy-MM-dd'T'HH:mm:ss 格式的时间字符串。 **默认取值**：不涉及。
    *
    * @return string|null
    */
    public function getCreatedAt()
    {
        return $this->container['createdAt'];
    }

    /**
    * Sets createdAt
    *
    * @param string|null $createdAt **参数解释**：集群创建时间。 **约束限制**：不涉及。 **取值范围**：符合 yyyy-MM-dd'T'HH:mm:ss 格式的时间字符串。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setCreatedAt($createdAt)
    {
        $this->container['createdAt'] = $createdAt;
        return $this;
    }

    /**
    * Gets updatedAt
    *  **参数解释**：集群最近更新时间。 **约束限制**：不涉及。 **取值范围**：符合 yyyy-MM-dd'T'HH:mm:ss 格式的时间字符串。 **默认取值**：不涉及，无更新记录时取创建时间。
    *
    * @return string|null
    */
    public function getUpdatedAt()
    {
        return $this->container['updatedAt'];
    }

    /**
    * Sets updatedAt
    *
    * @param string|null $updatedAt **参数解释**：集群最近更新时间。 **约束限制**：不涉及。 **取值范围**：符合 yyyy-MM-dd'T'HH:mm:ss 格式的时间字符串。 **默认取值**：不涉及，无更新记录时取创建时间。
    *
    * @return $this
    */
    public function setUpdatedAt($updatedAt)
    {
        $this->container['updatedAt'] = $updatedAt;
        return $this;
    }

    /**
    * Gets vpcId
    *  **参数解释**：虚拟私有云ID。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    *
    * @return string|null
    */
    public function getVpcId()
    {
        return $this->container['vpcId'];
    }

    /**
    * Sets vpcId
    *
    * @param string|null $vpcId **参数解释**：虚拟私有云ID。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setVpcId($vpcId)
    {
        $this->container['vpcId'] = $vpcId;
        return $this;
    }

    /**
    * Gets subnetId
    *  **参数解释**：子网ID。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    *
    * @return string|null
    */
    public function getSubnetId()
    {
        return $this->container['subnetId'];
    }

    /**
    * Sets subnetId
    *
    * @param string|null $subnetId **参数解释**：子网ID。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setSubnetId($subnetId)
    {
        $this->container['subnetId'] = $subnetId;
        return $this;
    }

    /**
    * Gets securityGroupId
    *  **参数解释**：安全组ID。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    *
    * @return string|null
    */
    public function getSecurityGroupId()
    {
        return $this->container['securityGroupId'];
    }

    /**
    * Sets securityGroupId
    *
    * @param string|null $securityGroupId **参数解释**：安全组ID。 **约束限制**：不涉及。 **取值范围**：长度 1-64 个字符。 **默认取值**：不涉及。
    *
    * @return $this
    */
    public function setSecurityGroupId($securityGroupId)
    {
        $this->container['securityGroupId'] = $securityGroupId;
        return $this;
    }

    /**
    * Gets xRequestId
    *  xRequestId
    *
    * @return string|null
    */
    public function getXRequestId()
    {
        return $this->container['xRequestId'];
    }

    /**
    * Sets xRequestId
    *
    * @param string|null $xRequestId xRequestId
    *
    * @return $this
    */
    public function setXRequestId($xRequestId)
    {
        $this->container['xRequestId'] = $xRequestId;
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

