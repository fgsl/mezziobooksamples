<?php
namespace Frontend\Form;

use Laminas\Form\Form;
class Setor extends Form
{
    public function __construct($name = null) {
        parent::__construct('setor');
        $this->add([
            'name' => 'codigo',
            'attributes' => [
                'type'  => 'number',
                'autofocus'=>'autofocus'
            ],
            'options' => [
                'label' => 'Código',
            ]
        ]);
        $this->add([
            'name' => 'nome',
            'attributes' => [
                'type'  => 'text',
            ],
            'options' => [
                'label' => 'Nome',
            ],
        ]);
        $this->add([
            'name' => 'submit',
            'attributes' => [
                'type'  => 'button',
                'value' => 'Gravar',
                'id' => 'submitbutton',
            ],
        ]);
    }
}

