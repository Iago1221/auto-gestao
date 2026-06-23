export function matchesSearch(query: string, ...fields: (string | number | null | undefined)[]): boolean {
  const term = query.trim().toLowerCase()
  if (!term) return true
  return fields.some((f) => String(f ?? '').toLowerCase().includes(term))
}
