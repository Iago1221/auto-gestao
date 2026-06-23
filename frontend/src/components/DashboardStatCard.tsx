import type { DashboardMetric } from '../types'

interface Props {
  label: string
  metric: DashboardMetric
  format?: 'number' | 'currency'
  showTrend?: boolean
}

function formatValue(value: number, format: 'number' | 'currency') {
  if (format === 'currency') {
    return value.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' })
  }
  return value.toLocaleString('pt-BR')
}

function formatTrend(pct: number | null) {
  if (pct === null) return { text: 'novo', className: 'stat-trend stat-trend-new' }
  if (pct === 0) return { text: '0%', className: 'stat-trend stat-trend-neutral' }
  const sign = pct > 0 ? '+' : ''
  return {
    text: `${sign}${pct.toLocaleString('pt-BR')}%`,
    className: `stat-trend ${pct > 0 ? 'stat-trend-up' : 'stat-trend-down'}`,
  }
}

export function DashboardStatCard({ label, metric, format = 'number', showTrend = true }: Props) {
  const trend = formatTrend(metric.variacao_percentual)

  return (
    <div className="stat-card">
      <div className="stat-card-header">
        <div className="label">{label}</div>
        {showTrend && <span className={trend.className}>{trend.text}</span>}
      </div>
      <div className="value">{formatValue(metric.valor, format)}</div>
      {showTrend && (
        <div className="stat-card-foot">
          Anterior: {formatValue(metric.anterior, format)}
        </div>
      )}
    </div>
  )
}

interface SimpleProps {
  label: string
  value: number
}

export function DashboardSimpleStatCard({ label, value }: SimpleProps) {
  return (
    <div className="stat-card">
      <div className="stat-card-header">
        <div className="label">{label}</div>
      </div>
      <div className="value">{value.toLocaleString('pt-BR')}</div>
    </div>
  )
}
