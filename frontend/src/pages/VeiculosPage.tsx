import { useEffect, useMemo, useRef, useState } from 'react'
import { api } from '../api/client'
import { ConfirmDeleteModal } from '../components/ConfirmDeleteModal'
import { EntitySuggest } from '../components/EntitySuggest'
import { FormActions } from '../components/FormActions'
import { Modal } from '../components/Modal'
import { NovaOrdemServicoModal } from '../components/NovaOrdemServicoModal'
import { PageToolbar } from '../components/PageToolbar'
import { Pagination } from '../components/Pagination'
import { useDeleteConfirm } from '../hooks/useDeleteConfirm'
import { usePagedList } from '../hooks/usePagedList'
import type { Cliente, Marca, Veiculo } from '../types'
import { matchesSearch } from '../utils/search'

const empty = { placa: '', modelo: '', marca_id: 0, proprietario_id: 0 as number | null }

export function VeiculosPage() {
  const [items, setItems] = useState<Veiculo[]>([])
  const [search, setSearch] = useState('')
  const [marcas, setMarcas] = useState<Marca[]>([])
  const [error, setError] = useState('')
  const [modal, setModal] = useState(false)
  const [osModal, setOsModal] = useState(false)
  const [osVeiculo, setOsVeiculo] = useState<Veiculo | null>(null)
  const [editing, setEditing] = useState<Veiculo | null>(null)
  const [form, setForm] = useState(empty)
  const [proprietarioLabel, setProprietarioLabel] = useState('')
  const [saving, setSaving] = useState(false)
  const formRef = useRef<HTMLFormElement>(null)
  const deleteConfirm = useDeleteConfirm<Veiculo>()

  const load = () => api.get<Veiculo[]>('/veiculos').then(setItems).catch((e) => setError(e.message))

  useEffect(() => {
    load()
    api.get<Marca[]>('/marcas').then((m) => {
      setMarcas(m)
      setForm((f) => ({ ...f, marca_id: m[0]?.id || 0 }))
    })
  }, [])

  const filtered = useMemo(() => items.filter((v) =>
    matchesSearch(search, v.placa, v.modelo, v.marca_nome, v.proprietario_nome)
  ), [items, search])

  const { items: pageItems, page, setPage, totalPages, total, from, to } = usePagedList(filtered, search)

  const openNew = () => {
    setEditing(null)
    setForm({ ...empty, marca_id: marcas[0]?.id || 0, proprietario_id: null })
    setProprietarioLabel('')
    setModal(true)
  }

  const openEdit = (v: Veiculo) => {
    setEditing(v)
    setForm({ placa: v.placa, modelo: v.modelo, marca_id: v.marca_id, proprietario_id: v.proprietario_id })
    setProprietarioLabel(v.proprietario_nome || '')
    setModal(true)
  }

  const openNovaOs = (v: Veiculo) => {
    setOsVeiculo(v)
    setOsModal(true)
  }

  const save = async (close: boolean) => {
    if (!form.proprietario_id) {
      setError('Selecione o proprietário')
      return
    }
    if (formRef.current && !formRef.current.reportValidity()) return
    setSaving(true)
    try {
      const payload = { placa: form.placa, modelo: form.modelo, marca_id: form.marca_id, proprietario_id: form.proprietario_id }
      if (editing) await api.put(`/veiculos/${editing.id}`, payload)
      else await api.post('/veiculos', payload)
      load()
      if (close) setModal(false)
      else if (!editing) {
        setForm({ ...empty, marca_id: marcas[0]?.id || 0, proprietario_id: null })
        setProprietarioLabel('')
      }
    } catch (err) { setError((err as Error).message) }
    finally { setSaving(false) }
  }

  const remove = (v: Veiculo) => deleteConfirm.ask(v)

  return (
    <>
      <PageToolbar
        title="Veículos"
        search={search}
        onSearchChange={setSearch}
        searchPlaceholder="Buscar por placa, modelo, marca..."
        actions={<button className="btn btn-primary" onClick={openNew}>Novo Veículo</button>}
      />
      {error && <div className="error-msg">{error}</div>}
      <div className="card table-wrap">
        <table>
          <thead><tr><th>Placa</th><th>Modelo</th><th>Marca</th><th>Proprietário</th><th>Ações</th></tr></thead>
          <tbody>
            {pageItems.map((v) => (
              <tr key={v.id}>
                <td><strong>{v.placa}</strong></td>
                <td>{v.modelo}</td>
                <td>{v.marca_nome}</td>
                <td>{v.proprietario_nome}</td>
                <td className="actions">
                  <button className="btn btn-primary btn-sm" onClick={() => openNovaOs(v)}>+ OS</button>
                  <button className="btn btn-secondary btn-sm" onClick={() => openEdit(v)}>Editar</button>
                  <button className="btn btn-danger btn-sm" onClick={() => remove(v)}>Excluir</button>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
        {filtered.length === 0 && <p className="empty">Nenhum veículo encontrado</p>}
        <Pagination page={page} totalPages={totalPages} total={total} from={from} to={to} onPageChange={setPage} />
      </div>

      {modal && (
        <Modal title={editing ? 'Editar Veículo' : 'Novo Veículo'} onClose={() => setModal(false)}>
          <form ref={formRef} onSubmit={(e) => e.preventDefault()}>
            <div className="form-group"><label>Placa</label><input value={form.placa} onChange={(e) => setForm({ ...form, placa: e.target.value.toUpperCase() })} required maxLength={10} /></div>
            <div className="form-group"><label>Modelo</label><input value={form.modelo} onChange={(e) => setForm({ ...form, modelo: e.target.value })} required /></div>
            <div className="form-group">
              <label>Marca</label>
              <select value={form.marca_id} onChange={(e) => setForm({ ...form, marca_id: +e.target.value })} required>
                {marcas.map((m) => <option key={m.id} value={m.id}>{m.nome}</option>)}
              </select>
            </div>
            <EntitySuggest
              label="Proprietário"
              endpoint="/clientes"
              value={form.proprietario_id}
              initialLabel={proprietarioLabel}
              placeholder="Buscar cliente por nome, telefone ou email..."
              required
              onChange={(id, opt) => {
                setForm({ ...form, proprietario_id: id })
                setProprietarioLabel(opt?.label || '')
              }}
              formatOption={(c) => {
                const item = c as unknown as Cliente
                const parts = [item.telefone, item.email].filter(Boolean)
                return { id: item.id, label: item.nome, sublabel: parts.join(' · ') || undefined }
              }}
            />
            <FormActions
              onClose={() => setModal(false)}
              onSave={() => save(true)}
              onSaveContinue={() => save(false)}
              saving={saving}
            />
          </form>
        </Modal>
      )}

      <NovaOrdemServicoModal
        open={osModal}
        onClose={() => { setOsModal(false); setOsVeiculo(null) }}
        initialVeiculoId={osVeiculo?.id ?? null}
        initialVeiculoLabel={osVeiculo ? `${osVeiculo.placa} — ${osVeiculo.modelo}` : ''}
      />

      <ConfirmDeleteModal
        open={!!deleteConfirm.target}
        message={deleteConfirm.target
          ? `Excluir o veículo "${deleteConfirm.target.placa}"? Esta ação não pode ser desfeita.`
          : ''}
        onClose={deleteConfirm.cancel}
        onConfirm={() => deleteConfirm.run(async (v) => {
          await api.delete(`/veiculos/${v.id}`)
          load()
        })}
        loading={deleteConfirm.loading}
      />
    </>
  )
}
