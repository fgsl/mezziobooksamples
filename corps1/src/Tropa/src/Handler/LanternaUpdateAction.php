<?php
declare(strict_types=1);

namespace Tropa\Handler;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Tropa\Model\Lanterna;
use Laminas\Diactoros\Response\JsonResponse;

class LanternaUpdateAction extends AbstractLanternaHandler
{
    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $data = $request->getParsedBody();
        $data['codigo'] = (int) $request->getAttribute('codigo');
        $lanterna = Lanterna::createFromData($data);
        $result = $this->lanternaTable->saveModel($lanterna);
        $response = ['updated' => (bool) $result];
        return new JsonResponse($response);
    }	
}
