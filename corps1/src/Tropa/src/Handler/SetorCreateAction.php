<?php
declare(strict_types=1);

namespace Tropa\Handler;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Tropa\Model\Setor;
use Laminas\Diactoros\Response\JsonResponse;

class SetorCreateAction extends AbstractSetorHandler
{
    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $data = $request->getParsedBody();
        $setor = Setor::createFromData($data);
        $result = $this->setorTable->saveModel($setor);
        $response = ['inserted' => (bool) $result];
        return new JsonResponse($response);
    }
}
