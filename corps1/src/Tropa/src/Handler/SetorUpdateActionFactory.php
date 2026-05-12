<?php
declare(strict_types=1);

namespace Tropa\Handler;

use Psr\Container\ContainerInterface;
use Tropa\Model\SetorTable;

class SetorUpdateActionFactory
{
    public function __invoke(ContainerInterface $container) : SetorUpdateAction
    {
        return new SetorUpdateAction($container->get(SetorTable::class));
    }
}
