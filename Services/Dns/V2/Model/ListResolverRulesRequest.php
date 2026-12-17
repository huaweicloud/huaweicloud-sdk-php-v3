<?php

namespace HuaweiCloud\SDK\Dns\V2\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class ListResolverRulesRequest implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'ListResolverRulesRequest';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * domainName  **参数解释：** 待查询的转发规则的域名。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    * name  **参数解释：** 待查询的转发规则的名称。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    * endpointId  **参数解释：** 终端节点ID。 获取方式：通过查询终端节点列表（ListEndpoints）接口获取。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    * id  **参数解释：** 转发规则ID。 获取方式：通过查询解析器转发规则列表（ListResolverRules）接口获取。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    * limit  **参数解释：** 分页查询时配置每页返回的资源个数。 **约束限制：** 不涉及。 **取值范围：** 0~500。 **默认取值：** 500
    * offset  **参数解释：** 分页查询起始偏移量，表示从偏移量的下一个资源开始查询。 **约束限制：** 与limit参数配合实现分页查询；当同时设置marker时，以marker为分页起始标识，offset不生效。 **取值范围：** 0~2147483647。 **默认取值：** 0
    * marker  **参数解释：** 分页查询的起始资源ID。 获取方式：从上一页查询结果中最后一个资源的ID获取。 - 查询第一页时，设置为空。 - 查询下一页时，设置为上一页最后一条资源的ID。  **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    * sharedStatus  **参数解释：** 查询共享状态的过滤条件，用于按资源归属筛选转发规则。 **约束限制：** - 当该参数传空或不传时，默认查询本账号创建的转发规则。 - 使用该参数可查询共享的转发规则列表或与ID（id）参数配合使用查询具体的转发规则。 - 使用该参数过滤时，仅支持以limit和marker参数进行分页查询。  **取值范围：** - sharedwithme：查询其他账号共享给本账号的转发规则。  **默认取值：** 不涉及。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'domainName' => 'string',
            'name' => 'string',
            'endpointId' => 'string',
            'id' => 'string',
            'limit' => 'int',
            'offset' => 'int',
            'marker' => 'string',
            'sharedStatus' => 'string'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * domainName  **参数解释：** 待查询的转发规则的域名。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    * name  **参数解释：** 待查询的转发规则的名称。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    * endpointId  **参数解释：** 终端节点ID。 获取方式：通过查询终端节点列表（ListEndpoints）接口获取。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    * id  **参数解释：** 转发规则ID。 获取方式：通过查询解析器转发规则列表（ListResolverRules）接口获取。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    * limit  **参数解释：** 分页查询时配置每页返回的资源个数。 **约束限制：** 不涉及。 **取值范围：** 0~500。 **默认取值：** 500
    * offset  **参数解释：** 分页查询起始偏移量，表示从偏移量的下一个资源开始查询。 **约束限制：** 与limit参数配合实现分页查询；当同时设置marker时，以marker为分页起始标识，offset不生效。 **取值范围：** 0~2147483647。 **默认取值：** 0
    * marker  **参数解释：** 分页查询的起始资源ID。 获取方式：从上一页查询结果中最后一个资源的ID获取。 - 查询第一页时，设置为空。 - 查询下一页时，设置为上一页最后一条资源的ID。  **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    * sharedStatus  **参数解释：** 查询共享状态的过滤条件，用于按资源归属筛选转发规则。 **约束限制：** - 当该参数传空或不传时，默认查询本账号创建的转发规则。 - 使用该参数可查询共享的转发规则列表或与ID（id）参数配合使用查询具体的转发规则。 - 使用该参数过滤时，仅支持以limit和marker参数进行分页查询。  **取值范围：** - sharedwithme：查询其他账号共享给本账号的转发规则。  **默认取值：** 不涉及。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'domainName' => null,
        'name' => null,
        'endpointId' => null,
        'id' => null,
        'limit' => 'int32',
        'offset' => 'int32',
        'marker' => null,
        'sharedStatus' => null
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
    * domainName  **参数解释：** 待查询的转发规则的域名。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    * name  **参数解释：** 待查询的转发规则的名称。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    * endpointId  **参数解释：** 终端节点ID。 获取方式：通过查询终端节点列表（ListEndpoints）接口获取。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    * id  **参数解释：** 转发规则ID。 获取方式：通过查询解析器转发规则列表（ListResolverRules）接口获取。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    * limit  **参数解释：** 分页查询时配置每页返回的资源个数。 **约束限制：** 不涉及。 **取值范围：** 0~500。 **默认取值：** 500
    * offset  **参数解释：** 分页查询起始偏移量，表示从偏移量的下一个资源开始查询。 **约束限制：** 与limit参数配合实现分页查询；当同时设置marker时，以marker为分页起始标识，offset不生效。 **取值范围：** 0~2147483647。 **默认取值：** 0
    * marker  **参数解释：** 分页查询的起始资源ID。 获取方式：从上一页查询结果中最后一个资源的ID获取。 - 查询第一页时，设置为空。 - 查询下一页时，设置为上一页最后一条资源的ID。  **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    * sharedStatus  **参数解释：** 查询共享状态的过滤条件，用于按资源归属筛选转发规则。 **约束限制：** - 当该参数传空或不传时，默认查询本账号创建的转发规则。 - 使用该参数可查询共享的转发规则列表或与ID（id）参数配合使用查询具体的转发规则。 - 使用该参数过滤时，仅支持以limit和marker参数进行分页查询。  **取值范围：** - sharedwithme：查询其他账号共享给本账号的转发规则。  **默认取值：** 不涉及。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'domainName' => 'domain_name',
            'name' => 'name',
            'endpointId' => 'endpoint_id',
            'id' => 'id',
            'limit' => 'limit',
            'offset' => 'offset',
            'marker' => 'marker',
            'sharedStatus' => 'shared_status'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * domainName  **参数解释：** 待查询的转发规则的域名。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    * name  **参数解释：** 待查询的转发规则的名称。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    * endpointId  **参数解释：** 终端节点ID。 获取方式：通过查询终端节点列表（ListEndpoints）接口获取。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    * id  **参数解释：** 转发规则ID。 获取方式：通过查询解析器转发规则列表（ListResolverRules）接口获取。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    * limit  **参数解释：** 分页查询时配置每页返回的资源个数。 **约束限制：** 不涉及。 **取值范围：** 0~500。 **默认取值：** 500
    * offset  **参数解释：** 分页查询起始偏移量，表示从偏移量的下一个资源开始查询。 **约束限制：** 与limit参数配合实现分页查询；当同时设置marker时，以marker为分页起始标识，offset不生效。 **取值范围：** 0~2147483647。 **默认取值：** 0
    * marker  **参数解释：** 分页查询的起始资源ID。 获取方式：从上一页查询结果中最后一个资源的ID获取。 - 查询第一页时，设置为空。 - 查询下一页时，设置为上一页最后一条资源的ID。  **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    * sharedStatus  **参数解释：** 查询共享状态的过滤条件，用于按资源归属筛选转发规则。 **约束限制：** - 当该参数传空或不传时，默认查询本账号创建的转发规则。 - 使用该参数可查询共享的转发规则列表或与ID（id）参数配合使用查询具体的转发规则。 - 使用该参数过滤时，仅支持以limit和marker参数进行分页查询。  **取值范围：** - sharedwithme：查询其他账号共享给本账号的转发规则。  **默认取值：** 不涉及。
    *
    * @var string[]
    */
    protected static $setters = [
            'domainName' => 'setDomainName',
            'name' => 'setName',
            'endpointId' => 'setEndpointId',
            'id' => 'setId',
            'limit' => 'setLimit',
            'offset' => 'setOffset',
            'marker' => 'setMarker',
            'sharedStatus' => 'setSharedStatus'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * domainName  **参数解释：** 待查询的转发规则的域名。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    * name  **参数解释：** 待查询的转发规则的名称。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    * endpointId  **参数解释：** 终端节点ID。 获取方式：通过查询终端节点列表（ListEndpoints）接口获取。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    * id  **参数解释：** 转发规则ID。 获取方式：通过查询解析器转发规则列表（ListResolverRules）接口获取。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    * limit  **参数解释：** 分页查询时配置每页返回的资源个数。 **约束限制：** 不涉及。 **取值范围：** 0~500。 **默认取值：** 500
    * offset  **参数解释：** 分页查询起始偏移量，表示从偏移量的下一个资源开始查询。 **约束限制：** 与limit参数配合实现分页查询；当同时设置marker时，以marker为分页起始标识，offset不生效。 **取值范围：** 0~2147483647。 **默认取值：** 0
    * marker  **参数解释：** 分页查询的起始资源ID。 获取方式：从上一页查询结果中最后一个资源的ID获取。 - 查询第一页时，设置为空。 - 查询下一页时，设置为上一页最后一条资源的ID。  **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    * sharedStatus  **参数解释：** 查询共享状态的过滤条件，用于按资源归属筛选转发规则。 **约束限制：** - 当该参数传空或不传时，默认查询本账号创建的转发规则。 - 使用该参数可查询共享的转发规则列表或与ID（id）参数配合使用查询具体的转发规则。 - 使用该参数过滤时，仅支持以limit和marker参数进行分页查询。  **取值范围：** - sharedwithme：查询其他账号共享给本账号的转发规则。  **默认取值：** 不涉及。
    *
    * @var string[]
    */
    protected static $getters = [
            'domainName' => 'getDomainName',
            'name' => 'getName',
            'endpointId' => 'getEndpointId',
            'id' => 'getId',
            'limit' => 'getLimit',
            'offset' => 'getOffset',
            'marker' => 'getMarker',
            'sharedStatus' => 'getSharedStatus'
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
        $this->container['domainName'] = isset($data['domainName']) ? $data['domainName'] : null;
        $this->container['name'] = isset($data['name']) ? $data['name'] : null;
        $this->container['endpointId'] = isset($data['endpointId']) ? $data['endpointId'] : null;
        $this->container['id'] = isset($data['id']) ? $data['id'] : null;
        $this->container['limit'] = isset($data['limit']) ? $data['limit'] : null;
        $this->container['offset'] = isset($data['offset']) ? $data['offset'] : null;
        $this->container['marker'] = isset($data['marker']) ? $data['marker'] : null;
        $this->container['sharedStatus'] = isset($data['sharedStatus']) ? $data['sharedStatus'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
            if (!is_null($this->container['domainName']) && (mb_strlen($this->container['domainName']) > 255)) {
                $invalidProperties[] = "invalid value for 'domainName', the character length must be smaller than or equal to 255.";
            }
            if (!is_null($this->container['domainName']) && (mb_strlen($this->container['domainName']) < 0)) {
                $invalidProperties[] = "invalid value for 'domainName', the character length must be bigger than or equal to 0.";
            }
            if (!is_null($this->container['name']) && !preg_match("/[\\w\\u4e00-\\u9fa5\\._-]{0,64}/", $this->container['name'])) {
                $invalidProperties[] = "invalid value for 'name', must be conform to the pattern /[\\w\\u4e00-\\u9fa5\\._-]{0,64}/.";
            }
            if (!is_null($this->container['endpointId']) && !preg_match("/^(|[0-9a-fA-F]{32})$/", $this->container['endpointId'])) {
                $invalidProperties[] = "invalid value for 'endpointId', must be conform to the pattern /^(|[0-9a-fA-F]{32})$/.";
            }
            if (!is_null($this->container['id']) && !preg_match("/^(|[0-9a-fA-F]{32})$/", $this->container['id'])) {
                $invalidProperties[] = "invalid value for 'id', must be conform to the pattern /^(|[0-9a-fA-F]{32})$/.";
            }
            if (!is_null($this->container['limit']) && ($this->container['limit'] > 500)) {
                $invalidProperties[] = "invalid value for 'limit', must be smaller than or equal to 500.";
            }
            if (!is_null($this->container['limit']) && ($this->container['limit'] < 0)) {
                $invalidProperties[] = "invalid value for 'limit', must be bigger than or equal to 0.";
            }
            if (!is_null($this->container['offset']) && ($this->container['offset'] < 0)) {
                $invalidProperties[] = "invalid value for 'offset', must be bigger than or equal to 0.";
            }
            if (!is_null($this->container['marker']) && !preg_match("/[0-9a-zA-Z]{0,32}/", $this->container['marker'])) {
                $invalidProperties[] = "invalid value for 'marker', must be conform to the pattern /[0-9a-zA-Z]{0,32}/.";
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
    * Gets domainName
    *  **参数解释：** 待查询的转发规则的域名。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    *
    * @return string|null
    */
    public function getDomainName()
    {
        return $this->container['domainName'];
    }

    /**
    * Sets domainName
    *
    * @param string|null $domainName **参数解释：** 待查询的转发规则的域名。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    *
    * @return $this
    */
    public function setDomainName($domainName)
    {
        $this->container['domainName'] = $domainName;
        return $this;
    }

    /**
    * Gets name
    *  **参数解释：** 待查询的转发规则的名称。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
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
    * @param string|null $name **参数解释：** 待查询的转发规则的名称。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    *
    * @return $this
    */
    public function setName($name)
    {
        $this->container['name'] = $name;
        return $this;
    }

    /**
    * Gets endpointId
    *  **参数解释：** 终端节点ID。 获取方式：通过查询终端节点列表（ListEndpoints）接口获取。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    *
    * @return string|null
    */
    public function getEndpointId()
    {
        return $this->container['endpointId'];
    }

    /**
    * Sets endpointId
    *
    * @param string|null $endpointId **参数解释：** 终端节点ID。 获取方式：通过查询终端节点列表（ListEndpoints）接口获取。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    *
    * @return $this
    */
    public function setEndpointId($endpointId)
    {
        $this->container['endpointId'] = $endpointId;
        return $this;
    }

    /**
    * Gets id
    *  **参数解释：** 转发规则ID。 获取方式：通过查询解析器转发规则列表（ListResolverRules）接口获取。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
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
    * @param string|null $id **参数解释：** 转发规则ID。 获取方式：通过查询解析器转发规则列表（ListResolverRules）接口获取。 **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    *
    * @return $this
    */
    public function setId($id)
    {
        $this->container['id'] = $id;
        return $this;
    }

    /**
    * Gets limit
    *  **参数解释：** 分页查询时配置每页返回的资源个数。 **约束限制：** 不涉及。 **取值范围：** 0~500。 **默认取值：** 500
    *
    * @return int|null
    */
    public function getLimit()
    {
        return $this->container['limit'];
    }

    /**
    * Sets limit
    *
    * @param int|null $limit **参数解释：** 分页查询时配置每页返回的资源个数。 **约束限制：** 不涉及。 **取值范围：** 0~500。 **默认取值：** 500
    *
    * @return $this
    */
    public function setLimit($limit)
    {
        $this->container['limit'] = $limit;
        return $this;
    }

    /**
    * Gets offset
    *  **参数解释：** 分页查询起始偏移量，表示从偏移量的下一个资源开始查询。 **约束限制：** 与limit参数配合实现分页查询；当同时设置marker时，以marker为分页起始标识，offset不生效。 **取值范围：** 0~2147483647。 **默认取值：** 0
    *
    * @return int|null
    */
    public function getOffset()
    {
        return $this->container['offset'];
    }

    /**
    * Sets offset
    *
    * @param int|null $offset **参数解释：** 分页查询起始偏移量，表示从偏移量的下一个资源开始查询。 **约束限制：** 与limit参数配合实现分页查询；当同时设置marker时，以marker为分页起始标识，offset不生效。 **取值范围：** 0~2147483647。 **默认取值：** 0
    *
    * @return $this
    */
    public function setOffset($offset)
    {
        $this->container['offset'] = $offset;
        return $this;
    }

    /**
    * Gets marker
    *  **参数解释：** 分页查询的起始资源ID。 获取方式：从上一页查询结果中最后一个资源的ID获取。 - 查询第一页时，设置为空。 - 查询下一页时，设置为上一页最后一条资源的ID。  **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    *
    * @return string|null
    */
    public function getMarker()
    {
        return $this->container['marker'];
    }

    /**
    * Sets marker
    *
    * @param string|null $marker **参数解释：** 分页查询的起始资源ID。 获取方式：从上一页查询结果中最后一个资源的ID获取。 - 查询第一页时，设置为空。 - 查询下一页时，设置为上一页最后一条资源的ID。  **约束限制：** 不涉及。 **取值范围：** 不涉及。 **默认取值：** 不涉及。
    *
    * @return $this
    */
    public function setMarker($marker)
    {
        $this->container['marker'] = $marker;
        return $this;
    }

    /**
    * Gets sharedStatus
    *  **参数解释：** 查询共享状态的过滤条件，用于按资源归属筛选转发规则。 **约束限制：** - 当该参数传空或不传时，默认查询本账号创建的转发规则。 - 使用该参数可查询共享的转发规则列表或与ID（id）参数配合使用查询具体的转发规则。 - 使用该参数过滤时，仅支持以limit和marker参数进行分页查询。  **取值范围：** - sharedwithme：查询其他账号共享给本账号的转发规则。  **默认取值：** 不涉及。
    *
    * @return string|null
    */
    public function getSharedStatus()
    {
        return $this->container['sharedStatus'];
    }

    /**
    * Sets sharedStatus
    *
    * @param string|null $sharedStatus **参数解释：** 查询共享状态的过滤条件，用于按资源归属筛选转发规则。 **约束限制：** - 当该参数传空或不传时，默认查询本账号创建的转发规则。 - 使用该参数可查询共享的转发规则列表或与ID（id）参数配合使用查询具体的转发规则。 - 使用该参数过滤时，仅支持以limit和marker参数进行分页查询。  **取值范围：** - sharedwithme：查询其他账号共享给本账号的转发规则。  **默认取值：** 不涉及。
    *
    * @return $this
    */
    public function setSharedStatus($sharedStatus)
    {
        $this->container['sharedStatus'] = $sharedStatus;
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

