interface Props {
  open: boolean
  title?: string
  message: string
  confirmLabel?: string
  onConfirm: () => void | Promise<void>
  onClose: () => void
  loading?: boolean
  nested?: boolean
}

export function ConfirmDeleteModal({
  open,
  title = 'Confirmar exclusão',
  message,
  confirmLabel = 'Excluir',
  onConfirm,
  onClose,
  loading,
  nested,
}: Props) {
  if (!open) return null

  const handleClose = () => {
    if (!loading) onClose()
  }

  return (
    <div className={`modal-overlay${nested ? ' modal-overlay-front' : ''}`} onClick={handleClose}>
      <div className="modal modal-md" onClick={(e) => e.stopPropagation()}>
        <div className="modal-header">
          <h2>{title}</h2>
          <button type="button" className="modal-close" onClick={handleClose} aria-label="Fechar" disabled={loading}>×</button>
        </div>
        <div className="modal-body">
          <p className="confirm-delete-message">{message}</p>
          <div className="form-actions">
            <button type="button" className="btn btn-secondary" onClick={handleClose} disabled={loading}>
              Cancelar
            </button>
            <button type="button" className="btn btn-danger" onClick={onConfirm} disabled={loading}>
              {loading ? `${confirmLabel === 'Remover' ? 'Removendo' : 'Excluindo'}...` : confirmLabel}
            </button>
          </div>
        </div>
      </div>
    </div>
  )
}
