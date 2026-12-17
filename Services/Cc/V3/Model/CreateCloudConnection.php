<?php

namespace HuaweiCloud\SDK\Cc\V3\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class CreateCloudConnection implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'CreateCloudConnection';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * name  实例名称。
    * description  实例描述。不支持 <>。
    * enterpriseProjectId  实例所属企业项目ID。
    * usedScene  - 参数解释：云连接实例的使用场景，用于标识云连接实例主要服务的业务类型。 - 约束限制：不涉及。 - 取值范围：   - vpc: 虚拟私有云，用于连接VPC网络，实现跨区域VPC互联   - er: 企业路由器 - 默认取值：vpc。
    * tags  实例标签。
    * syncTag  - 参数解释：云连接实例的同步标签，用于标识需要同步的资源类型。 - 约束限制：不涉及。 - 取值范围：   - gcb: 同步全域互联带宽 - 默认取值：无。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'name' => 'string',
            'description' => 'string',
            'enterpriseProjectId' => 'string',
            'usedScene' => 'string',
            'tags' => '\HuaweiCloud\SDK\Cc\V3\Model\Tag[]',
            'syncTag' => 'string[]'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * name  实例名称。
    * description  实例描述。不支持 <>。
    * enterpriseProjectId  实例所属企业项目ID。
    * usedScene  - 参数解释：云连接实例的使用场景，用于标识云连接实例主要服务的业务类型。 - 约束限制：不涉及。 - 取值范围：   - vpc: 虚拟私有云，用于连接VPC网络，实现跨区域VPC互联   - er: 企业路由器 - 默认取值：vpc。
    * tags  实例标签。
    * syncTag  - 参数解释：云连接实例的同步标签，用于标识需要同步的资源类型。 - 约束限制：不涉及。 - 取值范围：   - gcb: 同步全域互联带宽 - 默认取值：无。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'name' => null,
        'description' => null,
        'enterpriseProjectId' => null,
        'usedScene' => null,
        'tags' => null,
        'syncTag' => null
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
    * name  实例名称。
    * description  实例描述。不支持 <>。
    * enterpriseProjectId  实例所属企业项目ID。
    * usedScene  - 参数解释：云连接实例的使用场景，用于标识云连接实例主要服务的业务类型。 - 约束限制：不涉及。 - 取值范围：   - vpc: 虚拟私有云，用于连接VPC网络，实现跨区域VPC互联   - er: 企业路由器 - 默认取值：vpc。
    * tags  实例标签。
    * syncTag  - 参数解释：云连接实例的同步标签，用于标识需要同步的资源类型。 - 约束限制：不涉及。 - 取值范围：   - gcb: 同步全域互联带宽 - 默认取值：无。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'name' => 'name',
            'description' => 'description',
            'enterpriseProjectId' => 'enterprise_project_id',
            'usedScene' => 'used_scene',
            'tags' => 'tags',
            'syncTag' => 'sync_tag'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * name  实例名称。
    * description  实例描述。不支持 <>。
    * enterpriseProjectId  实例所属企业项目ID。
    * usedScene  - 参数解释：云连接实例的使用场景，用于标识云连接实例主要服务的业务类型。 - 约束限制：不涉及。 - 取值范围：   - vpc: 虚拟私有云，用于连接VPC网络，实现跨区域VPC互联   - er: 企业路由器 - 默认取值：vpc。
    * tags  实例标签。
    * syncTag  - 参数解释：云连接实例的同步标签，用于标识需要同步的资源类型。 - 约束限制：不涉及。 - 取值范围：   - gcb: 同步全域互联带宽 - 默认取值：无。
    *
    * @var string[]
    */
    protected static $setters = [
            'name' => 'setName',
            'description' => 'setDescription',
            'enterpriseProjectId' => 'setEnterpriseProjectId',
            'usedScene' => 'setUsedScene',
            'tags' => 'setTags',
            'syncTag' => 'setSyncTag'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * name  实例名称。
    * description  实例描述。不支持 <>。
    * enterpriseProjectId  实例所属企业项目ID。
    * usedScene  - 参数解释：云连接实例的使用场景，用于标识云连接实例主要服务的业务类型。 - 约束限制：不涉及。 - 取值范围：   - vpc: 虚拟私有云，用于连接VPC网络，实现跨区域VPC互联   - er: 企业路由器 - 默认取值：vpc。
    * tags  实例标签。
    * syncTag  - 参数解释：云连接实例的同步标签，用于标识需要同步的资源类型。 - 约束限制：不涉及。 - 取值范围：   - gcb: 同步全域互联带宽 - 默认取值：无。
    *
    * @var string[]
    */
    protected static $getters = [
            'name' => 'getName',
            'description' => 'getDescription',
            'enterpriseProjectId' => 'getEnterpriseProjectId',
            'usedScene' => 'getUsedScene',
            'tags' => 'getTags',
            'syncTag' => 'getSyncTag'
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
    const USED_SCENE_VPC = 'vpc';
    const USED_SCENE_ER = 'er';
    const SYNC_TAG_GCB = 'gcb';
    

    /**
    * Gets allowable values of the enum
    *
    * @return string[]
    */
    public function getUsedSceneAllowableValues()
    {
        return [
            self::USED_SCENE_VPC,
            self::USED_SCENE_ER,
        ];
    }

    /**
    * Gets allowable values of the enum
    *
    * @return string[]
    */
    public function getSyncTagAllowableValues()
    {
        return [
            self::SYNC_TAG_GCB,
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
        $this->container['name'] = isset($data['name']) ? $data['name'] : null;
        $this->container['description'] = isset($data['description']) ? $data['description'] : null;
        $this->container['enterpriseProjectId'] = isset($data['enterpriseProjectId']) ? $data['enterpriseProjectId'] : null;
        $this->container['usedScene'] = isset($data['usedScene']) ? $data['usedScene'] : null;
        $this->container['tags'] = isset($data['tags']) ? $data['tags'] : null;
        $this->container['syncTag'] = isset($data['syncTag']) ? $data['syncTag'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
        if ($this->container['name'] === null) {
            $invalidProperties[] = "'name' can't be null";
        }
            if ((mb_strlen($this->container['name']) > 64)) {
                $invalidProperties[] = "invalid value for 'name', the character length must be smaller than or equal to 64.";
            }
            if ((mb_strlen($this->container['name']) < 1)) {
                $invalidProperties[] = "invalid value for 'name', the character length must be bigger than or equal to 1.";
            }
            if (!preg_match("/^[\\u4e00-\\u9fa50-9a-zA-Z_.\\-]+$/", $this->container['name'])) {
                $invalidProperties[] = "invalid value for 'name', must be conform to the pattern /^[\\u4e00-\\u9fa50-9a-zA-Z_.\\-]+$/.";
            }
            if (!is_null($this->container['description']) && (mb_strlen($this->container['description']) > 255)) {
                $invalidProperties[] = "invalid value for 'description', the character length must be smaller than or equal to 255.";
            }
            if (!is_null($this->container['description']) && (mb_strlen($this->container['description']) < 0)) {
                $invalidProperties[] = "invalid value for 'description', the character length must be bigger than or equal to 0.";
            }
            if (!is_null($this->container['description']) && !preg_match("/^[^<>]*$/", $this->container['description'])) {
                $invalidProperties[] = "invalid value for 'description', must be conform to the pattern /^[^<>]*$/.";
            }
            if (!is_null($this->container['enterpriseProjectId']) && (mb_strlen($this->container['enterpriseProjectId']) > 36)) {
                $invalidProperties[] = "invalid value for 'enterpriseProjectId', the character length must be smaller than or equal to 36.";
            }
            if (!is_null($this->container['enterpriseProjectId']) && (mb_strlen($this->container['enterpriseProjectId']) < 1)) {
                $invalidProperties[] = "invalid value for 'enterpriseProjectId', the character length must be bigger than or equal to 1.";
            }
            if (!is_null($this->container['enterpriseProjectId']) && !preg_match("/0|[a-fA-F0-9]{8}-[a-fA-F0-9]{4}-[a-fA-F0-9]{4}-[a-fA-F0-9]{4}-[a-fA-F0-9]{12}/", $this->container['enterpriseProjectId'])) {
                $invalidProperties[] = "invalid value for 'enterpriseProjectId', must be conform to the pattern /0|[a-fA-F0-9]{8}-[a-fA-F0-9]{4}-[a-fA-F0-9]{4}-[a-fA-F0-9]{4}-[a-fA-F0-9]{12}/.";
            }
            $allowedValues = $this->getUsedSceneAllowableValues();
                if (!is_null($this->container['usedScene']) && !in_array($this->container['usedScene'], $allowedValues, true)) {
                $invalidProperties[] = sprintf(
                "invalid value for 'usedScene', must be one of '%s'",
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
    * Gets name
    *  实例名称。
    *
    * @return string
    */
    public function getName()
    {
        return $this->container['name'];
    }

    /**
    * Sets name
    *
    * @param string $name 实例名称。
    *
    * @return $this
    */
    public function setName($name)
    {
        $this->container['name'] = $name;
        return $this;
    }

    /**
    * Gets description
    *  实例描述。不支持 <>。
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
    * @param string|null $description 实例描述。不支持 <>。
    *
    * @return $this
    */
    public function setDescription($description)
    {
        $this->container['description'] = $description;
        return $this;
    }

    /**
    * Gets enterpriseProjectId
    *  实例所属企业项目ID。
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
    * @param string|null $enterpriseProjectId 实例所属企业项目ID。
    *
    * @return $this
    */
    public function setEnterpriseProjectId($enterpriseProjectId)
    {
        $this->container['enterpriseProjectId'] = $enterpriseProjectId;
        return $this;
    }

    /**
    * Gets usedScene
    *  - 参数解释：云连接实例的使用场景，用于标识云连接实例主要服务的业务类型。 - 约束限制：不涉及。 - 取值范围：   - vpc: 虚拟私有云，用于连接VPC网络，实现跨区域VPC互联   - er: 企业路由器 - 默认取值：vpc。
    *
    * @return string|null
    */
    public function getUsedScene()
    {
        return $this->container['usedScene'];
    }

    /**
    * Sets usedScene
    *
    * @param string|null $usedScene - 参数解释：云连接实例的使用场景，用于标识云连接实例主要服务的业务类型。 - 约束限制：不涉及。 - 取值范围：   - vpc: 虚拟私有云，用于连接VPC网络，实现跨区域VPC互联   - er: 企业路由器 - 默认取值：vpc。
    *
    * @return $this
    */
    public function setUsedScene($usedScene)
    {
        $this->container['usedScene'] = $usedScene;
        return $this;
    }

    /**
    * Gets tags
    *  实例标签。
    *
    * @return \HuaweiCloud\SDK\Cc\V3\Model\Tag[]|null
    */
    public function getTags()
    {
        return $this->container['tags'];
    }

    /**
    * Sets tags
    *
    * @param \HuaweiCloud\SDK\Cc\V3\Model\Tag[]|null $tags 实例标签。
    *
    * @return $this
    */
    public function setTags($tags)
    {
        $this->container['tags'] = $tags;
        return $this;
    }

    /**
    * Gets syncTag
    *  - 参数解释：云连接实例的同步标签，用于标识需要同步的资源类型。 - 约束限制：不涉及。 - 取值范围：   - gcb: 同步全域互联带宽 - 默认取值：无。
    *
    * @return string[]|null
    */
    public function getSyncTag()
    {
        return $this->container['syncTag'];
    }

    /**
    * Sets syncTag
    *
    * @param string[]|null $syncTag - 参数解释：云连接实例的同步标签，用于标识需要同步的资源类型。 - 约束限制：不涉及。 - 取值范围：   - gcb: 同步全域互联带宽 - 默认取值：无。
    *
    * @return $this
    */
    public function setSyncTag($syncTag)
    {
        $this->container['syncTag'] = $syncTag;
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

