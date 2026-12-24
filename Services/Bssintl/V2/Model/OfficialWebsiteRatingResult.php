<?php

namespace HuaweiCloud\SDK\Bssintl\V2\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class OfficialWebsiteRatingResult implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'OfficialWebsiteRatingResult';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * officialWebsiteAmount  包年/包月产品的官网价。
    * installmentOfficialWebsiteAmount  固定分期价格场景下，分期金额的官网价。
    * installmentPeriodType  分期付款的周期类型。 2：月
    * measureId  价格度量单位标识。 1：美元
    * productRatingResults  产品询价结果，具体参见PeriodProductOfficialRatingResult。
    * segmentInstallmentOfficialWebsiteAmounts  不固定分期价格场景下，分期金额官网价信息，具体参见表SegmentInstallmentOfficialWebsiteAmount。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'officialWebsiteAmount' => 'float',
            'installmentOfficialWebsiteAmount' => 'string',
            'installmentPeriodType' => 'int',
            'measureId' => 'int',
            'productRatingResults' => '\HuaweiCloud\SDK\Bssintl\V2\Model\PeriodProductOfficialRatingResult[]',
            'segmentInstallmentOfficialWebsiteAmounts' => '\HuaweiCloud\SDK\Bssintl\V2\Model\SegmentInstallmentOfficialWebsiteAmount[]'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * officialWebsiteAmount  包年/包月产品的官网价。
    * installmentOfficialWebsiteAmount  固定分期价格场景下，分期金额的官网价。
    * installmentPeriodType  分期付款的周期类型。 2：月
    * measureId  价格度量单位标识。 1：美元
    * productRatingResults  产品询价结果，具体参见PeriodProductOfficialRatingResult。
    * segmentInstallmentOfficialWebsiteAmounts  不固定分期价格场景下，分期金额官网价信息，具体参见表SegmentInstallmentOfficialWebsiteAmount。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'officialWebsiteAmount' => 'bigdecimal',
        'installmentOfficialWebsiteAmount' => null,
        'installmentPeriodType' => 'int32',
        'measureId' => 'int32',
        'productRatingResults' => null,
        'segmentInstallmentOfficialWebsiteAmounts' => null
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
    * officialWebsiteAmount  包年/包月产品的官网价。
    * installmentOfficialWebsiteAmount  固定分期价格场景下，分期金额的官网价。
    * installmentPeriodType  分期付款的周期类型。 2：月
    * measureId  价格度量单位标识。 1：美元
    * productRatingResults  产品询价结果，具体参见PeriodProductOfficialRatingResult。
    * segmentInstallmentOfficialWebsiteAmounts  不固定分期价格场景下，分期金额官网价信息，具体参见表SegmentInstallmentOfficialWebsiteAmount。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'officialWebsiteAmount' => 'official_website_amount',
            'installmentOfficialWebsiteAmount' => 'installment_official_website_amount',
            'installmentPeriodType' => 'installment_period_type',
            'measureId' => 'measure_id',
            'productRatingResults' => 'product_rating_results',
            'segmentInstallmentOfficialWebsiteAmounts' => 'segment_installment_official_website_amounts'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * officialWebsiteAmount  包年/包月产品的官网价。
    * installmentOfficialWebsiteAmount  固定分期价格场景下，分期金额的官网价。
    * installmentPeriodType  分期付款的周期类型。 2：月
    * measureId  价格度量单位标识。 1：美元
    * productRatingResults  产品询价结果，具体参见PeriodProductOfficialRatingResult。
    * segmentInstallmentOfficialWebsiteAmounts  不固定分期价格场景下，分期金额官网价信息，具体参见表SegmentInstallmentOfficialWebsiteAmount。
    *
    * @var string[]
    */
    protected static $setters = [
            'officialWebsiteAmount' => 'setOfficialWebsiteAmount',
            'installmentOfficialWebsiteAmount' => 'setInstallmentOfficialWebsiteAmount',
            'installmentPeriodType' => 'setInstallmentPeriodType',
            'measureId' => 'setMeasureId',
            'productRatingResults' => 'setProductRatingResults',
            'segmentInstallmentOfficialWebsiteAmounts' => 'setSegmentInstallmentOfficialWebsiteAmounts'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * officialWebsiteAmount  包年/包月产品的官网价。
    * installmentOfficialWebsiteAmount  固定分期价格场景下，分期金额的官网价。
    * installmentPeriodType  分期付款的周期类型。 2：月
    * measureId  价格度量单位标识。 1：美元
    * productRatingResults  产品询价结果，具体参见PeriodProductOfficialRatingResult。
    * segmentInstallmentOfficialWebsiteAmounts  不固定分期价格场景下，分期金额官网价信息，具体参见表SegmentInstallmentOfficialWebsiteAmount。
    *
    * @var string[]
    */
    protected static $getters = [
            'officialWebsiteAmount' => 'getOfficialWebsiteAmount',
            'installmentOfficialWebsiteAmount' => 'getInstallmentOfficialWebsiteAmount',
            'installmentPeriodType' => 'getInstallmentPeriodType',
            'measureId' => 'getMeasureId',
            'productRatingResults' => 'getProductRatingResults',
            'segmentInstallmentOfficialWebsiteAmounts' => 'getSegmentInstallmentOfficialWebsiteAmounts'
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
        $this->container['officialWebsiteAmount'] = isset($data['officialWebsiteAmount']) ? $data['officialWebsiteAmount'] : null;
        $this->container['installmentOfficialWebsiteAmount'] = isset($data['installmentOfficialWebsiteAmount']) ? $data['installmentOfficialWebsiteAmount'] : null;
        $this->container['installmentPeriodType'] = isset($data['installmentPeriodType']) ? $data['installmentPeriodType'] : null;
        $this->container['measureId'] = isset($data['measureId']) ? $data['measureId'] : null;
        $this->container['productRatingResults'] = isset($data['productRatingResults']) ? $data['productRatingResults'] : null;
        $this->container['segmentInstallmentOfficialWebsiteAmounts'] = isset($data['segmentInstallmentOfficialWebsiteAmounts']) ? $data['segmentInstallmentOfficialWebsiteAmounts'] : null;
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
    * Gets officialWebsiteAmount
    *  包年/包月产品的官网价。
    *
    * @return float|null
    */
    public function getOfficialWebsiteAmount()
    {
        return $this->container['officialWebsiteAmount'];
    }

    /**
    * Sets officialWebsiteAmount
    *
    * @param float|null $officialWebsiteAmount 包年/包月产品的官网价。
    *
    * @return $this
    */
    public function setOfficialWebsiteAmount($officialWebsiteAmount)
    {
        $this->container['officialWebsiteAmount'] = $officialWebsiteAmount;
        return $this;
    }

    /**
    * Gets installmentOfficialWebsiteAmount
    *  固定分期价格场景下，分期金额的官网价。
    *
    * @return string|null
    */
    public function getInstallmentOfficialWebsiteAmount()
    {
        return $this->container['installmentOfficialWebsiteAmount'];
    }

    /**
    * Sets installmentOfficialWebsiteAmount
    *
    * @param string|null $installmentOfficialWebsiteAmount 固定分期价格场景下，分期金额的官网价。
    *
    * @return $this
    */
    public function setInstallmentOfficialWebsiteAmount($installmentOfficialWebsiteAmount)
    {
        $this->container['installmentOfficialWebsiteAmount'] = $installmentOfficialWebsiteAmount;
        return $this;
    }

    /**
    * Gets installmentPeriodType
    *  分期付款的周期类型。 2：月
    *
    * @return int|null
    */
    public function getInstallmentPeriodType()
    {
        return $this->container['installmentPeriodType'];
    }

    /**
    * Sets installmentPeriodType
    *
    * @param int|null $installmentPeriodType 分期付款的周期类型。 2：月
    *
    * @return $this
    */
    public function setInstallmentPeriodType($installmentPeriodType)
    {
        $this->container['installmentPeriodType'] = $installmentPeriodType;
        return $this;
    }

    /**
    * Gets measureId
    *  价格度量单位标识。 1：美元
    *
    * @return int|null
    */
    public function getMeasureId()
    {
        return $this->container['measureId'];
    }

    /**
    * Sets measureId
    *
    * @param int|null $measureId 价格度量单位标识。 1：美元
    *
    * @return $this
    */
    public function setMeasureId($measureId)
    {
        $this->container['measureId'] = $measureId;
        return $this;
    }

    /**
    * Gets productRatingResults
    *  产品询价结果，具体参见PeriodProductOfficialRatingResult。
    *
    * @return \HuaweiCloud\SDK\Bssintl\V2\Model\PeriodProductOfficialRatingResult[]|null
    */
    public function getProductRatingResults()
    {
        return $this->container['productRatingResults'];
    }

    /**
    * Sets productRatingResults
    *
    * @param \HuaweiCloud\SDK\Bssintl\V2\Model\PeriodProductOfficialRatingResult[]|null $productRatingResults 产品询价结果，具体参见PeriodProductOfficialRatingResult。
    *
    * @return $this
    */
    public function setProductRatingResults($productRatingResults)
    {
        $this->container['productRatingResults'] = $productRatingResults;
        return $this;
    }

    /**
    * Gets segmentInstallmentOfficialWebsiteAmounts
    *  不固定分期价格场景下，分期金额官网价信息，具体参见表SegmentInstallmentOfficialWebsiteAmount。
    *
    * @return \HuaweiCloud\SDK\Bssintl\V2\Model\SegmentInstallmentOfficialWebsiteAmount[]|null
    */
    public function getSegmentInstallmentOfficialWebsiteAmounts()
    {
        return $this->container['segmentInstallmentOfficialWebsiteAmounts'];
    }

    /**
    * Sets segmentInstallmentOfficialWebsiteAmounts
    *
    * @param \HuaweiCloud\SDK\Bssintl\V2\Model\SegmentInstallmentOfficialWebsiteAmount[]|null $segmentInstallmentOfficialWebsiteAmounts 不固定分期价格场景下，分期金额官网价信息，具体参见表SegmentInstallmentOfficialWebsiteAmount。
    *
    * @return $this
    */
    public function setSegmentInstallmentOfficialWebsiteAmounts($segmentInstallmentOfficialWebsiteAmounts)
    {
        $this->container['segmentInstallmentOfficialWebsiteAmounts'] = $segmentInstallmentOfficialWebsiteAmounts;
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

