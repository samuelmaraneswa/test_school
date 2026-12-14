import { showSuccess, showWarning } from "../../utils/sweetAlert.js"
import { clearValidation, showValidation } from "../../utils/validation.js"
import { initTableKurikulumMerdeka } from "./table.js"

export function initCRUDKurikulumMerdeka(){
  handleSubmit()
  handleToggle()
}

function handleSubmit(){
  const btnTambah = document.querySelector('[admin-action="tambah-kurikulum-merdeka"]')
  if(!btnTambah) return

  const modal = document.querySelector('[modal-admin-tambah-kurikulum-merdeka]')
  const modalContent = modal.querySelector('[modal-content]')
  const iconX = modal.querySelector('[admin-action="close-modal"]')
  if(!modal || !modalContent || !iconX) return

  const form = modalContent.querySelector('[admin-form-kurikulum-merdeka]')
  const title = form.querySelector('[admin-title-form]')
  if(!form || !title) return

  const mapel_id = form.querySelector('[name="mapel_id"]')
  const tingkat = form.querySelector('[name="tingkat"]')
  const fase = form.querySelector('[name="fase"]')
  const jenis = form.querySelector('[name="jenis"]')
  const idEl = form.querySelector('[name="id"]')

  if(!mapel_id || !tingkat || !fase || !jenis || !idEl) return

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
    
    title.textContent = 'Tambah Kurikulum Merdeka'  
  })

  iconX.addEventListener('click', closeModal)

  modal.addEventListener('click', (e) => {
    if(e.target === modal){
      closeModal()
    }
  })

  document.addEventListener('click', async (e) => {
    const btnEdit = e.target.closest('[admin-action="edit-kurikulum-merdeka"]')
    if(!btnEdit) return

    const id = btnEdit.dataset.id
// console.log(id);return
    try{
      const res = await fetch(`${BASE_URL}/admin/struktur-kurikulum/kurikulum-merdeka/show/${id}`)
      const data = await res.json()
      // console.log(data); return

      if(!data.success){
        Swal.fire({
          icon: 'error',
          title: 'Gagal',
          text: data.message || 'Data tidak di temukan.'
        })
        return
      }

      idEl.value = data.kurikulumMerdeka.id
      mapel_id.value = data.kurikulumMerdeka.mata_pelajaran_id
      tingkat.value = data.kurikulumMerdeka.tingkat
      fase.value = data.kurikulumMerdeka.fase
      jenis.value = data.kurikulumMerdeka.jenis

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

    if(!mapel_id.value.trim()) errors.mapel_id = "Kurikulum mesti di isi!"
    if(!tingkat.value.trim()) errors.tingkat = "Tingkat mesti di isi!"
    if(!fase.value.trim()) errors.fase = "Fase mesti di isi!"
    if(!jenis.value.trim()) errors.jenis = "Jenis mesti di isi!"

    if(Object.keys(errors).length){
      showValidation(errors)
      return
    }

    const isUpdate = idEl.value.trim() !== ''

    const url =  isUpdate? `${BASE_URL}/admin/struktur-kurikulum/kurikulum-merdeka/update` : `${BASE_URL}/admin/struktur-kurikulum/kurikulum-merdeka/store`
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

      await initTableKurikulumMerdeka()
    }catch(err){
      console.error(err)
    }
  })
}

function handleToggle(){
  const tbody = document.querySelector('[admin-table-kurikulum-merdeka]')
  if(!tbody) return

  tbody.addEventListener('click', async (e) => {
    const btnHapus = e.target.closest('[admin-action="toggle-kurikulum-merdeka"]')
    if(!btnHapus) return

    const result = await showWarning('Apakah kamu yakin ingin mengubah data ini?')
    if(!result.isConfirmed) return
    
    const id = btnHapus.dataset.id
    const csrf = document.querySelector('meta[name="csrf"]').content

    const url = `${BASE_URL}/admin/struktur-kurikulum/kurikulum-merdeka/toggle`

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

      initTableKurikulumMerdeka()
    }catch(err){
      console.error(err)
    }
  })
}