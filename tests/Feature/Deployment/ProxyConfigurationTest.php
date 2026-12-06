<?php

namespace Tests\Feature\Deployment;

use Tests\TestCase;

class ProxyConfigurationTest extends TestCase
{
    public function test_nginx_presents_https_to_laravel_behind_the_tls_terminating_proxy(): void
    {
        $configuration = (string) file_get_contents(base_path('docker/nginx/default.conf'));

        $this->assertStringContainsString('fastcgi_param HTTPS on;', $configuration);
        $this->assertStringContainsString('fastcgi_param HTTP_X_FORWARDED_PROTO https;', $configuration);
        $this->assertStringContainsString('fastcgi_param HTTP_X_FORWARDED_PORT 443;', $configuration);
        $this->assertStringNotContainsString(
            'fastcgi_param HTTP_X_FORWARDED_PROTO $http_x_forwarded_proto;',
            $configuration,
        );
    }
}
