<?php
declare(strict_types=1);

namespace Tropa\Handler;

use Psr\Http\Server\RequestHandlerInterface;
use Tropa\Model\LanternaTable;

abstract class AbstractLanternaHandler implements RequestHandlerInterface
{
    public function __construct(protected LanternaTable $lanternaTable)
    {
    }
}
