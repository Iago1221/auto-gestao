import { useCallback, useEffect, useMemo, useState } from 'react'
import { api } from '../api/client'
import { OrdemServicoDetailModal } from '../components/OrdemServicoDetailModal'
import { PageToolbar } from '../components/PageToolbar'
import type { Agendamento } from '../types'
import { OS_STATUS } from '../types'
import { matchesSearch } from '../utils/search'

const WEEKDAYS = ['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb']

function pad(n: number) { return String(n).padStart(2, '0') }

function toDateKey(d: Date) {
  return `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`
}

export function AgendamentosPage() {
  const [items, setItems] = useState<Agendamento[]>([])
  const [search, setSearch] = useState('')
  const [error, setError] = useState('')
  const [detailId, setDetailId] = useState<number | null>(null)
  const [cursor, setCursor] = useState(() => {
    const now = new Date()
    return new Date(now.getFullYear(), now.getMonth(), 1)
  })

  const load = useCallback(() => {
    api.get<Agendamento[]>('/agendamentos').then(setItems).catch((e) => setError(e.message))
  }, [])

  useEffect(() => { load() }, [load])

  const filtered = useMemo(() => items.filter((a) =>
    matchesSearch(search, a.placa, a.proprietario_nome, a.veiculo_modelo, a.data, a.hora, OS_STATUS[a.os_status || 1])
  ), [items, search])

  const byDate = useMemo(() => {
    const map = new Map<string, Agendamento[]>()
    for (const a of filtered) {
      const key = a.data.slice(0, 10)
      if (!map.has(key)) map.set(key, [])
      map.get(key)!.push(a)
    }
    for (const list of map.values()) {
      list.sort((x, y) => x.hora.localeCompare(y.hora))
    }
    return map
  }, [filtered])

  const monthLabel = cursor.toLocaleDateString('pt-BR', { month: 'long', year: 'numeric' })

  const calendarDays = useMemo(() => {
    const year = cursor.getFullYear()
    const month = cursor.getMonth()
    const first = new Date(year, month, 1)
    const start = new Date(year, month, 1 - first.getDay())
    const days: { date: Date; key: string; inMonth: boolean }[] = []
    for (let i = 0; i < 42; i++) {
      const date = new Date(start)
      date.setDate(start.getDate() + i)
      days.push({ date, key: toDateKey(date), inMonth: date.getMonth() === month })
    }
    return days
  }, [cursor])

  const todayKey = toDateKey(new Date())

  const prevMonth = () => setCursor(new Date(cursor.getFullYear(), cursor.getMonth() - 1, 1))
  const nextMonth = () => setCursor(new Date(cursor.getFullYear(), cursor.getMonth() + 1, 1))
  const goToday = () => setCursor(new Date(new Date().getFullYear(), new Date().getMonth(), 1))

  return (
    <>
      <PageToolbar
        title="Agenda"
        search={search}
        onSearchChange={setSearch}
        searchPlaceholder="Buscar por placa, cliente, data..."
      />
      {error && <div className="error-msg">{error}</div>}

      <div className="card card-padded">
        <div className="calendar-toolbar">
          <button className="btn btn-secondary btn-sm" onClick={prevMonth}>← Anterior</button>
          <h2 style={{ textTransform: 'capitalize' }}>{monthLabel}</h2>
          <div style={{ display: 'flex', gap: '0.5rem' }}>
            <button className="btn btn-secondary btn-sm" onClick={goToday}>Hoje</button>
            <button className="btn btn-secondary btn-sm" onClick={nextMonth}>Próximo →</button>
          </div>
        </div>

        <div className="calendar-grid">
          {WEEKDAYS.map((d) => <div key={d} className="calendar-weekday">{d}</div>)}
          {calendarDays.map(({ date, key, inMonth }) => {
            const events = byDate.get(key) || []
            const isToday = key === todayKey
            return (
              <div key={key} className={`calendar-day ${inMonth ? '' : 'other-month'} ${isToday ? 'today' : ''}`}>
                <div className="calendar-day-number">{date.getDate()}</div>
                {events.map((ev) => (
                  <button
                    key={ev.id}
                    type="button"
                    className={`calendar-event status-${ev.os_status || 1}`}
                    title={`OS #${ev.ordem_servico_id} — ${ev.proprietario_nome}`}
                    onClick={() => setDetailId(ev.ordem_servico_id)}
                  >
                    {ev.hora?.slice(0, 5)} {ev.placa}
                  </button>
                ))}
              </div>
            )
          })}
        </div>
      </div>

      <OrdemServicoDetailModal
        osId={detailId}
        onClose={() => setDetailId(null)}
        onSaved={load}
      />
    </>
  )
}
