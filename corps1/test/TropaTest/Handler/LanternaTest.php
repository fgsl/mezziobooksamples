<?php
declare(strict_types=1);

namespace TropaTest\Handler;

use PHPUnit\Framework\TestCase;
use Fgsl\Rest\Rest;

final class LanternaTest extends TestCase
{
	private Rest $client;

	const RESOURCE_SETOR = 'http://localhost:8000/tropa/setor';
	const RESOURCE_LANTERNA = 'http://localhost:8000/tropa/lanterna';	

	public function setUp(): void
	{
		$this->client = new Rest();
	}

	public function testCrudAction()
	{
	    $codigo = 700;
	    $data = [
	        'codigo' => $codigo,
	    	'nome' => 'Durla'
	    ];
	    $response = $this->client->doPost($data, [], self::RESOURCE_SETOR, 200, false, true, true);
		$result = json_decode($response);		
		$this->assertTrue($result->inserted);	    
		$response = $this->client->doGet([], self::RESOURCE_SETOR . "/$codigo", 200);
		$setor = json_decode($response);
	    $data = [
	    	'nome' => 'Von Daggle',
	    	'codigo_setor' => $setor->codigo
	    ];			    
	    $response = $this->client->doPost($data, [], self::RESOURCE_LANTERNA, 200, false, true, true);
		$result = json_decode($response);
		$this->assertTrue($result->inserted);
		$response = $this->client->doGet([], self::RESOURCE_LANTERNA . "/last", 200);
		$lanterna = json_decode($response);		
		$data = [
			'nome' => "R'amey Holl",
			'codigo_setor' => $setor->codigo
		];
		$response = $this->client->doPut($data, [], self::RESOURCE_LANTERNA . "/{$lanterna->codigo}", 200, false, true, true);
		$result = json_decode($response);
		$this->assertTrue($result->updated);
		$response = $this->client->doGet([], self::RESOURCE_LANTERNA . "/last", 200);
		$lanterna = json_decode($response);
		$this->assertEquals("R'amey Holl", $lanterna->nome);
		$response = $this->client->doDelete([], self::RESOURCE_LANTERNA . "/{$lanterna->codigo}", 200);
		$result = json_decode($response);
		$this->assertTrue($result->deleted);	
		$response = $this->client->doGet([], self::RESOURCE_LANTERNA . "/{$lanterna->codigo}", 200);
		$result = json_decode($response);
		$this->assertEquals('', $result->nome);
		$response = $this->client->doDelete([], self::RESOURCE_SETOR . "/{$setor->codigo}", 200);
		$result = json_decode($response);
		$this->assertTrue($result->deleted);	
		$response = $this->client->doGet([], self::RESOURCE_SETOR . "/{$setor->codigo}", 200);
		$result = json_decode($response);
		$this->assertEquals('', $result->nome);				
	}
}
