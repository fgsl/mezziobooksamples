<?php
namespace Tropa\Model;

class Setor
{
    public int $codigo = 0;
    public string $nome = '';

    public function exchangeArray(array $data)
    {
        $this->codigo = $data['codigo'] ?? 0;
        $this->nome = $data['nome'] ?? '';
    }
    
    public static function createFromData(array $data)
    {
    	$setor = new Setor();
    	$setor->exchangeArray($data);
    	return $setor;
    }   
}
