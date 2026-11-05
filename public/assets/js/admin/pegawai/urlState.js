import { uiStatePegawai } from "./uiStatePegawai.js"

export function updatePegawaiURL() {
  const params = new URLSearchParams()

  if (uiStatePegawai.keyword) {
    params.set('keyword', uiStatePegawai.keyword)
  }

  if (uiStatePegawai.page > 1) {
    params.set('page', uiStatePegawai.page)
  }

  const query = params.toString()

  history.pushState(
    null,
    '',
    query
      ? `${BASE_URL}/admin/pegawai?${query}`
      : `${BASE_URL}/admin/pegawai`
  )
} 

export function getPegawaiQuery() {
  const params = new URLSearchParams()

  if (uiStatePegawai.keyword) {
    params.set('keyword', uiStatePegawai.keyword)
  }

  if (uiStatePegawai.page > 1) {
    params.set('page', uiStatePegawai.page)
  }

  return params.toString()
}

export function getPegawaiReturnURL() {
  const query = getPegawaiQuery()

  return query
    ? `${BASE_URL}/admin/pegawai?${query}`
    : `${BASE_URL}/admin/pegawai`
}