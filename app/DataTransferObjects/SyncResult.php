<?php

namespace App\DataTransferObjects;

class SyncResult
{
    public function __construct(
        public readonly string $entity,
        public readonly string $status,
        public readonly int $total = 0,
        public readonly int $inserted = 0,
        public readonly int $updated = 0,
        public readonly int $failed = 0,
        public readonly array $errors = [],
        public readonly ?string $message = null,
        public readonly ?string $startedAt = null,
        public readonly ?string $finishedAt = null,
    ) {}

    public static function success(
        string $entity,
        int $inserted = 0,
        int $updated = 0,
        int $total = 0,
        ?string $message = null,
    ): self {
        return new self(
            entity: $entity,
            status: 'success',
            total: $total ?: ($inserted + $updated),
            inserted: $inserted,
            updated: $updated,
            message: $message,
        );
    }

    public static function partial(
        string $entity,
        int $inserted,
        int $updated,
        int $failed,
        array $errors = [],
    ): self {
        return new self(
            entity: $entity,
            status: 'partial',
            total: $inserted + $updated + $failed,
            inserted: $inserted,
            updated: $updated,
            failed: $failed,
            errors: $errors,
        );
    }

    public static function error(string $entity, string $message, array $errors = []): self
    {
        return new self(
            entity: $entity,
            status: 'error',
            failed: 1,
            errors: $errors,
            message: $message,
        );
    }
}
