<?php
declare(strict_types=1);

namespace Frontend\Handler;

use Mezzio\Template\TemplateRendererInterface;
use Psr\Container\ContainerInterface;

class LanternaHandlerFactory
{
    public function __invoke(ContainerInterface $container) : LanternaHandler
    {
    	$backendUrl = $container->get('config')['backendUrl'];
        return new LanternaHandler($container->get(TemplateRendererInterface::class), $backendUrl);
    }
}
