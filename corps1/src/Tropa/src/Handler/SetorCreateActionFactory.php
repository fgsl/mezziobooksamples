<?php
declare(strict_types=1);

namespace Tropa\Handler;

use Psr\Container\ContainerInterface;
use Tropa\Model\SetorTable;

class SetorCreateActionFactory
{
    public function __invoke(ContainerInterface $container) : SetorCreateAction
    {        
        return new SetorCreateAction($container->get(SetorTable::class));
    }
}
