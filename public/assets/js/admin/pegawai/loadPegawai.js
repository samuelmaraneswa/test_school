import { renderTable } from "./table.js"
import { initPagination } from "./pagination.js"
import { uiStatePegawai } from "./uiStatePegawai.js"
import { updatePegawaiURL } from "./urlState.js"

export async function loadPegawai() {
  const params = new URLSearchParams({
    page: uiStatePegawai.page, 
    keyword: uiStatePegawai.keyword
  })

  const url = `${BASE_URL}/admin/pegawai?${params}`

  const res = await fetch(url, {
    headers: {
      'X-Requested-With': 'XMLHttpRequest'
    } 
  })

  const data = await res.json()
  // console.log(data)

  if (uiStatePegawai.page !== data.pagination.current_page) {
    uiStatePegawai.page = data.pagination.current_page
    updatePegawaiURL()

    return loadPegawai()
  }

  renderTable(data)
  initPagination(data, loadPegawai)
}