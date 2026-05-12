<?php
declare(strict_types=1);

namespace Tropa\Handler;

use Psr\Container\ContainerInterface;
use Tropa\Model\LanternaTable;

class LanternaDeleteActionFactory
{
    public function __invoke(ContainerInterface $container) : LanternaDeleteAction
    {
        return new LanternaDeleteAction($container->get(LanternaTable::class));
    }
}
