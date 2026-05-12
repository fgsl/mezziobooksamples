<?php
declare(strict_types=1);

namespace Tropa\Handler;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Laminas\Diactoros\Response\JsonResponse;

class SetorDeleteAction extends AbstractSetorHandler
{
    public function handle(ServerRequestInterface $request): ResponseInterface
    {
    	$codigo = (int) $request->getAttribute('codigo');
        $result = $this->setorTable->deleteModel($codigo);
        $response = ['deleted' => (bool) $result];
        return new JsonResponse($response);
    }
}
