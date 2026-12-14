import { showSuccess } from "../../utils/sweetAlert.js"
import { clearValidation, showValidation } from "../../utils/validation.js"
import { initTableGuruMapel } from "./table.js"

export function initCRUDGuruMapel(){
  handleSubmit()
}

function handleSubmit(){
  const btnTambah = document.querySelector('[admin-action="tambah-guru-mapel"]')
  if(!btnTambah) return

  const modal = document.querySelector('[modal-admin-guru-mapel]')
  const modalContent = modal.querySelector('[modal-content]')
  const iconX = modal.querySelector('[admin-action="close-modal"]')
  if(!modal || !modalContent || !iconX) return

  const form = modalContent.querySelector('[admin-form-guru-mapel]')
  if(!form) return
  
  const title = form.querySelector('[admin-title-form]')
  const pegawai_id = form.querySelector('[name="pegawai_id"]')
  const kurikulum_id = form.querySelector('[name="kurikulum_id"]')
  const tingkat = form.querySelector('[name="tingkat"]')
  const mapel_id = form.querySelector('[name="mapel_id"]')
  const kelas_id = form.querySelector('[name="kelas_id"]')
  const tahun_id = form.querySelector('[name="tahun_id"]')
  const idEl = form.querySelector('[name="id"]')

  if(!title || !pegawai_id || !tingkat || !kurikulum_id || !mapel_id || !kelas_id || !tahun_id || !idEl) return

  function resetSelectState(){
    tingkat.disabled = true
    tingkat.classList.add('cursor-not-allowed', 'text-gray-400')
    tingkat.classList.remove('cursor-pointer')

    tingkat.innerHTML = `<option value="">-- Pilih Kurikulum Terlebih Dahulu --</option>`

    mapel_id.disabled = true
    mapel_id.classList.add('cursor-not-allowed', 'text-gray-400')
    mapel_id.classList.remove('cursor-pointer')

    mapel_id.innerHTML = `<option value="">-- Pilih Tingkat Terlebih Dahulu --</option>`
  }

  function handleKurikulumChange() {
    kurikulum_id.addEventListener('change', () => {
      const isDisabled = !kurikulum_id.value

      tingkat.disabled = isDisabled
      tingkat.value = ''

      tingkat.classList.toggle('cursor-not-allowed', isDisabled)
      tingkat.classList.toggle('text-gray-400', isDisabled)
      tingkat.classList.toggle('cursor-pointer', !isDisabled)

      tingkat.innerHTML = isDisabled
        ? `<option value="">-- Pilih Kurikulum Terlebih Dahulu --</option>`
        : `
          <option value="">-- Pilih Tingkat --</option>
          <option value="X">X</option>
          <option value="XI">XI</option>
          <option value="XII">XII</option>
        `

      mapel_id.disabled = true
      mapel_id.value = ''
      mapel_id.innerHTML = `
        <option value="">-- Pilih Tingkat Terlebih Dahulu --</option>
      `
      mapel_id.classList.add('cursor-not-allowed', 'text-gray-400')
      mapel_id.classList.remove('cursor-pointer')
    })
  }

  function loadTingkat(value = ''){
    const isDisabled = !kurikulum_id.value

    tingkat.disabled = isDisabled

    tingkat.classList.toggle('cursor-not-allowed', isDisabled)
    tingkat.classList.toggle('text-gray-400', isDisabled)
    tingkat.classList.toggle('cursor-pointer', !isDisabled)

    tingkat.innerHTML = isDisabled 
      ? `<option value="">-- Pilih Kurikulum Terlebih Dahulu --</option>`
      : `
          <option value="">-- Pilih Tingkat --</option>
          <option value="X">X</option>
          <option value="XI">XI</option>
          <option value="XII">XII</option>
        `
    tingkat.value = value
  }

  function handleTingkatChange(){
    tingkat.addEventListener('change', async () => {
      const isDisabled = !tingkat.value

      mapel_id.disabled = isDisabled

      mapel_id.classList.toggle('cursor-not-allowed', isDisabled)
      mapel_id.classList.toggle('text-gray-400', isDisabled)
      mapel_id.classList.toggle('cursor-pointer', !isDisabled)

      mapel_id.innerHTML = isDisabled
        ? `<option value="">-- Pilih Tingkat Terlebih Dahulu --</option>`
        : `<option value="">-- Pilih Mata Pelajaran --</option>`
      
      if(isDisabled) return
    
      await loadMapel()
    })

  }

  // async function loadMapel(){
  //   const params = new URLSearchParams({
  //     kurikulum_id: kurikulum_id.value,
  //     tingkat: tingkat.value
  //   })

  //   try{
  //     const res = await fetch(`${BASE_URL}/admin/guru-mapel/load-mapel?${params}`)
  //     const data = await res.json()
  //     // console.log(data)

  //     if(!data.success){
  //       console.log(data.message)
  //       return
  //     }

  //     mapel_id.innerHTML = `
  //       <option value="">-- Pilih Mata Pelajaran --</option>
  //     `

  //     data.mapel.forEach(item => {
  //       const option = document.createElement('option')

  //       option.value = item.mata_pelajaran_id
  //       option.textContent = item.nama

  //       mapel_id.appendChild(option)
  //     })

  //     mapel_id.disabled = false
  //   }catch(err){
  //     console.error(err)
  //   }
  // }

  async function loadMapel(selectedMapel = ''){
    const params = new URLSearchParams({
      kurikulum_id: kurikulum_id.value,
      tingkat: tingkat.value
    })

    try{
      const res = await fetch(`${BASE_URL}/admin/guru-mapel/load-mapel?${params}`)
      const data = await res.json()
      // console.log(data);return
      
      if(!data.success){
        console.log(data.message)
        return
      }

      mapel_id.innerHTML = `<option value="">-- Pilih Mata Pelajaran --</option>`

      data.mapel.forEach(item => {
        const option = document.createElement('option')

        option.value = item.mata_pelajaran_id
        option.textContent = item.nama

        mapel_id.appendChild(option)
      });

      mapel_id.disabled = false
      mapel_id.value = selectedMapel

      mapel_id.classList.remove('cursor-not-allowed', 'text-gray-400')
      mapel_id.classList.add('cursor-pointer')
    }catch(err){
      console.error(err)
    }
  }

  handleTingkatChange()
  handleKurikulumChange()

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

    resetSelectState()
  }

  document.addEventListener('keydown', (e) => {
    if(e.key === 'Escape' && !modal.classList.contains('invisible')){
      closeModal()
    }
  })

  btnTambah.addEventListener('click', () => {
    form.reset()
    idEl.value = ''

    resetSelectState()

    openModal()
    
    title.textContent = 'Tambah Guru Mata Pelajaran'  
  })

  iconX.addEventListener('click', closeModal)

  document.addEventListener('click', async (e) => {
    const btnEdit = e.target.closest('[admin-action="edit-guru-mapel"]')
    if(!btnEdit) return

    const id = btnEdit.dataset.id

    try{
      const res = await fetch(`${BASE_URL}/admin/guru-mapel/show/${id}`)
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

      title.textContent = "Edit Guru Mata Pelajaran"

      idEl.value = data.guru_mapel.id
      
      pegawai_id.value = data.guru_mapel.pegawai_id
      kurikulum_id.value = data.guru_mapel.kurikulum_id

      loadTingkat(data.guru_mapel.tingkat)

      await loadMapel(data.guru_mapel.mata_pelajaran_id)
      
      kelas_id.value = data.guru_mapel.kelas_id
      tahun_id.value = data.guru_mapel.tahun_ajaran_id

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
    if(!kurikulum_id.value.trim()) errors.kurikulum_id = "Kurikulum mesti di isi!"
    if(!tingkat.value.trim()) errors.tingkat = "Tingkat mesti di isi!"
    if(!mapel_id.value.trim()) errors.mapel_id = "Mata Pelajaran mesti di isi!"
    if(!kelas_id.value.trim()) errors.kelas_id = "Kelas mesti di isi!"
    if(!tahun_id.value.trim()) errors.tahun_id = "Tahun Ajaran mesti di isi!"

    if(Object.keys(errors).length){
      showValidation(errors)
      return
    }

    const isUpdate = idEl.value.trim() !== ''

    const url =  isUpdate? `${BASE_URL}/admin/guru-mapel/update` : `${BASE_URL}/admin/guru-mapel/store`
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

      initTableGuruMapel()
    }catch(err){
      console.error(err)
    }
  })
}