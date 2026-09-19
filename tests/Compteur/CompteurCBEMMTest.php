<?php

declare(strict_types=1);
/**
 * This file is part of Mactronique EDF TeleReleve package.
 *
 * @author Jean-Baptiste Nahan <jbnahan@gmail.com>
 * @copyright 2016 - Jean-Baptiste Nahan
 * @license MIT
 */

namespace Mactronique\TeleReleve\Tests\Compteur;

use Mactronique\TeleReleve\Compteur\CompteurCBEMM;
use Mactronique\TeleReleve\Compteur\CompteurException;
use Mactronique\TeleReleve\Compteur\Releve;
use PHPUnit\Framework\TestCase;

class CompteurCBEMMTest extends TestCase
{
    public function testMakeFromDevicePathReturnsCompteurCBEMM(): void
    {
        $compteur = CompteurCBEMM::makeFromDevicePath('/dev/tty1');

        self::assertInstanceOf(CompteurCBEMM::class, $compteur);
    }

    public function testReadThrowsExceptionWhenDeviceDoesNotExist(): void
    {
        $compteur = CompteurCBEMM::makeFromDevicePath('/dev/does-not-exist-tty');

        $this->expectException(CompteurException::class);

        $compteur->read();
    }

    public function testReadReturnsReleveWhenDeviceExists(): void
    {
        $compteur = CompteurCBEMM::makeFromDevicePath(\dirname(__DIR__).'/fixtures/datas.bin');

        $releve = $compteur->read();

        self::assertInstanceOf(Releve::class, $releve);
    }
}
