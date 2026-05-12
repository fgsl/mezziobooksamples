<?php
declare(strict_types=1);

namespace Tropa\Handler;

use Psr\Container\ContainerInterface;
use Tropa\Model\LanternaTable;

class LanternaUpdateActionFactory
{
    public function __invoke(ContainerInterface $container) : LanternaUpdateAction
    {
        return new LanternaUpdateAction($container->get(LanternaTable::class));
    }
}
