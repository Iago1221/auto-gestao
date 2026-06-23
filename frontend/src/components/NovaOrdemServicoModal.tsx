import { useEffect, useRef, useState } from 'react'
import { api } from '../api/client'
import { EntitySuggest } from './EntitySuggest'
import { FormActions } from './FormActions'
import { Modal } from './Modal'
import type { Veiculo } from '../types'

interface Props {
  open: boolean
  onClose: () => void
  onCreated?: () => void
  initialVeiculoId?: number | null
  initialVeiculoLabel?: string
}

export function NovaOrdemServicoModal({
  open,
  onClose,
  onCreated,
  initialVeiculoId = null,
  initialVeiculoLabel = '',
}: Props) {
  const [veiculoId, setVeiculoId] = useState<number | null>(initialVeiculoId)
  const [veiculoLabel, setVeiculoLabel] = useState(initialVeiculoLabel)
  const [agData, setAgData] = useState('')
  const [agHora, setAgHora] = useState('')
  const [error, setError] = useState('')
  const [saving, setSaving] = useState(false)
  const formRef = useRef<HTMLFormElement>(null)

  const resetForm = (keepVeiculo = !!initialVeiculoId) => {
    setVeiculoId(keepVeiculo ? initialVeiculoId : null)
    setVeiculoLabel(keepVeiculo ? initialVeiculoLabel : '')
    setAgData('')
    setAgHora('')
    setError('')
  }

  useEffect(() => {
    if (open) resetForm()
  }, [open, initialVeiculoId, initialVeiculoLabel])

  const save = async (close: boolean) => {
    if (!veiculoId) {
      setError('Selecione um veículo')
      return
    }
    if (!agData || !agHora) {
      setError('Data e hora do agendamento são obrigatórios')
      return
    }
    if (formRef.current && !formRef.current.reportValidity()) return
    setSaving(true)
    try {
      await api.post('/ordens-servico', {
        veiculo_id: veiculoId,
        agendamento: { data: agData, hora: agHora },
      })
      onCreated?.()
      if (close) onClose()
      else resetForm()
    } catch (err) {
      setError((err as Error).message)
    } finally {
      setSaving(false)
    }
  }

  if (!open) return null

  return (
    <Modal title="Nova Ordem de Serviço" onClose={onClose}>
      {error && <div className="error-msg">{error}</div>}
      <form ref={formRef} onSubmit={(e) => e.preventDefault()}>
        <EntitySuggest
          label="Veículo"
          endpoint="/veiculos"
          value={veiculoId}
          initialLabel={veiculoLabel}
          placeholder="Buscar por placa, modelo ou cliente..."
          required
          disabled={!!initialVeiculoId}
          onChange={(id, opt) => {
            setVeiculoId(id)
            setVeiculoLabel(opt?.label || '')
          }}
          formatOption={(v) => {
            const item = v as unknown as Veiculo
            return {
              id: item.id,
              label: `${item.placa} — ${item.modelo}`,
              sublabel: item.proprietario_nome,
            }
          }}
        />
        <div className="form-row">
          <div className="form-group">
            <label>Data do agendamento</label>
            <input type="date" value={agData} onChange={(e) => setAgData(e.target.value)} required />
          </div>
          <div className="form-group">
            <label>Hora</label>
            <input type="time" value={agHora} onChange={(e) => setAgHora(e.target.value)} required />
          </div>
        </div>
        <FormActions
          onClose={onClose}
          onSave={() => save(true)}
          onSaveContinue={() => save(false)}
          saving={saving}
        />
      </form>
    </Modal>
  )
}
