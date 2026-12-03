import { showSuccess, showWarning } from "../../utils/sweetAlert.js"
import { clearValidation, showValidation } from "../../utils/validation.js"
import { initTableSemester } from "./table.js"

export function initCRUDSemester(){
  handleSubmit()
  toggleAktivation()
}

function handleSubmit(){
  const btnTambah = document.querySelector('[data-action="tambah-semester"]')
  const tbody = document.querySelector('[data-admin-semester-table]')
  if(!btnTambah || !tbody) return

  const modal = document.querySelector('[modal-semester]')
  if(!modal) return

  const modalContent = modal.querySelector('[data-modal-content]')
  const iconX = modal.querySelector('[data-action="close-modal-semester"]')
  if(!modalContent || !iconX) return

  const form = modalContent.querySelector('[data-form-semester]')
  if(!form) return

  const idEl = form.querySelector('[name="id"]')
  const tahun_ajaran_id = form.querySelector('[name="tahun_ajaran_id"]')
  const nama = form.querySelector('[name="nama"]')
  const tanggal_mulai = form.querySelector('[name="tanggal_mulai"]')
  const tanggal_selesai = form.querySelector('[name="tanggal_selesai"]')

  function openModal(){
    modal.classList.remove('opacity-0', 'invisible')
    modalContent.classList.remove('translate-y-[3.75]')
    iconX.classList.remove('translate-y-[3.75]')

    clearValidation()
  }

  function closeModal(){
    modal.classList.add('opacity-0', 'invisible')
    modalContent.classList.add('translate-y-[3.75]')
    iconX.classList.add('translate-y-[3.75]')

    form.reset()
    idEl.value = ''

    clearValidation()
  }

  btnTambah.addEventListener('click', () => {
    form.reset()
    idEl.value = ''

    openModal()
  })
  
  iconX.addEventListener('click', closeModal)

  tbody.addEventListener('click', async (e) => {
    const btnEdit = e.target.closest('[data-action="edit-semester"]')
    if(!btnEdit) return

    const id = btnEdit.dataset.id
    try{
      const res = await fetch(`${BASE_URL}/admin/semester/show/${id}`)
      const data = await res.json()
      // console.log(data) 

      if(!data.success){
        Swal.fire({
          icon: 'error',
          title: 'Gagal',
          text: data.message || 'Data tidak di temukan.'
        })
        return
      }

      idEl.value = data.semester.id
      tahun_ajaran_id.value = data.semester.tahun_ajaran_id
      nama.value = data.semester.nama
      tanggal_mulai.value = data.semester.tanggal_mulai
      tanggal_selesai.value = data.semester.tanggal_selesai

      clearValidation()
      openModal()
    }catch(err){
      console.error(err)
    }
  })

  form.addEventListener('submit', async (e) => {
    e.preventDefault()
    clearValidation()

    const errors = {}
    if(!tahun_ajaran_id.value.trim()) errors.tahun_ajaran_id = "Tahun Ajaran harus di isi."
    if(!nama.value.trim()) errors.nama = "Nama harus di isi."
    if(!tanggal_mulai.value.trim()) errors.tanggal_mulai = "Tanggal mulai harus di isi."
    if(!tanggal_selesai.value.trim()) errors.tanggal_selesai = "Tanggal selesai harus di isi."

    if (tanggal_mulai.value && tanggal_selesai.value && tanggal_selesai.value <= tanggal_mulai.value) {
      errors.tanggal_selesai = 'Tanggal selesai harus setelah tanggal mulai!'
    }

    if(Object.keys(errors).length){
      showValidation(errors)
      return
    }

    const isUpdate = idEl.value.trim() !== ""

    const formData = new FormData(form)
    const url = isUpdate ? `${BASE_URL}/admin/semester/update` : `${BASE_URL}/admin/semester/store`

    try{
      const res = await fetch(url,{
        method: "POST",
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
            text: data.message || "Terjadi kesalahan pada sistem."
          })
        }
        return
      }

      closeModal()

      await showSuccess(data.message)

      await initTableSemester()
    }catch(err){
      console.error(err)
    }
  })  
}

function toggleAktivation(){
  const tbody = document.querySelector('[data-admin-semester-table]')
  if(!tbody) return

  tbody.addEventListener('click', async (e) => {
    const btnAktivasi = e.target.closest('[data-action="toggleAktivasiSemester"]')
    if(!btnAktivasi) return

    const result = await showWarning('Apakah kamu yakin ingin mengubah status aktivasi semester ini?')
    if(!result.isConfirmed) return

    const id = btnAktivasi.dataset.id
    const csrf = document.querySelector('meta[name="csrf"]').content
    
    try{
      const res = await fetch(`${BASE_URL}/admin/semester/toggle`, {
        method: "POST",
        headers: {
          'Content-Type' : 'application/json',
          'X-Requested-With' : 'XMLHttpRequest',
          'X-CSRF-Token' : csrf
        },
        body: JSON.stringify({id})
      })

      const data = await res.json()
      // console.log(data)
      if(!data.success){
        Swal.fire({
          icon: 'error',
          title: 'Gagal',
          text: data.message || 'Terjadi kesalahan pada sistem.'
        })
        return
      }

      await showSuccess(data.message)
      await initTableSemester()
    }catch(err){
      console.log(err)
    }
  })
}