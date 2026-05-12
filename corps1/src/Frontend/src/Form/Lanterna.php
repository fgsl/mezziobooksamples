<?php
namespace Frontend\Form;

use Laminas\Form\Form;

class Lanterna extends Form
{
    private array $setores = [];

    public function __construct($name = null, array $options = array()) {
        if (isset($options['setores'])){
            $this->setores = $options['setores'];
        } else {
            throw new \Exception('O formulário precisa de uma lista de setores');
        }
        parent::__construct('lanterna');
        $this->add([
            'name' => 'codigo',
            'type'  => 'hidden'
        ]);
        $this->add([
            'name' => 'nome',
            'attributes' => [
                'type'  => 'text',
                'autofocus' => 'autofocus'
            ],
            'options' => [
                'label' => 'Nome',
            ],
        ]);
        $this->add([
            'name' => 'codigo_setor',
            'type'  => 'select',
            'options' => [
                'label' => 'Setor',
                'value_options' => $this->getValueOptions()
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

    private function getValueOptions(): array
    {
        $options = [];
        foreach($this->setores as $setor) {
            $options[$setor->codigo] = $setor->nome;
        }
        return $options;
    }
}
