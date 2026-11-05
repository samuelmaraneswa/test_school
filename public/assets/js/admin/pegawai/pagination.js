import { uiStatePegawai } from "./uiStatePegawai.js"
import { updatePegawaiURL } from "./urlState.js"

export function initPagination(data, onChange){
  const pagination = document.querySelector('[data-pagination="pegawai"]')
  if(!pagination) return

  const {current_page, total_pages} = data.pagination

  const isFirstPage = current_page === 1
  const isLastPage = current_page === total_pages

  let options = ''

  for (let i = 1; i <= total_pages; i++) {
    options += `
      <option value="${i}" ${i === current_page ? 'selected' : ''}>
        ${i}
      </option>
    `
  }

  if (total_pages <= 1) {
    pagination.innerHTML = ''
    return
  }

  pagination.innerHTML = `
    <button id="prevPage" ${isFirstPage ? 'disabled' : ''} class="text-sm md:text-base text-white rounded px-2 py-1 ${isFirstPage ? 'bg-gray-400 cursor-not-allowed' : 'bg-gray-800 cursor-pointer hover:bg-gray-900'}">Prev</button>

    <div class="bg-white rounded overflow-hidden border border-gray-600 p-1">
      <select id="pageSelectPegawai" class="focus:outline-none">
        ${options}
      </select>
      <span>/ ${total_pages}</span>
    </div>

    <button id="nextPage" ${isLastPage ? 'disabled' : ''} class="text-sm md:text-base text-white rounded px-2 py-1 ${isLastPage ? 'bg-gray-400 cursor-not-allowed' : 'bg-gray-800 cursor-pointer hover:bg-gray-900'}">Next</button>
  `

  const pageSelect = pagination.querySelector('#pageSelectPegawai')

  pageSelect.addEventListener('change', (e) => {
    uiStatePegawai.page = Number(e.target.value)

    updatePegawaiURL()
    onChange() 
  })

  const prevPage = pagination.querySelector('#prevPage')
  const nextPage = pagination.querySelector('#nextPage')

  prevPage.addEventListener('click', () => {
    if (uiStatePegawai.page <= 1) return

    uiStatePegawai.page--

    updatePegawaiURL()
    onChange()
  })

  nextPage.addEventListener('click', () => {
    if (uiStatePegawai.page >= data.pagination.total_pages) return

    uiStatePegawai.page++

    updatePegawaiURL()
    onChange()
  })
}