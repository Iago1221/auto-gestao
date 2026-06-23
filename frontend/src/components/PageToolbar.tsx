import type { ReactNode } from 'react'
import { SearchBar } from './SearchBar'

interface Props {
  title: string
  search: string
  onSearchChange: (value: string) => void
  searchPlaceholder?: string
  actions?: ReactNode
}

export function PageToolbar({ title, search, onSearchChange, searchPlaceholder, actions }: Props) {
  return (
    <div className="page-toolbar">
      <div className="page-toolbar-top">
        <h1>{title}</h1>
        {actions && <div className="page-toolbar-actions">{actions}</div>}
      </div>
      <SearchBar value={search} onChange={onSearchChange} placeholder={searchPlaceholder} />
    </div>
  )
}
