import { useEffect, useMemo, useRef, useState } from 'react'
import { api } from '../api/client'
import { ConfirmDeleteModal } from '../components/ConfirmDeleteModal'
import { FormActions } from '../components/FormActions'
import { Modal } from '../components/Modal'
import { PageToolbar } from '../components/PageToolbar'
import { Pagination } from '../components/Pagination'
import { useDeleteConfirm } from '../hooks/useDeleteConfirm'
import { usePagedList } from '../hooks/usePagedList'
import type { Fornecedor, Item, Movimentacao } from '../types'
import { MOVIMENTACAO_TIPO } from '../types'
import { matchesSearch } from '../utils/search'

const empty = { sku: '', descricao: '', fornecedor_id: 0, quantidade: 0, estoque_minimo: 0, custo: 0, preco_venda: 0 }

export function ItensPage() {
  const [items, setItems] = useState<Item[]>([])
  const [fornecedores, setFornecedores] = useState<Fornecedor[]>([])
  const [search, setSearch] = useState('')
  const [error, setError] = useState('')
  const [modal, setModal] = useState<'form' | 'mov' | 'hist' | null>(null)
  const [editing, setEditing] = useState<Item | null>(null)
  const [selected, setSelected] = useState<Item | null>(null)
  const [movimentacoes, setMovimentacoes] = useState<Movimentacao[]>([])
  const [form, setForm] = useState(empty)
  const [movForm, setMovForm] = useState({ tipo: 1, quantidade: 1 })
  const [saving, setSaving] = useState(false)
  const formRef = useRef<HTMLFormElement>(null)
  const movFormRef = useRef<HTMLFormElement>(null)
  const deleteConfirm = useDeleteConfirm<Item>()

  const load = () => api.get<Item[]>('/itens').then(setItems).catch((e) => setError(e.message))

  useEffect(() => {
    load()
    api.get<Fornecedor[]>('/fornecedores').then(setFornecedores)
  }, [])

  const filtered = useMemo(() => items.filter((i) =>
    matchesSearch(search, i.sku, i.descricao, i.fornecedor_nome, i.quantidade)
  ), [items, search])

  const { items: pageItems, page, setPage, totalPages, total, from, to } = usePagedList(filtered, search)
  const histPaged = usePagedList(movimentacoes, `${selected?.id ?? ''}-hist`)

  const openNew = () => { setEditing(null); setForm(empty); setModal('form') }
  const openEdit = (i: Item) => {
    setEditing(i)
    setForm({
      sku: i.sku, descricao: i.descricao, fornecedor_id: i.fornecedor_id || 0,
      quantidade: i.quantidade, estoque_minimo: i.estoque_minimo, custo: i.custo, preco_venda: i.preco_venda,
    })
    setModal('form')
  }

  const openMovimentar = (i: Item) => {
    setSelected(i)
    setMovForm({ tipo: 1, quantidade: 1 })
    setModal('mov')
  }

  const openHistorico = async (i: Item) => {
    setSelected(i)
    const movs = await api.get<Movimentacao[]>(`/movimentacoes?item_id=${i.id}`)
    setMovimentacoes(movs)
    setModal('hist')
  }

  const save = async (close: boolean) => {
    if (formRef.current && !formRef.current.reportValidity()) return
    const payload = { ...form, fornecedor_id: form.fornecedor_id || null }
    setSaving(true)
    try {
      if (editing) await api.put(`/itens/${editing.id}`, payload)
      else await api.post('/itens', payload)
      load()
      if (close) setModal(null)
      else if (!editing) setForm(empty)
    } catch (err) { setError((err as Error).message) }
    finally { setSaving(false) }
  }

  const saveMov = async (close: boolean) => {
    if (!selected) return
    if (movFormRef.current && !movFormRef.current.reportValidity()) return
    setSaving(true)
    try {
      await api.post('/movimentacoes', { item_id: selected.id, ...movForm })
      load()
      const fresh = await api.get<Item>(`/itens/${selected.id}`)
      setSelected(fresh)
      if (close) setModal(null)
      else setMovForm({ tipo: 1, quantidade: 1 })
    } catch (err) { setError((err as Error).message) }
    finally { setSaving(false) }
  }

  const remove = (i: Item) => deleteConfirm.ask(i)

  return (
    <>
      <PageToolbar
        title="Estoque"
        search={search}
        onSearchChange={setSearch}
        searchPlaceholder="Buscar por SKU, descrição, fornecedor..."
        actions={<button className="btn btn-primary" onClick={openNew}>Novo Item</button>}
      />
      {error && <div className="error-msg">{error}</div>}
      <div className="card table-wrap">
        <table>
          <thead><tr><th>SKU</th><th>Descrição</th><th>Qtd</th><th>Mín.</th><th>Custo</th><th>Venda</th><th>Fornecedor</th><th>Ações</th></tr></thead>
          <tbody>
            {pageItems.map((i) => (
              <tr key={i.id}>
                <td><code>{i.sku}</code></td>
                <td>{i.descricao}</td>
                <td>
                  <span className={i.quantidade <= i.estoque_minimo ? 'badge badge-danger' : ''}>
                    {i.quantidade}
                  </span>
                </td>
                <td>{i.estoque_minimo}</td>
                <td>R$ {Number(i.custo).toFixed(2)}</td>
                <td>R$ {Number(i.preco_venda).toFixed(2)}</td>
                <td>{i.fornecedor_nome || '—'}</td>
                <td className="actions">
                  <button className="btn btn-primary btn-sm" onClick={() => openMovimentar(i)}>Movimentar</button>
                  <button className="btn btn-secondary btn-sm" onClick={() => openHistorico(i)}>Histórico</button>
                  <button className="btn btn-secondary btn-sm" onClick={() => openEdit(i)}>Editar</button>
                  <button className="btn btn-danger btn-sm" onClick={() => remove(i)}>Excluir</button>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
        {filtered.length === 0 && <p className="empty">Nenhum item encontrado</p>}
        <Pagination page={page} totalPages={totalPages} total={total} from={from} to={to} onPageChange={setPage} />
      </div>

      {modal === 'form' && (
        <Modal title={editing ? 'Editar Item' : 'Novo Item'} onClose={() => setModal(null)}>
          <form ref={formRef} onSubmit={(e) => e.preventDefault()}>
            <div className="form-group"><label>SKU (8 chars)</label><input value={form.sku} onChange={(e) => setForm({ ...form, sku: e.target.value.toUpperCase() })} required maxLength={8} /></div>
            <div className="form-group"><label>Descrição</label><input value={form.descricao} onChange={(e) => setForm({ ...form, descricao: e.target.value })} required /></div>
            <div className="form-group">
              <label>Fornecedor</label>
              <select value={form.fornecedor_id} onChange={(e) => setForm({ ...form, fornecedor_id: +e.target.value })}>
                <option value={0}>Nenhum</option>
                {fornecedores.map((f) => <option key={f.id} value={f.id}>{f.nome}</option>)}
              </select>
            </div>
            {!editing && (
              <div className="form-group"><label>Quantidade inicial</label><input type="number" min={0} value={form.quantidade} onChange={(e) => setForm({ ...form, quantidade: +e.target.value })} /></div>
            )}
            <div className="form-row">
              <div className="form-group"><label>Estoque mínimo</label><input type="number" min={0} value={form.estoque_minimo} onChange={(e) => setForm({ ...form, estoque_minimo: +e.target.value })} /></div>
              <div className="form-group"><label>Custo</label><input type="number" step="0.01" min={0} value={form.custo} onChange={(e) => setForm({ ...form, custo: +e.target.value })} /></div>
            </div>
            <div className="form-group"><label>Preço de venda</label><input type="number" step="0.01" min={0} value={form.preco_venda} onChange={(e) => setForm({ ...form, preco_venda: +e.target.value })} /></div>
            <FormActions
              onClose={() => setModal(null)}
              onSave={() => save(true)}
              onSaveContinue={() => save(false)}
              saving={saving}
            />
          </form>
        </Modal>
      )}

      {modal === 'mov' && selected && (
        <Modal title={`Movimentar — ${selected.descricao}`} onClose={() => setModal(null)}>
          <p style={{ marginBottom: '1rem', color: 'var(--text-muted)' }}>Estoque atual: <strong>{selected.quantidade}</strong></p>
          <form ref={movFormRef} onSubmit={(e) => e.preventDefault()}>
            <div className="form-group">
              <label>Tipo</label>
              <select value={movForm.tipo} onChange={(e) => setMovForm({ ...movForm, tipo: +e.target.value })}>
                <option value={1}>Entrada manual</option>
                <option value={2}>Saída manual</option>
              </select>
            </div>
            <div className="form-group"><label>Quantidade</label><input type="number" min={1} value={movForm.quantidade} onChange={(e) => setMovForm({ ...movForm, quantidade: +e.target.value })} required /></div>
            <FormActions
              onClose={() => setModal(null)}
              onSave={() => saveMov(true)}
              onSaveContinue={() => saveMov(false)}
              saving={saving}
            />
          </form>
        </Modal>
      )}

      {modal === 'hist' && selected && (
        <Modal title={`Movimentações — ${selected.descricao}`} onClose={() => setModal(null)} size="lg">
          <div className="table-wrap">
            <table>
              <thead><tr><th>Data</th><th>Tipo</th><th>Qtd</th><th>OS</th></tr></thead>
              <tbody>
                {histPaged.items.map((m) => (
                  <tr key={m.id}>
                    <td>{m.created_at ? new Date(m.created_at).toLocaleString('pt-BR') : '—'}</td>
                    <td><span className={`badge ${m.tipo === 1 ? 'badge-success' : 'badge-warning'}`}>{MOVIMENTACAO_TIPO[m.tipo]}</span></td>
                    <td>{m.quantidade}</td>
                    <td>{m.ordem_servico_id ? `#${m.ordem_servico_id}` : '—'}</td>
                  </tr>
                ))}
              </tbody>
            </table>
            {movimentacoes.length === 0 && <p className="empty">Nenhuma movimentação para este item</p>}
          </div>
          <Pagination
            page={histPaged.page}
            totalPages={histPaged.totalPages}
            total={histPaged.total}
            from={histPaged.from}
            to={histPaged.to}
            onPageChange={histPaged.setPage}
          />
          <FormActions viewOnly onClose={() => setModal(null)} />
        </Modal>
      )}

      <ConfirmDeleteModal
        open={!!deleteConfirm.target}
        message={deleteConfirm.target
          ? `Excluir o item "${deleteConfirm.target.descricao}"? Esta ação não pode ser desfeita.`
          : ''}
        onClose={deleteConfirm.cancel}
        onConfirm={() => deleteConfirm.run(async (i) => {
          await api.delete(`/itens/${i.id}`)
          load()
        })}
        loading={deleteConfirm.loading}
      />
    </>
  )
}
