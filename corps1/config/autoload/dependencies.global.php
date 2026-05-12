<?php
declare(strict_types=1);

use Laminas\Db\Adapter\AdapterServiceFactory;
use Laminas\Db\ResultSet\ResultSet;
use Laminas\Db\TableGateway\TableGateway;
use Tropa\Model\Setor;
use Tropa\Model\SetorTable;
use Tropa\Model\Lanterna;
use Tropa\Model\LanternaTable;

return [
    // Provides application-wide services.
    // We recommend using fully-qualified class names whenever possible as
    // service names.
    'dependencies' => [
        // Use 'aliases' to alias a service name to another service. The
        // key is the alias name, the value is the service to which it points.
        'aliases' => [
            // Fully\Qualified\ClassOrInterfaceName::class => Fully\Qualified\ClassName::class,
        ],
        // Use 'invokables' for constructor-less services, or services that do
        // not require arguments to the constructor. Map a service name to the
        // class name.
        'invokables' => [
            // Fully\Qualified\InterfaceName::class => Fully\Qualified\ClassName::class,
        ],
        // Use 'factories' for services provided by callbacks/factory classes.
        'factories' => [
            // Fully\Qualified\ClassName::class => Fully\Qualified\FactoryName::class,
            'DbAdapter' => AdapterServiceFactory::class,
             SetorTable::class =>  function($sm) {
                $tableGateway = $sm->get('SetorTableGateway');
                $table = new SetorTable($tableGateway);
                return $table;
             },
             'SetorTableGateway' => function ($sm) {
                $dbAdapter = $sm->get('DbAdapter');
                $resultSetPrototype = new ResultSet();
                $resultSetPrototype->setArrayObjectPrototype(new Setor());
                return new TableGateway('setor', $dbAdapter, null, $resultSetPrototype);
             },
             LanternaTable::class =>  function($sm) {
                $tableGateway = $sm->get('LanternaTableGateway');
                $table = new LanternaTable($tableGateway);
                return $table;
             },
             'LanternaTableGateway' => function ($sm) {
                $dbAdapter = $sm->get('DbAdapter');
                $resultSetPrototype = new ResultSet();
                $resultSetPrototype->setArrayObjectPrototype(new Lanterna());
                return new TableGateway('lanterna', $dbAdapter, null, $resultSetPrototype);
             }                        
        ],        
    ],
];
