<?php
declare(strict_types=1);

namespace Tropa\Handler;

use Psr\Http\Server\RequestHandlerInterface;
use Tropa\Model\SetorTable;

abstract class AbstractSetorHandler implements RequestHandlerInterface
{
    public function __construct(protected SetorTable $setorTable)
    {
    }
}
