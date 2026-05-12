<?php

declare(strict_types=1);

use App\Handler\HomePageHandler;
use App\Handler\PingHandler;
use Mezzio\Application;
use Mezzio\MiddlewareFactory;
use Psr\Container\ContainerInterface;
use Tropa\Handler\SetorHandler;
use Frontend\Handler\SetorHandler as FrontendSetorHandler;
use Tropa\Handler\SetorCreateAction;
use Tropa\Handler\SetorUpdateAction;
use Tropa\Handler\SetorDeleteAction;
use Frontend\Handler\LanternaHandler as FrontendLanternaHandler;
use Tropa\Handler\LanternaHandler;
use Tropa\Handler\LanternaCreateAction;
use Tropa\Handler\LanternaUpdateAction;
use Tropa\Handler\LanternaDeleteAction;

/**
 * laminas-router route configuration
 *
 * @see https://docs.laminas.dev/laminas-router/
 *
 * Setup routes with a single request method:
 *
 * $app->get('/', App\Handler\HomePageHandler::class, 'home');
 * $app->post('/album', App\Handler\AlbumCreateHandler::class, 'album.create');
 * $app->put('/album/:id', App\Handler\AlbumUpdateHandler::class, 'album.put');
 * $app->patch('/album/:id', App\Handler\AlbumUpdateHandler::class, 'album.patch');
 * $app->delete('/album/:id', App\Handler\AlbumDeleteHandler::class, 'album.delete');
 *
 * Or with multiple request methods:
 *
 * $app->route('/contact', App\Handler\ContactHandler::class, ['GET', 'POST', ...], 'contact');
 *
 * Or handling all request methods:
 *
 * $app->route('/contact', App\Handler\ContactHandler::class)->setName('contact');
 *
 * or:
 *
 * $app->route(
 *     '/contact',
 *     App\Handler\ContactHandler::class,
 *     Mezzio\Router\Route::HTTP_METHOD_ANY,
 *     'contact'
 * );
 */

return static function (Application $app, MiddlewareFactory $factory, ContainerInterface $container): void {
    $app->get('/', HomePageHandler::class, 'home');
    $app->get('/api/ping', PingHandler::class, 'api.ping');
    $app->get('/tropa/setor/:codigo', SetorHandler::class, 'setor.get');
    $app->get('/tropa/setor', SetorHandler::class, 'setor.get.all');
    $app->get('/frontend/setor', FrontendSetorHandler::class, 'frontend.setor.get');
    $app->get('/frontend/setor/edit', FrontendSetorHandler::class, 'frontend.setor.create');
    $app->get('/frontend/setor/edit/:codigo', FrontendSetorHandler::class, 'frontend.setor.update');
    $app->get('/frontend/setor/delete/:codigo', FrontendSetorHandler::class, 'frontend.setor.delete');         
    $app->post('/tropa/setor', SetorCreateAction::class, 'setor.post'); 
    $app->put('/tropa/setor/:codigo', SetorUpdateAction::class, 'setor.put');         
    $app->delete('/tropa/setor/:codigo', SetorDeleteAction::class, 'setor.delete');
    $app->get('/frontend/lanterna', FrontendLanternaHandler::class, 'frontend.lanterna.get');
    $app->get('/frontend/lanterna/edit', FrontendLanternaHandler::class, 'frontend.lanterna.create');
    $app->get('/frontend/lanterna/edit/:codigo', FrontendLanternaHandler::class, 'frontend.lanterna.update');
    $app->get('/frontend/lanterna/delete/:codigo', FrontendLanternaHandler::class, 'frontend.lanterna.delete');
    $app->get('/tropa/lanterna/:codigo', LanternaHandler::class, 'lanterna.get');
    $app->get('/tropa/lanterna', LanternaHandler::class, 'lanterna.get.all');
    $app->post('/tropa/lanterna', LanternaCreateAction::class, 'lanterna.post'); 
    $app->put('/tropa/lanterna/:codigo', LanternaUpdateAction::class, 'lanterna.put');         
    $app->delete('/tropa/lanterna/:codigo', LanternaDeleteAction::class, 'lanterna.delete');
    $app->get('/tropa/lanterna/last', LanternaHandler::class, 'lanterna.get.last');
};
