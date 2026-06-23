import { useEffect, useMemo, useRef, useState } from 'react'
import { api } from '../api/client'
import { ConfirmDeleteModal } from '../components/ConfirmDeleteModal'
import { FormActions } from '../components/FormActions'
import { Modal } from '../components/Modal'
import { PageToolbar } from '../components/PageToolbar'
import { Pagination } from '../components/Pagination'
import { useDeleteConfirm } from '../hooks/useDeleteConfirm'
import { usePagedList } from '../hooks/usePagedList'
import type { Servico } from '../types'
import { matchesSearch } from '../utils/search'

const empty = { nome: '', preco_padrao: 0 }

export function ServicosPage() {
  const [items, setItems] = useState<Servico[]>([])
  const [search, setSearch] = useState('')
  const [error, setError] = useState('')
  const [modal, setModal] = useState(false)
  const [editing, setEditing] = useState<Servico | null>(null)
  const [form, setForm] = useState(empty)
  const [saving, setSaving] = useState(false)
  const formRef = useRef<HTMLFormElement>(null)
  const deleteConfirm = useDeleteConfirm<Servico>()

  const load = () => api.get<Servico[]>('/servicos').then(setItems).catch((e) => setError(e.message))
  useEffect(() => { load() }, [])

  const filtered = useMemo(() => items.filter((s) =>
    matchesSearch(search, s.nome, s.preco_padrao)
  ), [items, search])

  const { items: pageItems, page, setPage, totalPages, total, from, to } = usePagedList(filtered, search)

  const openNew = () => { setEditing(null); setForm(empty); setModal(true) }
  const openEdit = (s: Servico) => {
    setEditing(s)
    setForm({ nome: s.nome, preco_padrao: s.preco_padrao })
    setModal(true)
  }

  const save = async (close: boolean) => {
    if (formRef.current && !formRef.current.reportValidity()) return
    setSaving(true)
    try {
      if (editing) await api.put(`/servicos/${editing.id}`, form)
      else await api.post('/servicos', form)
      load()
      if (close) setModal(false)
      else if (!editing) setForm(empty)
    } catch (err) { setError((err as Error).message) }
    finally { setSaving(false) }
  }

  const remove = (s: Servico) => deleteConfirm.ask(s)

  return (
    <>
      <PageToolbar
        title="Serviços"
        search={search}
        onSearchChange={setSearch}
        searchPlaceholder="Buscar por nome..."
        actions={<button className="btn btn-primary" onClick={openNew}>Novo Serviço</button>}
      />
      {error && <div className="error-msg">{error}</div>}
      <div className="card table-wrap">
        <table>
          <thead><tr><th>Nome</th><th>Preço Padrão</th><th>Ações</th></tr></thead>
          <tbody>
            {pageItems.map((s) => (
              <tr key={s.id}>
                <td>{s.nome}</td>
                <td>R$ {s.preco_padrao.toFixed(2)}</td>
                <td className="actions">
                  <button className="btn btn-secondary btn-sm" onClick={() => openEdit(s)}>Editar</button>
                  <button className="btn btn-danger btn-sm" onClick={() => remove(s)}>Excluir</button>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
        {filtered.length === 0 && <p className="empty">Nenhum serviço encontrado</p>}
        <Pagination page={page} totalPages={totalPages} total={total} from={from} to={to} onPageChange={setPage} />
      </div>
      {modal && (
        <Modal title={editing ? 'Editar Serviço' : 'Novo Serviço'} onClose={() => setModal(false)}>
          <form ref={formRef} onSubmit={(e) => e.preventDefault()}>
            <div className="form-group"><label>Nome</label><input value={form.nome} onChange={(e) => setForm({ ...form, nome: e.target.value })} required /></div>
            <div className="form-group"><label>Preço padrão</label><input type="number" step="0.01" min={0} value={form.preco_padrao} onChange={(e) => setForm({ ...form, preco_padrao: +e.target.value })} required /></div>
            <FormActions
              onClose={() => setModal(false)}
              onSave={() => save(true)}
              onSaveContinue={() => save(false)}
              saving={saving}
            />
          </form>
        </Modal>
      )}

      <ConfirmDeleteModal
        open={!!deleteConfirm.target}
        message={deleteConfirm.target
          ? `Excluir o serviço "${deleteConfirm.target.nome}"? Esta ação não pode ser desfeita.`
          : ''}
        onClose={deleteConfirm.cancel}
        onConfirm={() => deleteConfirm.run(async (s) => {
          await api.delete(`/servicos/${s.id}`)
          load()
        })}
        loading={deleteConfirm.loading}
      />
    </>
  )
}
