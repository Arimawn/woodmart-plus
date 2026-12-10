<?php

declare(strict_types=1);

namespace PixelStoreToolkit;

interface Module
{
    public function id(): string;

    public function label(): string;

    public function enabledByDefault(): bool;

    public function register(): void;
}
