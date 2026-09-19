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

use Mactronique\TeleReleve\Compteur\Releve;
use PHPUnit\Framework\TestCase;

class ReleveTest extends TestCase
{
    public function testMakeFromDataInitializesReleve(): void
    {
        $releve = Releve::makeFromData('CBEMM', []);

        self::assertInstanceOf(Releve::class, $releve);
        self::assertEmpty($releve->index());
        self::assertInstanceOf(\DateTimeImmutable::class, $releve->at());
    }

    public function testDescribeReturnsOneLinePerData(): void
    {
        $releve = Releve::makeFromData('CBEMM', [
            'ADCO' => 'test',
            'OPTARIF' => 'HC..',
            'ISOUSC' => '60',
            'HCHC' => '001498178',
            'HCHP' => '007400125',
            'IINST' => '002',
            'IMAX' => '043',
            'PAPP' => '00500',
        ]);

        $result = $releve->describe();

        self::assertCount(8, $result);
    }
}
