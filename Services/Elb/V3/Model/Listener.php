<?php

namespace HuaweiCloud\SDK\Elb\V3\Model;

use \ArrayAccess;
use HuaweiCloud\SDK\Core\Utils\ObjectSerializer;
use HuaweiCloud\SDK\Core\Utils\ModelInterface;
use HuaweiCloud\SDK\Core\SdkResponse;

class Listener implements ModelInterface, ArrayAccess
{
    const DISCRIMINATOR = null;

    /**
    * The original name of the model.
    *
    * @var string
    */
    protected static $openAPIModelName = 'Listener';

    /**
    * Array of property to type mappings. Used for (de)serialization
    * adminStateUp  **参数解释**： 监听器的管理状态。  **取值范围**： - true：开启监听器的管理状态。 - false：关闭监听器的管理状态。  **约束限制**： 当前仅支持设置为true
    * clientCaTlsContainerRef  **参数解释**： 监听器使用的CA证书ID。当且仅当type=client时，才会使用该字段对应的证书。  **取值范围**： 不涉及
    * connectionLimit  **参数解释**： 监听器的最大连接数。  **取值范围**： 大于等于-1的整数。
    * createdAt  **参数解释**： 监听器的创建时间。  **取值范围**： 不涉及 格式：yyyy-MM-dd'T'HH:mm:ss'Z'，如：2021-07-30T12:03:44Z
    * defaultPoolId  **参数解释**： 监听器的默认后端服务器组ID。当请求没有匹配的转发策略时，转发到默认后端服务器组上处理。  **取值范围**： 不涉及
    * defaultTlsContainerRef  **参数解释**： 监听器使用的服务器证书ID。  **取值范围**： 不涉及
    * description  **参数解释**： 监听器的描述信息。  **取值范围**： 不涉及
    * http2Enable  **参数解释**： 客户端与LB之间的HTTPS请求的HTTP2功能的开启状态。 开启后，可提升客户端与LB间的访问性能，但LB与后端服务器间仍采用HTTP1.X协议。  **取值范围**： 不涉及
    * id  **参数解释**： 监听器ID。  **取值范围**： 不涉及
    * insertHeaders  insertHeaders
    * loadbalancers  **参数解释**：监听器所属的负载均衡器的ID列表。实际上一个监听器只支持关联到一个LB。
    * name  **参数解释**： 监听器的名称。若名称为空，则在控制台的监听器列表无法选择并查看监听器详情。  **取值范围**： 不涉及
    * projectId  **参数解释**： 监听器所在的项目ID。  **取值范围**： 不涉及
    * enterpriseProjectId  **参数解释**： 企业项目ID。获取方式请参见[获取企业项目ID](elb_fl_0008.xml)。  **取值范围**： 不涉及
    * protocol  **参数解释**： 监听器的监听协议。  [**取值范围**：TCP、UDP、HTTP、HTTPS、TERMINATED_HTTPS、QUIC、TLS、IP。IP为网关型LB上的监听器独有的协议。](tag:hws,hws_hk,ocb,ctc,hcs,g42,tm,cmcc,hk_g42,hws_ocb,hk_vdf,srg,fcs,dt) [**取值范围**：TCP、UDP、HTTP、HTTPS。](tag:hcso_dt) [**取值范围**：TCP、UDP、IP、HTTP、HTTPS。IP为网关型LB上的监听器独有的协议。](tag:hws_eu)
    * protocolPort  **参数解释**： 监听器的监听端口。  **取值范围**： 不涉及
    * sniContainerRefs  **参数解释**： 监听器使用的SNI证书（带域名的服务器证书）ID列表。  **取值范围**： 不涉及
    * sniMatchAlgo  **参数解释**： 监听器使用的SNI证书泛域名匹配方式。  **取值范围**： longest_suffix表示最长尾缀匹配；wildcard表示标准域名分级匹配。
    * tags  **参数解释**：标签列表。
    * updatedAt  **参数解释**： 监听器的更新时间。  **取值范围**：  格式：yyyy-MM-dd'T'HH:mm:ss'Z'，如：2021-07-30T12:03:44Z
    * tlsCiphersPolicy  **参数解释**： 监听器使用的安全策略。  [**取值范围**：](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-0-inherit：兼容所有OpenSSL支持的TLS协议版本和加密套件，客户端优先。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-0：支持TLS1.0及以上协议版本和常见加密套件，客户端优先。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-1：支持TLS1.1及以上协议版本和常见加密套件，客户端优先。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-2：支持TLS1.2及以上协议版本和常见加密套件，客户端优先。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-2-strict：仅支持TLS1.2及以上协议版本和部分加密套件（不含CBC算法套件），服务器优先。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-2-fs：支持TLS1.2及以上协议版本和带PFS（完全前向安全）的加密套件，服务器优先。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-0-with-1-3：兼容TLS1.0及以上协议版本，同时支持TLS1.3协议。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-2-fs-with-1-3：支持TLS1.2及以上协议版本和带PFS的加密套件，同时支持TLS1.3协议，服务器优先。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - hybrid-policy-1-0：开放所有算法套件，兼容TLS1.0及以上协议版本，同时支持TLS1.3协议。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-2-strict-no-cbc：支持TLS1.2及以上协议版本，且不含CBC算法的套件。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt)  [**取值范围**：](tag:hws_eu,g42,hk_g42,hcso_dt) [ - tls-1-0：支持TLS1.0及以上协议版本和常见加密套件，客户端优先。](tag:hws_eu,g42,hk_g42,hcso_dt) [ - tls-1-1：支持TLS1.1及以上协议版本和常见加密套件，客户端优先。](tag:hws_eu,g42,hk_g42,hcso_dt) [ - tls-1-2：支持TLS1.2及以上协议版本和常见加密套件，客户端优先。](tag:hws_eu,g42,hk_g42,hcso_dt) [ - tls-1-2-strict：仅支持TLS1.2及以上协议版本和部分加密套件（不含CBC算法套件），服务器优先。](tag:hws_eu,g42,hk_g42,hcso_dt)  **默认取值**： tls-1-2  [不支持tls1.3协议的套件。](tag:tm,hws_eu,g42,hk_g42)
    * securityPolicyId  **参数解释**： 自定义安全策略的ID。  **取值范围**： 不涉及
    * enableMemberRetry  **参数解释**： 是否开启后端服务器的重试。  **取值范围**： true 开启重试，false 不开启重试。
    * keepaliveTimeout  **参数解释**： 客户端连接空闲超时时间，单位：秒。在超过keepalive_timeout时长一直没有请求，负载均衡会暂时中断当前连接，直到下一次请求时重新建立新的连接。  **取值范围**： - TCP、UDP和IP监听器：10-4000s。 - HTTP、HTTPS和TERMINATED_HTTPS监听器：0-4000s。
    * clientTimeout  **参数解释**： 等待客户端请求超时时间，单位：秒。包括两种情况： - 读取整个客户端请求头的超时时长：如果客户端未在超时时长内发送完整个请求头，则请求将被中断 - 两个连续body体的数据包到达LB的时间间隔，超出client_timeout将会断开连接。  **取值范围**： 1-300，单位：秒。
    * memberTimeout  **参数解释**： 等待后端服务器响应超时时间，单位：秒。请求转发后端服务器后，在等待超时member_timeout时长没有响应，负载均衡将终止等待，并返回HTTP504错误码。  **取值范围**： 1-300，单位：秒。
    * ipgroup  ipgroup
    * transparentClientIpEnable  **参数解释**： 是否透传客户端IP地址。开启后客户端IP地址将透传到后端服务器。 [仅作用于共享型LB的TCP/UDP监听器。](tag:hws,hws_hk,ocb,ctc,hcs,g42,tm,cmcc,hk_g42,hws_ocb,hk_vdf,srg,fcs,dt)  **取值范围**： - 共享型LB的TCP/UDP监听器可设置为true或false，不传默认为false。 - 共享型LB的HTTP/HTTPS监听器只支持设置为true，不传默认为true。 - 独享型负载均衡器所有协议的监听器只支持设置为true，不传默认为true。
    * proxyProtocolEnable  **参数解释**： 是否开启proxy_protocol。仅TLS监听器可指定，其他协议的监听器该字段不生效，proxy_protocol不开启。  **取值范围**： true 开启，false 不开启。
    * enhanceL7policyEnable  **参数解释**： 是否开启高级转发策略功能。开启高级转发策略后，支持更灵活的转发策略和转发规则设置。 开启后支持如下场景： - 转发策略的action字段支持指定为REDIRECT_TO_URL、FIXED_RESPONSE，即支持URL重定向和响应固定的内容给客户端。 - 转发策略支持指定priority、redirect_url_config、fixed_response_config字段。 - 转发规则rule的type可以指定METHOD, HEADER, QUERY_STRING, SOURCE_IP这几种取值。 - 转发规则rule的type为HOST_NAME时，转发规则rule的value支持通配符*。 - 转发规则支持指定conditions字段。  **取值范围**： true开启，false不开启。
    * quicConfig  quicConfig
    * protectionStatus  **参数解释**： 修改保护状态。  **取值范围**： - nonProtection：不保护。 - consoleProtection：控制台修改保护。
    * protectionReason  **参数解释**： 设置保护的原因。作为protection_status的状态设置的原因。  **取值范围**： 除'<'和'>'外通用Unicode字符集字符，最大255个字符。
    * gzipEnable  **参数解释**： ELB是否开启gzip压缩。  **取值范围**： true开启，false不开启。
    * portRanges  **参数解释**：全端口监听，指定端口监听范围（闭区间）。
    * sslEarlyDataEnable  **参数解释**： 监听器0-RTT能力开关。  **约束限制**： 仅HTTPS类型监听器支持配置，需要依赖TLSv1.3安全策略协议。  **取值范围**： - true：开启监听器0-RTT能力。 - false：关闭监听器0-RTT能力。
    * cps  **参数解释**： 监听器新建限速，单位：个/秒。当该限速值大于LB的限速值时，以LB的限速值生效。  **取值范围**： 0-1000000，单位：个/秒。
    * connection  **参数解释**： 监听器并发限速，单位：个。当该限速值大于LB的限速值时，以LB的限速值生效。  **取值范围**： 0-1000000，单位：个。
    * nat64Enable  **参数解释**： 监听器地址转换能力开关，可以实现客户端通过访问LB的IPv4或者IPv6地址，来访问IPv4后端和IPv6后端。  **取值范围**： - true：开启地址转换功能。 - false：关闭地址转换功能。
    *
    * @var string[]
    */
    protected static $openAPITypes = [
            'adminStateUp' => 'bool',
            'clientCaTlsContainerRef' => 'string',
            'connectionLimit' => 'int',
            'createdAt' => 'string',
            'defaultPoolId' => 'string',
            'defaultTlsContainerRef' => 'string',
            'description' => 'string',
            'http2Enable' => 'bool',
            'id' => 'string',
            'insertHeaders' => '\HuaweiCloud\SDK\Elb\V3\Model\ListenerInsertHeaders',
            'loadbalancers' => '\HuaweiCloud\SDK\Elb\V3\Model\LoadBalancerRef[]',
            'name' => 'string',
            'projectId' => 'string',
            'enterpriseProjectId' => 'string',
            'protocol' => 'string',
            'protocolPort' => 'int',
            'sniContainerRefs' => 'string[]',
            'sniMatchAlgo' => 'string',
            'tags' => '\HuaweiCloud\SDK\Elb\V3\Model\Tag[]',
            'updatedAt' => 'string',
            'tlsCiphersPolicy' => 'string',
            'securityPolicyId' => 'string',
            'enableMemberRetry' => 'bool',
            'keepaliveTimeout' => 'int',
            'clientTimeout' => 'int',
            'memberTimeout' => 'int',
            'ipgroup' => '\HuaweiCloud\SDK\Elb\V3\Model\ListenerIpGroup',
            'transparentClientIpEnable' => 'bool',
            'proxyProtocolEnable' => 'bool',
            'enhanceL7policyEnable' => 'bool',
            'quicConfig' => '\HuaweiCloud\SDK\Elb\V3\Model\ListenerQuicConfig',
            'protectionStatus' => 'string',
            'protectionReason' => 'string',
            'gzipEnable' => 'bool',
            'portRanges' => '\HuaweiCloud\SDK\Elb\V3\Model\PortRange[]',
            'sslEarlyDataEnable' => 'bool',
            'cps' => 'int',
            'connection' => 'int',
            'nat64Enable' => 'bool'
    ];

    /**
    * Array of property to format mappings. Used for (de)serialization
    * adminStateUp  **参数解释**： 监听器的管理状态。  **取值范围**： - true：开启监听器的管理状态。 - false：关闭监听器的管理状态。  **约束限制**： 当前仅支持设置为true
    * clientCaTlsContainerRef  **参数解释**： 监听器使用的CA证书ID。当且仅当type=client时，才会使用该字段对应的证书。  **取值范围**： 不涉及
    * connectionLimit  **参数解释**： 监听器的最大连接数。  **取值范围**： 大于等于-1的整数。
    * createdAt  **参数解释**： 监听器的创建时间。  **取值范围**： 不涉及 格式：yyyy-MM-dd'T'HH:mm:ss'Z'，如：2021-07-30T12:03:44Z
    * defaultPoolId  **参数解释**： 监听器的默认后端服务器组ID。当请求没有匹配的转发策略时，转发到默认后端服务器组上处理。  **取值范围**： 不涉及
    * defaultTlsContainerRef  **参数解释**： 监听器使用的服务器证书ID。  **取值范围**： 不涉及
    * description  **参数解释**： 监听器的描述信息。  **取值范围**： 不涉及
    * http2Enable  **参数解释**： 客户端与LB之间的HTTPS请求的HTTP2功能的开启状态。 开启后，可提升客户端与LB间的访问性能，但LB与后端服务器间仍采用HTTP1.X协议。  **取值范围**： 不涉及
    * id  **参数解释**： 监听器ID。  **取值范围**： 不涉及
    * insertHeaders  insertHeaders
    * loadbalancers  **参数解释**：监听器所属的负载均衡器的ID列表。实际上一个监听器只支持关联到一个LB。
    * name  **参数解释**： 监听器的名称。若名称为空，则在控制台的监听器列表无法选择并查看监听器详情。  **取值范围**： 不涉及
    * projectId  **参数解释**： 监听器所在的项目ID。  **取值范围**： 不涉及
    * enterpriseProjectId  **参数解释**： 企业项目ID。获取方式请参见[获取企业项目ID](elb_fl_0008.xml)。  **取值范围**： 不涉及
    * protocol  **参数解释**： 监听器的监听协议。  [**取值范围**：TCP、UDP、HTTP、HTTPS、TERMINATED_HTTPS、QUIC、TLS、IP。IP为网关型LB上的监听器独有的协议。](tag:hws,hws_hk,ocb,ctc,hcs,g42,tm,cmcc,hk_g42,hws_ocb,hk_vdf,srg,fcs,dt) [**取值范围**：TCP、UDP、HTTP、HTTPS。](tag:hcso_dt) [**取值范围**：TCP、UDP、IP、HTTP、HTTPS。IP为网关型LB上的监听器独有的协议。](tag:hws_eu)
    * protocolPort  **参数解释**： 监听器的监听端口。  **取值范围**： 不涉及
    * sniContainerRefs  **参数解释**： 监听器使用的SNI证书（带域名的服务器证书）ID列表。  **取值范围**： 不涉及
    * sniMatchAlgo  **参数解释**： 监听器使用的SNI证书泛域名匹配方式。  **取值范围**： longest_suffix表示最长尾缀匹配；wildcard表示标准域名分级匹配。
    * tags  **参数解释**：标签列表。
    * updatedAt  **参数解释**： 监听器的更新时间。  **取值范围**：  格式：yyyy-MM-dd'T'HH:mm:ss'Z'，如：2021-07-30T12:03:44Z
    * tlsCiphersPolicy  **参数解释**： 监听器使用的安全策略。  [**取值范围**：](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-0-inherit：兼容所有OpenSSL支持的TLS协议版本和加密套件，客户端优先。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-0：支持TLS1.0及以上协议版本和常见加密套件，客户端优先。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-1：支持TLS1.1及以上协议版本和常见加密套件，客户端优先。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-2：支持TLS1.2及以上协议版本和常见加密套件，客户端优先。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-2-strict：仅支持TLS1.2及以上协议版本和部分加密套件（不含CBC算法套件），服务器优先。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-2-fs：支持TLS1.2及以上协议版本和带PFS（完全前向安全）的加密套件，服务器优先。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-0-with-1-3：兼容TLS1.0及以上协议版本，同时支持TLS1.3协议。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-2-fs-with-1-3：支持TLS1.2及以上协议版本和带PFS的加密套件，同时支持TLS1.3协议，服务器优先。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - hybrid-policy-1-0：开放所有算法套件，兼容TLS1.0及以上协议版本，同时支持TLS1.3协议。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-2-strict-no-cbc：支持TLS1.2及以上协议版本，且不含CBC算法的套件。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt)  [**取值范围**：](tag:hws_eu,g42,hk_g42,hcso_dt) [ - tls-1-0：支持TLS1.0及以上协议版本和常见加密套件，客户端优先。](tag:hws_eu,g42,hk_g42,hcso_dt) [ - tls-1-1：支持TLS1.1及以上协议版本和常见加密套件，客户端优先。](tag:hws_eu,g42,hk_g42,hcso_dt) [ - tls-1-2：支持TLS1.2及以上协议版本和常见加密套件，客户端优先。](tag:hws_eu,g42,hk_g42,hcso_dt) [ - tls-1-2-strict：仅支持TLS1.2及以上协议版本和部分加密套件（不含CBC算法套件），服务器优先。](tag:hws_eu,g42,hk_g42,hcso_dt)  **默认取值**： tls-1-2  [不支持tls1.3协议的套件。](tag:tm,hws_eu,g42,hk_g42)
    * securityPolicyId  **参数解释**： 自定义安全策略的ID。  **取值范围**： 不涉及
    * enableMemberRetry  **参数解释**： 是否开启后端服务器的重试。  **取值范围**： true 开启重试，false 不开启重试。
    * keepaliveTimeout  **参数解释**： 客户端连接空闲超时时间，单位：秒。在超过keepalive_timeout时长一直没有请求，负载均衡会暂时中断当前连接，直到下一次请求时重新建立新的连接。  **取值范围**： - TCP、UDP和IP监听器：10-4000s。 - HTTP、HTTPS和TERMINATED_HTTPS监听器：0-4000s。
    * clientTimeout  **参数解释**： 等待客户端请求超时时间，单位：秒。包括两种情况： - 读取整个客户端请求头的超时时长：如果客户端未在超时时长内发送完整个请求头，则请求将被中断 - 两个连续body体的数据包到达LB的时间间隔，超出client_timeout将会断开连接。  **取值范围**： 1-300，单位：秒。
    * memberTimeout  **参数解释**： 等待后端服务器响应超时时间，单位：秒。请求转发后端服务器后，在等待超时member_timeout时长没有响应，负载均衡将终止等待，并返回HTTP504错误码。  **取值范围**： 1-300，单位：秒。
    * ipgroup  ipgroup
    * transparentClientIpEnable  **参数解释**： 是否透传客户端IP地址。开启后客户端IP地址将透传到后端服务器。 [仅作用于共享型LB的TCP/UDP监听器。](tag:hws,hws_hk,ocb,ctc,hcs,g42,tm,cmcc,hk_g42,hws_ocb,hk_vdf,srg,fcs,dt)  **取值范围**： - 共享型LB的TCP/UDP监听器可设置为true或false，不传默认为false。 - 共享型LB的HTTP/HTTPS监听器只支持设置为true，不传默认为true。 - 独享型负载均衡器所有协议的监听器只支持设置为true，不传默认为true。
    * proxyProtocolEnable  **参数解释**： 是否开启proxy_protocol。仅TLS监听器可指定，其他协议的监听器该字段不生效，proxy_protocol不开启。  **取值范围**： true 开启，false 不开启。
    * enhanceL7policyEnable  **参数解释**： 是否开启高级转发策略功能。开启高级转发策略后，支持更灵活的转发策略和转发规则设置。 开启后支持如下场景： - 转发策略的action字段支持指定为REDIRECT_TO_URL、FIXED_RESPONSE，即支持URL重定向和响应固定的内容给客户端。 - 转发策略支持指定priority、redirect_url_config、fixed_response_config字段。 - 转发规则rule的type可以指定METHOD, HEADER, QUERY_STRING, SOURCE_IP这几种取值。 - 转发规则rule的type为HOST_NAME时，转发规则rule的value支持通配符*。 - 转发规则支持指定conditions字段。  **取值范围**： true开启，false不开启。
    * quicConfig  quicConfig
    * protectionStatus  **参数解释**： 修改保护状态。  **取值范围**： - nonProtection：不保护。 - consoleProtection：控制台修改保护。
    * protectionReason  **参数解释**： 设置保护的原因。作为protection_status的状态设置的原因。  **取值范围**： 除'<'和'>'外通用Unicode字符集字符，最大255个字符。
    * gzipEnable  **参数解释**： ELB是否开启gzip压缩。  **取值范围**： true开启，false不开启。
    * portRanges  **参数解释**：全端口监听，指定端口监听范围（闭区间）。
    * sslEarlyDataEnable  **参数解释**： 监听器0-RTT能力开关。  **约束限制**： 仅HTTPS类型监听器支持配置，需要依赖TLSv1.3安全策略协议。  **取值范围**： - true：开启监听器0-RTT能力。 - false：关闭监听器0-RTT能力。
    * cps  **参数解释**： 监听器新建限速，单位：个/秒。当该限速值大于LB的限速值时，以LB的限速值生效。  **取值范围**： 0-1000000，单位：个/秒。
    * connection  **参数解释**： 监听器并发限速，单位：个。当该限速值大于LB的限速值时，以LB的限速值生效。  **取值范围**： 0-1000000，单位：个。
    * nat64Enable  **参数解释**： 监听器地址转换能力开关，可以实现客户端通过访问LB的IPv4或者IPv6地址，来访问IPv4后端和IPv6后端。  **取值范围**： - true：开启地址转换功能。 - false：关闭地址转换功能。
    *
    * @var string[]
    */
    protected static $openAPIFormats = [
        'adminStateUp' => null,
        'clientCaTlsContainerRef' => null,
        'connectionLimit' => 'int32',
        'createdAt' => null,
        'defaultPoolId' => null,
        'defaultTlsContainerRef' => null,
        'description' => null,
        'http2Enable' => null,
        'id' => null,
        'insertHeaders' => null,
        'loadbalancers' => null,
        'name' => null,
        'projectId' => null,
        'enterpriseProjectId' => null,
        'protocol' => null,
        'protocolPort' => 'int32',
        'sniContainerRefs' => null,
        'sniMatchAlgo' => null,
        'tags' => null,
        'updatedAt' => null,
        'tlsCiphersPolicy' => null,
        'securityPolicyId' => null,
        'enableMemberRetry' => null,
        'keepaliveTimeout' => 'int32',
        'clientTimeout' => 'int32',
        'memberTimeout' => 'int32',
        'ipgroup' => null,
        'transparentClientIpEnable' => null,
        'proxyProtocolEnable' => null,
        'enhanceL7policyEnable' => null,
        'quicConfig' => null,
        'protectionStatus' => null,
        'protectionReason' => null,
        'gzipEnable' => null,
        'portRanges' => null,
        'sslEarlyDataEnable' => null,
        'cps' => 'int32',
        'connection' => 'int32',
        'nat64Enable' => null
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
    * adminStateUp  **参数解释**： 监听器的管理状态。  **取值范围**： - true：开启监听器的管理状态。 - false：关闭监听器的管理状态。  **约束限制**： 当前仅支持设置为true
    * clientCaTlsContainerRef  **参数解释**： 监听器使用的CA证书ID。当且仅当type=client时，才会使用该字段对应的证书。  **取值范围**： 不涉及
    * connectionLimit  **参数解释**： 监听器的最大连接数。  **取值范围**： 大于等于-1的整数。
    * createdAt  **参数解释**： 监听器的创建时间。  **取值范围**： 不涉及 格式：yyyy-MM-dd'T'HH:mm:ss'Z'，如：2021-07-30T12:03:44Z
    * defaultPoolId  **参数解释**： 监听器的默认后端服务器组ID。当请求没有匹配的转发策略时，转发到默认后端服务器组上处理。  **取值范围**： 不涉及
    * defaultTlsContainerRef  **参数解释**： 监听器使用的服务器证书ID。  **取值范围**： 不涉及
    * description  **参数解释**： 监听器的描述信息。  **取值范围**： 不涉及
    * http2Enable  **参数解释**： 客户端与LB之间的HTTPS请求的HTTP2功能的开启状态。 开启后，可提升客户端与LB间的访问性能，但LB与后端服务器间仍采用HTTP1.X协议。  **取值范围**： 不涉及
    * id  **参数解释**： 监听器ID。  **取值范围**： 不涉及
    * insertHeaders  insertHeaders
    * loadbalancers  **参数解释**：监听器所属的负载均衡器的ID列表。实际上一个监听器只支持关联到一个LB。
    * name  **参数解释**： 监听器的名称。若名称为空，则在控制台的监听器列表无法选择并查看监听器详情。  **取值范围**： 不涉及
    * projectId  **参数解释**： 监听器所在的项目ID。  **取值范围**： 不涉及
    * enterpriseProjectId  **参数解释**： 企业项目ID。获取方式请参见[获取企业项目ID](elb_fl_0008.xml)。  **取值范围**： 不涉及
    * protocol  **参数解释**： 监听器的监听协议。  [**取值范围**：TCP、UDP、HTTP、HTTPS、TERMINATED_HTTPS、QUIC、TLS、IP。IP为网关型LB上的监听器独有的协议。](tag:hws,hws_hk,ocb,ctc,hcs,g42,tm,cmcc,hk_g42,hws_ocb,hk_vdf,srg,fcs,dt) [**取值范围**：TCP、UDP、HTTP、HTTPS。](tag:hcso_dt) [**取值范围**：TCP、UDP、IP、HTTP、HTTPS。IP为网关型LB上的监听器独有的协议。](tag:hws_eu)
    * protocolPort  **参数解释**： 监听器的监听端口。  **取值范围**： 不涉及
    * sniContainerRefs  **参数解释**： 监听器使用的SNI证书（带域名的服务器证书）ID列表。  **取值范围**： 不涉及
    * sniMatchAlgo  **参数解释**： 监听器使用的SNI证书泛域名匹配方式。  **取值范围**： longest_suffix表示最长尾缀匹配；wildcard表示标准域名分级匹配。
    * tags  **参数解释**：标签列表。
    * updatedAt  **参数解释**： 监听器的更新时间。  **取值范围**：  格式：yyyy-MM-dd'T'HH:mm:ss'Z'，如：2021-07-30T12:03:44Z
    * tlsCiphersPolicy  **参数解释**： 监听器使用的安全策略。  [**取值范围**：](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-0-inherit：兼容所有OpenSSL支持的TLS协议版本和加密套件，客户端优先。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-0：支持TLS1.0及以上协议版本和常见加密套件，客户端优先。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-1：支持TLS1.1及以上协议版本和常见加密套件，客户端优先。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-2：支持TLS1.2及以上协议版本和常见加密套件，客户端优先。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-2-strict：仅支持TLS1.2及以上协议版本和部分加密套件（不含CBC算法套件），服务器优先。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-2-fs：支持TLS1.2及以上协议版本和带PFS（完全前向安全）的加密套件，服务器优先。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-0-with-1-3：兼容TLS1.0及以上协议版本，同时支持TLS1.3协议。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-2-fs-with-1-3：支持TLS1.2及以上协议版本和带PFS的加密套件，同时支持TLS1.3协议，服务器优先。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - hybrid-policy-1-0：开放所有算法套件，兼容TLS1.0及以上协议版本，同时支持TLS1.3协议。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-2-strict-no-cbc：支持TLS1.2及以上协议版本，且不含CBC算法的套件。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt)  [**取值范围**：](tag:hws_eu,g42,hk_g42,hcso_dt) [ - tls-1-0：支持TLS1.0及以上协议版本和常见加密套件，客户端优先。](tag:hws_eu,g42,hk_g42,hcso_dt) [ - tls-1-1：支持TLS1.1及以上协议版本和常见加密套件，客户端优先。](tag:hws_eu,g42,hk_g42,hcso_dt) [ - tls-1-2：支持TLS1.2及以上协议版本和常见加密套件，客户端优先。](tag:hws_eu,g42,hk_g42,hcso_dt) [ - tls-1-2-strict：仅支持TLS1.2及以上协议版本和部分加密套件（不含CBC算法套件），服务器优先。](tag:hws_eu,g42,hk_g42,hcso_dt)  **默认取值**： tls-1-2  [不支持tls1.3协议的套件。](tag:tm,hws_eu,g42,hk_g42)
    * securityPolicyId  **参数解释**： 自定义安全策略的ID。  **取值范围**： 不涉及
    * enableMemberRetry  **参数解释**： 是否开启后端服务器的重试。  **取值范围**： true 开启重试，false 不开启重试。
    * keepaliveTimeout  **参数解释**： 客户端连接空闲超时时间，单位：秒。在超过keepalive_timeout时长一直没有请求，负载均衡会暂时中断当前连接，直到下一次请求时重新建立新的连接。  **取值范围**： - TCP、UDP和IP监听器：10-4000s。 - HTTP、HTTPS和TERMINATED_HTTPS监听器：0-4000s。
    * clientTimeout  **参数解释**： 等待客户端请求超时时间，单位：秒。包括两种情况： - 读取整个客户端请求头的超时时长：如果客户端未在超时时长内发送完整个请求头，则请求将被中断 - 两个连续body体的数据包到达LB的时间间隔，超出client_timeout将会断开连接。  **取值范围**： 1-300，单位：秒。
    * memberTimeout  **参数解释**： 等待后端服务器响应超时时间，单位：秒。请求转发后端服务器后，在等待超时member_timeout时长没有响应，负载均衡将终止等待，并返回HTTP504错误码。  **取值范围**： 1-300，单位：秒。
    * ipgroup  ipgroup
    * transparentClientIpEnable  **参数解释**： 是否透传客户端IP地址。开启后客户端IP地址将透传到后端服务器。 [仅作用于共享型LB的TCP/UDP监听器。](tag:hws,hws_hk,ocb,ctc,hcs,g42,tm,cmcc,hk_g42,hws_ocb,hk_vdf,srg,fcs,dt)  **取值范围**： - 共享型LB的TCP/UDP监听器可设置为true或false，不传默认为false。 - 共享型LB的HTTP/HTTPS监听器只支持设置为true，不传默认为true。 - 独享型负载均衡器所有协议的监听器只支持设置为true，不传默认为true。
    * proxyProtocolEnable  **参数解释**： 是否开启proxy_protocol。仅TLS监听器可指定，其他协议的监听器该字段不生效，proxy_protocol不开启。  **取值范围**： true 开启，false 不开启。
    * enhanceL7policyEnable  **参数解释**： 是否开启高级转发策略功能。开启高级转发策略后，支持更灵活的转发策略和转发规则设置。 开启后支持如下场景： - 转发策略的action字段支持指定为REDIRECT_TO_URL、FIXED_RESPONSE，即支持URL重定向和响应固定的内容给客户端。 - 转发策略支持指定priority、redirect_url_config、fixed_response_config字段。 - 转发规则rule的type可以指定METHOD, HEADER, QUERY_STRING, SOURCE_IP这几种取值。 - 转发规则rule的type为HOST_NAME时，转发规则rule的value支持通配符*。 - 转发规则支持指定conditions字段。  **取值范围**： true开启，false不开启。
    * quicConfig  quicConfig
    * protectionStatus  **参数解释**： 修改保护状态。  **取值范围**： - nonProtection：不保护。 - consoleProtection：控制台修改保护。
    * protectionReason  **参数解释**： 设置保护的原因。作为protection_status的状态设置的原因。  **取值范围**： 除'<'和'>'外通用Unicode字符集字符，最大255个字符。
    * gzipEnable  **参数解释**： ELB是否开启gzip压缩。  **取值范围**： true开启，false不开启。
    * portRanges  **参数解释**：全端口监听，指定端口监听范围（闭区间）。
    * sslEarlyDataEnable  **参数解释**： 监听器0-RTT能力开关。  **约束限制**： 仅HTTPS类型监听器支持配置，需要依赖TLSv1.3安全策略协议。  **取值范围**： - true：开启监听器0-RTT能力。 - false：关闭监听器0-RTT能力。
    * cps  **参数解释**： 监听器新建限速，单位：个/秒。当该限速值大于LB的限速值时，以LB的限速值生效。  **取值范围**： 0-1000000，单位：个/秒。
    * connection  **参数解释**： 监听器并发限速，单位：个。当该限速值大于LB的限速值时，以LB的限速值生效。  **取值范围**： 0-1000000，单位：个。
    * nat64Enable  **参数解释**： 监听器地址转换能力开关，可以实现客户端通过访问LB的IPv4或者IPv6地址，来访问IPv4后端和IPv6后端。  **取值范围**： - true：开启地址转换功能。 - false：关闭地址转换功能。
    *
    * @var string[]
    */
    protected static $attributeMap = [
            'adminStateUp' => 'admin_state_up',
            'clientCaTlsContainerRef' => 'client_ca_tls_container_ref',
            'connectionLimit' => 'connection_limit',
            'createdAt' => 'created_at',
            'defaultPoolId' => 'default_pool_id',
            'defaultTlsContainerRef' => 'default_tls_container_ref',
            'description' => 'description',
            'http2Enable' => 'http2_enable',
            'id' => 'id',
            'insertHeaders' => 'insert_headers',
            'loadbalancers' => 'loadbalancers',
            'name' => 'name',
            'projectId' => 'project_id',
            'enterpriseProjectId' => 'enterprise_project_id',
            'protocol' => 'protocol',
            'protocolPort' => 'protocol_port',
            'sniContainerRefs' => 'sni_container_refs',
            'sniMatchAlgo' => 'sni_match_algo',
            'tags' => 'tags',
            'updatedAt' => 'updated_at',
            'tlsCiphersPolicy' => 'tls_ciphers_policy',
            'securityPolicyId' => 'security_policy_id',
            'enableMemberRetry' => 'enable_member_retry',
            'keepaliveTimeout' => 'keepalive_timeout',
            'clientTimeout' => 'client_timeout',
            'memberTimeout' => 'member_timeout',
            'ipgroup' => 'ipgroup',
            'transparentClientIpEnable' => 'transparent_client_ip_enable',
            'proxyProtocolEnable' => 'proxy_protocol_enable',
            'enhanceL7policyEnable' => 'enhance_l7policy_enable',
            'quicConfig' => 'quic_config',
            'protectionStatus' => 'protection_status',
            'protectionReason' => 'protection_reason',
            'gzipEnable' => 'gzip_enable',
            'portRanges' => 'port_ranges',
            'sslEarlyDataEnable' => 'ssl_early_data_enable',
            'cps' => 'cps',
            'connection' => 'connection',
            'nat64Enable' => 'nat64_enable'
    ];

    /**
    * Array of attributes to setter functions (for deserialization of responses)
    * adminStateUp  **参数解释**： 监听器的管理状态。  **取值范围**： - true：开启监听器的管理状态。 - false：关闭监听器的管理状态。  **约束限制**： 当前仅支持设置为true
    * clientCaTlsContainerRef  **参数解释**： 监听器使用的CA证书ID。当且仅当type=client时，才会使用该字段对应的证书。  **取值范围**： 不涉及
    * connectionLimit  **参数解释**： 监听器的最大连接数。  **取值范围**： 大于等于-1的整数。
    * createdAt  **参数解释**： 监听器的创建时间。  **取值范围**： 不涉及 格式：yyyy-MM-dd'T'HH:mm:ss'Z'，如：2021-07-30T12:03:44Z
    * defaultPoolId  **参数解释**： 监听器的默认后端服务器组ID。当请求没有匹配的转发策略时，转发到默认后端服务器组上处理。  **取值范围**： 不涉及
    * defaultTlsContainerRef  **参数解释**： 监听器使用的服务器证书ID。  **取值范围**： 不涉及
    * description  **参数解释**： 监听器的描述信息。  **取值范围**： 不涉及
    * http2Enable  **参数解释**： 客户端与LB之间的HTTPS请求的HTTP2功能的开启状态。 开启后，可提升客户端与LB间的访问性能，但LB与后端服务器间仍采用HTTP1.X协议。  **取值范围**： 不涉及
    * id  **参数解释**： 监听器ID。  **取值范围**： 不涉及
    * insertHeaders  insertHeaders
    * loadbalancers  **参数解释**：监听器所属的负载均衡器的ID列表。实际上一个监听器只支持关联到一个LB。
    * name  **参数解释**： 监听器的名称。若名称为空，则在控制台的监听器列表无法选择并查看监听器详情。  **取值范围**： 不涉及
    * projectId  **参数解释**： 监听器所在的项目ID。  **取值范围**： 不涉及
    * enterpriseProjectId  **参数解释**： 企业项目ID。获取方式请参见[获取企业项目ID](elb_fl_0008.xml)。  **取值范围**： 不涉及
    * protocol  **参数解释**： 监听器的监听协议。  [**取值范围**：TCP、UDP、HTTP、HTTPS、TERMINATED_HTTPS、QUIC、TLS、IP。IP为网关型LB上的监听器独有的协议。](tag:hws,hws_hk,ocb,ctc,hcs,g42,tm,cmcc,hk_g42,hws_ocb,hk_vdf,srg,fcs,dt) [**取值范围**：TCP、UDP、HTTP、HTTPS。](tag:hcso_dt) [**取值范围**：TCP、UDP、IP、HTTP、HTTPS。IP为网关型LB上的监听器独有的协议。](tag:hws_eu)
    * protocolPort  **参数解释**： 监听器的监听端口。  **取值范围**： 不涉及
    * sniContainerRefs  **参数解释**： 监听器使用的SNI证书（带域名的服务器证书）ID列表。  **取值范围**： 不涉及
    * sniMatchAlgo  **参数解释**： 监听器使用的SNI证书泛域名匹配方式。  **取值范围**： longest_suffix表示最长尾缀匹配；wildcard表示标准域名分级匹配。
    * tags  **参数解释**：标签列表。
    * updatedAt  **参数解释**： 监听器的更新时间。  **取值范围**：  格式：yyyy-MM-dd'T'HH:mm:ss'Z'，如：2021-07-30T12:03:44Z
    * tlsCiphersPolicy  **参数解释**： 监听器使用的安全策略。  [**取值范围**：](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-0-inherit：兼容所有OpenSSL支持的TLS协议版本和加密套件，客户端优先。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-0：支持TLS1.0及以上协议版本和常见加密套件，客户端优先。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-1：支持TLS1.1及以上协议版本和常见加密套件，客户端优先。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-2：支持TLS1.2及以上协议版本和常见加密套件，客户端优先。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-2-strict：仅支持TLS1.2及以上协议版本和部分加密套件（不含CBC算法套件），服务器优先。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-2-fs：支持TLS1.2及以上协议版本和带PFS（完全前向安全）的加密套件，服务器优先。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-0-with-1-3：兼容TLS1.0及以上协议版本，同时支持TLS1.3协议。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-2-fs-with-1-3：支持TLS1.2及以上协议版本和带PFS的加密套件，同时支持TLS1.3协议，服务器优先。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - hybrid-policy-1-0：开放所有算法套件，兼容TLS1.0及以上协议版本，同时支持TLS1.3协议。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-2-strict-no-cbc：支持TLS1.2及以上协议版本，且不含CBC算法的套件。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt)  [**取值范围**：](tag:hws_eu,g42,hk_g42,hcso_dt) [ - tls-1-0：支持TLS1.0及以上协议版本和常见加密套件，客户端优先。](tag:hws_eu,g42,hk_g42,hcso_dt) [ - tls-1-1：支持TLS1.1及以上协议版本和常见加密套件，客户端优先。](tag:hws_eu,g42,hk_g42,hcso_dt) [ - tls-1-2：支持TLS1.2及以上协议版本和常见加密套件，客户端优先。](tag:hws_eu,g42,hk_g42,hcso_dt) [ - tls-1-2-strict：仅支持TLS1.2及以上协议版本和部分加密套件（不含CBC算法套件），服务器优先。](tag:hws_eu,g42,hk_g42,hcso_dt)  **默认取值**： tls-1-2  [不支持tls1.3协议的套件。](tag:tm,hws_eu,g42,hk_g42)
    * securityPolicyId  **参数解释**： 自定义安全策略的ID。  **取值范围**： 不涉及
    * enableMemberRetry  **参数解释**： 是否开启后端服务器的重试。  **取值范围**： true 开启重试，false 不开启重试。
    * keepaliveTimeout  **参数解释**： 客户端连接空闲超时时间，单位：秒。在超过keepalive_timeout时长一直没有请求，负载均衡会暂时中断当前连接，直到下一次请求时重新建立新的连接。  **取值范围**： - TCP、UDP和IP监听器：10-4000s。 - HTTP、HTTPS和TERMINATED_HTTPS监听器：0-4000s。
    * clientTimeout  **参数解释**： 等待客户端请求超时时间，单位：秒。包括两种情况： - 读取整个客户端请求头的超时时长：如果客户端未在超时时长内发送完整个请求头，则请求将被中断 - 两个连续body体的数据包到达LB的时间间隔，超出client_timeout将会断开连接。  **取值范围**： 1-300，单位：秒。
    * memberTimeout  **参数解释**： 等待后端服务器响应超时时间，单位：秒。请求转发后端服务器后，在等待超时member_timeout时长没有响应，负载均衡将终止等待，并返回HTTP504错误码。  **取值范围**： 1-300，单位：秒。
    * ipgroup  ipgroup
    * transparentClientIpEnable  **参数解释**： 是否透传客户端IP地址。开启后客户端IP地址将透传到后端服务器。 [仅作用于共享型LB的TCP/UDP监听器。](tag:hws,hws_hk,ocb,ctc,hcs,g42,tm,cmcc,hk_g42,hws_ocb,hk_vdf,srg,fcs,dt)  **取值范围**： - 共享型LB的TCP/UDP监听器可设置为true或false，不传默认为false。 - 共享型LB的HTTP/HTTPS监听器只支持设置为true，不传默认为true。 - 独享型负载均衡器所有协议的监听器只支持设置为true，不传默认为true。
    * proxyProtocolEnable  **参数解释**： 是否开启proxy_protocol。仅TLS监听器可指定，其他协议的监听器该字段不生效，proxy_protocol不开启。  **取值范围**： true 开启，false 不开启。
    * enhanceL7policyEnable  **参数解释**： 是否开启高级转发策略功能。开启高级转发策略后，支持更灵活的转发策略和转发规则设置。 开启后支持如下场景： - 转发策略的action字段支持指定为REDIRECT_TO_URL、FIXED_RESPONSE，即支持URL重定向和响应固定的内容给客户端。 - 转发策略支持指定priority、redirect_url_config、fixed_response_config字段。 - 转发规则rule的type可以指定METHOD, HEADER, QUERY_STRING, SOURCE_IP这几种取值。 - 转发规则rule的type为HOST_NAME时，转发规则rule的value支持通配符*。 - 转发规则支持指定conditions字段。  **取值范围**： true开启，false不开启。
    * quicConfig  quicConfig
    * protectionStatus  **参数解释**： 修改保护状态。  **取值范围**： - nonProtection：不保护。 - consoleProtection：控制台修改保护。
    * protectionReason  **参数解释**： 设置保护的原因。作为protection_status的状态设置的原因。  **取值范围**： 除'<'和'>'外通用Unicode字符集字符，最大255个字符。
    * gzipEnable  **参数解释**： ELB是否开启gzip压缩。  **取值范围**： true开启，false不开启。
    * portRanges  **参数解释**：全端口监听，指定端口监听范围（闭区间）。
    * sslEarlyDataEnable  **参数解释**： 监听器0-RTT能力开关。  **约束限制**： 仅HTTPS类型监听器支持配置，需要依赖TLSv1.3安全策略协议。  **取值范围**： - true：开启监听器0-RTT能力。 - false：关闭监听器0-RTT能力。
    * cps  **参数解释**： 监听器新建限速，单位：个/秒。当该限速值大于LB的限速值时，以LB的限速值生效。  **取值范围**： 0-1000000，单位：个/秒。
    * connection  **参数解释**： 监听器并发限速，单位：个。当该限速值大于LB的限速值时，以LB的限速值生效。  **取值范围**： 0-1000000，单位：个。
    * nat64Enable  **参数解释**： 监听器地址转换能力开关，可以实现客户端通过访问LB的IPv4或者IPv6地址，来访问IPv4后端和IPv6后端。  **取值范围**： - true：开启地址转换功能。 - false：关闭地址转换功能。
    *
    * @var string[]
    */
    protected static $setters = [
            'adminStateUp' => 'setAdminStateUp',
            'clientCaTlsContainerRef' => 'setClientCaTlsContainerRef',
            'connectionLimit' => 'setConnectionLimit',
            'createdAt' => 'setCreatedAt',
            'defaultPoolId' => 'setDefaultPoolId',
            'defaultTlsContainerRef' => 'setDefaultTlsContainerRef',
            'description' => 'setDescription',
            'http2Enable' => 'setHttp2Enable',
            'id' => 'setId',
            'insertHeaders' => 'setInsertHeaders',
            'loadbalancers' => 'setLoadbalancers',
            'name' => 'setName',
            'projectId' => 'setProjectId',
            'enterpriseProjectId' => 'setEnterpriseProjectId',
            'protocol' => 'setProtocol',
            'protocolPort' => 'setProtocolPort',
            'sniContainerRefs' => 'setSniContainerRefs',
            'sniMatchAlgo' => 'setSniMatchAlgo',
            'tags' => 'setTags',
            'updatedAt' => 'setUpdatedAt',
            'tlsCiphersPolicy' => 'setTlsCiphersPolicy',
            'securityPolicyId' => 'setSecurityPolicyId',
            'enableMemberRetry' => 'setEnableMemberRetry',
            'keepaliveTimeout' => 'setKeepaliveTimeout',
            'clientTimeout' => 'setClientTimeout',
            'memberTimeout' => 'setMemberTimeout',
            'ipgroup' => 'setIpgroup',
            'transparentClientIpEnable' => 'setTransparentClientIpEnable',
            'proxyProtocolEnable' => 'setProxyProtocolEnable',
            'enhanceL7policyEnable' => 'setEnhanceL7policyEnable',
            'quicConfig' => 'setQuicConfig',
            'protectionStatus' => 'setProtectionStatus',
            'protectionReason' => 'setProtectionReason',
            'gzipEnable' => 'setGzipEnable',
            'portRanges' => 'setPortRanges',
            'sslEarlyDataEnable' => 'setSslEarlyDataEnable',
            'cps' => 'setCps',
            'connection' => 'setConnection',
            'nat64Enable' => 'setNat64Enable'
    ];

    /**
    * Array of attributes to getter functions (for serialization of requests)
    * adminStateUp  **参数解释**： 监听器的管理状态。  **取值范围**： - true：开启监听器的管理状态。 - false：关闭监听器的管理状态。  **约束限制**： 当前仅支持设置为true
    * clientCaTlsContainerRef  **参数解释**： 监听器使用的CA证书ID。当且仅当type=client时，才会使用该字段对应的证书。  **取值范围**： 不涉及
    * connectionLimit  **参数解释**： 监听器的最大连接数。  **取值范围**： 大于等于-1的整数。
    * createdAt  **参数解释**： 监听器的创建时间。  **取值范围**： 不涉及 格式：yyyy-MM-dd'T'HH:mm:ss'Z'，如：2021-07-30T12:03:44Z
    * defaultPoolId  **参数解释**： 监听器的默认后端服务器组ID。当请求没有匹配的转发策略时，转发到默认后端服务器组上处理。  **取值范围**： 不涉及
    * defaultTlsContainerRef  **参数解释**： 监听器使用的服务器证书ID。  **取值范围**： 不涉及
    * description  **参数解释**： 监听器的描述信息。  **取值范围**： 不涉及
    * http2Enable  **参数解释**： 客户端与LB之间的HTTPS请求的HTTP2功能的开启状态。 开启后，可提升客户端与LB间的访问性能，但LB与后端服务器间仍采用HTTP1.X协议。  **取值范围**： 不涉及
    * id  **参数解释**： 监听器ID。  **取值范围**： 不涉及
    * insertHeaders  insertHeaders
    * loadbalancers  **参数解释**：监听器所属的负载均衡器的ID列表。实际上一个监听器只支持关联到一个LB。
    * name  **参数解释**： 监听器的名称。若名称为空，则在控制台的监听器列表无法选择并查看监听器详情。  **取值范围**： 不涉及
    * projectId  **参数解释**： 监听器所在的项目ID。  **取值范围**： 不涉及
    * enterpriseProjectId  **参数解释**： 企业项目ID。获取方式请参见[获取企业项目ID](elb_fl_0008.xml)。  **取值范围**： 不涉及
    * protocol  **参数解释**： 监听器的监听协议。  [**取值范围**：TCP、UDP、HTTP、HTTPS、TERMINATED_HTTPS、QUIC、TLS、IP。IP为网关型LB上的监听器独有的协议。](tag:hws,hws_hk,ocb,ctc,hcs,g42,tm,cmcc,hk_g42,hws_ocb,hk_vdf,srg,fcs,dt) [**取值范围**：TCP、UDP、HTTP、HTTPS。](tag:hcso_dt) [**取值范围**：TCP、UDP、IP、HTTP、HTTPS。IP为网关型LB上的监听器独有的协议。](tag:hws_eu)
    * protocolPort  **参数解释**： 监听器的监听端口。  **取值范围**： 不涉及
    * sniContainerRefs  **参数解释**： 监听器使用的SNI证书（带域名的服务器证书）ID列表。  **取值范围**： 不涉及
    * sniMatchAlgo  **参数解释**： 监听器使用的SNI证书泛域名匹配方式。  **取值范围**： longest_suffix表示最长尾缀匹配；wildcard表示标准域名分级匹配。
    * tags  **参数解释**：标签列表。
    * updatedAt  **参数解释**： 监听器的更新时间。  **取值范围**：  格式：yyyy-MM-dd'T'HH:mm:ss'Z'，如：2021-07-30T12:03:44Z
    * tlsCiphersPolicy  **参数解释**： 监听器使用的安全策略。  [**取值范围**：](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-0-inherit：兼容所有OpenSSL支持的TLS协议版本和加密套件，客户端优先。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-0：支持TLS1.0及以上协议版本和常见加密套件，客户端优先。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-1：支持TLS1.1及以上协议版本和常见加密套件，客户端优先。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-2：支持TLS1.2及以上协议版本和常见加密套件，客户端优先。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-2-strict：仅支持TLS1.2及以上协议版本和部分加密套件（不含CBC算法套件），服务器优先。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-2-fs：支持TLS1.2及以上协议版本和带PFS（完全前向安全）的加密套件，服务器优先。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-0-with-1-3：兼容TLS1.0及以上协议版本，同时支持TLS1.3协议。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-2-fs-with-1-3：支持TLS1.2及以上协议版本和带PFS的加密套件，同时支持TLS1.3协议，服务器优先。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - hybrid-policy-1-0：开放所有算法套件，兼容TLS1.0及以上协议版本，同时支持TLS1.3协议。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-2-strict-no-cbc：支持TLS1.2及以上协议版本，且不含CBC算法的套件。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt)  [**取值范围**：](tag:hws_eu,g42,hk_g42,hcso_dt) [ - tls-1-0：支持TLS1.0及以上协议版本和常见加密套件，客户端优先。](tag:hws_eu,g42,hk_g42,hcso_dt) [ - tls-1-1：支持TLS1.1及以上协议版本和常见加密套件，客户端优先。](tag:hws_eu,g42,hk_g42,hcso_dt) [ - tls-1-2：支持TLS1.2及以上协议版本和常见加密套件，客户端优先。](tag:hws_eu,g42,hk_g42,hcso_dt) [ - tls-1-2-strict：仅支持TLS1.2及以上协议版本和部分加密套件（不含CBC算法套件），服务器优先。](tag:hws_eu,g42,hk_g42,hcso_dt)  **默认取值**： tls-1-2  [不支持tls1.3协议的套件。](tag:tm,hws_eu,g42,hk_g42)
    * securityPolicyId  **参数解释**： 自定义安全策略的ID。  **取值范围**： 不涉及
    * enableMemberRetry  **参数解释**： 是否开启后端服务器的重试。  **取值范围**： true 开启重试，false 不开启重试。
    * keepaliveTimeout  **参数解释**： 客户端连接空闲超时时间，单位：秒。在超过keepalive_timeout时长一直没有请求，负载均衡会暂时中断当前连接，直到下一次请求时重新建立新的连接。  **取值范围**： - TCP、UDP和IP监听器：10-4000s。 - HTTP、HTTPS和TERMINATED_HTTPS监听器：0-4000s。
    * clientTimeout  **参数解释**： 等待客户端请求超时时间，单位：秒。包括两种情况： - 读取整个客户端请求头的超时时长：如果客户端未在超时时长内发送完整个请求头，则请求将被中断 - 两个连续body体的数据包到达LB的时间间隔，超出client_timeout将会断开连接。  **取值范围**： 1-300，单位：秒。
    * memberTimeout  **参数解释**： 等待后端服务器响应超时时间，单位：秒。请求转发后端服务器后，在等待超时member_timeout时长没有响应，负载均衡将终止等待，并返回HTTP504错误码。  **取值范围**： 1-300，单位：秒。
    * ipgroup  ipgroup
    * transparentClientIpEnable  **参数解释**： 是否透传客户端IP地址。开启后客户端IP地址将透传到后端服务器。 [仅作用于共享型LB的TCP/UDP监听器。](tag:hws,hws_hk,ocb,ctc,hcs,g42,tm,cmcc,hk_g42,hws_ocb,hk_vdf,srg,fcs,dt)  **取值范围**： - 共享型LB的TCP/UDP监听器可设置为true或false，不传默认为false。 - 共享型LB的HTTP/HTTPS监听器只支持设置为true，不传默认为true。 - 独享型负载均衡器所有协议的监听器只支持设置为true，不传默认为true。
    * proxyProtocolEnable  **参数解释**： 是否开启proxy_protocol。仅TLS监听器可指定，其他协议的监听器该字段不生效，proxy_protocol不开启。  **取值范围**： true 开启，false 不开启。
    * enhanceL7policyEnable  **参数解释**： 是否开启高级转发策略功能。开启高级转发策略后，支持更灵活的转发策略和转发规则设置。 开启后支持如下场景： - 转发策略的action字段支持指定为REDIRECT_TO_URL、FIXED_RESPONSE，即支持URL重定向和响应固定的内容给客户端。 - 转发策略支持指定priority、redirect_url_config、fixed_response_config字段。 - 转发规则rule的type可以指定METHOD, HEADER, QUERY_STRING, SOURCE_IP这几种取值。 - 转发规则rule的type为HOST_NAME时，转发规则rule的value支持通配符*。 - 转发规则支持指定conditions字段。  **取值范围**： true开启，false不开启。
    * quicConfig  quicConfig
    * protectionStatus  **参数解释**： 修改保护状态。  **取值范围**： - nonProtection：不保护。 - consoleProtection：控制台修改保护。
    * protectionReason  **参数解释**： 设置保护的原因。作为protection_status的状态设置的原因。  **取值范围**： 除'<'和'>'外通用Unicode字符集字符，最大255个字符。
    * gzipEnable  **参数解释**： ELB是否开启gzip压缩。  **取值范围**： true开启，false不开启。
    * portRanges  **参数解释**：全端口监听，指定端口监听范围（闭区间）。
    * sslEarlyDataEnable  **参数解释**： 监听器0-RTT能力开关。  **约束限制**： 仅HTTPS类型监听器支持配置，需要依赖TLSv1.3安全策略协议。  **取值范围**： - true：开启监听器0-RTT能力。 - false：关闭监听器0-RTT能力。
    * cps  **参数解释**： 监听器新建限速，单位：个/秒。当该限速值大于LB的限速值时，以LB的限速值生效。  **取值范围**： 0-1000000，单位：个/秒。
    * connection  **参数解释**： 监听器并发限速，单位：个。当该限速值大于LB的限速值时，以LB的限速值生效。  **取值范围**： 0-1000000，单位：个。
    * nat64Enable  **参数解释**： 监听器地址转换能力开关，可以实现客户端通过访问LB的IPv4或者IPv6地址，来访问IPv4后端和IPv6后端。  **取值范围**： - true：开启地址转换功能。 - false：关闭地址转换功能。
    *
    * @var string[]
    */
    protected static $getters = [
            'adminStateUp' => 'getAdminStateUp',
            'clientCaTlsContainerRef' => 'getClientCaTlsContainerRef',
            'connectionLimit' => 'getConnectionLimit',
            'createdAt' => 'getCreatedAt',
            'defaultPoolId' => 'getDefaultPoolId',
            'defaultTlsContainerRef' => 'getDefaultTlsContainerRef',
            'description' => 'getDescription',
            'http2Enable' => 'getHttp2Enable',
            'id' => 'getId',
            'insertHeaders' => 'getInsertHeaders',
            'loadbalancers' => 'getLoadbalancers',
            'name' => 'getName',
            'projectId' => 'getProjectId',
            'enterpriseProjectId' => 'getEnterpriseProjectId',
            'protocol' => 'getProtocol',
            'protocolPort' => 'getProtocolPort',
            'sniContainerRefs' => 'getSniContainerRefs',
            'sniMatchAlgo' => 'getSniMatchAlgo',
            'tags' => 'getTags',
            'updatedAt' => 'getUpdatedAt',
            'tlsCiphersPolicy' => 'getTlsCiphersPolicy',
            'securityPolicyId' => 'getSecurityPolicyId',
            'enableMemberRetry' => 'getEnableMemberRetry',
            'keepaliveTimeout' => 'getKeepaliveTimeout',
            'clientTimeout' => 'getClientTimeout',
            'memberTimeout' => 'getMemberTimeout',
            'ipgroup' => 'getIpgroup',
            'transparentClientIpEnable' => 'getTransparentClientIpEnable',
            'proxyProtocolEnable' => 'getProxyProtocolEnable',
            'enhanceL7policyEnable' => 'getEnhanceL7policyEnable',
            'quicConfig' => 'getQuicConfig',
            'protectionStatus' => 'getProtectionStatus',
            'protectionReason' => 'getProtectionReason',
            'gzipEnable' => 'getGzipEnable',
            'portRanges' => 'getPortRanges',
            'sslEarlyDataEnable' => 'getSslEarlyDataEnable',
            'cps' => 'getCps',
            'connection' => 'getConnection',
            'nat64Enable' => 'getNat64Enable'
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
    const PROTECTION_STATUS_NON_PROTECTION = 'nonProtection';
    const PROTECTION_STATUS_CONSOLE_PROTECTION = 'consoleProtection';
    

    /**
    * Gets allowable values of the enum
    *
    * @return string[]
    */
    public function getProtectionStatusAllowableValues()
    {
        return [
            self::PROTECTION_STATUS_NON_PROTECTION,
            self::PROTECTION_STATUS_CONSOLE_PROTECTION,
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
        $this->container['adminStateUp'] = isset($data['adminStateUp']) ? $data['adminStateUp'] : null;
        $this->container['clientCaTlsContainerRef'] = isset($data['clientCaTlsContainerRef']) ? $data['clientCaTlsContainerRef'] : null;
        $this->container['connectionLimit'] = isset($data['connectionLimit']) ? $data['connectionLimit'] : null;
        $this->container['createdAt'] = isset($data['createdAt']) ? $data['createdAt'] : null;
        $this->container['defaultPoolId'] = isset($data['defaultPoolId']) ? $data['defaultPoolId'] : null;
        $this->container['defaultTlsContainerRef'] = isset($data['defaultTlsContainerRef']) ? $data['defaultTlsContainerRef'] : null;
        $this->container['description'] = isset($data['description']) ? $data['description'] : null;
        $this->container['http2Enable'] = isset($data['http2Enable']) ? $data['http2Enable'] : null;
        $this->container['id'] = isset($data['id']) ? $data['id'] : null;
        $this->container['insertHeaders'] = isset($data['insertHeaders']) ? $data['insertHeaders'] : null;
        $this->container['loadbalancers'] = isset($data['loadbalancers']) ? $data['loadbalancers'] : null;
        $this->container['name'] = isset($data['name']) ? $data['name'] : null;
        $this->container['projectId'] = isset($data['projectId']) ? $data['projectId'] : null;
        $this->container['enterpriseProjectId'] = isset($data['enterpriseProjectId']) ? $data['enterpriseProjectId'] : null;
        $this->container['protocol'] = isset($data['protocol']) ? $data['protocol'] : null;
        $this->container['protocolPort'] = isset($data['protocolPort']) ? $data['protocolPort'] : null;
        $this->container['sniContainerRefs'] = isset($data['sniContainerRefs']) ? $data['sniContainerRefs'] : null;
        $this->container['sniMatchAlgo'] = isset($data['sniMatchAlgo']) ? $data['sniMatchAlgo'] : null;
        $this->container['tags'] = isset($data['tags']) ? $data['tags'] : null;
        $this->container['updatedAt'] = isset($data['updatedAt']) ? $data['updatedAt'] : null;
        $this->container['tlsCiphersPolicy'] = isset($data['tlsCiphersPolicy']) ? $data['tlsCiphersPolicy'] : null;
        $this->container['securityPolicyId'] = isset($data['securityPolicyId']) ? $data['securityPolicyId'] : null;
        $this->container['enableMemberRetry'] = isset($data['enableMemberRetry']) ? $data['enableMemberRetry'] : null;
        $this->container['keepaliveTimeout'] = isset($data['keepaliveTimeout']) ? $data['keepaliveTimeout'] : null;
        $this->container['clientTimeout'] = isset($data['clientTimeout']) ? $data['clientTimeout'] : null;
        $this->container['memberTimeout'] = isset($data['memberTimeout']) ? $data['memberTimeout'] : null;
        $this->container['ipgroup'] = isset($data['ipgroup']) ? $data['ipgroup'] : null;
        $this->container['transparentClientIpEnable'] = isset($data['transparentClientIpEnable']) ? $data['transparentClientIpEnable'] : null;
        $this->container['proxyProtocolEnable'] = isset($data['proxyProtocolEnable']) ? $data['proxyProtocolEnable'] : null;
        $this->container['enhanceL7policyEnable'] = isset($data['enhanceL7policyEnable']) ? $data['enhanceL7policyEnable'] : null;
        $this->container['quicConfig'] = isset($data['quicConfig']) ? $data['quicConfig'] : null;
        $this->container['protectionStatus'] = isset($data['protectionStatus']) ? $data['protectionStatus'] : null;
        $this->container['protectionReason'] = isset($data['protectionReason']) ? $data['protectionReason'] : null;
        $this->container['gzipEnable'] = isset($data['gzipEnable']) ? $data['gzipEnable'] : null;
        $this->container['portRanges'] = isset($data['portRanges']) ? $data['portRanges'] : null;
        $this->container['sslEarlyDataEnable'] = isset($data['sslEarlyDataEnable']) ? $data['sslEarlyDataEnable'] : null;
        $this->container['cps'] = isset($data['cps']) ? $data['cps'] : null;
        $this->container['connection'] = isset($data['connection']) ? $data['connection'] : null;
        $this->container['nat64Enable'] = isset($data['nat64Enable']) ? $data['nat64Enable'] : null;
    }

    /**
    * Show all the invalid properties with reasons.
    *
    * @return array invalid properties with reasons
    */
    public function listInvalidProperties()
    {
        $invalidProperties = [];
        if ($this->container['adminStateUp'] === null) {
            $invalidProperties[] = "'adminStateUp' can't be null";
        }
        if ($this->container['clientCaTlsContainerRef'] === null) {
            $invalidProperties[] = "'clientCaTlsContainerRef' can't be null";
        }
        if ($this->container['connectionLimit'] === null) {
            $invalidProperties[] = "'connectionLimit' can't be null";
        }
        if ($this->container['createdAt'] === null) {
            $invalidProperties[] = "'createdAt' can't be null";
        }
        if ($this->container['defaultPoolId'] === null) {
            $invalidProperties[] = "'defaultPoolId' can't be null";
        }
        if ($this->container['defaultTlsContainerRef'] === null) {
            $invalidProperties[] = "'defaultTlsContainerRef' can't be null";
        }
        if ($this->container['description'] === null) {
            $invalidProperties[] = "'description' can't be null";
        }
        if ($this->container['http2Enable'] === null) {
            $invalidProperties[] = "'http2Enable' can't be null";
        }
        if ($this->container['id'] === null) {
            $invalidProperties[] = "'id' can't be null";
        }
        if ($this->container['insertHeaders'] === null) {
            $invalidProperties[] = "'insertHeaders' can't be null";
        }
        if ($this->container['loadbalancers'] === null) {
            $invalidProperties[] = "'loadbalancers' can't be null";
        }
        if ($this->container['name'] === null) {
            $invalidProperties[] = "'name' can't be null";
        }
        if ($this->container['projectId'] === null) {
            $invalidProperties[] = "'projectId' can't be null";
        }
        if ($this->container['enterpriseProjectId'] === null) {
            $invalidProperties[] = "'enterpriseProjectId' can't be null";
        }
        if ($this->container['protocol'] === null) {
            $invalidProperties[] = "'protocol' can't be null";
        }
        if ($this->container['protocolPort'] === null) {
            $invalidProperties[] = "'protocolPort' can't be null";
        }
            if (($this->container['protocolPort'] > 65535)) {
                $invalidProperties[] = "invalid value for 'protocolPort', must be smaller than or equal to 65535.";
            }
            if (($this->container['protocolPort'] < 0)) {
                $invalidProperties[] = "invalid value for 'protocolPort', must be bigger than or equal to 0.";
            }
        if ($this->container['sniContainerRefs'] === null) {
            $invalidProperties[] = "'sniContainerRefs' can't be null";
        }
        if ($this->container['sniMatchAlgo'] === null) {
            $invalidProperties[] = "'sniMatchAlgo' can't be null";
        }
        if ($this->container['tags'] === null) {
            $invalidProperties[] = "'tags' can't be null";
        }
        if ($this->container['updatedAt'] === null) {
            $invalidProperties[] = "'updatedAt' can't be null";
        }
        if ($this->container['tlsCiphersPolicy'] === null) {
            $invalidProperties[] = "'tlsCiphersPolicy' can't be null";
        }
        if ($this->container['securityPolicyId'] === null) {
            $invalidProperties[] = "'securityPolicyId' can't be null";
        }
        if ($this->container['enableMemberRetry'] === null) {
            $invalidProperties[] = "'enableMemberRetry' can't be null";
        }
        if ($this->container['keepaliveTimeout'] === null) {
            $invalidProperties[] = "'keepaliveTimeout' can't be null";
        }
        if ($this->container['clientTimeout'] === null) {
            $invalidProperties[] = "'clientTimeout' can't be null";
        }
        if ($this->container['memberTimeout'] === null) {
            $invalidProperties[] = "'memberTimeout' can't be null";
        }
        if ($this->container['ipgroup'] === null) {
            $invalidProperties[] = "'ipgroup' can't be null";
        }
        if ($this->container['transparentClientIpEnable'] === null) {
            $invalidProperties[] = "'transparentClientIpEnable' can't be null";
        }
        if ($this->container['enhanceL7policyEnable'] === null) {
            $invalidProperties[] = "'enhanceL7policyEnable' can't be null";
        }
            $allowedValues = $this->getProtectionStatusAllowableValues();
                if (!is_null($this->container['protectionStatus']) && !in_array($this->container['protectionStatus'], $allowedValues, true)) {
                $invalidProperties[] = sprintf(
                "invalid value for 'protectionStatus', must be one of '%s'",
                implode("', '", $allowedValues)
                );
            }

            if (!is_null($this->container['protectionReason']) && (mb_strlen($this->container['protectionReason']) > 255)) {
                $invalidProperties[] = "invalid value for 'protectionReason', the character length must be smaller than or equal to 255.";
            }
            if (!is_null($this->container['protectionReason']) && (mb_strlen($this->container['protectionReason']) < 0)) {
                $invalidProperties[] = "invalid value for 'protectionReason', the character length must be bigger than or equal to 0.";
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
    * Gets adminStateUp
    *  **参数解释**： 监听器的管理状态。  **取值范围**： - true：开启监听器的管理状态。 - false：关闭监听器的管理状态。  **约束限制**： 当前仅支持设置为true
    *
    * @return bool
    */
    public function getAdminStateUp()
    {
        return $this->container['adminStateUp'];
    }

    /**
    * Sets adminStateUp
    *
    * @param bool $adminStateUp **参数解释**： 监听器的管理状态。  **取值范围**： - true：开启监听器的管理状态。 - false：关闭监听器的管理状态。  **约束限制**： 当前仅支持设置为true
    *
    * @return $this
    */
    public function setAdminStateUp($adminStateUp)
    {
        $this->container['adminStateUp'] = $adminStateUp;
        return $this;
    }

    /**
    * Gets clientCaTlsContainerRef
    *  **参数解释**： 监听器使用的CA证书ID。当且仅当type=client时，才会使用该字段对应的证书。  **取值范围**： 不涉及
    *
    * @return string
    */
    public function getClientCaTlsContainerRef()
    {
        return $this->container['clientCaTlsContainerRef'];
    }

    /**
    * Sets clientCaTlsContainerRef
    *
    * @param string $clientCaTlsContainerRef **参数解释**： 监听器使用的CA证书ID。当且仅当type=client时，才会使用该字段对应的证书。  **取值范围**： 不涉及
    *
    * @return $this
    */
    public function setClientCaTlsContainerRef($clientCaTlsContainerRef)
    {
        $this->container['clientCaTlsContainerRef'] = $clientCaTlsContainerRef;
        return $this;
    }

    /**
    * Gets connectionLimit
    *  **参数解释**： 监听器的最大连接数。  **取值范围**： 大于等于-1的整数。
    *
    * @return int
    */
    public function getConnectionLimit()
    {
        return $this->container['connectionLimit'];
    }

    /**
    * Sets connectionLimit
    *
    * @param int $connectionLimit **参数解释**： 监听器的最大连接数。  **取值范围**： 大于等于-1的整数。
    *
    * @return $this
    */
    public function setConnectionLimit($connectionLimit)
    {
        $this->container['connectionLimit'] = $connectionLimit;
        return $this;
    }

    /**
    * Gets createdAt
    *  **参数解释**： 监听器的创建时间。  **取值范围**： 不涉及 格式：yyyy-MM-dd'T'HH:mm:ss'Z'，如：2021-07-30T12:03:44Z
    *
    * @return string
    */
    public function getCreatedAt()
    {
        return $this->container['createdAt'];
    }

    /**
    * Sets createdAt
    *
    * @param string $createdAt **参数解释**： 监听器的创建时间。  **取值范围**： 不涉及 格式：yyyy-MM-dd'T'HH:mm:ss'Z'，如：2021-07-30T12:03:44Z
    *
    * @return $this
    */
    public function setCreatedAt($createdAt)
    {
        $this->container['createdAt'] = $createdAt;
        return $this;
    }

    /**
    * Gets defaultPoolId
    *  **参数解释**： 监听器的默认后端服务器组ID。当请求没有匹配的转发策略时，转发到默认后端服务器组上处理。  **取值范围**： 不涉及
    *
    * @return string
    */
    public function getDefaultPoolId()
    {
        return $this->container['defaultPoolId'];
    }

    /**
    * Sets defaultPoolId
    *
    * @param string $defaultPoolId **参数解释**： 监听器的默认后端服务器组ID。当请求没有匹配的转发策略时，转发到默认后端服务器组上处理。  **取值范围**： 不涉及
    *
    * @return $this
    */
    public function setDefaultPoolId($defaultPoolId)
    {
        $this->container['defaultPoolId'] = $defaultPoolId;
        return $this;
    }

    /**
    * Gets defaultTlsContainerRef
    *  **参数解释**： 监听器使用的服务器证书ID。  **取值范围**： 不涉及
    *
    * @return string
    */
    public function getDefaultTlsContainerRef()
    {
        return $this->container['defaultTlsContainerRef'];
    }

    /**
    * Sets defaultTlsContainerRef
    *
    * @param string $defaultTlsContainerRef **参数解释**： 监听器使用的服务器证书ID。  **取值范围**： 不涉及
    *
    * @return $this
    */
    public function setDefaultTlsContainerRef($defaultTlsContainerRef)
    {
        $this->container['defaultTlsContainerRef'] = $defaultTlsContainerRef;
        return $this;
    }

    /**
    * Gets description
    *  **参数解释**： 监听器的描述信息。  **取值范围**： 不涉及
    *
    * @return string
    */
    public function getDescription()
    {
        return $this->container['description'];
    }

    /**
    * Sets description
    *
    * @param string $description **参数解释**： 监听器的描述信息。  **取值范围**： 不涉及
    *
    * @return $this
    */
    public function setDescription($description)
    {
        $this->container['description'] = $description;
        return $this;
    }

    /**
    * Gets http2Enable
    *  **参数解释**： 客户端与LB之间的HTTPS请求的HTTP2功能的开启状态。 开启后，可提升客户端与LB间的访问性能，但LB与后端服务器间仍采用HTTP1.X协议。  **取值范围**： 不涉及
    *
    * @return bool
    */
    public function getHttp2Enable()
    {
        return $this->container['http2Enable'];
    }

    /**
    * Sets http2Enable
    *
    * @param bool $http2Enable **参数解释**： 客户端与LB之间的HTTPS请求的HTTP2功能的开启状态。 开启后，可提升客户端与LB间的访问性能，但LB与后端服务器间仍采用HTTP1.X协议。  **取值范围**： 不涉及
    *
    * @return $this
    */
    public function setHttp2Enable($http2Enable)
    {
        $this->container['http2Enable'] = $http2Enable;
        return $this;
    }

    /**
    * Gets id
    *  **参数解释**： 监听器ID。  **取值范围**： 不涉及
    *
    * @return string
    */
    public function getId()
    {
        return $this->container['id'];
    }

    /**
    * Sets id
    *
    * @param string $id **参数解释**： 监听器ID。  **取值范围**： 不涉及
    *
    * @return $this
    */
    public function setId($id)
    {
        $this->container['id'] = $id;
        return $this;
    }

    /**
    * Gets insertHeaders
    *  insertHeaders
    *
    * @return \HuaweiCloud\SDK\Elb\V3\Model\ListenerInsertHeaders
    */
    public function getInsertHeaders()
    {
        return $this->container['insertHeaders'];
    }

    /**
    * Sets insertHeaders
    *
    * @param \HuaweiCloud\SDK\Elb\V3\Model\ListenerInsertHeaders $insertHeaders insertHeaders
    *
    * @return $this
    */
    public function setInsertHeaders($insertHeaders)
    {
        $this->container['insertHeaders'] = $insertHeaders;
        return $this;
    }

    /**
    * Gets loadbalancers
    *  **参数解释**：监听器所属的负载均衡器的ID列表。实际上一个监听器只支持关联到一个LB。
    *
    * @return \HuaweiCloud\SDK\Elb\V3\Model\LoadBalancerRef[]
    */
    public function getLoadbalancers()
    {
        return $this->container['loadbalancers'];
    }

    /**
    * Sets loadbalancers
    *
    * @param \HuaweiCloud\SDK\Elb\V3\Model\LoadBalancerRef[] $loadbalancers **参数解释**：监听器所属的负载均衡器的ID列表。实际上一个监听器只支持关联到一个LB。
    *
    * @return $this
    */
    public function setLoadbalancers($loadbalancers)
    {
        $this->container['loadbalancers'] = $loadbalancers;
        return $this;
    }

    /**
    * Gets name
    *  **参数解释**： 监听器的名称。若名称为空，则在控制台的监听器列表无法选择并查看监听器详情。  **取值范围**： 不涉及
    *
    * @return string
    */
    public function getName()
    {
        return $this->container['name'];
    }

    /**
    * Sets name
    *
    * @param string $name **参数解释**： 监听器的名称。若名称为空，则在控制台的监听器列表无法选择并查看监听器详情。  **取值范围**： 不涉及
    *
    * @return $this
    */
    public function setName($name)
    {
        $this->container['name'] = $name;
        return $this;
    }

    /**
    * Gets projectId
    *  **参数解释**： 监听器所在的项目ID。  **取值范围**： 不涉及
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
    * @param string $projectId **参数解释**： 监听器所在的项目ID。  **取值范围**： 不涉及
    *
    * @return $this
    */
    public function setProjectId($projectId)
    {
        $this->container['projectId'] = $projectId;
        return $this;
    }

    /**
    * Gets enterpriseProjectId
    *  **参数解释**： 企业项目ID。获取方式请参见[获取企业项目ID](elb_fl_0008.xml)。  **取值范围**： 不涉及
    *
    * @return string
    */
    public function getEnterpriseProjectId()
    {
        return $this->container['enterpriseProjectId'];
    }

    /**
    * Sets enterpriseProjectId
    *
    * @param string $enterpriseProjectId **参数解释**： 企业项目ID。获取方式请参见[获取企业项目ID](elb_fl_0008.xml)。  **取值范围**： 不涉及
    *
    * @return $this
    */
    public function setEnterpriseProjectId($enterpriseProjectId)
    {
        $this->container['enterpriseProjectId'] = $enterpriseProjectId;
        return $this;
    }

    /**
    * Gets protocol
    *  **参数解释**： 监听器的监听协议。  [**取值范围**：TCP、UDP、HTTP、HTTPS、TERMINATED_HTTPS、QUIC、TLS、IP。IP为网关型LB上的监听器独有的协议。](tag:hws,hws_hk,ocb,ctc,hcs,g42,tm,cmcc,hk_g42,hws_ocb,hk_vdf,srg,fcs,dt) [**取值范围**：TCP、UDP、HTTP、HTTPS。](tag:hcso_dt) [**取值范围**：TCP、UDP、IP、HTTP、HTTPS。IP为网关型LB上的监听器独有的协议。](tag:hws_eu)
    *
    * @return string
    */
    public function getProtocol()
    {
        return $this->container['protocol'];
    }

    /**
    * Sets protocol
    *
    * @param string $protocol **参数解释**： 监听器的监听协议。  [**取值范围**：TCP、UDP、HTTP、HTTPS、TERMINATED_HTTPS、QUIC、TLS、IP。IP为网关型LB上的监听器独有的协议。](tag:hws,hws_hk,ocb,ctc,hcs,g42,tm,cmcc,hk_g42,hws_ocb,hk_vdf,srg,fcs,dt) [**取值范围**：TCP、UDP、HTTP、HTTPS。](tag:hcso_dt) [**取值范围**：TCP、UDP、IP、HTTP、HTTPS。IP为网关型LB上的监听器独有的协议。](tag:hws_eu)
    *
    * @return $this
    */
    public function setProtocol($protocol)
    {
        $this->container['protocol'] = $protocol;
        return $this;
    }

    /**
    * Gets protocolPort
    *  **参数解释**： 监听器的监听端口。  **取值范围**： 不涉及
    *
    * @return int
    */
    public function getProtocolPort()
    {
        return $this->container['protocolPort'];
    }

    /**
    * Sets protocolPort
    *
    * @param int $protocolPort **参数解释**： 监听器的监听端口。  **取值范围**： 不涉及
    *
    * @return $this
    */
    public function setProtocolPort($protocolPort)
    {
        $this->container['protocolPort'] = $protocolPort;
        return $this;
    }

    /**
    * Gets sniContainerRefs
    *  **参数解释**： 监听器使用的SNI证书（带域名的服务器证书）ID列表。  **取值范围**： 不涉及
    *
    * @return string[]
    */
    public function getSniContainerRefs()
    {
        return $this->container['sniContainerRefs'];
    }

    /**
    * Sets sniContainerRefs
    *
    * @param string[] $sniContainerRefs **参数解释**： 监听器使用的SNI证书（带域名的服务器证书）ID列表。  **取值范围**： 不涉及
    *
    * @return $this
    */
    public function setSniContainerRefs($sniContainerRefs)
    {
        $this->container['sniContainerRefs'] = $sniContainerRefs;
        return $this;
    }

    /**
    * Gets sniMatchAlgo
    *  **参数解释**： 监听器使用的SNI证书泛域名匹配方式。  **取值范围**： longest_suffix表示最长尾缀匹配；wildcard表示标准域名分级匹配。
    *
    * @return string
    */
    public function getSniMatchAlgo()
    {
        return $this->container['sniMatchAlgo'];
    }

    /**
    * Sets sniMatchAlgo
    *
    * @param string $sniMatchAlgo **参数解释**： 监听器使用的SNI证书泛域名匹配方式。  **取值范围**： longest_suffix表示最长尾缀匹配；wildcard表示标准域名分级匹配。
    *
    * @return $this
    */
    public function setSniMatchAlgo($sniMatchAlgo)
    {
        $this->container['sniMatchAlgo'] = $sniMatchAlgo;
        return $this;
    }

    /**
    * Gets tags
    *  **参数解释**：标签列表。
    *
    * @return \HuaweiCloud\SDK\Elb\V3\Model\Tag[]
    */
    public function getTags()
    {
        return $this->container['tags'];
    }

    /**
    * Sets tags
    *
    * @param \HuaweiCloud\SDK\Elb\V3\Model\Tag[] $tags **参数解释**：标签列表。
    *
    * @return $this
    */
    public function setTags($tags)
    {
        $this->container['tags'] = $tags;
        return $this;
    }

    /**
    * Gets updatedAt
    *  **参数解释**： 监听器的更新时间。  **取值范围**：  格式：yyyy-MM-dd'T'HH:mm:ss'Z'，如：2021-07-30T12:03:44Z
    *
    * @return string
    */
    public function getUpdatedAt()
    {
        return $this->container['updatedAt'];
    }

    /**
    * Sets updatedAt
    *
    * @param string $updatedAt **参数解释**： 监听器的更新时间。  **取值范围**：  格式：yyyy-MM-dd'T'HH:mm:ss'Z'，如：2021-07-30T12:03:44Z
    *
    * @return $this
    */
    public function setUpdatedAt($updatedAt)
    {
        $this->container['updatedAt'] = $updatedAt;
        return $this;
    }

    /**
    * Gets tlsCiphersPolicy
    *  **参数解释**： 监听器使用的安全策略。  [**取值范围**：](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-0-inherit：兼容所有OpenSSL支持的TLS协议版本和加密套件，客户端优先。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-0：支持TLS1.0及以上协议版本和常见加密套件，客户端优先。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-1：支持TLS1.1及以上协议版本和常见加密套件，客户端优先。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-2：支持TLS1.2及以上协议版本和常见加密套件，客户端优先。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-2-strict：仅支持TLS1.2及以上协议版本和部分加密套件（不含CBC算法套件），服务器优先。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-2-fs：支持TLS1.2及以上协议版本和带PFS（完全前向安全）的加密套件，服务器优先。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-0-with-1-3：兼容TLS1.0及以上协议版本，同时支持TLS1.3协议。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-2-fs-with-1-3：支持TLS1.2及以上协议版本和带PFS的加密套件，同时支持TLS1.3协议，服务器优先。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - hybrid-policy-1-0：开放所有算法套件，兼容TLS1.0及以上协议版本，同时支持TLS1.3协议。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-2-strict-no-cbc：支持TLS1.2及以上协议版本，且不含CBC算法的套件。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt)  [**取值范围**：](tag:hws_eu,g42,hk_g42,hcso_dt) [ - tls-1-0：支持TLS1.0及以上协议版本和常见加密套件，客户端优先。](tag:hws_eu,g42,hk_g42,hcso_dt) [ - tls-1-1：支持TLS1.1及以上协议版本和常见加密套件，客户端优先。](tag:hws_eu,g42,hk_g42,hcso_dt) [ - tls-1-2：支持TLS1.2及以上协议版本和常见加密套件，客户端优先。](tag:hws_eu,g42,hk_g42,hcso_dt) [ - tls-1-2-strict：仅支持TLS1.2及以上协议版本和部分加密套件（不含CBC算法套件），服务器优先。](tag:hws_eu,g42,hk_g42,hcso_dt)  **默认取值**： tls-1-2  [不支持tls1.3协议的套件。](tag:tm,hws_eu,g42,hk_g42)
    *
    * @return string
    */
    public function getTlsCiphersPolicy()
    {
        return $this->container['tlsCiphersPolicy'];
    }

    /**
    * Sets tlsCiphersPolicy
    *
    * @param string $tlsCiphersPolicy **参数解释**： 监听器使用的安全策略。  [**取值范围**：](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-0-inherit：兼容所有OpenSSL支持的TLS协议版本和加密套件，客户端优先。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-0：支持TLS1.0及以上协议版本和常见加密套件，客户端优先。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-1：支持TLS1.1及以上协议版本和常见加密套件，客户端优先。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-2：支持TLS1.2及以上协议版本和常见加密套件，客户端优先。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-2-strict：仅支持TLS1.2及以上协议版本和部分加密套件（不含CBC算法套件），服务器优先。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-2-fs：支持TLS1.2及以上协议版本和带PFS（完全前向安全）的加密套件，服务器优先。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-0-with-1-3：兼容TLS1.0及以上协议版本，同时支持TLS1.3协议。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-2-fs-with-1-3：支持TLS1.2及以上协议版本和带PFS的加密套件，同时支持TLS1.3协议，服务器优先。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - hybrid-policy-1-0：开放所有算法套件，兼容TLS1.0及以上协议版本，同时支持TLS1.3协议。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt) [ - tls-1-2-strict-no-cbc：支持TLS1.2及以上协议版本，且不含CBC算法的套件。](tag:hws,hws_hk,ocb,tlf,ctc,hcso,ct,sbc,tm,cmcc,dt)  [**取值范围**：](tag:hws_eu,g42,hk_g42,hcso_dt) [ - tls-1-0：支持TLS1.0及以上协议版本和常见加密套件，客户端优先。](tag:hws_eu,g42,hk_g42,hcso_dt) [ - tls-1-1：支持TLS1.1及以上协议版本和常见加密套件，客户端优先。](tag:hws_eu,g42,hk_g42,hcso_dt) [ - tls-1-2：支持TLS1.2及以上协议版本和常见加密套件，客户端优先。](tag:hws_eu,g42,hk_g42,hcso_dt) [ - tls-1-2-strict：仅支持TLS1.2及以上协议版本和部分加密套件（不含CBC算法套件），服务器优先。](tag:hws_eu,g42,hk_g42,hcso_dt)  **默认取值**： tls-1-2  [不支持tls1.3协议的套件。](tag:tm,hws_eu,g42,hk_g42)
    *
    * @return $this
    */
    public function setTlsCiphersPolicy($tlsCiphersPolicy)
    {
        $this->container['tlsCiphersPolicy'] = $tlsCiphersPolicy;
        return $this;
    }

    /**
    * Gets securityPolicyId
    *  **参数解释**： 自定义安全策略的ID。  **取值范围**： 不涉及
    *
    * @return string
    */
    public function getSecurityPolicyId()
    {
        return $this->container['securityPolicyId'];
    }

    /**
    * Sets securityPolicyId
    *
    * @param string $securityPolicyId **参数解释**： 自定义安全策略的ID。  **取值范围**： 不涉及
    *
    * @return $this
    */
    public function setSecurityPolicyId($securityPolicyId)
    {
        $this->container['securityPolicyId'] = $securityPolicyId;
        return $this;
    }

    /**
    * Gets enableMemberRetry
    *  **参数解释**： 是否开启后端服务器的重试。  **取值范围**： true 开启重试，false 不开启重试。
    *
    * @return bool
    */
    public function getEnableMemberRetry()
    {
        return $this->container['enableMemberRetry'];
    }

    /**
    * Sets enableMemberRetry
    *
    * @param bool $enableMemberRetry **参数解释**： 是否开启后端服务器的重试。  **取值范围**： true 开启重试，false 不开启重试。
    *
    * @return $this
    */
    public function setEnableMemberRetry($enableMemberRetry)
    {
        $this->container['enableMemberRetry'] = $enableMemberRetry;
        return $this;
    }

    /**
    * Gets keepaliveTimeout
    *  **参数解释**： 客户端连接空闲超时时间，单位：秒。在超过keepalive_timeout时长一直没有请求，负载均衡会暂时中断当前连接，直到下一次请求时重新建立新的连接。  **取值范围**： - TCP、UDP和IP监听器：10-4000s。 - HTTP、HTTPS和TERMINATED_HTTPS监听器：0-4000s。
    *
    * @return int
    */
    public function getKeepaliveTimeout()
    {
        return $this->container['keepaliveTimeout'];
    }

    /**
    * Sets keepaliveTimeout
    *
    * @param int $keepaliveTimeout **参数解释**： 客户端连接空闲超时时间，单位：秒。在超过keepalive_timeout时长一直没有请求，负载均衡会暂时中断当前连接，直到下一次请求时重新建立新的连接。  **取值范围**： - TCP、UDP和IP监听器：10-4000s。 - HTTP、HTTPS和TERMINATED_HTTPS监听器：0-4000s。
    *
    * @return $this
    */
    public function setKeepaliveTimeout($keepaliveTimeout)
    {
        $this->container['keepaliveTimeout'] = $keepaliveTimeout;
        return $this;
    }

    /**
    * Gets clientTimeout
    *  **参数解释**： 等待客户端请求超时时间，单位：秒。包括两种情况： - 读取整个客户端请求头的超时时长：如果客户端未在超时时长内发送完整个请求头，则请求将被中断 - 两个连续body体的数据包到达LB的时间间隔，超出client_timeout将会断开连接。  **取值范围**： 1-300，单位：秒。
    *
    * @return int
    */
    public function getClientTimeout()
    {
        return $this->container['clientTimeout'];
    }

    /**
    * Sets clientTimeout
    *
    * @param int $clientTimeout **参数解释**： 等待客户端请求超时时间，单位：秒。包括两种情况： - 读取整个客户端请求头的超时时长：如果客户端未在超时时长内发送完整个请求头，则请求将被中断 - 两个连续body体的数据包到达LB的时间间隔，超出client_timeout将会断开连接。  **取值范围**： 1-300，单位：秒。
    *
    * @return $this
    */
    public function setClientTimeout($clientTimeout)
    {
        $this->container['clientTimeout'] = $clientTimeout;
        return $this;
    }

    /**
    * Gets memberTimeout
    *  **参数解释**： 等待后端服务器响应超时时间，单位：秒。请求转发后端服务器后，在等待超时member_timeout时长没有响应，负载均衡将终止等待，并返回HTTP504错误码。  **取值范围**： 1-300，单位：秒。
    *
    * @return int
    */
    public function getMemberTimeout()
    {
        return $this->container['memberTimeout'];
    }

    /**
    * Sets memberTimeout
    *
    * @param int $memberTimeout **参数解释**： 等待后端服务器响应超时时间，单位：秒。请求转发后端服务器后，在等待超时member_timeout时长没有响应，负载均衡将终止等待，并返回HTTP504错误码。  **取值范围**： 1-300，单位：秒。
    *
    * @return $this
    */
    public function setMemberTimeout($memberTimeout)
    {
        $this->container['memberTimeout'] = $memberTimeout;
        return $this;
    }

    /**
    * Gets ipgroup
    *  ipgroup
    *
    * @return \HuaweiCloud\SDK\Elb\V3\Model\ListenerIpGroup
    */
    public function getIpgroup()
    {
        return $this->container['ipgroup'];
    }

    /**
    * Sets ipgroup
    *
    * @param \HuaweiCloud\SDK\Elb\V3\Model\ListenerIpGroup $ipgroup ipgroup
    *
    * @return $this
    */
    public function setIpgroup($ipgroup)
    {
        $this->container['ipgroup'] = $ipgroup;
        return $this;
    }

    /**
    * Gets transparentClientIpEnable
    *  **参数解释**： 是否透传客户端IP地址。开启后客户端IP地址将透传到后端服务器。 [仅作用于共享型LB的TCP/UDP监听器。](tag:hws,hws_hk,ocb,ctc,hcs,g42,tm,cmcc,hk_g42,hws_ocb,hk_vdf,srg,fcs,dt)  **取值范围**： - 共享型LB的TCP/UDP监听器可设置为true或false，不传默认为false。 - 共享型LB的HTTP/HTTPS监听器只支持设置为true，不传默认为true。 - 独享型负载均衡器所有协议的监听器只支持设置为true，不传默认为true。
    *
    * @return bool
    */
    public function getTransparentClientIpEnable()
    {
        return $this->container['transparentClientIpEnable'];
    }

    /**
    * Sets transparentClientIpEnable
    *
    * @param bool $transparentClientIpEnable **参数解释**： 是否透传客户端IP地址。开启后客户端IP地址将透传到后端服务器。 [仅作用于共享型LB的TCP/UDP监听器。](tag:hws,hws_hk,ocb,ctc,hcs,g42,tm,cmcc,hk_g42,hws_ocb,hk_vdf,srg,fcs,dt)  **取值范围**： - 共享型LB的TCP/UDP监听器可设置为true或false，不传默认为false。 - 共享型LB的HTTP/HTTPS监听器只支持设置为true，不传默认为true。 - 独享型负载均衡器所有协议的监听器只支持设置为true，不传默认为true。
    *
    * @return $this
    */
    public function setTransparentClientIpEnable($transparentClientIpEnable)
    {
        $this->container['transparentClientIpEnable'] = $transparentClientIpEnable;
        return $this;
    }

    /**
    * Gets proxyProtocolEnable
    *  **参数解释**： 是否开启proxy_protocol。仅TLS监听器可指定，其他协议的监听器该字段不生效，proxy_protocol不开启。  **取值范围**： true 开启，false 不开启。
    *
    * @return bool|null
    */
    public function getProxyProtocolEnable()
    {
        return $this->container['proxyProtocolEnable'];
    }

    /**
    * Sets proxyProtocolEnable
    *
    * @param bool|null $proxyProtocolEnable **参数解释**： 是否开启proxy_protocol。仅TLS监听器可指定，其他协议的监听器该字段不生效，proxy_protocol不开启。  **取值范围**： true 开启，false 不开启。
    *
    * @return $this
    */
    public function setProxyProtocolEnable($proxyProtocolEnable)
    {
        $this->container['proxyProtocolEnable'] = $proxyProtocolEnable;
        return $this;
    }

    /**
    * Gets enhanceL7policyEnable
    *  **参数解释**： 是否开启高级转发策略功能。开启高级转发策略后，支持更灵活的转发策略和转发规则设置。 开启后支持如下场景： - 转发策略的action字段支持指定为REDIRECT_TO_URL、FIXED_RESPONSE，即支持URL重定向和响应固定的内容给客户端。 - 转发策略支持指定priority、redirect_url_config、fixed_response_config字段。 - 转发规则rule的type可以指定METHOD, HEADER, QUERY_STRING, SOURCE_IP这几种取值。 - 转发规则rule的type为HOST_NAME时，转发规则rule的value支持通配符*。 - 转发规则支持指定conditions字段。  **取值范围**： true开启，false不开启。
    *
    * @return bool
    */
    public function getEnhanceL7policyEnable()
    {
        return $this->container['enhanceL7policyEnable'];
    }

    /**
    * Sets enhanceL7policyEnable
    *
    * @param bool $enhanceL7policyEnable **参数解释**： 是否开启高级转发策略功能。开启高级转发策略后，支持更灵活的转发策略和转发规则设置。 开启后支持如下场景： - 转发策略的action字段支持指定为REDIRECT_TO_URL、FIXED_RESPONSE，即支持URL重定向和响应固定的内容给客户端。 - 转发策略支持指定priority、redirect_url_config、fixed_response_config字段。 - 转发规则rule的type可以指定METHOD, HEADER, QUERY_STRING, SOURCE_IP这几种取值。 - 转发规则rule的type为HOST_NAME时，转发规则rule的value支持通配符*。 - 转发规则支持指定conditions字段。  **取值范围**： true开启，false不开启。
    *
    * @return $this
    */
    public function setEnhanceL7policyEnable($enhanceL7policyEnable)
    {
        $this->container['enhanceL7policyEnable'] = $enhanceL7policyEnable;
        return $this;
    }

    /**
    * Gets quicConfig
    *  quicConfig
    *
    * @return \HuaweiCloud\SDK\Elb\V3\Model\ListenerQuicConfig|null
    */
    public function getQuicConfig()
    {
        return $this->container['quicConfig'];
    }

    /**
    * Sets quicConfig
    *
    * @param \HuaweiCloud\SDK\Elb\V3\Model\ListenerQuicConfig|null $quicConfig quicConfig
    *
    * @return $this
    */
    public function setQuicConfig($quicConfig)
    {
        $this->container['quicConfig'] = $quicConfig;
        return $this;
    }

    /**
    * Gets protectionStatus
    *  **参数解释**： 修改保护状态。  **取值范围**： - nonProtection：不保护。 - consoleProtection：控制台修改保护。
    *
    * @return string|null
    */
    public function getProtectionStatus()
    {
        return $this->container['protectionStatus'];
    }

    /**
    * Sets protectionStatus
    *
    * @param string|null $protectionStatus **参数解释**： 修改保护状态。  **取值范围**： - nonProtection：不保护。 - consoleProtection：控制台修改保护。
    *
    * @return $this
    */
    public function setProtectionStatus($protectionStatus)
    {
        $this->container['protectionStatus'] = $protectionStatus;
        return $this;
    }

    /**
    * Gets protectionReason
    *  **参数解释**： 设置保护的原因。作为protection_status的状态设置的原因。  **取值范围**： 除'<'和'>'外通用Unicode字符集字符，最大255个字符。
    *
    * @return string|null
    */
    public function getProtectionReason()
    {
        return $this->container['protectionReason'];
    }

    /**
    * Sets protectionReason
    *
    * @param string|null $protectionReason **参数解释**： 设置保护的原因。作为protection_status的状态设置的原因。  **取值范围**： 除'<'和'>'外通用Unicode字符集字符，最大255个字符。
    *
    * @return $this
    */
    public function setProtectionReason($protectionReason)
    {
        $this->container['protectionReason'] = $protectionReason;
        return $this;
    }

    /**
    * Gets gzipEnable
    *  **参数解释**： ELB是否开启gzip压缩。  **取值范围**： true开启，false不开启。
    *
    * @return bool|null
    */
    public function getGzipEnable()
    {
        return $this->container['gzipEnable'];
    }

    /**
    * Sets gzipEnable
    *
    * @param bool|null $gzipEnable **参数解释**： ELB是否开启gzip压缩。  **取值范围**： true开启，false不开启。
    *
    * @return $this
    */
    public function setGzipEnable($gzipEnable)
    {
        $this->container['gzipEnable'] = $gzipEnable;
        return $this;
    }

    /**
    * Gets portRanges
    *  **参数解释**：全端口监听，指定端口监听范围（闭区间）。
    *
    * @return \HuaweiCloud\SDK\Elb\V3\Model\PortRange[]|null
    */
    public function getPortRanges()
    {
        return $this->container['portRanges'];
    }

    /**
    * Sets portRanges
    *
    * @param \HuaweiCloud\SDK\Elb\V3\Model\PortRange[]|null $portRanges **参数解释**：全端口监听，指定端口监听范围（闭区间）。
    *
    * @return $this
    */
    public function setPortRanges($portRanges)
    {
        $this->container['portRanges'] = $portRanges;
        return $this;
    }

    /**
    * Gets sslEarlyDataEnable
    *  **参数解释**： 监听器0-RTT能力开关。  **约束限制**： 仅HTTPS类型监听器支持配置，需要依赖TLSv1.3安全策略协议。  **取值范围**： - true：开启监听器0-RTT能力。 - false：关闭监听器0-RTT能力。
    *
    * @return bool|null
    */
    public function getSslEarlyDataEnable()
    {
        return $this->container['sslEarlyDataEnable'];
    }

    /**
    * Sets sslEarlyDataEnable
    *
    * @param bool|null $sslEarlyDataEnable **参数解释**： 监听器0-RTT能力开关。  **约束限制**： 仅HTTPS类型监听器支持配置，需要依赖TLSv1.3安全策略协议。  **取值范围**： - true：开启监听器0-RTT能力。 - false：关闭监听器0-RTT能力。
    *
    * @return $this
    */
    public function setSslEarlyDataEnable($sslEarlyDataEnable)
    {
        $this->container['sslEarlyDataEnable'] = $sslEarlyDataEnable;
        return $this;
    }

    /**
    * Gets cps
    *  **参数解释**： 监听器新建限速，单位：个/秒。当该限速值大于LB的限速值时，以LB的限速值生效。  **取值范围**： 0-1000000，单位：个/秒。
    *
    * @return int|null
    */
    public function getCps()
    {
        return $this->container['cps'];
    }

    /**
    * Sets cps
    *
    * @param int|null $cps **参数解释**： 监听器新建限速，单位：个/秒。当该限速值大于LB的限速值时，以LB的限速值生效。  **取值范围**： 0-1000000，单位：个/秒。
    *
    * @return $this
    */
    public function setCps($cps)
    {
        $this->container['cps'] = $cps;
        return $this;
    }

    /**
    * Gets connection
    *  **参数解释**： 监听器并发限速，单位：个。当该限速值大于LB的限速值时，以LB的限速值生效。  **取值范围**： 0-1000000，单位：个。
    *
    * @return int|null
    */
    public function getConnection()
    {
        return $this->container['connection'];
    }

    /**
    * Sets connection
    *
    * @param int|null $connection **参数解释**： 监听器并发限速，单位：个。当该限速值大于LB的限速值时，以LB的限速值生效。  **取值范围**： 0-1000000，单位：个。
    *
    * @return $this
    */
    public function setConnection($connection)
    {
        $this->container['connection'] = $connection;
        return $this;
    }

    /**
    * Gets nat64Enable
    *  **参数解释**： 监听器地址转换能力开关，可以实现客户端通过访问LB的IPv4或者IPv6地址，来访问IPv4后端和IPv6后端。  **取值范围**： - true：开启地址转换功能。 - false：关闭地址转换功能。
    *
    * @return bool|null
    */
    public function getNat64Enable()
    {
        return $this->container['nat64Enable'];
    }

    /**
    * Sets nat64Enable
    *
    * @param bool|null $nat64Enable **参数解释**： 监听器地址转换能力开关，可以实现客户端通过访问LB的IPv4或者IPv6地址，来访问IPv4后端和IPv6后端。  **取值范围**： - true：开启地址转换功能。 - false：关闭地址转换功能。
    *
    * @return $this
    */
    public function setNat64Enable($nat64Enable)
    {
        $this->container['nat64Enable'] = $nat64Enable;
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

