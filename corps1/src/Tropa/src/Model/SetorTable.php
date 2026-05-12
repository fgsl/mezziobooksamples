<?php
namespace Tropa\Model;

use Laminas\Db\TableGateway\TableGatewayInterface;
use Laminas\Db\ResultSet\ResultSetInterface;

class SetorTable
{
    private TableGatewayInterface $tableGateway;
    
    private string $keyName = 'codigo';
    
    public function __construct(TableGatewayInterface $tableGateway)
    {
        $this->tableGateway = $tableGateway;
    }

    public function fetchAll(): ResultSetInterface
    {
        $resultSet = $this->tableGateway->select();
        return $resultSet;
    }

    public function getModel(mixed $keyValue): Setor
    {
        $rowset = $this->tableGateway->select([
            $this->keyName => $keyValue
        ]);
        if ($rowset->count()>0){
            $row = $rowset->current();
        } else {
            $row = new Setor();
        }       
        
        return $row;
    }
    
    public function saveModel(Setor $setor): int
    {
        $data = [
            'nome' => $setor->nome
        ];
        $codigo = $setor->codigo;
        if (empty($this->getModel($codigo)->codigo)) {
            $data['codigo'] = $codigo;
            return $this->tableGateway->insert($data);
        } else {
            return $this->tableGateway->update($data, [
                'codigo' => $codigo
            ]);
        }
    }
    
    public function deleteModel(mixed $keyValue): int
    {
        return $this->tableGateway->delete([
            $this->keyName => $keyValue
        ]);
    }
}
    
