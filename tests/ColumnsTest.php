<?php

declare(strict_types=1);

use SilverStripe\Dev\SapphireTest;

class ColumnsTest extends SapphireTest
{
    protected $usesDatabase = false;

    protected $requiredExtensions = [];

    public function TestDevBuild()
    {
        $exitStatus = shell_exec('php vendor/bin/sake dev/build flush=all  > dev/null; echo $?');
        $this->assertEquals(0, $exitStatus);
    }
}
