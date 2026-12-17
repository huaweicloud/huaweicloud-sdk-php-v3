<?php

namespace HuaweiCloud\SDK\ModelArts\V1\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class ResourceUsageDetail implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'ResourceUsageDetail';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * deploymentName  **参数解释：** 部署名称。 **取值范围：** 不涉及。
    * deploymentId  **参数解释：** 部署ID。 **取值范围：** 不涉及。
    * poolId  **参数解释：** 资源池ID。 **取值范围：** 不涉及。
    * poolName  **参数解释：** 资源池名称。 **取值范围：** 不涉及。
    * status  **参数解释：** 部署状态。 **取值范围：** - DEPLOYING：部署中。 - FAILED：失败。 - STOPPED：停止。 - RUNNING：运行中。 - DELETING：删除中。 - STOPPING：停止中。 - CONCERNING：告警。 - UPGRADING：升级中。 - ERROR：异常。 - INTERRUPTING：中断中。
    * resources  resources
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'deploymentName' => 'string',
            'deploymentId' => 'string',
            'poolId' => 'string',
            'poolName' => 'string',
            'status' => 'string',
            'resources' => '\HuaweiCloud\SDK\ModelArts\V1\Model\ResourceSummary'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * deploymentName  **参数解释：** 部署名称。 **取值范围：** 不涉及。
    * deploymentId  **参数解释：** 部署ID。 **取值范围：** 不涉及。
    * poolId  **参数解释：** 资源池ID。 **取值范围：** 不涉及。
    * poolName  **参数解释：** 资源池名称。 **取值范围：** 不涉及。
    * status  **参数解释：** 部署状态。 **取值范围：** - DEPLOYING：部署中。 - FAILED：失败。 - STOPPED：停止。 - RUNNING：运行中。 - DELETING：删除中。 - STOPPING：停止中。 - CONCERNING：告警。 - UPGRADING：升级中。 - ERROR：异常。 - INTERRUPTING：中断中。
    * resources  resources
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'deploymentName' => null,
        'deploymentId' => null,
        'poolId' => null,
        'poolName' => null,
        'status' => null,
        'resources' => null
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
    * deploymentName  **参数解释：** 部署名称。 **取值范围：** 不涉及。
    * deploymentId  **参数解释：** 部署ID。 **取值范围：** 不涉及。
    * poolId  **参数解释：** 资源池ID。 **取值范围：** 不涉及。
    * poolName  **参数解释：** 资源池名称。 **取值范围：** 不涉及。
    * status  **参数解释：** 部署状态。 **取值范围：** - DEPLOYING：部署中。 - FAILED：失败。 - STOPPED：停止。 - RUNNING：运行中。 - DELETING：删除中。 - STOPPING：停止中。 - CONCERNING：告警。 - UPGRADING：升级中。 - ERROR：异常。 - INTERRUPTING：中断中。
    * resources  resources
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'deploymentName' => 'deployment_name',
            'deploymentId' => 'deployment_id',
            'poolId' => 'pool_id',
            'poolName' => 'pool_name',
            'status' => 'status',
            'resources' => 'resources'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * deploymentName  **参数解释：** 部署名称。 **取值范围：** 不涉及。
    * deploymentId  **参数解释：** 部署ID。 **取值范围：** 不涉及。
    * poolId  **参数解释：** 资源池ID。 **取值范围：** 不涉及。
    * poolName  **参数解释：** 资源池名称。 **取值范围：** 不涉及。
    * status  **参数解释：** 部署状态。 **取值范围：** - DEPLOYING：部署中。 - FAILED：失败。 - STOPPED：停止。 - RUNNING：运行中。 - DELETING：删除中。 - STOPPING：停止中。 - CONCERNING：告警。 - UPGRADING：升级中。 - ERROR：异常。 - INTERRUPTING：中断中。
    * resources  resources
    *
    * @var string[]
    */
    protected static $setters = [
            'deploymentName' => 'setDeploymentName',
            'deploymentId' => 'setDeploymentId',
            'poolId' => 'setPoolId',
            'poolName' => 'setPoolName',
            'status' => 'setStatus',
            'resources' => 'setResources'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * deploymentName  **参数解释：** 部署名称。 **取值范围：** 不涉及。
    * deploymentId  **参数解释：** 部署ID。 **取值范围：** 不涉及。
    * poolId  **参数解释：** 资源池ID。 **取值范围：** 不涉及。
    * poolName  **参数解释：** 资源池名称。 **取值范围：** 不涉及。
    * status  **参数解释：** 部署状态。 **取值范围：** - DEPLOYING：部署中。 - FAILED：失败。 - STOPPED：停止。 - RUNNING：运行中。 - DELETING：删除中。 - STOPPING：停止中。 - CONCERNING：告警。 - UPGRADING：升级中。 - ERROR：异常。 - INTERRUPTING：中断中。
    * resources  resources
    *
    * @var string[]
    */
    protected static $getters = [
            'deploymentName' => 'getDeploymentName',
            'deploymentId' => 'getDeploymentId',
            'poolId' => 'getPoolId',
            'poolName' => 'getPoolName',
            'status' => 'getStatus',
            'resources' => 'getResources'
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
        $this->container['deploymentName'] = isset($data['deploymentName']) ? $data['deploymentName'] : null;
        $this->container['deploymentId'] = isset($data['deploymentId']) ? $data['deploymentId'] : null;
        $this->container['poolId'] = isset($data['poolId']) ? $data['poolId'] : null;
        $this->container['poolName'] = isset($data['poolName']) ? $data['poolName'] : null;
        $this->container['status'] = isset($data['status']) ? $data['status'] : null;
        $this->container['resources'] = isset($data['resources']) ? $data['resources'] : null;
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
    * Gets deploymentName
    *  **参数解释：** 部署名称。 **取值范围：** 不涉及。
    *
    * @return string|null
    */
    public function getDeploymentName()
    {
        return $this->container['deploymentName'];
    }

    /**
    * Sets deploymentName
    *
    * @param string|null $deploymentName **参数解释：** 部署名称。 **取值范围：** 不涉及。
    *
    * @return $this
    */
    public function setDeploymentName($deploymentName)
    {
        $this->container['deploymentName'] = $deploymentName;
        return $this;
    }

    /**
    * Gets deploymentId
    *  **参数解释：** 部署ID。 **取值范围：** 不涉及。
    *
    * @return string|null
    */
    public function getDeploymentId()
    {
        return $this->container['deploymentId'];
    }

    /**
    * Sets deploymentId
    *
    * @param string|null $deploymentId **参数解释：** 部署ID。 **取值范围：** 不涉及。
    *
    * @return $this
    */
    public function setDeploymentId($deploymentId)
    {
        $this->container['deploymentId'] = $deploymentId;
        return $this;
    }

    /**
    * Gets poolId
    *  **参数解释：** 资源池ID。 **取值范围：** 不涉及。
    *
    * @return string|null
    */
    public function getPoolId()
    {
        return $this->container['poolId'];
    }

    /**
    * Sets poolId
    *
    * @param string|null $poolId **参数解释：** 资源池ID。 **取值范围：** 不涉及。
    *
    * @return $this
    */
    public function setPoolId($poolId)
    {
        $this->container['poolId'] = $poolId;
        return $this;
    }

    /**
    * Gets poolName
    *  **参数解释：** 资源池名称。 **取值范围：** 不涉及。
    *
    * @return string|null
    */
    public function getPoolName()
    {
        return $this->container['poolName'];
    }

    /**
    * Sets poolName
    *
    * @param string|null $poolName **参数解释：** 资源池名称。 **取值范围：** 不涉及。
    *
    * @return $this
    */
    public function setPoolName($poolName)
    {
        $this->container['poolName'] = $poolName;
        return $this;
    }

    /**
    * Gets status
    *  **参数解释：** 部署状态。 **取值范围：** - DEPLOYING：部署中。 - FAILED：失败。 - STOPPED：停止。 - RUNNING：运行中。 - DELETING：删除中。 - STOPPING：停止中。 - CONCERNING：告警。 - UPGRADING：升级中。 - ERROR：异常。 - INTERRUPTING：中断中。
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
    * @param string|null $status **参数解释：** 部署状态。 **取值范围：** - DEPLOYING：部署中。 - FAILED：失败。 - STOPPED：停止。 - RUNNING：运行中。 - DELETING：删除中。 - STOPPING：停止中。 - CONCERNING：告警。 - UPGRADING：升级中。 - ERROR：异常。 - INTERRUPTING：中断中。
    *
    * @return $this
    */
    public function setStatus($status)
    {
        $this->container['status'] = $status;
        return $this;
    }

    /**
    * Gets resources
    *  resources
    *
    * @return \HuaweiCloud\SDK\ModelArts\V1\Model\ResourceSummary|null
    */
    public function getResources()
    {
        return $this->container['resources'];
    }

    /**
    * Sets resources
    *
    * @param \HuaweiCloud\SDK\ModelArts\V1\Model\ResourceSummary|null $resources resources
    *
    * @return $this
    */
    public function setResources($resources)
    {
        $this->container['resources'] = $resources;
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

