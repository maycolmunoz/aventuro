const usd = new Intl.NumberFormat('en-US', {
  style: 'currency',
  currency: 'USD',
  maximumFractionDigits: 0,
})

export function formatPrice(value) {
  const amount = Number(value)
  return usd.format(Number.isFinite(amount) ? amount : 0)
}

// A 0 priced amount is a real 100% offer, so only fall back on null/undefined.
export function unitPrice(pack) {
  return pack?.priced ?? pack?.price ?? 0
}
