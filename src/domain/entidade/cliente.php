<?php
class Cliente extends Usuario {
    public function __construct( string $nome, string $email, string $senha, private string $empresa ) {

    parent::__construct($nome, $email, $senha);
    
    }

    public function getPermissao(): string {

    return "CLIENTE";

    }

    public function exibirPerfil(): void {

    echo "[CLIENTE] {$this->nome} | {$this->email} | {$this->empresa}\n";

    }

}
    // --- Polimorfismo: tratando todos como Usuario ---
    $usuarios = [
    new Tecnico('Carlos', 'carlos@hd.com', '123', 'Redes'),
    new Cliente('Ana', 'ana@emp.com', 'abc', 'Tech Ltda'),
    new Tecnico('Mariana', 'mari@hd.com', '456', 'Suporte'),
    ];
    foreach ($usuarios as $usuario) {
    $usuario->exibirPerfil();
    echo "Permissão: " . $usuario->getPermissao() . "\n\n";
}

?>