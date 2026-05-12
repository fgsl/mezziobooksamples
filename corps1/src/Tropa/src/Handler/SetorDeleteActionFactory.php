<?php
declare(strict_types=1);

namespace Tropa\Handler;

use Psr\Container\ContainerInterface;
use Tropa\Model\SetorTable;

class SetorDeleteActionFactory
{
    public function __invoke(ContainerInterface $container) : SetorDeleteAction
    {
        return new SetorDeleteAction($container->get(SetorTable::class));
    }
}
