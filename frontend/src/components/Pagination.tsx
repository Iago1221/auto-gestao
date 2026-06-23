interface Props {
  page: number
  totalPages: number
  total: number
  from: number
  to: number
  onPageChange: (page: number) => void
}

export function Pagination({ page, totalPages, total, from, to, onPageChange }: Props) {
  if (total === 0) return null

  return (
    <div className="pagination">
      <span className="pagination-info">
        Mostrando {from}–{to} de {total}
      </span>
      <div className="pagination-controls">
        <button
          type="button"
          className="btn btn-secondary btn-sm"
          disabled={page <= 1}
          onClick={() => onPageChange(page - 1)}
        >
          Anterior
        </button>
        <span className="pagination-page">Página {page} de {totalPages}</span>
        <button
          type="button"
          className="btn btn-secondary btn-sm"
          disabled={page >= totalPages}
          onClick={() => onPageChange(page + 1)}
        >
          Próxima
        </button>
      </div>
    </div>
  )
}
