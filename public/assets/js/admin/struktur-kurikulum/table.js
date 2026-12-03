import { initPaginationKurikulumMerdeka } from "./pagination.js"

export async function initTableKurikulumMerdeka(){
  const tbody = document.querySelector('[admin-table-kurikulum-merdeka]')
  if(!tbody) return

  const params = new URLSearchParams(window.location.search)
  const url = `${BASE_URL}/admin/struktur-kurikulum/kurikulum-merdeka?${params.toString()}`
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

    if(!data.kurikulumMerdeka.length){
      tbody.innerHTML = `
        <tr>
          <td colspan="6" class="text-center py-8 text-gray-500">
            Belum ada data Struktur Kurikulum.
          </td>
        </tr>
      `
      return;
    }

    tbody.innerHTML = data.kurikulumMerdeka.map((item, index) => `
      <tr class="odd:bg-white even:bg-gray-200">
        <td class="px-4 py-2">${(data.pagination.current_page - 1) * data.pagination.limit + index + 1}</td>
        <td class="px-4 py-2">${item.nama_mapel}</td>
        <td class="px-4 py-2">${item.tingkat}</td>
        <td class="px-4 py-2">${item.fase}</td>
        <td class="px-4 py-2">${item.jenis.charAt(0).toUpperCase() + item.jenis.slice(1)}</td>

        <td class="px-4 py-2">
          <button type="button" class="px-2 py-1 text-white rounded bg-green-600 hover:bg-green-500 cursor-pointer" admin-action="edit-kurikulum-merdeka" data-id=${item.id}>
            Edit
          </button>

          <button 
            type="button" 
            admin-action="toggle-kurikulum-merdeka"
            data-id="${item.id}"
            class="${(Number(item.is_active) === 1) ? "bg-red-600 hover:bg-red-500" : "bg-green-600 hover:bg-green-500"} rounded cursor-pointer py-1 px-2 text-white">
            ${(Number(item.is_active) === 1) ? "Nonaktifkan" : "Aktifkan"}
          </button>
        </td>
      </tr>
    `).join('')

    initPaginationKurikulumMerdeka(data.pagination, initTableKurikulumMerdeka)
  }catch(err){
    console.error(err)
  }
}