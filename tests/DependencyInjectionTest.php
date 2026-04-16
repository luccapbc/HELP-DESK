<?php
// tests/DependencyInjectionTest.php
require_once __DIR__ . '/../src/Core/Autoloader.php';
// ... (registrar autoloader)

use Domain\Entidade\{Tecnico, Cliente};
use Infra\Repositorio\{UsuarioRepositorioMemoria, ChamadoRepositorioMemoria};
use Infra\Notificacao\EmailNotificacao;
use Infra\Log\{ConsoleLogger, SilenciosoLogger};
use Domain\Servico\ServicoChamado;

echo "=== TESTE COM LOGGER E NOTIFICAÇÃO REAIS ===\n";
// Montagem (composição) — conecta as peças
$usuarioRepo = new UsuarioRepositorioMemoria();
$chamadoRepo = new ChamadoRepositorioMemoria();
$notificacao = new EmailNotificacao();
$logger = new ConsoleLogger();
$servico = new ServicoChamado($chamadoRepo, $usuarioRepo, $notificacao, $logger);
// Popula usuários
$t1 = new Tecnico('Carlos', 'carlos@hd.com', 'senha', 'Redes', 'Senior');
$t2 = new Tecnico('Mariana', 'mari@hd.com', 'senha', 'Suporte', 'Pleno');
$c1 = new Cliente('Ana', 'ana@emp.com', 'senha', 'Tech SA', '00.000.000/0001-00');
$usuarioRepo->salvar($t1);
$usuarioRepo->salvar($t2);
$usuarioRepo->salvar($c1);
// Abre chamados e usa DI em ação
$ch1 = $servico->abrirChamado(
    $c1->getId(),
    'Servidor fora do ar',
    'Inacessível.',
    'incidente',
    'critica'
);
$ch2 = $servico->abrirChamado(
    $c1->getId(),
    'Impressora com defeito',
    'Não imprime.',
    'incidente',
    'media'
);
$servico->atribuirTecnicoMaisDisponivel($ch1->getId());
$servico->atribuirTecnicoMaisDisponivel($ch2->getId());
$servico->resolverChamado($ch1->getId(), 'Servidor reiniciado e monitorado.');
echo "\n=== TESTE COM FAKES (sem e-mail real, sem log no console) ===\n";
// Troca APENAS as implementações — ServicoChamado não muda
$loggerFake = new SilenciosoLogger();
$notificacaoFake = new class implements \Domain\Servico\CanalNotificacaoInterface {
    public array $enviados = [];
    public function enviar(string $p, string $a, string $c): bool
    {
        $this->enviados[] = $a;
        return true;
    }
    public function getNomeCanal(): string
    {
        return 'Fake';
    }
};
$servicoTeste = new ServicoChamado(
    $chamadoRepo,
    $usuarioRepo,
    $notificacaoFake,
    $loggerFake
);
$ch3 = $servicoTeste->abrirChamado(
    $c1->getId(),
    'Teste de integração',
    'Desc.',
    'solicitacao',
    'baixa'
);
echo count($notificacaoFake->enviados) . " notificação(ões) capturada(s) pelo fake\n";
echo count($loggerFake->registros) . " log(s) capturado(s) pelo fake\n";
