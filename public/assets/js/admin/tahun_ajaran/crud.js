import { showSuccess, showWarning } from "../../utils/sweetAlert.js"
import { clearValidation, showValidation } from "../../utils/validation.js"
import { initTable } from "./table.js"

export function initCRUDTahunAjaran(){
  handleSubmit() 
  handleToggle()
}

function handleSubmit(){
  const btnTambah = document.querySelector('[data-action="tambah-tahun-ajaran"]')
  if(!btnTambah) return

  const modal = document.querySelector('[modal-tambah-tahun-ajaran]')
  const modalContent = modal.querySelector('[data-modal-content]')
  const iconX = modal.querySelector('[data-action="close-modal-tahun-ajaran"]')
  if(!modal || !modalContent || !iconX) return

  const form = modalContent.querySelector('[data-form-tahun-ajaran]')
  if(!form) return

  const nama = form.querySelector('[name="nama"]')
  const tanggal_mulai = form.querySelector('[name="tanggal_mulai"]')
  const tanggal_selesai = form.querySelector('[name="tanggal_selesai"]')
  const idEl = form.querySelector('[name="id"]')

  if(!nama || !tanggal_mulai || !tanggal_selesai || !idEl) return

  function openModal(){
    modal.classList.remove('opacity-0', 'invisible')
    modalContent.classList.remove('translate-y-[3.75]')
    iconX.classList.remove('translate-y-[3.75]')
  }

  function closeModal(){
    modal.classList.add('opacity-0', 'invisible')
    modalContent.classList.add('translate-y-[3.75]')
    iconX.classList.add('translate-y-[3.75]')

    form.reset()
    idEl.value = ''
  }

  btnTambah.addEventListener('click', () => {
    form.reset()
    idEl.value = ''
    clearValidation()
    openModal()  
  })

  modal.addEventListener('click', (e) => {
    if(e.target === modal){
      closeModal()
    }
  })

  iconX.addEventListener('click', closeModal)

  document.addEventListener('click', async (e) => {
    const btnEdit = e.target.closest('[data-action="edit-tahun-ajaran"]')
    if(!btnEdit) return

    const id = btnEdit.dataset.id

    try{
      const res = await fetch(`${BASE_URL}/admin/tahun_ajaran/show/${id}`)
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

      idEl.value = data.tahun_ajaran.id
      nama.value = data.tahun_ajaran.nama
      tanggal_mulai.value = data.tahun_ajaran.tanggal_mulai
      tanggal_selesai.value = data.tahun_ajaran.tanggal_selesai

      clearValidation()
      openModal()
    }catch(err){
      console.error(err)
    }
  })
  
  form.addEventListener('submit', async (e) => {
    e.preventDefault()
    clearValidation()

    const errors = {};

    if(!nama.value.trim()) errors.nama = "Nama tahun ajaran mesti di isi!"
    if(!tanggal_mulai.value.trim()) errors.tanggal_mulai = "Tanggal Mulai tahun ajaran mesti di isi!"
    if(!tanggal_selesai.value.trim()) errors.tanggal_selesai = "Tanggal selesai tahun ajaran mesti di isi!"

    if (tanggal_mulai.value && tanggal_selesai.value && tanggal_selesai.value <= tanggal_mulai.value) {
      errors.tanggal_selesai = 'Tanggal selesai harus setelah tanggal mulai!'
    }

    if(Object.keys(errors).length){
      showValidation(errors)
      return
    }

    const isUpdate = idEl.value.trim() !== ''

    const url =  isUpdate? `${BASE_URL}/admin/tahun_ajaran/update` : `${BASE_URL}/admin/tahun_ajaran/store`
    const formData = new FormData(form)

    try{
      const res = await fetch(url, {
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

      await initTable()
    }catch(err){
      console.error(err)
    }
  })
}

function handleToggle(){
  document.addEventListener('click', async (e) => {
    const button = e.target.closest('[data-action="toggle-aktivasi-tahun-ajaran"]')
    if(!button) return

    const result = await showWarning('Apakah kamu yakin ingin mengubah status aktivasi tahun ajaran ini?')
    if(!result.isConfirmed) return

    const id = button.dataset.id
    
    const csrf = document.querySelector('meta[name="csrf"]').content

    try{
      const res = await fetch(`${BASE_URL}/admin/tahun-ajaran/toggle`, {
        method: 'POST',
        headers: {
          'Content-Type' : 'application/json',
          'X-Requested-With' : 'XMLHttpRequest',
          'X-CSRF-Token' : csrf
        },
        // body: JSON.stringify({
        //   id: id,
        //   csrf_token: csrf
        // })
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
      await initTable()
    }catch(err){
      console.error(err)
    }
  })
}