<?php

namespace HuaweiCloud\SDK\Aad\V2\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class CreateInstanceRequestBody implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'CreateInstanceRequestBody';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * ipType  ip类型：0-IPV4,1-IPV6。当resource_region为asia_pacific时，ip_type仅支持0-IPV4。
    * resourceRegion  资源区域：north_china-华北、east_china-华东、asia_pacific-亚太。
    * basicBandwidth  保底带宽。当resource_region为north_china、east_china时，basic_bandwidth不可为空；当resource_region为asia_pacific时，basic_bandwidth必须为空。
    * elasticBandwidth  弹性带宽。当resource_region为north_china、east_china时，elastic_bandwidth不可为空；当resource_region为asia_pacific时，elastic_bandwidth必须为空。
    * protectionPackage  防护套餐：basic-保险防护，unlimited-无限防护。当resource_region为asia_pacific时，protection_package不可为空，当resource_region不为asia_pacific时，protection_package必须为空。
    * instanceAccessType  实例接入类型：0-网站类，1-IP接入。
    * protectedDomain  防护域名数，步长为5。当instance_access_type为1-IP接入时，protected_domain必须为空，当instance_access_type为0-网站类时，protected_domain不可为空；当resource_region为north_china、east_china时，protected_domain取值范围[50,500]，当resource_region为asia_pacific时，protected_domain取值范围[10,200]。
    * forwardingRule  转发规则数，步长为5。当instance_access_type为1-IP接入时，forwarding_rule不可为空，当instance_access_type为0-网站类时，forwarding_rule必须为空；当resource_region为north_china、east_china时，forwarding_rule取值范围[50,500]，当resource_region为asia_pacific时，forwarding_rule取值范围[5,200]。
    * basicQps  业务qps。当instance_access_type为1-IP接入时，basic_qps必须为空，当instance_access_type为0-网站类时，basic_qps不可为空；当resource_region为north_china、east_china时，basic_qps取值范围[3000,100000]，当resource_region为asia_pacific时，basic_qps取值范围[1000,100000]。
    * duration  订购时长, 月：1,2,3,4,5,6,7,8,9个月，年：1年。
    * amount  购买数量。
    * instanceName  实例名称。一次创建多个实例时，系统会自动在实例名后增加后缀，例如：CAD-0001。
    * serviceBandwidth  业务带宽。
    * periodType  订购周期类型：2：月；3：年。
    * enterpriseProjectId  企业项目id。
    * elasticServiceBandwidthType  弹性业务带宽类型, 置空表示不开启，2-日95，3-月95。当resource_region为north_china、east_china时，仅支持月95。
    * elasticServiceBandwidth  弹性业务带宽增加值
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'ipType' => 'int',
            'resourceRegion' => 'string',
            'basicBandwidth' => 'int',
            'elasticBandwidth' => 'int',
            'protectionPackage' => 'string',
            'instanceAccessType' => 'string',
            'protectedDomain' => 'int',
            'forwardingRule' => 'int',
            'basicQps' => 'int',
            'duration' => 'int',
            'amount' => 'int',
            'instanceName' => 'string',
            'serviceBandwidth' => 'int',
            'periodType' => 'int',
            'enterpriseProjectId' => 'string',
            'elasticServiceBandwidthType' => 'int',
            'elasticServiceBandwidth' => 'int'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * ipType  ip类型：0-IPV4,1-IPV6。当resource_region为asia_pacific时，ip_type仅支持0-IPV4。
    * resourceRegion  资源区域：north_china-华北、east_china-华东、asia_pacific-亚太。
    * basicBandwidth  保底带宽。当resource_region为north_china、east_china时，basic_bandwidth不可为空；当resource_region为asia_pacific时，basic_bandwidth必须为空。
    * elasticBandwidth  弹性带宽。当resource_region为north_china、east_china时，elastic_bandwidth不可为空；当resource_region为asia_pacific时，elastic_bandwidth必须为空。
    * protectionPackage  防护套餐：basic-保险防护，unlimited-无限防护。当resource_region为asia_pacific时，protection_package不可为空，当resource_region不为asia_pacific时，protection_package必须为空。
    * instanceAccessType  实例接入类型：0-网站类，1-IP接入。
    * protectedDomain  防护域名数，步长为5。当instance_access_type为1-IP接入时，protected_domain必须为空，当instance_access_type为0-网站类时，protected_domain不可为空；当resource_region为north_china、east_china时，protected_domain取值范围[50,500]，当resource_region为asia_pacific时，protected_domain取值范围[10,200]。
    * forwardingRule  转发规则数，步长为5。当instance_access_type为1-IP接入时，forwarding_rule不可为空，当instance_access_type为0-网站类时，forwarding_rule必须为空；当resource_region为north_china、east_china时，forwarding_rule取值范围[50,500]，当resource_region为asia_pacific时，forwarding_rule取值范围[5,200]。
    * basicQps  业务qps。当instance_access_type为1-IP接入时，basic_qps必须为空，当instance_access_type为0-网站类时，basic_qps不可为空；当resource_region为north_china、east_china时，basic_qps取值范围[3000,100000]，当resource_region为asia_pacific时，basic_qps取值范围[1000,100000]。
    * duration  订购时长, 月：1,2,3,4,5,6,7,8,9个月，年：1年。
    * amount  购买数量。
    * instanceName  实例名称。一次创建多个实例时，系统会自动在实例名后增加后缀，例如：CAD-0001。
    * serviceBandwidth  业务带宽。
    * periodType  订购周期类型：2：月；3：年。
    * enterpriseProjectId  企业项目id。
    * elasticServiceBandwidthType  弹性业务带宽类型, 置空表示不开启，2-日95，3-月95。当resource_region为north_china、east_china时，仅支持月95。
    * elasticServiceBandwidth  弹性业务带宽增加值
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'ipType' => 'int32',
        'resourceRegion' => null,
        'basicBandwidth' => 'int32',
        'elasticBandwidth' => 'int32',
        'protectionPackage' => null,
        'instanceAccessType' => null,
        'protectedDomain' => 'int32',
        'forwardingRule' => 'int32',
        'basicQps' => 'int32',
        'duration' => 'int32',
        'amount' => 'int32',
        'instanceName' => null,
        'serviceBandwidth' => 'int32',
        'periodType' => 'int32',
        'enterpriseProjectId' => null,
        'elasticServiceBandwidthType' => 'int32',
        'elasticServiceBandwidth' => 'int32'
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
    * ipType  ip类型：0-IPV4,1-IPV6。当resource_region为asia_pacific时，ip_type仅支持0-IPV4。
    * resourceRegion  资源区域：north_china-华北、east_china-华东、asia_pacific-亚太。
    * basicBandwidth  保底带宽。当resource_region为north_china、east_china时，basic_bandwidth不可为空；当resource_region为asia_pacific时，basic_bandwidth必须为空。
    * elasticBandwidth  弹性带宽。当resource_region为north_china、east_china时，elastic_bandwidth不可为空；当resource_region为asia_pacific时，elastic_bandwidth必须为空。
    * protectionPackage  防护套餐：basic-保险防护，unlimited-无限防护。当resource_region为asia_pacific时，protection_package不可为空，当resource_region不为asia_pacific时，protection_package必须为空。
    * instanceAccessType  实例接入类型：0-网站类，1-IP接入。
    * protectedDomain  防护域名数，步长为5。当instance_access_type为1-IP接入时，protected_domain必须为空，当instance_access_type为0-网站类时，protected_domain不可为空；当resource_region为north_china、east_china时，protected_domain取值范围[50,500]，当resource_region为asia_pacific时，protected_domain取值范围[10,200]。
    * forwardingRule  转发规则数，步长为5。当instance_access_type为1-IP接入时，forwarding_rule不可为空，当instance_access_type为0-网站类时，forwarding_rule必须为空；当resource_region为north_china、east_china时，forwarding_rule取值范围[50,500]，当resource_region为asia_pacific时，forwarding_rule取值范围[5,200]。
    * basicQps  业务qps。当instance_access_type为1-IP接入时，basic_qps必须为空，当instance_access_type为0-网站类时，basic_qps不可为空；当resource_region为north_china、east_china时，basic_qps取值范围[3000,100000]，当resource_region为asia_pacific时，basic_qps取值范围[1000,100000]。
    * duration  订购时长, 月：1,2,3,4,5,6,7,8,9个月，年：1年。
    * amount  购买数量。
    * instanceName  实例名称。一次创建多个实例时，系统会自动在实例名后增加后缀，例如：CAD-0001。
    * serviceBandwidth  业务带宽。
    * periodType  订购周期类型：2：月；3：年。
    * enterpriseProjectId  企业项目id。
    * elasticServiceBandwidthType  弹性业务带宽类型, 置空表示不开启，2-日95，3-月95。当resource_region为north_china、east_china时，仅支持月95。
    * elasticServiceBandwidth  弹性业务带宽增加值
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'ipType' => 'ip_type',
            'resourceRegion' => 'resource_region',
            'basicBandwidth' => 'basic_bandwidth',
            'elasticBandwidth' => 'elastic_bandwidth',
            'protectionPackage' => 'protection_package',
            'instanceAccessType' => 'instance_access_type',
            'protectedDomain' => 'protected_domain',
            'forwardingRule' => 'forwarding_rule',
            'basicQps' => 'basic_qps',
            'duration' => 'duration',
            'amount' => 'amount',
            'instanceName' => 'instance_name',
            'serviceBandwidth' => 'service_bandwidth',
            'periodType' => 'period_type',
            'enterpriseProjectId' => 'enterprise_project_id',
            'elasticServiceBandwidthType' => 'elastic_service_bandwidth_type',
            'elasticServiceBandwidth' => 'elastic_service_bandwidth'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * ipType  ip类型：0-IPV4,1-IPV6。当resource_region为asia_pacific时，ip_type仅支持0-IPV4。
    * resourceRegion  资源区域：north_china-华北、east_china-华东、asia_pacific-亚太。
    * basicBandwidth  保底带宽。当resource_region为north_china、east_china时，basic_bandwidth不可为空；当resource_region为asia_pacific时，basic_bandwidth必须为空。
    * elasticBandwidth  弹性带宽。当resource_region为north_china、east_china时，elastic_bandwidth不可为空；当resource_region为asia_pacific时，elastic_bandwidth必须为空。
    * protectionPackage  防护套餐：basic-保险防护，unlimited-无限防护。当resource_region为asia_pacific时，protection_package不可为空，当resource_region不为asia_pacific时，protection_package必须为空。
    * instanceAccessType  实例接入类型：0-网站类，1-IP接入。
    * protectedDomain  防护域名数，步长为5。当instance_access_type为1-IP接入时，protected_domain必须为空，当instance_access_type为0-网站类时，protected_domain不可为空；当resource_region为north_china、east_china时，protected_domain取值范围[50,500]，当resource_region为asia_pacific时，protected_domain取值范围[10,200]。
    * forwardingRule  转发规则数，步长为5。当instance_access_type为1-IP接入时，forwarding_rule不可为空，当instance_access_type为0-网站类时，forwarding_rule必须为空；当resource_region为north_china、east_china时，forwarding_rule取值范围[50,500]，当resource_region为asia_pacific时，forwarding_rule取值范围[5,200]。
    * basicQps  业务qps。当instance_access_type为1-IP接入时，basic_qps必须为空，当instance_access_type为0-网站类时，basic_qps不可为空；当resource_region为north_china、east_china时，basic_qps取值范围[3000,100000]，当resource_region为asia_pacific时，basic_qps取值范围[1000,100000]。
    * duration  订购时长, 月：1,2,3,4,5,6,7,8,9个月，年：1年。
    * amount  购买数量。
    * instanceName  实例名称。一次创建多个实例时，系统会自动在实例名后增加后缀，例如：CAD-0001。
    * serviceBandwidth  业务带宽。
    * periodType  订购周期类型：2：月；3：年。
    * enterpriseProjectId  企业项目id。
    * elasticServiceBandwidthType  弹性业务带宽类型, 置空表示不开启，2-日95，3-月95。当resource_region为north_china、east_china时，仅支持月95。
    * elasticServiceBandwidth  弹性业务带宽增加值
    *
    * @var string[]
    */
    protected static $setters = [
            'ipType' => 'setIpType',
            'resourceRegion' => 'setResourceRegion',
            'basicBandwidth' => 'setBasicBandwidth',
            'elasticBandwidth' => 'setElasticBandwidth',
            'protectionPackage' => 'setProtectionPackage',
            'instanceAccessType' => 'setInstanceAccessType',
            'protectedDomain' => 'setProtectedDomain',
            'forwardingRule' => 'setForwardingRule',
            'basicQps' => 'setBasicQps',
            'duration' => 'setDuration',
            'amount' => 'setAmount',
            'instanceName' => 'setInstanceName',
            'serviceBandwidth' => 'setServiceBandwidth',
            'periodType' => 'setPeriodType',
            'enterpriseProjectId' => 'setEnterpriseProjectId',
            'elasticServiceBandwidthType' => 'setElasticServiceBandwidthType',
            'elasticServiceBandwidth' => 'setElasticServiceBandwidth'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * ipType  ip类型：0-IPV4,1-IPV6。当resource_region为asia_pacific时，ip_type仅支持0-IPV4。
    * resourceRegion  资源区域：north_china-华北、east_china-华东、asia_pacific-亚太。
    * basicBandwidth  保底带宽。当resource_region为north_china、east_china时，basic_bandwidth不可为空；当resource_region为asia_pacific时，basic_bandwidth必须为空。
    * elasticBandwidth  弹性带宽。当resource_region为north_china、east_china时，elastic_bandwidth不可为空；当resource_region为asia_pacific时，elastic_bandwidth必须为空。
    * protectionPackage  防护套餐：basic-保险防护，unlimited-无限防护。当resource_region为asia_pacific时，protection_package不可为空，当resource_region不为asia_pacific时，protection_package必须为空。
    * instanceAccessType  实例接入类型：0-网站类，1-IP接入。
    * protectedDomain  防护域名数，步长为5。当instance_access_type为1-IP接入时，protected_domain必须为空，当instance_access_type为0-网站类时，protected_domain不可为空；当resource_region为north_china、east_china时，protected_domain取值范围[50,500]，当resource_region为asia_pacific时，protected_domain取值范围[10,200]。
    * forwardingRule  转发规则数，步长为5。当instance_access_type为1-IP接入时，forwarding_rule不可为空，当instance_access_type为0-网站类时，forwarding_rule必须为空；当resource_region为north_china、east_china时，forwarding_rule取值范围[50,500]，当resource_region为asia_pacific时，forwarding_rule取值范围[5,200]。
    * basicQps  业务qps。当instance_access_type为1-IP接入时，basic_qps必须为空，当instance_access_type为0-网站类时，basic_qps不可为空；当resource_region为north_china、east_china时，basic_qps取值范围[3000,100000]，当resource_region为asia_pacific时，basic_qps取值范围[1000,100000]。
    * duration  订购时长, 月：1,2,3,4,5,6,7,8,9个月，年：1年。
    * amount  购买数量。
    * instanceName  实例名称。一次创建多个实例时，系统会自动在实例名后增加后缀，例如：CAD-0001。
    * serviceBandwidth  业务带宽。
    * periodType  订购周期类型：2：月；3：年。
    * enterpriseProjectId  企业项目id。
    * elasticServiceBandwidthType  弹性业务带宽类型, 置空表示不开启，2-日95，3-月95。当resource_region为north_china、east_china时，仅支持月95。
    * elasticServiceBandwidth  弹性业务带宽增加值
    *
    * @var string[]
    */
    protected static $getters = [
            'ipType' => 'getIpType',
            'resourceRegion' => 'getResourceRegion',
            'basicBandwidth' => 'getBasicBandwidth',
            'elasticBandwidth' => 'getElasticBandwidth',
            'protectionPackage' => 'getProtectionPackage',
            'instanceAccessType' => 'getInstanceAccessType',
            'protectedDomain' => 'getProtectedDomain',
            'forwardingRule' => 'getForwardingRule',
            'basicQps' => 'getBasicQps',
            'duration' => 'getDuration',
            'amount' => 'getAmount',
            'instanceName' => 'getInstanceName',
            'serviceBandwidth' => 'getServiceBandwidth',
            'periodType' => 'getPeriodType',
            'enterpriseProjectId' => 'getEnterpriseProjectId',
            'elasticServiceBandwidthType' => 'getElasticServiceBandwidthType',
            'elasticServiceBandwidth' => 'getElasticServiceBandwidth'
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
        $this->container['ipType'] = isset($data['ipType']) ? $data['ipType'] : null;
        $this->container['resourceRegion'] = isset($data['resourceRegion']) ? $data['resourceRegion'] : null;
        $this->container['basicBandwidth'] = isset($data['basicBandwidth']) ? $data['basicBandwidth'] : null;
        $this->container['elasticBandwidth'] = isset($data['elasticBandwidth']) ? $data['elasticBandwidth'] : null;
        $this->container['protectionPackage'] = isset($data['protectionPackage']) ? $data['protectionPackage'] : null;
        $this->container['instanceAccessType'] = isset($data['instanceAccessType']) ? $data['instanceAccessType'] : null;
        $this->container['protectedDomain'] = isset($data['protectedDomain']) ? $data['protectedDomain'] : null;
        $this->container['forwardingRule'] = isset($data['forwardingRule']) ? $data['forwardingRule'] : null;
        $this->container['basicQps'] = isset($data['basicQps']) ? $data['basicQps'] : null;
        $this->container['duration'] = isset($data['duration']) ? $data['duration'] : null;
        $this->container['amount'] = isset($data['amount']) ? $data['amount'] : null;
        $this->container['instanceName'] = isset($data['instanceName']) ? $data['instanceName'] : null;
        $this->container['serviceBandwidth'] = isset($data['serviceBandwidth']) ? $data['serviceBandwidth'] : null;
        $this->container['periodType'] = isset($data['periodType']) ? $data['periodType'] : null;
        $this->container['enterpriseProjectId'] = isset($data['enterpriseProjectId']) ? $data['enterpriseProjectId'] : null;
        $this->container['elasticServiceBandwidthType'] = isset($data['elasticServiceBandwidthType']) ? $data['elasticServiceBandwidthType'] : null;
        $this->container['elasticServiceBandwidth'] = isset($data['elasticServiceBandwidth']) ? $data['elasticServiceBandwidth'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
        if ($this->container['ipType'] === null) {
            $invalidProperties[] = "'ipType' can't be null";
        }
            if (($this->container['ipType'] > 1)) {
                $invalidProperties[] = "invalid value for 'ipType', must be smaller than or equal to 1.";
            }
            if (($this->container['ipType'] < 0)) {
                $invalidProperties[] = "invalid value for 'ipType', must be bigger than or equal to 0.";
            }
        if ($this->container['resourceRegion'] === null) {
            $invalidProperties[] = "'resourceRegion' can't be null";
        }
            if ((mb_strlen($this->container['resourceRegion']) > 20)) {
                $invalidProperties[] = "invalid value for 'resourceRegion', the character length must be smaller than or equal to 20.";
            }
            if ((mb_strlen($this->container['resourceRegion']) < 1)) {
                $invalidProperties[] = "invalid value for 'resourceRegion', the character length must be bigger than or equal to 1.";
            }
            if (!is_null($this->container['basicBandwidth']) && ($this->container['basicBandwidth'] > 1000)) {
                $invalidProperties[] = "invalid value for 'basicBandwidth', must be smaller than or equal to 1000.";
            }
            if (!is_null($this->container['basicBandwidth']) && ($this->container['basicBandwidth'] < 10)) {
                $invalidProperties[] = "invalid value for 'basicBandwidth', must be bigger than or equal to 10.";
            }
            if (!is_null($this->container['elasticBandwidth']) && ($this->container['elasticBandwidth'] > 1000)) {
                $invalidProperties[] = "invalid value for 'elasticBandwidth', must be smaller than or equal to 1000.";
            }
            if (!is_null($this->container['elasticBandwidth']) && ($this->container['elasticBandwidth'] < 10)) {
                $invalidProperties[] = "invalid value for 'elasticBandwidth', must be bigger than or equal to 10.";
            }
            if (!is_null($this->container['protectionPackage']) && (mb_strlen($this->container['protectionPackage']) > 20)) {
                $invalidProperties[] = "invalid value for 'protectionPackage', the character length must be smaller than or equal to 20.";
            }
            if (!is_null($this->container['protectionPackage']) && (mb_strlen($this->container['protectionPackage']) < 1)) {
                $invalidProperties[] = "invalid value for 'protectionPackage', the character length must be bigger than or equal to 1.";
            }
        if ($this->container['instanceAccessType'] === null) {
            $invalidProperties[] = "'instanceAccessType' can't be null";
        }
            if ((mb_strlen($this->container['instanceAccessType']) > 2)) {
                $invalidProperties[] = "invalid value for 'instanceAccessType', the character length must be smaller than or equal to 2.";
            }
            if ((mb_strlen($this->container['instanceAccessType']) < 1)) {
                $invalidProperties[] = "invalid value for 'instanceAccessType', the character length must be bigger than or equal to 1.";
            }
            if (!is_null($this->container['protectedDomain']) && ($this->container['protectedDomain'] > 500)) {
                $invalidProperties[] = "invalid value for 'protectedDomain', must be smaller than or equal to 500.";
            }
            if (!is_null($this->container['protectedDomain']) && ($this->container['protectedDomain'] < 10)) {
                $invalidProperties[] = "invalid value for 'protectedDomain', must be bigger than or equal to 10.";
            }
            if (!is_null($this->container['forwardingRule']) && ($this->container['forwardingRule'] > 500)) {
                $invalidProperties[] = "invalid value for 'forwardingRule', must be smaller than or equal to 500.";
            }
            if (!is_null($this->container['forwardingRule']) && ($this->container['forwardingRule'] < 5)) {
                $invalidProperties[] = "invalid value for 'forwardingRule', must be bigger than or equal to 5.";
            }
            if (!is_null($this->container['basicQps']) && ($this->container['basicQps'] > 100000)) {
                $invalidProperties[] = "invalid value for 'basicQps', must be smaller than or equal to 100000.";
            }
            if (!is_null($this->container['basicQps']) && ($this->container['basicQps'] < 1000)) {
                $invalidProperties[] = "invalid value for 'basicQps', must be bigger than or equal to 1000.";
            }
        if ($this->container['duration'] === null) {
            $invalidProperties[] = "'duration' can't be null";
        }
            if (($this->container['duration'] > 9)) {
                $invalidProperties[] = "invalid value for 'duration', must be smaller than or equal to 9.";
            }
            if (($this->container['duration'] < 1)) {
                $invalidProperties[] = "invalid value for 'duration', must be bigger than or equal to 1.";
            }
        if ($this->container['amount'] === null) {
            $invalidProperties[] = "'amount' can't be null";
        }
            if (($this->container['amount'] > 20)) {
                $invalidProperties[] = "invalid value for 'amount', must be smaller than or equal to 20.";
            }
            if (($this->container['amount'] < 1)) {
                $invalidProperties[] = "invalid value for 'amount', must be bigger than or equal to 1.";
            }
        if ($this->container['instanceName'] === null) {
            $invalidProperties[] = "'instanceName' can't be null";
        }
            if ((mb_strlen($this->container['instanceName']) > 32)) {
                $invalidProperties[] = "invalid value for 'instanceName', the character length must be smaller than or equal to 32.";
            }
            if ((mb_strlen($this->container['instanceName']) < 1)) {
                $invalidProperties[] = "invalid value for 'instanceName', the character length must be bigger than or equal to 1.";
            }
        if ($this->container['serviceBandwidth'] === null) {
            $invalidProperties[] = "'serviceBandwidth' can't be null";
        }
            if (($this->container['serviceBandwidth'] > 2000)) {
                $invalidProperties[] = "invalid value for 'serviceBandwidth', must be smaller than or equal to 2000.";
            }
            if (($this->container['serviceBandwidth'] < 100)) {
                $invalidProperties[] = "invalid value for 'serviceBandwidth', must be bigger than or equal to 100.";
            }
        if ($this->container['periodType'] === null) {
            $invalidProperties[] = "'periodType' can't be null";
        }
            if (($this->container['periodType'] > 3)) {
                $invalidProperties[] = "invalid value for 'periodType', must be smaller than or equal to 3.";
            }
            if (($this->container['periodType'] < 2)) {
                $invalidProperties[] = "invalid value for 'periodType', must be bigger than or equal to 2.";
            }
            if (!is_null($this->container['enterpriseProjectId']) && (mb_strlen($this->container['enterpriseProjectId']) > 40)) {
                $invalidProperties[] = "invalid value for 'enterpriseProjectId', the character length must be smaller than or equal to 40.";
            }
            if (!is_null($this->container['enterpriseProjectId']) && (mb_strlen($this->container['enterpriseProjectId']) < 1)) {
                $invalidProperties[] = "invalid value for 'enterpriseProjectId', the character length must be bigger than or equal to 1.";
            }
            if (!is_null($this->container['elasticServiceBandwidthType']) && ($this->container['elasticServiceBandwidthType'] > 3)) {
                $invalidProperties[] = "invalid value for 'elasticServiceBandwidthType', must be smaller than or equal to 3.";
            }
            if (!is_null($this->container['elasticServiceBandwidthType']) && ($this->container['elasticServiceBandwidthType'] < 0)) {
                $invalidProperties[] = "invalid value for 'elasticServiceBandwidthType', must be bigger than or equal to 0.";
            }
            if (!is_null($this->container['elasticServiceBandwidth']) && ($this->container['elasticServiceBandwidth'] > 10000)) {
                $invalidProperties[] = "invalid value for 'elasticServiceBandwidth', must be smaller than or equal to 10000.";
            }
            if (!is_null($this->container['elasticServiceBandwidth']) && ($this->container['elasticServiceBandwidth'] < 100)) {
                $invalidProperties[] = "invalid value for 'elasticServiceBandwidth', must be bigger than or equal to 100.";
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
    * Gets ipType
    *  ip类型：0-IPV4,1-IPV6。当resource_region为asia_pacific时，ip_type仅支持0-IPV4。
    *
    * @return int
    */
    public function getIpType()
    {
        return $this->container['ipType'];
    }

    /**
    * Sets ipType
    *
    * @param int $ipType ip类型：0-IPV4,1-IPV6。当resource_region为asia_pacific时，ip_type仅支持0-IPV4。
    *
    * @return $this
    */
    public function setIpType($ipType)
    {
        $this->container['ipType'] = $ipType;
        return $this;
    }

    /**
    * Gets resourceRegion
    *  资源区域：north_china-华北、east_china-华东、asia_pacific-亚太。
    *
    * @return string
    */
    public function getResourceRegion()
    {
        return $this->container['resourceRegion'];
    }

    /**
    * Sets resourceRegion
    *
    * @param string $resourceRegion 资源区域：north_china-华北、east_china-华东、asia_pacific-亚太。
    *
    * @return $this
    */
    public function setResourceRegion($resourceRegion)
    {
        $this->container['resourceRegion'] = $resourceRegion;
        return $this;
    }

    /**
    * Gets basicBandwidth
    *  保底带宽。当resource_region为north_china、east_china时，basic_bandwidth不可为空；当resource_region为asia_pacific时，basic_bandwidth必须为空。
    *
    * @return int|null
    */
    public function getBasicBandwidth()
    {
        return $this->container['basicBandwidth'];
    }

    /**
    * Sets basicBandwidth
    *
    * @param int|null $basicBandwidth 保底带宽。当resource_region为north_china、east_china时，basic_bandwidth不可为空；当resource_region为asia_pacific时，basic_bandwidth必须为空。
    *
    * @return $this
    */
    public function setBasicBandwidth($basicBandwidth)
    {
        $this->container['basicBandwidth'] = $basicBandwidth;
        return $this;
    }

    /**
    * Gets elasticBandwidth
    *  弹性带宽。当resource_region为north_china、east_china时，elastic_bandwidth不可为空；当resource_region为asia_pacific时，elastic_bandwidth必须为空。
    *
    * @return int|null
    */
    public function getElasticBandwidth()
    {
        return $this->container['elasticBandwidth'];
    }

    /**
    * Sets elasticBandwidth
    *
    * @param int|null $elasticBandwidth 弹性带宽。当resource_region为north_china、east_china时，elastic_bandwidth不可为空；当resource_region为asia_pacific时，elastic_bandwidth必须为空。
    *
    * @return $this
    */
    public function setElasticBandwidth($elasticBandwidth)
    {
        $this->container['elasticBandwidth'] = $elasticBandwidth;
        return $this;
    }

    /**
    * Gets protectionPackage
    *  防护套餐：basic-保险防护，unlimited-无限防护。当resource_region为asia_pacific时，protection_package不可为空，当resource_region不为asia_pacific时，protection_package必须为空。
    *
    * @return string|null
    */
    public function getProtectionPackage()
    {
        return $this->container['protectionPackage'];
    }

    /**
    * Sets protectionPackage
    *
    * @param string|null $protectionPackage 防护套餐：basic-保险防护，unlimited-无限防护。当resource_region为asia_pacific时，protection_package不可为空，当resource_region不为asia_pacific时，protection_package必须为空。
    *
    * @return $this
    */
    public function setProtectionPackage($protectionPackage)
    {
        $this->container['protectionPackage'] = $protectionPackage;
        return $this;
    }

    /**
    * Gets instanceAccessType
    *  实例接入类型：0-网站类，1-IP接入。
    *
    * @return string
    */
    public function getInstanceAccessType()
    {
        return $this->container['instanceAccessType'];
    }

    /**
    * Sets instanceAccessType
    *
    * @param string $instanceAccessType 实例接入类型：0-网站类，1-IP接入。
    *
    * @return $this
    */
    public function setInstanceAccessType($instanceAccessType)
    {
        $this->container['instanceAccessType'] = $instanceAccessType;
        return $this;
    }

    /**
    * Gets protectedDomain
    *  防护域名数，步长为5。当instance_access_type为1-IP接入时，protected_domain必须为空，当instance_access_type为0-网站类时，protected_domain不可为空；当resource_region为north_china、east_china时，protected_domain取值范围[50,500]，当resource_region为asia_pacific时，protected_domain取值范围[10,200]。
    *
    * @return int|null
    */
    public function getProtectedDomain()
    {
        return $this->container['protectedDomain'];
    }

    /**
    * Sets protectedDomain
    *
    * @param int|null $protectedDomain 防护域名数，步长为5。当instance_access_type为1-IP接入时，protected_domain必须为空，当instance_access_type为0-网站类时，protected_domain不可为空；当resource_region为north_china、east_china时，protected_domain取值范围[50,500]，当resource_region为asia_pacific时，protected_domain取值范围[10,200]。
    *
    * @return $this
    */
    public function setProtectedDomain($protectedDomain)
    {
        $this->container['protectedDomain'] = $protectedDomain;
        return $this;
    }

    /**
    * Gets forwardingRule
    *  转发规则数，步长为5。当instance_access_type为1-IP接入时，forwarding_rule不可为空，当instance_access_type为0-网站类时，forwarding_rule必须为空；当resource_region为north_china、east_china时，forwarding_rule取值范围[50,500]，当resource_region为asia_pacific时，forwarding_rule取值范围[5,200]。
    *
    * @return int|null
    */
    public function getForwardingRule()
    {
        return $this->container['forwardingRule'];
    }

    /**
    * Sets forwardingRule
    *
    * @param int|null $forwardingRule 转发规则数，步长为5。当instance_access_type为1-IP接入时，forwarding_rule不可为空，当instance_access_type为0-网站类时，forwarding_rule必须为空；当resource_region为north_china、east_china时，forwarding_rule取值范围[50,500]，当resource_region为asia_pacific时，forwarding_rule取值范围[5,200]。
    *
    * @return $this
    */
    public function setForwardingRule($forwardingRule)
    {
        $this->container['forwardingRule'] = $forwardingRule;
        return $this;
    }

    /**
    * Gets basicQps
    *  业务qps。当instance_access_type为1-IP接入时，basic_qps必须为空，当instance_access_type为0-网站类时，basic_qps不可为空；当resource_region为north_china、east_china时，basic_qps取值范围[3000,100000]，当resource_region为asia_pacific时，basic_qps取值范围[1000,100000]。
    *
    * @return int|null
    */
    public function getBasicQps()
    {
        return $this->container['basicQps'];
    }

    /**
    * Sets basicQps
    *
    * @param int|null $basicQps 业务qps。当instance_access_type为1-IP接入时，basic_qps必须为空，当instance_access_type为0-网站类时，basic_qps不可为空；当resource_region为north_china、east_china时，basic_qps取值范围[3000,100000]，当resource_region为asia_pacific时，basic_qps取值范围[1000,100000]。
    *
    * @return $this
    */
    public function setBasicQps($basicQps)
    {
        $this->container['basicQps'] = $basicQps;
        return $this;
    }

    /**
    * Gets duration
    *  订购时长, 月：1,2,3,4,5,6,7,8,9个月，年：1年。
    *
    * @return int
    */
    public function getDuration()
    {
        return $this->container['duration'];
    }

    /**
    * Sets duration
    *
    * @param int $duration 订购时长, 月：1,2,3,4,5,6,7,8,9个月，年：1年。
    *
    * @return $this
    */
    public function setDuration($duration)
    {
        $this->container['duration'] = $duration;
        return $this;
    }

    /**
    * Gets amount
    *  购买数量。
    *
    * @return int
    */
    public function getAmount()
    {
        return $this->container['amount'];
    }

    /**
    * Sets amount
    *
    * @param int $amount 购买数量。
    *
    * @return $this
    */
    public function setAmount($amount)
    {
        $this->container['amount'] = $amount;
        return $this;
    }

    /**
    * Gets instanceName
    *  实例名称。一次创建多个实例时，系统会自动在实例名后增加后缀，例如：CAD-0001。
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
    * @param string $instanceName 实例名称。一次创建多个实例时，系统会自动在实例名后增加后缀，例如：CAD-0001。
    *
    * @return $this
    */
    public function setInstanceName($instanceName)
    {
        $this->container['instanceName'] = $instanceName;
        return $this;
    }

    /**
    * Gets serviceBandwidth
    *  业务带宽。
    *
    * @return int
    */
    public function getServiceBandwidth()
    {
        return $this->container['serviceBandwidth'];
    }

    /**
    * Sets serviceBandwidth
    *
    * @param int $serviceBandwidth 业务带宽。
    *
    * @return $this
    */
    public function setServiceBandwidth($serviceBandwidth)
    {
        $this->container['serviceBandwidth'] = $serviceBandwidth;
        return $this;
    }

    /**
    * Gets periodType
    *  订购周期类型：2：月；3：年。
    *
    * @return int
    */
    public function getPeriodType()
    {
        return $this->container['periodType'];
    }

    /**
    * Sets periodType
    *
    * @param int $periodType 订购周期类型：2：月；3：年。
    *
    * @return $this
    */
    public function setPeriodType($periodType)
    {
        $this->container['periodType'] = $periodType;
        return $this;
    }

    /**
    * Gets enterpriseProjectId
    *  企业项目id。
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
    * @param string|null $enterpriseProjectId 企业项目id。
    *
    * @return $this
    */
    public function setEnterpriseProjectId($enterpriseProjectId)
    {
        $this->container['enterpriseProjectId'] = $enterpriseProjectId;
        return $this;
    }

    /**
    * Gets elasticServiceBandwidthType
    *  弹性业务带宽类型, 置空表示不开启，2-日95，3-月95。当resource_region为north_china、east_china时，仅支持月95。
    *
    * @return int|null
    */
    public function getElasticServiceBandwidthType()
    {
        return $this->container['elasticServiceBandwidthType'];
    }

    /**
    * Sets elasticServiceBandwidthType
    *
    * @param int|null $elasticServiceBandwidthType 弹性业务带宽类型, 置空表示不开启，2-日95，3-月95。当resource_region为north_china、east_china时，仅支持月95。
    *
    * @return $this
    */
    public function setElasticServiceBandwidthType($elasticServiceBandwidthType)
    {
        $this->container['elasticServiceBandwidthType'] = $elasticServiceBandwidthType;
        return $this;
    }

    /**
    * Gets elasticServiceBandwidth
    *  弹性业务带宽增加值
    *
    * @return int|null
    */
    public function getElasticServiceBandwidth()
    {
        return $this->container['elasticServiceBandwidth'];
    }

    /**
    * Sets elasticServiceBandwidth
    *
    * @param int|null $elasticServiceBandwidth 弹性业务带宽增加值
    *
    * @return $this
    */
    public function setElasticServiceBandwidth($elasticServiceBandwidth)
    {
        $this->container['elasticServiceBandwidth'] = $elasticServiceBandwidth;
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

