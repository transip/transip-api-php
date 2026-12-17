<?php

declare(strict_types=1);

namespace Transip\Api\Library\Tests\Entity\Vps;

use PHPUnit\Framework\TestCase;
use Transip\Api\Library\Entity\Vps\Setting;
use Transip\Api\Library\Entity\Vps\SettingValue;

class SettingTest extends TestCase
{
    public function testValueArrayIsHydratedIntoSettingValue(): void
    {
        $setting = new Setting([
            'name'     => 'blockVpsMailPorts',
            'dataType' => 'boolean',
            'readOnly' => false,
            'value'    => [
                'valueBoolean' => true,
                'valueString'  => '',
            ],
        ]);

        $value = $setting->getValue();

        $this->assertInstanceOf(SettingValue::class, $value);
        $this->assertTrue($value->getValueBoolean());
        $this->assertSame('', $value->getValueString());
    }

    public function testExistingSettingValueInstanceIsPreserved(): void
    {
        $settingValue = new SettingValue([
            'valueBoolean' => false,
            'valueString'  => 'allow',
        ]);
        $setting = new Setting([
            'name'     => 'mailPolicy',
            'dataType' => 'string',
            'readOnly' => true,
            'value'    => $settingValue,
        ]);

        $this->assertSame($settingValue, $setting->getValue());
        $this->assertSame('allow', $setting->getValue()->getValueString());
    }
}
