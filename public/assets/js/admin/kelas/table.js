import { initPaginationKelas } from "./pagination.js"

export async function initTableKelas(){
  const tbody = document.querySelector('[admin-table-kelas]')
  if(!tbody) return

  const params = new URLSearchParams(window.location.search)
  const url = `${BASE_URL}/admin/kelas?${params.toString()}`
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

    if(!data.kelas.length){
      tbody.innerHTML = `
        <tr>
          <td colspan="7" class="text-center py-8 text-gray-500">
            Belum ada data kelas.
          </td>
        </tr>
      `
      return;
    }

    tbody.innerHTML = data.kelas.map((item, index) => `
      <tr class="odd:bg-white even:bg-gray-200">
        <td class="px-4 py-2">${(data.pagination.current_page - 1) * data.pagination.limit + index + 1}</td>
        <td class="px-4 py-2">${item.nama}</td>
        <td class="px-4 py-2">${item.tingkat}</td>

        <td class="px-4 py-2">
          <button type="button" class="px-2 py-1 text-white rounded bg-green-600 hover:bg-green-500 cursor-pointer" admin-action="edit-kelas" data-id=${item.id}>
            Edit
          </button>

          <button 
            type="button" 
            admin-action="hapusKelas"
            data-id="${item.id}"
            class="text-white bg-red-600 hover:bg-red-500 cursor-pointer rounded px-2 py-1">
            Hapus
          </button>
        </td>
      </tr>
    `).join('')

    initPaginationKelas(data.pagination, initTableKelas)
  }catch(err){
    console.error(err)
  }
}