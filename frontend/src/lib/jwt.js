export function isTokenExpired(token) {
  if (!token) return true

  try {
    const payload = String(token).split('.')[1]

    if (!payload) return true

    const base64 = payload.replace(/-/g, '+').replace(/_/g, '/')
    const padded = base64.padEnd(Math.ceil(base64.length / 4) * 4, '=')
    const { exp } = JSON.parse(atob(padded))

    return typeof exp === 'number' && exp * 1000 <= Date.now()
  } catch {
    return true
  }
}
