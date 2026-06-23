import { useEffect, useId, useRef, useState } from 'react'
import { api } from '../api/client'

export interface SuggestOption {
  id: number
  label: string
  sublabel?: string
  data?: Record<string, unknown>
}

interface Props {
  label: string
  endpoint: string
  extraParams?: Record<string, string>
  value: number | null
  initialLabel?: string
  placeholder?: string
  required?: boolean
  disabled?: boolean
  onChange: (id: number | null, option?: SuggestOption) => void
  formatOption: (item: Record<string, unknown>) => SuggestOption
}

export function EntitySuggest({
  label,
  endpoint,
  extraParams,
  value,
  initialLabel = '',
  placeholder = 'Digite para buscar...',
  required,
  disabled,
  onChange,
  formatOption,
}: Props) {
  const listId = useId()
  const wrapperRef = useRef<HTMLDivElement>(null)
  const formatRef = useRef(formatOption)
  formatRef.current = formatOption
  const extraParamsKey = JSON.stringify(extraParams || {})
  const [query, setQuery] = useState(initialLabel)
  const [options, setOptions] = useState<SuggestOption[]>([])
  const [open, setOpen] = useState(false)
  const [loading, setLoading] = useState(false)

  useEffect(() => {
    setQuery(initialLabel)
  }, [initialLabel, value])

  useEffect(() => {
    if (!open || disabled) return
    const term = query.trim()
    if (term.length < 1 && !extraParams) {
      setOptions([])
      return
    }

    const timer = setTimeout(async () => {
      setLoading(true)
      try {
        const params = new URLSearchParams(extraParams || {})
        if (term) params.set('q', term)
        const qs = params.toString()
        const data = await api.get<Record<string, unknown>[]>(`${endpoint}${qs ? `?${qs}` : ''}`)
        setOptions(data.map((item) => ({ ...formatRef.current(item), data: item })))
      } catch {
        setOptions([])
      } finally {
        setLoading(false)
      }
    }, 300)

    return () => clearTimeout(timer)
  }, [query, open, endpoint, extraParamsKey, disabled])

  useEffect(() => {
    const handleClick = (e: MouseEvent) => {
      if (wrapperRef.current && !wrapperRef.current.contains(e.target as Node)) {
        setOpen(false)
      }
    }
    document.addEventListener('mousedown', handleClick)
    return () => document.removeEventListener('mousedown', handleClick)
  }, [])

  const select = (option: SuggestOption) => {
    onChange(option.id, option)
    setQuery(option.label)
    setOpen(false)
  }

  const handleInput = (text: string) => {
    setQuery(text)
    setOpen(true)
    if (value !== null) onChange(null)
  }

  return (
    <div className="form-group entity-suggest" ref={wrapperRef}>
      <label>{label}</label>
      <input
        type="text"
        value={query}
        placeholder={placeholder}
        required={required && value === null}
        disabled={disabled}
        autoComplete="off"
        role="combobox"
        aria-expanded={open}
        aria-controls={listId}
        onChange={(e) => handleInput(e.target.value)}
        onFocus={() => setOpen(true)}
      />
      {open && !disabled && (
        <ul id={listId} className="entity-suggest-list" role="listbox">
          {loading && <li className="entity-suggest-empty">Buscando...</li>}
          {!loading && options.length === 0 && (
            <li className="entity-suggest-empty">
              {query.trim() ? 'Nenhum resultado' : 'Digite para buscar'}
            </li>
          )}
          {!loading && options.map((opt) => (
            <li key={opt.id}>
              <button type="button" role="option" onClick={() => select(opt)}>
                <span>{opt.label}</span>
                {opt.sublabel && <small>{opt.sublabel}</small>}
              </button>
            </li>
          ))}
        </ul>
      )}
    </div>
  )
}
