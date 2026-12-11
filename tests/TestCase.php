<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Tests;

use Bjnstnkvc\MailComponents\Tests\Concerns\LoadsThePackage;
use Orchestra\Testbench\TestCase as Testbench;

abstract class TestCase extends Testbench
{
    use LoadsThePackage;
}
