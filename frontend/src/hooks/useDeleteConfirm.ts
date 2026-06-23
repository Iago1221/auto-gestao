import { useState } from 'react'

export function useDeleteConfirm<T>() {
  const [target, setTarget] = useState<T | null>(null)
  const [loading, setLoading] = useState(false)

  const cancel = () => {
    if (!loading) setTarget(null)
  }

  const run = async (action: (item: T) => Promise<void>) => {
    if (!target) return
    setLoading(true)
    try {
      await action(target)
      setTarget(null)
    } finally {
      setLoading(false)
    }
  }

  return { target, loading, ask: setTarget, cancel, run }
}
