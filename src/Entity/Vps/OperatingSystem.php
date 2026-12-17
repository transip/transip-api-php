<?php

namespace Transip\Api\Library\Entity\Vps;

use Transip\Api\Library\Entity\AbstractEntity;

class OperatingSystem extends AbstractEntity
{
    public const INSTALL_FLAVOUR_INSTALLER      = 'installer';
    public const INSTALL_FLAVOUR_PREINSTALLABLE = 'preinstallable';
    public const INSTALL_FLAVOUR_CLOUDINIT      = 'cloudinit';

    /**
     * @var string $name
     */
    protected $name;

    /**
     * @var string $description
     */
    protected $description;

    /**
     * @var string $baseName
     */
    protected $baseName;

    /**
     * @var string $version
     */
    protected $version;

    /**
     * @var int $price
     */
    protected $price;

    /**
     * @var string[]
     */
    protected $installFlavours = [];

    /**
     * @var LicenseProduct[]
     */
    protected $licenses = [];

    /**
     * @var bool|null
     */
    protected $isPreinstallableImage;

    /**
     * @var string[]
     */
    protected $installFields = [];

    /**
     * @var boolean
     */
    protected $isDefault = false;

    /**
     * @var OperatingSystemAssets|null
     */
    protected $assets;

    /**
     * @param mixed[] $valueArray
     */
    public function __construct(array $valueArray = [])
    {
        $licenses = $valueArray['licenses'] ?? [];
        foreach ($licenses as $license) {
            $this->licenses[] = new LicenseProduct($license);
        }
        unset($valueArray['licenses']);
        $assets = $valueArray['assets'] ?? null;
        if ($assets !== null) {
            $this->assets = new OperatingSystemAssets($assets);
        }
        unset($valueArray['assets']);
        parent::__construct($valueArray);
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    /**
     * @deprecated use getInstallFlavours() instead
     * @return bool
     */
    public function isPreinstallableImage(): bool
    {
        if ($this->isPreinstallableImage !== null) {
            return (bool) $this->isPreinstallableImage;
        }

        return in_array(self::INSTALL_FLAVOUR_PREINSTALLABLE, $this->getInstallFlavours(), true);
    }

    public function getBaseName(): string
    {
        return $this->baseName;
    }

    public function getVersion(): string
    {
        return $this->version;
    }

    public function getPrice(): int
    {
        return $this->price;
    }

    /**
     * @return string[]
     */
    public function getInstallFlavours(): array
    {
        return $this->installFlavours;
    }

    /**
     * @return LicenseProduct[]
     */
    public function getLicenses(): array
    {
        return $this->licenses;
    }

    /**
     * @return string[]
     */
    public function getInstallFields(): array
    {
        return $this->installFields;
    }

    public function getIsDefault(): bool
    {
        return $this->isDefault;
    }

    public function getAssets(): ?OperatingSystemAssets
    {
        return $this->assets;
    }
}
