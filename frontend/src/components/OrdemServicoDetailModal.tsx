import { useCallback, useEffect, useState } from 'react'
import type { FormEvent } from 'react'
import { api } from '../api/client'
import { ConfirmDeleteModal } from './ConfirmDeleteModal'
import { EntitySuggest } from './EntitySuggest'
import { FormActions } from './FormActions'
import { Modal } from './Modal'
import { useDeleteConfirm } from '../hooks/useDeleteConfirm'
import type { Item, OrdemServico, Servico, ServicoOs, ItemOs } from '../types'
import { OS_STATUS } from '../types'

interface DetailForm {
  status: number
  agData: string
  agHora: string
  servicos: ServicoOs[]
  itens: ItemOs[]
}

interface Props {
  osId: number | null
  onClose: () => void
  onSaved?: () => void
}

type OsLineDelete =
  | { kind: 'servico'; id: number; label: string }
  | { kind: 'item'; id: number; label: string }

export function OrdemServicoDetailModal({ osId, onClose, onSaved }: Props) {
  const [detail, setDetail] = useState<OrdemServico | null>(null)
  const [form, setForm] = useState<DetailForm | null>(null)
  const [error, setError] = useState('')
  const [addServico, setAddServico] = useState({ servico_id: null as number | null, servico_label: '', quantidade: 1, preco_cobrado: 0 })
  const [addItem, setAddItem] = useState({ item_id: null as number | null, item_label: '', quantidade: 1, preco_cobrado: 0 })
  const [saving, setSaving] = useState(false)
  const deleteConfirm = useDeleteConfirm<OsLineDelete>()

  const loadDetail = async (id: number) => {
    const os = await api.get<OrdemServico>(`/ordens-servico/${id}`)
    setDetail(os)
    setForm({
      status: os.status,
      agData: os.agendamento?.data || '',
      agHora: os.agendamento?.hora?.slice(0, 5) || '',
      servicos: (os.servicos || []).map((s) => ({ ...s })),
      itens: (os.itens || []).map((i) => ({ ...i })),
    })
    setError('')
  }

  useEffect(() => {
    if (osId) loadDetail(osId).catch((e) => setError(e.message))
    else {
      setDetail(null)
      setForm(null)
    }
  }, [osId])

  const handleClose = () => {
    setDetail(null)
    setForm(null)
    setError('')
    onClose()
  }

  const saveDetail = async (close: boolean) => {
    if (!detail || !form) return
    setSaving(true)
    try {
      await api.put(`/ordens-servico/${detail.id}`, {
        status: form.status,
        agendamento: { data: form.agData, hora: form.agHora },
        servicos: form.servicos.map((s) => ({ id: s.id, quantidade: s.quantidade, preco_cobrado: s.preco_cobrado })),
        itens: form.itens.map((i) => ({ id: i.id, quantidade: i.quantidade, preco_cobrado: i.preco_cobrado })),
      })
      await loadDetail(detail.id)
      onSaved?.()
      if (close) handleClose()
    } catch (err) { setError((err as Error).message) }
    finally { setSaving(false) }
  }

  const resetAddServico = () => setAddServico({ servico_id: null, servico_label: '', quantidade: 1, preco_cobrado: 0 })
  const resetAddItem = () => setAddItem({ item_id: null, item_label: '', quantidade: 1, preco_cobrado: 0 })

  const submitServico = async (e: FormEvent) => {
    e.preventDefault()
    if (!detail || !addServico.servico_id) return
    try {
      await api.post(`/ordens-servico/${detail.id}/servicos`, {
        servico_id: addServico.servico_id,
        quantidade: addServico.quantidade,
        preco_cobrado: addServico.preco_cobrado,
      })
      await loadDetail(detail.id)
      resetAddServico()
      onSaved?.()
    } catch (err) { setError((err as Error).message) }
  }

  const submitItem = async (e: FormEvent) => {
    e.preventDefault()
    if (!detail || !addItem.item_id) return
    try {
      await api.post(`/ordens-servico/${detail.id}/itens`, {
        item_id: addItem.item_id,
        quantidade: addItem.quantidade,
        preco_cobrado: addItem.preco_cobrado,
      })
      await loadDetail(detail.id)
      resetAddItem()
      onSaved?.()
    } catch (err) { setError((err as Error).message) }
  }

  const totalOs = (os: Pick<OrdemServico, 'servicos' | 'itens'>) => {
    const s = (os.servicos || []).reduce((a, x) => a + x.quantidade * x.preco_cobrado, 0)
    const i = (os.itens || []).reduce((a, x) => a + x.quantidade * x.preco_cobrado, 0)
    return s + i
  }

  const updateServicoField = (id: number, field: 'quantidade' | 'preco_cobrado', value: number) => {
    if (!form) return
    setForm({ ...form, servicos: form.servicos.map((s) => s.id === id ? { ...s, [field]: value } : s) })
  }

  const updateItemField = (id: number, field: 'quantidade' | 'preco_cobrado', value: number) => {
    if (!form) return
    setForm({ ...form, itens: form.itens.map((i) => i.id === id ? { ...i, [field]: value } : i) })
  }

  const deleteMessage = deleteConfirm.target
    ? deleteConfirm.target.kind === 'servico'
      ? `Remover o serviço "${deleteConfirm.target.label}" desta OS?`
      : `Remover o item "${deleteConfirm.target.label}" desta OS? O estoque será restaurado.`
    : ''

  const formatServico = useCallback((s: Record<string, unknown>) => {
    const item = s as unknown as Servico
    return {
      id: item.id,
      label: item.nome,
      sublabel: `R$ ${Number(item.preco_padrao).toFixed(2)}`,
    }
  }, [])

  const formatItem = useCallback((i: Record<string, unknown>) => {
    const item = i as unknown as Item
    return {
      id: item.id,
      label: item.descricao,
      sublabel: `SKU ${item.sku} · est: ${item.quantidade}`,
    }
  }, [])

  if (!osId || !detail || !form) return null

  return (
    <>
    <Modal title={`OS #${detail.id}`} onClose={handleClose} size="xl">
      {error && <div className="error-msg">{error}</div>}
      <div className="detail-grid">
        <div className="detail-item"><label>Veículo</label><span>{detail.placa} — {detail.veiculo_modelo}</span></div>
        <div className="detail-item"><label>Cliente</label><span>{detail.proprietario_nome}</span></div>
        <div className="form-group">
          <label>Status</label>
          <select value={form.status} onChange={(e) => setForm({ ...form, status: +e.target.value })}>
            {Object.entries(OS_STATUS).map(([k, v]) => <option key={k} value={k}>{v}</option>)}
          </select>
        </div>
        <div className="detail-item"><label>Total</label><span>R$ {totalOs({ servicos: form.servicos, itens: form.itens }).toFixed(2)}</span></div>
        <div className="form-group"><label>Data agendamento</label><input type="date" value={form.agData} onChange={(e) => setForm({ ...form, agData: e.target.value })} /></div>
        <div className="form-group"><label>Hora</label><input type="time" value={form.agHora} onChange={(e) => setForm({ ...form, agHora: e.target.value })} /></div>
      </div>

      <div className="os-section">
        <h3>Serviços</h3>
        {form.servicos.length > 0 && (
          <table className="os-line-table">
            <thead><tr><th>Serviço</th><th className="col-qty">Qtd</th><th className="col-price">Preço unit.</th><th>Subtotal</th><th className="col-actions"></th></tr></thead>
            <tbody>
              {form.servicos.map((s) => (
                <tr key={s.id}>
                  <td>{s.servico_nome}</td>
                  <td className="col-qty">
                    <input className="field-qty" type="number" min={1} value={s.quantidade} onChange={(e) => updateServicoField(s.id, 'quantidade', +e.target.value)} />
                  </td>
                  <td className="col-price">
                    <input className="field-money" type="number" step="0.01" min={0} value={s.preco_cobrado} onChange={(e) => updateServicoField(s.id, 'preco_cobrado', +e.target.value)} />
                  </td>
                  <td>R$ {(s.quantidade * s.preco_cobrado).toFixed(2)}</td>
                  <td className="col-actions">
                    <button
                      type="button"
                      className="btn btn-danger btn-sm"
                      onClick={() => deleteConfirm.ask({ kind: 'servico', id: s.id, label: s.servico_nome || 'Serviço' })}
                    >
                      Remover
                    </button>
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        )}
        <form className="add-line-form" onSubmit={submitServico}>
          <EntitySuggest
            label="Serviço"
            endpoint="/servicos"
            value={addServico.servico_id}
            initialLabel={addServico.servico_label}
            placeholder="Buscar serviço..."
            required
            onChange={(id, opt) => {
              const s = opt?.data as Servico | undefined
              setAddServico({
                ...addServico,
                servico_id: id,
                servico_label: opt?.label || '',
                preco_cobrado: s?.preco_padrao ?? addServico.preco_cobrado,
              })
            }}
            formatOption={formatServico}
          />
          <div className="form-group field-qty-group">
            <label>Qtd</label>
            <input className="field-qty" type="number" min={1} value={addServico.quantidade} onChange={(e) => setAddServico({ ...addServico, quantidade: +e.target.value })} />
          </div>
          <button type="submit" className="btn btn-secondary btn-sm">Adicionar</button>
        </form>
      </div>

      <div className="os-section">
        <h3>Peças / Itens</h3>
        {form.itens.length > 0 && (
          <table className="os-line-table">
            <thead><tr><th>Item</th><th className="col-qty">Qtd</th><th className="col-price">Preço unit.</th><th>Subtotal</th><th className="col-actions"></th></tr></thead>
            <tbody>
              {form.itens.map((i) => (
                <tr key={i.id}>
                  <td>{i.item_descricao}</td>
                  <td className="col-qty">
                    <input className="field-qty" type="number" min={1} value={i.quantidade} onChange={(e) => updateItemField(i.id, 'quantidade', +e.target.value)} />
                  </td>
                  <td className="col-price">
                    <input className="field-money" type="number" step="0.01" min={0} value={i.preco_cobrado} onChange={(e) => updateItemField(i.id, 'preco_cobrado', +e.target.value)} />
                  </td>
                  <td>R$ {(i.quantidade * i.preco_cobrado).toFixed(2)}</td>
                  <td className="col-actions">
                    <button
                      type="button"
                      className="btn btn-danger btn-sm"
                      onClick={() => deleteConfirm.ask({ kind: 'item', id: i.id, label: i.item_descricao || 'Item' })}
                    >
                      Remover
                    </button>
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        )}
        <form className="add-line-form" onSubmit={submitItem}>
          <EntitySuggest
            label="Item"
            endpoint="/itens"
            value={addItem.item_id}
            initialLabel={addItem.item_label}
            placeholder="Buscar por SKU ou descrição..."
            required
            onChange={(id, opt) => {
              const it = opt?.data as Item | undefined
              setAddItem({
                ...addItem,
                item_id: id,
                item_label: opt?.label || '',
                preco_cobrado: it?.preco_venda ?? addItem.preco_cobrado,
              })
            }}
            formatOption={formatItem}
          />
          <div className="form-group field-qty-group">
            <label>Qtd</label>
            <input className="field-qty" type="number" min={1} value={addItem.quantidade} onChange={(e) => setAddItem({ ...addItem, quantidade: +e.target.value })} />
          </div>
          <button type="submit" className="btn btn-secondary btn-sm">Adicionar</button>
        </form>
      </div>

      <FormActions
        onClose={handleClose}
        onSave={() => saveDetail(true)}
        onSaveContinue={() => saveDetail(false)}
        saving={saving}
      />
    </Modal>

    <ConfirmDeleteModal
      nested
      open={!!deleteConfirm.target}
      title="Confirmar remoção"
      message={deleteMessage}
      confirmLabel="Remover"
      onClose={deleteConfirm.cancel}
      onConfirm={() => deleteConfirm.run(async (t) => {
        if (!detail) return
        try {
          const path = t.kind === 'servico'
            ? `/ordens-servico/${detail.id}/servicos/${t.id}`
            : `/ordens-servico/${detail.id}/itens/${t.id}`
          await api.delete(path)
          await loadDetail(detail.id)
          onSaved?.()
        } catch (err) {
          setError((err as Error).message)
          throw err
        }
      })}
      loading={deleteConfirm.loading}
    />
    </>
  )
}
