import assert from 'node:assert/strict'
import { readFileSync } from 'node:fs'
import test from 'node:test'
import { buildWorld, MAP_HEIGHT, MAP_WIDTH } from './map.js'
import ISO_NUMERIC_TO_ALPHA2 from './isoNumericToAlpha2.js'

const topology = JSON.parse(
  readFileSync(new URL('../../node_modules/world-atlas/countries-110m.json', import.meta.url)),
)

test('maps ISO numeric ids to alpha-2', () => {
  assert.equal(ISO_NUMERIC_TO_ALPHA2['360'], 'ID')
  assert.equal(ISO_NUMERIC_TO_ALPHA2['392'], 'JP')
  assert.equal(ISO_NUMERIC_TO_ALPHA2['152'], 'CL')
})

test('builds paths without Antarctica and with a usable projection', () => {
  const { countries, project } = buildWorld(topology)

  assert.ok(countries.length > 160)
  assert.ok(countries.some((country) => country.code === 'ID'))
  assert.ok(!countries.some((country) => country.code === 'AQ'))
  assert.ok(countries.every((country) => country.path.length > 0))

  const [x, y] = project([118, -2.5])
  assert.ok(x > 0 && x < MAP_WIDTH && y > 0 && y < MAP_HEIGHT)
})
