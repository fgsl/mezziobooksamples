<?php
declare(strict_types=1);

namespace Tropa\Handler;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Laminas\Diactoros\Response\JsonResponse;

class SetorHandler extends AbstractSetorHandler
{
    public function handle(ServerRequestInterface $request): ResponseInterface
    {
    	$codigo = (int) $request->getAttribute('codigo');
    	if ($codigo == 0) 
    	{
    		$setores = $this->setorTable->fetchAll();
    		$response = [];
    		foreach($setores as $setor){
    			$response[] = $setor;
    		}    		
    	} else {
    		$response = $this->setorTable->getModel($codigo);
    	}
        return new JsonResponse($response);
    }
}
