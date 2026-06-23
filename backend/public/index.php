<?php

declare(strict_types=1);

use AutoGestao\Controllers\AgendamentoController;
use AutoGestao\Controllers\ClienteController;
use AutoGestao\Controllers\DashboardController;
use AutoGestao\Controllers\FornecedorController;
use AutoGestao\Controllers\ItemController;
use AutoGestao\Controllers\MarcaController;
use AutoGestao\Controllers\MovimentacaoController;
use AutoGestao\Controllers\OrdemServicoController;
use AutoGestao\Controllers\ServicoController;
use AutoGestao\Controllers\VeiculoController;
use AutoGestao\Http\Request;
use AutoGestao\Repositories\AgendamentoRepository;
use AutoGestao\Repositories\ClienteRepository;
use AutoGestao\Repositories\DashboardRepository;
use AutoGestao\Repositories\FornecedorRepository;
use AutoGestao\Repositories\ItemRepository;
use AutoGestao\Repositories\MarcaRepository;
use AutoGestao\Repositories\MovimentacaoRepository;
use AutoGestao\Repositories\OrdemServicoRepository;
use AutoGestao\Repositories\ServicoRepository;
use AutoGestao\Repositories\VeiculoRepository;
use AutoGestao\Router;
use AutoGestao\Services\AgendamentoService;
use AutoGestao\Services\ClienteService;
use AutoGestao\Services\DashboardService;
use AutoGestao\Services\FornecedorService;
use AutoGestao\Services\ItemService;
use AutoGestao\Services\MarcaService;
use AutoGestao\Services\MovimentacaoService;
use AutoGestao\Services\OrdemServicoService;
use AutoGestao\Services\ServicoService;
use AutoGestao\Services\VeiculoService;

require_once dirname(__DIR__) . '/vendor/autoload.php';

$clienteRepo = new ClienteRepository();
$marcaRepo = new MarcaRepository();
$veiculoRepo = new VeiculoRepository();
$fornecedorRepo = new FornecedorRepository();
$itemRepo = new ItemRepository();
$servicoRepo = new ServicoRepository();
$osRepo = new OrdemServicoRepository();
$agendamentoRepo = new AgendamentoRepository();
$movimentacaoRepo = new MovimentacaoRepository();
$dashboardRepo = new DashboardRepository();

$clienteCtrl = new ClienteController(new ClienteService($clienteRepo));
$marcaCtrl = new MarcaController(new MarcaService($marcaRepo));
$veiculoCtrl = new VeiculoController(new VeiculoService($veiculoRepo, $marcaRepo, $clienteRepo));
$fornecedorCtrl = new FornecedorController(new FornecedorService($fornecedorRepo));
$itemCtrl = new ItemController(new ItemService($itemRepo, $fornecedorRepo));
$servicoCtrl = new ServicoController(new ServicoService($servicoRepo));
$osCtrl = new OrdemServicoController(new OrdemServicoService(
    $osRepo, $veiculoRepo, $servicoRepo, $itemRepo, $agendamentoRepo, $movimentacaoRepo
));
$agendamentoCtrl = new AgendamentoController(new AgendamentoService($agendamentoRepo));
$movimentacaoCtrl = new MovimentacaoController(new MovimentacaoService($movimentacaoRepo, $itemRepo));
$dashboardCtrl = new DashboardController(new DashboardService($dashboardRepo));

$router = new Router();

$router->get('/api/dashboard', fn (Request $r) => $dashboardCtrl->index($r));

$router->get('/api/clientes', fn (Request $r) => $clienteCtrl->index($r));
$router->get('/api/clientes/{id}', fn (Request $r) => $clienteCtrl->show($r));
$router->post('/api/clientes', fn (Request $r) => $clienteCtrl->store($r));
$router->put('/api/clientes/{id}', fn (Request $r) => $clienteCtrl->update($r));
$router->delete('/api/clientes/{id}', fn (Request $r) => $clienteCtrl->destroy($r));

$router->get('/api/marcas', fn (Request $r) => $marcaCtrl->index($r));
$router->post('/api/marcas', fn (Request $r) => $marcaCtrl->store($r));

$router->get('/api/veiculos', fn (Request $r) => $veiculoCtrl->index($r));
$router->get('/api/veiculos/{id}', fn (Request $r) => $veiculoCtrl->show($r));
$router->post('/api/veiculos', fn (Request $r) => $veiculoCtrl->store($r));
$router->put('/api/veiculos/{id}', fn (Request $r) => $veiculoCtrl->update($r));
$router->delete('/api/veiculos/{id}', fn (Request $r) => $veiculoCtrl->destroy($r));

$router->get('/api/fornecedores', fn (Request $r) => $fornecedorCtrl->index($r));
$router->get('/api/fornecedores/{id}', fn (Request $r) => $fornecedorCtrl->show($r));
$router->post('/api/fornecedores', fn (Request $r) => $fornecedorCtrl->store($r));
$router->put('/api/fornecedores/{id}', fn (Request $r) => $fornecedorCtrl->update($r));
$router->delete('/api/fornecedores/{id}', fn (Request $r) => $fornecedorCtrl->destroy($r));

$router->get('/api/itens', fn (Request $r) => $itemCtrl->index($r));
$router->get('/api/itens/estoque-baixo', fn (Request $r) => $itemCtrl->estoqueBaixo($r));
$router->get('/api/itens/{id}', fn (Request $r) => $itemCtrl->show($r));
$router->post('/api/itens', fn (Request $r) => $itemCtrl->store($r));
$router->put('/api/itens/{id}', fn (Request $r) => $itemCtrl->update($r));
$router->delete('/api/itens/{id}', fn (Request $r) => $itemCtrl->destroy($r));

$router->get('/api/servicos', fn (Request $r) => $servicoCtrl->index($r));
$router->get('/api/servicos/{id}', fn (Request $r) => $servicoCtrl->show($r));
$router->post('/api/servicos', fn (Request $r) => $servicoCtrl->store($r));
$router->put('/api/servicos/{id}', fn (Request $r) => $servicoCtrl->update($r));
$router->delete('/api/servicos/{id}', fn (Request $r) => $servicoCtrl->destroy($r));

$router->get('/api/ordens-servico', fn (Request $r) => $osCtrl->index($r));
$router->get('/api/ordens-servico/{id}', fn (Request $r) => $osCtrl->show($r));
$router->post('/api/ordens-servico', fn (Request $r) => $osCtrl->store($r));
$router->put('/api/ordens-servico/{id}', fn (Request $r) => $osCtrl->update($r));
$router->post('/api/ordens-servico/{id}/servicos', fn (Request $r) => $osCtrl->addServico($r));
$router->delete('/api/ordens-servico/{id}/servicos/{servicoOsId}', fn (Request $r) => $osCtrl->removeServico($r));
$router->post('/api/ordens-servico/{id}/itens', fn (Request $r) => $osCtrl->addItem($r));
$router->delete('/api/ordens-servico/{id}/itens/{itemOsId}', fn (Request $r) => $osCtrl->removeItem($r));
$router->delete('/api/ordens-servico/{id}', fn (Request $r) => $osCtrl->destroy($r));

$router->get('/api/agendamentos', fn (Request $r) => $agendamentoCtrl->index($r));

$router->get('/api/movimentacoes', fn (Request $r) => $movimentacaoCtrl->index($r));
$router->post('/api/movimentacoes', fn (Request $r) => $movimentacaoCtrl->store($r));

$router->dispatch(Request::fromGlobals());
