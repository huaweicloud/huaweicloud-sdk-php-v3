<?php

namespace HuaweiCloud\SDK\Ces\V2\Model;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

        class RuleTypeResp
{
    /**
     * Possible values of this enum
     */
    const METRIC = 'metric';
    const EVENT = 'event';
    const AVAILABILITY = 'availability';
    const WAN = 'wan';
    const WEBSITE = 'website';
    
    /**
     * Gets allowable values of the enum
     * @return string[]
     */
    public static function getAllowableEnumValues()
    {
        return [
            self::METRIC,
            self::EVENT,
            self::AVAILABILITY,
            self::WAN,
            self::WEBSITE,
        ];
    }
}

