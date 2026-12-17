<?php

namespace HuaweiCloud\SDK\ModelArts\V1\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class ShowInferServiceExecutionRequest implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'ShowInferServiceExecutionRequest';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * serviceId  **参数解释：** 服务ID，在[创建服务](CreateInferService.xml)时即可在返回体中获取，也可通过[查询服务列表](ListInferServices.xml)获取当前用户拥有的服务，其中service_id字段即为服务ID。 **约束限制：** 不涉及。 **取值范围：** 服务ID。 **默认取值：** 不涉及。
    * instanceGroup  **参数解释：** 部署ID，在[创建服务](CreateInferService.xml)后会自动生成部署的名称，也可以通过[查询服务部署实例列表](ListInferDeploymentInstances.xml)获取。 **约束限制：** 不涉及。 **取值范围：** 部署ID。 **默认取值：** 不涉及。
    * instanceName  **参数解释：** 实例名，在[创建服务](CreateInferService.xml)后由用户填写，也可以通过[查询服务部署实例列表](ListInferDeploymentInstances.xml)获取。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    * podName  **参数解释：** Pod实例的名字，在[创建服务](CreateInferService.xml)后由K8S自动生成，也可以通过[查询服务部署的pod的列表](ListInferDeploymentPods.xml)获取。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    * contentType  **参数解释：** 消息体的类型（格式）。 **约束限制：** 不涉及。 **取值范围：** - application/json - application/json;charset=utf-8 **默认取值：** 不涉及。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'serviceId' => 'string',
            'instanceGroup' => 'string',
            'instanceName' => 'string',
            'podName' => 'string',
            'contentType' => 'string'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * serviceId  **参数解释：** 服务ID，在[创建服务](CreateInferService.xml)时即可在返回体中获取，也可通过[查询服务列表](ListInferServices.xml)获取当前用户拥有的服务，其中service_id字段即为服务ID。 **约束限制：** 不涉及。 **取值范围：** 服务ID。 **默认取值：** 不涉及。
    * instanceGroup  **参数解释：** 部署ID，在[创建服务](CreateInferService.xml)后会自动生成部署的名称，也可以通过[查询服务部署实例列表](ListInferDeploymentInstances.xml)获取。 **约束限制：** 不涉及。 **取值范围：** 部署ID。 **默认取值：** 不涉及。
    * instanceName  **参数解释：** 实例名，在[创建服务](CreateInferService.xml)后由用户填写，也可以通过[查询服务部署实例列表](ListInferDeploymentInstances.xml)获取。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    * podName  **参数解释：** Pod实例的名字，在[创建服务](CreateInferService.xml)后由K8S自动生成，也可以通过[查询服务部署的pod的列表](ListInferDeploymentPods.xml)获取。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    * contentType  **参数解释：** 消息体的类型（格式）。 **约束限制：** 不涉及。 **取值范围：** - application/json - application/json;charset=utf-8 **默认取值：** 不涉及。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'serviceId' => null,
        'instanceGroup' => null,
        'instanceName' => null,
        'podName' => null,
        'contentType' => null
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
    * serviceId  **参数解释：** 服务ID，在[创建服务](CreateInferService.xml)时即可在返回体中获取，也可通过[查询服务列表](ListInferServices.xml)获取当前用户拥有的服务，其中service_id字段即为服务ID。 **约束限制：** 不涉及。 **取值范围：** 服务ID。 **默认取值：** 不涉及。
    * instanceGroup  **参数解释：** 部署ID，在[创建服务](CreateInferService.xml)后会自动生成部署的名称，也可以通过[查询服务部署实例列表](ListInferDeploymentInstances.xml)获取。 **约束限制：** 不涉及。 **取值范围：** 部署ID。 **默认取值：** 不涉及。
    * instanceName  **参数解释：** 实例名，在[创建服务](CreateInferService.xml)后由用户填写，也可以通过[查询服务部署实例列表](ListInferDeploymentInstances.xml)获取。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    * podName  **参数解释：** Pod实例的名字，在[创建服务](CreateInferService.xml)后由K8S自动生成，也可以通过[查询服务部署的pod的列表](ListInferDeploymentPods.xml)获取。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    * contentType  **参数解释：** 消息体的类型（格式）。 **约束限制：** 不涉及。 **取值范围：** - application/json - application/json;charset=utf-8 **默认取值：** 不涉及。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'serviceId' => 'service_id',
            'instanceGroup' => 'instance_group',
            'instanceName' => 'instance_name',
            'podName' => 'pod_name',
            'contentType' => 'Content-Type'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * serviceId  **参数解释：** 服务ID，在[创建服务](CreateInferService.xml)时即可在返回体中获取，也可通过[查询服务列表](ListInferServices.xml)获取当前用户拥有的服务，其中service_id字段即为服务ID。 **约束限制：** 不涉及。 **取值范围：** 服务ID。 **默认取值：** 不涉及。
    * instanceGroup  **参数解释：** 部署ID，在[创建服务](CreateInferService.xml)后会自动生成部署的名称，也可以通过[查询服务部署实例列表](ListInferDeploymentInstances.xml)获取。 **约束限制：** 不涉及。 **取值范围：** 部署ID。 **默认取值：** 不涉及。
    * instanceName  **参数解释：** 实例名，在[创建服务](CreateInferService.xml)后由用户填写，也可以通过[查询服务部署实例列表](ListInferDeploymentInstances.xml)获取。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    * podName  **参数解释：** Pod实例的名字，在[创建服务](CreateInferService.xml)后由K8S自动生成，也可以通过[查询服务部署的pod的列表](ListInferDeploymentPods.xml)获取。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    * contentType  **参数解释：** 消息体的类型（格式）。 **约束限制：** 不涉及。 **取值范围：** - application/json - application/json;charset=utf-8 **默认取值：** 不涉及。
    *
    * @var string[]
    */
    protected static $setters = [
            'serviceId' => 'setServiceId',
            'instanceGroup' => 'setInstanceGroup',
            'instanceName' => 'setInstanceName',
            'podName' => 'setPodName',
            'contentType' => 'setContentType'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * serviceId  **参数解释：** 服务ID，在[创建服务](CreateInferService.xml)时即可在返回体中获取，也可通过[查询服务列表](ListInferServices.xml)获取当前用户拥有的服务，其中service_id字段即为服务ID。 **约束限制：** 不涉及。 **取值范围：** 服务ID。 **默认取值：** 不涉及。
    * instanceGroup  **参数解释：** 部署ID，在[创建服务](CreateInferService.xml)后会自动生成部署的名称，也可以通过[查询服务部署实例列表](ListInferDeploymentInstances.xml)获取。 **约束限制：** 不涉及。 **取值范围：** 部署ID。 **默认取值：** 不涉及。
    * instanceName  **参数解释：** 实例名，在[创建服务](CreateInferService.xml)后由用户填写，也可以通过[查询服务部署实例列表](ListInferDeploymentInstances.xml)获取。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    * podName  **参数解释：** Pod实例的名字，在[创建服务](CreateInferService.xml)后由K8S自动生成，也可以通过[查询服务部署的pod的列表](ListInferDeploymentPods.xml)获取。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    * contentType  **参数解释：** 消息体的类型（格式）。 **约束限制：** 不涉及。 **取值范围：** - application/json - application/json;charset=utf-8 **默认取值：** 不涉及。
    *
    * @var string[]
    */
    protected static $getters = [
            'serviceId' => 'getServiceId',
            'instanceGroup' => 'getInstanceGroup',
            'instanceName' => 'getInstanceName',
            'podName' => 'getPodName',
            'contentType' => 'getContentType'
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
        $this->container['serviceId'] = isset($data['serviceId']) ? $data['serviceId'] : null;
        $this->container['instanceGroup'] = isset($data['instanceGroup']) ? $data['instanceGroup'] : null;
        $this->container['instanceName'] = isset($data['instanceName']) ? $data['instanceName'] : null;
        $this->container['podName'] = isset($data['podName']) ? $data['podName'] : null;
        $this->container['contentType'] = isset($data['contentType']) ? $data['contentType'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
        if ($this->container['serviceId'] === null) {
            $invalidProperties[] = "'serviceId' can't be null";
        }
            if (!preg_match("/^[0-9a-f]{8}-[0-9a-f]{4}-[1-5][0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/", $this->container['serviceId'])) {
                $invalidProperties[] = "invalid value for 'serviceId', must be conform to the pattern /^[0-9a-f]{8}-[0-9a-f]{4}-[1-5][0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/.";
            }
        if ($this->container['instanceGroup'] === null) {
            $invalidProperties[] = "'instanceGroup' can't be null";
        }
        if ($this->container['instanceName'] === null) {
            $invalidProperties[] = "'instanceName' can't be null";
        }
        if ($this->container['podName'] === null) {
            $invalidProperties[] = "'podName' can't be null";
        }
        if ($this->container['contentType'] === null) {
            $invalidProperties[] = "'contentType' can't be null";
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
    * Gets serviceId
    *  **参数解释：** 服务ID，在[创建服务](CreateInferService.xml)时即可在返回体中获取，也可通过[查询服务列表](ListInferServices.xml)获取当前用户拥有的服务，其中service_id字段即为服务ID。 **约束限制：** 不涉及。 **取值范围：** 服务ID。 **默认取值：** 不涉及。
    *
    * @return string
    */
    public function getServiceId()
    {
        return $this->container['serviceId'];
    }

    /**
    * Sets serviceId
    *
    * @param string $serviceId **参数解释：** 服务ID，在[创建服务](CreateInferService.xml)时即可在返回体中获取，也可通过[查询服务列表](ListInferServices.xml)获取当前用户拥有的服务，其中service_id字段即为服务ID。 **约束限制：** 不涉及。 **取值范围：** 服务ID。 **默认取值：** 不涉及。
    *
    * @return $this
    */
    public function setServiceId($serviceId)
    {
        $this->container['serviceId'] = $serviceId;
        return $this;
    }

    /**
    * Gets instanceGroup
    *  **参数解释：** 部署ID，在[创建服务](CreateInferService.xml)后会自动生成部署的名称，也可以通过[查询服务部署实例列表](ListInferDeploymentInstances.xml)获取。 **约束限制：** 不涉及。 **取值范围：** 部署ID。 **默认取值：** 不涉及。
    *
    * @return string
    */
    public function getInstanceGroup()
    {
        return $this->container['instanceGroup'];
    }

    /**
    * Sets instanceGroup
    *
    * @param string $instanceGroup **参数解释：** 部署ID，在[创建服务](CreateInferService.xml)后会自动生成部署的名称，也可以通过[查询服务部署实例列表](ListInferDeploymentInstances.xml)获取。 **约束限制：** 不涉及。 **取值范围：** 部署ID。 **默认取值：** 不涉及。
    *
    * @return $this
    */
    public function setInstanceGroup($instanceGroup)
    {
        $this->container['instanceGroup'] = $instanceGroup;
        return $this;
    }

    /**
    * Gets instanceName
    *  **参数解释：** 实例名，在[创建服务](CreateInferService.xml)后由用户填写，也可以通过[查询服务部署实例列表](ListInferDeploymentInstances.xml)获取。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    *
    * @return string
    */
    public function getInstanceName()
    {
        return $this->container['instanceName'];
    }

    /**
    * Sets instanceName
    *
    * @param string $instanceName **参数解释：** 实例名，在[创建服务](CreateInferService.xml)后由用户填写，也可以通过[查询服务部署实例列表](ListInferDeploymentInstances.xml)获取。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    *
    * @return $this
    */
    public function setInstanceName($instanceName)
    {
        $this->container['instanceName'] = $instanceName;
        return $this;
    }

    /**
    * Gets podName
    *  **参数解释：** Pod实例的名字，在[创建服务](CreateInferService.xml)后由K8S自动生成，也可以通过[查询服务部署的pod的列表](ListInferDeploymentPods.xml)获取。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    *
    * @return string
    */
    public function getPodName()
    {
        return $this->container['podName'];
    }

    /**
    * Sets podName
    *
    * @param string $podName **参数解释：** Pod实例的名字，在[创建服务](CreateInferService.xml)后由K8S自动生成，也可以通过[查询服务部署的pod的列表](ListInferDeploymentPods.xml)获取。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    *
    * @return $this
    */
    public function setPodName($podName)
    {
        $this->container['podName'] = $podName;
        return $this;
    }

    /**
    * Gets contentType
    *  **参数解释：** 消息体的类型（格式）。 **约束限制：** 不涉及。 **取值范围：** - application/json - application/json;charset=utf-8 **默认取值：** 不涉及。
    *
    * @return string
    */
    public function getContentType()
    {
        return $this->container['contentType'];
    }

    /**
    * Sets contentType
    *
    * @param string $contentType **参数解释：** 消息体的类型（格式）。 **约束限制：** 不涉及。 **取值范围：** - application/json - application/json;charset=utf-8 **默认取值：** 不涉及。
    *
    * @return $this
    */
    public function setContentType($contentType)
    {
        $this->container['contentType'] = $contentType;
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

