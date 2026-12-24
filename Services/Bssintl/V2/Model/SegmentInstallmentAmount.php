<?php

namespace HuaweiCloud\SDK\Bssintl\V2\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class SegmentInstallmentAmount implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'SegmentInstallmentAmount';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * installmentOfficialWebsiteAmount  分期金额的官网价
    * installmentOfficialDiscountAmount  分期金额的折扣价
    * installmentAmount  分期金额的成交价，分期金额的成交价=分期金额的官网价-分期金额的折扣价。
    * startPeriod  分段起始周期
    * endPeriod  分段结束周期
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'installmentOfficialWebsiteAmount' => 'string',
            'installmentOfficialDiscountAmount' => 'string',
            'installmentAmount' => 'string',
            'startPeriod' => 'int',
            'endPeriod' => 'int'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * installmentOfficialWebsiteAmount  分期金额的官网价
    * installmentOfficialDiscountAmount  分期金额的折扣价
    * installmentAmount  分期金额的成交价，分期金额的成交价=分期金额的官网价-分期金额的折扣价。
    * startPeriod  分段起始周期
    * endPeriod  分段结束周期
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'installmentOfficialWebsiteAmount' => null,
        'installmentOfficialDiscountAmount' => null,
        'installmentAmount' => null,
        'startPeriod' => 'int32',
        'endPeriod' => 'int32'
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
    * installmentOfficialWebsiteAmount  分期金额的官网价
    * installmentOfficialDiscountAmount  分期金额的折扣价
    * installmentAmount  分期金额的成交价，分期金额的成交价=分期金额的官网价-分期金额的折扣价。
    * startPeriod  分段起始周期
    * endPeriod  分段结束周期
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'installmentOfficialWebsiteAmount' => 'installment_official_website_amount',
            'installmentOfficialDiscountAmount' => 'installment_official_discount_amount',
            'installmentAmount' => 'installment_amount',
            'startPeriod' => 'start_period',
            'endPeriod' => 'end_period'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * installmentOfficialWebsiteAmount  分期金额的官网价
    * installmentOfficialDiscountAmount  分期金额的折扣价
    * installmentAmount  分期金额的成交价，分期金额的成交价=分期金额的官网价-分期金额的折扣价。
    * startPeriod  分段起始周期
    * endPeriod  分段结束周期
    *
    * @var string[]
    */
    protected static $setters = [
            'installmentOfficialWebsiteAmount' => 'setInstallmentOfficialWebsiteAmount',
            'installmentOfficialDiscountAmount' => 'setInstallmentOfficialDiscountAmount',
            'installmentAmount' => 'setInstallmentAmount',
            'startPeriod' => 'setStartPeriod',
            'endPeriod' => 'setEndPeriod'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * installmentOfficialWebsiteAmount  分期金额的官网价
    * installmentOfficialDiscountAmount  分期金额的折扣价
    * installmentAmount  分期金额的成交价，分期金额的成交价=分期金额的官网价-分期金额的折扣价。
    * startPeriod  分段起始周期
    * endPeriod  分段结束周期
    *
    * @var string[]
    */
    protected static $getters = [
            'installmentOfficialWebsiteAmount' => 'getInstallmentOfficialWebsiteAmount',
            'installmentOfficialDiscountAmount' => 'getInstallmentOfficialDiscountAmount',
            'installmentAmount' => 'getInstallmentAmount',
            'startPeriod' => 'getStartPeriod',
            'endPeriod' => 'getEndPeriod'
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
        $this->container['installmentOfficialWebsiteAmount'] = isset($data['installmentOfficialWebsiteAmount']) ? $data['installmentOfficialWebsiteAmount'] : null;
        $this->container['installmentOfficialDiscountAmount'] = isset($data['installmentOfficialDiscountAmount']) ? $data['installmentOfficialDiscountAmount'] : null;
        $this->container['installmentAmount'] = isset($data['installmentAmount']) ? $data['installmentAmount'] : null;
        $this->container['startPeriod'] = isset($data['startPeriod']) ? $data['startPeriod'] : null;
        $this->container['endPeriod'] = isset($data['endPeriod']) ? $data['endPeriod'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
            if (!is_null($this->container['installmentOfficialWebsiteAmount']) && (mb_strlen($this->container['installmentOfficialWebsiteAmount']) > 64)) {
                $invalidProperties[] = "invalid value for 'installmentOfficialWebsiteAmount', the character length must be smaller than or equal to 64.";
            }
            if (!is_null($this->container['installmentOfficialWebsiteAmount']) && (mb_strlen($this->container['installmentOfficialWebsiteAmount']) < 0)) {
                $invalidProperties[] = "invalid value for 'installmentOfficialWebsiteAmount', the character length must be bigger than or equal to 0.";
            }
            if (!is_null($this->container['installmentOfficialDiscountAmount']) && (mb_strlen($this->container['installmentOfficialDiscountAmount']) > 64)) {
                $invalidProperties[] = "invalid value for 'installmentOfficialDiscountAmount', the character length must be smaller than or equal to 64.";
            }
            if (!is_null($this->container['installmentOfficialDiscountAmount']) && (mb_strlen($this->container['installmentOfficialDiscountAmount']) < 0)) {
                $invalidProperties[] = "invalid value for 'installmentOfficialDiscountAmount', the character length must be bigger than or equal to 0.";
            }
            if (!is_null($this->container['installmentAmount']) && (mb_strlen($this->container['installmentAmount']) > 64)) {
                $invalidProperties[] = "invalid value for 'installmentAmount', the character length must be smaller than or equal to 64.";
            }
            if (!is_null($this->container['installmentAmount']) && (mb_strlen($this->container['installmentAmount']) < 0)) {
                $invalidProperties[] = "invalid value for 'installmentAmount', the character length must be bigger than or equal to 0.";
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
    * Gets installmentOfficialWebsiteAmount
    *  分期金额的官网价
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
    * @param string|null $installmentOfficialWebsiteAmount 分期金额的官网价
    *
    * @return $this
    */
    public function setInstallmentOfficialWebsiteAmount($installmentOfficialWebsiteAmount)
    {
        $this->container['installmentOfficialWebsiteAmount'] = $installmentOfficialWebsiteAmount;
        return $this;
    }

    /**
    * Gets installmentOfficialDiscountAmount
    *  分期金额的折扣价
    *
    * @return string|null
    */
    public function getInstallmentOfficialDiscountAmount()
    {
        return $this->container['installmentOfficialDiscountAmount'];
    }

    /**
    * Sets installmentOfficialDiscountAmount
    *
    * @param string|null $installmentOfficialDiscountAmount 分期金额的折扣价
    *
    * @return $this
    */
    public function setInstallmentOfficialDiscountAmount($installmentOfficialDiscountAmount)
    {
        $this->container['installmentOfficialDiscountAmount'] = $installmentOfficialDiscountAmount;
        return $this;
    }

    /**
    * Gets installmentAmount
    *  分期金额的成交价，分期金额的成交价=分期金额的官网价-分期金额的折扣价。
    *
    * @return string|null
    */
    public function getInstallmentAmount()
    {
        return $this->container['installmentAmount'];
    }

    /**
    * Sets installmentAmount
    *
    * @param string|null $installmentAmount 分期金额的成交价，分期金额的成交价=分期金额的官网价-分期金额的折扣价。
    *
    * @return $this
    */
    public function setInstallmentAmount($installmentAmount)
    {
        $this->container['installmentAmount'] = $installmentAmount;
        return $this;
    }

    /**
    * Gets startPeriod
    *  分段起始周期
    *
    * @return int|null
    */
    public function getStartPeriod()
    {
        return $this->container['startPeriod'];
    }

    /**
    * Sets startPeriod
    *
    * @param int|null $startPeriod 分段起始周期
    *
    * @return $this
    */
    public function setStartPeriod($startPeriod)
    {
        $this->container['startPeriod'] = $startPeriod;
        return $this;
    }

    /**
    * Gets endPeriod
    *  分段结束周期
    *
    * @return int|null
    */
    public function getEndPeriod()
    {
        return $this->container['endPeriod'];
    }

    /**
    * Sets endPeriod
    *
    * @param int|null $endPeriod 分段结束周期
    *
    * @return $this
    */
    public function setEndPeriod($endPeriod)
    {
        $this->container['endPeriod'] = $endPeriod;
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

