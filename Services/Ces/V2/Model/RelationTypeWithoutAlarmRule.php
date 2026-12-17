<?php

namespace HuaweiCloud\SDK\Ces\V2\Model;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

        class RelationTypeWithoutAlarmRule
{
    /**
     * Possible values of this enum
     */
    const RESOURCE = 'RESOURCE';
    const RESOURCE_POLICY_NOTIFICATION = 'RESOURCE_POLICY_NOTIFICATION';
    const RESOURCE_POLICY_ALARM = 'RESOURCE_POLICY_ALARM';
    const EVENT_SYS = 'EVENT.SYS';
    
    /**
     * Gets allowable values of the enum
     * @return string[]
     */
    public static function getAllowableEnumValues()
    {
        return [
            self::RESOURCE,
            self::RESOURCE_POLICY_NOTIFICATION,
            self::RESOURCE_POLICY_ALARM,
            self::EVENT_SYS,
        ];
    }
}

