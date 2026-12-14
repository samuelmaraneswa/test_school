import { initPaginationRiwayatJabatan } from "./pagination.js"

export async function initTableRiwayatJabatan(){
  const tbody = document.querySelector('[admin-table-riwayat-jabatan]')
  if(!tbody) return

  const params = new URLSearchParams(window.location.search)
  const url = `${BASE_URL}/admin/riwayat-jabatan?${params.toString()}`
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

    if(!data.riwayatJabatan.length){
      tbody.innerHTML = `
        <tr>
          <td colspan="5" class="text-center py-8 text-gray-500">
            Belum ada data.
          </td>
        </tr>
      `
      return;
    }

    tbody.innerHTML = data.riwayatJabatan.map((item, index) => `
      <tr class="odd:bg-white even:bg-gray-200">
        <td class="px-4 py-2">${(data.pagination.current_page - 1) * data.pagination.limit + index + 1}</td>
        <td class="px-4 py-2">${item.nama_pegawai}</td>
        <td class="px-4 py-2">${item.nama_jabatan}</td>
        <td class="px-4 py-2">${item.nama_tahun}</td>

        <td class="px-4 py-2">
          <button type="button" class="px-2 py-1 text-white rounded bg-green-600 hover:bg-green-500 cursor-pointer" admin-action="edit-riwayat-jabatan" data-id=${item.id}>
            Edit
          </button>
        </td>
      </tr>
    `).join('')

    initPaginationRiwayatJabatan(data.pagination, initTableRiwayatJabatan)
  }catch(err){
    console.error(err)
  }
}