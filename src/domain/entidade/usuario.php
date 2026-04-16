<?php
abstract class Usuario {
    private static int $contadorId = 0;
    private int $id;
    public function __construct( protected string $nome, protected string $email, protected string $senha ) {
    self::$contadorId++;
    $this->id = self::$contadorId;
    $this->senha = password_hash($senha, PASSWORD_BCRYPT);
    }

    // --- Getters comuns ---
    public function getId(): int { return $this->id; }
    public function getNome(): string { return $this->nome; }
    public function getEmail(): string { return $this->email; }
    public function verificarSenha(string $senhaDigitada): bool
    {
    return password_verify($senhaDigitada, $this->senha);
    }
    // --- Método abstrato: cada tipo de usuário DEVE implementar ---
    abstract public function getPermissao(): string;
    abstract public function exibirPerfil(): void;
}

?>