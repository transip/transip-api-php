<?php

namespace Transip\Api\Library\Entity\Vps;

use Transip\Api\Library\Entity\AbstractEntity;

class OperatingSystemAssets extends AbstractEntity
{
    /** @var string */
    protected $normalColorUrl = '';

    /** @var string */
    protected $darkColorUrl = '';

    /** @var string */
    protected $normalMonochromeUrl = '';

    /** @var string */
    protected $darkMonochromeUrl = '';

    public function getNormalColorUrl(): string
    {
        return $this->normalColorUrl;
    }

    public function getDarkColorUrl(): string
    {
        return $this->darkColorUrl;
    }

    public function getNormalMonochromeUrl(): string
    {
        return $this->normalMonochromeUrl;
    }

    public function getDarkMonochromeUrl(): string
    {
        return $this->darkMonochromeUrl;
    }
}
