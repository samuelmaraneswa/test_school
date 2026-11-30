import { initPaginationMapel } from "./pagination.js"

export async function initTableMapel(){
  const tbody = document.querySelector('[admin-table-mapel]')
  if(!tbody) return

  const params = new URLSearchParams(window.location.search)
  const url = `${BASE_URL}/admin/mata-pelajaran?${params.toString()}`
  // console.log(url)

  try{
    const res = await fetch(url, {
      headers: {'X-requested-With': 'XMLHttpRequest'}
    })
    
    const data = await res.json()
    // console.log(data)
    const currentURL = new URL(window.location.href)
    data.pagination.current_page > 1 
      ? currentURL.searchParams.set('page', data.pagination.current_page)
      : currentURL.searchParams.delete('page')

    window.history.replaceState(null, '', currentURL)

    if(!data.mapel.length){
      tbody.innerHTML = `
        <tr>
          <td colspan="5" class="text-center py-8 text-gray-500">
            Belum ada data kelas.
          </td>
        </tr>
      `
      return;
    }

    tbody.innerHTML = data.mapel.map((item, index) => `
      <tr class="odd:bg-white even:bg-gray-200">
        <td class="px-4 py-2">${(data.pagination.current_page - 1) * data.pagination.limit + index + 1}</td>
        <td class="px-4 py-2">${item.nama}</td>
        <td class="px-4 py-2">${item.kode}</td>

        <td class="px-4 py-2">
          <span class="${Number(item.is_active) === 1
            ? 'bg-green-100 text-green-700'
            : 'bg-red-100 text-red-700'} px-2 py-1 rounded text-sm">
            ${Number(item.is_active) === 1 ? 'Aktif' : 'Nonaktif'}
          </span>
        </td>

        <td class="px-4 py-2">
          <button type="button" class="px-2 py-1 text-white rounded bg-green-600 hover:bg-green-500 cursor-pointer" admin-action="edit-mapel" data-id=${item.id}>
            Edit
          </button>

          <button
            type="button"
            data-action="toggle-aktivasi-mapel"
            data-id="${item.id}"
            data-active="${item.is_active}"
            class="${Number(item.is_active) === 1
              ? 'bg-red-600 hover:bg-red-700'
              : 'bg-green-600 hover:bg-green-700'} text-white px-2 py-1 rounded cursor-pointer">
            ${Number(item.is_active) === 1 ? 'Nonaktifkan' : 'Aktifkan'}
          </button>

        </td>
      </tr>
    `).join('')

    initPaginationMapel(data.pagination, initTableMapel)
  }catch(err){
    console.error(err)
  }
}