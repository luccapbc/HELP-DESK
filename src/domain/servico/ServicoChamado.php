<?php
// src/Domain/Servico/ServicoChamado.php
namespace Domain\Servico;

use Domain\Entidade\{Chamado, Tecnico};
use Domain\Repositorio\{ChamadoRepositorioInterface, UsuarioRepositorioInterface};

class ServicoChamado
{
    public function __construct(
        private ChamadoRepositorioInterface $chamadoRepo,
        private UsuarioRepositorioInterface $usuarioRepo,
        private CanalNotificacaoInterface $notificacao,
        private LoggerInterface $logger
    ) {}
    public function abrirChamado(
        int $idCliente,
        string $titulo,
        string $descricao,
        string $tipo = 'incidente',
        string $prioridade = 'media'
    ): Chamado {
        $cliente = $this->usuarioRepo->buscarPorId($idCliente);
        if ($cliente === null) {
            $this->logger->erro("Cliente #{$idCliente} não encontrado.");
            throw new \InvalidArgumentException("Cliente #{$idCliente} não encontrado.");
        }
        $chamado = new Chamado($titulo, $descricao, $idCliente, $tipo, $prioridade);

        $this->chamadoRepo->salvar($chamado);
        $this->logger->info("Chamado #{$chamado->getId()} aberto por cliente
#{$idCliente}.");
        $this->notificacao->enviar(
            $cliente->getEmail(),
            "[HD] Chamado #{$chamado->getId()} aberto",
            "Seu chamado '{$titulo}' foi registrado. Prioridade: {$prioridade}."
        );
        return $chamado;
    }
    public function atribuirTecnicoMaisDisponivel(int $idChamado): void
    {
        $chamado = $this->chamadoRepo->buscarPorId($idChamado);
        if ($chamado === null) {
            throw new \InvalidArgumentException("Chamado #{$idChamado} não encontrado.");
        }
        $tecnicos = $this->usuarioRepo->buscarTecnicosAtivos();
        if (empty($tecnicos)) {
            $this->logger->aviso('Nenhum técnico ativo disponível para atribuição.');
            return;
        }
        // Encontra o técnico com menos chamados abertos
        $tecnicoEscolhido = null;
        $menorCarga = PHP_INT_MAX;
        foreach ($tecnicos as $tec) {
            $carga = count($this->chamadoRepo->buscarAbertosDoTecnico($tec->getId()));
            if ($carga < $menorCarga) {
                $menorCarga = $carga;
                $tecnicoEscolhido = $tec;
            }
        }
        $chamado->atribuirTecnico($tecnicoEscolhido->getId());
        $this->chamadoRepo->atualizar($chamado);
        $this->logger->info(
            "Chamado #{$idChamado} atribuído ao técnico {$tecnicoEscolhido->getNome()}."
        );
    }
    public function resolverChamado(int $idChamado, string $resolucao): void
    {
        $chamado = $this->chamadoRepo->buscarPorId($idChamado);
        if ($chamado === null) {
            throw new \InvalidArgumentException("Chamado #{$idChamado} não encontrado.");
        }
        $chamado->resolver($resolucao);
        $this->chamadoRepo->atualizar($chamado);
        $this->logger->info("Chamado #{$idChamado} resolvido.");
    }
}
