<?php
declare(strict_types=1);

namespace Tropa\Handler;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Laminas\Diactoros\Response\JsonResponse;
use Mezzio\Router\RouteResult;

class LanternaHandler extends AbstractLanternaHandler
{
    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $routeResult = $request->getAttribute(RouteResult::class);
        $routeName = $routeResult->getMatchedRouteName();    
        if ($routeName == 'lanterna.get.last'){
            $response = $this->lanternaTable->getLast();
            return new JsonResponse($response);
        }
    
    	$codigo = (int) $request->getAttribute('codigo');
    	if ($codigo == 0) 
    	{
    		$lanternas = $this->lanternaTable->fetchAll();
    		$response = [];
    		foreach($lanternas as $lanterna){
    			$response[] = $lanterna;
    		}    		
    	} else {
    		$response = $this->lanternaTable->getModel($codigo);
    	}
        return new JsonResponse($response);
    }
}
