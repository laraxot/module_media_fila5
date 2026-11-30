<?php

declare(strict_types=1);

namespace Modules\Media\Tests\Unit\Actions\Ffmpeg;

<<<<<<< HEAD
use Modules\Media\Actions\Ffmpeg\ResolveMediaExporterAction;
=======
use Modules\Media\Actions\Ffmpeg\GetMediaExporterAction;
>>>>>>> laraxot/dev
use Modules\Media\Tests\TestCase;
use PHPUnit\Framework\Assert;
use ProtoneMedia\LaravelFFMpeg\Exporters\MediaExporter;
use RuntimeException;

uses(TestCase::class)->group('no-media-db');

describe('MediaExporterResolver', function (): void {
    it('returns the value unchanged when it is already a MediaExporter', function (): void {
        $exporter = \Mockery::mock(MediaExporter::class);

<<<<<<< HEAD
        Assert::assertSame($exporter, app(ResolveMediaExporterAction::class)->execute($exporter));
    });

    it('rejects a value that is not a MediaExporter', function (): void {
        try {
            app(ResolveMediaExporterAction::class)->execute('non-un-exporter');
=======
        Assert::assertSame($exporter, app(GetMediaExporterAction::class)->execute($exporter));
    })->group('RESOLVE-MEDIA-EXPORTER-INV-1');

    it('rejects a value that is not a MediaExporter', function (): void {
        try {
            app(GetMediaExporterAction::class)->execute('non-un-exporter');
>>>>>>> laraxot/dev
            Assert::fail('Expected RuntimeException was not thrown.');
        } catch (RuntimeException $exception) {
            Assert::assertStringContainsString('MediaExporter', $exception->getMessage());
        }
<<<<<<< HEAD
    });

    it('names the received type in the error message for an object', function (): void {
        try {
            app(ResolveMediaExporterAction::class)->execute(new \stdClass);
=======
    })->group('RESOLVE-MEDIA-EXPORTER-INV-2');

    it('names the received type in the error message for an object', function (): void {
        try {
            app(GetMediaExporterAction::class)->execute(new \stdClass);
>>>>>>> laraxot/dev
            Assert::fail('Expected RuntimeException was not thrown.');
        } catch (RuntimeException $exception) {
            Assert::assertStringContainsString('stdClass', $exception->getMessage());
        }
<<<<<<< HEAD
    });

    it('names the received type in the error message for a scalar', function (): void {
        try {
            app(ResolveMediaExporterAction::class)->execute(42);
=======
    })->group('RESOLVE-MEDIA-EXPORTER-INV-2');

    it('names the received type in the error message for a scalar', function (): void {
        try {
            app(GetMediaExporterAction::class)->execute(42);
>>>>>>> laraxot/dev
            Assert::fail('Expected RuntimeException was not thrown.');
        } catch (RuntimeException $exception) {
            Assert::assertStringContainsString('int', $exception->getMessage());
        }
<<<<<<< HEAD
    });

    it('rejects null', function (): void {
        try {
            app(ResolveMediaExporterAction::class)->execute(null);
=======
    })->group('RESOLVE-MEDIA-EXPORTER-INV-2');

    it('rejects null', function (): void {
        try {
            app(GetMediaExporterAction::class)->execute(null);
>>>>>>> laraxot/dev
            Assert::fail('Expected RuntimeException was not thrown.');
        } catch (RuntimeException $exception) {
            Assert::assertStringContainsString('null', $exception->getMessage());
        }
<<<<<<< HEAD
    });
=======
    })->group('RESOLVE-MEDIA-EXPORTER-INV-2');
>>>>>>> laraxot/dev
});
