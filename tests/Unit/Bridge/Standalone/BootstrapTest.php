<?php

declare(strict_types=1);

namespace MakinaCorpus\DbToolsBundle\Tests\Unit\Bridge\Standalone;

use MakinaCorpus\DbToolsBundle\Bridge\Standalone\Bootstrap;
use PHPUnit\Framework\TestCase;

class BootstrapTest extends TestCase
{
    public function testCreateApplicationRegistersCommands(): void
    {
        $application = Bootstrap::createApplication();

        self::assertTrue($application->has('anonymization:run'));
        self::assertTrue($application->has('anonymize'));
        self::assertTrue($application->has('database:backup'));
        self::assertTrue($application->has('stats'));
    }
}
