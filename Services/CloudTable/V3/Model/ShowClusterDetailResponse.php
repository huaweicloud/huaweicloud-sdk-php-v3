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
    * actions  **参数解释**：集群当前正在执行的动作，或最近一次失败后尚未清除的失败记录，用于判断集群是否处于变更中。 **取值范围**： - ADD_DISK：正在为集群增加磁盘（仅StarRocks支持） - RESIZING_DISK：正在扩容已有磁盘的容量 - RESIZING_FLAVOR：正在变更节点规格 - GROWING：正在扩容节点 - GROWING_CLUSTER_RESOURCES：正在创建冷热分离所需的资源 - SCALE_INING：正在缩容节点 - SHRINKING：缩容后正在进行数据迁移 - VIRTUAL_CLUSTER_UPDATING：正在变更虚拟集群配置（ClickHouse、Doris） - COPIER_TASK_EXECUTING：正在执行数据迁移任务（ClickHouse副本搬运） - MODIFY_MOVE_FACTOR：正在修改ClickHouse副本迁移系数 - DORIS_MODIFY_SETTING：正在修改Doris集群参数 - BACKING_UP_SNAPSHOT：正在创建备份 - RESTORING_SNAPSHOT：正在从备份恢复数据 - CREATING_CATALOG_CONNECT：正在创建外部Catalog连接 - DELETING_CATALOG_CONNECT：正在删除外部Catalog连接 - STORAGE_OPERATING：正在执行磁盘挂载、卸载等存储操作 - REBOOTING：正在重启节点 - RESTART_INSTANCE_ACTION：正在重启单个实例 - CREATING：集群仍在创建过程中 - ADD_DISK_FAILED：增加磁盘失败 - RESIZING_DISK_FAILURE：磁盘扩容失败 - RESIZING_FLAVOR_FAILURE：规格变更失败 - GROWING_CLUSTER_RESOURCES_FAILURE：冷热分离资源创建失败 - VIRTUAL_CLUSTER_UPDATING_FAILURE：虚拟集群配置变更失败 - MODIFY_MOVE_FACTOR_FAILED：副本迁移系数修改失败 - RESTART_INSTANCE_FAILURE：实例重启失败 - SHRINKING_FAILED：缩容或数据迁移失败 - CLUSTER_CREATE_ECS_FAILED：集群创建时ECS资源创建失败 - CLUSTER_CREATE_OBS_FAILED：集群创建时OBS资源创建失败 - CLUSTER_CREATE_PORT_FAILED：集群创建时端口申请失败 - CLUSTER_CREATE_SERVER_GROUP_FAILED：集群创建时云服务器组创建失败
    * actionsCount  **参数解释**：最近一次规格变更或磁盘容量变更成功/失败的节点数量。 **取值范围**：数组元素格式为：成功节点数,失败节点数，例如3,1表示成功3个节点、失败1个节点。仅当actions中包含RESIZING_FLAVOR_FAILURE或RESIZING_DISK_FAILURE时，该记录才有实际展示意义。未发生过变更或重新尝试变更成功时返回空数组。
    * tags  **参数解释**：集群的标签列表。 **取值范围**：数组元素为标签键值对，见ResourceTag。无标签时返回空数组。
    * clusterId  **参数解释**：集群ID。 **取值范围**：只能由英文字母、数字及“-”组成，且长度为1-64个字符。
    * clusterName  **参数解释**：集群名称。 **取值范围**：只能由英文字母、数字及“-”组成，以英文字母开头，且长度为4-32个字符。
    * clusterAlias  **参数解释**：集群别名，用于控制台展示。 **取值范围**：只能由英文字母、数字及“-”组成，以英文字母开头，且长度为4-32个字符。集群未设置别名时不返回该字段。
    * status  **参数解释**：集群状态。 **取值范围**： - ACTIVE：运行中 - BUILD：创建中 - DELETE：已删除 - DOWN：不可用 - ERROR：异常 - PENDING_DELETE：删除中 - PENDING_UPDATE：变更中 - UNKNOWN：状态未知
    * datastore  datastore
    * availabilityZone  **参数解释**：集群所在可用区。 **取值范围**：不涉及
    * createdAt  **参数解释**：集群创建时间。 **取值范围**：符合yyyy-MM-dd'T'HH:mm:ss格式的时间字符串。
    * updatedAt  **参数解释**：集群最近更新时间。 **取值范围**：符合yyyy-MM-dd'T'HH:mm:ss格式的时间字符串。
    * vpcId  **参数解释**：虚拟私有云ID。 **取值范围**：不涉及
    * subnetId  **参数解释**：子网ID。 **取值范围**：不涉及
    * securityGroupId  **参数解释**：安全组ID。 **取值范围**：不涉及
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
    * actions  **参数解释**：集群当前正在执行的动作，或最近一次失败后尚未清除的失败记录，用于判断集群是否处于变更中。 **取值范围**： - ADD_DISK：正在为集群增加磁盘（仅StarRocks支持） - RESIZING_DISK：正在扩容已有磁盘的容量 - RESIZING_FLAVOR：正在变更节点规格 - GROWING：正在扩容节点 - GROWING_CLUSTER_RESOURCES：正在创建冷热分离所需的资源 - SCALE_INING：正在缩容节点 - SHRINKING：缩容后正在进行数据迁移 - VIRTUAL_CLUSTER_UPDATING：正在变更虚拟集群配置（ClickHouse、Doris） - COPIER_TASK_EXECUTING：正在执行数据迁移任务（ClickHouse副本搬运） - MODIFY_MOVE_FACTOR：正在修改ClickHouse副本迁移系数 - DORIS_MODIFY_SETTING：正在修改Doris集群参数 - BACKING_UP_SNAPSHOT：正在创建备份 - RESTORING_SNAPSHOT：正在从备份恢复数据 - CREATING_CATALOG_CONNECT：正在创建外部Catalog连接 - DELETING_CATALOG_CONNECT：正在删除外部Catalog连接 - STORAGE_OPERATING：正在执行磁盘挂载、卸载等存储操作 - REBOOTING：正在重启节点 - RESTART_INSTANCE_ACTION：正在重启单个实例 - CREATING：集群仍在创建过程中 - ADD_DISK_FAILED：增加磁盘失败 - RESIZING_DISK_FAILURE：磁盘扩容失败 - RESIZING_FLAVOR_FAILURE：规格变更失败 - GROWING_CLUSTER_RESOURCES_FAILURE：冷热分离资源创建失败 - VIRTUAL_CLUSTER_UPDATING_FAILURE：虚拟集群配置变更失败 - MODIFY_MOVE_FACTOR_FAILED：副本迁移系数修改失败 - RESTART_INSTANCE_FAILURE：实例重启失败 - SHRINKING_FAILED：缩容或数据迁移失败 - CLUSTER_CREATE_ECS_FAILED：集群创建时ECS资源创建失败 - CLUSTER_CREATE_OBS_FAILED：集群创建时OBS资源创建失败 - CLUSTER_CREATE_PORT_FAILED：集群创建时端口申请失败 - CLUSTER_CREATE_SERVER_GROUP_FAILED：集群创建时云服务器组创建失败
    * actionsCount  **参数解释**：最近一次规格变更或磁盘容量变更成功/失败的节点数量。 **取值范围**：数组元素格式为：成功节点数,失败节点数，例如3,1表示成功3个节点、失败1个节点。仅当actions中包含RESIZING_FLAVOR_FAILURE或RESIZING_DISK_FAILURE时，该记录才有实际展示意义。未发生过变更或重新尝试变更成功时返回空数组。
    * tags  **参数解释**：集群的标签列表。 **取值范围**：数组元素为标签键值对，见ResourceTag。无标签时返回空数组。
    * clusterId  **参数解释**：集群ID。 **取值范围**：只能由英文字母、数字及“-”组成，且长度为1-64个字符。
    * clusterName  **参数解释**：集群名称。 **取值范围**：只能由英文字母、数字及“-”组成，以英文字母开头，且长度为4-32个字符。
    * clusterAlias  **参数解释**：集群别名，用于控制台展示。 **取值范围**：只能由英文字母、数字及“-”组成，以英文字母开头，且长度为4-32个字符。集群未设置别名时不返回该字段。
    * status  **参数解释**：集群状态。 **取值范围**： - ACTIVE：运行中 - BUILD：创建中 - DELETE：已删除 - DOWN：不可用 - ERROR：异常 - PENDING_DELETE：删除中 - PENDING_UPDATE：变更中 - UNKNOWN：状态未知
    * datastore  datastore
    * availabilityZone  **参数解释**：集群所在可用区。 **取值范围**：不涉及
    * createdAt  **参数解释**：集群创建时间。 **取值范围**：符合yyyy-MM-dd'T'HH:mm:ss格式的时间字符串。
    * updatedAt  **参数解释**：集群最近更新时间。 **取值范围**：符合yyyy-MM-dd'T'HH:mm:ss格式的时间字符串。
    * vpcId  **参数解释**：虚拟私有云ID。 **取值范围**：不涉及
    * subnetId  **参数解释**：子网ID。 **取值范围**：不涉及
    * securityGroupId  **参数解释**：安全组ID。 **取值范围**：不涉及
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
    * actions  **参数解释**：集群当前正在执行的动作，或最近一次失败后尚未清除的失败记录，用于判断集群是否处于变更中。 **取值范围**： - ADD_DISK：正在为集群增加磁盘（仅StarRocks支持） - RESIZING_DISK：正在扩容已有磁盘的容量 - RESIZING_FLAVOR：正在变更节点规格 - GROWING：正在扩容节点 - GROWING_CLUSTER_RESOURCES：正在创建冷热分离所需的资源 - SCALE_INING：正在缩容节点 - SHRINKING：缩容后正在进行数据迁移 - VIRTUAL_CLUSTER_UPDATING：正在变更虚拟集群配置（ClickHouse、Doris） - COPIER_TASK_EXECUTING：正在执行数据迁移任务（ClickHouse副本搬运） - MODIFY_MOVE_FACTOR：正在修改ClickHouse副本迁移系数 - DORIS_MODIFY_SETTING：正在修改Doris集群参数 - BACKING_UP_SNAPSHOT：正在创建备份 - RESTORING_SNAPSHOT：正在从备份恢复数据 - CREATING_CATALOG_CONNECT：正在创建外部Catalog连接 - DELETING_CATALOG_CONNECT：正在删除外部Catalog连接 - STORAGE_OPERATING：正在执行磁盘挂载、卸载等存储操作 - REBOOTING：正在重启节点 - RESTART_INSTANCE_ACTION：正在重启单个实例 - CREATING：集群仍在创建过程中 - ADD_DISK_FAILED：增加磁盘失败 - RESIZING_DISK_FAILURE：磁盘扩容失败 - RESIZING_FLAVOR_FAILURE：规格变更失败 - GROWING_CLUSTER_RESOURCES_FAILURE：冷热分离资源创建失败 - VIRTUAL_CLUSTER_UPDATING_FAILURE：虚拟集群配置变更失败 - MODIFY_MOVE_FACTOR_FAILED：副本迁移系数修改失败 - RESTART_INSTANCE_FAILURE：实例重启失败 - SHRINKING_FAILED：缩容或数据迁移失败 - CLUSTER_CREATE_ECS_FAILED：集群创建时ECS资源创建失败 - CLUSTER_CREATE_OBS_FAILED：集群创建时OBS资源创建失败 - CLUSTER_CREATE_PORT_FAILED：集群创建时端口申请失败 - CLUSTER_CREATE_SERVER_GROUP_FAILED：集群创建时云服务器组创建失败
    * actionsCount  **参数解释**：最近一次规格变更或磁盘容量变更成功/失败的节点数量。 **取值范围**：数组元素格式为：成功节点数,失败节点数，例如3,1表示成功3个节点、失败1个节点。仅当actions中包含RESIZING_FLAVOR_FAILURE或RESIZING_DISK_FAILURE时，该记录才有实际展示意义。未发生过变更或重新尝试变更成功时返回空数组。
    * tags  **参数解释**：集群的标签列表。 **取值范围**：数组元素为标签键值对，见ResourceTag。无标签时返回空数组。
    * clusterId  **参数解释**：集群ID。 **取值范围**：只能由英文字母、数字及“-”组成，且长度为1-64个字符。
    * clusterName  **参数解释**：集群名称。 **取值范围**：只能由英文字母、数字及“-”组成，以英文字母开头，且长度为4-32个字符。
    * clusterAlias  **参数解释**：集群别名，用于控制台展示。 **取值范围**：只能由英文字母、数字及“-”组成，以英文字母开头，且长度为4-32个字符。集群未设置别名时不返回该字段。
    * status  **参数解释**：集群状态。 **取值范围**： - ACTIVE：运行中 - BUILD：创建中 - DELETE：已删除 - DOWN：不可用 - ERROR：异常 - PENDING_DELETE：删除中 - PENDING_UPDATE：变更中 - UNKNOWN：状态未知
    * datastore  datastore
    * availabilityZone  **参数解释**：集群所在可用区。 **取值范围**：不涉及
    * createdAt  **参数解释**：集群创建时间。 **取值范围**：符合yyyy-MM-dd'T'HH:mm:ss格式的时间字符串。
    * updatedAt  **参数解释**：集群最近更新时间。 **取值范围**：符合yyyy-MM-dd'T'HH:mm:ss格式的时间字符串。
    * vpcId  **参数解释**：虚拟私有云ID。 **取值范围**：不涉及
    * subnetId  **参数解释**：子网ID。 **取值范围**：不涉及
    * securityGroupId  **参数解释**：安全组ID。 **取值范围**：不涉及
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
    * actions  **参数解释**：集群当前正在执行的动作，或最近一次失败后尚未清除的失败记录，用于判断集群是否处于变更中。 **取值范围**： - ADD_DISK：正在为集群增加磁盘（仅StarRocks支持） - RESIZING_DISK：正在扩容已有磁盘的容量 - RESIZING_FLAVOR：正在变更节点规格 - GROWING：正在扩容节点 - GROWING_CLUSTER_RESOURCES：正在创建冷热分离所需的资源 - SCALE_INING：正在缩容节点 - SHRINKING：缩容后正在进行数据迁移 - VIRTUAL_CLUSTER_UPDATING：正在变更虚拟集群配置（ClickHouse、Doris） - COPIER_TASK_EXECUTING：正在执行数据迁移任务（ClickHouse副本搬运） - MODIFY_MOVE_FACTOR：正在修改ClickHouse副本迁移系数 - DORIS_MODIFY_SETTING：正在修改Doris集群参数 - BACKING_UP_SNAPSHOT：正在创建备份 - RESTORING_SNAPSHOT：正在从备份恢复数据 - CREATING_CATALOG_CONNECT：正在创建外部Catalog连接 - DELETING_CATALOG_CONNECT：正在删除外部Catalog连接 - STORAGE_OPERATING：正在执行磁盘挂载、卸载等存储操作 - REBOOTING：正在重启节点 - RESTART_INSTANCE_ACTION：正在重启单个实例 - CREATING：集群仍在创建过程中 - ADD_DISK_FAILED：增加磁盘失败 - RESIZING_DISK_FAILURE：磁盘扩容失败 - RESIZING_FLAVOR_FAILURE：规格变更失败 - GROWING_CLUSTER_RESOURCES_FAILURE：冷热分离资源创建失败 - VIRTUAL_CLUSTER_UPDATING_FAILURE：虚拟集群配置变更失败 - MODIFY_MOVE_FACTOR_FAILED：副本迁移系数修改失败 - RESTART_INSTANCE_FAILURE：实例重启失败 - SHRINKING_FAILED：缩容或数据迁移失败 - CLUSTER_CREATE_ECS_FAILED：集群创建时ECS资源创建失败 - CLUSTER_CREATE_OBS_FAILED：集群创建时OBS资源创建失败 - CLUSTER_CREATE_PORT_FAILED：集群创建时端口申请失败 - CLUSTER_CREATE_SERVER_GROUP_FAILED：集群创建时云服务器组创建失败
    * actionsCount  **参数解释**：最近一次规格变更或磁盘容量变更成功/失败的节点数量。 **取值范围**：数组元素格式为：成功节点数,失败节点数，例如3,1表示成功3个节点、失败1个节点。仅当actions中包含RESIZING_FLAVOR_FAILURE或RESIZING_DISK_FAILURE时，该记录才有实际展示意义。未发生过变更或重新尝试变更成功时返回空数组。
    * tags  **参数解释**：集群的标签列表。 **取值范围**：数组元素为标签键值对，见ResourceTag。无标签时返回空数组。
    * clusterId  **参数解释**：集群ID。 **取值范围**：只能由英文字母、数字及“-”组成，且长度为1-64个字符。
    * clusterName  **参数解释**：集群名称。 **取值范围**：只能由英文字母、数字及“-”组成，以英文字母开头，且长度为4-32个字符。
    * clusterAlias  **参数解释**：集群别名，用于控制台展示。 **取值范围**：只能由英文字母、数字及“-”组成，以英文字母开头，且长度为4-32个字符。集群未设置别名时不返回该字段。
    * status  **参数解释**：集群状态。 **取值范围**： - ACTIVE：运行中 - BUILD：创建中 - DELETE：已删除 - DOWN：不可用 - ERROR：异常 - PENDING_DELETE：删除中 - PENDING_UPDATE：变更中 - UNKNOWN：状态未知
    * datastore  datastore
    * availabilityZone  **参数解释**：集群所在可用区。 **取值范围**：不涉及
    * createdAt  **参数解释**：集群创建时间。 **取值范围**：符合yyyy-MM-dd'T'HH:mm:ss格式的时间字符串。
    * updatedAt  **参数解释**：集群最近更新时间。 **取值范围**：符合yyyy-MM-dd'T'HH:mm:ss格式的时间字符串。
    * vpcId  **参数解释**：虚拟私有云ID。 **取值范围**：不涉及
    * subnetId  **参数解释**：子网ID。 **取值范围**：不涉及
    * securityGroupId  **参数解释**：安全组ID。 **取值范围**：不涉及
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
    * actions  **参数解释**：集群当前正在执行的动作，或最近一次失败后尚未清除的失败记录，用于判断集群是否处于变更中。 **取值范围**： - ADD_DISK：正在为集群增加磁盘（仅StarRocks支持） - RESIZING_DISK：正在扩容已有磁盘的容量 - RESIZING_FLAVOR：正在变更节点规格 - GROWING：正在扩容节点 - GROWING_CLUSTER_RESOURCES：正在创建冷热分离所需的资源 - SCALE_INING：正在缩容节点 - SHRINKING：缩容后正在进行数据迁移 - VIRTUAL_CLUSTER_UPDATING：正在变更虚拟集群配置（ClickHouse、Doris） - COPIER_TASK_EXECUTING：正在执行数据迁移任务（ClickHouse副本搬运） - MODIFY_MOVE_FACTOR：正在修改ClickHouse副本迁移系数 - DORIS_MODIFY_SETTING：正在修改Doris集群参数 - BACKING_UP_SNAPSHOT：正在创建备份 - RESTORING_SNAPSHOT：正在从备份恢复数据 - CREATING_CATALOG_CONNECT：正在创建外部Catalog连接 - DELETING_CATALOG_CONNECT：正在删除外部Catalog连接 - STORAGE_OPERATING：正在执行磁盘挂载、卸载等存储操作 - REBOOTING：正在重启节点 - RESTART_INSTANCE_ACTION：正在重启单个实例 - CREATING：集群仍在创建过程中 - ADD_DISK_FAILED：增加磁盘失败 - RESIZING_DISK_FAILURE：磁盘扩容失败 - RESIZING_FLAVOR_FAILURE：规格变更失败 - GROWING_CLUSTER_RESOURCES_FAILURE：冷热分离资源创建失败 - VIRTUAL_CLUSTER_UPDATING_FAILURE：虚拟集群配置变更失败 - MODIFY_MOVE_FACTOR_FAILED：副本迁移系数修改失败 - RESTART_INSTANCE_FAILURE：实例重启失败 - SHRINKING_FAILED：缩容或数据迁移失败 - CLUSTER_CREATE_ECS_FAILED：集群创建时ECS资源创建失败 - CLUSTER_CREATE_OBS_FAILED：集群创建时OBS资源创建失败 - CLUSTER_CREATE_PORT_FAILED：集群创建时端口申请失败 - CLUSTER_CREATE_SERVER_GROUP_FAILED：集群创建时云服务器组创建失败
    * actionsCount  **参数解释**：最近一次规格变更或磁盘容量变更成功/失败的节点数量。 **取值范围**：数组元素格式为：成功节点数,失败节点数，例如3,1表示成功3个节点、失败1个节点。仅当actions中包含RESIZING_FLAVOR_FAILURE或RESIZING_DISK_FAILURE时，该记录才有实际展示意义。未发生过变更或重新尝试变更成功时返回空数组。
    * tags  **参数解释**：集群的标签列表。 **取值范围**：数组元素为标签键值对，见ResourceTag。无标签时返回空数组。
    * clusterId  **参数解释**：集群ID。 **取值范围**：只能由英文字母、数字及“-”组成，且长度为1-64个字符。
    * clusterName  **参数解释**：集群名称。 **取值范围**：只能由英文字母、数字及“-”组成，以英文字母开头，且长度为4-32个字符。
    * clusterAlias  **参数解释**：集群别名，用于控制台展示。 **取值范围**：只能由英文字母、数字及“-”组成，以英文字母开头，且长度为4-32个字符。集群未设置别名时不返回该字段。
    * status  **参数解释**：集群状态。 **取值范围**： - ACTIVE：运行中 - BUILD：创建中 - DELETE：已删除 - DOWN：不可用 - ERROR：异常 - PENDING_DELETE：删除中 - PENDING_UPDATE：变更中 - UNKNOWN：状态未知
    * datastore  datastore
    * availabilityZone  **参数解释**：集群所在可用区。 **取值范围**：不涉及
    * createdAt  **参数解释**：集群创建时间。 **取值范围**：符合yyyy-MM-dd'T'HH:mm:ss格式的时间字符串。
    * updatedAt  **参数解释**：集群最近更新时间。 **取值范围**：符合yyyy-MM-dd'T'HH:mm:ss格式的时间字符串。
    * vpcId  **参数解释**：虚拟私有云ID。 **取值范围**：不涉及
    * subnetId  **参数解释**：子网ID。 **取值范围**：不涉及
    * securityGroupId  **参数解释**：安全组ID。 **取值范围**：不涉及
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
    *  **参数解释**：集群当前正在执行的动作，或最近一次失败后尚未清除的失败记录，用于判断集群是否处于变更中。 **取值范围**： - ADD_DISK：正在为集群增加磁盘（仅StarRocks支持） - RESIZING_DISK：正在扩容已有磁盘的容量 - RESIZING_FLAVOR：正在变更节点规格 - GROWING：正在扩容节点 - GROWING_CLUSTER_RESOURCES：正在创建冷热分离所需的资源 - SCALE_INING：正在缩容节点 - SHRINKING：缩容后正在进行数据迁移 - VIRTUAL_CLUSTER_UPDATING：正在变更虚拟集群配置（ClickHouse、Doris） - COPIER_TASK_EXECUTING：正在执行数据迁移任务（ClickHouse副本搬运） - MODIFY_MOVE_FACTOR：正在修改ClickHouse副本迁移系数 - DORIS_MODIFY_SETTING：正在修改Doris集群参数 - BACKING_UP_SNAPSHOT：正在创建备份 - RESTORING_SNAPSHOT：正在从备份恢复数据 - CREATING_CATALOG_CONNECT：正在创建外部Catalog连接 - DELETING_CATALOG_CONNECT：正在删除外部Catalog连接 - STORAGE_OPERATING：正在执行磁盘挂载、卸载等存储操作 - REBOOTING：正在重启节点 - RESTART_INSTANCE_ACTION：正在重启单个实例 - CREATING：集群仍在创建过程中 - ADD_DISK_FAILED：增加磁盘失败 - RESIZING_DISK_FAILURE：磁盘扩容失败 - RESIZING_FLAVOR_FAILURE：规格变更失败 - GROWING_CLUSTER_RESOURCES_FAILURE：冷热分离资源创建失败 - VIRTUAL_CLUSTER_UPDATING_FAILURE：虚拟集群配置变更失败 - MODIFY_MOVE_FACTOR_FAILED：副本迁移系数修改失败 - RESTART_INSTANCE_FAILURE：实例重启失败 - SHRINKING_FAILED：缩容或数据迁移失败 - CLUSTER_CREATE_ECS_FAILED：集群创建时ECS资源创建失败 - CLUSTER_CREATE_OBS_FAILED：集群创建时OBS资源创建失败 - CLUSTER_CREATE_PORT_FAILED：集群创建时端口申请失败 - CLUSTER_CREATE_SERVER_GROUP_FAILED：集群创建时云服务器组创建失败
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
    * @param string[]|null $actions **参数解释**：集群当前正在执行的动作，或最近一次失败后尚未清除的失败记录，用于判断集群是否处于变更中。 **取值范围**： - ADD_DISK：正在为集群增加磁盘（仅StarRocks支持） - RESIZING_DISK：正在扩容已有磁盘的容量 - RESIZING_FLAVOR：正在变更节点规格 - GROWING：正在扩容节点 - GROWING_CLUSTER_RESOURCES：正在创建冷热分离所需的资源 - SCALE_INING：正在缩容节点 - SHRINKING：缩容后正在进行数据迁移 - VIRTUAL_CLUSTER_UPDATING：正在变更虚拟集群配置（ClickHouse、Doris） - COPIER_TASK_EXECUTING：正在执行数据迁移任务（ClickHouse副本搬运） - MODIFY_MOVE_FACTOR：正在修改ClickHouse副本迁移系数 - DORIS_MODIFY_SETTING：正在修改Doris集群参数 - BACKING_UP_SNAPSHOT：正在创建备份 - RESTORING_SNAPSHOT：正在从备份恢复数据 - CREATING_CATALOG_CONNECT：正在创建外部Catalog连接 - DELETING_CATALOG_CONNECT：正在删除外部Catalog连接 - STORAGE_OPERATING：正在执行磁盘挂载、卸载等存储操作 - REBOOTING：正在重启节点 - RESTART_INSTANCE_ACTION：正在重启单个实例 - CREATING：集群仍在创建过程中 - ADD_DISK_FAILED：增加磁盘失败 - RESIZING_DISK_FAILURE：磁盘扩容失败 - RESIZING_FLAVOR_FAILURE：规格变更失败 - GROWING_CLUSTER_RESOURCES_FAILURE：冷热分离资源创建失败 - VIRTUAL_CLUSTER_UPDATING_FAILURE：虚拟集群配置变更失败 - MODIFY_MOVE_FACTOR_FAILED：副本迁移系数修改失败 - RESTART_INSTANCE_FAILURE：实例重启失败 - SHRINKING_FAILED：缩容或数据迁移失败 - CLUSTER_CREATE_ECS_FAILED：集群创建时ECS资源创建失败 - CLUSTER_CREATE_OBS_FAILED：集群创建时OBS资源创建失败 - CLUSTER_CREATE_PORT_FAILED：集群创建时端口申请失败 - CLUSTER_CREATE_SERVER_GROUP_FAILED：集群创建时云服务器组创建失败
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
    *  **参数解释**：最近一次规格变更或磁盘容量变更成功/失败的节点数量。 **取值范围**：数组元素格式为：成功节点数,失败节点数，例如3,1表示成功3个节点、失败1个节点。仅当actions中包含RESIZING_FLAVOR_FAILURE或RESIZING_DISK_FAILURE时，该记录才有实际展示意义。未发生过变更或重新尝试变更成功时返回空数组。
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
    * @param string[]|null $actionsCount **参数解释**：最近一次规格变更或磁盘容量变更成功/失败的节点数量。 **取值范围**：数组元素格式为：成功节点数,失败节点数，例如3,1表示成功3个节点、失败1个节点。仅当actions中包含RESIZING_FLAVOR_FAILURE或RESIZING_DISK_FAILURE时，该记录才有实际展示意义。未发生过变更或重新尝试变更成功时返回空数组。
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
    *  **参数解释**：集群的标签列表。 **取值范围**：数组元素为标签键值对，见ResourceTag。无标签时返回空数组。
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
    * @param \HuaweiCloud\SDK\CloudTable\V3\Model\ResourceTag[]|null $tags **参数解释**：集群的标签列表。 **取值范围**：数组元素为标签键值对，见ResourceTag。无标签时返回空数组。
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
    *  **参数解释**：集群ID。 **取值范围**：只能由英文字母、数字及“-”组成，且长度为1-64个字符。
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
    * @param string|null $clusterId **参数解释**：集群ID。 **取值范围**：只能由英文字母、数字及“-”组成，且长度为1-64个字符。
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
    *  **参数解释**：集群名称。 **取值范围**：只能由英文字母、数字及“-”组成，以英文字母开头，且长度为4-32个字符。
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
    * @param string|null $clusterName **参数解释**：集群名称。 **取值范围**：只能由英文字母、数字及“-”组成，以英文字母开头，且长度为4-32个字符。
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
    *  **参数解释**：集群别名，用于控制台展示。 **取值范围**：只能由英文字母、数字及“-”组成，以英文字母开头，且长度为4-32个字符。集群未设置别名时不返回该字段。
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
    * @param string|null $clusterAlias **参数解释**：集群别名，用于控制台展示。 **取值范围**：只能由英文字母、数字及“-”组成，以英文字母开头，且长度为4-32个字符。集群未设置别名时不返回该字段。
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
    *  **参数解释**：集群状态。 **取值范围**： - ACTIVE：运行中 - BUILD：创建中 - DELETE：已删除 - DOWN：不可用 - ERROR：异常 - PENDING_DELETE：删除中 - PENDING_UPDATE：变更中 - UNKNOWN：状态未知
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
    * @param string|null $status **参数解释**：集群状态。 **取值范围**： - ACTIVE：运行中 - BUILD：创建中 - DELETE：已删除 - DOWN：不可用 - ERROR：异常 - PENDING_DELETE：删除中 - PENDING_UPDATE：变更中 - UNKNOWN：状态未知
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
    *  **参数解释**：集群所在可用区。 **取值范围**：不涉及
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
    * @param string|null $availabilityZone **参数解释**：集群所在可用区。 **取值范围**：不涉及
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
    *  **参数解释**：集群创建时间。 **取值范围**：符合yyyy-MM-dd'T'HH:mm:ss格式的时间字符串。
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
    * @param string|null $createdAt **参数解释**：集群创建时间。 **取值范围**：符合yyyy-MM-dd'T'HH:mm:ss格式的时间字符串。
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
    *  **参数解释**：集群最近更新时间。 **取值范围**：符合yyyy-MM-dd'T'HH:mm:ss格式的时间字符串。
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
    * @param string|null $updatedAt **参数解释**：集群最近更新时间。 **取值范围**：符合yyyy-MM-dd'T'HH:mm:ss格式的时间字符串。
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
    *  **参数解释**：虚拟私有云ID。 **取值范围**：不涉及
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
    * @param string|null $vpcId **参数解释**：虚拟私有云ID。 **取值范围**：不涉及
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
    *  **参数解释**：子网ID。 **取值范围**：不涉及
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
    * @param string|null $subnetId **参数解释**：子网ID。 **取值范围**：不涉及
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
    *  **参数解释**：安全组ID。 **取值范围**：不涉及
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
    * @param string|null $securityGroupId **参数解释**：安全组ID。 **取值范围**：不涉及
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

