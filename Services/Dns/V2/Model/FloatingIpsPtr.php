<?php

namespace HuaweiCloud\SDK\Dns\V2\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class FloatingIpsPtr implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'FloatingIpsPtr';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * ptrdnames  **参数解释：** 反向解析记录对应的域名列表，最大个数不超过10个。 该字段为字符串数组，每个元素为一个反向解析记录的域名。
    * id  **参数解释：** 反向解析记录的ID。 **取值范围：** 不涉及。
    * publicip  publicip
    * description  **参数解释：** 对反向解析记录的描述。 **取值范围：** 不涉及。
    * ttl  **参数解释：** 反向解析记录在本地DNS服务器的缓存时间，缓存时间越长更新生效越慢，以秒为单位。 **取值范围：** 1~2147483647。
    * status  **参数解释：** 资源状态。 **取值范围：** - ACTIVE：正常 - PENDING_CREATE：创建中 - PENDING_UPDATE：更新中 - PENDING_DELETE：删除中 - PENDING_FREEZE：冻结中 - FREEZE：冻结 - ILLEGAL：违规冻结 - POLICE：公安冻结 - ERROR：失败
    * links  links
    * enterpriseProjectId  **参数解释：** 反向解析关联的企业项目ID。 **取值范围：** 最大长度36字节，带\"-\"连字符的UUID格式，或者是字符串\"0\"。\"0\"表示默认企业项目。
    * tags  **参数解释：** 资源标签。 该字段为数组，每个元素包含标签键和标签值，用于资源标签的分类管理与筛选。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'ptrdnames' => 'string[]',
            'id' => 'string',
            'publicip' => '\HuaweiCloud\SDK\Dns\V2\Model\PublicIpRes',
            'description' => 'string',
            'ttl' => 'int',
            'status' => 'string',
            'links' => '\HuaweiCloud\SDK\Dns\V2\Model\PageLink',
            'enterpriseProjectId' => 'string',
            'tags' => '\HuaweiCloud\SDK\Dns\V2\Model\Tag[]'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * ptrdnames  **参数解释：** 反向解析记录对应的域名列表，最大个数不超过10个。 该字段为字符串数组，每个元素为一个反向解析记录的域名。
    * id  **参数解释：** 反向解析记录的ID。 **取值范围：** 不涉及。
    * publicip  publicip
    * description  **参数解释：** 对反向解析记录的描述。 **取值范围：** 不涉及。
    * ttl  **参数解释：** 反向解析记录在本地DNS服务器的缓存时间，缓存时间越长更新生效越慢，以秒为单位。 **取值范围：** 1~2147483647。
    * status  **参数解释：** 资源状态。 **取值范围：** - ACTIVE：正常 - PENDING_CREATE：创建中 - PENDING_UPDATE：更新中 - PENDING_DELETE：删除中 - PENDING_FREEZE：冻结中 - FREEZE：冻结 - ILLEGAL：违规冻结 - POLICE：公安冻结 - ERROR：失败
    * links  links
    * enterpriseProjectId  **参数解释：** 反向解析关联的企业项目ID。 **取值范围：** 最大长度36字节，带\"-\"连字符的UUID格式，或者是字符串\"0\"。\"0\"表示默认企业项目。
    * tags  **参数解释：** 资源标签。 该字段为数组，每个元素包含标签键和标签值，用于资源标签的分类管理与筛选。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'ptrdnames' => null,
        'id' => null,
        'publicip' => null,
        'description' => null,
        'ttl' => 'int32',
        'status' => null,
        'links' => null,
        'enterpriseProjectId' => null,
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
    * ptrdnames  **参数解释：** 反向解析记录对应的域名列表，最大个数不超过10个。 该字段为字符串数组，每个元素为一个反向解析记录的域名。
    * id  **参数解释：** 反向解析记录的ID。 **取值范围：** 不涉及。
    * publicip  publicip
    * description  **参数解释：** 对反向解析记录的描述。 **取值范围：** 不涉及。
    * ttl  **参数解释：** 反向解析记录在本地DNS服务器的缓存时间，缓存时间越长更新生效越慢，以秒为单位。 **取值范围：** 1~2147483647。
    * status  **参数解释：** 资源状态。 **取值范围：** - ACTIVE：正常 - PENDING_CREATE：创建中 - PENDING_UPDATE：更新中 - PENDING_DELETE：删除中 - PENDING_FREEZE：冻结中 - FREEZE：冻结 - ILLEGAL：违规冻结 - POLICE：公安冻结 - ERROR：失败
    * links  links
    * enterpriseProjectId  **参数解释：** 反向解析关联的企业项目ID。 **取值范围：** 最大长度36字节，带\"-\"连字符的UUID格式，或者是字符串\"0\"。\"0\"表示默认企业项目。
    * tags  **参数解释：** 资源标签。 该字段为数组，每个元素包含标签键和标签值，用于资源标签的分类管理与筛选。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'ptrdnames' => 'ptrdnames',
            'id' => 'id',
            'publicip' => 'publicip',
            'description' => 'description',
            'ttl' => 'ttl',
            'status' => 'status',
            'links' => 'links',
            'enterpriseProjectId' => 'enterprise_project_id',
            'tags' => 'tags'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * ptrdnames  **参数解释：** 反向解析记录对应的域名列表，最大个数不超过10个。 该字段为字符串数组，每个元素为一个反向解析记录的域名。
    * id  **参数解释：** 反向解析记录的ID。 **取值范围：** 不涉及。
    * publicip  publicip
    * description  **参数解释：** 对反向解析记录的描述。 **取值范围：** 不涉及。
    * ttl  **参数解释：** 反向解析记录在本地DNS服务器的缓存时间，缓存时间越长更新生效越慢，以秒为单位。 **取值范围：** 1~2147483647。
    * status  **参数解释：** 资源状态。 **取值范围：** - ACTIVE：正常 - PENDING_CREATE：创建中 - PENDING_UPDATE：更新中 - PENDING_DELETE：删除中 - PENDING_FREEZE：冻结中 - FREEZE：冻结 - ILLEGAL：违规冻结 - POLICE：公安冻结 - ERROR：失败
    * links  links
    * enterpriseProjectId  **参数解释：** 反向解析关联的企业项目ID。 **取值范围：** 最大长度36字节，带\"-\"连字符的UUID格式，或者是字符串\"0\"。\"0\"表示默认企业项目。
    * tags  **参数解释：** 资源标签。 该字段为数组，每个元素包含标签键和标签值，用于资源标签的分类管理与筛选。
    *
    * @var string[]
    */
    protected static $setters = [
            'ptrdnames' => 'setPtrdnames',
            'id' => 'setId',
            'publicip' => 'setPublicip',
            'description' => 'setDescription',
            'ttl' => 'setTtl',
            'status' => 'setStatus',
            'links' => 'setLinks',
            'enterpriseProjectId' => 'setEnterpriseProjectId',
            'tags' => 'setTags'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * ptrdnames  **参数解释：** 反向解析记录对应的域名列表，最大个数不超过10个。 该字段为字符串数组，每个元素为一个反向解析记录的域名。
    * id  **参数解释：** 反向解析记录的ID。 **取值范围：** 不涉及。
    * publicip  publicip
    * description  **参数解释：** 对反向解析记录的描述。 **取值范围：** 不涉及。
    * ttl  **参数解释：** 反向解析记录在本地DNS服务器的缓存时间，缓存时间越长更新生效越慢，以秒为单位。 **取值范围：** 1~2147483647。
    * status  **参数解释：** 资源状态。 **取值范围：** - ACTIVE：正常 - PENDING_CREATE：创建中 - PENDING_UPDATE：更新中 - PENDING_DELETE：删除中 - PENDING_FREEZE：冻结中 - FREEZE：冻结 - ILLEGAL：违规冻结 - POLICE：公安冻结 - ERROR：失败
    * links  links
    * enterpriseProjectId  **参数解释：** 反向解析关联的企业项目ID。 **取值范围：** 最大长度36字节，带\"-\"连字符的UUID格式，或者是字符串\"0\"。\"0\"表示默认企业项目。
    * tags  **参数解释：** 资源标签。 该字段为数组，每个元素包含标签键和标签值，用于资源标签的分类管理与筛选。
    *
    * @var string[]
    */
    protected static $getters = [
            'ptrdnames' => 'getPtrdnames',
            'id' => 'getId',
            'publicip' => 'getPublicip',
            'description' => 'getDescription',
            'ttl' => 'getTtl',
            'status' => 'getStatus',
            'links' => 'getLinks',
            'enterpriseProjectId' => 'getEnterpriseProjectId',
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
        $this->container['ptrdnames'] = isset($data['ptrdnames']) ? $data['ptrdnames'] : null;
        $this->container['id'] = isset($data['id']) ? $data['id'] : null;
        $this->container['publicip'] = isset($data['publicip']) ? $data['publicip'] : null;
        $this->container['description'] = isset($data['description']) ? $data['description'] : null;
        $this->container['ttl'] = isset($data['ttl']) ? $data['ttl'] : null;
        $this->container['status'] = isset($data['status']) ? $data['status'] : null;
        $this->container['links'] = isset($data['links']) ? $data['links'] : null;
        $this->container['enterpriseProjectId'] = isset($data['enterpriseProjectId']) ? $data['enterpriseProjectId'] : null;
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
    * Gets ptrdnames
    *  **参数解释：** 反向解析记录对应的域名列表，最大个数不超过10个。 该字段为字符串数组，每个元素为一个反向解析记录的域名。
    *
    * @return string[]|null
    */
    public function getPtrdnames()
    {
        return $this->container['ptrdnames'];
    }

    /**
    * Sets ptrdnames
    *
    * @param string[]|null $ptrdnames **参数解释：** 反向解析记录对应的域名列表，最大个数不超过10个。 该字段为字符串数组，每个元素为一个反向解析记录的域名。
    *
    * @return $this
    */
    public function setPtrdnames($ptrdnames)
    {
        $this->container['ptrdnames'] = $ptrdnames;
        return $this;
    }

    /**
    * Gets id
    *  **参数解释：** 反向解析记录的ID。 **取值范围：** 不涉及。
    *
    * @return string|null
    */
    public function getId()
    {
        return $this->container['id'];
    }

    /**
    * Sets id
    *
    * @param string|null $id **参数解释：** 反向解析记录的ID。 **取值范围：** 不涉及。
    *
    * @return $this
    */
    public function setId($id)
    {
        $this->container['id'] = $id;
        return $this;
    }

    /**
    * Gets publicip
    *  publicip
    *
    * @return \HuaweiCloud\SDK\Dns\V2\Model\PublicIpRes|null
    */
    public function getPublicip()
    {
        return $this->container['publicip'];
    }

    /**
    * Sets publicip
    *
    * @param \HuaweiCloud\SDK\Dns\V2\Model\PublicIpRes|null $publicip publicip
    *
    * @return $this
    */
    public function setPublicip($publicip)
    {
        $this->container['publicip'] = $publicip;
        return $this;
    }

    /**
    * Gets description
    *  **参数解释：** 对反向解析记录的描述。 **取值范围：** 不涉及。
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
    * @param string|null $description **参数解释：** 对反向解析记录的描述。 **取值范围：** 不涉及。
    *
    * @return $this
    */
    public function setDescription($description)
    {
        $this->container['description'] = $description;
        return $this;
    }

    /**
    * Gets ttl
    *  **参数解释：** 反向解析记录在本地DNS服务器的缓存时间，缓存时间越长更新生效越慢，以秒为单位。 **取值范围：** 1~2147483647。
    *
    * @return int|null
    */
    public function getTtl()
    {
        return $this->container['ttl'];
    }

    /**
    * Sets ttl
    *
    * @param int|null $ttl **参数解释：** 反向解析记录在本地DNS服务器的缓存时间，缓存时间越长更新生效越慢，以秒为单位。 **取值范围：** 1~2147483647。
    *
    * @return $this
    */
    public function setTtl($ttl)
    {
        $this->container['ttl'] = $ttl;
        return $this;
    }

    /**
    * Gets status
    *  **参数解释：** 资源状态。 **取值范围：** - ACTIVE：正常 - PENDING_CREATE：创建中 - PENDING_UPDATE：更新中 - PENDING_DELETE：删除中 - PENDING_FREEZE：冻结中 - FREEZE：冻结 - ILLEGAL：违规冻结 - POLICE：公安冻结 - ERROR：失败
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
    * @param string|null $status **参数解释：** 资源状态。 **取值范围：** - ACTIVE：正常 - PENDING_CREATE：创建中 - PENDING_UPDATE：更新中 - PENDING_DELETE：删除中 - PENDING_FREEZE：冻结中 - FREEZE：冻结 - ILLEGAL：违规冻结 - POLICE：公安冻结 - ERROR：失败
    *
    * @return $this
    */
    public function setStatus($status)
    {
        $this->container['status'] = $status;
        return $this;
    }

    /**
    * Gets links
    *  links
    *
    * @return \HuaweiCloud\SDK\Dns\V2\Model\PageLink|null
    */
    public function getLinks()
    {
        return $this->container['links'];
    }

    /**
    * Sets links
    *
    * @param \HuaweiCloud\SDK\Dns\V2\Model\PageLink|null $links links
    *
    * @return $this
    */
    public function setLinks($links)
    {
        $this->container['links'] = $links;
        return $this;
    }

    /**
    * Gets enterpriseProjectId
    *  **参数解释：** 反向解析关联的企业项目ID。 **取值范围：** 最大长度36字节，带\"-\"连字符的UUID格式，或者是字符串\"0\"。\"0\"表示默认企业项目。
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
    * @param string|null $enterpriseProjectId **参数解释：** 反向解析关联的企业项目ID。 **取值范围：** 最大长度36字节，带\"-\"连字符的UUID格式，或者是字符串\"0\"。\"0\"表示默认企业项目。
    *
    * @return $this
    */
    public function setEnterpriseProjectId($enterpriseProjectId)
    {
        $this->container['enterpriseProjectId'] = $enterpriseProjectId;
        return $this;
    }

    /**
    * Gets tags
    *  **参数解释：** 资源标签。 该字段为数组，每个元素包含标签键和标签值，用于资源标签的分类管理与筛选。
    *
    * @return \HuaweiCloud\SDK\Dns\V2\Model\Tag[]|null
    */
    public function getTags()
    {
        return $this->container['tags'];
    }

    /**
    * Sets tags
    *
    * @param \HuaweiCloud\SDK\Dns\V2\Model\Tag[]|null $tags **参数解释：** 资源标签。 该字段为数组，每个元素包含标签键和标签值，用于资源标签的分类管理与筛选。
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

