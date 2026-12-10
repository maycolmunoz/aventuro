import test from 'node:test'
import assert from 'node:assert/strict'

import { formatPrice, unitPrice } from './format.js'
import { clampPage, cn, initials, uniqueByName } from './utils.js'

test('formatPrice formats whole-dollar amounts', () => {
  assert.equal(formatPrice(12831), '$12,831')
  assert.equal(formatPrice(0), '$0')
})

test('unitPrice keeps a real zero price from a full discount', () => {
  assert.equal(unitPrice({ price: 2000, priced: 0 }), 0)
  assert.equal(unitPrice({ price: 2000, priced: null }), 2000)
  assert.equal(unitPrice(null), 0)
})

test('initials takes the first letter of the first two words', () => {
  assert.equal(initials('Ada Lovelace'), 'AL')
  assert.equal(initials('  ada   byron  king '), 'AB')
  assert.equal(initials(''), 'U')
})

test('uniqueByName keeps the first item of each name', () => {
  const result = uniqueByName([
    { id: 1, name: 'Beach' },
    { id: 2, name: 'Beach' },
    { id: 3, name: 'Safari' },
  ])

  assert.deepEqual(result, [
    { id: 1, name: 'Beach' },
    { id: 3, name: 'Safari' },
  ])
})

test('clampPage coerces and clamps page numbers', () => {
  assert.equal(clampPage('9', 3), 3)
  assert.equal(clampPage(0, 3), 1)
  assert.equal(clampPage('nope', 3), 1)
  assert.equal(clampPage(2, 3), 2)
})

test('cn merges conflicting tailwind classes', () => {
  assert.equal(cn('px-2', 'px-4'), 'px-4')
})
