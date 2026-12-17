<?php

declare(strict_types=1);

namespace Transip\Api\Library\Tests\Repository;

use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\ResponseInterface;
use Transip\Api\Library\Entity\Vps;
use Transip\Api\Library\HttpClient\HttpClientInterface;
use Transip\Api\Library\Repository\Vps\UpgradeRepository;
use Transip\Api\Library\Repository\VpsRepository;

class VpsRepositoryTest extends TestCase
{
    /**
     * @var HttpClientInterface&MockObject
     */
    private $httpClient;

    /**
     * @var VpsRepository
     */
    private $repository;

    protected function setUp(): void
    {
        $this->httpClient = $this->createMock(HttpClientInterface::class);
        $this->repository = new VpsRepository($this->httpClient);
    }

    public function testGetSelectionWithoutTagsOmitsTagsQueryParam(): void
    {
        $this->httpClient->expects($this->once())
            ->method('get')
            ->with('/vps', ['pageSize' => 10, 'page' => 2])
            ->willReturn(['vpss' => [['name' => 'example-vps']]]);

        $vpss = $this->repository->getSelection(2, 10);

        $this->assertCount(1, $vpss);
        $this->assertInstanceOf(Vps::class, $vpss[0]);
    }

    public function testGetSelectionWithTagsSendsCommaSeparatedTags(): void
    {
        $this->httpClient->expects($this->once())
            ->method('get')
            ->with('/vps', ['pageSize' => 10, 'page' => 1, 'tags' => 'web,prod'])
            ->willReturn(['vpss' => [['name' => 'example-vps']]]);

        $vpss = $this->repository->getSelection(1, 10, ['web', 'prod']);

        $this->assertCount(1, $vpss);
    }

    public function testStopReturnsResponseInterface(): void
    {
        $response = $this->createMock(ResponseInterface::class);
        $this->httpClient->expects($this->once())
            ->method('patch')
            ->with('/vps/example-vps', ['action' => 'stop'])
            ->willReturn($response);

        $this->assertSame($response, $this->repository->stop('example-vps'));
    }

    public function testResetReturnsResponseInterface(): void
    {
        $response = $this->createMock(ResponseInterface::class);
        $this->httpClient->expects($this->once())
            ->method('patch')
            ->with('/vps/example-vps', ['action' => 'reset'])
            ->willReturn($response);

        $this->assertSame($response, $this->repository->reset('example-vps'));
    }

    public function testCancelDefaultsEndTimeToEnd(): void
    {
        $this->httpClient->expects($this->once())
            ->method('delete')
            ->with('/vps/example-vps', ['endTime' => VpsRepository::CANCELLATION_TIME_END]);

        $this->repository->cancel('example-vps');
    }

    public function testCancelUsesExplicitEndTime(): void
    {
        $this->httpClient->expects($this->once())
            ->method('delete')
            ->with('/vps/example-vps', ['endTime' => VpsRepository::CANCELLATION_TIME_IMMEDIATELY]);

        $this->repository->cancel('example-vps', VpsRepository::CANCELLATION_TIME_IMMEDIATELY);
    }

    public function testUpgradeReturnsResponseInterface(): void
    {
        $upgradeRepository = new UpgradeRepository($this->httpClient);
        $response          = $this->createMock(ResponseInterface::class);

        $this->httpClient->expects($this->once())
            ->method('post')
            ->with('/vps/example-vps/upgrades', ['productName' => 'vps-bladevps-pro-x16'])
            ->willReturn($response);

        $this->assertSame($response, $upgradeRepository->upgrade('example-vps', 'vps-bladevps-pro-x16'));
    }
}
