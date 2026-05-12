<?php

declare(strict_types=1);

namespace TropaTest\Handler;

use PHPUnit\Framework\TestCase;
use Fgsl\Rest\Rest;

final class SetorTest extends TestCase
{
	private Rest $client;

	const RESOURCE = 'http://localhost:8000/tropa/setor';

	public function setUp(): void
	{
		$this->client = new Rest();
	}

	public function testCrudAction()
	{
	    $codigo = 2814;
	    $data = [
	        'codigo' => $codigo,
	    	'nome' => 'Korugar'
	    ];
	    $response = $this->client->doPost($data, [], self::RESOURCE, 200, false, true, true);
		$result = json_decode($response);
		$this->assertTrue($result->inserted);
		$data = ['nome' => 'Terra'];
		$response = $this->client->doPut($data, [], self::RESOURCE . "/$codigo", 200, false, true, true);
		$result = json_decode($response);
		$this->assertTrue($result->updated);
		$response = $this->client->doGet([], self::RESOURCE . "/$codigo", 200);
		$result = json_decode($response);
		$this->assertEquals('Terra', $result->nome);
		$response = $this->client->doDelete([], self::RESOURCE . "/$codigo", 200);
		$result = json_decode($response);
		$this->assertTrue($result->deleted);	
		$response = $this->client->doGet([], self::RESOURCE . "/$codigo", 200);
		$result = json_decode($response);
		$this->assertEquals('', $result->nome);		
	}
}
