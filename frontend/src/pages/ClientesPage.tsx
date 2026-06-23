import { useEffect, useMemo, useRef, useState } from 'react'
import { api } from '../api/client'
import { ConfirmDeleteModal } from '../components/ConfirmDeleteModal'
import { FormActions } from '../components/FormActions'
import { Modal } from '../components/Modal'
import { PageToolbar } from '../components/PageToolbar'
import { Pagination } from '../components/Pagination'
import { useDeleteConfirm } from '../hooks/useDeleteConfirm'
import { usePagedList } from '../hooks/usePagedList'
import type { Cliente, Marca, Veiculo } from '../types'
import { CLIENTE_STATUS } from '../types'
import { matchesSearch } from '../utils/search'

const empty = { nome: '', telefone: '', email: '', status: 1 }
const emptyVeiculo = { placa: '', modelo: '', marca_id: 0 }

type ModalType = 'cliente' | 'veiculo' | 'lista-veiculos' | null

export function ClientesPage() {
  const [items, setItems] = useState<Cliente[]>([])
  const [marcas, setMarcas] = useState<Marca[]>([])
  const [search, setSearch] = useState('')
  const [error, setError] = useState('')
  const [modal, setModal] = useState<ModalType>(null)
  const [editing, setEditing] = useState<Cliente | null>(null)
  const [selectedCliente, setSelectedCliente] = useState<Cliente | null>(null)
  const [veiculosCliente, setVeiculosCliente] = useState<Veiculo[]>([])
  const [form, setForm] = useState(empty)
  const [veiculoForm, setVeiculoForm] = useState(emptyVeiculo)
  const [saving, setSaving] = useState(false)
  const clienteFormRef = useRef<HTMLFormElement>(null)
  const veiculoFormRef = useRef<HTMLFormElement>(null)
  const deleteConfirm = useDeleteConfirm<Cliente>()

  const load = () => api.get<Cliente[]>('/clientes').then(setItems).catch((e) => setError(e.message))

  useEffect(() => {
    load()
    api.get<Marca[]>('/marcas').then((m) => {
      setMarcas(m)
      setVeiculoForm((f) => ({ ...f, marca_id: m[0]?.id || 0 }))
    })
  }, [])

  const filtered = useMemo(() => items.filter((c) =>
    matchesSearch(search, c.nome, c.telefone, c.email, CLIENTE_STATUS[c.status])
  ), [items, search])

  const { items: pageItems, page, setPage, totalPages, total, from, to } = usePagedList(filtered, search)
  const veiculosPaged = usePagedList(veiculosCliente, `${selectedCliente?.id ?? ''}-veiculos`)

  const openNew = () => { setEditing(null); setForm(empty); setModal('cliente') }
  const openEdit = (c: Cliente) => {
    setEditing(c)
    setForm({ nome: c.nome, telefone: c.telefone || '', email: c.email || '', status: c.status })
    setModal('cliente')
  }

  const openCadastrarVeiculo = (c: Cliente) => {
    setSelectedCliente(c)
    setVeiculoForm({ placa: '', modelo: '', marca_id: marcas[0]?.id || 0 })
    setModal('veiculo')
  }

  const openListaVeiculos = async (c: Cliente) => {
    setSelectedCliente(c)
    setError('')
    try {
      const veiculos = await api.get<Veiculo[]>(`/veiculos?proprietario_id=${c.id}`)
      setVeiculosCliente(veiculos)
      setModal('lista-veiculos')
    } catch (err) {
      setError((err as Error).message)
    }
  }

  const saveCliente = async (close: boolean) => {
    if (clienteFormRef.current && !clienteFormRef.current.reportValidity()) return
    setSaving(true)
    try {
      if (editing) await api.put(`/clientes/${editing.id}`, form)
      else await api.post('/clientes', form)
      load()
      if (close) setModal(null)
      else if (!editing) setForm(empty)
    } catch (err) { setError((err as Error).message) }
    finally { setSaving(false) }
  }

  const saveVeiculo = async (close: boolean) => {
    if (!selectedCliente) return
    if (veiculoFormRef.current && !veiculoFormRef.current.reportValidity()) return
    setSaving(true)
    try {
      await api.post('/veiculos', { ...veiculoForm, proprietario_id: selectedCliente.id })
      if (close) setModal(null)
      else setVeiculoForm({ placa: '', modelo: '', marca_id: marcas[0]?.id || 0 })
    } catch (err) { setError((err as Error).message) }
    finally { setSaving(false) }
  }

  const remove = (c: Cliente) => deleteConfirm.ask(c)

  return (
    <>
      <PageToolbar
        title="Clientes"
        search={search}
        onSearchChange={setSearch}
        searchPlaceholder="Buscar por nome, telefone, email..."
        actions={<button className="btn btn-primary" onClick={openNew}>Novo Cliente</button>}
      />
      {error && <div className="error-msg">{error}</div>}
      <div className="card table-wrap">
        <table>
          <thead><tr><th>Nome</th><th>Telefone</th><th>Email</th><th>Status</th><th>Ações</th></tr></thead>
          <tbody>
            {pageItems.map((c) => (
              <tr key={c.id}>
                <td>{c.nome}</td>
                <td>{c.telefone || '—'}</td>
                <td>{c.email || '—'}</td>
                <td><span className={`badge ${c.status === 1 ? 'badge-success' : 'badge-danger'}`}>{CLIENTE_STATUS[c.status]}</span></td>
                <td className="actions">
                  <button className="btn btn-primary btn-sm" onClick={() => openCadastrarVeiculo(c)}>+ Veículo</button>
                  <button className="btn btn-secondary btn-sm" onClick={() => openListaVeiculos(c)}>Veículos</button>
                  <button className="btn btn-secondary btn-sm" onClick={() => openEdit(c)}>Editar</button>
                  <button className="btn btn-danger btn-sm" onClick={() => remove(c)}>Excluir</button>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
        {filtered.length === 0 && <p className="empty">Nenhum cliente encontrado</p>}
        <Pagination page={page} totalPages={totalPages} total={total} from={from} to={to} onPageChange={setPage} />
      </div>

      {modal === 'cliente' && (
        <Modal title={editing ? 'Editar Cliente' : 'Novo Cliente'} onClose={() => setModal(null)}>
          <form ref={clienteFormRef} onSubmit={(e) => e.preventDefault()}>
            <div className="form-group"><label>Nome</label><input value={form.nome} onChange={(e) => setForm({ ...form, nome: e.target.value })} required /></div>
            <div className="form-group"><label>Telefone</label><input value={form.telefone} onChange={(e) => setForm({ ...form, telefone: e.target.value })} /></div>
            <div className="form-group"><label>Email</label><input type="email" value={form.email} onChange={(e) => setForm({ ...form, email: e.target.value })} /></div>
            <div className="form-group">
              <label>Status</label>
              <select value={form.status} onChange={(e) => setForm({ ...form, status: +e.target.value })}>
                <option value={1}>Ativo</option><option value={2}>Inativo</option>
              </select>
            </div>
            <FormActions
              onClose={() => setModal(null)}
              onSave={() => saveCliente(true)}
              onSaveContinue={() => saveCliente(false)}
              saving={saving}
            />
          </form>
        </Modal>
      )}

      {modal === 'veiculo' && selectedCliente && (
        <Modal title={`Novo Veículo — ${selectedCliente.nome}`} onClose={() => setModal(null)}>
          <form ref={veiculoFormRef} onSubmit={(e) => e.preventDefault()}>
            <div className="form-group">
              <label>Proprietário</label>
              <div className="readonly-field">{selectedCliente.nome}</div>
            </div>
            <div className="form-group"><label>Placa</label><input value={veiculoForm.placa} onChange={(e) => setVeiculoForm({ ...veiculoForm, placa: e.target.value.toUpperCase() })} required maxLength={10} /></div>
            <div className="form-group"><label>Modelo</label><input value={veiculoForm.modelo} onChange={(e) => setVeiculoForm({ ...veiculoForm, modelo: e.target.value })} required /></div>
            <div className="form-group">
              <label>Marca</label>
              <select value={veiculoForm.marca_id} onChange={(e) => setVeiculoForm({ ...veiculoForm, marca_id: +e.target.value })} required>
                {marcas.map((m) => <option key={m.id} value={m.id}>{m.nome}</option>)}
              </select>
            </div>
            <FormActions
              onClose={() => setModal(null)}
              onSave={() => saveVeiculo(true)}
              onSaveContinue={() => saveVeiculo(false)}
              saving={saving}
            />
          </form>
        </Modal>
      )}

      {modal === 'lista-veiculos' && selectedCliente && (
        <Modal title={`Veículos — ${selectedCliente.nome}`} onClose={() => setModal(null)} size="lg">
          <div className="table-wrap">
            <table>
              <thead><tr><th>Placa</th><th>Modelo</th><th>Marca</th></tr></thead>
              <tbody>
                {veiculosPaged.items.map((v) => (
                  <tr key={v.id}>
                    <td><strong>{v.placa}</strong></td>
                    <td>{v.modelo}</td>
                    <td>{v.marca_nome}</td>
                  </tr>
                ))}
              </tbody>
            </table>
            {veiculosCliente.length === 0 && <p className="empty">Nenhum veículo cadastrado para este cliente</p>}
          </div>
          <Pagination
            page={veiculosPaged.page}
            totalPages={veiculosPaged.totalPages}
            total={veiculosPaged.total}
            from={veiculosPaged.from}
            to={veiculosPaged.to}
            onPageChange={veiculosPaged.setPage}
          />
          <FormActions
            viewOnly
            onClose={() => setModal(null)}
            extra={<button type="button" className="btn btn-primary" onClick={() => { setModal('veiculo') }}>Cadastrar veículo</button>}
          />
        </Modal>
      )}

      <ConfirmDeleteModal
        open={!!deleteConfirm.target}
        message={deleteConfirm.target
          ? `Excluir o cliente "${deleteConfirm.target.nome}"? Esta ação não pode ser desfeita.`
          : ''}
        onClose={deleteConfirm.cancel}
        onConfirm={() => deleteConfirm.run(async (c) => {
          await api.delete(`/clientes/${c.id}`)
          load()
        })}
        loading={deleteConfirm.loading}
      />
    </>
  )
}
