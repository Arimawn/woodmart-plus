<?php

declare(strict_types=1);

namespace PixelStoreToolkit\Admin;

use PixelStoreToolkit\Module;

final class ModuleSettings
{
    public const OPTION = 'pixel_store_toolkit_modules';
    public const GROUP = 'pixel-store-toolkit-modules';

    /** @param list<Module> $modules */
    public function __construct(private array $modules)
    {
    }

    public function isEnabled(Module $module): bool
    {
        $settings = get_option(self::OPTION, []);
        $value = is_array($settings) ? ($settings[$module->id()] ?? null) : null;

        if ($value === '1' || $value === '0') {
            return $value === '1';
        }

        return $module->enabledByDefault();
    }

    /** @return list<Module> */
    public function modules(): array
    {
        return $this->modules;
    }

    public function registerSetting(): void
    {
        register_setting(self::GROUP, self::OPTION, [
            'type' => 'array',
            'sanitize_callback' => [$this, 'sanitize'],
            'show_in_rest' => false,
        ]);
    }

    public function sanitize(mixed $input): array
    {
        $saved = get_option(self::OPTION, []);
        $values = is_array($saved) ? $saved : [];

        if (!is_array($input)) {
            return $values;
        }

        foreach ($this->modules as $module) {
            $id = $module->id();
            $value = $input[$id] ?? null;

            if ($value === '1' || $value === '0') {
                $values[$id] = $value;
            }
        }

        return $values;
    }
}
