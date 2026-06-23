import { useEffect, useMemo, useState } from 'react'
import { DEFAULT_PAGE_SIZE, paginate } from '../utils/pagination'

export function usePagedList<T>(items: T[], resetKey = '', pageSize = DEFAULT_PAGE_SIZE) {
  const [page, setPage] = useState(1)

  useEffect(() => {
    setPage(1)
  }, [resetKey])

  const result = useMemo(() => paginate(items, page, pageSize), [items, page, pageSize])

  useEffect(() => {
    if (page > result.totalPages) setPage(result.totalPages)
  }, [page, result.totalPages])

  return { ...result, setPage }
}
