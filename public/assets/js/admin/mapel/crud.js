import { showSuccess, showWarning } from "../../utils/sweetAlert.js"
import { clearValidation, showValidation } from "../../utils/validation.js"
import { initTableMapel } from "./table.js"

export function initCRUDMapel(){
  handleSubmit()
  handleToggle()
}

function handleSubmit(){
  const btnTambah = document.querySelector('[admin-action="tambah-mapel"]')
  if(!btnTambah) return

  const modal = document.querySelector('[admin-modal-mapel]')
  const modalContent = modal.querySelector('[modal-content]')
  const iconX = modal.querySelector('[admin-action="close-modal-mapel"]')
  if(!modal || !modalContent || !iconX) return

  const form = modalContent.querySelector('[admin-form-mapel]')
  const title = modalContent.querySelector('[title-form]')
  if(!form || !title) return

  const nama = form.querySelector('[name="nama"]')
  const kelompok = form.querySelector('[name="kelompok_id"]')
  const kode = form.querySelector('[name="kode"]')
  const idEl = form.querySelector('[name="id"]')

  if(!nama || !kelompok || !kode || !idEl) return

  function openModal(){
    modal.classList.remove('opacity-0', 'invisible')
    modalContent.classList.remove('translate-y-[3.75]')

    clearValidation()
  }

  function closeModal(){
    modal.classList.add('opacity-0', 'invisible')
    modalContent.classList.add('translate-y-[3.75]')

    form.reset()
  }

  btnTambah.addEventListener('click', () => {
    openModal()
    
    title.textContent = 'Tambah Mata Pelajaran'  
  })

  iconX.addEventListener('click', closeModal)

  modal.addEventListener('click', (e) => {
    if(e.target === modal){
      closeModal()
    }
  })

  document.addEventListener('click', async (e) => {
    const btnEdit = e.target.closest('[admin-action="edit-mapel"]')
    if(!btnEdit) return

    const id = btnEdit.dataset.id

    try{
      const res = await fetch(`${BASE_URL}/admin/mata-pelajaran/show/${id}`)
      const data = await res.json()
      console.log(data)

      if(!data.success){
        Swal.fire({
          icon: 'error',
          title: 'Gagal',
          text: data.message || 'Data tidak di temukan.'
        })
        return
      }

      idEl.value = data.mapel.id
      nama.value = data.mapel.nama
      kelompok.value = data.mapel.kelompok_id ?? ''
      kode.value = data.mapel.kode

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

    if(!nama.value.trim()) errors.nama = "Nama mata pelajaran mesti di isi!"
    if(!kode.value.trim()) errors.kode = "kode mata pelajaran mesti di isi!"

    if(Object.keys(errors).length){
      showValidation(errors)
      return
    }

    const isUpdate = idEl.value.trim() !== ''

    const url =  isUpdate? `${BASE_URL}/admin/mata-pelajaran/update` : `${BASE_URL}/admin/mata-pelajaran/store`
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

      initTableMapel()
    }catch(err){
      console.error(err)
    }
  })
}

function handleToggle(){
  const tbody = document.querySelector('[admin-table-mapel]')
  if(!tbody) return

  tbody.addEventListener('click', async (e) => {
    const btnHapus = e.target.closest('[data-action="toggle-aktivasi-mapel"]')
    if(!btnHapus) return

    const result = await showWarning('Apakah kamu yakin ingin mengubah status mata pelajaran ini?')
    if(!result.isConfirmed) return
    
    const id = btnHapus.dataset.id
    const csrf = document.querySelector('meta[name="csrf"]').content

    const url = `${BASE_URL}/admin/mata-pelajaran/toggle`

    try{
      const res = await fetch(url, {
        method: 'POST',
        headers: {
          'Accept': 'application/json',
          'X-CSRF-TOKEN': csrf
        },
        body: JSON.stringify({id})
      })

      const data = await res.json()
      // console.log(data)

      if(!res.ok){
        Swal.fire({
          icon: 'error',
          title: 'Gagal',
          text: data.message || 'Data tidak di temukan.'
        })
        return
      }

      await showSuccess(data.message)

      initTableMapel()
    }catch(err){
      console.error(err)
    }
  })
}