import type { ReactNode } from 'react'

interface Props {
  onClose: () => void
  onSave?: () => void | Promise<void>
  onSaveContinue?: () => void | Promise<void>
  saving?: boolean
  viewOnly?: boolean
  extra?: ReactNode
}

export function FormActions({ onClose, onSave, onSaveContinue, saving, viewOnly, extra }: Props) {
  if (viewOnly) {
    return (
      <div className="form-actions">
        <button type="button" className="btn btn-secondary" onClick={onClose}>Fechar</button>
        {extra && <div className="form-actions-primary">{extra}</div>}
      </div>
    )
  }

  return (
    <div className="form-actions">
      <button type="button" className="btn btn-secondary" onClick={onClose} disabled={saving}>
        Fechar
      </button>
      <div className="form-actions-primary">
        <button
          type="button"
          className="btn btn-secondary"
          onClick={() => onSaveContinue?.()}
          disabled={saving || !onSaveContinue}
        >
          {saving ? 'Salvando...' : 'Salvar & Continuar'}
        </button>
        <button
          type="button"
          className="btn btn-primary"
          onClick={() => onSave?.()}
          disabled={saving || !onSave}
        >
          {saving ? 'Salvando...' : 'Salvar'}
        </button>
      </div>
    </div>
  )
}
