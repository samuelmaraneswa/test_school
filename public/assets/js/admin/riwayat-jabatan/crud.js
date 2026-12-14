import { showSuccess } from "../../utils/sweetAlert.js"
import { clearValidation, showValidation } from "../../utils/validation.js"
import { initTableRiwayatJabatan } from "./table.js"

export function initCRUDRiwayatJabatan(){
  handleSubmit()
}

function handleSubmit(){
  const btnTambah = document.querySelector('[admin-action="tambah-riwayat-jabatan"]')
  if(!btnTambah) return

  const modal = document.querySelector('[modal-admin-riwayat-jabatan]')
  const modalContent = modal.querySelector('[modal-content]')
  const iconX = modal.querySelector('[admin-action="close-modal"]')
  if(!modal || !modalContent || !iconX) return

  const form = modalContent.querySelector('[admin-form-riwayat-jabatan]')
  if(!form) return
  
  const title = form.querySelector('[admin-title-form]')
  const pegawai_id = form.querySelector('[name="pegawai_id"]')
  const jabatan_id = form.querySelector('[name="jabatan_id"]')
  const tahun_id = form.querySelector('[name="tahun_id"]')
  const idEl = form.querySelector('[name="id"]')

  if(!title || !pegawai_id || !jabatan_id || !tahun_id || !idEl) return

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

  document.addEventListener('keydown', (e) => {
    if(e.key === 'Escape' && !modal.classList.contains('invisible')){
      closeModal()
    }
  })

  btnTambah.addEventListener('click', () => {
    form.reset()
    idEl.value = ''

    openModal()
    
    title.textContent = 'Tambah Riwayat Jabatan'  
  })

  iconX.addEventListener('click', closeModal)

  document.addEventListener('click', async (e) => {
    const btnEdit = e.target.closest('[admin-action="edit-riwayat-jabatan"]')
    if(!btnEdit) return

    const id = btnEdit.dataset.id

    try{
      const res = await fetch(`${BASE_URL}/admin/riwayat-jabatan/show/${id}`)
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

      title.textContent = "Edit Riwayat Jabatan Pegawai"

      idEl.value = data.riwayat_jabatan.id
      
      pegawai_id.value = data.riwayat_jabatan.pegawai_id
      jabatan_id.value = data.riwayat_jabatan.jabatan_id
      tahun_id.value = data.riwayat_jabatan.tahun_ajaran_id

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

    if(!pegawai_id.value.trim()) errors.pegawai_id = "Pegawai mesti di isi!"
    if(!jabatan_id.value.trim()) errors.jabatan_id = "Pegawai mesti di isi!"
    if(!tahun_id.value.trim()) errors.tahun_id = "Tahun Ajaran mesti di isi!"

    if(Object.keys(errors).length){
      showValidation(errors)
      return
    }

    const isUpdate = idEl.value.trim() !== ''

    const url =  isUpdate? `${BASE_URL}/admin/riwayat-jabatan/update` : `${BASE_URL}/admin/riwayat-jabatan/store`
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

      initTableRiwayatJabatan()
    }catch(err){
      console.error(err)
    }
  })
}