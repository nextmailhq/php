<?php

declare(strict_types=1);

namespace Nextmail\Resources;

use Nextmail\Internal\ApiPaths;
use Nextmail\Result\Page;

final class Profiles extends Resource
{
    public function list(?string $q = null, ?string $externalId = null, ?bool $paused = null, ?int $limit = null, ?string $cursor = null, #[\SensitiveParameter] ?string $apiKey = null): Page
    {
        return $this->fetchPage(ApiPaths::PROFILES, $this->listQuery($q, $externalId, $paused), limit: $limit, cursor: $cursor, apiKey: $apiKey);
    }

    public function listAll(?string $q = null, ?string $externalId = null, ?bool $paused = null, ?int $limit = null, ?string $cursor = null, #[\SensitiveParameter] ?string $apiKey = null): array
    {
        return $this->collectAll(ApiPaths::PROFILES, $this->listQuery($q, $externalId, $paused), limit: $limit, cursor: $cursor, apiKey: $apiKey);
    }

    public function iterate(?string $q = null, ?string $externalId = null, ?bool $paused = null, ?int $limit = null, ?string $cursor = null, #[\SensitiveParameter] ?string $apiKey = null): \Generator
    {
        return $this->iteratePages(ApiPaths::PROFILES, $this->listQuery($q, $externalId, $paused), limit: $limit, cursor: $cursor, apiKey: $apiKey);
    }

    public function get(string $id, #[\SensitiveParameter] ?string $apiKey = null): array
    {
        return $this->call($this->fill(ApiPaths::PROFILE, id: $id), apiKey: $apiKey);
    }

    public function create(array $body, #[\SensitiveParameter] ?string $apiKey = null, ?string $idempotencyKey = null): array
    {
        return $this->call(
            ApiPaths::PROFILES,
            'POST',
            body: $body,
            idempotent: $idempotencyKey !== null,
            idempotencyKey: $idempotencyKey,
            repeatable: $idempotencyKey !== null,
            apiKey: $apiKey,
        );
    }

    public function update(string $id, array $patch, #[\SensitiveParameter] ?string $apiKey = null): array
    {
        return $this->call($this->fill(ApiPaths::PROFILE, id: $id), 'PATCH', body: $patch, repeatable: true, apiKey: $apiKey);
    }

    public function delete(string $id, #[\SensitiveParameter] ?string $apiKey = null): array
    {
        return $this->call($this->fill(ApiPaths::PROFILE, id: $id), 'DELETE', apiKey: $apiKey);
    }

    private function listQuery(?string $q, ?string $externalId, ?bool $paused): array
    {
        return $this->query(q: $q, externalId: $externalId, paused: $this->flag($paused));
    }
}
