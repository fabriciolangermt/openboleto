<?php

namespace Tests\OpenBoleto;

use OpenBoleto\Agente;
use PHPUnit\Framework\TestCase;


class AgenteTest extends TestCase
{
    /**
     * @return void
     */
    public function testInstantiationWithoutArgumentsShouldWork()
    {
        $instance = new Agente('nome', '123.456.789-01');
        $this->assertInstanceOf(\OpenBoleto\Agente::class, $instance);
    }

    /**
     * @dataProvider documentos
     * @return void
     */
    public function testTipoDocumento($documento, $tipo)
    {
        $agente = new Agente('nome', $documento);
        $this->assertSame($tipo, $agente->getTipoDocumento());
    }

    /**
     * @return array
     */
    public function documentos()
    {
        return [
            ['123.456.789-01', 'CPF'],
            ['12345678901', 'CPF'],
            ['11.222.333/0001-81', 'CNPJ'],
            ['11222333000181', 'CNPJ'],
            ['12.ABC.345/0001-88', 'CNPJ'],
            ['12ABC345000188', 'CNPJ'],
            ['12.ABC.345/01DE-35', 'CNPJ'],
            ['12ABC34501DE3X', 'Documento'],
            ['123ABC', 'Documento'],
        ];
    }
}
