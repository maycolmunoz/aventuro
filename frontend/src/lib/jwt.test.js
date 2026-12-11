import { test } from 'node:test'
import assert from 'node:assert/strict'
import { isTokenExpired } from './jwt.js'

function tokenWithPayload(payload) {
  const body = btoa(JSON.stringify(payload))
    .replace(/\+/g, '-')
    .replace(/\//g, '_')
    .replace(/=+$/, '')

  return `header.${body}.signature`
}

test('treats a token that expires in the future as valid', () => {
  const token = tokenWithPayload({ exp: Math.floor(Date.now() / 1000) + 60 })

  assert.equal(isTokenExpired(token), false)
})

test('treats a token whose expiry has passed as expired', () => {
  const token = tokenWithPayload({ exp: Math.floor(Date.now() / 1000) - 60 })

  assert.equal(isTokenExpired(token), true)
})

test('treats a token without an expiry as valid', () => {
  const token = tokenWithPayload({ sub: '1' })

  assert.equal(isTokenExpired(token), false)
})

test('treats a malformed token as expired', () => {
  assert.equal(isTokenExpired('not-a-jwt'), true)
})
