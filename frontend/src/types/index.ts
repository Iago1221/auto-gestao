export interface Cliente {
  id: number
  nome: string
  telefone: string | null
  email: string | null
  status: number
}

export interface Marca {
  id: number
  nome: string
}

export interface Veiculo {
  id: number
  placa: string
  modelo: string
  marca_id: number
  proprietario_id: number
  marca_nome?: string
  proprietario_nome?: string
}

export interface Fornecedor {
  id: number
  nome: string
  telefone: string | null
  email: string | null
}

export interface Item {
  id: number
  sku: string
  descricao: string
  fornecedor_id: number | null
  quantidade: number
  estoque_minimo: number
  custo: number
  preco_venda: number
  fornecedor_nome?: string
}

export interface Servico {
  id: number
  nome: string
  preco_padrao: number
}

export interface Agendamento {
  id: number
  data: string
  hora: string
  ordem_servico_id: number
  placa?: string
  veiculo_modelo?: string
  proprietario_nome?: string
  os_status?: number
}

export interface ServicoOs {
  id: number
  ordem_servico_id: number
  servico_id: number
  quantidade: number
  preco_cobrado: number
  servico_nome?: string
}

export interface ItemOs {
  id: number
  ordem_servico_id: number
  item_id: number
  quantidade: number
  preco_cobrado: number
  item_descricao?: string
}

export interface OrdemServico {
  id: number
  status: number
  veiculo_id: number
  created_at?: string
  placa?: string
  veiculo_modelo?: string
  proprietario_nome?: string
  agendamento?: Agendamento | null
  servicos?: ServicoOs[]
  itens?: ItemOs[]
}

export interface Movimentacao {
  id: number
  item_id: number
  quantidade: number
  tipo: number
  ordem_servico_id: number | null
  created_at?: string
  item_descricao?: string
}

export interface DashboardMetric {
  valor: number
  anterior: number
  variacao_percentual: number | null
}

export interface DashboardResumo {
  competencia: string
  periodo: { de: string; ate: string }
  periodo_anterior: { de: string; ate: string }
  cadastros: {
    clientes: DashboardMetric
    veiculos: DashboardMetric
  }
  operacional: {
    ordens_agendadas: DashboardMetric
    agendamentos: DashboardMetric
    ordens_concluidas: DashboardMetric
    receita_concluidas: DashboardMetric
  }
  estoque: {
    estoque_baixo: { valor: number }
  }
}

export const CLIENTE_STATUS: Record<number, string> = { 1: 'Ativo', 2: 'Inativo' }
export const OS_STATUS: Record<number, string> = { 1: 'Agendada', 2: 'Concluída', 3: 'Cancelada' }
export const MOVIMENTACAO_TIPO: Record<number, string> = { 1: 'Entrada manual', 2: 'Saída manual', 3: 'Saída por OS' }

export function osStatusBadge(status: number): string {
  if (status === 2) return 'badge-success'
  if (status === 3) return 'badge-danger'
  return 'badge-info'
}
