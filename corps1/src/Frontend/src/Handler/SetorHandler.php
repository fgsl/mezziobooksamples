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
use Frontend\Form\Setor as SetorForm;

class SetorHandler implements RequestHandlerInterface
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

        if ($routeName == 'frontend.setor.create'){
        	$form = new SetorForm();
        	$form->get('submit')->setValue('Cadastrar');
        	return new HtmlResponse($this->renderer->render(
        		'frontend::setor-edit',
        		['form' => $form,'title' => 'Incluir setor','backendUrl' => $this->backendUrl]
        	));
        }
        $rest = new Rest();
        if ($routeName == 'frontend.setor.update'){
        	$codigo = $request->getAttribute('codigo');
            $response = $rest->doGet([], $this->backendUrl . '/tropa/setor/' . $codigo, 200);        
        	$form = new SetorForm();
        	$form->setData((array)json_decode($response));
        	$form->get('submit')->setValue('Atualizar');
        	return new HtmlResponse($this->renderer->render(
        		'frontend::setor-edit',
        		['form' => $form, 'title' => 'Alterar setor','backendUrl' => $this->backendUrl]
        	));
        }
        if ($routeName == 'frontend.setor.delete'){
			$codigo = $request->getAttribute('codigo');
            $response = $rest->doDelete([], $this->backendUrl . '/tropa/setor/' . $codigo, 200);        
        }    
        $response = $rest->doGet([], $this->backendUrl . '/tropa/setor', 200);
        if (str_contains($response,'ERROR'))
        {
        	return new HtmlResponse($this->renderer->render(
            	'app::error',
            	['status' => 500, 'reason' => 'backend unavailable']
        ));
        }
		$setores = json_decode($response);
        return new HtmlResponse($this->renderer->render(
            'frontend::setor',
            ['models' => $setores]
        ));
    }
}
