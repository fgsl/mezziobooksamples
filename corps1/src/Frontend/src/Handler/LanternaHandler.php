<?php
declare(strict_types=1);

namespace Frontend\Handler;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Laminas\Diactoros\Response\HtmlResponse;
use Mezzio\Template\TemplateRendererInterface;
use Fgsl\Rest\Rest;
use Mezzio\Router\RouteResult;
use Frontend\Form\Lanterna as LanternaForm;

class LanternaHandler implements RequestHandlerInterface
{
    /**
     * @var TemplateRendererInterface
     */
    private $renderer;
    private $backendUrl;

    public function __construct(TemplateRendererInterface $renderer, string $backendUrl)
    {
        $this->renderer = $renderer;	
        $this->backendUrl = $backendUrl;
    }

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $routeResult = $request->getAttribute(RouteResult::class);
        $routeName = $routeResult->getMatchedRouteName();    

        $rest = new Rest();
        if ($routeName == 'frontend.lanterna.create'){
            $response = $rest->doGet([], $this->backendUrl . '/tropa/setor', 200);
            $setores = json_decode($response);
        	$form = new LanternaForm('lanterna',['setores'=>$setores]);
        	$form->get('submit')->setValue('Cadastrar');
        	return new HtmlResponse($this->renderer->render(
        		'frontend::lanterna-edit',
        		['form' => $form,'title' => 'Incluir Lanterna','backendUrl' => $this->backendUrl]
        	));
        }
        if ($routeName == 'frontend.lanterna.update'){
            $response = $rest->doGet([], $this->backendUrl . '/tropa/setor', 200);
            $setores = json_decode($response);        
        	$codigo = $request->getAttribute('codigo');
            $response = $rest->doGet([], $this->backendUrl . '/tropa/lanterna/' . $codigo, 200);        
        	$form = new LanternaForm('lanterna',['setores'=>$setores]);
        	$form->setData((array)json_decode($response));
        	$form->get('submit')->setValue('Atualizar');
        	return new HtmlResponse($this->renderer->render(
        		'frontend::lanterna-edit',
        		['form' => $form, 'title' => 'Alterar Lanterna','backendUrl' => $this->backendUrl]
        	));
        }
        if ($routeName == 'frontend.lanterna.delete'){
			$codigo = $request->getAttribute('codigo');
            $response = $rest->doDelete([], $this->backendUrl . '/tropa/lanterna/' . $codigo, 200);        
        }    
        $response = $rest->doGet([], $this->backendUrl . '/tropa/lanterna', 200);
        if (str_contains($response,'ERROR'))
        {
        	return new HtmlResponse($this->renderer->render(
            	'app::error',
            	['status' => 500, 'reason' => 'backend unavailable']
        ));
        }
		$lanternas = json_decode($response);
        return new HtmlResponse($this->renderer->render(
            'frontend::lanterna',
            ['models' => $lanternas]
        ));
    }
}
