<?php
declare(strict_types=1);

namespace Frontend\Handler;

use Mezzio\Template\TemplateRendererInterface;
use Psr\Container\ContainerInterface;

class SetorHandlerFactory
{
    public function __invoke(ContainerInterface $container) : SetorHandler
    {
    	$backendUrl = $container->get('config')['backendUrl'];
        return new SetorHandler($container->get(TemplateRendererInterface::class), $backendUrl);
    }
}
