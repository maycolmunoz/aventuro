import { clsx } from 'clsx'
import { twMerge } from 'tailwind-merge'

export function cn(...inputs) {
  return twMerge(clsx(inputs))
}

export function initials(name = '') {
  const parts = String(name).trim().split(/\s+/).filter(Boolean)
  if (parts.length === 0) return 'U'
  return parts
    .slice(0, 2)
    .map((part) => part[0].toUpperCase())
    .join('')
}

export function uniqueByName(items = []) {
  const seen = new Set()
  return items.filter((item) => {
    const key = String(item?.name ?? '')
      .trim()
      .toLowerCase()
    if (!key || seen.has(key)) return false
    seen.add(key)
    return true
  })
}

export function clampPage(page, lastPage = 1) {
  const last = Math.max(1, Number.parseInt(lastPage, 10) || 1)
  const current = Number.parseInt(page, 10)
  if (!Number.isFinite(current)) return 1
  return Math.min(Math.max(current, 1), last)
}
