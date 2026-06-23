import { useEffect, useMemo, useState } from 'react'
import { useSearchParams } from 'react-router-dom'
import { api } from '../api/client'
import { NovaOrdemServicoModal } from '../components/NovaOrdemServicoModal'
import { OrdemServicoDetailModal } from '../components/OrdemServicoDetailModal'
import { PageToolbar } from '../components/PageToolbar'
import { Pagination } from '../components/Pagination'
import { usePagedList } from '../hooks/usePagedList'
import type { OrdemServico } from '../types'
import { OS_STATUS, osStatusBadge } from '../types'
import { matchesSearch } from '../utils/search'

export function OrdensServicoPage() {
  const [searchParams, setSearchParams] = useSearchParams()
  const [items, setItems] = useState<OrdemServico[]>([])
  const [search, setSearch] = useState('')
  const [error, setError] = useState('')
  const [modal, setModal] = useState(false)
  const [detailId, setDetailId] = useState<number | null>(null)

  const load = () => api.get<OrdemServico[]>('/ordens-servico').then(setItems).catch((e) => setError(e.message))

  useEffect(() => { load() }, [])

  useEffect(() => {
    const openId = searchParams.get('open')
    if (openId) {
      setDetailId(+openId)
      setSearchParams({}, { replace: true })
    }
  }, [searchParams, setSearchParams])

  const filtered = useMemo(() => items.filter((os) =>
    matchesSearch(search, os.id, os.placa, os.veiculo_modelo, os.proprietario_nome, OS_STATUS[os.status])
  ), [items, search])

  const { items: pageItems, page, setPage, totalPages, total, from, to } = usePagedList(filtered, search)

  const totalOs = (os: Pick<OrdemServico, 'servicos' | 'itens'>) => {
    const s = (os.servicos || []).reduce((a, x) => a + x.quantidade * x.preco_cobrado, 0)
    const i = (os.itens || []).reduce((a, x) => a + x.quantidade * x.preco_cobrado, 0)
    return s + i
  }

  return (
    <>
      <PageToolbar
        title="Ordens de Serviço"
        search={search}
        onSearchChange={setSearch}
        searchPlaceholder="Buscar por placa, cliente, status..."
        actions={<button className="btn btn-primary" onClick={() => setModal(true)}>Nova OS</button>}
      />
      {error && <div className="error-msg">{error}</div>}
      <div className="card table-wrap">
        <table>
          <thead><tr><th>#</th><th>Agendamento</th><th>Veículo</th><th>Cliente</th><th>Status</th><th>Total</th><th></th></tr></thead>
          <tbody>
            {pageItems.map((os) => (
              <tr key={os.id}>
                <td>{os.id}</td>
                <td>{os.agendamento ? `${os.agendamento.data} ${os.agendamento.hora?.slice(0, 5)}` : '—'}</td>
                <td>{os.placa} — {os.veiculo_modelo}</td>
                <td>{os.proprietario_nome}</td>
                <td><span className={`badge ${osStatusBadge(os.status)}`}>{OS_STATUS[os.status]}</span></td>
                <td>R$ {totalOs(os).toFixed(2)}</td>
                <td><button className="btn btn-secondary btn-sm" onClick={() => setDetailId(os.id)}>Detalhes</button></td>
              </tr>
            ))}
          </tbody>
        </table>
        {filtered.length === 0 && <p className="empty">Nenhuma ordem de serviço encontrada</p>}
        <Pagination page={page} totalPages={totalPages} total={total} from={from} to={to} onPageChange={setPage} />
      </div>

      <NovaOrdemServicoModal open={modal} onClose={() => setModal(false)} onCreated={load} />

      <OrdemServicoDetailModal
        osId={detailId}
        onClose={() => setDetailId(null)}
        onSaved={load}
      />
    </>
  )
}
