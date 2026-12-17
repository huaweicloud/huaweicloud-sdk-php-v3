<?php

namespace HuaweiCloud\SDK\Ces\V2\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class ListTemplateResourceGroupRelationsRequest implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'ListTemplateResourceGroupRelationsRequest';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * templateId  **参数解释**： 告警模板ID，通过[[查询告警模板列表](https://support.huaweicloud.com/api-ces/ListAlarmTemplates.html)](tag:hc)[[查询告警模板列表](https://support.huaweicloud.com/intl/zh-cn/api-ces/ListAlarmTemplates.html)](tag:hk)[[查询告警模板列表](https://support.huaweicloud.com/eu/api-ces/ListAlarmTemplates.html)](tag:hws_eu)[[查询告警模板列表](ListAlarmTemplates.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)接口获取告警模板ID。  **约束限制**： 不涉及。 **取值范围**： 以at开头，后跟字母、数字，长度为2到64个字符。           **默认取值**： 不涉及。
    * offset  **参数解释**： 分页偏移量 **约束限制**： 不涉及 **取值范围**： 整数，0到10000。 **默认取值**： 0
    * limit  **参数解释**： 分页大小 **约束限制**： 不涉及 **取值范围**： 整数，1到100。 **默认取值**： 100
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'templateId' => 'string',
            'offset' => 'int',
            'limit' => 'int'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * templateId  **参数解释**： 告警模板ID，通过[[查询告警模板列表](https://support.huaweicloud.com/api-ces/ListAlarmTemplates.html)](tag:hc)[[查询告警模板列表](https://support.huaweicloud.com/intl/zh-cn/api-ces/ListAlarmTemplates.html)](tag:hk)[[查询告警模板列表](https://support.huaweicloud.com/eu/api-ces/ListAlarmTemplates.html)](tag:hws_eu)[[查询告警模板列表](ListAlarmTemplates.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)接口获取告警模板ID。  **约束限制**： 不涉及。 **取值范围**： 以at开头，后跟字母、数字，长度为2到64个字符。           **默认取值**： 不涉及。
    * offset  **参数解释**： 分页偏移量 **约束限制**： 不涉及 **取值范围**： 整数，0到10000。 **默认取值**： 0
    * limit  **参数解释**： 分页大小 **约束限制**： 不涉及 **取值范围**： 整数，1到100。 **默认取值**： 100
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'templateId' => null,
        'offset' => null,
        'limit' => null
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
    * templateId  **参数解释**： 告警模板ID，通过[[查询告警模板列表](https://support.huaweicloud.com/api-ces/ListAlarmTemplates.html)](tag:hc)[[查询告警模板列表](https://support.huaweicloud.com/intl/zh-cn/api-ces/ListAlarmTemplates.html)](tag:hk)[[查询告警模板列表](https://support.huaweicloud.com/eu/api-ces/ListAlarmTemplates.html)](tag:hws_eu)[[查询告警模板列表](ListAlarmTemplates.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)接口获取告警模板ID。  **约束限制**： 不涉及。 **取值范围**： 以at开头，后跟字母、数字，长度为2到64个字符。           **默认取值**： 不涉及。
    * offset  **参数解释**： 分页偏移量 **约束限制**： 不涉及 **取值范围**： 整数，0到10000。 **默认取值**： 0
    * limit  **参数解释**： 分页大小 **约束限制**： 不涉及 **取值范围**： 整数，1到100。 **默认取值**： 100
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'templateId' => 'template_id',
            'offset' => 'offset',
            'limit' => 'limit'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * templateId  **参数解释**： 告警模板ID，通过[[查询告警模板列表](https://support.huaweicloud.com/api-ces/ListAlarmTemplates.html)](tag:hc)[[查询告警模板列表](https://support.huaweicloud.com/intl/zh-cn/api-ces/ListAlarmTemplates.html)](tag:hk)[[查询告警模板列表](https://support.huaweicloud.com/eu/api-ces/ListAlarmTemplates.html)](tag:hws_eu)[[查询告警模板列表](ListAlarmTemplates.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)接口获取告警模板ID。  **约束限制**： 不涉及。 **取值范围**： 以at开头，后跟字母、数字，长度为2到64个字符。           **默认取值**： 不涉及。
    * offset  **参数解释**： 分页偏移量 **约束限制**： 不涉及 **取值范围**： 整数，0到10000。 **默认取值**： 0
    * limit  **参数解释**： 分页大小 **约束限制**： 不涉及 **取值范围**： 整数，1到100。 **默认取值**： 100
    *
    * @var string[]
    */
    protected static $setters = [
            'templateId' => 'setTemplateId',
            'offset' => 'setOffset',
            'limit' => 'setLimit'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * templateId  **参数解释**： 告警模板ID，通过[[查询告警模板列表](https://support.huaweicloud.com/api-ces/ListAlarmTemplates.html)](tag:hc)[[查询告警模板列表](https://support.huaweicloud.com/intl/zh-cn/api-ces/ListAlarmTemplates.html)](tag:hk)[[查询告警模板列表](https://support.huaweicloud.com/eu/api-ces/ListAlarmTemplates.html)](tag:hws_eu)[[查询告警模板列表](ListAlarmTemplates.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)接口获取告警模板ID。  **约束限制**： 不涉及。 **取值范围**： 以at开头，后跟字母、数字，长度为2到64个字符。           **默认取值**： 不涉及。
    * offset  **参数解释**： 分页偏移量 **约束限制**： 不涉及 **取值范围**： 整数，0到10000。 **默认取值**： 0
    * limit  **参数解释**： 分页大小 **约束限制**： 不涉及 **取值范围**： 整数，1到100。 **默认取值**： 100
    *
    * @var string[]
    */
    protected static $getters = [
            'templateId' => 'getTemplateId',
            'offset' => 'getOffset',
            'limit' => 'getLimit'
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
        $this->container['templateId'] = isset($data['templateId']) ? $data['templateId'] : null;
        $this->container['offset'] = isset($data['offset']) ? $data['offset'] : null;
        $this->container['limit'] = isset($data['limit']) ? $data['limit'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
        if ($this->container['templateId'] === null) {
            $invalidProperties[] = "'templateId' can't be null";
        }
            if ((mb_strlen($this->container['templateId']) > 64)) {
                $invalidProperties[] = "invalid value for 'templateId', the character length must be smaller than or equal to 64.";
            }
            if ((mb_strlen($this->container['templateId']) < 2)) {
                $invalidProperties[] = "invalid value for 'templateId', the character length must be bigger than or equal to 2.";
            }
            if (!preg_match("/^at([0-9A-Za-z])+$/", $this->container['templateId'])) {
                $invalidProperties[] = "invalid value for 'templateId', must be conform to the pattern /^at([0-9A-Za-z])+$/.";
            }
            if (!is_null($this->container['offset']) && ($this->container['offset'] > 10000)) {
                $invalidProperties[] = "invalid value for 'offset', must be smaller than or equal to 10000.";
            }
            if (!is_null($this->container['offset']) && ($this->container['offset'] < 0)) {
                $invalidProperties[] = "invalid value for 'offset', must be bigger than or equal to 0.";
            }
            if (!is_null($this->container['limit']) && ($this->container['limit'] > 100)) {
                $invalidProperties[] = "invalid value for 'limit', must be smaller than or equal to 100.";
            }
            if (!is_null($this->container['limit']) && ($this->container['limit'] < 1)) {
                $invalidProperties[] = "invalid value for 'limit', must be bigger than or equal to 1.";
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
    * Gets templateId
    *  **参数解释**： 告警模板ID，通过[[查询告警模板列表](https://support.huaweicloud.com/api-ces/ListAlarmTemplates.html)](tag:hc)[[查询告警模板列表](https://support.huaweicloud.com/intl/zh-cn/api-ces/ListAlarmTemplates.html)](tag:hk)[[查询告警模板列表](https://support.huaweicloud.com/eu/api-ces/ListAlarmTemplates.html)](tag:hws_eu)[[查询告警模板列表](ListAlarmTemplates.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)接口获取告警模板ID。  **约束限制**： 不涉及。 **取值范围**： 以at开头，后跟字母、数字，长度为2到64个字符。           **默认取值**： 不涉及。
    *
    * @return string
    */
    public function getTemplateId()
    {
        return $this->container['templateId'];
    }

    /**
    * Sets templateId
    *
    * @param string $templateId **参数解释**： 告警模板ID，通过[[查询告警模板列表](https://support.huaweicloud.com/api-ces/ListAlarmTemplates.html)](tag:hc)[[查询告警模板列表](https://support.huaweicloud.com/intl/zh-cn/api-ces/ListAlarmTemplates.html)](tag:hk)[[查询告警模板列表](https://support.huaweicloud.com/eu/api-ces/ListAlarmTemplates.html)](tag:hws_eu)[[查询告警模板列表](ListAlarmTemplates.xml)](tag:ax,cmcc,ctc,dt,dt_test,hcso_dt,fcs,fcs_vm,mix,g42,hk_g42,hk_sbc,hk_tm,hk_vdf,hws_ocb,ocb,sbc,srg)接口获取告警模板ID。  **约束限制**： 不涉及。 **取值范围**： 以at开头，后跟字母、数字，长度为2到64个字符。           **默认取值**： 不涉及。
    *
    * @return $this
    */
    public function setTemplateId($templateId)
    {
        $this->container['templateId'] = $templateId;
        return $this;
    }

    /**
    * Gets offset
    *  **参数解释**： 分页偏移量 **约束限制**： 不涉及 **取值范围**： 整数，0到10000。 **默认取值**： 0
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
    * @param int|null $offset **参数解释**： 分页偏移量 **约束限制**： 不涉及 **取值范围**： 整数，0到10000。 **默认取值**： 0
    *
    * @return $this
    */
    public function setOffset($offset)
    {
        $this->container['offset'] = $offset;
        return $this;
    }

    /**
    * Gets limit
    *  **参数解释**： 分页大小 **约束限制**： 不涉及 **取值范围**： 整数，1到100。 **默认取值**： 100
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
    * @param int|null $limit **参数解释**： 分页大小 **约束限制**： 不涉及 **取值范围**： 整数，1到100。 **默认取值**： 100
    *
    * @return $this
    */
    public function setLimit($limit)
    {
        $this->container['limit'] = $limit;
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

