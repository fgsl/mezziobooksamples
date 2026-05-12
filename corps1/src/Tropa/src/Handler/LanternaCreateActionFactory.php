<?php
declare(strict_types=1);

namespace Tropa\Handler;

use Psr\Container\ContainerInterface;
use Tropa\Model\LanternaTable;

class LanternaCreateActionFactory
{
    public function __invoke(ContainerInterface $container) : LanternaCreateAction
    {   	     
        return new LanternaCreateAction($container->get(LanternaTable::class));
    }
}
