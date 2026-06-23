import { useCallback, useEffect, useState } from 'react'
import { api } from '../api/client'
import { DashboardSimpleStatCard, DashboardStatCard } from '../components/DashboardStatCard'
import type { DashboardResumo } from '../types'

function currentCompetencia() {
  const d = new Date()
  return `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}`
}

function formatDateBr(iso: string) {
  const [y, m, d] = iso.split('-')
  return `${d}/${m}/${y}`
}

function formatCompetenciaLabel(competencia: string) {
  const [year, month] = competencia.split('-').map(Number)
  const date = new Date(year, month - 1, 1)
  return date.toLocaleDateString('pt-BR', { month: 'long', year: 'numeric' })
}

export function DashboardPage() {
  const [competencia, setCompetencia] = useState(currentCompetencia)
  const [data, setData] = useState<DashboardResumo | null>(null)
  const [error, setError] = useState('')
  const [loading, setLoading] = useState(true)

  const load = useCallback(() => {
    setLoading(true)
    api.get<DashboardResumo>(`/dashboard?competencia=${competencia}`)
      .then(setData)
      .catch((e) => setError(e.message))
      .finally(() => setLoading(false))
  }, [competencia])

  useEffect(() => { load() }, [load])

  if (error) return <div className="error-msg">{error}</div>

  return (
    <>
      <div className="dashboard-header">
        <div>
          <h1>Dashboard</h1>
          {data && (
            <p className="dashboard-period">
              Período: {formatDateBr(data.periodo.de)} a {formatDateBr(data.periodo.ate)}
              {' · '}
              Comparado com {formatDateBr(data.periodo_anterior.de)} a {formatDateBr(data.periodo_anterior.ate)}
            </p>
          )}
        </div>
        <div className="dashboard-filter">
          <label htmlFor="competencia">Competência</label>
          <input
            id="competencia"
            type="month"
            value={competencia}
            onChange={(e) => setCompetencia(e.target.value)}
          />
        </div>
      </div>

      {loading && !data && <p className="empty">Carregando...</p>}

      {data && (
        <>
          <section className="dashboard-section">
            <h2 className="dashboard-section-title">Cadastros</h2>
            <p className="dashboard-section-desc">
              Novos clientes e veículos em {formatCompetenciaLabel(data.competencia)}
            </p>
            <div className="stats-grid">
              <DashboardStatCard label="Clientes" metric={data.cadastros.clientes} />
              <DashboardStatCard label="Veículos" metric={data.cadastros.veiculos} />
            </div>
          </section>

          <section className="dashboard-section">
            <h2 className="dashboard-section-title">Ordens de Serviço e Agendamentos</h2>
            <p className="dashboard-section-desc">
              Métricas pela data do agendamento em {formatCompetenciaLabel(data.competencia)}
            </p>
            <div className="stats-grid">
              <DashboardStatCard label="OS agendadas" metric={data.operacional.ordens_agendadas} />
              <DashboardStatCard label="Agendamentos" metric={data.operacional.agendamentos} />
              <DashboardStatCard label="OS concluídas" metric={data.operacional.ordens_concluidas} />
              <DashboardStatCard label="Receita (OS concluídas)" metric={data.operacional.receita_concluidas} format="currency" />
            </div>
          </section>

          <section className="dashboard-section">
            <h2 className="dashboard-section-title">Estoque</h2>
            <p className="dashboard-section-desc">Situação atual do estoque (sem filtro de competência)</p>
            <div className="stats-grid">
              <DashboardSimpleStatCard label="Itens com estoque baixo" value={data.estoque.estoque_baixo.valor} />
            </div>
          </section>
        </>
      )}
    </>
  )
}
