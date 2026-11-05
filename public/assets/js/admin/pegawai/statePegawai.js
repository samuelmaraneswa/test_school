import { uiStatePegawai } from "./uiStatePegawai.js"

export function initPegawaiState() {
  const params = new URLSearchParams(window.location.search)

  uiStatePegawai.page = Number(params.get('page')) || 1
  uiStatePegawai.keyword = params.get('keyword') || ''
}