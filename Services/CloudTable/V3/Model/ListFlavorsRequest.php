<?php

namespace HuaweiCloud\SDK\CloudTable\V3\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class ListFlavorsRequest implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'ListFlavorsRequest';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * projectId  **参数解释**：项目编号。获取方法，请参见[获取项目ID](https://support.huaweicloud.com/api-cloudtable/cloudtable_api_0013.html)。 **约束限制**：不涉及 **取值范围**：只能由英文字母和数字组成，且长度为1-64个字符。 **默认取值**：不涉及
    * xLanguage  **参数解释**：语言类型。 **约束限制**：不涉及 **取值范围**： - zh-cn：中文 - en-us：英文  **默认取值**：en-us。
    * contentType  **参数解释**：请求内容类型。 **约束限制**：不涉及 **取值范围**：application/json。 **默认取值**：不涉及
    * datastoreType  **参数解释**：引擎类型。 **约束限制**：不涉及 **取值范围**： - hbase：HBase引擎 - doris：Doris引擎 - starrocks：StarRocks引擎 - clickhouse：ClickHouse引擎  **默认取值**：不涉及
    * datastoreVersion  **参数解释**：引擎版本号。 **约束限制**：不涉及 **取值范围**：不涉及 **默认取值**：不涉及
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'projectId' => 'string',
            'xLanguage' => 'string',
            'contentType' => 'string',
            'datastoreType' => 'string',
            'datastoreVersion' => 'string'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * projectId  **参数解释**：项目编号。获取方法，请参见[获取项目ID](https://support.huaweicloud.com/api-cloudtable/cloudtable_api_0013.html)。 **约束限制**：不涉及 **取值范围**：只能由英文字母和数字组成，且长度为1-64个字符。 **默认取值**：不涉及
    * xLanguage  **参数解释**：语言类型。 **约束限制**：不涉及 **取值范围**： - zh-cn：中文 - en-us：英文  **默认取值**：en-us。
    * contentType  **参数解释**：请求内容类型。 **约束限制**：不涉及 **取值范围**：application/json。 **默认取值**：不涉及
    * datastoreType  **参数解释**：引擎类型。 **约束限制**：不涉及 **取值范围**： - hbase：HBase引擎 - doris：Doris引擎 - starrocks：StarRocks引擎 - clickhouse：ClickHouse引擎  **默认取值**：不涉及
    * datastoreVersion  **参数解释**：引擎版本号。 **约束限制**：不涉及 **取值范围**：不涉及 **默认取值**：不涉及
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'projectId' => null,
        'xLanguage' => null,
        'contentType' => null,
        'datastoreType' => null,
        'datastoreVersion' => null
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
    * projectId  **参数解释**：项目编号。获取方法，请参见[获取项目ID](https://support.huaweicloud.com/api-cloudtable/cloudtable_api_0013.html)。 **约束限制**：不涉及 **取值范围**：只能由英文字母和数字组成，且长度为1-64个字符。 **默认取值**：不涉及
    * xLanguage  **参数解释**：语言类型。 **约束限制**：不涉及 **取值范围**： - zh-cn：中文 - en-us：英文  **默认取值**：en-us。
    * contentType  **参数解释**：请求内容类型。 **约束限制**：不涉及 **取值范围**：application/json。 **默认取值**：不涉及
    * datastoreType  **参数解释**：引擎类型。 **约束限制**：不涉及 **取值范围**： - hbase：HBase引擎 - doris：Doris引擎 - starrocks：StarRocks引擎 - clickhouse：ClickHouse引擎  **默认取值**：不涉及
    * datastoreVersion  **参数解释**：引擎版本号。 **约束限制**：不涉及 **取值范围**：不涉及 **默认取值**：不涉及
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'projectId' => 'project_id',
            'xLanguage' => 'X-Language',
            'contentType' => 'Content-Type',
            'datastoreType' => 'datastore_type',
            'datastoreVersion' => 'datastore_version'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * projectId  **参数解释**：项目编号。获取方法，请参见[获取项目ID](https://support.huaweicloud.com/api-cloudtable/cloudtable_api_0013.html)。 **约束限制**：不涉及 **取值范围**：只能由英文字母和数字组成，且长度为1-64个字符。 **默认取值**：不涉及
    * xLanguage  **参数解释**：语言类型。 **约束限制**：不涉及 **取值范围**： - zh-cn：中文 - en-us：英文  **默认取值**：en-us。
    * contentType  **参数解释**：请求内容类型。 **约束限制**：不涉及 **取值范围**：application/json。 **默认取值**：不涉及
    * datastoreType  **参数解释**：引擎类型。 **约束限制**：不涉及 **取值范围**： - hbase：HBase引擎 - doris：Doris引擎 - starrocks：StarRocks引擎 - clickhouse：ClickHouse引擎  **默认取值**：不涉及
    * datastoreVersion  **参数解释**：引擎版本号。 **约束限制**：不涉及 **取值范围**：不涉及 **默认取值**：不涉及
    *
    * @var string[]
    */
    protected static $setters = [
            'projectId' => 'setProjectId',
            'xLanguage' => 'setXLanguage',
            'contentType' => 'setContentType',
            'datastoreType' => 'setDatastoreType',
            'datastoreVersion' => 'setDatastoreVersion'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * projectId  **参数解释**：项目编号。获取方法，请参见[获取项目ID](https://support.huaweicloud.com/api-cloudtable/cloudtable_api_0013.html)。 **约束限制**：不涉及 **取值范围**：只能由英文字母和数字组成，且长度为1-64个字符。 **默认取值**：不涉及
    * xLanguage  **参数解释**：语言类型。 **约束限制**：不涉及 **取值范围**： - zh-cn：中文 - en-us：英文  **默认取值**：en-us。
    * contentType  **参数解释**：请求内容类型。 **约束限制**：不涉及 **取值范围**：application/json。 **默认取值**：不涉及
    * datastoreType  **参数解释**：引擎类型。 **约束限制**：不涉及 **取值范围**： - hbase：HBase引擎 - doris：Doris引擎 - starrocks：StarRocks引擎 - clickhouse：ClickHouse引擎  **默认取值**：不涉及
    * datastoreVersion  **参数解释**：引擎版本号。 **约束限制**：不涉及 **取值范围**：不涉及 **默认取值**：不涉及
    *
    * @var string[]
    */
    protected static $getters = [
            'projectId' => 'getProjectId',
            'xLanguage' => 'getXLanguage',
            'contentType' => 'getContentType',
            'datastoreType' => 'getDatastoreType',
            'datastoreVersion' => 'getDatastoreVersion'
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
    const X_LANGUAGE_ZH_CN = 'zh-cn';
    const X_LANGUAGE_EN_US = 'en-us';
    const CONTENT_TYPE_APPLICATION_JSON = 'application/json';
    const DATASTORE_TYPE_HBASE = 'hbase';
    const DATASTORE_TYPE_DORIS = 'doris';
    const DATASTORE_TYPE_STARROCKS = 'starrocks';
    const DATASTORE_TYPE_CLICKHOUSE = 'clickhouse';
    

    /**
    * Gets allowable values of the enum
    *
    * @return string[]
    */
    public function getXLanguageAllowableValues()
    {
        return [
            self::X_LANGUAGE_ZH_CN,
            self::X_LANGUAGE_EN_US,
        ];
    }

    /**
    * Gets allowable values of the enum
    *
    * @return string[]
    */
    public function getContentTypeAllowableValues()
    {
        return [
            self::CONTENT_TYPE_APPLICATION_JSON,
        ];
    }

    /**
    * Gets allowable values of the enum
    *
    * @return string[]
    */
    public function getDatastoreTypeAllowableValues()
    {
        return [
            self::DATASTORE_TYPE_HBASE,
            self::DATASTORE_TYPE_DORIS,
            self::DATASTORE_TYPE_STARROCKS,
            self::DATASTORE_TYPE_CLICKHOUSE,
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
        $this->container['projectId'] = isset($data['projectId']) ? $data['projectId'] : null;
        $this->container['xLanguage'] = isset($data['xLanguage']) ? $data['xLanguage'] : null;
        $this->container['contentType'] = isset($data['contentType']) ? $data['contentType'] : null;
        $this->container['datastoreType'] = isset($data['datastoreType']) ? $data['datastoreType'] : null;
        $this->container['datastoreVersion'] = isset($data['datastoreVersion']) ? $data['datastoreVersion'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
        if ($this->container['projectId'] === null) {
            $invalidProperties[] = "'projectId' can't be null";
        }
            if ((mb_strlen($this->container['projectId']) > 255)) {
                $invalidProperties[] = "invalid value for 'projectId', the character length must be smaller than or equal to 255.";
            }
            if ((mb_strlen($this->container['projectId']) < 1)) {
                $invalidProperties[] = "invalid value for 'projectId', the character length must be bigger than or equal to 1.";
            }
            if (!preg_match("/^[a-zA-Z0-9_-]{1,255}$/", $this->container['projectId'])) {
                $invalidProperties[] = "invalid value for 'projectId', must be conform to the pattern /^[a-zA-Z0-9_-]{1,255}$/.";
            }
            $allowedValues = $this->getXLanguageAllowableValues();
                if (!is_null($this->container['xLanguage']) && !in_array($this->container['xLanguage'], $allowedValues, true)) {
                $invalidProperties[] = sprintf(
                "invalid value for 'xLanguage', must be one of '%s'",
                implode("', '", $allowedValues)
                );
            }

        if ($this->container['contentType'] === null) {
            $invalidProperties[] = "'contentType' can't be null";
        }
            $allowedValues = $this->getContentTypeAllowableValues();
                if (!is_null($this->container['contentType']) && !in_array($this->container['contentType'], $allowedValues, true)) {
                $invalidProperties[] = sprintf(
                "invalid value for 'contentType', must be one of '%s'",
                implode("', '", $allowedValues)
                );
            }

            $allowedValues = $this->getDatastoreTypeAllowableValues();
                if (!is_null($this->container['datastoreType']) && !in_array($this->container['datastoreType'], $allowedValues, true)) {
                $invalidProperties[] = sprintf(
                "invalid value for 'datastoreType', must be one of '%s'",
                implode("', '", $allowedValues)
                );
            }

            if (!is_null($this->container['datastoreVersion']) && (mb_strlen($this->container['datastoreVersion']) > 64)) {
                $invalidProperties[] = "invalid value for 'datastoreVersion', the character length must be smaller than or equal to 64.";
            }
            if (!is_null($this->container['datastoreVersion']) && (mb_strlen($this->container['datastoreVersion']) < 1)) {
                $invalidProperties[] = "invalid value for 'datastoreVersion', the character length must be bigger than or equal to 1.";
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
    * Gets projectId
    *  **参数解释**：项目编号。获取方法，请参见[获取项目ID](https://support.huaweicloud.com/api-cloudtable/cloudtable_api_0013.html)。 **约束限制**：不涉及 **取值范围**：只能由英文字母和数字组成，且长度为1-64个字符。 **默认取值**：不涉及
    *
    * @return string
    */
    public function getProjectId()
    {
        return $this->container['projectId'];
    }

    /**
    * Sets projectId
    *
    * @param string $projectId **参数解释**：项目编号。获取方法，请参见[获取项目ID](https://support.huaweicloud.com/api-cloudtable/cloudtable_api_0013.html)。 **约束限制**：不涉及 **取值范围**：只能由英文字母和数字组成，且长度为1-64个字符。 **默认取值**：不涉及
    *
    * @return $this
    */
    public function setProjectId($projectId)
    {
        $this->container['projectId'] = $projectId;
        return $this;
    }

    /**
    * Gets xLanguage
    *  **参数解释**：语言类型。 **约束限制**：不涉及 **取值范围**： - zh-cn：中文 - en-us：英文  **默认取值**：en-us。
    *
    * @return string|null
    */
    public function getXLanguage()
    {
        return $this->container['xLanguage'];
    }

    /**
    * Sets xLanguage
    *
    * @param string|null $xLanguage **参数解释**：语言类型。 **约束限制**：不涉及 **取值范围**： - zh-cn：中文 - en-us：英文  **默认取值**：en-us。
    *
    * @return $this
    */
    public function setXLanguage($xLanguage)
    {
        $this->container['xLanguage'] = $xLanguage;
        return $this;
    }

    /**
    * Gets contentType
    *  **参数解释**：请求内容类型。 **约束限制**：不涉及 **取值范围**：application/json。 **默认取值**：不涉及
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
    * @param string $contentType **参数解释**：请求内容类型。 **约束限制**：不涉及 **取值范围**：application/json。 **默认取值**：不涉及
    *
    * @return $this
    */
    public function setContentType($contentType)
    {
        $this->container['contentType'] = $contentType;
        return $this;
    }

    /**
    * Gets datastoreType
    *  **参数解释**：引擎类型。 **约束限制**：不涉及 **取值范围**： - hbase：HBase引擎 - doris：Doris引擎 - starrocks：StarRocks引擎 - clickhouse：ClickHouse引擎  **默认取值**：不涉及
    *
    * @return string|null
    */
    public function getDatastoreType()
    {
        return $this->container['datastoreType'];
    }

    /**
    * Sets datastoreType
    *
    * @param string|null $datastoreType **参数解释**：引擎类型。 **约束限制**：不涉及 **取值范围**： - hbase：HBase引擎 - doris：Doris引擎 - starrocks：StarRocks引擎 - clickhouse：ClickHouse引擎  **默认取值**：不涉及
    *
    * @return $this
    */
    public function setDatastoreType($datastoreType)
    {
        $this->container['datastoreType'] = $datastoreType;
        return $this;
    }

    /**
    * Gets datastoreVersion
    *  **参数解释**：引擎版本号。 **约束限制**：不涉及 **取值范围**：不涉及 **默认取值**：不涉及
    *
    * @return string|null
    */
    public function getDatastoreVersion()
    {
        return $this->container['datastoreVersion'];
    }

    /**
    * Sets datastoreVersion
    *
    * @param string|null $datastoreVersion **参数解释**：引擎版本号。 **约束限制**：不涉及 **取值范围**：不涉及 **默认取值**：不涉及
    *
    * @return $this
    */
    public function setDatastoreVersion($datastoreVersion)
    {
        $this->container['datastoreVersion'] = $datastoreVersion;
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

