import { showSuccess } from "../../utils/sweetAlert.js"
import { clearValidation, showValidation } from "../../utils/validation.js"
import { initTableRiwayatPenugasan } from "./table.js"

export function initCRUDRiwayatPenugasan(){
  handleSubmit()
}

function handleSubmit(){
  const btnTambah = document.querySelector('[admin-action="tambah-riwayat-penugasan"]')
  if(!btnTambah) return

  const modal = document.querySelector('[modal-admin-riwayat-penugasan]')
  const modalContent = modal.querySelector('[modal-content]')
  const iconX = modal.querySelector('[admin-action="close-modal"]')
  if(!modal || !modalContent || !iconX) return

  const form = modalContent.querySelector('[admin-form-riwayat-penugasan]')
  if(!form) return
  
  const title = form.querySelector('[admin-title-form]')
  const pegawai_id = form.querySelector('[name="pegawai_id"]')
  const penugasan_id = form.querySelector('[name="penugasan_id"]')
  const kelas_id = form.querySelector('[name="kelas_id"]')
  const tahun_id = form.querySelector('[name="tahun_id"]')
  const idEl = form.querySelector('[name="id"]')
  const fieldKelas = form.querySelector('[data-field-kelas]');

  if(!title || !pegawai_id || !penugasan_id || !kelas_id || !fieldKelas || !tahun_id || !idEl) return
// console.log('1'); return;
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

    handlePenugasanChange()
  }

  function handlePenugasanChange(){
    const isWaliKelas = penugasan_id.value === '1'

    fieldKelas.classList.toggle('hidden', !isWaliKelas)

    if(!isWaliKelas){
      kelas_id.value = ''
    }
  }

  penugasan_id.addEventListener('change', handlePenugasanChange)

  handlePenugasanChange()

  document.addEventListener('keydown', (e) => {
    if(e.key === 'Escape' && !modal.classList.contains('invisible')){
      closeModal()
    }
  })

  btnTambah.addEventListener('click', () => {
    form.reset()
    idEl.value = ''

    openModal()
    
    title.textContent = 'Tambah Riwayat Penugasan'  
  })

  iconX.addEventListener('click', closeModal)

  document.addEventListener('click', async (e) => {
    const btnEdit = e.target.closest('[admin-action="edit-riwayat-penugasan"]')
    if(!btnEdit) return

    const id = btnEdit.dataset.id

    try{
      const res = await fetch(`${BASE_URL}/admin/riwayat-penugasan/show/${id}`)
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

      title.textContent = "Edit Riwayat Penugasan Pegawai"

      idEl.value = data.riwayat_penugasan.id
      
      pegawai_id.value = data.riwayat_penugasan.pegawai_id
      penugasan_id.value = data.riwayat_penugasan.jenis_penugasan_id

      handlePenugasanChange()

      kelas_id.value = data.riwayat_penugasan.kelas_id
      tahun_id.value = data.riwayat_penugasan.tahun_ajaran_id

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
    if(!penugasan_id.value.trim()) errors.penugasan_id = "Penugasan mesti di isi!"
    if(!tahun_id.value.trim()) errors.tahun_id = "Tahun Ajaran mesti di isi!"

    if(Object.keys(errors).length){
      showValidation(errors)
      return
    }

    const isUpdate = idEl.value.trim() !== ''

    const url =  isUpdate? `${BASE_URL}/admin/riwayat-penugasan/update` : `${BASE_URL}/admin/riwayat-penugasan/store`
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

      initTableRiwayatPenugasan()
    }catch(err){
      console.error(err)
    }
  })
}