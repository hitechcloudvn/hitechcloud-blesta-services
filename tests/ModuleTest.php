<?php

declare(strict_types=1);

namespace HiTechCloud\Blesta\Module\Tests;

use HiTechCloud\Blesta\Testing\ModuleTestCase;

final class ModuleTest extends ModuleTestCase
{
    protected function moduleClass(): string
    {
        return \HitechcloudServices::class;
    }

    public function testConfigAndLanguage(): void
    {
        $dir = dirname(__DIR__) . '/hitechcloud_services';
        $config = json_decode((string) file_get_contents($dir . '/config.json'), true, 512, JSON_THROW_ON_ERROR);
        $lang = [];
        require $dir . '/language/en_us/hitechcloud_services.php';
        foreach ([$config['name'], $config['description'], $config['module']['row'], $config['module']['rows']] as $k) {
            self::assertArrayHasKey($k, $lang, $k);
        }
        self::assertSame(null, $config['type'] ?? null);
    }
}
