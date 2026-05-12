<?php
declare(strict_types=1);

namespace Tropa\Handler;

use Psr\Container\ContainerInterface;
use Tropa\Model\LanternaTable;

class LanternaHandlerFactory
{
    public function __invoke(ContainerInterface $container) : LanternaHandler
    {
        return new LanternaHandler($container->get(LanternaTable::class));
    }
}
