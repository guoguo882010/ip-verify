<?php
namespace RSHDSDK\IPVerify;

use Exception;

class IPVerify
{
    const URL = "%s/index/index/findIP?ip=%s";

    /**
     * @var string
     */
    protected $ip;

    /**
     * @var string
     */
    protected $domain;

    /**
     * @param string $ip
     * @param string $verify_domain
     * @throws Exception
     */
    public function __construct(string $ip, string $verify_domain)
    {
        $this->ip = $ip;

        $this->domain = $verify_domain;

        if (empty($this->domain)) {
            throw new \InvalidArgumentException('verify_domain 不能为空');
        }

        $this->checkIP();
    }

    /**
     * @param string $ip
     * @param string $verify_domain
     * @return bool
     * @throws Exception
     */
    public static function check(string $ip, string $verify_domain)
    {
        $v = new self($ip,$verify_domain);
        return $v->verify();
    }

    /**
     * @return bool
     */
    public function verify()
    {
        $url = sprintf(self::URL, $this->domain, $this->ip);

        $json = json_decode(file_get_contents($url), true);

        if ($json == null) {
            return false;
        }

        if ($json['statusCode'] == 200) {
            return true;
        }

        return false;
    }

    /**
     * @return void
     * @throws Exception
     */
    protected function checkIP()
    {
        if (empty($this->ip)) {
            throw new Exception('ip 不能为空');
        }

        if (!$this->validateIPv4()) {
            throw new Exception('ip 地址格式错误');
        }
    }

    /**
     * @return bool
     */
    protected function validateIPv4()
    {
        return filter_var($this->ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) !== false;
    }
}