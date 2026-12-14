import { showSuccess, showWarning } from "../../utils/sweetAlert.js"
import { clearValidation, showValidation } from "../../utils/validation.js"
import { initTableKelas } from "./table.js"

export function initCRUDKelas(){
  handleSubmit()
  handleDelete()
}

function handleSubmit(){
  const btnTambah = document.querySelector('[admin-action="tambah-kelas"]')
  if(!btnTambah) return

  const modal = document.querySelector('[modal-admin-tambah-kelas]')
  const modalContent = modal.querySelector('[modal-content]')
  const iconX = modal.querySelector('[admin-action="close-modal-kelas"]')
  if(!modal || !modalContent || !iconX) return

  const form = modalContent.querySelector('[admin-form-kelas]')
  const title = modalContent.querySelector('[admin-title-form]')
  if(!form || !title) return

  const nama = form.querySelector('[name="nama"]')
  const tingkat = form.querySelector('[name="tingkat"]')
  const idEl = form.querySelector('[name="id"]')

  if(!nama || !tingkat || !idEl) return

  function openModal(){
    modal.classList.remove('opacity-0', 'invisible')
    modalContent.classList.remove('translate-y-[3.75]')

    clearValidation()
  }

  function closeModal(){
    modal.classList.add('opacity-0', 'invisible')
    modalContent.classList.add('translate-y-[3.75]')

    form.reset()
    idEl.value = ''
  }

  btnTambah.addEventListener('click', () => {
    form.reset()
    idEl.value = ''

    openModal()
    
    title.textContent = 'Tambah Kelas'  
  })

  iconX.addEventListener('click', closeModal)

  modal.addEventListener('click', (e) => {
    if(e.target === modal){
      closeModal()
    }
  })

  document.addEventListener('click', async (e) => {
    const btnEdit = e.target.closest('[admin-action="edit-kelas"]')
    if(!btnEdit) return

    const id = btnEdit.dataset.id

    try{
      const res = await fetch(`${BASE_URL}/admin/kelas/show/${id}`)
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

      idEl.value = data.kelas.id
      nama.value = data.kelas.nama
      tingkat.value = data.kelas.tingkat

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

    if(!nama.value.trim()) errors.nama = "Nama kelas mesti di isi!"
    if(!tingkat.value.trim()) errors.tingkat = "Tingkat kelas mesti di isi!"

    if(Object.keys(errors).length){
      showValidation(errors)
      return
    }

    const isUpdate = idEl.value.trim() !== ''

    const url =  isUpdate? `${BASE_URL}/admin/kelas/update` : `${BASE_URL}/admin/kelas/store`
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

      await initTableKelas()
    }catch(err){
      console.error(err)
    }
  })
}

function handleDelete(){
  const tbody = document.querySelector('[admin-table-kelas]')
  if(!tbody) return

  tbody.addEventListener('click', async (e) => {
    const btnHapus = e.target.closest('[admin-action="hapusKelas"]')
    if(!btnHapus) return

    const result = await showWarning('Apakah kamu yakin ingin menghapus kelas ini?')
    if(!result.isConfirmed) return
    
    const id = btnHapus.dataset.id
    const csrf = document.querySelector('meta[name="csrf"]').content

    const url = `${BASE_URL}/admin/kelas/destroy`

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

      initTableKelas()
    }catch(err){
      console.error(err)
    }
  })
}