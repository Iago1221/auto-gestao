<?php

declare(strict_types=1);

namespace AutoGestao\Services;

use AutoGestao\Config\Database;
use AutoGestao\DTOs\AgendamentoDTO;
use AutoGestao\DTOs\ItemOsDTO;
use AutoGestao\DTOs\MovimentacaoDTO;
use AutoGestao\DTOs\OrdemServicoDTO;
use AutoGestao\DTOs\ServicoOsDTO;
use AutoGestao\Enums\MovimentacaoTipo;
use AutoGestao\Enums\OrdemServicoStatus;
use AutoGestao\Repositories\AgendamentoRepositoryInterface;
use AutoGestao\Repositories\ItemRepositoryInterface;
use AutoGestao\Repositories\MovimentacaoRepositoryInterface;
use AutoGestao\Repositories\OrdemServicoRepository;
use AutoGestao\Repositories\ServicoRepositoryInterface;
use AutoGestao\Repositories\VeiculoRepositoryInterface;

final class OrdemServicoService
{
    public function __construct(
        private OrdemServicoRepository $repository,
        private VeiculoRepositoryInterface $veiculoRepository,
        private ServicoRepositoryInterface $servicoRepository,
        private ItemRepositoryInterface $itemRepository,
        private AgendamentoRepositoryInterface $agendamentoRepository,
        private MovimentacaoRepositoryInterface $movimentacaoRepository,
    ) {}

    /** @return OrdemServicoDTO[] */
    public function listar(): array
    {
        return $this->repository->findAll();
    }

    public function buscar(int $id): OrdemServicoDTO
    {
        $os = $this->repository->findById($id);
        if (!$os) {
            throw new \RuntimeException('Ordem de serviço não encontrada');
        }
        return $os;
    }

    public function criar(array $data): OrdemServicoDTO
    {
        $veiculoId = (int) ($data['veiculo_id'] ?? 0);
        if (!$this->veiculoRepository->findById($veiculoId)) {
            throw new \InvalidArgumentException('Veículo não encontrado');
        }

        $agendamento = $data['agendamento'] ?? null;
        if (!$agendamento || empty($agendamento['data']) || empty($agendamento['hora'])) {
            throw new \InvalidArgumentException('Data e hora do agendamento são obrigatórios');
        }

        $db = Database::connection();
        $db->beginTransaction();
        try {
            $dto = new OrdemServicoDTO(null, OrdemServicoStatus::Agendada->value, $veiculoId);
            $os = $this->repository->create($dto);

            $ag = AgendamentoDTO::fromArray([
                'data' => $agendamento['data'],
                'hora' => $agendamento['hora'],
                'ordem_servico_id' => $os->id,
            ]);
            $this->agendamentoRepository->create($ag);

            $db->commit();
            return $this->buscar($os->id);
        } catch (\Throwable $e) {
            $db->rollBack();
            throw $e;
        }
    }

    public function salvar(int $id, array $data): OrdemServicoDTO
    {
        $os = $this->buscar($id);

        if (isset($data['status'])) {
            $status = (int) $data['status'];
            $valid = array_map(fn ($s) => $s->value, OrdemServicoStatus::cases());
            if (!in_array($status, $valid, true)) {
                throw new \InvalidArgumentException('Status inválido');
            }
            $this->repository->updateStatus($id, $status);
        }

        if (!empty($data['agendamento'])) {
            $ag = AgendamentoDTO::fromArray([
                'data' => $data['agendamento']['data'] ?? '',
                'hora' => $data['agendamento']['hora'] ?? '',
            ]);
            if ($ag->data === '' || $ag->hora === '') {
                throw new \InvalidArgumentException('Data e hora do agendamento são obrigatórios');
            }
            $this->agendamentoRepository->updateByOrdemServicoId($id, $ag);
        }

        foreach ($data['servicos'] ?? [] as $servico) {
            $servicoId = (int) ($servico['id'] ?? 0);
            $preco = (float) ($servico['preco_cobrado'] ?? 0);
            $qtd = (int) ($servico['quantidade'] ?? 1);
            if ($servicoId && $qtd > 0 && $preco >= 0) {
                $this->repository->updateServicoOs($servicoId, $preco, $qtd);
            }
        }

        foreach ($data['itens'] ?? [] as $item) {
            $itemOsId = (int) ($item['id'] ?? 0);
            $preco = (float) ($item['preco_cobrado'] ?? 0);
            $qtd = (int) ($item['quantidade'] ?? 1);
            if ($itemOsId && $qtd > 0 && $preco >= 0) {
                $this->repository->updateItemOs($itemOsId, $preco, $qtd);
            }
        }

        return $this->buscar($id);
    }

    public function adicionarServico(int $osId, array $data): ServicoOsDTO
    {
        $this->buscar($osId);
        $servicoId = (int) ($data['servico_id'] ?? 0);
        $servico = $this->servicoRepository->findById($servicoId);
        if (!$servico) {
            throw new \InvalidArgumentException('Serviço não encontrado');
        }

        $dto = new ServicoOsDTO(
            null,
            $osId,
            $servicoId,
            (int) ($data['quantidade'] ?? 1),
            (float) ($data['preco_cobrado'] ?? $servico->precoPadrao),
        );

        if ($dto->quantidade < 1) {
            throw new \InvalidArgumentException('Quantidade deve ser maior que zero');
        }

        return $this->repository->addServico($dto);
    }

    public function adicionarItem(int $osId, array $data): ItemOsDTO
    {
        $this->buscar($osId);
        $itemId = (int) ($data['item_id'] ?? 0);
        $item = $this->itemRepository->findById($itemId);
        if (!$item) {
            throw new \InvalidArgumentException('Item não encontrado');
        }

        $quantidade = (int) ($data['quantidade'] ?? 1);
        if ($quantidade < 1) {
            throw new \InvalidArgumentException('Quantidade deve ser maior que zero');
        }
        if ($item->quantidade < $quantidade) {
            throw new \InvalidArgumentException('Estoque insuficiente');
        }

        $db = Database::connection();
        $db->beginTransaction();
        try {
            $dto = new ItemOsDTO(
                null,
                $osId,
                $itemId,
                $quantidade,
                (float) ($data['preco_cobrado'] ?? $item->precoVenda),
            );
            $itemOs = $this->repository->addItem($dto);

            $this->itemRepository->updateQuantidade($itemId, -$quantidade);
            $this->movimentacaoRepository->create(new MovimentacaoDTO(
                null,
                $itemId,
                $quantidade,
                MovimentacaoTipo::SaidaOs->value,
                $osId,
            ));

            $db->commit();
            return $itemOs;
        } catch (\Throwable $e) {
            $db->rollBack();
            throw $e;
        }
    }

    public function excluir(int $id): void
    {
        $this->repository->delete($id);
    }

    public function removerServico(int $osId, int $servicoOsId): void
    {
        $this->buscar($osId);
        $servicoOs = $this->repository->findServicoOsById($servicoOsId);
        if (!$servicoOs || $servicoOs->ordemServicoId !== $osId) {
            throw new \InvalidArgumentException('Serviço da OS não encontrado');
        }
        $this->repository->removeServico($servicoOsId);
    }

    public function removerItem(int $osId, int $itemOsId): void
    {
        $this->buscar($osId);
        $itemOs = $this->repository->findItemOsById($itemOsId);
        if (!$itemOs || $itemOs->ordemServicoId !== $osId) {
            throw new \InvalidArgumentException('Item da OS não encontrado');
        }

        $db = Database::connection();
        $db->beginTransaction();
        try {
            $this->itemRepository->updateQuantidade($itemOs->itemId, $itemOs->quantidade);
            $this->movimentacaoRepository->create(new MovimentacaoDTO(
                null,
                $itemOs->itemId,
                $itemOs->quantidade,
                MovimentacaoTipo::EntradaManual->value,
                $osId,
            ));
            $this->repository->removeItem($itemOsId);
            $db->commit();
        } catch (\Throwable $e) {
            $db->rollBack();
            throw $e;
        }
    }
}
