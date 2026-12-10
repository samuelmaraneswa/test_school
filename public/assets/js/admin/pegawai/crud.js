import { navigateAdmin } from "../../sidebar.js"
import { loadPegawai } from "./loadPegawai.js"
import { getPegawaiReturnURL } from "./urlState.js"

export function initCRUDPegawai() {
  handleTambah()
  handleUpdate()
  handleDelete() 
}

function showValidation(errors) {
  Object.entries(errors).forEach(([field, message]) => {
    const form = document.querySelector('[data-form-register-pegawai]')
    if(!form) return

    const el = form.querySelector(`[data-error-field="${field}"]`)
    if (el) {
      el.textContent = message
    }
  })
}

function clearValidation() {
  const form = document.querySelector('[data-form-register-pegawai]')
  if(!form) return
  form.querySelectorAll('[data-error-field]').forEach(el => {
    el.textContent = ''
  })
}

async function handleTambah(){
  const form = document.querySelector('[data-form-register-pegawai]')
  if (!form) return
 
  const idEl = form.querySelector('[data-register-user-id]');
  if (idEl && idEl.value.trim()) return;

  async function generateKode(){
    const response = await fetch(`${BASE_URL}/admin/pegawai/generateKode`)

    return await response.json()
  }

  const kode = await generateKode()
  // console.log(kode)
  const kode_pegawai = form.querySelector('[data-register-user-kode_pegawai]')
  const login_id = form.querySelector('[data-register-user-login_id]')
  if(!kode_pegawai || !login_id) return

  kode_pegawai.value = kode.kode_pegawai
  login_id.value = kode.kode_pegawai

  const namaLengkap = form.querySelector('[data-register-user-nama_lengkap]')
  const jabatan_id = form.querySelector('[data-register-user-jabatan_id]')
  const role = form.querySelector('[data-register-user-role]')

  if(!namaLengkap || !jabatan_id || !role) return

  form.addEventListener('submit', async (e) => {
    e.preventDefault()

    clearValidation()

    const errors = {}

    if (!role.value.trim()) errors.role = 'Role wajib di isi!'
    if (!namaLengkap.value.trim()) errors.nama_lengkap = 'Nama Lengkap wajib di isi!'
    if (!jabatan_id.value.trim()) errors.jabatan_id = 'Jabatan wajib di isi!'

    if (Object.keys(errors).length) {
      showValidation(errors)
      return
    }

    const formData = new FormData(form)

    try {
      const res = await fetch(`${BASE_URL}/admin/pegawai/store`, {
        method: 'POST',
        body: formData
      })

      const data = await res.json()
      // console.log(data)

      if (!data.success) {
        if(data.errors){
          showValidation(data.errors)
        }else{
          Swal.fire({
            icon: 'error',
            title: 'Gagal',
            text: data.message || 'Terjadi kesalahan pada sistem',
          })
        }
        return
      }

      Swal.fire({
        icon: 'success',
        title: 'Berhasil',
        text: 'Register berhasil',
        timer: 1500,
        showConfirmButton: false
      }).then(async () => {
        await navigateAdmin(`${BASE_URL}/admin/pegawai`)
      })

    } catch (err) {
      console.error(err)
    }
  })
} 

function handleUpdate(){
  const form = document.querySelector('[data-form-register-pegawai]')
  if (!form) return

  const idEl = form.querySelector('[data-register-user-id]')
  if(!idEl || !idEl.value.trim()) return;

  const kode_pegawai = form.querySelector('[data-register-user-kode_pegawai]')
  const login_id = form.querySelector('[data-register-user-login_id]')
  if(!kode_pegawai || !login_id) return 

  const namaLengkap = form.querySelector('[data-register-user-nama_lengkap]')
  const jabatan_id = form.querySelector('[data-register-user-jabatan_id]')
  const role = form.querySelector('[data-register-user-role]')

  if(!namaLengkap || !jabatan_id || !role) return

  form.addEventListener('submit', async (e) => {
    e.preventDefault()

    clearValidation()

    const errors = {}

    if (!role.value.trim()) errors.role = 'Role wajib di isi!'
    if (!namaLengkap.value.trim()) errors.nama_lengkap = 'Nama Lengkap wajib di isi!'
    if (!jabatan_id.value.trim()) errors.jabatan_id = 'Jabatan wajib di isi!'

    if (Object.keys(errors).length) {
      showValidation(errors)
      return
    }

    const formData = new FormData(form)

    try {
      const res = await fetch(`${BASE_URL}/admin/pegawai/update`, {
        method: 'POST',
        body: formData
      })

      const data = await res.json()
      // console.log(data)

      if(!data.success){
        if(data.errors){
          showValidation(data.errors)
        }else{
          Swal.fire({
            icon: 'error',
            title: 'Gagal',
            text: data.message || 'Terjadi kesalahan pada sistem',
          })
        }
        return
      }

      Swal.fire({
        icon: 'success',
        title: 'Berhasil',
        text: 'Update berhasil',
        timer: 1500,
        showConfirmButton: false
      }).then(async () => {
        await navigateAdmin(getPegawaiReturnURL())
      })

    } catch (err) {
      console.error(err)
    }
  })
}

function handleDelete(){
  const tbody = document.querySelector('[data-admin-pegawai-table]')
  if (!tbody) return

  tbody.addEventListener('submit', async (e) => {
    const form = e.target.closest('[data-form-delete-pegawai]')
    const csrf = document.querySelector('meta[name="csrf"]')?.getAttribute('content')
    
    if(!form) return
    e.preventDefault()
    
    const result = await Swal.fire({
      title: 'Nonaktifkan User?',
      text: 'User akan di nonaktifkan.',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Ya, lanjut',
      cancelButtonText: 'Batal'
    })

    if(!result.isConfirmed) return
    
    const formData = new FormData(form)
    formData.append('csrf_token', csrf)
    
    try{
      const res = await fetch(`${BASE_URL}/admin/pegawai/delete`, {
        method: "POST",
        body: formData
      })

      const data = await res.json()
      console.log(data)
      if(!data.success){
        Swal.fire({
          icon: 'error',
          title: 'Gagal',
          text: data.message || 'Data gagal di nonaktifkan.',
          confirmButtonText: 'Ok'
        })
        return
      }

      Swal.fire({
        icon: 'success',
        title: 'Berhasil',
        text: 'Data berhasil di nonaktifkan',
        timer: 1500,
        showConfirmButton: false
      }).then(() => {
        loadPegawai()
      })

    }catch(err){
      console.error(err)
    }
  })
}