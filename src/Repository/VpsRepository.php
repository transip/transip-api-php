<?php

namespace Transip\Api\Library\Repository;

use Psr\Http\Message\ResponseInterface;
use Transip\Api\Library\Entity\Vps;

class VpsRepository extends ApiRepository
{
    public const RESOURCE_NAME = 'vps';

    public const CANCELLATION_TIME_END = 'end';
    public const CANCELLATION_TIME_IMMEDIATELY = 'immediately';

    /**
     * @return Vps[]
     */
    public function getAll(): array
    {
        $vpss      = [];
        $response  = $this->httpClient->get($this->getResourceUrl());
        $vpssArray = $this->getParameterFromResponse($response, 'vpss');

        foreach ($vpssArray as $vpsArray) {
            $vpss[] = new Vps($vpsArray);
        }

        return $vpss;
    }

    /**
     * @param int      $page
     * @param int      $itemsPerPage
     * @param string[] $tags
     * @return Vps[]
     */
    public function getSelection(int $page, int $itemsPerPage, array $tags = []): array
    {
        $vpss      = [];
        $query     = ['pageSize' => $itemsPerPage, 'page' => $page];
        if ($tags !== []) {
            $query['tags'] = implode(',', $tags);
        }
        $response  = $this->httpClient->get($this->getResourceUrl(), $query);
        $vpssArray = $this->getParameterFromResponse($response, 'vpss');

        foreach ($vpssArray as $vpsArray) {
            $vpss[] = new Vps($vpsArray);
        }

        return $vpss;
    }

    public function getByName(string $name): Vps
    {
        return $this->getByIdentifier($name);
    }

    /**
     * @param string $identifier (vps name or vps uuid)
     * @return Vps
     */
    public function getByIdentifier(string $identifier): Vps
    {
        $response = $this->httpClient->get($this->getResourceUrl($identifier));
        $vps      = $this->getParameterFromResponse($response, 'vps');

        return new Vps($vps);
    }

    /**
     * @param string[] $tags
     * @return Vps[]
     */
    public function getByTagNames(array $tags): array
    {
        $tagString = implode(',', $tags);
        $query     = ['tags' => $tagString];
        $response  = $this->httpClient->get($this->getResourceUrl(), $query);
        $vpssArray = $this->getParameterFromResponse($response, 'vpss');

        $vpss = [];
        foreach ($vpssArray as $vpsArray) {
            $vpss[] = new Vps($vpsArray);
        }

        return $vpss;
    }

    /**
     * @param string   $productName
     * @param string   $operatingSystemName
     * @param string[] $addons
     * @param string   $hostname
     * @param string   $availabilityZone
     * @param string   $description
     * @param string   $base64InstallText
     * @param string   $installFlavour
     * @param string   $username
     * @param string[] $sshKeys
     * @param string[] $licenses
     * @param string   $hashedPassword
     */
    public function order(
        string $productName,
        string $operatingSystemName = '',
        array $addons = [],
        string $hostname = '',
        string $availabilityZone = '',
        string $description = '',
        string $base64InstallText = '',
        string $installFlavour = '',
        string $username = '',
        array $sshKeys = [],
        array $licenses = [],
        string $hashedPassword = ''
    ): ResponseInterface {
        $parameters['productName']     = $productName;

        if ($operatingSystemName !== '') {
            $parameters['operatingSystem'] = $operatingSystemName;
        }

        if (!empty($addons)) {
            $parameters['addons'] = $addons;
        }
        if ($hostname !== '') {
            $parameters['hostname'] = $hostname;
        }
        if ($availabilityZone !== '') {
            $parameters['availabilityZone'] = $availabilityZone;
        }
        if ($description !== '') {
            $parameters['description'] = $description;
        }
        if ($base64InstallText !== '') {
            $parameters['base64InstallText'] = $base64InstallText;
        }
        if ($installFlavour !== '') {
            $parameters['installFlavour'] = $installFlavour;
        }
        if ($username !== '') {
            $parameters['username'] = $username;
        }
        if ($hashedPassword !== '') {
            $parameters['hashedPassword'] = $hashedPassword;
        }
        if ($sshKeys !== []) {
            $parameters['sshKeys'] = $sshKeys;
        }
        if ($licenses !== []) {
            $parameters['licenses'] = $licenses;
        }

        return $this->httpClient->post($this->getResourceUrl(), $parameters);
    }

    /**
     * Example array with multiple VPSs
     *
        $vpss = [
            [
                'productName'      => "vps-bladevps-x1",
                'operatingSystem'  => "ubuntu-18.04",
                'addons'           => ["vpsAddon-1-extra-cpu-core"],
                'hostname'         => "",
                'availabilityZone' => "rtm0",
                'description'      => "loadbalancer0",
                'installFlavour'   => "cloudinit",
                'username'         => "kevin",
                'sshKeys'          => ["ssh-rsa AAAAB3NzaC1yc2EAAA..."],
            ],
            [
                'productName'      => "vps-bladevps-x1",
                'operatingSystem'  => "ubuntu-18.04",
                'addons'           => ["vpsAddon-1-extra-cpu-core"],
                'hostname'         => "",
                'availabilityZone' => "ams0",
                'description'      => "loadbalancer1"
            ]
        ];
     *
     * @param mixed[] $vpss
     */
    public function orderMultiple(array $vpss): ResponseInterface
    {
        return $this->httpClient->post($this->getResourceUrl(), ['vpss' => $vpss]);
    }

    /**
     * @param string $vpsName
     * @param string $availabilityZone
     * @param string $targetProductName
     * @param string[] $addons
     * @return ResponseInterface
     */
    public function cloneVps(
        string $vpsName,
        string $availabilityZone = '',
        string $targetProductName = '',
        array $addons = []
    ): ResponseInterface {
        $parameters['vpsName'] = $vpsName;

        if ($availabilityZone !== '') {
            $parameters['availabilityZone'] = $availabilityZone;
        }

        if ($targetProductName !== '') {
            $parameters['targetProductName'] = $targetProductName;
        }

        if ($addons !== []) {
            $parameters['addons'] = $addons;
        }

        return $this->httpClient->post($this->getResourceUrl(), $parameters);
    }

    public function update(Vps $vps): void
    {
        $this->httpClient->put($this->getResourceUrl($vps->getName()), ['vps' => $vps]);
    }

    public function start(string $vpsName): ResponseInterface
    {
        return $this->httpClient->patch($this->getResourceUrl($vpsName), ['action' => 'start']);
    }

    public function stop(string $vpsName): ResponseInterface
    {
        return $this->httpClient->patch($this->getResourceUrl($vpsName), ['action' => 'stop']);
    }

    public function reset(string $vpsName): ResponseInterface
    {
        return $this->httpClient->patch($this->getResourceUrl($vpsName), ['action' => 'reset']);
    }

    public function handover(string $vpsName, string $targetCustomerName): void
    {
        $parameters = [
            'action'             => 'handover',
            'targetCustomerName' => $targetCustomerName
        ];
        $this->httpClient->patch($this->getResourceUrl($vpsName), $parameters);
    }

    public function cancel(string $vpsName, string $endTime = self::CANCELLATION_TIME_END): void
    {
        $this->httpClient->delete($this->getResourceUrl($vpsName), ['endTime' => $endTime]);
    }

    /**
     * $parameters example array
     *
        $parameters = [
            'action'              => "handover",
            'targetCustomerName'  => "example2",
        ];
     *
     * @param mixed[] $parameters
     */
    public function sendPatchRequest(string $vpsName, array $parameters): ResponseInterface
    {
        return $this->httpClient->patch($this->getResourceUrl($vpsName), $parameters);
    }
}
