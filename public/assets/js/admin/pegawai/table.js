import { uiStatePegawai } from "./uiStatePegawai.js";
import { getPegawaiQuery } from "./urlState.js";

export async function renderTable(data){ 
  const tbody = document.querySelector('[data-admin-pegawai-table]')
  if(!tbody) return

  const query = getPegawaiQuery()
  
  tbody.innerHTML = data.users.map((user, index) => `
    <tr class="odd:bg-white even:bg-gray-100">
      <td class="px-4 py-2">${(uiStatePegawai.page - 1) * data.pagination.limit + index + 1}</td>
      <td class="px-4 py-2">${user.nama_lengkap}</td>
      <td class="px-4 py-2">${user.nama_jabatan}</td>
      <td class="px-4 py-2">${user.login_id}</td>
      <td class="px-4 py-2 flex items-center gap-4">
        <a href="${BASE_URL}/admin/pegawai/detail/${user.id}${query ? `?${query}` : ''}"class="px-3 py-1 bg-gray-200 cursor-pointer hover:bg-gray-300 text-black rounded" data-user-id="${user.id}" data-action="navigate-admin">
          Detail
        </a> 

        <a href="${BASE_URL}/admin/pegawai/edit/${user.id}${query ? `?${query}` : ''}" class="px-3 py-1 bg-green-500 cursor-pointer hover:bg-green-700 text-white rounded" data-action="navigate-admin" data-user-id="${user.id}">Edit</a>

        <form data-form-delete-pegawai>
          <input type="hidden" name="id" value="${user.id}">

          <button type="submit" class="px-3 py-1 bg-red-500 cursor-pointer hover:bg-red-700 text-white rounded">
            Delete
          </button>

        </form>
      </td>
    </tr>
  `).join('');
}