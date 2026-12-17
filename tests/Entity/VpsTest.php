<?php

declare(strict_types=1);

namespace Transip\Api\Library\Tests\Entity;

use PHPUnit\Framework\TestCase;
use Transip\Api\Library\Entity\Vps;
use Transip\Api\Library\Entity\Vps\Backup;
use Transip\Api\Library\Entity\Vps\Snapshot;

class VpsTest extends TestCase
{
    public function testAvailabilityZoneDisplayNameIsHydrated(): void
    {
        $vps = new Vps([
            'name'                        => 'example-vps',
            'availabilityZone'            => 'ams0',
            'availabilityZoneDisplayName' => 'Amsterdam',
        ]);

        $this->assertSame('ams0', $vps->getAvailabilityZone());
        $this->assertSame('Amsterdam', $vps->getAvailabilityZoneDisplayName());
    }

    public function testSnapshotDiskSizeReturnsInt(): void
    {
        $snapshot = new Snapshot([
            'name'     => '1572607577',
            'diskSize' => 314572800,
        ]);

        $this->assertSame(314572800, $snapshot->getDiskSize());
    }

    public function testBackupDiskSizeReturnsInt(): void
    {
        $backup = new Backup([
            'id'       => 123,
            'diskSize' => 157286400,
        ]);

        $this->assertSame(157286400, $backup->getDiskSize());
    }
}
