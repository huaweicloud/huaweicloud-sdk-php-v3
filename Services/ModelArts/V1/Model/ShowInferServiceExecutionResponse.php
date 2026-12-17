<?php

namespace HuaweiCloud\SDK\ModelArts\V1\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class ShowInferServiceExecutionResponse implements ModelInterface, ArrayAccess
{
    use SdkResponse;
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'ShowInferServiceExecutionResponse';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * endpoint  **参数解释：** 资源池api-server地址。 **取值范围：** 不涉及。
    * podName  **参数解释：** 待登录的容器名。 **取值范围：** 不涉及。
    * podStatus  **参数解释：** pod状态。 **取值范围：** 不涉及。
    * containerName  **参数解释：** 待登录的容器名。 **取值范围：** 不涉及。
    * namespace  **参数解释：** pod所在的namespace。 **取值范围：** 不涉及。
    * clusterToken  **参数解释：** 集群所属租户token。 **取值范围：** 不涉及。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'endpoint' => 'string',
            'podName' => 'string',
            'podStatus' => 'string',
            'containerName' => 'string',
            'namespace' => 'string',
            'clusterToken' => 'string'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * endpoint  **参数解释：** 资源池api-server地址。 **取值范围：** 不涉及。
    * podName  **参数解释：** 待登录的容器名。 **取值范围：** 不涉及。
    * podStatus  **参数解释：** pod状态。 **取值范围：** 不涉及。
    * containerName  **参数解释：** 待登录的容器名。 **取值范围：** 不涉及。
    * namespace  **参数解释：** pod所在的namespace。 **取值范围：** 不涉及。
    * clusterToken  **参数解释：** 集群所属租户token。 **取值范围：** 不涉及。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'endpoint' => null,
        'podName' => null,
        'podStatus' => null,
        'containerName' => null,
        'namespace' => null,
        'clusterToken' => null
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
    * endpoint  **参数解释：** 资源池api-server地址。 **取值范围：** 不涉及。
    * podName  **参数解释：** 待登录的容器名。 **取值范围：** 不涉及。
    * podStatus  **参数解释：** pod状态。 **取值范围：** 不涉及。
    * containerName  **参数解释：** 待登录的容器名。 **取值范围：** 不涉及。
    * namespace  **参数解释：** pod所在的namespace。 **取值范围：** 不涉及。
    * clusterToken  **参数解释：** 集群所属租户token。 **取值范围：** 不涉及。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'endpoint' => 'endpoint',
            'podName' => 'pod_name',
            'podStatus' => 'pod_status',
            'containerName' => 'container_name',
            'namespace' => 'namespace',
            'clusterToken' => 'cluster_token'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * endpoint  **参数解释：** 资源池api-server地址。 **取值范围：** 不涉及。
    * podName  **参数解释：** 待登录的容器名。 **取值范围：** 不涉及。
    * podStatus  **参数解释：** pod状态。 **取值范围：** 不涉及。
    * containerName  **参数解释：** 待登录的容器名。 **取值范围：** 不涉及。
    * namespace  **参数解释：** pod所在的namespace。 **取值范围：** 不涉及。
    * clusterToken  **参数解释：** 集群所属租户token。 **取值范围：** 不涉及。
    *
    * @var string[]
    */
    protected static $setters = [
            'endpoint' => 'setEndpoint',
            'podName' => 'setPodName',
            'podStatus' => 'setPodStatus',
            'containerName' => 'setContainerName',
            'namespace' => 'setNamespace',
            'clusterToken' => 'setClusterToken'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * endpoint  **参数解释：** 资源池api-server地址。 **取值范围：** 不涉及。
    * podName  **参数解释：** 待登录的容器名。 **取值范围：** 不涉及。
    * podStatus  **参数解释：** pod状态。 **取值范围：** 不涉及。
    * containerName  **参数解释：** 待登录的容器名。 **取值范围：** 不涉及。
    * namespace  **参数解释：** pod所在的namespace。 **取值范围：** 不涉及。
    * clusterToken  **参数解释：** 集群所属租户token。 **取值范围：** 不涉及。
    *
    * @var string[]
    */
    protected static $getters = [
            'endpoint' => 'getEndpoint',
            'podName' => 'getPodName',
            'podStatus' => 'getPodStatus',
            'containerName' => 'getContainerName',
            'namespace' => 'getNamespace',
            'clusterToken' => 'getClusterToken'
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
        $this->container['endpoint'] = isset($data['endpoint']) ? $data['endpoint'] : null;
        $this->container['podName'] = isset($data['podName']) ? $data['podName'] : null;
        $this->container['podStatus'] = isset($data['podStatus']) ? $data['podStatus'] : null;
        $this->container['containerName'] = isset($data['containerName']) ? $data['containerName'] : null;
        $this->container['namespace'] = isset($data['namespace']) ? $data['namespace'] : null;
        $this->container['clusterToken'] = isset($data['clusterToken']) ? $data['clusterToken'] : null;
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
    * Gets endpoint
    *  **参数解释：** 资源池api-server地址。 **取值范围：** 不涉及。
    *
    * @return string|null
    */
    public function getEndpoint()
    {
        return $this->container['endpoint'];
    }

    /**
    * Sets endpoint
    *
    * @param string|null $endpoint **参数解释：** 资源池api-server地址。 **取值范围：** 不涉及。
    *
    * @return $this
    */
    public function setEndpoint($endpoint)
    {
        $this->container['endpoint'] = $endpoint;
        return $this;
    }

    /**
    * Gets podName
    *  **参数解释：** 待登录的容器名。 **取值范围：** 不涉及。
    *
    * @return string|null
    */
    public function getPodName()
    {
        return $this->container['podName'];
    }

    /**
    * Sets podName
    *
    * @param string|null $podName **参数解释：** 待登录的容器名。 **取值范围：** 不涉及。
    *
    * @return $this
    */
    public function setPodName($podName)
    {
        $this->container['podName'] = $podName;
        return $this;
    }

    /**
    * Gets podStatus
    *  **参数解释：** pod状态。 **取值范围：** 不涉及。
    *
    * @return string|null
    */
    public function getPodStatus()
    {
        return $this->container['podStatus'];
    }

    /**
    * Sets podStatus
    *
    * @param string|null $podStatus **参数解释：** pod状态。 **取值范围：** 不涉及。
    *
    * @return $this
    */
    public function setPodStatus($podStatus)
    {
        $this->container['podStatus'] = $podStatus;
        return $this;
    }

    /**
    * Gets containerName
    *  **参数解释：** 待登录的容器名。 **取值范围：** 不涉及。
    *
    * @return string|null
    */
    public function getContainerName()
    {
        return $this->container['containerName'];
    }

    /**
    * Sets containerName
    *
    * @param string|null $containerName **参数解释：** 待登录的容器名。 **取值范围：** 不涉及。
    *
    * @return $this
    */
    public function setContainerName($containerName)
    {
        $this->container['containerName'] = $containerName;
        return $this;
    }

    /**
    * Gets namespace
    *  **参数解释：** pod所在的namespace。 **取值范围：** 不涉及。
    *
    * @return string|null
    */
    public function getNamespace()
    {
        return $this->container['namespace'];
    }

    /**
    * Sets namespace
    *
    * @param string|null $namespace **参数解释：** pod所在的namespace。 **取值范围：** 不涉及。
    *
    * @return $this
    */
    public function setNamespace($namespace)
    {
        $this->container['namespace'] = $namespace;
        return $this;
    }

    /**
    * Gets clusterToken
    *  **参数解释：** 集群所属租户token。 **取值范围：** 不涉及。
    *
    * @return string|null
    */
    public function getClusterToken()
    {
        return $this->container['clusterToken'];
    }

    /**
    * Sets clusterToken
    *
    * @param string|null $clusterToken **参数解释：** 集群所属租户token。 **取值范围：** 不涉及。
    *
    * @return $this
    */
    public function setClusterToken($clusterToken)
    {
        $this->container['clusterToken'] = $clusterToken;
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

