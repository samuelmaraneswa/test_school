import { clearValidation } from "../../utils/validation.js"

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

  async function loadMapel(){
    const params = new URLSearchParams({
      kurikulum_id: kurikulum_id.value,
      tingkat: tingkat.value
    })

    try{
      const res = await fetch(`${BASE_URL}/admin/guru-mapel/load-mapel?${params}`)
      const data = await res.json()
      console.log(data)

      if(!data.success){
        console.log(data.message)
        return
      }

      mapel_id.innerHTML = `
        <option value="">-- Pilih Mata Pelajaran --</option>
      `

      data.mapel.forEach(item => {
        const option = document.createElement('option')

        option.value = item.mata_pelajaran_id
        option.textContent = item.nama

        mapel_id.appendChild(option)
      })

      mapel_id.disabled = false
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
  }

  btnTambah.addEventListener('click', () => {
    form.reset()
    idEl.value = ''

    openModal()
    
    title.textContent = 'Tambah Guru Mata Pelajaran'  
  })

  iconX.addEventListener('click', closeModal)
}