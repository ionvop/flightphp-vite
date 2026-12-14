<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

/**
 * Guards the security switches we expect in bootstrap for new projects.
 */
class BootstrapHardeningTest extends TestCase
{
    public function testBootstrapEnablesViewPathRestrictionAndDisablesMethodOverride(): void
    {
        $bootstrap = file_get_contents(dirname(__DIR__, 2) . '/app/config/bootstrap.php');
        $this->assertNotFalse($bootstrap);
        $this->assertStringContainsString("set('flight.allow_method_override', false)", $bootstrap);
        $this->assertStringContainsString("set('flight.views.restrict_to_path', true)", $bootstrap);
    }

    public function testServicesViteHelperGatesDevServerOnDevelopmentEnv(): void
    {
        $services = file_get_contents(dirname(__DIR__, 2) . '/app/config/services.php');
        $this->assertNotFalse($services);
        $this->assertStringContainsString('if ($config->isDevelopment()) {', $services);
        $this->assertStringContainsString('@fsockopen(', $services);
        $this->assertStringContainsString('$config->viteDevServerUrl()', $services);
        $this->assertStringContainsString('$config->viteHost(), $config->vitePort()', $services);
        $this->assertStringNotContainsString('http://localhost:5173', $services);
    }
}
