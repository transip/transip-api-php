<?php

declare(strict_types=1);

namespace Transip\Api\Library\Tests\Entity\Vps;

use PHPUnit\Framework\TestCase;
use Transip\Api\Library\Entity\Vps\OperatingSystem;

class OperatingSystemTest extends TestCase
{
    public function testAssetsAreHydrated(): void
    {
        $operatingSystem = new OperatingSystem([
            'name'   => 'ubuntu-24.04',
            'assets' => [
                'normalColorUrl'      => 'https://cdn.example.com/ubuntu.svg',
                'darkColorUrl'        => 'https://cdn.example.com/ubuntu-dark.svg',
                'normalMonochromeUrl' => '',
                'darkMonochromeUrl'   => '',
            ],
        ]);

        $assets = $operatingSystem->getAssets();

        $this->assertNotNull($assets);
        $this->assertSame('https://cdn.example.com/ubuntu.svg', $assets->getNormalColorUrl());
        $this->assertSame('https://cdn.example.com/ubuntu-dark.svg', $assets->getDarkColorUrl());
        $this->assertSame('', $assets->getNormalMonochromeUrl());
        $this->assertSame('', $assets->getDarkMonochromeUrl());
    }

    public function testAssetsAreNullWhenNotAvailable(): void
    {
        $this->assertNull((new OperatingSystem(['name' => 'ubuntu-24.04', 'assets' => null]))->getAssets());
        $this->assertNull((new OperatingSystem(['name' => 'ubuntu-24.04']))->getAssets());
    }
}
