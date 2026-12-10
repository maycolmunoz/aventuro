const usd = new Intl.NumberFormat('en-US', {
  style: 'currency',
  currency: 'USD',
  maximumFractionDigits: 0,
})

export function formatPrice(value) {
  const amount = Number(value)
  return usd.format(Number.isFinite(amount) ? amount : 0)
}
