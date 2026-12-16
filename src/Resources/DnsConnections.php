<?php

declare(strict_types=1);

namespace Nextmail\Resources;

use Nextmail\Internal\ApiPaths;

final class DnsConnections extends Resource
{
    public function list(#[\SensitiveParameter] ?string $apiKey = null): array
    {
        return $this->call(ApiPaths::DNS_CONNECTIONS, apiKey: $apiKey);
    }

    public function start(#[\SensitiveParameter] ?string $apiKey = null, ?string $returnUrl = null): array
    {
        $body = $returnUrl === null ? null : ['returnUrl' => $returnUrl];

        return $this->call(ApiPaths::DNS_CONNECTIONS, 'POST', body: $body, apiKey: $apiKey);
    }

    public function claim(#[\SensitiveParameter] string $code, #[\SensitiveParameter] ?string $apiKey = null): array
    {
        return $this->call(ApiPaths::DNS_CONNECTION_CLAIM, 'POST', body: ['code' => $code], apiKey: $apiKey);
    }

    public function getReturnOrigins(#[\SensitiveParameter] ?string $apiKey = null): array
    {
        return $this->call(ApiPaths::DNS_RETURN_ORIGINS, apiKey: $apiKey);
    }

    public function setReturnOrigins(array $origins, #[\SensitiveParameter] ?string $apiKey = null): array
    {
        return $this->call(ApiPaths::DNS_RETURN_ORIGINS, 'PUT', body: ['origins' => array_values($origins)], repeatable: true, apiKey: $apiKey);
    }

    public function get(string $id, #[\SensitiveParameter] ?string $apiKey = null): array
    {
        return $this->call($this->fill(ApiPaths::DNS_CONNECTION, id: $id), apiKey: $apiKey);
    }

    public function delete(string $id, #[\SensitiveParameter] ?string $apiKey = null): array
    {
        return $this->call($this->fill(ApiPaths::DNS_CONNECTION, id: $id), 'DELETE', apiKey: $apiKey);
    }
}
