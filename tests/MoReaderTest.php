<?php

declare(strict_types = 1);

/* The contents of this file is free and unencumbered software released into the
 * public domain.
 * For more information, please refer to <http://unlicense.org/>
 */
namespace Wdes\phpI18nL10n\Tests;

use Exception;
use PHPUnit\Framework\TestCase;
use Wdes\phpI18nL10n\plugins\MoReader;
use stdClass;

/**
 * @author William Desportes <williamdes@wdes.fr>
 * @license Unlicense
 */
class MoReaderTest extends TestCase
{
    /**
     * @var string
     */
    public static $dir = __DIR__ . DIRECTORY_SEPARATOR . 'data' . DIRECTORY_SEPARATOR;

    /**
     * test Instance
     *
     */
    public function testInstance(): void
    {
        $moReader = new MoReader();
        $this->assertInstanceOf(MoReader::class, $moReader);
    }

    /**
     * test read file
     * @depends testInstance
     */
    public function testReadFile(): void
    {
        $moReader = new MoReader();
        $data = $moReader->readFile(self::$dir . 'account-manager-en.mo');
        $this->assertInstanceOf(stdClass::class, $data);
        //echo \json_encode($data, JSON_PRETTY_PRINT);
        $data = $moReader->readFile(self::$dir . 'account-manager-fr.mo');
        $this->assertInstanceOf(stdClass::class, $data);
        //echo \json_encode($data, JSON_PRETTY_PRINT);
        $data = $moReader->readFile(self::$dir . 'fr_FR.mo');
        $this->assertInstanceOf(stdClass::class, $data);
        //echo \json_encode($data, JSON_PRETTY_PRINT);
        $data = $moReader->readFile(self::$dir . 'plurals1.mo');
        $this->assertInstanceOf(stdClass::class, $data);
        //echo \json_encode($data, JSON_PRETTY_PRINT);
    }

    /**
     * test read invalid file
     * @depends testInstance
     */
    public function testReadInvalidFile(): void
    {
        $moReader = new MoReader();
        $fileName = self::$dir . 'account-manager-ru.mo';
        $this->expectException(Exception::class);
        $this->expectExceptionMessage($fileName . ' does not exist.');
        $this->expectExceptionCode(0);
        $moReader->readFile($fileName);
    }

    /**
     * test translate
     * @depends testInstance
     */
    public function testTranslate(): void
    {
        $moReader = new MoReader();
        $data = $moReader->readFile(self::$dir . 'abc.mo');
        $this->assertInstanceOf(stdClass::class, $data);
        $this->assertSame('Traduis ça', $moReader->__('Translate this'));
        $this->assertSame('Traduis ça', $moReader->dnpgettext('', '', 'Translate this', '', 0));
        $this->assertSame('Traduis ça', $moReader->ngettext('Translate this', 'Translate this', 1));
        $this->assertSame('Traduis ça', $moReader->ngettext('Translate this', 'Translate this', 2));
        $this->assertSame('Traduis ça', $moReader->dngettext('Translate this', 'Translate this', 'Translate this', 2));
        $this->assertSame('Traduis ça', $moReader->npgettext('Translate this', 'Translate this', 'Translate this', 1));
        $this->assertSame('Traduis ça', $moReader->npgettext('Translate this', 'Translate this', 'Translate this', 2));
        $this->assertSame('Traduis ça', $moReader->dgettext('', 'Translate this'));
        $this->assertSame('Traduis ça', $moReader->dpgettext('', '', 'Translate this'));
    }

    public function testDngettextSelectsPluralTranslation(): void
    {
        $moReader = new MoReader();
        $moReader->setTranslations(
            [
                'file' => 'fichier',
                'files' => 'fichiers',
            ]
        );

        $this->assertSame('fichier', $moReader->dngettext('messages', 'file', 'files', 1));
        $this->assertSame('fichiers', $moReader->dngettext('messages', 'file', 'files', 2));
        $this->assertSame('fichier', $moReader->dngettext('messages', 'file', 'files', 0));
    }

    public function testDngettextFallsBackToPluralMessageId(): void
    {
        $moReader = new MoReader();

        $this->assertSame('file', $moReader->dngettext('messages', 'file', 'files', 1));
        $this->assertSame('files', $moReader->dngettext('messages', 'file', 'files', 2));
    }

    public function testContextAwareTranslation(): void
    {
        $moReader = new MoReader();
        $moReader->setTranslations(
            [
                'Open' => 'Ouvrir',
                "verb\x04Open" => 'Ouvrir le fichier',
                "adjective\x04Open" => 'Ouvert',
                "empty\x04Open" => '',
            ]
        );

        $this->assertSame('Ouvrir le fichier', $moReader->pgettext('verb', 'Open'));
        $this->assertSame('Ouvert', $moReader->pgettext('adjective', 'Open'));
        $this->assertSame('', $moReader->pgettext('empty', 'Open'));
        $this->assertSame('Ouvrir le fichier', $moReader->dpgettext('messages', 'verb', 'Open'));
        $this->assertSame('Ouvert', $moReader->dpgettext('messages', 'adjective', 'Open'));
        $this->assertSame('Ouvrir', $moReader->gettext('Open'));
    }

    public function testContextAwareTranslationFallback(): void
    {
        $moReader = new MoReader();
        $moReader->setTranslations(['Open' => 'Ouvrir']);

        $this->assertSame('Ouvrir', $moReader->pgettext('unknown', 'Open'));
        $this->assertSame('Ouvrir', $moReader->pgettext('', 'Open'));
        $this->assertSame('Ouvrir', $moReader->dpgettext('messages', 'unknown', 'Open'));
        $this->assertSame('Close', $moReader->pgettext('unknown', 'Close'));
        $this->assertSame('Close', $moReader->dpgettext('messages', 'unknown', 'Close'));
    }

}
