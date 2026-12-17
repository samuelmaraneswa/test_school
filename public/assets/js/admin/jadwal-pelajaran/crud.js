// import { showSuccess } from "../../utils/sweetAlert.js"
import { showSuccess } from "../../utils/sweetAlert.js"
import { clearValidation, showValidation } from "../../utils/validation.js"

export function initCRUDJadwalPelajaran(){
  handleSubmit()
}

function handleSubmit(){
  const btnTambah = document.querySelector('[admin-action="tambah-jadwal-pelajaran"]')
  if(!btnTambah) return
  const modal = document.querySelector('[modal-admin-jadwal-pelajaran]')
  if(!modal) return
  
  const modalContent = modal.querySelector('[modal-content]')
  const iconX = modal.querySelector('[admin-action="close-modal"]')
  if(!modal || !modalContent || !iconX) return
  
  const form = modalContent.querySelector('[admin-form-jadwal-pelajaran]')
  if(!form) return
  
  const title = form.querySelector('[admin-title-form]')
  const hari = form.querySelector('[name="hari"]')
  const jam_mulai = form.querySelector('[name="jam_mulai"]')
  const jam_selesai = form.querySelector('[name="jam_selesai"]')
  const kelas_id = form.querySelector('[name="kelas_id"]')
  const mapel_id = form.querySelector('[name="mapel_id"]')
  const pegawai_id = form.querySelector('[name="pegawai_id"]')
  const semester_id = form.querySelector('[name="semester_id"]')
  const tahun_id = form.querySelector('[name="tahun_id"]')
  const idEl = form.querySelector('[name="id"]')
  const mapelInput = form.querySelector('#mapel')
  const mapelSuggestion = form.querySelector('[data-mapel-suggestion]')
  const iconXMapel = form.querySelector('[admin-action="clear-input-mapel"]')
  
  if(!title || !hari || !jam_mulai || !jam_selesai || !kelas_id || !mapel_id || !pegawai_id  || !semester_id || !tahun_id || !idEl || !mapelInput || !mapelSuggestion || !iconXMapel) return
  // console.log('1'); return;
  
  let activeIndexMapel = -1;
  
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

    mapelSuggestion.classList.add('hidden')
    iconXMapel.classList.add('hidden')
    mapelSuggestion.innerHTML = ''
    activeIndexMapel = -1
  }

  mapelInput.addEventListener('input', async () => {
    const keyword = mapelInput.value.trim()

    mapel_id.value = ''

    if(!keyword){
      mapelSuggestion.classList.add('hidden')
      mapelSuggestion.innerHTML = ''
      iconXMapel.classList.add('hidden')
      return
    }

    try{
      const res = await fetch(`${BASE_URL}/admin/jadwal-pelajaran/suggestion-mapel?keyword=${encodeURIComponent(keyword)}`)
      const data = await res.json()
      // console.log(data); 

      if(!data.success){
        console.log(data.message)
        return
      }

      mapelSuggestion.innerHTML = ''

      if(data.mapel.length === 0){
        mapelSuggestion.innerHTML = `
          <div class="px-3 py-2 text-red-500 italic text-sm">
            *Mata pelajaran tidak ditemukan*
          </div>
        `

        mapelSuggestion.classList.remove('hidden')
        return
      }

      data.mapel.forEach(item => {
        const div = document.createElement('div')

        div.dataset.mapelItem = ''

        div.className = 'px-2 py-1 cursor-pointer hover:bg-gray-100 border-b border-gray-300 max-h-20'
        div.textContent = item.nama

        div.addEventListener('click', () => {
          mapelInput.value = item.nama
          mapel_id.value = item.id

          activeIndexMapel = -1

          mapelSuggestion.classList.add('hidden')
          mapelSuggestion.innerHTML = ''
        })

        mapelSuggestion.appendChild(div)
      });
      activeIndexMapel = -1

      mapelSuggestion.classList.remove('hidden')
      iconXMapel.classList.remove('hidden')
    }catch(err){
      console.error(err)
    }
  })

  mapelInput.addEventListener('keydown', (e) => {
    const items = mapelSuggestion.querySelectorAll('[data-mapel-item]')
    if(!items.length) return

    if(e.key === 'ArrowDown'){
      e.preventDefault()

      activeIndexMapel = (activeIndexMapel + 1) % items.length
    }

    else if(e.key === 'ArrowUp'){
      e.preventDefault()

      activeIndexMapel = activeIndexMapel <= 0 ? items.length - 1 : activeIndexMapel - 1
    }

    else if(e.key === 'Enter' && activeIndexMapel >= 0){
      e.preventDefault()
      items[activeIndexMapel].click()
      return
    }

    items.forEach((item, index) => {
      item.classList.toggle('bg-gray-100', index === activeIndexMapel)
    })

    if(activeIndexMapel >= 0){
      items[activeIndexMapel].scrollIntoView({
        block: 'nearest'
      })
    }
  })

  iconXMapel.addEventListener('click', () => {
    mapelInput.value = ''
    mapelSuggestion.innerHTML = ''
    mapelSuggestion.classList.add('hidden')
    mapelInput.focus()
    iconXMapel.classList.add('hidden')
    activeIndexMapel = -1
  })

  document.addEventListener('keydown', (e) => {
    if(e.key === 'Escape' && !mapelSuggestion.classList.contains('hidden')){
      mapelSuggestion.classList.add('hidden')
      activeIndexMapel = -1
      return
    }

    if(e.key === 'Escape' && !modal.classList.contains('invisible')){
      closeModal()
    }
  })

  btnTambah.addEventListener('click', () => {
    form.reset()
    idEl.value = ''

    openModal()
    
    title.textContent = 'Tambah Jadwal Pelajaran'  
  })

  iconX.addEventListener('click', closeModal)

  document.addEventListener('click', async (e) => {
    const btnEdit = e.target.closest('[admin-action="edit-jadwal-pelajaran"]')
    if(!btnEdit) return

    const id = btnEdit.dataset.id

    try{
      const res = await fetch(`${BASE_URL}/admin/jadwal-pelajaran/show/${id}`)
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

      title.textContent = "Edit Jadwal Pelajaran"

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
// console.log(document.querySelector('#jam_mulai').value);return;
    const errors = {};

    if(!hari.value.trim()) errors.hari = "Hari mesti di isi!"
    if(!jam_mulai.value.trim()) errors.jam_mulai = "Jam Mulai mesti di isi!"
    if(!jam_selesai.value.trim()) errors.jam_selesai = "Jam Selesai mesti di isi!"
    if(!kelas_id.value.trim()) errors.kelas_id = "Kelas mesti di isi!"
    if(!mapel_id.value.trim()) errors.mapel_id = "Mata Pelajaran mesti di isi!"
    if(!pegawai_id.value.trim()) errors.pegawai_id = "Pegawai mesti di isi!"
    if(!semester_id.value.trim()) errors.semester_id = "Semester mesti di isi!"
    if(!tahun_id.value.trim()) errors.tahun_id = "Tahun Ajaran mesti di isi!"

    if(Object.keys(errors).length){
      showValidation(errors)
      return
    }

    const isUpdate = idEl.value.trim() !== ''

    const url =  isUpdate? `${BASE_URL}/admin/jadwal-pelajaran/update` : `${BASE_URL}/admin/jadwal-pelajaran/store`
    const formData = new FormData(form)

    try{
      const res = await fetch(url, {
        method: "POST",
        body: formData 
      })

      const data = await res.json()
      console.log(data);
      if(!data.success){
        if(data.errors){
          showValidation(data.errors)
        }else{
          Swal.fire({
            icon: 'error',
            title: 'Gagal',
            text: data.message || "Terjadi kesalahan pada sistem."
          })
          console.log(data.message)
        }

        return
      }

      closeModal()
      await showSuccess(data.message)

      // initTableRiwayatPenugasan()
    }catch(err){
      console.error(err)
    }
  })
}