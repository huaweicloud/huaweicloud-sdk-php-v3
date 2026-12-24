<?php

namespace HuaweiCloud\SDK\Elb\V3\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class CreateSecurityPolicyOption implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'CreateSecurityPolicyOption';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * name  **参数解释**： 自定义安全策略的名称。  **约束限制**： 不涉及  **取值范围**： 0到255个字符。  **默认取值**： 不涉及
    * description  **参数解释**： 自定义安全策略的描述信息。  **约束限制**： 不涉及  **取值范围**： 0到255个字符。  **默认取值**： 不涉及
    * enterpriseProjectId  **参数解释**： 资源所属的企业项目ID。通过企业项目管理控制台获取。创建时不传则资源属于default企业项目，返回enterprise_project_id=\"0\"。  **约束限制**： 不能传入空字符串\"\"或不存在的企业项目ID。  **取值范围**： 不涉及  **默认取值**： \"0\"  [不支持该字段，请勿使用。](tag:dt,hcso_dt)
    * protocols  **参数解释**： 自定义安全策略选择的TLS协议列表。  **约束限制**： 不涉及  **取值范围**： TLSv1, TLSv1.1, TLSv1.2, TLSv1.3  **默认取值**： 不涉及
    * ciphers  **参数解释**： 自定义安全策略的加密套件列表。  **约束限制**： 协议和加密套件必须匹配，即ciphers中必须至少有一种与协议匹配的加密套件。  **取值范围**： ECDHE-RSA-AES256-GCM-SHA384,ECDHE-RSA-AES128-GCM-SHA256, ECDHE-ECDSA-AES256-GCM-SHA384,ECDHE-ECDSA-AES128-GCM-SHA256, AES128-GCM-SHA256,AES256-GCM-SHA384,ECDHE-ECDSA-AES128-SHA256, ECDHE-RSA-AES128-SHA256,AES128-SHA256,AES256-SHA256, ECDHE-ECDSA-AES256-SHA384,ECDHE-RSA-AES256-SHA384, ECDHE-ECDSA-AES128-SHA,ECDHE-RSA-AES128-SHA,ECDHE-RSA-AES256-SHA, ECDHE-ECDSA-AES256-SHA,AES128-SHA,AES256-SHA,CAMELLIA128-SHA, DES-CBC3-SHA,CAMELLIA256-SHA,ECDHE-RSA-CHACHA20-POLY1305, ECDHE-ECDSA-CHACHA20-POLY1305,TLS_AES_128_GCM_SHA256, TLS_AES_256_GCM_SHA384,TLS_CHACHA20_POLY1305_SHA256, TLS_AES_128_CCM_SHA256,TLS_AES_128_CCM_8_SHA256  **默认取值**： 不涉及  > 协议与加密套件的匹配关系可参考系统安全策略
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'name' => 'string',
            'description' => 'string',
            'enterpriseProjectId' => 'string',
            'protocols' => 'string[]',
            'ciphers' => 'string[]'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * name  **参数解释**： 自定义安全策略的名称。  **约束限制**： 不涉及  **取值范围**： 0到255个字符。  **默认取值**： 不涉及
    * description  **参数解释**： 自定义安全策略的描述信息。  **约束限制**： 不涉及  **取值范围**： 0到255个字符。  **默认取值**： 不涉及
    * enterpriseProjectId  **参数解释**： 资源所属的企业项目ID。通过企业项目管理控制台获取。创建时不传则资源属于default企业项目，返回enterprise_project_id=\"0\"。  **约束限制**： 不能传入空字符串\"\"或不存在的企业项目ID。  **取值范围**： 不涉及  **默认取值**： \"0\"  [不支持该字段，请勿使用。](tag:dt,hcso_dt)
    * protocols  **参数解释**： 自定义安全策略选择的TLS协议列表。  **约束限制**： 不涉及  **取值范围**： TLSv1, TLSv1.1, TLSv1.2, TLSv1.3  **默认取值**： 不涉及
    * ciphers  **参数解释**： 自定义安全策略的加密套件列表。  **约束限制**： 协议和加密套件必须匹配，即ciphers中必须至少有一种与协议匹配的加密套件。  **取值范围**： ECDHE-RSA-AES256-GCM-SHA384,ECDHE-RSA-AES128-GCM-SHA256, ECDHE-ECDSA-AES256-GCM-SHA384,ECDHE-ECDSA-AES128-GCM-SHA256, AES128-GCM-SHA256,AES256-GCM-SHA384,ECDHE-ECDSA-AES128-SHA256, ECDHE-RSA-AES128-SHA256,AES128-SHA256,AES256-SHA256, ECDHE-ECDSA-AES256-SHA384,ECDHE-RSA-AES256-SHA384, ECDHE-ECDSA-AES128-SHA,ECDHE-RSA-AES128-SHA,ECDHE-RSA-AES256-SHA, ECDHE-ECDSA-AES256-SHA,AES128-SHA,AES256-SHA,CAMELLIA128-SHA, DES-CBC3-SHA,CAMELLIA256-SHA,ECDHE-RSA-CHACHA20-POLY1305, ECDHE-ECDSA-CHACHA20-POLY1305,TLS_AES_128_GCM_SHA256, TLS_AES_256_GCM_SHA384,TLS_CHACHA20_POLY1305_SHA256, TLS_AES_128_CCM_SHA256,TLS_AES_128_CCM_8_SHA256  **默认取值**： 不涉及  > 协议与加密套件的匹配关系可参考系统安全策略
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'name' => null,
        'description' => null,
        'enterpriseProjectId' => null,
        'protocols' => null,
        'ciphers' => null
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
    * name  **参数解释**： 自定义安全策略的名称。  **约束限制**： 不涉及  **取值范围**： 0到255个字符。  **默认取值**： 不涉及
    * description  **参数解释**： 自定义安全策略的描述信息。  **约束限制**： 不涉及  **取值范围**： 0到255个字符。  **默认取值**： 不涉及
    * enterpriseProjectId  **参数解释**： 资源所属的企业项目ID。通过企业项目管理控制台获取。创建时不传则资源属于default企业项目，返回enterprise_project_id=\"0\"。  **约束限制**： 不能传入空字符串\"\"或不存在的企业项目ID。  **取值范围**： 不涉及  **默认取值**： \"0\"  [不支持该字段，请勿使用。](tag:dt,hcso_dt)
    * protocols  **参数解释**： 自定义安全策略选择的TLS协议列表。  **约束限制**： 不涉及  **取值范围**： TLSv1, TLSv1.1, TLSv1.2, TLSv1.3  **默认取值**： 不涉及
    * ciphers  **参数解释**： 自定义安全策略的加密套件列表。  **约束限制**： 协议和加密套件必须匹配，即ciphers中必须至少有一种与协议匹配的加密套件。  **取值范围**： ECDHE-RSA-AES256-GCM-SHA384,ECDHE-RSA-AES128-GCM-SHA256, ECDHE-ECDSA-AES256-GCM-SHA384,ECDHE-ECDSA-AES128-GCM-SHA256, AES128-GCM-SHA256,AES256-GCM-SHA384,ECDHE-ECDSA-AES128-SHA256, ECDHE-RSA-AES128-SHA256,AES128-SHA256,AES256-SHA256, ECDHE-ECDSA-AES256-SHA384,ECDHE-RSA-AES256-SHA384, ECDHE-ECDSA-AES128-SHA,ECDHE-RSA-AES128-SHA,ECDHE-RSA-AES256-SHA, ECDHE-ECDSA-AES256-SHA,AES128-SHA,AES256-SHA,CAMELLIA128-SHA, DES-CBC3-SHA,CAMELLIA256-SHA,ECDHE-RSA-CHACHA20-POLY1305, ECDHE-ECDSA-CHACHA20-POLY1305,TLS_AES_128_GCM_SHA256, TLS_AES_256_GCM_SHA384,TLS_CHACHA20_POLY1305_SHA256, TLS_AES_128_CCM_SHA256,TLS_AES_128_CCM_8_SHA256  **默认取值**： 不涉及  > 协议与加密套件的匹配关系可参考系统安全策略
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'name' => 'name',
            'description' => 'description',
            'enterpriseProjectId' => 'enterprise_project_id',
            'protocols' => 'protocols',
            'ciphers' => 'ciphers'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * name  **参数解释**： 自定义安全策略的名称。  **约束限制**： 不涉及  **取值范围**： 0到255个字符。  **默认取值**： 不涉及
    * description  **参数解释**： 自定义安全策略的描述信息。  **约束限制**： 不涉及  **取值范围**： 0到255个字符。  **默认取值**： 不涉及
    * enterpriseProjectId  **参数解释**： 资源所属的企业项目ID。通过企业项目管理控制台获取。创建时不传则资源属于default企业项目，返回enterprise_project_id=\"0\"。  **约束限制**： 不能传入空字符串\"\"或不存在的企业项目ID。  **取值范围**： 不涉及  **默认取值**： \"0\"  [不支持该字段，请勿使用。](tag:dt,hcso_dt)
    * protocols  **参数解释**： 自定义安全策略选择的TLS协议列表。  **约束限制**： 不涉及  **取值范围**： TLSv1, TLSv1.1, TLSv1.2, TLSv1.3  **默认取值**： 不涉及
    * ciphers  **参数解释**： 自定义安全策略的加密套件列表。  **约束限制**： 协议和加密套件必须匹配，即ciphers中必须至少有一种与协议匹配的加密套件。  **取值范围**： ECDHE-RSA-AES256-GCM-SHA384,ECDHE-RSA-AES128-GCM-SHA256, ECDHE-ECDSA-AES256-GCM-SHA384,ECDHE-ECDSA-AES128-GCM-SHA256, AES128-GCM-SHA256,AES256-GCM-SHA384,ECDHE-ECDSA-AES128-SHA256, ECDHE-RSA-AES128-SHA256,AES128-SHA256,AES256-SHA256, ECDHE-ECDSA-AES256-SHA384,ECDHE-RSA-AES256-SHA384, ECDHE-ECDSA-AES128-SHA,ECDHE-RSA-AES128-SHA,ECDHE-RSA-AES256-SHA, ECDHE-ECDSA-AES256-SHA,AES128-SHA,AES256-SHA,CAMELLIA128-SHA, DES-CBC3-SHA,CAMELLIA256-SHA,ECDHE-RSA-CHACHA20-POLY1305, ECDHE-ECDSA-CHACHA20-POLY1305,TLS_AES_128_GCM_SHA256, TLS_AES_256_GCM_SHA384,TLS_CHACHA20_POLY1305_SHA256, TLS_AES_128_CCM_SHA256,TLS_AES_128_CCM_8_SHA256  **默认取值**： 不涉及  > 协议与加密套件的匹配关系可参考系统安全策略
    *
    * @var string[]
    */
    protected static $setters = [
            'name' => 'setName',
            'description' => 'setDescription',
            'enterpriseProjectId' => 'setEnterpriseProjectId',
            'protocols' => 'setProtocols',
            'ciphers' => 'setCiphers'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * name  **参数解释**： 自定义安全策略的名称。  **约束限制**： 不涉及  **取值范围**： 0到255个字符。  **默认取值**： 不涉及
    * description  **参数解释**： 自定义安全策略的描述信息。  **约束限制**： 不涉及  **取值范围**： 0到255个字符。  **默认取值**： 不涉及
    * enterpriseProjectId  **参数解释**： 资源所属的企业项目ID。通过企业项目管理控制台获取。创建时不传则资源属于default企业项目，返回enterprise_project_id=\"0\"。  **约束限制**： 不能传入空字符串\"\"或不存在的企业项目ID。  **取值范围**： 不涉及  **默认取值**： \"0\"  [不支持该字段，请勿使用。](tag:dt,hcso_dt)
    * protocols  **参数解释**： 自定义安全策略选择的TLS协议列表。  **约束限制**： 不涉及  **取值范围**： TLSv1, TLSv1.1, TLSv1.2, TLSv1.3  **默认取值**： 不涉及
    * ciphers  **参数解释**： 自定义安全策略的加密套件列表。  **约束限制**： 协议和加密套件必须匹配，即ciphers中必须至少有一种与协议匹配的加密套件。  **取值范围**： ECDHE-RSA-AES256-GCM-SHA384,ECDHE-RSA-AES128-GCM-SHA256, ECDHE-ECDSA-AES256-GCM-SHA384,ECDHE-ECDSA-AES128-GCM-SHA256, AES128-GCM-SHA256,AES256-GCM-SHA384,ECDHE-ECDSA-AES128-SHA256, ECDHE-RSA-AES128-SHA256,AES128-SHA256,AES256-SHA256, ECDHE-ECDSA-AES256-SHA384,ECDHE-RSA-AES256-SHA384, ECDHE-ECDSA-AES128-SHA,ECDHE-RSA-AES128-SHA,ECDHE-RSA-AES256-SHA, ECDHE-ECDSA-AES256-SHA,AES128-SHA,AES256-SHA,CAMELLIA128-SHA, DES-CBC3-SHA,CAMELLIA256-SHA,ECDHE-RSA-CHACHA20-POLY1305, ECDHE-ECDSA-CHACHA20-POLY1305,TLS_AES_128_GCM_SHA256, TLS_AES_256_GCM_SHA384,TLS_CHACHA20_POLY1305_SHA256, TLS_AES_128_CCM_SHA256,TLS_AES_128_CCM_8_SHA256  **默认取值**： 不涉及  > 协议与加密套件的匹配关系可参考系统安全策略
    *
    * @var string[]
    */
    protected static $getters = [
            'name' => 'getName',
            'description' => 'getDescription',
            'enterpriseProjectId' => 'getEnterpriseProjectId',
            'protocols' => 'getProtocols',
            'ciphers' => 'getCiphers'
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
    const CIPHERS_ECDHE_RSA_AES256_GCM_SHA384 = 'ECDHE-RSA-AES256-GCM-SHA384';
    const CIPHERS_ECDHE_RSA_AES128_GCM_SHA256 = 'ECDHE-RSA-AES128-GCM-SHA256';
    const CIPHERS_ECDHE_ECDSA_AES256_GCM_SHA384 = 'ECDHE-ECDSA-AES256-GCM-SHA384';
    const CIPHERS_ECDHE_ECDSA_AES128_GCM_SHA256 = 'ECDHE-ECDSA-AES128-GCM-SHA256';
    const CIPHERS_AES128_GCM_SHA256 = 'AES128-GCM-SHA256';
    const CIPHERS_AES256_GCM_SHA384 = 'AES256-GCM-SHA384';
    const CIPHERS_ECDHE_ECDSA_AES128_SHA256 = 'ECDHE-ECDSA-AES128-SHA256';
    const CIPHERS_ECDHE_RSA_AES128_SHA256 = 'ECDHE-RSA-AES128-SHA256';
    const CIPHERS_AES128_SHA256 = 'AES128-SHA256';
    const CIPHERS_AES256_SHA256 = 'AES256-SHA256';
    const CIPHERS_ECDHE_ECDSA_AES256_SHA384 = 'ECDHE-ECDSA-AES256-SHA384';
    const CIPHERS_ECDHE_RSA_AES256_SHA384 = 'ECDHE-RSA-AES256-SHA384';
    const CIPHERS_ECDHE_ECDSA_AES128_SHA = 'ECDHE-ECDSA-AES128-SHA';
    const CIPHERS_ECDHE_RSA_AES128_SHA = 'ECDHE-RSA-AES128-SHA';
    const CIPHERS_ECDHE_RSA_AES256_SHA = 'ECDHE-RSA-AES256-SHA';
    const CIPHERS_ECDHE_ECDSA_AES256_SHA = 'ECDHE-ECDSA-AES256-SHA';
    const CIPHERS_AES128_SHA = 'AES128-SHA';
    const CIPHERS_AES256_SHA = 'AES256-SHA';
    const CIPHERS_CAMELLIA128_SHA = 'CAMELLIA128-SHA';
    const CIPHERS_DES_CBC3_SHA = 'DES-CBC3-SHA';
    const CIPHERS_CAMELLIA256_SHA = 'CAMELLIA256-SHA';
    const CIPHERS_ECDHE_RSA_CHACHA20_POLY1305 = 'ECDHE-RSA-CHACHA20-POLY1305';
    const CIPHERS_ECDHE_ECDSA_CHACHA20_POLY1305 = 'ECDHE-ECDSA-CHACHA20-POLY1305';
    const CIPHERS_TLS_AES_128_GCM_SHA256 = 'TLS_AES_128_GCM_SHA256';
    const CIPHERS_TLS_AES_256_GCM_SHA384 = 'TLS_AES_256_GCM_SHA384';
    const CIPHERS_TLS_CHACHA20_POLY1305_SHA256 = 'TLS_CHACHA20_POLY1305_SHA256';
    const CIPHERS_TLS_AES_128_CCM_SHA256 = 'TLS_AES_128_CCM_SHA256';
    const CIPHERS_TLS_AES_128_CCM_8_SHA256 = 'TLS_AES_128_CCM_8_SHA256';
    

    /**
    * Gets allowable values of the enum
    *
    * @return string[]
    */
    public function getCiphersAllowableValues()
    {
        return [
            self::CIPHERS_ECDHE_RSA_AES256_GCM_SHA384,
            self::CIPHERS_ECDHE_RSA_AES128_GCM_SHA256,
            self::CIPHERS_ECDHE_ECDSA_AES256_GCM_SHA384,
            self::CIPHERS_ECDHE_ECDSA_AES128_GCM_SHA256,
            self::CIPHERS_AES128_GCM_SHA256,
            self::CIPHERS_AES256_GCM_SHA384,
            self::CIPHERS_ECDHE_ECDSA_AES128_SHA256,
            self::CIPHERS_ECDHE_RSA_AES128_SHA256,
            self::CIPHERS_AES128_SHA256,
            self::CIPHERS_AES256_SHA256,
            self::CIPHERS_ECDHE_ECDSA_AES256_SHA384,
            self::CIPHERS_ECDHE_RSA_AES256_SHA384,
            self::CIPHERS_ECDHE_ECDSA_AES128_SHA,
            self::CIPHERS_ECDHE_RSA_AES128_SHA,
            self::CIPHERS_ECDHE_RSA_AES256_SHA,
            self::CIPHERS_ECDHE_ECDSA_AES256_SHA,
            self::CIPHERS_AES128_SHA,
            self::CIPHERS_AES256_SHA,
            self::CIPHERS_CAMELLIA128_SHA,
            self::CIPHERS_DES_CBC3_SHA,
            self::CIPHERS_CAMELLIA256_SHA,
            self::CIPHERS_ECDHE_RSA_CHACHA20_POLY1305,
            self::CIPHERS_ECDHE_ECDSA_CHACHA20_POLY1305,
            self::CIPHERS_TLS_AES_128_GCM_SHA256,
            self::CIPHERS_TLS_AES_256_GCM_SHA384,
            self::CIPHERS_TLS_CHACHA20_POLY1305_SHA256,
            self::CIPHERS_TLS_AES_128_CCM_SHA256,
            self::CIPHERS_TLS_AES_128_CCM_8_SHA256,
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
        $this->container['protocols'] = isset($data['protocols']) ? $data['protocols'] : null;
        $this->container['ciphers'] = isset($data['ciphers']) ? $data['ciphers'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
        if ($this->container['protocols'] === null) {
            $invalidProperties[] = "'protocols' can't be null";
        }
        if ($this->container['ciphers'] === null) {
            $invalidProperties[] = "'ciphers' can't be null";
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
    *  **参数解释**： 自定义安全策略的名称。  **约束限制**： 不涉及  **取值范围**： 0到255个字符。  **默认取值**： 不涉及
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
    * @param string|null $name **参数解释**： 自定义安全策略的名称。  **约束限制**： 不涉及  **取值范围**： 0到255个字符。  **默认取值**： 不涉及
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
    *  **参数解释**： 自定义安全策略的描述信息。  **约束限制**： 不涉及  **取值范围**： 0到255个字符。  **默认取值**： 不涉及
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
    * @param string|null $description **参数解释**： 自定义安全策略的描述信息。  **约束限制**： 不涉及  **取值范围**： 0到255个字符。  **默认取值**： 不涉及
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
    *  **参数解释**： 资源所属的企业项目ID。通过企业项目管理控制台获取。创建时不传则资源属于default企业项目，返回enterprise_project_id=\"0\"。  **约束限制**： 不能传入空字符串\"\"或不存在的企业项目ID。  **取值范围**： 不涉及  **默认取值**： \"0\"  [不支持该字段，请勿使用。](tag:dt,hcso_dt)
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
    * @param string|null $enterpriseProjectId **参数解释**： 资源所属的企业项目ID。通过企业项目管理控制台获取。创建时不传则资源属于default企业项目，返回enterprise_project_id=\"0\"。  **约束限制**： 不能传入空字符串\"\"或不存在的企业项目ID。  **取值范围**： 不涉及  **默认取值**： \"0\"  [不支持该字段，请勿使用。](tag:dt,hcso_dt)
    *
    * @return $this
    */
    public function setEnterpriseProjectId($enterpriseProjectId)
    {
        $this->container['enterpriseProjectId'] = $enterpriseProjectId;
        return $this;
    }

    /**
    * Gets protocols
    *  **参数解释**： 自定义安全策略选择的TLS协议列表。  **约束限制**： 不涉及  **取值范围**： TLSv1, TLSv1.1, TLSv1.2, TLSv1.3  **默认取值**： 不涉及
    *
    * @return string[]
    */
    public function getProtocols()
    {
        return $this->container['protocols'];
    }

    /**
    * Sets protocols
    *
    * @param string[] $protocols **参数解释**： 自定义安全策略选择的TLS协议列表。  **约束限制**： 不涉及  **取值范围**： TLSv1, TLSv1.1, TLSv1.2, TLSv1.3  **默认取值**： 不涉及
    *
    * @return $this
    */
    public function setProtocols($protocols)
    {
        $this->container['protocols'] = $protocols;
        return $this;
    }

    /**
    * Gets ciphers
    *  **参数解释**： 自定义安全策略的加密套件列表。  **约束限制**： 协议和加密套件必须匹配，即ciphers中必须至少有一种与协议匹配的加密套件。  **取值范围**： ECDHE-RSA-AES256-GCM-SHA384,ECDHE-RSA-AES128-GCM-SHA256, ECDHE-ECDSA-AES256-GCM-SHA384,ECDHE-ECDSA-AES128-GCM-SHA256, AES128-GCM-SHA256,AES256-GCM-SHA384,ECDHE-ECDSA-AES128-SHA256, ECDHE-RSA-AES128-SHA256,AES128-SHA256,AES256-SHA256, ECDHE-ECDSA-AES256-SHA384,ECDHE-RSA-AES256-SHA384, ECDHE-ECDSA-AES128-SHA,ECDHE-RSA-AES128-SHA,ECDHE-RSA-AES256-SHA, ECDHE-ECDSA-AES256-SHA,AES128-SHA,AES256-SHA,CAMELLIA128-SHA, DES-CBC3-SHA,CAMELLIA256-SHA,ECDHE-RSA-CHACHA20-POLY1305, ECDHE-ECDSA-CHACHA20-POLY1305,TLS_AES_128_GCM_SHA256, TLS_AES_256_GCM_SHA384,TLS_CHACHA20_POLY1305_SHA256, TLS_AES_128_CCM_SHA256,TLS_AES_128_CCM_8_SHA256  **默认取值**： 不涉及  > 协议与加密套件的匹配关系可参考系统安全策略
    *
    * @return string[]
    */
    public function getCiphers()
    {
        return $this->container['ciphers'];
    }

    /**
    * Sets ciphers
    *
    * @param string[] $ciphers **参数解释**： 自定义安全策略的加密套件列表。  **约束限制**： 协议和加密套件必须匹配，即ciphers中必须至少有一种与协议匹配的加密套件。  **取值范围**： ECDHE-RSA-AES256-GCM-SHA384,ECDHE-RSA-AES128-GCM-SHA256, ECDHE-ECDSA-AES256-GCM-SHA384,ECDHE-ECDSA-AES128-GCM-SHA256, AES128-GCM-SHA256,AES256-GCM-SHA384,ECDHE-ECDSA-AES128-SHA256, ECDHE-RSA-AES128-SHA256,AES128-SHA256,AES256-SHA256, ECDHE-ECDSA-AES256-SHA384,ECDHE-RSA-AES256-SHA384, ECDHE-ECDSA-AES128-SHA,ECDHE-RSA-AES128-SHA,ECDHE-RSA-AES256-SHA, ECDHE-ECDSA-AES256-SHA,AES128-SHA,AES256-SHA,CAMELLIA128-SHA, DES-CBC3-SHA,CAMELLIA256-SHA,ECDHE-RSA-CHACHA20-POLY1305, ECDHE-ECDSA-CHACHA20-POLY1305,TLS_AES_128_GCM_SHA256, TLS_AES_256_GCM_SHA384,TLS_CHACHA20_POLY1305_SHA256, TLS_AES_128_CCM_SHA256,TLS_AES_128_CCM_8_SHA256  **默认取值**： 不涉及  > 协议与加密套件的匹配关系可参考系统安全策略
    *
    * @return $this
    */
    public function setCiphers($ciphers)
    {
        $this->container['ciphers'] = $ciphers;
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

