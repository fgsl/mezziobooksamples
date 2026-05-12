<?php
namespace Tropa\Model;

use Laminas\Db\TableGateway\TableGatewayInterface;
use Laminas\Db\ResultSet\ResultSetInterface;
use Laminas\Db\Sql\Select;

class LanternaTable
{
    private TableGatewayInterface $tableGateway;
    
    private string $keyName = 'codigo';
    
    public function __construct(TableGatewayInterface $tableGateway)
    {
        $this->tableGateway = $tableGateway;
    }

    public function fetchAll(): ResultSetInterface
    {
        $select = new Select();
        $select->from('lanterna')
        ->columns(['codigo','nome','codigo_setor'])
        ->join(['s'=>'setor'], 'lanterna.codigo_setor = s.codigo',
            ['setor'=>'nome']);
        $resultSet = $this->tableGateway->selectWith($select);
        return $resultSet;
    }

    public function getModel(mixed $keyValue): Lanterna
    {
        $select = new Select();
        $select->from('lanterna')
        ->columns(array('codigo','nome','codigo_setor'))
        ->join(array('s'=>'setor'), 'lanterna.codigo_setor = s.codigo',
            array('setor'=>'nome'))
            ->where(array('lanterna.codigo' => $keyValue));
        $rowset = $this->tableGateway->selectWith($select);
        
        if ($rowset->count()>0){
            $row = $rowset->current();
        } else {
            $row = new Lanterna();
        }       
        
        return $row;
    }
    
    public function saveModel(Lanterna $lanterna): int
    {
        $data = [
			'nome' => $lanterna->nome,
			'codigo_setor' => $lanterna->setor->codigo
        ];
        $codigo = $lanterna->codigo;
        if (empty($this->getModel($codigo)->codigo)) {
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
    
    public function getLast(): Lanterna
    {
        $select = new Select();
        $select->from('lanterna')
        ->columns(array('codigo','nome','codigo_setor'))
        ->join(array('s'=>'setor'), 'lanterna.codigo_setor = s.codigo',
            array('setor'=>'nome'))
            ->order('codigo DESC')
            ->limit(1);
        $rowset = $this->tableGateway->selectWith($select);
        
        if ($rowset->count()>0){
            $row = $rowset->current();
        } else {
            $row = new Lanterna();
        }       
        
        return $row;
    }    
}    
