import { useEffect, useMemo, useRef, useState } from 'react'
import { api } from '../api/client'
import { ConfirmDeleteModal } from '../components/ConfirmDeleteModal'
import { FormActions } from '../components/FormActions'
import { Modal } from '../components/Modal'
import { PageToolbar } from '../components/PageToolbar'
import { Pagination } from '../components/Pagination'
import { useDeleteConfirm } from '../hooks/useDeleteConfirm'
import { usePagedList } from '../hooks/usePagedList'
import type { Fornecedor } from '../types'
import { matchesSearch } from '../utils/search'

const empty = { nome: '', telefone: '', email: '' }

export function FornecedoresPage() {
  const [items, setItems] = useState<Fornecedor[]>([])
  const [search, setSearch] = useState('')
  const [error, setError] = useState('')
  const [modal, setModal] = useState(false)
  const [editing, setEditing] = useState<Fornecedor | null>(null)
  const [form, setForm] = useState(empty)
  const [saving, setSaving] = useState(false)
  const formRef = useRef<HTMLFormElement>(null)
  const deleteConfirm = useDeleteConfirm<Fornecedor>()

  const load = () => api.get<Fornecedor[]>('/fornecedores').then(setItems).catch((e) => setError(e.message))
  useEffect(() => { load() }, [])

  const filtered = useMemo(() => items.filter((f) =>
    matchesSearch(search, f.nome, f.telefone, f.email)
  ), [items, search])

  const { items: pageItems, page, setPage, totalPages, total, from, to } = usePagedList(filtered, search)

  const openNew = () => { setEditing(null); setForm(empty); setModal(true) }
  const openEdit = (f: Fornecedor) => {
    setEditing(f)
    setForm({ nome: f.nome, telefone: f.telefone || '', email: f.email || '' })
    setModal(true)
  }

  const save = async (close: boolean) => {
    if (formRef.current && !formRef.current.reportValidity()) return
    setSaving(true)
    try {
      if (editing) await api.put(`/fornecedores/${editing.id}`, form)
      else await api.post('/fornecedores', form)
      load()
      if (close) setModal(false)
      else if (!editing) setForm(empty)
    } catch (err) { setError((err as Error).message) }
    finally { setSaving(false) }
  }

  const remove = (f: Fornecedor) => deleteConfirm.ask(f)

  return (
    <>
      <PageToolbar
        title="Fornecedores"
        search={search}
        onSearchChange={setSearch}
        searchPlaceholder="Buscar por nome, telefone, email..."
        actions={<button className="btn btn-primary" onClick={openNew}>Novo Fornecedor</button>}
      />
      {error && <div className="error-msg">{error}</div>}
      <div className="card table-wrap">
        <table>
          <thead><tr><th>Nome</th><th>Telefone</th><th>Email</th><th>Ações</th></tr></thead>
          <tbody>
            {pageItems.map((f) => (
              <tr key={f.id}>
                <td>{f.nome}</td>
                <td>{f.telefone || '—'}</td>
                <td>{f.email || '—'}</td>
                <td className="actions">
                  <button className="btn btn-secondary btn-sm" onClick={() => openEdit(f)}>Editar</button>
                  <button className="btn btn-danger btn-sm" onClick={() => remove(f)}>Excluir</button>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
        {filtered.length === 0 && <p className="empty">Nenhum fornecedor encontrado</p>}
        <Pagination page={page} totalPages={totalPages} total={total} from={from} to={to} onPageChange={setPage} />
      </div>
      {modal && (
        <Modal title={editing ? 'Editar Fornecedor' : 'Novo Fornecedor'} onClose={() => setModal(false)}>
          <form ref={formRef} onSubmit={(e) => e.preventDefault()}>
            <div className="form-group"><label>Nome</label><input value={form.nome} onChange={(e) => setForm({ ...form, nome: e.target.value })} required /></div>
            <div className="form-group"><label>Telefone</label><input value={form.telefone} onChange={(e) => setForm({ ...form, telefone: e.target.value })} /></div>
            <div className="form-group"><label>Email</label><input type="email" value={form.email} onChange={(e) => setForm({ ...form, email: e.target.value })} /></div>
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
          ? `Excluir o fornecedor "${deleteConfirm.target.nome}"? Esta ação não pode ser desfeita.`
          : ''}
        onClose={deleteConfirm.cancel}
        onConfirm={() => deleteConfirm.run(async (f) => {
          await api.delete(`/fornecedores/${f.id}`)
          load()
        })}
        loading={deleteConfirm.loading}
      />
    </>
  )
}
