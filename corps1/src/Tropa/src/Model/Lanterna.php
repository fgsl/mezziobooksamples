<?php
namespace Tropa\Model;

class Lanterna
{
    public int $codigo = 0;
    public string $nome = '';
    public ?Setor $setor = null;

    public function exchangeArray(array $data)
    {
        $this->codigo = (int) $data['codigo'] ?? 0;
        $this->nome = $data['nome'] ?? '';
        $this->setor = new Setor();
        $this->setor->codigo = $data['codigo_setor'] ?? 0;
        $this->setor->nome = $data['setor'] ?? ''; 
    }
    
    public static function createFromData(array $data)
    {
    	$lanterna = new Lanterna();
    	$lanterna->exchangeArray($data);
    	return $lanterna;
    }   
}
