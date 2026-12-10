import { geoNaturalEarth1, geoPath } from 'd3-geo'
import { feature } from 'topojson-client'
import ISO_NUMERIC_TO_ALPHA2 from './isoNumericToAlpha2.js'

export const MAP_WIDTH = 960
export const MAP_HEIGHT = 480

export function buildWorld(topology, { width = MAP_WIDTH, height = MAP_HEIGHT } = {}) {
  const features = feature(topology, topology.objects.countries).features.filter(
    (item) => item.id != null && String(item.id) !== '010',
  )
  const projection = geoNaturalEarth1().fitExtent(
    [
      [8, 8],
      [width - 8, height - 8],
    ],
    { type: 'FeatureCollection', features },
  )
  const path = geoPath(projection)

  const countries = features
    .map((item) => ({
      code: ISO_NUMERIC_TO_ALPHA2[String(item.id)] ?? null,
      name: item.properties.name,
      path: path(item),
    }))
    .filter((item) => item.code)

  return { countries, project: (coordinates) => projection(coordinates) }
}
