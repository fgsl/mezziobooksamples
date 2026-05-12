<?php
declare(strict_types=1);

namespace Tropa\Handler;

use Psr\Container\ContainerInterface;
use Tropa\Model\SetorTable;

class SetorHandlerFactory
{
    public function __invoke(ContainerInterface $container) : SetorHandler
    {
        return new SetorHandler($container->get(SetorTable::class));
    }
}
